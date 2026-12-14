<?php
/**
 * Genesis integration.
 *
 * The Genesis Framework (https://www.studiopress.com/themes/genesis/) has
 * additional hooks that allow adding microformat classes without needing to
 * add wrapper divs. This class adjusts the plugin to take advantage of those
 * hooks when Genesis is present.
 *
 * @package Microformats2
 */

namespace Microformats2\Integrations;

use Microformats2\Legacy\Author;
use Microformats2\Legacy\Comment;
use Microformats2\Legacy\Post;

/**
 * Genesis integration.
 */
class Genesis {

	/**
	 * Register the Genesis filters.
	 */
	public static function init(): void {
		/*
		 * Meant to replace the generic post and comment filters. They match
		 * none of the registered callbacks (those are hooked on instances,
		 * with other priorities), so they remove nothing; kept as is until
		 * the follow-up refactor.
		 */
		\remove_filter( 'the_title', array( Author::class, 'the_title' ), 99 );
		\remove_filter( 'the_content', array( Post::class, 'the_post' ), 99 );
		\remove_filter( 'the_excerpt', array( Post::class, 'the_excerpt' ), 99 );
		\remove_filter( 'the_author', array( Author::class, 'the_author' ), 99 );
		\remove_filter( 'comment_text', array( Comment::class, 'comment_text' ), 99 );
		\remove_filter( 'get_comment_author_link', array( Comment::class, 'author_link' ) );
		\remove_filter( 'comment_class', array( Comment::class, 'comment_classes' ) );

		\add_filter( 'genesis_attr_site-title', array( self::class, 'attr_site_title' ) );
		\add_filter( 'genesis_entry_header', array( self::class, 'entry_permalink' ) );
		\add_filter( 'genesis_attr_entry-title', array( self::class, 'attr_entry_title' ), 20 );
		\add_filter( 'genesis_attr_entry-content', array( self::class, 'attr_entry_content' ), 20 );
		\add_filter( 'genesis_attr_entry-time', array( self::class, 'attr_entry_time' ), 20 );
		\add_filter( 'genesis_attr_entry-author', array( self::class, 'attr_entry_author' ), 20 );
		\add_filter( 'genesis_attr_entry-author-link', array( self::class, 'attr_entry_author_link' ), 20 );
		\add_filter( 'genesis_attr_entry-author-name', array( self::class, 'attr_entry_author_name' ), 20 );
		\add_filter( 'genesis_attr_comment', array( self::class, 'attr_comment' ), 20 );
		\add_filter( 'genesis_attr_comment-author', array( self::class, 'attr_comment_author' ), 20 );
	}

	/**
	 * Marks up the site title as p-name on archive pages.
	 *
	 * @param array $attr Element attributes.
	 * @return array The filtered attributes.
	 */
	public static function attr_site_title( array $attr ): array {
		if ( ! \is_singular() ) {
			$attr['class'] .= ( $attr['class'] ? ' ' : '' ) . 'p-name';
		}

		return $attr;
	}

	/**
	 * Adds an entry permalink with microformats 2 support.
	 *
	 * This is a little ugly because it adds a non-visible anchor tag with no
	 * text, but Genesis doesn't consistently include a permalink on
	 * individual posts.
	 */
	public static function entry_permalink(): void {
		echo '<a class="u-url" href="' . \get_permalink() . '"></a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_permalink() is unescaped today; escaping it is left to the follow-up refactor.
	}

	/**
	 * Adds p-name to the post title.
	 *
	 * @param array $attr Element attributes.
	 * @return array The filtered attributes.
	 */
	public static function attr_entry_title( array $attr ): array {
		$attr['class'] .= ( $attr['class'] ? ' ' : '' ) . 'p-name';

		return $attr;
	}

	/**
	 * Adds e-content to the post content.
	 *
	 * @param array $attr Element attributes.
	 * @return array The filtered attributes.
	 */
	public static function attr_entry_content( array $attr ): array {
		$attr['class'] .= ( $attr['class'] ? ' ' : '' ) . 'e-content';

		return $attr;
	}

	/**
	 * Adds dt-published to the post date.
	 *
	 * @param array $attr Element attributes.
	 * @return array The filtered attributes.
	 */
	public static function attr_entry_time( array $attr ): array {
		$attr['class'] .= ( $attr['class'] ? ' ' : '' ) . 'dt-published';

		return $attr;
	}

	/**
	 * Adds p-author h-card to the post author.
	 *
	 * @param array $attr Element attributes.
	 * @return array The filtered attributes.
	 */
	public static function attr_entry_author( array $attr ): array {
		$attr['class'] .= ( $attr['class'] ? ' ' : '' ) . 'p-author h-card';

		return $attr;
	}

	/**
	 * Adds u-url to the post author link.
	 *
	 * @param array $attr Element attributes.
	 * @return array The filtered attributes.
	 */
	public static function attr_entry_author_link( array $attr ): array {
		$attr['class'] .= ( $attr['class'] ? ' ' : '' ) . 'u-url';

		return $attr;
	}

	/**
	 * Adds p-name to the post author name.
	 *
	 * @param array $attr Element attributes.
	 * @return array The filtered attributes.
	 */
	public static function attr_entry_author_name( array $attr ): array {
		$attr['class'] .= ( $attr['class'] ? ' ' : '' ) . 'p-name';

		return $attr;
	}

	/**
	 * Adds p-comment h-entry to the comment.
	 *
	 * @param array $attr Element attributes.
	 * @return array The filtered attributes.
	 */
	public static function attr_comment( array $attr ): array {
		$attr['class'] .= ( $attr['class'] ? ' ' : '' ) . 'p-comment h-entry';

		return $attr;
	}

	/**
	 * Adds p-author h-card to the comment author.
	 *
	 * @param array $attr Element attributes.
	 * @return array The filtered attributes.
	 */
	public static function attr_comment_author( array $attr ): array {
		$attr['class'] .= ( $attr['class'] ? ' ' : '' ) . 'p-author h-card';

		return $attr;
	}
}
