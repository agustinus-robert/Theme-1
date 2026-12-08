
<?php get_header(); ?>

<main class="container py-5">

    <h1 class="mb-4"><?php the_archive_title(); ?></h1>

    <?php if (have_posts()) : ?>

        <div class="row g-4">

            <?php while (have_posts()) : the_post(); ?>

                <div class="col-md-6 col-lg-4">
                    <article class="card h-100">

                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="<?php the_permalink(); ?>" class="text-decoration-none">
                                    <?php the_title(); ?>
                                </a>
                            </h5>

                            <?php the_excerpt(); ?>
                        </div>

                    </article>
                </div>

            <?php endwhile; ?>

        </div>

        <?php the_posts_pagination(); ?>

    <?php endif; ?>

</main>

<?php get_footer(); ?>
