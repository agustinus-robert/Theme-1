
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
        'title' => 'Kelompok Dasar',
        'description' => 'Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2JP).',
        'items' => [],
    ],
    [
        'title' => 'Kelompok Dasar',
        'description' => '',
        'items' => [
            'Karakteristik Lantai Kerja Tetap dari Lantai Kerja Sementara (1JP).',
            'Alat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (1JP)',
            'Prinsip Penerapan Faktor Jatuh (IJP)',
            'Teori dan Praktek Bergerak Horizontal atau Vertikal Menggunakan Stuktur Bangunan (4JP)',
            'Teori dan Praktek Teknik Bekerja Aman pada Struktur Bangunan dan Bekerja dengan Posisi Miring dan Stuktur Miring (1JP)',
            'Teori dan Praktek Teknik Menaikkan dan Menurunkan Barang dengan Sistem Katrol (1JP)',
        ],
    ],
    [
        'title' => 'Kelompok Penunjang',
        'description' => 'Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (2JP)',
        'items' => [],
    ],
];

$requirements = [
    'Berpendidikan sekurang-kurangnya berpendidikan SD',
    'Berbadan sehat',
    'Berkelakuan Baik',
    'Bekerja penuh di instansi yang berskangkutan',
];

$facilities = [
    'Training Kit',
    'Handout',
    'Sertifikat',
    '1x Makan Siang & 2x Coffee Break',
    'Souvenir',
];

$training_methods = [
    'Pre Test',
    'Presentation',
    'Discussion',
    'Case Study',
    'Post Test',
    'Evaluation',
];

$information_lists = [
    'Persyaratan Peserta' => $requirements,
    'Fasilitas' => $facilities,
    'Training Method' => $training_methods,
];
?>

<div class="container custom-container">
    <section id="banner" class="bg-body-tertiary py-4 py-md-5 px-3 px-md-4 rounded-3">
        <div class="row align-items-center g-4 g-lg-5">

            <div class="col-12 col-lg-8">

                <h1 class="fw-bold text-primary-emphasis mb-3 mb-md-4"
                    style="font-size: clamp(1.6rem, 4vw, 3.5rem); line-height: 1.2;">
                    Pembinaan dan Sertifikasi Tenaga Kerja
                    Bangunan Tinggi (TKBT) Tingkat 2 by
                    KEMNAKER RI
                </h1>

                <p class="bg-primary-subtle text-primary-emphasis border-start border-primary border-4 p-2 p-md-3 rounded-3 mb-3 mb-md-4"
                    style="font-size: clamp(0.85rem, 1.5vw, 1.1rem);">
                    <i class="fa-regular fa-circle-check me-1"></i>
                    Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)
                </p>

                <div class="d-flex flex-wrap gap-2 gap-md-3 mb-3 mb-md-4">
                    <a href="#pendaftaran"
                        class="btn btn-primary rounded-pill px-3 px-md-4 py-2"
                        style="font-size: clamp(0.85rem, 1.5vw, 1rem);">
                        Daftar Pelatihan Sekarang
                    </a>
                </div>

            </div>

            <div class="col-12 col-lg-4">
                <div class="bg-white text-center rounded-3 overflow-hidden">

                    <?php
                    $banner_id = get_theme_mod('company_banner_image');

                    if ($banner_id) {
                        echo wp_get_attachment_image($banner_id, 'full', false, [
                            'alt' => 'Banner Homepage',
                            'class' => 'img-fluid w-100 rounded-3',
                        ]);
                    } else {
                    ?>
                        <img
                            src="<?php echo esc_url($theme_uri . '/assets/images/home-right.jpg'); ?>"
                            alt="Banner Homepage"
                            class="img-fluid w-100 rounded-3"
                        >
                    <?php } ?>

                </div>
            </div>

        </div>
    </section>
</div>

