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
 *   column, both since 1.2.0), and a 1.1 band's Ask for the letter button,
 *   give way to the newsletter plugin's form once one is active.
 *
 * Only the theme's own button gives way, as the theme saved it: its words,
 * and its address (Email us and Ask for the letter mail hello@example.com, a
 * reserved domain that takes no mail; RSS links the site's feed). A button
 * the owner changed is theirs and stays. Where the card, the band or the
 * footer already holds a form the owner put there, no second one is added:
 * an Email us or Ask for the letter button the theme left there goes (it
 * mails nobody), an RSS button stays (it works).
 *
 * Nothing saved is changed: all of this happens when a page is shown, so a
 * page edited later keeps the marker or slot. About Unhurried lists buttons
 * waiting for a page (and lets the owner name a page at another address),
 * offers to write resolved addresses into the pages for good, and lists
 * buttons at a plain "#", which 1.2.0 to 1.2.2 saved and which cannot be
 * told from an owner's own.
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
	 * published is left out, and so is a row of buttons left empty by it; any
	 * other such link keeps what it holds, words or a picture, without the link. Links are found, and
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

/* ── Slots: a form or signup where the theme left a stand-in ─────────────── */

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
		if ( '' === $html || ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
			return '';
		}
		$tags = new WP_HTML_Tag_Processor( $html );
		$href = $tags->next_tag( 'A' ) ? $tags->get_attribute( 'href' ) : '';
		return is_string( $href ) ? trim( $href ) : '';
	}
endif;

if ( ! function_exists( 'unhurried_button_words' ) ) :
	/**
	 * The words a parsed Button block shows.
	 *
	 * @since 1.2.3
	 * @param array $button Parsed core/button block.
	 * @return string
	 */
	function unhurried_button_words( $button ) {
		$html = isset( $button['innerHTML'] ) ? (string) $button['innerHTML'] : '';
		return trim( preg_replace( '/\s+/', ' ', html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES ) ) );
	}
endif;

if ( ! function_exists( 'unhurried_theme_button' ) ) :
	/**
	 * Which of the theme's stand-in buttons a row of buttons is, as the theme
	 * saved it: one button with the theme's words and address.
	 *
	 * - 'mail': Email us, mailing hello@example.com (the Contact card, 1.2.0 on);
	 * - 'letter': Ask for the letter, mailing hello@example.com with the subject
	 *   The letter (the Newsletter band of 1.1);
	 * - 'rss': Subscribe by RSS, linking the site's feed (footer and band, 1.2.0 on).
	 *
	 * @since 1.2.3
	 * @param array $row Parsed core/buttons block.
	 * @return string The kind, or '' for anything else (an owner's button among them).
	 */
	function unhurried_theme_button( $row ) {
		if ( ! isset( $row['blockName'] ) || 'core/buttons' !== $row['blockName'] || empty( $row['innerBlocks'] ) || 1 !== count( $row['innerBlocks'] ) ) {
			return '';
		}
		$button = $row['innerBlocks'][0];
		$href   = unhurried_button_href( $button );
		$words  = unhurried_button_words( $button );
		$said   = static function ( $english, $translated ) use ( $words ) {
			return $words === $english || $words === $translated;
		};
		if ( 'mailto:hello@example.com' === strtolower( $href ) && $said( 'Email us', __( 'Email us', 'unhurried' ) ) ) {
			return 'mail';
		}
		if ( 'mailto:hello@example.com?subject=the%20letter' === strtolower( $href ) && $said( 'Ask for the letter', __( 'Ask for the letter', 'unhurried' ) ) ) {
			return 'letter';
		}
		if ( unhurried_is_feed_link( $href ) && $said( 'Subscribe by RSS', __( 'Subscribe by RSS', 'unhurried' ) ) ) {
			return 'rss';
		}
		return '';
	}
endif;

