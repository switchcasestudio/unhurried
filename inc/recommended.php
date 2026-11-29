<?php
/**
 * Growth features: recommended plugins, the Unhurried Pro card, two notices.
 *
 * Rules (WordPress.org Themes Team, checked 2026-11-06 and 2026-11-28):
 * plugins must be hosted on WordPress.org and installed by the user's own
 * click; no tracking or affiliate links in the admin; notices through
 * admin_notices, dismissible; nothing on the front end. The theme has no
 * affiliate link anywhere: its outside links (WordPress.org, unhurried.skin,
 * switchcasestudio.com and Google Maps) carry no code (checked 2026-11-28).
 *
 * @package Unhurried
 * @author  Moses Atia Poston, Switch Case Studio
 * @copyright 2026 Moses Atia Poston, Switch Case Studio
 * @license GPL-2.0-or-later
 * @since 1.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Not a page: this file only runs inside WordPress.
}

if ( ! defined( 'UNHURRIED_PRO_VARIANT' ) ) {
	define( 'UNHURRIED_PRO_VARIANT', 'shop' ); // One of: shop, time, proof.
}
if ( ! defined( 'UNHURRIED_PLUGINS_VARIANT' ) ) {
	define( 'UNHURRIED_PLUGINS_VARIANT', 'list' ); // One of: list, tiles, compact.
}
if ( ! defined( 'UNHURRIED_SHOW_REVIEWSCRIBE' ) ) {
	define( 'UNHURRIED_SHOW_REVIEWSCRIBE', true );
}
// The product site, unhurried.skin (1.2.2). The addresses these replaced, on
// switchcasestudio.com, answer with a permanent redirect to them.
if ( ! defined( 'UNHURRIED_PRO_URL' ) ) {
	define( 'UNHURRIED_PRO_URL', 'https://unhurried.skin/pro/' );
}
if ( ! defined( 'UNHURRIED_GUIDE_URL' ) ) {
	define( 'UNHURRIED_GUIDE_URL', 'https://unhurried.skin/wordpress/guide/' );
}
if ( ! defined( 'UNHURRIED_REVIEW_URL' ) ) {
	define( 'UNHURRIED_REVIEW_URL', 'https://wordpress.org/support/theme/unhurried/reviews/#new-post' );
}

if ( ! function_exists( 'unhurried_guide_url' ) ) :
	/**
	 * Address of the setup guide, or of one of its sections.
	 *
	 * The guide is one page with an anchor per section: install, homepage
	 * (the setup checklist), patterns, styles, plugins, pro and help. A site
	 * may define UNHURRIED_GUIDE_URL in wp-config.php to point elsewhere.
	 *
	 * @since 1.2.2
	 * @param string $section A section's id, or empty for the top of the guide.
	 * @return string Not escaped.
	 */
	function unhurried_guide_url( $section = '' ) {
		$section = sanitize_key( (string) $section );
		return (string) UNHURRIED_GUIDE_URL . ( '' === $section ? '' : '#' . $section );
	}
endif;

if ( ! function_exists( 'unhurried_plugin_fits' ) ) :
	/**
	 * Whether an installed plugin's own requirements (its Requires at least and
	 * Requires PHP) are met by this site.
	 *
	 * @since 1.2.3
	 * @param string $slug Plugin directory name.
	 * @return bool False when the plugin is not installed.
	 */
	function unhurried_plugin_fits( $slug ) {
		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}
		foreach ( get_plugins() as $file => $data ) {
			if ( 0 === strpos( $file, $slug . '/' ) ) {
				$wp  = isset( $data['RequiresWP'] ) ? (string) $data['RequiresWP'] : '';
				$php = isset( $data['RequiresPHP'] ) ? (string) $data['RequiresPHP'] : '';
				return ( '' === $wp || is_wp_version_compatible( $wp ) ) && ( '' === $php || is_php_version_compatible( $php ) );
			}
		}
		return false;
	}
endif;

