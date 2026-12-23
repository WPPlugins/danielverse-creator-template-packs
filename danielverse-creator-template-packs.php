<?php
/**
 * Plugin Name:       DanielVerse Creator Template Packs
 * Plugin URI:        https://profiles.wordpress.org/danielenglish19960118/
 * Description:       58 animated cards, hooks, charts and timelines for creators. Edit in wp-admin, insert with a shortcode, export HTML for OBS or recording.
 * Version:           1.0.1
 * Author:            Daniel Yang
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       danielverse-creator-template-packs
 * Domain Path:       /languages
 * Requires at least: 6.0
 * Requires PHP:      7.4
 *
 * This plugin is free software under the GPL. All 58 templates are fully
 * usable in this plugin; nothing is locked behind a license key or payment.
 * Separate commercial editions for other platforms (Obsidian, Opera,
 * Firefox) are sold by the author and are not required to use this plugin.
 *
 * @package DanielVerseCreatorTemplatePacks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DVCTP_VERSION', '1.0.1' );
define( 'DVCTP_PLUGIN_FILE', __FILE__ );
define( 'DVCTP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'DVCTP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Return the 58-template library.
 *
 * @return array<int,array<string,mixed>>
 */
function dvctp_templates() {
	static $templates = null;
	if ( null === $templates ) {
		$templates = include DVCTP_PLUGIN_DIR . 'includes/templates-data.php';
		if ( ! is_array( $templates ) ) {
			$templates = array();
		}
	}
	return $templates;
}

/**
 * Find one template by id.
 *
 * @param string $id Template id, e.g. "b-hook-contrast".
 * @return array<string,mixed>|null
 */
function dvctp_find_template( $id ) {
	foreach ( dvctp_templates() as $template ) {
		if ( isset( $template['id'] ) && $template['id'] === $id ) {
			return $template;
		}
	}
	return null;
}

/**
 * Register (but do not globally enqueue) front-end and admin assets.
 * The stylesheet is enqueued only on the plugin admin screen and when
 * the shortcode is rendered, so other pages stay untouched.
 */
function dvctp_register_assets() {
	wp_register_style(
		'danielverse-creator-template-packs',
		DVCTP_PLUGIN_URL . 'assets/css/danielverse-creator-template-packs.css',
		array(),
		DVCTP_VERSION
	);
	wp_register_style(
		'danielverse-creator-template-packs-admin',
		DVCTP_PLUGIN_URL . 'assets/css/admin.css',
		array( 'danielverse-creator-template-packs' ),
		DVCTP_VERSION
	);
	wp_register_script(
		'danielverse-creator-template-packs-admin',
		DVCTP_PLUGIN_URL . 'assets/js/admin.js',
		array(),
		DVCTP_VERSION,
		true
	);
}
add_action( 'init', 'dvctp_register_assets' );

/**
 * Sanitize a CSS class token coming from template data.
 *
 * @param string $value    Raw value.
 * @param string $fallback Fallback token.
 * @return string
 */
function dvctp_safe_token( $value, $fallback ) {
	$value = sanitize_key( (string) $value );
	return '' !== $value ? $value : $fallback;
}

/**
 * Render one animated card as escaped HTML.
 *
 * Every user-supplied value is escaped with esc_html()/esc_attr() at
 * output time. No raw HTML from attributes is ever printed.
 *
 * @param array<string,mixed> $template Template definition.
 * @param array<string,mixed> $fields   Merged, sanitized field values.
 * @return string
 */
