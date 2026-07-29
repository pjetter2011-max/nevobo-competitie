<?php
/**
 * Feed exception classes.
 *
 * @package NevoboCompetitie
 */

declare(strict_types=1);

namespace NevoboCompetitie\Feed;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Base exception for all feed-related errors.
 */
class FeedException extends \Exception {

}

/**
 * Exception thrown when downloading a feed fails.
 */
class FeedDownloadException extends FeedException {

}

/**
 * Exception thrown when cache operations fail.
 */
class CacheException extends FeedException {

}