if ( ! function_exists( 'unhurried_form_plugin' ) ) :
	/**
	 * The form plugin this site is offered, on the plugins card of About
	 * Unhurried and at the checklist's Take messages step alike.
	 *
	 * A form plugin already active is the one shown. Of two active, the one
	 * whose form the Contact card shows (1.2.3); with none active, one that
	 * is installed and whose own requirements this site meets, to activate
	 * (1.2.3). With none installed either, Contact Form 7
	 * where this site can install it, and WPForms Lite, which does the same
	 * job, everywhere else. Read from WordPress.org's plugin API
	 * (api.wordpress.org/plugins/info/1.2/, the fields requires and
	 * requires_php) on 2026-11-28: Contact Form 7 6.2.6 needs WordPress 7.1
	 * and PHP 8.3, WPForms Lite 2.0.5.2 needs WordPress 5.5 and PHP 7.2. Read
	 * them again when either plugin raises its needs.
	 *
	 * @since 1.2.2
	 * @since 1.2.3 The plugin whose form is used comes first, and an installed plugin before one to install.
	 * @return array{slug:string, name:string} The plugin's WordPress.org slug (its folder) and name.
	 */
	function unhurried_form_plugin() {
		$paid    = array(
			'slug' => 'wpforms',
			'name' => 'WPForms',
		);
		$cf7     = array(
			'slug' => 'contact-form-7',
			'name' => 'Contact Form 7',
		);
		$lite    = array(
			'slug' => 'wpforms-lite',
			'name' => 'WPForms Lite',
		);
		$wpforms = ( 'active' === unhurried_plugin_state( 'wpforms' ) ) ? $paid : $lite;
		$found   = function_exists( 'unhurried_contact_form_found' ) ? unhurried_contact_form_found() : null;
		if ( $found ) {
			return 'contact-form-7' === $found['plugin'] ? $cf7 : $wpforms;
		}
		foreach ( array( $cf7, $paid, $lite ) as $plugin ) {
			if ( 'active' === unhurried_plugin_state( $plugin['slug'] ) ) {
				return $plugin;
			}
		}
		foreach ( array( $cf7, $lite, $paid ) as $plugin ) {
			if ( 'installed' === unhurried_plugin_state( $plugin['slug'] ) && unhurried_plugin_fits( $plugin['slug'] ) ) {
				return $plugin;
			}
		}
		return ( is_wp_version_compatible( '7.1' ) && is_php_version_compatible( '8.3' ) ) ? $cf7 : $lite;
	}
endif;

if ( ! function_exists( 'unhurried_new_form_url' ) ) :
	/**
	 * The form plugin's own screen for a new form: Contact > Add New in
	 * Contact Form 7, WPForms > Add New Form in WPForms.
	 *
	 * @since 1.2.3
	 * @param string $slug contact-form-7, wpforms-lite or wpforms.
	 * @return string Empty for any other plugin.
	 */
	function unhurried_new_form_url( $slug ) {
		if ( 'contact-form-7' === $slug ) {
			return admin_url( 'admin.php?page=wpcf7-new' );
		}
		return in_array( $slug, array( 'wpforms-lite', 'wpforms' ), true ) ? admin_url( 'admin.php?page=wpforms-builder' ) : '';
	}
endif;

