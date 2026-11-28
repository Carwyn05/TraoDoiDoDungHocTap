
USE TestDB;
SET NAMES utf8mb4;


INSERT IGNORE INTO VaiTro (tenVaiTro, nhan, moTa, laHeThong) VALUES
 ('sinh_vien',    'Sinh viên / Người dùng', 'Đăng nhập Google, quản lý hồ sơ, đăng tin, tìm kiếm, gửi/nhận yêu cầu trao đổi.', 1),
 ('admin',        'Admin',                  'Quản lý nghiệp vụ: người dùng, tin đăng, danh mục, báo cáo, thống kê.', 1),
 ('system_admin', 'System Admin',           'Quản trị kỹ thuật: phân quyền, cấu hình, nhật ký, sao lưu và phục hồi.', 1);

INSERT IGNORE INTO Quyen (tenQuyen, nhan, nhomChucNang, moTa) VALUES
 
 ('ho_so.thiet_lap',        'Thiết lập hồ sơ lần đầu',          'Hồ sơ',     'Mô đun 1.3.1'),
 ('ho_so.xem',              'Xem hồ sơ cá nhân',                'Hồ sơ',     'Mô đun 1.4.1'),
 ('ho_so.cap_nhat',         'Cập nhật hồ sơ cá nhân',           'Hồ sơ',     'Mô đun 1.4.2'),
 ('tin.dang',               'Đăng tin và tải ảnh',              'Tin đăng',  'Mô đun 2.1.1, 2.1.2'),
 ('tin.xem_cua_toi',        'Xem tin đăng của bản thân',        'Tin đăng',  'Mô đun 2.2.1'),
 ('tin.sua_cua_toi',        'Sửa tin đăng của bản thân',        'Tin đăng',  'Mô đun 2.2.2'),
 ('tin.xoa_cua_toi',        'Xóa tin đăng của bản thân',        'Tin đăng',  'Mô đun 2.2.3'),
 ('trao_doi.gui_yeu_cau',   'Gửi yêu cầu trao đổi',             'Trao đổi',  'Mô đun 4.1.1'),
 ('trao_doi.xu_ly_yeu_cau', 'Xem / chấp nhận / từ chối yêu cầu nhận được', 'Trao đổi', 'Mô đun 4.2.1, 4.2.2, 4.2.3'),
 ('trao_doi.theo_doi',      'Theo dõi trạng thái trao đổi',     'Trao đổi',  'Mô đun 4.3.1'),
 ('giao_dich.xac_nhan',     'Xác nhận thanh toán / giao dịch',  'Trao đổi',  'Chức năng thanh toán đã xây dựng từ bản trước'),
 ('bao_cao.gui',            'Gửi báo cáo vi phạm',              'Báo cáo',   'ĐỀ XUẤT BỔ SUNG: phân rã chưa có mô đun người dùng gửi báo cáo'),

 ('nguoi_dung.xem',         'Tra cứu người dùng',               'Người dùng','Mô đun 6.1.1'),
 ('nguoi_dung.khoa',        'Khóa tài khoản',                   'Người dùng','Mô đun 6.2.1'),
 ('nguoi_dung.mo_khoa',     'Mở khóa tài khoản',                'Người dùng','Mô đun 6.2.2'),
 ('tin.kiem_duyet',         'Kiểm duyệt tin đăng',              'Tin đăng',  'Mô đun 7.1.1, 7.1.2, 7.1.3'),
 ('tin.quan_ly',            'Tra cứu, ẩn hoặc xóa tin đăng',    'Tin đăng',  'Mô đun 7.2.1, 7.2.2'),
 ('danh_muc.quan_ly',       'Quản lý danh mục (đồ dùng, ngành, môn học)', 'Danh mục', 'Mô đun 8.1.1, 8.1.2, 8.1.3'),
 ('bao_cao.xem',            'Xem báo cáo vi phạm',              'Báo cáo',   'Mô đun 9.1.1'),
 ('bao_cao.xu_ly',          'Xử lý báo cáo vi phạm',            'Báo cáo',   'Mô đun 9.2.1, 9.2.2'),
 ('thong_ke.xem',           'Xem thống kê',                     'Thống kê',  'Mô đun 10.1.1, 10.2.1, 10.3.1'),
 ('giao_dich.xem_tat_ca',   'Xem lịch sử giao dịch toàn hệ thống', 'Thống kê', 'Chức năng đã xây dựng từ bản trước'),

 ('nhat_ky.xem',            'Xem nhật ký đăng nhập và hoạt động','Hệ thống', 'Mô đun 11.1.1, 11.1.2'),
 ('phan_quyen.vai_tro',     'Quản lý vai trò',                  'Hệ thống',  'Mô đun 11.2.1'),
 ('phan_quyen.quyen',       'Quản lý quyền của vai trò',        'Hệ thống',  'Mô đun 11.2.2'),
 ('phan_quyen.gan_vai_tro', 'Gán vai trò cho tài khoản',        'Hệ thống',  'Mô đun 11.2.3'),
 ('cau_hinh.quan_ly',       'Cấu hình thông tin website',       'Hệ thống',  'Mô đun 12.1.1'),
 ('sao_luu.thuc_hien',      'Sao lưu cơ sở dữ liệu',            'Hệ thống',  'Mô đun 13.1.1'),
 ('sao_luu.phuc_hoi',       'Phục hồi cơ sở dữ liệu',           'Hệ thống',  'Mô đun 13.2.1');


