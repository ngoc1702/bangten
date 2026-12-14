<?php
/**
 * ACF fields for the contact page template.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'acf/init', 'caia_register_contact_page_acf_fields' );

/** Danh sách form Fluent Forms để chọn trong CMS. */
function caia_contact_form_choices() {
	global $wpdb;
	$table = $wpdb->prefix . 'fluentform_forms';
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) !== $table ) {
		return array();
	}
	$choices = array();
	foreach ( (array) $wpdb->get_results( "SELECT id, title FROM {$table} WHERE status = 'published' ORDER BY id DESC" ) as $form ) {
		$choices[ (int) $form->id ] = $form->title . ' (ID ' . (int) $form->id . ')';
	}
	return $choices;
}

function caia_register_contact_page_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'   => 'group_caia_contact_page',
			'title' => 'Nội dung trang Liên hệ',
			'fields' => array(
				caia_section_order_field(
					'field_caia_contact_sections_order', 'contact_sections_order',
					array( 'details' => 'Thông tin liên hệ', 'map' => 'Bản đồ' ),
					array( 'field_caia_contact_intro_tab' => 'details', 'field_caia_contact_map_tab' => 'map' )
				),
				array(
					'key'   => 'field_caia_contact_intro_tab',
					'label' => 'Thông tin liên hệ',
					'type'  => 'tab',
				),
				caia_section_toggle_field( 'field_caia_contact_intro_tab' ),
				array(
					'key'           => 'field_caia_contact_eyebrow',
					'label'         => 'Chữ nhỏ phía trên',
					'name'          => 'contact_eyebrow',
					'type'          => 'text',
					'default_value' => 'Liên hệ',
				),
				array(
					'key'           => 'field_caia_contact_title',
					'label'         => 'Tên công ty / tiêu đề',
					'name'          => 'contact_title',
					'type'          => 'text',
				),
				array(
					'key'          => 'field_caia_contact_info_items',
					'label'        => 'Các trường thông tin liên hệ',
					'name'         => 'contact_info_items',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Thêm thông tin',
					'sub_fields'   => array(
						array(
							'key'           => 'field_caia_contact_info_icon',
							'label'         => 'Class icon',
							'name'          => 'icon_class',
							'type'          => 'text',
							'default_value' => 'fa-solid fa-location-dot',
							'instructions'  => 'Ví dụ: fa-solid fa-phone, fa-solid fa-envelope, fa-solid fa-location-dot.',
						),
						array(
							'key'           => 'field_caia_contact_info_image',
							'label'         => 'Ảnh icon (tải lên)',
							'name'          => 'icon_image',
							'type'          => 'image',
							'return_format' => 'id',
							'preview_size'  => 'thumbnail',
							'library'       => 'all',
							'instructions'  => 'Tùy chọn. Nếu tải ảnh lên thì dùng ảnh này thay cho Class icon (nên dùng ảnh vuông, nền trong suốt, PNG hoặc SVG).',
						),
						array(
							'key'      => 'field_caia_contact_info_content',
							'label'    => 'Nội dung',
							'name'     => 'content',
							'type'     => 'textarea',
							'rows'     => 2,
							'required' => 1,
						),
						array(
							'key'          => 'field_caia_contact_info_link',
							'label'        => 'Liên kết (tùy chọn)',
							'name'         => 'link',
							'type'         => 'text',
							'instructions' => 'Nhận tel:0776666722, mailto:email@example.com hoặc đường dẫn Google Maps.',
						),
					),
				),
				array(
					'key'           => 'field_caia_contact_form_id',
					'label'         => 'Form liên hệ (Fluent Forms)',
					'name'          => 'contact_form_id',
					'type'          => 'select',
					'choices'       => caia_contact_form_choices(),
					'allow_null'    => 1,
					'return_format' => 'value',
					'instructions'  => 'Chọn form tạo trong Fluent Forms. Form hiển thị bên phải khối thông tin.',
				),
				array(
					'key'   => 'field_caia_contact_map_tab',
					'label' => 'Bản đồ',
					'type'  => 'tab',
				),
				caia_section_toggle_field( 'field_caia_contact_map_tab' ),
				array(
					'key'          => 'field_caia_contact_map_url',
					'label'        => 'Mã nhúng Google Maps',
					'name'         => 'contact_map_url',
					'type'         => 'textarea',
					'rows'         => 5,
					'instructions' => 'Dán toàn bộ mã <iframe ...></iframe> từ Google Maps hoặc chỉ riêng giá trị src bắt đầu bằng https://www.google.com/maps/embed?...',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'page-lien-he.php',
					),
				),
			),
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'hide_on_screen'        => array( 'the_content' ),
			'active'                => true,
		)
	);
}
