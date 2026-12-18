<?php
/**
 * Trang "Về chúng tôi": CMS + dữ liệu mặc định.
 * Giới thiệu (tiêu đề, mô tả, ảnh lớn) → nền xám với các hàng Sứ mệnh / Tầm nhìn / Giá trị cốt lõi xen kẽ ảnh.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Hàng mặc định (Sứ mệnh, Tầm nhìn) khi chưa nhập trong CMS. */
function caia_about_default_rows() {
	return array(
		array(
			'title' => 'Sứ mệnh',
			'text'  => '<p>Mang đến cho khách hàng những sản phẩm bảng tên, huy hiệu, huy chương và dây đeo thẻ có chất lượng cao, thiết kế tinh tế và giá thành hợp lý. Chúng tôi đồng hành cùng doanh nghiệp, trường học và tổ chức trong việc xây dựng hình ảnh chuyên nghiệp.</p>',
		),
		array(
			'title' => 'Tầm nhìn',
			'text'  => '<p>Trở thành đơn vị sản xuất và cung cấp các sản phẩm nhận diện thương hiệu hàng đầu, được khách hàng tin cậy nhờ chất lượng ổn định, đổi mới công nghệ và dịch vụ tận tâm.</p>',
		),
	);
}

add_action( 'acf/init', 'caia_register_about_page_fields' );
function caia_register_about_page_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$location = array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-ve-chung-toi.php' ) ) );
	// Trang có đường dẫn ve-chung-toi tự dùng template này, kể cả khi chưa chọn "Mẫu trang".
	$about = get_page_by_path( 've-chung-toi' );
	if ( $about ) {
		$location[] = array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) $about->ID ) );
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_caia_about_page',
			'title'    => 'Nội dung trang Về chúng tôi',
			'location' => $location,
			'fields'   => array(
				array( 'key' => 'field_caia_about_tab_intro', 'label' => 'Giới thiệu', 'type' => 'tab', 'placement' => 'top' ),
				caia_section_toggle_field( 'field_caia_about_tab_intro' ),
				array( 'key' => 'field_caia_about_intro_eyebrow', 'name' => 'about_intro_eyebrow', 'label' => 'Chữ nhỏ phía trên', 'type' => 'text', 'default_value' => 'Về chúng tôi' ),
				array( 'key' => 'field_caia_about_intro_title', 'name' => 'about_intro_title', 'label' => 'Tên công ty / tiêu đề', 'type' => 'text', 'default_value' => 'Công ty TNHH Đại Thành Victory' ),
				array(
					'key' => 'field_caia_about_intro_text', 'name' => 'about_intro_text', 'label' => 'Mô tả', 'type' => 'wysiwyg', 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0,
					'default_value' => "Công ty TNHH Đại Thành Victory chuyên sản xuất bảng tên, huy hiệu, huy chương, dây đeo thẻ và các sản phẩm nhận diện thương hiệu.\nChất lượng và sự hài lòng của khách hàng là ưu tiên hàng đầu của chúng tôi.",
				),
				array(
					'key' => 'field_caia_about_intro_image', 'name' => 'about_intro_image', 'label' => 'Ảnh lớn bên dưới',
					'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium', 'library' => 'all', 'mime_types' => 'jpg,jpeg,png,webp',
					'instructions' => 'Ảnh ngang hiển thị dưới phần mô tả (khoảng 1000px chiều rộng). Để trống để ẩn.',
				),
				array( 'key' => 'field_caia_about_tab_rows', 'label' => 'Sứ mệnh - Tầm nhìn', 'type' => 'tab', 'placement' => 'top' ),
				caia_section_toggle_field( 'field_caia_about_tab_rows' ),
				array(
					'key' => 'field_caia_about_rows', 'name' => 'about_rows', 'label' => 'Các hàng nội dung',
					'type' => 'repeater', 'layout' => 'block', 'button_label' => 'Thêm hàng', 'collapsed' => 'field_caia_about_row_title',
					'instructions' => 'Hiển thị trên nền xám, ảnh và chữ xen kẽ trái - phải theo thứ tự (hàng 1 ảnh bên trái, hàng 2 ảnh bên phải...). Kéo thả để đổi thứ tự.',
					'sub_fields' => array(
						array( 'key' => 'field_caia_about_row_title', 'name' => 'title', 'label' => 'Tiêu đề', 'type' => 'text' ),
						array( 'key' => 'field_caia_about_row_text', 'name' => 'text', 'label' => 'Nội dung', 'type' => 'wysiwyg', 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0 ),
						array( 'key' => 'field_caia_about_row_image', 'name' => 'image', 'label' => 'Ảnh', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium', 'library' => 'all', 'mime_types' => 'jpg,jpeg,png,webp' ),
					),
				),
				array( 'key' => 'field_caia_about_tab_values', 'label' => 'Giá trị cốt lõi', 'type' => 'tab', 'placement' => 'top' ),
				caia_section_toggle_field( 'field_caia_about_tab_values' ),
				array( 'key' => 'field_caia_about_values_title', 'name' => 'about_values_title', 'label' => 'Tiêu đề', 'type' => 'text', 'default_value' => 'Giá trị cốt lõi' ),
				array(
					'key' => 'field_caia_about_values_intro', 'name' => 'about_values_intro', 'label' => 'Đoạn giới thiệu', 'type' => 'wysiwyg', 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0,
					'default_value' => 'Tại Đại Thành Victory, chúng tôi đặt sự hài lòng của khách hàng làm định hướng trong từng hoạt động. Từ việc lắng nghe nhu cầu, tư vấn chất liệu và mẫu thiết kế đến sản xuất và giao hàng, mỗi bước đều hướng tới trải nghiệm rõ ràng, thuận tiện và chu đáo. Sự tận tâm, tinh thần trách nhiệm và mong muốn không ngừng cải thiện là những giá trị chúng tôi theo đuổi để đồng hành cùng khách hàng.',
				),
				array( 'key' => 'field_caia_about_value1_title', 'name' => 'about_value1_title', 'label' => 'Ô 1 (nền trắng): tiêu đề', 'type' => 'text', 'default_value' => 'Tận tâm với khách hàng' ),
				array(
					'key' => 'field_caia_about_value1_text', 'name' => 'about_value1_text', 'label' => 'Ô 1: nội dung', 'type' => 'wysiwyg', 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0,
					'default_value' => '<p>Lắng nghe từng mong muốn để tư vấn sản phẩm phù hợp với nhu cầu và ngân sách của khách hàng.</p><p>Chúng tôi hướng tới sự hỗ trợ gần gũi, chủ động và chu đáo trong từng lần trao đổi, giúp khách hàng an tâm lựa chọn và sử dụng sản phẩm.</p>',
				),
				array( 'key' => 'field_caia_about_value2_title', 'name' => 'about_value2_title', 'label' => 'Ô 2 (nền xanh): tiêu đề', 'type' => 'text', 'default_value' => 'Chất lượng và uy tín' ),
				array(
					'key' => 'field_caia_about_value2_text', 'name' => 'about_value2_text', 'label' => 'Ô 2: nội dung', 'type' => 'wysiwyg', 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0,
					'default_value' => '<p>Thông tin rõ ràng, báo giá minh bạch và cam kết đúng mẫu thiết kế đã duyệt là nền tảng để xây dựng niềm tin lâu dài.</p><p>Chúng tôi chú trọng từng chi tiết trong quá trình sản xuất, từ chọn chất liệu, gia công đến kiểm tra thành phẩm trước khi giao. Mỗi phản hồi của khách hàng là cơ hội để đội ngũ tiếp tục học hỏi và nâng cao chất lượng phục vụ.</p>',
				),
				array(
					'key' => 'field_caia_about_value_image', 'name' => 'about_value_image', 'label' => 'Ô 3: ảnh', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium', 'library' => 'all', 'mime_types' => 'jpg,jpeg,png,webp',
					'instructions' => 'Ảnh hiển thị ở ô thứ 3 (bên phải). Để trống thì ô ảnh hiện khối màu giữ chỗ.',
				),
			),
			'position' => 'normal',
			'style'    => 'default',
			'active'   => true,
		)
	);
}

// Chưa nhập hàng nào: điền sẵn 3 hàng mẫu để CMS và website hiển thị cùng dữ liệu.
add_filter( 'acf/load_value/key=field_caia_about_rows', function( $value ) {
	if ( ! empty( $value ) ) {
		return $value;
	}
	$rows = array();
	foreach ( caia_about_default_rows() as $row ) {
		$rows[] = array(
			'field_caia_about_row_title' => $row['title'],
			'field_caia_about_row_text'  => $row['text'],
		);
	}
	return $rows;
} );
