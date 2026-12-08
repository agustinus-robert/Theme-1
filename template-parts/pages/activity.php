<?php
$theme_uri = get_template_directory_uri();
$json_path = get_template_directory() . '/assets/data/dummy-activity.json';

$activities = [];

if (file_exists($json_path)) {
    $decoded_data = json_decode(file_get_contents($json_path), true);

    if (is_array($decoded_data)) {
        $activities = $decoded_data;
    }
}
?>

<section class="position-relative text-white"
    style="
        background: linear-gradient(rgba(5, 30, 55, 0.8), rgba(5, 30, 55, 0.8)), url('<?php echo esc_url($theme_uri . '/assets/images/training.jpg'); ?>');
        background-size: cover;
        background-position: center;
        min-height: 380px;
    ">
    <div class="container custom-container position-relative py-5" style="z-index: 1;">
        <div class="row align-items-center py-lg-5">
            <div class="col-lg-8 py-3">
                <span class="badge rounded-pill bg-info bg-opacity-25 text-white px-3 py-2 mb-3">
                    DOKUMENTASI PERUSAHAAN
                </span>

                <h1 class="fw-bold display-5 mb-3">
                    Aktivitas dan Kegiatan Kami
                </h1>

                <p class="text-white-50 fs-6 mb-0" style="max-width: 650px; line-height: 1.8;">
                    Lihat berbagai aktivitas Fresh Consultant dalam mendukung
                    peningkatan kompetensi, sertifikasi, serta keselamatan
                    dan kesehatan kerja di lingkungan perusahaan.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container custom-container">

        <div class="row align-items-end mb-4">
            <div class="col-lg-8">
                <span class="text-primary fw-semibold small text-uppercase">
                    Galeri Kegiatan
                </span>

                <h2 class="fw-bold mt-2 mb-2">
                    Dokumentasi Aktivitas
                </h2>

                <p class="text-secondary mb-0" style="line-height: 1.8;">
                    Berbagai kegiatan pelatihan, seminar, sosialisasi,
                    dan aktivitas lainnya yang kami lakukan.
                </p>
            </div>

            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <span class="text-secondary small">
                    <?php echo esc_html(count($activities)); ?> Aktivitas
                </span>
            </div>
        </div>

        <?php if (!empty($activities)) : ?>

            <div class="row g-4">

                <?php foreach ($activities as $activity) : ?>

                    <?php
                    $image_name = !empty($activity['image'])
                        ? basename($activity['image'])
                        : '';
                    $image_url = $theme_uri . '/assets/images/' . $image_name;
                    ?>

                    <div class="col-md-6 col-lg-4">
                        <article class="card border-0 shadow-sm h-100 overflow-hidden">

                            <div class="position-relative">
                                <img
                                    src="<?php echo esc_url($image_url); ?>"
                                    class="card-img-top"
                                    alt="<?php echo esc_attr($activity['title']); ?>"
                                    style="height: 240px; object-fit: cover;"
                                >

                                <?php if (!empty($activity['category'])) : ?>
                                    <span class="badge bg-primary position-absolute top-0 start-0 m-3 px-3 py-2">
                                        <?php echo esc_html($activity['category']); ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="card-body p-4">

                                <div class="d-flex flex-wrap gap-3 text-secondary small mb-3">

                                    <?php if (!empty($activity['date'])) : ?>
                                        <span>
                                            <i class="fa-regular fa-calendar me-1"></i>
                                            <?php echo esc_html(wp_date('d M Y', strtotime($activity['date']))); ?>
                                        </span>
                                    <?php endif; ?>

                                    <?php if (!empty($activity['location'])) : ?>
                                        <span>
                                            <i class="fa-solid fa-location-dot me-1"></i>
                                            <?php echo esc_html($activity['location']); ?>
                                        </span>
                                    <?php endif; ?>

                                </div>

                                <h5 class="fw-bold mb-3">
                                    <?php echo esc_html($activity['title']); ?>
                                </h5>

                                <p class="text-secondary small mb-0" style="line-height: 1.8;">
                                    <?php echo esc_html($activity['description']); ?>
                                </p>

                            </div>

                        </article>
                    </div>

                <?php endforeach; ?>

            </div>

        <?php else : ?>

            <div class="text-center py-5">
                <i class="fa-regular fa-images fs-1 text-secondary mb-3"></i>

                <h5 class="fw-bold">Belum Ada Aktivitas</h5>

                <p class="text-secondary mb-0">
                    Dokumentasi aktivitas perusahaan akan ditampilkan di sini.
                </p>
            </div>

        <?php endif; ?>

    </div>
</section>

<section class="py-5 mb-5">
    <div class="container custom-container">
        <div class="rounded-4 p-4 p-md-5 text-white"
            style="background: linear-gradient(120deg, #0c3157, #087eaa);">

            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h3 class="fw-bold mb-3">
                        Tingkatkan Kompetensi Bersama Kami
                    </h3>

                    <p class="text-white-50 mb-0" style="line-height: 1.8;">
                        Dapatkan informasi mengenai program pelatihan,
                        sertifikasi kompetensi, dan layanan konsultasi K3
                        bersama Fresh Consultant.
                    </p>
                </div>

                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="<?php echo esc_url(home_url('/contact/')); ?>"
                        class="btn btn-light rounded-pill px-4 py-3 fw-semibold">
                        Hubungi Kami
                        <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>