<?php
function my_theme_scripts() {
    $theme_uri = get_template_directory_uri();
    wp_enqueue_style('theme-style', get_stylesheet_uri());
    wp_enqueue_script( 'theme-script', $theme_uri . '/js/script.js', array(), '1.0', true );
}

add_action('wp_enqueue_scripts', 'my_theme_scripts');

function my_theme_hero() {
    $heroid = get_queried_object_id();
    return get_post_meta( $heroid, 'Hero') ?:
     '<p>nasza drukarnia oferuje dobry druk oraz szybkość pracy</p>
      <p>zapraszamy!</p>';
}

function my_theme_onas() {
    $onasid = get_queried_object_id();
    return get_post_meta( $onasid, 'Onas') ?:
     '<p>drukarnia z wieloma zaletami, gdzie dbamy o potrzebyklienta</p>
      <p>wystarczy wysłać nam informacje oraz adres a druk będzie uwas najszybciej jak to możliwe</p>';
}