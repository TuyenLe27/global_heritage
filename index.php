<?php
// Đảm bảo không có ký tự trắng trước <?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// TẮT hiển thị lỗi trên giao diện
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL); // Vẫn log lỗi vào file

// Xử lý thay đổi ngôn ngữ
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'] === 'en' ? 'en' : 'vi';
    $current_url = strtok($_SERVER['REQUEST_URI'], '?');
    header("Location: $current_url");
    exit;
}

updateVisitorCount($mysqli);
$total_visits = getTotalVisits($mysqli);
$current_lang = $_SESSION['lang'] ?? 'vi';

// Lấy thông tin công ty từ bảng company_info
$company_info_result = $mysqli->query("SELECT * FROM company_info LIMIT 1");
$company_info = $company_info_result ? $company_info_result->fetch_assoc() : null;
if (!$company_info) {
    // Cung cấp giá trị mặc định nếu không lấy được thông tin công ty
    $company_info = [
        'address' => ($current_lang === 'en' ? 'Address not available' : 'Địa chỉ không có sẵn'),
        'email' => 'contact@example.com',
        'latitude' => '0',
        'longitude' => '0'
    ];
    error_log("Company info not found in database.");
}


// Debug: Ghi log $_GET
error_log("GET parameters in index.php: " . print_r($_GET, true));
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $current_lang === 'en' ? 'Explore historical monuments and world wonders with Global Heritage.' : 'Khám phá các di tích lịch sử và kỳ quan thế giới với Global Heritage.'; ?>">
    <meta name="keywords" content="historical monuments, world wonders, global heritage, travel, culture">
    <meta property="og:title" content="Global Heritage">
    <meta property="og:description" content="<?php echo $current_lang === 'en' ? 'Explore historical monuments and world wonders with Global Heritage.' : 'Khám phá các di tích lịch sử và kỳ quan thế giới với Global Heritage.'; ?>">
    <meta property="og:image" content="/global_heritage/assets/images/logo.png">
    <meta property="og:url" content="https://your-site.com">
    <meta name="twitter:card" content="summary_large_image">
    <title>Global Heritage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="assets/images/logo.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/hover.css/2.3.1/css/hover-min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        /* Font và màu sắc tổng thể */
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f0f4f8 0%, #e2e8f0 100%);
            color: #2d3748;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            color: #1a202c;
            font-weight: 700;
        }

        p {
            color: #4a5568;
        }

        /* Cải thiện carousel */
        #carouselExample .carousel-item img {
            height: 500px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            transition: transform 0.5s ease;
        }

        #carouselExample .carousel-item img:hover {
            transform: scale(1.02);
        }

        .carousel-control-prev,
        .carousel-control-next {
            background: rgba(0, 0, 0, 0.3);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            top: 50%;
            transform: translateY(-50%);
        }

        /* Cải thiện section home */
        #home h1 {
            font-size: 3rem;
            color: #1a202c;
            animation: fadeInDown 1s ease;
        }

        #home .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        #home .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        #home .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        #home .btn-primary {
            background: #3b82f6;
            border: none;
            border-radius: 20px;
            padding: 6px 12px;
            font-size: 0.9rem;
            font-weight: 600;
            transition: background 0.3s ease;
        }

        #home .btn-primary:hover {
            background: #2563eb;
        }

        /* Cải thiện section about */
        #about {
            background: #ffffff;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        /* Cải thiện section monuments và wonders */
        .monument-item,
        .wonder-item {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            background: #ffffff;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        @media (min-width: 768px) {

            .monument-item,
            .wonder-item {
                flex-direction: row;
                align-items: stretch;
            }

            .monument-item.reverse,
            .wonder-item.reverse {
                flex-direction: row-reverse;
            }
        }

        .media-content {
            display: flex;
            flex-direction: column;
            height: 472px;
        }

        .media-content img {
            height: 256px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .media-content img:hover {
            transform: scale(1.05);
        }

        .media-content iframe {
            flex-grow: 1;
            border-radius: 10px;
        }

        .monument-item .text-content,
        .wonder-item .text-content {
            text-align: justify;
            height: 472px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 1.5rem;
            background: linear-gradient(135deg, #f7fafc, #edf2f7);
        }

        .monument-item .text-content h4,
        .wonder-item .text-content h4 {
            margin-bottom: 0.5rem;
            font-size: 1.5rem;
            font-weight: 600;
            color: #1a202c;
        }

        .monument-item .text-content p,
        .wonder-item .text-content p {
            margin-bottom: 1rem;
            font-size: 1rem;
            flex-grow: 1;
            overflow: hidden;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 14;
            display: box;
            box-orient: vertical;
            line-clamp: 14;
            text-overflow: ellipsis;
        }

        .monument-item .btn-primary,
        .wonder-item .btn-primary {
            background: #3b82f6;
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: background 0.3s ease;
            align-self: flex-start;
        }

        .monument-item .btn-primary:hover,
        .wonder-item .btn-primary:hover {
            background: #2563eb;
        }

        @media (max-width: 767px) {
            .media-content {
                height: auto;
            }

            .monument-item .text-content,
            .wonder-item .text-content {
                height: auto;
            }

            .monument-item .text-content p,
            .wonder-item .text-content p {
                -webkit-line-clamp: unset;
                line-clamp: unset;
            }
        }

        /* Cải thiện section gallery */
        #gallery img {
            border-radius: 10px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        #gallery img:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }

        /* Cải thiện section contact */
        #contact {
            background: #ffffff;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        #contact iframe {
            border-radius: 10px;
        }

        /* Cải thiện section feedback */
        #feedback {
            background: #ffffff;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        .feedback-card {
            background: #ffffff;
            padding: 1.5rem;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border-top-width: 2px;
            border-color: #fda4af;
            /* border-pink-300 */
        }

        /* CSS cho hệ thống đánh giá sao */
        .star-rating {
            display: flex;
            gap: 5px;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .star-rating .star {
            color: #e2e8f0;
            transition: color 0.3s ease;
        }

        .star-rating .star.filled {
            color: #f6c23e;
        }

        .star-rating .star:hover {
            color: #f6c23e;
        }

        .star-rating .star:hover~.star {
            color: #e2e8f0;
        }

        /* Fix for SweetAlert2 */
        .swal2-popup {
            border-radius: 10px !important;
            width: 500px !important;
            padding: 1rem !important;
            background: #ffffff !important;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1) !important;
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: center !important;
            overflow: hidden !important;
        }

        .swal2-icon {
            margin: 0 1rem 0 0 !important;
            flex-shrink: 0 !important;
        }

        .swal2-html-container {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            flex-wrap: nowrap !important;
            max-width: 100% !important;
        }

        .swal2-title {
            font-size: 1.5rem !important;
            font-weight: 600 !important;
            color: #1a202c !important;
            margin: 0 0.5rem 0 0 !important;
            text-align: left !important;
            white-space: nowrap !important;
        }

        .swal2-content {
            font-size: 1rem !important;
            color: #4a5568 !important;
            text-align: left !important;
            margin: 0 !important;
            white-space: nowrap !important;
        }

        .swal2-confirm {
            display: none !important;
        }

        /* Ẩn nút OK mặc định của SweetAlert nếu bạn dùng timer */
        .swal2-container {
            background: rgba(0, 0, 0, 0.5) !important;
        }

        /* Tối ưu feedback card */
        .feedback-card {
            padding: 1rem;
            border-radius: 0.5rem;
            background-color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            font-size: 0.875rem;
            /* text-sm */
        }

        .feedback-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .feedback-card p.font-semibold {
            font-size: 0.875rem;
            /* text-sm */
        }

        .feedback-card .text-gray-600 {
            font-size: 0.875rem;
            /* text-sm */
            display: -webkit-box;
            -webkit-box-orient: vertical;
            overflow: hidden;
            /* Thay -webkit-line-clamp bằng max-height và line-height để tương thích */
            max-height: 3.75rem;
            /* 3 dòng x 1.25rem (line-height mặc định) */
            line-height: 1.25rem;
        }

        .feedback-card .fas.fa-star {
            font-size: 0.75rem;
            /* text-xs */
            margin-right: 0.125rem;
        }

        .feedback-card .text-xs {
            font-size: 0.75rem;
            /* text-xs */
        }

        #general-feedback-list {
            grid-template-columns: repeat(1, minmax(0, 1fr));
            margin-bottom: 2.5rem;
            /* Tăng khoảng cách dưới để phân trang có không gian */
        }

        /* === BẮT ĐẦU THAY ĐỔI === */
        #general-feedback-list .pagination-container {
            grid-column: 1 / -1;
            /* Buộc container phân trang chiếm toàn bộ chiều rộng của grid */
        }

        /* === KẾT THÚC THAY ĐỔI === */

        @media (min-width: 640px) {
            #general-feedback-list {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (min-width: 768px) {
            #general-feedback-list {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        /* Tối ưu giao diện phân trang */
        .pagination-container {
            /* Thêm một lớp bọc để căn giữa hiệu quả hơn */
            display: flex;
            justify-content: center;
            width: 100%;
            padding: 1rem 0;
            /* Tăng padding để có khoảng trống */
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            /* Khoảng cách giữa các nút */
            margin: 0;
            /* Loại bỏ margin auto ở đây */
            list-style: none;
            /* Đảm bảo loại bỏ bullet points nếu có */
            padding: 0;
            /* Đảm bảo không có padding mặc định */
        }

        .pagination li {
            display: inline-block;
            /* Đảm bảo các mục nằm trên một dòng */
        }

        .pagination a,
        .pagination span {
            /* Thêm span cho các mục không phải link (như ...) */
            display: flex;
            align-items: center;
            justify-content: center;
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.375rem;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            text-align: center;
            border: 1px solid #e2e8f0;
            /* Viền nhẹ */
        }

        .pagination a {
            color: #1a202c;
            background-color: #f7fafc;
            /* Màu nền nhẹ */
        }

        .pagination a:hover {
            background-color: #e5e7eb;
            color: #1a202c;
        }

        .pagination .active a {
            background-color: #3b82f6;
            color: white;
            border-color: #3b82f6;
            pointer-events: none;
            /* Không cho phép click vào trang hiện tại */
        }

        .pagination .disabled a {
            opacity: 0.5;
            pointer-events: none;
            background-color: #f7fafc;
            color: #a0aec0;
        }

        .pagination a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.375rem;
            text-decoration: none;
            font-weight: 600;
            /* Tăng độ đậm cho số */
            font-size: 0.875rem;
            /* Kích thước chữ rõ ràng */
            color: #1a202c;
            transition: all 0.3s ease;
            background-color: #f7fafc;
            /* Màu nền nhẹ */
            border: 1px solid #e2e8f0;
            /* Viền nhẹ */
            text-align: center;
        }

        .pagination a:hover {
            background-color: #e5e7eb;
            color: #1a202c;
        }

        .pagination .active a {
            background-color: #3b82f6;
            color: white;
            border-color: #3b82f6;
            pointer-events: none;
        }

        .pagination .disabled a {
            opacity: 0.5;
            pointer-events: none;
            background-color: #f7fafc;
            color: #a0aec0;
        }

        /* Ẩn phân trang dư thừa nếu có */
        .pagination+.pagination {
            display: none;
            /* Loại bỏ phân trang thứ hai nếu xuất hiện */
        }
    </style>