<section id="schedule" class="banner-gray-custom">
    <div class="container custom-container mt-5">
        <div class="row text-center g-3">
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
                <div class="col-6 col-md-2">
                    <div class="p-3 h-100">
                        <i class="fa-solid <?php echo esc_attr($statistic['icon']); ?> fa-2x text-gray-custom mb-3"></i>
                        <div class="fw-semibold small">
                            <?php echo esc_html($statistic['title']); ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<section class="bg-white py-4 py-md-5" id="informasi">
    <div class="container custom-container">

        <div class="row g-4">

            <div class="col-12 col-lg-8">

                <ul class="nav nav-tabs custom-tabs mb-4 flex-nowrap overflow-x-auto" id="myTab" role="tablist">
                    <li class="nav-item flex-shrink-0" role="presentation">
                        <button
                            class="nav-link active fw-semibold px-3 px-md-4 py-2 py-md-3 text-nowrap"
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

                    <li class="nav-item flex-shrink-0" role="presentation">
                        <button
                            class="nav-link fw-semibold px-3 px-md-4 py-2 py-md-3 text-nowrap"
                            id="kurikulum-tab"
                            data-bs-toggle="tab"
                            data-bs-target="#pelatihan"
                            type="button"
                            role="tab"
                            aria-controls="pelatihan"
                            aria-selected="false"
                        >
                            Kurikulum
                        </button>
                    </li>

                    <li class="nav-item flex-shrink-0" role="presentation">
                        <button
                            class="nav-link fw-semibold px-3 px-md-4 py-2 py-md-3 text-nowrap"
                            id="persyaratan-tab"
                            data-bs-toggle="tab"
                            data-bs-target="#pelatihan"
                            type="button"
                            role="tab"
                            aria-controls="pelatihan"
                            aria-selected="false"
                        >
                            Persyaratan
                        </button>
                    </li>

                    <li class="nav-item flex-shrink-0" role="presentation">
                        <button
                            class="nav-link fw-semibold px-3 px-md-4 py-2 py-md-3 text-nowrap"
                            id="fasilitas-tab"
                            data-bs-toggle="tab"
                            data-bs-target="#pelatihan"
                            type="button"
                            role="tab"
                            aria-controls="pelatihan"
                            aria-selected="false"
                        >
                            Fasilitas
                        </button>
                    </li>

                    <li class="nav-item flex-shrink-0" role="presentation">
                        <button
                            class="nav-link fw-semibold px-3 px-md-4 py-2 py-md-3 text-nowrap"
                            id="training-method-tab"
                            data-bs-toggle="tab"
                            data-bs-target="#pelatihan"
                            type="button"
                            role="tab"
                            aria-controls="pelatihan"
                            aria-selected="false"
                        >
                            Training Method
                        </button>
                    </li>

                    <li class="nav-item flex-shrink-0" role="presentation">
                        <button
                            class="nav-link fw-semibold px-3 px-md-4 py-2 py-md-3 text-nowrap"
                            id="jadwal-tab"
                            data-bs-toggle="tab"
                            data-bs-target="#pelatihan"
                            type="button"
                            role="tab"
                            aria-controls="pelatihan"
                            aria-selected="false"
                        >
                            Jadwal
                        </button>
                    </li>
                </ul>

                <div class="tab-content p-2 p-md-3 p-lg-4" id="myTabContent">

                    <div
                        class="tab-pane fade show active"
                        id="pelatihan"
                        role="tabpanel"
                        aria-labelledby="pelatihan-tab"
                        tabindex="0"
                    >

                        <div class="mb-4 mb-md-5">

                            <h4 class="fs-4 fs-md-3 text-primary-emphasis mb-3">
                                Tentang Pelatihan
                            </h4>

                            <p class="text-secondary lh-lg">
                                Terjatuh dari ketinggian adalah salah satu penyebab kematian paling umum di lokasi kontruksi,
                                tetapi dalam setiap jenis usaha, bekerja di ketinggian adalah kegiatan beresiko tinggi. Bekerja dari tangga, perancah
                                dan platform adalah contoh yang jelas, tetapi ada banyak kegiatan yang lebih dimana orang dituntut untuk bekerja di ketinggain.
                                Contohnya termasuk bekerja pada atap dan di atas tangki, lubang dan struktur. Bahkan mengubah lampu
                                langit-langit di kantor melibatkan bekerja di ketinggian. Pelatihan kesadaran "Bekerja di ketinggian" dirancang
                                untuk menyediakan personil dengan kemampuan untuk mengenali potensi cedera serius saat bekerja di ketinggian dan menentukan
                                metode yang aman yang tersedia untuk meminimalkan resiko. Mengurangi kecelakaan di tempat kerja adalah praktik
                                manejemen yang baik. Bukan hanya tidak membuat tenaga kerja Anda bahagia, tetapi Anda akan menghemat uang
                                melalui meningkatkan output dan mengurangi resiko denda dan klaim kompensasi. Aktivitas kerja banyak
                                yang melibatkan bekerja di ketinggian. Pelatihan ini dirancang untuk membekali pekerja dengan pengaturan dan
                                keterampilan untuk bekerja dengan aman dalam setiap situasi ketinggian.
                            </p>

                            <p class="text-secondary lh-lg">
                                Melalui program ini, peserta akan mendapatkan
                                pemahaman mengenai prosedur keselamatan kerja,
                                identifikasi bahaya, penggunaan alat pelindung
                                diri, serta tindakan penanganan keadaan darurat.
                            </p>

                        </div>

                        <div class="mb-4">

                            <h2 class="fs-3 fs-md-2 text-primary-emphasis mb-3">
                                Modul yang Dipelajari
                            </h2>

                            <div class="accordion" id="accordionExample">

                                <?php foreach ($modules as $index => $module) : ?>

                                    <div class="accordion-item border rounded-2 mb-3 overflow-hidden">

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
                                                        <i class="fa-regular fa-circle-check text-black-custom me-2 me-md-3"></i>
                                                        <?php echo esc_html($module['description']); ?>
                                                    </p>
                                                <?php endif; ?>

                                                <?php if ($module['items']) : ?>
                                                    <ul class="list-group list-group-flush">

                                                        <?php foreach ($module['items'] as $item) : ?>
                                                            <li class="list-group-item">
                                                                <i class="fa-regular fa-circle-check text-black-custom me-2 me-md-3"></i>
                                                                <?php echo esc_html($item); ?>
                                                            </li>
                                                        <?php endforeach; ?>

                                                    </ul>
                                                <?php endif; ?>

                                            </div>

                                        </div>

                                    </div>

                                <?php endforeach; ?>

                            </div>

                            <div class="mt-4 mt-md-5 mb-4 mb-md-5">

                                <?php foreach ($information_lists as $title => $items) : ?>

                                    <div class="mb-4 mb-md-5">

                                        <h2 class="fs-3 fs-md-2 text-primary-emphasis mb-3 mb-md-4">
                                            <?php echo esc_html($title); ?>
                                        </h2>

                                        <ul class="list-group list-group-flush">

                                            <?php foreach ($items as $item) : ?>
                                                <li class="list-group-item">
                                                    <i class="fa-regular fa-circle-check text-black-custom me-2 me-md-3"></i>
                                                    <?php echo esc_html($item); ?>
                                                </li>
                                            <?php endforeach; ?>

                                        </ul>

                                    </div>

                                <?php endforeach; ?>

                                <div class="mb-4 mb-md-5">

                                    <h2 class="fs-4 fs-md-3 text-primary-emphasis mb-3 mb-md-4">
                                        Jadwal Pelatihan Tersedia
                                    </h2>

                                   <div class="table-responsive rounded-3">
                                        <table class="table mb-0">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th class="py-3 px-3">Tanggal</th>
                                                    <th class="py-3 px-3">Tempat</th>
                                                    <th class="py-3 px-3">Kota</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr>
                                                    <td>12 - 16 Agustus 2026</td>
                                                    <td>-</td>
                                                    <td>Yogyakarta</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                </div>

                                <div class="mb-4 mb-md-5">

                                    <h2 class="fs-4 fs-md-3 text-primary-emphasis mb-3 mb-md-4">
                                        Pelatihan yang Mungkin Anda Butuhkan
                                    </h2>

                                    <div class="row g-3">

                                        <?php if (!empty($recommendations)) : ?>

                                            <?php foreach ($recommendations as $item) : ?>

                                                <?php
                                                $image = !empty($item['image']) ? $item['image'] : 'card.jpg';
                                                $image_url = $theme_uri . '/assets/images/' . $image;
                                                $slug = $item['slug'] ?? '';
                                                ?>

                                                <div class="col-12 col-sm-6 col-lg-4">

                                                    <a
                                                        href="<?php echo esc_url(home_url('/registration/' . $slug . '/')); ?>"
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

                                                                    <div class="card-body p-2 p-md-3">

                                                                        <h5 class="card-title fs-6">
                                                                            <?php echo esc_html($item['title'] ?? ''); ?>
                                                                        </h5>

                                                                        <p class="card-text text-secondary small mb-0">
                                                                            <?php echo esc_html($item['description'] ?? ''); ?>
                                                                        </p>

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

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="col-12 col-lg-4" id="pendaftaran">

                <div class="card border rounded-4 shadow-sm">

                    <div class="card-body p-3 p-md-4">

                        <form id="homeRegistrationForm" method="POST" action="">

                            <?php
                            $form_fields = [
                                [
                                    'name' => 'name',
                                    'label' => 'Nama Lengkap',
                                    'type' => 'text',
                                    'placeholder' => 'Isikan nama lengkap Anda',
                                ],
                                [
                                    'name' => 'company',
                                    'label' => 'Nama Perusahaan',
                                    'type' => 'text',
                                    'placeholder' => 'Masukkan nama perusahaan',
                                ],
                                [
                                    'name' => 'email',
                                    'label' => 'Email',
                                    'type' => 'email',
                                    'placeholder' => 'Masukkan email Anda',
                                ],
                                [
                                    'name' => 'phone',
                                    'label' => 'No Hp',
                                    'type' => 'tel',
                                    'placeholder' => 'Masukkan nomor hp Anda',
                                ],
                                [
                                    'name' => 'training',
                                    'label' => 'Judul Pelatihan',
                                    'type' => 'text',
                                    'placeholder' => 'Masukkan judul pelatihan',
                                ],
                                [
                                    'name' => 'message',
                                    'label' => 'Pesan',
                                    'type' => 'text',
                                    'placeholder' => 'Tulis pesan Anda',
                                ],
                            ];
                            ?>

                            <?php foreach ($form_fields as $field) : ?>

                                <div class="mb-3">

                                    <label class="form-label fw-semibold">
                                        <?php echo esc_html($field['label']); ?>
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="<?php echo esc_attr($field['type']); ?>"
                                        name="<?php echo esc_attr($field['name']); ?>"
                                        class="form-control rounded-4"
                                        placeholder="<?php echo esc_attr($field['placeholder']); ?>"
                                        required
                                    >

                                </div>

                            <?php endforeach; ?>

                            <button type="submit" class="btn btn-primary w-100 py-2 py-md-3 fw-semibold rounded-pill">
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