if ( ! function_exists( 'unhurried_is_mail_placeholder' ) ) :
	/**
	 * Whether a row of buttons is the Contact card's own Email us, as the
	 * theme saved it (unhurried_theme_button()).
	 *
	 * @since 1.2.3
	 * @param array $buttons Parsed core/buttons block.
	 * @return bool
	 */
	function unhurried_is_mail_placeholder( $buttons ) {
		return 'mail' === unhurried_theme_button( $buttons );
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

if ( ! function_exists( 'unhurried_holds_form' ) ) :
	/**
	 * Whether a parsed block, or anything in it, is a form someone placed:
	 * a form plugin's block (Contact Form 7, WPForms, Jetpack, Newsletter and
	 * other form, contact or subscription blocks), a known form shortcode, or
	 * a form element in a Custom HTML or Shortcode block. A search box is not
	 * counted.
	 *
	 * @since 1.2.3
	 * @param array $block Parsed block.
	 * @return bool
	 */
	function unhurried_holds_form( $block ) {
		$name = isset( $block['blockName'] ) ? (string) $block['blockName'] : '';
		if ( 'core/search' === $name ) {
			return false;
		}
		if ( '' !== $name && 0 !== strpos( $name, 'core/' ) && preg_match( '#(^|[/-])(forms?|contact-form|subscriptions?|subscribe|newsletter|signup|optin)([/-]|$)#', $name ) ) {
			return true;
		}
		$html = isset( $block['innerHTML'] ) ? (string) $block['innerHTML'] : '';
		if ( '' !== trim( $html ) ) {
			if ( preg_match( '/\[(contact-form-7|contact-form|wpcf7|wpforms|newsletter_form|newsletter|jetpack_subscription_form|jetpack_subscribe|gravityforms?|ninja_forms?|formidable|forminator_form|fluentform|mc4wp_form|mailpoet_form|everest_form)[\s\]]/i', $html ) ) {
				return true;
			}
			if ( false !== stripos( $html, '<form' ) && class_exists( 'WP_HTML_Tag_Processor' ) ) {
				$tags = new WP_HTML_Tag_Processor( $html );
				while ( $tags->next_tag( 'FORM' ) ) {
					$role  = (string) $tags->get_attribute( 'role' );
					$class = (string) $tags->get_attribute( 'class' );
					if ( 'search' !== strtolower( $role ) && false === stripos( $class, 'search' ) ) {
						return true;
					}
				}
			}
		}
		foreach ( isset( $block['innerBlocks'] ) ? (array) $block['innerBlocks'] : array() as $inner ) {
			if ( unhurried_holds_form( $inner ) ) {
				return true;
			}
		}
		return false;
	}
endif;

if ( ! function_exists( 'unhurried_find_stand_ins' ) ) :
	/**
	 * The theme's stand-in rows in a tree of parsed blocks, with what each
	 * needs: its kind ('contact' or 'newsletter'), the button it holds
	 * (unhurried_theme_button(), '' when the owner changed it), the path to
	 * the row (indexes into innerBlocks), the path to its container, and the
	 * path to its scope: the Card column it sits in (Contact), the band
	 * (signup column, its columns and the group around them) or the whole
	 * tree (the footer's newsletter row: the footer).
	 *
	 * @since 1.2.3
	 * @param array $node      Parsed block.
	 * @param int[] $path      Path to $node.
	 * @param array $ancestors Ancestors of $node, nearest last: each array( 'path' => int[], 'block' => array ).
	 * @return array[]
	 */
	function unhurried_find_stand_ins( $node, $path = array(), $ancestors = array() ) {
		$found = array();
		if ( empty( $node['innerBlocks'] ) ) {
			return $found;
		}
		$name   = isset( $node['blockName'] ) ? (string) $node['blockName'] : '';
		$card   = 'core/column' === $name && unhurried_has_class( $node, 'is-style-card' );
		$row    = 'core/group' === $name && unhurried_has_class( $node, 'unhurried-footer-newsletter' );
		$signup = 'core/column' === $name && unhurried_has_class( $node, 'unhurried-signup' );
		$self   = array(
			'path'  => $path,
			'block' => $node,
		);
		$chain  = array_merge( $ancestors, array( $self ) );
		foreach ( $node['innerBlocks'] as $i => $inner ) {
			$here = array_merge( $path, array( $i ) );
			if ( isset( $inner['blockName'] ) && 'core/buttons' === $inner['blockName'] ) {
				$button = unhurried_theme_button( $inner );
				$slot   = unhurried_has_class( $inner, 'unhurried-form-slot' );
				if ( $slot || ( $card && 'mail' === $button ) ) {
					// The Card column it sits in, else its container.
					$scope = $path;
					foreach ( array_reverse( $chain ) as $up ) {
						if ( isset( $up['block']['blockName'] ) && 'core/column' === $up['block']['blockName'] && unhurried_has_class( $up['block'], 'is-style-card' ) ) {
							$scope = $up['path'];
							break;
						}
					}
					$found[] = array(
						'kind'      => 'contact',
						'button'    => 'mail' === $button ? 'mail' : '',
						'row'       => $here,
						'container' => $path,
						'scope'     => $scope,
					);
					continue;
				}
				$footer_rss = $row && 'rss' === $button && unhurried_has_class( $inner['innerBlocks'][0], 'unhurried-footer-newsletter__rss' );
				$band_own   = $signup && in_array( $button, array( 'rss', 'letter' ), true );
				if ( $footer_rss || $band_own ) {
					// The footer: the whole tree. The band: the group around its columns.
					$scope = array();
					if ( $band_own ) {
						$scope = $path;
						$count = count( $chain );
						if ( $count >= 3 && 'core/group' === ( isset( $chain[ $count - 3 ]['block']['blockName'] ) ? $chain[ $count - 3 ]['block']['blockName'] : '' ) ) {
							$scope = $chain[ $count - 3 ]['path'];
						} elseif ( $count >= 2 ) {
							$scope = $chain[ $count - 2 ]['path'];
						}
					}
					$found[] = array(
						'kind'      => 'newsletter',
						'button'    => $button,
						'footer'    => $footer_rss,
						'row'       => $here,
						'container' => $path,
						'scope'     => $scope,
					);
					continue;
				}
			}
			$found = array_merge( $found, unhurried_find_stand_ins( $inner, $here, $chain ) );
		}
		return $found;
	}
endif;

if ( ! function_exists( 'unhurried_block_at' ) ) :
	/**
	 * The parsed block at a path in a tree.
	 *
	 * @since 1.2.3
	 * @param array $tree Parsed block.
	 * @param int[] $path Indexes into innerBlocks.
	 * @return array
	 */
	function unhurried_block_at( $tree, $path ) {
		foreach ( $path as $i ) {
			$tree = $tree['innerBlocks'][ $i ];
		}
		return $tree;
	}
endif;

if ( ! function_exists( 'unhurried_block_put' ) ) :
	/**
	 * Puts a parsed block at a path in a tree, or, given null, takes the block
	 * at that path out (with its place in the parent's innerContent).
	 *
	 * @since 1.2.3
	 * @param array      $tree  Parsed block.
	 * @param int[]      $path  Indexes into innerBlocks; never empty.
	 * @param array|null $block The block to put there, or null.
	 * @return array The tree.
	 */
	function unhurried_block_put( $tree, $path, $block ) {
		$i = array_shift( $path );
		if ( $path ) {
			$tree['innerBlocks'][ $i ] = unhurried_block_put( $tree['innerBlocks'][ $i ], $path, $block );
			return $tree;
		}
		if ( null !== $block ) {
			$tree['innerBlocks'][ $i ] = $block;
			return $tree;
		}
		// Out: the block, and the n-th null in innerContent, which stands for it.
		array_splice( $tree['innerBlocks'], $i, 1 );
		$seen = -1;
		foreach ( $tree['innerContent'] as $at => $chunk ) {
			if ( null === $chunk && ++$seen === $i ) {
				array_splice( $tree['innerContent'], $at, 1 );
				break;
			}
		}
		return $tree;
	}
endif;

if ( ! function_exists( 'unhurried_fill_slots' ) ) :
	/**
	 * Shows a form where the theme left a stand-in for one, once there is one.
	 *
	 * Runs on each top-level block before it is shown (posts, templates,
	 * template parts and patterns each start their own tree), so each stand-in
	 * is seen with its card, band or footer around it. For each:
	 *
	 * - Where its card (or band, or footer) already holds a form someone put
	 *   there, no second one is added. The theme's Email us or Ask for the
	 *   letter button then goes, since it mails nobody; an RSS button stays.
	 * - Else, while it is still the theme's button, it gives way to the first
	 *   Contact Form 7 or WPForms form (unhurried_contact_form()), or to the
	 *   newsletter plugin's form (unhurried_newsletter_form()), with the
	 *   footer's line about feed readers becoming its line about email.
	 *
	 * The saved page does not change.
	 *
	 * @since 1.2.3
	 * @param array         $parsed_block Parsed block.
	 * @param array         $source_block The block as parsed, before filters.
	 * @param WP_Block|null $parent_block The block it sits in, or null at the top.
	 * @return array
	 */
	function unhurried_fill_slots( $parsed_block, $source_block = array(), $parent_block = null ) {
		if ( null !== $parent_block || empty( $parsed_block['blockName'] ) ) {
			return $parsed_block;
		}
		if ( 'core/buttons' === $parsed_block['blockName'] && unhurried_has_class( $parsed_block, 'unhurried-form-slot' ) ) {
			// A slot left at the top of a page, with no card around it: the page is its scope.
			$post = get_post();
			$page = $post ? parse_blocks( (string) $post->post_content ) : array();
			$held = false;
			foreach ( $page as $block ) {
				$held = $held || unhurried_holds_form( $block );
			}
			if ( $held ) {
				return 'mail' === unhurried_theme_button( $parsed_block ) ? unhurried_empty_block() : $parsed_block;
			}
			$form = 'mail' === unhurried_theme_button( $parsed_block ) ? unhurried_slot_block( unhurried_contact_form() ) : null;
			return $form ? $form : $parsed_block;
		}
		$stand_ins = unhurried_find_stand_ins( $parsed_block );
		// Last first, so a row taken out leaves the paths of the earlier ones as they are.
		foreach ( array_reverse( $stand_ins ) as $spot ) {
			$held = unhurried_holds_form( unhurried_block_at( $parsed_block, $spot['scope'] ) );
			if ( $held ) {
				if ( in_array( $spot['button'], array( 'mail', 'letter' ), true ) ) {
					$parsed_block = unhurried_block_put( $parsed_block, $spot['row'], null );
				}
				continue;
			}
			if ( '' === $spot['button'] ) {
				continue;
			}
			$form = unhurried_slot_block( 'contact' === $spot['kind'] ? unhurried_contact_form() : unhurried_newsletter_form() );
			if ( ! $form ) {
				continue;
			}
			$parsed_block = unhurried_block_put( $parsed_block, $spot['row'], $form );
			if ( ! empty( $spot['footer'] ) ) {
				$parsed_block = $spot['container']
					? unhurried_block_put( $parsed_block, $spot['container'], unhurried_swap_footer_line( unhurried_block_at( $parsed_block, $spot['container'] ) ) )
					: unhurried_swap_footer_line( $parsed_block );
			}
		}
		return $parsed_block;
	}
endif;
add_filter( 'render_block_data', 'unhurried_fill_slots', 10, 3 );

if ( ! function_exists( 'unhurried_empty_block' ) ) :
	/**
	 * A parsed block that shows nothing, to stand where a block is left out.
	 *
	 * @since 1.2.3
	 * @return array
	 */
	function unhurried_empty_block() {
		return array(
			'blockName'    => 'core/html',
			'attrs'        => array(),
			'innerBlocks'  => array(),
			'innerHTML'    => '',
			'innerContent' => array( '' ),
		);
	}
endif;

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

/* ── What About Unhurried shows: buttons waiting, lasting links, buttons at "#" ── */

if ( ! function_exists( 'unhurried_candidate_links' ) ) :
	/**
	 * The links in some saved content that could be a button at a plain "#"
	 * or a page marker: found by their text ('href="#"', 'unhurried-page-'),
	 * then each link tag read by WordPress's HTML API on its own, so a long
	 * page is not parsed whole.
	 *
	 * @since 1.2.3
	 * @param string $content Saved post content.
	 * @return array[] Each: array( address as the HTML API reads it, whether it is a Button block's link ).
	 */
	function unhurried_candidate_links( $content ) {
		$content = (string) $content;
		$length  = strlen( $content );
		$found   = array();
		$seen    = array();
		foreach ( array( 'href="#"', 'unhurried-page-' ) as $needle ) {
			$at = stripos( $content, $needle );
			while ( false !== $at ) {
				$open  = strrpos( $content, '<', $at - $length );
				$close = strpos( $content, '>', $at );
				$next  = $at + strlen( $needle );
				$at    = $next < $length ? stripos( $content, $needle, $next ) : false;
				if ( false === $open || false === $close || isset( $seen[ $open ] ) || ! preg_match( '/^<a[\s>]/i', substr( $content, $open, 3 ) ) ) {
					continue;
				}
				$seen[ $open ] = true;
				$tags          = new WP_HTML_Tag_Processor( substr( $content, $open, $close - $open + 1 ) );
				if ( $tags->next_tag( 'A' ) ) {
					$found[] = array( $tags->get_attribute( 'href' ), $tags->has_class( 'wp-block-button__link' ) );
				}
			}
		}
		return $found;
	}
endif;

if ( ! function_exists( 'unhurried_link_scan' ) ) :
	/**
	 * Reads every page, post, template, template part and synced pattern
	 * (not in the trash) for buttons at a plain "#" and for page markers.
	 * One database read, run on About Unhurried and by its actions only,
	 * never on other screens or on the front end; kept for ten minutes
	 * (transient unhurried_link_scan), and forgotten whenever content is
	 * saved or deleted, a page is chosen for a key, or the theme changes
	 * version.
	 *
	 * @since 1.2.3
	 * @param bool $fresh Read again even when a recent read is kept.
	 * @return array{dead: array<int,int>, waiting: array<string,array<int,int>>, resolved: array<int,int>} Post ID => count; waiting by page key.
	 */
	function unhurried_link_scan( $fresh = false ) {
		global $wpdb;

		$version = (string) wp_get_theme( get_template() )->get( 'Version' );
		if ( ! $fresh ) {
			$kept = get_transient( 'unhurried_link_scan' );
			if ( is_array( $kept ) && isset( $kept['version'], $kept['scan'] ) && $version === $kept['version'] ) {
				return $kept['scan'];
			}
		}
		$out = array(
			'dead'     => array(),
			'waiting'  => array(),
			'resolved' => array(),
		);
		if ( ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
			return $out;
		}
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- About Unhurried only, and kept as a transient: one read of the content that holds a button at "#" or a page marker, which no WordPress query offers.
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT ID, post_content FROM {$wpdb->posts} WHERE post_type IN ( 'page', 'post', 'wp_template', 'wp_template_part', 'wp_block' ) AND post_status IN ( 'publish', 'future', 'private', 'pending', 'draft' ) AND ( post_content LIKE %s OR post_content LIKE %s ) ORDER BY post_type, menu_order, post_title",
				'%' . $wpdb->esc_like( 'href="#"' ) . '%',
				'%' . $wpdb->esc_like( 'unhurried-page-' ) . '%'
			)
		);

		foreach ( (array) $rows as $row ) {
			$id = (int) $row->ID;
			foreach ( unhurried_candidate_links( (string) $row->post_content ) as $link ) {
				list( $href, $button ) = $link;
				if ( '#' === $href && $button ) {
					$out['dead'][ $id ] = ( isset( $out['dead'][ $id ] ) ? $out['dead'][ $id ] : 0 ) + 1;
					continue;
				}
				$slug = unhurried_marker_slug( $href );
				if ( '' === $slug ) {
					continue;
				}
				if ( '' === unhurried_marker_target( $slug ) ) {
					$out['waiting'][ $slug ][ $id ] = ( isset( $out['waiting'][ $slug ][ $id ] ) ? $out['waiting'][ $slug ][ $id ] : 0 ) + 1;
				} else {
					$out['resolved'][ $id ] = ( isset( $out['resolved'][ $id ] ) ? $out['resolved'][ $id ] : 0 ) + 1;
				}
			}
		}
		set_transient(
			'unhurried_link_scan',
			array(
				'version' => $version,
				'scan'    => $out,
			),
			10 * MINUTE_IN_SECONDS
		);
		return $out;
	}
