<?php
/**
 * Links, forms and signups that follow the site (1.2.3).
 *
 * A ready-made page used to keep what was true on the day it was made: a
 * button to Contact made before the Contact page existed linked to "#" for
 * good, a Contact page made before a form kept its Email us button, and a
 * footer saved before the Newsletter plugin kept its RSS button. The setup
 * checklist's own order led there. Now:
 *
 * - A pattern button whose page does not exist yet links to a marker,
 *   "#unhurried-page-contact" (unhurried_page_link()). When the page is shown
 *   the marker becomes the page's address, or, while that page is not
 *   published, the button is left out: visitors never meet a dead button,
 *   and the button appears by itself once the page is published.
 * - The Contact card's Email us button, which stands in for a form, gives
 *   way to the first form of Contact Form 7 or WPForms once one exists. Made
 *   with 1.2.3 it sits in a slot (the class unhurried-form-slot); made with
 *   1.2.0 to 1.2.2 it is found in its card (a column styled Card).
 * - The RSS button of the footer's newsletter row and of the Newsletter band
 *   (unhurried-footer-newsletter__rss; a feed button in an unhurried-signup
 *   column, both since 1.2.0) gives way to the newsletter plugin's form once
 *   one is active.
 *
 * Only the theme's own button gives way: Email us while it still mails the
 * placeholder address, hello@example.com (example.com is reserved and takes
 * no mail), and an RSS button while it still links the site's feed. A button
 * whose link the owner set is theirs and stays.
 *
 * Nothing saved is changed: all of this happens when a page is shown, so a
 * page edited later keeps the marker or slot, and an owner who replaces the
 * button or its link replaces the marker with it. A plain "#" saved by
 * Unhurried 1.2.0 to 1.2.2 cannot be told from one an owner chose, so it is
 * left as it is; About Unhurried lists the pages that hold one
 * (unhurried_dead_buttons()).
 *
 * @package Unhurried
 * @author  Moses Atia Poston, Switch Case Studio
 * @copyright 2026 Moses Atia Poston, Switch Case Studio
 * @license GPL-2.0-or-later
 * @since 1.2.3
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Not a page: this file only runs inside WordPress.
}

/* ── Markers ─────────────────────────────────────────────────────────────── */

if ( ! function_exists( 'unhurried_page_marker' ) ) :
	/**
	 * The link a pattern button gets while its page does not exist yet.
	 *
	 * @since 1.2.3
	 * @param string $slug The page's key, e.g. 'contact'.
	 * @return string A fragment, "#unhurried-page-contact", which the theme turns into the page's address when the page is shown.
	 */
	function unhurried_page_marker( $slug ) {
		return '#unhurried-page-' . sanitize_key( (string) $slug );
	}
endif;

if ( ! function_exists( 'unhurried_marker_slug' ) ) :
	/**
	 * The page key a link waits for, when its address is a page marker.
	 *
	 * Read from the address as WordPress's HTML API decodes it, so a marker
	 * written with single quotes, an entity (&#035;) or in capitals is one too.
	 *
	 * @since 1.2.3
	 * @param string|null|bool $href A link's address from WP_HTML_Tag_Processor::get_attribute().
	 * @return string The key, e.g. 'contact', or ''.
	 */
	function unhurried_marker_slug( $href ) {
		return ( is_string( $href ) && preg_match( '/^\s*#unhurried-page-([a-z0-9_-]+)\s*$/i', $href, $match ) ) ? strtolower( $match[1] ) : '';
	}
endif;

if ( ! function_exists( 'unhurried_marker_target' ) ) :
	/**
	 * The address a marker leads to: its page's once published, else ''.
	 *
	 * @since 1.2.3
	 * @param string $slug The page's key.
	 * @return string
	 */
	function unhurried_marker_target( $slug ) {
		static $found = array();

		$slug = sanitize_key( (string) $slug );
		if ( ! isset( $found[ $slug ] ) ) {
			$found[ $slug ] = (string) unhurried_page_link( $slug, '' );
		}
		return $found[ $slug ];
	}
endif;

