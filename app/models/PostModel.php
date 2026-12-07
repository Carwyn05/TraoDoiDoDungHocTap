<?php

class PostModel extends Model
{
    protected string $table = 'TinDang';
    protected string $primaryKey = 'maTin';

    public function tao(int $maND, array $form): int
    {
        return $this->insert([
            'tieuDe' => $form['tieuDe'],
            'moTa' => $form['moTa'],
            'tinhTrang' => $form['tinhTrang'],
            'hinhThuc' => $form['hinhThuc'],
            'gia' => $form['hinhThuc'] === 'ban' ? (int)$form['gia'] : 0,
            'namPhienBan' => $form['namPhienBan'] !== '' ? $form['namPhienBan'] : null,
            'diaDiemGiaoDich' => $form['diaDiemGiaoDich'] !== '' ? $form['diaDiemGiaoDich'] : null,
            'trangThai' => 'cho_duyet',
            'maND' => $maND,
            'maMon' => $form['maMon'] !== '' ? (int)$form['maMon'] : null,
            'maDanhMuc' => $form['maDanhMuc'] !== '' ? (int)$form['maDanhMuc'] : null,
        ]);
    }

    public function themAnh(int $maTin, string $duongDan, bool $laAnhBia, int $thuTu): void
    {
        $this->execute(
            "INSERT INTO AnhTin (maTin, duongDan, laAnhBia, thuTu) VALUES (?, ?, ?, ?)",
            [$maTin, $duongDan, $laAnhBia ? 1 : 0, $thuTu]
        );
    }

    public function anhCuaTin(int $maTin): array
    {
        return $this->fetchAll(
            "SELECT maAnh, duongDan, laAnhBia, thuTu FROM AnhTin WHERE maTin = ? ORDER BY laAnhBia DESC, thuTu ASC, maAnh ASC",
            [$maTin]
        );
    }

    public function timCuaToi(int $maTin, int $maND): ?array
    {
        return $this->fetchOne(
            "SELECT * FROM TinDang WHERE maTin = ? AND maND = ? AND trangThai <> 'da_xoa' LIMIT 1",
            [$maTin, $maND]
        );
    }

    public function danhSachCuaToi(int $maND): array
    {
        return $this->fetchAll(
            "SELECT t.maTin, t.tieuDe, t.hinhThuc, t.gia, t.trangThai, t.lyDoTuChoi, t.lyDoAn, t.ngayDang,
                    m.tenMon, d.tenDanhMuc,
                    (SELECT a.duongDan FROM AnhTin a WHERE a.maTin = t.maTin ORDER BY a.laAnhBia DESC, a.thuTu ASC, a.maAnh ASC LIMIT 1) AS anhBia,
                    (SELECT COUNT(*) FROM YeuCauTraoDoi y WHERE y.maTin = t.maTin AND y.trangThai = 'cho_phan_hoi') AS soYeuCauCho
             FROM TinDang t
             LEFT JOIN MonHoc m ON m.maMon = t.maMon
             LEFT JOIN DanhMucVatPham d ON d.maDanhMuc = t.maDanhMuc
             WHERE t.maND = ? AND t.trangThai <> 'da_xoa'
             ORDER BY t.ngayDang DESC, t.maTin DESC",
            [$maND]
        );
    }
}