<?php  

 if ( function_exists('register_sidebar') )
   register_sidebar(array(
    'name' => 'Right Sidebar',
    'id' => 'right-sidebar',
    'before_widget' => '',
    'after_widget' => '',
    'before_title' => '<h3>',
    'after_title' => '</h3>',
   ));

function post_thumbnail_feeds($content) {

	global $post;

	if(has_post_thumbnail($post->ID)) {

		$content = '<div>' . get_the_post_thumbnail($post->ID) . '</div>' . $content;

	}

	return $content;

}

add_filter('the_excerpt_rss', 'post_thumbnail_feeds');

add_filter('the_content_feed', 'post_thumbnail_feeds');

add_theme_support( 'menus' );

function register_my_menus() {
  register_nav_menus(
    array(
    'main-menu' => __( 'Main Menu' )
    )
  );
}

add_action( 'init', 'register_my_menus' );

if ( function_exists( 'add_theme_support' ) ) { 
add_theme_support( 'post-thumbnails' );
set_post_thumbnail_size( 150, 150, true );

add_image_size( 'pages', 720, 300, true ); 
}

function login_logo() { ?>
    <style type="text/css">
        body {
          background: #340406 !important;
        }
        .login form {
          background-color: #520209 !important;
          box-shadow: none !important;
        }
        .login #backtoblog a, .login #nav a {
          color:#FFF !important;
        }
        .wp-core-ui .button-primary {
          border:none !important;
          background: #3aa39f !important;
        }
        #login h1 a, .login h1 a {
          background-image: url(<?php bloginfo('template_url');?>/images/logo.jpg);
          width: 100%;
          background-size: 40%;
          height: 160px;
        }
    </style>
<?php }
add_action( 'login_enqueue_scripts', 'login_logo' );

function natural_theme_wrapper_start() {
  echo '<div id="container"><div id="content" role="main">';
}

function natural_theme_wrapper_end() {
  echo '</div><!-- #content -->
  </div><!-- #container -->';
}

add_action( 'after_setup_theme', 'woocommerce_support' );
function woocommerce_support() {
    add_theme_support( 'woocommerce' );
}

add_action( 'after_setup_theme', function () {
    add_theme_support( 'title-tag' );
} );

add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style( 'hart-theme', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
} );

function hart_portrait_url() {
    return get_theme_file_uri( file_exists( get_theme_file_path( 'images/family.png' ) )
        ? 'images/family.png' : 'images/family.jpg' );
}

function hart_invite_url() {
    $page = get_page_by_path( 'invite-to-speak' );
    return $page && 'publish' === $page->post_status ? get_permalink( $page ) : '#contact';
}
