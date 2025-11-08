<?php get_header(); ?>

<div class="content-wrapper container">
    <?php get_sidebar(); ?>

    <main>
        <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <h1><?php the_title(); ?></h1>
                <div class="post-meta">
                    Posted on <?php echo get_the_date(); ?> by <?php the_author(); ?>
                </div>

                <?php if (has_post_thumbnail()) : ?>
                    <div class="post-thumbnail">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

                <div class="post-content">
                    <?php the_content(); ?>
                </div>

                <div class="post-navigation">
                    <?php
                    previous_post_link('%link', '&larr; Previous Post');
                    next_post_link('%link', 'Next Post &rarr;');
                    ?>
                </div>
            </article>
        <?php endwhile; ?>
    </main>
</div>

<?php get_footer(); ?>
