<?php

class ExchangeModel extends Model
{
    protected string $table = 'YeuCauTraoDoi';
    protected string $primaryKey = 'maYC';

    public function timYeuCauDangMo(int $maTin, int $maNguoiGui): ?array
    {
        return $this->fetchOne(
            "SELECT * FROM YeuCauTraoDoi
             WHERE maTin = ? AND maNguoiGui = ? AND trangThai IN ('cho_phan_hoi', 'chap_nhan', 'hoan_tat')
             ORDER BY maYC DESC
             LIMIT 1",
            [$maTin, $maNguoiGui]
        );
    }

    public function tinDaCoNguoiChapNhan(int $maTin): bool
    {
        $dong = $this->fetchOne(
            "SELECT COUNT(*) AS tong FROM YeuCauTraoDoi WHERE maTin = ? AND trangThai IN ('chap_nhan', 'hoan_tat')",
            [$maTin]
        );
        return (int)($dong['tong'] ?? 0) > 0;
    }

    public function taoYeuCau(int $maTin, int $maNguoiGui, string $noiDung): int
    {
        return $this->insert([
            'maTin' => $maTin,
            'maNguoiGui' => $maNguoiGui,
            'noiDung' => $noiDung,
            'trangThai' => 'cho_phan_hoi',
        ]);
    }

    public function timChiTietYeuCau(int $maYC): ?array
    {
        return $this->fetchOne(
            "SELECT yc.*, t.tieuDe, t.hinhThuc, t.gia, t.diaDiemGiaoDich, t.trangThai AS trangThaiTin, t.maND AS maChuTin,
                    ng.hoTen AS tenNguoiGui, ng.email AS emailNguoiGui, ng.sdt AS sdtNguoiGui,
                    ct.hoTen AS tenChuTin, ct.email AS emailChuTin, ct.sdt AS sdtChuTin
             FROM YeuCauTraoDoi yc
             JOIN TinDang t ON t.maTin = yc.maTin
             JOIN NguoiDung ng ON ng.maND = yc.maNguoiGui
             JOIN NguoiDung ct ON ct.maND = t.maND
             WHERE yc.maYC = ?
             LIMIT 1",
            [$maYC]
        );
    }

    public function danhSachNhanDuoc(int $maChuTin): array
    {
        return $this->fetchAll(
            "SELECT yc.*, t.tieuDe, t.hinhThuc, t.gia, t.diaDiemGiaoDich, t.trangThai AS trangThaiTin,
                    ng.hoTen AS tenNguoiGui, ng.email AS emailNguoiGui, ng.sdt AS sdtNguoiGui,
                    (SELECT a.duongDan FROM AnhTin a WHERE a.maTin = t.maTin ORDER BY a.laAnhBia DESC, a.thuTu ASC, a.maAnh ASC LIMIT 1) AS anhBia
             FROM YeuCauTraoDoi yc
             JOIN TinDang t ON t.maTin = yc.maTin
             JOIN NguoiDung ng ON ng.maND = yc.maNguoiGui
             WHERE t.maND = ? AND t.trangThai <> 'da_xoa'
             ORDER BY FIELD(yc.trangThai, 'chap_nhan', 'cho_phan_hoi', 'hoan_tat', 'tu_choi', 'da_huy'), yc.ngayGui DESC",
            [$maChuTin]
        );
    }

    public function danhSachDaGui(int $maNguoiGui): array
    {
        return $this->fetchAll(
            "SELECT yc.*, t.tieuDe, t.hinhThuc, t.gia, t.diaDiemGiaoDich, t.trangThai AS trangThaiTin,
                    ct.hoTen AS tenChuTin, ct.email AS emailChuTin, ct.sdt AS sdtChuTin,
                    (SELECT a.duongDan FROM AnhTin a WHERE a.maTin = t.maTin ORDER BY a.laAnhBia DESC, a.thuTu ASC, a.maAnh ASC LIMIT 1) AS anhBia
             FROM YeuCauTraoDoi yc
             JOIN TinDang t ON t.maTin = yc.maTin
             JOIN NguoiDung ct ON ct.maND = t.maND
             WHERE yc.maNguoiGui = ?
             ORDER BY FIELD(yc.trangThai, 'chap_nhan', 'cho_phan_hoi', 'hoan_tat', 'tu_choi', 'da_huy'), yc.ngayGui DESC",
            [$maNguoiGui]
        );
    }

