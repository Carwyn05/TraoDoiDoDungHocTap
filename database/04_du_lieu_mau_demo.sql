-- =====================================================================
--  TÙY CHỌN: dữ liệu mẫu để demo/thuyết trình và thử các màn hình thống kê, báo cáo, nhật ký.
--  Chạy SAU 02_du_lieu_khoi_tao.sql, CHỈ CHẠY 1 LẦN. Không dùng cho dữ liệu thật.
--  Tài khoản Google mẫu không có mật khẩu (đăng nhập bằng Google); một tài khoản đang bị khóa.
-- =====================================================================
USE TestDB ;
SET NAMES utf8mb4;

SET @admin = (SELECT maND FROM NguoiDung WHERE email = 'admin@example.com');
SET @sv    = (SELECT maND FROM NguoiDung WHERE email = 'sinhvien@example.com');
SET @sa    = (SELECT maND FROM NguoiDung WHERE email = 'sysadmin@example.com');

-- ---------- Người dùng đăng nhập Google ----------
INSERT INTO NguoiDung (hoTen, email, googleId, anhDaiDien, sdt, tenHienThi, truong, daThietLapHoSo, vaiTro, ngayTao, lanDangNhapCuoi)
VALUES ('Lê Minh Anh', 'minhanh.21cntt@gmail.com', 'g-100000000000000001', NULL, '0905111222', 'Minh Anh', 'ĐH Sư phạm - ĐHĐN', 1, 'sinh_vien', NOW() - INTERVAL 20 DAY, NOW() - INTERVAL 1 DAY);
SET @u1 = LAST_INSERT_ID();
INSERT INTO NguoiDung (hoTen, email, googleId, sdt, tenHienThi, truong, daThietLapHoSo, vaiTro, ngayTao, lanDangNhapCuoi)
VALUES ('Phạm Quốc Bảo', 'quocbao.toan@gmail.com', 'g-100000000000000002', '0935333444', 'Quốc Bảo', 'ĐH Sư phạm - ĐHĐN', 1, 'sinh_vien', NOW() - INTERVAL 12 DAY, NOW() - INTERVAL 2 DAY);
SET @u2 = LAST_INSERT_ID();
INSERT INTO NguoiDung (hoTen, email, googleId, daThietLapHoSo, vaiTro, ngayTao, lanDangNhapCuoi)   -- mới đăng nhập lần đầu, chưa thiết lập hồ sơ
VALUES ('Võ Thu Hà', 'thuha.sv@gmail.com', 'g-100000000000000003', 0, 'sinh_vien', NOW() - INTERVAL 1 DAY, NOW() - INTERVAL 1 DAY);
SET @u3 = LAST_INSERT_ID();
INSERT INTO NguoiDung (hoTen, email, googleId, sdt, tenHienThi, truong, daThietLapHoSo, vaiTro, ngayTao, trangThai, lyDoKhoa, ngayKhoa, maNDKhoa)
VALUES ('Đặng Hải Yến', 'haiyen.fake@gmail.com', 'g-100000000000000004', '0988555666', 'Hải Yến', 'ĐH Sư phạm - ĐHĐN', 1, 'sinh_vien', NOW() - INTERVAL 6 DAY, 'khoa', 'Đăng tin có dấu hiệu lừa đảo', NOW() - INTERVAL 2 DAY, @admin);
SET @u4 = LAST_INSERT_ID();

-- ---------- Tin đăng (đủ các trạng thái) ----------
INSERT INTO TinDang (tieuDe, moTa, tinhTrang, hinhThuc, gia, diaDiemGiaoDich, ngayDang, trangThai, maND, maMon, maDanhMuc, maNDKiemDuyet, ngayKiemDuyet)
VALUES ('Giáo trình Giải tích 1', 'Giáo trình còn mới 90%, có ghi chú bút chì.', 'Còn 90%', 'ban', 50000, 'Thư viện trường', NOW() - INTERVAL 10 DAY, 'da_duyet', @u1,
        (SELECT maMon FROM MonHoc WHERE tenMon='Giải tích 1'), (SELECT maDanhMuc FROM DanhMucVatPham WHERE tenDanhMuc='Giáo trình'), @admin, NOW() - INTERVAL 10 DAY);
