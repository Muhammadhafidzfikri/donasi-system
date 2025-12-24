CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);
INSERT INTO admin (username, password) VALUES ('admin@donasi.com', '$2y$10$QsWM1kW.NvPFKWGjwdXFlu9z3QP90YO0hMU5FEzSC3NpZrH2n8kCO'); -- Gantilah dengan password yang sudah di-hash
CREATE TABLE campaigns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL
);
CREATE TABLE donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    amount DECIMAL(10, 2) NOT NULL,
    donation_date DATE NOT NULL
);
ALTER TABLE users ADD COLUMN registration_date DATE NOT NULL;

saya kesulitan menentukan program donasi yang dibuat oleh admin yang akan tampil di user maupun secara keseluruhan. apakah dengan berikut ini sudah efektif/ternormalisasi program_donasi
nama program_donasi
keterangan donasi
tanggal dibuat sesuai dengan tanggal sungguhan 
input tanggal yang di inginkan, sungguhan sesuai  dengan tanggal yang di buat tidak bisa untuk tanggal yang sudah terlewat
input virtual account 
menentukan tanggal hingga kapan donasi ini selesai
menginput nominal jumlah donasi yang ingin terkumpul (goals)

CREATE TABLE program_donasi (
    id_program INT AUTO_INCREMENT PRIMARY KEY,
    nama_program VARCHAR(255) NOT NULL,
    keterangan TEXT NOT NULL,
    tanggal_dibuat DATE NOT NULL,
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE NOT NULL,
    virtual_account VARCHAR(20) NOT NULL,
    nominal_goals DECIMAL(15,2) NOT NULL,
    total_terkumpul DECIMAL(15,2) DEFAULT 0,
    status ENUM('aktif', 'selesai') DEFAULT 'aktif',
    is_visible BOOLEAN DEFAULT TRUE -- Menentukan apakah program ditampilkan di user
);
ALTER TABLE users 
ADD COLUMN registration_date DATE NOT NULL DEFAULT CURRENT_DATE;
