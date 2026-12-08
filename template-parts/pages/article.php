
<?php
$theme_uri = get_template_directory_uri();
$json_path = get_template_directory() . '/assets/data/dummy-article.json';

$article_image_url = function ($image) use ($theme_uri) {
    $image = preg_replace('#^(?:\.\./)+#', '', ltrim($image, '/'));

    return $theme_uri . '/assets/' . $image;
};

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

$featured_article = $articles[0] ?? null;
$other_articles = array_slice($articles, 1);
?>

<?php if ($selected_article) : ?>

    <section class="article-hero text-white">
        <div class="container custom-container py-5">
            <div class="py-lg-4">
                <a href="<?php echo esc_url(home_url('/article/')); ?>"
                    class="text-white-50 text-decoration-none small">
                    <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Artikel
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
        <div class="container custom-container px-3 px-md-4 px-xl-5">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <img src="<?php echo esc_url($article_image_url($selected_article['image'])); ?>"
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

<?php elseif ($article_slug) : ?>

    <section class="article-section py-5">
        <div class="container custom-container text-center py-5">
            <i class="fa-regular fa-file-lines text-secondary fs-1 mb-3"></i>
            <h2 class="fw-bold">Artikel Tidak Ditemukan</h2>
            <p class="text-secondary">Artikel yang Anda cari tidak tersedia.</p>
            <a href="<?php echo esc_url(home_url('/article/')); ?>"
                class="btn btn-primary rounded-pill px-4">
                Kembali ke Artikel
            </a>
        </div>
    </section>

<?php else : ?>

    <section class="article-hero text-white">
        <div class="container custom-container py-5">
            <div class="py-lg-4">
                <span class="badge rounded-pill bg-info bg-opacity-25 text-white px-3 py-2 mb-3">
                    INSIGHT & INFORMASI
                </span>

                <h1 class="display-5 fw-bold mb-3">
                    Artikel dan Informasi
                    <br>
                    Fresh Consultant
                </h1>

                <p class="text-white-50 mb-0" style="max-width: 620px; line-height: 1.8;">
                    Temukan informasi, wawasan, dan perkembangan terbaru seputar
                    keselamatan kerja, pelatihan, serta sertifikasi kompetensi.
                </p>
            </div>
        </div>
    </section>

    <section class="article-section py-5">
        <div class="container custom-container px-3 px-md-4 px-xl-5">

            <?php if ($featured_article) : ?>
                <div class="mb-5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h4 class="fw-bold mb-0">Artikel Pilihan</h4>
                        <span class="text-secondary small">Featured Article</span>
                    </div>

                    <div class="article-featured">
                        <img src="<?php echo esc_url($article_image_url($featured_article['image'])); ?>"
                            alt="<?php echo esc_attr($featured_article['title']); ?>">

                        <div class="article-featured-content text-white p-4 p-md-5">
                            <span class="badge rounded-pill bg-info px-3 py-2 mb-3">
                                <?php echo esc_html($featured_article['category']); ?>
                            </span>

                            <div class="small text-white-50 mb-3">
                                <i class="fa-regular fa-calendar me-2"></i>
                                <?php echo esc_html(date_i18n('d F Y', strtotime($featured_article['date']))); ?>
                            </div>

                            <h2 class="fw-bold mb-3">
                                <?php echo esc_html($featured_article['title']); ?>
                            </h2>

                            <p class="text-white-50 mb-4" style="line-height: 1.8;">
                                <?php echo esc_html($featured_article['excerpt']); ?>
                            </p>

                            <a href="<?php echo esc_url(home_url('/article/' . $featured_article['slug'] . '/')); ?>"
                                class="btn btn-light rounded-pill px-4 fw-semibold">
                                Baca Selengkapnya
                                <i class="fa-solid fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <span class="text-primary small fw-semibold text-uppercase">Jelajahi Wawasan</span>
                    <h2 class="fw-bold mb-0 mt-2">Artikel Terbaru</h2>
                </div>

                <span class="text-secondary small">
                    <?php echo count($other_articles); ?> Artikel
                </span>
            </div>

            <div class="article-search bg-white rounded-4 shadow-sm p-3 p-md-4 mb-4">
                <div class="row g-3">
                    <div class="col-lg-7">
                        <input type="text" id="article-search"
                            class="form-control"
                            placeholder="Cari artikel yang Anda butuhkan...">
                    </div>

                    <div class="col-lg-3">
                        <select id="article-category" class="form-select">
                            <option value="">Semua Kategori</option>
                            <?php
                            $categories = array_unique(array_column($articles, 'category'));
                            foreach ($categories as $category) :
                            ?>
                                <option value="<?php echo esc_attr($category); ?>">
                                    <?php echo esc_html($category); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-lg-2">
                        <button type="button" id="article-search-button"
                            class="btn btn-primary w-100 rounded-3 h-100">
                            <i class="fa-solid fa-magnifying-glass me-2"></i>
                            Cari
                        </button>
                    </div>
                </div>
            </div>

            <div class="row g-4" id="article-list">
                <?php foreach ($other_articles as $article) : ?>
                    <div class="col-md-6 col-lg-4 article-item"
                        data-title="<?php echo esc_attr(strtolower($article['title'])); ?>"
                        data-category="<?php echo esc_attr($article['category']); ?>">

                        <div class="article-card">
                            <div class="article-card-image">
                                <img src="<?php echo esc_url($article_image_url($article['image'])); ?>"
                                    alt="<?php echo esc_attr($article['title']); ?>"
                                    loading="lazy">
                            </div>

                            <div class="p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="article-category">
                                        <?php echo esc_html($article['category']); ?>
                                    </span>

                                    <span class="article-meta">
                                        <i class="fa-regular fa-clock me-1"></i>
                                        <?php echo esc_html($article['read_time']); ?>
                                    </span>
                                </div>

                                <div class="article-meta mb-2">
                                    <i class="fa-regular fa-calendar me-1"></i>
                                    <?php echo esc_html(date_i18n('d F Y', strtotime($article['date']))); ?>
                                </div>

                                <h5 class="mb-3">
                                    <a href="<?php echo esc_url(home_url('/article/' . $article['slug'] . '/')); ?>"
                                        class="article-card-title">
                                        <?php echo esc_html($article['title']); ?>
                                    </a>
                                </h5>

                                <p class="text-secondary small mb-4" style="line-height: 1.8;">
                                    <?php echo esc_html($article['excerpt']); ?>
                                </p>

                                <a href="<?php echo esc_url(home_url('/article/' . $article['slug'] . '/')); ?>"
                                    class="text-primary fw-semibold small text-decoration-none">
                                    Baca Selengkapnya
                                    <i class="fa-solid fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div id="article-empty" class="text-center py-5 d-none">
                <i class="fa-solid fa-magnifying-glass fs-1 text-secondary mb-3"></i>
                <h5 class="fw-bold">Artikel Tidak Ditemukan</h5>
                <p class="text-secondary mb-0">Coba gunakan kata kunci atau kategori lainnya.</p>
            </div>

        </div>
    </section>

<?php endif; ?>
