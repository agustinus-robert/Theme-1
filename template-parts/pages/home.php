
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

$recommendations = array_slice(array_reverse($trainings), 0, 3);

$modules = [
    [
        'title' => 'Dasar Keselamatan dan Kesehatan Kerja',
        'description' => 'Pengenalan prinsip keselamatan kerja.',
        'items' => [],
    ],
    [
        'title' => 'Kompetensi Dasar',
        'description' => '',
        'items' => [
            'Identifikasi potensi bahaya.',
            'Prosedur keselamatan kerja.',
            'Penggunaan alat pelindung diri.',
            'Penggunaan peralatan kerja.',
            'Pencegahan kecelakaan kerja.',
            'Penanganan kondisi darurat.',
        ],
    ],
    [
        'title' => 'Keselamatan Kerja pada Ketinggian',
        'description' => 'Pemahaman mengenai prosedur kerja pada ketinggian.',
        'items' => [],
    ],
];

$requirements = [
    'Identifikasi potensi bahaya.',
    'Prosedur keselamatan kerja.',
    'Penggunaan alat pelindung diri.',
    'Penggunaan peralatan kerja.',
];

$facilities = [
    'Modul pelatihan.',
    'Instruktur berpengalaman.',
    'Sertifikat pelatihan.',
    'Fasilitas praktik.',
];

$training_methods = [
    'Penyampaian materi teori.',
    'Praktik langsung.',
    'Diskusi dan tanya jawab.',
    'Evaluasi kompetensi.',
];

$information_lists = [
    'Persyaratan Peserta' => $requirements,
    'Fasilitas' => $facilities,
    'Training Method' => $training_methods,
];
?>

<div class="container-fluid px-3 px-md-4 px-xl-5 py-lg-5">

    <section class="bg-body-tertiary py-5">
        <div class="row align-items-center g-5">

            <div class="col-lg-8">

                <h1 class="display-4 fw-bold text-primary-emphasis mb-4">
                    Pembinaan dan Sertifikasi Tenaga Kerja
                    Bangunan Tinggi (TKBT) Tingkat 2 by
                    KEMNAKER RI
                </h1>

                <p class="lead bg-primary-subtle text-primary-emphasis border-start border-primary border-4 p-3 rounded-3 mb-4">
                    <i class="fa-regular fa-circle-check"></i>
                    Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)
                </p>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="#pendaftaran" class="btn btn-primary btn-lg rounded-pill px-4">
                        Daftar Pelatihan Sekarang
                    </a>
                </div>

            </div>

            <div class="col-lg-4">
                <div class="bg-white rounded-4 shadow p-3 text-center">

                    <?php
                    $banner_id = get_theme_mod('company_banner_image');

                    if ($banner_id) {
                        echo wp_get_attachment_image($banner_id, 'full', false, [
                            'alt' => 'Banner Homepage',
                            'class' => 'img-fluid rounded-3',
                        ]);
                    } else {
                    ?>
                        <img
                            src="<?php echo esc_url($theme_uri . '/assets/images/home-right.jpg'); ?>"
                            alt="Banner Homepage"
                            class="img-fluid rounded-3"
                        >
                    <?php } ?>

                </div>
            </div>

        </div>
    </section>
</div>

<section class="banner-gray-custom">
        <div class="row text-center mt-5 g-3">
        <?php
        $statistics = [
            [
                'icon' => 'fa-calendar',
                'title' => '2 - 4 September 2026',
            ],
            [
                'icon' => 'fa-book',
                'title' => 'Tatap Muka (offline)',
            ],
            [
                'icon' => 'fa-location-dot',
                'title' => 'Yogyakarta',
            ],
        ];
        ?>

        <?php foreach ($statistics as $statistic) : ?>
            <div class="col-2">
                <div class="p-3 h-100">
                    <i class="fa-solid <?php echo esc_attr($statistic['icon']); ?> fa-2x text-gray-custom mb-3"></i>
                    <div class="fw-semibold small">
                        <?php echo esc_html($statistic['title']); ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

    </div>
