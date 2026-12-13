<?php
/**
 * Brasswick: the theme's functions. The templates are block markup; everything that
 * changes per request or per setting is filled here.
 *
 * @package coffee-roaster
 */

/**
 * Every service setting with its default and what it does
 *
 * @return array
 */
function coffee_roaster_settings() {
	return array(
		'chatsy_agent_id' => array(
			'default' => '',
			'doc'     => 'Chatsy agent id. Create a free AI chat agent at https://chatsy.ai, paste its id here, and a chat button appears on every page. Leave empty for no chat button.',
		),
		'slapform_form_id' => array(
			'default' => '',
			'doc'     => 'Slapform form id. Create a free form at https://slapform.com and paste its id here; every form on the site then delivers to your inbox with spam protection.',
		),
	);
}

/**
 * One service setting's value: the Customizer's, else its default
 *
 * @param string $key The setting key.
 * @return string
 */
function coffee_roaster_setting( $key ) {
	$settings = coffee_roaster_settings();
	return isset( $settings[ $key ] ) ? (string) get_theme_mod( $key, $settings[ $key ]['default'] ) : '';
}

/**
 * The editor canvas loads the theme's stylesheet and fonts, so it looks like the site
 */
function coffee_roaster_setup() {
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'assets/css/styles.css', 'https://fonts.googleapis.com/css2?family=Martian+Mono:wght@400;500&family=Outfit:wght@400;500;600&family=Syne:wght@600;700;800&display=swap' ) );
}
add_action( 'after_setup_theme', 'coffee_roaster_setup' );

/**
 * The pattern category every section pattern of this theme sits in
 */
function coffee_roaster_patterns() {
	register_block_pattern_category( 'coffee-roaster', array( 'label' => 'Brasswick' ) );
}
add_action( 'init', 'coffee_roaster_patterns' );

/**
 * The stylesheet and main.js on every page
 */
function coffee_roaster_assets() {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'coffee-roaster', get_theme_file_uri( 'assets/css/styles.css' ), array(), $version );
	wp_enqueue_script( 'coffee-roaster', get_theme_file_uri( 'assets/js/main.js' ), array(), $version, array( 'strategy' => 'defer' ) );
}
add_action( 'wp_enqueue_scripts', 'coffee_roaster_assets' );
// The theme's header carries its own skip link
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_block_template_skip_link' );

/**
 * The head lines: fonts, icons and any service loader
 */
function coffee_roaster_head() {
	?>
<link rel="icon" href="<?php echo esc_url( get_theme_file_uri( 'assets/img/favicon.svg' ) ); ?>" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Martian+Mono:wght@400;500&family=Outfit:wght@400;500;600&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">
	<?php
}
add_action( 'wp_head', 'coffee_roaster_head' );

/**
 * The service scripts before </body>
 */
function coffee_roaster_footer() {
	?>
<?php if ( coffee_roaster_setting( 'chatsy_agent_id' ) ) : ?>
<script src="https://cdn.jsdelivr.net/npm/chatsy@latest/dist/chatsy.min.js" data-agent-id="<?php echo esc_attr( coffee_roaster_setting( 'chatsy_agent_id' ) ); ?>" data-button-background-color="#b0233f" data-button-text-color="#FFFFFF"></script>
<?php endif; ?>
<?php if ( coffee_roaster_setting( 'slapform_form_id' ) ) : ?>
<script src="https://cdn.jsdelivr.net/npm/slapform@latest/dist/slapform.min.js" defer></script>
<?php endif; ?>
	<?php
}
add_action( 'wp_footer', 'coffee_roaster_footer' );

/**
 * The Customizer's Services section: every service setting, under Appearance, Customize
 *
 * @param WP_Customize_Manager $wp_customize The Customizer.
 */
function coffee_roaster_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'coffee_roaster_services',
		array(
			'title'       => 'Services',
			'description' => 'The services this theme ships with. Leave a setting empty to turn its service off.',
		)
	);
	$wp_customize->add_setting(
		'chatsy_agent_id',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'chatsy_agent_id',
		array(
			'label'       => 'Chatsy agent id',
			'description' => 'Chatsy agent id. Create a free AI chat agent at https://chatsy.ai, paste its id here, and a chat button appears on every page. Leave empty for no chat button.',
			'section'     => 'coffee_roaster_services',
			'type'        => 'text',
		)
	);
	$wp_customize->add_setting(
		'slapform_form_id',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'slapform_form_id',
		array(
			'label'       => 'Slapform form id',
			'description' => 'Slapform form id. Create a free form at https://slapform.com and paste its id here; every form on the site then delivers to your inbox with spam protection.',
			'section'     => 'coffee_roaster_services',
			'type'        => 'text',
		)
	);
}
add_action( 'customize_register', 'coffee_roaster_customize_register' );

