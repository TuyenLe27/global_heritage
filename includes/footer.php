<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');
$current_lang = $_SESSION['lang'] ?? 'vi';
?>

<footer class="bg-gradient-to-br from-gray-900 via-blue-900 to-gray-900 text-white py-12 mt-12 shadow-lg">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
            <!-- Cột 1: Giới thiệu -->
            <div class="transform transition-all duration-300 hover:scale-105">
                <h3 class="text-2xl font-extrabold mb-4 border-b-2 border-blue-400 pb-2 text-blue-300 glowing-title">Global Heritage</h3>
                <p class="text-gray-100 mb-4 leading-relaxed">
                    <?php echo $current_lang === 'en' ? 'Discover historical monuments and world wonders, preserving global cultural heritage.' : 'Khám phá các di tích lịch sử và kỳ quan thế giới, cùng bảo tồn di sản văn hóa toàn cầu.'; ?>
                </p>
                <p class="text-gray-200 text-sm">© 2025 Global Heritage. All rights reserved.</p>
                <p class="text-gray-200 text-sm"><?php echo $current_lang === 'en' ? 'Designed by Aptech Computer Education' : 'Thiết kế bởi Aptech Computer Education'; ?></p>
            </div>

            <!-- Cột 2: Liên kết nhanh -->
            <div class="transform transition-all duration-300 hover:scale-105">
                <h3 class="text-2xl font-extrabold mb-4 border-b-2 border-blue-400 pb-2 text-blue-300 glowing-title"><?php echo $current_lang === 'en' ? 'Quick Links' : 'Liên Kết Nhanh'; ?></h3>
                <ul class="space-y-3">
                    <li><a href="/global_heritage/index.php#home" class="footer-nav-link text-gray-100 hover:text-blue-400 transition-all duration-300 ease-in-out hover:underline"><?php echo $current_lang === 'en' ? 'Home' : 'Trang Chủ'; ?></a></li>
                    <li><a href="/global_heritage/index.php#about" class="footer-nav-link text-gray-100 hover:text-blue-400 transition-all duration-300 ease-in-out hover:underline"><?php echo $current_lang === 'en' ? 'About' : 'Giới Thiệu'; ?></a></li>
                    <li><a href="/global_heritage/index.php#monuments" class="footer-nav-link text-gray-100 hover:text-blue-400 transition-all duration-300 ease-in-out hover:underline"><?php echo $current_lang === 'en' ? 'Monuments' : 'Di Tích'; ?></a></li>
                    <li><a href="/global_heritage/index.php#wonders" class="footer-nav-link text-gray-100 hover:text-blue-400 transition-all duration-300 ease-in-out hover:underline"><?php echo $current_lang === 'en' ? 'Wonders' : 'Kỳ Quan'; ?></a></li>
                    <li><a href="/global_heritage/index.php#gallery" class="footer-nav-link text-gray-100 hover:text-blue-400 transition-all duration-300 ease-in-out hover:underline"><?php echo $current_lang === 'en' ? 'Gallery' : 'Thư Viện'; ?></a></li>
                    <li><a href="/global_heritage/index.php#contact" class="footer-nav-link text-gray-100 hover:text-blue-400 transition-all duration-300 ease-in-out hover:underline"><?php echo $current_lang === 'en' ? 'Contact' : 'Liên Hệ'; ?></a></li>
                    <li><a href="/global_heritage/index.php#feedback" class="footer-nav-link text-gray-100 hover:text-blue-400 transition-all duration-300 ease-in-out hover:underline"><?php echo $current_lang === 'en' ? 'Feedback' : 'Phản Hồi'; ?></a></li>
                </ul>
            </div>

            <!-- Cột 3: Thông tin liên hệ -->
            <div class="transform transition-all duration-300 hover:scale-105 contact-column">
                <h3 class="text-2xl font-extrabold mb-4 border-b-2 border-blue-400 pb-2 text-blue-300 glowing-title"><?php echo $current_lang === 'en' ? 'Contact' : 'Liên Hệ'; ?></h3>
                <p class="text-gray-100 mb-3 contact-info">
                    <i class="fas fa-envelope mr-3 text-blue-400"></i>Email: 
                    <a href="mailto:contact@globalheritage.com" class="hover:text-blue-400 transition-all duration-300" aria-label="Email us">contact@globalheritage.com</a>
                </p>
                <p class="text-gray-100 mb-3 contact-info">
                    <i class="fas fa-phone mr-3 text-blue-400"></i><?php echo $current_lang === 'en' ? 'Hotline: ' : 'Hotline: '; ?>
                    <a href="tel:0123456789" class="hover:text-blue-400 transition-all duration-300" aria-label="Call us">0123 456 789</a>
                </p>
                <p class="text-gray-100 mb-3 contact-info">
                    <i class="fas fa-map-marker-alt mr-3 text-blue-400"></i><?php echo $current_lang === 'en' ? 'Address: 19 Le Thanh Nghi, Hai Ba Trung, Hanoi' : 'Địa chỉ: 19 Lê Thanh Nghị, Hai Bà Trưng, Hà Nội'; ?>
                </p>
                <div class="flex space-x-5 mt-5 contact-social">
                    <a href="https://facebook.com" target="_blank" class="text-gray-100 hover:text-blue-400 transform hover:scale-125 transition-all duration-300" aria-label="Visit our Facebook page">
                        <i class="fab fa-facebook-f text-2xl"></i>
                    </a>
                    <a href="https://instagram.com" target="_blank" class="text-gray-100 hover:text-blue-400 transform hover:scale-125 transition-all duration-300" aria-label="Visit our Instagram page">
                        <i class="fab fa-instagram text-2xl"></i>
                    </a>
                    <a href="https://twitter.com" target="_blank" class="text-gray-100 hover:text-blue-400 transform hover:scale-125 transition-all duration-300" aria-label="Visit our Twitter page">
                        <i class="fab fa-twitter text-2xl"></i>
                    </a>
                    <a href="https://youtube.com" target="_blank" class="text-gray-100 hover:text-blue-400 transform hover:scale-125 transition-all duration-300" aria-label="Visit our YouTube page">
                        <i class="fab fa-youtube text-2xl"></i>
                    </a>
                </div>
            </div>

            <!-- Cột 4: Bản đồ với iframe -->
            <div class="transform transition-all duration-300 hover:scale-105">
                <h3 class="text-2xl font-extrabold mb-4 border-b-2 border-blue-400 pb-2 text-blue-300 glowing-title"><?php echo $current_lang === 'en' ? 'Location' : 'Vị Trí'; ?></h3>
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.482318420802!2d105.84960631476292!3d21.00161898599687!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3135ab3f48e67c2b%3A0x2c3e4e7f1b5a8f7d!2s19%20Le%20Thanh%20Nghi%2C%20Hai%20Ba%20Trung%2C%20Hanoi%2C%20Vietnam!5e0!3m2!1s<?php echo $current_lang; ?>!2s!4v1698765432109!5m2!1s<?php echo $current_lang; ?>!2s" 
                    width="100%" 
                    height="200" 
                    style="border:0; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);" 
                    allowfullscreen 
                    loading="lazy"
                    aria-label="Map showing our location at 19 Le Thanh Nghi, Hanoi">
                </iframe>
            </div>
        </div>

        <!-- Ticker hiển thị ngày, giờ, vị trí -->
        <div class="border-t border-gray-700 mt-10 pt-6 text-center">
            <div id="ticker" class="ticker relative w-full overflow-hidden h-8 bg-gray-800 rounded-lg">
                <div id="ticker-content" class="absolute whitespace-nowrap text-gray-100"></div>
            </div>
            <p class="text-gray-300 text-sm tracking-wide mt-4">
                <?php echo $current_lang === 'en' ? 'Explore global heritage | 24/7 support | Share your passion' : 'Khám phá di sản toàn cầu | Hỗ trợ 24/7 | Chia sẻ niềm đam mê'; ?>
            </p>
        </div>
    </div>

    <button id="back-to-top" class="back-to-top fixed bottom-8 right-8 bg-blue-600 text-white p-3 rounded-full shadow-lg hover:bg-blue-700 transition-all duration-300" aria-label="Back to top">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
        </svg>
    </button>

    <style>
        .footer {
            position: relative;
        }
        .glowing-title {
            position: relative;
            transition: text-shadow 0.3s ease;
        }
        .glowing-title:hover {
            text-shadow: 0 0 10px rgba(59, 130, 246, 0.7), 0 0 20px rgba(59, 130, 246, 0.5);
        }
        .ticker {
            padding: 0.5rem 0;
            border: 1px solid rgba(255, 255, 255, 0.2);
            overflow: hidden;
            position: relative;
        }
        #ticker-content {
            display: inline-block;
            background: linear-gradient(to right, #3b82f6, #60a5fa);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            font-weight: 500;
            animation: scroll 20s linear infinite;
        }
        @keyframes scroll {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }
        .footer-nav-link {
            opacity: 0.9;
            transition: opacity 0.3s ease, color 0.3s ease;
        }
        .footer-nav-link:hover {
            color: #3b82f6;
            opacity: 1;
            animation: fadeIn 0.3s ease-in-out;
        }
        .footer-nav-link:not(.hover) {
            animation: fadeOut 0.3s ease-in-out;
        }
        @keyframes fadeIn {
            0% { opacity: 0.5; }
            100% { opacity: 1; }
        }
        @keyframes fadeOut {
            0% { opacity: 1; }
            100% { opacity: 0.9; }
        }
        .back-to-top {
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease, transform 0.3s ease;
        }
        .back-to-top.visible {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }
        .back-to-top:hover {
            transform: translateY(-5px);
        }
        .contact-column {
            display: block !important;
        }
        .contact-info {
            display: flex;
            align-items: center;
            margin-bottom: 1rem !important;
            line-height: 1.5;
        }
        .contact-social {
            display: flex !important;
        }
        @media (max-width: 768px) {
            .footer {
                padding-top: 3rem;
                padding-bottom: 3rem;
                margin-top: 3rem;
            }
            .ticker {
                height: 6rem;
                padding: 0.4rem 1rem;
                font-size: 0.9rem;
            }
            #ticker-content {
                animation: scroll 15s linear infinite;
            }
            .back-to-top {
                bottom: 4rem;
                right: 1rem;
                padding: 0.75rem;
            }
            .grid > div {
                margin-bottom: 2rem;
            }
            .contact-info {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</footer>

<!-- JavaScript cho footer -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tickerContent = document.getElementById('ticker-content');

        function updateTicker() {
            const now = new Date();
            const options = {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true,
                timeZone: 'Asia/Ho_Chi_Minh',
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            };
            const formatter = new Intl.DateTimeFormat('<?php echo $current_lang === 'en' ? 'en-US' : 'vi-VN'; ?>', options);
            const parts = formatter.formatToParts(now);
            const time = `${parts.find(p => p.type === 'hour').value}:${parts.find(p => p.type === 'minute').value}:${parts.find(p => p.type === 'second').value} ${parts.find(p => p.type === 'dayPeriod')?.value || ''}`;
            const date = `${parts.find(p => p.type === 'weekday').value}, ${parts.find(p => p.type === 'month').value} ${parts.find(p => p.type === 'day').value}, ${parts.find(p => p.type === 'year').value}`;
            let location = '<?php echo $current_lang === 'en' ? 'Location: Unknown' : 'Vị trí: Không xác định'; ?>';

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    pos => {
                        location = `<?php echo $current_lang === 'en' ? 'Location: ' : 'Vị trí: '; ?>Lat ${pos.coords.latitude.toFixed(2)}, Lon ${pos.coords.longitude.toFixed(2)}`;
                        tickerContent.textContent = `${time} +07 on ${date} | ${location}`;
                    },
                    err => {
                        tickerContent.textContent = `${time} +07 on ${date} | <?php echo $current_lang === 'en' ? 'Location: Unable to retrieve' : 'Vị trí: Không thể lấy'; ?>`;
                    },
                    { timeout: 5000 }
                );
            } else {
                tickerContent.textContent = `${time} +07${date}`;
            }
        }

        updateTicker();
        setInterval(updateTicker, 1000);

        const navLinks = document.querySelectorAll('.footer-nav-link');
        const currentHash = window.location.hash || '#home';

        navLinks.forEach(link => {
            if (link.getAttribute('href').includes(currentHash)) {
                link.classList.add('active');
            }
            link.addEventListener('click', function () {
                navLinks.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
            // Thêm hiệu ứng fade
            link.addEventListener('mouseenter', function() {
                this.classList.add('hover');
            });
            link.addEventListener('mouseleave', function() {
                this.classList.remove('hover');
            });
        });

        window.addEventListener('scroll', function () {
            const sections = ['home', 'about', 'monuments', 'wonders', 'gallery', 'contact', 'feedback'];
            let currentSection = '';

            sections.forEach(section => {
                const element = document.getElementById(section);
                if (element) {
                    const rect = element.getBoundingClientRect();
                    if (rect.top <= 100 && rect.bottom >= 100) {
                        currentSection = `#${section}`;
                    }
                }
            });

            if (currentSection) {
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href').includes(currentSection)) {
                        link.classList.add('active');
                    }
                });
            }
        });

        const backToTop = document.getElementById('back-to-top');
        window.addEventListener('scroll', function () {
            if (window.scrollY > 300) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        });

        backToTop.addEventListener('click', function () {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    });
</script>