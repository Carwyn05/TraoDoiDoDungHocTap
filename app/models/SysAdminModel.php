<?php

class SysAdminModel extends Model
{
    public function thongKeHeThong(): array
    {
        return [
            'tongNguoiDung' => (int)$this->db->query("SELECT COUNT(*) FROM NguoiDung")->fetchColumn(),
            'tongVaiTro'    => (int)$this->db->query("SELECT COUNT(*) FROM VaiTro")->fetchColumn(),
            'tongQuyen'     => (int)$this->db->query("SELECT COUNT(*) FROM Quyen")->fetchColumn(),
            'logHoatDong'   => (int)$this->db->query("SELECT COUNT(*) FROM NhatKyHoatDong")->fetchColumn(),
            'logDangNhap'   => (int)$this->db->query("SELECT COUNT(*) FROM NhatKyDangNhap")->fetchColumn(),
            'soBanSaoLuu'   => (int)$this->db->query("SELECT COUNT(*) FROM LichSuSaoLuu WHERE loai = 'sao_luu' AND trangThai = 'thanh_cong'")->fetchColumn(),
        ];
    }

    public function layNhatKyHoatDong(string $tuKhoa = '', string $loai = '', int $gioiHan = 150): array
    {
        $sql = "SELECT * FROM NhatKyHoatDong WHERE 1=1";
        $params = [];

        if ($tuKhoa !== '') {
            $sql .= " AND (tenTaiKhoan LIKE :kw OR noiDung LIKE :kw OR diaChiIP LIKE :kw)";
            $params[':kw'] = '%' . $tuKhoa . '%';
        }
        if ($loai !== '') {
            $sql .= " AND loaiThaoTac = :loai";
            $params[':loai'] = $loai;
        }

        $sql .= " ORDER BY thoiGian DESC, maLog DESC LIMIT " . max(1, min(500, $gioiHan));
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function layNhatKyDangNhap(string $tuKhoa = '', string $ketQua = '', int $gioiHan = 150): array
    {
        $sql = "SELECT * FROM NhatKyDangNhap WHERE 1=1";
        $params = [];

        if ($tuKhoa !== '') {
            $sql .= " AND (tenTaiKhoan LIKE :kw OR diaChiIP LIKE :kw OR lyDo LIKE :kw)";
            $params[':kw'] = '%' . $tuKhoa . '%';
        }
        if ($ketQua !== '') {
            $sql .= " AND ketQua = :kq";
            $params[':kq'] = $ketQua;
        }

        $sql .= " ORDER BY thoiGian DESC, maLog DESC LIMIT " . max(1, min(500, $gioiHan));
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function layDanhSachVaiTro(): array
    {
        $sql = "SELECT vt.*,
                       (SELECT COUNT(*) FROM NguoiDung nd WHERE nd.vaiTro = vt.tenVaiTro) AS soNguoiDung,
                       (SELECT COUNT(*) FROM VaiTro_Quyen vq WHERE vq.maVaiTro = vt.maVaiTro) AS soQuyen
                FROM VaiTro vt
                ORDER BY vt.laHeThong DESC, vt.maVaiTro ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function layTatCaQuyen(): array
    {
        return $this->db->query("SELECT * FROM Quyen ORDER BY nhomChucNang ASC, maQuyen ASC")->fetchAll();
    }

    public function layQuyenTheoVaiTro(): array
    {
        $rows = $this->db->query("SELECT maVaiTro, maQuyen FROM VaiTro_Quyen")->fetchAll();
        $map = [];
        foreach ($rows as $r) {
            $map[(int)$r['maVaiTro']][] = (int)$r['maQuyen'];
        }
        return $map;
    }

    public function taoVaiTro(string $tenVaiTro, string $nhan, string $moTa): bool
    {
        $stmt = $this->db->prepare("INSERT INTO VaiTro (tenVaiTro, nhan, moTa, laHeThong) VALUES (:ten, :nhan, :mota, 0)");
        return $stmt->execute([
            ':ten'  => $tenVaiTro,
            ':nhan' => $nhan,
            ':mota' => $moTa !== '' ? $moTa : null,
        ]);
    }

    public function xoaVaiTro(int $maVaiTro): bool
    {
        $stmt = $this->db->prepare("SELECT tenVaiTro, laHeThong FROM VaiTro WHERE maVaiTro = :id");
        $stmt->execute([':id' => $maVaiTro]);
        $vt = $stmt->fetch();
        if (!$vt || (int)$vt['laHeThong'] === 1) {
            return false;
        }

        $stmtDem = $this->db->prepare("SELECT COUNT(*) FROM NguoiDung WHERE vaiTro = :ten");
        $stmtDem->execute([':ten' => $vt['tenVaiTro']]);
        if ((int)$stmtDem->fetchColumn() > 0) {
            return false;
        }

        $del = $this->db->prepare("DELETE FROM VaiTro WHERE maVaiTro = :id AND laHeThong = 0");
        return $del->execute([':id' => $maVaiTro]);
    }

    public function capNhatQuyenVaiTro(int $maVaiTro, array $danhSachMaQuyen): bool
    {
        $this->db->beginTransaction();
        try {
            $del = $this->db->prepare("DELETE FROM VaiTro_Quyen WHERE maVaiTro = :id");
            $del->execute([':id' => $maVaiTro]);

            if (!empty($danhSachMaQuyen)) {
                $ins = $this->db->prepare("INSERT INTO VaiTro_Quyen (maVaiTro, maQuyen) VALUES (:vt, :q)");
                foreach ($danhSachMaQuyen as $maQuyen) {
                    $qId = (int)$maQuyen;
                    if ($qId > 0) {
                        $ins->execute([':vt' => $maVaiTro, ':q' => $qId]);
                    }
                }
            }
            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function layDanhSachTaiKhoan(string $tuKhoa = '', string $vaiTro = ''): array
    {
        $sql = "SELECT nd.maND, nd.hoTen, nd.email, nd.vaiTro, nd.trangThai, nd.ngayTao, vt.nhan AS tenVaiTro
                FROM NguoiDung nd
                LEFT JOIN VaiTro vt ON vt.tenVaiTro = nd.vaiTro
                WHERE 1=1";
        $params = [];
        if ($tuKhoa !== '') {
            $sql .= " AND (nd.hoTen LIKE :kw OR nd.email LIKE :kw)";
            $params[':kw'] = '%' . $tuKhoa . '%';
        }
        if ($vaiTro !== '') {
            $sql .= " AND nd.vaiTro = :vt";
            $params[':vt'] = $vaiTro;
        }
        $sql .= " ORDER BY FIELD(nd.vaiTro, 'system_admin', 'admin', 'sinh_vien'), nd.maND ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function ganVaiTroNguoiDung(int $maND, string $vaiTroMoi): bool
    {
        $chk = $this->db->prepare("SELECT COUNT(*) FROM VaiTro WHERE tenVaiTro = :vt");
        $chk->execute([':vt' => $vaiTroMoi]);
        if ((int)$chk->fetchColumn() === 0) {
            return false;
        }

        $stmt = $this->db->prepare("UPDATE NguoiDung SET vaiTro = :vt WHERE maND = :id");
        return $stmt->execute([':vt' => $vaiTroMoi, ':id' => $maND]);
    }

    public function layTatCaCauHinh(): array
    {
        return $this->db->query("SELECT * FROM CauHinh ORDER BY khoa ASC")->fetchAll();
    }

    public function luuCauHinh(array $duLieu, int $maNDCapNhat): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO CauHinh (khoa, giaTri, maNDCapNhat)
             VALUES (:khoa, :giaTri, :maND)
             ON DUPLICATE KEY UPDATE giaTri = VALUES(giaTri), maNDCapNhat = VALUES(maNDCapNhat)"
        );
        foreach ($duLieu as $khoa => $giaTri) {
            $stmt->execute([
                ':khoa'   => (string)$khoa,
                ':giaTri' => trim((string)$giaTri),
                ':maND'   => $maNDCapNhat,
            ]);
        }
    }

    public function layLichSuSaoLuu(): array
    {
        return $this->db->query("SELECT * FROM LichSuSaoLuu ORDER BY thoiGian DESC, maSL DESC LIMIT 50")->fetchAll();
    }

    public function ghiLichSuSaoLuu(string $loai, string $tenFile, int $kichThuoc, int $maND, string $email, string $trangThai, string $ghiChu): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO LichSuSaoLuu (loai, tenFile, kichThuoc, maND, tenTaiKhoan, trangThai, ghiChu)
             VALUES (:loai, :file, :size, :maND, :email, :tt, :note)"
        );
        $stmt->execute([
            ':loai'  => $loai,
            ':file'  => $tenFile,
            ':size'  => $kichThuoc,
            ':maND'  => $maND,
            ':email' => $email,
            ':tt'    => $trangThai,
            ':note'  => $ghiChu,
        ]);
    }
}