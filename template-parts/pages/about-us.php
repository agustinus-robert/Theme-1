
<?php
$theme_uri = get_template_directory_uri();

$slides = [
    [
        'image' => esc_url($theme_uri . '/assets/images/carousel-1.jpg'),
        'alt' => 'Keselamatan kerja di lingkungan konstruksi',
        'badge' => 'TENTANG KAMI',
        'badge_class' => 'bg-primary',
        'title' => 'Membangun Budaya Kerja yang Aman dan Profesional',
        'description' => 'Berkomitmen meningkatkan kompetensi tenaga kerja melalui pelatihan dan penerapan keselamatan kerja.'
    ],
    [
        'image' => esc_url($theme_uri . '/assets/images/carousel-2.jpg'),
        'alt' => 'Pelatihan dan pengembangan kompetensi kerja',
        'badge' => 'PELATIHAN K3',
        'badge_class' => 'bg-success',
        'title' => 'Tingkatkan Kompetensi, Utamakan Keselamatan',
        'description' => 'Membekali tenaga kerja dengan pengetahuan, keterampilan, dan kesadaran terhadap risiko kerja.'
    ],
    [
        'image' => esc_url($theme_uri . '/assets/images/carousel-3.jpg'),
        'alt' => 'Kerja sama dan pengembangan profesional',
        'badge' => 'SERTIFIKASI KOMPETENSI',
        'badge_class' => 'bg-warning text-dark',
        'title' => 'Tenaga Kerja Kompeten untuk Lingkungan Kerja yang Lebih Aman',
        'description' => 'Mendukung peningkatan kualitas sumber daya manusia melalui pelatihan dan sertifikasi profesional.'
    ]
];
?>

