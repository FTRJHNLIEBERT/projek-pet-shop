-- 1. MEMBERSIHKAN DATABASE LAMA JIKA ADA
USE master;
GO
IF EXISTS (SELECT * FROM sys.databases WHERE name = 'petshop_pro')
BEGIN
    ALTER DATABASE petshop_pro SET SINGLE_USER WITH ROLLBACK IMMEDIATE;
    DROP DATABASE petshop_pro;
END
GO

-- 2. BUAT DATABASE BARU
CREATE DATABASE petshop_pro;
GO
USE petshop_pro;
GO

-- ==========================================================
-- 3. TABEL MASTER (Data Utama)
-- ==========================================================

CREATE TABLE kategori (
    id_kategori VARCHAR(10) PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL
);

CREATE TABLE supplier (
    id_supplier VARCHAR(10) PRIMARY KEY,
    nama_supplier VARCHAR(100) NOT NULL,
    alamat TEXT,
    no_telp VARCHAR(15)
);

CREATE TABLE karyawan (
    id_karyawan VARCHAR(10) PRIMARY KEY,
    nama_karyawan VARCHAR(100) NOT NULL,
    jabatan VARCHAR(50),
    no_telp VARCHAR(15), -- Dipakai buat verifikasi Lupa Password
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL, -- 'Admin' atau 'Karyawan'
    foto_karyawan VARCHAR(255) DEFAULT 'default_user.jpg'
);

CREATE TABLE pelanggan (
    id_pelanggan VARCHAR(10) PRIMARY KEY,
    nama_pelanggan VARCHAR(100) NOT NULL,
    no_hp VARCHAR(15), -- Dipakai buat verifikasi Lupa Password
    alamat TEXT,
    email VARCHAR(100),
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    role VARCHAR(20) DEFAULT 'Customer',
    foto_anabul VARCHAR(255) DEFAULT 'default_pet.jpg'
);

CREATE TABLE layanan (
    id_layanan VARCHAR(10) PRIMARY KEY,
    nama_layanan VARCHAR(100) NOT NULL,
    harga_layanan DECIMAL(15,2) NOT NULL,
    durasi VARCHAR(50),
    foto_layanan VARCHAR(255) DEFAULT 'default_service.jpg'
);

CREATE TABLE barang (
    id_barang VARCHAR(10) PRIMARY KEY,
    id_kategori VARCHAR(10),
    nama_barang VARCHAR(100) NOT NULL,
    harga_jual DECIMAL(15,2) NOT NULL,
    stok INT DEFAULT 0,
    deskripsi TEXT,
    foto_barang VARCHAR(255) DEFAULT 'default_item.jpg',
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
);

-- ==========================================================
-- 4. TABEL TRANSAKSI (Aktivitas Bisnis)
-- ==========================================================

CREATE TABLE stok_masuk (
    id_stok VARCHAR(20) PRIMARY KEY,
    id_supplier VARCHAR(10),
    id_karyawan VARCHAR(10),
    id_barang VARCHAR(10),
    tgl_masuk DATETIME DEFAULT CURRENT_TIMESTAMP,
    jumlah_masuk INT NOT NULL,
    FOREIGN KEY (id_supplier) REFERENCES supplier(id_supplier),
    FOREIGN KEY (id_karyawan) REFERENCES karyawan(id_karyawan),
    FOREIGN KEY (id_barang) REFERENCES barang(id_barang)
);

CREATE TABLE penjualan (
    id_nota VARCHAR(20) PRIMARY KEY,
    id_pelanggan VARCHAR(10),
    id_karyawan VARCHAR(10),
    tgl_penjualan DATETIME DEFAULT CURRENT_TIMESTAMP,
    total_bayar DECIMAL(15,2),
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan),
    FOREIGN KEY (id_karyawan) REFERENCES karyawan(id_karyawan)
);

CREATE TABLE detail_penjualan (
    id_detail INT PRIMARY KEY IDENTITY(1,1),
    id_nota VARCHAR(20),
    id_barang VARCHAR(10),
    jumlah INT,
    subtotal DECIMAL(15,2),
    FOREIGN KEY (id_nota) REFERENCES penjualan(id_nota),
    FOREIGN KEY (id_barang) REFERENCES barang(id_barang)
);

CREATE TABLE booking (
    id_booking VARCHAR(20) PRIMARY KEY,
    id_pelanggan VARCHAR(10),
    id_layanan VARCHAR(10),
    id_karyawan VARCHAR(10),
    tgl_booking DATETIME DEFAULT CURRENT_TIMESTAMP,
    tgl_rencana DATETIME,
    status_booking VARCHAR(20) DEFAULT 'Pending',
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan),
    FOREIGN KEY (id_layanan) REFERENCES layanan(id_layanan),
    FOREIGN KEY (id_karyawan) REFERENCES karyawan(id_karyawan)
);

-- ==========================================================
-- 5. DUMMY DATA LENGKAP (SEMUA KONTAK: 085778240372)
-- ==========================================================

INSERT INTO kategori VALUES ('KAT01', 'Makanan'), ('KAT02', 'Aksesoris');
INSERT INTO supplier VALUES ('SUP01', 'PT. Anabul Jaya', 'Jakarta', '021-12345');

-- 1. LOGIN ADMIN (Username: admin | Pass: admin123)
INSERT INTO karyawan (id_karyawan, nama_karyawan, no_telp, username, password, role) 
VALUES ('K001', 'Admin Utama', '085778240372', 'admin', 'admin123', 'Admin');

-- 2. LOGIN KARYAWAN (Username: kasir1 | Pass: kasir123)
INSERT INTO karyawan (id_karyawan, nama_karyawan, no_telp, username, password, role) 
VALUES ('K002', 'Budi Kasir', '085880482424', 'kasir1', 'kasir123', 'Karyawan');

-- 3. LOGIN CUSTOMER (Username: andi_member | Pass: andi123)
INSERT INTO pelanggan (id_pelanggan, nama_pelanggan, no_hp, username, password, role) 
VALUES ('P001', 'Andi Pembeli', '085123456789', 'andi_member', 'andi123', 'Customer');

-- Tambahan Data
INSERT INTO layanan VALUES ('LYN01', 'Grooming Kucing', 75000, '1 Jam', 'groom.jpg');
INSERT INTO barang (id_barang, id_kategori, nama_barang, harga_jual, stok) 
VALUES ('BRG01', 'KAT01', 'Whiskas 1kg', 60000, 20);

GO
PRINT 'Database Petshop Pro UPDATE BERHASIL!';