SET @t1 = LAST_INSERT_ID();
INSERT INTO TinDang (tieuDe, moTa, tinhTrang, hinhThuc, gia, diaDiemGiaoDich, ngayDang, trangThai, maND, maMon, maDanhMuc, maNDKiemDuyet, ngayKiemDuyet)
VALUES ('Bộ dụng cụ vẽ kỹ thuật', 'Thước, compa, êke dùng 1 học kỳ.', 'Mới 95%', 'ban', 120000, 'Cổng KTX', NOW() - INTERVAL 8 DAY, 'da_duyet', @u2,
        (SELECT maMon FROM MonHoc WHERE tenMon='Đồ dùng học tập chung'), (SELECT maDanhMuc FROM DanhMucVatPham WHERE tenDanhMuc='Dụng cụ học tập'), @admin, NOW() - INTERVAL 8 DAY);
SET @t2 = LAST_INSERT_ID();
INSERT INTO TinDang (tieuDe, moTa, tinhTrang, hinhThuc, gia, diaDiemGiaoDich, ngayDang, trangThai, maND, maMon, maDanhMuc, maNDKiemDuyet, ngayKiemDuyet)
VALUES ('Giáo trình Lập trình web', 'Tặng bạn nào cần học môn Lập trình web.', 'Còn mới', 'tang', 0, 'Khoa Toán - Tin', NOW() - INTERVAL 7 DAY, 'da_duyet', @sv,
        (SELECT maMon FROM MonHoc WHERE tenMon='Lập trình web'), (SELECT maDanhMuc FROM DanhMucVatPham WHERE tenDanhMuc='Giáo trình'), @admin, NOW() - INTERVAL 7 DAY);
SET @t3 = LAST_INSERT_ID();
INSERT INTO TinDang (tieuDe, moTa, tinhTrang, hinhThuc, gia, diaDiemGiaoDich, ngayDang, trangThai, maND, maMon, maDanhMuc)
VALUES ('Máy tính Casio fx-580', 'Dùng 1 năm, còn tốt.', 'Tốt', 'trao_doi', 0, 'Căn tin', NOW() - INTERVAL 1 DAY, 'cho_duyet', @u1,
        (SELECT maMon FROM MonHoc WHERE tenMon='Đồ dùng học tập chung'), (SELECT maDanhMuc FROM DanhMucVatPham WHERE tenDanhMuc='Dụng cụ học tập'));
SET @t4 = LAST_INSERT_ID();
INSERT INTO TinDang (tieuDe, moTa, tinhTrang, hinhThuc, gia, ngayDang, trangThai, lyDoTuChoi, maND, maMon, maDanhMuc, maNDKiemDuyet, ngayKiemDuyet)
VALUES ('Đề cương Tâm lý học đại cương', 'Đề cương tự soạn.', NULL, 'tang', 0, NOW() - INTERVAL 5 DAY, 'tu_choi', 'Thiếu thông tin tình trạng và địa điểm giao dịch', @u2,
        (SELECT maMon FROM MonHoc WHERE tenMon='Tâm lý học đại cương'), (SELECT maDanhMuc FROM DanhMucVatPham WHERE tenDanhMuc='Tài liệu'), @admin, NOW() - INTERVAL 5 DAY);
SET @t5 = LAST_INSERT_ID();
INSERT INTO TinDang (tieuDe, moTa, tinhTrang, hinhThuc, gia, diaDiemGiaoDich, ngayDang, trangThai, maND, maMon, maDanhMuc, maNDKiemDuyet, ngayKiemDuyet)
VALUES ('Sách Vật lý đại cương tập 1', 'Đã trao đổi xong.', 'Còn 80%', 'ban', 40000, 'Thư viện trường', NOW() - INTERVAL 15 DAY, 'da_trao_doi', @sv,
        (SELECT maMon FROM MonHoc WHERE tenMon='Vật lý đại cương'), (SELECT maDanhMuc FROM DanhMucVatPham WHERE tenDanhMuc='Giáo trình'), @admin, NOW() - INTERVAL 15 DAY);
