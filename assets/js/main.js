$(document).ready(function() {
    // --- BIẾN TOÀN CỤC VÀ CONFIG ---
    const $window = $(window);
    const $document = $(document);
    const $bodyHtml = $('html, body');
    const $header = $('.header');
    let fixedHeaderHeight = 0;

    function calculateHeaderHeight() {
        if ($header.length && ($header.css('position') === 'fixed' || $header.hasClass('sticky'))) {
            fixedHeaderHeight = $header.outerHeight() || 0;
        } else {
            fixedHeaderHeight = 0;
        }
    }
    calculateHeaderHeight();
    $window.on('resize', calculateHeaderHeight);

    const currentLang = $('html').attr('lang') || 'vi';

    // --- HIỆU ỨNG SCROLL CHO HEADER ---
    if ($header.length) {
        $window.on('scroll', function() {
            if ($window.scrollTop() > 50) {
                $header.addClass('scrolled');
            } else {
                $header.removeClass('scrolled');
            }
        });
    }

    // --- QUẢN LÝ ACTIVE LINK VÀ CUỘN MƯỢT ---
    const $allNavLinks = $('#navbarNavPublic a.nav-link[href*="#"], #navbarNavPublic .dropdown-menu-content a.dropdown-item-custom[href*="#"]');
    const $navPillsForActiveState = $('#navbarNavPublic .nav-link, #navbarNavPublic .dropdown-menu-content a.dropdown-item-custom');

    function updateActiveLink(targetIdFragment) {
        $navPillsForActiveState.removeClass('active').attr('aria-current', 'false');
        let $activeLink = $navPillsForActiveState.filter(`[href$="#${targetIdFragment}"]`);
        
        if ($activeLink.length) {
            $activeLink.addClass('active').attr('aria-current', 'page');
            const $parentDropdown = $activeLink.closest('.dropdown-hover-container');
            if ($parentDropdown.length) {
                $parentDropdown.find('.nav-link').first().addClass('active');
            }
        }
    }

    const currentPagePath = window.location.pathname;
    const isIndexPage = currentPagePath.endsWith('index.php') || currentPagePath.endsWith('/global_heritage/') || currentPagePath.endsWith('/global_heritage');

    if (isIndexPage) {
        // Đặt active link ban đầu
        let initialFragment = window.location.hash ? window.location.hash.substring(1) : 'home';
        if (!document.getElementById(initialFragment)) {
            initialFragment = 'home';
        }
        updateActiveLink(initialFragment);

        // Cuộn đến section nếu có hash
        if (window.location.hash && $(window.location.hash).length) {
            setTimeout(function() {
                $bodyHtml.animate({
                    scrollTop: $(window.location.hash).offset().top - fixedHeaderHeight
                }, 0);
            }, 100);
        }

        // Xử lý click nav-link để cuộn mượt
        $allNavLinks.on('click', function(e) {
            const href = $(this).attr('href');
            let targetId = '';

            if (href && (href.startsWith('#') || href.includes('index.php#') || href.includes('/global_heritage/#'))) {
                targetId = href.substring(href.lastIndexOf('#') + 1);
            } else {
                return;
            }

            const $targetElement = $(`#${targetId}`);
            if ($targetElement.length) {
                e.preventDefault();
                const scrollTopPosition = $targetElement.offset().top - fixedHeaderHeight;

                $bodyHtml.stop(true, false).animate({
                    scrollTop: scrollTopPosition
                }, 500, 'swing', function() {
                    if (history.pushState) {
                        history.pushState(null, null, `#${targetId}`);
                    } else {
                        window.location.hash = targetId;
                    }
                });

                updateActiveLink(targetId);

                const $navbarCollapse = $('#navbarNavPublic');
                if ($navbarCollapse.hasClass('show')) {
                    const bsCollapse = bootstrap.Collapse.getInstance($navbarCollapse[0]);
                    if (bsCollapse) {
                        bsCollapse.hide();
                    }
                }
            }
        });

        // Cập nhật active link khi cuộn
        let scrollTimeout;
        $window.on('scroll', function() {
            clearTimeout(scrollTimeout);
            scrollTimeout = setTimeout(function() {
                let currentScrollSectionId = '';
                let minDistanceToTop = Infinity;

                $('section[id]').each(function() {
                    const $section = $(this);
                    const sectionTopInViewport = $section.offset().top - $window.scrollTop() - fixedHeaderHeight;
                    const sectionBottomInViewport = sectionTopInViewport + $section.outerHeight();

                    if (sectionTopInViewport < ($window.height() * 0.4) && sectionBottomInViewport > 50) {
                        if (Math.abs(sectionTopInViewport) < minDistanceToTop) {
                            minDistanceToTop = Math.abs(sectionTopInViewport);
                            currentScrollSectionId = $section.attr('id');
                        }
                    }
                });

                if (!currentScrollSectionId && $window.scrollTop() < 200) {
                    currentScrollSectionId = 'home';
                }

                if (currentScrollSectionId) {
                    updateActiveLink(currentScrollSectionId);
                }
            }, 100);
        });
    }

    // --- KHỞI TẠO AOS ---
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            once: true,
            offset: 50
        });
    }

    // --- HÀM TẢI DANH SÁCH PHẢN HỒI CHUNG ---
    function fetchGeneralFeedbacks(page = 1) {
        const currentScrollPosition = $window.scrollTop();
        $.ajax({
            url: 'get_general_feedbacks.php',
            method: 'GET',
            data: { feedback_page: page },
            success: function(data) {
                $('#general-feedback-list').html(data);
                if (typeof AOS !== 'undefined') {
                    AOS.refresh();
                }
                // Giữ vị trí cuộn hiện tại hoặc cuộn đến #feedback nếu cần
                const $feedbackSection = $('#feedback');
                if ($feedbackSection.length) {
                    const targetScroll = Math.min(currentScrollPosition, $feedbackSection.offset().top - fixedHeaderHeight);
                    $bodyHtml.stop(true, false).animate({
                        scrollTop: targetScroll
                    }, 500);
                }
                // Gắn sự kiện phân trang
                attachPaginationEvents();
            },
            error: function(xhr, status, error) {
                console.error('Lỗi tải phản hồi:', error);
                const errorText = currentLang === 'en' ? 'Could not load feedback at this time.' : 'Không thể tải phản hồi lúc này.';
                $('#general-feedback-list').html(`<p class="text-center md:col-span-3 text-red-500">${errorText}</p>`);
            }
        });
    }

    // --- GẮN SỰ KIỆN CHO NÚT PHÂN TRANG ---
    function attachPaginationEvents() {
        $('.feedback-page-link').off('click').on('click', function(e) {
            e.preventDefault();
            const page = $(this).data('page');
            if (page) {
                fetchGeneralFeedbacks(page);
                // Cập nhật URL mà không tải lại trang
                const url = new URL(window.location);
                url.searchParams.set('feedback_page', page);
                history.pushState({}, '', url);
            }
        });
    }

    // Gọi hàm tải phản hồi khi trang được tải
    if ($('#general-feedback-list').length) {
        const urlParams = new URLSearchParams(window.location.search);
        const initialPage = parseInt(urlParams.get('feedback_page')) || 1;
        fetchGeneralFeedbacks(initialPage);
    }

    // --- XỬ LÝ FORM PHẢN HỒI ---
    const $feedbackForm = $('#feedback-form');
    if ($feedbackForm.length) {
        // Logic đánh giá sao
        $feedbackForm.find('.star-rating .star').on('click', function() {
            const $this = $(this);
            const value = $this.data('value');
            const $stars = $this.parent().find('.star');
            const $ratingInput = $this.parent().next('input[type="hidden"]');
            
            $ratingInput.val(value);
            $stars.removeClass('filled').attr('aria-checked', 'false');
            $stars.slice(0, value).addClass('filled').attr('aria-checked', 'true');
        });

        // Xử lý submit form
        $feedbackForm.on('submit', function(e) {
            e.preventDefault();
            
            // Validate email trước khi gửi
            const email = $('#email').val().trim();
            if (!email.endsWith('@gmail.com')) {
                const errorTitle = currentLang === 'en' ? 'Error!' : 'Lỗi!';
                const errorText = currentLang === 'en' ? 'Please use a Gmail address.' : 'Vui lòng sử dụng địa chỉ Gmail.';
                if (typeof showSweetAlert === 'function') {
                    showSweetAlert(
                        'error',
                        errorTitle,
                        errorText,
                        currentLang === 'en' ? 'OK' : 'Đã hiểu',
                        '#d33'
                    );
                } else {
                    alert(errorText);
                }
                return;
            }

            const formData = new FormData(this);

            fetch('submit_feedback.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const successTitle = currentLang === 'en' ? 'Success!' : 'Thành công!';
                const successText = currentLang === 'en' ? 'Thank you for your feedback!' : 'Cảm ơn bạn đã gửi phản hồi!';
                const errorTitle = currentLang === 'en' ? 'Error!' : 'Lỗi!';
                let errorText = currentLang === 'en' ? 'An error occurred. Please try again.' : 'Đã xảy ra lỗi. Vui lòng thử lại.';

                if (data.success) {
                    if (typeof showSweetAlert === 'function') {
                        showSweetAlert(
                            'success',
                            successTitle,
                            successText,
                            null,
                            null,
                            () => {
                                $feedbackForm[0].reset();
                                $('#feedback-form .star-rating .star').removeClass('filled').slice(0, 1).addClass('filled');
                                $('#rating').val(1);
                                fetchGeneralFeedbacks(1); // Tải lại trang 1 sau khi gửi phản hồi
                            },
                            2000
                        );
                    } else {
                        alert(successText);
                        $feedbackForm[0].reset();
                        $('#feedback-form .star-rating .star').removeClass('filled').slice(0, 1).addClass('filled');
                        $('#rating').val(1);
                        fetchGeneralFeedbacks(1); // Tải lại trang 1 sau khi gửi phản hồi
                    }
                } else {
                    if (data.error === 2) {
                        errorText = currentLang === 'en' ? 'Invalid input. Please check your email (must be @gmail.com), name, message, or rating.' : 'Dữ liệu không hợp lệ. Vui lòng kiểm tra email (phải là @gmail.com), tên, tin nhắn hoặc đánh giá.';
                    } else if (data.error === 3) {
                        errorText = currentLang === 'en' ? 'Database connection error. Please try again later.' : 'Lỗi kết nối cơ sở dữ liệu. Vui lòng thử lại sau.';
                    } else if (data.error === 4) {
                        errorText = currentLang === 'en' ? 'Failed to prepare database query.' : 'Không thể chuẩn bị truy vấn cơ sở dữ liệu.';
                    } else if (data.error === 5) {
                        errorText = currentLang === 'en' ? 'Invalid request method.' : 'Phương thức yêu cầu không hợp lệ.';
                    }

                    if (typeof showSweetAlert === 'function') {
                        showSweetAlert(
                            'error',
                            errorTitle,
                            errorText,
                            currentLang === 'en' ? 'OK' : 'Đã hiểu',
                            '#d33'
                        );
                    } else {
                        alert(errorText);
                    }
                }
            })
            .catch(error => {
                console.error('Lỗi gửi form:', error);
                const errorTitle = currentLang === 'en' ? 'Error!' : 'Lỗi!';
                const errorText = currentLang === 'en' ? 'A network error occurred. Please check your connection.' : 'Lỗi mạng. Vui lòng kiểm tra kết nối.';
                if (typeof showSweetAlert === 'function') {
                    showSweetAlert(
                        'error',
                        errorTitle,
                        errorText,
                        currentLang === 'en' ? 'OK' : 'Đã hiểu',
                        '#d33'
                    );
                } else {
                    alert(errorText);
                }
            });
        });
    }
});