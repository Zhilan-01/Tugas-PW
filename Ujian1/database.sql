-- Database: db_penjualan_handphone
-- Aplikasi Transaksi Penjualan Handphone

CREATE DATABASE IF NOT EXISTS db_penjualan_handphone;
USE db_penjualan_handphone;

-- Tabel user (login)
CREATE TABLE user (
    id_user INT(11) NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL,
    PRIMARY KEY (id_user)
);

INSERT INTO user (username, password) VALUES
('admin', 'admin');

-- Tabel merek handphone
CREATE TABLE merek (
    id_merek INT(11) NOT NULL AUTO_INCREMENT,
    nama_merek VARCHAR(50) NOT NULL,
    PRIMARY KEY (id_merek)
);

INSERT INTO merek (nama_merek) VALUES
('Samsung'),
('Xiaomi'),
('Apple'),
('Oppo'),
('Vivo');

-- Tabel handphone
CREATE TABLE handphone (
    id_handphone INT(11) NOT NULL AUTO_INCREMENT,
    id_merek INT(11) NOT NULL,
    nama_handphone VARCHAR(100) NOT NULL,
    harga DECIMAL(15,2) NOT NULL,
    stok INT(11) NOT NULL,
    PRIMARY KEY (id_handphone),
    FOREIGN KEY (id_merek) REFERENCES merek(id_merek)
);

INSERT INTO handphone (id_merek, nama_handphone, harga, stok) VALUES
(1, 'Samsung Galaxy A54', 5500000, 10),
(2, 'Xiaomi Redmi Note 13', 3200000, 15),
(3, 'iPhone 13', 11000000, 5);

-- Tabel pelanggan
CREATE TABLE pelanggan (
    id_pelanggan INT(11) NOT NULL AUTO_INCREMENT,
    nama_pelanggan VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    PRIMARY KEY (id_pelanggan)
);

-- Tabel transaksi
CREATE TABLE transaksi (
    id_transaksi INT(11) NOT NULL AUTO_INCREMENT,
    id_pelanggan INT(11) NOT NULL,
    id_handphone INT(11) NOT NULL,
    tanggal DATE NOT NULL,
    jumlah INT(11) NOT NULL,
    total DECIMAL(15,2) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Pending',
    PRIMARY KEY (id_transaksi),
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan),
    FOREIGN KEY (id_handphone) REFERENCES handphone(id_handphone)
);
