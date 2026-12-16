<?php
/**
 * Homepage CMS and section output, ordered as displayed on the page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Homepage sections in their default order: key => label + render callback.
 */
function caia_home_sections() {
	return array(
		'banner'     => array( 'label' => 'Banner', 'callback' => 'caia_render_home_banner' ),
		'counters'   => array( 'label' => 'Thống kê', 'callback' => 'caia_render_home_counters' ),
		'products'   => array( 'label' => 'Sản phẩm theo danh mục', 'callback' => 'caia_render_home_product_sections' ),
		'process'    => array( 'label' => 'Quy trình', 'callback' => 'caia_render_home_process' ),
		'news'       => array( 'label' => 'Tin tức nổi bật', 'callback' => 'caia_render_home_featured_news' ),
		'reviews'    => array( 'label' => 'Đánh giá khách hàng', 'callback' => 'caia_render_home_reviews' ),
		'partners'   => array( 'label' => 'Đối tác', 'callback' => 'caia_render_home_partners' ),
	);
}

/** Saved order of the homepage sections (see custom/section-order.php). */
function caia_home_sections_order( $page_id ) {
	return caia_get_section_order( 'home_sections_order', $page_id, caia_home_sections(), 'field_caia_home_sections_order' );
}

add_action( 'acf/init', 'caia_register_home_page_fields' );
function caia_register_home_page_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'   => 'group_caia_home_page',
			'title' => 'Nội dung trang chủ',
			'fields' => array(
				caia_section_order_field(
					'field_caia_home_sections_order', 'home_sections_order',
					wp_list_pluck( caia_home_sections(), 'label' ),
					array(
						'field_caia_home_tab_banner'     => 'banner',
						'field_caia_home_tab_counters'   => 'counters',
						'field_caia_home_tab_products'   => 'products',
						'field_caia_home_tab_process'    => 'process',
						'field_caia_home_tab_news'       => 'news',
						'field_caia_home_tab_reviews'    => 'reviews',
						'field_caia_home_tab_partners'   => 'partners',
					)
				),
				array(
					'key' => 'field_caia_home_tab_banner', 'label' => 'Banner', 'type' => 'tab', 'placement' => 'top',
				),
				caia_section_toggle_field( 'field_caia_home_tab_banner' ),
				array(
					'key' => 'field_caia_home_banner_images', 'name' => 'home_banner_images',
					'label' => 'Ảnh banner', 'type' => 'gallery', 'return_format' => 'id',
					'preview_size' => 'medium', 'insert' => 'append', 'library' => 'all',
					'mime_types' => 'jpg,jpeg,png,webp',
					'instructions' => 'Chỉ cần tải ảnh lên và kéo thả để đổi thứ tự. Banner có nút trước/sau, chấm điều hướng và tự chuyển sau 5 giây. Nên dùng ảnh ngang cùng tỷ lệ, ví dụ 1920 × 600px. Để trống để ẩn banner.',
				),
				array(
					'key' => 'field_caia_home_tab_counters', 'label' => 'Thống kê', 'type' => 'tab', 'placement' => 'top',
				),
				caia_section_toggle_field( 'field_caia_home_tab_counters' ),
				array(
					'key' => 'field_caia_home_counters_items', 'name' => 'home_counters_items',
					'label' => 'Các ô thống kê', 'type' => 'repeater', 'layout' => 'block',
					'button_label' => 'Thêm ô thống kê', 'max' => 6,
					'instructions' => 'Hiển thị ngay dưới banner. Mỗi ô gồm icon (ảnh tải lên), con số và mô tả. Kéo thả để đổi thứ tự.',
					'sub_fields' => array(
						array( 'key' => 'field_caia_home_counter_icon', 'name' => 'icon', 'label' => 'Icon (tải lên)', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'thumbnail', 'mime_types' => 'png,svg,webp,jpg,jpeg', 'instructions' => 'Nên dùng ảnh vuông, nền trong suốt (PNG/SVG).' ),
						array( 'key' => 'field_caia_home_counter_number', 'name' => 'number', 'label' => 'Con số', 'type' => 'text', 'placeholder' => '6539+' ),
						array( 'key' => 'field_caia_home_counter_label', 'name' => 'label', 'label' => 'Mô tả', 'type' => 'text', 'placeholder' => 'Đơn hàng hoàn thành' ),
					),
				),
				array(
					'key' => 'field_caia_home_tab_products', 'label' => 'Sản phẩm theo danh mục', 'type' => 'tab', 'placement' => 'top',
				),
				caia_section_toggle_field( 'field_caia_home_tab_products' ),
				array(
					'key' => 'field_caia_home_product_sections', 'name' => 'home_product_sections',
					'label' => 'Các danh mục hiển thị', 'type' => 'repeater', 'layout' => 'block',
					'button_label' => 'Thêm danh mục', 'collapsed' => 'field_caia_home_product_category',
					'instructions' => 'Mỗi hàng tạo một section, hiển thị ngay sau Danh mục sản phẩm. Kéo thả để đổi thứ tự. Tự hiển thị 8 sản phẩm mới nhất của danh mục (4 cột × 2 hàng); nút Xem tất cả dẫn tới trang danh mục. Section chưa có sản phẩm sẽ tự ẩn.',
					'sub_fields' => array(
						array(
							'key' => 'field_caia_home_product_category', 'name' => 'category',
							'label' => 'Danh mục cha', 'type' => 'taxonomy', 'taxonomy' => 'product_cat',
							'field_type' => 'select', 'return_format' => 'id', 'required' => 1,
							'add_term' => 0, 'save_terms' => 0, 'load_terms' => 0,
						),
						array(
							'key' => 'field_caia_home_product_banner', 'name' => 'banner_image',
							'label' => 'Ảnh banner bên phải', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium',
							'instructions' => 'Ảnh dọc, khoảng 640 × 840px. Để trống để dùng ảnh đại diện của danh mục.',
						),
					),
				),
				array(
					'key' => 'field_caia_home_tab_process', 'label' => 'Quy trình', 'type' => 'tab', 'placement' => 'top',
				),
				caia_section_toggle_field( 'field_caia_home_tab_process' ),
				array( 'key' => 'field_caia_home_process_eyebrow', 'name' => 'home_process_eyebrow', 'label' => 'Chữ nhỏ phía trên', 'type' => 'text', 'default_value' => 'Quy trình' ),
				array( 'key' => 'field_caia_home_process_title', 'name' => 'home_process_title', 'label' => 'Tiêu đề section', 'type' => 'text', 'default_value' => 'Quy trình thiết kế sản phẩm' ),
				array( 'key' => 'field_caia_home_process_intro', 'name' => 'home_process_intro', 'label' => 'Mô tả', 'type' => 'textarea', 'rows' => 3, 'default_value' => 'Quy trình thiết kế được xây dựng trên nền tảng đáp ứng mọi yêu cầu của khách hàng về tính thẩm mỹ và chất lượng, với sự kết hợp giữa công nghệ hiện đại và đội ngũ nhân viên giàu kinh nghiệm.' ),
				array(
					'key' => 'field_caia_home_process_steps', 'name' => 'home_process_steps',
					'label' => 'Các bước', 'type' => 'repeater', 'layout' => 'block', 'max' => 5,
					'button_label' => 'Thêm bước', 'collapsed' => 'field_caia_home_process_step_title',
					'instructions' => 'Tối đa 5 bước, số thứ tự tự đánh theo thứ tự kéo thả. Để trống toàn bộ để dùng 5 bước mẫu.',
					'sub_fields' => array(
						array( 'key' => 'field_caia_home_process_step_title', 'name' => 'title', 'label' => 'Tên bước', 'type' => 'text' ),
						array( 'key' => 'field_caia_home_process_step_desc', 'name' => 'desc', 'label' => 'Mô tả ngắn', 'type' => 'textarea', 'rows' => 2 ),
					),
				),
				array(
					'key' => 'field_caia_home_tab_news', 'label' => 'Tin tức nổi bật', 'type' => 'tab', 'placement' => 'top',
				),
				array(
					'key'           => 'field_caia_home_news_enabled',
					'label'         => 'Hiển thị section tin tức nổi bật',
					'name'          => 'home_news_enabled',
					'type'          => 'true_false',
					'default_value' => 1,
					'ui'            => 1,
				),
				array( 'key' => 'field_caia_home_news_eyebrow', 'name' => 'home_news_eyebrow', 'label' => 'Chữ nhỏ phía trên', 'type' => 'text', 'default_value' => 'Tin tức' ),
				array(
					'key'           => 'field_caia_home_news_title',
					'label'         => 'Tiêu đề section',
					'name'          => 'home_news_title',
					'type'          => 'text',
					'default_value' => 'Tin tức nổi bật',
				),
				array(
					'key'           => 'field_caia_home_news_posts',
					'label'         => 'Chọn bài viết nổi bật',
					'name'          => 'home_news_posts',
					'type'          => 'relationship',
					'instructions'  => 'Chọn các bài viết muốn hiển thị. Kéo thả trong cột đã chọn để sắp xếp thứ tự. Slider tự chuyển sau 5 giây khi số bài nhiều hơn số ô đang hiển thị.',
					'post_type'     => array( 'post' ),
					'post_status'   => array( 'publish' ),
					'filters'       => array( 'search', 'taxonomy' ),
					'elements'      => array( 'featured_image' ),
					'return_format' => 'id',
				),
				array(
					'key'           => 'field_caia_home_news_link',
					'label'         => 'Nút xem tất cả bài viết',
					'name'          => 'home_news_link',
					'type'          => 'link',
					'return_format' => 'array',
					'instructions'  => 'Chọn đường dẫn và nhập chữ trên nút. Để trống để dùng trang Blog với nhãn “Xem tất cả bài viết”.',
				),
				array(
					'key' => 'field_caia_home_tab_reviews', 'label' => 'Đánh giá khách hàng', 'type' => 'tab', 'placement' => 'top',
				),
				...caia_home_review_fields(),
				array(
					'key' => 'field_caia_home_tab_partners', 'label' => 'Đối tác', 'type' => 'tab', 'placement' => 'top',
				),
				caia_section_toggle_field( 'field_caia_home_tab_partners' ),
				array( 'key' => 'field_caia_home_partners_eyebrow', 'name' => 'home_partners_eyebrow', 'label' => 'Chữ nhỏ phía trên', 'type' => 'text', 'default_value' => 'Đối tác' ),
				array( 'key' => 'field_caia_home_partners_title', 'name' => 'home_partners_title', 'label' => 'Tiêu đề section', 'type' => 'text', 'default_value' => 'Đối tác đáng tin cậy' ),
				array(
					'key' => 'field_caia_home_partners_images', 'name' => 'home_partners_images',
					'label' => 'Logo đối tác', 'type' => 'gallery', 'return_format' => 'id', 'preview_size' => 'medium',
					'insert' => 'append', 'library' => 'all', 'mime_types' => 'jpg,jpeg,png,webp,svg',
					'instructions' => 'Tải nhiều logo cùng lúc, kéo thả để đổi thứ tự. Mỗi slide hiển thị 12 logo (2 hàng × 6); nhiều hơn 12 logo sẽ tự chia slide và có thanh chuyển slide.',
				),
			),
			'location' => array(
				array(
					array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-trangchu.php' ),
				),
				array(
					array( 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ),
				),
			),
			'position' => 'normal',
			'style'    => 'default',
			'active'   => true,
		)
	);
}

