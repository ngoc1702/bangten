<?php

// Bật HTML5
add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );

// Thêm ACF Trang chủ Configuration
include('performance.php');
include('section-order.php');
include('acf-trangchu.php');
include('acf-lien-he.php');
include('fluent-contact-form.php');
include('acf-ve-chung-toi.php');
include('acf-tin-tuc.php');
if ( file_exists( __DIR__ . '/acf-san-pham.php' ) ) { include __DIR__ . '/acf-san-pham.php'; }
include('product-page.php');
include('product-category-page.php');
include('product-catalog.php');
include('footer-widgets.php');

/**
 * Site scripts: shared behaviour everywhere, slick only where the homepage sliders live.
 * Both load in the footer so they never block rendering.
 */
add_action( 'wp_enqueue_scripts', 'caia_enqueue_site_scripts' );
function caia_enqueue_site_scripts() {
	$dir  = get_stylesheet_directory();
	$url  = get_stylesheet_directory_uri();
	$deps = array( 'jquery' );

	if ( is_page_template( 'page-trangchu.php' ) || is_page_template( 'page-ve-chung-toi.php' ) ) {
		wp_enqueue_script( 'caia-slick', $url . '/custom/js/slick.js', array( 'jquery' ), filemtime( $dir . '/custom/js/slick.js' ), true );
		$deps[] = 'caia-slick';
	}

	if ( file_exists( $dir . '/assets/js/site.js' ) ) {
		wp_enqueue_script( 'caia-site', $url . '/assets/js/site.js', $deps, filemtime( $dir . '/assets/js/site.js' ), true );
	}
}

/** Re-register the child stylesheet with a file-time version so edits bust the cache. */
add_action( 'wp_enqueue_scripts', 'caia_enqueue_child_style', 100 );
function caia_enqueue_child_style() {
	$path = get_stylesheet_directory() . '/style.css';
	wp_dequeue_style( 'caia' );
	wp_deregister_style( 'caia' );
	wp_enqueue_style( 'caia', get_stylesheet_uri(), array(), filemtime( $path ) );
}

/**
 * The site has no cart or checkout: drop WooCommerce's cart scripts and block styles,
 * and keep its stylesheets only on WooCommerce pages. Hover zoom is disabled, so skip its script too.
 */
// Runs at print time because WooCommerce enqueues some of these after wp_enqueue_scripts.
add_action( 'wp_print_styles', 'caia_trim_woocommerce_assets', 100 );
add_action( 'wp_print_scripts', 'caia_trim_woocommerce_assets', 100 );
add_action( 'wp_print_footer_scripts', 'caia_trim_woocommerce_assets', 1 );
function caia_trim_woocommerce_assets() {
	if ( is_admin() || ! function_exists( 'is_woocommerce' ) ) {
		return;
	}

	// Handles cover both older names and the wc- prefixed ones used since WooCommerce 9.
	$scripts = array( 'wc-add-to-cart', 'wc-cart-fragments', 'zoom', 'wc-zoom' );
	$styles  = array( 'wc-blocks-style' );

	if ( ! ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		$scripts = array_merge( $scripts, array( 'woocommerce', 'jquery-blockui', 'wc-jquery-blockui', 'js-cookie', 'wc-js-cookie', 'sourcebuster-js', 'wc-order-attribution' ) );
		$styles  = array_merge( $styles, array( 'woocommerce-general', 'woocommerce-layout', 'woocommerce-smallscreen', 'woocommerce-inline' ) );
	}

	foreach ( $scripts as $handle ) {
		wp_dequeue_script( $handle );
	}
	foreach ( $styles as $handle ) {
		wp_dequeue_style( $handle );
	}
}

add_action( 'wp_enqueue_scripts', 'caia_enqueue_home_page_style', 120 );
function caia_enqueue_home_page_style() {
	if ( ! is_page_template( 'page-trangchu.php' ) && ! is_page_template( 'page-blog.php' ) && ! is_search() && ! caia_is_product_catalog() && ! ( function_exists( 'is_product' ) && is_product() ) ) {
		return;
	}
	$path = get_stylesheet_directory() . '/assets/css/home.css';
	if ( ! file_exists( $path ) ) {
		return;
	}
	wp_enqueue_style( 'caia-home', get_stylesheet_directory_uri() . '/assets/css/home.css', array( 'caia' ), filemtime( $path ) );
}

