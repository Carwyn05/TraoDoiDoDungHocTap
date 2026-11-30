<?php

class UserModel extends Model
{
    protected string $table = 'NguoiDung';
    protected string $primaryKey = 'maND';

    public function findByEmail(string $email): ?array
    {
        return $this->fetchOne("SELECT * FROM NguoiDung WHERE email = ? LIMIT 1", [$email]);
    }

    public function capNhatLanDangNhapCuoi(int $maND): void
    {
        $this->execute("UPDATE NguoiDung SET lanDangNhapCuoi = NOW() WHERE maND = ?", [$maND]);
    }
}