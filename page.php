<?php get_header(); ?>

<main class="container py-5">

    <?php while (have_posts()) : the_post(); ?>

        <?php
        get_template_part('template-parts/pages/' . get_post_field('post_name', get_the_ID()));
        ?>

    <?php endwhile; ?>

</main>

<?php get_footer(); ?>