
<?php

function my_theme_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');

    register_nav_menus([
        'primary' => 'Primary Menu',
        'footer' => 'Footer Menu',
    ]);
}

add_action('after_setup_theme', 'my_theme_setup');


function my_theme_assets()
{
    $theme_uri = get_template_directory_uri();
    $theme_path = get_template_directory();

    wp_enqueue_style(
        'bootstrap',
        $theme_uri . '/assets/css/bootstrap.min.css',
        [],
        '5.3.8'
    );

    wp_enqueue_style(
        'theme-style',
        get_stylesheet_uri(),
        ['bootstrap'],
        filemtime($theme_path . '/style.css')
    );

    wp_enqueue_style(
        'toastr',
        $theme_uri . '/assets/css/toastr.min.css',
        [],
        '2.1.4'
    );

    wp_enqueue_style(
        'fontawesome',
        $theme_uri . '/assets/fontawesome/css/fontawesome.min.css',
        [],
        '7.0.0'
    );

    wp_enqueue_style(
        'fontawesome-solid',
        $theme_uri . '/assets/fontawesome/css/solid.min.css',
        ['fontawesome'],
        '7.0.0'
    );

    wp_enqueue_style(
        'fontawesome-regular',
        $theme_uri . '/assets/fontawesome/css/regular.min.css',
        ['fontawesome'],
        '7.0.0'
    );

    wp_enqueue_style(
        'fontawesome-brands',
        $theme_uri . '/assets/fontawesome/css/brands.min.css',
        ['fontawesome'],
        '7.0.0'
    );

    wp_enqueue_script('jquery');

    wp_enqueue_script(
        'bootstrap',
        $theme_uri . '/assets/js/bootstrap.bundle.min.js',
        [],
        '5.3.8',
        true
    );

    wp_enqueue_script(
        'toastr',
        $theme_uri . '/assets/js/toastr.min.js',
        ['jquery'],
        '2.1.4',
        true
    );

    wp_enqueue_script(
        'company-training',
        $theme_uri . '/assets/js/training.js',
        [],
        filemtime($theme_path . '/assets/js/training.js'),
        true
    );

    wp_enqueue_script(
        'company-registration',
        $theme_uri . '/assets/js/registration.js',
        [],
        '1.0.0',
        true
    );

    wp_enqueue_script(
        'theme-global',
        $theme_uri . '/assets/js/global.js',
        ['jquery', 'toastr'],
        filemtime($theme_path . '/assets/js/global.js'),
        true
    );


    $GLOBALS['company_data'] = [
        'logo_regular' => 'logo.png',
        'logo_white' => 'logo-white.png',
        'name' => 'Fresh Consultant',
        'address' => 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota
Yogyakarta, Daerah Istimewa Yogyakarta 55162',
        'phone' => '(0274) 442-1986',
        'email' => 'fresh_consultant@yahoo.com',
        'facebook' => '#',
        'instagram' => '#',
        'linkedin' => '#',
        'youtube' => '#',
        'tiktok' => '#',
        'certification' => [
            [
                'label' => 'Terdaftar di',
                'images' => [
                    'alpk-indonesia.png',
                ],
            ],
            [
                'label' => 'Tersertifikasi',
                'images' => [
                    'iso-9001.jpg',
                    'iso-45001.webp',
                ],
            ],
        ],
    ];

}

add_action('wp_enqueue_scripts', 'my_theme_assets');


function company_customize_register($wp_customize)
{
    $wp_customize->add_section('company_homepage', [
        'title' => 'Homepage Settings',
        'priority' => 30,
    ]);

    $wp_customize->add_setting('company_banner_image', [
        'default' => '',
        'sanitize_callback' => 'absint',
    ]);

    $wp_customize->add_control(
        new WP_Customize_Media_Control($wp_customize, 'company_banner_image', [
            'label' => 'Banner Homepage',
            'section' => 'company_homepage',
            'mime_type' => 'image',
        ])
    );
}

add_action('customize_register', 'company_customize_register');