function dvctp_render_card( $template, $fields ) {
	$type   = isset( $template['type'] ) ? (string) $template['type'] : 'kinetic';
	$anim   = isset( $template['animation'] ) ? (string) $template['animation'] : 'pop';
	$accent = isset( $fields['accent'] ) ? sanitize_hex_color( (string) $fields['accent'] ) : null;
	if ( ! $accent ) {
		$accent = '#f59e0b';
	}
	$title = isset( $fields['title'] ) ? (string) $fields['title'] : '';
	$body  = isset( $fields['body'] ) ? (string) $fields['body'] : '';

	$inner = '';
	switch ( $type ) {
		case 'comparison':
			$inner  = '<div class="ctp-compare">';
			$inner .= '<div class="ctp-side ctp-left"><h4>' . esc_html( $fields['leftTitle'] ?? 'Before' ) . '</h4><p>' . esc_html( $fields['leftBody'] ?? '' ) . '</p></div>';
			$inner .= '<div class="ctp-vs">VS</div>';
			$inner .= '<div class="ctp-side ctp-right"><h4>' . esc_html( $fields['rightTitle'] ?? 'After' ) . '</h4><p>' . esc_html( $fields['rightBody'] ?? '' ) . '</p></div>';
			$inner .= '</div>';
			break;

		case 'steps':
		case 'checklist':
		case 'timeline':
			$inner = '<h3>' . esc_html( $title ) . '</h3><ol class="ctp-list ctp-' . esc_attr( dvctp_safe_token( $type, 'steps' ) ) . '">';
			$items = isset( $fields['items'] ) && is_array( $fields['items'] ) ? $fields['items'] : array();
			foreach ( $items as $i => $item ) {
				$mark   = 'checklist' === $type ? '✓' : (string) ( $i + 1 );
				$delay  = number_format( $i * 0.35, 2, '.', '' );
				$inner .= '<li style="animation-delay:' . esc_attr( $delay ) . 's"><span class="ctp-mark">' . esc_html( $mark ) . '</span>' . esc_html( $item ) . '</li>';
			}
			$inner .= '</ol>';
			break;

		case 'mockup':
			$inner  = '<div class="ctp-mockup"><div class="ctp-mock-bar"><span></span><span></span><span></span><em>' . esc_html( $fields['url'] ?? 'your-product.com' ) . '</em></div>';
			$inner .= '<div class="ctp-mock-body">🖥️ ' . esc_html( $body ) . '<div class="ctp-cursor">↖</div><div class="ctp-callout">' . esc_html( $title ) . '</div></div></div>';
			break;

		case 'progress':
			$percent = isset( $fields['percent'] ) ? max( 0, min( 100, (float) $fields['percent'] ) ) : 0;
			$inner   = '<h3>' . esc_html( $title ) . '</h3>';
			$inner  .= '<div class="ctp-progress"><div style="width:' . esc_attr( (string) $percent ) . '%"></div></div>';
			$inner  .= '<p>' . esc_html( '' !== $body ? $body : $percent . '%' ) . '</p>';
			break;

		case 'article':
			$highlight = isset( $fields['highlight'] ) ? (string) $fields['highlight'] : '';
			if ( '' !== $highlight && false !== strpos( $body, $highlight ) ) {
				$at        = strpos( $body, $highlight );
				$body_html = esc_html( substr( $body, 0, $at ) )
					. '<mark>' . esc_html( $highlight ) . '</mark>'
					. esc_html( substr( $body, $at + strlen( $highlight ) ) );
			} else {
				$body_html = esc_html( $body );
			}
			$inner  = '<div class="ctp-article"><div class="ctp-source">' . esc_html( $fields['source'] ?? '' ) . '</div>';
			$inner .= '<h3>' . esc_html( $title ) . '</h3><p>' . $body_html . '</p></div>';
			break;

		case 'bar':
			$numbers = isset( $fields['numbers'] ) && is_array( $fields['numbers'] ) ? array_map( 'floatval', $fields['numbers'] ) : array();
			$labels  = isset( $fields['labels'] ) && is_array( $fields['labels'] ) ? $fields['labels'] : array();
			$max     = $numbers ? max( max( $numbers ), 1 ) : 1;
			$inner   = '<h3>' . esc_html( $title ) . '</h3><div class="ctp-bars">';
			foreach ( $numbers as $i => $number ) {
				$height = (int) round( $number / $max * 160 );
				$delay  = number_format( $i * 0.15, 2, '.', '' );
				$inner .= '<div class="ctp-bar-wrap"><div class="ctp-bar" style="height:' . esc_attr( (string) $height ) . 'px;animation-delay:' . esc_attr( $delay ) . 's"><span>'
					. esc_html( $number . ( $fields['unit'] ?? '' ) ) . '</span></div><label>'
					. esc_html( $labels[ $i ] ?? '' ) . '</label></div>';
			}
			$inner .= '</div><p>' . esc_html( $body ) . '</p>';
			break;

		case 'line':
			$numbers = isset( $fields['numbers'] ) && is_array( $fields['numbers'] ) ? array_map( 'floatval', $fields['numbers'] ) : array();
			$labels  = isset( $fields['labels'] ) && is_array( $fields['labels'] ) ? $fields['labels'] : array();
			$max     = $numbers ? max( $numbers ) : 1;
			$min     = $numbers ? min( min( $numbers ), 0 ) : 0;
			$points  = array();
			$count   = count( $numbers );
			foreach ( $numbers as $i => $number ) {
				$x        = $count < 2 ? 0 : $i / ( $count - 1 ) * 560 + 20;
				$y        = 180 - ( ( $number - $min ) / ( ( $max - $min ) ? ( $max - $min ) : 1 ) ) * 150;
				$points[] = number_format( $x, 1, '.', '' ) . ',' . number_format( $y, 1, '.', '' );
			}
			$inner  = '<h3>' . esc_html( $title ) . '</h3>';
			$inner .= '<svg class="ctp-line" viewBox="0 0 600 200" preserveAspectRatio="none" aria-hidden="true"><polyline points="' . esc_attr( implode( ' ', $points ) ) . '"/></svg>';
			$inner .= '<div class="ctp-labels">';
			foreach ( $labels as $label ) {
				$inner .= '<span>' . esc_html( $label ) . '</span>';
			}
			$inner .= '</div><p>' . esc_html( $body ) . '</p>';
			break;

		case 'hook':
			$inner = '<div class="ctp-hook"><h2>' . esc_html( $title ) . '</h2><p>' . esc_html( $body ) . '</p></div>';
			break;

		case 'badge':
			$inner = '<div class="ctp-badge"><strong>' . esc_html( $title ) . '</strong><span>' . esc_html( $body ) . '</span></div>';
			break;

		case 'transition':
			$inner = '<div class="ctp-transition"><h2>' . esc_html( $title ) . '</h2><p>' . esc_html( $body ) . '</p></div>';
			break;

		default: // kinetic
			$chars = '';
			$split = preg_split( '//u', $title, -1, PREG_SPLIT_NO_EMPTY );
			if ( is_array( $split ) ) {
				foreach ( $split as $i => $char ) {
					$delay  = number_format( $i * 0.06, 2, '.', '' );
					$chars .= '<span style="animation-delay:' . esc_attr( $delay ) . 's">' . esc_html( $char ) . '</span>';
				}
			}
			$inner  = '<div class="ctp-kinetic"><h2>' . $chars . '</h2><p>' . esc_html( $body ) . '</p>';
			$inner .= '<small>' . esc_html__( '🔊 Sound placeholder', 'danielverse-creator-template-packs' ) . '</small></div>';
			break;
	}

	return '<div class="ctp-card ctp-type-' . esc_attr( dvctp_safe_token( $type, 'kinetic' ) )
		. ' ctp-anim-' . esc_attr( dvctp_safe_token( $anim, 'pop' ) )
		. '" style="--ctp-accent:' . esc_attr( $accent ) . '">' . $inner . '</div>';
}

