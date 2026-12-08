
<?php get_header(); ?>

<?php
$current_url = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

if ($current_url === 'training') {
    get_template_part('template-parts/pages/training');
} elseif ($current_url === 'about-us') {
    get_template_part('template-parts/pages/about-us');
} elseif ($current_url === 'contact') {
    get_template_part('template-parts/pages/contact');
} elseif ($current_url === 'article') {
    get_template_part('template-parts/pages/article');
} elseif ($current_url === 'activity') {
    get_template_part('template-parts/pages/activity');
} elseif (preg_match('#^article/([^/]+)$#', $current_url)) {
    get_template_part('template-parts/pages/single-article');
} elseif (preg_match('#^registration(?:/.*)?$#', $current_url)) {
    get_template_part('template-parts/pages/register');
} elseif ($current_url === '') {
    get_template_part('template-parts/pages/home');
} else {
?>

    <main class="container py-5">
        <div class="row g-4">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <div class="col-md-6 col-lg-4">
                        <article <?php post_class('card h-100'); ?>>
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('medium', [
                                    'class' => 'card-img-top'
                                ]); ?>
                            <?php endif; ?>

                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="<?php the_permalink(); ?>" class="text-decoration-none">
                                        <?php the_title(); ?>
                                    </a>
                                </h5>

                                <p class="card-text">
                                    <?php the_excerpt(); ?>
                                </p>
                            </div>
                        </article>
                    </div>
                <?php endwhile; ?>

                <div class="col-12">
                    <?php the_posts_pagination(); ?>
                </div>
            <?php else : ?>
                <div class="col-12">
                    <p>Belum ada konten.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

<?php
}
?>

<?php get_footer(); ?>
