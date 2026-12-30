=== Unhurried ===
Contributors: switchcasestudio
Requires at least: 7.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.2.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A calm, editorial block theme for studios, clinics, spas and makers who sell care rather than speed.

== Description ==

Unhurried gives a small business the feel of a printed lookbook. Warm Bone and Ink surfaces, floating panels that rise over the section above, oversized display type with italic accent words, and a gallery-monochrome image treatment keep every page quiet and considered.

Write an italic word inside any heading and it turns into the Fraunces accent face, so the signature look works everywhere without extra settings.

The setup guide, https://unhurried.skin/wordpress/guide/, goes through every step: installing, the setup checklist page by page, the patterns, the 20 looks and the plugins that fit.

The theme includes:

* Full-page patterns for a homepage, about, services and contact page.
* A Policy page pattern for your Privacy, Terms and Returns pages: the date it was last updated, a contents list beside six numbered sections and a link to Contact, in placeholder text for your own words. Once those pages are published, the footer links to each one.
* Heroes (Michelangelo's David filling a rounded, inset stage, which can also play a short silent film of your own behind the words, with a pause button; the same David in a rounded frame beside the headline, which can play one too; a full-screen image in an inset frame; a full-height stage with a slowly turning round image, staggered type, split with an arched image, type only), a rising "your visit" panel, services on an image with a frosted accordion, a staggered gallery, a values statement, a stories grid, a testimonial, a call to action, a price list, membership tiers, questions and answers, contact details and a team feature.
* Section styles for any Group: Panel, Card, Ink, Ground and Glass.
* Block styles: Eyebrow and Statement paragraphs, Hairline and Text link buttons, and Arch and Keep color images.
* A blog with a staggered stories grid, category and tag archives, and split-hero single posts with comments.
* Nineteen style variations under Styles in the Site Editor. Eight color themes with three or four hues each: Orchard, Tide, Saffron, Lagoon, Rosewater, Studio, Terrace and Dusk. Ten tinted papers with one ink and one accent: Nocturne, Linen, Mist, Moss, Harbor, Plum, Clay, Blush, Olive and Cobalt. And Folio, which keeps the colors and sets headings in Fraunces italic. Every text pair in every look passes WCAG AA.
* Two page templates without a title: Canvas and Ground artboard. Use Ground artboard with the Homepage pattern.
* A small, optional reveal-on-scroll effect. Choose the Reveal on scroll block style, or add the class `unhurried-reveal` to any block. It is switched off for visitors who prefer reduced motion, and content stays visible without JavaScript.
* Add the class `unhurried-mono` to any block to show its images in grayscale.
* Add the class `screen-reader-text` to a block of text, such as a paragraph or a heading, to hide its text from sight while screen readers still read it. Keep links and buttons out of a block hidden this way: they would still take keyboard focus, out of sight.
* Two header patterns: centered title, and quiet (no navigation).
* A journal with breadcrumbs, topic chips, a posts-only search, reading time, related posts, an author box and a reading progress bar, plus a Topics directory page pattern and a long-form Essay pattern.
* An opening hours card, a newsletter band, a names strip for stockists or press, story rows, a gift card, a map and directions section (a drawn map, or a live Google map with a free plugin, see Live Google map below), a quiet footer, and a footer with visit details for your address and email.
* An About Unhurried screen under Appearance, with the setup checklist, credits, a short list of plugins that fit, and a note about Unhurried Pro, the paid child theme that styles WooCommerce. The screen links to the setup guide at https://unhurried.skin/wordpress/guide/, and each checklist step to its own part of the guide. No link in the theme is an affiliate link.

== Installation ==

1. In your admin panel, go to Appearance > Themes and click Add Theme.
2. Search for Unhurried, then click Install and Activate.
3. Open Appearance > About Unhurried (the notice on your dashboard links there). Its setup checklist shows what is done and what is left, with a button for each step still to do.
4. Click Create the homepage. The page opens with the full layout and the right template already chosen; change the words and photos, then publish it and pick it as your homepage under Settings > Reading. Every other page (About, Services, Contact, Work, Pricing, Visit, Topics, Journal) works the same way.

You can also do it by hand: create a page, choose the Ground artboard template, and pick the Homepage pattern when WordPress offers page patterns.

Both ways, with the words each screen shows, are in the setup guide: installing at https://unhurried.skin/wordpress/guide/#install and the checklist at https://unhurried.skin/wordpress/guide/#homepage.

== Frequently Asked Questions ==

= Is there a setup guide? =

Yes: https://unhurried.skin/wordpress/guide/ takes you from installing the theme to a finished site, with the setup checklist page by page, the patterns, the 20 looks and the plugins that fit. Appearance > About Unhurried links to it, and each checklist step links to its part of the guide.

= Where do I ask for help or suggest something? =

Stuck on something, or have an idea for Unhurried? Write to hello@switchcasestudio.com. Problems, questions and suggestions are all welcome, and every message is read. Appearance > About Unhurried gives the same address.

= Does the theme include a contact or booking form? =

Forms are plugin territory, so the theme works with the free ones you already know. With Contact Form 7 or WPForms Lite active, the Contact page's card shows your first form in place of its Email us button, whether the page was made before the form or after, and the fields and button take on the theme's look. A card that already holds a form you put there keeps just that one, without the Email us button; an Email us button you changed stays as you made it. A form you put outside the card, in the other column or through a synced pattern, is not seen, so the card may show a second one: remove the Email us button or the extra form by hand. A login form inside the card counts as a form. Contact Form 7 makes a form the first time it is activated, and not again once that form is deleted; WPForms Lite starts with none, so make one (WPForms > Add New Form). Fields from any other form plugin are styled too; place its block in the card. Developers can supply a form through the `unhurried_contact_form_block` filter. The setup guide's plugins section, https://unhurried.skin/wordpress/guide/#plugins, covers both plugins.

= How do I add a newsletter signup? =

Install the free Newsletter plugin (wordpress.org/plugins/newsletter), which keeps subscribers in your own WordPress. Its email form then takes the place of the theme's RSS button in the footer and in Newsletter bands, and of the Ask for the letter button in bands made with Unhurried 1.1, whenever they were made, with no setup. A button you changed stays, and where you put a signup form yourself, none is added. When it is activated, Newsletter makes a page of its own, Newsletter (/newsletter/), with its signup form and the messages it shows subscribers; you need not run its welcome wizard, whose step about widgets ends on an error page with a block theme. The sender's name and address are under Newsletter > Settings, and signup choices, such as double opt-in, under Newsletter > Subscription. Jetpack's Subscribe block works the same way. Without either, those spots offer your site's RSS feed. Developers can supply any other form through the `unhurried_newsletter_block` filter.

= How do I add Privacy, Terms and Returns pages? =

Create a page called Privacy, keep the default template, and pick the Policy page pattern when WordPress offers page patterns (or add it from the Patterns tab, under Pages). Put your own policy in place of the placeholder text, publish the page and choose it under Settings > Privacy. Make Terms and Returns the same way, at the addresses /terms/ and /returns/. The footer lists each page once it is published, and leaves out any you do not have.

= Is Unhurried accessible? =

It is built to WCAG 2.2 at level AA and to WordPress's accessibility-ready requirements: a skip link, landmarks, a visible focus ring for the keyboard, readable contrast in all 20 looks, underlined links in text, and no movement for visitors who ask for reduced motion. The file accessibility.txt in the theme's folder says how it was tested, what has not been tested yet (a screen reader pass), and where to report a problem.

= How do I add my social profiles? =

Open the footer in the Site Editor, select each icon and paste your profile address. An icon without an address stays hidden from visitors, so you can leave the ones you don't use.

= How do I put a film in the hero? =

The homepage's hero (the Hero, statue pattern) shows Michelangelo's David and can also play a short silent film behind the words. Open the page in the editor, click the small Video label above the eyebrow in the hero (the Film (optional) block in the List View), and choose Upload or Media Library. A landscape (16:9) loop of 6 to 12 seconds, at most about 2 MB, in black and white, suits the photographs. The theme plays it muted and looping across the whole hero, only after the page has loaded and while the hero is in view, with a pause button beside the caption. It plays on screens at least 782 pixels wide and wider than they are tall; phones and upright tablets show the photograph (and never load the film), and so do visitors who prefer reduced motion or save data. To change the film, select it and choose Replace; to go back to the photograph alone, delete the video block. The Hero, framed picture pattern takes a 4:5 film the same way, at the foot of its picture.

= How do I keep an image in color? =

Select the image and choose the Keep color style, or remove the `unhurried-mono` class from its parent block.

= A form field is hard to read in a dark look =

In the dark looks (Nocturne, Moss, Harbor, Plum, Lagoon, Dusk) the theme tells the browser the page is dark, so scrollbars, dropdown lists and fields the theme does not style turn dark too. A plugin field that sets only a white background, or only dark text, can then be hard to read. To keep the browser's light drawing, add this line to a small plugin or to a child theme's functions.php:

`add_filter( 'unhurried_dark_color_scheme', '__return_false' );`

WPForms Lite sets its own label colors for a light page. In the dark looks the theme gives its labels, notes and required marks the look's text colors; a form you style in the WPForms block keeps the colors you chose.

= A button leads to a page I made at another address, or does not show =

A ready-made page's button to a page you have not published yet stays hidden from visitors, and appears with that page's address once the page is published at its usual address (Contact at /contact/, and so on). If you made such a page yourself at another address, Appearance > About Unhurried lists the buttons waiting for it, where you can choose that page. The same screen lists buttons that link to # (Unhurried 1.2.2 and earlier saved a button that way when its page did not exist yet).

Unhurried puts these addresses, forms and signups in place each time a page is shown. A caching plugin may keep the old copy of a page until its cache is cleared: clear it after you publish a page or switch a form or newsletter plugin on or off. With another theme, or with Unhurried 1.2.2 or earlier, a button made before its page leads nowhere; to keep such buttons working there too, About Unhurried can write their addresses into your pages, each keeping its earlier version under Revisions. It leaves a page as it is where WordPress keeps fewer than two revisions of it, or where saving it would change more than the addresses (a plugin or setting that changes content as it is saved). It offers this only to an administrator whose saves WordPress does not filter, normally one allowed to save unfiltered HTML (a site can turn that off for everyone, and on a network only super admins have it): for anyone else WordPress would filter every page as it saved it.

== Live Google map ==

The Map and directions section, on the homepage and the Visit page, shows a drawn map with a pin. The theme loads no map service by itself. Two free ways put a live Google map in its place, and neither needs a Google account, an API key or a paid plan. Either way the map takes the theme's look: a rounded frame, black and white (dark in the dark looks), and a terracotta pin that drops onto your place as visitors scroll to it. The map moves only once a visitor clicks it or presses Pan and zoom, so the page scrolls past it freely.

With the free Gmap Block plugin (recommended):

1. Go to Plugins > Add Plugin, search for Gmap Block, then click Install Now and Activate.
2. Open the page with the map in the editor. A page made from the Homepage or the Map and directions pattern after step 1 already shows a live map at the demo place. If yours still shows the drawn map, click the drawn map, delete it (the three dots in its toolbar, then Delete), and in the same spot add a Google Map block (the + button, then search for Google Map).
3. Select the map and type your address, or your latitude and longitude, in its Enter a Location box in the settings on the right. A Zoom Level of 15 shows a few streets around you.
4. Change the address beside the map and the line under it, and point the Get directions button to https://www.google.com/maps/search/?api=1&query= followed by your address, with + between the words.

Without a plugin:

1. In Google Maps, search for your address.
2. Before you move the map, click Share, then Embed a map, then Copy HTML. This keeps your place in the middle of the map, where the theme's pin lands.
3. In the editor, click the drawn map, delete it, and in the same spot add a Custom HTML block. Paste the code into it.
4. Under it, add a paragraph with your address, so it can be read without the map.

The map comes from Google: visitors' browsers load it from google.com only once they scroll within about a screen of it, and only on pages that show it. Mention Google Maps in your privacy policy.

== Changelog ==

= 1.2.4 =
* A hero without its photograph is one solid band. Clear the picture from a hero (Replace > Reset), such as the one at the top of a category, and the band is Ink, or the overlay color you choose at the opacity you choose. WordPress picks black or white words for it, and the buttons and the search field follow. Heroes with a picture look as they did.
* Some bright colors at high opacity, such as Terracotta at 90% or 100%, get white words that are harder to read. Choose a lower opacity or another color there.
* Appearance > About Unhurried and this readme say where to write with a problem, a question or an idea.

= 1.2.3 =
* Coming from 1.2.1: this update also brings everything listed under 1.2.2 below.
* Make your pages from the setup checklist in any order. A button to a page you have not published yet stays hidden from visitors and appears, with the right address, once you publish that page. The Contact page's card shows your first form once there is one, and the footer and Newsletter bands show the Newsletter form once the plugin is active, whenever they were made, on pages made with earlier versions too. Only the theme's own Email us, RSS and Ask for the letter buttons give way: a button you changed stays, and where you put a form yourself, no second one is added.
* Appearance > About Unhurried lists buttons and links waiting for a page that is not published, and lets you choose a page you made at another address for them to follow (and stop using it later). It lists buttons left at # by an earlier version, which the theme cannot tell from your own (the list can be put away until a new one appears). For an administrator whose saves WordPress does not filter, it can also write the addresses of buttons made before their pages into your pages, so they keep working with another theme or an earlier Unhurried; each page keeps its earlier version under Revisions, and a page is left as it is where that would not hold or where saving would change more than its addresses.
* Take messages and the plugins card offer the form plugin your Contact card uses, or one you have installed, before one to install, and Take messages has a button to make a form when the plugin has none. A service group is offered once Services is published, and a page that is not published yet gets a button to open it.
* Each checklist step's guide link opens that step's own part of the setup guide. Newsletter's own page shows its fields with a clear edge in every look. The dashboard notice counts the checklist's steps as the checklist does.
* If a caching plugin keeps copies of your pages, clear its cache after you publish a page or switch a form or newsletter plugin on or off; Unhurried asks WordPress to refresh the pages concerned.
* For developers: unhurried_page_link( $slug ) without a second argument now returns a marker, #unhurried-page-{slug}, while that page is not published; the theme turns it into the page's address as a page is shown. Pass '#' as the second argument to get # as before.

= 1.2.2 =
* The setup guide is easy to find: Appearance > About Unhurried opens with a button to it, each step of the setup checklist links to its part of the guide, and the dashboard notice, this readme and the theme's description point to it. The guide now lives at https://unhurried.skin/wordpress/guide/, and the Unhurried Pro page at https://unhurried.skin/pro/.
* The setup checklist keeps a Create button for every page you have not made yet. Once About, Services and Contact existed, Work, Pricing, Visit and Topics could no longer be made from it. It never offers a second copy of a page it made, or of one it finds at the page's usual address, published, scheduled, private, pending review or a draft (a page in the trash does not count).
* The checklist and the plugins card on About Unhurried offer Contact Form 7 only where it can be installed (WordPress 7.1 and PHP 8.3); elsewhere they offer WPForms Lite. Take messages counts as done once your form plugin has a form, not as soon as the plugin is active.
* The checklist and the readme said how forms and signups arrived in this version: with a form plugin active, and with WPForms Lite a form made, before the Contact page was made (1.2.3 takes that need away).
* The Unhurried Pro card says that Pro, as a digital download, has no refunds, except where the law requires one.
* No link in the theme is an affiliate link, and the readme no longer says the guide has any.

= 1.2.1 =
* The first update after 1.1.1: everything listed under 1.2.0 and 1.1.2 below comes with it. Requires WordPress 7.0; on an older WordPress, the site keeps 1.1.1.
* The homepage hero can play a short silent film of your own behind the words, with a pause button. A new pattern, Hero, framed picture, sets the same David in a rounded frame beside the headline.
* A live Google map, free and without an API key, with the Gmap Block plugin. It takes the theme's look, and a pin drops onto your place. The homepage now ends with a map and directions. Without the plugin, the drawn map shows as before.
* A Policy page pattern for your Privacy, Terms and Returns pages. Once they are published, the footer links to each one.
* Menu: a dropdown waits a moment before it opens or closes, so a pointer passing over the menu opens nothing. Menu items fill with a pill under the pointer. The site title is set in capitals and rolls like the footer wordmark. The header steps aside while you read down and comes back on the way up.
* Motion: one calm set of timings for everything that moves. Headings arrive line by line and photographs drift gently inside their frames. With WooCommerce, product, cart, checkout and account pages hold still. Nothing moves for visitors who ask for reduced motion. A block with the class unhurried-still now holds still with everything in it, a Cover's photograph included.
* Touch screens: the menu buttons, the header button, topic chips and the film's pause button take taps across 44 pixels, and a tapped button no longer looks pressed.
* Phones: the header fits at 200% page zoom, no page scrolls sideways, and the homepage hero fits a phone held sideways.
* Accessibility: an accessibility.txt file, a screen-reader-text class for your own hidden text, links in text that keep their underline under the pointer, and no sideways scrolling after a window is narrowed or zoomed.
* Right to left, the homepage hero's words keep their contrast over the photograph and the film.
* The footer's columns line up on one grid, and the focus ring shows for the keyboard, not after a mouse click.
* The Unhurried Pro card on About Unhurried states Pro's refund terms. Its button, and the button of the notice shown with WooCommerce, open the Pro page in the same tab.
* The Theme URI is now https://unhurried.skin. The About Unhurried screen credits the photographs to the Cleveland Museum of Art and the Rijksmuseum.

= 1.2.0 =
* Requires WordPress 7.0. The journal's breadcrumbs, topic lists, results count and reading time need blocks first shipped together in 7.0. On an older WordPress, the site keeps the version it has.
* Sample copy is Lorem Ipsum everywhere in the content patterns, so nothing reads as real until you write it, and there is enough of it in each section to show how it reads when full. The header, the default footer, 404 and search screens keep real words.
* Motion throughout. Every section enters gently as it scrolls into view. Headings and text rise, photographs settle, and cards and list items follow one another. Figures count up, and the footer wordmark rises letter by letter. Buttons press in when clicked, menu underlines glide, dropdowns rise into place and accordions open smoothly. Cover photographs drift with the scroll, and pages cross-fade while the header stays put. Headings arrive line by line, photographs lift a curtain and drift gently inside their frames as you scroll, split sections arrive from their own sides, figures count and rules draw; the header steps aside while you read down and returns on the way up, and a journal card or product card grows into the page it opens. A press answers in a tenth of a second, and every movement is drawn from one set of motion tokens. WooCommerce's product, cart, checkout and account pages hold still. Nothing moves for visitors who ask for reduced motion, and printing shows everything. The class unhurried-still keeps any block still.
* A marquee line above the header: the tagline and the newest posts drift slowly across an Ink strip. It has a pause button, pauses under the pointer, and stands still for visitors who ask for reduced motion or browse without JavaScript. It scrolls away; the header stays.
* Three more page patterns: Work (with a new Numbers section), Pricing and Visit.
* Nested services: nest pages under Services for addresses like /services/design/identity/. The Service group and Service page patterns read each page's own title and excerpt and add breadcrumbs. They list the pages under them as cards. The setup checklist has buttons for both.
* Footer: a newsletter row under the search, with the free Newsletter plugin's form or Jetpack's Subscribe block when active. Otherwise it offers the RSS feed. Social icons for Google Business Profile, Instagram, Facebook, X, Pinterest, TikTok, YouTube, LinkedIn and Yelp. An icon stays hidden from visitors until it has an address. The wordmark is in capitals, sized to fill the width, and rolls letter by letter on hover. A title in any alphabet shows whole, accents and emoji included. Your visitor's browser measures it as drawn.
* A setup checklist on Appearance > About Unhurried, with live progress. Every page opens ready-made with its layout and template; you review and publish it. Each step links straight to the right screen: settings, menus, footer, styles, plugins. A dashboard notice points to it until the site is set up.
* Contact Form 7 and WPForms: the first form appears in the Contact card by itself. Form fields from any plugin match the theme.
* Links to a spot on the page glide there and stop below the sticky header.
* Menu dropdowns are small rounded cards.
* Buttons and links that lead to a page name it: Contact us, Our services, Read the journal, Get directions. They held placeholder text.
* New homepage hero, Hero, statue: a full-screen photograph of Michelangelo's David in an inset, rounded frame. The headline, buttons and a caption sit over a soft shade.
* New hero, Hero, spiral: a round image that turns very slowly inside a ring of ticks. The headline's last word is set huge beside it. Motion stops when the visitor asks for reduced motion.
* Journal: breadcrumbs, topic chips with post counts (the current topic highlighted) and a search box for posts only. A results count, reading time on every card and post, and an author box. Related posts from the same topic, and a reading progress bar on posts.
* New Topics directory page pattern: every category as a card with its description and count, then every tag.
* New Essay pattern: long-form text with a drop cap, two columns and a pull quote. The Homepage pattern includes it.
* Footer: a search box, your topics and latest posts, the year and site name, and a back-to-top link. Columns that would be empty are left out.
* The header now stays at the top while you scroll. It was meant to since 1.0.0 but scrolled away.
* The header menu no longer shows Contact beside a header button that links to Contact. A button that goes elsewhere keeps your whole menu. The open mobile menu still lists Contact.
* New sample photographs, all CC0 and all one series: black-and-white photographs of ceramics and sculpture, fifteen from the Cleveland Museum of Art's Open Access collection. The Rijksmuseum's David comes with two smaller copies.
* Every hero is on a photograph now. The type heroes, the page head for services, the Topics page, the journal, archives, search results and the page-not-found screen open on a black-and-white photograph in the statue hero's rounded frame, with light words over a soft shade in every look. Phones load a smaller copy of each photograph.
* Lighter photographs: every 1.2.0 photograph is encoded again, a third smaller in all, with no change you can see at the size it is shown.
* WooCommerce without Unhurried Pro: the cart, checkout and account pages read well in the dark looks. Those are Nocturne, Moss, Harbor, Plum, Lagoon and Dusk. The cart and checkout use WooCommerce's own dark fields there, so labels no longer vanish. Required marks and error messages are light enough to read. In every look the cart's quantity control has a clearer edge. The shop's layout stays Unhurried Pro's.
* Product pages: variation dropdowns show their whole text (the lower half was cut off).
* Until you make a menu of your own, the header and footer list every page. That automatic list now leaves out WooCommerce's Checkout page. It also leaves out Cart and My account when the header shows their icons. A menu you made is shown exactly as you saved it. A menu holding only an untouched Page List block counts as the automatic one. WordPress saves exactly that by itself. Choose a parent page for it, or add any link, and it is yours.
* The setup checklist works on sites in other languages. A page it opens is recognized whatever its title and address. So the Contact button turns on, and buttons lead to the right pages. "Set your menu" is done only when you have made a menu.
* Keyboard: the focus ring shows on every surface: the footer, glass cards, photographs and search fields. The two round search fields lost the soft glow inside their ring. The ring also shows on the site title and post pictures, where it was cut off. In Firefox, Shift+Tab no longer scrolls a control under the header. With a reader's own wider letter spacing, the footer wordmark gets smaller to fit.
* Screen readers: one header landmark instead of two. The header and footer menus are named "Main" and "Footer", and each search form has a name.
* Footer counts, dates and placeholders are easier to read, most of all in the dark looks.
* Dark looks get the browser's dark scrollbars and dropdown lists. Checkboxes and radio buttons stay white boxes, which stand out on a dark page in every browser.
* WPForms Lite in the dark looks: its labels, notes and required marks take the look's text colors. They were near-black on the dark page.
* Right-to-left languages: the header's inner spacing mirrors, and the footer wordmark reads in the right order. It stays whole, without the hover roll, on right-to-left sites. So do titles whose letters join or carry marks, such as Arabic, Hebrew and Hindi. Such a title underlines on hover, like the footer's other links.
* Motion: a form taller than the screen now appears, and numbers that count up end exactly as written ("1,200", "12,5"). Blocks marked unhurried-still are readable at once, and a header pattern placed inside a page stays still.
* Pages show sooner on phones. The first screen rises as soon as the page appears, without waiting for the motion script. Sample photographs further down a page load as you scroll toward them. A figure on the first screen shows its final number at once; figures further down still count up. The journal's results count rises with the rest of the screen.
* The heroes' italic word, the statue photograph and the spiral disc are faintly there from the first moment. They settle into place with the rest of the screen, instead of fading in from nothing.
* Hero, spiral: on wide screens the large italic word sits at the foot of the stage again. It had moved over the headline.
* Narrow phones: a long site title now shortens with an ellipsis, so the header button stays on screen. The page no longer scrolls sideways.
* Phones that do not need the full homepage photograph load a smaller copy, so it appears sooner. Desktops and tablets load the same photograph as before, and so does a phone held sideways. The photograph is never shown enlarged. Text keeps its lines when the theme's fonts arrive. Arrows and letters of other alphabets keep the system's font.
* Dark looks: the home hero's Contact us button shows as a light pill on the dark photograph.
* Dark looks: text over photographs is light on a dark shade, as in the light looks. In the Statement and Services sections it had turned dark on dark, with a white button on a pale wash. Your own Covers follow the shade you gave them. On a dark color of your own at 60% or more, the text turns light. On the accent, another palette color or a light shade, it keeps its color. With an Ink scrim, a gradient of your own or a weak shade, your Covers look as in 1.1.1. On phones the right scrim becomes an even veil, and text on it turns light. So does text placed center right under a right scrim of 90% or more.
* Pages made with 1.1.1 keep their pictures. The 1.2.0 patterns use new pictures under new names.
* Small text over photographs is easier to read in every look. The label above a heading is at full strength, and the Services section's shade is a little deeper.
* With a child theme, an update of Unhurried reaches browsers straight away (its stylesheet and script carry Unhurried's own version).
* A site set up on an earlier version gets no new setup notice after the update. The checklist stays in Appearance, About Unhurried.
* About Unhurried: the Unhurried Pro card and notice name what Pro adds to the shop pages. They list a header band, 4:5 product photos and a summary that follows the page. They also list a checkout with nothing else on it. They state no price and open their links in a new tab. The setup checklist's plugin buttons are whole phrases for translators.
* Under the hood: functions.php and the files in inc/ do nothing when opened directly. Block settings printed from PHP stay intact whatever a translation holds. The About screen's styles load with the other admin styles, and the code passes the WordPress coding standards.

= 1.1.2 =
* Nine fixes found by visiting the live sites that use Unhurried. A site whose header and footer were never edited now shows nothing fake.
* Footer: the lead line is your site tagline (Settings > General) instead of "Take your time.", and the sample address and email are gone. The address layout is now the Footer with visit details pattern.
* Footer wordmark: a long site title shrinks to fit instead of being cut off, also in footers you have edited. Letters that hang below the line (g, j, p, q, y) are no longer clipped.
* Header button: shown only when you have a published page at /contact/, and labeled with that page's title. Blogs no longer show "Book a visit" linked to nowhere.
* Blog heading: shows your posts page title, your tagline or your site name instead of "Notes on craft".
* Homepage: on a static front page using the default Pages template, the large page title ("Home") above your content is gone. Inner pages keep their titles.
* Header menu: with eight or more links (or no menu chosen, which lists every page) the header shows the menu button at every width instead of wrapping to two rows; between 600 and 1024 pixels wide it does so from five links.
* Right-to-left sites: English lines in the header and footer keep their punctuation at the end, and a long site title is cut at its end. Spacing rules now use start and end, not left and right.
* Email links in footer columns shrink to fit the column instead of breaking mid-word.

= 1.1.1 =
* American English throughout: the Harbor look, the Header, centered title pattern and the Keep color image style carry their American names now. Images already set to the old image style keep working.

= 1.1.0 =
* About Unhurried: a card about Unhurried Pro, a Plugins that fit card (WooCommerce, Contact Form 7, Newsletter, ReviewScribe; installing is always your own click), and a one-line review ask.
* Two notices, each permanently dismissible, shown only on the Dashboard, Themes and About screens: Unhurried Pro when WooCommerce is active and Pro is not; a review ask after 14 days.
* Reveal on scroll is now a block style for Group, Columns, Column, Image, Heading, Paragraph, Cover and Quote. The class still works.
* Pattern buttons link to your Contact and Services pages when those pages exist.
* Header patterns: centered title; quiet (no navigation).
* Patterns: opening hours card, newsletter band, names strip, story rows, gift card, map and directions, quiet footer.
* Seventeen new style variations: eight color themes (Orchard, Tide, Saffron, Lagoon, Rosewater, Studio, Terrace, Dusk), eight tinted papers (Mist, Moss, Harbor, Plum, Clay, Blush, Olive, Cobalt) and Folio (serif italic headings).
* Fixed: text inside the Glass style was unreadable in Nocturne.
* Fixes: hairline buttons on dark sections keep their pill on hover; the services index keeps prices on one line on phones; no stray line above the first accordion row.

= 1.0.2 =
* Sticky footer on pages shorter than the window.
* Selected text is visible on dark sections (translucent accent highlight).
* The Position > Sticky block option is hidden; the header capsule stays sticky.
* Theme URI added.

= 1.0.1 =
* Credits use the author's canonical name, Moses Atia Poston.

= 1.0.0 =
* Initial release.

== Copyright ==

Unhurried WordPress Theme, (C) 2026 Moses Atia Poston, Switch Case Studio.
Unhurried is distributed under the terms of the GNU GPL.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

== Resources ==

Hanken Grotesk
Copyright 2021 The Hanken Grotesk Project Authors (https://github.com/marcologous/hanken-grotesk)
License: SIL Open Font License, Version 1.1, https://openfontlicense.org

Inter
Copyright 2016 The Inter Project Authors (https://github.com/rsms/inter)
License: SIL Open Font License, Version 1.1, https://openfontlicense.org

Fraunces
Copyright 2020 The Fraunces Project Authors (https://github.com/undercasetype/Fraunces)
License: SIL Open Font License, Version 1.1, https://openfontlicense.org

Images
Black-and-white photographs of ceramics and sculpture: one from the Rijksmuseum and fifteen from the Cleveland Museum of Art's Open Access collection, cropped and converted to neutral grayscale for this theme.
License: CC0 1.0 Universal, https://creativecommons.org/publicdomain/zero/1.0/

assets/images/david-mono.webp: Edizione Brogi, Particolare del David di Michelangelo (Florence, about 1880), Rijksmuseum, https://commons.wikimedia.org/w/index.php?curid=85189300
assets/images/david-mono-1200.webp and assets/images/david-mono-800.webp: smaller copies of david-mono.webp for phones. The print's sepia is taken out, processed like the rest of the set. Same source and license (CC0).
assets/images/david-mono-portrait.webp and david-mono-portrait-500.webp: the part of david-mono.webp a phone held upright shows, at 1:2, for the statue hero on phones, and a smaller copy. Same source, process and license (CC0).
assets/images/david-hero.webp, david-hero-800.webp, david-hero-square.webp and david-hero-square-660.webp: new crops of the same photograph for the framed hero (Hero, framed picture): 4:5 and a smaller copy, and a square one for phones with a smaller copy. Same source, process and license (CC0).
assets/images/lotus-dish.webp: Dish with Ducks in Lotus Pond, Ding ware (China, Jin dynasty, 1100s), Cleveland Museum of Art, https://clevelandart.org/art/1989.275
assets/images/white-vase.webp: Vase (China, Ming dynasty, 1368-1644), Cleveland Museum of Art, https://clevelandart.org/art/1917.2
assets/images/marble-head.webp: Head of a Woman (Greece, Hellenistic period, 300-200 BCE), Cleveland Museum of Art, https://clevelandart.org/art/1916.831
assets/images/marble-face.webp: Michel Colombe, Head of a Woman (France, about 1500-1525), Cleveland Museum of Art, https://clevelandart.org/art/1921.1004
assets/images/lotus-bowl.webp: Bowl with Lotus Petal Design in Relief (Korea, Goryeo dynasty, 1200s), Cleveland Museum of Art, https://clevelandart.org/art/1942.721
assets/images/storage-jar.webp: Nonomura Ninsei, Tea Storage Jar (Japan, Edo period, mid- to late 1600s), Cleveland Museum of Art, https://clevelandart.org/art/1978.6
assets/images/moon-jar.webp: Jar (Korea, Joseon dynasty, 1700s), Cleveland Museum of Art, https://clevelandart.org/art/1983.28
assets/images/youth-head.webp: Portrait Head of a Youth (Egypt, Alexandria, Roman period, 1-100 CE), Cleveland Museum of Art, https://clevelandart.org/art/1947.188
assets/images/meiping-vase.webp: Meiping Vase with Cloud Collars and Peony Sprays (China, Jingdezhen, Ming dynasty, 1403-1424), Cleveland Museum of Art, https://clevelandart.org/art/1964.167
assets/images/king-relief.webp: Votive Relief of a King (Egypt, Ptolemaic dynasty, 305-246 BCE), Cleveland Museum of Art, https://clevelandart.org/art/1914.665
assets/images/apollo-relief.webp: Relief of Apollo with Nike (Roman, Augustan period, 27 BCE-14 CE), Cleveland Museum of Art, https://clevelandart.org/art/1930.522
assets/images/resting-head.webp: Head of a Woman Holding a Sistrum (Greek, Attic, 150 BCE-50 CE), Cleveland Museum of Art, https://clevelandart.org/art/1929.980
assets/images/white-basin.webp: Basin, Ding ware (China, Jin dynasty, 1100s-1200s), Cleveland Museum of Art, https://clevelandart.org/art/1956.702
assets/images/celadon-bottle.webp: Bottle, celadon ware (Korea, Goryeo dynasty, 1100s), Cleveland Museum of Art, https://clevelandart.org/art/1918.436
assets/images/double-gourd.webp: Double Gourd-shaped Bottle, Ding ware (China, Ming dynasty, 1368-1644), Cleveland Museum of Art, https://clevelandart.org/art/1915.361
assets/images/moon-jar-wide.webp, resting-head-wide.webp, lotus-bowl-wide.webp, marble-face-wide.webp and white-basin-wide.webp: wide crops of moon-jar, resting-head, lotus-bowl, marble-face and white-basin above (the same objects, sources and license) for the heroes on a photograph. Each has two smaller copies for phones, named with -1200 and -800.

assets/images/arch.webp, branch-shadow.webp, drape.webp, light-window.webp, orb.webp, pedestal.webp, vessel.webp: the pictures of Unhurried 1.1.1, kept for pages made with it.
Created for this theme by the theme author, generated from original code.
License: CC0 1.0 Universal, https://creativecommons.org/publicdomain/zero/1.0/

Screenshot
screenshot.png is composed from the theme's own patterns and images above.
License: CC0 1.0 Universal, https://creativecommons.org/publicdomain/zero/1.0/