endif;

if ( ! function_exists( 'unhurried_link_scan_forget' ) ) :
	/**
	 * Forgets the kept read of links (unhurried_link_scan()).
	 *
	 * @since 1.2.3
	 * @return void
	 */
	function unhurried_link_scan_forget() {
		delete_transient( 'unhurried_link_scan' );
	}
endif;
add_action( 'save_post', 'unhurried_link_scan_forget' );
add_action( 'deleted_post', 'unhurried_link_scan_forget' );

if ( ! function_exists( 'unhurried_dead_buttons' ) ) :
	/**
	 * Pages, posts, templates, template parts and synced patterns whose
	 * buttons link to a plain "#", which leads nowhere.
	 *
	 * Unhurried 1.2.0 to 1.2.2 wrote "#" into a ready-made page's button when
	 * the page it points to did not exist yet. Such a "#" cannot be told from
	 * one an owner chose, so it is not changed; About Unhurried lists where
	 * they are, for the owner to set each link.
	 *
	 * @since 1.2.3
	 * @param array|null $scan unhurried_link_scan(), when already read.
	 * @return array[] Each: id, title, type (its kind, in words), count, edit (the editor's address).
	 */
	function unhurried_dead_buttons( $scan = null ) {
		$scan  = is_array( $scan ) ? $scan : unhurried_link_scan();
		$found = array();
		foreach ( $scan['dead'] as $id => $count ) {
			$found[] = unhurried_link_place( $id, $count );
		}
		return $found;
	}
