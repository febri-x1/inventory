
CREATE DATABASE IF NOT EXISTS stockbarang;
USE stockbarang;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

INSERT INTO users (email, password) VALUES ('admin@admin.com', MD5('admin'));

CREATE TABLE barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(100) NOT NULL,
    stok INT NOT NULL DEFAULT 0
);

CREATE TABLE barang_masuk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_barang INT NOT NULL,
    jumlah INT NOT NULL,
    tanggal DATETIME NOT NULL,
    FOREIGN KEY (id_barang) REFERENCES barang(id)
);

CREATE TABLE barang_keluar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_barang INT NOT NULL,
    jumlah INT NOT NULL,
    tanggal DATETIME NOT NULL,
    FOREIGN KEY (id_barang) REFERENCES barang(id)
);
