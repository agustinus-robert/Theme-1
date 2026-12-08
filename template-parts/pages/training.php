
<?php
$theme_uri = get_template_directory_uri();
$json_path = get_template_directory() . '/assets/data/dummy-pelatihan.json';

$trainings = [];

if (file_exists($json_path)) {
    $json_data = file_get_contents($json_path);
    $decoded_data = json_decode($json_data, true);

    if (is_array($decoded_data)) {
        $trainings = $decoded_data;
    }
}

$sertifikasi = [];
$non_sertifikasi = [];

foreach ($trainings as $item) {
    if (($item['type'] ?? '') === 'Sertifikasi') {
        $sertifikasi[] = $item;
    } elseif (($item['type'] ?? '') === 'Non Sertifikasi') {
        $non_sertifikasi[] = $item;
    }
}

$filters = [
    'Kategori' => [
        'Semua Kategori' => '',
        'Teknologi' => 'Teknologi',
        'Manajemen' => 'Manajemen',
        'Bisnis' => 'Bisnis',
    ],
    'Jenis Pelatihan' => [
        'Semua Jenis' => '',
        'Sertifikasi' => 'Sertifikasi',
        'Non Sertifikasi' => 'Non Sertifikasi',
    ],
    'Metode' => [
        'Semua Metode' => '',
        'Online' => 'Online',
        'Offline' => 'Offline',
        'Hybrid' => 'Hybrid',
    ],
    'Status' => [
        'Semua Status' => '',
        'Pendaftaran Dibuka' => 'Pendaftaran Dibuka',
        'Segera Dibuka' => 'Segera Dibuka',
        'Selesai' => 'Selesai',
    ],
];

$filter_keys = [
    'Kategori' => 'category',
    'Jenis Pelatihan' => 'type',
    'Metode' => 'method',
    'Status' => 'status',
];

$sections = [
    [
        'id' => 'sertifikasi',
        'title' => 'Sertifikasi',
        'items' => $sertifikasi,
    ],
    [
        'id' => 'non-sertifikasi',
        'title' => 'Non Sertifikasi',
        'items' => $non_sertifikasi,
    ],
];
?>

<div class="w-100">

    <div class="container custom-container card border-0 shadow-sm training-filter-card mb-5">
        <div class="card-body p-3 p-md-4">

            <div class="mb-4">
                <label class="form-label fw-semibold small">
                    Cari Pelatihan
                </label>

                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="fa-solid fa-magnifying-glass text-muted"></i>
                    </span>

                    <input
                        type="text"
                        id="training-search"
                        class="form-control"
                        placeholder="Cari nama atau program pelatihan..."
                    >

                    <button
                        type="button"
                        id="training-search-button"
                        class="btn btn-primary px-3 px-md-4"
                    >
                        Cari
                    </button>
                </div>
            </div>

            <div class="row g-3">

                <?php foreach ($filters as $label => $options) : ?>

                    <div class="col-12 col-sm-6 col-lg-3">

                        <label class="form-label small fw-semibold mb-2">
                            <?php echo esc_html($label); ?>
                        </label>

                        <select
                            class="form-select training-filter"
                            data-filter="<?php echo esc_attr($filter_keys[$label]); ?>"
                        >
                            <?php foreach ($options as $option_label => $option_value) : ?>

                                <option value="<?php echo esc_attr($option_value); ?>">
                                    <?php echo esc_html($option_label); ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>
    </div>

    <div id="training-no-result" class="alert alert-light border text-center py-4 d-none">
        <i class="fa-solid fa-magnifying-glass fa-2x text-muted mb-3"></i>
        <h6 class="fw-bold mb-1">Pelatihan tidak ditemukan</h6>
        <small class="text-muted">
            Coba gunakan kata kunci atau filter lainnya.
        </small>
    </div>

    <?php foreach ($sections as $section) : ?>

        <section
            class="training-section <?php echo $section['id'] === 'non-sertifikasi' ? 'training-banner-non-certification rounded-3 p-3 p-md-4 mb-0' : 'mb-5'; ?>"
            style="<?php echo $section['id'] === 'non-sertifikasi' ? 'padding-bottom: 80px !important;' : ''; ?>"
            data-section="<?php echo esc_attr($section['id']); ?>"
        >

            <div class="container custom-container">

                <div class="mb-4">
                    <h2 class="mb-1 fs-3 fs-md-2 <?php echo $section['id'] === 'non-sertifikasi' ? 'text-black' : ''; ?>">
                        <?php echo esc_html($section['title']); ?>
                    </h2>
                </div>

                <div class="row g-3 g-md-4 training-list">

                    <?php foreach ($section['items'] as $item) : ?>

                        <?php
                        $image = !empty($item['image']) ? $item['image'] : 'card.jpg';
                        $image_url = $theme_uri . '/assets/images/' . $image;

                        $category = $item['category'] ?? '';
                        $type = $item['type'] ?? '';
                        $method = $item['method'] ?? '';
                        $status = $item['status'] ?? '';

                        $training_slug = $item['slug'] ?? '';
                        $training_url = home_url('/registration/' . $training_slug . '/');
                        ?>

                        <div
                            class="col-12 col-lg-6 training-card"
                            data-title="<?php echo esc_attr($item['title'] ?? ''); ?>"
                            data-description="<?php echo esc_attr($item['description'] ?? ''); ?>"
                            data-category="<?php echo esc_attr($category); ?>"
                            data-type="<?php echo esc_attr($type); ?>"
                            data-method="<?php echo esc_attr($method); ?>"
                            data-status="<?php echo esc_attr($status); ?>"
                        >

                            <a
                                href="<?php echo esc_url($training_url); ?>"
                                class="text-decoration-none text-dark d-block h-100 training-card-link"
                            >

                                <article class="card border-0 shadow-sm h-100 overflow-hidden">

                                    <div class="row g-0 h-100">

                                        <div class="col-5 col-sm-4 position-relative">

                                            <img
                                                src="<?php echo esc_url($image_url); ?>"
                                                class="w-100 h-100 object-fit-cover"
                                                alt="<?php echo esc_attr($item['title'] ?? ''); ?>"
                                            >

                                            <?php if (!empty($item['promo'])) : ?>

                                                <span class="badge bg-primary position-absolute top-0 start-0 m-2 rounded-pill">
                                                    Promo
                                                </span>

                                            <?php endif; ?>

                                        </div>

                                        <div class="col-7 col-sm-8">

                                            <div class="card-body p-2 p-md-3">

                                                <h6 class="fw-bold mb-2 fs-6">
                                                    <?php echo esc_html($item['title'] ?? ''); ?>
                                                </h6>

                                                <p class="text-muted small mb-2">
                                                    <?php echo esc_html($item['description'] ?? ''); ?>
                                                </p>

                                            </div>

                                        </div>

                                    </div>

                                </article>

                            </a>

                        </div>

                    <?php endforeach; ?>

                </div>

                <nav class="training-pagination mt-4">
                    <ul class="pagination justify-content-center flex-wrap mb-0"></ul>
                </nav>

            </div>

        </section>

    <?php endforeach; ?>

</div>