endif;

if ( ! function_exists( 'unhurried_link_place' ) ) :
	/**
	 * Where buttons sit, for a list on About Unhurried.
	 *
	 * @since 1.2.3
	 * @param int $id    Post ID.
	 * @param int $count How many buttons.
	 * @return array{id:int, title:string, type:string, count:int, edit:string}
	 */
	function unhurried_link_place( $id, $count ) {
		$type  = get_post_type( $id );
		$label = '';
		if ( 'page' !== $type ) {
			$object = get_post_type_object( (string) $type );
			$label  = $object ? (string) $object->labels->singular_name : '';
		}
		$title = get_the_title( $id );
		return array(
			'id'    => (int) $id,
			'title' => '' !== $title ? $title : (string) get_post_field( 'post_name', $id ),
			'type'  => $label,
			'count' => (int) $count,
			'edit'  => (string) get_edit_post_link( $id, 'raw' ),
		);
	}
endif;

if ( ! function_exists( 'unhurried_dead_buttons_dismissed' ) ) :
	/**
	 * Whether the owner has put the list of buttons at "#" away, and no new
	 * one has appeared since (more buttons in a place, or a new place).
	 *
	 * @since 1.2.3
	 * @param array<int,int> $dead Post ID => count, from unhurried_link_scan().
	 * @return bool
	 */
	function unhurried_dead_buttons_dismissed( $dead ) {
		$seen = (array) get_option( 'unhurried_dead_buttons_seen', array() );
		foreach ( $dead as $id => $count ) {
			if ( ! isset( $seen[ $id ] ) || (int) $seen[ $id ] < (int) $count ) {
				return false;
			}
		}
		return true;
	}
endif;

