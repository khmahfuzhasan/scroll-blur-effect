# WordPress Header Scroll Effect

This snippet adds a smooth scroll effect to a WordPress site’s header.
When the user scrolls more than **10px**, a `scrolled` class is applied to `.main_header`, enabling styles like a blurred background and visible border. When scrolled back to the top, it reverts to a `not-scrolled` class.

## Features
- **No jQuery** — pure vanilla JavaScript.
- Automatically applies classes based on scroll position.
- Uses CSS for styling (easily customizable).
- Works via `wp_footer` hook — no theme file editing required.

## Code Example

```php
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
```

## Installation
1. Open your WordPress theme’s `functions.php` file (or a custom plugin).
2. Paste the code above into the file.
3. Save changes.
4. Make sure your site’s header has the class `.main_header`.

## Customization
You can adjust:
- **Scroll threshold** → Change `window.scrollY > 10` to any value.
- **CSS styles** → Modify the `.scrolled` and `.not-scrolled` rules inside the `<style>` tag.
- **Selector** → Replace `.main_header` with your site’s header selector.

## Browser Support
- Works on all modern browsers.
- `backdrop-filter` may not be supported in older browsers.

## License
This project is open-sourced under the [MIT License](LICENSE).