// Load shared phone layouts after each page's component styles.
add_action( 'wp_enqueue_scripts', 'caia_enqueue_mobile_styles', 200 );
function caia_enqueue_mobile_styles() {
	$path = get_stylesheet_directory() . '/assets/css/mobile.css';
	if ( ! file_exists( $path ) ) {
		return;
	}
	wp_enqueue_style( 'caia-mobile', get_stylesheet_directory_uri() . '/assets/css/mobile.css', array( 'caia' ), filemtime( $path ) );
}

/** Uploaded banner shared by the FAQ, news and contact templates. */
function caia_home_icon_html() {
	return '<img class="breadcrumb-home" src="' . esc_url( get_stylesheet_directory_uri() . '/images/home.svg' ) . '" width="20" height="20" alt="Trang chủ">';
}

/** Breadcrumb đơn giản (icon nhà » tên trang), dùng thay banner cho các template Tin tức, Liên hệ... */
function caia_render_page_banner( $title, $image_id = 0 ) {
	?>
	<div class="breadcrumb">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Trang chủ"><?php echo caia_home_icon_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		<span class="label" aria-hidden="true">»</span>
		<span class="breadcrumb-current" aria-current="page"><?php echo esc_html( $title ); ?></span>
	</div>
	<?php
}

/** Breadcrumb nhiều cấp: $trail là mảng [ [nhãn, url|''], ... ], mục cuối là trang hiện tại. */
function caia_render_breadcrumb( $trail ) {
	?>
	<nav class="breadcrumb" aria-label="Breadcrumb">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Trang chủ"><?php echo caia_home_icon_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		<?php foreach ( $trail as $i => $crumb ) :
			$is_last = $i === count( $trail ) - 1; ?>
			<span class="label" aria-hidden="true">»</span>
			<?php if ( ! $is_last && ! empty( $crumb[1] ) ) : ?>
				<a class="breadcrumb-link" href="<?php echo esc_url( $crumb[1] ); ?>"><?php echo esc_html( $crumb[0] ); ?></a>
			<?php else : ?>
				<span class="breadcrumb-current"<?php echo $is_last ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $crumb[0] ); ?></span>
			<?php endif; ?>
		<?php endforeach; ?>
	</nav>
	<?php
}

/** Trang Tin tức (template page-blog.php) hoặc trang bài viết mặc định. */
function caia_blog_page_url() {
	$pages = get_posts( array( 'post_type' => 'page', 'meta_key' => '_wp_page_template', 'meta_value' => 'page-blog.php', 'numberposts' => 1, 'fields' => 'ids' ) );
	if ( $pages ) {
		return array( get_the_title( $pages[0] ), get_permalink( $pages[0] ) );
	}
	$posts_page = (int) get_option( 'page_for_posts' );
	return $posts_page ? array( get_the_title( $posts_page ), get_permalink( $posts_page ) ) : array( 'Tin tức', '' );
}

// Breadcrumb ở chi tiết tin tức và chi tiết sản phẩm: khoảng cách từ header tới nội dung luôn bằng các trang khác.
add_action( 'genesis_after_header', function() {
	if ( is_singular( 'product' ) ) {
		$trail = array();
		$shop  = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'shop' ) : 0;
		$trail[] = array( 'Sản phẩm', $shop > 0 ? get_permalink( $shop ) : '' );
		$terms = wc_get_product_terms( get_the_ID(), 'product_cat', array( 'orderby' => 'parent' ) );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$link = get_term_link( $terms[0] );
			$trail[] = array( $terms[0]->name, is_wp_error( $link ) ? '' : $link );
		}
		$trail[] = array( get_the_title(), '' );
		caia_render_breadcrumb( $trail );
	} elseif ( is_singular( 'post' ) ) {
		caia_render_breadcrumb( array( caia_blog_page_url(), array( get_the_title(), '' ) ) );
	}
}, 5 );

add_action( 'wp_enqueue_scripts', 'caia_enqueue_scroll_reveal_assets', 140 );
/**
 * Load subtle scroll reveal effects across the public website.
 */
