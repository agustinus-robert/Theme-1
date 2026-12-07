
<footer class="bg-dark text-white mt-5 pt-5 pb-3">
    <div class="container">

        <div class="row g-4">

            <div class="col-md-4">
                <h5 class="fw-bold"><?php bloginfo('name'); ?></h5>
                <p class="text-white-50">
                    <?php bloginfo('description'); ?>
                </p>
            </div>

            <div class="col-md-4">
                <h5 class="fw-bold">Navigasi</h5>

                <?php
                wp_nav_menu([
                    'theme_location' => 'footer',
                    'container' => false,
                    'menu_class' => 'list-unstyled',
                    'fallback_cb' => false,
                ]);
                ?>
            </div>

            <div class="col-md-4">
                <h5 class="fw-bold">Informasi</h5>
                <ul class="list-unstyled">
                    <?php
                    wp_list_pages([
                        'title_li' => '',
                        'depth' => 1,
                    ]);
                    ?>
                </ul>
            </div>

        </div>

        <hr class="border-secondary">

        <div class="text-center text-white-50">
            <small>
                &copy; <?php echo esc_html(wp_date('Y')); ?>
                <?php bloginfo('name'); ?>. All Rights Reserved.
            </small>
        </div>

    </div>
</footer>
