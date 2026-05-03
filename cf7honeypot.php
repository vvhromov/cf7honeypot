<?php
/*
Plugin Name:    CF7honeypot
Plugin URI:     https://vahro.ru/blog/plugins/honeypot
Description:    Скрытое поле в контактной форме CF7 — honeypot
Author:         vahro
Author URI:     https://vahro.ru/
Version:        1.0.0

cf7honeypot.php

*/

// ========================================================================================================== honeypot start
// Описание - https://vahro.ru/blog/plugins/honeypot

add_action('after_setup_theme', function () {
// after_setup_theme - срабатывает после загрузки functions.php

function cf7_honeypot_form_tag_handler( $tag ) {
    return '<input type="text" name="'.esc_attr( $tag->name ).'" value="" style="display:none!important" autocomplete="off" tabindex="-1" />';
}
// Adding a custom form-tag - https://contactform7.com/2015/01/10/adding-a-custom-form-tag/
// Добавляется тег [honeypot {name-tag}] в CF7
// function contactform7ru_honeypot_form_tag_handler определяет как honeypot будет выводится на веб странице
add_action( 
  'wpcf7_init', 
  function () {
    wpcf7_add_form_tag( 'honeypot', 'cf7_honeypot_form_tag_handler', [ 'name-attr' => true ] );
    } 
);

// Custom validation - https://contactform7.com/2015/03/28/custom-validation/
function cf7_validate_honeypot( $result, $tag ) {
    $name = $tag->name;
    $value = isset( $_POST[$name] ) ? trim( $_POST[$name] ) : '';
    if ( $value !== '' ) {
        $result->invalidate( $tag, "Ошибка: форма заполнена неправильно. Подозрение на спам." );
    }
    return $result;
}
add_filter( 'wpcf7_validate_honeypot', 'cf7_validate_honeypot', 10, 2 );

} );

// ========================================================================================================== honeypot end