function caia_home_review_fields() {
	return array(
		caia_section_toggle_field( 'field_caia_home_tab_reviews' ),
		array( 'key' => 'field_caia_home_reviews_eyebrow', 'name' => 'home_reviews_eyebrow', 'label' => 'Chữ nhỏ phía trên', 'type' => 'text', 'default_value' => 'Feedback' ),
		array( 'key' => 'field_caia_home_reviews_title', 'name' => 'home_reviews_title', 'label' => 'Tiêu đề section', 'type' => 'text', 'default_value' => 'Khách hàng nói về chúng tôi' ),
		array(
			'key' => 'field_caia_home_reviews_items', 'name' => 'home_reviews_items',
			'label' => 'Danh sách đánh giá', 'type' => 'repeater', 'layout' => 'block',
			'button_label' => 'Thêm đánh giá', 'collapsed' => 'field_caia_home_review_name',
			'instructions' => 'Các đánh giá tự chia thành 3 cột chạy xen kẽ lên/xuống. Kéo thả để đổi thứ tự. Để trống toàn bộ để dùng đánh giá mẫu.',
			'sub_fields' => array(
				array( 'key' => 'field_caia_home_review_name', 'name' => 'name', 'label' => 'Tên khách hàng', 'type' => 'text' ),
				array( 'key' => 'field_caia_home_review_detail', 'name' => 'detail', 'label' => 'Nghề nghiệp / chức danh', 'type' => 'text' ),
				array( 'key' => 'field_caia_home_review_quote', 'name' => 'quote', 'label' => 'Nội dung đánh giá', 'type' => 'textarea', 'rows' => 4 ),
				array( 'key' => 'field_caia_home_review_avatar', 'name' => 'avatar', 'label' => 'Ảnh chân dung', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'thumbnail' ),
				array( 'key' => 'field_caia_home_review_rating', 'name' => 'rating', 'label' => 'Số sao', 'type' => 'number', 'default_value' => 5, 'min' => 1, 'max' => 5, 'step' => 1 ),
			),
		),
	);
}

