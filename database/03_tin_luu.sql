CREATE TABLE tinluu (
    maND INT(11) NOT NULL,
    maTin INT(11) NOT NULL,
    ngayLuu DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (maND, maTin),
    KEY idx_tinluu_matin (maTin),
    CONSTRAINT fk_tinluu_nguoidung FOREIGN KEY (maND) REFERENCES nguoidung(maND) ON DELETE CASCADE,
    CONSTRAINT fk_tinluu_tindang FOREIGN KEY (maTin) REFERENCES tindang(maTin) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;