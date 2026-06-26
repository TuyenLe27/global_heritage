-- Xóa cơ sở dữ liệu nếu tồn tại
DROP DATABASE IF EXISTS global_heritage;
CREATE DATABASE global_heritage;
USE global_heritage;

-- Bảng locations (lưu thông tin vị trí)
CREATE TABLE locations (
    location_id INT AUTO_INCREMENT PRIMARY KEY,
    location_name VARCHAR(255) NOT NULL COMMENT 'Tên vị trí (thành phố, quốc gia)',
    latitude DECIMAL(10,8) NOT NULL COMMENT 'Tọa độ vĩ độ',
    longitude DECIMAL(11,8) NOT NULL COMMENT 'Tọa độ kinh độ',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_coordinates (latitude, longitude)
) ENGINE=InnoDB COMMENT 'Lưu thông tin vị trí cho di tích và công ty';

-- Bảng company_info (lưu thông tin công ty)
CREATE TABLE company_info (
    company_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL COMMENT 'Tên công ty',
    address VARCHAR(255) NOT NULL COMMENT 'Địa chỉ công ty',
    latitude DECIMAL(10,8) NOT NULL COMMENT 'Tọa độ vĩ độ',
    longitude DECIMAL(11,8) NOT NULL COMMENT 'Tọa độ kinh độ',
    email VARCHAR(100) NOT NULL COMMENT 'Email liên hệ',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_email CHECK (email LIKE '%@gmail.com'),
    INDEX idx_coordinates (latitude, longitude)
) ENGINE=InnoDB COMMENT 'Lưu thông tin công ty cho mục Contact Us';

-- Bảng monuments (gộp monuments và world_wonders)
CREATE TABLE monuments (
    monument_id INT AUTO_INCREMENT PRIMARY KEY,
    zone ENUM('East', 'West', 'South', 'North') NOT NULL COMMENT 'Vùng địa lý',
    location_id INT NOT NULL COMMENT 'ID vị trí',
    is_wonder TINYINT(1) DEFAULT 0 COMMENT '1: Kỳ quan thế giới, 0: Di tích thông thường',
    short_description TEXT COMMENT 'Mô tả ngắn về di tích/kỳ quan',
    is_active TINYINT(1) DEFAULT 1 COMMENT '1: Hiển thị, 0: Ẩn',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_monuments_location FOREIGN KEY (location_id) REFERENCES locations(location_id) ON DELETE RESTRICT,
    INDEX idx_zone (zone),
    INDEX idx_is_wonder (is_wonder)
) ENGINE=InnoDB COMMENT 'Lưu thông tin di tích và kỳ quan thế giới';

-- Bảng images (lưu ảnh cho di tích/kỳ quan)
CREATE TABLE images (
    image_id INT AUTO_INCREMENT PRIMARY KEY,
    monument_id INT NOT NULL COMMENT 'ID di tích/kỳ quan',
    image_path VARCHAR(255) NOT NULL COMMENT 'Đường dẫn file ảnh',
    alt_text VARCHAR(255) COMMENT 'Văn bản thay thế cho SEO và accessibility',
    is_main TINYINT(1) DEFAULT 0 COMMENT '1: Ảnh chính, 0: Ảnh phụ',
    display_order INT DEFAULT 0 COMMENT 'Thứ tự hiển thị trong gallery',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_images_monument FOREIGN KEY (monument_id) REFERENCES monuments(monument_id) ON DELETE CASCADE,
    INDEX idx_monument_id (monument_id)
) ENGINE=InnoDB COMMENT 'Lưu ảnh cho di tích và kỳ quan';

-- Bảng translations (lưu bản dịch đa ngôn ngữ)
CREATE TABLE translations (
    translation_id INT AUTO_INCREMENT PRIMARY KEY,
    monument_id INT NULL COMMENT 'ID di tích/kỳ quan',
    image_id INT NULL COMMENT 'ID ảnh',
    field_name ENUM('name', 'history', 'description', 'caption') NOT NULL COMMENT 'Tên trường: tên, lịch sử, mô tả, chú thích ảnh',
    language_code VARCHAR(10) NOT NULL COMMENT 'Mã ngôn ngữ: vi, en',
    content TEXT NOT NULL COMMENT 'Nội dung bản dịch',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_translations_monument FOREIGN KEY (monument_id) REFERENCES monuments(monument_id) ON DELETE CASCADE,
    CONSTRAINT fk_translations_image FOREIGN KEY (image_id) REFERENCES images(image_id) ON DELETE CASCADE,
    CONSTRAINT uk_translation UNIQUE (monument_id, image_id, field_name, language_code),
    CONSTRAINT chk_translation_owner CHECK (
        (monument_id IS NOT NULL AND image_id IS NULL) OR 
        (monument_id IS NULL AND image_id IS NOT NULL)
    ),
    INDEX idx_monument_language (monument_id, language_code),
    INDEX idx_image_language (image_id, language_code)
) ENGINE=InnoDB COMMENT 'Lưu bản dịch đa ngôn ngữ';

-- Bảng feedbacks (lưu phản hồi người dùng)
CREATE TABLE feedbacks (
    feedback_id INT AUTO_INCREMENT PRIMARY KEY,
    monument_id INT NULL COMMENT 'ID di tích/kỳ quan',
    name VARCHAR(100) NOT NULL COMMENT 'Tên người gửi',
    email VARCHAR(100) NOT NULL COMMENT 'Email người gửi',
    message TEXT NOT NULL COMMENT 'Nội dung phản hồi',
    rating INT CHECK (rating BETWEEN 1 AND 5) COMMENT 'Đánh giá từ 1-5 sao',
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending' COMMENT 'Trạng thái phản hồi',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_feedbacks_monument FOREIGN KEY (monument_id) REFERENCES monuments(monument_id) ON DELETE SET NULL,
    CONSTRAINT chk_feedback_email CHECK (email LIKE '%@gmail.com'),
    INDEX idx_monument_id (monument_id),
    INDEX idx_status (status)
) ENGINE=InnoDB COMMENT 'Lưu phản hồi người dùng';

-- Bảng visitors (lưu chi tiết lượt truy cập)
CREATE TABLE visitors (
    visit_id INT AUTO_INCREMENT PRIMARY KEY,
    monument_id INT NULL COMMENT 'ID di tích/kỳ quan',
    ip_address VARCHAR(45) NOT NULL COMMENT 'Địa chỉ IP',
    visit_time DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian truy cập',
    CONSTRAINT fk_visitors_monument FOREIGN KEY (monument_id) REFERENCES monuments(monument_id) ON DELETE SET NULL,
    INDEX idx_monument_id (monument_id),
    INDEX idx_visit_time (visit_time)
) ENGINE=InnoDB COMMENT 'Lưu chi tiết lượt truy cập';

USE global_heritage;

-- Thêm dữ liệu vào bảng locations
INSERT INTO locations (location_name, latitude, longitude) VALUES
-- Kỳ quan (7 cái)
('Taj Mahal, Agra, India', 27.175144, 78.042142),              -- East
('Colosseum, Rome, Italy', 41.890251, 12.492373),              -- West
('Machu Picchu, Cusco, Peru', 13.163141, -72.545872),          -- South
('Pyramids of Giza, Cairo, Egypt', 29.979235, 31.134202),      -- North
('Chichen Itza, Yucatan, Mexico', 20.684291, -88.567788),      -- North
('Christ the Redeemer, Rio de Janeiro, Brazil', -22.951916, -43.210487), -- South
('Great Wall of China, Beijing, China', 40.431908, 116.570374), -- East
-- Di tích (12 cái, 3 mỗi vùng)
('Angkor Wat, Siem Reap, Cambodia', 13.412469, 103.866986),    -- East
('Borobudur, Magelang, Indonesia', -7.607857, 110.203974),     -- East
('Hoi An Ancient Town, Vietnam', 15.879138, 108.325779),       -- East
('Eiffel Tower, Paris, France', 48.858370, 2.294481),          -- West
('Big Ben, London, UK', 51.500729, -0.124625),                 -- West
('Notre-Dame Cathedral, Paris, France', 48.853001, 2.349871),  -- West
('Sydney Opera House, Sydney, Australia', -33.856784, 151.215297), -- South
('Uluru, Northern Territory, Australia', -25.344411, 131.036774), -- South
('Great Barrier Reef, Queensland, Australia', -18.287067, 147.699173), -- South
('Stonehenge, Wiltshire, UK', 51.178882, -1.826215),           -- North
('Edinburgh Castle, Edinburgh, UK', 55.948596, -3.199883),     -- North
('Acropolis of Athens, Athens, Greece', 37.971531, 23.725749), -- North
('Global Heritage HQ, Paris, France', 48.856614, 2.352222);    -- Công ty

-- Thêm dữ liệu vào bảng company_info (đã sửa email)
INSERT INTO company_info (name, address, latitude, longitude, email) VALUES
('Global Heritage Inc.', '19 Le Thanh Nghi, Hai Ba Trung, Ha Noi', 21.0030618, 105.8478091, 'contact.globalheritage@gmail.com');

-- Thêm dữ liệu vào bảng monuments (không có short_description)
INSERT INTO monuments (zone, location_id, is_wonder) VALUES
-- Kỳ quan (7 cái)
('East', 1, 1),   -- Taj Mahal
('West', 2, 1),   -- Colosseum
('South', 3, 1),  -- Machu Picchu
('North', 4, 1),  -- Pyramids of Giza
('North', 5, 1),  -- Chichen Itza
('South', 6, 1),  -- -- Christ the Redeemer
('East', 7, 1),   -- Great Wall of China
-- Di tích (12 cái, 3 mỗi vùng)
('East', 8, 0),   -- Angkor Wat
('East', 9, 0),   -- Borobudur
('East', 10, 0),  -- Hoi An Ancient Town
('West', 11, 0),  -- Eiffel Tower
('West', 12, 0),  -- Big Ben
('West', 13, 0),  -- Notre-Dame Cathedral
('South', 14, 0), -- Sydney Opera House
('South', 15, 0), -- Uluru
('South', 16, 0), -- Great Barrier Reef
('North', 17, 0), -- Stonehenge
('North', 18, 0), -- Edinburgh Castle
('North', 19, 0); -- Acropolis of Athens

