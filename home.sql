CREATE DATABASE IF NOT EXISTS home;
USE home;

CREATE TABLE rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_name VARCHAR(100) NOT NULL
);

INSERT INTO rooms (room_name) VALUES
('Ruang Tamu'),
('Kamar Tidur 1'),
('Kamar Tidur 2'),
('Dapur'),
('Kamar Mandi'),
('Garasi');

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL
);

INSERT INTO categories (category_name) VALUES
('Elektronik'),
('Perabotan'),
('Peralatan Dapur'),
('Kebersihan'),
('Alat Taman'),
('Dekorasi');

CREATE TABLE items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(100) NOT NULL,
    room_id INT NOT NULL,
    category_id INT NOT NULL,
    FOREIGN KEY(room_id) REFERENCES rooms(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE CASCADE ON UPDATE CASCADE
);

INSERT INTO items (item_name, room_id, category_id) VALUES
('TV LED 42 inci', 1, 1),           -- Ruang Tamu, Elektronik
('Sofa 3 Dudukan', 1, 2),           -- Ruang Tamu, Perabotan
('Kasur Queen Size', 2, 2),         -- Kamar Tidur 1, Perabotan
('Lemari Pakaian', 2, 2),           -- Kamar Tidur 1, Perabotan
('Kulkas 2 Pintu', 4, 1),           -- Dapur, Elektronik
('Kompor Gas', 4, 3),               -- Dapur, Peralatan Dapur
('Mesin Cuci', 6, 1),               -- Garasi, Elektronik
('Vacuum Cleaner', 6, 4);           -- Garasi, Kebersihan

CREATE TABLE maintenance_tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_name VARCHAR(100) NOT NULL,
    item_id INT NOT NULL,
    FOREIGN KEY(item_id) REFERENCES items(id) ON DELETE CASCADE ON UPDATE CASCADE
);

INSERT INTO maintenance_tasks (task_name, item_id) VALUES
('Bersihkan Filter', 5),         -- Kulkas
('Ganti Selang Gas', 6),         -- Kompor
('Cuci Cover Sofa', 2),          -- Sofa
('Service Mesin', 7),            -- Mesin Cuci
('Vacuum Penyaring Debu', 8);    -- Vacuum Cleaner

CREATE TABLE maintenance_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    date_done DATE NOT NULL,
    FOREIGN KEY(task_id) REFERENCES maintenance_tasks(id) ON DELETE CASCADE ON UPDATE CASCADE
);

INSERT INTO maintenance_logs (task_id, date_done) VALUES
(1, '2025-01-10'),
(2, '2025-01-12'),
(3, '2025-01-15'),
(4, '2025-01-18'),
(5, '2025-01-20');