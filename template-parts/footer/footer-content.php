
<?php
$company = $GLOBALS['company_data'];
$theme_uri = get_template_directory_uri();
?>

<footer class="site-footer bg-dark text-white">
    <div class="container custom-container py-4 pb-5">

        <div class="row g-4 g-lg-5">

            <div class="col-12 col-lg-6">

                <div class="d-flex flex-column align-items-start gap-2 mb-4">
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

                    <p class="text-white-50 mb-0 text-break">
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

                                    <div class="d-flex flex-wrap align-items-center justify-content-center gap-2">

                                        <?php foreach ($group['images'] as $certification) : ?>

                                            <?php if (stripos($certification, 'alpk') !== false) : ?>
                                                <div class="footer-certification-alpk">
                                                    <img
                                                        src="<?php echo esc_url($theme_uri . '/assets/images/' . $certification); ?>"
                                                        alt="<?php echo esc_attr(pathinfo($certification, PATHINFO_FILENAME)); ?>"
                                                        class="img-fluid"
                                                    >
                                                </div>
                                            <?php else : ?>
                                                <div class="footer-certification-iso">
                                                    <img
                                                        src="<?php echo esc_url($theme_uri . '/assets/images/' . $certification); ?>"
                                                        alt="<?php echo esc_attr(pathinfo($certification, PATHINFO_FILENAME)); ?>"
                                                        class="img-fluid"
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

            <div class="col-12 col-sm-6 col-lg-3">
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

            <div class="col-12 col-sm-6 col-lg-3">
                <h5 class="fw-bold mb-4">Butuh Bantuan?</h5>

                <div class="footer-contact-item d-flex gap-3 mb-4">
                    <div class="footer-contact-icon flex-shrink-0">
                        <i class="fa-solid fa-phone"></i>
                    </div>

                    <div class="text-break">
                        <div class="fw-semibold">Kontak</div>
                        <a
                            href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $company['phone'])); ?>"
                            class="text-white-50 text-decoration-none"
                        >
                            <?php echo esc_html($company['phone']); ?>
                        </a>
                    </div>
                </div>

                <div class="footer-contact-item d-flex gap-3">
                    <div class="footer-contact-icon flex-shrink-0">
                        <i class="fa-solid fa-envelope"></i>
                    </div>

                    <div class="text-break">
                        <div class="fw-semibold">Email</div>
                        <a
                            href="mailto:<?php echo esc_attr($company['email']); ?>"
                            class="text-white-50 text-decoration-none"
                        >
                            <?php echo esc_html($company['email']); ?>
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <div class="border-top border-secondary mt-5 pt-4 pb-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 w-100">

                <div class="text-white-50 text-center text-md-start">
                    <small>
                        &copy; <?php echo esc_html(wp_date('Y')); ?>
                        <?php echo esc_html($company['name']); ?>. All Rights Reserved.
                    </small>
                </div>

                <div class="d-flex align-items-center justify-content-center flex-wrap gap-3 footer-social">
                    <?php if (!empty($company['linkedin'])) : ?>
                        <a href="<?php echo esc_url($company['linkedin']); ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($company['instagram'])) : ?>
                        <a href="<?php echo esc_url($company['instagram']); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($company['facebook'])) : ?>
                        <a href="<?php echo esc_url($company['facebook']); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($company['youtube'])) : ?>
                        <a href="<?php echo esc_url($company['youtube']); ?>" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                            <i class="fa-brands fa-youtube"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($company['tiktok'])) : ?>
                        <a href="<?php echo esc_url($company['tiktok']); ?>" target="_blank" rel="noopener noreferrer" aria-label="TikTok">
                            <i class="fa-brands fa-tiktok"></i>
                        </a>
                    <?php endif; ?>
                </div>

            </div>
        </div>

    </div>
</footer>