if ( ! function_exists( 'unhurried_resolve_page_markers' ) ) :
	/**
	 * Turns page markers into addresses when a block is shown.
	 *
	 * A link to a published page gets its address. A button whose page is not
	 * published is left out, and so is a row of buttons left empty by it; a
	 * link in text keeps its words without the link. Links are found, and
	 * their addresses changed or removed, by WordPress's HTML API, so how the
	 * link was written (quotes, entities, capitals) does not matter.
	 *
	 * @since 1.2.3
	 * @param string $block_content Rendered block.
	 * @param array  $block         Parsed block.
	 * @return string
	 */
	function unhurried_resolve_page_markers( $block_content, $block ) {
		if ( false === stripos( (string) $block_content, 'unhurried-page-' ) || ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
			return $block_content;
		}
		$waiting = 0;
		$tags    = new WP_HTML_Tag_Processor( $block_content );
		while ( $tags->next_tag( 'A' ) ) {
			$slug = unhurried_marker_slug( $tags->get_attribute( 'href' ) );
			if ( '' === $slug ) {
				continue;
			}
			$url = unhurried_marker_target( $slug );
			if ( '' !== $url ) {
				$tags->set_attribute( 'href', $url );
				continue;
			}
			// Its page is not published: no address, so it is no longer a link.
			$tags->remove_attribute( 'href' );
			$tags->set_attribute( 'data-unhurried-waiting', $slug );
			++$waiting;
		}
		$html = $tags->get_updated_html();
		if ( ! $waiting ) {
			return $html;
		}
		if ( isset( $block['blockName'] ) && 'core/button' === $block['blockName'] ) {
			return '';
		}
		return unhurried_unwrap_waiting_links( $html );
	}
endif;
add_filter( 'render_block', 'unhurried_resolve_page_markers', 10, 2 );

if ( ! function_exists( 'unhurried_unwrap_waiting_links' ) ) :
	/**
	 * Takes the words of a waiting link out of it: the link's own tags go, what
	 * they held stays, read and written by WordPress's HTML processor. Where
	 * the processor cannot read the markup, the markup stays as it is; the
	 * link already has no address.
	 *
	 * @since 1.2.3
	 * @param string $html A block's markup, its waiting links marked data-unhurried-waiting.
	 * @return string
	 */
	function unhurried_unwrap_waiting_links( $html ) {
		if ( ! class_exists( 'WP_HTML_Processor' ) || ! method_exists( 'WP_HTML_Processor', 'serialize_token' ) ) {
			return $html;
		}
		$processor = WP_HTML_Processor::create_fragment( $html );
		if ( ! $processor ) {
			return $html;
		}
		$out    = '';
		$depths = array();
		while ( $processor->next_token() ) {
			if ( '#tag' === $processor->get_token_type() && 'A' === $processor->get_tag() ) {
				if ( ! $processor->is_tag_closer() && null !== $processor->get_attribute( 'data-unhurried-waiting' ) ) {
					$depths[] = $processor->get_current_depth();
					continue;
				}
				if ( $processor->is_tag_closer() && $depths && end( $depths ) - 1 === $processor->get_current_depth() ) {
					array_pop( $depths );
					continue;
				}
			}
			$out .= $processor->serialize_token();
		}
		return null === $processor->get_last_error() ? $out : $html;
	}
endif;

if ( ! function_exists( 'unhurried_drop_empty_buttons' ) ) :
	/**
	 * Leaves out a row of buttons that has no button left (every one of them
	 * waits for a page that is not published yet).
	 *
	 * @since 1.2.3
	 * @param string $block_content Rendered Buttons block.
	 * @param array  $block         Parsed block.
	 * @return string
	 */
	function unhurried_drop_empty_buttons( $block_content, $block ) {
		if ( empty( $block['innerBlocks'] ) || false !== strpos( (string) $block_content, 'wp-block-button__link' ) ) {
			return $block_content;
		}
		foreach ( $block['innerBlocks'] as $inner ) {
			if ( isset( $inner['innerHTML'] ) && false !== stripos( (string) $inner['innerHTML'], 'unhurried-page-' ) ) {
				return '';
			}
		}
		return $block_content;
	}
endif;
add_filter( 'render_block_core/buttons', 'unhurried_drop_empty_buttons', 10, 2 );

if ( ! function_exists( 'unhurried_slot_block' ) ) :
	/**
	 * The first block of some block markup, parsed, for a slot to show.
	 *
	 * @since 1.2.3
	 * @param string $markup Block markup, e.g. from unhurried_contact_form().
	 * @return array|null
	 */
	function unhurried_slot_block( $markup ) {
		foreach ( parse_blocks( (string) $markup ) as $parsed ) {
			if ( ! empty( $parsed['blockName'] ) ) {
				return $parsed;
			}
		}
		return null;
	}
endif;

