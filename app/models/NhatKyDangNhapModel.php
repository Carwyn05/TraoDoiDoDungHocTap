<?php

class NhatKyDangNhapModel extends Model
{
    protected string $table = 'NhatKyDangNhap';
    protected string $primaryKey = 'maLog';

    public function ghi(?int $maND, string $tenTaiKhoan, string $hanhDong, string $phuongThuc, string $ketQua, ?string $lyDo = null): void
    {
        $this->execute(
            "INSERT INTO NhatKyDangNhap (maND, tenTaiKhoan, hanhDong, phuongThuc, ketQua, lyDo, diaChiIP, userAgent) VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $maND,
                mb_substr($tenTaiKhoan, 0, 100, 'UTF-8'),
                $hanhDong,
                $phuongThuc,
                $ketQua,
                $lyDo !== null ? mb_substr($lyDo, 0, 150, 'UTF-8') : null,
                $_SERVER['REMOTE_ADDR'] ?? null,
                mb_substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255, 'UTF-8'),
            ]
        );
    }

    public function demThatBaiGanDay(string $tenTaiKhoan, int $phut = 15): int
    {
        return (int)$this->fetchValue(
            "SELECT COUNT(*) FROM NhatKyDangNhap WHERE tenTaiKhoan = ? AND hanhDong = 'dang_nhap' AND ketQua = 'that_bai' AND thoiGian >= (NOW() - INTERVAL ? MINUTE)",
            [$tenTaiKhoan, $phut]
        );
    }
}