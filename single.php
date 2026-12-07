
<?php get_header(); ?>

<main class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <?php while (have_posts()) : the_post(); ?>

                <?php get_template_part('template-parts/content/content', 'single'); ?>

            <?php endwhile; ?>

        </div>
    </div>

</main>

<?php get_footer(); ?>