function caia_enqueue_scroll_reveal_assets() {
	$reveal_css_path = get_stylesheet_directory() . '/assets/css/scroll-reveal.css';
	$reveal_js_path  = get_stylesheet_directory() . '/assets/js/scroll-reveal.js';

	if ( file_exists( $reveal_css_path ) ) {
		wp_enqueue_style(
			'caia-scroll-reveal-style',
			get_stylesheet_directory_uri() . '/assets/css/scroll-reveal.css',
			array( 'caia' ),
			filemtime( $reveal_css_path )
		);
	}

	if ( file_exists( $reveal_js_path ) ) {
		wp_enqueue_script(
			'caia-scroll-reveal',
			get_stylesheet_directory_uri() . '/assets/js/scroll-reveal.js',
			array(),
			filemtime( $reveal_js_path ),
			true
		);
	}
}



//Cho phép upload ảnh định dạng Svg
add_filter('upload_mimes', 'caia_mime_types', 1, 1);
function caia_mime_types($mime_types){  
	$mime_types['svg'] = 'image/svg+xml';
	$mime_types['json'] = 'application/json';
	$mime_types['webp'] = 'image/webp';
	return $mime_types;
}

add_filter( 'wp_check_filetype_and_ext', 'caia_disable_real_mime_check', 10, 4 );
function caia_disable_real_mime_check( $data, $file, $filename, $mimes ) {
	$wp_filetype = wp_check_filetype( $filename, $mimes );
	$ext = $wp_filetype['ext'];
	$type = $wp_filetype['type'];
	$proper_filename = $data['proper_filename'];
	return compact( 'ext', 'type', 'proper_filename' );
}

// Xóa các kích thước mặc định trong Wordpress
add_filter( 'intermediate_image_sizes_advanced', 'prefix_remove_default_images' );
function prefix_remove_default_images( $sizes ){
	unset( $sizes['medium']);
	unset( $sizes['large']);
	unset( $sizes['medium_large']);
	unset( $sizes['1536x1536']);
	unset( $sizes['2048x2048']);
	return $sizes;
}

// Ẩn hiển thị các kích thước ảnh mặc định
add_filter( 'intermediate_image_sizes', function( $sizes ){
    return array_filter( $sizes, function( $val ){
        return 'medium' !== $val && 'medium_large' !== $val && 'large' !== $val && '1536x1536' !== $val && '2048x2048' !== $val;
    });
});

// Đặt kích thước mặc định cho website
if ( 750 !== (int) get_option( 'thumbnail_size_w' ) ) { update_option( 'thumbnail_size_w', 750 ); }
if ( 395 !== (int) get_option( 'thumbnail_size_h' ) ) { update_option( 'thumbnail_size_h', 395 ); }

// Thêm kích thước ảnh sản phẩm
add_image_size('product-image',640,640,true);
add_image_size('product-avatar',300,300,true);

add_filter( 'image_size_names_choose', 'caia_custom_sizes' );
function caia_custom_sizes( $sizes ) {
    return array_merge( $sizes, array(
		'product-image' => __( 'Kích thước 640x640' ),
    ));
}

// Bỏ toàn bộ thẻ H4 khỏi tiêu đề widget
add_filter( 'genesis_register_widget_area_defaults', 'caia_change_all_widget_titles' );
function caia_change_all_widget_titles( $defaults ) { 
	$defaults['before_title'] = '<div class="widget-title widgettitle">';
	$defaults['after_title'] = "</div>";
	return $defaults;
}

// Thêm thẻ đóng mở cho tiêu đề của widget
add_filter( 'widget_title', 'caia_add_html_widget_title' );
function caia_add_html_widget_title( $title ) {	
	$title = str_replace( '[span]', '<span>', $title );
	$title = str_replace( '[/span]', '</span>', $title );	
	return $title;
}


/** Geist is the only web font used (one variable-font request); FontAwesome solid is preloaded because icons appear above the fold. */
add_action( 'wp_head', 'caia_add_font_website', 1 );
function caia_add_font_website() {
	?>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Geist:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">
	<link rel="preload" href="<?php echo esc_url( CHILD_URL . '/assets/fontawesome/webfonts/fa-solid-900.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
	<?php
}

genesis_register_sidebar( 
	array(
		'id'			=> 'header-menusub',
		'name'			=> 'Toàn bộ - Thanh trên header',
	)
);

