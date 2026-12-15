<?php
/**
 * Form liên hệ (Fluent Forms): chỉ Họ tên + Số điện thoại bắt buộc (dấu * đỏ),
 * dropdown "Sản phẩm cần tư vấn" lấy từ danh mục sản phẩm cha.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function caia_contact_form_id() {
	return (int) apply_filters( 'caia_contact_form_id', 3 );
}

// Họ tên + SĐT: placeholder rỗng, nhãn có dấu * đỏ được CSS đặt đè lên ô nhập. Email: bỏ bắt buộc.
foreach ( array( 'input_text', 'input_email', 'input_number', 'phone' ) as $caia_el ) {
	add_filter( 'fluentform/rendering_field_data_' . $caia_el, function( $data, $form ) {
		if ( (int) $form->id !== caia_contact_form_id() || empty( $data['attributes']['name'] ) ) {
			return $data;
		}
		$name = $data['attributes']['name'];
		if ( 'email' === $name ) {
			$data['settings']['validation_rules']['required']['value'] = false;
			$data['attributes']['placeholder'] = 'Email';
		} elseif ( in_array( $name, array( 'full_name', 'phone' ), true ) ) {
			$data['attributes']['placeholder'] = ' ';
		}
		return $data;
	}, 10, 2 );
}

// Dropdown sản phẩm: danh mục cha (WooCommerce product_cat), không bắt buộc.
add_filter( 'fluentform/rendering_field_data_select', function( $data, $form ) {
	if ( (int) $form->id !== caia_contact_form_id() || empty( $data['attributes']['name'] ) || 'product' !== $data['attributes']['name'] ) {
		return $data;
	}
	$terms = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => false, 'exclude' => array( (int) get_option( 'default_product_cat' ) ) ) );
	$opts  = array();
	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $t ) {
			$opts[] = array( 'label' => $t->name, 'value' => $t->name, 'calc_value' => '', 'image' => '' );
		}
	}
	if ( $opts ) {
		$data['settings']['advanced_options'] = $opts;
	}
	$data['settings']['placeholder'] = 'Sản phẩm cần tư vấn';
	$data['settings']['validation_rules']['required']['value'] = false;
	return $data;
}, 10, 2 );

// Phía server: bỏ luật bắt buộc của Email và Sản phẩm.
add_filter( 'fluentform/validations', function( $validations, $form ) {
	if ( (int) $form->id !== caia_contact_form_id() || ! is_array( $validations ) ) {
		return $validations;
	}
	foreach ( array( 'email', 'product' ) as $field ) {
		if ( isset( $validations[0][ $field ] ) && is_array( $validations[0][ $field ] ) ) {
			$validations[0][ $field ] = array_values( array_diff( $validations[0][ $field ], array( 'required' ) ) );
		}
		if ( isset( $validations[1][ $field . '.required' ] ) ) {
			unset( $validations[1][ $field . '.required' ] );
		}
	}
	return $validations;
}, 10, 2 );