INSERT IGNORE INTO VaiTro_Quyen (maVaiTro, maQuyen)
SELECT vt.maVaiTro, q.maQuyen
FROM VaiTro vt JOIN Quyen q ON
     (vt.tenVaiTro = 'sinh_vien' AND q.tenQuyen IN
        ('ho_so.thiet_lap','ho_so.xem','ho_so.cap_nhat','tin.dang','tin.xem_cua_toi','tin.sua_cua_toi','tin.xoa_cua_toi',
         'trao_doi.gui_yeu_cau','trao_doi.xu_ly_yeu_cau','trao_doi.theo_doi','giao_dich.xac_nhan','bao_cao.gui'))
  OR (vt.tenVaiTro = 'admin' AND q.tenQuyen IN
        ('nguoi_dung.xem','nguoi_dung.khoa','nguoi_dung.mo_khoa','tin.kiem_duyet','tin.quan_ly','danh_muc.quan_ly',
         'bao_cao.xem','bao_cao.xu_ly','thong_ke.xem','giao_dich.xem_tat_ca'))
  OR (vt.tenVaiTro = 'system_admin' AND q.tenQuyen IN
        ('nhat_ky.xem','phan_quyen.vai_tro','phan_quyen.quyen','phan_quyen.gan_vai_tro','cau_hinh.quan_ly',
         'sao_luu.thuc_hien','sao_luu.phuc_hoi'));


INSERT IGNORE INTO CauHinh (khoa, giaTri) VALUES
 ('ten_website',        'Trao đổi đồ dùng học tập'),
 ('email_lien_he',      ''),
 ('sdt_lien_he',        ''),
 ('dia_chi_lien_he',    ''),
 ('cho_phep_khach_xem', '1');          

INSERT INTO DanhMucVatPham (tenDanhMuc, moTa)
SELECT * FROM (
  SELECT 'Giáo trình' a,        'Giáo trình, sách học phần' b UNION ALL
  SELECT 'Dụng cụ học tập',     'Máy tính cầm tay, dụng cụ vẽ, văn phòng phẩm' UNION ALL
  SELECT 'Tài liệu',            'Đề cương, bài giảng, tài liệu tham khảo'
) x WHERE NOT EXISTS (SELECT 1 FROM DanhMucVatPham);