add_action( 'widgets_init', 'caia_order_header_widget_areas', 100 );
function caia_order_header_widget_areas() {
	if ( ! is_admin() ) {
		return;
	}

	global $wp_registered_sidebars;

	$ordered_sidebars = array();

	foreach ( array( 'header-menusub', 'header-right' ) as $sidebar_id ) {
		if ( isset( $wp_registered_sidebars[ $sidebar_id ] ) ) {
			$ordered_sidebars[ $sidebar_id ] = $wp_registered_sidebars[ $sidebar_id ];
		}
	}

	$wp_registered_sidebars = $ordered_sidebars + $wp_registered_sidebars;
}

function caia_has_header_menusub() {
	return is_active_sidebar( 'header-menusub' );
}

add_filter( 'body_class', function( $classes ) {
	$classes[] = 'caia-header-layout';
	if ( caia_has_header_menusub() ) {
		$classes[] = 'has-header-menusub';
	}

	return $classes;
});

add_action( 'genesis_before_header', function() {
    if ( is_active_sidebar( 'header-menusub' ) ) {
        echo '<div class="header-menusub-widget-area"><div class="wrap">';
        dynamic_sidebar( 'header-menusub' );
        echo '</div></div>';
    }
}, 1 ); 

// Use the saved logo, search and hotline widgets as the middle header row.
remove_action( 'genesis_header', 'genesis_do_header' );
add_action( 'genesis_header', 'caia_render_three_row_header' );
function caia_render_three_row_header() {
	echo '<div class="header-middle"><div class="header-middle-widgets">';
	if ( ! dynamic_sidebar( 'header-right' ) ) {
		do_action( 'genesis_site_title' );
		get_search_form();
	}
	echo '</div></div>';
}

// Make the hotline saved in the Text widget callable without changing its content.
add_filter( 'widget_text_content', 'caia_header_hotline_link', 20, 3 );
function caia_header_hotline_link( $text, $instance, $widget ) {
	$sidebars = wp_get_sidebars_widgets();
	if ( in_array( $widget->id, $sidebars['header-menusub'] ?? array(), true ) && ! preg_match( '~<a\b~i', $text ) && preg_match( '~<p\b[^>]*>\s*(\+?\d[\d\s.()-]{7,}\d)\s*</p>~u', $text, $matches ) ) {
		$phone = preg_replace( '/[^\d+]/', '', $matches[1] );
		return '<a class="header-hotline" href="' . esc_url( 'tel:' . $phone ) . '">' . $text . '</a>';
	}
	if ( ! in_array( $widget->id, $sidebars['header-right'] ?? array(), true ) ) {
		return $text;
	}

	return preg_replace_callback(
		'~(<p\b[^>]*>)\s*(\+?\d[\d\s.()-]{7,}\d)\s*(</p>)~u',
		function( $matches ) {
			$phone = preg_replace( '/[^\d+]/', '', $matches[2] );
			return $matches[1] . '<a href="' . esc_url( 'tel:' . $phone ) . '">' . esc_html( trim( $matches[2] ) ) . '</a>' . $matches[3];
		},
		$text
	);
}

add_action( 'wp_enqueue_scripts', 'caia_enqueue_header_assets', 160 );
function caia_enqueue_header_assets() {
	$path = get_stylesheet_directory() . '/assets/js/header.js';
	wp_enqueue_script( 'caia-header', get_stylesheet_directory_uri() . '/assets/js/header.js', array(), filemtime( $path ), true );
	wp_localize_script( 'caia-header', 'caiaHeader', array( 'searchUrl' => home_url( '/' ) ) );
}

// Measure the real header height as soon as it is parsed, so the first paint does not
// use the 172px CSS fallback (footer header.js runs too late and caused a visible gap).
add_action( 'genesis_after_header', 'caia_inline_header_height', 99 );
function caia_inline_header_height() {
	?>
	<script>(function(){var h=document.querySelector('.site-header'),t=document.querySelector('.header-menusub-widget-area');if(!h)return;var s=document.documentElement.style;s.setProperty('--caia-header-height',Math.ceil(h.getBoundingClientRect().height+(t?t.getBoundingClientRect().height:0))+'px');s.setProperty('--caia-topbar-height',(t?t.offsetHeight:0)+'px');})();</script>
	<?php
}