<section class="about-page mb-5">

    <div id="aboutBannerCarousel" class="carousel slide carousel-fade mb-5"
         data-bs-ride="carousel" data-bs-interval="5000">

        <div class="carousel-indicators">
            <?php foreach ($slides as $index => $slide) : ?>
                <button
                    type="button"
                    data-bs-target="#aboutBannerCarousel"
                    data-bs-slide-to="<?php echo esc_attr($index); ?>"
                    class="<?php echo $index === 0 ? 'active' : ''; ?>"
                    <?php echo $index === 0 ? 'aria-current="true"' : ''; ?>
                    aria-label="Slide <?php echo esc_attr($index + 1); ?>"
                ></button>
            <?php endforeach; ?>
        </div>

        <div class="carousel-inner">
            <?php foreach ($slides as $index => $slide) : ?>
                <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                    <div class="position-relative">

                        <img
                            src="<?php echo esc_url($slide['image']); ?>"
                            class="d-block w-100"
                            style="height: 450px; object-fit: cover;"
                            alt="<?php echo esc_attr($slide['alt']); ?>"
                        >

                        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
                             style="background: linear-gradient(90deg, rgba(0,0,0,.8), rgba(0,0,0,.2));">

                            <div class="container">
                                <div class="row">
                                    <div class="col-12 col-lg-7 text-white">

                                        <span class="badge <?php echo esc_attr($slide['badge_class']); ?> rounded-pill px-3 py-2 mb-3">
                                            <?php echo esc_html($slide['badge']); ?>
                                        </span>

                                        <?php if ($index === 0) : ?>
                                            <h1 class="display-4 fw-bold mb-3 about-banner-title">
                                                <?php echo esc_html($slide['title']); ?>
                                            </h1>
                                        <?php else : ?>
                                            <h2 class="display-4 fw-bold mb-3 about-banner-title">
                                                <?php echo esc_html($slide['title']); ?>
                                            </h2>
                                        <?php endif; ?>

                                        <p class="fs-5 text-white-50 mb-0 about-banner-description">
                                            <?php echo esc_html($slide['description']); ?>
                                        </p>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <button class="carousel-control-prev" type="button"
                data-bs-target="#aboutBannerCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Sebelumnya</span>
        </button>

        <button class="carousel-control-next" type="button"
                data-bs-target="#aboutBannerCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Selanjutnya</span>
        </button>

    </div>

    <div class="container py-4">

        <div class="row align-items-center g-4 g-lg-5 mb-5">

            <div class="col-12 col-lg-5">
                <span class="text-primary fw-semibold">SIAPA KAMI</span>

                <h2 class="fw-bold mt-2 mb-4">
                    Mengenal Lebih Dekat Komitmen Kami terhadap Keselamatan Kerja
                </h2>

                <p class="text-secondary lh-lg">
                    Kami berfokus pada pengembangan kompetensi sumber daya manusia
                    melalui program pelatihan keselamatan dan kesehatan kerja (K3).
                    Kami percaya bahwa tenaga kerja yang kompeten merupakan salah
                    satu faktor penting dalam menciptakan lingkungan kerja yang aman.
                </p>

                <p class="text-secondary lh-lg mb-0">
                    Melalui pelatihan, pembinaan, dan sertifikasi kompetensi,
                    kami berupaya membantu tenaga kerja memahami potensi bahaya,
                    mengendalikan risiko, serta menerapkan prosedur keselamatan
                    dalam aktivitas pekerjaan sehari-hari.
                </p>
            </div>

            <div class="col-12 col-lg-7">
                <img
                    src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=85"
                    class="w-100 rounded-4 shadow"
                    style="height: 390px; object-fit: cover;"
                    alt="Aktivitas pekerjaan konstruksi"
                >
            </div>

        </div>

        <div class="text-center mt-5 mb-4">
            <span class="text-primary fw-semibold">ARAH DAN TUJUAN</span>

            <h2 class="fw-bold mt-2">
                Visi & Misi Kami
            </h2>

            <p class="text-secondary">
                Mewujudkan tenaga kerja yang kompeten, profesional, dan mengutamakan keselamatan.
            </p>
        </div>

        <div class="row g-3 g-lg-4 mb-5">

            <div class="col-12 col-lg-6">
                <div class="h-100 p-4 p-lg-5 rounded-4 border">

                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="d-flex align-items-center justify-content-center rounded-3 bg-primary text-white flex-shrink-0"
                             style="width: 55px; height: 55px;">
                            <i class="fa-solid fa-eye fa-xl"></i>
                        </div>

                        <h3 class="fw-bold mb-0">
                            Visi
                        </h3>
                    </div>

                    <p class="text-secondary lh-lg mb-0">
                        Menjadi penyedia pelatihan dan pengembangan kompetensi
                        keselamatan dan kesehatan kerja yang terpercaya,
                        profesional, serta berkontribusi dalam menciptakan
                        lingkungan kerja yang aman dan produktif.
                    </p>

                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="h-100 p-4 p-lg-5 rounded-4 border">

                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="d-flex align-items-center justify-content-center rounded-3 bg-primary text-white flex-shrink-0"
                             style="width: 55px; height: 55px;">
                            <i class="fa-solid fa-bullseye fa-xl"></i>
                        </div>

                        <h3 class="fw-bold mb-0">
                            Misi
                        </h3>
                    </div>

                    <ul class="list-unstyled text-secondary lh-lg mb-0">

                        <li class="d-flex gap-2 mb-2">
                            <i class="fa-solid fa-check text-primary mt-2 flex-shrink-0"></i>
                            <span class="text-break">
                                Menyelenggarakan pelatihan keselamatan dan kesehatan kerja yang berkualitas.
                            </span>
                        </li>

                        <li class="d-flex gap-2 mb-2">
                            <i class="fa-solid fa-check text-primary mt-2 flex-shrink-0"></i>
                            <span class="text-break">
                                Meningkatkan pengetahuan dan keterampilan tenaga kerja dalam mengendalikan risiko.
                            </span>
                        </li>

                        <li class="d-flex gap-2 mb-2">
                            <i class="fa-solid fa-check text-primary mt-2 flex-shrink-0"></i>
                            <span class="text-break">
                                Mendukung peningkatan kompetensi melalui pembinaan dan sertifikasi.
                            </span>
                        </li>

                        <li class="d-flex gap-2">
                            <i class="fa-solid fa-check text-primary mt-2 flex-shrink-0"></i>
                            <span class="text-break">
                                Mendorong terciptanya budaya kerja yang aman, sehat, dan produktif.
                            </span>
                        </li>

                    </ul>

                </div>
            </div>

        </div>

        <div class="rounded-4 p-3 p-md-4 p-lg-5 text-center text-white"
             style="background: linear-gradient(120deg, #0d6efd, #084298);">

            <h3 class="fw-bold mb-3">
                Jadikan Keselamatan sebagai Prioritas Utama
            </h3>

            <p class="mb-4 text-white-50">
                Tingkatkan kompetensi dan persiapkan tenaga kerja yang profesional
                melalui program pelatihan keselamatan kerja kami.
            </p>

            <a href="<?php echo esc_url(home_url('/training/')); ?>"
               class="btn btn-light rounded-pill px-4 py-2 fw-semibold">
                Lihat Program Pelatihan
                <i class="fa-solid fa-arrow-right ms-2"></i>
            </a>

        </div>

    </div>
</section>
