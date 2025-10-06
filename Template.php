<?php get_header(); ?>
<header>
    <h1><a href="<?php echo esc_url( home_url('/') ); ?>" style="color:white;text-decoration:none;">
        <?php bloginfo('name'); ?>
    </a></h1>
    <p><?php bloginfo('description'); ?></p>
</header>

<div class="container">
    <main class="grid">
        <?php if ( have_posts() ) :
            while ( have_posts() ) : the_post(); ?>
            <article class="post-card">
                <?php if ( has_post_thumbnail() ) the_post_thumbnail('medium'); ?>
                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <p><?php echo wp_trim_words( get_the_excerpt(), 25 ); ?></p>
            </article>
        <?php endwhile;
        else : ?>
            <p>No posts found.</p>
        <?php endif; ?>
    </main>

    <aside class="sidebar">
        <h2>Recent Posts</h2>
        <ul>
            <?php
            $recent = wp_get_recent_posts(['numberposts'=>5]);
            foreach( $recent as $post ) :
                echo '<li><a href="' . get_permalink($post["ID"]) . '">' .
                     esc_html($post["post_title"]) . '</a></li>';
            endforeach;
            ?>
        </ul>
        <?php dynamic_sidebar( 'mgb-sidebar' ); ?>
    </aside>
</div>

<footer>
    &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>
</footer>
<?php get_footer(); ?>
