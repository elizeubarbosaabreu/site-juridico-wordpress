<?php
add_action('wp_enqueue_scripts', 'silva_child_enqueue');
function silva_child_enqueue() {
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
    wp_enqueue_style('child-style', get_stylesheet_directory_uri() . '/style.css', ['parent-style'], wp_get_theme()->get('Version'));
}

add_action('after_setup_theme', 'silva_child_setup');
function silva_child_setup() {
    add_theme_support('custom-logo', [
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
}

add_action('init', 'silva_cpt_servicos');
function silva_cpt_servicos() {
    register_post_type('servico', [
        'labels'      => [
            'name'          => 'Serviços',
            'singular_name' => 'Serviço',
            'add_new_item'  => 'Adicionar Serviço',
            'edit_item'     => 'Editar Serviço',
        ],
        'public'      => true,
        'has_archive' => true,
        'menu_icon'   => 'dashicons-portfolio',
        'supports'    => ['title', 'editor', 'thumbnail', 'excerpt'],
        'show_in_rest' => true,
    ]);
}

add_action('init', 'silva_cpt_depoimentos');
function silva_cpt_depoimentos() {
    register_post_type('depoimento', [
        'labels'      => [
            'name'          => 'Depoimentos',
            'singular_name' => 'Depoimento',
        ],
        'public'      => true,
        'menu_icon'   => 'dashicons-testimonial',
        'supports'    => ['title', 'editor'],
        'show_in_rest' => true,
    ]);
}

add_action('widgets_init', 'silva_widgets_init');
function silva_widgets_init() {
    register_sidebar([
        'name'          => 'Blog Sidebar',
        'id'            => 'blog-sidebar',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ]);
}

add_filter('wp_nav_menu_args', function($args) {
    if ($args['theme_location'] === 'primary') {
        $args['menu_class'] = 'nav-list';
    }
    return $args;
});

add_action('wp_head', function() {
    echo '<meta name="google-site-verification" content="SEU_CODIGO_VERIFICACAO" />';
});