if ( ! function_exists( 'unhurried_render_link_panels' ) ) :
	/**
	 * The link panels on About Unhurried, inside the setup card: buttons
	 * waiting for a page, buttons at a plain "#", and the offer to write the
	 * addresses of resolved buttons into the pages.
	 *
	 * @since 1.2.3
	 * @return void
	 */
	function unhurried_render_link_panels() {
		$scan    = unhurried_link_scan();
		$pages   = unhurried_starter_pages();
		$items   = static function ( $places, $links = false ) {
			foreach ( $places as $place ) {
				$name  = '<a href="' . esc_url( $place['edit'] ) . '">' . esc_html( $place['title'] ) . '</a>' . ( '' !== $place['type'] ? ' (' . esc_html( $place['type'] ) . ')' : '' );
				$count = (int) $place['count'];
				$line  = $links
					/* translators: 1: Page, post or template, linked to its editor, 2: Number of buttons and links. */
					? _n( '%1$s: %2$s button or link', '%1$s: %2$s buttons or links', $count, 'unhurried' )
					/* translators: 1: Page, post or template, linked to its editor, 2: Number of buttons. */
					: _n( '%1$s: %2$s button', '%1$s: %2$s buttons', $count, 'unhurried' );
				echo '<li>' . wp_kses( sprintf( $line, $name, esc_html( number_format_i18n( $count ) ) ), array( 'a' => array( 'href' => array() ) ) ) . '</li>';
			}
		};
		$serving = unhurried_pages_serving_keys();
		$chosen  = unhurried_chosen_pages();

		if ( $scan['waiting'] ) :
			?>
			<div class="ua-links">
				<h3><?php esc_html_e( 'Buttons and links waiting for a page', 'unhurried' ); ?></h3>
				<p><?php esc_html_e( 'These lead to a page that is not published yet. Until it is, visitors do not see such a button, and linked words or a linked picture show without the link. Once the page is published, each leads to it.', 'unhurried' ); ?></p>
				<?php
				foreach ( $scan['waiting'] as $slug => $places ) :
					$title = isset( $pages[ $slug ]['title'] ) && '' !== $pages[ $slug ]['title'] ? $pages[ $slug ]['title'] : $slug;
					?>
				<h4>
					<?php
					/* translators: %s: Page title, e.g. Contact. */
					echo esc_html( sprintf( __( 'Waiting for %s', 'unhurried' ), $title ) );
					?>
				</h4>
				<ul>
					<?php
					$list = array();
					foreach ( $places as $id => $count ) {
						$list[] = unhurried_link_place( $id, $count );
					}
					$items( $list, true );
					?>
				</ul>
					<?php if ( isset( $pages[ $slug ] ) && '' !== $pages[ $slug ]['title'] ) : ?>
						<form class="ua-links-choose" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
							<input type="hidden" name="action" value="unhurried_link_page">
							<input type="hidden" name="key" value="<?php echo esc_attr( $slug ); ?>">
							<?php wp_nonce_field( 'unhurried_link_page' ); ?>
							<label for="ua-links-page-<?php echo esc_attr( $slug ); ?>">
								<?php
								/* translators: 1: Page title, e.g. Contact, 2: Its usual address, e.g. /contact/. */
								echo esc_html( sprintf( __( 'They follow the page at %2$s once it is published. Is your %1$s page at another address? Choose it:', 'unhurried' ), $title, '/' . $slug . '/' ) );
								?>
							</label>
							<select name="page_id" id="ua-links-page-<?php echo esc_attr( $slug ); ?>">
								<option value="0"><?php esc_html_e( 'Choose a page', 'unhurried' ); ?></option>
								<?php foreach ( unhurried_page_titles() as $choice_id => $choice_title ) : ?>
									<?php
									if ( isset( $serving[ $choice_id ] ) ) {
										continue; // Already one of the theme's pages: choosing it would take it from that one.
									}
									?>
									<option value="<?php echo esc_attr( (string) $choice_id ); ?>"><?php echo esc_html( $choice_title ); ?></option>
								<?php endforeach; ?>
							</select>
							<button type="submit" class="button">
								<?php
								/* translators: %s: Page title, e.g. Contact. */
								echo esc_html( sprintf( __( 'Use it as %s', 'unhurried' ), $title ) );
								?>
							</button>
						</form>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
			<?php
		endif;

		if ( $chosen ) :
			?>
			<div class="ua-links ua-links-chosen">
				<h3><?php esc_html_e( 'Pages you chose', 'unhurried' ); ?></h3>
				<?php
				foreach ( $chosen as $key => $page_id ) :
					$title = isset( $pages[ $key ]['title'] ) ? $pages[ $key ]['title'] : $key;
					?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="unhurried_unlink_page">
					<input type="hidden" name="key" value="<?php echo esc_attr( $key ); ?>">
					<?php wp_nonce_field( 'unhurried_unlink_page' ); ?>
					<p>
						<?php
						echo wp_kses(
							sprintf(
								/* translators: 1: The theme's page, e.g. Contact, 2: The page chosen for it, linked to its editor, 3: Its address. */
								__( 'Buttons and links to %1$s follow %2$s (%3$s).', 'unhurried' ),
								esc_html( $title ),
								'<a href="' . esc_url( (string) get_edit_post_link( $page_id, 'raw' ) ) . '">' . esc_html( get_the_title( $page_id ) ) . '</a>',
								esc_html( (string) wp_make_link_relative( get_permalink( $page_id ) ) )
							),
							array( 'a' => array( 'href' => array() ) )
						);
						?>
						<button type="submit" class="button-link"><?php esc_html_e( 'Stop using it', 'unhurried' ); ?></button>
					</p>
				</form>
				<?php endforeach; ?>
			</div>
			<?php
		endif;

		if ( $scan['dead'] && ! unhurried_dead_buttons_dismissed( $scan['dead'] ) ) :
			?>
			<div class="ua-dead">
				<h3><?php esc_html_e( 'Buttons that lead nowhere', 'unhurried' ); ?></h3>
				<p><?php esc_html_e( 'These pages, posts, templates and patterns have buttons that link to #, which goes nowhere. Unhurried 1.2.2 and earlier saved a button that way when the page it leads to did not exist yet. Open each one, select each such button, and set its link or remove it.', 'unhurried' ); ?></p>
				<ul><?php $items( unhurried_dead_buttons( $scan ) ); ?></ul>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="unhurried_dead_seen">
					<?php wp_nonce_field( 'unhurried_dead_seen' ); ?>
					<button type="submit" class="button-link"><?php esc_html_e( 'They are as I want them: hide this list until a new one appears', 'unhurried' ); ?></button>
				</form>
			</div>
			<?php
		endif;

		if ( $scan['resolved'] ) :
			$buttons   = (int) array_sum( $scan['resolved'] );
			$can_write = unhurried_can_write_links();
			$writable  = $can_write && unhurried_links_writable( $scan );
			?>
			<div class="ua-links ua-links-lasting">
				<p>
					<?php
					echo esc_html(
						sprintf(
							/* translators: %s: Number of buttons and links. */
							_n( '%s button or link made before its page gets that page\'s address from Unhurried each time it is shown.', '%s buttons or links made before their pages get those pages\' addresses from Unhurried each time they are shown.', $buttons, 'unhurried' ),
							number_format_i18n( $buttons )
						)
					);
					echo ' ';
					if ( $writable ) {
						esc_html_e( 'With another theme, or with Unhurried 1.2.2 or earlier, such a button or link leads nowhere. To keep it working there too, write the addresses into the pages; each page keeps its earlier version under Revisions.', 'unhurried' );
					} elseif ( $can_write ) {
						esc_html_e( 'With another theme, or with Unhurried 1.2.2 or earlier, such a button or link leads nowhere. The theme writes the addresses into a page only when that page can keep its earlier version under Revisions, and revisions are off for these pages, so it does not offer it here.', 'unhurried' );
					} else {
						esc_html_e( 'With another theme, or with Unhurried 1.2.2 or earlier, such a button or link leads nowhere. The theme can write the addresses into the pages for a user allowed to save unfiltered HTML on this site, such as the administrator of a single site or a network\'s super admin. For anyone else WordPress would filter every page as it saved it, which can strip parts of it, so the theme does not offer it here.', 'unhurried' );
					}
					?>
				</p>
				<?php if ( $writable ) : ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="unhurried_write_links">
					<?php wp_nonce_field( 'unhurried_write_links' ); ?>
					<button type="submit" class="button">
						<?php
						/* translators: %s: Number of addresses. */
						echo esc_html( sprintf( _n( 'Write %s address into the pages', 'Write %s addresses into the pages', $buttons, 'unhurried' ), number_format_i18n( $buttons ) ) );
						?>
					</button>
				</form>
				<?php endif; ?>
			</div>
			<?php
		endif;
	}
endif;

