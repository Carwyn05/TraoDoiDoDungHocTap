<?php

class AdminModel extends Model
{
    public function thongKeTongQuan(): array
    {
        $tin = $this->fetchOne(
            "SELECT
                COUNT(*) AS tongTin,
                SUM(trangThai = 'cho_duyet') AS choDuyet,
                SUM(trangThai = 'da_duyet') AS daDuyet,
                SUM(trangThai = 'da_trao_doi') AS daTraoDoi,
                SUM(trangThai IN ('tu_choi', 'an')) AS biTuChoiHoacAn
             FROM TinDang
             WHERE trangThai <> 'da_xoa'"
        );

        $nd = $this->fetchOne(
            "SELECT
                COUNT(*) AS tongNguoiDung,
                SUM(trangThai = 'hoat_dong') AS hoatDong,
                SUM(trangThai = 'khoa') AS biKhoa
             FROM NguoiDung"
        );

        $bc = $this->fetchOne(
            "SELECT
                COUNT(*) AS tongBaoCao,
                SUM(trangThai = 'cho_xu_ly') AS choXuLy
             FROM BaoCao"
        );

        $gd = $this->fetchOne(
            "SELECT
                COUNT(*) AS tongGiaoDich,
                COALESCE(SUM(soTien), 0) AS tongGiaTri
             FROM GiaoDich
             WHERE trangThai = 'da_thanh_toan'"
        );

        return [
            'tongTin' => (int)($tin['tongTin'] ?? 0),
            'choDuyet' => (int)($tin['choDuyet'] ?? 0),
            'daDuyet' => (int)($tin['daDuyet'] ?? 0),
            'daTraoDoi' => (int)($tin['daTraoDoi'] ?? 0),
            'biTuChoiHoacAn' => (int)($tin['biTuChoiHoacAn'] ?? 0),
            'tongNguoiDung' => (int)($nd['tongNguoiDung'] ?? 0),
            'hoatDong' => (int)($nd['hoatDong'] ?? 0),
            'biKhoa' => (int)($nd['biKhoa'] ?? 0),
            'tongBaoCao' => (int)($bc['tongBaoCao'] ?? 0),
            'bcChoXuLy' => (int)($bc['choXuLy'] ?? 0),
            'tongGiaoDich' => (int)($gd['tongGiaoDich'] ?? 0),
            'tongGiaTri' => (float)($gd['tongGiaTri'] ?? 0),
        ];
    }