    public function chapNhanYeuCau(int $maYC, int $maTin): bool
    {
        $pdo = $this->db;
        $pdo->beginTransaction();
        try {
            $ok = $this->execute(
                "UPDATE YeuCauTraoDoi
                 SET trangThai = 'chap_nhan', ngayPhanHoi = NOW()
                 WHERE maYC = ? AND trangThai = 'cho_phan_hoi'",
                [$maYC]
            );

            if (!$ok) {
                $pdo->rollBack();
                return false;
            }

            // Tự động từ chối các yêu cầu đang chờ khác của cùng tin này để tránh trùng giao dịch
            $this->execute(
                "UPDATE YeuCauTraoDoi
                 SET trangThai = 'tu_choi',
                     lyDoPhanHoi = 'Chủ tin đã chấp nhận một đề nghị trao đổi khác.',
                     ngayPhanHoi = NOW()
                 WHERE maTin = ? AND maYC <> ? AND trangThai = 'cho_phan_hoi'",
                [$maTin, $maYC]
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

    public function tuChoiYeuCau(int $maYC, ?string $lyDo): bool
    {
        return $this->execute(
            "UPDATE YeuCauTraoDoi
             SET trangThai = 'tu_choi', lyDoPhanHoi = ?, ngayPhanHoi = NOW()
             WHERE maYC = ? AND trangThai IN ('cho_phan_hoi', 'chap_nhan')",
            [$lyDo !== '' ? $lyDo : null, $maYC]
        );
    }

    public function huyYeuCau(int $maYC, int $maNguoiGui): bool
    {
        return $this->execute(
            "UPDATE YeuCauTraoDoi
             SET trangThai = 'da_huy', ngayPhanHoi = NOW()
             WHERE maYC = ? AND maNguoiGui = ? AND trangThai IN ('cho_phan_hoi', 'chap_nhan')",
            [$maYC, $maNguoiGui]
        );
    }

    public function hoanTatGiaoDich(array $yc, string $phuongThucTT): bool
    {
        $maYC = (int)$yc['maYC'];
        $maTin = (int)$yc['maTin'];
        $maNguoiMua = (int)$yc['maNguoiGui'];
        $maNguoiBan = (int)$yc['maChuTin'];
        $hinhThuc = (string)($yc['hinhThuc'] ?? 'trao_doi');
        $soTien = $hinhThuc === 'ban' ? max(0, (float)($yc['gia'] ?? 0)) : 0;

        $pdo = $this->db;
        $pdo->beginTransaction();
        try {
            $capNhatYC = $this->execute(
                "UPDATE YeuCauTraoDoi
                 SET trangThai = 'hoan_tat', ngayHoanTat = NOW()
                 WHERE maYC = ? AND trangThai = 'chap_nhan'",
                [$maYC]
            );

            if (!$capNhatYC) {
                $pdo->rollBack();
                return false;
            }

            $this->execute(
                "UPDATE TinDang
                 SET trangThai = 'da_trao_doi'
                 WHERE maTin = ?",
                [$maTin]
            );

            if ($hinhThuc === 'ban') {
                $this->execute(
                    "INSERT INTO GiaoDich (maTin, maNguoiMua, maNguoiBan, soTien, phuongThucTT, trangThai, maYC)
                     VALUES (?, ?, ?, ?, ?, 'da_thanh_toan', ?)",
                    [$maTin, $maNguoiMua, $maNguoiBan, $soTien, $phuongThucTT, $maYC]
                );
            }

            $pdo->commit();
            return true;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public function demBadgeYeuCau(int $maND, bool $coQuyenNhan = true, bool $coQuyenGui = true): array
    {
        if ($maND <= 0 || (!$coQuyenNhan && !$coQuyenGui)) {
            return [
                'nhanChoXuLy' => 0,
                'guiChapNhan' => 0,
            ];
        }

        $nhanChoXuLy = 0;
        $guiChapNhan = 0;

        if ($coQuyenNhan) {
            $dongNhan = $this->fetchOne(
                "SELECT COUNT(*) AS tong
                 FROM YeuCauTraoDoi yc
                 JOIN TinDang t ON t.maTin = yc.maTin
                 WHERE t.maND = ?
                   AND t.trangThai <> 'da_xoa'
                   AND yc.trangThai = 'cho_phan_hoi'",
                [$maND]
            );
            $nhanChoXuLy = (int)($dongNhan['tong'] ?? 0);
        }

        if ($coQuyenGui) {
            $dongGui = $this->fetchOne(
                "SELECT COUNT(*) AS tong
                 FROM YeuCauTraoDoi yc
                 WHERE yc.maNguoiGui = ?
                   AND yc.trangThai = 'chap_nhan'",
                [$maND]
            );
            $guiChapNhan = (int)($dongGui['tong'] ?? 0);
        }

        return [
            'nhanChoXuLy' => $nhanChoXuLy,
            'guiChapNhan' => $guiChapNhan,
        ];
    }
    public function huyGiaoDichKhongDen(int $maYC, int $maTin, ?string $lyDo): bool
    {
        $lyDoChuan = ($lyDo !== null && trim($lyDo) !== '')
            ? mb_substr(trim($lyDo), 0, 255)
            : 'Người mua không đến điểm hẹn / không hoàn tất giao dịch.';

        $pdo = $this->db;
        $pdo->beginTransaction();
        try {
            $ok = $this->execute(
                "UPDATE YeuCauTraoDoi
                 SET trangThai = 'da_huy',
                     lyDoPhanHoi = ?,
                     ngayPhanHoi = NOW()
                 WHERE maYC = ? AND trangThai IN ('cho_phan_hoi', 'chap_nhan')",
                [$lyDoChuan, $maYC]
            );

            if (!$ok) {
                $pdo->rollBack();
                return false;
            }

            
            $this->execute(
                "DELETE FROM GiaoDich
                 WHERE maYC = ? AND trangThai = 'cho_xac_nhan'",
                [$maYC]
            );

            $this->execute(
                "UPDATE TinDang
                 SET trangThai = 'da_duyet'
                 WHERE maTin = ? AND trangThai <> 'da_trao_doi'",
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