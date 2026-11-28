
CREATE DATABASE IF NOT EXISTS TestDB CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE TestDB;
SET NAMES utf8mb4;


CREATE TABLE VaiTro (
  maVaiTro   INT NOT NULL AUTO_INCREMENT,
  tenVaiTro  VARCHAR(30)  NOT NULL,         
  nhan       VARCHAR(60)  NOT NULL,          
  moTa       VARCHAR(255) NULL,
  laHeThong  TINYINT(1)   NOT NULL DEFAULT 0,
  PRIMARY KEY (maVaiTro),
  UNIQUE KEY uq_vaitro_ten (tenVaiTro)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE Quyen (
  maQuyen      INT NOT NULL AUTO_INCREMENT,
  tenQuyen     VARCHAR(60)  NOT NULL,        
  nhan         VARCHAR(100) NOT NULL,
  nhomChucNang VARCHAR(40)  NOT NULL,
  moTa         VARCHAR(255) NULL,
  PRIMARY KEY (maQuyen),
  UNIQUE KEY uq_quyen_ten (tenQuyen)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE VaiTro_Quyen (
  maVaiTro INT NOT NULL,
  maQuyen  INT NOT NULL,
  PRIMARY KEY (maVaiTro, maQuyen),
  CONSTRAINT fk_vtq_vaitro FOREIGN KEY (maVaiTro) REFERENCES VaiTro(maVaiTro) ON DELETE CASCADE,
  CONSTRAINT fk_vtq_quyen  FOREIGN KEY (maQuyen)  REFERENCES Quyen(maQuyen)   ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE NguoiDung (
  maND            INT NOT NULL AUTO_INCREMENT,
  hoTen           VARCHAR(100) NOT NULL,
  email           VARCHAR(100) NOT NULL,
  matKhau         VARCHAR(255) NULL,                
  sdt             VARCHAR(15)  NULL,
  vaiTro          VARCHAR(30)  NOT NULL DEFAULT 'sinh_vien',
  ngayTao         DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  googleId        VARCHAR(64)  NULL,                 
  anhDaiDien      VARCHAR(255) NULL,
  tenHienThi      VARCHAR(60)  NULL,                 
  truong          VARCHAR(150) NULL,
  daThietLapHoSo  TINYINT(1)   NOT NULL DEFAULT 0,   
  trangThai       ENUM('hoat_dong','khoa') NOT NULL DEFAULT 'hoat_dong',   
  lyDoKhoa        VARCHAR(255) NULL,
  ngayKhoa        DATETIME     NULL,
  maNDKhoa        INT          NULL,                
  lanDangNhapCuoi DATETIME     NULL,
  PRIMARY KEY (maND),
  UNIQUE KEY email (email),
  UNIQUE KEY uq_nd_google (googleId),
  KEY idx_nd_trangthai (trangThai),
  CONSTRAINT fk_nd_vaitro FOREIGN KEY (vaiTro)  REFERENCES VaiTro(tenVaiTro) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_nd_khoa   FOREIGN KEY (maNDKhoa) REFERENCES NguoiDung(maND)  ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE Nganh (
  maNganh  INT NOT NULL AUTO_INCREMENT,
  tenNganh VARCHAR(100) NOT NULL,
  PRIMARY KEY (maNganh)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE MonHoc (
  maMon   INT NOT NULL AUTO_INCREMENT,
  tenMon  VARCHAR(100) NOT NULL,
  maNganh INT NOT NULL,
  PRIMARY KEY (maMon),
  FOREIGN KEY (maNganh) REFERENCES Nganh(maNganh)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE DanhMucVatPham (
  maDanhMuc  INT NOT NULL AUTO_INCREMENT,
  tenDanhMuc VARCHAR(100) NOT NULL,
  moTa       VARCHAR(255) NULL,                  
  PRIMARY KEY (maDanhMuc)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE TinDang (
  maTin           INT NOT NULL AUTO_INCREMENT,
  tieuDe          VARCHAR(200) NOT NULL,
  moTa            TEXT NULL,
  tinhTrang       VARCHAR(50)  NULL,
  hinhThuc        ENUM('ban','tang','trao_doi') DEFAULT 'trao_doi',
  gia             DECIMAL(10,0) DEFAULT 0,
  namPhienBan     VARCHAR(20)  NULL,
  diaDiemGiaoDich VARCHAR(150) NULL,
  ngayDang        DATETIME DEFAULT CURRENT_TIMESTAMP,
  trangThai       ENUM('cho_duyet','da_duyet','da_trao_doi','tu_choi','an','da_xoa') DEFAULT 'cho_duyet',
  maND            INT NOT NULL,                     
  maMon           INT NOT NULL,
  maDanhMuc       INT NOT NULL,
  lyDoTuChoi      VARCHAR(255) NULL,                 
  lyDoAn          VARCHAR(255) NULL,               
  maNDKiemDuyet   INT NULL,                         
  ngayKiemDuyet   DATETIME NULL,
  ngayCapNhat     DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (maTin),
  KEY idx_tin_trangthai (trangThai, ngayDang),
  FULLTEXT KEY ft_tin_tim (tieuDe, moTa),         
  FOREIGN KEY (maND)       REFERENCES NguoiDung(maND),
  FOREIGN KEY (maMon)      REFERENCES MonHoc(maMon),
  FOREIGN KEY (maDanhMuc)  REFERENCES DanhMucVatPham(maDanhMuc),
  CONSTRAINT fk_tin_kiemduyet FOREIGN KEY (maNDKiemDuyet) REFERENCES NguoiDung(maND) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE AnhTin (                               
  maAnh    INT NOT NULL AUTO_INCREMENT,
  maTin    INT NOT NULL,
  duongDan VARCHAR(255) NOT NULL,                    
  laAnhBia TINYINT(1) NOT NULL DEFAULT 0,
  thuTu    TINYINT NOT NULL DEFAULT 0,
  ngayTai  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (maAnh),
  KEY idx_anh_tin (maTin),
  CONSTRAINT fk_anh_tin FOREIGN KEY (maTin) REFERENCES TinDang(maTin) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE YeuCauTraoDoi (
  maYC         INT NOT NULL AUTO_INCREMENT,
  maTin        INT NOT NULL,
  maNguoiGui   INT NOT NULL,                        
  noiDung      VARCHAR(500) NOT NULL,
  trangThai    ENUM('cho_phan_hoi','chap_nhan','tu_choi','da_huy','hoan_tat') NOT NULL DEFAULT 'cho_phan_hoi',
  lyDoPhanHoi  VARCHAR(255) NULL,
  ngayGui      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ngayPhanHoi  DATETIME NULL,
  ngayHoanTat  DATETIME NULL,
  PRIMARY KEY (maYC),
  KEY idx_yc_tin (maTin, trangThai),
  KEY idx_yc_nguoigui (maNguoiGui, trangThai),
  CONSTRAINT fk_yc_tin      FOREIGN KEY (maTin)      REFERENCES TinDang(maTin),
  CONSTRAINT fk_yc_nguoigui FOREIGN KEY (maNguoiGui) REFERENCES NguoiDung(maND)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE GiaoDich (                             
  maGD          INT NOT NULL AUTO_INCREMENT,
  maTin         INT NOT NULL,
  maNguoiMua    INT NOT NULL,
  maNguoiBan    INT NOT NULL,
  soTien        DECIMAL(10,0) DEFAULT 0,
  phuongThucTT  ENUM('tien_mat','chuyen_khoan') DEFAULT 'tien_mat',
  trangThai     ENUM('cho_xac_nhan','da_thanh_toan') DEFAULT 'da_thanh_toan',
  ngayThanhToan DATETIME DEFAULT CURRENT_TIMESTAMP,
  maYC          INT NULL,                           
  PRIMARY KEY (maGD),
  FOREIGN KEY (maTin)       REFERENCES TinDang(maTin),
  FOREIGN KEY (maNguoiMua)  REFERENCES NguoiDung(maND),
  FOREIGN KEY (maNguoiBan)  REFERENCES NguoiDung(maND),
  CONSTRAINT fk_gd_yc FOREIGN KEY (maYC) REFERENCES YeuCauTraoDoi(maYC) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE BaoCao (
  maBC          INT NOT NULL AUTO_INCREMENT,
  maNguoiBaoCao INT NOT NULL,
  loaiDoiTuong  ENUM('tin_dang','nguoi_dung') NOT NULL,
  maTin         INT NULL,
  maNguoiBi     INT NULL,
  loaiViPham    ENUM('spam','lua_dao','noi_dung_khong_phu_hop','sai_su_that','khac') NOT NULL DEFAULT 'khac',
  noiDung       VARCHAR(500) NOT NULL,
  trangThai     ENUM('cho_xu_ly','da_xu_ly','bi_tu_choi') NOT NULL DEFAULT 'cho_xu_ly',
  ketQuaXuLy    VARCHAR(255) NULL,                   
  maNDXuLy      INT NULL,
  ngayGui       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ngayXuLy      DATETIME NULL,
  PRIMARY KEY (maBC),
  KEY idx_bc_trangthai (trangThai, ngayGui),
  CONSTRAINT fk_bc_nguoibc  FOREIGN KEY (maNguoiBaoCao) REFERENCES NguoiDung(maND),
  CONSTRAINT fk_bc_tin      FOREIGN KEY (maTin)         REFERENCES TinDang(maTin)   ON DELETE CASCADE,
  CONSTRAINT fk_bc_nguoibi  FOREIGN KEY (maNguoiBi)     REFERENCES NguoiDung(maND)  ON DELETE CASCADE,
  CONSTRAINT fk_bc_xuly     FOREIGN KEY (maNDXuLy)      REFERENCES NguoiDung(maND)  ON DELETE SET NULL,
  CONSTRAINT ck_bc_doituong CHECK (
       (loaiDoiTuong = 'tin_dang'   AND maTin IS NOT NULL AND maNguoiBi IS NULL)
    OR (loaiDoiTuong = 'nguoi_dung' AND maNguoiBi IS NOT NULL AND maTin IS NULL))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE NhatKyDangNhap (                        
  maLog       BIGINT NOT NULL AUTO_INCREMENT,
  thoiGian    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  maND        INT NULL,
  tenTaiKhoan VARCHAR(100) NOT NULL DEFAULT '',      
  hanhDong    ENUM('dang_nhap','dang_xuat') NOT NULL,
  phuongThuc  ENUM('google','mat_khau') NOT NULL DEFAULT 'google',
  ketQua      ENUM('thanh_cong','that_bai') NOT NULL,
  lyDo        VARCHAR(150) NULL,                     
  diaChiIP    VARCHAR(45)  NULL,
  userAgent   VARCHAR(255) NULL,
  PRIMARY KEY (maLog),
  KEY idx_nkdn_thoigian (thoiGian),
  KEY idx_nkdn_nd (maND),
  KEY idx_nkdn_ketqua (ketQua, thoiGian)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE NhatKyHoatDong (                        
  maLog       BIGINT NOT NULL AUTO_INCREMENT,
  thoiGian    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  maND        INT NULL,
  tenTaiKhoan VARCHAR(100) NOT NULL DEFAULT '',
  vaiTro      VARCHAR(30)  NOT NULL DEFAULT 'khach',
  loaiThaoTac VARCHAR(50)  NOT NULL,                
  noiDung     VARCHAR(500) NOT NULL DEFAULT '',
  ketQua      ENUM('thanh_cong','that_bai') NOT NULL DEFAULT 'thanh_cong',
  diaChiIP    VARCHAR(45)  NULL,
  PRIMARY KEY (maLog),
  KEY idx_nkhd_thoigian (thoiGian),
  KEY idx_nkhd_taikhoan (tenTaiKhoan),
  KEY idx_nkhd_loai (loaiThaoTac)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE CauHinh (                             
  giaTri      VARCHAR(500) NOT NULL DEFAULT '',
  ngayCapNhat TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  maNDCapNhat INT NULL,
  PRIMARY KEY (khoa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE LichSuSaoLuu (                          
  maSL        INT NOT NULL AUTO_INCREMENT,
  thoiGian    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  loai        ENUM('sao_luu','phuc_hoi') NOT NULL,
  tenFile     VARCHAR(150) NOT NULL,
  kichThuoc   BIGINT NOT NULL DEFAULT 0,
  maND        INT NULL,
  tenTaiKhoan VARCHAR(100) NOT NULL DEFAULT '',
  trangThai   ENUM('thanh_cong','that_bai') NOT NULL,
  ghiChu      VARCHAR(300) NOT NULL DEFAULT '',
  PRIMARY KEY (maSL),
  KEY idx_sl_thoigian (thoiGian)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE VIEW vw_QuyenNguoiDung AS
SELECT nd.maND, nd.vaiTro, q.tenQuyen
FROM NguoiDung nd
JOIN VaiTro vt      ON vt.tenVaiTro = nd.vaiTro
JOIN VaiTro_Quyen vq ON vq.maVaiTro = vt.maVaiTro
JOIN Quyen q        ON q.maQuyen = vq.maQuyen
WHERE nd.trangThai = 'hoat_dong';