    public function danhSachTinQuanTri(string $trangThai = '', string $tuKhoa = ''): array
    {
        $where = ["t.trangThai <> 'da_xoa'"];
        $params = [];

        if ($trangThai !== '') {
            $where[] = 't.trangThai = ?';
            $params[] = $trangThai;
        }
        if ($tuKhoa !== '') {
            $like = '%' . addcslashes($tuKhoa, '%_\\') . '%';
            $where[] = '(t.tieuDe LIKE ? OR u.hoTen LIKE ? OR u.email LIKE ?)';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $dk = implode(' AND ', $where);
        return $this->fetchAll(
            "SELECT t.*, u.hoTen AS tenNguoiDang, u.email AS emailNguoiDang,
                    d.tenDanhMuc, m.tenMon, kd.hoTen AS tenNguoiDuyet,
                    (SELECT a.duongDan FROM AnhTin a WHERE a.maTin = t.maTin ORDER BY a.laAnhBia DESC, a.thuTu ASC, a.maAnh ASC LIMIT 1) AS anhBia
             FROM TinDang t
             JOIN NguoiDung u ON u.maND = t.maND
             LEFT JOIN DanhMucVatPham d ON d.maDanhMuc = t.maDanhMuc
             LEFT JOIN MonHoc m ON m.maMon = t.maMon
             LEFT JOIN NguoiDung kd ON kd.maND = t.maNDKiemDuyet
             WHERE $dk
             ORDER BY FIELD(t.trangThai, 'cho_duyet', 'da_duyet', 'da_trao_doi', 'an', 'tu_choi'), t.ngayDang DESC",
            $params
        );
    }

    public function timTinQuanTri(int $maTin): ?array
    {
        return $this->fetchOne(
            "SELECT * FROM TinDang WHERE maTin = ? AND trangThai <> 'da_xoa' LIMIT 1",
            [$maTin]
        );
    }

    public function duyetTin(int $maTin, int $maAdmin): bool
    {
        return $this->execute(
            "UPDATE TinDang
             SET trangThai = 'da_duyet', lyDoTuChoi = NULL, lyDoAn = NULL,
                 maNDKiemDuyet = ?, ngayKiemDuyet = NOW()
             WHERE maTin = ?",
            [$maAdmin, $maTin]
        );
    }

    public function tuChoiTin(int $maTin, string $lyDo, int $maAdmin): bool
    {
        return $this->execute(
            "UPDATE TinDang
             SET trangThai = 'tu_choi', lyDoTuChoi = ?, maNDKiemDuyet = ?, ngayKiemDuyet = NOW()
             WHERE maTin = ?",
            [$lyDo, $maAdmin, $maTin]
        );
    }

    public function anTin(int $maTin, string $lyDo, int $maAdmin): bool
    {
        return $this->execute(
            "UPDATE TinDang
             SET trangThai = 'an', lyDoAn = ?, maNDKiemDuyet = ?, ngayKiemDuyet = NOW()
             WHERE maTin = ?",
            [$lyDo, $maAdmin, $maTin]
        );
    }

    public function xoaTinQuanTri(int $maTin, int $maAdmin): bool
    {
        $this->execute(
            "UPDATE YeuCauTraoDoi
             SET trangThai = 'da_huy', lyDoPhanHoi = 'Tin đăng đã bị quản trị viên gỡ bỏ.', ngayPhanHoi = NOW()
             WHERE maTin = ? AND trangThai IN ('cho_phan_hoi', 'chap_nhan')",
            [$maTin]
        );

        return $this->execute(
            "UPDATE TinDang
             SET trangThai = 'da_xoa', maNDKiemDuyet = ?, ngayKiemDuyet = NOW()
             WHERE maTin = ?",
            [$maAdmin, $maTin]
        );
    }

    public function danhSachNguoiDung(string $tuKhoa = '', string $trangThai = ''): array
    {
        $where = ['1=1'];
        $params = [];

        if ($trangThai !== '') {
            $where[] = 'nd.trangThai = ?';
            $params[] = $trangThai;
        }
        if ($tuKhoa !== '') {
            $like = '%' . addcslashes($tuKhoa, '%_\\') . '%';
            $where[] = '(nd.hoTen LIKE ? OR nd.email LIKE ? OR nd.sdt LIKE ?)';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $dk = implode(' AND ', $where);
        return $this->fetchAll(
            "SELECT nd.*, vt.nhan AS tenVaiTro, nk.hoTen AS tenNguoiKhoa,
                    (SELECT COUNT(*) FROM TinDang t WHERE t.maND = nd.maND AND t.trangThai <> 'da_xoa') AS soTinDang
             FROM NguoiDung nd
             LEFT JOIN VaiTro vt ON vt.tenVaiTro = nd.vaiTro
             LEFT JOIN NguoiDung nk ON nk.maND = nd.maNDKhoa
             WHERE $dk
             ORDER BY nd.ngayTao DESC",
            $params
        );
    }

    public function timNguoiDung(int $maND): ?array
    {
        return $this->fetchOne("SELECT * FROM NguoiDung WHERE maND = ? LIMIT 1", [$maND]);
    }

    public function khoaTaiKhoan(int $maND, string $lyDo, int $maAdmin): bool
    {
        return $this->execute(
            "UPDATE NguoiDung
             SET trangThai = 'khoa', lyDoKhoa = ?, ngayKhoa = NOW(), maNDKhoa = ?
             WHERE maND = ?",
            [$lyDo, $maAdmin, $maND]
        );
    }

    public function moKhoaTaiKhoan(int $maND): bool
    {
        return $this->execute(
            "UPDATE NguoiDung
             SET trangThai = 'hoat_dong', lyDoKhoa = NULL, ngayKhoa = NULL, maNDKhoa = NULL
             WHERE maND = ?",
            [$maND]
        );
    }

    public function themDanhMuc(string $tenDanhMuc, ?string $moTa): bool
    {
        return $this->execute(
            "INSERT INTO DanhMucVatPham (tenDanhMuc, moTa) VALUES (?, ?)",
            [$tenDanhMuc, $moTa !== '' ? $moTa : null]
        );
    }

    public function xoaDanhMuc(int $maDanhMuc): bool
    {
        $dung = $this->fetchOne("SELECT COUNT(*) AS tong FROM TinDang WHERE maDanhMuc = ?", [$maDanhMuc]);
        if ((int)($dung['tong'] ?? 0) > 0) {
            return false;
        }
        return $this->execute("DELETE FROM DanhMucVatPham WHERE maDanhMuc = ?", [$maDanhMuc]);
    }

    public function themNganh(string $tenNganh): bool
    {
        return $this->execute("INSERT INTO Nganh (tenNganh) VALUES (?)", [$tenNganh]);
    }

    public function xoaNganh(int $maNganh): bool
    {
        $dung = $this->fetchOne("SELECT COUNT(*) AS tong FROM MonHoc WHERE maNganh = ?", [$maNganh]);
        if ((int)($dung['tong'] ?? 0) > 0) {
            return false;
        }
        return $this->execute("DELETE FROM Nganh WHERE maNganh = ?", [$maNganh]);
    }

    public function themMonHoc(string $tenMon, int $maNganh): bool
    {
        return $this->execute("INSERT INTO MonHoc (tenMon, maNganh) VALUES (?, ?)", [$tenMon, $maNganh]);
    }

    public function xoaMonHoc(int $maMon): bool
    {
        $dung = $this->fetchOne("SELECT COUNT(*) AS tong FROM TinDang WHERE maMon = ?", [$maMon]);
        if ((int)($dung['tong'] ?? 0) > 0) {
            return false;
        }
        return $this->execute("DELETE FROM MonHoc WHERE maMon = ?", [$maMon]);
    }

    public function danhSachGiaoDich(): array
    {
        return $this->fetchAll(
            "SELECT gd.*, t.tieuDe, t.hinhThuc,
                    mua.hoTen AS tenNguoiMua, mua.email AS emailNguoiMua,
                    ban.hoTen AS tenNguoiBan, ban.email AS emailNguoiBan
             FROM GiaoDich gd
             JOIN TinDang t ON t.maTin = gd.maTin
             JOIN NguoiDung mua ON mua.maND = gd.maNguoiMua
             JOIN NguoiDung ban ON ban.maND = gd.maNguoiBan
             ORDER BY gd.ngayThanhToan DESC"
        );
    }
}