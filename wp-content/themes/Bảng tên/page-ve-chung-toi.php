<?php
/**
 * Template Name: Về chúng tôi ACF
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'genesis_site_layout', function() { return 'full-width-content'; }, 100 );
add_filter( 'body_class', function( $classes ) {
	$classes[] = 'page-template-about';
	return $classes;
} );

remove_action( 'genesis_after_header', 'genesis_do_breadcrumbs', 5 );
add_action( 'genesis_after_header', function() {
	caia_render_page_banner( get_the_title( get_queried_object_id() ) );
}, 6 );
remove_action( 'genesis_loop', 'genesis_do_loop' );
add_action( 'genesis_loop', 'caia_render_about_page' );

function caia_render_about_page() {
	if ( ! have_posts() || ! function_exists( 'get_field' ) ) {
		return;
	}
	while ( have_posts() ) {
		the_post();
		$page_id = get_the_ID();
		echo '<div class="about-page">';

		// Giới thiệu: chữ nhỏ, tiêu đề, mô tả, ảnh lớn.
		if ( caia_section_visible( 'field_caia_about_tab_intro', $page_id ) ) {
			$eyebrow  = trim( (string) get_field( 'field_caia_about_intro_eyebrow', $page_id ) );
			$title    = trim( (string) get_field( 'field_caia_about_intro_title', $page_id ) );
			$text     = trim( (string) get_field( 'field_caia_about_intro_text', $page_id ) );
			$image_id = absint( get_field( 'field_caia_about_intro_image', $page_id ) );
			?>
			<section class="about-intro">
				<div class="wrap">
					<header class="about-intro__header">
						<?php if ( $eyebrow ) : ?><p class="about-intro__eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
						<?php if ( $title ) : ?><h1 class="about-intro__title"><?php echo esc_html( $title ); ?></h1><?php endif; ?>
						<?php if ( $text ) : ?><div class="about-intro__text"><?php echo wp_kses_post( wpautop( esc_html( $text ) ) ); ?></div><?php endif; ?>
					</header>
					<?php if ( $image_id && wp_attachment_is_image( $image_id ) ) : ?>
						<figure class="about-intro__media"><?php echo wp_get_attachment_image( $image_id, 'full', false, array( 'loading' => 'eager', 'alt' => $title ) ); ?></figure>
					<?php endif; ?>
				</div>
			</section>
			<?php
		}

		// Sứ mệnh / Tầm nhìn / Giá trị cốt lõi: nền xám, ảnh và chữ xen kẽ.
		if ( caia_section_visible( 'field_caia_about_tab_rows', $page_id ) ) {
			$rows = array_values( array_filter( (array) get_field( 'field_caia_about_rows', $page_id ), function( $row ) {
				return is_array( $row ) && ( trim( (string) ( $row['title'] ?? '' ) ) !== '' || trim( (string) ( $row['text'] ?? '' ) ) !== '' );
			} ) );
			if ( $rows ) {
				?>
				<section class="about-rows">
					<div class="wrap">
						<?php foreach ( $rows as $i => $row ) :
							$img = absint( $row['image'] ?? 0 );
							?>
							<article class="about-row<?php echo $i % 2 ? ' is-reverse' : ''; ?>">
								<div class="about-row__media">
									<?php if ( $img && wp_attachment_is_image( $img ) ) {
										echo wp_get_attachment_image( $img, 'large', false, array( 'loading' => 'lazy', 'alt' => $row['title'] ?? '' ) );
									} else { ?>
										<span class="about-row__placeholder" aria-hidden="true"></span>
									<?php } ?>
								</div>
								<div class="about-row__body">
									<?php if ( ! empty( $row['title'] ) ) : ?><h2 class="about-row__title"><?php echo esc_html( $row['title'] ); ?></h2><?php endif; ?>
									<?php if ( ! empty( $row['text'] ) ) : ?><div class="about-row__text"><?php echo wp_kses_post( $row['text'] ); ?></div><?php endif; ?>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				</section>
				<?php
			}
		}

		// Giá trị cốt lõi: nền trắng, tiêu đề giữa, đoạn giới thiệu, 3 ô (trắng - xanh - ảnh).
		if ( caia_section_visible( 'field_caia_about_tab_values', $page_id ) ) {
			$v_title = trim( (string) get_field( 'field_caia_about_values_title', $page_id ) );
			$v_intro = trim( (string) get_field( 'field_caia_about_values_intro', $page_id ) );
			$cards   = array(
				array( 'title' => trim( (string) get_field( 'field_caia_about_value1_title', $page_id ) ), 'text' => (string) get_field( 'field_caia_about_value1_text', $page_id ), 'class' => 'is-light' ),
				array( 'title' => trim( (string) get_field( 'field_caia_about_value2_title', $page_id ) ), 'text' => (string) get_field( 'field_caia_about_value2_text', $page_id ), 'class' => 'is-primary' ),
			);
			$v_image = absint( get_field( 'field_caia_about_value_image', $page_id ) );
			?>
			<section class="about-values">
				<div class="wrap">
					<?php if ( $v_title ) : ?><h2 class="about-values__title"><?php echo esc_html( $v_title ); ?></h2><?php endif; ?>
					<?php if ( $v_intro ) : ?><div class="about-values__intro"><?php echo wp_kses_post( wpautop( esc_html( $v_intro ) ) ); ?></div><?php endif; ?>
					<div class="about-values__grid">
						<?php foreach ( $cards as $card ) : if ( '' === $card['title'] && '' === trim( wp_strip_all_tags( $card['text'] ) ) ) { continue; } ?>
							<article class="about-values__card <?php echo esc_attr( $card['class'] ); ?>">
								<?php if ( $card['title'] ) : ?><h3 class="about-values__card-title"><?php echo esc_html( $card['title'] ); ?></h3><?php endif; ?>
								<div class="about-values__card-text"><?php echo wp_kses_post( $card['text'] ); ?></div>
							</article>
						<?php endforeach; ?>
						<div class="about-values__media">
							<?php if ( $v_image && wp_attachment_is_image( $v_image ) ) {
								echo wp_get_attachment_image( $v_image, 'large', false, array( 'loading' => 'lazy', 'alt' => $v_title ) );
							} else { ?>
								<span class="about-values__placeholder" aria-hidden="true"></span>
							<?php } ?>
						</div>
					</div>
				</div>
			</section>
			<?php
		}
		echo '</div>';
	}
}

genesis();
