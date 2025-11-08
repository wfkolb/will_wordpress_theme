<aside class="sidebar">
    <!-- Search Widget -->
    <div class="widget widget-search">
        <h3>Search</h3>
        <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
            <input type="search" class="search-field" placeholder="Search..." value="<?php echo get_search_query(); ?>" name="s" />
            <button type="submit">Go</button>
        </form>
    </div>

    <!-- Categories Widget -->
    <div class="widget widget-categories">
        <h3>Categories</h3>
        <ul>
            <?php
            wp_list_categories(array(
                'title_li' => '',
                'show_count' => true,
            ));
            ?>
        </ul>
    </div>

    <!-- Recent Posts Widget -->
    <div class="widget widget-recent-posts">
        <h3>Recent Posts</h3>
        <ul>
            <?php
            $recent_posts = wp_get_recent_posts(array(
                'numberposts' => 5,
                'post_status' => 'publish'
            ));
            foreach ($recent_posts as $post) :
            ?>
                <li>
                    <a href="<?php echo get_permalink($post['ID']); ?>">
                        <?php echo esc_html($post['post_title']); ?>
                    </a>
                </li>
            <?php endforeach; wp_reset_query(); ?>
        </ul>
    </div>
</aside>