</head>

<body class="bg-gray-100">
    <?php include 'includes/header.php'; ?>

    <div class="container mx-auto py-4">
        <div id="carouselExample" class="carousel slide" data-bs-ride="carousel" data-aos="zoom-in" role="region" aria-label="Historical monuments carousel">
            <div class="carousel-inner">
                <?php
                $carousel_images_query = "SELECT i.image_id, i.image_path, t.content as caption
                                          FROM images i
                                          LEFT JOIN translations t ON i.image_id = t.image_id AND t.field_name = 'caption' AND t.language_code = ?
                                          WHERE i.is_main = 1
                                          ORDER BY RAND()
                                          LIMIT 5";
                $stmt_carousel = $mysqli->prepare($carousel_images_query);
                $carousel_images_data = [];
                if ($stmt_carousel) {
                    $stmt_carousel->bind_param('s', $current_lang);
                    $stmt_carousel->execute();
                    $carousel_images_data = $stmt_carousel->get_result()->fetch_all(MYSQLI_ASSOC);
                    $stmt_carousel->close();
                } else {
                    error_log("Failed to prepare carousel images query: " . $mysqli->error);
                }

                if (empty($carousel_images_data)) {
                    echo '<div class="carousel-item active">
                              <img src="assets/images/placeholder.jpg" class="d-block w-full object-cover" alt="' . ($current_lang === 'en' ? 'Placeholder Image' : 'Ảnh Mặc Định') . '" loading="lazy">
                          </div>';
                } else {
                    $first_carousel = true;
                    foreach ($carousel_images_data as $carousel_image):
                        $caption = $carousel_image['caption'] ?: ($current_lang === 'en' ? 'Global Heritage' : 'Di Sản Toàn Cầu');
                ?>
                        <div class="carousel-item <?php echo $first_carousel ? 'active' : ''; ?>">
                            <img src="<?php echo htmlspecialchars($carousel_image['image_path']); ?>" class="d-block w-full object-cover" alt="<?php echo htmlspecialchars($caption); ?>" loading="lazy">
                        </div>
                <?php
                        $first_carousel = false;
                    endforeach;
                }
                ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev" aria-label="<?php echo $current_lang === 'en' ? 'Previous slide' : 'Trang trước'; ?>">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden"><?php echo $current_lang === 'en' ? 'Previous' : 'Trước'; ?></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next" aria-label="<?php echo $current_lang === 'en' ? 'Next slide' : 'Trang tiếp theo'; ?>">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden"><?php echo $current_lang === 'en' ? 'Next' : 'Tiếp theo'; ?></span>
            </button>
        </div>
    </div>

    <div id="content" class="container mx-auto py-8">
        <section id="home" class="text-center mb-12" data-aos="fade-up">
            <h1 class="text-4xl font-bold mb-4 animate__animated animate__fadeInDown"><?php echo $current_lang === 'en' ? 'Welcome to Global Heritage' : 'Chào mừng đến với Global Heritage'; ?></h1>
            <p class="text-lg mb-6 animate__animated animate__fadeIn"><?php echo $current_lang === 'en' ? 'Explore historical monuments and world wonders with an amazing digital experience!' : 'Khám phá các di tích lịch sử và kỳ quan thế giới với trải nghiệm số hóa tuyệt vời!'; ?></p>
            <h2 class="text-2xl font-semibold mb-4 text-center mx-auto text-red-500"><?php echo $current_lang === 'en' ? 'Featured Monuments' : 'Di tích nổi bật'; ?></h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <?php
                $featured_monuments = $mysqli->query("SELECT m.monument_id, m.short_description FROM monuments m WHERE m.is_active = 1 AND m.is_wonder = 0 ORDER BY RAND() LIMIT 3")->fetch_all(MYSQLI_ASSOC);
                foreach ($featured_monuments as $monument):
                    $images = getImages($mysqli, $monument['monument_id']);
                    $main_image = array_filter($images, fn($img) => $img['is_main'] == 1)[array_key_first(array_filter($images, fn($img) => $img['is_main'] == 1))] ?? $images[0] ?? ['image_path' => 'assets/images/placeholder.jpg', 'alt_text' => ($current_lang === 'en' ? 'Placeholder' : 'Hình ảnh mặc định'), 'image_id' => null];
                    $monument_name = getTranslation($mysqli, $monument['monument_id'], null, 'name') ?: ($current_lang === 'en' ? 'Unnamed Monument' : 'Di tích chưa đặt tên');
                    $monument_desc_trans = getTranslation($mysqli, $monument['monument_id'], null, 'description');
                    $monument_desc_short = $monument_desc_trans ? $monument_desc_trans : $monument['short_description'];
                ?>
                    <div class="card hvr-grow" data-aos="fade-up" data-aos-delay="100">
                        <img src="<?php echo htmlspecialchars($main_image['image_path']); ?>" class="card-img-top h-48 object-cover" alt="<?php echo htmlspecialchars(getTranslation($mysqli, null, $main_image['image_id'], 'caption') ?: $main_image['alt_text']); ?>" loading="lazy">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($monument_name); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars(substr($monument_desc_short, 0, 100)) . (strlen($monument_desc_short) > 100 ? '...' : ''); ?></p>
                            <a href="monument_detail.php?id=<?php echo $monument['monument_id']; ?>" class="btn btn-primary hvr-pulse"><?php echo $current_lang === 'en' ? 'Read More' : 'Đọc thêm'; ?></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="about" class="mb-12 animate__animated animate__fadeIn" data-aos="fade-up">
            <h2 class="text-3xl font-bold mb-4 text-center mx-auto text-green-600"><?php echo $current_lang === 'en' ? 'About' : 'Giới thiệu'; ?></h2>
            <p class="text-lg"><?php echo $current_lang === 'en' ? 'Global Heritage is a comprehensive digital portal dedicated to showcasing and celebrating historical monuments and world wonders from across the globe. We are committed to delivering an engaging and immersive experience for users to explore culture and history through an intuitive, user-friendly, and fully responsive interface that adapts seamlessly to all devices. With a mission to bridge the past and the present, Global Heritage not only provides detailed information about heritage sites but also creates a vibrant digital space, enabling users to deeply connect with and appreciate the cultural and historical significance of these landmarks in the most authentic and meaningful way.' : 'Global Heritage là một cổng thông tin số chuyên sâu, được thiết kế để giới thiệu và tôn vinh các di tích lịch sử cùng những kỳ quan nổi bật trên khắp thế giới. Chúng tôi cam kết mang đến cho người dùng một trải nghiệm khám phá văn hóa và lịch sử đầy thú vị, thông qua một giao diện trực quan, thân thiện với người dùng và hoàn toàn tương thích trên mọi thiết bị. Với sứ mệnh kết nối quá khứ và hiện tại, Global Heritage không chỉ cung cấp thông tin chi tiết về các địa điểm di sản, mà còn tạo nên một không gian số hóa sống động, giúp người dùng cảm nhận được giá trị văn hóa và lịch sử một cách chân thực và sâu sắc nhất.'; ?></p>
        </section>

        <section id="monuments" class="mb-12" data-aos="fade-up">
            <h2 class="text-3xl font-bold mb-4 text-center mx-auto text-yellow-600"><?php echo $current_lang === 'en' ? 'Historical Monuments' : 'Di tích lịch sử'; ?></h2>
            <?php
            $zones = ['East', 'West', 'South', 'North'];
            $zone_translations = [
                'East' => ['vi' => 'Miền Đông', 'en' => 'East'],
                'West' => ['vi' => 'Miền Tây', 'en' => 'West'],
                'South' => ['vi' => 'Miền Nam', 'en' => 'South'],
                'North' => ['vi' => 'Miền Bắc', 'en' => 'North']
            ];
            foreach ($zones as $zone):
            ?>
                <section id="monuments-<?php echo strtolower($zone); ?>" class="zone-section">
                    <h3 class="text-2xl font-semibold mt-6 mb-4 text-center mx-auto text-yellow-800"><?php echo htmlspecialchars($zone_translations[$zone][$current_lang]); ?></h3>
                    <?php
                    $monuments_in_zone = getMonumentsByZone($mysqli, $zone);
                    $idx_monument = 0;
                    foreach ($monuments_in_zone as $monument_item):
                        $images = getImages($mysqli, $monument_item['monument_id']);
                        $main_image = array_filter($images, fn($img) => $img['is_main'] == 1)[array_key_first(array_filter($images, fn($img) => $img['is_main'] == 1))] ?? $images[0] ?? ['image_path' => 'assets/images/placeholder.jpg', 'alt_text' => ($current_lang === 'en' ? 'Placeholder' : 'Hình ảnh mặc định'), 'image_id' => null];
                        $is_even_monument = ($idx_monument % 2 === 0);
                    ?>
                        <div class="monument-item <?php echo $is_even_monument ? '' : 'reverse'; ?>" data-aos="fade-up" data-aos-delay="100">
                            <div class="md:w-1/2 p-4 media-content">
                                <img src="<?php echo htmlspecialchars($main_image['image_path']); ?>" class="w-full h-64 object-cover rounded mb-4 hvr-grow" alt="<?php echo htmlspecialchars(getTranslation($mysqli, null, $main_image['image_id'], 'caption') ?: $main_image['alt_text']); ?>" loading="lazy">
                                <iframe src="https://www.google.com/maps?q=<?php echo urlencode($monument_item['latitude'] . ',' . $monument_item['longitude']); ?>&z=15&output=embed&hl=<?php echo $current_lang; ?>" width="100%" height="200" frameborder="0" style="border:0;" allowfullscreen class="rounded" aria-label="Map showing location of <?php echo htmlspecialchars($monument_item['name']); ?>"></iframe>
                            </div>
                            <div class="md:w-1/2 p-4 text-content">
                                <h4><?php echo htmlspecialchars($monument_item['name']); ?></h4>
                                <p><?php echo htmlspecialchars($monument_item['description']); ?></p>
                                <a href="monument_detail.php?id=<?php echo $monument_item['monument_id']; ?>" class="btn btn-primary hvr-pulse"><?php echo $current_lang === 'en' ? 'Read More' : 'Đọc thêm'; ?></a>
                            </div>
                        </div>
                    <?php
                        $idx_monument++;
                    endforeach;
                    ?>
                </section>
            <?php endforeach; ?>
        </section>

        <section id="wonders" class="mb-12" data-aos="fade-up">
            <h2 class="text-3xl font-bold mb-4 text-center mx-auto text-purple-600"><?php echo $current_lang === 'en' ? '7 Wonders of the World' : '7 kỳ quan thế giới'; ?></h2>
            <?php
            $wonders_list = getWonders($mysqli);
            $idx_wonder = 0;
            foreach ($wonders_list as $wonder_item):
                $images = getImages($mysqli, $wonder_item['monument_id']);
                $main_image = array_filter($images, fn($img) => $img['is_main'] == 1)[array_key_first(array_filter($images, fn($img) => $img['is_main'] == 1))] ?? $images[0] ?? ['image_path' => 'assets/images/placeholder.jpg', 'alt_text' => ($current_lang === 'en' ? 'Placeholder' : 'Hình ảnh mặc định'), 'image_id' => null];
                $is_even_wonder = ($idx_wonder % 2 === 0);
            ?>
                <div class="wonder-item <?php echo $is_even_wonder ? '' : 'reverse'; ?>" data-aos="fade-up" data-aos-delay="100">
                    <div class="md:w-1/2 p-4 media-content">
                        <img src="<?php echo htmlspecialchars($main_image['image_path']); ?>" class="w-full h-64 object-cover rounded mb-4 hvr-grow" alt="<?php echo htmlspecialchars(getTranslation($mysqli, null, $main_image['image_id'], 'caption') ?: $main_image['alt_text']); ?>" loading="lazy">
                        <iframe src="https://www.google.com/maps?q=<?php echo urlencode($wonder_item['latitude'] . ',' . $wonder_item['longitude']); ?>&z=15&output=embed&hl=<?php echo $current_lang; ?>" width="100%" height="200" frameborder="0" style="border:0;" allowfullscreen class="rounded" aria-label="Map showing location of <?php echo htmlspecialchars($wonder_item['name']); ?>"></iframe>
                    </div>
                    <div class="md:w-1/2 p-4 text-content">
                        <h4><?php echo htmlspecialchars($wonder_item['name']); ?></h4>
                        <p><?php echo htmlspecialchars($wonder_item['description']); ?></p>
                        <a href="monument_detail.php?id=<?php echo $wonder_item['monument_id']; ?>" class="btn btn-primary hvr-pulse"><?php echo $current_lang === 'en' ? 'Read More' : 'Đọc thêm'; ?></a>
                    </div>
                </div>
            <?php
                $idx_wonder++;
            endforeach;
            ?>
        </section>

        <section id="gallery" class="mb-12" data-aos="fade-up">
            <h2 class="text-3xl font-bold mb-4 text-center mx-auto text-teal-600"><?php echo $current_lang === 'en' ? 'Photo Gallery' : 'Thư viện ảnh'; ?></h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                <?php
                $gallery_images_query = "SELECT i.image_id, i.image_path, i.alt_text
                                         FROM images i
                                         WHERE i.is_main = 1
                                         ORDER BY RAND()
                                         LIMIT 8";
                $gallery_images_stmt = $mysqli->prepare($gallery_images_query);
                $gallery_images = [];
                if ($gallery_images_stmt) {
                    $gallery_images_stmt->execute();
                    $gallery_images_result = $gallery_images_stmt->get_result();
                    $gallery_images = $gallery_images_result->fetch_all(MYSQLI_ASSOC);
                    $gallery_images_stmt->close();
                } else {
                    error_log("Failed to prepare gallery images query: " . $mysqli->error);
                }

                foreach ($gallery_images as $image):
                    $caption = getTranslation($mysqli, null, $image['image_id'], 'caption') ?: $image['alt_text'];
                    $caption = $caption ?: ($current_lang === 'en' ? 'No caption available' : 'Không có chú thích');
                    $image_path = !empty($image['image_path']) ? htmlspecialchars($image['image_path']) : 'assets/images/placeholder.jpg';
                ?>
                    <div data-aos="fade-up" data-aos-delay="100">
                        <a href="<?php echo $image_path; ?>" data-lightbox="gallery" data-title="<?php echo htmlspecialchars($caption); ?>">
                            <img src="<?php echo $image_path; ?>" class="w-full h-48 object-cover rounded hvr-grow" alt="<?php echo htmlspecialchars($caption); ?>" loading="lazy">
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="contact" class="mb-12 animate__animated animate__fadeIn" data-aos="fade-up">
            <h2 class="text-3xl font-bold mb-4 text-center mx-auto text-orange-500"><?php echo $current_lang === 'en' ? 'Contact' : 'Liên hệ'; ?></h2>
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 p-4">
                    <p class="text-lg mb-2"><?php echo $current_lang === 'en' ? 'Address: ' : 'Địa chỉ: '; ?><?php echo htmlspecialchars($company_info['address']); ?></p>
                    <p class="text-lg">Email: <a href="mailto:<?php echo htmlspecialchars($company_info['email']); ?>" class="text-blue-600 hvr-underline-from-left" aria-label="Email us"><?php echo htmlspecialchars($company_info['email']); ?></a></p>
                </div>
                <div class="md:w-1/2 p-4">
                    <iframe id="contact-map"
                        src="https://maps.google.com/maps?q=<?php echo urlencode($company_info['latitude'] . ',' . $company_info['longitude']); ?>&z=15&output=embed&hl=<?php echo $current_lang; ?>"
                        width="100%" height="300" frameborder="0" style="border:0; border-radius: 10px;"
                        allowfullscreen loading="lazy"
                        aria-label="Map showing our location at <?php echo htmlspecialchars($company_info['address']); ?>">
                    </iframe>
                </div>
            </div>
        </section>

        <section id="feedback" class="mb-12 animate__animated animate__fadeIn" data-aos="fade-up">
            <h2 class="text-3xl font-bold mb-4 text-center mx-auto text-pink-500"><?php echo $current_lang === 'en' ? 'Feedback' : 'Phản hồi'; ?></h2>

            <h3 class="text-2xl font-semibold mt-10 mb-6 text-center text-gray-700"><?php echo $current_lang === 'en' ? 'Submit Your Feedback' : 'Gửi phản hồi của bạn'; ?></h3>
            <form id="feedback-form" class="max-w-lg mx-auto" aria-label="Feedback form">
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium"><?php echo $current_lang === 'en' ? 'Name' : 'Họ tên'; ?></label>
                    <input type="text" id="name" name="name" class="form-control w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required aria-required="true">
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium"><?php echo $current_lang === 'en' ? 'Email' : 'Email'; ?></label>
                    <input type="email" id="email" name="email" class="form-control w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required aria-required="true">
                </div>
                <div class="mb-4">
                    <label for="message" class="block text-sm font-medium"><?php echo $current_lang === 'en' ? 'Feedback' : 'Phản hồi'; ?></label>
                    <textarea id="message" name="message" class="form-control w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" rows="4" required aria-required="true"></textarea>
                </div>
                <div class="mb-4">
                    <label for="rating" class="block text-sm font-medium"><?php echo $current_lang === 'en' ? 'Rating (1-5)' : 'Đánh giá (1-5)'; ?></label>
                    <div class="star-rating" role="radiogroup" aria-label="Rating selection">
                        <i class="fas fa-star star filled" data-value="1" role="radio" aria-checked="true" tabindex="0"></i>
                        <i class="fas fa-star star" data-value="2" role="radio" aria-checked="false" tabindex="0"></i>
                        <i class="fas fa-star star" data-value="3" role="radio" aria-checked="false" tabindex="0"></i>
                        <i class="fas fa-star star" data-value="4" role="radio" aria-checked="false" tabindex="0"></i>
                        <i class="fas fa-star star" data-value="5" role="radio" aria-checked="false" tabindex="0"></i>
                    </div>
                    <input type="hidden" id="rating" name="rating" value="1">
                </div>
                <button type="submit" class="btn btn-primary hvr-pulse bg-pink-500 hover:bg-pink-600 text-white font-semibold py-2 px-4 rounded-lg transition duration-300"><?php echo $current_lang === 'en' ? 'Submit' : 'Gửi'; ?></button>
            </form>

            <h3 class="text-2xl font-semibold mt-10 mb-6 text-center text-gray-700"><?php echo $current_lang === 'en' ? 'Recent Visitor Feedback' : 'Phản hồi gần đây từ khách truy cập'; ?></h3>
            <div id="general-feedback-list" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 mb-8"></div>
        </section>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js" onerror="this.onerror=null; this.src='assets/js/jquery.min.js'"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>

    <script src="assets/js/sweetalert-config.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });

        // Script inline này giờ chỉ còn AOS.init và updateContactMap
        document.addEventListener('DOMContentLoaded', function() {
            // Logic sao và submit form feedback đã được chuyển vào assets/js/main.js
            // Chỉ giữ lại những gì không có trong main.js hoặc cần chạy riêng cho trang này

            // Cập nhật bản đồ Contact bằng tọa độ từ company_info
            function updateContactMap() {
                const iframe = document.getElementById('contact-map');
                if (iframe && <?php echo json_encode($company_info ? true : false); ?>) { // Kiểm tra company_info tồn tại
                    iframe.src = `https://maps.google.com/maps?q=<?php echo urlencode(($company_info['latitude'] ?? '0') . ',' . ($company_info['longitude'] ?? '0')); ?>&z=15&output=embed&hl=<?php echo $current_lang; ?>`;
                    iframe.setAttribute('aria-label', '<?php echo htmlspecialchars($current_lang === 'en' ? 'Map showing our location at ' : 'Bản đồ hiển thị vị trí tại '); ?><?php echo htmlspecialchars($company_info['address'] ?? ''); ?>');
                }
            }
            updateContactMap();
        });
    </script>
</body>

</html>