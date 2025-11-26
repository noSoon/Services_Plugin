<?php
/*
Plugin Name: Services CPT
Description: Adding "Services" Custom Post Type
Version: 1.0.0
Author: Tiovie
*/

add_action("wp_enqueue_scripts", function () {
    wp_enqueue_style('services_styles', plugin_dir_url(__FILE__) . 'src/css/style.css');
    wp_enqueue_script('load-more-services', plugin_dir_url(__FILE__) . 'src/js/load-more-services.js', array('jquery'), null, true);
    wp_localize_script('load-more-services', 'loadMoreServices', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('load-more-services-nonce')
    ));
});

add_action("init", function () {

    $args = array(
        "public" => true,
        "labels" => array(
            'name' => 'Services',
            'singular_name' => 'Service',
            'add_new_item' => 'Add new service',
        ),
        "supports" => array('title', 'excerpt', 'thumbnail', 'editor'),
        "has_archive" => true,
        "show_in_menu" => true,
        "show_in_rest" => true
    );
    register_post_type('service', $args);
});

add_filter('template_include', function ($template) {
    if (is_singular('service')) {
        $service_template = plugin_dir_path(__FILE__) . 'templates/single-service.php';
        if (file_exists($service_template)) {
            return $service_template;
        }
    }
    return $template;
});

add_action('acf/init', function () {
    if (function_exists('acf_add_local_field_group')) {
        acf_add_local_field_group(array(
            "key" => 'group_services',
            "title" => 'Service Group',
            'fields' => array(
                array(
                    "key" => 'field_services_price',
                    "label" => 'Price',
                    "name" => 'price',
                    "type" => 'number',
                    "required" => 1
                ),
                array(
                    "key" => 'field_services_image',
                    "label" => 'Image',
                    "name" => 'image',
                    "type" => 'image',
                    "required" => 1
                ),
            ),
            "location" => array(
                array(
                    array(
                        "param" => 'post_type',
                        "operator" => '==',
                        "value" => 'service'
                    ),
                ),
            ),
        ));
    }
});

add_shortcode('services_grid', function ($atts) {
    $atts = shortcode_atts(
        array(
            "posts_per_page" => 4,
            "paged" => '1'
        ),
        $atts,
        'services_grid'
    );
    $args = array(
        "post_type" => 'service',
        "post_status" => 'publish',
        "posts_per_page" => $atts['posts_per_page'],
        "paged" => $atts['paged'],
    );
    $query = new WP_Query($args);
    if ($query->have_posts()) {
        $output = '<div class="services-grid-content">';
        $output .= '<div class="services-grid">';
        while ($query->have_posts()) {
            $query->the_post();
            $price = get_field('price');
            $image = get_field('image');
            $description = has_excerpt() ? get_the_excerpt() : wp_trim_words(get_the_content(), 25, '...');
            ob_start();
            include plugin_dir_path(__FILE__) . 'templates/service-card.php';
            $output .= ob_get_clean();
        }
        $output .= '</div>';
        $output .= '<button id="load-more-services" data-nonce="' . wp_create_nonce("load-more-services-nonce") . '" data-paged="' . $atts['paged'] . '">Load More</button>';
        $output .= '</div>';
        wp_reset_postdata();
        return $output;
    } else {
        return '<p>No services found</p>';
    }
});

function load_more_services()
{
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'load-more-services-nonce')) {
        die('Permission denied');
    }
    $paged = isset($_POST['paged']) ? $_POST['paged'] : 1;
    $posts_per_page = 4;
    $args = array(
        "post_type" => 'service',
        "post_status" => 'publish',
        "posts_per_page" => $posts_per_page,
        "paged" => $paged,
    );
    $query = new WP_Query($args);
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();

            $price = get_field('price');
            $image = get_field('image');
            $description = has_excerpt() ? get_the_excerpt() : wp_trim_words(get_the_content(), 25, '...');

            ob_start();
            include plugin_dir_path(__FILE__) . 'templates/service-card.php';
            echo ob_get_clean();
        }
    } else {
        echo '';
    }
    wp_reset_postdata();
    die();
}

add_action('wp_ajax_load_more_services', 'load_more_services');
add_action('wp_ajax_nopriv_load_more_services', 'load_more_services');