<?php

class HomeController extends Controller
{
    public function index(): void
    {
        $postModel = new PostModel();
        $categoryModel = new CategoryModel();

        $posts = $postModel->danhSachDaDuyet(24);
        $categories = $categoryModel->danhSachDanhMuc();
        $thongKe = $postModel->thongKeCongKhai();

        $this->view('home/index', compact('posts', 'categories', 'thongKe'));
    }

    public function detail(string $id = ''): void
    {
        $maTin = ctype_digit($id) ? (int)$id : 0;
        if ($maTin <= 0) {
            $_SESSION['flash_error'] = 'Tin đăng không hợp lệ.';
            $this->redirect('/');
        }

        $postModel = new PostModel();
        $tin = $postModel->timChiTietCongKhai($maTin);

        if (!$tin) {
            $_SESSION['flash_error'] = 'Tin đăng không tồn tại hoặc đã bị xóa.';
            $this->redirect('/');
        }

        $nguoiDung = current_user();
        $maNDHienTai = $nguoiDung ? (int)$nguoiDung['maND'] : 0;
        $laChuTin = $maNDHienTai > 0 && $maNDHienTai === (int)$tin['maND'];
        $laQuanTri = Controller::hasPermission('tin.duyet');

        $congKhai = in_array($tin['trangThai'], ['da_duyet', 'da_trao_doi'], true);
        if (!$congKhai && !$laChuTin && !$laQuanTri) {
            $_SESSION['flash_error'] = 'Tin đăng này hiện chưa được công khai.';
            $this->redirect('/');
        }

        $danhSachAnh = $postModel->anhCuaTin($maTin);

        $this->view('home/detail', [
            'tin' => $tin,
            'danhSachAnh' => $danhSachAnh,
            'laChuTin' => $laChuTin,
            'daDangNhap' => $nguoiDung !== null,
        ]);
    }
}