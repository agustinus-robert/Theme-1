
<article <?php post_class(); ?>>

    <h1 class="mb-3"><?php the_title(); ?></h1>

    <div class="text-muted mb-4">
        <?php echo esc_html(get_the_date()); ?>
    </div>

    <?php if (has_post_thumbnail()) : ?>
        <div class="mb-4">
            <?php the_post_thumbnail('large', [
                'class' => 'img-fluid rounded'
            ]); ?>
        </div>
    <?php endif; ?>

    <div class="article-content">
        <?php the_content(); ?>
    </div>

</article>
