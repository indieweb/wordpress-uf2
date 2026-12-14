# Microformats 2

- Contributors: pfefferle, dshanske, indieweb
- Tags: microformats, microformats2, indieweb, h-entry, block themes
- Requires at least: 6.5
- Tested up to: 7.2
- Stable tag: 1.2.0
- Requires PHP: 7.4
- License: MIT
- License URI: https://opensource.org/licenses/MIT

Adds microformats2 classes to your theme, for block themes and classic themes.

## Description

[Microformats2](https://microformats.org/wiki/microformats2) are class names in your HTML that say what is what on a page: this is a post, this is its title, this is the author, this is when it was published. Feed readers, Webmention receivers and other IndieWeb tools read them to understand your site, without an API.

Most themes do not have them. This plugin adds them.

### Block themes

In block themes the classes go on the elements the blocks already render, so the markup of your theme stays the same:

* Every post in a Query Loop is an `h-entry`, every comment an `h-cite`.
* Post Title gets `p-name`, its link `u-url`.
* Post Content gets `e-content`, Post Excerpt `p-summary`.
* Post Date gets `dt-published`, or `dt-updated` when it shows the modified date.
* Post Featured Image gets `u-featured`, the links of Post Terms `p-category`.
* Post Author and Post Author Name are the `p-author h-card` of the post.
* Comment Author Name, Comment Date and Comment Content are the author, date and content of the comment.

### Classic themes

Classic themes print most of a page with template tags, so the plugin can only reach what WordPress runs through filters: the post, body and comment classes, the title, the content, the excerpt, the author name and the comment text. Title, content and excerpt get a wrapping element with the class.

This works, but not as well as a theme that has microformats2 built in.

## Frequently Asked Questions

### What are microformats2?

[Microformats](https://microformats.org/) are a simple way to mark up structured information in HTML, with class names. Microformats2 is the current version and replaces the classic microformats (like `hentry` and `vcard`) that many WordPress themes still use.

### How can I check the markup of my site?

Paste the URL of a post or of your homepage into a parser like [php.microformats.io](https://php.microformats.io/), or check it with [IndieWebify.Me](https://indiewebify.me/).

### My theme already supports microformats2. Do I need this plugin?

No. If your theme declares `add_theme_support( 'microformats2' )`, the plugin adds no markup at all.

### Can I turn parts of the markup off?

Yes. Under Settings > Microformats you can turn off the author markup and the `u-photo` class on images and avatars. If the [IndieWeb plugin](https://wordpress.org/plugins/indieweb/) is active, the settings are in its menu.

### Does it work with the Webmention plugin?

Yes. In classic themes the [Webmention plugin](https://wordpress.org/plugins/webmention/) renders received Webmentions with its own `h-cite` markup. The plugin leaves those alone and marks up all other comments.

### Why are titles and author names not marked up in feeds?

Feeds treat them as plain text, and plugins that extend feeds escape them. The markup would show up as text in feed readers.

### What can themes do to work with this plugin?

Themes should not style the classic microformats or microformats2 classes in their CSS, most commonly the classic `hentry` class. The classes are for parsers, and the plugin adds and removes them.

## Changelog

Project and support maintained on github at [indieweb/wordpress-uf2](https://github.com/indieweb/wordpress-uf2).

### 1.2.0

* Add settings page to turn off author and media enhancements
* Fix Genesis hooks
* Deactivate comment enhancements if Semantic Linkbacks is enabled, as it does the same sort of enhancements but better

### 1.1.0

* Better handling for unattached images (props @kraftbj)
* Fixed proper `current_theme_supports` handling

### 1.0.1

* WP.org version

### 1.0.0

* Initial stable release
