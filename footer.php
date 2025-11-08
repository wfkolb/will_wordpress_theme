<footer>
    <div class="container">
        <p>&copy; <?php echo date('Y'); ?> Will Kolb. All rights reserved.</p>
        <?php
        // Check if About page exists
        $about_page = get_page_by_path('About');
        if ($about_page) {
            echo '<p><a href="' . esc_url(get_permalink($about_page->ID)) . '">About</a></p>';
        }
        ?>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