genesis_register_sidebar(
	array(
		'id'			=> 'content-bfooter',
		'name'			=> 'Toàn bộ - Nội dung trước chân trang',
	)
);

genesis_register_sidebar(
	array(
		'id'			=> 'content-footer',
		'name'			=> 'Toàn bộ - Nội dung chân trang',
	)
);

genesis_register_sidebar(
	array(
		'id'			=> 'content-fix',
		'name'			=> 'Toàn bộ - Nội dung cố định',
	)
);

remove_action('genesis_footer','genesis_do_footer');
add_action('genesis_footer','caia_add_content_footer');
function caia_add_content_footer(){
	if( is_active_sidebar( 'content-footer' ) ){
		dynamic_sidebar( 'content-footer' );
	}
}

add_action('genesis_before_footer','caia_add_content_after_footer2');
function caia_add_content_after_footer2(){
	if( is_active_sidebar( 'content-bfooter' ) ){
		echo '<div class="before_footer section"><div class="wrap"><div class="wrap-section">';
			dynamic_sidebar( 'content-bfooter' );
		echo '</div></div></div>';
	}
}

add_action('genesis_after_footer','caia_add_content_fix');
function caia_add_content_fix(){
	if( is_active_sidebar( 'content-fix' ) ){
		// The fixed contact stack includes its own always-visible back-to-top button.
		remove_action( 'genesis_after_footer', 'caia_show_back_to_top' );
		echo '<div class="content-fix">';
			dynamic_sidebar( 'content-fix' );
			echo '<button type="button" class="content-fix__top" aria-label="Lên đầu trang" title="Lên đầu trang"><span aria-hidden="true"></span></button>';
		echo '</div>';
	}
}


add_action( 'genesis_before', function() {
	// Xóa sidebar mặc định của Genesis trước khi render
	remove_action( 'genesis_sidebar', 'genesis_do_sidebar' );
});

add_action( 'genesis_sidebar', function() {

	if ( is_singular( 'post' ) ) {
		genesis_widget_area(
			'sidebar',
			[ 'before' => '<aside class="sidebar primary-sidebar widget-area">', 'after' => '</aside>' ]
		);

	// Các trang khác, trừ sản phẩm
	} elseif ( ! is_singular( 'product' ) ) {
		genesis_widget_area(
			'sidebar',
			[ 'before' => '<aside class="sidebar primary-sidebar widget-area">', 'after' => '</aside>' ]
		);
	}
});

// Chỉnh hiển thị nút Next Page và Previous Page trong phân trang
add_filter ( 'genesis_next_link_text' , 'caia_next_page_link' );
function caia_next_page_link( $text ) {
    return '&#x000BB;';
}

add_filter ( 'genesis_prev_link_text' , 'caia_previous_page_link' );
function caia_previous_page_link( $text ) {
    return '&#x000AB;';
}

// Hiển thị breadcrumb toàn website ngay dưới header. Việc bật/tắt từng loại
// trang vẫn được điều khiển tại Genesis > Theme Settings > Breadcrumbs.
function caia_move_genesis_breadcrumbs_below_header() {
	if ( ! function_exists( 'genesis_do_breadcrumbs' ) ) {
		return;
	}

	remove_action( 'genesis_before_loop', 'genesis_do_breadcrumbs' );
	add_action( 'genesis_after_header', 'genesis_do_breadcrumbs', 5 );
}
add_action( 'wp', 'caia_move_genesis_breadcrumbs_below_header', 20 );

function caia_breadcrumb_body_class( $classes ) {
	if (
		function_exists( 'genesis_breadcrumbs_hidden_on_current_page' ) &&
		function_exists( 'genesis_breadcrumbs_disabled_on_current_page' ) &&
		! genesis_breadcrumbs_hidden_on_current_page() &&
		! genesis_breadcrumbs_disabled_on_current_page()
	) {
		$classes[] = 'caia-breadcrumb-visible';
	}

	return $classes;
}
add_filter( 'body_class', 'caia_breadcrumb_body_class' );

