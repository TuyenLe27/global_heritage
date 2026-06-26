<?php
// File: includes/functions.php
require_once 'config.php';

// Hàm lấy bản dịch (giữ nguyên như bạn cung cấp, đã tốt)
function getTranslation($mysqli, $monument_id = null, $image_id = null, $field_name, $language_code = null) {
    if (!$language_code) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start(); 
        }
        $language_code = $_SESSION['lang'] ?? 'vi';
    }
    $query = "SELECT content FROM translations WHERE field_name = ? AND language_code = ?";
    $params = [$field_name, $language_code];
    $types = 'ss';

    if ($monument_id !== null) {
        $query .= " AND monument_id = ?";
        $params[] = $monument_id;
        $types .= 'i';
    } elseif ($image_id !== null) {
        $query .= " AND image_id = ?";
        $params[] = $image_id;
        $types .= 'i';
    } else {
        error_log("getTranslation: Cả monument_id và image_id đều là null. Field: $field_name, Lang: $language_code");
        return ''; 
    }

    $stmt = $mysqli->prepare($query);
    if (!$stmt) {
        error_log("getTranslation - Lỗi Prepare: " . $mysqli->error . " | Query: " . $query);
        return '';
    }
    
    if (count($params) > 0) { // Đảm bảo params không rỗng trước khi bind
        $bind_args = array_merge([$types], $params);
        $ref_params = [];
        foreach ($bind_args as $key => $value) {
            $ref_params[$key] = &$bind_args[$key];
        }
        call_user_func_array([$stmt, 'bind_param'], $ref_params);
    } else { // Trường hợp này không nên xảy ra nếu logic trên đúng
        error_log("getTranslation: Mảng params rỗng trước khi bind.");
        $stmt->close();
        return '';
    }
    
    if (!$stmt->execute()) {
        error_log("getTranslation - Lỗi Execute: " . $stmt->error);
        $stmt->close();
        return '';
    }
    $result = $stmt->get_result();
    $content = '';
    if ($result_row = $result->fetch_assoc()) {
        $content = $result_row['content'];
    }
    $stmt->close();
    return $content;
}

// Hàm lưu bản dịch (giữ nguyên hàm saveTranslation tốt của bạn)
function saveTranslation($mysqli, $monument_id, $image_id, $field_name, $language_code, $content) {
    if ($mysqli->connect_error) {
        error_log("saveTranslation: Lỗi kết nối MySQLi: " . $mysqli->connect_error);
        throw new Exception("Lỗi kết nối cơ sở dữ liệu trong saveTranslation.");
    }
    $trimmed_content = trim($content);
    if (empty($trimmed_content) && $field_name !== 'caption' && $field_name !== 'alt_text') { 
        // Cho phép caption và alt_text rỗng, nhưng name, desc, history nếu rỗng thì có thể không lưu
        // Hoặc có thể xóa bản dịch cũ nếu đây là edit và content mới rỗng
        // $delete_stmt = $mysqli->prepare("DELETE FROM translations WHERE monument_id <=> ? AND image_id <=> ? AND field_name = ? AND language_code = ?");
        // $delete_stmt->bind_param('iiss', $monument_id, $image_id, $field_name, $language_code);
        // $delete_stmt->execute();
        // $delete_stmt->close();
        return true; 
    }
    $sql = "INSERT INTO translations (monument_id, image_id, field_name, language_code, content, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, NOW(), NOW())
            ON DUPLICATE KEY UPDATE content = VALUES(content), updated_at = NOW()";
    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        error_log("saveTranslation - Lỗi Prepare: " . $mysqli->error . " | SQL: " . $sql);
        throw new Exception("Lỗi chuẩn bị câu lệnh lưu bản dịch: " . $mysqli->error);
    }
    $stmt->bind_param('iisss', $monument_id, $image_id, $field_name, $language_code, $trimmed_content);
    if (!$stmt->execute()) {
        $error_message = $stmt->error; 
        $stmt->close(); 
        error_log("saveTranslation - Lỗi Execute: " . $error_message . 
                  " | MonumentID: " . var_export($monument_id, true) . 
                  ", ImageID: " . var_export($image_id, true) . 
                  ", Field: $field_name, Lang: $language_code");
        throw new Exception("Lỗi thực thi câu lệnh lưu bản dịch: " . $error_message);
    }
    $stmt->close();
    return true; 
}

