
<?php
$theme_uri = get_template_directory_uri();
$json_path = get_template_directory() . '/assets/data/dummy-article.json';

$current_url = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$article_slug = '';

if (preg_match('#^article/([^/]+)$#', $current_url, $matches)) {
    $article_slug = sanitize_title($matches[1]);
}

$articles = [];

if (file_exists($json_path)) {
    $decoded = json_decode(file_get_contents($json_path), true);

    if (is_array($decoded)) {
        $articles = $decoded;
    }
}

$selected_article = null;

foreach ($articles as $article) {
    if (($article['slug'] ?? '') === $article_slug) {
        $selected_article = $article;
        break;
    }
}

$article_image_url = '';

if ($selected_article) {
    $image = preg_replace('#^(?:\.\./)+#', '', ltrim($selected_article['image'], '/'));
    $article_image_url = $theme_uri . '/assets/' . $image;
}
?>

<?php if ($selected_article) : ?>

    <section class="article-hero text-white">
        <div class="container custom-container py-5">
            <div class="py-lg-4">
                <a href="<?php echo esc_url(home_url('/article/')); ?>"
                    class="text-white-50 text-decoration-none small">
                    <i class="fa-solid fa-arrow-left me-2"></i>
                    Kembali ke Artikel
                </a>

                <div class="mt-4">
                    <span class="badge rounded-pill bg-info bg-opacity-25 px-3 py-2">
                        <?php echo esc_html($selected_article['category']); ?>
                    </span>

                    <h1 class="fw-bold mt-3 mb-3" style="max-width: 850px;">
                        <?php echo esc_html($selected_article['title']); ?>
                    </h1>

                    <div class="small text-white-50">
                        <i class="fa-regular fa-calendar me-2"></i>
                        <?php echo esc_html(date_i18n('d F Y', strtotime($selected_article['date']))); ?>

                        <span class="mx-2">|</span>

                        <i class="fa-regular fa-clock me-2"></i>
                        <?php echo esc_html($selected_article['read_time']); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="article-section py-5">
        <div class="container custom-container px-3 px-md-4 px-xl-5 pb-5">
            <div class="row justify-content-center">
                <div class="col-lg-10">

                    <img src="<?php echo esc_url($article_image_url); ?>"
                        alt="<?php echo esc_attr($selected_article['title']); ?>"
                        class="article-detail-image mb-4">

                    <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm">
                        <div class="article-detail-content">
                            <p class="fw-semibold text-dark">
                                <?php echo esc_html($selected_article['excerpt']); ?>
                            </p>

                            <?php foreach ($selected_article['content'] as $paragraph) : ?>
                                <p><?php echo esc_html($paragraph); ?></p>
                            <?php endforeach; ?>
                        </div>

                        <div class="border-top pt-4 mt-4">
                            <span class="text-secondary small">Ditulis oleh</span>
                            <div class="fw-bold text-dark">
                                <?php echo esc_html($selected_article['author']); ?>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

<?php else : ?>

    <section class="article-section py-5">
        <div class="container custom-container text-center py-5 mb-5">
            <i class="fa-regular fa-file-lines text-secondary fs-1 mb-3"></i>
            <h2 class="fw-bold">Artikel Tidak Ditemukan</h2>
            <p class="text-secondary">Artikel yang Anda cari tidak tersedia.</p>

            <a href="<?php echo esc_url(home_url('/article/')); ?>"
                class="btn btn-primary rounded-pill px-4">
                Kembali ke Artikel
            </a>
        </div>
    </section>

<?php endif; ?>
