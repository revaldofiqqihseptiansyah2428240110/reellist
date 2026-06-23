-- Reellist Database Schema
-- Database: reellist
-- Charset: utf8mb4

CREATE DATABASE IF NOT EXISTS reellist CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE reellist;

-- ============================================
-- TABEL 1: users
-- ============================================
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABEL 2: dracins (Drama China)
-- ============================================
DROP TABLE IF EXISTS dracins;
CREATE TABLE dracins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    original_title VARCHAR(200),
    poster_url VARCHAR(500),
    synopsis TEXT,
    genre VARCHAR(200),
    year INT,
    rating DECIMAL(3,1) DEFAULT 0.0,
    total_episodes INT DEFAULT 0,
    cast TEXT,
    director VARCHAR(200),
    status VARCHAR(50) DEFAULT 'Completed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABEL 3: watchlist
-- ============================================
DROP TABLE IF EXISTS watchlist;
CREATE TABLE watchlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    dracin_id INT NOT NULL,
    status TINYINT DEFAULT 0 COMMENT '0=Rencana, 1=Sedang, 2=Selesai',
    current_episode INT DEFAULT 0,
    user_rating DECIMAL(3,1) DEFAULT NULL,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (dracin_id) REFERENCES dracins(id) ON DELETE CASCADE,
    UNIQUE KEY unique_watchlist (user_id, dracin_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABEL 4: reviews
-- ============================================
DROP TABLE IF EXISTS reviews;
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    dracin_id INT NOT NULL,
    username VARCHAR(50) NOT NULL,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 10),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (dracin_id) REFERENCES dracins(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABEL 5: episode_tracker
-- ============================================
DROP TABLE IF EXISTS episode_tracker;
CREATE TABLE episode_tracker (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    dracin_id INT NOT NULL,
    episode_number INT NOT NULL,
    is_watched TINYINT(1) DEFAULT 0,
    watched_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (dracin_id) REFERENCES dracins(id) ON DELETE CASCADE,
    UNIQUE KEY unique_episode (user_id, dracin_id, episode_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- DUMMY DATA: 8 Drama China Populer
-- ============================================

INSERT INTO dracins (id, title, original_title, poster_url, synopsis, genre, year, rating, total_episodes, cast, director, status) VALUES
(1, 'The Untamed', '陈情令', 'assets/posters/the-untamed.jpg', 
'Wei Wuxian dan Lan Wangji, dua talenta dari klan kultivator yang berbeda, membongkar rahasia gelap di balik serangkaian kejadian misterius yang mengancam dunia kultivator. Dua orang yang sangat berbeda namun memiliki ikatan yang tak terpisahkan.', 
'Fantasy, Wuxia, Bromance', 2019, 9.1, 50, 
'Xiao Zhan, Wang Yibo, Zhu Zanjin, Wang Zhuocheng, Liu Haikuan', 
'Zheng Weiwen, Chen Jialin', 'Completed');

INSERT INTO dracins (id, title, original_title, poster_url, synopsis, genre, year, rating, total_episodes, cast, director, status) VALUES
(2, 'Eternal Love', '三生三世十里桃花', 'assets/posters/eternal-love.jpg', 
'Kisah cinta tiga kehidupan antara Bai Qian, dewi rubah dari sembilan ekor, dan Ye Hua, putra mahkota surga. Cinta mereka diuji oleh takdir, pengorbanan, dan pengkhianatan di tiga alam berbeda.', 
'Fantasy, Romance, Xianxia', 2017, 8.8, 58, 
'Mark Chao, Yang Mi, Dilraba Dilmurat, Vin Zhang, Ken Chang', 
'Lin Yufen', 'Completed');

INSERT INTO dracins (id, title, original_title, poster_url, synopsis, genre, year, rating, total_episodes, cast, director, status) VALUES
(3, 'Word of Honor', '山河令', 'assets/posters/word-of-honor.jpg', 
'Zhou Zishu, mantan pemimpin organisasi intelijen, meninggalkan dunia pembunuhan dan bertemu dengan Wen Kexing, pemimpin misterius dari Valley of Ghosts. Bersama-sama mereka mengungkap rahasia di dunia persilatan.', 
'Wuxia, Bromance, Mystery', 2021, 8.9, 36, 
'Zhang Zhehan, Gong Jun, Zhou Ye, Ma Wenyuan, Sun Xilun', 
'Cheng Zhichao, Li Hongyu', 'Completed');

INSERT INTO dracins (id, title, original_title, poster_url, synopsis, genre, year, rating, total_episodes, cast, director, status) VALUES
(4, 'Hidden Love', '偷偷藏不住', 'assets/posters/hidden-love.jpg', 
'Sang Zhi menyimpan perasaan pada Duan Jiaxu, kakak temannya, sejak masa kecil. Setelah bertemu kembali di universitas, kisah cinta manis mereka perlahan berkembang dari perasaan tersembunyi menjadi cinta yang nyata.', 
'Romance, Youth, Comedy', 2023, 8.5, 25, 
'Zhao Lusi, Chen Zheyuan, Victor Ma, Zeng Li, Qiu Baihao', 
'Li Qingrong', 'Completed');

INSERT INTO dracins (id, title, original_title, poster_url, synopsis, genre, year, rating, total_episodes, cast, director, status) VALUES
(5, 'My Journey to You', '云之羽', 'assets/posters/my-journey-to-you.jpg', 
'Gong Ziyu, pewaris klan Gong, harus membuktikan dirinya layak memimpin. Ia bertemu dengan Yun Weishan, mata-mata yang menyamar sebagai calon pengantinnya. Dua jiwa yang terjebak dalam intrik dan konspirasi menemukan cinta sejati.', 
'Wuxia, Romance, Mystery', 2023, 8.3, 24, 
'Esther Yu, Zhang Linghe, Cheng Lei, Lu Yuxiao, Jin Jing', 
'Guo Jingming', 'Completed');

INSERT INTO dracins (id, title, original_title, poster_url, synopsis, genre, year, rating, total_episodes, cast, director, status) VALUES
(6, 'Love Like the Galaxy', '星汉灿烂', 'assets/posters/love-like-the-galaxy.jpg', 
'Cheng Shaoshang, seorang gadis yang ditinggal orang tuanya sejak kecil, tumbuh menjadi wanita cerdas namun pemberontak. Ia bertemu dengan Ling Buyi, jenderal muda yang dingin namun setia, dan bersama-sama mereka menghadapi intrik istana.', 
'Historical, Romance, Political', 2022, 8.7, 56, 
'Leo Wu, Zhao Lusi, Guo Tao, Zeng Li, Bao Jianfeng', 
'Fei Zhenxiang', 'Completed');

INSERT INTO dracins (id, title, original_title, poster_url, synopsis, genre, year, rating, total_episodes, cast, director, status) VALUES
(7, 'The Longest Day in Chang''an', '长安十二时辰', 'assets/posters/longest-day-changan.jpg', 
'Zhang Xiaojing, seorang mantan polisi yang dipenjara, diberi kesempatan untuk membebaskan dirinya dengan mencegah serangan teroris di Chang''an dalam waktu 12 jam. Ia harus bekerja sama dengan Li Bi, seorang muda cerdas dari istana.', 
'Historical, Thriller, Mystery', 2019, 8.6, 48, 
'Lei Jiayin, Jackson Yee, Zhou Yiran, Cai Lu, Lu Fangsheng', 
'Tsao Ning', 'Completed');

INSERT INTO dracins (id, title, original_title, poster_url, synopsis, genre, year, rating, total_episodes, cast, director, status) VALUES
(8, 'Reset', '开端', 'assets/posters/reset.jpg', 
'Li Shiqing dan Xiao Heyun terjebak dalam loop waktu di sebuah bus yang akan meledak. Setiap kali mereka mati, waktu terus berulang. Mereka harus bekerja sama untuk mengidentifikasi pembom dan mencegah tragedi sebelum terlambat.', 
'Sci-Fi, Thriller, Mystery', 2022, 8.9, 15, 
'Bai Jingting, Zhao Jinmai, Liu Dan, Huang Jue, Liu Tao', 
'Sun Molong', 'Completed');

-- ============================================
-- SEED USER (untuk testing, password: password)
-- ============================================
INSERT INTO users (id, username, password, created_at) VALUES 
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2024-01-01 00:00:00');

-- ============================================
-- SEED WATCHLIST (contoh data untuk admin)
-- ============================================
INSERT INTO watchlist (id, user_id, dracin_id, status, current_episode, user_rating, added_at, updated_at) VALUES
(1, 1, 1, 2, 50, 9.5, '2024-01-15 10:00:00', '2024-01-20 10:00:00'),
(2, 1, 2, 2, 58, 9.0, '2024-01-10 10:00:00', '2024-01-18 10:00:00'),
(3, 1, 3, 1, 20, 8.5, '2024-02-01 10:00:00', '2024-02-10 10:00:00'),
(4, 1, 4, 0, 0, NULL, '2024-02-15 10:00:00', '2024-02-15 10:00:00'),
(5, 1, 5, 1, 12, 8.0, '2024-02-20 10:00:00', '2024-02-25 10:00:00');

-- ============================================
-- SEED REVIEWS (contoh data untuk admin)
-- ============================================
INSERT INTO reviews (id, user_id, dracin_id, username, rating, comment, created_at) VALUES
(1, 1, 1, 'admin', 5, 'Masterpiece! Chemistry Xiao Zhan dan Wang Yibo luar biasa. Ceritanya mendalam dan visualnya memukau.', '2024-01-20 10:00:00'),
(2, 1, 2, 'admin', 5, 'Kisah cinta tiga kehidupan yang sangat emosional. Yang Mi dan Mark Chao sangat pas dalam perannya.', '2024-01-18 10:00:00'),
(3, 1, 3, 'admin', 4, 'Wuxia yang sangat estetik dengan cinematography yang indah. Sayang endingnya terasa terburu-buru.', '2024-02-10 10:00:00'),
(4, 1, 7, 'admin', 5, 'Thriller historical terbaik! Setiap episode penuh ketegangan. Jackson Yee menunjukkan akting yang matang.', '2024-01-25 10:00:00');

-- ============================================
-- SEED EPISODE TRACKER (contoh untuk admin - The Untamed)
-- ============================================
INSERT INTO episode_tracker (id, user_id, dracin_id, episode_number, is_watched, watched_at) VALUES
(1, 1, 1, 1, 1, '2024-01-15 20:00:00'),
(2, 1, 1, 2, 1, '2024-01-15 21:30:00'),
(3, 1, 1, 3, 1, '2024-01-16 19:00:00'),
(4, 1, 1, 4, 1, '2024-01-16 20:30:00'),
(5, 1, 1, 5, 1, '2024-01-17 20:00:00');
