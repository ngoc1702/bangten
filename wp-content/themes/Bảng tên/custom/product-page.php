<?php
/** Product detail layout and widget-managed contact/policy sections. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Icon trong nút Zalo / Gọi: ảnh tải lên, chưa có thì dùng icon mặc định. */
function caia_contact_button_icon( $attachment_id, $fallback_class ) {
	$attachment_id = absint( $attachment_id );
	if ( $attachment_id && wp_attachment_is_image( $attachment_id ) ) {
		return wp_get_attachment_image( $attachment_id, 'medium', false, array( 'class' => 'product-contact__icon', 'alt' => '', 'loading' => 'lazy' ) );
	}
	// Mặc định: icon hỗ trợ (trắng, nền trong suốt) nằm trong theme; chọn ảnh khác trong widget để thay.
	return '<img class="product-contact__icon" src="' . esc_url( get_stylesheet_directory_uri() . '/images/icon-support.webp' ) . '" alt="" width="24" height="24" loading="lazy">';
}

class Caia_Product_Contact_Widget extends WP_Widget {
	public function __construct() {
		parent::__construct( 'caia_product_contact', 'Liên hệ sản phẩm', array( 'description' => 'Thay số điện thoại gọi và Zalo trên tất cả trang sản phẩm.' ) );
	}

	public function widget( $args, $instance ) {
		$phone = trim( (string) ( $instance['phone'] ?? '' ) );
		$zalo = preg_replace( '/\D/', '', (string) ( $instance['zalo'] ?? '' ) );
		$phone_href = preg_replace( '/[^\d+]/', '', $phone );
		if ( ! $phone_href && ! $zalo ) {
			return;
		}
		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<div class="product-contact__buttons">';
		if ( $zalo ) {
			echo '<a class="product-contact__button product-contact__button--zalo" href="' . esc_url( 'https://zalo.me/' . $zalo ) . '" target="_blank" rel="noopener noreferrer">' . caia_contact_button_icon( $instance['zalo_icon'] ?? 0, 'fa-solid fa-comment-dots' ) . esc_html( ! empty( $instance['zalo_label'] ) ? $instance['zalo_label'] : 'Zalo' ) . '</a>';
		}
		if ( $phone_href ) {
			echo '<a class="product-contact__button product-contact__button--phone" href="' . esc_url( 'tel:' . $phone_href ) . '">' . caia_contact_button_icon( $instance['phone_icon'] ?? 0, 'fa-solid fa-phone' ) . esc_html( ! empty( $instance['phone_label'] ) ? $instance['phone_label'] : $phone ) . '</a>';
		}
		echo '</div>';
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	public function form( $instance ) {
		$fields = array( 'phone' => 'Số điện thoại gọi', 'zalo' => 'Số điện thoại Zalo', 'zalo_label' => 'Chữ nút Zalo', 'phone_label' => 'Chữ nút gọi (để trống dùng số điện thoại)' );
		foreach ( $fields as $key => $label ) {
			$value = $instance[ $key ] ?? ( $key === 'zalo_label' ? 'Zalo' : '' );
			?>
			<p><label for="<?php echo esc_attr( $this->get_field_id( $key ) ); ?>"><?php echo esc_html( $label ); ?></label><input class="widefat" id="<?php echo esc_attr( $this->get_field_id( $key ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( $key ) ); ?>" type="text" value="<?php echo esc_attr( $value ); ?>"></p>
			<?php
		}
		foreach ( array( 'zalo_icon' => 'Icon nút Zalo (ảnh)', 'phone_icon' => 'Icon nút gọi (ảnh)' ) as $key => $label ) {
			$id = absint( $instance[ $key ] ?? 0 );
			?>
			<p class="caia-icon-field"><label><?php echo esc_html( $label ); ?></label><br><span class="caia-icon-preview"><?php if ( $id ) { echo wp_get_attachment_image( $id, 'thumbnail', false, array( 'style' => 'width:44px;height:44px;object-fit:contain;background:#555;border-radius:6px;padding:6px' ) ); } ?></span><input type="hidden" id="<?php echo esc_attr( $this->get_field_id( $key ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( $key ) ); ?>" value="<?php echo esc_attr( $id ?: '' ); ?>"> <button type="button" class="button caia-icon-pick">Chọn ảnh</button> <button type="button" class="button-link caia-icon-clear">Xóa</button></p>
			<?php
		}
	}

	public function update( $new_instance, $old_instance ) {
		$instance = array();
		foreach ( array( 'phone', 'zalo', 'zalo_label', 'phone_label' ) as $key ) {
			$instance[ $key ] = sanitize_text_field( $new_instance[ $key ] ?? '' );
		}
		foreach ( array( 'zalo_icon', 'phone_icon' ) as $key ) {
			$instance[ $key ] = absint( $new_instance[ $key ] ?? 0 );
		}
		return $instance;
	}
}

/** Icon khung hỗ trợ: ảnh tải lên, nếu chưa có thì dùng icon mặc định. */
function caia_support_icon( $attachment_id, $fallback_class ) {
	$attachment_id = absint( $attachment_id );
	if ( $attachment_id && wp_attachment_is_image( $attachment_id ) ) {
		return '<span class="product-support__icon has-image">' . wp_get_attachment_image( $attachment_id, 'medium', false, array( 'alt' => '', 'loading' => 'lazy' ) ) . '</span>';
	}
	return '<span class="product-support__icon"><i class="' . esc_attr( $fallback_class ) . '" aria-hidden="true"></i></span>';
}

add_action( 'admin_enqueue_scripts', function( $hook ) {
	if ( ! in_array( $hook, array( 'widgets.php', 'customize.php' ), true ) ) {
		return;
	}
	wp_enqueue_media();
	wp_add_inline_script( 'media-editor', "jQuery(function($){\n$(document).on('click','.caia-icon-pick',function(e){e.preventDefault();var box=$(this).closest('.caia-icon-field'),frame=wp.media({title:'Chọn icon',multiple:false,library:{type:'image'}});frame.on('select',function(){var a=frame.state().get('selection').first().toJSON();box.find('input[type=hidden]').val(a.id).trigger('change');box.find('.caia-icon-preview').html('<img src=\"'+(a.sizes&&a.sizes.thumbnail?a.sizes.thumbnail.url:a.url)+'\" style=\"width:44px;height:44px;object-fit:contain\">');});frame.open();});\n$(document).on('click','.caia-icon-clear',function(e){e.preventDefault();var box=$(this).closest('.caia-icon-field');box.find('input[type=hidden]').val('').trigger('change');box.find('.caia-icon-preview').empty();});});" );
} );

/** Widget "Hỗ trợ tư vấn": hotline, email, giờ làm việc trong sidebar trang sản phẩm. */
class Caia_Product_Support_Widget extends WP_Widget {
	public function __construct() {
		parent::__construct( 'caia_product_support', 'Hỗ trợ tư vấn (sản phẩm)', array( 'description' => 'Khung hotline, email và giờ làm việc ở sidebar trang sản phẩm.' ) );
	}