/** Remove the default "You are here:" text from Genesis breadcrumbs. */
function caia_breadcrumb_args( $args ) {
	$args['home'] = caia_home_icon_html();

	if ( isset( $args['labels'] ) && is_array( $args['labels'] ) ) {
		$args['labels']['prefix'] = '';
	}

	return $args;
}
add_filter( 'genesis_breadcrumb_args', 'caia_breadcrumb_args' );

// Tùy biến breadcrumbs trong Genesis
// ✅ Shortcode hiển thị breadcrumb tùy chỉnh
function my_custom_breadcrumb_shortcode() {
    // Thiết lập tham số breadcrumb
    $args = array(
        'home' => '<span class="home">Trang chủ</span>',
        'sep'  => '<span aria-label="breadcrumb separator" class="label"> » </span>',
        'list_sep' => ', ',
        'prefix' => '<div class="breadcrumb" itemscope itemtype="https://schema.org/BreadcrumbList"><div class="wrap"><div class="thanhdieuhuong">',
        'suffix' => '</div></div></div>',
        'heirarchial_attachments' => true,
        'heirarchial_categories'  => true,
        'labels' => array(
            'prefix' => '',
            'author' => '',
            'category' => '',
            'tag' => '',
            'date' => '',
            'search' => '',
            'tax' => '',
            'post_type' => '',
            '404' => '',
        ),
    );

    // Nếu bạn dùng Genesis
    if ( function_exists( 'genesis_breadcrumb' ) ) {
        ob_start();
        genesis_breadcrumb( $args );
        return ob_get_clean();
    }

    // Nếu không có Genesis, bạn có thể thay bằng breadcrumb tĩnh hoặc plugin khác
    return '<div class="breadcrumb"><a href="/">Trang chủ</a> » ...</div>';
}
add_shortcode( 'breadcrumb', 'my_custom_breadcrumb_shortcode' );



// Thiết kế lại form comment
add_filter( 'comment_form_defaults', 'rayno_comment_form_args' );
function rayno_comment_form_args($defaults) {
	global $user_identity, $id;
	$commenter = wp_get_current_commenter();
	$req       = get_option( 'require_name_email' );
	$aria_req  = ( $req ? ' aria-required="true"' : '' );
	$author = '<div class="popup-comment"><div class="box-comment"><span class="close-popup-comment">✕</span><p>Bạn vui lòng điền thêm thông tin!</p><p class="comment-form-author">' .
	          '<input id="author" name="author" type="text" class="author" placeholder="Họ và tên" value="' . esc_attr( $commenter['comment_author'] ) . '" size="30" tabindex="1"' . $aria_req . '/>' .
	          '</p>';
	$email = '<p class="comment-form-email">' .
	         '<input id="email" name="email" type="text" class="email" placeholder="Email" value="' . esc_attr( $commenter['comment_author_email'] ) . '" size="30" tabindex="2"' . $aria_req . ' />' .
	         '</p>';
	$comment_field = '<p class="comment-form-comment">' .
	                 '<textarea id="comment" name="comment" cols="45" rows="8" class="form" tabindex="4" aria-required="true" placeholder="Nội dung bình luận"></textarea>' .
	                 '</p>';
	$args = array(
		'fields' => array(
		'author' => $author,
		'email'  => $email,
		),
		'comment_field'        => $comment_field,
		'title_reply'          => __( 'Bình luận của bạn', 'genesis' ),
		'comment_notes_before' => '',
		'comment_notes_after'  => '',
	);
	$args = wp_parse_args( $args, $defaults );
	return apply_filters( 'raynoblog_comment_form_args', $args, $user_identity, $id, $commenter, $req, $aria_req );
}

// Sửa nút comment
add_filter( 'comment_form_defaults', 'caia_change_submit_comment' );
function caia_change_submit_comment( $defaults ){
    $defaults['label_submit'] = 'Gửi đi';
    return $defaults;
}

// Sửa chữ comment
add_filter( 'genesis_title_comments', 'caia_title_comments' );
function caia_title_comments() {
	echo '';
}

// Thay đổi chữ says
add_filter('comment_author_says_text', 'caia_change_says');
function caia_change_says($args){
	$args = 'đã bình luận';
	return $args;
}

