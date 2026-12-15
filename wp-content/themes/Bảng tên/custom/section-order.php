<?php
/**
 * Drag & drop ordering of page sections in the CMS.
 *
 * Editors drag the ACF tabs of a page; the order is stored in a hidden repeater
 * and the page template prints its sections in that order.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** @var array[] Tab-order configs registered for the admin script. */
global $caia_section_order_ui;
$caia_section_order_ui = array();

/**
 * On/off switch placed right after a tab: "Hiển thị khối này". Default on.
 *
 * @param string $tab_key ACF key of the tab field the switch belongs to.
 */
function caia_section_toggle_field( $tab_key ) {
	return array(
		'key' => $tab_key . '_show', 'name' => 'show_' . preg_replace( '/^field_caia_/', '', $tab_key ),
		'label' => 'Hiển thị khối này', 'type' => 'true_false', 'ui' => 1, 'default_value' => 1,
		'ui_on_text' => 'Bật', 'ui_off_text' => 'Tắt',
		'instructions' => 'Tắt để ẩn toàn bộ khối này trên website (nội dung vẫn được giữ lại).',
	);
}

/** Whether the section behind a tab is switched on (default: yes). */
function caia_section_visible( $tab_key, $page_id = 0 ) {
	if ( ! function_exists( 'get_field' ) ) {
		return true;
	}
	$value = get_field( $tab_key . '_show', $page_id ?: get_queried_object_id() );
	return ! in_array( $value, array( false, 0, '0' ), true );
}

/**
 * Hidden repeater that stores the order. Put it BEFORE the first tab of the field group.
 *
 * @param string $field_key ACF field key for the repeater.
 * @param string $name      Meta name, e.g. 'home_sections_order'.
 * @param array  $sections  key => label, in default order.
 * @param array  $tabs      tab field key => section key, used to make tabs draggable.
 */
function caia_section_order_field( $field_key, $name, $sections, $tabs ) {
	global $caia_section_order_ui;
	$caia_section_order_ui[] = array( 'field' => $field_key, 'tabs' => $tabs );

	// Pre-fill the list with the default order until it has been saved once.
	add_filter( 'acf/load_value/key=' . $field_key, function ( $value ) use ( $sections, $field_key ) {
		// Bỏ các khối đã xóa / trùng, thêm các khối mới để số hàng luôn khớp số khối hiện có.
		$sub  = $field_key . '_section';
		$all  = array_keys( $sections );
		$seen = array();
		foreach ( (array) $value as $row ) {
			$key = is_array( $row ) ? ( $row[ $sub ] ?? '' ) : '';
			if ( in_array( $key, $all, true ) && ! in_array( $key, $seen, true ) ) {
				$seen[] = $key;
			}
		}
		$rows = array();
		foreach ( array_merge( $seen, array_diff( $all, $seen ) ) as $key ) {
			$rows[] = array( $sub => $key );
		}
		return $rows;
	}, 20 );

	return array(
		'key' => $field_key, 'name' => $name, 'label' => 'Thứ tự các khối', 'type' => 'repeater', 'layout' => 'table',
		'min' => count( $sections ), 'max' => count( $sections ), 'button_label' => '',
		'wrapper' => array( 'class' => 'caia-order-hidden' ),
		'instructions' => 'Kéo thả các tab để đổi thứ tự.',
		'sub_fields' => array(
			array(
				'key' => $field_key . '_section', 'name' => 'section', 'label' => 'Khối',
				'type' => 'select', 'choices' => $sections, 'return_format' => 'value',
			),
		),
	);
}

/**
 * Saved order for a page: unknown/duplicate keys dropped, missing ones appended.
 *
 * @return string[] section keys
 */
function caia_get_section_order( $name, $page_id, $sections, $field_key ) {
	$all   = array_keys( $sections );
	$saved = function_exists( 'get_field' ) ? get_field( $name, $page_id, false ) : array();
	$order = array();
	foreach ( (array) $saved as $row ) {
		$key = is_array( $row ) ? ( $row[ $field_key . '_section' ] ?? '' ) : '';
		if ( in_array( $key, $all, true ) && ! in_array( $key, $order, true ) ) {
			$order[] = $key;
		}
	}
	return array_merge( $order, array_diff( $all, $order ) );
}

add_action( 'acf/input/admin_enqueue_scripts', function () {
	wp_enqueue_script( 'jquery-ui-sortable' );
} );

add_action( 'acf/input/admin_footer', function () {
	global $caia_section_order_ui;
	if ( empty( $caia_section_order_ui ) ) {
		return;
	}
	?>
	<style>
		.caia-order-hidden { display: none !important; }
		.caia-tabs-sortable li:not(.caia-fixed) a.acf-tab-button { cursor: move; }
		.caia-tabs-sortable .ui-sortable-helper { opacity: .8; }
	</style>
	<script>
	(function ($) {
		var configs = <?php echo wp_json_encode( array_values( $caia_section_order_ui ) ); ?>;
		acf.addAction('load', function () {
			configs.forEach(function (cfg) {
				var tabKeys = Object.keys(cfg.tabs);
				var $btns = $('.acf-tab-group a.acf-tab-button').filter(function () {
					return tabKeys.indexOf($(this).attr('data-key')) !== -1;
				});
				if (!$btns.length) { return; }
				var $ul = $btns.first().closest('ul');
				var $field = $('.acf-field[data-key="' + cfg.field + '"]');
				var selects = function () {
					return $field.find('.acf-row:not(.acf-clone) select');
				};
				var tabLis = function () {
					return $ul.children('li').filter(function () {
						return tabKeys.indexOf($(this).find('a.acf-tab-button').attr('data-key')) !== -1;
					});
				};
				var keyOf = function (li) {
					return cfg.tabs[$(li).find('a.acf-tab-button').attr('data-key')];
				};
				// Show tabs in the saved order.
				var saved = selects().map(function () { return $(this).val(); }).get();
				tabLis().sort(function (a, b) {
					return saved.indexOf(keyOf(a)) - saved.indexOf(keyOf(b));
				}).each(function () { $ul.append(this); });
				// Drag tabs, then write the new order back to the hidden list.
				$ul.children('li').not(tabLis()).addClass('caia-fixed');
				$ul.addClass('caia-tabs-sortable').sortable({
					items: '> li:not(.caia-fixed)',
					distance: 6,
					tolerance: 'pointer',
					stop: function () {
						var order = tabLis().map(function () { return keyOf(this); }).get();
						selects().each(function (i) { $(this).val(order[i]).trigger('change'); });
					}
				});
			});
		});
	})(jQuery);
	</script>
	<?php
} );