if ( ! function_exists( 'unhurried_links_notice' ) ) :
	/**
	 * What an action on About Unhurried did, said once on its return.
	 *
	 * @since 1.2.3
	 * @return void
	 */
	function unhurried_links_notice() {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read only, to say what a checked action did; numbers and a fixed word only.
		$done    = isset( $_GET['unhurried_links'] ) ? sanitize_key( wp_unslash( $_GET['unhurried_links'] ) ) : '';
		$n       = isset( $_GET['n'] ) ? absint( $_GET['n'] ) : 0;
		$m       = isset( $_GET['m'] ) ? absint( $_GET['m'] ) : 0;
		$skipped = isset( $_GET['skipped'] ) ? absint( $_GET['skipped'] ) : 0;
		// phpcs:enable WordPress.Security.NonceVerification.Recommended
		if ( 'written' === $done ) {
			$places = max( 1, $m );
			/* translators: %s: Number of addresses. */
			$text = sprintf( _n( '%s address written into its page.', '%s addresses written into their pages.', $n, 'unhurried' ), number_format_i18n( $n ) );
			if ( $n ) {
				$text .= ' ' . _n( 'The page keeps its earlier version under Revisions.', 'Each page keeps its earlier version under Revisions.', $places, 'unhurried' );
			}
			if ( $skipped ) {
				/* translators: %s: Number of pages, posts or templates. */
				$text .= ' ' . sprintf( _n( '%s place was left as it is: revisions are off for it, so the change could not be undone.', '%s places were left as they are: revisions are off for them, so the change could not be undone.', $skipped, 'unhurried' ), number_format_i18n( $skipped ) );
			}
		} elseif ( 'linked' === $done ) {
			$text = __( 'Done: the waiting buttons and links now follow the page you chose.', 'unhurried' );
		} elseif ( 'unlinked' === $done ) {
			$text = __( 'Done: those buttons and links no longer follow the page you had chosen.', 'unhurried' );
		} elseif ( 'seen' === $done ) {
			$text = __( 'The list of buttons that lead nowhere is hidden until a new one appears.', 'unhurried' );
		} else {
			return;
		}
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( $text ) . '</p></div>';
	}
endif;

if ( ! function_exists( 'unhurried_theme_keys' ) ) :
	/**
	 * The keys of the theme's own pages that buttons can wait for (the
	 * checklist's pages with a title: home, about, services, contact and the
	 * rest; not service groups or services).
	 *
	 * @since 1.2.3
	 * @return string[]
	 */
	function unhurried_theme_keys() {
		$keys = array();
		foreach ( unhurried_starter_pages() as $key => $page ) {
			if ( '' !== $page['title'] ) {
				$keys[] = (string) $key;
			}
		}
		return $keys;
	}
endif;

if ( ! function_exists( 'unhurried_pages_serving_keys' ) ) :
	/**
	 * Published pages that already are one of the theme's pages: the one
	 * each key finds (by its address or its mark), and any page carrying a
	 * key's mark.
	 *
	 * @since 1.2.3
	 * @return array<int,string> Page ID => key.
	 */
	function unhurried_pages_serving_keys() {
		$serving = array();
		foreach ( unhurried_theme_keys() as $key ) {
			$page = unhurried_find_page( $key );
			if ( $page ) {
				$serving[ (int) $page->ID ] = $key;
			}
		}
		$marked = get_posts(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'numberposts' => 100,
				'meta_key'    => '_unhurried_page', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- About Unhurried only; a handful of pages carry the mark.
				'fields'      => 'ids',
			)
		);
		foreach ( $marked as $id ) {
			$key = (string) get_post_meta( $id, '_unhurried_page', true );
			if ( in_array( $key, unhurried_theme_keys(), true ) && ! isset( $serving[ (int) $id ] ) ) {
				$serving[ (int) $id ] = $key;
			}
		}
		return $serving;
	}
endif;

if ( ! function_exists( 'unhurried_page_titles' ) ) :
	/**
	 * Every published page's ID and title, for the page chooser on About
	 * Unhurried: titles only, so a site with many long pages does not load
	 * them all whole (get_pages() does).
	 *
	 * @since 1.2.3
	 * @return array<int,string> Page ID => title.
	 */
	function unhurried_page_titles() {
		global $wpdb;

		static $titles = null;
		if ( null === $titles ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- About Unhurried only, once per request: two columns of the published pages.
			$rows   = (array) $wpdb->get_results( "SELECT ID, post_title FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' ORDER BY post_title" );
			$titles = array();
			foreach ( $rows as $row ) {
				$titles[ (int) $row->ID ] = '' !== (string) $row->post_title ? (string) $row->post_title : '#' . (int) $row->ID;
			}
		}
		return $titles;
	}
endif;

if ( ! function_exists( 'unhurried_chosen_pages' ) ) :
	/**
	 * The pages chosen on About Unhurried for a key whose page was at another
	 * address, while they still carry that key's mark.
	 *
	 * @since 1.2.3
	 * @return array<string,int> Key => page ID.
	 */
	function unhurried_chosen_pages() {
		$chosen = array();
		foreach ( (array) get_option( 'unhurried_chosen_pages', array() ) as $key => $id ) {
			if ( in_array( (string) $key, unhurried_theme_keys(), true ) && get_post( (int) $id ) && (string) get_post_meta( (int) $id, '_unhurried_page', true ) === (string) $key ) {
				$chosen[ (string) $key ] = (int) $id;
			}
		}
		return $chosen;
	}
endif;

if ( ! function_exists( 'unhurried_can_write_links' ) ) :
	/**
	 * Whether this user can have the addresses written into the pages with
	 * nothing but the links changing: only a user allowed to save unfiltered
	 * HTML on this site, and only while WordPress's HTML filter is not set on
	 * saved content. For anyone else WordPress would filter every whole page
	 * (and the revision saved first) as it saved it.
	 *
	 * @since 1.2.3
	 * @return bool
	 */
	function unhurried_can_write_links() {
		return current_user_can( 'edit_theme_options' ) && current_user_can( 'unfiltered_html' ) && false === has_filter( 'content_save_pre', 'wp_filter_post_kses' );
	}
endif;

if ( ! function_exists( 'unhurried_links_writable' ) ) :
	/**
	 * Whether writing the addresses in would change anything that can be
	 * undone: some page, post, template or pattern holding a marker whose page
	 * is published, that the user may edit and whose revisions are on (the
	 * write action leaves the others as they are). Stops at the first one, so
	 * where revisions are on it reads a single post.
	 *
	 * @since 1.2.3
	 * @param array $scan unhurried_link_scan().
	 * @return bool
	 */
	function unhurried_links_writable( $scan ) {
		foreach ( array_keys( $scan['resolved'] ) as $id ) {
			$post = get_post( $id );
			if ( $post && wp_revisions_enabled( $post ) && current_user_can( 'edit_post', $id ) ) {
				return true;
			}
		}
		return false;
	}
endif;

