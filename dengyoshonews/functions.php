<?php
//アイキャッチ画像
add_theme_support('post-thumbnails');

//アップした画像の圧縮率
add_filter('jpeg_quality', function($arg){return 100;});

//secset無効化
add_filter( 'wp_calculate_image_srcset_meta', '__return_null' );

//サムネイル画像URL出力
function get_thumb_img($size = 'medium') {
	$thumb_id = get_post_thumbnail_id();
	$thumb_img = wp_get_attachment_image_src($thumb_id, $size);
	$thumb_src = $thumb_img[0];
	return $thumb_src;
}

//前後リンクにクラス付与
add_filter( 'previous_post_link', 'add_prev_post_link_class' );
function add_prev_post_link_class($output) {
  return str_replace('<a href=', '<a class="previouspostslink" href=', $output);
}
add_filter( 'next_post_link', 'add_next_post_link_class' );
function add_next_post_link_class($output) {
  return str_replace('<a href=', '<a class="nextpostslink" href=', $output);
}
//reCAPTCHA
function load_recaptcha_js() {
 if (!is_page('contact')){
  wp_deregister_script( 'google-recaptcha' );
 }
}
add_action( 'wp_enqueue_scripts', 'load_recaptcha_js',100 );
?>