if ( ! function_exists( 'unhurried_has_class' ) ) :
	/**
	 * Whether a parsed block carries a class in its Additional CSS class(es).
	 *
	 * @since 1.2.3
	 * @param array  $block Parsed block.
	 * @param string $name  Class name.
	 * @return bool
	 */
	function unhurried_has_class( $block, $name ) {
		$classes = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
		return in_array( $name, preg_split( '/\s+/', $classes ), true );
	}
endif;

if ( ! function_exists( 'unhurried_button_href' ) ) :
	/**
	 * The link a parsed Button block was saved with.
	 *
	 * @since 1.2.3
	 * @param array $button Parsed core/button block.
	 * @return string Decoded, or '' when the button has no link.
	 */
	function unhurried_button_href( $button ) {
		$html = isset( $button['blockName'], $button['innerHTML'] ) && 'core/button' === $button['blockName'] ? (string) $button['innerHTML'] : '';
		return preg_match( '/<a\b[^>]*\bhref="([^"]*)"/', $html, $match ) ? html_entity_decode( $match[1], ENT_QUOTES ) : '';
	}
endif;

if ( ! function_exists( 'unhurried_is_mail_placeholder' ) ) :
	/**
	 * Whether a row of buttons is the Contact card's own Email us: one button
	 * that still mails the placeholder address the theme saves,
	 * hello@example.com (example.com is reserved and takes no mail). An owner
	 * who set an address made the button theirs.
	 *
	 * @since 1.2.3
	 * @param array $buttons Parsed core/buttons block.
	 * @return bool
	 */
	function unhurried_is_mail_placeholder( $buttons ) {
		if ( empty( $buttons['innerBlocks'] ) || 1 !== count( $buttons['innerBlocks'] ) ) {
			return false;
		}
		return 'mailto:hello@example.com' === strtolower( unhurried_button_href( $buttons['innerBlocks'][0] ) );
	}
endif;

if ( ! function_exists( 'unhurried_is_feed_link' ) ) :
	/**
	 * Whether a saved link is this site's feed, as the theme's RSS buttons
	 * were saved with it (get_feed_link() on the day; the site may since have
	 * moved to https, or between plain and pretty permalinks).
	 *
	 * @since 1.2.3
	 * @param string $href A saved link.
	 * @return bool
	 */
	function unhurried_is_feed_link( $href ) {
		$href = (string) $href;
		if ( '' === $href ) {
			return false;
		}
		if ( get_feed_link() === $href ) {
			return true;
		}
		$home = (string) preg_replace( '#^https?:#i', '', untrailingslashit( home_url() ) );
		$link = (string) preg_replace( '#^https?:#i', '', $href );
		if ( '' === $home || 0 !== strpos( $link, $home ) ) {
			return false;
		}
		return (bool) preg_match( '#^/(?:feed/?|\?feed=[a-z0-9_-]+)$#i', substr( $link, strlen( $home ) ) );
	}
endif;

if ( ! function_exists( 'unhurried_fill_slots' ) ) :
	/**
	 * Shows a form where the theme left a stand-in for one, once there is one.
	 *
	 * - The Contact card's Email us (unhurried_is_mail_placeholder()), in its
	 *   slot (the class unhurried-form-slot, since 1.2.3) or in its card (a
	 *   column styled Card, as 1.2.0 to 1.2.2 saved it), gives way to the
	 *   first form of Contact Form 7 or WPForms (unhurried_contact_form()).
	 * - In the footer's newsletter row (unhurried-footer-newsletter) and in a
	 *   Newsletter band's column (unhurried-signup), the RSS button the theme
	 *   placed gives way to the newsletter plugin's form
	 *   (unhurried_newsletter_form()), and the footer's line about feed
	 *   readers to its line about email, while both are still the theme's.
	 *
	 * Runs before the block is rendered, on the block as saved; the saved page
	 * does not change.
	 *
	 * @since 1.2.3
	 * @param array $parsed_block Parsed block.
	 * @return array
	 */
	function unhurried_fill_slots( $parsed_block ) {
		$name = isset( $parsed_block['blockName'] ) ? (string) $parsed_block['blockName'] : '';
		if ( 'core/buttons' === $name && unhurried_has_class( $parsed_block, 'unhurried-form-slot' ) ) {
			$form = unhurried_is_mail_placeholder( $parsed_block ) ? unhurried_slot_block( unhurried_contact_form() ) : null;
			return $form ? $form : $parsed_block;
		}
		if ( 'core/column' === $name && unhurried_has_class( $parsed_block, 'is-style-card' ) && ! empty( $parsed_block['innerBlocks'] ) ) {
			foreach ( $parsed_block['innerBlocks'] as $i => $inner ) {
				if ( isset( $inner['blockName'] ) && 'core/buttons' === $inner['blockName'] && unhurried_is_mail_placeholder( $inner ) ) {
					$form = unhurried_slot_block( unhurried_contact_form() );
					if ( $form ) {
						$parsed_block['innerBlocks'][ $i ] = $form;
					}
					break;
				}
			}
			return $parsed_block;
		}
		$footer = 'core/group' === $name && unhurried_has_class( $parsed_block, 'unhurried-footer-newsletter' );
		$band   = 'core/column' === $name && unhurried_has_class( $parsed_block, 'unhurried-signup' );
		if ( ( ! $footer && ! $band ) || empty( $parsed_block['innerBlocks'] ) ) {
			return $parsed_block;
		}
		foreach ( $parsed_block['innerBlocks'] as $i => $inner ) {
			if ( ! isset( $inner['blockName'] ) || 'core/buttons' !== $inner['blockName'] || empty( $inner['innerBlocks'] ) || 1 !== count( $inner['innerBlocks'] ) ) {
				continue;
			}
			$button = $inner['innerBlocks'][0];
			$is_rss = unhurried_is_feed_link( unhurried_button_href( $button ) ) && ( ! $footer || unhurried_has_class( $button, 'unhurried-footer-newsletter__rss' ) );
			if ( ! $is_rss ) {
				continue;
			}
			$form = unhurried_slot_block( unhurried_newsletter_form() );
			if ( ! $form ) {
				return $parsed_block;
			}
			$parsed_block['innerBlocks'][ $i ] = $form;
			if ( $footer ) {
				$parsed_block = unhurried_swap_footer_line( $parsed_block );
			}
			return $parsed_block;
		}
		return $parsed_block;
	}