/**
 * Fill the placeholders block markup carries, on every render, so a Customizer change shows at once
 *
 * @param string $content A block's rendered markup.
 * @return string
 */
function coffee_roaster_fill( $content ) {
	if ( false === strpos( $content, '{theme:' ) ) {
		return $content;
	}
	$content = preg_replace_callback( '/\{theme:if:([a-z_]+)\}(.*?)\{theme:endif\}/s', 'coffee_roaster_fill_if', $content );
	return preg_replace_callback( '/\{theme:([a-z-]+)(?::([^{}]*))?\}/', 'coffee_roaster_fill_token', $content );
}
add_filter( 'render_block', 'coffee_roaster_fill' );

/**
 * Keep an if-block's body when its setting is set
 *
 * @param array $match The setting key and the body.
 * @return string
 */
function coffee_roaster_fill_if( $match ) {
	return coffee_roaster_setting( $match[1] ) ? $match[2] : '';
}

/**
 * One placeholder's value
 *
 * @param array $match The kind and its argument.
 * @return string
 */
function coffee_roaster_fill_token( $match ) {
	$arg = isset( $match[2] ) ? $match[2] : '';
	switch ( $match[1] ) {
		case 'config':
			return esc_attr( coffee_roaster_setting( $arg ) );
		case 'url':
			return esc_url( home_url( $arg ) );
		case 'asset':
			return esc_url( get_theme_file_uri( 'assets/' . $arg ) );
		case 'year':
			return esc_html( wp_date( 'Y' ) );
		case 'site-name':
			return esc_html( get_bloginfo( 'name' ) );
		case 'current':
			return coffee_roaster_current( $arg );
		case 'post':
			return coffee_roaster_post( $arg );
	}
	return $match[0];
}

/**
 * The aria-current mark for the nav link of the page being shown, the blog's on its later pages too
 *
 * @param string $path The link's site path.
 * @return string
 */
function coffee_roaster_current( $path ) {
	$request = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/';
	$here    = untrailingslashit( (string) wp_parse_url( $request, PHP_URL_PATH ) );
	$there   = untrailingslashit( (string) wp_parse_url( home_url( $path ), PHP_URL_PATH ) );
	$later   = '/blog/' === $path && preg_match( '#^' . preg_quote( $there, '#' ) . '/page/\d+$#', $here );
	return $here === $there || $later ? ' aria-current="page"' : '';
}

/**
 * One field of the post being shown, in the blog loop or on the article page
 *
 * @param string $field title, url, date, description, cover or alt.
 * @return string
 */
function coffee_roaster_post( $field ) {
	switch ( $field ) {
		case 'title':
			return esc_html( get_the_title() );
		case 'url':
			return esc_url( get_permalink() );
		case 'date':
			return esc_html( get_the_date( 'F j, Y' ) );
		case 'description':
			return esc_html( get_the_excerpt() );
		case 'cover':
			if ( has_post_thumbnail() ) {
				return esc_url( get_the_post_thumbnail_url( null, 'full' ) );
			}
			$cover = get_post_meta( get_the_ID(), 'theme_cover', true );
			return $cover ? esc_url( get_theme_file_uri( 'assets/' . $cover ) ) : '';
		case 'alt':
			if ( has_post_thumbnail() ) {
				return esc_attr( get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ) );
			}
			return esc_attr( get_post_meta( get_the_ID(), 'theme_cover_alt', true ) );
	}
	return '';
}

/**
 * The blog pages 6 posts at a time, as every release of this theme does
 *
 * @param WP_Query $query The query about to run.
 */
function coffee_roaster_posts_per_page( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_home() ) {
		$query->set( 'posts_per_page', 6 );
	}
}
add_action( 'pre_get_posts', 'coffee_roaster_posts_per_page' );