// Sửa thẻ h4 ý kiến của bạn
add_filter( 'comment_form_defaults', 'caia_custom_reply_title' );
function caia_custom_reply_title( $defaults ){
	$defaults['title_reply_before'] = '<p id="reply-title" class="comment-reply-title">';
	$defaults['title_reply_after'] = '</p>';
	return $defaults;
}

// Thêm nút comment
add_action( 'comment_form_logged_in_after', 'additional_fields',1 );
add_action( 'comment_form_after_fields', 'additional_fields',1 );
function additional_fields (){
	if(!is_user_logged_in()){
		echo '<p class="comment-form-phone"><input id="author" name="phone" type="text" size="30" tabindex="4" placeholder="Số điện thoại"/></p>
		<p><input name="actionsubmit" type="hidden" value="1" /><input id="submit-commnent" name="submit-commnent" type="submit" value="Hoàn tất" /></p></div></div>';
	}
}

// Lưu nội dung comment 
add_action( 'comment_post', 'save_comment_meta_data' );
function save_comment_meta_data( $comment_id ) {
	if ( ! empty( $_POST['phone'] ) ) {
		add_comment_meta( $comment_id, 'phone', wp_filter_nohtml_kses( wp_unslash( $_POST['phone'] ) ) );
	}
}

// Add the filter to check if the comment meta data has been filled or not
add_filter( 'preprocess_comment', 'verify_comment_meta_data', 1, 1 );
function verify_comment_meta_data( $commentdata ){
	$commentdata['phone'] = ( ! empty ( $_POST['phone'] ) ) ? sanitize_text_field( $_POST['phone'] ) : false;
	if ( ! $commentdata['phone'] && ! is_admin() ){
		wp_die( __( '<p>Lỗi: Vui lòng điền số điện thoại</p><a href="javascript:history.back()">« Quay lại</a>' ) );
	}	
    return $commentdata;
}

// Thêm nút trong trang quản trị 
add_action( 'add_meta_boxes_comment', 'extend_comment_add_meta_box' );
function extend_comment_add_meta_box() {
    add_meta_box( 'title', __( 'Thông tin số điện thoại khách hàng' ), 'extend_comment_meta_box', 'comment', 'normal', 'high' );
}
 
function extend_comment_meta_box ( $comment ){
    $phone = get_comment_meta( $comment->comment_ID, 'phone', true );
    wp_nonce_field( 'extend_comment_update', 'extend_comment_update', false );
    ?><p><label for="phone"><?php _e( 'Số điện thoại' ); ?></label><input type="text" name="phone" value="<?php echo esc_attr( $phone ); ?>" class="widefat" /></p><?php
}

// Cập nhật khi thay đổi 
add_action( 'edit_comment', 'extend_comment_edit_metafields' );
function extend_comment_edit_metafields( $comment_id ){
    if( ! isset( $_POST['extend_comment_update'] ) || ! wp_verify_nonce( $_POST['extend_comment_update'], 'extend_comment_update' ) ) return;
	if ( ( isset( $_POST['phone'] ) ) && ( $_POST['phone'] != '') ) : 
	$phone = wp_filter_nohtml_kses($_POST['phone']);
	update_comment_meta( $comment_id, 'phone', $phone );
	else :
	delete_comment_meta( $comment_id, 'phone');
	endif;
}

//Thêm cột số điện thoại trong admin
add_filter( 'manage_edit-comments_columns', 'myplugin_comment_columns' );
function myplugin_comment_columns( $columns ){
	return array_merge( $columns, array(
		'phone' => __( 'Số điện thoại' ),
	) );
}

add_filter( 'manage_comments_custom_column', 'myplugin_comment_column', 10, 2 ); 
function myplugin_comment_column( $column, $comment_ID ){
	switch ( $column ) {
		case 'phone':
			if ( $meta = get_comment_meta( $comment_ID, $column , true ) ) {
				echo $meta;
			} else {
				echo '-';
			}
		break;
	}
}

add_action( 'admin_head', 'my_column_width' );
function my_column_width() {
	echo '<style>th#phone{width:15%}</style>';
}

add_action( 'wp_enqueue_scripts', 'add_fontawesome_to_theme' );
function add_fontawesome_to_theme() {
	wp_enqueue_style( 'font-awesome', CHILD_URL . '/assets/fontawesome/css/all.min.css', array(), '6.5.0' );
}