function caia_render_home_banner( $page_id ) {
	if ( ! function_exists( 'get_field' ) || ! caia_section_visible( 'field_caia_home_tab_banner', $page_id ) ) {
		return;
	}
	$image_ids = array_values( array_unique( array_filter(
		array_map( 'absint', (array) get_field( 'field_caia_home_banner_images', $page_id ) ),
		'wp_attachment_is_image'
	) ) );
	if ( ! $image_ids ) {
		return;
	}
	// Ratio of the first banner image drives the banner height in CSS.
	$first = wp_get_attachment_image_src( $image_ids[0], 'full' );
	$ratio = ( $first && $first[1] && $first[2] ) ? round( $first[1] / $first[2], 4 ) : 2.4;
	?>
	<section class="home-hero" aria-label="Banner trang chủ" style="--hero-ratio: <?php echo esc_attr( $ratio ); ?>;">
		<div class="home-hero__slider">
			<?php foreach ( $image_ids as $index => $image_id ) : ?>
				<div class="home-hero__slide">
					<?php echo wp_get_attachment_image( $image_id, 'full', false, array(
						'class' => 'home-hero__image',
						'loading' => $index === 0 ? 'eager' : 'lazy',
						'fetchpriority' => $index === 0 ? 'high' : 'auto',
						'sizes' => '100vw',
					) ); ?>
				</div>
			<?php endforeach; ?>
		</div>
		<?php if ( count( $image_ids ) > 1 ) : ?>
			<button type="button" class="home-hero__nav home-hero__nav--prev" aria-label="Banner trước"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
			<button type="button" class="home-hero__nav home-hero__nav--next" aria-label="Banner sau"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>
			<div class="home-hero__dots"></div>
		<?php endif; ?>
	</section>
	<?php
}

