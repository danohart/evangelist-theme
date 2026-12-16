<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="<?php echo esc_url( get_theme_file_uri( 'favicon.ico' ) ); ?>">
<meta property="og:title" content="<?php echo esc_attr( wp_get_document_title() ); ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?php bloginfo( 'name' ); ?>">
<meta property="og:image" content="<?php echo esc_url( hart_portrait_url() ); ?>">
<?php if ( is_singular() ) : ?>
<meta property="og:url" content="<?php the_permalink(); ?>">
<?php endif; ?>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main-content">Skip to content</a>
<header class="mast">
  <div class="shell bar">
    <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
      <svg width="52" height="50" viewBox="0 0 52 50" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <path d="M26 3v24M18 11h16" stroke-width="3"/>
        <path d="M26 35Q17 26 6 26V15q9 0 15 6M26 35q9-9 20-9V15q-9 0-15 6M2 20v11q12 0 24 9 12-9 24-9V20M2 36q13 1 24 9 11-8 24-9"/>
      </svg>
      <span><small>Evangelist</small>Steve Hart</span>
    </a>
    <nav aria-label="Main navigation">
      <?php wp_nav_menu( array(
        'theme_location' => 'main-menu',
        'container' => false,
        'fallback_cb' => 'wp_page_menu',
        'show_home' => true,
      ) ); ?>
    </nav>
    <a class="button invite" href="<?php echo esc_url( hart_invite_url() ); ?>">Invite to Speak</a>
  </div>
</header>
