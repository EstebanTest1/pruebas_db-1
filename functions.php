<?php
function dbs_cargar_estilos() {
    $uri = get_stylesheet_directory_uri();

    wp_enqueue_style(
        'dbs-roboto',
        'https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700;800&display=swap',
        [],
        null
    );
    wp_enqueue_style('dbs-tokens', $uri . '/tokens.css', ['dbs-roboto'], '1.0');
    wp_enqueue_style('dbs-components', $uri . '/components.css', ['dbs-tokens'], '1.0');
}
add_action('wp_enqueue_scripts', 'dbs_cargar_estilos');

function dbs_registrar_patrones() {
    register_block_pattern(
        'dbsystem/hero-b2b',
        [
            'title'      => 'Hero DB System',
            'categories' => ['featured'],
            'content'    => '
                <!-- wp:group {"className":"dbs-hero"} -->
                <div class="wp-block-group dbs-hero">
                    <div class="dbs-hero__inner">
                        <!-- wp:heading {"level":1,"className":"dbs-hero__title"} -->
                        <h1 class="wp-block-heading dbs-hero__title">Infraestructura TI y Nube Privada para empresas</h1>
                        <!-- /wp:heading -->

                        <!-- wp:paragraph {"className":"dbs-hero__text"} -->
                        <p class="dbs-hero__text">Diseñamos y operamos entornos seguros, escalables y de alta disponibilidad.</p>
                        <!-- /wp:paragraph -->

                        <a class="dbs-btn" href="#contacto">Hablar con un especialista</a>
                    </div>
                </div>
                <!-- /wp:group -->
            ',
        ]
    );
}
add_action('init', 'dbs_registrar_patrones');