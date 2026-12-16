<?php
function get_header(){include 'header.php';}
function get_footer(){include 'footer.php';}
function get_sidebar(){include 'sidebar.php';}
function wp_head(){echo '<link rel="stylesheet" href="style.css">';}
function wp_nav_menu($args){echo '<ul><li><a href="/">Home</a></li><li><a href="/beliefs/">Beliefs</a></li><li><a href="/bio/">Biography</a></li></ul>';}
function bloginfo($key){echo $key==='charset'?'utf-8':'Evangelist Steve Hart';}
function have_posts(){static $i=0;return $i++===0;}
function the_title(){echo 'Invite to Speak';}
function the_post(){}
function the_content(){}
function wp_body_open(){}
function wp_footer(){}
function wp_nonce_field($key,$name){echo '<input type="hidden" name="booking_nonce" value="preview">';}
function esc_url($s){return $s;}
function esc_attr($s){return $s;}
function wp_date($s){return '2026';}
function admin_url($s){return '/wp-admin/'.$s;}
function home_url($s){return $s;}
function get_theme_file_uri($s){return $s;}
function wp_get_document_title(){return 'Invite to Speak';}
function hart_invite_url(){return '/invite-to-speak/';}
function hart_portrait_url(){return 'images/family.jpg';}
function is_singular(){return false;}
function language_attributes(){}
function body_class(){}
function is_active_sidebar($s){return true;}
function dynamic_sidebar($s){echo '<h3>Support Address</h3>c/o First Baptist Church<br>220 Illini Dr.<br>Clinton, IL 61727';}
include 'page-booking-request.php';