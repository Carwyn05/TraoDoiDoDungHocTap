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
            'trangThai' => 'da_duyet',
            'ngayKiemDuyet' => date('Y-m-d H:i:s'),
            'maND' => $maND,
            'maMon' => $form['maMon'] !== '' ? (int)$form['maMon'] : null,
            'maDanhMuc' => $form['maDanhMuc'] !== '' ? (int)$form['maDanhMuc'] : null,
        ]);
    }

    public function capNhat(int $maTin, int $maND, array $form): bool
    {
        $gia = $form['hinhThuc'] === 'ban' ? (int)$form['gia'] : 0;
        $namPhienBan = $form['namPhienBan'] !== '' ? $form['namPhienBan'] : null;
        $diaDiem = $form['diaDiemGiaoDich'] !== '' ? $form['diaDiemGiaoDich'] : null;
        $maMon = $form['maMon'] !== '' ? (int)$form['maMon'] : null;
        $maDanhMuc = $form['maDanhMuc'] !== '' ? (int)$form['maDanhMuc'] : null;

        return $this->execute(
            "UPDATE TinDang
             SET tieuDe = ?, moTa = ?, tinhTrang = ?, hinhThuc = ?, gia = ?,
                 namPhienBan = ?, diaDiemGiaoDich = ?, maMon = ?, maDanhMuc = ?,
                 trangThai = 'da_duyet', ngayKiemDuyet = NOW(), lyDoTuChoi = NULL
             WHERE maTin = ? AND maND = ? AND trangThai <> 'da_xoa'",
            [
                $form['tieuDe'],
                $form['moTa'],
                $form['tinhTrang'],
                $form['hinhThuc'],
                $gia,
                $namPhienBan,
                $diaDiem,
                $maMon,
                $maDanhMuc,
                $maTin,
                $maND,
            ]
        );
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

    public function xoaAnhTheoDanhSach(int $maTin, array $danhSachMaAnh): void
    {
        if (empty($danhSachMaAnh)) {
            return;
        }
        $placeholders = implode(',', array_fill(0, count($danhSachMaAnh), '?'));
        $params = array_merge([$maTin], array_values($danhSachMaAnh));
        $this->execute(
            "DELETE FROM AnhTin WHERE maTin = ? AND maAnh IN ($placeholders)",
            $params
        );
    }

    public function datLaiAnhBia(int $maTin): void
    {
        $anhConLai = $this->fetchAll(
            "SELECT maAnh FROM AnhTin WHERE maTin = ? ORDER BY laAnhBia DESC, thuTu ASC, maAnh ASC",
            [$maTin]
        );
        if (empty($anhConLai)) {
            return;
        }
        $this->execute("UPDATE AnhTin SET laAnhBia = 0 WHERE maTin = ?", [$maTin]);
        foreach ($anhConLai as $index => $anh) {
            $this->execute(
                "UPDATE AnhTin SET laAnhBia = ?, thuTu = ? WHERE maAnh = ? AND maTin = ?",
                [$index === 0 ? 1 : 0, $index + 1, (int)$anh['maAnh'], $maTin]
            );
        }
    }

    public function timCuaToi(int $maTin, int $maND): ?array
    {
        return $this->fetchOne(
            "SELECT t.*, m.maNganh
             FROM TinDang t
             LEFT JOIN MonHoc m ON m.maMon = t.maMon
             WHERE t.maTin = ? AND t.maND = ? AND t.trangThai <> 'da_xoa'
             LIMIT 1",
            [$maTin, $maND]
        );
    }

    public function demYeuCauTheoTrangThai(int $maTin, string $trangThai): int
    {
        $dong = $this->fetchOne(
            "SELECT COUNT(*) AS tong FROM YeuCauTraoDoi WHERE maTin = ? AND trangThai = ?",
            [$maTin, $trangThai]
        );
        return (int)($dong['tong'] ?? 0);
    }

    public function danhSachCuaToi(int $maND): array
    {
        return $this->fetchAll(
            "SELECT t.maTin, t.tieuDe, t.hinhThuc, t.gia, t.trangThai, t.lyDoTuChoi, t.lyDoAn, t.ngayDang,
                    m.tenMon, d.tenDanhMuc,
                    (SELECT a.duongDan FROM AnhTin a WHERE a.maTin = t.maTin ORDER BY a.laAnhBia DESC, a.thuTu ASC, a.maAnh ASC LIMIT 1) AS anhBia,
                    (SELECT COUNT(*) FROM YeuCauTraoDoi y WHERE y.maTin = t.maTin AND y.trangThai = 'cho_phan_hoi') AS soYeuCauCho,
                    (SELECT COUNT(*) FROM YeuCauTraoDoi y WHERE y.maTin = t.maTin AND y.trangThai = 'chap_nhan') AS soYeuCauChapNhan
             FROM TinDang t
             LEFT JOIN MonHoc m ON m.maMon = t.maMon
             LEFT JOIN DanhMucVatPham d ON d.maDanhMuc = t.maDanhMuc
             WHERE t.maND = ? AND t.trangThai <> 'da_xoa'
             ORDER BY t.ngayDang DESC, t.maTin DESC",
            [$maND]
        );
    }

    public function xoaMem(int $maTin, int $maND): bool
    {
        $daXoa = $this->execute(
            "UPDATE TinDang
             SET trangThai = 'da_xoa'
             WHERE maTin = ? AND maND = ? AND trangThai IN ('cho_duyet', 'da_duyet', 'tu_choi', 'an')",
            [$maTin, $maND]
        );

        if ($daXoa) {
            $this->execute(
                "UPDATE YeuCauTraoDoi
                 SET trangThai = 'huy'
                 WHERE maTin = ? AND trangThai = 'cho_phan_hoi'",
                [$maTin]
            );
        }

        return $daXoa;
    }

    public function danhSachDaDuyet(int $gioiHan = 20, int $maNDHienTai = 0): array
    {
        $gioiHan = max(1, min(100, $gioiHan));
        $params = [];
        $selectDaLuu = "0 AS daLuu";
        $joinMe = "";

        if ($maNDHienTai > 0) {
            $selectDaLuu = "MAX(CASE WHEN tl_me.maND IS NOT NULL THEN 1 ELSE 0 END) AS daLuu";
            $joinMe = "LEFT JOIN tinluu tl_me ON tl_me.maTin = t.maTin AND tl_me.maND = ?";
            $params[] = $maNDHienTai;
        }

        return $this->fetchAll(
            "SELECT t.maTin, t.tieuDe, t.moTa, t.tinhTrang, t.hinhThuc, t.gia,
                    t.diaDiemGiaoDich, t.ngayDang, t.maDanhMuc, t.maMon,
                    d.tenDanhMuc, m.tenMon, u.hoTen, u.tenHienThi, u.anhDaiDien,
                    COUNT(tl.maND) AS soLuotLuu,
                    $selectDaLuu,
                    (SELECT a.duongDan FROM AnhTin a WHERE a.maTin = t.maTin ORDER BY a.laAnhBia DESC, a.thuTu ASC, a.maAnh ASC LIMIT 1) AS duongDan
             FROM TinDang t
             JOIN NguoiDung u ON u.maND = t.maND
             LEFT JOIN DanhMucVatPham d ON d.maDanhMuc = t.maDanhMuc
             LEFT JOIN MonHoc m ON m.maMon = t.maMon
             LEFT JOIN tinluu tl ON tl.maTin = t.maTin
             $joinMe
             WHERE t.trangThai = 'da_duyet'
             GROUP BY t.maTin, t.tieuDe, t.moTa, t.tinhTrang, t.hinhThuc, t.gia,
                      t.diaDiemGiaoDich, t.ngayDang, t.maDanhMuc, t.maMon,
                      d.tenDanhMuc, m.tenMon, u.hoTen, u.tenHienThi, u.anhDaiDien
             ORDER BY t.ngayDang DESC, t.maTin DESC
             LIMIT $gioiHan",
            $params
        );
    }

    public function thongKeCongKhai(): array
    {
        $tin = $this->fetchOne("SELECT COUNT(*) AS tong FROM TinDang WHERE trangThai = 'da_duyet'");
        $nd = $this->fetchOne("SELECT COUNT(*) AS tong FROM NguoiDung WHERE trangThai = 'hoat_dong'");
        $gd = $this->fetchOne("SELECT COUNT(*) AS tong FROM TinDang WHERE trangThai = 'da_trao_doi'");

        return [
            'tongTin' => (int)($tin['tong'] ?? 0),
            'tongNguoiDung' => (int)($nd['tong'] ?? 0),
            'tongGiaoDich' => (int)($gd['tong'] ?? 0),
        ];
    }

    public function timChiTietCongKhai(int $maTin): ?array
    {
        return $this->fetchOne(
            "SELECT t.*, d.tenDanhMuc, m.tenMon, n.tenNganh,
                    u.hoTen, u.email
             FROM TinDang t
             JOIN NguoiDung u ON u.maND = t.maND
             LEFT JOIN DanhMucVatPham d ON d.maDanhMuc = t.maDanhMuc
             LEFT JOIN MonHoc m ON m.maMon = t.maMon
             LEFT JOIN Nganh n ON n.maNganh = m.maNganh
             WHERE t.maTin = ? AND t.trangThai <> 'da_xoa'
             LIMIT 1",
            [$maTin]
        );
    }

    private function xayDungDieuKienTimKiem(array $boLoc): array
    {
        $where = ["t.trangThai = 'da_duyet'"];
        $params = [];

        if ($boLoc['q'] !== '') {
            $tuKhoa = '%' . addcslashes($boLoc['q'], '%_\\') . '%';
            $where[] = "(t.tieuDe LIKE ? OR t.moTa LIKE ? OR m.tenMon LIKE ? OR d.tenDanhMuc LIKE ?)";
            $params[] = $tuKhoa;
            $params[] = $tuKhoa;
            $params[] = $tuKhoa;
            $params[] = $tuKhoa;
        }

        if ($boLoc['maDanhMuc'] > 0) {
            $where[] = "t.maDanhMuc = ?";
            $params[] = $boLoc['maDanhMuc'];
        }

        if ($boLoc['maNganh'] > 0) {
            $where[] = "m.maNganh = ?";
            $params[] = $boLoc['maNganh'];
        }

        if ($boLoc['maMon'] > 0) {
            $where[] = "t.maMon = ?";
            $params[] = $boLoc['maMon'];
        }

        if ($boLoc['hinhThuc'] !== '') {
            $where[] = "t.hinhThuc = ?";
            $params[] = $boLoc['hinhThuc'];
        }

        if ($boLoc['tinhTrang'] !== '') {
            $where[] = "t.tinhTrang = ?";
            $params[] = $boLoc['tinhTrang'];
        }

        if ($boLoc['giaTu'] !== null) {
            $where[] = "t.hinhThuc = 'ban' AND t.gia >= ?";
            $params[] = $boLoc['giaTu'];
        }

        if ($boLoc['giaDen'] !== null) {
            $where[] = "t.hinhThuc = 'ban' AND t.gia <= ?";
            $params[] = $boLoc['giaDen'];
        }

        return [implode(' AND ', $where), $params];
    }

    public function demKetQuaTimKiem(array $boLoc): int
    {
        [$dieuKien, $params] = $this->xayDungDieuKienTimKiem($boLoc);
        $dong = $this->fetchOne(
            "SELECT COUNT(*) AS tong
             FROM TinDang t
             LEFT JOIN DanhMucVatPham d ON d.maDanhMuc = t.maDanhMuc
             LEFT JOIN MonHoc m ON m.maMon = t.maMon
             WHERE $dieuKien",
            $params
        );
        return (int)($dong['tong'] ?? 0);
    }

    public function timKiemVaLoc(array $boLoc, int $gioiHan, int $viTri): array
    {
        [$dieuKien, $params] = $this->xayDungDieuKienTimKiem($boLoc);

        $sapXepSql = match ($boLoc['sapXep']) {
            'gia_tang' => 't.gia ASC, t.ngayDang DESC, t.maTin DESC',
            'gia_giam' => 't.gia DESC, t.ngayDang DESC, t.maTin DESC',
            'cu_nhat' => 't.ngayDang ASC, t.maTin ASC',
            default => 't.ngayDang DESC, t.maTin DESC',
        };

        $gioiHan = max(1, min(60, $gioiHan));
        $viTri = max(0, $viTri);

        return $this->fetchAll(
            "SELECT t.maTin, t.tieuDe, t.moTa, t.tinhTrang, t.hinhThuc, t.gia,
                    t.diaDiemGiaoDich, t.ngayDang, t.maDanhMuc,
                    d.tenDanhMuc, m.tenMon, u.hoTen,
                    (SELECT a.duongDan FROM AnhTin a WHERE a.maTin = t.maTin ORDER BY a.laAnhBia DESC, a.thuTu ASC, a.maAnh ASC LIMIT 1) AS duongDan
             FROM TinDang t
             JOIN NguoiDung u ON u.maND = t.maND
             LEFT JOIN DanhMucVatPham d ON d.maDanhMuc = t.maDanhMuc
             LEFT JOIN MonHoc m ON m.maMon = t.maMon
             WHERE $dieuKien
             ORDER BY $sapXepSql
             LIMIT $gioiHan OFFSET $viTri",
            $params
        );
    }

    public function toggleLuuTin(int $maND, int $maTin): array
    {
        $daTonTai = $this->fetchOne(
            "SELECT 1 FROM tinluu WHERE maND = ? AND maTin = ? LIMIT 1",
            [$maND, $maTin]
        );

        if ($daTonTai) {
            $this->execute(
                "DELETE FROM tinluu WHERE maND = ? AND maTin = ?",
                [$maND, $maTin]
            );
            $daLuu = false;
        } else {
            $this->execute(
                "INSERT INTO tinluu (maND, maTin) VALUES (?, ?)",
                [$maND, $maTin]
            );
            $daLuu = true;
        }

        $dongDem = $this->fetchOne(
            "SELECT COUNT(*) AS tong FROM tinluu WHERE maTin = ?",
            [$maTin]
        );

        return [
            'daLuu' => $daLuu,
            'soLuotLuu' => (int)($dongDem['tong'] ?? 0),
        ];
    }

    public function danhSachNoiBat(int $gioiHan = 7, int $maNDHienTai = 0): array
    {
        $gioiHan = max(1, min(7, $gioiHan));
        $params = [];
        $selectDaLuu = "0 AS daLuu";
        $joinMe = "";

        if ($maNDHienTai > 0) {
            $selectDaLuu = "MAX(CASE WHEN tl_me.maND IS NOT NULL THEN 1 ELSE 0 END) AS daLuu";
            $joinMe = "LEFT JOIN tinluu tl_me ON tl_me.maTin = t.maTin AND tl_me.maND = ?";
            $params[] = $maNDHienTai;
        }

        return $this->fetchAll(
            "SELECT t.maTin, t.tieuDe, t.moTa, t.tinhTrang, t.hinhThuc, t.gia,
                    t.diaDiemGiaoDich, t.ngayDang, t.maDanhMuc, t.maMon,
                    d.tenDanhMuc, m.tenMon, u.hoTen, u.tenHienThi, u.anhDaiDien,
                    COUNT(tl.maND) AS soLuotLuu,
                    $selectDaLuu,
                    (SELECT a.duongDan FROM AnhTin a WHERE a.maTin = t.maTin ORDER BY a.laAnhBia DESC, a.thuTu ASC, a.maAnh ASC LIMIT 1) AS duongDan
             FROM TinDang t
             JOIN NguoiDung u ON u.maND = t.maND
             LEFT JOIN DanhMucVatPham d ON d.maDanhMuc = t.maDanhMuc
             LEFT JOIN MonHoc m ON m.maMon = t.maMon
             LEFT JOIN tinluu tl ON tl.maTin = t.maTin
             $joinMe
             WHERE t.trangThai = 'da_duyet'
             GROUP BY t.maTin, t.tieuDe, t.moTa, t.tinhTrang, t.hinhThuc, t.gia,
                      t.diaDiemGiaoDich, t.ngayDang, t.maDanhMuc, t.maMon,
                      d.tenDanhMuc, m.tenMon, u.hoTen, u.tenHienThi, u.anhDaiDien
             ORDER BY soLuotLuu DESC, t.ngayDang DESC, t.maTin DESC
             LIMIT $gioiHan",
            $params
        );
    }

    public function danhSachDaLuu(int $maND): array
    {
        return $this->fetchAll(
            "SELECT t.maTin, t.tieuDe, t.moTa, t.tinhTrang, t.hinhThuc, t.gia,
                    t.diaDiemGiaoDich, t.trangThai, t.ngayDang,
                    tl.ngayLuu,
                    d.tenDanhMuc, m.tenMon, u.hoTen, u.tenHienThi, u.anhDaiDien,
                    1 AS daLuu,
                    (SELECT COUNT(*) FROM tinluu tl2 WHERE tl2.maTin = t.maTin) AS soLuotLuu,
                    (SELECT a.duongDan FROM AnhTin a WHERE a.maTin = t.maTin ORDER BY a.laAnhBia DESC, a.thuTu ASC, a.maAnh ASC LIMIT 1) AS duongDan
             FROM tinluu tl
             JOIN TinDang t ON t.maTin = tl.maTin
             JOIN NguoiDung u ON u.maND = t.maND
             LEFT JOIN DanhMucVatPham d ON d.maDanhMuc = t.maDanhMuc
             LEFT JOIN MonHoc m ON m.maMon = t.maMon
             WHERE tl.maND = ? AND t.trangThai <> 'da_xoa'
             ORDER BY tl.ngayLuu DESC, t.maTin DESC",
            [$maND]
        );
    }
}