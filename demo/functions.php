<?php
 add_theme_support( 'post-thumbnails');

function mytheme_setup() {
    add_theme_support( 'title-tag' );
}
add_action( 'after_setup_theme', 'mytheme_setup' );
 
 	/*thêm menus*/
add_action( 'init', 'register_my_menus' );
function register_my_menus() {
	register_nav_menus(
		array(
			'top-menu' => __( 'Top Menu' ),
			'main-menu' => __( 'Main Menu' ),
            'main-menu-2' => __( 'Main Menu 2' ),
            'mobile-menu' => __( 'Mobile Menu' ),
            'project-menu' => __( 'Project Menu' ),
            'menu-footer' => __( 'Footer  Menu' ),
            'product-menu' => __( 'Product Menu' ),
			'sidebar-menu' => __( 'sidebar Menu' )
		)
	);
}
?>