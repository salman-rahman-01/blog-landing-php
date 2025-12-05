<?php get_header(); ?>
<main class="container">
    <section class="hero">
        <h1>Welcome to My Blog</h1>
        <p>Minimal landing hero. Use this section to show featured content.</p>
    </section>

    <section class="latest-posts">
        <h2>Latest Posts</h2>
        <?php
        $recent = new WP_Query(['posts_per_page' => 3]);
        if($recent->have_posts()) : while($recent->have_posts()) : $recent->the_post();
            get_template_part('template-parts/content');
        endwhile; wp_reset_postdata(); endif;
        ?>
    </section>
</main>
<?php get_footer(); ?>