-- Thêm dữ liệu vào bảng images
INSERT INTO images (monument_id, image_path, alt_text, is_main, display_order) VALUES
-- Kỳ quan
(1, 'assets/images/wonders/1.jpg', 'Taj Mahal main view', 1, 1),   -- Taj Mahal
(1, 'assets/images/wonders/1_1.jpg', 'Taj Mahal side view', 0, 2),
(1, 'assets/images/wonders/1_2.jpg', 'Taj Mahal garden', 0, 3),
(1, 'assets/images/wonders/1_3.jpg', 'Taj Mahal interior', 0, 4),
(1, 'assets/images/wonders/1_4.jpg', 'Taj Mahal night view', 0, 5),
(1, 'assets/images/wonders/1_5.jpg', 'Taj Mahal reflection', 0, 6),
(2, 'assets/images/wonders/2.jpg', 'Colosseum main view', 1, 1),    -- Colosseum
(2, 'assets/images/wonders/2_1.jpg', 'Colosseum interior', 0, 2),
(2, 'assets/images/wonders/2_2.jpg', 'Colosseum exterior', 0, 3),
(2, 'assets/images/wonders/2_3.jpg', 'Colosseum ruins', 0, 4),
(2, 'assets/images/wonders/2_4.jpg', 'Colosseum night', 0, 5),
(2, 'assets/images/wonders/2_5.jpg', 'Colosseum arena', 0, 6),
(3, 'assets/images/wonders/3.jpg', 'Machu Picchu main view', 1, 1), -- Machu Picchu
(3, 'assets/images/wonders/3_1.jpg', 'Machu Picchu ruins', 0, 2),
(3, 'assets/images/wonders/3_2.jpg', 'Machu Picchu landscape', 0, 3),
(3, 'assets/images/wonders/3_3.jpg', 'Machu Picchu temple', 0, 4),
(3, 'assets/images/wonders/3_4.jpg', 'Machu Picchu sunrise', 0, 5),
(3, 'assets/images/wonders/3_5.jpg', 'Machu Picchu path', 0, 6),
(4, 'assets/images/wonders/4.jpg', 'Pyramids of Giza main view', 1, 1), -- Pyramids of Giza
(4, 'assets/images/wonders/4_1.jpg', 'Pyramids with Sphinx', 0, 2),
(4, 'assets/images/wonders/4_2.jpg', 'Pyramids desert', 0, 3),
(4, 'assets/images/wonders/4_3.jpg', 'Pyramids close-up', 0, 4),
(4, 'assets/images/wonders/4_4.jpg', 'Pyramids sunset', 0, 5),
(4, 'assets/images/wonders/4_5.jpg', 'Pyramids interior', 0, 6),
(5, 'assets/images/wonders/5.jpg', 'Chichen Itza main view', 1, 1), -- Chichen Itza
(5, 'assets/images/wonders/5_1.jpg', 'Chichen Itza temple', 0, 2),
(5, 'assets/images/wonders/5_2.jpg', 'Chichen Itza pyramid', 0, 3),
(5, 'assets/images/wonders/5_3.jpg', 'Chichen Itza cenote', 0, 4),
(5, 'assets/images/wonders/5_4.jpg', 'Chichen Itza ruins', 0, 5),
(5, 'assets/images/wonders/5_5.jpg', 'Chichen Itza landscape', 0, 6),
(6, 'assets/images/wonders/6.jpg', 'Christ the Redeemer main view', 1, 1), -- Christ the Redeemer
(6, 'assets/images/wonders/6_1.jpg', 'Christ the Redeemer close-up', 0, 2),
(6, 'assets/images/wonders/6_2.jpg', 'Christ the Redeemer city view', 0, 3),
(6, 'assets/images/wonders/6_3.jpg', 'Christ the Redeemer night', 0, 4),
(6, 'assets/images/wonders/6_4.jpg', 'Christ the Redeemer base', 0, 5),
(6, 'assets/images/wonders/6_5.jpg', 'Christ the Redeemer panorama', 0, 6),
(7, 'assets/images/wonders/7.jpg', 'Great Wall of China main view', 1, 1), -- Great Wall of China
(7, 'assets/images/wonders/7_1.jpg', 'Great Wall landscape', 0, 2),
(7, 'assets/images/wonders/7_2.jpg', 'Great Wall watchtower', 0, 3),
(7, 'assets/images/wonders/7_3.jpg', 'Great Wall snow', 0, 4),
(7, 'assets/images/wonders/7_4.jpg', 'Great Wall sunset', 0, 5),
(7, 'assets/images/wonders/7_5.jpg', 'Great Wall path', 0, 6),
-- Di tích
(8, 'assets/images/monuments/1.jpg', 'Angkor Wat main view', 1, 1),  -- Angkor Wat
(8, 'assets/images/monuments/1_1.jpg', 'Angkor Wat temple detail', 0, 2),
(8, 'assets/images/monuments/1_2.jpg', 'Angkor Wat carvings', 0, 3),
(8, 'assets/images/monuments/1_3.jpg', 'Angkor Wat pond', 0, 4),
(8, 'assets/images/monuments/1_4.jpg', 'Angkor Wat sunrise', 0, 5),
(8, 'assets/images/monuments/1_5.jpg', 'Angkor Wat ruins', 0, 6),
(9, 'assets/images/monuments/2.jpg', 'Borobudur main view', 1, 1),   -- Borobudur
(9, 'assets/images/monuments/2_1.jpg', 'Borobudur stupas', 0, 2),
(9, 'assets/images/monuments/2_2.jpg', 'Borobudur reliefs', 0, 3),
(9, 'assets/images/monuments/2_3.jpg', 'Borobudur dawn', 0, 4),
(9, 'assets/images/monuments/2_4.jpg', 'Borobudur temple', 0, 5),
(9, 'assets/images/monuments/2_5.jpg', 'Borobudur landscape', 0, 6),
(10, 'assets/images/monuments/3.jpg', 'Hoi An main view', 1, 1),     -- Hoi An
(10, 'assets/images/monuments/3_1.jpg', 'Hoi An lanterns', 0, 2),
(10, 'assets/images/monuments/3_2.jpg', 'Hoi An river', 0, 3),
(10, 'assets/images/monuments/3_3.jpg', 'Hoi An market', 0, 4),
(10, 'assets/images/monuments/3_4.jpg', 'Hoi An night', 0, 5),
(10, 'assets/images/monuments/3_5.jpg', 'Hoi An architecture', 0, 6),
(11, 'assets/images/monuments/4.jpg', 'Eiffel Tower main view', 1, 1), -- Eiffel Tower
(11, 'assets/images/monuments/4_1.jpg', 'Eiffel Tower at night', 0, 2),
(11, 'assets/images/monuments/4_2.jpg', 'Eiffel Tower top view', 0, 3),
(11, 'assets/images/monuments/4_3.jpg', 'Eiffel Tower lights', 0, 4),
(11, 'assets/images/monuments/4_4.jpg', 'Eiffel Tower base', 0, 5),
(11, 'assets/images/monuments/4_5.jpg', 'Eiffel Tower panorama', 0, 6),
(12, 'assets/images/monuments/5.jpg', 'Big Ben main view', 1, 1),    -- Big Ben
(12, 'assets/images/monuments/5_1.jpg', 'Big Ben clock face', 0, 2),
(12, 'assets/images/monuments/5_2.jpg', 'Big Ben tower', 0, 3),
(12, 'assets/images/monuments/5_3.jpg', 'Big Ben night', 0, 4),
(12, 'assets/images/monuments/5_4.jpg', 'Big Ben close-up', 0, 5),
(12, 'assets/images/monuments/5_5.jpg', 'Big Ben skyline', 0, 6),
(13, 'assets/images/monuments/6.jpg', 'Notre-Dame main view', 1, 1), -- Notre-Dame
(13, 'assets/images/monuments/6_1.jpg', 'Notre-Dame interior', 0, 2),
(13, 'assets/images/monuments/6_2.jpg', 'Notre-Dame facade', 0, 3),
(13, 'assets/images/monuments/6_3.jpg', 'Notre-Dame gargoyles', 0, 4),
(13, 'assets/images/monuments/6_4.jpg', 'Notre-Dame night', 0, 5),
(13, 'assets/images/monuments/6_5.jpg', 'Notre-Dame restoration', 0, 6),
(14, 'assets/images/monuments/7.jpg', 'Sydney Opera House main view', 1, 1), -- Sydney Opera House
(14, 'assets/images/monuments/7_1.jpg', 'Sydney Opera House harbor view', 0, 2),
(14, 'assets/images/monuments/7_2.jpg', 'Sydney Opera House interior', 0, 3),
(14, 'assets/images/monuments/7_3.jpg', 'Sydney Opera House roof', 0, 4),
(14, 'assets/images/monuments/7_4.jpg', 'Sydney Opera House night', 0, 5),
(14, 'assets/images/monuments/7_5.jpg', 'Sydney Opera House event', 0, 6),
(15, 'assets/images/monuments/8.jpg', 'Uluru main view', 1, 1),     -- Uluru
(15, 'assets/images/monuments/8_1.jpg', 'Uluru sunset', 0, 2),
(15, 'assets/images/monuments/8_2.jpg', 'Uluru rock formation', 0, 3),
(15, 'assets/images/monuments/8_3.jpg', 'Uluru landscape', 0, 4),
(15, 'assets/images/monuments/8_4.jpg', 'Uluru cultural site', 0, 5),
(15, 'assets/images/monuments/8_5.jpg', 'Uluru dawn', 0, 6),
(16, 'assets/images/monuments/9.jpg', 'Great Barrier Reef main view', 1, 1), -- Great Barrier Reef
(16, 'assets/images/monuments/9_1.jpg', 'Great Barrier Reef underwater', 0, 2),
(16, 'assets/images/monuments/9_2.jpg', 'Great Barrier Reef coral', 0, 3),
(16, 'assets/images/monuments/9_3.jpg', 'Great Barrier Reef fish', 0, 4),
(16, 'assets/images/monuments/9_4.jpg', 'Great Barrier Reef aerial', 0, 5),
(16, 'assets/images/monuments/9_5.jpg', 'Great Barrier Reef dive', 0, 6),
(17, 'assets/images/monuments/10.jpg', 'Stonehenge main view', 1, 1), -- Stonehenge
(17, 'assets/images/monuments/10_1.jpg', 'Stonehenge at sunset', 0, 2),
(17, 'assets/images/monuments/10_2.jpg', 'Stonehenge stones', 0, 3),
(17, 'assets/images/monuments/10_3.jpg', 'Stonehenge landscape', 0, 4),
(17, 'assets/images/monuments/10-4.jpg', 'Stonehenge close-up', 0, 5),
(17, 'assets/images/monuments/10_5.jpg', 'Stonehenge dawn', 0, 6),
(18, 'assets/images/monuments/11.jpg', 'Edinburgh Castle main view', 1, 1), -- Edinburgh Castle
(18, 'assets/images/monuments/11_1.jpg', 'Edinburgh Castle courtyard', 0, 2),
(18, 'assets/images/monuments/11_2.jpg', 'Edinburgh Castle walls', 0, 3),
(18, 'assets/images/monuments/11_3.jpg', 'Edinburgh Castle view', 0, 4),
(18, 'assets/images/monuments/11_4.jpg', 'Edinburgh Castle interior', 0, 5),
(18, 'assets/images/monuments/11_5.jpg', 'Edinburgh Castle night', 0, 6),
(19, 'assets/images/monuments/12.jpg', 'Acropolis main view', 1, 1),  -- Acropolis
(19, 'assets/images/monuments/12_1.jpg', 'Acropolis Parthenon', 0, 2),
(19, 'assets/images/monuments/12_2.jpg', 'Acropolis ruins', 0, 3),
(19, 'assets/images/monuments/12_3.jpg', 'Acropolis panorama', 0, 4),
(19, 'assets/images/monuments/12_4.jpg', 'Acropolis columns', 0, 5),
(19, 'assets/images/monuments/12_5.jpg', 'Acropolis sunset', 0, 6);

-- Thêm dữ liệu vào bảng translations
INSERT INTO translations (monument_id, image_id, field_name, language_code, content) VALUES
-- Bản dịch cho monuments (name)
(1, NULL, 'name', 'en', 'Taj Mahal'),
(1, NULL, 'name', 'vi', 'Đền Taj Mahal'),
(2, NULL, 'name', 'en', 'Colosseum'),
(2, NULL, 'name', 'vi', 'Đấu trường Colosseum'),
(3, NULL, 'name', 'en', 'Machu Picchu'),
(3, NULL, 'name', 'vi', 'Machu Picchu'),
(4, NULL, 'name', 'en', 'Pyramids of Giza'),
(4, NULL, 'name', 'vi', 'Kim tự tháp Giza'),
(5, NULL, 'name', 'en', 'Chichen Itza'),
(5, NULL, 'name', 'vi', 'Chichen Itza'),
(6, NULL, 'name', 'en', 'Christ the Redeemer'),
(6, NULL, 'name', 'vi', 'Đức Kitô Cứu Thế'),
(7, NULL, 'name', 'en', 'Great Wall of China'),
(7, NULL, 'name', 'vi', 'Vạn Lý Trường Thành'),
(8, NULL, 'name', 'en', 'Angkor Wat'),
(8, NULL, 'name', 'vi', 'Đền Angkor Wat'),
(9, NULL, 'name', 'en', 'Borobudur'),
(9, NULL, 'name', 'vi', 'Đền Borobudur'),
(10, NULL, 'name', 'en', 'Hoi An Ancient Town'),
(10, NULL, 'name', 'vi', 'Phố cổ Hội An'),
(11, NULL, 'name', 'en', 'Eiffel Tower'),
(11, NULL, 'name', 'vi', 'Tháp Eiffel'),
(12, NULL, 'name', 'en', 'Big Ben'),
(12, NULL, 'name', 'vi', 'Big Ben'),
(13, NULL, 'name', 'en', 'Notre-Dame Cathedral'),
(13, NULL, 'name', 'vi', 'Nhà thờ Đức Bà'),
(14, NULL, 'name', 'en', 'Sydney Opera House'),
(14, NULL, 'name', 'vi', 'Nhà hát Opera Sydney'),
(15, NULL, 'name', 'en', 'Uluru'),
(15, NULL, 'name', 'vi', 'Uluru'),
(16, NULL, 'name', 'en', 'Great Barrier Reef'),
(16, NULL, 'name', 'vi', 'Rạn san hô Great Barrier'),
(17, NULL, 'name', 'en', 'Stonehenge'),
(17, NULL, 'name', 'vi', 'Stonehenge'),
(18, NULL, 'name', 'en', 'Edinburgh Castle'),
(18, NULL, 'name', 'vi', 'Lâu đài Edinburgh'),
(19, NULL, 'name', 'en', 'Acropolis of Athens'),
(19, NULL, 'name', 'vi', 'Đồi Acropolis Athens');


-- Thêm dữ liệu vào bảng feedbacks (đã sửa email)
INSERT INTO feedbacks (monument_id, name, email, message, rating, status) VALUES
(1, 'John Doe', 'john.doe@gmail.com', 'The Taj Mahal is breathtaking!', 5, 'approved'),
(2, 'Jane Smith', 'jane.smith@gmail.com', 'Colosseum is a must-visit!', 4, 'approved'),
(5, 'Alice Brown', 'alice.brown@gmail.com', 'Chichen Itza is stunning.', 5, 'pending'),
(11, 'Bob Wilson', 'bob.wilson@gmail.com', 'Eiffel Tower was amazing at night.', 4, 'approved');

-- Thêm dữ liệu vào bảng visitors
INSERT INTO visitors (monument_id, ip_address) VALUES
(1, '192.168.1.1'),
(2, '192.168.1.2'),
(3, '192.168.1.3'),
(4, '192.168.1.4'),
(5, '192.168.1.5'),
(6, '192.168.1.6'),
(7, '192.168.1.7'),
(8, '192.168.1.8'),
(9, '192.168.1.9'),
(10, '192.168.1.10'),
(11, '192.168.1.11'),
(12, '192.168.1.12'),
(13, '192.168.1.13'),
(14, '192.168.1.14'),
(15, '192.168.1.15'),
(16, '192.168.1.16'),
(17, '192.168.1.17'),
(18, '192.168.1.18'),
(19, '192.168.1.19');

SELECT * FROM locations;
SELECT * FROM company_info;
SELECT * FROM monuments;
SELECT * FROM images;
SELECT * FROM translations;
SELECT * FROM feedbacks;
SELECT * FROM visitors;

