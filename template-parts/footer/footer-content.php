<?php
$company = $GLOBALS['company_data'];
$theme_uri = get_template_directory_uri();
?>

<footer class="site-footer bg-dark text-white">
    <div class="container custom-container">

        <div class="row g-5">

            <div class="col-lg-6">

                <div class="d-flex align-items-center gap-3 mb-4">
                    <?php if (!empty($company['logo_white'])) : ?>
                        <div class="footer-logo">
                            <img
                                src="<?php echo esc_url($theme_uri . '/assets/images/' . $company['logo_white']); ?>"
                                alt="<?php echo esc_attr($company['name']); ?>"
                                class="img-fluid"
                            >
                        </div>
                    <?php endif; ?>

                    <h5 class="fw-bold mb-0">
                        <?php echo esc_html($company['name']); ?>
                    </h5>
                </div>

                <div class="footer-info border-top border-secondary pt-4 mb-4">
                    <h6 class="fw-bold mb-3">Alamat Perusahaan</h6>

                    <p class="text-white-50 mb-0">
                        <?php echo esc_html($company['address']); ?>
                    </p>
                </div>

               <div class="footer-info border-top border-secondary pt-4">
                    <?php if (!empty($company['certification']) && is_array($company['certification'])) : ?>
                        <div class="d-flex flex-wrap gap-3">

                            <?php foreach ($company['certification'] as $group) : ?>
                                <div class="footer-certification-group">

                                    <span class="text-white-50 small mb-2 d-block text-center">
                                        <?php echo esc_html($group['label']); ?>
                                    </span>

                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                        <?php foreach ($group['images'] as $certification) : ?>

                                            <?php if (stripos($certification, 'alpk') !== false) : ?>
                                                <div class="footer-certification-alpk">
                                                    <img
                                                        src="<?php echo esc_url($theme_uri . '/assets/images/' . $certification); ?>"
                                                        alt="<?php echo esc_attr(pathinfo($certification, PATHINFO_FILENAME)); ?>"
                                                    >
                                                </div>
                                            <?php else : ?>
                                                <div class="footer-certification-iso">
                                                    <img
                                                        src="<?php echo esc_url($theme_uri . '/assets/images/' . $certification); ?>"
                                                        alt="<?php echo esc_attr(pathinfo($certification, PATHINFO_FILENAME)); ?>"
                                                    >
                                                </div>
                                            <?php endif; ?>

                                        <?php endforeach; ?>
                                    </div>

                                </div>
                            <?php endforeach; ?>

                        </div>
                    <?php endif; ?>
                </div>

            </div>

           <div class="col-6 col-lg-3">
                <h5 class="fw-bold mb-4">Navigasi</h5>

                <ul class="list-unstyled footer-menu">
                    <li>
                        <a href="<?php echo esc_url(home_url('/')); ?>">
                            Beranda
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(home_url('/about-us/')); ?>">
                            Tentang Kami
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(home_url('/training/')); ?>">
                            Program Pelatihan
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(home_url('/article/')); ?>">
                            Artikel
                        </a>
                    </li>

                    <li>
                        <a href="<?php echo esc_url(home_url('/contact/')); ?>">
                            Kontak
                        </a>
                    </li>
                </ul>
            </div>

            <div class="col-6 col-lg-3">

                <h5 class="fw-bold mb-4">Butuh Bantuan?</h5>

                <ul class="list-unstyled footer-menu">
                    <li>
                        <a href="<?php echo esc_url(home_url('/kontak/')); ?>">
                            Hubungi Kami
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(home_url('/faq/')); ?>">
                            FAQ
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(home_url('/panduan/')); ?>">
                            Panduan
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(home_url('/kebijakan-privasi/')); ?>">
                            Kebijakan Privasi
                        </a>
                    </li>
                </ul>

            </div>

        </div>

        <div class="border-top border-secondary mt-5 pt-4">
            <div class="text-center text-white-50">
                <small>
                    &copy; <?php echo esc_html(wp_date('Y')); ?>
                    <?php echo esc_html($company['name']); ?>. All Rights Reserved.
                </small>
            </div>
        </div>

    </div>
</footer>