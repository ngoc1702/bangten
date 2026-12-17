<?php
/**
 * Template Name: Tin tức ACF
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
add_filter( 'genesis_site_layout', function() { return 'full-width-content'; }, 100 );
add_filter( 'body_class', function( $classes ) { $classes[] = 'caia-news-page'; return $classes; } );
remove_action( 'genesis_after_header', 'genesis_do_breadcrumbs', 5 );
remove_action( 'genesis_loop', 'genesis_do_loop' );
add_action( 'genesis_after_header', 'caia_render_news_page_banner', 6 );
add_action( 'genesis_loop', 'caia_render_news_page' );

function caia_render_news_page_banner() {
	caia_render_page_banner( get_the_title( get_queried_object_id() ) );
}

function caia_render_news_page() {
	if ( ! caia_section_visible( 'field_caia_news_page_tab_categories', get_queried_object_id() ) ) { return; }
	$url = get_permalink( get_queried_object_id() );
	$news_category = get_category_by_slug( 'tin-tuc' );
	$paged = isset( $_GET['trang'] ) && is_scalar( $_GET['trang'] ) ? max( 1, absint( $_GET['trang'] ) ) : max( 1, absint( get_query_var( 'paged' ) ), absint( get_query_var( 'page' ) ) );
	$args = array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 16, 'paged' => $paged, 'ignore_sticky_posts' => true );
	if ( $news_category ) {
		$args['cat'] = $news_category->term_id;
	} else {
		$args['post__in'] = array( 0 );
	}
	$policy_category = get_category_by_slug( 'chinh-sach' );
	if ( $policy_category ) { $args['category__not_in'] = array( $policy_category->term_id ); }
	$query = new WP_Query( $args );
	?>
	<div class="news-page home-news">
		<div class="wrap">
			<?php if ( $query->posts ) : ?>
				<div class="news-page__grid">
					<?php foreach ( $query->posts as $news_post ) { caia_render_news_card( $news_post, 'h2' ); } ?>
				</div>
			<?php else : ?>
				<p class="news-page__empty">Chưa có bài viết trong danh mục này.</p>
			<?php endif; ?>
			<?php
			$base_url = $url;
			$pagination = paginate_links( array(
				'base' => str_replace( '999999999', '%#%', add_query_arg( 'trang', 999999999, $base_url ) ),
				'format' => '', 'current' => $paged, 'total' => $query->max_num_pages,
				'mid_size' => 1, 'prev_text' => 'Trước', 'next_text' => 'Sau',
				'add_args' => array( 'chuyen_muc' => false ),
			) );
			if ( $pagination ) : ?><nav class="news-page__pagination" aria-label="Phân trang bài viết"><?php echo wp_kses_post( $pagination ); ?></nav><?php endif; ?>
		</div>
	</div>
	<?php
}

genesis();
