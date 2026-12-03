<?php

class Upload
{
    public const TOI_DA_ANH = 5;
    public const TOI_DA_BYTE = 3145728;

    private const LOAI_CHO_PHEP = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    public static function kiemTra(string $truong, int $daCo = 0): array
    {
        $danhSach = self::docDanhSach($truong);

        if ($daCo + count($danhSach) > self::TOI_DA_ANH) {
            return ['loi' => ['Mỗi tin chỉ được đăng tối đa ' . self::TOI_DA_ANH . ' ảnh.'], 'hopLe' => []];
        }

        $loi = [];
        $hopLe = [];
        foreach ($danhSach as $file) {
            [$thongBao, $duoiFile] = self::phanTich($file);
            if ($thongBao !== null) {
                $loi[] = $file['name'] . ': ' . $thongBao;
                continue;
            }
            $file['duoiFile'] = $duoiFile;
            $hopLe[] = $file;
        }

        return ['loi' => $loi, 'hopLe' => $hopLe];
    }

    public static function luu(array $hopLe): array
    {
        $duongDan = [];
        foreach ($hopLe as $file) {
            $tenMoi = bin2hex(random_bytes(16)) . '.' . $file['duoiFile'];
            if (move_uploaded_file($file['tmp_name'], self::thuMuc() . $tenMoi)) {
                $duongDan[] = 'uploads/' . $tenMoi;
            }
        }
        return $duongDan;
    }

    public static function xoa(string $duongDan): void
    {
        if (strpos($duongDan, 'uploads/') !== 0) {
            return;
        }
        $dayDu = self::thuMuc() . basename($duongDan);
        if (is_file($dayDu)) {
            unlink($dayDu);
        }
    }

    private static function thuMuc(): string
    {
        $goc = defined('UPLOAD_DIR') ? UPLOAD_DIR : dirname(__DIR__, 2) . '/public/uploads/';
        return rtrim($goc, '/\\') . DIRECTORY_SEPARATOR;
    }

    private static function docDanhSach(string $truong): array
    {
        if (empty($_FILES[$truong])) {
            return [];
        }

        $f = $_FILES[$truong];
        if (!is_array($f['name'])) {
            foreach (['name', 'tmp_name', 'error', 'size'] as $khoa) {
                $f[$khoa] = [$f[$khoa]];
            }
        }

        $danhSach = [];
        foreach ($f['name'] as $i => $ten) {
            if ($f['error'][$i] === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $danhSach[] = [
                'name' => (string)$ten,
                'tmp_name' => $f['tmp_name'][$i],
                'error' => $f['error'][$i],
                'size' => (int)$f['size'][$i],
            ];
        }
        return $danhSach;
    }

    private static function phanTich(array $file): array
    {
        $loiUpload = [
            UPLOAD_ERR_INI_SIZE => 'Ảnh vượt quá dung lượng cho phép.',
            UPLOAD_ERR_FORM_SIZE => 'Ảnh vượt quá dung lượng cho phép.',
            UPLOAD_ERR_PARTIAL => 'Ảnh tải lên chưa hoàn chỉnh, vui lòng thử lại.',
        ];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return [$loiUpload[$file['error']] ?? 'Không thể tải ảnh lên, vui lòng thử lại.', null];
        }

        if ($file['size'] > self::TOI_DA_BYTE) {
            return ['Ảnh vượt quá 3 MB.', null];
        }

        if (!is_uploaded_file($file['tmp_name'])) {
            return ['Tệp tải lên không hợp lệ.', null];
        }

        $loai = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset(self::LOAI_CHO_PHEP[$loai]) || @getimagesize($file['tmp_name']) === false) {
            return ['Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.', null];
        }

        return [null, self::LOAI_CHO_PHEP[$loai]];
    }
}