/**
 * Shortcode: [dvctp_template id="a-kinetic-word" title="..." body="..."]
 *
 * Attributes:
 *   id         Template id (see the DanielVerse Templates admin screen).
 *   title      Card title.
 *   body       Card body text.
 *   items      List items separated by "|" (steps / checklist / timeline).
 *   numbers    Chart numbers separated by "," (bar / line).
 *   labels     Chart labels separated by "," (bar / line).
 *   accent     Accent color as a hex value, e.g. #f59e0b.
 *   percent    Progress percentage, 0-100 (progress).
 *   unit       Chart unit suffix, e.g. % or k (bar).
 *   source     Source line (article).
 *   highlight  Phrase to highlight inside body (article).
 *   url        Mockup address-bar text (mockup).
 *   left_title / left_body / right_title / right_body (comparison).
 *
 * @param array<string,string>|string $atts Shortcode attributes.
 * @return string
 */
function dvctp_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'id'          => 'a-kinetic-word',
			'title'       => null,
			'body'        => null,
			'items'       => null,
			'numbers'     => null,
			'labels'      => null,
			'accent'      => null,
			'percent'     => null,
			'unit'        => null,
			'source'      => null,
			'highlight'   => null,
			'url'         => null,
			'left_title'  => null,
			'left_body'   => null,
			'right_title' => null,
			'right_body'  => null,
		),
		$atts,
		'dvctp_template'
	);

	$template = dvctp_find_template( sanitize_key( $atts['id'] ) );
	if ( ! $template ) {
		return '<!-- DanielVerse Creator Template Packs: unknown template id -->';
	}

	$fields = isset( $template['fields'] ) && is_array( $template['fields'] ) ? $template['fields'] : array();

	$text_map = array(
		'title'       => 'title',
		'body'        => 'body',
		'accent'      => 'accent',
		'unit'        => 'unit',
		'source'      => 'source',
		'highlight'   => 'highlight',
		'url'         => 'url',
		'left_title'  => 'leftTitle',
		'left_body'   => 'leftBody',
		'right_title' => 'rightTitle',
		'right_body'  => 'rightBody',
	);
	foreach ( $text_map as $attr => $field ) {
		if ( null !== $atts[ $attr ] ) {
			$fields[ $field ] = sanitize_text_field( $atts[ $attr ] );
		}
	}
	if ( null !== $atts['items'] ) {
		$fields['items'] = array_values( array_filter( array_map( 'sanitize_text_field', array_map( 'trim', explode( '|', $atts['items'] ) ) ) ) );
	}
	if ( null !== $atts['labels'] ) {
		$fields['labels'] = array_values( array_filter( array_map( 'sanitize_text_field', array_map( 'trim', explode( ',', $atts['labels'] ) ) ) ) );
	}
	if ( null !== $atts['numbers'] ) {
		$fields['numbers'] = array_values( array_filter( array_map( 'floatval', explode( ',', $atts['numbers'] ) ), 'is_numeric' ) );
	}
	if ( null !== $atts['percent'] ) {
		$fields['percent'] = max( 0, min( 100, (float) $atts['percent'] ) );
	}

	wp_enqueue_style( 'danielverse-creator-template-packs' );
	return dvctp_render_card( $template, $fields );
}
add_shortcode( 'dvctp_template', 'dvctp_shortcode' );

