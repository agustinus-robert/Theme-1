
<footer class="site-footer bg-dark text-white">
    <div class="container custom-container">

        <div class="row g-5">

            <div class="col-lg-6">

                <div class="d-flex align-items-center gap-3 mb-4">
                    <?php if (has_custom_logo()) : ?>
                        <div class="footer-logo">
                            <?php the_custom_logo(); ?>
                        </div>
                    <?php endif; ?>

                    <h5 class="fw-bold mb-0">
                        <?php bloginfo('name'); ?>
                    </h5>
                </div>

                <div class="footer-info border-top border-secondary pt-4 mb-4">
                    <h6 class="fw-bold mb-3">Alamat Perusahaan</h6>

                    <p class="text-white-50 mb-0">
                        Masukkan alamat lengkap perusahaan di sini.
                    </p>
                </div>

                <div class="footer-info border-top border-secondary pt-4">
                    <h6 class="fw-bold mb-3">Sertifikasi</h6>

                    <p class="text-white-50 mb-0">
                        Informasi sertifikasi dan akreditasi perusahaan.
                    </p>
                </div>

            </div>

            <div class="col-6 col-lg-3">

                <h5 class="fw-bold mb-4">Navigasi</h5>

                <?php
                wp_nav_menu([
                    'theme_location' => 'footer',
                    'container' => false,
                    'menu_class' => 'list-unstyled footer-menu',
                    'fallback_cb' => false,
                ]);
                ?>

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
                    <?php bloginfo('name'); ?>. All Rights Reserved.
                </small>
            </div>
        </div>

    </div>
</footer>