if ( ! function_exists( 'unhurried_recommended_plugins' ) ) :
	/**
	 * Plugins the About screen recommends. All hosted on WordPress.org.
	 *
	 * @since 1.1.0
	 * @return array[] Each: slug, name, line.
	 */
	function unhurried_recommended_plugins() {
		$form    = unhurried_form_plugin();
		$plugins = array(
			array(
				'slug' => 'woocommerce',
				'name' => 'WooCommerce',
				'line' => __( 'Sell products. Unhurried Pro styles its shop, product, cart and checkout pages.', 'unhurried' ),
			),
			// The form plugin this site is offered (1.2.2; it was always Contact Form 7).
			array(
				'slug' => $form['slug'],
				'name' => $form['name'],
				'line' => 'contact-form-7' === $form['slug']
					? __( 'A plain form for the note card on the Contact page.', 'unhurried' )
					: __( 'A form for the note card on the Contact page. It starts with none: make one, and the card shows it.', 'unhurried' ),
			),
			array(
				'slug' => 'newsletter',
				'name' => 'Newsletter',
				'line' => __( 'Free, self-hosted email signups, for the footer\'s newsletter row and the Newsletter band.', 'unhurried' ),
			),
		);
		if ( UNHURRIED_SHOW_REVIEWSCRIBE ) {
			$plugins[] = array(
				'slug' => 'reviewscribe',
				'name' => 'ReviewScribe',
				'line' => __( 'Collect and show customer reviews, with or without a shop.', 'unhurried' ),
			);
		}
		// The filter gets the form plugin's entry as Contact Form 7, as it did
		// until 1.2.1, so a filter that removes Contact Form 7 hides the form
		// plugin again (1.2.3: 1.2.2 could pass WPForms Lite in its place, which
		// such a filter missed). The entry names the site's form plugin after.
		$form_entry = $plugins[1];
		$plugins[1] = array_merge(
			$form_entry,
			array(
				'slug' => 'contact-form-7',
				'name' => 'Contact Form 7',
			)
		);
		/**
		 * Filters the plugins the About screen recommends.
		 *
		 * @since 1.1.0
		 * @since 1.2.3 The form plugin's entry arrives as Contact Form 7 whichever form plugin the site is offered, and is swapped for that plugin after this filter.
		 * @param array[] $plugins Each with 'slug' (WordPress.org slug), 'name' and 'line' (one sentence).
		 */
		$plugins = apply_filters( 'unhurried_recommended_plugins', $plugins );
		if ( 'contact-form-7' === $form_entry['slug'] || ! is_array( $plugins ) ) {
			return $plugins;
		}
		$listed = wp_list_pluck( array_filter( $plugins, 'is_array' ), 'slug' );
		foreach ( $plugins as $i => $plugin ) {
			if ( is_array( $plugin ) && isset( $plugin['slug'] ) && 'contact-form-7' === $plugin['slug'] ) {
				if ( in_array( $form_entry['slug'], $listed, true ) ) {
					unset( $plugins[ $i ] ); // The filter lists the form plugin already.
				} else {
					$plugins[ $i ] = $form_entry;
				}
			}
		}
		return array_values( $plugins );
	}
endif;

if ( ! function_exists( 'unhurried_plugin_state' ) ) :
	/**
	 * Whether a plugin slug is active, installed or missing.
	 *
	 * @since 1.1.0
	 * @param string $slug Plugin directory name.
	 * @return string active|installed|missing
	 */
	function unhurried_plugin_state( $slug ) {
		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}
		foreach ( array_keys( get_plugins() ) as $file ) {
			if ( 0 === strpos( $file, $slug . '/' ) ) {
				return is_plugin_active( $file ) ? 'active' : 'installed';
			}
		}
		return 'missing';
	}
endif;

if ( ! function_exists( 'unhurried_plugin_action' ) ) :
	/**
	 * Label and URL for a plugin's state. Installing is always the user's click.
	 *
	 * @since 1.1.0
	 * @param string $slug  Plugin slug.
	 * @param string $state active|installed|missing.
	 * @return array{label:string,url:string}
	 */
	function unhurried_plugin_action( $slug, $state ) {
		if ( 'active' === $state ) {
			return array(
				'label' => __( 'Active', 'unhurried' ),
				'url'   => '',
			);
		}
		if ( 'installed' === $state ) {
			return array(
				'label' => __( 'Activate', 'unhurried' ),
				'url'   => self_admin_url( 'plugins.php' ),
			);
		}
		if ( current_user_can( 'install_plugins' ) ) {
			return array(
				'label' => __( 'Install', 'unhurried' ),
				'url'   => self_admin_url( 'plugin-install.php?s=' . rawurlencode( $slug ) . '&tab=search&type=term' ),
			);
		}
		return array(
			'label' => __( 'View', 'unhurried' ),
			'url'   => 'https://wordpress.org/plugins/' . rawurlencode( $slug ) . '/',
		);
	}
endif;

