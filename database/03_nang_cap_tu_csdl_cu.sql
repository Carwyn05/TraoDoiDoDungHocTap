
USE TestDB;
SET NAMES utf8mb4;

ALTER DATABASE TestDB CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE NguoiDung      CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE Nganh          CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE MonHoc         CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE DanhMucVatPham CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE TinDang        CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE GiaoDich       CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS VaiTro (
  maVaiTro   INT NOT NULL AUTO_INCREMENT,
  tenVaiTro  VARCHAR(30)  NOT NULL,
  nhan       VARCHAR(60)  NOT NULL,
  moTa       VARCHAR(255) NULL,
  laHeThong  TINYINT(1)   NOT NULL DEFAULT 0,
  PRIMARY KEY (maVaiTro),
  UNIQUE KEY uq_vaitro_ten (tenVaiTro)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Quyen (
  maQuyen      INT NOT NULL AUTO_INCREMENT,
  tenQuyen     VARCHAR(60)  NOT NULL,
  nhan         VARCHAR(100) NOT NULL,
  nhomChucNang VARCHAR(40)  NOT NULL,
  moTa         VARCHAR(255) NULL,
  PRIMARY KEY (maQuyen),
  UNIQUE KEY uq_quyen_ten (tenQuyen)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS VaiTro_Quyen (
  maVaiTro INT NOT NULL,
  maQuyen  INT NOT NULL,
  PRIMARY KEY (maVaiTro, maQuyen),
  CONSTRAINT fk_vtq_vaitro FOREIGN KEY (maVaiTro) REFERENCES VaiTro(maVaiTro) ON DELETE CASCADE,
  CONSTRAINT fk_vtq_quyen  FOREIGN KEY (maQuyen)  REFERENCES Quyen(maQuyen)   ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO VaiTro (tenVaiTro, nhan, moTa, laHeThong) VALUES
 ('sinh_vien','Sinh viên / Người dùng',NULL,1), ('admin','Admin',NULL,1), ('system_admin','System Admin',NULL,1);

ALTER TABLE NguoiDung MODIFY matKhau VARCHAR(255) NULL;
ALTER TABLE NguoiDung MODIFY vaiTro  VARCHAR(30) NOT NULL DEFAULT 'sinh_vien';
UPDATE NguoiDung SET vaiTro = 'sinh_vien' WHERE vaiTro IS NULL OR vaiTro NOT IN (SELECT tenVaiTro FROM VaiTro);
UPDATE NguoiDung SET ngayTao = NOW() WHERE ngayTao IS NULL;
ALTER TABLE NguoiDung MODIFY ngayTao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP;
ALTER TABLE NguoiDung
  ADD COLUMN IF NOT EXISTS googleId        VARCHAR(64)  NULL,
  ADD COLUMN IF NOT EXISTS anhDaiDien      VARCHAR(255) NULL,
  ADD COLUMN IF NOT EXISTS tenHienThi      VARCHAR(60)  NULL,
  ADD COLUMN IF NOT EXISTS truong          VARCHAR(150) NULL,
  ADD COLUMN IF NOT EXISTS daThietLapHoSo  TINYINT(1)   NOT NULL DEFAULT 0,
  ADD COLUMN IF NOT EXISTS trangThai       ENUM('hoat_dong','khoa') NOT NULL DEFAULT 'hoat_dong',
  ADD COLUMN IF NOT EXISTS lyDoKhoa        VARCHAR(255) NULL,
  ADD COLUMN IF NOT EXISTS ngayKhoa        DATETIME     NULL,
  ADD COLUMN IF NOT EXISTS maNDKhoa        INT          NULL,
  ADD COLUMN IF NOT EXISTS lanDangNhapCuoi DATETIME     NULL;
UPDATE NguoiDung SET daThietLapHoSo = 1 WHERE daThietLapHoSo = 0 AND hoTen IS NOT NULL AND hoTen <> '' AND matKhau IS NOT NULL;
ALTER TABLE NguoiDung ADD UNIQUE INDEX IF NOT EXISTS uq_nd_google (googleId);
ALTER TABLE NguoiDung ADD INDEX IF NOT EXISTS idx_nd_trangthai (trangThai);
ALTER TABLE NguoiDung ADD CONSTRAINT fk_nd_vaitro FOREIGN KEY IF NOT EXISTS (vaiTro)  REFERENCES VaiTro(tenVaiTro) ON UPDATE CASCADE ON DELETE RESTRICT;
ALTER TABLE NguoiDung ADD CONSTRAINT fk_nd_khoa   FOREIGN KEY IF NOT EXISTS (maNDKhoa) REFERENCES NguoiDung(maND)  ON DELETE SET NULL;


ALTER TABLE DanhMucVatPham ADD COLUMN IF NOT EXISTS moTa VARCHAR(255) NULL;

ALTER TABLE TinDang ADD COLUMN IF NOT EXISTS diaDiemGiaoDich VARCHAR(150) NULL;
ALTER TABLE TinDang MODIFY trangThai ENUM('cho_duyet','da_duyet','da_trao_doi','tu_choi','an','da_xoa') DEFAULT 'cho_duyet';
ALTER TABLE TinDang
  ADD COLUMN IF NOT EXISTS lyDoTuChoi    VARCHAR(255) NULL,
  ADD COLUMN IF NOT EXISTS lyDoAn        VARCHAR(255) NULL,
  ADD COLUMN IF NOT EXISTS maNDKiemDuyet INT NULL,
  ADD COLUMN IF NOT EXISTS ngayKiemDuyet DATETIME NULL,
  ADD COLUMN IF NOT EXISTS ngayCapNhat   DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP;
ALTER TABLE TinDang ADD INDEX IF NOT EXISTS idx_tin_trangthai (trangThai, ngayDang);
ALTER TABLE TinDang ADD FULLTEXT INDEX IF NOT EXISTS ft_tin_tim (tieuDe, moTa);
ALTER TABLE TinDang ADD CONSTRAINT fk_tin_kiemduyet FOREIGN KEY IF NOT EXISTS (maNDKiemDuyet) REFERENCES NguoiDung(maND) ON DELETE SET NULL;


CREATE TABLE IF NOT EXISTS AnhTin (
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

CREATE TABLE IF NOT EXISTS YeuCauTraoDoi (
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

ALTER TABLE GiaoDich ADD COLUMN IF NOT EXISTS maYC INT NULL;
ALTER TABLE GiaoDich ADD CONSTRAINT fk_gd_yc FOREIGN KEY IF NOT EXISTS (maYC) REFERENCES YeuCauTraoDoi(maYC) ON DELETE SET NULL;

CREATE TABLE IF NOT EXISTS BaoCao (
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


CREATE TABLE IF NOT EXISTS NhatKyDangNhap (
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

CREATE TABLE IF NOT EXISTS NhatKyHoatDong (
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

CREATE TABLE IF NOT EXISTS CauHinh (
  khoa        VARCHAR(50)  NOT NULL,
  giaTri      VARCHAR(500) NOT NULL DEFAULT '',
  ngayCapNhat TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  maNDCapNhat INT NULL,
  PRIMARY KEY (khoa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS LichSuSaoLuu (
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


CREATE OR REPLACE VIEW vw_QuyenNguoiDung AS
SELECT nd.maND, nd.vaiTro, q.tenQuyen
FROM NguoiDung nd
JOIN VaiTro vt       ON vt.tenVaiTro = nd.vaiTro
JOIN VaiTro_Quyen vq ON vq.maVaiTro = vt.maVaiTro
JOIN Quyen q         ON q.maQuyen = vq.maQuyen
WHERE nd.trangThai = 'hoat_dong';

