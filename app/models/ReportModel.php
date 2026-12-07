<?php

class ReportModel extends Model
{
    protected string $table = 'BaoCao';
    protected string $primaryKey = 'maBC';

    public function daBaoCaoChoXuLy(int $maNguoiBaoCao, string $loaiDoiTuong, int $maDoiTuong): bool
    {
        $cot = $loaiDoiTuong === 'tin_dang' ? 'maTin' : 'maNguoiBi';
        $dong = $this->fetchOne(
            "SELECT COUNT(*) AS tong
             FROM BaoCao
             WHERE maNguoiBaoCao = ? AND loaiDoiTuong = ? AND $cot = ? AND trangThai = 'cho_xu_ly'",
            [$maNguoiBaoCao, $loaiDoiTuong, $maDoiTuong]
        );
        return (int)($dong['tong'] ?? 0) > 0;
    }

    public function taoBaoCao(int $maNguoiBaoCao, string $loaiDoiTuong, int $maDoiTuong, string $loaiViPham, string $noiDung): int
    {
        return $this->insert([
            'maNguoiBaoCao' => $maNguoiBaoCao,
            'loaiDoiTuong' => $loaiDoiTuong,
            'maTin' => $loaiDoiTuong === 'tin_dang' ? $maDoiTuong : null,
            'maNguoiBi' => $loaiDoiTuong === 'nguoi_dung' ? $maDoiTuong : null,
            'loaiViPham' => $loaiViPham,
            'noiDung' => $noiDung,
            'trangThai' => 'cho_xu_ly',
        ]);
    }

    public function danhSachBaoCao(string $trangThai = ''): array
    {
        $where = '1=1';
        $params = [];
        if ($trangThai !== '') {
            $where = 'bc.trangThai = ?';
            $params[] = $trangThai;
        }

        return $this->fetchAll(
            "SELECT bc.*,
                    nb.hoTen AS tenNguoiBaoCao, nb.email AS emailNguoiBaoCao,
                    t.tieuDe AS tieuDeTin, t.trangThai AS trangThaiTin, t.maND AS maChuTin,
                    ndBi.hoTen AS tenNguoiBi, ndBi.email AS emailNguoiBi, ndBi.trangThai AS trangThaiNguoiBi,
                    xl.hoTen AS tenNguoiXuLy
             FROM BaoCao bc
             JOIN NguoiDung nb ON nb.maND = bc.maNguoiBaoCao
             LEFT JOIN TinDang t ON t.maTin = bc.maTin
             LEFT JOIN NguoiDung ndBi ON ndBi.maND = bc.maNguoiBi
             LEFT JOIN NguoiDung xl ON xl.maND = bc.maNDXuLy
             WHERE $where
             ORDER BY FIELD(bc.trangThai, 'cho_xu_ly', 'da_xu_ly', 'bi_tu_choi'), bc.ngayGui DESC",
            $params
        );
    }

    public function timBaoCao(int $maBC): ?array
    {
        return $this->fetchOne(
            "SELECT bc.*, t.maND AS maChuTin
             FROM BaoCao bc
             LEFT JOIN TinDang t ON t.maTin = bc.maTin
             WHERE bc.maBC = ?
             LIMIT 1",
            [$maBC]
        );
    }

    public function xuLyBaoCao(int $maBC, string $trangThaiMoi, string $ketQuaXuLy, int $maNDXuLy): bool
    {
        return $this->execute(
            "UPDATE BaoCao
             SET trangThai = ?, ketQuaXuLy = ?, maNDXuLy = ?, ngayXuLy = NOW()
             WHERE maBC = ?",
            [$trangThaiMoi, $ketQuaXuLy, $maNDXuLy, $maBC]
        );
    }
}