if ( ! function_exists( 'unhurried_plugin_action_label' ) ) :
	/**
	 * A whole button label for a plugin's next step, with its name in it
	 * ("Install Newsletter"), so a translator gets the phrase rather than a
	 * verb and a name to join in English order.
	 *
	 * @since 1.2.0
	 * @param string $state active|installed|missing.
	 * @param string $name  Plugin name.
	 * @return string Empty when the plugin is active and there is nothing to do.
	 */
	function unhurried_plugin_action_label( $state, $name ) {
		if ( 'active' === $state ) {
			return '';
		}
		if ( 'installed' === $state ) {
			/* translators: %s: Plugin name. */
			return sprintf( __( 'Activate %s', 'unhurried' ), $name );
		}
		if ( current_user_can( 'install_plugins' ) ) {
			/* translators: %s: Plugin name. */
			return sprintf( __( 'Install %s', 'unhurried' ), $name );
		}
		/* translators: %s: Plugin name. */
		return sprintf( __( 'View %s', 'unhurried' ), $name );
	}
endif;

if ( ! function_exists( 'unhurried_pro_present' ) ) :
	/**
	 * True when Unhurried Pro is installed (active or not).
	 *
	 * @since 1.1.0
	 * @return bool
	 */
	function unhurried_pro_present() {
		return wp_get_theme( 'unhurried-pro' )->exists();
	}
endif;

if ( ! function_exists( 'unhurried_pro_card' ) ) :
	/**
	 * Copy for the Pro card, by variant. The 'shop' variant swaps its heading
	 * when WooCommerce is active, because that is when there is a shop to lay out.
	 *
	 * No price in these strings: a translated or cached copy would outlive a
	 * price change. The price is on the page the button opens.
	 *
	 * @since 1.1.0
	 * @return array{eyebrow:string,heading:string,body:string,button:string}
	 */
	function unhurried_pro_card() {
		$woo     = class_exists( 'WooCommerce' );
		$copy    = array(
			'shop'  => array(
				'eyebrow' => __( 'Unhurried Pro', 'unhurried' ),
				'heading' => $woo
					? __( 'A layout for your <em>shop</em>', 'unhurried' )
					: __( 'Want a <em>shop</em>?', 'unhurried' ),
				'body'    => __( 'Unhurried Pro adds the shop layout. A header band, 4:5 product photos, a summary that follows the page, a checkout with nothing else on it. Also a Shop shelf pattern, a lead-story blog layout and a Coming soon page. One payment, updates included. Pro is a digital download, so there are no refunds, except where the law requires one.', 'unhurried' ),
				'button'  => __( 'See Unhurried Pro', 'unhurried' ),
			),
			'time'  => array(
				'eyebrow' => __( 'Unhurried Pro', 'unhurried' ),
				'heading' => __( 'Keep the calm all the way to <em>checkout</em>', 'unhurried' ),
				'body'    => __( 'Most shop pages shout. Pro gives WooCommerce the same quiet pace as the rest of Unhurried: tall product photos, hairline buttons, a floating cart panel and a checkout with nothing else on the page. One payment. Pro is a digital download, so there are no refunds, except where the law requires one.', 'unhurried' ),
				'button'  => __( 'See Unhurried Pro', 'unhurried' ),
			),
			'proof' => array(
				'eyebrow' => __( 'Unhurried Pro', 'unhurried' ),
				'heading' => __( 'Made by the same <em>hands</em>', 'unhurried' ),
				'body'    => __( 'Pro is built by the studio that designed Unhurried, as a child theme. Your pages, posts, products and menus stay. Pro copies your look and your Site Editor changes when you switch it on. Shop, product, cart and checkout pages, a Coming soon page, a Shop shelf and a lead story. One payment. Pro is a digital download, so there are no refunds, except where the law requires one.', 'unhurried' ),
				'button'  => __( 'See Unhurried Pro', 'unhurried' ),
			),
		);
		$variant = isset( $copy[ UNHURRIED_PRO_VARIANT ] ) ? UNHURRIED_PRO_VARIANT : 'shop';
		/**
		 * Filters the words of the Unhurried Pro card on the About screen.
		 *
		 * @since 1.1.0
		 * @param array  $card    'eyebrow', 'heading' (may hold <em>), 'body' and 'button'.
		 * @param string $variant The copy variant in use: shop, time or proof (UNHURRIED_PRO_VARIANT).
		 */
		return apply_filters( 'unhurried_pro_card', $copy[ $variant ], $variant );
	}
endif;