/** Heading ornament URL with a file-time version so a replaced image is never served from browser cache. */
function caia_ornament_url() {
	$file = get_stylesheet_directory() . '/images/img-heading.png';
	return add_query_arg( 'v', file_exists( $file ) ? filemtime( $file ) : 1, get_stylesheet_directory_uri() . '/images/img-heading.png' );
}

// Banner trang chủ dạng slide (nút trước/sau, chấm, tự chuyển).
add_action( 'wp_enqueue_scripts', function() {
	if ( ! is_page_template( 'page-trangchu.php' ) ) {
		return;
	}
	$path = get_stylesheet_directory() . '/assets/js/hero-slider.js';
	wp_enqueue_script( 'caia-hero-slider', get_stylesheet_directory_uri() . '/assets/js/hero-slider.js', array(), file_exists( $path ) ? filemtime( $path ) : null, true );
} );

// Slider đối tác trang chủ.
add_action( 'wp_enqueue_scripts', function() {
	if ( ! is_page_template( 'page-trangchu.php' ) ) {
		return;
	}
	$path = get_stylesheet_directory() . '/assets/js/partners-slider.js';
	wp_enqueue_script( 'caia-partners-slider', get_stylesheet_directory_uri() . '/assets/js/partners-slider.js', array(), file_exists( $path ) ? filemtime( $path ) : null, true );
} );

// Quy trình trang chủ: đường cong chạy theo cuộn trang.
add_action( 'wp_enqueue_scripts', function() {
	if ( ! is_page_template( 'page-trangchu.php' ) ) {
		return;
	}
	$path = get_stylesheet_directory() . '/assets/js/process-scroll.js';
	wp_enqueue_script( 'caia-process-scroll', get_stylesheet_directory_uri() . '/assets/js/process-scroll.js', array(), file_exists( $path ) ? filemtime( $path ) : null, true );
} );

/* Favicon nền trong suốt (PNG trong theme, thay cho ảnh JPG có nền trắng) */
add_filter( 'site_icon_meta_tags', function () {
	$u = get_stylesheet_directory_uri() . '/images/';
	return array(
		'<link rel="icon" href="' . esc_url( $u . 'favicon-32.png' ) . '" sizes="32x32" type="image/png" />',
		'<link rel="icon" href="' . esc_url( $u . 'favicon-192.png' ) . '" sizes="192x192" type="image/png" />',
		'<link rel="apple-touch-icon" href="' . esc_url( $u . 'favicon-180.png' ) . '" />',
		'<meta name="msapplication-TileImage" content="' . esc_url( $u . 'favicon-512.png' ) . '" />',
	);
} );
add_filter( 'get_site_icon_url', function () {
	return get_stylesheet_directory_uri() . '/images/favicon-512.png';
} );

// Card sản phẩm + section "Sản phẩm theo danh mục" trang chủ (CSS dùng chung với danh mục, tìm kiếm, sản phẩm).
add_action( 'wp_enqueue_scripts', function() {
	if ( ! is_page_template( 'page-trangchu.php' ) ) {
		return;
	}
	$dir = get_stylesheet_directory();
	$url = get_stylesheet_directory_uri();
	wp_enqueue_style( 'caia-home-products', $url . '/assets/css/home-products.css', array(), filemtime( $dir . '/assets/css/home-products.css' ) );
}, 130 );

// Chi tiết tin tức / sản phẩm đã có breadcrumb riêng ở trên: tránh hiện trùng breadcrumb của Genesis.
add_action( 'wp', function() {
	if ( is_singular( array( 'post', 'product' ) ) ) {
		remove_action( 'genesis_after_header', 'genesis_do_breadcrumbs', 5 );
	}
}, 30 );

// Sản phẩm theo danh mục trang chủ: slider 2 hàng trên mobile.
add_action( 'wp_enqueue_scripts', function() {
	if ( ! is_page_template( 'page-trangchu.php' ) ) {
		return;
	}
	$path = get_stylesheet_directory() . '/assets/js/home-products-slider.js';
	wp_enqueue_script( 'caia-home-products-slider', get_stylesheet_directory_uri() . '/assets/js/home-products-slider.js', array(), file_exists( $path ) ? filemtime( $path ) : null, true );
} );