	public function widget( $args, $instance ) {
		$title = trim( (string) ( $instance['title'] ?? '' ) ) ?: 'Hỗ trợ tư vấn';
		$phone = trim( (string) ( $instance['phone'] ?? '' ) );
		$email = trim( (string) ( $instance['email'] ?? '' ) );
		$hours = trim( (string) ( $instance['hours'] ?? '' ) );
		$hours_title = trim( (string) ( $instance['hours_title'] ?? '' ) ) ?: 'Thời gian làm việc';
		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<div class="product-support"><h2 class="product-support__title">' . esc_html( $title ) . '</h2>';
		if ( $phone ) {
			$href = preg_replace( '/[^\d+]/', '', $phone );
			echo '<a class="product-support__item" href="' . esc_url( 'tel:' . $href ) . '">' . caia_support_icon( $instance['phone_icon'] ?? 0, 'fa-solid fa-phone-volume' ) . '<span><span class="product-support__label">' . esc_html( ! empty( $instance['phone_label'] ) ? $instance['phone_label'] : 'Hotline' ) . '</span><strong>' . esc_html( $phone ) . '</strong></span></a>';
		}
		if ( $email ) {
			echo '<a class="product-support__item" href="' . esc_url( 'mailto:' . $email ) . '">' . caia_support_icon( $instance['email_icon'] ?? 0, 'fa-regular fa-envelope' ) . '<span><span class="product-support__label">Email</span><strong>' . esc_html( $email ) . '</strong></span></a>';
		}
		if ( $hours ) {
			echo '<div class="product-support__hours"><strong class="product-support__hours-title">' . esc_html( $hours_title ) . '</strong>' . wp_kses_post( nl2br( esc_html( $hours ) ) ) . '</div>';
		}
		echo '</div>';
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	public function form( $instance ) {
		$defaults = array( 'title' => 'Hỗ trợ tư vấn', 'phone_label' => 'Hotline', 'phone' => '', 'email' => '', 'hours_title' => 'Thời gian làm việc', 'hours' => "Sáng: 8h00 - 12h00\nChiều: 13h30 - 17h30" );
		$instance = wp_parse_args( (array) $instance, $defaults );
		$fields = array( 'title' => 'Tiêu đề khung', 'phone_label' => 'Nhãn số điện thoại', 'phone' => 'Số điện thoại', 'email' => 'Email', 'hours_title' => 'Tiêu đề giờ làm việc' );
		foreach ( $fields as $key => $label ) {
			?>
			<p><label for="<?php echo esc_attr( $this->get_field_id( $key ) ); ?>"><?php echo esc_html( $label ); ?></label><input class="widefat" id="<?php echo esc_attr( $this->get_field_id( $key ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( $key ) ); ?>" type="text" value="<?php echo esc_attr( $instance[ $key ] ); ?>"></p>
			<?php
		}
		foreach ( array( 'phone_icon' => 'Icon số điện thoại (ảnh)', 'email_icon' => 'Icon email (ảnh)' ) as $key => $label ) {
			$id = absint( $instance[ $key ] ?? 0 );
			?>
			<p class="caia-icon-field"><label><?php echo esc_html( $label ); ?></label><br><span class="caia-icon-preview"><?php if ( $id ) { echo wp_get_attachment_image( $id, 'thumbnail', false, array( 'style' => 'width:44px;height:44px;object-fit:contain' ) ); } ?></span><input type="hidden" id="<?php echo esc_attr( $this->get_field_id( $key ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( $key ) ); ?>" value="<?php echo esc_attr( $id ?: '' ); ?>"> <button type="button" class="button caia-icon-pick">Chọn ảnh</button> <button type="button" class="button-link caia-icon-clear">Xóa</button></p>
			<?php
		}
		?>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'hours' ) ); ?>">Giờ làm việc (mỗi dòng một ý)</label><textarea class="widefat" rows="3" id="<?php echo esc_attr( $this->get_field_id( 'hours' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'hours' ) ); ?>"><?php echo esc_textarea( $instance['hours'] ); ?></textarea></p>
		<?php
	}