if ( ! function_exists( 'unhurried_render_pro_card' ) ) :
	/**
	 * The Pro card on the About screen. Hidden when Pro is installed.
	 *
	 * @since 1.1.0
	 * @return void
	 */
	function unhurried_render_pro_card() {
		if ( unhurried_pro_present() ) {
			return;
		}
		$card = unhurried_pro_card();
		?>
		<div class="ua-card ua-pro">
			<h2><?php echo esc_html( $card['eyebrow'] ); ?></h2>
			<h3><?php echo wp_kses( $card['heading'], array( 'em' => array() ) ); ?></h3>
			<p><?php echo esc_html( $card['body'] ); ?></p>
			<p><a class="button button-primary" href="<?php echo esc_url( UNHURRIED_PRO_URL ); ?>"><?php echo esc_html( $card['button'] ); ?></a></p>
		</div>
		<?php
	}
endif;

if ( ! function_exists( 'unhurried_render_plugins_card' ) ) :
	/**
	 * The recommended-plugins card, in one of three layouts.
	 *
	 * @since 1.1.0
	 * @return void
	 */
	function unhurried_render_plugins_card() {
		$plugins = unhurried_recommended_plugins();
		if ( empty( $plugins ) ) {
			return;
		}
		$variant = in_array( UNHURRIED_PLUGINS_VARIANT, array( 'list', 'tiles', 'compact' ), true ) ? UNHURRIED_PLUGINS_VARIANT : 'list';
		?>
		<div class="ua-card ua-plugins is-<?php echo esc_attr( $variant ); ?>">
			<h2><?php esc_html_e( 'Plugins that fit', 'unhurried' ); ?></h2>
			<?php if ( 'compact' === $variant ) : ?>
				<p>
				<?php
				$parts = array();
				foreach ( $plugins as $plugin ) {
					$state   = unhurried_plugin_state( $plugin['slug'] );
					$action  = unhurried_plugin_action( $plugin['slug'], $state );
					$parts[] = $action['url']
						? '<a href="' . esc_url( $action['url'] ) . '">' . esc_html( $plugin['name'] ) . '</a>'
						: esc_html( $plugin['name'] );
				}
				echo wp_kses( implode( ', ', $parts ), array( 'a' => array( 'href' => array() ) ) );
				?>
				</p>
			<?php else : ?>
				<ul>
				<?php foreach ( $plugins as $plugin ) : ?>
					<?php
					$state  = unhurried_plugin_state( $plugin['slug'] );
					$action = unhurried_plugin_action( $plugin['slug'], $state );
					?>
					<li>
						<strong><?php echo esc_html( $plugin['name'] ); ?></strong>
						<span><?php echo esc_html( $plugin['line'] ); ?></span>
						<?php if ( $action['url'] ) : ?>
							<a class="button" href="<?php echo esc_url( $action['url'] ); ?>"><?php echo esc_html( $action['label'] ); ?></a>
						<?php else : ?>
							<em><?php echo esc_html( $action['label'] ); ?></em>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<p class="ua-small">
				<?php
				printf(
					/* translators: %s: Link to the setup guide's section on plugins, "The setup guide". */
					esc_html__( 'Nothing installs on its own, and none of these links is an affiliate link. %s says what each plugin adds.', 'unhurried' ),
					'<a href="' . esc_url( unhurried_guide_url( 'plugins' ) ) . '">' . esc_html__( 'The setup guide', 'unhurried' ) . '</a>'
				);
				?>
			</p>
		</div>
		<?php
	}
endif;

if ( ! function_exists( 'unhurried_mark_activated' ) ) :
	/**
	 * Remembers when the theme started being used, for the review ask.
	 * Runs on activation and on admin_init, so sites that update from 1.0.x
	 * (where after_switch_theme never fires again) start their clock at the
	 * update. One autoloaded option, no query after the first visit.
	 *
	 * @since 1.1.0
	 * @return void
	 */
	function unhurried_mark_activated() {
		if ( ! get_option( 'unhurried_activated' ) ) {
			add_option( 'unhurried_activated', time() );
		}
	}
endif;
add_action( 'after_switch_theme', 'unhurried_mark_activated' );
add_action( 'admin_init', 'unhurried_mark_activated' );

