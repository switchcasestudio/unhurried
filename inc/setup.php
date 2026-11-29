<?php
/**
 * Setup checklist: the steps from a fresh install to a finished site, each
 * with its live status and one button, shown on Appearance > About Unhurried.
 *
 * Nothing is created for the user. A "Create" button opens a new page in the
 * editor already filled with the matching page pattern and template; the user
 * reviews it and publishes it with their own click.
 *
 * @package Unhurried
 * @author  Moses Atia Poston, Switch Case Studio
 * @copyright 2026 Moses Atia Poston, Switch Case Studio
 * @license GPL-2.0-or-later
 * @since 1.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Not a page: this file only runs inside WordPress.
}

if ( ! function_exists( 'unhurried_starter_pages' ) ) :
	/**
	 * Pages the checklist can open ready-made: slug => title, pattern, template.
	 *
	 * @since 1.2.0
	 * @return array<string, array{title:string, pattern:string, template:string}>
	 */
	function unhurried_starter_pages() {
		$pages = array(
			'home'          => array( __( 'Home', 'unhurried' ), 'page-home', 'page-ground' ),
			'about'         => array( __( 'About', 'unhurried' ), 'page-about', 'page-canvas' ),
			'services'      => array( __( 'Services', 'unhurried' ), 'page-services', 'page-canvas' ),
			'contact'       => array( __( 'Contact', 'unhurried' ), 'page-contact', 'page-canvas' ),
			'work'          => array( __( 'Work', 'unhurried' ), 'page-work', 'page-canvas' ),
			'pricing'       => array( __( 'Pricing', 'unhurried' ), 'page-pricing', 'page-canvas' ),
			'visit'         => array( __( 'Visit', 'unhurried' ), 'page-visit', 'page-canvas' ),
			'topics'        => array( __( 'Topics', 'unhurried' ), 'page-topics', 'page-canvas' ),
			'journal'       => array( __( 'Journal', 'unhurried' ), '', '' ),
			// Nested under Services: /services/{group}/{service}/. Untitled, so the user names them.
			'service-group' => array( '', 'page-service-group', 'page-canvas' ),
			'service'       => array( '', 'page-service', 'page-canvas' ),
		);
		$out = array();
		foreach ( $pages as $slug => $page ) {
			$out[ $slug ] = array(
				'title'    => $page[0],
				'pattern'  => $page[1],
				'template' => $page[2],
			);
		}
		return $out;
	}
endif;

if ( ! function_exists( 'unhurried_new_page_url' ) ) :
	/**
	 * Editor URL for a new page prefilled from unhurried_starter_pages().
	 *
	 * @since 1.2.0
	 * @param string $slug Key of unhurried_starter_pages().
	 * @return string
	 */
	function unhurried_new_page_url( $slug ) {
		return add_query_arg(
			array(
				'post_type'      => 'page',
				'unhurried_page' => $slug,
			),
			admin_url( 'post-new.php' )
		);
	}
endif;

if ( ! function_exists( 'unhurried_prefill_page' ) ) :
	/**
	 * Fills a new page opened from the checklist: title, pattern and template.
	 *
	 * Runs on default_content, after WordPress has saved the new page as an
	 * auto-draft, so the template can be set before the editor loads.
	 *
	 * @since 1.2.0
	 * @param string  $content Default content.
	 * @param WP_Post $post    The new auto-draft.
	 * @return string
	 */
	function unhurried_prefill_page( $content, $post ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- No nonce: the key only picks one entry of a fixed list, for the auto-draft WordPress has just made for this user (who can edit pages). It sets that draft's template, parent and page key; nothing is published.
		$slug  = isset( $_GET['unhurried_page'] ) ? sanitize_key( wp_unslash( $_GET['unhurried_page'] ) ) : '';
		$pages = unhurried_starter_pages();
		if ( '' === $slug || ! isset( $pages[ $slug ] ) || ! $post instanceof WP_Post || 'page' !== $post->post_type || ! current_user_can( 'edit_pages' ) ) {
			return $content;
		}
		$page = $pages[ $slug ];
		if ( '' !== $page['template'] ) {
			update_post_meta( $post->ID, '_wp_page_template', $page['template'] );
		}
		// Remember which of the theme's pages this is. On a translated site its
		// title, and so its address, is in the site's language, and the user may
		// rename it; unhurried_find_page() finds it by this mark when the slug
		// does not. Service pages are many, so they carry none.
		if ( '' !== $page['title'] ) {
			update_post_meta( $post->ID, '_unhurried_page', $slug );
		}
		// A service group starts nested under Services; a service is placed
		// under its group by the user (Page settings, Parent). Only under a
		// published Services (1.2.3): under a draft or pending one, the group's
		// address gave visitors a 404.
		$services = 'service-group' === $slug ? unhurried_page_exists( 'services' ) : null;
		if ( $services && 'publish' === $services->post_status ) {
			wp_update_post(
				array(
					'ID'          => $post->ID,
					'post_parent' => $services->ID,
				)
			);
		}
		return '' !== $page['pattern'] ? '<!-- wp:pattern {"slug":"unhurried/' . $page['pattern'] . '"} /-->' : $content;
	}
