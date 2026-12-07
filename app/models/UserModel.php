<?php

class UserModel extends Model
{
    protected string $table = 'NguoiDung';
    protected string $primaryKey = 'maND';

    public function findByEmail(string $email): ?array
    {
        return $this->fetchOne("SELECT * FROM NguoiDung WHERE email = ? LIMIT 1", [$email]);
    }

    public function findByGoogleId(string $googleId): ?array
    {
        return $this->fetchOne("SELECT * FROM NguoiDung WHERE googleId = ? LIMIT 1", [$googleId]);
    }

    public function timHoacTaoTuGoogle(array $googleUser): array
    {
        $googleId = (string)$googleUser['sub'];
        $email = strtolower(trim((string)$googleUser['email']));
        $hoTen = trim((string)($googleUser['name'] ?? 'Sinh viên'));
        $anhDaiDien = !empty($googleUser['picture']) ? (string)$googleUser['picture'] : null;

        // 1. Tìm theo googleId trước
        $user = $this->findByGoogleId($googleId);
        if ($user) {
            $this->execute(
                "UPDATE NguoiDung SET anhDaiDien = COALESCE(?, anhDaiDien), lanDangNhapCuoi = NOW() WHERE maND = ?",
                [$anhDaiDien, (int)$user['maND']]
            );
            return $this->findByEmail($user['email']) ?? $user;
        }

        // 2. Nếu email đã tồn tại trong hệ thống (ví dụ admin/sinh viên cũ), liên kết googleId
        $user = $this->findByEmail($email);
        if ($user) {
            $this->execute(
                "UPDATE NguoiDung SET googleId = ?, anhDaiDien = COALESCE(?, anhDaiDien), lanDangNhapCuoi = NOW() WHERE maND = ?",
                [$googleId, $anhDaiDien, (int)$user['maND']]
            );
            return $this->findByEmail($email) ?? $user;
        }

        // 3. Tạo tài khoản sinh viên mới (chưa thiết lập hồ sơ -> daThietLapHoSo = 0)
        $this->execute(
            "INSERT INTO NguoiDung (hoTen, email, googleId, anhDaiDien, vaiTro, daThietLapHoSo, trangThai, lanDangNhapCuoi)
             VALUES (?, ?, ?, ?, 'sinh_vien', 0, 'hoat_dong', NOW())",
            [$hoTen !== '' ? $hoTen : 'Sinh viên', $email, $googleId, $anhDaiDien]
        );

        return $this->findByEmail($email);
    }

    public function capNhatLanDangNhapCuoi(int $maND): void
    {
        $this->execute("UPDATE NguoiDung SET lanDangNhapCuoi = NOW() WHERE maND = ?", [$maND]);
    }

    public function capNhatHoSo(int $maND, array $form, bool $danhDauDaThietLap = false): void
    {
        $data = [
            'hoTen' => $form['hoTen'],
            'tenHienThi' => $form['tenHienThi'],
            'truong' => $form['truong'],
            'sdt' => $form['sdt'],
        ];
        if ($danhDauDaThietLap) {
            $data['daThietLapHoSo'] = 1;
        }
        $this->update($maND, $data);
    }
}