/**
 * Add the admin menu page.
 *
 * Capability is edit_posts (not manage_options) because the screen is a
 * content-creation tool for authors, not a settings screen: it stores no
 * options and changes nothing on the site. It only helps build a
 * shortcode / HTML snippet to paste into a post.
 */
function dvctp_admin_menu() {
	$hook = add_menu_page(
		__( 'DanielVerse Creator Template Packs', 'danielverse-creator-template-packs' ),
		__( 'DanielVerse Templates', 'danielverse-creator-template-packs' ),
		'edit_posts',
		'danielverse-creator-template-packs',
		'dvctp_render_admin_page',
		'dashicons-format-video',
		58
	);
	if ( $hook ) {
		add_action( 'load-' . $hook, 'dvctp_enqueue_admin_assets' );
	}
}
add_action( 'admin_menu', 'dvctp_admin_menu' );

/**
 * Enqueue admin assets only on the plugin screen.
 */
function dvctp_enqueue_admin_assets() {
	wp_enqueue_style( 'danielverse-creator-template-packs-admin' );
	wp_enqueue_script( 'danielverse-creator-template-packs-admin' );
	wp_localize_script(
		'danielverse-creator-template-packs-admin',
		'dvctpAdmin',
		array(
			'templates' => dvctp_templates(),
			'strings'   => array(
				'all'          => __( 'All 58', 'danielverse-creator-template-packs' ),
				'packA'        => __( 'A Knowledge', 'danielverse-creator-template-packs' ),
				'packB'        => __( 'B Short-Video', 'danielverse-creator-template-packs' ),
				'packC'        => __( 'C Faceless Data', 'danielverse-creator-template-packs' ),
				'notFound'     => __( 'No templates found. Try another keyword.', 'danielverse-creator-template-packs' ),
				'copiedHtml'   => __( 'HTML copied. Save it as an .html file or use it as an overlay.', 'danielverse-creator-template-packs' ),
				'copiedCode'   => __( 'Shortcode copied. Paste it into any post or page.', 'danielverse-creator-template-packs' ),
				'copyFailed'   => __( 'Copy failed. Select the text and copy it manually.', 'danielverse-creator-template-packs' ),
				'downloaded'   => __( 'Downloaded', 'danielverse-creator-template-packs' ),
				'soundNote'    => __( '🔊 Sound placeholder', 'danielverse-creator-template-packs' ),
			),
		)
	);
}

/**
 * Render the template picker admin screen.
 *
 * No form is submitted and no option is stored, so no nonce is required;
 * access is gated by the edit_posts capability both in the menu
 * registration and again here.
 */
