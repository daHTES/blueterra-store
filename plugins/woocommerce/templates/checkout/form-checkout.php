<?php
/**
 * Checkout Form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-checkout.php.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.5.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_checkout_form', $checkout );

if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
    echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) );
    return;
}
?>

<form name="checkout" method="post" class="checkout woocommerce-checkout" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data">

    <div class="checkout-columns">
        <div class="checkout-column-1">
            <div class="checkout-block">
                <h3>Особисті дані</h3>
                <?php woocommerce_form_field( 'billing_first_name', array(
                    'type' => 'text',
                    'label' => 'Ім\'я',
                    'required' => true,
                ), $checkout->get_value( 'billing_first_name' ) ); ?>
                <?php woocommerce_form_field( 'billing_phone', array(
                    'type' => 'tel',
                    'label' => 'Телефон',
                    'required' => true,
                ), $checkout->get_value( 'billing_phone' ) ); ?>
            </div>

            <div class="checkout-block">
                <h3>Адреса доставки</h3>
                <?php woocommerce_form_field( 'billing_city', array(
                    'type' => 'text',
                    'label' => 'Місто',
                    'required' => true,
                ), $checkout->get_value( 'billing_city' ) ); ?>
                <?php woocommerce_form_field( 'billing_address_1', array(
                    'type' => 'text',
                    'label' => 'Вулиця',
                    'required' => true,
                ), $checkout->get_value( 'billing_address_1' ) ); ?>
                <?php woocommerce_form_field( 'billing_address_2', array(
                    'type' => 'text',
                    'label' => 'Будинок',
                    'required' => true,
                ), $checkout->get_value( 'billing_address_2' ) ); ?>
                <?php woocommerce_form_field( 'billing_apartment', array(
                    'type' => 'text',
                    'label' => 'Квартира',
                    'required' => false,
                ), $checkout->get_value( 'billing_apartment' ) ); ?>
                <?php woocommerce_form_field( 'billing_entrance', array(
                    'type' => 'text',
                    'label' => 'Під\'їзд',
                    'required' => false,
                ), $checkout->get_value( 'billing_entrance' ) ); ?>
            </div>
        </div>

        <div class="checkout-column-2">
			<div class="checkout-block">
				<h3>Загальна сума</h3>
				<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>
				<div id="order_review" class="woocommerce-checkout-review-order">
					<?php do_action( 'woocommerce_checkout_order_review' ); ?>
				</div>
				<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
			</div>
		</div>
    </div>

</form>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