	public function update( $new_instance, $old_instance ) {
		$instance = array();
		foreach ( array( 'title', 'phone_label', 'phone', 'email', 'hours_title' ) as $key ) {
			$instance[ $key ] = sanitize_text_field( $new_instance[ $key ] ?? '' );
		}
		foreach ( array( 'phone_icon', 'email_icon' ) as $key ) {
			$instance[ $key ] = absint( $new_instance[ $key ] ?? 0 );
		}
		$instance['hours'] = sanitize_textarea_field( $new_instance['hours'] ?? '' );
		return $instance;
	}
}

add_action( 'widgets_init', function() {
	register_widget( 'Caia_Product_Contact_Widget' );
	register_widget( 'Caia_Product_Support_Widget' );
	genesis_register_widget_area( array( 'id' => 'product-support', 'name' => 'Sản phẩm — Hỗ trợ tư vấn', 'description' => 'Thêm widget “Hỗ trợ tư vấn (sản phẩm)” để hiện hotline, email, giờ làm việc ở sidebar.' ) );
	genesis_register_widget_area( array( 'id' => 'product-contact', 'name' => 'Sản phẩm — Nút liên hệ', 'description' => 'Thêm widget “Liên hệ sản phẩm” để thay số gọi và Zalo.' ) );
	genesis_register_widget_area( array( 'id' => 'product-commitments', 'name' => 'Sản phẩm — Cam kết & Chính sách', 'description' => 'Mỗi widget Hình ảnh là một thẻ cam kết. Thay ảnh và tiêu đề, kéo thả để đổi thứ tự.' ) );
} );

add_action( 'wp_enqueue_scripts', function() {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	$path = get_stylesheet_directory() . '/assets/css/product.css';
	wp_enqueue_style( 'caia-home-products', get_stylesheet_directory_uri() . '/assets/css/home-products.css', array(), filemtime( get_stylesheet_directory() . '/assets/css/home-products.css' ) );
	wp_enqueue_style( 'caia-product', get_stylesheet_directory_uri() . '/assets/css/product.css', array( 'caia-home-products' ), filemtime( $path ) );
}, 170 );