</section>

<div class="container-fluid px-3 px-md-4 px-xl-5 py-lg-5">
    <section class="bg-white py-5" id="informasi">
        <div class="container-fluid px-3 px-md-4 px-xl-5 py-lg-4">

            <div class="row g-5">

                <div class="col-lg-8">

                    <ul class="nav nav-tabs custom-tabs mb-4" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button
                                class="nav-link active fw-semibold px-4 py-3"
                                id="pelatihan-tab"
                                data-bs-toggle="tab"
                                data-bs-target="#pelatihan"
                                type="button"
                                role="tab"
                                aria-controls="pelatihan"
                                aria-selected="true"
                            >
                                Overview
                            </button>
                        </li>

                        <li class="nav-item" role="presentation">
                            <button
                                class="nav-link fw-semibold px-4 py-3"
                                id="profile-tab"
                                data-bs-toggle="tab"
                                data-bs-target="#profile"
                                type="button"
                                role="tab"
                                aria-controls="profile"
                                aria-selected="false"
                            >
                                Kurikulum
                            </button>
                        </li>

                        <li class="nav-item" role="presentation">
                            <button
                                class="nav-link fw-semibold px-4 py-3"
                                id="contact-tab"
                                data-bs-toggle="tab"
                                data-bs-target="#contact"
                                type="button"
                                role="tab"
                                aria-controls="contact"
                                aria-selected="false"
                            >
                                Persyaratan
                            </button>
                        </li>

                        <li class="nav-item" role="presentation">
                            <button
                                class="nav-link fw-semibold px-4 py-3"
                                id="contact-tab"
                                data-bs-toggle="tab"
                                data-bs-target="#contact"
                                type="button"
                                role="tab"
                                aria-controls="contact"
                                aria-selected="false"
                            >
                                Fasilitas
                            </button>
                        </li>

                        <li class="nav-item" role="presentation">
                            <button
                                class="nav-link fw-semibold px-4 py-3"
                                id="contact-tab"
                                data-bs-toggle="tab"
                                data-bs-target="#contact"
                                type="button"
                                role="tab"
                                aria-controls="contact"
                                aria-selected="false"
                            >
                                Training Method
                            </button>
                        </li>

                         <li class="nav-item" role="presentation">
                            <button
                                class="nav-link fw-semibold px-4 py-3"
                                id="contact-tab"
                                data-bs-toggle="tab"
                                data-bs-target="#contact"
                                type="button"
                                role="tab"
                                aria-controls="contact"
                                aria-selected="false"
                            >
                                Jadwal
                            </button>
                        </li>

                        
                    </ul>

                    <div class="tab-content p-3 p-md-4" id="myTabContent">

                        <div
                            class="tab-pane fade show active"
                            id="pelatihan"
                            role="tabpanel"
                            aria-labelledby="pelatihan-tab"
                            tabindex="0"
                        >

                            <div class="mb-5">

                                <h4 class="text-primary-emphasis mb-3">
                                    Tentang Pelatihan
                                </h4>

                                <p class="text-secondary lh-lg">
                                    Program Pembinaan dan Sertifikasi Tenaga Kerja
                                    Bangunan Tinggi (TKBT) Tingkat 2 merupakan
                                    program pelatihan yang bertujuan meningkatkan
                                    pengetahuan, keterampilan, serta kesadaran
                                    tenaga kerja dalam melaksanakan pekerjaan
                                    pada ketinggian.
                                </p>

                                <p class="text-secondary lh-lg">
                                    Melalui program ini, peserta akan mendapatkan
                                    pemahaman mengenai prosedur keselamatan kerja,
                                    identifikasi bahaya, penggunaan alat pelindung
                                    diri, serta tindakan penanganan keadaan darurat.
                                </p>

                            </div>

                            <div class="mb-4">

                                <h4 class="text-primary-emphasis mb-3">
                                    Modul yang Dipelajari
                                </h4>

                                <div class="accordion" id="accordionExample">

                                    <?php foreach ($modules as $index => $module) : ?>

                                        <div class="accordion-item border rounded-3 mb-3 overflow-hidden">

                                            <h2 class="accordion-header" id="heading<?php echo $index; ?>">
                                                <button
                                                    class="accordion-button fw-semibold <?php echo $index !== 0 ? 'collapsed' : ''; ?>"
                                                    type="button"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#collapse<?php echo $index; ?>"
                                                    aria-expanded="<?php echo $index === 0 ? 'true' : 'false'; ?>"
                                                    aria-controls="collapse<?php echo $index; ?>"
                                                >
                                                    <?php echo esc_html($module['title']); ?>
                                                </button>
                                            </h2>

                                            <div
                                                id="collapse<?php echo $index; ?>"
                                                class="accordion-collapse collapse <?php echo $index === 0 ? 'show' : ''; ?>"
                                                aria-labelledby="heading<?php echo $index; ?>"
                                                data-bs-parent="#accordionExample"
                                            >

                                                <div class="accordion-body text-secondary lh-lg">

                                                    <?php if ($module['description']) : ?>
                                                        <p>
                                                            <i class="fa-solid fa-shield-halved text-primary me-3"></i>
                                                            <?php echo esc_html($module['description']); ?>
                                                        </p>
                                                    <?php endif; ?>

                                                    <?php if ($module['items']) : ?>
                                                        <ul class="list-group list-group-flush">

                                                            <?php foreach ($module['items'] as $item) : ?>
                                                                <li class="list-group-item">
                                                                    <i class="fa-solid fa-shield-halved text-primary me-3"></i>
                                                                    <?php echo esc_html($item); ?>
                                                                </li>
                                                            <?php endforeach; ?>

                                                        </ul>
                                                    <?php endif; ?>

                                                </div>

                                            </div>

                                        </div>

                                    <?php endforeach; ?>

                                    <div class="accordion-item border rounded-3 mb-3 overflow-hidden">

                                        <h2 class="accordion-header" id="headingAdditional">
                                            <button
                                                class="accordion-button collapsed fw-semibold"
                                                type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#collapseAdditional"
                                                aria-expanded="false"
                                                aria-controls="collapseAdditional"
                                            >
                                                Informasi Tambahan Pelatihan
                                            </button>
                                        </h2>

                                        <div
                                            id="collapseAdditional"
                                            class="accordion-collapse collapse"
                                            aria-labelledby="headingAdditional"
                                            data-bs-parent="#accordionExample"
                                        >

                                            <div class="accordion-body">

                                                <?php foreach ($information_lists as $title => $items) : ?>

                                                    <div class="mb-5">

                                                        <h4 class="text-primary-emphasis mb-2 ms-3">
                                                            <?php echo esc_html($title); ?>
                                                        </h4>

                                                        <ul class="list-group list-group-flush">

                                                            <?php foreach ($items as $item) : ?>
                                                                <li class="list-group-item">
                                                                    <i class="fa-solid fa-shield-halved text-primary me-3"></i>
                                                                    <?php echo esc_html($item); ?>
                                                                </li>
                                                            <?php endforeach; ?>

                                                        </ul>

                                                    </div>

                                                <?php endforeach; ?>

                                                <div class="mb-5">

                                                    <h4 class="text-primary-emphasis mb-2 ms-3">
                                                        Jadwal Pelatihan Tersedia
                                                    </h4>

                                                    <div class="table-responsive">
                                                        <table class="table">
                                                            <thead class="table-dark">
                                                                <tr>
                                                                    <th>Jadwal</th>
                                                                    <th>Metode</th>
                                                                    <th>Status</th>
                                                                </tr>
                                                            </thead>

                                                            <tbody>
                                                                <tr>
                                                                    <td>20 Januari 2027</td>
                                                                    <td>Offline</td>
                                                                    <td>
                                                                        <span class="badge bg-success">Tersedia</span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>25 Januari 2027</td>
                                                                    <td>Online</td>
                                                                    <td>
                                                                        <span class="badge bg-success">Tersedia</span>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div
                            class="tab-pane fade"
                            id="profile"
                            role="tabpanel"
                            aria-labelledby="profile-tab"
                            tabindex="0"
                        >

                            <h4 class="fw-bold text-primary-emphasis mb-3">
                                Tentang Perusahaan
                            </h4>

                            <p class="text-secondary lh-lg">
                                Kami menyediakan layanan pelatihan dan
                                pengembangan kompetensi tenaga kerja untuk
                                mendukung peningkatan kualitas sumber daya
                                manusia di dunia industri.
                            </p>

                            <div class="row g-3 mt-3">

                                <?php
                                $company_profiles = [
                                    [
                                        'icon' => 'fa-bullseye',
                                        'title' => 'Visi',
                                        'description' => 'Menjadi mitra terpercaya dalam pengembangan kompetensi tenaga kerja.',
                                    ],
                                    [
                                        'icon' => 'fa-flag',
                                        'title' => 'Misi',
                                        'description' => 'Mendukung peningkatan keterampilan, pengetahuan, dan keselamatan kerja.',
                                    ],
                                ];
                                ?>

                                <?php foreach ($company_profiles as $profile) : ?>

                                    <div class="col-md-6">
                                        <div class="bg-body-tertiary rounded-3 p-4 h-100">

                                            <i class="fa-solid <?php echo esc_attr($profile['icon']); ?> fa-2x text-primary mb-3"></i>

                                            <h5 class="fw-bold">
                                                <?php echo esc_html($profile['title']); ?>
                                            </h5>

                                            <p class="text-secondary mb-0">
                                                <?php echo esc_html($profile['description']); ?>
                                            </p>

                                        </div>
                                    </div>

                                <?php endforeach; ?>

                            </div>

                        </div>

                        <div
                            class="tab-pane fade"
                            id="contact"
                            role="tabpanel"
                            aria-labelledby="contact-tab"
                            tabindex="0"
                        >

                            <h4 class="fw-bold text-primary-emphasis mb-3">
                                Hubungi Kami
                            </h4>

                            <p class="text-secondary lh-lg">
                                Silakan hubungi tim kami untuk mendapatkan
                                informasi lebih lanjut mengenai program
                                pelatihan, jadwal, dan proses pendaftaran.
                            </p>

                            <div class="list-group list-group-flush mt-4">

                                <?php
                                $contacts = [
                                    [
                                        'icon' => 'fa-envelope',
                                        'title' => 'Email Perusahaan',
                                    ],
                                    [
                                        'icon' => 'fa-phone',
                                        'title' => 'Nomor Telepon',
                                    ],
                                    [
                                        'icon' => 'fa-location-dot',
                                        'title' => 'Alamat Perusahaan',
                                    ],
                                ];
                                ?>

                                <?php foreach ($contacts as $contact) : ?>
                                    <div class="list-group-item py-3">
                                        <i class="fa-solid <?php echo esc_attr($contact['icon']); ?> text-primary me-3"></i>
                                        <?php echo esc_html($contact['title']); ?>
                                    </div>
                                <?php endforeach; ?>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-lg-4" id="pendaftaran">

                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">

                            <form>

                                <?php
                                $form_fields = [
                                    [
                                        'label' => 'Nama Lengkap',
                                        'type' => 'text',
                                        'placeholder' => 'Isikan nama lengkap Anda',
                                    ],
                                    [
                                        'label' => 'Nama Perusahaan',
                                        'type' => 'text',
                                        'placeholder' => 'Isikan nama perusahaan Anda',
                                    ],
                                    [
                                        'label' => 'Email',
                                        'type' => 'email',
                                        'placeholder' => 'Isikan email Anda',
                                    ],
                                    [
                                        'label' => 'No. Telepon',
                                        'type' => 'text',
                                        'placeholder' => 'Isikan nomor telepon Anda',
                                    ],
                                    [
                                        'label' => 'Jumlah Peserta',
                                        'type' => 'number',
                                        'placeholder' => 'Jumlah peserta',
                                    ],
                                ];
                                ?>

                                <?php foreach ($form_fields as $field) : ?>

                                    <div class="mb-3">

                                        <label class="form-label fw-semibold">
                                            <?php echo esc_html($field['label']); ?>
                                        </label>

                                        <input
                                            type="<?php echo esc_attr($field['type']); ?>"
                                            class="form-control"
                                            placeholder="<?php echo esc_attr($field['placeholder']); ?>"
                                        >

                                    </div>

                                <?php endforeach; ?>

                                <div class="mb-4">

                                    <label class="form-label fw-semibold">
                                        Pesan
                                    </label>

                                    <textarea
                                        class="form-control"
                                        rows="4"
                                        placeholder="Tuliskan pesan Anda"
                                    ></textarea>

                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-3 fw-semibold rounded-3">
                                    Kirim Pendaftaran
                                    <i class="fa-solid fa-paper-plane ms-2"></i>
                                </button>

                            </form>

                        </div>
                    </div>

                </div>

            </div>

        </div>
    </section>

   
    
    <section class="text-white py-5">
        <div class="row g-3">
            <div class="col-12">
                <h1 class="display-4 fw-bold text-primary-emphasis mb-4">
                    Pelatihan yang Mungkin Anda Butuhkan
                </h1>
            </div>

            <?php 
            if (!empty($recommendations)) : ?>

                <?php foreach ($recommendations as $item) : ?>

                    <?php
                    $image = !empty($item['image']) ? $item['image'] : 'card.jpg';
                    $image_url = $theme_uri . '/assets/images/' . $image;
                    $slug = $item['slug'] ?? '';
                    ?>

                    <div class="col-md-6 col-lg-4">

                        <a
                            href="<?php echo esc_url(home_url('/pendaftaran/' . $slug . '/')); ?>"
                            class="text-decoration-none text-dark d-block h-100"
                        >

                            <div class="card h-100 border-0 shadow-sm overflow-hidden">

                                <div class="row g-0 h-100">

                                    <div class="col-5 position-relative">

                                        <?php if (!empty($item['promo'])) : ?>
                                            <span class="badge bg-primary position-absolute top-0 start-0 m-2">
                                                Promo
                                            </span>
                                        <?php endif; ?>

                                        <img
                                            src="<?php echo esc_url($image_url); ?>"
                                            alt="<?php echo esc_attr($item['title'] ?? 'Pelatihan'); ?>"
                                            class="w-100 h-100 object-fit-cover"
                                            style="min-height: 150px;"
                                        >

                                    </div>

                                    <div class="col-7">

                                        <div class="card-body">

                                            <h5 class="card-title">
                                                <?php echo esc_html($item['title'] ?? ''); ?>
                                            </h5>

                                            <p class="card-text text-secondary small">
                                                <?php echo esc_html($item['description'] ?? ''); ?>
                                            </p>

                                            <?php if (!empty($item['method'])) : ?>
                                                <span class="badge bg-primary">
                                                    <?php echo esc_html($item['method']); ?>
                                                </span>
                                            <?php endif; ?>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </a>

                    </div>

                <?php endforeach; ?>

            <?php else : ?>

                <div class="col-12">
                    <p class="text-secondary">
                        Belum ada data pelatihan.
                    </p>
                </div>

            <?php endif; ?>
        </div>
    </section>



</div>
