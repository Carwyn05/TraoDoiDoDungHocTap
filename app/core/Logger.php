<?php

class Logger
{
    public static function log(string $loaiThaoTac, string $noiDung, string $ketQua = 'thanh_cong'): void
    {
        try {
            $db = Database::getConnection();
            $maND        = $_SESSION['user']['maND']   ?? null;
            $tenTaiKhoan = $_SESSION['user']['email']  ?? 'khach';
            $vaiTro      = $_SESSION['user']['vaiTro'] ?? 'khach';
            $diaChiIP    = $_SERVER['REMOTE_ADDR']     ?? null;

            $noiDung = mb_substr($noiDung, 0, 500, 'UTF-8');

            $sql = "INSERT INTO NhatKyHoatDong 
                        (maND, tenTaiKhoan, vaiTro, loaiThaoTac, noiDung, ketQua, diaChiIP) 
                    VALUES 
                        (:maND, :tenTaiKhoan, :vaiTro, :loaiThaoTac, :noiDung, :ketQua, :diaChiIP)";

            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':maND'        => $maND,
                ':tenTaiKhoan' => $tenTaiKhoan,
                ':vaiTro'      => $vaiTro,
                ':loaiThaoTac' => $loaiThaoTac,
                ':noiDung'     => $noiDung,
                ':ketQua'      => $ketQua,
                ':diaChiIP'    => $diaChiIP,
            ]);
        } catch (Throwable $e) {
            error_log("Lỗi ghi NhatKyHoatDong: " . $e->getMessage());
        }
    }
}