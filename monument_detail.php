<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$current_lang = $_SESSION['lang'] ?? 'vi';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$monument = $mysqli->prepare("SELECT m.*, l.latitude, l.longitude FROM monuments m LEFT JOIN locations l ON m.location_id = l.location_id WHERE m.monument_id = ? AND m.is_active = 1");
if (!$monument) {
    header('Location: index.php');
    exit;
}
$monument->bind_param('i', $id);
$monument->execute();
$monument_data = $monument->get_result()->fetch_assoc();
$monument->close();

if (!$monument_data) {
    header('Location: index.php');
    exit;
}

$monument_data['name'] = getTranslation($mysqli, $monument_data['monument_id'], null, 'name');
$monument_data['description'] = getTranslation($mysqli, $monument_data['monument_id'], null, 'description') ?: $monument_data['short_description'];
$images = getImages($mysqli, $id);
$main_image = array_filter($images, fn($img) => $img['is_main'] == 1)[array_key_first(array_filter($images, fn($img) => $img['is_main'] == 1))] ?? $images[0] ?? ['image_path' => 'assets/images/placeholder.jpg', 'caption' => ''];
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($monument_data['name']); ?> - Global Heritage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="assets/images/logo.png" type="image/x-icon">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .feedback-card {
            padding: 1rem;
            border-radius: 0.5rem;
            background-color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            font-size: 0.875rem;
            border: 1px solid #e5e7eb;
        }

        .feedback-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .pagination-container {
            display: flex;
            justify-content: center;
            width: 100%;
            padding: 1rem 0;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            margin: 0;
            list-style: none;
            padding: 0;
        }

        .pagination .page-item a {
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
            color: #1a202c;
            background-color: #f7fafc;
            cursor: pointer;
        }

        .pagination .page-item a:hover {
            background-color: #e5e7eb;
            color: #1a202c;
        }

        .pagination .page-item.active a {
            background-color: #3b82f6;
            color: white;
            border-color: #3b82f6;
            pointer-events: none;
        }

        .pagination .page-item.disabled {
            opacity: 0.5;
            pointer-events: none;
            cursor: default;
        }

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
    </style>
</head>