if ( ! function_exists( 'unhurried_mark_first_version' ) ) :
	/**
	 * Remembers whether this site started on 1.2.0 or later, or updated from an
	 * earlier Unhurried, in the option `unhurried_first_version`.
	 *
	 * A fresh activation runs after_switch_theme before any screen of the
	 * dashboard is built; an update (the theme replaced in place) never fires
	 * it, so a site that reaches admin_init first was already running an
	 * earlier version. Read by the welcome notice. One small autoloaded option,
	 * so the check costs no query after the first visit.
	 *
	 * @since 1.2.0
	 * @return void
	 */
	function unhurried_mark_first_version() {
		if ( false !== get_option( 'unhurried_first_version', false ) ) {
			return;
		}
		$version = ( 'after_switch_theme' === current_action() ) ? (string) wp_get_theme( get_template() )->get( 'Version' ) : 'earlier';
		add_option( 'unhurried_first_version', $version );
	}
endif;
add_action( 'after_switch_theme', 'unhurried_mark_first_version', 5 );
add_action( 'admin_init', 'unhurried_mark_first_version', 5 );

if ( ! function_exists( 'unhurried_dismiss_url' ) ) :
	/**
	 * Nonce-protected URL that dismisses a notice for the current user.
	 *
	 * @since 1.1.0
	 * @param string $notice pro|review|welcome.
	 * @return string
	 */
	function unhurried_dismiss_url( $notice ) {
		return wp_nonce_url(
			add_query_arg(
				array(
					'action' => 'unhurried_dismiss',
					'notice' => $notice,
				),
				admin_url( 'admin-post.php' )
			),
			'unhurried_dismiss_' . $notice
		);
	}
endif;

