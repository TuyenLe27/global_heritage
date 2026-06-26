<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

header('Content-Type: text/html; charset=UTF-8');

$current_lang = $_SESSION['lang'] ?? 'vi';

// Phân trang
$items_per_page = 6;
$current_page = isset($_GET['feedback_page']) && is_numeric($_GET['feedback_page']) ? max(1, (int)$_GET['feedback_page']) : 1;
$offset = ($current_page - 1) * $items_per_page;

// Đếm tổng số phản hồi
$total_feedbacks_query = $mysqli->query("SELECT COUNT(*) as total FROM feedbacks WHERE monument_id IS NULL AND status = 'approved'");
$total_feedbacks = $total_feedbacks_query->fetch_assoc()['total'];
$total_pages = ceil($total_feedbacks / $items_per_page);

// Lấy 6 phản hồi cho trang hiện tại
$stmt = $mysqli->prepare("SELECT name, message, rating, created_at FROM feedbacks WHERE monument_id IS NULL AND status = 'approved' ORDER BY created_at DESC LIMIT ? OFFSET ?");
if ($stmt) {
    $stmt->bind_param('ii', $items_per_page, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    $feedbacks = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    if (empty($feedbacks)) {
        echo '<p class="text-center md:col-span-3 text-gray-600">' . ($current_lang === 'en' ? 'No general feedback yet. Be the first to share your thoughts!' : 'Chưa có phản hồi chung nào. Hãy là người đầu tiên chia sẻ cảm nghĩ của bạn!') . '</p>';
    } else {
        foreach ($feedbacks as $feedback):
        ?>
            <div class="feedback-card" data-aos="fade-up" data-aos-delay="100">
                <p class="font-semibold text-gray-800 text-sm"><?php echo htmlspecialchars($feedback['name']); ?></p>
                <div class="flex items-center my-1">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="fas fa-star <?php echo $i <= $feedback['rating'] ? 'text-yellow-400' : 'text-gray-300'; ?> text-xs"></i>
                    <?php endfor; ?>
                </div>
                <p class="text-gray-600 text-sm line-clamp-3"><?php echo nl2br(htmlspecialchars($feedback['message'])); ?></p>
                <p class="text-xs text-gray-400 mt-1"><?php echo date($current_lang === 'en' ? 'M d, Y' : 'd/m/Y', strtotime($feedback['created_at'])); ?></p>
            </div>
        <?php
        endforeach;
    }

// Thêm phân trang
if ($total_pages > 1): ?>
    <div class="pagination-container"> <nav aria-label="Feedback pagination">
            <ul class="pagination"> <li>
                    <a href="#" class="feedback-page-link <?php echo $current_page == 1 ? 'disabled' : ''; ?>" data-page="<?php echo max(1, $current_page - 1); ?>" aria-label="<?php echo $current_lang === 'en' ? 'Previous page' : 'Trang trước'; ?>">
                        <span class="sr-only"><?php echo $current_lang === 'en' ? 'Previous' : 'Trước'; ?></span>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    </a>
                </li>
                <?php
                $start_page = max(1, $current_page - 2);
                $end_page = min($total_pages, $start_page + 4);
                if ($end_page - $start_page < 4 && $start_page > 1) {
                    $start_page = max(1, $end_page - 4);
                }
                for ($i = $start_page; $i <= $end_page; $i++):
                ?>
                     <li class="<?php echo $i == $current_page ? 'active' : ''; ?>">
        <a href="#" class="feedback-page-link" data-page="<?php echo $i; ?>"><?php echo $i; ?></a>
    </li>
                <?php endfor; ?>
                <li>
                    <a href="#" class="feedback-page-link <?php echo $current_page == $total_pages ? 'disabled' : ''; ?>" data-page="<?php echo min($total_pages, $current_page + 1); ?>" aria-label="<?php echo $current_lang === 'en' ? 'Next page' : 'Trang sau'; ?>">
                        <span class="sr-only"><?php echo $current_lang === 'en' ? 'Next' : 'Tiếp'; ?></span>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10l-3.293-3.293a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                    </a>
                </li>
            </ul>
        </nav>
    </div> <?php endif;
} else {
    echo '<p class="text-center md:col-span-3 text-red-500">' . ($current_lang === 'en' ? 'Could not load feedback at this time.' : 'Không thể tải phản hồi lúc này.') . '</p>';
    error_log("Failed to prepare statement for general feedbacks: " . $mysqli->error);
}
$mysqli->close();


?>