<body class="bg-gray-100">
    <?php include 'includes/header.php'; ?>

    <div class="container mx-auto py-12 px-4">
        <a href="index.php#<?php echo $monument_data['is_wonder'] ? 'wonders' : 'monuments'; ?>" class="inline-flex items-center px-4 py-2 mb-6 rounded-lg shadow-md bg-blue-600 text-white hover:bg-blue-700 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> <?php echo $current_lang === 'en' ? 'Back' : 'Quay lại'; ?>
        </a>
        <h1 class="text-4xl md:text-5xl font-bold mb-8 text-center text-gray-800" data-aos="fade-up"><?php echo htmlspecialchars($monument_data['name']); ?></h1>
        <div class="mb-8" data-aos="zoom-in"><img src="<?php echo htmlspecialchars($main_image['image_path']); ?>" class="w-full h-auto md:h-96 object-cover rounded-xl shadow-lg" alt="<?php echo htmlspecialchars($main_image['caption']); ?>"></div>
        <?php if (count($images) > 1): ?>
            <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-4 mb-8" data-aos="fade-up" data-aos-delay="100">
                <?php foreach ($images as $image): ?>
                    <a href="<?php echo htmlspecialchars($image['image_path']); ?>" data-lightbox="monument-gallery" data-title="<?php echo htmlspecialchars($image['caption']); ?>"><img src="<?php echo htmlspecialchars($image['image_path']); ?>" class="w-full h-24 object-cover rounded-lg shadow-md hover:scale-105 transition-transform" alt="<?php echo htmlspecialchars($image['caption']); ?>"></a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="flex flex-col md:flex-row gap-8">
            <div class="md:w-1/2" data-aos="fade-right">
                <div class="bg-white p-6 rounded-xl shadow-lg border-t-4 border-blue-400 h-full">
                    <h3 class="text-3xl font-semibold mb-6 text-gray-800 font-playfair"><?php echo $current_lang === 'en' ? 'Details' : 'Thông tin chi tiết'; ?></h3>
                    <div class="space-y-6">
                        <p class="flex items-start">
                            <i class="fas fa-info-circle mr-3 text-blue-400 text-xl mt-1 flex-shrink-0"></i>
                            <span>
                                <strong class="text-gray-700"><?php echo $current_lang === 'en' ? 'Description:' : 'Mô tả:'; ?></strong>
                                <span class="block text-gray-600 text-justify"><?php echo nl2br(htmlspecialchars($monument_data['description'])); ?></span>
                            </span>
                        </p>
                        <p class="flex items-start">
                            <i class="fas fa-map-marker-alt mr-3 text-blue-400 text-xl mt-1 flex-shrink-0"></i>
                            <span>
                                <strong class="text-gray-700"><?php echo $current_lang === 'en' ? 'Location:' : 'Vị trí:'; ?></strong>
                                <span class="block text-gray-600"><?php echo htmlspecialchars($monument_data['zone']); ?></span>
                            </span>
                        </p>
                        <p class="flex items-start">
                            <i class="fas fa-globe mr-3 text-blue-400 text-xl mt-1 flex-shrink-0"></i>
                            <span>
                                <strong class="text-gray-700"><?php echo $current_lang === 'en' ? 'Type:' : 'Loại:'; ?></strong>
                                <span class="block text-gray-600"><?php echo $monument_data['is_wonder'] ? ($current_lang === 'en' ? 'World Wonder' : 'Kỳ quan thế giới') : ($current_lang === 'en' ? 'Monument' : 'Di tích'); ?></span>
                            </span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="md:w-1/2" data-aos="fade-left">
                <div class="h-full">
                    <iframe src="https://www.google.com/maps?q=<?php echo urlencode($monument_data['latitude'] . ',' . $monument_data['longitude']); ?>&z=15&output=embed&hl=<?php echo $current_lang; ?>" width="100%" height="100%" style="border:0; min-height: 400px;" class="rounded-xl shadow-lg" allowfullscreen></iframe>
                </div>
            </div>
        </div>

        <section class="mt-12" id="feedback-section">
            <div data-aos="fade-up">
                <h3 class="text-3xl font-semibold mb-6 text-center text-gray-800"><?php echo $current_lang === 'en' ? 'Submit Your Feedback' : 'Gửi phản hồi của bạn'; ?></h3>
                <form id="monument-feedback-form" class="max-w-lg mx-auto bg-white p-8 rounded-xl shadow-lg" aria-label="Feedback form">
                    <input type="hidden" name="monument_id" value="<?php echo $id; ?>">
                    <div class="mb-4"><label for="name" class="block text-sm font-medium text-gray-700"><?php echo $current_lang === 'en' ? 'Name' : 'Họ tên'; ?></label><input type="text" id="name" name="name" class="form-control mt-1" required></div>
                    <div class="mb-4"><label for="email" class="block text-sm font-medium text-gray-700">Email</label><input type="email" id="email" name="email" class="form-control mt-1" required></div>
                    <div class="mb-4"><label for="message" class="block text-sm font-medium text-gray-700"><?php echo $current_lang === 'en' ? 'Feedback' : 'Phản hồi'; ?></label><textarea id="message" name="message" rows="4" class="form-control mt-1" required></textarea></div>
                    <div class="mb-4"><label class="block text-sm font-medium text-gray-700"><?php echo $current_lang === 'en' ? 'Rating' : 'Đánh giá'; ?></label>
                        <div class="star-rating mt-2"><i class="fas fa-star star filled" data-value="1"></i><i class="fas fa-star star" data-value="2"></i><i class="fas fa-star star" data-value="3"></i><i class="fas fa-star star" data-value="4"></i><i class="fas fa-star star" data-value="5"></i></div><input type="hidden" id="rating" name="rating" value="1">
                    </div>
                    <button type="submit" class="w-full btn btn-primary bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg"><?php echo $current_lang === 'en' ? 'Submit' : 'Gửi'; ?></button>
                </form>
            </div>

            <div class="mt-12" data-aos="fade-up">
                <h3 class="text-3xl font-semibold mb-6 text-center text-gray-800"><?php echo $current_lang === 'en' ? 'Visitor Feedback' : 'Phản hồi của khách truy cập'; ?></h3>
                <div id="feedback-list-container" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 mb-4"></div>
                <div id="pagination-container"></div>
            </div>
        </section>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
    <script src="assets/js/sweetalert-config.js"></script>

    <script>
        AOS.init({
            duration: 800,
            once: true
        });

        document.addEventListener('DOMContentLoaded', function() {
            const monumentId = <?php echo $id; ?>;
            const feedbackListContainer = document.getElementById('feedback-list-container');
            const paginationContainer = document.getElementById('pagination-container');
            const currentLang = '<?php echo $current_lang; ?>';

            function loadFeedbacks(page = 1) {
                feedbackListContainer.innerHTML = `<p class="col-span-full text-center text-gray-500">${currentLang === 'en' ? 'Loading...' : 'Đang tải...'}</p>`;
                paginationContainer.innerHTML = '';

                fetch(`get_feedbacks.php?monument_id=${monumentId}&page=${page}`)
                    .then(response => response.json())
                    .then(data => {
                        feedbackListContainer.innerHTML = '';
                        if (data.success && data.feedbacks.length > 0) {
                            data.feedbacks.forEach(feedback => {
                                const starsHtml = Array.from({
                                    length: 5
                                }, (_, i) => `<i class="fas fa-star text-xs ${i < feedback.rating ? 'text-yellow-400' : 'text-gray-300'}"></i>`).join('');
                                const feedbackCard = `<div class="feedback-card"><p class="font-semibold text-gray-800">${escapeHTML(feedback.name)}</p><div class="flex items-center my-1">${starsHtml}</div><p class="text-gray-600 text-sm break-words">${escapeHTML(feedback.message).replace(/\n/g, '<br>')}</p><p class="text-xs text-gray-400 text-right mt-2">${new Date(feedback.created_at).toLocaleDateString(currentLang === 'vi' ? 'vi-VN' : 'en-CA')}</p></div>`;
                                feedbackListContainer.innerHTML += feedbackCard;
                            });
                        } else {
                            feedbackListContainer.innerHTML = `<p class="col-span-full text-center text-gray-500">${currentLang === 'en' ? 'No feedback yet.' : 'Chưa có phản hồi.'}</p>`;
                        }
                        renderPagination(data.currentPage, data.totalPages);
                    });
            }

            function renderPagination(currentPage, totalPages) {
                if (totalPages <= 1) {
                    paginationContainer.innerHTML = '';
                    return;
                }
                let paginationHtml = '<ul class="pagination">';
                paginationHtml += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}"><a class="page-link" href="#feedback-section" data-page="${currentPage - 1}">«</a></li>`;
                for (let i = 1; i <= totalPages; i++) {
                    paginationHtml += `<li class="page-item ${i === currentPage ? 'active' : ''}"><a class="page-link" href="#feedback-section" data-page="${i}">${i}</a></li>`;
                }
                paginationHtml += `<li class="page-item ${currentPage === totalPages ? 'disabled' : ''}"><a class="page-link" href="#feedback-section" data-page="${currentPage + 1}">»</a></li>`;
                paginationHtml += '</ul>';
                paginationContainer.innerHTML = `<nav class="pagination-container">${paginationHtml}</nav>`;
            }

            paginationContainer.addEventListener('click', function(e) {
                if (e.target.tagName === 'A' && e.target.dataset.page) {
                    e.preventDefault();
                    if (!e.target.parentElement.classList.contains('disabled') && !e.target.parentElement.classList.contains('active')) {
                        loadFeedbacks(e.target.dataset.page);
                    }
                }
            });

            loadFeedbacks(1);

            const feedbackForm = document.getElementById('monument-feedback-form');
            feedbackForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = this.querySelector('button[type="submit"]');
                btn.disabled = true;

                fetch('submit_feedback.php', {
                        method: 'POST',
                        body: new FormData(this)
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // --- KHÔI PHỤC LẠI HÀM showSweetAlert GỐC CỦA BẠN VÀ THÊM TẢI LẠI FEEDBACK ---
                            showSweetAlert(
                                'success',
                                '<?php echo htmlspecialchars($current_lang === 'en' ? 'Thank you!' : 'Cảm ơn bạn!'); ?>',
                                '<?php echo htmlspecialchars($current_lang === 'en' ? 'Your feedback has been posted.' : 'Phản hồi của bạn đã được đăng.'); ?>',
                                '<?php echo htmlspecialchars($current_lang === 'en' ? 'OK' : 'Đồng ý'); ?>',
                                '#3b82f6',
                                () => { // Đây là hàm callback
                                    this.reset();
                                    const stars = this.querySelectorAll('.star-rating .star');
                                    const ratingInput = this.querySelector('#rating');
                                    stars.forEach((s, i) => s.classList.toggle('filled', i === 0));
                                    ratingInput.value = 1;
                                    // Tải lại trang 1 của danh sách phản hồi
                                    loadFeedbacks(1);
                                }
                            );
                        } else {
                            showSweetAlert('error', 'Oops...', data.message || 'Something went wrong!');
                        }
                    })
                    .finally(() => {
                        btn.disabled = false;
                    });
            });

            const stars = document.querySelectorAll('#monument-feedback-form .star-rating .star');
            const ratingInput = document.querySelector('#monument-feedback-form #rating');
            stars.forEach(star => {
                star.addEventListener('click', function() {
                    const value = this.dataset.value;
                    ratingInput.value = value;
                    stars.forEach(s => s.classList.toggle('filled', s.dataset.value <= value));
                });
            });

            function escapeHTML(str) {
                if (!str) return '';
                const p = document.createElement('p');
                p.textContent = str;
                return p.innerHTML;
            }
        });
    </script>
</body>

</html>