endif;
add_filter( 'render_block_data', 'unhurried_fill_slots' );

if ( ! function_exists( 'unhurried_swap_footer_line' ) ) :
	/**
	 * The footer newsletter row's line about feed readers, when it is still the
	 * theme's, becomes its line about email, to sit with the form.
	 *
	 * @since 1.2.3
	 * @param array $parsed_block The footer's newsletter row, parsed.
	 * @return array
	 */
	function unhurried_swap_footer_line( $parsed_block ) {
		$from = __( 'Follow new posts in your feed reader.', 'unhurried' );
		$to   = __( 'New posts by email, now and then.', 'unhurried' );
		foreach ( $parsed_block['innerBlocks'] as $i => $inner ) {
			if ( ! isset( $inner['blockName'] ) || 'core/paragraph' !== $inner['blockName'] || trim( wp_strip_all_tags( (string) $inner['innerHTML'] ) ) !== $from ) {
				continue;
			}
			$swap = str_replace( esc_html( $from ), esc_html( $to ), (string) $inner['innerHTML'] );

			$parsed_block['innerBlocks'][ $i ]['innerHTML']    = $swap;
			$parsed_block['innerBlocks'][ $i ]['innerContent'] = array( $swap );
		}
		return $parsed_block;
	}
endif;

if ( ! function_exists( 'unhurried_dead_buttons' ) ) :
	/**
	 * Pages whose buttons link to a plain "#", which leads nowhere.
	 *
	 * Unhurried 1.2.0 to 1.2.2 wrote "#" into a ready-made page's button when
	 * the page it points to did not exist yet. Such a "#" cannot be told from
	 * one an owner chose, so it is not changed; About Unhurried lists the
	 * pages that hold one, for the owner to set each link.
	 *
	 * @since 1.2.3
	 * @return array[] Each: id, title, count, edit (the editor's address).
	 */
	function unhurried_dead_buttons() {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- About Unhurried only: one read of the pages whose saved content holds a button at "#", which no WordPress query offers.
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT ID, post_content FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status IN ( 'publish', 'future', 'private', 'pending', 'draft' ) AND post_content LIKE %s ORDER BY menu_order, post_title",
				'%' . $wpdb->esc_like( 'href="#"' ) . '%'
			)
		);

		$pages = array();
		foreach ( (array) $rows as $row ) {
			$count = preg_match_all( '/<a\b[^>]*\bclass="[^"]*\bwp-block-button__link\b[^"]*"[^>]*\bhref="#"/', (string) $row->post_content );
			if ( $count ) {
				$pages[] = array(
					'id'    => (int) $row->ID,
					'title' => get_the_title( (int) $row->ID ),
					'count' => (int) $count,
					'edit'  => (string) get_edit_post_link( (int) $row->ID, 'raw' ),
				);
			}
		}
		return $pages;
	}
endif;