-- Thêm dữ liệu vào bảng translations
INSERT INTO translations (monument_id, image_id, field_name, language_code, content) VALUES
-- Bản dịch cho monuments (name)
(1, NULL, 'name', 'en', 'Taj Mahal'),
(1, NULL, 'name', 'vi', 'Đền Taj Mahal'),
(2, NULL, 'name', 'en', 'Colosseum'),
(2, NULL, 'name', 'vi', 'Đấu trường Colosseum'),
(3, NULL, 'name', 'en', 'Machu Picchu'),
(3, NULL, 'name', 'vi', 'Machu Picchu'),
(4, NULL, 'name', 'en', 'Pyramids of Giza'),
(4, NULL, 'name', 'vi', 'Kim tự tháp Giza'),
(5, NULL, 'name', 'en', 'Chichen Itza'),
(5, NULL, 'name', 'vi', 'Chichen Itza'),
(6, NULL, 'name', 'en', 'Christ the Redeemer'),
(6, NULL, 'name', 'vi', 'Đức Kitô Cứu Thế'),
(7, NULL, 'name', 'en', 'Great Wall of China'),
(7, NULL, 'name', 'vi', 'Vạn Lý Trường Thành'),
(8, NULL, 'name', 'en', 'Angkor Wat'),
(8, NULL, 'name', 'vi', 'Đền Angkor Wat'),
(9, NULL, 'name', 'en', 'Borobudur'),
(9, NULL, 'name', 'vi', 'Đền Borobudur'),
(10, NULL, 'name', 'en', 'Hoi An Ancient Town'),
(10, NULL, 'name', 'vi', 'Phố cổ Hội An'),
(11, NULL, 'name', 'en', 'Eiffel Tower'),
(11, NULL, 'name', 'vi', 'Tháp Eiffel'),
(12, NULL, 'name', 'en', 'Big Ben'),
(12, NULL, 'name', 'vi', 'Big Ben'),
(13, NULL, 'name', 'en', 'Notre-Dame Cathedral'),
(13, NULL, 'name', 'vi', 'Nhà thờ Đức Bà'),
(14, NULL, 'name', 'en', 'Sydney Opera House'),
(14, NULL, 'name', 'vi', 'Nhà hát Opera Sydney'),
(15, NULL, 'name', 'en', 'Uluru'),
(15, NULL, 'name', 'vi', 'Uluru'),
(16, NULL, 'name', 'en', 'Great Barrier Reef'),
(16, NULL, 'name', 'vi', 'Rạn san hô Great Barrier'),
(17, NULL, 'name', 'en', 'Stonehenge'),
(17, NULL, 'name', 'vi', 'Stonehenge'),
(18, NULL, 'name', 'en', 'Edinburgh Castle'),
(18, NULL, 'name', 'vi', 'Lâu đài Edinburgh'),
(19, NULL, 'name', 'en', 'Acropolis of Athens'),
(19, NULL, 'name', 'vi', 'Đồi Acropolis Athens'),
-- Bản dịch cho monuments (description - thay thế short_description)
(1, NULL, 'description', 'en', 'The Taj Mahal is an ivory-white marble mausoleum in Agra, India, commissioned by Emperor Shah Jahan in 1632 to honor his beloved wife Mumtaz Mahal, who died during childbirth. A UNESCO World Heritage Site, it epitomizes Mughal architecture, blending Persian, Indian, and Islamic elements with breathtaking symmetry. Its central dome, flanked by four minarets, creates a harmonious silhouette against the sky, reflecting perfect balance. Intricate pietra dura inlays, featuring floral motifs, gemstones, and Quranic calligraphy, adorn the walls, showcasing unparalleled craftsmanship. The reflective pool and lush gardens enhance its ethereal beauty, especially at sunrise when the marble glows with a soft, otherworldly light. Over 7 million visitors annually explore its mosque, guesthouse, and expansive courtyards, captivated by its grandeur. Shah Jahan’s poignant love story infuses the monument with emotional depth, making it a global symbol of devotion. Conservation efforts combat pollution, humidity, and structural wear to preserve its pristine condition. The Taj Mahal’s jali screens and marble latticework reflect Mughal opulence, mesmerizing tourists, architects, and historians. Restoration projects, supported by international teams, ensure its legacy endures for future generations. The monument’s serene ambiance and architectural brilliance draw scholars and romantics alike, offering a glimpse into Mughal artistry. Its intricate details, from geometric patterns to delicate carvings, highlight the era’s aesthetic sophistication. The Taj Mahal’s construction involved thousands of artisans, symbolizing human creativity and dedication. Its status as a cultural icon transcends borders, inspiring awe and reverence worldwide. The monument’s enduring allure lies in its fusion of architectural genius, emotional narrative, and timeless elegance, captivating hearts across centuries with its profound beauty.

'),
(1, NULL, 'description', 'vi', 'Đền Taj Mahal là lăng tẩm đá cẩm thạch trắng ngà ở Agra, Ấn Độ, được Hoàng đế Shah Jahan xây dựng năm 1632 để tưởng nhớ người vợ yêu dấu Mumtaz Mahal, qua đời khi sinh con. Là Di sản Thế giới UNESCO, nó tiêu biểu cho kiến trúc Mughal, kết hợp phong cách Ba Tư, Ấn Độ và Hồi giáo với sự đối xứng tuyệt đẹp. Mái vòm trung tâm, bao quanh bởi bốn tháp minaret, tạo đường nét hài hòa trên nền trời, thể hiện sự cân bằng hoàn hảo. Họa tiết pietra dura tinh xảo với hoa văn, đá quý và thư pháp Quranic trang trí tường, thể hiện tay nghề thủ công đỉnh cao. Hồ phản chiếu và vườn xanh làm tăng vẻ đẹp huyền ảo, đặc biệt lúc bình minh khi đá cẩm thạch phát sáng dịu nhẹ. Hơn 7 triệu du khách mỗi năm khám phá nhà thờ Hồi giáo, nhà khách và sân rộng, bị cuốn hút bởi vẻ lộng lẫy. Câu chuyện tình của Shah Jahan mang đến chiều sâu cảm xúc, khiến Taj Mahal trở thành biểu tượng tình yêu toàn cầu. Nỗ lực bảo tồn chống lại ô nhiễm, độ ẩm và hao mòn cấu trúc để giữ trạng thái nguyên sơ. Màn j of the Taj Mahal’s jali và lưới đá cẩm thạch phản ánh sự xa hoa Mughal, mê hoặc du khách, kiến trúc sư và sử gia. Các dự án phục hồi, được đội ngũ quốc tế hỗ trợ, đảm bảo di sản trường tồn cho thế hệ sau. Không khí thanh tịnh và sự tài hoa kiến trúc thu hút học giả và những người lãng mạn, mang đến cái nhìn về nghệ thuật Mughal. Chi tiết phức tạp, từ hoa văn hình học đến chạm khắc tinh tế, làm nổi bật sự tinh xảo thẩm mỹ của thời đại. Việc xây dựng Taj Mahal cần hàng ngàn nghệ nhân, tượng trưng cho sáng tạo và cống hiến của con người. Vị thế biểu tượng văn hóa của nó vượt qua biên giới, truyền cảm hứng và sự kính trọng toàn cầu. Sức hút trường tồn của Taj Mahal nằm ở sự kết hợp giữa thiên tài kiến trúc, câu chuyện cảm động và sự thanh lịch vượt thời gian, mê hoặc lòng người qua nhiều thế kỷ với vẻ đẹp sâu sắc.  

'),
(2, NULL, 'description', 'en', 'The Colosseum is an ancient amphitheater in Rome, Italy, constructed between 70-80 CE under Emperor Vespasian and completed by Titus. The largest amphitheater ever built, it accommodated up to 80,000 spectators for gladiatorial contests, animal hunts, and public spectacles that showcased Roman imperial might. Its elliptical design, with tiered seating and an underground hypogeum, highlights Roman engineering prowess. The travertine facade, adorned with arches and vaulted corridors, remains awe-inspiring despite damage from earthquakes and stone looting over centuries. Visitors explore the hypogeum, envisioning gladiators preparing amid the roar of ancient crowds. A UNESCO World Heritage Site, it draws millions annually, offering a vivid glimpse into Roman culture, entertainment, and social hierarchy. Conservation efforts, including ongoing restorations, preserve its structural integrity and uncover new archaeological details. The Colosseum’s robust arches and innovative design have influenced modern stadium architecture worldwide. Its historical significance as a center of imperial power and public spectacle endures, captivating history enthusiasts and scholars. Excavations continue to reveal artifacts, enriching our understanding of its past. The Colosseum’s enduring legacy lies in its architectural innovation, cultural impact, and ability to transport visitors back to Rome’s glory days. Its monumental scale and intricate details, from the hypogeum’s trapdoors to the arena’s grandeur, inspire awe across generations.

'),
(2, NULL, 'description', 'vi', 'Đấu trường Colosseum là nhà hát vòng cổ đại ở Rome, Ý, được xây dựng từ năm 70-80 sau Công nguyên dưới thời Hoàng đế Vespasian và hoàn thành bởi Titus. Là đấu trường lớn nhất từng được xây, nó chứa tới 80.000 khán giả cho các trận đấu gladiator, săn thú và sự kiện công cộng thể hiện sức mạnh đế quốc La Mã. Thiết kế hình elip với ghế ngồi phân cấp và hầm hypogeum làm nổi bật tài năng kỹ thuật La Mã. Mặt tiền đá vôi, trang trí bằng vòm và hành lang mái vòm, vẫn gây kinh ngạc dù bị hư hại bởi động đất và cướp đá qua nhiều thế kỷ. Du khách khám phá hypogeum, tưởng tượng gladiator chuẩn bị giữa tiếng hò reo của đám đông xưa. Là Di sản Thế giới UNESCO, nơi đây thu hút hàng triệu người mỗi năm, mang đến cái nhìn sống động về văn hóa, giải trí và hệ thống xã hội La Mã. Nỗ lực bảo tồn, bao gồm các dự án phục hồi, giữ vững cấu trúc và hé lộ chi tiết khảo cổ mới. Các vòm kiên cố và thiết kế sáng tạo ảnh hưởng đến kiến trúc sân vận động hiện đại toàn cầu. Ý nghĩa lịch sử như trung tâm quyền lực và giải trí trường tồn, mê hoặc người yêu lịch sử và học giả. Các cuộc khai quật tiếp tục tìm thấy hiện vật, làm giàu hiểu biết về quá khứ. Di sản trường tồn của Colosseum nằm ở sự đổi mới kiến trúc, tác động văn hóa và khả năng đưa du khách trở về thời kỳ vinh quang của La Mã. Quy mô hoành tráng và chi tiết phức tạp, từ cửa sập hypogeum đến sự hùng vĩ của đấu trường, truyền cảm hứng qua nhiều thế hệ.  

'),
(3, NULL, 'description', 'en', 'Machu Picchu is an ancient Incan city nestled high in Peru’s Andes Mountains, built in the 15th century under Emperor Pachacuti. Perched at 2,430 meters, this UNESCO World Heritage Site, often called the “Lost City,” features terraced fields, stone structures, and sacred temples like the Temple of the Sun. Its remote location shielded it from Spanish conquest, preserving its pristine state. Rediscovered in 1911 by Hiram Bingham, it showcases Incan engineering with precise, mortarless stonework and astronomical alignments. Visitors trek the Inca Trail or arrive by train, captivated by its mystical aura and breathtaking mountain vistas. The Intihuatana stone and sacred plazas reflect Incan spirituality and deep connection to nature. Conservation efforts limit tourism’s impact, protecting delicate structures from wear and environmental changes. Machu Picchu’s blend of architecture and natural beauty draws adventurers, archaeologists, and historians, offering profound insights into Incan culture, agriculture, and cosmology. Its enduring mystery, from its purpose to its abandonment, continues to fascinate scholars worldwide. The site’s serene ambiance and rugged setting make it a global treasure, symbolizing human ingenuity and spiritual reverence across centuries.

'),
(3, NULL, 'description', 'vi', 'Machu Picchu là thành phố cổ của người Inca nằm cao trên dãy Andes ở Peru, được xây dựng vào thế kỷ 15 dưới thời Hoàng đế Pachacuti. Nằm ở độ cao 2.430 mét, Di sản Thế giới UNESCO này, thường gọi là “Thành phố Mất tích,” có các cánh đồng bậc thang, công trình đá và đền thờ thiêng như Đền Mặt Trời. Vị trí hẻo lánh bảo vệ nó khỏi cuộc chinh phục Tây Ban Nha, giữ gìn trạng thái nguyên sơ. Được Hiram Bingham tái khám phá năm 1911, nơi đây thể hiện kỹ thuật Inca với đá ghép chính xác không dùng vữa và căn chỉnh thiên văn. Du khách đi bộ theo Đường mòn Inca hoặc đến bằng tàu, bị mê hoặc bởi vẻ huyền bí và cảnh quan núi non ngoạn mục. Đá Intihuatana và quảng trường thiêng phản ánh tâm linh Inca và sự kết nối sâu sắc với thiên nhiên. Nỗ lực bảo tồn giới hạn tác động du lịch, bảo vệ các cấu trúc mỏng manh khỏi hao mòn và thay đổi môi trường. Sự kết hợp kiến trúc và vẻ đẹp tự nhiên của Machu Picchu thu hút nhà thám hiểm, khảo cổ gia và sử gia, mang đến cái nhìn sâu sắc về văn hóa, nông nghiệp và vũ trụ học Inca. Bí ẩn trường tồn, từ mục đích đến sự bỏ hoang, tiếp tục mê hoặc các học giả toàn cầu. Không khí thanh tịnh và khung cảnh gồ ghề khiến nó trở thành báu vật toàn cầu, biểu tượng cho sự khéo léo và lòng tôn kính tâm linh của con người qua nhiều thế kỷ.  

'),
(4, NULL, 'description', 'en', 'The Pyramids of Giza, near Cairo, Egypt, are ancient structures built as tombs for pharaohs during the Old Kingdom around 2630 BCE. The Great Pyramid, constructed for Pharaoh Khufu, is the largest and one of the Seven Wonders of the Ancient World. Made of limestone and granite, the pyramids align precisely with cardinal points, showcasing Egyptian engineering genius. The complex includes Khafre and Menkaure’s pyramids, the Great Sphinx, and smaller tombs, reflecting ancient Egypt’s grandeur. Workers used ramps and levers to move millions of stone blocks, a feat still debated by scholars. A UNESCO World Heritage Site, it attracts millions who explore its chambers and marvel at its monumental scale. Conservation efforts protect against erosion, urban encroachment, and environmental challenges, preserving their majesty. The pyramids’ spiritual significance reflects ancient Egypt’s belief in the afterlife and divine kingship. Their enduring mystery, from construction techniques to cultural roles, inspires awe and scholarly inquiry. The Pyramids of Giza symbolize human ambition, architectural prowess, and cultural legacy, captivating visitors across millennia with their timeless grandeur.

'),
(4, NULL, 'description', 'vi', 'Kim tự tháp Giza, gần Cairo, Ai Cập, là các công trình cổ đại xây làm lăng mộ cho các pharaoh thời Vương quốc Cổ khoảng 2630 trước Công nguyên. Kim tự tháp Lớn, xây cho Pharaoh Khufu, là lớn nhất và là một trong Bảy Kỳ quan Thế giới Cổ đại. Làm từ đá vôi và granite, các kim tự tháp căn chỉnh chính xác với các điểm phương vị, thể hiện thiên tài kỹ thuật Ai Cập. Khu phức hợp bao gồm kim tự tháp của Khafre, Menkaure, tượng Nhân sư Lớn và các lăng nhỏ hơn, phản ánh sự vĩ đại của Ai Cập cổ đại. Công nhân dùng ramp và đòn bẩy di chuyển hàng triệu khối đá, kỳ công vẫn gây tranh luận giữa các học giả. Là Di sản Thế giới UNESCO, nơi đây thu hút hàng triệu người khám phá các phòng bên trong và kinh ngạc trước quy mô hoành tráng. Nỗ lực bảo tồn chống lại xói mòn, đô thị hóa và thách thức môi trường, giữ gìn vẻ uy nghi. Ý nghĩa tâm linh của kim tự tháp phản ánh niềm tin của Ai Cập cổ đại vào kiếp sau và vương quyền thần thánh. Bí ẩn trường tồn, từ kỹ thuật xây dựng đến vai trò văn hóa, truyền cảm hứng và nghiên cứu học thuật. Kim tự tháp Giza tượng trưng cho tham vọng con người, tài năng kiến trúc và di sản văn hóa, mê hoặc du khách qua hàng thiên niên kỷ với vẻ hùng vĩ vượt thời gian.  

'),
(5, NULL, 'description', 'en', 'Chichen Itza is a large pre-Columbian city in Mexico’s Yucatan Peninsula, a thriving center of the Maya civilization from the 7th to 12th centuries. A UNESCO World Heritage Site, it features the iconic El Castillo pyramid, a step pyramid with 365 steps symbolizing the solar year, reflecting the Maya’s advanced calendrical knowledge. The Great Ball Court, the largest in Mesoamerica, hosted ritualistic games tied to cosmology, where players competed in life-or-death matches. The Temple of the Warriors, adorned with intricate carvings of warriors, jaguars, and deities, showcases Maya-Toltec artistic fusion. The Sacred Cenote, a natural sinkhole, was a site for ceremonial offerings, including jade, gold, and human sacrifices, underscoring Maya spiritual beliefs. The site’s astronomical precision, such as the serpent shadow descending El Castillo’s steps during equinoxes, demonstrates the Maya’s sophisticated understanding of celestial mechanics. Visitors explore its sprawling ruins, marveling at the blend of Maya and Toltec architectural styles, evident in the Chac Mool statues and feathered serpent motifs. Conservation efforts preserve its limestone structures from weathering, humidity, and tourism’s impact, ensuring longevity. Chichen Itza’s cosmological, mathematical, and cultural legacy captivates archaeologists, historians, and tourists, offering a vivid window into the Maya’s intellectual and spiritual grandeur. Its enduring mystery, from the purpose of its rituals to its eventual decline, continues to inspire global fascination. The site’s vibrant history, with its observatories like El Caracol and detailed bas-reliefs, reveals the Maya’s scientific and artistic achievements. Guided tours provide insights into the city’s role as a political and economic hub, connecting distant Maya regions. The surrounding jungle and cenotes add to its mystical ambiance, drawing adventurers seeking to unravel its secrets. Annual equinox events attract crowds to witness the serpent shadow, a testament to Maya ingenuity. Chichen Itza’s monumental scale, intricate iconography, and historical depth make it a timeless treasure of human achievement, symbolizing the Maya’s enduring contributions to world heritage.


'),
(5, NULL, 'description', 'vi', 'Chichen Itza là thành phố lớn thời tiền Colombo ở bán đảo Yucatan, Mexico, trung tâm phồn thịnh của văn minh Maya từ thế kỷ 7 đến 12. Là Di sản Thế giới UNESCO, nơi đây nổi bật với kim tự tháp El Castillo, kim tự tháp bậc thang với 365 bậc tượng trưng cho năm dương lịch, phản ánh kiến thức lịch tiên tiến của người Maya. Sân bóng lớn, lớn nhất Mesoamerica, tổ chức các trò chơi nghi lễ liên quan đến vũ trụ học, nơi người chơi thi đấu trong các trận sống còn. Đền Chiến binh, trang trí bằng chạm khắc tinh xảo về chiến binh, báo đốm và thần linh, thể hiện sự hòa trộn nghệ thuật Maya-Toltec. Cenote Thiêng, một hố sụt tự nhiên, là nơi dâng lễ vật như ngọc bích, vàng và cả hy sinh người, nhấn mạnh niềm tin tâm linh Maya. Độ chính xác thiên văn, như bóng rắn trườn xuống bậc El Castillo vào xuân phân, chứng tỏ sự hiểu biết tinh vi của Maya về cơ học thiên thể. Du khách khám phá tàn tích rộng lớn, kinh ngạc trước sự kết hợp phong cách kiến trúc Maya và Toltec, rõ ràng qua tượng Chac Mool và họa tiết rắn lông vũ. Nỗ lực bảo tồn giữ gìn các công trình đá vôi khỏi thời tiết, độ ẩm và tác động du lịch, đảm bảo trường tồn. Di sản vũ trụ học, toán học và văn hóa của Chichen Itza mê hoặc khảo cổ gia, sử gia và du khách, mang đến cái nhìn sống động về sự vĩ đại trí tuệ và tâm linh của người Maya. Bí ẩn trường tồn, từ mục đích nghi lễ đến sự suy tàn, tiếp tục khơi gợi sự tò mò toàn cầu. Lịch sử sôi động, với các đài quan sát như El Caracol và phù điêu chi tiết, tiết lộ thành tựu khoa học và nghệ thuật của Maya. Các tour hướng dẫn cung cấp thông tin về vai trò của thành phố như trung tâm chính trị và kinh tế, kết nối các vùng Maya xa xôi. Rừng rậm xung quanh và các cenote làm tăng không khí huyền bí, thu hút nhà thám hiểm muốn giải mã bí mật. Các sự kiện xuân phân hàng năm thu hút đám đông chứng kiến bóng rắn, minh chứng cho sự khéo léo của Maya. Quy mô hoành tráng, biểu tượng phức tạp và chiều sâu lịch sử của Chichen Itza khiến nó trở thành báu vật vượt thời gian của thành tựu con người, tượng trưng cho những đóng góp trường tồn của Maya vào di sản thế giới.  



'),
(6, NULL, 'description', 'en', 'Christ the Redeemer is an iconic Art Deco statue of Jesus Christ atop Corcovado Mountain in Rio de Janeiro, Brazil, completed in 1931. Designed by French sculptor Paul Landowski and executed by Brazilian engineer Heitor da Silva Costa, it stands 30 meters tall with arms outstretched, symbolizing peace, embrace, and divine protection. Made of reinforced concrete and clad in soapstone, it offers panoramic views of Rio’s vibrant cityscape, beaches, and Guanabara Bay. A UNESCO World Heritage Site, it attracts millions who ascend by cog train or hiking trails, marveling at its serene expression and monumental scale. Its construction on steep, rugged terrain was an engineering marvel, requiring innovative solutions to transport heavy materials up the 710-meter peak. Annual festivals, such as Rio’s Carnival, and dazzling light shows illuminate the statue, transforming it into a beacon of cultural celebration. Conservation efforts protect it from lightning strikes, erosion, and environmental wear, ensuring its longevity as a global landmark. Christ the Redeemer embodies Brazil’s deep Catholic faith, cultural identity, and artistic heritage, uniting people worldwide with its universal message of hope, love, and spiritual reflection. The statue’s creation involved collaboration with local and international artisans, reflecting a fusion of global artistic influences. Its serene presence has inspired countless works of art, literature, and music, cementing its status as a cultural icon. Visitors often describe a profound sense of awe, standing beneath its outstretched arms, feeling connected to both nature and spirituality. The statue’s strategic location offers breathtaking vistas of Sugarloaf Mountain and Copacabana Beach, enhancing its allure. Regular maintenance, including structural inspections and cleaning, preserves its pristine condition against tropical weather. Christ the Redeemer’s timeless allure lies in its ability to transcend cultural and religious boundaries, symbolizing unity and compassion. Its role in global events, such as papal visits and international gatherings, underscores its significance as a beacon of peace. The statue’s enduring legacy continues to inspire millions, drawing pilgrims, tourists, and photographers to experience its majestic presence and profound symbolism.



'),
(6, NULL, 'description', 'vi', 'Đức Kitô Cứu Thế là tượng Art Deco biểu tượng của Chúa Giêsu trên núi Corcovado ở Rio de Janeiro, Brazil, hoàn thành năm 1931. Do nhà điêu khắc Pháp Paul Landowski thiết kế và kỹ sư Brazil Heitor da Silva Costa thực hiện, tượng cao 30 mét với cánh tay dang rộng, tượng trưng cho hòa bình, bao dung và sự che chở thần thánh. Làm từ bê tông cốt thép và phủ đá xà phòng, nó mang đến tầm nhìn toàn cảnh thành phố Rio sôi động, các bãi biển và vịnh Guanabara. Là Di sản Thế giới UNESCO, nơi đây thu hút hàng triệu người đi tàu răng cưa hoặc đường mòn, chiêm ngưỡng biểu cảm thanh tịnh và quy mô lớn lao. Việc xây dựng trên địa hình dốc, gồ ghề là kỳ tích kỹ thuật, đòi hỏi các giải pháp sáng tạo để vận chuyển vật liệu nặng lên đỉnh cao 710 mét. Các lễ hội thường niên, như Carnival Rio, và show ánh sáng rực rỡ thắp sáng tượng, biến nó thành ngọn hải đăng của lễ hội văn hóa. Nỗ lực bảo tồn bảo vệ tượng khỏi sét đánh, xói mòn và hao mòn môi trường, đảm bảo trường tồn như một cột mốc toàn cầu. Đức Kitô Cứu Thế thể hiện niềm tin Công giáo sâu sắc, bản sắc văn hóa và di sản nghệ thuật Brazil, gắn kết mọi người toàn cầu với thông điệp phổ quát về hy vọng, tình yêu và suy ngẫm tâm linh. Việc tạo ra tượng có sự hợp tác giữa các nghệ nhân địa phương và quốc tế, phản ánh sự hòa trộn của ảnh hưởng nghệ thuật toàn cầu. Sự hiện diện thanh tịnh đã truyền cảm hứng cho vô số tác phẩm nghệ thuật, văn học và âm nhạc, củng cố vị thế biểu tượng văn hóa. Du khách thường mô tả cảm giác kinh ngạc sâu sắc, đứng dưới đôi tay dang rộng, cảm nhận sự kết nối với thiên nhiên và tâm linh. Vị trí chiến lược của tượng mang đến tầm nhìn ngoạn mục của Núi Sugarloaf và Bãi biển Copacabana, làm tăng sức hút. Bảo trì định kỳ, bao gồm kiểm tra cấu trúc và làm sạch, giữ gìn tình trạng nguyên sơ trước thời tiết nhiệt đới. Sức hút vượt thời gian của Đức Kitô Cứu Thế nằm ở khả năng vượt qua ranh giới văn hóa và tôn giáo, tượng trưng cho sự thống nhất và lòng trắc ẩn. Vai trò của nó trong các sự kiện toàn cầu, như chuyến thăm của giáo hoàng và các cuộc tụ họp quốc tế, nhấn mạnh ý nghĩa như ngọn hải đăng hòa bình. Di sản trường tồn của tượng tiếp tục truyền cảm hứng cho hàng triệu người, thu hút khách hành hương, du khách và nhiếp ảnh gia trải nghiệm sự hiện diện uy nghi và biểu tượng sâu sắc.  


'),
(7, NULL, 'description', 'en', 'The Great Wall of China is a monumental series of fortifications stretching over 21,000 kilometers across northern China, initially built from the 7th century BC to protect against invasions, particularly from Mongol tribes. The Ming Dynasty (1368–1644) significantly enhanced its stone and brick structures, incorporating watchtowers, garrisons, and beacon towers for defense and communication. Spanning rugged mountains, arid deserts, and vast plains, it showcases Chinese military engineering and strategic foresight. Sections like Badaling and Mutianyu are popular for their accessibility and breathtaking views, drawing millions of visitors annually. A UNESCO World Heritage Site, it offers trekkers a journey through China’s imperial history and scenic landscapes. Construction involved millions of laborers, soldiers, and prisoners working in grueling conditions, reflecting immense human effort and sacrifice. Conservation efforts combat erosion, vandalism, and tourism’s impact, preserving its structural integrity and historical value. The Great Wall symbolizes China’s resilience, unity, and enduring imperial legacy, captivating visitors with its colossal scale and intricate design. Its watchtowers, strategically placed, facilitated rapid communication across vast distances, showcasing advanced military tactics. The wall’s cultural significance is celebrated in Chinese literature, art, and folklore, embedding it in national identity. Visitors often hike challenging sections, experiencing the wall’s rugged beauty and historical depth firsthand. Restoration projects, supported by international organizations, ensure its preservation against environmental challenges. The Great Wall’s role in protecting the Silk Road trade routes highlights its economic importance. Its enduring presence continues to inspire awe, drawing historians, adventurers, and tourists seeking to connect with China’s storied past. The wall’s monumental legacy as a feat of human ingenuity and determination remains a global icon of cultural and historical significance.


'),
(7, NULL, 'description', 'vi', 'Vạn Lý Trường Thành là chuỗi công sự hoành tráng trải dài hơn 21.000 km qua miền bắc Trung Quốc, bắt đầu xây từ thế kỷ 7 trước Công nguyên để chống lại các cuộc xâm lược, đặc biệt từ bộ lạc Mông Cổ. Triều Minh (1368–1644) cải tiến đáng kể bằng đá và gạch, thêm tháp canh, đồn trú và tháp báo hiệu để phòng thủ và liên lạc. Trải qua núi non gồ ghề, sa mạc khô cằn và đồng bằng rộng lớn, nó thể hiện tài năng kỹ thuật quân sự và tầm nhìn chiến lược Trung Quốc. Các đoạn như Bát Đạt Lĩnh và Mộ Điền Dục nổi tiếng với tính dễ tiếp cận và cảnh quan ngoạn mục, thu hút hàng triệu du khách mỗi năm. Là Di sản Thế giới UNESCO, nó mang đến hành trình qua lịch sử đế quốc Trung Quốc và cảnh quan hùng vĩ. Xây dựng cần hàng triệu lao động, binh lính và tù nhân làm việc trong điều kiện khắc nghiệt, phản ánh nỗ lực và hy sinh to lớn. Nỗ lực bảo tồn đối phó xói mòn, phá hoại và tác động du lịch, giữ gìn tính toàn vẹn cấu trúc và giá trị lịch sử. Vạn Lý Trường Thành tượng trưng cho sự kiên cường, thống nhất và di sản đế quốc trường tồn, mê hoặc du khách với quy mô khổng lồ và thiết kế tinh xảo. Các tháp canh, bố trí chiến lược, hỗ trợ liên lạc nhanh chóng qua khoảng cách xa, thể hiện chiến thuật quân sự tiên tiến. Ý nghĩa văn hóa của tường được tôn vinh trong văn học, nghệ thuật và dân gian Trung Quốc, gắn bó với bản sắc dân tộc. Du khách thường đi bộ trên các đoạn khó khăn, trải nghiệm vẻ đẹp hoang sơ và chiều sâu lịch sử trực tiếp. Các dự án phục hồi, được tổ chức quốc tế hỗ trợ, đảm bảo bảo tồn trước thách thức môi trường. Vai trò của tường trong bảo vệ các tuyến thương mại Con đường Tơ lụa nhấn mạnh tầm quan trọng kinh tế. Sự hiện diện trường tồn tiếp tục truyền cảm hứng, thu hút sử gia, nhà thám hiểm và du khách muốn kết nối với quá khứ lẫy lừng của Trung Quốc. Di sản hoành tráng của tường như kỳ công của sự khéo léo và quyết tâm con người vẫn là biểu tượng toàn cầu của ý nghĩa văn hóa và lịch sử.  



'),
(8, NULL, 'description', 'en', 'Angkor Wat is a vast temple complex in Cambodia, constructed in the early 12th century by Khmer King Suryavarman II as a Hindu temple dedicated to Vishnu, later transitioning to a Buddhist sacred site. Spanning 162 hectares, it is the world’s largest religious monument, showcasing intricate sandstone structures adorned with bas-reliefs depicting Hindu epics like the Ramayana and Mahabharata, celestial apsara dancers, and scenes of Khmer history. Its central tower, rising 65 meters, symbolizes Mount Meru, the cosmic mountain in Hindu cosmology, surrounded by moats and causeways representing cosmic oceans. A UNESCO World Heritage Site, it attracts millions annually who marvel at its sunrise views, where the temple’s silhouette glows against the dawn sky. Conservation efforts battle humidity, tropical weathering, and tourism’s impact to preserve its delicate stonework, intricate carvings, and structural integrity. Angkor Wat’s spiritual and artistic significance reflects Cambodia’s golden age under the Khmer Empire, embodying its cultural and political zenith. The temple’s symmetrical layout, with five towering lotus-shaped spires, demonstrates unparalleled architectural mastery and engineering precision. Built using millions of sandstone blocks transported from distant quarries, its construction required vast labor and resources, reflecting the Khmer’s organizational prowess. The bas-reliefs, stretching over 1,200 meters, narrate mythological battles, royal processions, and daily life, offering a vivid window into ancient Khmer society. Guided tours reveal the temple’s cosmological symbolism, with galleries aligned to celestial events like equinoxes. The surrounding jungle, enveloping the complex, enhances its mystical ambiance, creating a sense of timeless reverence. Angkor Wat’s role as a political and religious center underscores its historical depth, serving as a royal temple and pilgrimage site. Archaeological discoveries, including hidden paintings and inscriptions, continue to unravel its secrets, captivating scholars worldwide. Conservation challenges include managing vegetation overgrowth and stabilizing foundations against seismic activity. The temple’s enduring legacy inspires modern Cambodian identity, featured in the national flag and cultural festivals. Annual events, like the Angkor Wat International Film Festival, celebrate its global cultural influence. Visitors, from historians to spiritual seekers, are drawn to its serene ambiance, intricate artistry, and monumental scale. Restoration projects, supported by international teams, ensure its preservation for future generations. Angkor Wat’s fusion of spirituality, art, and architecture makes it a global icon, symbolizing human devotion, creativity, and the enduring legacy of the Khmer civilization across centuries.



'),
(8, NULL, 'description', 'vi', 'Angkor Wat là quần thể đền đài rộng lớn ở Campuchia, được xây dựng đầu thế kỷ 12 bởi Vua Khmer Suryavarman II làm đền Hindu thờ thần Vishnu, sau chuyển thành thánh địa Phật giáo. Trải rộng 162 ha, đây là di tích tôn giáo lớn nhất thế giới, với các công trình đá sa thạch tinh xảo trang trí phù điêu miêu tả sử thi Hindu như Ramayana và Mahabharata, vũ nữ apsara thiên thần và cảnh lịch sử Khmer. Tháp trung tâm, cao 65 mét, tượng trưng núi Meru, ngọn núi vũ trụ trong vũ trụ học Hindu, bao quanh bởi hào nước và đường đắp cao biểu thị đại dương vũ trụ. Là Di sản Thế giới UNESCO, nó thu hút hàng triệu du khách mỗi năm chiêm ngưỡng cảnh bình minh, khi bóng đền rực rỡ trên bầu trời rạng đông. Nỗ lực bảo tồn chống lại độ ẩm, thời tiết nhiệt đới và tác động du lịch để giữ gìn đá tinh tế, chạm khắc phức tạp và tính toàn vẹn cấu trúc. Ý nghĩa tâm linh và nghệ thuật của Angkor Wat phản ánh thời hoàng kim của Đế quốc Khmer, thể hiện đỉnh cao văn hóa và chính trị. Bố cục đối xứng với năm tháp hình hoa sen thể hiện sự xuất sắc kiến trúc và độ chính xác kỹ thuật chưa từng có. Được xây bằng hàng triệu khối đá sa thạch vận chuyển từ các mỏ xa, công trình đòi hỏi lao động và tài nguyên khổng lồ, phản ánh năng lực tổ chức của người Khmer. Các phù điêu, dài hơn 1.200 mét, kể lại các trận chiến thần thoại, đoàn diễu hành hoàng gia và đời sống thường nhật, mang đến cái nhìn sống động về xã hội Khmer cổ đại. Các tour hướng dẫn tiết lộ biểu tượng vũ trụ học, với các hành lang căn chỉnh theo sự kiện thiên văn như điểm phân. Rừng rậm bao quanh làm tăng không khí huyền bí, tạo cảm giác tôn kính vượt thời gian. Vai trò của Angkor Wat như trung tâm chính trị và tôn giáo nhấn mạnh chiều sâu lịch sử, là đền hoàng gia và điểm hành hương. Các phát hiện khảo cổ, như tranh ẩn và chữ khắc, tiếp tục hé lộ bí mật, mê hoặc học giả toàn cầu. Thách thức bảo tồn bao gồm quản lý thực vật mọc quá mức và ổn định nền móng trước hoạt động địa chấn. Di sản trường tồn của đền truyền cảm hứng cho bản sắc Campuchia hiện đại, xuất hiện trên quốc kỳ và lễ hội văn hóa. Các sự kiện hàng năm, như Liên hoan Phim Quốc tế Angkor Wat, tôn vinh ảnh hưởng văn hóa toàn cầu. Du khách, từ sử gia đến người tìm kiếm tâm linh, bị cuốn hút bởi không khí thanh tịnh, nghệ thuật tinh xảo và quy mô hoành tráng. Các dự án phục hồi, được đội ngũ quốc tế hỗ trợ, đảm bảo bảo tồn cho thế hệ tương lai. Sự kết hợp giữa tâm linh, nghệ thuật và kiến trúc của Angkor Wat khiến nó trở thành biểu tượng toàn cầu, tượng trưng cho sự tận tụy, sáng tạo và di sản trường tồn của văn minh Khmer qua nhiều thế kỷ.  



'),
(9, NULL, 'description', 'en', 'Borobudur is a 9th-century Mahayana Buddhist temple in Central Java, Indonesia, the world’s largest Buddhist monument, constructed during the Sailendra Dynasty around 800 CE. Spanning a vast area, it features nine stacked platforms—six square and three circular—topped by a central stupa, symbolizing the path to Nirvana. Adorned with 2,672 intricately carved relief panels and 504 Buddha statues, its design reflects Buddhist cosmology, depicting teachings, Javanese life, and spiritual journeys. A UNESCO World Heritage Site, it attracts millions of pilgrims and tourists who ascend its tiers at sunrise, immersed in its spiritual serenity and architectural grandeur. Rediscovered in the 19th century by Dutch colonists, it was buried under volcanic ash and jungle overgrowth, later undergoing major restoration in the 1970s with international support to stabilize its structure. Conservation efforts protect it from volcanic ash from nearby Mount Merapi, tropical weathering, and tourism wear, preserving its delicate stonework. Borobudur’s cultural and spiritual depth captivates scholars, historians, and visitors, offering profound insights into Buddhist philosophy and ancient Javanese heritage. Its reliefs narrate stories from the Jataka tales, Bodhisattva paths, and daily life, showcasing artistic mastery. The temple’s three-tiered structure represents the Buddhist realms of desire, form, and formlessness, guiding pilgrims toward enlightenment. Built using over two million volcanic stone blocks, its construction required immense labor and engineering precision. The surrounding lush Kedu Valley enhances its tranquil ambiance, creating a sacred atmosphere. Annual Vesak celebrations draw thousands, with candlelit processions honoring the Buddha’s life. Borobudur’s role as a pilgrimage site underscores its enduring spiritual significance, connecting devotees across centuries. Archaeological studies reveal hidden drainage systems, showcasing advanced engineering to manage monsoon rains. Conservation challenges include managing vegetation and stabilizing foundations against seismic activity. The temple’s influence extends to modern Indonesian culture, featured in art, literature, and national identity. Guided tours offer insights into its cosmological symbolism and historical context, enriching the visitor experience. Borobudur’s fusion of art, spirituality, and architecture makes it a global icon, symbolizing human devotion, creativity, and the timeless legacy of Buddhist heritage across generations.


'),
(9, NULL, 'description', 'vi', 'Borobudur là chùa Phật giáo Đại thừa thế kỷ 9 ở Trung Java, Indonesia, di tích Phật giáo lớn nhất thế giới, được xây dựng dưới triều Sailendra khoảng năm 800 sau Công nguyên. Trải rộng trên diện tích lớn, nó có chín nền tảng xếp chồng—sáu hình vuông và ba hình tròn—được tô điểm bằng stupa trung tâm, tượng trưng con đường đến Niết Bàn. Trang trí với 2.672 tấm phù điêu chạm khắc tinh xảo và 504 tượng Phật, thiết kế phản ánh vũ trụ học Phật giáo, miêu tả giáo lý, đời sống Java và hành trình tâm linh. Là Di sản Thế giới UNESCO, nó thu hút hàng triệu khách hành hương và du khách leo các tầng lúc bình minh, đắm mình trong sự thanh tịnh tâm linh và vẻ đẹp kiến trúc hùng vĩ. Được người Hà Lan tái khám phá thế kỷ 19, nó từng bị chôn vùi dưới tro núi lửa và rừng rậm, sau đó được phục hồi lớn vào những năm 1970 với hỗ trợ quốc tế để ổn định cấu trúc. Nỗ lực bảo tồn bảo vệ khỏi tro núi lửa từ Núi Merapi gần đó, thời tiết nhiệt đới và hao mòn du lịch, giữ gìn đá tinh tế. Chiều sâu văn hóa và tâm linh của Borobudur mê hoặc học giả, sử gia và du khách, mang đến cái nhìn sâu sắc về triết lý Phật giáo và di sản Java cổ đại. Các phù điêu kể chuyện từ Jataka, con đường Bồ Tát và đời sống thường nhật, thể hiện sự xuất sắc nghệ thuật. Cấu trúc ba tầng của chùa biểu thị các cõi Phật giáo: dục giới, sắc giới và vô sắc giới, dẫn dắt hành hương đến giác ngộ. Được xây bằng hơn hai triệu khối đá núi lửa, công trình đòi hỏi lao động và độ chính xác kỹ thuật khổng lồ. Thung lũng Kedu xanh tươi xung quanh làm tăng không khí yên bình, tạo bầu không khí thiêng liêng. Lễ Vesak hàng năm thu hút hàng ngàn người, với các đoàn diễu hành ánh nến tôn vinh cuộc đời Đức Phật. Vai trò của Borobudur như điểm hành hương nhấn mạnh ý nghĩa tâm linh trường tồn, kết nối tín đồ qua nhiều thế kỷ. Các nghiên cứu khảo cổ tiết lộ hệ thống thoát nước ẩn, thể hiện kỹ thuật tiên tiến để quản lý mưa gió mùa. Thách thức bảo tồn bao gồm quản lý thực vật và ổn định nền móng trước hoạt động địa chấn. Ảnh hưởng của chùa mở rộng đến văn hóa Indonesia hiện đại, xuất hiện trong nghệ thuật, văn học và bản sắc dân tộc. Các tour hướng dẫn cung cấp thông tin về biểu tượng vũ trụ học và bối cảnh lịch sử, làm giàu trải nghiệm du khách. Sự kết hợp giữa nghệ thuật, tâm linh và kiến trúc của Borobudur khiến nó trở thành biểu tượng toàn cầu, tượng trưng cho sự tận tụy, sáng tạo và di sản trường tồn của Phật giáo qua nhiều thế hệ.  



'),
(10, NULL, 'description', 'en', 'Hoi An Ancient Town is a well-preserved trading port in central Vietnam, thriving from the 15th to 19th centuries as a hub for silk, ceramic, and spice trade. A UNESCO World Heritage Site, its narrow streets, wooden shop houses, and Japanese Covered Bridge reflect Chinese, Japanese, and Vietnamese cultural influences. Vibrant lanterns and riverside charm create a nostalgic, timeless ambiance. Visitors explore temples, assembly halls, and bustling markets, immersed in its rich cultural heritage. Annual festivals like the Lantern Festival draw crowds with colorful displays and traditional performances. Conservation preserves its wooden structures from humidity, weathering, and tourism’s impact. Hoi An’s historical and aesthetic charm captivates travelers, offering a vivid glimpse into Vietnam’s mercantile past and vibrant cultural legacy, inspiring awe with its enduring beauty.

'),
(10, NULL, 'description', 'vi', 'Phố cổ Hội An là cảng thương mại được bảo tồn tốt ở miền Trung Việt Nam, phát triển từ thế kỷ 15 đến 19, trung tâm buôn bán lụa, gốm và gia vị. Là Di sản Thế giới UNESCO, các con phố hẹp, nhà gỗ và Cầu Nhật Bản phản ánh ảnh hưởng văn hóa Trung Quốc, Nhật Bản và Việt Nam. Đèn lồng rực rỡ và bờ sông tạo không khí hoài cổ, vượt thời gian. Du khách khám phá đền, hội quán và chợ sầm uất, đắm mình trong di sản văn hóa phong phú. Lễ hội Đèn lồng hàng năm thu hút đông đảo với các màn trình diễn đầy màu sắc và biểu diễn truyền thống. Bảo tồn giữ gìn cấu trúc gỗ khỏi độ ẩm, thời tiết và tác động du lịch. Sự quyến rũ lịch sử và thẩm mỹ của Hội An mê hoặc du khách, mang đến cái nhìn sống động về quá khứ thương mại và di sản văn hóa sôi động của Việt Nam, truyền cảm hứng với vẻ đẹp trường tồn.  

'),
(11, NULL, 'description', 'en', 'The Eiffel Tower is an iconic iron lattice tower in Paris, France, completed in 1889 for the Universal Exposition, designed by Gustave Eiffel. Standing 324 meters tall, it was the world’s tallest structure until 1930, symbolizing French engineering and artistic innovation. Its intricate ironwork and elegant design captivate millions who ascend via elevators or stairs to enjoy panoramic views of Paris. A UNESCO World Heritage Site, it hosts restaurants, a champagne bar, and dazzling night light shows that illuminate the city. Construction overcame logistical challenges, showcasing engineering brilliance. Conservation ensures its resilience against weather, rust, and environmental wear. The Eiffel Tower’s romantic allure and architectural grandeur make it a timeless global landmark, inspiring visitors with its elegance and cultural significance across centuries.

'),
(11, NULL, 'description', 'vi', 'Tháp Eiffel là tháp lưới sắt biểu tượng ở Paris, Pháp, hoàn thành năm 1889 cho Triển lãm Thế giới, do Gustave Eiffel thiết kế. Cao 324 mét, nó từng là công trình cao nhất thế giới đến năm 1930, tượng trưng cho kỹ thuật và đổi mới nghệ thuật Pháp. Kết cấu sắt tinh xảo và thiết kế thanh lịch mê hoặc hàng triệu người lên bằng thang máy hoặc cầu thang để ngắm toàn cảnh Paris. Là Di sản Thế giới UNESCO, tháp có nhà hàng, quầy champagne và các show ánh sáng ban đêm rực rỡ thắp sáng thành phố. Xây dựng vượt qua thách thức hậu cần, thể hiện sự xuất sắc kỹ thuật. Bảo tồn đảm bảo độ bền trước thời tiết, rỉ sét và hao mòn môi trường. Sự quyến rũ lãng mạn và vẻ hùng vĩ kiến trúc của Tháp Eiffel khiến nó trở thành cột mốc toàn cầu vượt thời gian, truyền cảm hứng với sự thanh lịch và ý nghĩa văn hóa qua nhiều thế kỷ.  

'),
(12, NULL, 'description', 'en', 'Big Ben is the nickname for the Great Bell inside the clock tower at Westminster, London, completed in 1859. The Gothic-style Elizabeth Tower, designed by Augustus Pugin, stands 96 meters tall with four 7-meter-wide clock faces, among the largest globally. Its precise timekeeping and resonant chimes are iconic symbols of British heritage. A UNESCO World Heritage Site, it attracts visitors who admire its intricate Gothic details and historical role in parliamentary governance. Conservation, including recent restorations, preserves its structural and aesthetic integrity against weathering and wear. Big Ben’s cultural significance, tied to British democracy and history, captivates tourists with its timeless elegance and monumental presence, inspiring awe across generations.

'),
(12, NULL, 'description', 'vi', 'Big Ben là biệt danh của Đại Chung trong tháp đồng hồ tại Westminster, London, hoàn thành năm 1859. Tháp Elizabeth phong cách Gothic, do Augustus Pugin thiết kế, cao 96 mét với bốn mặt đồng hồ rộng 7 mét, thuộc loại lớn nhất toàn cầu. Độ chính xác thời gian và tiếng chuông vang là biểu tượng di sản Anh. Là Di sản Thế giới UNESCO, nó thu hút du khách chiêm ngưỡng chi tiết Gothic tinh xảo và vai trò lịch sử trong quản trị nghị viện. Bảo tồn, bao gồm phục hồi gần đây, giữ gìn tính toàn vẹn cấu trúc và thẩm mỹ trước thời tiết và hao mòn. Ý nghĩa văn hóa của Big Ben, gắn với dân chủ và lịch sử Anh, mê hoặc du khách với sự thanh lịch vượt thời gian và sự hiện diện hoành tráng, truyền cảm hứng qua nhiều thế kỷ.  

'),
(13, NULL, 'description', 'en', 'Notre-Dame Cathedral is a historic Catholic cathedral in Paris, France, constructed between the 12th and 14th centuries. Its French Gothic architecture, with flying buttresses, ribbed vaults, and rose windows, is renowned worldwide. The twin towers and rebuilt spire (post-2019 fire) are iconic landmarks of Paris. A UNESCO World Heritage Site, it houses relics like the Crown of Thorns and inspires with its stained glass, gargoyles, and intricate stonework. The 2019 fire prompted global restoration efforts to revive its grandeur, preserving its historical and spiritual legacy. Visitors explore its serene ambiance, connecting with French history, literature, and faith. Notre-Dame’s cultural significance and architectural beauty make it a timeless symbol of resilience and human achievement, captivating millions across centuries.

'),
(13, NULL, 'description', 'vi', 'Nhà thờ Đức Bà là nhà thờ Công giáo lịch sử ở Paris, Pháp, được xây từ thế kỷ 12 đến 14. Kiến trúc Gothic Pháp với trụ bay, vòm gân và cửa sổ hoa hồng nổi tiếng toàn cầu. Hai tháp đôi và chóp tháp tái xây (sau hỏa hoạn 2019) là cột mốc biểu tượng của Paris. Là Di sản Thế giới UNESCO, nó lưu giữ thánh tích như Vương miện Gai và truyền cảm hứng với kính màu, tượng gargoyle và đá chạm khắc tinh xảo. Hỏa hoạn 2019 thúc đẩy nỗ lực phục hồi toàn cầu để làm sống lại vẻ hùng vĩ, bảo tồn di sản lịch sử và tâm linh. Du khách khám phá không khí thanh tịnh, kết nối với lịch sử, văn học và đức tin Pháp. Ý nghĩa văn hóa và vẻ đẹp kiến trúc của Notre-Dame khiến nó trở thành biểu tượng vượt thời gian của sự kiên cường và thành tựu con người, mê hoặc hàng triệu người qua nhiều thế kỷ.  

'),
(14, NULL, 'description', 'en', 'The Sydney Opera House is a distinctive performing arts center in Sydney, Australia, designed by Jørn Utzon and completed in 1973. Its sail-like roof, clad in white ceramic tiles, is a global architectural icon, symbolizing artistic innovation. A UNESCO World Heritage Site, it hosts operas, concerts, and theater productions in multiple venues, drawing millions annually. Visitors explore its halls, dine at restaurants, and enjoy stunning harbor views. Construction overcame challenges like the roof’s complex geometry, showcasing engineering brilliance. Conservation maintains its structural and aesthetic integrity against environmental wear. The Sydney Opera House’s cultural vibrancy and unique design captivate travelers, embodying Australia’s artistic heritage and global influence.

'),
(14, NULL, 'description', 'vi', 'Nhà hát Opera Sydney là trung tâm biểu diễn nghệ thuật đặc biệt ở Sydney, Úc, do Jørn Utzon thiết kế và hoàn thành năm 1973. Mái nhà hình cánh buồm, phủ gạch sứ trắng, là biểu tượng kiến trúc toàn cầu, tượng trưng cho sự đổi mới nghệ thuật. Là Di sản Thế giới UNESCO, nó tổ chức opera, hòa nhạc và kịch trong nhiều địa điểm, thu hút hàng triệu người mỗi năm. Du khách khám phá các sảnh, dùng bữa tại nhà hàng và ngắm cảnh cảng tuyệt đẹp. Xây dựng vượt qua thách thức như hình học mái phức tạp, thể hiện sự xuất sắc kỹ thuật. Bảo tồn duy trì tính toàn vẹn cấu trúc và thẩm mỹ trước hao mòn môi trường. Sự sôi động văn hóa và thiết kế độc đáo của Nhà hát Opera Sydney mê hoặc du khách, hiện thân cho di sản nghệ thuật và ảnh hưởng toàn cầu của Úc.  

'),
(15, NULL, 'description', 'en', 'Uluru is a massive sandstone rock formation in the Australian desert, a sacred site for the Anangu people. Rising 348 meters, its vibrant red hue shifts with sunlight, creating a striking visual spectacle. A UNESCO World Heritage Site, it holds deep spiritual significance, tied to Indigenous creation stories and cultural traditions. Visitors explore its base via walking trails, learning about Anangu heritage through guided tours. The rock’s caves and ancient rock art reveal centuries-old stories and rituals. Conservation protects it from tourism’s impact, erosion, and environmental changes, preserving its natural and cultural integrity. Uluru’s geological and spiritual importance captivates travelers, offering a profound connection to Australia’s Indigenous heritage and timeless natural beauty.

'),
(15, NULL, 'description', 'vi', 'Uluru là khối đá sa thạch khổng lồ trong sa mạc Úc, địa điểm thiêng liêng của người Anangu. Cao 348 mét, sắc đỏ rực rỡ thay đổi theo ánh sáng, tạo cảnh tượng thị giác ấn tượng. Là Di sản Thế giới UNESCO, nó mang ý nghĩa tâm linh sâu sắc, gắn với câu chuyện sáng tạo và truyền thống văn hóa bản địa. Du khách khám phá chân núi qua các đường mòn, tìm hiểu di sản Anangu qua tour hướng dẫn. Các hang động và nghệ thuật đá cổ xưa tiết lộ những câu chuyện và nghi lễ hàng thế kỷ. Bảo tồn bảo vệ khỏi tác động du lịch, xói mòn và thay đổi môi trường, giữ gìn tính toàn vẹn tự nhiên và văn hóa. Tầm quan trọng địa chất và tâm linh của Uluru mê hoặc du khách, mang đến kết nối sâu sắc với di sản bản địa và vẻ đẹp tự nhiên vượt thời gian của Úc.  

'),
(16, NULL, 'description', 'en', 'The Great Barrier Reef is the world’s largest coral reef system, stretching over 2,300 kilometers off Australia’s Queensland coast. Comprising 2,900 reefs and 900 islands, it supports diverse marine life, including corals, fish, turtles, and sharks. A UNESCO World Heritage Site, it’s a biodiversity hotspot critical for global ecosystems. Visitors snorkel or dive to explore its vibrant underwater world, marveling at colorful corals and marine species. Climate change, pollution, and tourism threaten its health, prompting conservation efforts like coral restoration and marine protection programs. The reef’s ecological and cultural significance, tied to Indigenous heritage, makes it a global treasure, inspiring environmental awareness and awe with its natural splendor across centuries.

'),
(16, NULL, 'description', 'vi', 'Rạn san hô Great Barrier là hệ thống rạn san hô lớn nhất thế giới, trải dài hơn 2.300 km ngoài khơi bờ biển Queensland, Úc. Gồm 2.900 rạn và 900 đảo, nó hỗ trợ đa dạng sinh học biển, bao gồm san hô, cá, rùa và cá mập. Là Di sản Thế giới UNESCO, đây là điểm nóng đa dạng sinh học quan trọng cho hệ sinh thái toàn cầu. Du khách lặn biển hoặc ống thở để khám phá thế giới dưới nước rực rỡ, chiêm ngưỡng san hô đầy màu sắc và các loài biển. Biến đổi khí hậu, ô nhiễm và du lịch đe dọa sức khỏe rạn, thúc đẩy nỗ lực bảo tồn như phục hồi san hô và chương trình bảo vệ biển. Ý nghĩa sinh thái và văn hóa, gắn với di sản bản địa, khiến nó trở thành báu vật toàn cầu, truyền cảm hứng về nhận thức môi trường và kinh ngạc với vẻ đẹp tự nhiên qua nhiều thế kỷ.  

'),
(17, NULL, 'description', 'en', 'Stonehenge is a prehistoric monument in Wiltshire, England, built between 3000 and 2000 BCE. Its massive standing stones, some weighing 25 tons, form a circular arrangement aligned with solstices, suggesting ceremonial or astronomical purposes. A UNESCO World Heritage Site, the stones were sourced from distant quarries, reflecting Neolithic engineering feats and determination. Visitors walk its perimeter, marveling at its mystery, ancient craftsmanship, and celestial alignments. Conservation protects it from erosion, weathering, and tourism’s impact, preserving its enigmatic allure. Stonehenge’s cultural and spiritual significance captivates archaeologists, historians, and tourists, offering a glimpse into prehistoric Britain’s rituals and cosmology. Its enduring legacy as a symbol of human ingenuity continues to inspire awe and curiosity worldwide.

'),
(17, NULL, 'description', 'vi', 'Stonehenge là di tích tiền sử ở Wiltshire, Anh, được xây từ 3000 đến 2000 trước Công nguyên. Những tảng đá khổng lồ, nặng tới 25 tấn, xếp hình tròn, căn chỉnh với điểm phân, gợi ý mục đích nghi lễ hoặc thiên văn. Là Di sản Thế giới UNESCO, đá được lấy từ các mỏ xa, phản ánh kỳ công kỹ thuật và quyết tâm thời Đồ đá mới. Du khách đi bộ quanh chu vi, kinh ngạc trước sự bí ẩn, tay nghề cổ xưa và căn chỉnh thiên thể. Bảo tồn bảo vệ khỏi xói mòn, thời tiết và tác động du lịch, giữ gìn sức hút bí ẩn. Ý nghĩa văn hóa và tâm linh của Stonehenge mê hoặc khảo cổ gia, sử gia và du khách, mang đến cái nhìn về nghi lễ và vũ trụ học Anh thời tiền sử. Di sản trường tồn như biểu tượng của sự khéo léo con người tiếp tục truyền cảm hứng và tò mò toàn cầu.  

'),
(18, NULL, 'description', 'en', 'Edinburgh Castle is a historic fortress in Scotland, dominating the skyline atop Castle Rock. Dating to the 12th century, it served as a royal residence, military stronghold, and prison through centuries of Scottish history. Its stone walls house the Crown Jewels, Stone of Destiny, and military artifacts, drawing millions annually. A UNESCO World Heritage Site, it hosts the Edinburgh Military Tattoo, a vibrant cultural event. Visitors explore its Great Hall, St. Margaret’s Chapel, and battlements with panoramic city views. Conservation preserves its medieval architecture from weather, wear, and environmental challenges. The castle’s role in wars, coronations, and Scottish identity captivates, symbolizing resilience and cultural heritage with timeless grandeur across centuries.

'),
(18, NULL, 'description', 'vi', 'Lâu đài Edinburgh là pháo đài lịch sử ở Scotland, nổi bật trên bầu trời từ đỉnh Castle Rock. Có từ thế kỷ 12, nó từng là cung điện hoàng gia, cứ điểm quân sự và nhà tù qua nhiều thế kỷ lịch sử Scotland. Tường đá lưu giữ Vương miện, Đá Định mệnh và hiện vật quân sự, thu hút hàng triệu người mỗi năm. Là Di sản Thế giới UNESCO, nó tổ chức Edinburgh Military Tattoo, sự kiện văn hóa sôi động. Du khách khám phá Đại sảnh, Nhà nguyện St. Margaret và lũy thành với tầm nhìn toàn cảnh thành phố. Bảo tồn giữ gìn kiến trúc trung cổ khỏi thời tiết, hao mòn và thách thức môi trường. Vai trò của lâu đài trong chiến tranh, đăng quang và bản sắc Scotland mê hoặc, tượng trưng cho sự kiên cường và di sản văn hóa với vẻ hùng vĩ vượt thời gian qua nhiều thế kỷ.  

'),
(19, NULL, 'description', 'en', 'The Acropolis of Athens is an ancient citadel in Greece, housing the Parthenon, a temple dedicated to Athena, built in the 5th century BCE. Its Doric columns and marble friezes exemplify classical Greek architecture and artistic mastery. A UNESCO World Heritage Site, it includes the Erechtheion, Propylaea, and other structures, showcasing engineering brilliance. Perched atop a hill, it offers stunning views of Athens and its surroundings. Visitors explore its ruins, connecting with ancient Greek democracy, philosophy, and cultural achievements. Conservation protects its marble structures from pollution, weathering, and tourism wear, preserving its historical integrity. The Acropolis’ cultural and aesthetic significance, tied to Greece’s golden age, captivates scholars, historians, and travelers, symbolizing human achievement and timeless beauty across millennia.

'),
(19, NULL, 'description', 'vi', 'Đồi Acropolis Athens là thành trì cổ ở Hy Lạp, chứa Parthenon, đền thờ thần Athena, xây thế kỷ 5 trước Công nguyên. Cột Doric và phù điêu đá cẩm thạch tiêu biểu cho kiến trúc và sự xuất sắc nghệ thuật Hy Lạp cổ điển. Là Di sản Thế giới UNESCO, nó bao gồm Erechtheion, Propylaea và các công trình khác, thể hiện sự xuất sắc kỹ thuật. Nằm trên đồi, nó mang đến tầm nhìn tuyệt đẹp của Athens và xung quanh. Du khách khám phá tàn tích, kết nối với dân chủ, triết học và thành tựu văn hóa Hy Lạp cổ đại. Bảo tồn bảo vệ cấu trúc đá cẩm thạch khỏi ô nhiễm, thời tiết và hao mòn du lịch, giữ gìn tính toàn vẹn lịch sử. Ý nghĩa văn hóa và thẩm mỹ của Acropolis, gắn với thời kỳ vàng son của Hy Lạp, mê hoặc học giả, sử gia và du khách, tượng trưng cho thành tựu con người và vẻ đẹp vượt thời gian qua hàng thiên niên kỷ.  

'),
-- Bản dịch cho ảnh (caption) - Giữ nguyên từ mã gốc và bổ sung đầy đủ cho 114 ảnh
(NULL, 1, 'caption', 'en', 'Main view of Taj Mahal'),
(NULL, 1, 'caption', 'vi', 'Cảnh chính của Đền Taj Mahal'),
(NULL, 2, 'caption', 'en', 'Side view of Taj Mahal'),
(NULL, 2, 'caption', 'vi', 'Cảnh bên của Đền Taj Mahal'),
(NULL, 3, 'caption', 'en', 'Taj Mahal garden'),
(NULL, 3, 'caption', 'vi', 'Vườn của Đền Taj Mahal'),
(NULL, 4, 'caption', 'en', 'Taj Mahal interior'),
(NULL, 4, 'caption', 'vi', 'Bên trong Đền Taj Mahal'),
(NULL, 5, 'caption', 'en', 'Taj Mahal night view'),
(NULL, 5, 'caption', 'vi', 'Cảnh đêm của Đền Taj Mahal'),
(NULL, 6, 'caption', 'en', 'Taj Mahal reflection'),
(NULL, 6, 'caption', 'vi', 'Phản chiếu của Đền Taj Mahal'),
(NULL, 7, 'caption', 'en', 'Main view of Colosseum'),
(NULL, 7, 'caption', 'vi', 'Cảnh chính của Đấu trường Colosseum'),
(NULL, 8, 'caption', 'en', 'Interior of Colosseum'),
(NULL, 8, 'caption', 'vi', 'Bên trong Đấu trường Colosseum'),
(NULL, 9, 'caption', 'en', 'Colosseum exterior'),
(NULL, 9, 'caption', 'vi', 'Ngoại thất Đấu trường Colosseum'),
(NULL, 10, 'caption', 'en', 'Colosseum ruins'),
(NULL, 10, 'caption', 'vi', 'Phế tích Đấu trường Colosseum'),
(NULL, 11, 'caption', 'en', 'Colosseum night'),
(NULL, 11, 'caption', 'vi', 'Đêm Đấu trường Colosseum'),
(NULL, 12, 'caption', 'en', 'Colosseum arena'),
(NULL, 12, 'caption', 'vi', 'Sân đấu Đấu trường Colosseum'),
(NULL, 13, 'caption', 'en', 'Main view of Machu Picchu'),
(NULL, 13, 'caption', 'vi', 'Cảnh chính của Machu Picchu'),
(NULL, 14, 'caption', 'en', 'Ruins of Machu Picchu'),
(NULL, 14, 'caption', 'vi', 'Phế tích Machu Picchu'),
(NULL, 15, 'caption', 'en', 'Machu Picchu landscape'),
(NULL, 15, 'caption', 'vi', 'Phong cảnh Machu Picchu'),
(NULL, 16, 'caption', 'en', 'Machu Picchu temple'),
(NULL, 16, 'caption', 'vi', 'Đền Machu Picchu'),
(NULL, 17, 'caption', 'en', 'Machu Picchu sunrise'),
(NULL, 17, 'caption', 'vi', 'Bình minh Machu Picchu'),
(NULL, 18, 'caption', 'en', 'Machu Picchu path'),
(NULL, 18, 'caption', 'vi', 'Đường mòn Machu Picchu'),
(NULL, 19, 'caption', 'en', 'Main view of Pyramids of Giza'),
(NULL, 19, 'caption', 'vi', 'Cảnh chính của Kim tự tháp Giza'),
(NULL, 20, 'caption', 'en', 'Pyramids with Sphinx'),
(NULL, 20, 'caption', 'vi', 'Kim tự tháp với Nhân sư'),
(NULL, 21, 'caption', 'en', 'Pyramids desert'),
(NULL, 21, 'caption', 'vi', 'Sa mạc Kim tự tháp'),
(NULL, 22, 'caption', 'en', 'Pyramids close-up'),
(NULL, 22, 'caption', 'vi', 'Gần Kim tự tháp'),
(NULL, 23, 'caption', 'en', 'Pyramids sunset'),
(NULL, 23, 'caption', 'vi', 'Hoàng hôn Kim tự tháp'),
(NULL, 24, 'caption', 'en', 'Pyramids interior'),
(NULL, 24, 'caption', 'vi', 'Bên trong Kim tự tháp'),
(NULL, 25, 'caption', 'en', 'Main view of Chichen Itza'),
(NULL, 25, 'caption', 'vi', 'Cảnh chính của Chichen Itza'),
(NULL, 26, 'caption', 'en', 'Chichen Itza temple'),
(NULL, 26, 'caption', 'vi', 'Đền Chichen Itza'),
(NULL, 27, 'caption', 'en', 'Chichen Itza pyramid'),
(NULL, 27, 'caption', 'vi', 'Kim tự tháp Chichen Itza'),
(NULL, 28, 'caption', 'en', 'Chichen Itza cenote'),
(NULL, 28, 'caption', 'vi', 'Giếng ngầm Chichen Itza'),
(NULL, 29, 'caption', 'en', 'Chichen Itza ruins'),
(NULL, 29, 'caption', 'vi', 'Phế tích Chichen Itza'),
(NULL, 30, 'caption', 'en', 'Chichen Itza landscape'),
(NULL, 30, 'caption', 'vi', 'Phong cảnh Chichen Itza'),
(NULL, 31, 'caption', 'en', 'Main view of Christ the Redeemer'),
(NULL, 31, 'caption', 'vi', 'Cảnh chính của Đức Kitô Cứu Thế'),
(NULL, 32, 'caption', 'en', 'Christ the Redeemer close-up'),
(NULL, 32, 'caption', 'vi', 'Gần Đức Kitô Cứu Thế'),
(NULL, 33, 'caption', 'en', 'Christ the Redeemer city view'),
(NULL, 33, 'caption', 'vi', 'Cảnh thành phố Đức Kitô Cứu Thế'),
(NULL, 34, 'caption', 'en', 'Christ the Redeemer night'),
(NULL, 34, 'caption', 'vi', 'Đêm Đức Kitô Cứu Thế'),
(NULL, 35, 'caption', 'en', 'Christ the Redeemer base'),
(NULL, 35, 'caption', 'vi', 'Chân Đức Kitô Cứu Thế'),
(NULL, 36, 'caption', 'en', 'Christ the Redeemer panorama'),
(NULL, 36, 'caption', 'vi', 'Toàn cảnh Đức Kitô Cứu Thế'),
(NULL, 37, 'caption', 'en', 'Main view of Great Wall of China'),
(NULL, 37, 'caption', 'vi', 'Cảnh chính của Vạn Lý Trường Thành'),
(NULL, 38, 'caption', 'en', 'Great Wall landscape'),
(NULL, 38, 'caption', 'vi', 'Phong cảnh Vạn Lý Trường Thành'),
(NULL, 39, 'caption', 'en', 'Great Wall watchtower'),
(NULL, 39, 'caption', 'vi', 'Tháp canh Vạn Lý Trường Thành'),
(NULL, 40, 'caption', 'en', 'Great Wall snow'),
(NULL, 40, 'caption', 'vi', 'Tuyết Vạn Lý Trường Thành'),
(NULL, 41, 'caption', 'en', 'Great Wall sunset'),
(NULL, 41, 'caption', 'vi', 'Hoàng hôn Vạn Lý Trường Thành'),
(NULL, 42, 'caption', 'en', 'Great Wall path'),
(NULL, 42, 'caption', 'vi', 'Đường mòn Vạn Lý Trường Thành'),
(NULL, 43, 'caption', 'en', 'Main view of Angkor Wat'),
(NULL, 43, 'caption', 'vi', 'Cảnh chính của Đền Angkor Wat'),
(NULL, 44, 'caption', 'en', 'Angkor Wat temple detail'),
(NULL, 44, 'caption', 'vi', 'Chi tiết đền Angkor Wat'),
(NULL, 45, 'caption', 'en', 'Angkor Wat carvings'),
(NULL, 45, 'caption', 'vi', 'Tạc tượng Đền Angkor Wat'),
(NULL, 46, 'caption', 'en', 'Angkor Wat pond'),
(NULL, 46, 'caption', 'vi', 'Hồ Đền Angkor Wat'),
(NULL, 47, 'caption', 'en', 'Angkor Wat sunrise'),
(NULL, 47, 'caption', 'vi', 'Bình minh Đền Angkor Wat'),
(NULL, 48, 'caption', 'en', 'Angkor Wat ruins'),
(NULL, 48, 'caption', 'vi', 'Phế tích Đền Angkor Wat'),
(NULL, 49, 'caption', 'en', 'Main view of Borobudur'),
(NULL, 49, 'caption', 'vi', 'Cảnh chính của Đền Borobudur'),
(NULL, 50, 'caption', 'en', 'Borobudur stupas'),
(NULL, 50, 'caption', 'vi', 'Tháp chùa Borobudur'),
(NULL, 51, 'caption', 'en', 'Borobudur reliefs'),
(NULL, 51, 'caption', 'vi', 'Tượng trạm Đền Borobudur'),
(NULL, 52, 'caption', 'en', 'Borobudur dawn'),
(NULL, 52, 'caption', 'vi', 'Bình minh Đền Borobudur'),
(NULL, 53, 'caption', 'en', 'Borobudur temple'),
(NULL, 53, 'caption', 'vi', 'Đền thờ Borobudur'),
(NULL, 54, 'caption', 'en', 'Borobudur landscape'),
(NULL, 54, 'caption', 'vi', 'Phong cảnh Đền Borobudur'),
(NULL, 55, 'caption', 'en', 'Main view of Hoi An'),
(NULL, 55, 'caption', 'vi', 'Cảnh chính của Phố cổ Hội An'),
(NULL, 56, 'caption', 'en', 'Hoi An lanterns'),
(NULL, 56, 'caption', 'vi', 'Đèn lồng Hội An'),
(NULL, 57, 'caption', 'en', 'Hoi An river'),
(NULL, 57, 'caption', 'vi', 'Sông Hội An'),
(NULL, 58, 'caption', 'en', 'Hoi An market'),
(NULL, 58, 'caption', 'vi', 'Chợ Hội An'),
(NULL, 59, 'caption', 'en', 'Hoi An night'),
(NULL, 59, 'caption', 'vi', 'Đêm Hội An'),
(NULL, 60, 'caption', 'en', 'Hoi An architecture'),
(NULL, 60, 'caption', 'vi', 'Kiến trúc Hội An'),
(NULL, 61, 'caption', 'en', 'Main view of Eiffel Tower'),
(NULL, 61, 'caption', 'vi', 'Cảnh chính của Tháp Eiffel'),
(NULL, 62, 'caption', 'en', 'Eiffel Tower at night'),
(NULL, 62, 'caption', 'vi', 'Tháp Eiffel vào ban đêm'),
(NULL, 63, 'caption', 'en', 'Eiffel Tower top view'),
(NULL, 63, 'caption', 'vi', 'Cảnh đỉnh Tháp Eiffel'),
(NULL, 64, 'caption', 'en', 'Eiffel Tower View'),
(NULL, 64, 'caption', 'vi', 'Đèn Tháp Eiffel'),
(NULL, 65, 'caption', 'en', 'Eiffel Tower base'),
(NULL, 65, 'caption', 'vi', 'Chân Tháp Eiffel'),
(NULL, 66, 'caption', 'en', 'Eiffel Tower panorama'),
(NULL, 66, 'caption', 'vi', 'Toàn cảnh Tháp Eiffel'),
(NULL, 67, 'caption', 'en', 'Main view of Big Ben'),
(NULL, 67, 'caption', 'vi', 'Cảnh chính của Big Ben'),
(NULL, 68, 'caption', 'en', 'Big Ben clock face'),
(NULL, 68, 'caption', 'vi', 'Mặt đồng hồ Big Ben'),
(NULL, 69, 'caption', 'en', 'Big Ben tower'),
(NULL, 69, 'caption', 'vi', 'Tháp Big Ben'),
(NULL, 70, 'caption', 'en', 'Big Ben night'),
(NULL, 70, 'caption', 'vi', 'Đêm Big Ben'),
(NULL, 71, 'caption', 'en', 'Big Ben close-up'),
(NULL, 71, 'caption', 'vi', 'Gần Big Ben'),
(NULL, 72, 'caption', 'en', 'Big Ben skyline'),
(NULL, 72, 'caption', 'vi', 'Chân trời Big Ben'),
(NULL, 73, 'caption', 'en', 'Main view of Notre-Dame'),
(NULL, 73, 'caption', 'vi', 'Cảnh chính của Nhà thờ Đức Bà'),
(NULL, 74, 'caption', 'en', 'Notre-Dame interior'),
(NULL, 74, 'caption', 'vi', 'Bên trong Nhà thờ Đức Bà'),
(NULL, 75, 'caption', 'en', 'Notre-Dame facade'),
(NULL, 75, 'caption', 'vi', 'Mặt tiền Nhà thờ Đức Bà'),
(NULL, 76, 'caption', 'en', 'Notre-Dame gargoyles'),
(NULL, 76, 'caption', 'vi', 'Quỷ lùn Nhà thờ Đức Bà'),
(NULL, 77, 'caption', 'en', 'Notre-Dame night'),
(NULL, 77, 'caption', 'vi', 'Đêm Nhà thờ Đức Bà'),
(NULL, 78, 'caption', 'en', 'Notre-Dame restoration'),
(NULL, 78, 'caption', 'vi', 'Phục hồi Nhà thờ Đức Bà'),
(NULL, 79, 'caption', 'en', 'Main view of Sydney Opera House'),
(NULL, 79, 'caption', 'vi', 'Cảnh chính của Nhà hát Opera Sydney'),
(NULL, 80, 'caption', 'en', 'Harbor view of Sydney Opera House'),
(NULL, 80, 'caption', 'vi', 'Cảnh cảng Nhà hát Opera Sydney'),
(NULL, 81, 'caption', 'en', 'Sydney Opera House interior'),
(NULL, 81, 'caption', 'vi', 'Bên trong Nhà hát Opera Sydney'),
(NULL, 82, 'caption', 'en', 'Sydney Opera House roof'),
(NULL, 82, 'caption', 'vi', 'Mái Nhà hát Opera Sydney'),
(NULL, 83, 'caption', 'en', 'Sydney Opera House night'),
(NULL, 83, 'caption', 'vi', 'Đêm Nhà hát Opera Sydney'),
(NULL, 84, 'caption', 'en', 'Sydney Opera House event'),
(NULL, 84, 'caption', 'vi', 'Sự kiện Nhà hát Opera Sydney'),
(NULL, 85, 'caption', 'en', 'Main view of Uluru'),
(NULL, 85, 'caption', 'vi', 'Cảnh chính của Uluru'),
(NULL, 86, 'caption', 'en', 'Uluru sunset'),
(NULL, 86, 'caption', 'vi', 'Hoàng hôn Uluru'),
(NULL, 87, 'caption', 'en', 'Uluru rock formation'),
(NULL, 87, 'caption', 'vi', 'Hình khối đá Uluru'),
(NULL, 88, 'caption', 'en', 'Uluru landscape'),
(NULL, 88, 'caption', 'vi', 'Phong cảnh Uluru'),
(NULL, 89, 'caption', 'en', 'Uluru cultural site'),
(NULL, 89, 'caption', 'vi', 'Di tích văn hóa Uluru'),
(NULL, 90, 'caption', 'en', 'Uluru dawn'),
(NULL, 90, 'caption', 'vi', 'Bình minh Uluru'),
(NULL, 91, 'caption', 'en', 'Main view of Great Barrier Reef'),
(NULL, 91, 'caption', 'vi', 'Cảnh chính của Rạn san hô Great Barrier'),
(NULL, 92, 'caption', 'en', 'Great Barrier Reef underwater'),
(NULL, 92, 'caption', 'vi', 'Dưới nước Rạn san hô Great Barrier'),
(NULL, 93, 'caption', 'en', 'Great Barrier Reef coral'),
(NULL, 93, 'caption', 'vi', 'San hô Rạn san hô Great Barrier'),
(NULL, 94, 'caption', 'en', 'Great Barrier Reef fish'),
(NULL, 94, 'caption', 'vi', 'Cá Rạn san hô Great Barrier'),
(NULL, 95, 'caption', 'en', 'Great Barrier Reef aerial'),
(NULL, 95, 'caption', 'vi', 'Cảnh trên cao Rạn san hô Great Barrier'),
(NULL, 96, 'caption', 'en', 'Great Barrier Reef dive'),
(NULL, 96, 'caption', 'vi', 'Lặn Rạn san hô Great Barrier'),
(NULL, 97, 'caption', 'en', 'Main view of Stonehenge'),
(NULL, 97, 'caption', 'vi', 'Cảnh chính của Stonehenge'),
(NULL, 98, 'caption', 'en', 'Stonehenge at sunset'),
(NULL, 98, 'caption', 'vi', 'Stonehenge lúc hoàng hôn'),
(NULL, 99, 'caption', 'en', 'Stonehenge stones'),
(NULL, 99, 'caption', 'vi', 'Đá Stonehenge'),
(NULL, 100, 'caption', 'en', 'Stonehenge landscape'),
(NULL, 100, 'caption', 'vi', 'Phong cảnh Stonehenge'),
(NULL, 101, 'caption', 'en', 'Stonehenge close-up'),
(NULL, 101, 'caption', 'vi', 'Gần Stonehenge'),
(NULL, 102, 'caption', 'en', 'Stonehenge dawn'),
(NULL, 102, 'caption', 'vi', 'Bình minh Stonehenge'),
(NULL, 103, 'caption', 'en', 'Main view of Edinburgh Castle'),
(NULL, 103, 'caption', 'vi', 'Cảnh chính của Lâu đài Edinburgh'),
(NULL, 104, 'caption', 'en', 'Edinburgh Castle courtyard'),
(NULL, 104, 'caption', 'vi', 'Sân trong Lâu đài Edinburgh'),
(NULL, 105, 'caption', 'en', 'Edinburgh Castle walls'),
(NULL, 105, 'caption', 'vi', 'Tường Lâu đài Edinburgh'),
(NULL, 106, 'caption', 'en', 'Edinburgh Castle view'),
(NULL, 106, 'caption', 'vi', 'Cảnh Lâu đài Edinburgh'),
(NULL, 107, 'caption', 'en', 'Edinburgh Castle interior'),
(NULL, 107, 'caption', 'vi', 'Bên trong Lâu đài Edinburgh'),
(NULL, 108, 'caption', 'en', 'Edinburgh Castle night'),
(NULL, 108, 'caption', 'vi', 'Đêm Lâu đài Edinburgh'),
(NULL, 109, 'caption', 'en', 'Main view of Acropolis'),
(NULL, 109, 'caption', 'vi', 'Cảnh chính của Đồi Acropolis'),
(NULL, 110, 'caption', 'en', 'Acropolis Parthenon'),
(NULL, 110, 'caption', 'vi', 'Parthenon Đồi Acropolis'),
(NULL, 111, 'caption', 'en', 'Acropolis ruins'),
(NULL, 111, 'caption', 'vi', 'Phế tích Đồi Acropolis'),
(NULL, 112, 'caption', 'en', 'Acropolis panorama'),
(NULL, 112, 'caption', 'vi', 'Toàn cảnh Đồi Acropolis'),
(NULL, 113, 'caption', 'en', 'Acropolis columns'),
(NULL, 113, 'caption', 'vi', 'Cột Đồi Acropolis'),
(NULL, 114, 'caption', 'en', 'Acropolis sunset'),
(NULL, 114, 'caption', 'vi', 'Hoàng hôn Đồi Acropolis');

