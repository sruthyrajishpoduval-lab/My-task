<?php

function business_theme_files() {

    // CSS
    wp_enqueue_style(
        'main-style',
        get_template_directory_uri() . '/assets/css/style.css'
    );

    // JS
    wp_enqueue_script(
        'main-script',
        get_template_directory_uri() . '/assets/js/script.js',
        array(),
        false,
        true
    );
}

add_action('wp_enqueue_scripts', 'business_theme_files');
add_action('wp_footer', function() {
    echo "<p style='text-align:center;'>This is added using Action Hook</p>";
});
add_filter('the_title', function($title) {
    return "🔥 " . $title;
});
?>