/** Thống kê: hàng icon tròn + con số + mô tả, hiển thị ngay dưới banner. */
function caia_render_home_counters( $page_id ) {
	if ( ! function_exists( 'get_field' ) || ! caia_section_visible( 'field_caia_home_tab_counters', $page_id ) ) {
		return;
	}
	$items = array_values( array_filter( (array) get_field( 'field_caia_home_counters_items', $page_id ), function( $item ) {
		return is_array( $item ) && trim( (string) ( $item['number'] ?? '' ) ) !== '';
	} ) );
	if ( ! $items ) {
		return;
	}
	?>
	<section class="home-counters" aria-label="Thống kê">
		<ul class="wrap home-counters__grid" role="list">
			<?php foreach ( $items as $item ) : $icon_id = absint( $item['icon'] ?? 0 ); ?>
				<li class="home-counters__item">
					<span class="home-counters__icon" aria-hidden="true">
						<?php if ( $icon_id && wp_attachment_is_image( $icon_id ) ) { echo wp_get_attachment_image( $icon_id, 'full', false, array( 'alt' => '', 'loading' => 'lazy' ) ); } ?>
					</span>
					<strong class="home-counters__number"><?php echo esc_html( $item['number'] ); ?></strong>
					<span class="home-counters__label"><?php echo esc_html( $item['label'] ?? '' ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>
	<?php
}

/** Quy trình: đường cong 5 bước, số kim loại, tiêu đề + mô tả mỗi bước. */
function caia_render_home_process( $page_id ) {
	if ( ! function_exists( 'get_field' ) || ! caia_section_visible( 'field_caia_home_tab_process', $page_id ) ) {
		return;
	}
	$eyebrow = get_field( 'field_caia_home_process_eyebrow', $page_id );
	$title   = get_field( 'field_caia_home_process_title', $page_id );
	$intro   = get_field( 'field_caia_home_process_intro', $page_id );
	$eyebrow = null === $eyebrow || false === $eyebrow ? 'Quy trình' : trim( (string) $eyebrow );
	$title   = null === $title || false === $title ? 'Quy trình thiết kế sản phẩm' : trim( (string) $title );
	$steps   = array_values( array_filter( (array) get_field( 'field_caia_home_process_steps', $page_id ), function( $s ) {
		return is_array( $s ) && trim( (string) ( $s['title'] ?? '' ) ) !== '';
	} ) );
	if ( ! $steps ) {
		$steps = array(
			array( 'title' => 'Tiếp nhận thông tin', 'desc' => 'Xác nhận yêu cầu, chất liệu, số lượng, thời gian hoàn thành.' ),
			array( 'title' => 'Lập báo giá', 'desc' => 'Tính toán chi phí dựa trên yêu cầu và gửi báo giá khách hàng.' ),
			array( 'title' => 'Thiết kế sản phẩm', 'desc' => 'Dựng bản mẫu theo yêu cầu, gửi phê duyệt trước sản xuất.' ),
			array( 'title' => 'Sản xuất', 'desc' => 'Tiến hành in ấn, gia công tem kim loại theo bản thiết kế.' ),
			array( 'title' => 'Giao hàng', 'desc' => 'Kiểm tra chất lượng và vận chuyển tem đến địa chỉ khách hàng.' ),
		);
	}
	$steps = array_slice( $steps, 0, 5 );
	// Tâm các chấm trên đường cong, theo % của khung 1170 × 640.
	$points = array( array( 2.7, 80.3 ), array( 25.6, 60 ), array( 44.1, 44.4 ), array( 63, 28.8 ), array( 79, 7.2 ) );
	?>
	<section class="home-process" aria-label="<?php echo esc_attr( $title ?: 'Quy trình' ); ?>">
		<div class="wrap">
			<div class="home-process__stage">
				<header class="home-process__header">
					<?php if ( $eyebrow ) : ?><p class="home-process__eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
					<?php if ( $title ) : ?><h2 class="home-process__title"><?php echo esc_html( $title ); ?></h2><?php endif; ?>
					<?php if ( $intro ) : ?><p class="home-process__intro"><?php echo esc_html( $intro ); ?></p><?php endif; ?>
				</header>
				<svg class="home-process__curve" viewBox="0 0 1170 640" preserveAspectRatio="none" aria-hidden="true" focusable="false">
					<path class="home-process__path" d="M32 514 C120 545 210 560 270 450 C330 340 390 296 516 284 C640 272 690 250 737 184 C790 100 860 28 924 46" fill="none" stroke="#0b4a8f" stroke-width="4" stroke-linecap="round"/>
				</svg>
				<ol class="home-process__steps">
					<?php foreach ( $steps as $i => $step ) : ?>
						<li class="home-process__step" style="--x: <?php echo esc_attr( $points[ $i ][0] ); ?>%; --y: <?php echo esc_attr( $points[ $i ][1] ); ?>%;">
							<span class="home-process__dot" aria-hidden="true"></span>
							<div class="home-process__body">
								<span class="home-process__num" aria-hidden="true"><?php echo (int) ( $i + 1 ); ?></span>
								<div>
									<h3 class="home-process__step-title"><?php echo esc_html( $step['title'] ); ?></h3>
									<?php if ( ! empty( $step['desc'] ) ) : ?><p class="home-process__step-desc"><?php echo esc_html( $step['desc'] ); ?></p><?php endif; ?>
								</div>
							</div>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
		</div>
	</section>
	<?php
}

/** Đối tác: lưới logo 6 cột × 2 hàng mỗi slide, thanh chuyển slide bên dưới. */
function caia_render_home_partners( $page_id ) {
	if ( ! function_exists( 'get_field' ) || ! caia_section_visible( 'field_caia_home_tab_partners', $page_id ) ) {
		return;
	}
	$images = array_values( array_unique( array_filter( array_map( 'absint', (array) get_field( 'field_caia_home_partners_images', $page_id ) ), 'wp_attachment_is_image' ) ) );
	if ( ! $images ) {
		return;
	}
	$eyebrow = get_field( 'field_caia_home_partners_eyebrow', $page_id );
	$title   = get_field( 'field_caia_home_partners_title', $page_id );
	$eyebrow = ( null === $eyebrow || false === $eyebrow ) ? 'Đối tác' : trim( (string) $eyebrow );
	$title   = ( null === $title || false === $title ) ? 'Đối tác đáng tin cậy' : trim( (string) $title );
	$pages   = array_chunk( $images, 12 );
	?>
	<section class="home-partners" aria-label="<?php echo esc_attr( $title ?: 'Đối tác' ); ?>">
		<div class="wrap">
			<header class="home-partners__header">
				<?php if ( $eyebrow ) : ?><p class="home-partners__eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
				<?php if ( $title ) : ?><h2 class="home-partners__title"><?php echo esc_html( $title ); ?></h2><?php endif; ?>
			</header>
			<div class="home-partners__slider">
				<div class="home-partners__track">
					<?php foreach ( $pages as $page_items ) : ?>
						<ul class="home-partners__page" role="list">
							<?php foreach ( $page_items as $image_id ) : ?>
								<li class="home-partners__item"><?php echo wp_get_attachment_image( $image_id, 'medium', false, array( 'alt' => trim( (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) ), 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endforeach; ?>
				</div>
				<?php if ( count( $pages ) > 1 ) : ?><div class="home-partners__bars" aria-label="Chuyển slide đối tác"></div><?php endif; ?>
			</div>
		</div>
	</section>
	<?php
}

function caia_render_home_product_sections( $page_id ) {
	if ( ! function_exists( 'get_field' ) || ! function_exists( 'wc_get_products' ) || ! caia_section_visible( 'field_caia_home_tab_products', $page_id ) ) {
		return;
	}
	$sections = (array) get_field( 'field_caia_home_product_sections', $page_id );
	foreach ( $sections as $index => $section ) {
		if ( ! is_array( $section ) ) {
			continue;
		}
		$parent = get_term( absint( $section['category'] ?? 0 ), 'product_cat' );
		if ( ! $parent instanceof WP_Term ) {
			continue;
		}
		$url = get_term_link( $parent );
		if ( is_wp_error( $url ) ) {
			continue;
		}
		$limit = 8;
		$args  = array( 'status' => 'publish', 'visibility' => 'catalog', 'limit' => $limit, 'orderby' => 'date', 'order' => 'DESC', 'category' => array( $parent->slug ) );
		if ( get_option( 'woocommerce_hide_out_of_stock_items' ) === 'yes' ) {
			$args['stock_status'] = array( 'instock', 'onbackorder' );
		}
		$products = wc_get_products( $args );
		if ( ! $products ) {
			continue;
		}
		$heading      = $parent->name;
				$banner_btn   = 'Xem tất cả';
		$banner_id    = absint( $section['banner_image'] ?? 0 );
		if ( ! $banner_id ) {
			$banner_id = absint( get_term_meta( $parent->term_id, 'thumbnail_id', true ) );
		}
				$prefix    = 'home-products-' . absint( $page_id ) . '-' . absint( $index );
		?>
		<section class="home-products<?php echo $index % 2 ? ' is-reverse' : ''; ?>" aria-labelledby="<?php echo esc_attr( $prefix . '-heading' ); ?>">
			<?php $decor = get_stylesheet_directory_uri() . '/images/'; ?>
			<span class="home-products__decor home-products__decor--1" aria-hidden="true"><img src="<?php echo esc_url( $decor . 'banner-decor1.png' ); ?>" alt="" loading="lazy"></span>
			<span class="home-products__decor home-products__decor--2" aria-hidden="true"><img src="<?php echo esc_url( $decor . 'hero-decor1.svg' ); ?>" alt="" loading="lazy"></span>
			<span class="home-products__decor home-products__decor--3" aria-hidden="true"><img src="<?php echo esc_url( $decor . 'banner-decor1.png' ); ?>" alt="" loading="lazy"></span>
			<span class="home-products__decor home-products__decor--4" aria-hidden="true"><img src="<?php echo esc_url( $decor . 'hero-decor1.svg' ); ?>" alt="" loading="lazy"></span>
			<div class="wrap">
				<header class="home-products__header">
					<h2 class="home-products__heading" id="<?php echo esc_attr( $prefix . '-heading' ); ?>"><?php echo esc_html( $heading ); ?></h2>
					<a class="home-products__more" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $banner_btn ); ?><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
				</header>
				<div class="home-products__layout">
					<div class="home-products__slider">
						<div class="product-grid">
							<?php foreach ( $products as $product ) : ?>
								<?php caia_render_home_product_tile( $product, $parent ); ?>
							<?php endforeach; ?>
							<?php for ( $i = count( $products ); $i < 8; $i++ ) : // Ô trống giữ đủ 2 hàng để banner luôn cao bằng 2 hàng. ?>
								<div class="home-products__card is-placeholder" aria-hidden="true"><span class="home-products__image-link"></span><div class="home-products__body"><span class="home-products__title">&nbsp;</span><span class="home-products__contact">&nbsp;</span></div></div>
							<?php endfor; ?>
						</div>
					</div>
					<a class="home-products__promo" href="<?php echo esc_url( $url ); ?>">
						<?php if ( $banner_id && wp_attachment_is_image( $banner_id ) ) : ?>
							<?php echo wp_get_attachment_image( $banner_id, 'large', false, array( 'class' => 'home-products__promo-image', 'loading' => 'lazy', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php endif; ?>
						<span class="home-products__promo-body">
							<span class="home-products__button"><?php echo esc_html( $banner_btn ); ?><i class="fa-solid fa-arrow-right home-products__button-icon" aria-hidden="true"></i></span>
						</span>
					</a>
				</div>
			</div>
		</section>
		<?php
	}
}

/** Ô sản phẩm trang chủ: ảnh vuông, nhãn danh mục con, tên sản phẩm. */
function caia_render_home_product_tile( $product, $parent ) {
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$label = '';
	$terms = $parent instanceof WP_Term ? get_the_terms( $product->get_id(), 'product_cat' ) : false;
	if ( $terms && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $t ) {
			if ( (int) $t->term_id !== (int) $parent->term_id && term_is_ancestor_of( $parent->term_id, $t->term_id, 'product_cat' ) ) {
				$label = $t->name;
				break;
			}
		}
	}
	?>
	<article class="home-products__card">
		<a class="home-products__image-link" href="<?php echo esc_url( $product->get_permalink() ); ?>" aria-label="<?php echo esc_attr( $product->get_name() ); ?>"><?php echo $product->get_image( 'medium', array( 'class' => 'home-products__image', 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		<div class="home-products__body">
			<?php if ( $label !== '' ) : ?><span class="home-products__pill"><?php echo esc_html( $label ); ?></span><?php endif; ?>
			<h3 class="home-products__title"><a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
			<span class="home-products__contact">Liên hệ</span>
		</div>
	</article>
	<?php
}

/** Đánh giá khách hàng: 3 cột thẻ trắng trên nền xanh, chạy xen kẽ lên / xuống. */
function caia_render_home_reviews( $page_id ) {
	if ( ! function_exists( 'get_field' ) || ! caia_section_visible( 'field_caia_home_tab_reviews', $page_id ) ) {
		return;
	}
	$items = array_values( array_filter( (array) get_field( 'field_caia_home_reviews_items', $page_id ), function( $item ) {
		return is_array( $item ) && trim( (string) ( $item['quote'] ?? '' ) ) !== '';
	} ) );
	if ( ! $items ) {
		$items = caia_home_review_samples();
	}
	$eyebrow = get_field( 'field_caia_home_reviews_eyebrow', $page_id );
	$title   = get_field( 'field_caia_home_reviews_title', $page_id );
	$eyebrow = ( null === $eyebrow || false === $eyebrow ) ? 'Feedback' : trim( (string) $eyebrow );
	$title   = ( null === $title || false === $title ) ? 'Khách hàng nói về chúng tôi' : trim( (string) $title );

	// Chia đều vào 3 cột; mỗi cột nhân đôi danh sách để vòng lặp liền mạch.
	$columns = array( array(), array(), array() );
	foreach ( $items as $i => $item ) {
		$columns[ $i % 3 ][] = $item;
	}
	$columns = array_values( array_filter( $columns ) );
	?>
	<section class="home-reviews" aria-label="Đánh giá khách hàng">
		<div class="wrap">
			<header class="home-reviews__header">
				<?php if ( $eyebrow ) : ?><p class="home-reviews__eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
				<?php if ( $title ) : ?><h2 class="home-reviews__heading"><?php echo esc_html( $title ); ?></h2><?php endif; ?>
			</header>
			<div class="home-reviews__columns">
				<?php foreach ( $columns as $c => $col_items ) : ?>
					<div class="home-reviews__col <?php echo $c % 2 ? 'is-down' : 'is-up'; ?>" style="--dur: <?php echo esc_attr( max( 18, count( $col_items ) * 9 ) ); ?>s;">
						<div class="home-reviews__track">
							<?php for ( $copy = 0; $copy < 2; $copy++ ) : ?>
								<?php foreach ( $col_items as $item ) :
									$rating = max( 1, min( 5, (int) ( $item['rating'] ?? 5 ) ?: 5 ) );
									$avatar = ! empty( $item['avatar'] ) ? absint( $item['avatar'] ) : 0;
									?>
									<article class="home-reviews__card"<?php echo $copy ? ' aria-hidden="true"' : ''; ?>>
										<div class="home-reviews__stars" aria-label="<?php echo esc_attr( $rating ); ?> sao"><?php echo str_repeat( '<i class="fa-solid fa-star" aria-hidden="true"></i>', $rating ); // phpcs:ignore ?></div>
										<p class="home-reviews__quote"><?php echo nl2br( esc_html( $item['quote'] ) ); ?></p>
										<div class="home-reviews__author">
											<?php if ( $avatar && wp_attachment_is_image( $avatar ) ) : ?>
												<?php echo wp_get_attachment_image( $avatar, 'thumbnail', false, array( 'class' => 'home-reviews__avatar', 'loading' => 'lazy', 'alt' => '' ) ); ?>
											<?php else : ?>
												<span class="home-reviews__avatar home-reviews__avatar--blank" aria-hidden="true"><?php echo esc_html( mb_strtoupper( mb_substr( trim( (string) ( $item['name'] ?? '' ) ), -1 ) ) ); ?></span>
											<?php endif; ?>
											<div>
												<p class="home-reviews__name"><?php echo esc_html( $item['name'] ?? '' ); ?></p>
												<?php if ( ! empty( $item['detail'] ) ) : ?><p class="home-reviews__detail"><?php echo esc_html( $item['detail'] ); ?></p><?php endif; ?>
											</div>
										</div>
									</article>
								<?php endforeach; ?>
							<?php endfor; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
}

function caia_render_home_featured_news( $page_id ) {
	if ( ! function_exists( 'get_field' ) || get_field( 'field_caia_home_news_enabled', $page_id ) === false ) {
		return;
	}

	$post_ids = array_values( array_unique( array_filter( array_map( 'absint', (array) get_field( 'field_caia_home_news_posts', $page_id ) ) ) ) );
	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 4,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	if ( $post_ids ) {
		$args['post__in'] = array_slice( $post_ids, 0, 4 );
		$args['orderby']  = 'post__in';
	}
	// Chưa chọn bài thì lấy 4 bài mới nhất.
	$posts = get_posts( $args );
	if ( ! $posts ) {
		return;
	}

	$eyebrow     = trim( (string) get_field( 'field_caia_home_news_eyebrow', $page_id ) );
	$title       = trim( (string) get_field( 'field_caia_home_news_title', $page_id ) );
	$link        = get_field( 'field_caia_home_news_link', $page_id );
	$news_page   = get_page_by_path( 'tin-tuc' ) ?: get_page_by_path( 'blog' );
	$link_url    = ! empty( $link['url'] ) ? $link['url'] : ( $news_page ? get_permalink( $news_page ) : '' );
	$link_title  = ! empty( $link['title'] ) ? $link['title'] : 'Xem tất cả';
	$link_target = ! empty( $link['target'] ) && $link['target'] === '_blank' ? '_blank' : '_self';
	?>
	<section class="home-news" aria-label="Tin tức nổi bật">
		<div class="wrap home-news__inner">
			<header class="home-news__header">
				<div class="home-news__heading-group">
					<?php if ( $eyebrow ) : ?><p class="home-news__eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
					<?php if ( $title ) : ?><h2 class="home-news__heading"><?php echo esc_html( $title ); ?></h2><?php endif; ?>
				</div>
				<?php if ( $link_url ) : ?>
					<a class="home-news__button" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"<?php echo $link_target === '_blank' ? ' rel="noopener noreferrer"' : ''; ?>><?php echo esc_html( $link_title ); ?><i class="fa-solid fa-arrow-right home-news__button-icon" aria-hidden="true"></i></a>
				<?php endif; ?>
			</header>
			<div class="home-news__grid" aria-label="Các bài viết nổi bật">
				<?php foreach ( $posts as $news_post ) : ?>
					<?php caia_render_news_card( $news_post ); ?>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
}

/** Shared article markup keeps homepage and news-grid cards consistent. */
function caia_render_news_card( $news_post, $heading_tag = 'h3' ) {
	$news_post = get_post( $news_post );
	if ( ! $news_post ) { return; }
	$post_id = $news_post->ID;
	$heading_tag = $heading_tag === 'h2' ? 'h2' : 'h3';
	$excerpt = $news_post->post_excerpt ?: $news_post->post_content;
	$excerpt = wp_trim_words( wp_strip_all_tags( strip_shortcodes( $excerpt ) ), 55, '…' );
	?>
	<article class="home-news__card">
		<a class="home-news__image-link" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" aria-label="<?php echo esc_attr( get_the_title( $post_id ) ); ?>">
			<?php if ( has_post_thumbnail( $post_id ) ) : ?>
				<?php echo get_the_post_thumbnail( $post_id, 'large', array( 'class' => 'home-news__image', 'loading' => 'lazy' ) ); ?>
			<?php else : ?><span class="home-news__image home-news__image--empty" aria-hidden="true"></span><?php endif; ?>
		</a>
		<div class="home-news__body">
			<<?php echo $heading_tag; ?> class="home-news__title"><a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"><?php echo esc_html( get_the_title( $post_id ) ); ?></a></<?php echo $heading_tag; ?>>
			<p class="home-news__date"><i class="fa-regular fa-calendar-days" aria-hidden="true"></i><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $post_id ) ); ?>"><?php echo esc_html( get_the_date( 'd/m/Y', $post_id ) ); ?></time></p>
			<p class="home-news__excerpt"><?php echo esc_html( $excerpt ); ?></p>
		</div>
	</article>
	<?php
}

// TẠM THỜI: tắt bắt buộc của các trường trang chủ để lưu được. Xóa khối này để bật lại.
add_filter( 'acf/load_field', function( $field ) {
	if ( ! empty( $field['key'] ) && 0 === strpos( $field['key'], 'field_caia_home' ) ) {
		$field['required'] = 0;
	}
	return $field;
}, 20 );

/** Đánh giá mẫu (bảng tên, mica, huy chương, huy hiệu, dây đeo thẻ). */
function caia_home_review_samples() {
	return array(
		array( 'name' => 'Anh Minh', 'detail' => 'Chủ doanh nghiệp', 'quote' => 'Bảng tên nhân viên làm rất sắc nét, kim loại bền đẹp, đeo cả năm vẫn không bị xước. Đội ngũ tư vấn nhiệt tình, giao hàng đúng hẹn.' ),
		array( 'name' => 'Chị Lan', 'detail' => 'Trưởng phòng nhân sự', 'quote' => 'Đặt 200 bảng tên mica cho công ty, màu in chuẩn logo, mép cắt gọn gàng. Rất hài lòng với chất lượng và giá thành.' ),
		array( 'name' => 'Anh Hùng', 'detail' => 'Giám đốc sự kiện', 'quote' => 'Huy chương và kỷ niệm chương cho giải chạy được gia công tinh xảo, đúng mẫu thiết kế. Chúng tôi sẽ tiếp tục hợp tác.' ),
		array( 'name' => 'Cô Hương', 'detail' => 'Hiệu trưởng', 'quote' => 'Huy hiệu đoàn và huy hiệu trường làm rất đẹp, màu men tươi và bền. Nhà trường đặt đều đặn mỗi năm.' ),
		array( 'name' => 'Anh Quang', 'detail' => 'Quản lý khách sạn', 'quote' => 'Bảng tên đồng phục của khách sạn sang trọng, nam châm cài chắc chắn và không làm hỏng áo nhân viên.' ),
		array( 'name' => 'Chị Thúy', 'detail' => 'Chủ cửa hàng', 'quote' => 'Dây đeo thẻ in logo sắc nét, dệt mịn, quai chắc chắn. Giao nhanh, đóng gói cẩn thận.' ),
		array( 'name' => 'Anh Duy', 'detail' => 'Trưởng ban tổ chức', 'quote' => 'Làm gấp bộ thẻ đại biểu và huy hiệu cho hội nghị trong 3 ngày mà vẫn đảm bảo chất lượng. Rất chuyên nghiệp.' ),
		array( 'name' => 'Chị Loan', 'detail' => 'Kế toán', 'quote' => 'Tư vấn rõ ràng về chất liệu, báo giá minh bạch, sản phẩm nhận về giống hệt bản thiết kế đã duyệt.' ),
		array( 'name' => 'Anh Hiếu', 'detail' => 'Marketing', 'quote' => 'Bảng mica để bàn và biển hiệu cửa hàng cắt laser sắc nét, màu sắc rất bắt mắt. Giá hợp lý.' ),
	);
}

/**
 * Nội dung mẫu cũ của dự án trước (tượng gỗ, Phật giáo, khí nén...) còn lưu trong CMS: khi mở form, thay bằng
 * nội dung mặc định của website bảng tên để CMS và website luôn hiển thị cùng một dữ liệu. Bấm Cập nhật để lưu.
 */
function caia_is_legacy_home_text( $text ) {
	return (bool) preg_match( '/Bửu Liên|Thọ Lập|Phật giáo|Thờ cúng|bàn thờ|khí nén|máy nén|gỗ trầm|tượng|không gian thờ|nội thất gia đình/iu', (string) $text );
}

foreach ( array(
	'field_caia_home_news_title'        => 'Tin tức nổi bật',
	'field_caia_home_reviews_title'      => 'Khách hàng nói về chúng tôi',
) as $caia_key => $caia_default ) {
	add_filter( 'acf/load_value/key=' . $caia_key, function( $value ) use ( $caia_default ) {
		return caia_is_legacy_home_text( $value ) ? $caia_default : $value;
	} );
}

add_filter( 'acf/load_value/key=field_caia_home_reviews_items', function( $value ) {
	$legacy = empty( $value );
	foreach ( (array) $value as $row ) {
		if ( is_array( $row ) && caia_is_legacy_home_text( ( $row['field_caia_home_review_quote'] ?? '' ) . ( $row['field_caia_home_review_name'] ?? '' ) ) ) {
			$legacy = true;
			break;
		}
	}
	if ( ! $legacy ) {
		return $value;
	}
	$rows = array();
	foreach ( caia_home_review_samples() as $sample ) {
		$rows[] = array(
			'field_caia_home_review_name'   => $sample['name'],
			'field_caia_home_review_detail' => $sample['detail'],
			'field_caia_home_review_quote'  => $sample['quote'],
			'field_caia_home_review_rating' => 5,
		);
	}
	return $rows;
} );