endif;
add_filter( 'default_content', 'unhurried_prefill_page', 10, 2 );

if ( ! function_exists( 'unhurried_prefill_title' ) ) :
	/**
	 * Gives a page opened from the checklist its title.
	 *
	 * @since 1.2.0
	 * @param string       $title Default title.
	 * @param WP_Post|null $post  The new auto-draft, as default_title passes it.
	 * @return string
	 */
	function unhurried_prefill_title( $title, $post = null ) {
		// Only a new page, and only for someone who may edit pages.
		if ( $post instanceof WP_Post && ( 'page' !== $post->post_type || ! current_user_can( 'edit_pages' ) ) ) {
			return $title;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- No nonce: the key only picks a title from a fixed list for a draft that is not saved yet.
		$slug  = isset( $_GET['unhurried_page'] ) ? sanitize_key( wp_unslash( $_GET['unhurried_page'] ) ) : '';
		$pages = unhurried_starter_pages();
		return ( '' !== $slug && isset( $pages[ $slug ] ) && '' !== $pages[ $slug ]['title'] ) ? $pages[ $slug ]['title'] : $title;
	}
endif;
add_filter( 'default_title', 'unhurried_prefill_title', 10, 2 );

if ( ! function_exists( 'unhurried_site_editor_url' ) ) :
	/**
	 * Site Editor link that works on WordPress 6.6 and 6.7 (old routes) and 6.8+.
	 *
	 * @since 1.2.0
	 * @param string $where navigation|styles|header|footer.
	 * @return string
	 */
	function unhurried_site_editor_url( $where ) {
		$new  = version_compare( get_bloginfo( 'version' ), '6.8', '>=' );
		$part = get_stylesheet() . '//' . $where;
		switch ( $where ) {
			case 'navigation':
				$args = $new ? array( 'p' => '/navigation' ) : array( 'path' => '/navigation' );
				break;
			case 'styles':
				$args = $new ? array( 'p' => '/styles' ) : array( 'path' => '/wp_global_styles' );
				break;
			default:
				$args = $new
					? array(
						'p'      => '/wp_template_part/' . $part,
						'canvas' => 'edit',
					)
					: array(
						'postType' => 'wp_template_part',
						'postId'   => $part,
						'canvas'   => 'edit',
					);
		}
		return add_query_arg( array_map( 'rawurlencode', $args ), admin_url( 'site-editor.php' ) );
	}
endif;

if ( ! function_exists( 'unhurried_page_exists' ) ) :
	/**
	 * Whether the site has this page, published, scheduled, private, pending
	 * review or still a draft: the page with this slug or, failing that, the
	 * one the checklist made for it (see unhurried_find_page()). Pending
	 * review counts since 1.2.2, as in Unhurried Pro's own lookup; a page
	 * neither at this address nor made by the checklist cannot be found.
	 *
	 * @since 1.2.0
	 * @param string $slug Page slug, e.g. 'contact'.
	 * @return WP_Post|null
	 */
	function unhurried_page_exists( $slug ) {
		return unhurried_find_page( $slug, array( 'publish', 'draft', 'future', 'private', 'pending' ) );
	}
endif;

if ( ! function_exists( 'unhurried_has_menu' ) ) :
	/**
	 * Whether the site has a menu someone made.
	 *
	 * Until there is one, WordPress makes a menu by itself the first time a
	 * page is shown: a single Page List block that prints every published
	 * page. That is not a menu the owner has set, so it does not count
	 * (see unhurried_is_page_list_only()).
	 *
	 * @since 1.2.0
	 * @return bool
	 */
	function unhurried_has_menu() {
		$menus = get_posts(
			array(
				'post_type'   => 'wp_navigation',
				'post_status' => 'publish',
				'numberposts' => 20,
			)
		);
		foreach ( $menus as $menu ) {
			if ( '' !== trim( (string) $menu->post_content ) && ! unhurried_is_page_list_only( $menu->post_content ) ) {
				return true;
			}
		}
		return false;
	}
endif;

if ( ! function_exists( 'unhurried_footer_has_social' ) ) :
	/**
	 * Whether the site's own (edited) footer has a social icon with an address.
	 *
	 * @since 1.2.0
	 * @return bool
	 */
	function unhurried_footer_has_social() {
		$part = get_block_template( get_stylesheet() . '//footer', 'wp_template_part' );
		return $part && 'custom' === $part->source && (bool) preg_match( '/wp:social-link \{[^}]*"url":"(https?:|mailto:)/', (string) $part->content );
	}
endif;

if ( ! function_exists( 'unhurried_setup_steps' ) ) :
	/**
	 * The checklist. Each step: id, title, text, done (true, false or null
	 * for optional), actions (label, url, primary) and, since 1.2.2, guide
	 * (section, the id of a section of the setup guide, and label, the link's
	 * words, which say what the reader finds there).
	 *
	 * @since 1.2.0
	 * @return array[]
	 */
	function unhurried_setup_steps() {
		$tagline   = trim( (string) get_bloginfo( 'description' ) );
		$front_id  = ( 'page' === get_option( 'show_on_front' ) ) ? (int) get_option( 'page_on_front' ) : 0;
		$posts_id  = (int) get_option( 'page_for_posts' );
		$reading   = admin_url( 'options-reading.php' );
		$plugin_cb = static function ( $slug, $label ) {
			$state  = unhurried_plugin_state( $slug );
			$action = unhurried_plugin_action( $slug, $state );
			return array(
				'state'   => $state,
				'actions' => $action['url'] ? array(
					array(
						'label'   => unhurried_plugin_action_label( $state, $label ),
						'url'     => $action['url'],
						'primary' => true,
					),
				) : array(),
			);
		};

		$has_menu = unhurried_has_menu();

		// Once its page is published, Reading settings is the step's next
		// button. While it exists unpublished, the card offers to open it
		// (unhurried_render_setup_card(); Reading settings cannot pick a draft).
		$home_page    = unhurried_page_exists( 'home' );
		$journal_page = unhurried_page_exists( 'journal' );
		$home_page    = $home_page && 'publish' === $home_page->post_status;
		$journal_page = $journal_page && 'publish' === $journal_page->post_status;

		$pages = unhurried_starter_pages();

		// A service group nests under Services, so it is offered once Services
		// is published; while Services waits, the step opens it instead.
		$services_page = unhurried_page_exists( 'services' );
		$group_action  = ( $services_page && 'publish' !== $services_page->post_status )
			? array(
				/* translators: %s: Page title. */
				'label'   => sprintf( __( 'Open %s to publish it', 'unhurried' ), $pages['services']['title'] ),
				'url'     => (string) get_edit_post_link( $services_page->ID, 'raw' ),
				'primary' => false,
			)
			: array(
				'label'   => __( 'Add a service group', 'unhurried' ),
				'url'     => unhurried_new_page_url( 'service-group' ),
				'primary' => false,
			);

		$pages_done = unhurried_page_exists( 'about' ) && unhurried_page_exists( 'services' ) && unhurried_page_exists( 'contact' );
		$page_links = array();
		foreach ( array( 'about', 'services', 'contact', 'work', 'pricing', 'visit', 'topics' ) as $slug ) {
			$existing  = unhurried_page_exists( $slug );
			$published = $existing && 'publish' === $existing->post_status;
			if ( $existing && ! $published ) {
				// Made and not published yet (1.2.3): buttons to it on other pages
				// stay hidden until it is, so the check gives way to that.
				/* translators: %s: Page title. */
				$label = sprintf( __( 'Open %s to publish it', 'unhurried' ), $pages[ $slug ]['title'] );
			} elseif ( $existing ) {
				/* translators: %s: Page title. */
				$label = sprintf( __( '%s ✓', 'unhurried' ), $pages[ $slug ]['title'] );
			} else {
				/* translators: %s: Page title. */
				$label = sprintf( __( 'Create %s', 'unhurried' ), $pages[ $slug ]['title'] );
			}
			$page_links[] = array(
				'label'   => $label,
				'url'     => $existing ? (string) get_edit_post_link( $existing->ID, 'raw' ) : unhurried_new_page_url( $slug ),
				'primary' => false,
				'done'    => $published,
			);
		}

		$newsletter = $plugin_cb( 'newsletter', 'Newsletter' );
		// The form plugin this site can install, as on the plugins card
		// (unhurried_form_plugin()). The step is done once a form exists, found
		// as the Contact page's card finds it (unhurried_contact_form()): an
		// active plugin with no form left the card on its Email us button.
		$form_plugin = unhurried_form_plugin();
		$forms       = $plugin_cb( $form_plugin['slug'], $form_plugin['name'] );
		$has_form    = '' !== unhurried_contact_form();
		$new_form    = unhurried_new_form_url( $form_plugin['slug'] );
		if ( ! $has_form && '' !== $new_form && 'active' === $forms['state'] ) {
			// Active with no form (WPForms Lite starts with none; Contact Form 7
			// does not make its first one again once deleted): its own
			// new-form screen (1.2.3; the step had no button).
			$forms['actions'] = array(
				array(
					/* translators: %s: Form plugin name. */
					'label'   => sprintf( __( 'Add a form in %s', 'unhurried' ), $form_plugin['name'] ),
					'url'     => $new_form,
					'primary' => true,
				),
			);
		}

		$steps = array(
			array(
				'id'      => 'identity',
				'guide'   => array(
					'section' => 'homepage',
					'label'   => __( 'Setup guide: the whole checklist, in order', 'unhurried' ),
				),
				'title'   => __( 'Name your site', 'unhurried' ),
				'text'    => __( 'The site title becomes the giant footer wordmark; the tagline leads the footer and the marquee.', 'unhurried' ),
				'done'    => '' !== $tagline,
				'actions' => array(
					array(
						'label'   => __( 'Open General settings', 'unhurried' ),
						'url'     => admin_url( 'options-general.php' ),
						'primary' => true,
					),
				),
			),
			array(
				'id'      => 'home',
				'guide'   => array(
					'section' => 'homepage',
					'label'   => __( 'Setup guide: the homepage, screen by screen', 'unhurried' ),
				),
				'title'   => __( 'Create your homepage', 'unhurried' ),
				'text'    => __( 'Opens a new page with the full homepage layout and the Ground template already chosen. Publish it, then make it the homepage in Reading settings.', 'unhurried' ),
				'done'    => $front_id > 0 && 'publish' === get_post_status( $front_id ),
				'actions' => array(
					array(
						'label'   => __( 'Create the homepage', 'unhurried' ),
						'url'     => unhurried_new_page_url( 'home' ),
						'primary' => true,
					),
					array(
						'label'   => __( 'Reading settings', 'unhurried' ),
						'url'     => $reading,
						'primary' => $home_page,
					),
				),
			),
			array(
				'id'      => 'journal',
				'guide'   => array(
					'section' => 'homepage',
					'label'   => __( 'Setup guide: the Journal page and Reading settings', 'unhurried' ),
				),
				'title'   => __( 'Give your posts a page', 'unhurried' ),
				'text'    => __( 'Create an empty page called Journal (or Blog) and pick it as the Posts page in Reading settings. The theme adds the topic chips, search and grid.', 'unhurried' ),
				'done'    => $posts_id > 0 || 'posts' === get_option( 'show_on_front' ),
				'actions' => array(
					array(
						'label'   => __( 'Create the Journal page', 'unhurried' ),
						'url'     => unhurried_new_page_url( 'journal' ),
						'primary' => true,
					),
					array(
						'label'   => __( 'Reading settings', 'unhurried' ),
						'url'     => $reading,
						'primary' => $journal_page,
					),
				),
			),
			array(
				'id'      => 'pages',
				'guide'   => array(
					'section' => 'homepage',
					'label'   => __( 'Setup guide: which order to make your pages in', 'unhurried' ),
				),
				'title'   => __( 'Add your pages', 'unhurried' ),
				'text'    => __( 'Each one opens ready-made, with its layout and template. Edit the words and photos, then publish. A page called Contact also turns on the header button. Make them in any order: a button to a page you have not published yet stays hidden from visitors, and appears once you publish that page.', 'unhurried' ),
				'done'    => $pages_done,
				'actions' => $page_links,
			),
			array(
				'id'      => 'services',
				'guide'   => array(
					'section' => 'homepage',
					'label'   => __( 'Setup guide: service groups and their pages', 'unhurried' ),
				),
				'title'   => __( 'Group your services', 'unhurried' ),
				'text'    => __( 'Give each kind of service a page under Services, and each service a page under its kind (Page settings, Parent), for addresses like /services/design/identity/. Services and each group list the pages under them as cards, with breadcrumbs back up; the excerpt and featured image fill each card.', 'unhurried' ),
				'done'    => null,
				'actions' => array(
					$group_action,
					array(
						'label'   => __( 'Add a service', 'unhurried' ),
						'url'     => unhurried_new_page_url( 'service' ),
						'primary' => false,
					),
				),
			),
			array(
				'id'      => 'menu',
				'guide'   => array(
					'section' => 'homepage',
					'label'   => __( 'Setup guide: the whole checklist, in order', 'unhurried' ),
				),
				'title'   => __( 'Set your menu', 'unhurried' ),
				'text'    => __( 'Choose which pages appear in the header and the footer, and drag them into order. Keep it to the pages people look for; a dropdown only where pages truly belong together, such as Services and its groups.', 'unhurried' ),
				'done'    => $has_menu,
				'actions' => array(
					array(
						'label'   => __( 'Open menus', 'unhurried' ),
						'url'     => unhurried_site_editor_url( 'navigation' ),
						'primary' => true,
					),
				),
			),
			array(
				'id'      => 'social',
				'guide'   => array(
					'section' => 'homepage',
					'label'   => __( 'Setup guide: the whole checklist, in order', 'unhurried' ),
				),
				'title'   => __( 'Add your social profiles', 'unhurried' ),
				'text'    => __( 'Select each footer icon and paste your profile address. Icons you leave empty stay hidden from visitors.', 'unhurried' ),
				'done'    => unhurried_footer_has_social(),
				'actions' => array(
					array(
						'label'   => __( 'Edit the footer', 'unhurried' ),
						'url'     => unhurried_site_editor_url( 'footer' ),
						'primary' => true,
					),
				),
			),
			array(
				'id'      => 'newsletter',
				'guide'   => array(
					'section' => 'plugins',
					'label'   => __( 'Setup guide: the Newsletter plugin, and when to install it', 'unhurried' ),
				),
				'title'   => __( 'Collect newsletter signups', 'unhurried' ),
				'text'    => __( 'The free Newsletter plugin keeps subscribers in your own WordPress. Once it is active, its form takes the place of the RSS button in the footer and in Newsletter bands, whenever they were made.', 'unhurried' ),
				'done'    => 'active' === $newsletter['state'] || 'active' === unhurried_plugin_state( 'jetpack' ),
				'actions' => $newsletter['actions'],
			),
			array(
				'id'      => 'forms',
				'guide'   => array(
					'section' => 'plugins',
					'label'   => __( 'Setup guide: Contact Form 7 and WPForms Lite, and when to install them', 'unhurried' ),
				),
				'title'   => __( 'Take messages', 'unhurried' ),
				'text'    => __( 'The Contact page\'s card shows your first form, styled to match, once there is one, whether the page was made before or after. Contact Form 7 makes a form the first time it is activated, and not again once that form is deleted; WPForms Lite starts with none. A Contact page made with Unhurried 1.2.2 or earlier keeps its Email us button: put the plugin\'s form block in its card.', 'unhurried' ),
				'done'    => $has_form,
				'actions' => $has_form ? array() : $forms['actions'],
			),
			array(
				'id'      => 'look',
				'guide'   => array(
					'section' => 'styles',
					'label'   => __( 'Setup guide: the 20 looks, and how to switch', 'unhurried' ),
				),
				'title'   => __( 'Pick a look', 'unhurried' ),
				'text'    => __( 'Try the color and paper styles. Switching never moves your content.', 'unhurried' ),
				'done'    => null,
				'actions' => array(
					array(
						'label'   => __( 'Open Styles', 'unhurried' ),
						'url'     => unhurried_site_editor_url( 'styles' ),
						'primary' => true,
					),
				),
			),
		);

		/**
		 * Filters the setup checklist on the About screen.
		 *
		 * @since 1.2.0
		 * @param array[] $steps Steps.
		 */
		return apply_filters( 'unhurried_setup_steps', $steps );
	}
endif;

if ( ! function_exists( 'unhurried_setup_progress' ) ) :
	/**
	 * Done and total counts of the required (non-optional) steps, and how
	 * many optional steps there are.
	 *
	 * @since 1.2.0
	 * @since 1.2.3 Also optional, the number of optional steps.
	 * @param string[] $only Step ids to count; empty for all of them.
	 * @return array{done:int, total:int, optional:int}
	 */
	function unhurried_setup_progress( $only = array() ) {
		$done     = 0;
		$total    = 0;
		$optional = 0;
		foreach ( unhurried_setup_steps() as $step ) {
			if ( $only && ! in_array( $step['id'], (array) $only, true ) ) {
				continue;
			}
			if ( null === $step['done'] ) {
				++$optional;
				continue;
			}
			++$total;
			$done += $step['done'] ? 1 : 0;
		}
		return array(
			'done'     => $done,
			'total'    => $total,
			'optional' => $optional,
		);
	}
endif;

if ( ! function_exists( 'unhurried_render_setup_card' ) ) :
	/**
	 * Prints the checklist card.
	 *
	 * @since 1.2.0
	 * @return void
	 */
	function unhurried_render_setup_card() {
		$steps    = unhurried_setup_steps();
		$progress = unhurried_setup_progress();
		?>
		<div class="ua-card ua-setup" id="unhurried-setup">
			<div class="ua-setup-head">
				<h2><?php esc_html_e( 'Set up your site', 'unhurried' ); ?></h2>
				<p class="ua-setup-count">
					<?php
					/* translators: 1: Steps done, 2: Steps in total. */
					printf( esc_html__( '%1$d of %2$d done', 'unhurried' ), (int) $progress['done'], (int) $progress['total'] );
					?>
				</p>
			</div>
			<div class="ua-setup-bar" aria-hidden="true"><span style="width:<?php echo esc_attr( (string) ( $progress['total'] ? round( 100 * $progress['done'] / $progress['total'] ) : 0 ) ); ?>%"></span></div>
			<?php
			// Buttons saved at "#" by Unhurried 1.2.0 to 1.2.2 (1.2.3): the theme
			// cannot tell them from an owner's own, so it shows where they are.
			$dead = unhurried_dead_buttons();
			if ( $dead ) :
				?>
			<div class="ua-dead">
				<h3><?php esc_html_e( 'Buttons that lead nowhere', 'unhurried' ); ?></h3>
				<p><?php esc_html_e( 'These pages have buttons that link to #, which goes nowhere. Unhurried 1.2.2 and earlier saved a button that way when the page it leads to did not exist yet. Open each page, select each such button, and set its link or remove it.', 'unhurried' ); ?></p>
				<ul>
					<?php foreach ( $dead as $dead_page ) : ?>
					<li>
						<?php
						echo wp_kses(
							sprintf(
								/* translators: 1: Page title, linked to the editor, 2: Number of buttons. */
								_n( '%1$s: %2$s button', '%1$s: %2$s buttons', (int) $dead_page['count'], 'unhurried' ),
								'<a href="' . esc_url( $dead_page['edit'] ) . '">' . esc_html( $dead_page['title'] ) . '</a>',
								esc_html( number_format_i18n( (int) $dead_page['count'] ) )
							),
							array( 'a' => array( 'href' => array() ) )
						);
						?>
					</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php endif; ?>
			<ol class="ua-steps">
				<?php foreach ( $steps as $step ) : ?>
					<?php
					$state = ( null === $step['done'] ) ? 'is-optional' : ( $step['done'] ? 'is-done' : 'is-todo' );
					$label = ( null === $step['done'] ) ? __( 'Optional', 'unhurried' ) : ( $step['done'] ? __( 'Done', 'unhurried' ) : __( 'To do', 'unhurried' ) );
					?>
					<li class="ua-step <?php echo esc_attr( $state ); ?>">
						<span class="ua-step-mark" aria-hidden="true"><?php echo $step['done'] ? '✓' : ''; ?></span>
						<div>
							<h3><?php echo esc_html( $step['title'] ); ?> <span class="ua-step-state"><?php echo esc_html( $label ); ?></span></h3>
							<p><?php echo esc_html( $step['text'] ); ?></p>
							<?php if ( ! empty( $step['guide']['label'] ) ) : ?>
							<p class="ua-step-guide"><a href="<?php echo esc_url( unhurried_guide_step_url( $step ) ); ?>"><?php echo esc_html( $step['guide']['label'] ); ?></a></p>
							<?php endif; ?>
							<?php if ( ! empty( $step['actions'] ) ) : ?>
							<p class="ua-step-actions">
								<?php foreach ( $step['actions'] as $action ) : ?>
									<?php
									// No second copy of a page: a Create button shows only while
									// its page does not exist (service groups and services are
									// many, so theirs always shows), and a step that is done
									// needs no new page. Add your pages is the exception to the
									// second rule: it counts as done once About, Services and
									// Contact exist, and keeps a Create button for each page
									// still missing (1.2.2; Work, Pricing, Visit and Topics could
									// no longer be made from here). The filtering is done here,
									// not in the steps, so a child theme that swaps a step's
									// Create button for its own (Unhurried Pro) still finds it.
									// A page that exists and is not published yet is opened
									// instead, to be published (1.2.3: a draft Home or Journal
									// left its step with Reading settings, which cannot pick a
									// draft).
									$creates = preg_match( '/[?&]unhurried_page=([a-z0-9_-]+)/', (string) $action['url'], $creates_match ) ? $creates_match[1] : '';
									if ( '' !== $creates ) {
										if ( $step['done'] && 'pages' !== $step['id'] ) {
											continue;
										}
										$waiting = in_array( $creates, array( 'service-group', 'service' ), true ) ? null : unhurried_page_exists( $creates );
										if ( $waiting && 'publish' === $waiting->post_status ) {
											continue;
										}
										if ( $waiting ) {
											$starters = unhurried_starter_pages();
											$action   = array(
												/* translators: %s: Page title. */
												'label'   => sprintf( __( 'Open %s to publish it', 'unhurried' ), isset( $starters[ $creates ] ) ? $starters[ $creates ]['title'] : get_the_title( $waiting ) ),
												'url'     => (string) get_edit_post_link( $waiting->ID, 'raw' ),
												'primary' => true,
											);
										}
									}
									?>
									<a class="button<?php echo ! empty( $action['primary'] ) && ! $step['done'] ? ' button-primary' : ''; ?><?php echo ! empty( $action['done'] ) ? ' ua-is-done' : ''; ?>" href="<?php echo esc_url( $action['url'] ); ?>"><?php echo esc_html( $action['label'] ); ?></a>
								<?php endforeach; ?>
							</p>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
		<?php
	}
endif;

if ( ! function_exists( 'unhurried_guide_step_anchor' ) ) :
	/**
	 * The setup guide's anchor for one checklist step, inside its section.
	 *
	 * Empty until the guide on unhurried.skin has an anchor per step: a step's
	 * link then opens its section. The anchors are filled in here once the
	 * live guide carries them, never before, so no link leads to an anchor
	 * that is not there.
	 *
	 * @since 1.2.3
	 * @param string $step_id A step's id, e.g. 'home'.
	 * @return string The anchor's id, or ''.
	 */
	function unhurried_guide_step_anchor( $step_id ) {
		$anchors = array();
		/**
		 * Filters the setup guide's anchors for the checklist's steps.
		 *
		 * @since 1.2.3
		 * @param string[] $anchors Step id => anchor id on the guide page. Empty: each step links to its section.
		 */
		$anchors = (array) apply_filters( 'unhurried_guide_step_anchors', $anchors );
		return isset( $anchors[ $step_id ] ) ? sanitize_key( (string) $anchors[ $step_id ] ) : '';
	}
endif;

if ( ! function_exists( 'unhurried_guide_step_url' ) ) :
	/**
	 * The setup guide's address for one checklist step: its own anchor when
	 * the guide has one (unhurried_guide_step_anchor()), else its section.
	 *
	 * @since 1.2.3
	 * @param array $step A step from unhurried_setup_steps().
	 * @return string Not escaped.
	 */
	function unhurried_guide_step_url( $step ) {
		$anchor = isset( $step['id'] ) ? unhurried_guide_step_anchor( (string) $step['id'] ) : '';
		if ( '' === $anchor ) {
			$anchor = isset( $step['guide']['section'] ) ? (string) $step['guide']['section'] : '';
		}
		return unhurried_guide_url( $anchor );
	}
endif;