if ( ! function_exists( 'unhurried_link_page_action' ) ) :
	/**
	 * Names the page that buttons waiting for one of the theme's pages follow:
	 * marks it as that page (_unhurried_page, as the checklist marks the pages
	 * it makes), so its address is theirs. Nothing is renamed.
	 *
	 * @since 1.2.3
	 * @return void
	 */
	function unhurried_link_page_action() {
		check_admin_referer( 'unhurried_link_page' );
		$key     = isset( $_POST['key'] ) ? sanitize_key( wp_unslash( $_POST['key'] ) ) : '';
		$page    = isset( $_POST['page_id'] ) ? absint( $_POST['page_id'] ) : 0;
		$pages   = unhurried_starter_pages();
		$serving = unhurried_pages_serving_keys();
		if ( ! current_user_can( 'edit_theme_options' ) || ! $page || ! current_user_can( 'edit_post', $page ) || ! isset( $pages[ $key ] ) || '' === $pages[ $key ]['title'] || 'publish' !== get_post_status( $page ) || 'page' !== get_post_type( $page ) || isset( $serving[ $page ] ) ) {
			wp_die( esc_html__( 'That page cannot be used here: it is not a published page, or it is already one of the theme\'s pages.', 'unhurried' ), '', array( 'back_link' => true ) );
		}
		update_post_meta( $page, '_unhurried_page', $key );
		$chosen         = (array) get_option( 'unhurried_chosen_pages', array() );
		$chosen[ $key ] = $page;
		update_option( 'unhurried_chosen_pages', $chosen, false );
		unhurried_link_scan_forget();
		unhurried_refresh_pages( unhurried_posts_with_markers( array( $key ) ) );
		wp_safe_redirect( add_query_arg( 'unhurried_links', 'linked', admin_url( 'themes.php?page=unhurried-about' ) ) . '#unhurried-setup' );
		exit;
	}
endif;
add_action( 'admin_post_unhurried_link_page', 'unhurried_link_page_action' );

if ( ! function_exists( 'unhurried_unlink_page_action' ) ) :
	/**
	 * Undoes a choice made with unhurried_link_page_action(): the chosen page
	 * loses that key's mark, and the buttons wait for the key's own page again.
	 *
	 * @since 1.2.3
	 * @return void
	 */
	function unhurried_unlink_page_action() {
		check_admin_referer( 'unhurried_unlink_page' );
		$key    = isset( $_POST['key'] ) ? sanitize_key( wp_unslash( $_POST['key'] ) ) : '';
		$chosen = unhurried_chosen_pages();
		if ( ! current_user_can( 'edit_theme_options' ) || ! isset( $chosen[ $key ] ) || ! current_user_can( 'edit_post', $chosen[ $key ] ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'unhurried' ), '', array( 'back_link' => true ) );
		}
		delete_post_meta( $chosen[ $key ], '_unhurried_page', $key );
		$kept = (array) get_option( 'unhurried_chosen_pages', array() );
		unset( $kept[ $key ] );
		update_option( 'unhurried_chosen_pages', $kept, false );
		unhurried_link_scan_forget();
		unhurried_refresh_pages( unhurried_posts_with_markers( array( $key ) ) );
		wp_safe_redirect( add_query_arg( 'unhurried_links', 'unlinked', admin_url( 'themes.php?page=unhurried-about' ) ) . '#unhurried-setup' );
		exit;
	}
endif;
add_action( 'admin_post_unhurried_unlink_page', 'unhurried_unlink_page_action' );

if ( ! function_exists( 'unhurried_dead_seen_action' ) ) :
	/**
	 * Puts the list of buttons at "#" away until a new one appears.
	 *
	 * @since 1.2.3
	 * @return void
	 */
	function unhurried_dead_seen_action() {
		check_admin_referer( 'unhurried_dead_seen' );
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'unhurried' ), '', array( 'back_link' => true ) );
		}
		$scan = unhurried_link_scan( true );
		update_option( 'unhurried_dead_buttons_seen', array_map( 'intval', $scan['dead'] ), false );
		wp_safe_redirect( add_query_arg( 'unhurried_links', 'seen', admin_url( 'themes.php?page=unhurried-about' ) ) . '#unhurried-setup' );
		exit;
	}
endif;
add_action( 'admin_post_unhurried_dead_seen', 'unhurried_dead_seen_action' );

if ( ! function_exists( 'unhurried_write_links_action' ) ) :
	/**
	 * Writes the address of each resolved page marker into the content that
	 * holds it, so those buttons keep working with another theme or an
	 * earlier Unhurried. Only on the owner's request (About Unhurried), each
	 * change saved as a new revision; markers still waiting stay markers.
	 *
	 * @since 1.2.3
	 * @return void
	 */
	function unhurried_write_links_action() {
		check_admin_referer( 'unhurried_write_links' );
		if ( ! unhurried_can_write_links() ) {
			wp_die( esc_html__( 'Only a user allowed to save unfiltered HTML on this site can have the addresses written into the pages: for anyone else WordPress would filter each whole page as it saved it.', 'unhurried' ), '', array( 'back_link' => true ) );
		}
		$scan    = unhurried_link_scan( true );
		$written = 0;
		$places  = 0;
		$skipped = 0;
		foreach ( array_keys( $scan['resolved'] ) as $id ) {
			if ( ! current_user_can( 'edit_post', $id ) ) {
				continue;
			}
			// Only where the change can be undone: the version as it is now is
			// kept as a revision first.
			$post = get_post( $id );
			if ( ! $post || ! wp_revisions_enabled( $post ) ) {
				++$skipped;
				continue;
			}
			$tags = new WP_HTML_Tag_Processor( (string) get_post_field( 'post_content', $id, 'raw' ) );
			$here = 0;
			while ( $tags->next_tag( 'A' ) ) {
				$slug = unhurried_marker_slug( $tags->get_attribute( 'href' ) );
				$url  = '' !== $slug ? unhurried_marker_target( $slug ) : '';
				if ( '' !== $url ) {
					$tags->set_attribute( 'href', $url );
					++$here;
				}
			}
			if ( ! $here ) {
				continue;
			}
			wp_save_post_revision( $id );
			$saved = wp_update_post(
				array(
					'ID'           => $id,
					'post_content' => wp_slash( $tags->get_updated_html() ),
				),
				true
			);
			if ( ! is_wp_error( $saved ) ) {
				$written += $here;
				++$places;
			}
		}
		wp_safe_redirect(
			add_query_arg(
				array(
					'unhurried_links' => 'written',
					'n'               => $written,
					'm'               => $places,
					'skipped'         => $skipped,
				),
				admin_url( 'themes.php?page=unhurried-about' )
			) . '#unhurried-setup'
		);
		exit;
	}
endif;
add_action( 'admin_post_unhurried_write_links', 'unhurried_write_links_action' );

/* ── Page caches ─────────────────────────────────────────────────────────── */

