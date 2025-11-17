<?php
/**
 *  Functions and definitions for auxin framework
 *
 * 
 * @package    Auxin
 * @author     averta (c) 2014-2024
 * @link       http://averta.net
 */

/*-----------------------------------------------------------------------------------*/
/*  Add your custom functions here -  We recommend you to use "code-snippets" plugin instead
/*  https://wordpress.org/plugins/code-snippets/
/*-----------------------------------------------------------------------------------*/



/*-----------------------------------------------------------------------------------*/
/*  Init theme framework
/*-----------------------------------------------------------------------------------*/
require( 'auxin/auxin-include/auxin.php' );
/*-----------------------------------------------------------------------------------*/

/**
 * Меняем название табов
 */
add_filter( 'woocommerce_product_tabs', 'woo_rename_tabs', 98 );
function woo_rename_tabs( $tabs ) {

	$tabs['description']['title'] = __( 'Опис' );		// Rename the description tab
	$tabs['reviews']['title'] = __( 'Відгуки' );				// Rename the reviews tab
	$tabs['additional_information']['title'] = __( 'Деталі' );	// Rename the additional information tab

	return $tabs;

}

// Убираем блок "Ship to a different address"
add_filter('woocommerce_cart_needs_shipping_address', '__return_false');

// Убираем поле "Ship to a different address" и его галочку
add_filter('woocommerce_checkout_fields', 'remove_shipping_address_fields');
function remove_shipping_address_fields($fields) {
    unset($fields['shipping']);
    return $fields;
}
