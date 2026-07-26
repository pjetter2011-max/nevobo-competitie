<?php
/**
 * Immutable value object representing the result of a feed operation.
 *
 * @package NevoboCompetitie
 */

declare(strict_types=1);

namespace NevoboCompetitie\Feed;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Immutable result object for feed operations.
 */
final class FeedResult {

	/**
	 * Indicates whether the operation was successful.
	 *
	 * @var bool
	 */
	private bool $success;

	/**
	 * Indicates whether the response originated from cache.
	 *
	 * @var bool
	 */
	private bool $cached;

	/**
	 * HTTP status code.
	 *
	 * @var int
	 */
	private int $httpStatus;

	/**
	 * Human-readable message.
	 *
	 * @var string
	 */
	private string $message;

	/**
	 * Feed content.
	 *
	 * @var string
	 */
	private string $content;

	/**
	 * Unix timestamp of the result.
	 *
	 * @var int
	 */
	private int $timestamp;

	/**
	 * Response time in seconds.
	 *
	 * @var float
	 */
	private float $responseTime;

	/**
	 * Constructor.
	 *
	 * @param bool   $success      Whether the operation succeeded.
	 * @param bool   $cached       Whether the content originated from cache.
	 * @param int    $httpStatus   HTTP status code.
	 * @param string $message      Informational message.
	 * @param string $content      Feed content.
	 * @param int    $timestamp    Unix timestamp.
	 * @param float  $responseTime Response time in seconds.
	 */
	public function __construct(
		bool $success,
		bool $cached,
		int $httpStatus,
		string $message,
		string $content,
		int $timestamp,
		float $responseTime
	) {
		$this->success      = $success;
		$this->cached       = $cached;
		$this->httpStatus   = $httpStatus;
		$this->message      = $message;
		$this->content      = $content;
		$this->timestamp    = $timestamp;
		$this->responseTime = $responseTime;
	}

	/**
	 * Indicates whether the operation succeeded.
	 *
	 * @return bool
	 */
	public function isSuccess(): bool {
		return $this->success;
	}

	/**
	 * Indicates whether the result originated from cache.
	 *
	 * @return bool
	 */
	public function isCached(): bool {
		return $this->cached;
	}

	/**
	 * Returns the HTTP status code.
	 *
	 * @return int
	 */
	public function getHttpStatus(): int {
		return $this->httpStatus;
	}

	/**
	 * Returns the result message.
	 *
	 * @return string
	 */
	public function getMessage(): string {
		return $this->message;
	}

	/**
	 * Returns the feed content.
	 *
	 * @return string
	 */
	public function getContent(): string {
		return $this->content;
	}

	/**
	 * Returns the Unix timestamp.
	 *
	 * @return int
	 */
	public function getTimestamp(): int {
		return $this->timestamp;
	}

	/**
	 * Returns the response time in seconds.
	 *
	 * @return float
	 */
	public function getResponseTime(): float {
		return $this->responseTime;
	}
}