SET @t6 = LAST_INSERT_ID();
INSERT INTO TinDang (tieuDe, moTa, tinhTrang, hinhThuc, gia, ngayDang, trangThai, lyDoAn, maND, maMon, maDanhMuc, maNDKiemDuyet, ngayKiemDuyet)
VALUES ('Tài liệu ôn thi giá rẻ liên hệ Zalo', 'Chuyển khoản trước để nhận tài liệu.', 'Mới', 'ban', 20000, NOW() - INTERVAL 4 DAY, 'an', 'Vi phạm: nghi lừa đảo, yêu cầu chuyển khoản trước', @u4,
        (SELECT maMon FROM MonHoc WHERE tenMon='Đồ dùng học tập chung'), (SELECT maDanhMuc FROM DanhMucVatPham WHERE tenDanhMuc='Tài liệu'), @admin, NOW() - INTERVAL 2 DAY);
SET @t7 = LAST_INSERT_ID();
INSERT INTO TinDang (tieuDe, moTa, tinhTrang, hinhThuc, gia, diaDiemGiaoDich, ngayDang, trangThai, maND, maMon, maDanhMuc, maNDKiemDuyet, ngayKiemDuyet)
VALUES ('Giáo trình Ngữ pháp Tiếng Anh', 'Sách ngữ pháp dùng cho sư phạm Tiếng Anh.', 'Còn 85%', 'trao_doi', 0, 'Thư viện trường', NOW() - INTERVAL 3 DAY, 'da_duyet', @u2,
        (SELECT maMon FROM MonHoc WHERE tenMon='Ngữ pháp Tiếng Anh'), (SELECT maDanhMuc FROM DanhMucVatPham WHERE tenDanhMuc='Giáo trình'), @admin, NOW() - INTERVAL 3 DAY);
SET @t8 = LAST_INSERT_ID();

-- ---------- Ảnh ----------
INSERT INTO AnhTin (maTin, duongDan, laAnhBia, thuTu) VALUES
 (@t1, 'uploads/demo_giaitich1_a.jpg', 1, 0), (@t1, 'uploads/demo_giaitich1_b.jpg', 0, 1),
 (@t2, 'uploads/demo_dungcuve_a.jpg', 1, 0), (@t8, 'uploads/demo_nguphap_a.jpg', 1, 0);

-- ---------- Yêu cầu trao đổi (đủ các trạng thái) ----------
INSERT INTO YeuCauTraoDoi (maTin, maNguoiGui, noiDung, trangThai, lyDoPhanHoi, ngayGui, ngayPhanHoi, ngayHoanTat) VALUES
 (@t1, @u2, 'Mình muốn lấy giáo trình, hẹn ở thư viện chiều mai được không?', 'chap_nhan', NULL, NOW() - INTERVAL 6 DAY, NOW() - INTERVAL 5 DAY, NULL),
 (@t1, @sv, 'Bạn còn giáo trình này không?', 'cho_phan_hoi', NULL, NOW() - INTERVAL 1 DAY, NULL, NULL),
 (@t3, @u1, 'Cho mình xin giáo trình với ạ.', 'tu_choi', 'Đã tặng cho bạn khác', NOW() - INTERVAL 5 DAY, NOW() - INTERVAL 4 DAY, NULL),
 (@t6, @u1, 'Mình lấy sách Vật lý, 40k nhé.', 'hoan_tat', NULL, NOW() - INTERVAL 14 DAY, NOW() - INTERVAL 14 DAY, NOW() - INTERVAL 13 DAY);
SET @yc4 = (SELECT maYC FROM YeuCauTraoDoi WHERE maTin = @t6 AND maNguoiGui = @u1);
INSERT INTO GiaoDich (maTin, maNguoiMua, maNguoiBan, soTien, phuongThucTT, ngayThanhToan, maYC)
VALUES (@t6, @u1, @sv, 40000, 'tien_mat', NOW() - INTERVAL 13 DAY, @yc4);

