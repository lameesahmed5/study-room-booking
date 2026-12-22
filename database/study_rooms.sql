CREATE DATABASE IF NOT EXISTS study_rooms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE study_rooms;

DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS rooms;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    full_name     VARCHAR(100) NOT NULL,
    email         VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role          ENUM('student', 'admin') NOT NULL DEFAULT 'student'
);

CREATE TABLE rooms (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(100) NOT NULL,
    building VARCHAR(100) NOT NULL,
    capacity INT NOT NULL,
    image    VARCHAR(100) NOT NULL
);

CREATE TABLE bookings (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL,
    room_id      INT NOT NULL,
    booking_date DATE NOT NULL,
    start_time   TIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE,
    UNIQUE KEY unique_slot (room_id, booking_date, start_time)
);

INSERT INTO users (full_name, email, password_hash, role) VALUES
('مديرة النظام', 'admin@example.com', '$2y$12$QEr5JIk4t.RyaYw/cAcEEuHrg/7Vx/lW2UTn/IF9j4C5NPOFdrGOy', 'admin'),
('سارة أحمد',   'sara@example.com',  '$2y$12$sHsdQqCgG4FB90k.zUYSUeZcmNUsywG16sG7f3FWcpJuMBvMEB1v.', 'student'),
('نورة خالد',   'noura@example.com', '$2y$12$sHsdQqCgG4FB90k.zUYSUeZcmNUsywG16sG7f3FWcpJuMBvMEB1v.', 'student');

INSERT INTO rooms (name, building, capacity, image) VALUES
('قاعة المذاكرة 101', 'المكتبة المركزية', 4,  'room1.svg'),
('قاعة المذاكرة 102', 'المكتبة المركزية', 6,  'room2.svg'),
('قاعة النقاش 201',   'كلية علوم الحاسب', 8,  'room3.svg'),
('قاعة المشاريع 305', 'كلية علوم الحاسب', 10, 'room4.svg');

INSERT INTO bookings (user_id, room_id, booking_date, start_time) VALUES
(2, 1, '2026-11-25', '09:00'),
(2, 3, '2026-11-26', '13:00'),
(3, 1, '2026-11-25', '10:00'),
(3, 2, '2026-11-27', '08:00');
