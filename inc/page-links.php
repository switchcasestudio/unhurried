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
