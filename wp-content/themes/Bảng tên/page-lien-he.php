<?php
/**
 * Template Name: Liên hệ ACF
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'genesis_site_layout',
	function() {
		return 'full-width-content';
	},
	100
);

add_filter(
	'body_class',
	function( $classes ) {
		$classes[] = 'page-template-contact';
		return $classes;
	}
);

remove_action( 'genesis_after_header', 'genesis_do_breadcrumbs', 5 );
add_action( 'genesis_after_header', 'caia_render_contact_page_banner', 6 );
remove_action( 'genesis_loop', 'genesis_do_loop' );
add_action( 'genesis_loop', 'caia_render_contact_page' );

function caia_render_contact_page_banner() {
	caia_render_page_banner( get_the_title( get_queried_object_id() ) );
}

function caia_contact_icon_class( $icon_class ) {
	$icon_class = trim( (string) $icon_class );

	return $icon_class ? $icon_class : 'fa-solid fa-circle-info';
}

function caia_contact_map_src( $map_embed ) {
	$map_embed = trim( (string) $map_embed );

	if ( ! $map_embed ) {
		return '';
	}

	if ( preg_match( '/<iframe[^>]+src=["\']([^"\']+)["\']/i', $map_embed, $matches ) ) {
		$map_embed = html_entity_decode( $matches[1], ENT_QUOTES, 'UTF-8' );
	}

	return esc_url( $map_embed );
}

function caia_render_contact_page() {
	if ( ! have_posts() || ! function_exists( 'get_field' ) ) {
		return;
	}

	while ( have_posts() ) {
		the_post();

		$eyebrow     = trim( (string) get_field( 'contact_eyebrow' ) );
		$title       = trim( (string) get_field( 'contact_title' ) );
		$info_items  = get_field( 'contact_info_items' );
		$form_id     = absint( get_field( 'contact_form_id' ) );
		$map_title   = trim( (string) get_field( 'contact_map_title' ) );
		$map_url     = caia_contact_map_src( get_field( 'contact_map_url' ) );
		?>
		<div class="contact-page">
			<div class="wrap contact-page__layout<?php echo $map_url ? '' : ' contact-page__layout--no-map'; ?>">
				<?php $parts = array(); ob_start(); ?>
				<section class="contact-card<?php echo $form_id ? '' : ' contact-card--no-form'; ?>">
					<div class="contact-card__info"<?php echo $title ? ' aria-labelledby="contact-page-title"' : ''; ?>>
						<?php if ( $eyebrow ) : ?><p class="contact-card__eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
						<?php if ( $title ) : ?><h2 id="contact-page-title" class="contact-card__title"><?php echo esc_html( $title ); ?></h2><?php endif; ?>

						<?php if ( is_array( $info_items ) && $info_items ) : ?>
							<ul class="contact-card__list">
								<?php foreach ( $info_items as $item ) : ?>
									<?php
									$icon_image  = isset( $item['icon_image'] ) ? absint( $item['icon_image'] ) : 0;
									$content     = isset( $item['content'] ) ? trim( (string) $item['content'] ) : '';
									$link        = isset( $item['link'] ) ? esc_url( $item['link'], array( 'http', 'https', 'tel', 'mailto' ) ) : '';
									$is_external = (bool) preg_match( '#^https?://#i', $link );
									?>
									<?php if ( $content ) : ?>
										<li class="contact-card__item">
											<?php if ( $icon_image && wp_attachment_is_image( $icon_image ) ) : ?>
												<?php echo wp_get_attachment_image( $icon_image, 'thumbnail', false, array( 'class' => 'contact-card__icon', 'alt' => '', 'aria-hidden' => 'true', 'loading' => 'lazy' ) ); ?>
											<?php else : ?>
												<i class="<?php echo esc_attr( caia_contact_icon_class( isset( $item['icon_class'] ) ? $item['icon_class'] : '' ) ); ?>" aria-hidden="true"></i>
											<?php endif; ?>
											<div>
												<?php if ( $content ) : ?>
													<?php if ( $link ) : ?>
														<a href="<?php echo $link; ?>"<?php if ( $is_external ) : ?> target="_blank" rel="noopener noreferrer"<?php endif; ?>><?php echo nl2br( esc_html( $content ) ); ?></a>
													<?php else : ?>
														<span><?php echo nl2br( esc_html( $content ) ); ?></span>
													<?php endif; ?>
												<?php endif; ?>
											</div>
										</li>
									<?php endif; ?>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>

					<?php if ( $form_id ) : ?>
						<div class="contact-card__form contact-form">
							<?php echo do_shortcode( '[fluentform id="' . $form_id . '"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
					<?php endif; ?>
				</section>
				<?php $parts['details'] = ob_get_clean(); ob_start(); ?>

				<?php if ( $map_url ) : ?>
				<section class="contact-page__map">
					<?php if ( $map_url ) : ?>
						<div class="contact-page__map-frame">
							<iframe src="<?php echo $map_url; ?>" width="1280" height="500" style="width:100%;height:100%;border:0" loading="eager" referrerpolicy="no-referrer-when-downgrade" allowfullscreen title="<?php echo esc_attr( $map_title ? $map_title : 'Bản đồ' ); ?>"></iframe>
						</div>
					<?php endif; ?>
					<script>(function(){var f=document.querySelector('.contact-page__map-frame iframe');if(!f)return;var w=f.offsetWidth,t;window.addEventListener('resize',function(){clearTimeout(t);t=setTimeout(function(){if(Math.abs(f.offsetWidth-w)>40){w=f.offsetWidth;f.src=f.src;}},300);});})();</script>
				</section>
				<?php endif; ?>
				<?php
				$parts['map'] = ob_get_clean();
				// Order comes from dragging the tabs in the CMS.
				$labels = array( 'details' => 'Thông tin liên hệ', 'map' => 'Bản đồ' );
				foreach ( caia_get_section_order( 'contact_sections_order', get_the_ID(), $labels, 'field_caia_contact_sections_order' ) as $part_key ) {
					if ( ! caia_section_visible( 'details' === $part_key ? 'field_caia_contact_intro_tab' : 'field_caia_contact_map_tab' ) ) {
						continue;
					}
					echo $parts[ $part_key ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</div>
		</div>
		<?php
	}
}

genesis();
