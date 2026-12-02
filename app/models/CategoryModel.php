<?php

class CategoryModel extends Model
{
    protected string $table = 'DanhMucVatPham';
    protected string $primaryKey = 'maDanhMuc';

    public function danhSachDanhMuc(): array
    {
        return $this->fetchAll("SELECT maDanhMuc, tenDanhMuc, moTa FROM DanhMucVatPham ORDER BY tenDanhMuc");
    }

    public function danhSachNganh(): array
    {
        return $this->fetchAll("SELECT maNganh, tenNganh FROM Nganh ORDER BY maNganh");
    }

    public function danhSachMonHoc(?int $maNganh = null): array
    {
        if ($maNganh === null) {
            return $this->fetchAll("SELECT maMon, tenMon, maNganh FROM MonHoc ORDER BY tenMon");
        }
        return $this->fetchAll("SELECT maMon, tenMon, maNganh FROM MonHoc WHERE maNganh = ? ORDER BY tenMon", [$maNganh]);
    }

    public function monHocThuocNganh(int $maMon, int $maNganh): bool
    {
        return (int)$this->fetchValue("SELECT COUNT(*) FROM MonHoc WHERE maMon = ? AND maNganh = ?", [$maMon, $maNganh]) > 0;
    }

    public function danhMucTonTai(int $maDanhMuc): bool
    {
        return (int)$this->fetchValue("SELECT COUNT(*) FROM DanhMucVatPham WHERE maDanhMuc = ?", [$maDanhMuc]) > 0;
    }
}