if ( ! function_exists( 'unhurried_posts_with_markers' ) ) :
	/**
	 * Pages, posts, templates, template parts and synced patterns that hold a
	 * marker for one of these page keys.
	 *
	 * @since 1.2.3
	 * @param string[] $keys Page keys, e.g. array( 'contact' ).
	 * @return int[] Post IDs, at most 500.
	 */
	function unhurried_posts_with_markers( $keys ) {
		global $wpdb;

		$keys = array_values( array_filter( array_map( 'sanitize_key', (array) $keys ) ) );
		if ( ! $keys ) {
			return array();
		}
		$likes = array();
		foreach ( $keys as $key ) {
			$likes[] = '%' . $wpdb->esc_like( 'unhurried-page-' . $key ) . '%';
		}
		$where = implode( ' OR ', array_fill( 0, count( $likes ), 'post_content LIKE %s' ) );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- Only when a page changes status: which content holds a marker for it, to refresh its cached copies. $where is only %s placeholders, one per value in $likes.
		return array_map( 'intval', (array) $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type IN ( 'page', 'post', 'wp_template', 'wp_template_part', 'wp_block' ) AND post_status <> 'trash' AND ( {$where} ) LIMIT 500", $likes ) ) );
	}
endif;

if ( ! function_exists( 'unhurried_posts_with_stand_ins' ) ) :
	/**
	 * Content that holds one of the theme's stand-ins for a form or a signup
	 * (Contact cards, Newsletter bands, a saved footer).
	 *
	 * @since 1.2.3
	 * @return int[] Post IDs, at most 500.
	 */
	function unhurried_posts_with_stand_ins() {
		global $wpdb;

		// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Only when a form plugin is switched on or off or its first form is published: which content holds a stand-in, to refresh its cached copies.
		$ids = (array) $wpdb->get_col(
			$wpdb->prepare(
				"SELECT ID FROM {$wpdb->posts} WHERE post_type IN ( 'page', 'post', 'wp_template', 'wp_template_part', 'wp_block' ) AND post_status <> 'trash' AND ( post_content LIKE %s OR post_content LIKE %s OR post_content LIKE %s OR post_content LIKE %s ) LIMIT 500",
				'%' . $wpdb->esc_like( 'unhurried-form-slot' ) . '%',
				'%' . $wpdb->esc_like( 'mailto:hello@example.com' ) . '%',
				'%' . $wpdb->esc_like( 'unhurried-signup' ) . '%',
				'%' . $wpdb->esc_like( 'unhurried-footer-newsletter' ) . '%'
			)
		);
		// phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		return array_map( 'intval', $ids );
	}
endif;

if ( ! function_exists( 'unhurried_refresh_pages' ) ) :
	/**
	 * Asks WordPress to refresh its cached copies of these posts
	 * (clean_post_cache(), whose action page cache plugins can listen to).
	 *
	 * @since 1.2.3
	 * @param int[] $ids Post IDs.
	 * @return void
	 */
	function unhurried_refresh_pages( $ids ) {
		foreach ( array_unique( array_map( 'intval', (array) $ids ) ) as $id ) {
			if ( $id ) {
				clean_post_cache( $id );
			}
		}
	}
endif;

if ( ! function_exists( 'unhurried_importing' ) ) :
	/**
	 * Whether WordPress is importing content (WP_IMPORTING), when the cache
	 * refresh is left out: an import publishes many pages at once.
	 *
	 * @since 1.2.3
	 * @return bool
	 */
	function unhurried_importing() {
		return defined( 'WP_IMPORTING' ) && WP_IMPORTING;
	}
endif;

if ( ! function_exists( 'unhurried_refresh_on_status' ) ) :
	/**
	 * When one of the theme's pages (its address or its mark is a theme key)
	 * is published or stops being published, buttons to it on other pages
	 * appear or go: refreshes those pages' cached copies. When a form is
	 * published or goes, the Contact cards' do. Not during an import.
	 *
	 * @since 1.2.3
	 * @param string  $new_status New status.
	 * @param string  $old_status Old status.
	 * @param WP_Post $post       The post.
	 * @return void
	 */
	function unhurried_refresh_on_status( $new_status, $old_status, $post ) {
		if ( $new_status === $old_status || ! $post instanceof WP_Post || ( 'publish' !== $new_status && 'publish' !== $old_status ) || unhurried_importing() ) {
			return;
		}
		if ( 'page' === $post->post_type ) {
			// Only a page a marker can point to: its address or its mark is one of the theme's keys.
			$keys = array_intersect( array( $post->post_name, (string) get_post_meta( $post->ID, '_unhurried_page', true ) ), unhurried_theme_keys() );
			if ( $keys ) {
				unhurried_refresh_pages( unhurried_posts_with_markers( $keys ) );
			}
		} elseif ( in_array( $post->post_type, array( 'wpcf7_contact_form', 'wpforms' ), true ) ) {
			unhurried_refresh_pages( unhurried_posts_with_stand_ins() );
		}
	}
endif;
add_action( 'transition_post_status', 'unhurried_refresh_on_status', 10, 3 );

if ( ! function_exists( 'unhurried_refresh_on_rename' ) ) :
	/**
	 * When a published page changes its address, buttons to it change theirs.
	 *
	 * @since 1.2.3
	 * @param int     $post_id     Post ID.
	 * @param WP_Post $post_after  The post now.
	 * @param WP_Post $post_before The post before.
	 * @return void
	 */
	function unhurried_refresh_on_rename( $post_id, $post_after, $post_before ) {
		if ( 'page' !== $post_after->post_type || $post_after->post_name === $post_before->post_name || 'publish' !== $post_after->post_status || unhurried_importing() ) {
			return;
		}
		$keys = array_intersect( array( $post_before->post_name, $post_after->post_name, (string) get_post_meta( $post_id, '_unhurried_page', true ) ), unhurried_theme_keys() );
		if ( $keys ) {
			unhurried_refresh_pages( unhurried_posts_with_markers( $keys ) );
		}
	}
endif;
add_action( 'post_updated', 'unhurried_refresh_on_rename', 10, 3 );

if ( ! function_exists( 'unhurried_refresh_on_plugin' ) ) :
	/**
	 * When a form or newsletter plugin is switched on or off, the stand-ins
	 * change: refreshes the cached copies of the content that holds them. The
	 * footer is on every page, so a page cache still needs clearing as a whole
	 * (About Unhurried and the readme say so).
	 *
	 * @since 1.2.3
	 * @param string $plugin Plugin file, e.g. newsletter/plugin.php.
	 * @return void
	 */
	function unhurried_refresh_on_plugin( $plugin ) {
		if ( preg_match( '#^(contact-form-7|wpforms-lite|wpforms|newsletter|jetpack)/#', (string) $plugin ) ) {
			unhurried_refresh_pages( unhurried_posts_with_stand_ins() );
		}
	}
endif;
add_action( 'activated_plugin', 'unhurried_refresh_on_plugin' );
add_action( 'deactivated_plugin', 'unhurried_refresh_on_plugin' );