function dvctp_render_admin_page() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'danielverse-creator-template-packs' ) );
	}
	?>
	<div class="wrap ctp-admin">
		<h1><?php esc_html_e( 'DanielVerse Creator Template Packs', 'danielverse-creator-template-packs' ); ?></h1>
		<p>
			<?php esc_html_e( '58 animated cards, hooks, charts and timelines. Pick a template, edit the words or numbers, preview the animation, then copy the shortcode into a post — or copy/download standalone HTML for OBS or screen recording.', 'danielverse-creator-template-packs' ); ?>
		</p>
		<p class="ctp-admin-note">
			<?php esc_html_e( 'All 58 templates are free and fully usable in this plugin. Separate commercial editions for Obsidian, Opera and Firefox are available from the author if you want the same packs in those apps:', 'danielverse-creator-template-packs' ); ?>
			<a href="<?php echo esc_url( 'https://danielverse87.gumroad.com' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'DanielVerse Creator Template Packs store', 'danielverse-creator-template-packs' ); ?></a>
		</p>

		<label for="ctp-search"><strong><?php esc_html_e( 'Search templates', 'danielverse-creator-template-packs' ); ?></strong></label>
		<input type="search" id="ctp-search" class="regular-text" placeholder="<?php esc_attr_e( 'Search templates: hook, chart, timeline, vocab…', 'danielverse-creator-template-packs' ); ?>">

		<div id="ctp-tabs" class="ctp-tabs" role="group" aria-label="<?php esc_attr_e( 'Filter by pack', 'danielverse-creator-template-packs' ); ?>"></div>
		<div id="ctp-list" class="ctp-list-picker"></div>

		<h2 id="ctp-selected-name"></h2>
		<div id="ctp-preview" class="ctp-preview"></div>

		<p>
			<label for="ctp-field-title"><strong><?php esc_html_e( 'Title', 'danielverse-creator-template-packs' ); ?></strong></label><br>
			<input type="text" id="ctp-field-title" class="regular-text">
		</p>
		<p>
			<label for="ctp-field-body"><strong><?php esc_html_e( 'Body', 'danielverse-creator-template-packs' ); ?></strong></label><br>
			<textarea id="ctp-field-body" rows="3" class="large-text"></textarea>
		</p>
		<p>
			<label for="ctp-field-items"><strong><?php esc_html_e( 'List / timeline items (one per line)', 'danielverse-creator-template-packs' ); ?></strong></label><br>
			<textarea id="ctp-field-items" rows="4" class="large-text"></textarea>
		</p>
		<p>
			<label for="ctp-field-numbers"><strong><?php esc_html_e( 'Chart numbers (comma-separated)', 'danielverse-creator-template-packs' ); ?></strong></label><br>
			<input type="text" id="ctp-field-numbers" class="regular-text" placeholder="20,38,55,82,120">
		</p>
		<p>
			<label for="ctp-field-labels"><strong><?php esc_html_e( 'Chart labels (comma-separated)', 'danielverse-creator-template-packs' ); ?></strong></label><br>
			<input type="text" id="ctp-field-labels" class="regular-text" placeholder="2022,2023,2024,2025,2026">
		</p>
		<p>
			<label for="ctp-field-accent"><strong><?php esc_html_e( 'Accent color', 'danielverse-creator-template-packs' ); ?></strong></label><br>
			<input type="color" id="ctp-field-accent" value="#f59e0b">
		</p>

		<p class="ctp-actions">
			<button type="button" id="ctp-copy-shortcode" class="button button-primary"><?php esc_html_e( 'Copy shortcode', 'danielverse-creator-template-packs' ); ?></button>
			<button type="button" id="ctp-copy-html" class="button"><?php esc_html_e( 'Copy HTML', 'danielverse-creator-template-packs' ); ?></button>
			<button type="button" id="ctp-download-html" class="button"><?php esc_html_e( 'Download HTML file', 'danielverse-creator-template-packs' ); ?></button>
			<button type="button" id="ctp-replay" class="button"><?php esc_html_e( 'Replay animation', 'danielverse-creator-template-packs' ); ?></button>
		</p>
		<p>
			<label for="ctp-shortcode-output"><strong><?php esc_html_e( 'Shortcode', 'danielverse-creator-template-packs' ); ?></strong></label><br>
			<textarea id="ctp-shortcode-output" rows="3" class="large-text code" readonly></textarea>
		</p>
		<p id="ctp-notice" class="ctp-notice" role="status"></p>
	</div>
	<?php
}