if ( ! function_exists( 'unhurried_dismiss_notice' ) ) :
	/**
	 * Handles the Not now link: stores the dismissal, returns to the page.
	 *
	 * @since 1.1.0
	 * @return void
	 */
	function unhurried_dismiss_notice() {
		$notice = isset( $_GET['notice'] ) ? sanitize_key( wp_unslash( $_GET['notice'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- checked below.
		if ( ! in_array( $notice, array( 'pro', 'review', 'welcome' ), true ) || ! current_user_can( 'edit_theme_options' ) ) {
			wp_die( esc_html__( 'Nothing to dismiss.', 'unhurried' ) );
		}
		check_admin_referer( 'unhurried_dismiss_' . $notice );
		update_user_meta( get_current_user_id(), 'unhurried_dismissed_' . $notice, time() );
		$back = wp_get_referer();
		wp_safe_redirect( $back ? $back : admin_url() );
		exit;
	}
endif;
add_action( 'admin_post_unhurried_dismiss', 'unhurried_dismiss_notice' );

if ( ! function_exists( 'unhurried_admin_notices' ) ) :
	/**
	 * At most one notice, on three screens, for theme editors only.
	 *
	 * @since 1.1.0
	 * @return void
	 */
	function unhurried_admin_notices() {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'themes', 'appearance_page_unhurried-about' ), true ) ) {
			return;
		}
		$user = get_current_user_id();

		// Welcome: until the setup checklist is finished or the notice is dismissed (since 1.2.0).
		// A site that updated from an earlier Unhurried counts only the steps it
		// could finish there (name, homepage, posts page, pages, menu): the plugin
		// and social steps are new, and stay on the checklist on the About screen.
		if ( 'appearance_page_unhurried-about' !== $screen->id && function_exists( 'unhurried_setup_progress' ) && ! get_user_meta( $user, 'unhurried_dismissed_welcome', true ) ) {
			$progress = unhurried_setup_progress( 'earlier' === get_option( 'unhurried_first_version' ) ? array( 'identity', 'home', 'journal', 'pages', 'menu' ) : array() );
			if ( $progress['done'] < $progress['total'] ) {
				// The numbers are the checklist's own (1.2.3): the notice said "8 steps"
				// beside a checklist of ten, two of them optional.
				$shown = unhurried_setup_progress();
				?>
				<div class="notice notice-info">
					<p><strong><?php esc_html_e( 'Unhurried is ready.', 'unhurried' ); ?></strong>
					<?php
					/* translators: 1: Steps done, 2: Steps in total. */
					printf( esc_html__( 'A short checklist takes your site from empty to finished: each page opens ready-made, and you publish it. %1$d of %2$d steps done.', 'unhurried' ), (int) $shown['done'], (int) $shown['total'] );
					if ( ! empty( $shown['optional'] ) ) {
						echo ' ';
						/* translators: %s: Number of optional steps. */
						echo esc_html( sprintf( _n( '%s more step is optional.', '%s more steps are optional.', (int) $shown['optional'], 'unhurried' ), number_format_i18n( (int) $shown['optional'] ) ) );
					}
					?>
					</p>
					<p>
					<?php
					printf(
						/* translators: %s: Link to the setup guide, "Read the setup guide". */
						esc_html__( '%s: every step, screen by screen.', 'unhurried' ),
						'<a href="' . esc_url( unhurried_guide_url() ) . '">' . esc_html__( 'Read the setup guide', 'unhurried' ) . '</a>'
					);
					?>
					</p>
					<p><a class="button button-primary" href="<?php echo esc_url( admin_url( 'themes.php?page=unhurried-about#unhurried-setup' ) ); ?>"><?php esc_html_e( 'Open the setup checklist', 'unhurried' ); ?></a> <a href="<?php echo esc_url( unhurried_dismiss_url( 'welcome' ) ); ?>"><?php esc_html_e( 'Not now', 'unhurried' ); ?></a></p>
				</div>
				<?php
				return;
			}
		}

		if ( class_exists( 'WooCommerce' ) && ! unhurried_pro_present() && ! get_user_meta( $user, 'unhurried_dismissed_pro', true ) ) {
			?>
			<div class="notice notice-info">
				<p><strong><?php esc_html_e( 'WooCommerce is on.', 'unhurried' ); ?></strong> <?php esc_html_e( 'Your shop pages keep WooCommerce\'s own layout. Unhurried Pro adds the theme\'s. A header band, 4:5 product photos, a summary that follows the page, a checkout with nothing else on it.', 'unhurried' ); ?></p>
				<p><a class="button button-primary" href="<?php echo esc_url( UNHURRIED_PRO_URL ); ?>"><?php esc_html_e( 'See Unhurried Pro', 'unhurried' ); ?></a> <a href="<?php echo esc_url( unhurried_dismiss_url( 'pro' ) ); ?>"><?php esc_html_e( 'Not now', 'unhurried' ); ?></a></p>
			</div>
			<?php
			return;
		}

		$since = (int) get_option( 'unhurried_activated', 0 );
		/**
		 * Filters how many days after activation the review notice waits.
		 *
		 * @since 1.1.0
		 * @param int $days Default 14.
		 */
		$days = (int) apply_filters( 'unhurried_notice_days', 14 );
		if ( $since && ( time() - $since ) > $days * DAY_IN_SECONDS && ! get_user_meta( $user, 'unhurried_dismissed_review', true ) ) {
			?>
			<div class="notice notice-info">
				<p>
				<?php
				if ( 14 === $days ) {
					esc_html_e( 'Two weeks with Unhurried. If it has been good to you, a short review on WordPress.org helps other studios find it.', 'unhurried' );
				} else {
					// The unhurried_notice_days filter changed the wait, so name the real one.
					/* translators: %s: Number of days. */
					echo esc_html( sprintf( _n( '%s day with Unhurried. If it has been good to you, a short review on WordPress.org helps other studios find it.', '%s days with Unhurried. If it has been good to you, a short review on WordPress.org helps other studios find it.', $days, 'unhurried' ), number_format_i18n( $days ) ) );
				}
				?>
				</p>
				<p><a class="button button-primary" href="<?php echo esc_url( UNHURRIED_REVIEW_URL ); ?>"><?php esc_html_e( 'Leave a review', 'unhurried' ); ?></a> <a href="<?php echo esc_url( unhurried_dismiss_url( 'review' ) ); ?>"><?php esc_html_e( 'Not now', 'unhurried' ); ?></a></p>
			</div>
			<?php
		}
	}
endif;
add_action( 'admin_notices', 'unhurried_admin_notices' );
