<?php


function wpdev_load_scripts()
{
    // styles
    // wp_enqueue_style("wpdev_style", get_stylesheet_uri(), array(), filemtime(get_template_directory() . "/style.css"), "all");
    wp_enqueue_style("wpdev_main_style", get_template_directory_uri() . "/assets/css/main.css", array(), filemtime(get_template_directory() . "/assets/css/main.css"), "all");

    // Google fonts
    // wp_enqueue_style("google-fonts", "https://fonts.googleapis.com/css2?family=Poppins:wght@100;400;700&display=swap", array(), null);

    // scripts
    wp_enqueue_script("wpdev_app_js", get_template_directory_uri() . "/assets/js/app.js", array(), null, array("in_footer" => true));
    wp_enqueue_script("wpdev_dropdown", get_template_directory_uri() . "/assets/js/dropdown.js", array(), null, array("in_footer" => true));
}

add_action("wp_enqueue_scripts", "wpdev_load_scripts");



// register menues
register_nav_menus(array(
    "wpdev_main_menu" => "Main Menu",
    "wpdev_footer_menu" => "Footer Menu"
));