INSERT INTO Nganh (tenNganh)
SELECT * FROM (
  SELECT 'Giáo dục Mầm non' a UNION ALL SELECT 'Giáo dục Tiểu học' UNION ALL SELECT 'Sư phạm Toán học' UNION ALL
  SELECT 'Sư phạm Ngữ văn' UNION ALL SELECT 'Sư phạm Tiếng Anh' UNION ALL SELECT 'Sư phạm Vật lý' UNION ALL
  SELECT 'Sư phạm Hóa học' UNION ALL SELECT 'Sư phạm Sinh học' UNION ALL SELECT 'Sư phạm Tin học' UNION ALL
  SELECT 'Sư phạm Lịch sử - Địa lý' UNION ALL SELECT 'Tâm lý học Giáo dục' UNION ALL
  SELECT 'Dùng chung (đồ dùng không theo ngành cụ thể)'
) x WHERE NOT EXISTS (SELECT 1 FROM Nganh);

INSERT INTO MonHoc (tenMon, maNganh)
SELECT t.tenMon, n.maNganh FROM (
  SELECT 'Giải tích 1' tenMon, 'Sư phạm Toán học' tenNganh UNION ALL
  SELECT 'Đại số tuyến tính', 'Sư phạm Toán học' UNION ALL
  SELECT 'Lập trình web', 'Sư phạm Tin học' UNION ALL
  SELECT 'Cấu trúc dữ liệu và giải thuật', 'Sư phạm Tin học' UNION ALL
  SELECT 'Văn học Việt Nam hiện đại', 'Sư phạm Ngữ văn' UNION ALL
  SELECT 'Ngữ pháp Tiếng Anh', 'Sư phạm Tiếng Anh' UNION ALL
  SELECT 'Vật lý đại cương', 'Sư phạm Vật lý' UNION ALL
  SELECT 'Hóa học đại cương', 'Sư phạm Hóa học' UNION ALL
  SELECT 'Sinh học đại cương', 'Sư phạm Sinh học' UNION ALL
  SELECT 'Tâm lý học đại cương', 'Tâm lý học Giáo dục' UNION ALL
  SELECT 'Giáo dục học Mầm non', 'Giáo dục Mầm non' UNION ALL
  SELECT 'Phương pháp dạy học Tiểu học', 'Giáo dục Tiểu học' UNION ALL
  SELECT 'Đồ dùng học tập chung', 'Dùng chung (đồ dùng không theo ngành cụ thể)'
) t JOIN Nganh n ON n.tenNganh = t.tenNganh
WHERE NOT EXISTS (SELECT 1 FROM MonHoc);


INSERT INTO NguoiDung (hoTen, email, matKhau, vaiTro, daThietLapHoSo, tenHienThi, truong)
SELECT 'Admin', 'admin@example.com', '$2b$12$TdM.0HMeW.1Cergcr/5LH.x6d4HKVWoRmIrEGqsWK13llrETs885K', 'admin', 1, 'Admin', 'ĐH Sư phạm - ĐHĐN'
WHERE NOT EXISTS (SELECT 1 FROM NguoiDung WHERE email = 'admin@example.com');
INSERT INTO NguoiDung (hoTen, email, matKhau, vaiTro, daThietLapHoSo, tenHienThi, truong)
SELECT 'Nguyễn Văn A', 'sinhvien@example.com', '$2b$12$hiAOJ52PMLioO5kJ2x8U1.V9UgtASf2bo7rrFIdo/Y8znPSYHGBe6', 'sinh_vien', 1, 'Văn A', 'ĐH Sư phạm - ĐHĐN'
WHERE NOT EXISTS (SELECT 1 FROM NguoiDung WHERE email = 'sinhvien@example.com');
INSERT INTO NguoiDung (hoTen, email, matKhau, vaiTro, daThietLapHoSo, tenHienThi, truong)
SELECT 'System Admin', 'sysadmin@example.com', '$2y$10$ci72dsC94j.TsxHduNnxiek/zBxQDPeSpJ/MZ.vF5yekbejexHyWi', 'system_admin', 1, 'System Admin', 'ĐH Sư phạm - ĐHĐN'
WHERE NOT EXISTS (SELECT 1 FROM NguoiDung WHERE email = 'sysadmin@example.com');
