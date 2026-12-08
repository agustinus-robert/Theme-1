<?php
$company = $GLOBALS['company_data'];
$current_url = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$theme_uri = get_template_directory_uri();
$logo_url = $theme_uri . '/assets/images/logo.png';
$logo_url_white = $theme_uri . '/assets/images/logo-white.png';

if ($current_url === 'training') : ?>
    <div class="position-relative text-white"
        style="
            background-image: url('<?php echo esc_url($theme_uri . '/assets/images/training.jpg'); ?>');
            background-size: cover;
            background-position: center 30%;
            min-height: 500px;
        ">
        <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50"></div>

        <div class="position-relative">

            <nav class="navbar navbar-expand-lg navbar-dark">
                <div class="container custom-container">

                    <a class="navbar-brand" href="<?php echo esc_url(home_url('/')); ?>">
                        <img src="<?php echo esc_url($logo_url_white); ?>"
                            alt="<?php bloginfo('name'); ?>"
                            style="height: 55px; width: auto; object-fit: contain;">
                    </a>

                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#mainNavbar">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="mainNavbar">

                        <ul class="navbar-nav gap-lg-4 mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo esc_url(home_url('/')); ?>">Beranda</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" href="<?php echo esc_url(home_url('/about-us')); ?>">Tentang Kami</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" href="<?php echo esc_url(home_url('/training')); ?>">Pelatihan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" href="<?php echo esc_url(home_url('/article')); ?>">Artikel</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo esc_url(home_url('/contact')); ?>">Kontak</a>
                            </li>
                        </ul>

                        <div class="d-flex align-items-center gap-3 ms-lg-auto mt-3 mt-lg-0">
                            <a href="#" class="text-white fs-5">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </a>

                            <a href="<?php echo esc_attr('tel:' . preg_replace('/[^0-9+]/', '', $company['phone'])); ?>"
                                class="btn btn-primary rounded-pill px-4"
                                target="_blank"
                                rel="noopener noreferrer">
                                Hubungi Kami
                            </a>
                        </div>

                    </div>
                </div>
            </nav>

            <div class="container custom-container px-3 px-md-4 px-xl-5 py-5">
                <div class="py-2">
                    <h5 class="fs-6 mb-2">Program Pelatihan</h5>

                    <div class="border-start border-primary border-2 ps-3">
                        <h2 class="mb-0">Kembangkan Kompetensi, Siapkan</h2>
                        <h2 class="mb-0">Diri Untuk Tantangan Profesional</h2>
                    </div>
                </div>
            </div>

        </div>
    </div>

<?php else : ?>

    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
        <div class="container custom-container">

            <a class="navbar-brand" href="<?php echo esc_url(home_url('/')); ?>">
                <img src="<?php echo esc_url($logo_url); ?>"
                    alt="<?php bloginfo('name'); ?>"
                   style="height: 85px; width: auto; object-fit: contain;">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">

                <ul class="navbar-nav gap-lg-4 mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo esc_url(home_url('/')); ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo esc_url(home_url('/about-us')); ?>">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="<?php echo esc_url(home_url('/training')); ?>">Pelatihan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo esc_url(home_url('/article')); ?>">Artikel</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo esc_url(home_url('/contact')); ?>">Kontak</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-3 ms-lg-auto mt-3 mt-lg-0">
                    <a href="#" class="text-dark fs-5">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </a>
                    <a href="<?php echo esc_attr('tel:' . preg_replace('/[^0-9+]/', '', $company['phone'])); ?>"
                        class="btn btn-primary rounded-pill px-4">
                        Hubungi Kami
                    </a>
                </div>

            </div>
        </div>
    </nav>

<?php endif; ?>