// Lấy danh sách di tích theo vùng
function getMonumentsByZone($mysqli, $zone) {
    $stmt = $mysqli->prepare("SELECT m.*, l.location_name, l.latitude, l.longitude 
                              FROM monuments m 
                              JOIN locations l ON m.location_id = l.location_id 
                              WHERE m.zone = ? AND m.is_active = 1 AND m.is_wonder = 0
                              ORDER BY m.monument_id DESC");
    if (!$stmt) {
        error_log("getMonumentsByZone - Lỗi Prepare: " . $mysqli->error);
        return [];
    }
    $stmt->bind_param('s', $zone);
    if (!$stmt->execute()) {
        error_log("getMonumentsByZone - Lỗi Execute: " . $stmt->error);
        $stmt->close();
        return [];
    }
    $monuments_result = $stmt->get_result();
    $monuments = $monuments_result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    foreach ($monuments as &$monument) {
        $monument['name'] = getTranslation($mysqli, $monument['monument_id'], null, 'name');
        $monument['description'] = !empty($monument['short_description']) ? $monument['short_description'] : getTranslation($mysqli, $monument['monument_id'], null, 'description');
    }
    return $monuments;
}

// Lấy chi tiết di tích (không phải kỳ quan)
function getMonumentById($mysqli, $id) {
    $stmt = $mysqli->prepare("SELECT m.*, l.location_name, l.latitude, l.longitude 
                              FROM monuments m 
                              JOIN locations l ON m.location_id = l.location_id 
                              WHERE m.monument_id = ? AND m.is_active = 1 AND m.is_wonder = 0");
    if (!$stmt) {
        error_log("getMonumentById - Lỗi Prepare: " . $mysqli->error);
        return null;
    }
    $stmt->bind_param('i', $id);
     if (!$stmt->execute()) {
        error_log("getMonumentById - Lỗi Execute: " . $stmt->error);
        $stmt->close();
        return null;
    }
    $monument_result = $stmt->get_result();
    $monument = $monument_result->fetch_assoc();
    $stmt->close();
    
    if ($monument) {
        $monument['name'] = getTranslation($mysqli, $monument['monument_id'], null, 'name');
        $monument['description'] = getTranslation($mysqli, $monument['monument_id'], null, 'description');
        $monument['history'] = getTranslation($mysqli, $monument['monument_id'], null, 'history');
    }
    return $monument;
}

// Lấy danh sách kỳ quan (SỬA ĐỂ DÙNG PREPARED STATEMENT CHO NHẤT QUÁN)
function getWonders($mysqli) {
    $stmt = $mysqli->prepare("SELECT m.*, l.location_name, l.latitude, l.longitude 
                              FROM monuments m 
                              JOIN locations l ON m.location_id = l.location_id 
                              WHERE m.is_wonder = 1 AND m.is_active = 1
                              ORDER BY m.monument_id DESC");
    if (!$stmt) {
        error_log("getWonders - Lỗi Prepare: " . $mysqli->error);
        return [];
    }
    if (!$stmt->execute()) {
        error_log("getWonders - Lỗi Execute: " . $stmt->error);
        $stmt->close();
        return [];
    }
    $wonders_result = $stmt->get_result();
    $wonders = $wonders_result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    foreach ($wonders as &$wonder) {
        $wonder['name'] = getTranslation($mysqli, $wonder['monument_id'], null, 'name');
        $wonder['description'] = !empty($wonder['short_description']) ? $wonder['short_description'] : getTranslation($mysqli, $wonder['monument_id'], null, 'description');
    }
    return $wonders;
}

// Lấy chi tiết kỳ quan
function getWonderById($mysqli, $id) {
    $stmt = $mysqli->prepare("SELECT m.*, l.location_name, l.latitude, l.longitude 
                              FROM monuments m 
                              JOIN locations l ON m.location_id = l.location_id 
                              WHERE m.monument_id = ? AND m.is_wonder = 1 AND m.is_active = 1");
    if (!$stmt) {
        error_log("getWonderById - Lỗi Prepare: " . $mysqli->error);
        return null;
    }
    $stmt->bind_param('i', $id);
    if (!$stmt->execute()) {
        error_log("getWonderById - Lỗi Execute: " . $stmt->error);
        $stmt->close();
        return null;
    }
    $wonder_result = $stmt->get_result();
    $wonder = $wonder_result->fetch_assoc();
    $stmt->close();
    
    if ($wonder) {
        $wonder['name'] = getTranslation($mysqli, $wonder['monument_id'], null, 'name');
        $wonder['description'] = getTranslation($mysqli, $wonder['monument_id'], null, 'description');
        $wonder['history'] = getTranslation($mysqli, $wonder['monument_id'], null, 'history');
    }
    return $wonder;
}

// Lấy ảnh theo monument_id
function getImages($mysqli, $monument_id) {
    $query = "SELECT image_id, image_path, alt_text, is_main, display_order FROM images WHERE monument_id = ? ORDER BY is_main DESC, display_order ASC, image_id ASC";
    $stmt = $mysqli->prepare($query);
    if (!$stmt) {
        error_log("getImages - Lỗi Prepare: " . $mysqli->error);
        return [];
    }
    $stmt->bind_param('i', $monument_id);
     if (!$stmt->execute()) {
        error_log("getImages - Lỗi Execute: " . $stmt->error);
        $stmt->close();
        return [];
    }
    $images_result = $stmt->get_result();
    $images = $images_result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    $default_lang_for_caption = $_SESSION['lang'] ?? 'vi';

    foreach ($images as &$image) {
        $caption_content = getTranslation($mysqli, null, $image['image_id'], 'caption');
        // Ưu tiên caption đã dịch, sau đó đến alt_text, cuối cùng là fallback
        $image['caption'] = $caption_content ?: ($image['alt_text'] ?: ($default_lang_for_caption === 'en' ? 'Image' : 'Hình ảnh'));
        $image['image_path'] = !empty($image['image_path']) ? $image['image_path'] : 'assets/images/placeholder.jpg';
    }
    return $images;
}

// Cập nhật lượt truy cập
function updateVisitorCount($mysqli, $monument_id = null) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    
    $stmt = $mysqli->prepare("INSERT INTO visitors (ip_address, monument_id, visit_time) VALUES (?, ?, NOW())");
    if (!$stmt) {
        error_log("updateVisitorCount - Lỗi Prepare: " . $mysqli->error);
        return;
    }
    $stmt->bind_param('si', $ip, $monument_id); // $monument_id có thể là NULL
    if (!$stmt->execute()) {
         error_log("updateVisitorCount - Lỗi Execute: " . $stmt->error);
    }
    $stmt->close();
}

// Lấy tổng lượt truy cập
function getTotalVisits($mysqli) {
    $result = $mysqli->query("SELECT COUNT(visit_id) as total FROM visitors");
    if (!$result) {
        error_log("getTotalVisits - Lỗi Query: " . $mysqli->error);
        return 0;
    }
    $row = $result->fetch_assoc();
    $total = $row['total'] ?? 0;
    // $result->close(); // Với $mysqli->query, close không bắt buộc cho SELECT COUNT nhưng cũng không hại
    return $total;
}


// Thêm vào cuối file includes/functions.php

/**
 * Xử lý upload cho một file ảnh đơn.
 * @param array $file_data Dữ liệu từ $_FILES['input_name'].
 * @param string $prefix Tiền tố cho tên file (ví dụ: 'main', 'sub').
 * @return array|false Mảng chứa 'db_path' và 'full_path' nếu thành công, false nếu thất bại.
 */
function handleImageUpload($file_data, $prefix = 'img') {
    if (empty($file_data['name']) || $file_data['error'] !== UPLOAD_ERR_OK) {
        return false; // Không có file hoặc có lỗi upload
    }

    $upload_dir_relative = 'assets/images/monuments/';
    $upload_dir_absolute = dirname(__DIR__) . '/assets/images/monuments/'; // Sửa lại đường dẫn

    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $max_size = 5 * 1024 * 1024; // 5MB

    if (!in_array($file_data['type'], $allowed_types)) {
        error_log("Lỗi upload: Loại file không hợp lệ - " . $file_data['name']);
        return false;
    }
    if ($file_data['size'] > $max_size) {
        error_log("Lỗi upload: File quá lớn - " . $file_data['name']);
        return false;
    }

    $ext = strtolower(pathinfo($file_data['name'], PATHINFO_EXTENSION));
    $filename = $prefix . '_' . uniqid() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $full_path = $upload_dir_absolute . $filename;

    if (move_uploaded_file($file_data['tmp_name'], $full_path)) {
        return [
            'db_path'   => $upload_dir_relative . $filename, // Đường dẫn để lưu vào CSDL
            'full_path' => $full_path // Đường dẫn đầy đủ trên server để xóa nếu cần
        ];
    }
    
    return false;
}

/**
 * Xử lý upload cho nhiều file ảnh.
 * @param array $files_data Dữ liệu từ $_FILES['input_name'].
 * @param string $prefix Tiền tố cho tên file.
 * @return array|false Mảng chứa các file đã upload thành công, false nếu có lỗi.
 */
function handleMultipleImageUploads($files_data, $prefix = 'img') {
    $uploaded_files = [];
    if (empty($files_data['name'][0])) {
        return $uploaded_files; // Không có file nào được chọn
    }

    foreach ($files_data['name'] as $key => $name) {
        if ($files_data['error'][$key] === UPLOAD_ERR_OK) {
            $single_file_data = [
                'name' => $files_data['name'][$key],
                'type' => $files_data['type'][$key],
                'size' => $files_data['size'][$key],
                'tmp_name' => $files_data['tmp_name'][$key],
                'error' => $files_data['error'][$key],
            ];
            $uploaded_file = handleImageUpload($single_file_data, $prefix . '_' . $key);
            if ($uploaded_file) {
                $uploaded_files[] = $uploaded_file;
            } else {
                // Nếu một file trong danh sách lỗi, có thể bạn muốn dừng lại và báo lỗi toàn bộ
                // hoặc bỏ qua file đó và tiếp tục. Ở đây chúng ta bỏ qua.
                error_log("Lỗi upload ảnh phụ: " . $name);
                continue;
            }
        }
    }
    return $uploaded_files;
}

?>