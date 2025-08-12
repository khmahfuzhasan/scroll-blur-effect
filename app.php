function custom_header_scroll_script() {
    ?>
    <script>
        function initHeaderScrollEffect() {
            const header = document.querySelector('.main_header');
            if (!header) return;

            window.addEventListener('scroll', function () {
                if (window.scrollY > 10) {
                    header.classList.add('scrolled');
                    header.classList.remove('not-scrolled');
                } else {
                    header.classList.remove('scrolled');
                    header.classList.add('not-scrolled');
                }
            });
        }

        document.addEventListener('DOMContentLoaded', initHeaderScrollEffect);
    </script>
    <style>
        .main_header.not-scrolled {
            backdrop-filter: blur(0);
			border-bottom: 1px solid transparent;
        }
        .main_header.scrolled {
            backdrop-filter: blur(20px);
			border-bottom: 1px solid #b3b7b638;
        }
		
    </style>
    <?php
}
add_action('wp_footer', 'custom_header_scroll_script');
