-- Database: toko_fathia
-- Sistem Manajemen Penjualan Skincare Beauty Glow

CREATE DATABASE IF NOT EXISTS toko_fathia;
USE toko_fathia;

-- Tabel Barang
CREATE TABLE IF NOT EXISTS barang (
    id_barang VARCHAR(20) PRIMARY KEY,
    nama_barang VARCHAR(255) NOT NULL,
    harga DECIMAL(15, 2) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Pembeli
CREATE TABLE IF NOT EXISTS pembeli (
    id_pembeli VARCHAR(20) PRIMARY KEY,
    nama_pembeli VARCHAR(255) NOT NULL,
    alamat TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Transaksi
CREATE TABLE IF NOT EXISTS transaksi (
    id_transaksi VARCHAR(30) PRIMARY KEY,
    id_pembeli VARCHAR(20) NOT NULL,
    id_barang VARCHAR(20) NOT NULL,
    jumlah INT NOT NULL,
    total_harga DECIMAL(15, 2) NOT NULL,
    tanggal DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pembeli) REFERENCES pembeli(id_pembeli) ON DELETE RESTRICT,
    FOREIGN KEY (id_barang) REFERENCES barang(id_barang) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Data Sample Barang (Produk Skincare)
INSERT INTO barang (id_barang, nama_barang, harga, stok) VALUES
('SKN-001', 'SERUM VITAMIN C BRIGHTENING', 250000, 45),
('SKN-002', 'FACIAL WASH ACNE CONTROL', 85000, 60),
('SKN-003', 'MOISTURIZER HYDRATING CREAM', 175000, 35),
('SKN-004', 'SUNSCREEN SPF 50+ PA++++', 150000, 50),
('SKN-005', 'TONER EXFOLIATING AHA BHA', 135000, 40),
('SKN-006', 'SHEET MASK HYALURONIC ACID', 25000, 100),
('SKN-007', 'EYE CREAM ANTI AGING', 195000, 25),
('SKN-008', 'CLEANSING OIL MAKEUP REMOVER', 165000, 30),
('SKN-009', 'ESSENCE NIACINAMIDE 10%', 220000, 28),
('SKN-010', 'SLEEPING MASK REPAIR', 185000, 22);

-- Insert Data Sample Pembeli
INSERT INTO pembeli (id_pembeli, nama_pembeli, alamat) VALUES
('CUST-001', 'Aulia Rahmawati', 'Jl. Merdeka No. 123, Jakarta Selatan'),
('CUST-002', 'Siti Nurhaliza', 'Jl. Sudirman No. 45, Bandung'),
('CUST-003', 'Dinda Permata', 'Jl. Gatot Subroto No. 78, Surabaya'),
('CUST-004', 'Dewi Lestari', 'Jl. Diponegoro No. 90, Yogyakarta'),
('CUST-005', 'Rani Puspitasari', 'Jl. Ahmad Yani No. 56, Semarang'),
('CUST-006', 'Maya Anggraini', 'Jl. Thamrin No. 34, Jakarta Pusat'),
('CUST-007', 'Fitri Handayani', 'Jl. Asia Afrika No. 12, Bandung');

-- Insert Data Sample Transaksi
INSERT INTO transaksi (id_transaksi, id_pembeli, id_barang, jumlah, total_harga, tanggal) VALUES
('TRX-20251001-001', 'CUST-001', 'SKN-001', 2, 500000, '2025-10-01'),
('TRX-20251002-001', 'CUST-002', 'SKN-004', 3, 450000, '2025-10-02'),
('TRX-20251003-001', 'CUST-003', 'SKN-002', 2, 170000, '2025-10-03'),
('TRX-20251005-001', 'CUST-001', 'SKN-006', 5, 125000, '2025-10-05'),
('TRX-20251006-001', 'CUST-004', 'SKN-003', 1, 175000, '2025-10-06'),
('TRX-20251008-001', 'CUST-005', 'SKN-005', 2, 270000, '2025-10-08'),
('TRX-20251009-001', 'CUST-006', 'SKN-001', 1, 250000, '2025-10-09'),
('TRX-20251010-001', 'CUST-002', 'SKN-008', 1, 165000, '2025-10-10'),
('TRX-20251011-001', 'CUST-007', 'SKN-006', 10, 250000, '2025-10-11'),
('TRX-20251012-001', 'CUST-003', 'SKN-009', 2, 440000, '2025-10-12'),
('TRX-20251013-001', 'CUST-004', 'SKN-004', 2, 300000, '2025-10-13'),
('TRX-20251014-001', 'CUST-001', 'SKN-007', 1, 195000, '2025-10-14');
