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
                    <i class="fa-solid fa-house fa-xl me-2"></i>
                    We provide the best solutions to help your business
                    grow and achieve more success.
                </p>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="#pendaftaran" class="btn btn-primary btn-lg rounded-pill px-4">
                        Daftar Sekarang
                        <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>

                <div class="row text-center mt-5 g-3">

                    <div class="col-4">
                        <div class="bg-white rounded-3 shadow-sm p-3 h-100">
                            <i class="fa-solid fa-house fa-2x text-primary mb-3"></i>
                            <div class="fw-semibold small">Pelatihan</div>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="bg-white rounded-3 shadow-sm p-3 h-100">
                            <i class="fa-solid fa-user fa-2x text-primary mb-3"></i>
                            <div class="fw-semibold small">Instruktur</div>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="bg-white rounded-3 shadow-sm p-3 h-100">
                            <i class="fa-solid fa-certificate fa-2x text-primary mb-3"></i>
                            <div class="fw-semibold small">Sertifikasi</div>
                        </div>
                    </div>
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
                            src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/home-right.jpg'); ?>"
                            alt="Banner Homepage"
                            class="img-fluid rounded-3"
                        >
                        <?php
                    }
                    ?>
                </div>
            </div>

        </div>
    </section>

    <section class="bg-white py-5" id="informasi">
        <div class="container-fluid px-3 px-md-4 px-xl-5 py-lg-4">
            <div class="row g-5">
                <div class="col-lg-8">
                    <div class="mb-4">
                        <h2 class="fw-bold text-primary-emphasis">
                            Informasi Program Pelatihan
                        </h2>

                        <p class="text-secondary">
                            Pelajari informasi lengkap mengenai program pelatihan
                            dan sertifikasi tenaga kerja bangunan tinggi.
                        </p>
                    </div>

                    <!-- TABS -->
                    <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">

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
                                <i class="fa-solid fa-book-open me-2"></i>
                                Pelatihan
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
                                <i class="fa-solid fa-building me-2"></i>
                                Profile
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
                                <i class="fa-solid fa-address-book me-2"></i>
                                Contact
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

                                    <div class="accordion-item border rounded-3 mb-3 overflow-hidden">
                                        <h2 class="accordion-header" id="headingOne">
                                            <button
                                                class="accordion-button fw-semibold"
                                                type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#collapseOne"
                                                aria-expanded="true"
                                                aria-controls="collapseOne"
                                            >
                                                Dasar Keselamatan dan Kesehatan Kerja
                                            </button>
                                        </h2>

                                        <div
                                            id="collapseOne"
                                            class="accordion-collapse collapse show"
                                            aria-labelledby="headingOne"
                                            data-bs-parent="#accordionExample"
                                        >
                                            <div class="accordion-body text-secondary lh-lg">
                                                <i class="fa-solid fa-shield-halved text-primary me-3"></i>

                                                Pengenalan prinsip keselamatan kerja
                                            </div>
                                        </div>
                                    </div>

                                    <div class="accordion-item border rounded-3 mb-3 overflow-hidden">
                                        <h2 class="accordion-header" id="headingTwo">
                                            <button
                                                class="accordion-button collapsed fw-semibold"
                                                type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#collapseTwo"
                                                aria-expanded="false"
                                                aria-controls="collapseTwo"
                                            >
                                                Kompetensi Dasar
                                            </button>
                                        </h2>

                                        <div
                                            id="collapseTwo"
                                            class="accordion-collapse collapse"
                                            aria-labelledby="headingTwo"
                                            data-bs-parent="#accordionExample"
                                        >
                                            <div class="accordion-body">
                                                <ul class="list-group list-group-flush">
                                                    <li class="list-group-item">
                                                        <i class="fa-solid fa-shield-halved text-primary me-3"></i>
                                                        Identifikasi potensi bahaya.
                                                    </li>
                                                    <li class="list-group-item">
                                                <i class="fa-solid fa-shield-halved text-primary me-3"></i>
                                                        Prosedur keselamatan kerja.
                                                    </li>
                                                    <li class="list-group-item">
                                                        <i class="fa-solid fa-shield-halved text-primary me-3"></i>
                                                        Penggunaan alat pelindung diri.
                                                    </li>
                                                    <li class="list-group-item">
                                                        <i class="fa-solid fa-shield-halved text-primary me-3"></i>
                                                        Penggunaan peralatan kerja.
                                                    </li>
                                                    <li class="list-group-item">
                                                        <i class="fa-solid fa-shield-halved text-primary me-3"></i>
                                                        Pencegahan kecelakaan kerja.
                                                    </li>
                                                    <li class="list-group-item">
                                                        <i class="fa-solid fa-shield-halved text-primary me-3"></i>
                                                        Penanganan kondisi darurat.
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="accordion-item border rounded-3 mb-3 overflow-hidden">
                                        <h2 class="accordion-header" id="headingThree">
                                            <button
                                                class="accordion-button collapsed fw-semibold"
                                                type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#collapseThree"
                                                aria-expanded="false"
                                                aria-controls="collapseThree"
                                            >
                                                Keselamatan Kerja pada Ketinggian
                                            </button>
                                        </h2>

                                        <div
                                            id="collapseThree"
                                            class="accordion-collapse collapse"
                                            aria-labelledby="headingThree"
                                            data-bs-parent="#accordionExample"
                                        >
                                            <div class="accordion-body text-secondary lh-lg mb-3">
                                                Pemahaman mengenai prosedur kerja
                                                pada ketinggian.
                                            </div>

                                            <div class="mb-5">
                                                <h4 class="text-primary-emphasis mb-2 ms-3">
                                                    Persyaratan Peserta
                                                </h4>

                                                <ul class="list-group list-group-flush">
                                                    <li class="list-group-item">
                                                        <i class="fa-solid fa-shield-halved text-primary me-3"></i>
                                                        Identifikasi potensi bahaya.
                                                    </li>
                                                    <li class="list-group-item">
                                                <i class="fa-solid fa-shield-halved text-primary me-3"></i>
                                                        Prosedur keselamatan kerja.
                                                    </li>
                                                    <li class="list-group-item">
                                                        <i class="fa-solid fa-shield-halved text-primary me-3"></i>
                                                        Penggunaan alat pelindung diri.
                                                    </li>
                                                    <li class="list-group-item">
                                                        <i class="fa-solid fa-shield-halved text-primary me-3"></i>
                                                        Penggunaan peralatan kerja.
                                                    </li>
                                                </ul>
                                            </div>

                                            <div class="mb-5">
                                                <h4 class="text-primary-emphasis mb-2 ms-3">
                                                    Fasilitas
                                                </h4>

                                                <ul class="list-group list-group-flush">
                                                    <li class="list-group-item">
                                                        <i class="fa-solid fa-shield-halved text-primary me-3"></i>
                                                        Identifikasi potensi bahaya.
                                                    </li>
                                                    <li class="list-group-item">
                                                <i class="fa-solid fa-shield-halved text-primary me-3"></i>
                                                        Prosedur keselamatan kerja.
                                                    </li>
                                                    <li class="list-group-item">
                                                        <i class="fa-solid fa-shield-halved text-primary me-3"></i>
                                                        Penggunaan alat pelindung diri.
                                                    </li>
                                                    <li class="list-group-item">
                                                        <i class="fa-solid fa-shield-halved text-primary me-3"></i>
                                                        Penggunaan peralatan kerja.
                                                    </li>
                                                </ul>
                                            </div>

                                            <div class="mb-5">
                                                <h4 class="text-primary-emphasis mb-2 ms-3">
                                                    Training Method
                                                </h4>

                                                <ul class="list-group list-group-flush">
                                                    <li class="list-group-item">
                                                        <i class="fa-solid fa-shield-halved text-primary me-3"></i>
                                                        Identifikasi potensi bahaya.
                                                    </li>
                                                    <li class="list-group-item">
                                                <i class="fa-solid fa-shield-halved text-primary me-3"></i>
                                                        Prosedur keselamatan kerja.
                                                    </li>
                                                    <li class="list-group-item">
                                                        <i class="fa-solid fa-shield-halved text-primary me-3"></i>
                                                        Penggunaan alat pelindung diri.
                                                    </li>
                                                    <li class="list-group-item">
                                                        <i class="fa-solid fa-shield-halved text-primary me-3"></i>
                                                        Penggunaan peralatan kerja.
                                                    </li>
                                                </ul>
                                            </div>

                                            <div class="mb-5">
                                                <h4 class="text-primary-emphasis mb-2 ms-3">
                                                    Jadwal Pelatihan Tersedia
                                                </h4>

                                                <table class="table">
                                                    <thead class="table-dark">
                                                        <th>Test</th>
                                                        <th>Test</th>
                                                        <th>Test</th>
                                                    </thead>

                                                    <tbody>
                                                        <tr>
                                                            <td>Ada Data</td>
                                                            <td></td>
                                                            <td>Ada Data</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>


                        <!-- TAB PROFILE -->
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

                                <div class="col-md-6">
                                    <div class="bg-body-tertiary rounded-3 p-4 h-100">
                                        <i class="fa-solid fa-bullseye fa-2x text-primary mb-3"></i>
                                        <h5 class="fw-bold">Visi</h5>
                                        <p class="text-secondary mb-0">
                                            Menjadi mitra terpercaya dalam
                                            pengembangan kompetensi tenaga kerja.
                                        </p>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="bg-body-tertiary rounded-3 p-4 h-100">
                                        <i class="fa-solid fa-flag fa-2x text-primary mb-3"></i>
                                        <h5 class="fw-bold">Misi</h5>
                                        <p class="text-secondary mb-0">
                                            Mendukung peningkatan keterampilan,
                                            pengetahuan, dan keselamatan kerja.
                                        </p>
                                    </div>
                                </div>

                            </div>

                        </div>


                        <!-- TAB CONTACT -->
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

                                <div class="list-group-item py-3">
                                    <i class="fa-solid fa-envelope text-primary me-3"></i>
                                    Email Perusahaan
                                </div>

                                <div class="list-group-item py-3">
                                    <i class="fa-solid fa-phone text-primary me-3"></i>
                                    Nomor Telepon
                                </div>

                                <div class="list-group-item py-3">
                                    <i class="fa-solid fa-location-dot text-primary me-3"></i>
                                    Alamat Perusahaan
                                </div>

                            </div>

                        </div>

                    </div>
                </div>


                <!-- RIGHT FORM -->
                <div class="col-lg-4" id="pendaftaran">

                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">

                            <form>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        Nama Lengkap
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        placeholder="Isikan nama lengkap Anda"
                                    >
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        Nama Perusahaan
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        placeholder="Isikan nama perusahaan Anda"
                                    >
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        Email
                                    </label>

                                    <input
                                        type="email"
                                        class="form-control"
                                        placeholder="Isikan email Anda"
                                    >
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        No. Telepon
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        placeholder="Isikan nomor telepon Anda"
                                    >
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        Jumlah Peserta
                                    </label>

                                    <input
                                        type="number"
                                        class="form-control"
                                        placeholder="Jumlah peserta"
                                    >
                                </div>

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
        <div class="row">

        <h1 class="display-4 fw-bold text-primary-emphasis mb-4">
            Pelatihan yang Mungkin Anda Butuhkan
        </h1>

        <div class="col-3">
            <div class="card mb-3">
                <div class="row g-0">

                    <div class="col-md-3 position-relative">
                        <span class="badge bg-danger position-absolute top-0 start-0 m-2">
                            Promo
                        </span>

                        <img src="..." class="img-fluid rounded-start" alt="...">
                    </div>

                    <div class="col-md-9">
                        <div class="card-body">
                            <h5 class="card-title">Card title</h5>
                            <p class="card-text">
                                This is a wider card with supporting text below as a natural lead-in to additional content.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-3">
            <div class="card mb-3">
                <div class="row g-0">

                    <div class="col-md-3 position-relative">
                        <span class="badge bg-danger position-absolute top-0 start-0 m-2">
                            Promo
                        </span>

                        <img src="..." class="img-fluid rounded-start" alt="...">
                    </div>

                    <div class="col-md-9">
                        <div class="card-body">
                            <h5 class="card-title">Card title</h5>
                            <p class="card-text">
                                This is a wider card with supporting text below as a natural lead-in to additional content.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-3">
            <div class="card mb-3">
                <div class="row g-0">

                    <div class="col-md-3 position-relative">
                        <span class="badge bg-danger position-absolute top-0 start-0 m-2">
                            Promo
                        </span>

                        <img src="..." class="img-fluid rounded-start" alt="...">
                    </div>

                    <div class="col-md-9">
                        <div class="card-body">
                            <h5 class="card-title">Card title</h5>
                            <p class="card-text">
                                This is a wider card with supporting text below as a natural lead-in to additional content.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>