-- ---------- Báo cáo vi phạm ----------
INSERT INTO BaoCao (maNguoiBaoCao, loaiDoiTuong, maTin, maNguoiBi, loaiViPham, noiDung, trangThai, ketQuaXuLy, maNDXuLy, ngayGui, ngayXuLy) VALUES
 (@sv,  'tin_dang',   @t7,  NULL, 'lua_dao', 'Tin yêu cầu chuyển khoản trước, nghi lừa đảo.', 'cho_xu_ly', NULL, NULL, NOW() - INTERVAL 3 DAY, NULL),
 (@u1,  'nguoi_dung', NULL, @u4,  'lua_dao', 'Người này nhận tiền rồi không giao tài liệu.', 'da_xu_ly', 'Xác nhận vi phạm, đã khóa tài khoản', @admin, NOW() - INTERVAL 3 DAY, NOW() - INTERVAL 2 DAY),
 (@u2,  'tin_dang',   @t3,  NULL, 'khac',    'Tin này có vẻ trùng lặp.', 'bi_tu_choi', 'Không phát hiện vi phạm', @admin, NOW() - INTERVAL 5 DAY, NOW() - INTERVAL 4 DAY);

-- ---------- Nhật ký ----------
INSERT INTO NhatKyDangNhap (thoiGian, maND, tenTaiKhoan, hanhDong, phuongThuc, ketQua, lyDo, diaChiIP) VALUES
 (NOW() - INTERVAL 2 DAY, @u1, 'minhanh.21cntt@gmail.com', 'dang_nhap', 'google', 'thanh_cong', NULL, '113.190.10.21'),
 (NOW() - INTERVAL 2 DAY + INTERVAL 1 HOUR, @u1, 'minhanh.21cntt@gmail.com', 'dang_xuat', 'google', 'thanh_cong', NULL, '113.190.10.21'),
 (NOW() - INTERVAL 1 DAY, @u3, 'thuha.sv@gmail.com', 'dang_nhap', 'google', 'thanh_cong', 'Đăng nhập lần đầu, tạo tài khoản', '14.177.20.5'),
 (NOW() - INTERVAL 1 DAY, @u4, 'haiyen.fake@gmail.com', 'dang_nhap', 'google', 'that_bai', 'Tài khoản đã bị khóa', '27.72.1.9'),
 (NOW() - INTERVAL 3 HOUR, @sa, 'sysadmin@example.com', 'dang_nhap', 'mat_khau', 'that_bai', 'Sai mật khẩu', '127.0.0.1'),
 (NOW() - INTERVAL 3 HOUR + INTERVAL 1 MINUTE, @sa, 'sysadmin@example.com', 'dang_nhap', 'mat_khau', 'thanh_cong', NULL, '127.0.0.1');
INSERT INTO NhatKyHoatDong (thoiGian, maND, tenTaiKhoan, vaiTro, loaiThaoTac, noiDung, ketQua, diaChiIP) VALUES
 (NOW() - INTERVAL 10 DAY, @u1, 'minhanh.21cntt@gmail.com', 'sinh_vien', 'dang_tin', CONCAT('Đăng tin #', @t1), 'thanh_cong', '113.190.10.21'),
 (NOW() - INTERVAL 10 DAY, @admin, 'admin@example.com', 'admin', 'duyet_tin', CONCAT('Duyệt tin #', @t1), 'thanh_cong', '127.0.0.1'),
 (NOW() - INTERVAL 2 DAY, @admin, 'admin@example.com', 'admin', 'khoa_tai_khoan', CONCAT('Khóa tài khoản #', @u4, ': Đăng tin có dấu hiệu lừa đảo'), 'thanh_cong', '127.0.0.1'),
 (NOW() - INTERVAL 2 HOUR, @sa, 'sysadmin@example.com', 'system_admin', 'cap_nhat_cau_hinh', 'Cập nhật cấu hình: ten_website', 'thanh_cong', '127.0.0.1'),
 (NOW() - INTERVAL 1 HOUR, @sa, 'sysadmin@example.com', 'system_admin', 'sao_luu', 'Sao lưu thành công: backup_demo.sql', 'thanh_cong', '127.0.0.1');
INSERT INTO LichSuSaoLuu (thoiGian, loai, tenFile, kichThuoc, maND, tenTaiKhoan, trangThai, ghiChu)
VALUES (NOW() - INTERVAL 1 HOUR, 'sao_luu', 'backup_20260101_000000.sql', 48213, @sa, 'sysadmin@example.com', 'thanh_cong', 'Dữ liệu mẫu (file không tồn tại thật)');