add_action( 'wp', 'caia_configure_product_detail', 20 );
function caia_configure_product_detail() {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	// Bỏ nút "Chia sẻ" Facebook tự chèn cuối nội dung trên trang sản phẩm.
	global $caia_social;
	if ( isset( $caia_social ) && is_object( $caia_social ) ) {
		remove_filter( 'the_content', array( $caia_social, 'add_native_share_button_at_bottom' ), apply_filters( 'caia_social_share_bottom', 20 ) );
	}
	// Price (or "Liên hệ") sits right under the category line.
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
	add_action( 'woocommerce_single_product_summary', 'caia_render_single_product_title', 5 );
	add_filter( 'woocommerce_gallery_image_size', function() { return 'large'; } );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
	add_action( 'woocommerce_single_product_summary', 'caia_render_single_product_price', 9 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
	remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
	remove_theme_support( 'wc-product-gallery-zoom' );
	add_action( 'woocommerce_before_single_product_summary', 'caia_product_overview_open', 1 );
	add_action( 'woocommerce_after_single_product_summary', 'caia_product_overview_close', 1 );
	add_action( 'woocommerce_single_product_summary', 'caia_product_categories', 8 );
	add_action( 'woocommerce_single_product_summary', 'caia_product_attributes', 26 );
	add_action( 'woocommerce_single_product_summary', 'caia_product_contact', 40 );
	add_action( 'woocommerce_after_single_product_summary', 'caia_product_body_open', 8 );
	add_action( 'woocommerce_after_single_product_summary', 'caia_product_description', 9 );
	add_action( 'woocommerce_after_single_product_summary', 'caia_product_body_close', 9 );
	add_action( 'woocommerce_after_single_product_summary', 'caia_product_related', 20 );
}

/** Mô tả sản phẩm: khung thu gọn được (details) với tiêu đề nền xanh; nội dung dùng kiểu bài tin tức (.single-blog-content). */
add_filter( 'woocommerce_product_tabs', function( $tabs ) {
	unset( $tabs['description'] );
	return $tabs;
}, 98 );

function caia_product_description() {
	global $post;
	if ( ! $post || trim( (string) $post->post_content ) === '' ) {
		return;
	}
	echo '<details class="product-accordion" open><summary class="product-accordion__title">Mô tả sản phẩm</summary>';
	echo '<div class="product-accordion__body single-blog-content product-description" itemprop="description">';
	the_content();
	echo '</div></details>';
}

function caia_product_overview_open() { echo '<div class="product-overview">'; }
function caia_product_overview_close() { echo '</div>'; }

function caia_product_categories() {
	$categories = wc_get_product_category_list( get_the_ID(), ', ' );
	if ( $categories ) {
		echo '<p class="product-detail__categories"><strong>Danh mục:</strong> ' . wp_kses_post( $categories ) . '</p>';
	}
}

/** Tên sản phẩm (H1 duy nhất của trang). */
function caia_render_single_product_title() {
	echo '<h1 class="product-detail__title">' . esc_html( get_the_title() ) . '</h1>';
}

/** Giá sản phẩm; chưa nhập giá thì hiện "Liên hệ" màu đỏ. */
function caia_render_single_product_price() {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	echo '<p class="product-detail__price"><span class="product-detail__price-label">Giá:</span> ';
	echo $product->get_price() !== '' ? wp_kses_post( $product->get_price_html() ) : '<span class="product-detail__contact">Liên hệ</span>';
	echo '</p>';
}

function caia_product_attributes() {
	global $product;
	if ( $product instanceof WC_Product && ( $product->has_attributes() || $product->has_dimensions() || $product->has_weight() ) ) {
		echo '<div class="product-detail__attributes">';
		wc_display_product_attributes( $product );
		echo '</div>';
	}
}

function caia_product_contact() {
	if ( is_active_sidebar( 'product-contact' ) ) {
		echo '<div class="product-contact-area">';
		dynamic_sidebar( 'product-contact' );
		echo '</div>';
	}
}

function caia_product_section_heading( $title, $eyebrow = 'Sản phẩm' ) {
	if ( $eyebrow ) {
		echo '<p class="product-section__eyebrow">' . esc_html( $eyebrow ) . '</p>';
	}
	echo '<h2 class="product-section__title">' . esc_html( $title ) . '</h2>';
}

/** Hàng dưới ảnh: mô tả (trái) + sidebar hỗ trợ tư vấn & cam kết (phải). */
function caia_product_body_open() { echo '<div class="product-body"><div class="product-body__main">'; }
function caia_product_body_close() {
	echo '</div>';
	if ( is_active_sidebar( 'product-support' ) || is_active_sidebar( 'product-commitments' ) ) {
		echo '<aside class="product-body__side" aria-label="Hỗ trợ và cam kết">';
		if ( is_active_sidebar( 'product-support' ) ) {
			echo '<div class="product-support-area">';
			dynamic_sidebar( 'product-support' );
			echo '</div>';
		}
		if ( is_active_sidebar( 'product-commitments' ) ) {
			echo '<div class="product-commitments"><div class="product-commitments__grid">';
			dynamic_sidebar( 'product-commitments' );
			echo '</div></div>';
		}
		echo '</aside>';
	}
	echo '</div>';
}

// Use the original icon instead of a cropped media thumbnail in policy widgets.
add_filter( 'widget_media_image_instance', function( $instance, $args ) {
	if ( ( $args['id'] ?? '' ) === 'product-commitments' ) {
		$instance['size'] = 'full';
		$instance['image_classes'] = trim( ( $instance['image_classes'] ?? '' ) . ' product-commitments__icon' );
	}
	return $instance;
}, 10, 2 );

add_filter( 'wp_get_attachment_image_attributes', function( $attributes ) {
	if ( in_array( 'product-commitments__icon', explode( ' ', $attributes['class'] ?? '' ), true ) ) {
		// Keep later content filters from restoring lower-resolution thumbnail candidates.
		$attributes['srcset'] = $attributes['src'];
		unset( $attributes['sizes'] );
	}
	return $attributes;
} );

function caia_product_related() {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$current_id = $product->get_id();
	$items = array_filter( array_map( 'wc_get_product', wc_get_related_products( $current_id, 6 ) ), function( $item ) use ( $current_id ) {
		return $item instanceof WC_Product && $item->get_id() !== $current_id && $item->get_status() === 'publish' && $item->is_visible();
	} );
	$items = array_slice( $items, 0, 6 );
	// Top up with the newest products from the same categories when WooCommerce finds fewer than 4.
	if ( count( $items ) < 6 ) {
		$have  = array_merge( array( $current_id ), array_map( function( $i ) { return $i->get_id(); }, $items ) );
		$extra = wc_get_products( array( 'status' => 'publish', 'visibility' => 'catalog', 'limit' => 6 - count( $items ), 'exclude' => $have, 'category' => wp_list_pluck( wc_get_product_terms( $current_id, 'product_cat' ), 'slug' ), 'orderby' => 'date', 'order' => 'DESC' ) );
		$items = array_merge( array_values( $items ), $extra );
	}
	if ( ! $items ) {
		return;
	}
	echo '<section class="product-related"><header class="product-section__header">';
	caia_product_section_heading( 'Sản phẩm tương tự' );
	echo '</header><div class="product-grid product-grid--5">';
	foreach ( $items as $item ) {
		caia_render_home_product_tile( $item, null );
	}
	echo '</div></section>';
}

/** Shared homepage, related-product and search card. */
function caia_render_product_card( $item, $term = null, $heading_tag = 'h3' ) {
	if ( ! $item instanceof WC_Product ) { return; }
	// $term is kept for existing callers; the card no longer shows the category.
	$heading_tag = $heading_tag === 'h2' ? 'h2' : 'h3';
	?>
	<article class="home-products__card">
		<a class="home-products__image-link" href="<?php echo esc_url( $item->get_permalink() ); ?>" aria-label="<?php echo esc_attr( $item->get_name() ); ?>"><?php echo $item->get_image( 'woocommerce_single', array( 'class' => 'home-products__image', 'loading' => 'lazy' ) ); ?></a>
		<div class="home-products__body">
			<<?php echo $heading_tag; ?> class="home-products__title"><a href="<?php echo esc_url( $item->get_permalink() ); ?>"><?php echo esc_html( $item->get_name() ); ?></a></<?php echo $heading_tag; ?>>
			<p class="home-products__price">
				<?php if ( $item->get_price() !== '' ) : ?>
					<?php echo wp_kses_post( $item->get_price_html() ); ?>
				<?php else : ?>
					<span class="home-products__contact">Liên hệ</span>
				<?php endif; ?>
			</p>
		</div>
	</article>
	<?php
}

add_filter( 'woocommerce_single_product_carousel_options', function( $options ) {
	$options['directionNav'] = true;
	$options['controlNav'] = 'thumbnails';
	$options['slideshow'] = false;
	$options['prevText'] = '<i class="fa-solid fa-chevron-left" aria-hidden="true"></i><span class="screen-reader-text">Ảnh trước</span>';
	$options['nextText'] = '<i class="fa-solid fa-chevron-right" aria-hidden="true"></i><span class="screen-reader-text">Ảnh tiếp theo</span>';
	return $options;
} );

add_filter( 'woocommerce_short_description', function( $content ) {
	return function_exists( 'is_product' ) && is_product() ? force_balance_tags( $content ) : $content;
}, 20 );

add_filter( 'woocommerce_single_product_zoom_enabled', '__return_false' );
