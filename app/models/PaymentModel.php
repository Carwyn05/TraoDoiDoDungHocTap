<?php

class PaymentModel extends Model
{
    protected string $table = 'GiaoDich';
    protected string $primaryKey = 'maGD';

    public function timChiTietGiaoDich(int $maGD): ?array
    {
        return $this->fetchOne(
            "SELECT gd.*,
                    t.tieuDe, t.hinhThuc, t.gia, t.diaDiemGiaoDich, t.trangThai AS trangThaiTin,
                    nm.hoTen AS tenNguoiMua, nm.email AS emailNguoiMua, nm.sdt AS sdtNguoiMua,
                    nb.hoTen AS tenNguoiBan, nb.email AS emailNguoiBan, nb.sdt AS sdtNguoiBan
             FROM GiaoDich gd
             JOIN TinDang t ON t.maTin = gd.maTin
             JOIN NguoiDung nm ON nm.maND = gd.maNguoiMua
             JOIN NguoiDung nb ON nb.maND = gd.maNguoiBan
             WHERE gd.maGD = ?
             LIMIT 1",
            [$maGD]
        );
    }

    public function timTheoYeuCau(int $maYC): ?array
    {
        return $this->fetchOne(
            "SELECT * FROM GiaoDich WHERE maYC = ? ORDER BY maGD DESC LIMIT 1",
            [$maYC]
        );
    }

    public function taoGiaoDichChoQR(array $tin, int $maNguoiMua, string $ghiChu = ''): int
    {
        $maTin = (int)$tin['maTin'];
        $maNguoiBan = (int)$tin['maND'];
        $soTien = max(0, (float)($tin['gia'] ?? 0));

        return $this->insert([
            'maTin' => $maTin,
            'maNguoiMua' => $maNguoiMua,
            'maNguoiBan' => $maNguoiBan,
            'soTien' => $soTien,
            'phuongThucTT' => 'chuyen_khoan',
            'trangThai' => 'cho_xac_nhan',
            'maYC' => null,
        ]);
    }

    public function hoanTatThanhToanQR(int $maGD, int $maTin): bool
    {
        $pdo = $this->db;
        $pdo->beginTransaction();
        try {
            $capNhatGD = $this->execute(
                "UPDATE GiaoDich
                 SET trangThai = 'da_thanh_toan', ngayThanhToan = NOW()
                 WHERE maGD = ? AND phuongThucTT = 'chuyen_khoan' AND trangThai = 'cho_xac_nhan'",
                [$maGD]
            );

            if (!$capNhatGD) {
                $pdo->rollBack();
                return false;
            }

            // Chuyển trạng thái tin để tự động biến mất khỏi danh sách tin 'da_duyet' trên trang chính
            $this->execute(
                "UPDATE TinDang
                 SET trangThai = 'da_trao_doi'
                 WHERE maTin = ? AND trangThai = 'da_duyet'",
                [$maTin]
            );

            // Từ chối các yêu cầu đang chờ (nếu có) trên tin này
            $this->execute(
                "UPDATE YeuCauTraoDoi
                 SET trangThai = 'tu_choi',
                     lyDoPhanHoi = 'Sản phẩm đã được thanh toán và bán thành công.',
                     ngayPhanHoi = NOW()
                 WHERE maTin = ? AND trangThai = 'cho_phan_hoi'",
                [$maTin]
            );

            $pdo->commit();
            return true;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public function taoDonTienMat(array $tin, int $maNguoiMua, string $ghiChu = ''): array
    {
        $maTin = (int)$tin['maTin'];
        $maNguoiBan = (int)$tin['maND'];
        $soTien = max(0, (float)($tin['gia'] ?? 0));
        $noiDung = $ghiChu !== ''
            ? '[Thanh toán tiền mặt] ' . $ghiChu
            : '[Thanh toán tiền mặt] Đề nghị mua trực tiếp và thanh toán tiền mặt khi nhận đồ.';
        $noiDung = mb_substr($noiDung, 0, 500);

        $pdo = $this->db;
        $pdo->beginTransaction();
        try {
            $this->execute(
                "INSERT INTO YeuCauTraoDoi (maTin, maNguoiGui, noiDung, trangThai)
                 VALUES (?, ?, ?, 'chap_nhan')",
                [$maTin, $maNguoiMua, $noiDung]
            );
            $maYC = (int)$pdo->lastInsertId();

            $this->execute(
                "INSERT INTO GiaoDich (maTin, maNguoiMua, maNguoiBan, soTien, phuongThucTT, trangThai, maYC)
                 VALUES (?, ?, ?, ?, 'tien_mat', 'cho_xac_nhan', ?)",
                [$maTin, $maNguoiMua, $maNguoiBan, $soTien, $maYC]
            );
            $maGD = (int)$pdo->lastInsertId();

            $pdo->commit();
            return ['maYC' => $maYC, 'maGD' => $maGD];
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public function xacNhanTienMatHoanTat(array $yc): bool
    {
        $maYC = (int)$yc['maYC'];
        $maTin = (int)$yc['maTin'];
        $maNguoiMua = (int)$yc['maNguoiGui'];
        $maNguoiBan = (int)$yc['maChuTin'];
        $soTien = max(0, (float)($yc['gia'] ?? 0));

        $pdo = $this->db;
        $pdo->beginTransaction();
        try {
            $capNhatYC = $this->execute(
                "UPDATE YeuCauTraoDoi
                 SET trangThai = 'hoan_tat', ngayHoanTat = NOW()
                 WHERE maYC = ? AND trangThai IN ('cho_phan_hoi', 'chap_nhan')",
                [$maYC]
            );

            if (!$capNhatYC) {
                $pdo->rollBack();
                return false;
            }

            $capNhatGD = $this->execute(
                "UPDATE GiaoDich
                 SET trangThai = 'da_thanh_toan', ngayThanhToan = NOW()
                 WHERE maYC = ? AND trangThai = 'cho_xac_nhan'",
                [$maYC]
            );

            if (!$capNhatGD) {
                $this->execute(
                    "INSERT INTO GiaoDich (maTin, maNguoiMua, maNguoiBan, soTien, phuongThucTT, trangThai, maYC)
                     VALUES (?, ?, ?, ?, 'tien_mat', 'da_thanh_toan', ?)",
                    [$maTin, $maNguoiMua, $maNguoiBan, $soTien, $maYC]
                );
            }

            $this->execute(
                "UPDATE TinDang
                 SET trangThai = 'da_trao_doi'
                 WHERE maTin = ?",
                [$maTin]
            );

            $pdo->commit();
            return true;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
}