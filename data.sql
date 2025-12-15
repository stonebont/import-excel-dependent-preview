CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100)
);

CREATE TABLE subkategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori_id INT,
    nama_subkategori VARCHAR(100)
);

CREATE TABLE data_excel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori_id INT,
    subkategori_id INT,
    kolom_c VARCHAR(255), -- Data dari C15-C36
    kolom_d VARCHAR(255), -- Data dari D15-D36
    kolom_h VARCHAR(255)  -- Data dari H15-H36
);

-- Data Dummy
INSERT INTO kategori (nama_kategori) VALUES ('Elektronik'), ('Pakaian');
INSERT INTO subkategori (kategori_id, nama_subkategori) VALUES (1, 'Handphone'), (1, 'Laptop'), (2, 'Kemeja'), (2, 'Celana');