<?php
/**
 * Immutable value object representing the result of a feed operation.
 *
 * @package NevoboCompetitie
 */

declare(strict_types=1);

namespace NevoboCompetitie\Feed;

use WP_Error;

defined('ABSPATH') || exit;

/**
 * Immutable result object for feed operations.
 */
final class FeedResult
{
    /**
     * Indicates whether the operation succeeded.
     */
    private bool $success;

    /**
     * Indicates whether the result originated from cache.
     */
    private bool $cached;

    /**
     * HTTP status code.
     */
    private int $httpStatus;

    /**
     * Human readable message.
     */
    private string $message;

    /**
     * Parsed RSS items.
     *
     * @var array<RssItem>
     */
    private array $items;

    /**
     * Optional error.
     */
    private ?WP_Error $error;

    /**
     * Unix timestamp.
     */
    private int $timestamp;

    /**
     * Response time in seconds.
     */
    private float $responseTime;

    /**
     * Constructor.
     *
     * @param array<RssItem> $items
     */
    public function __construct(
        bool $success,
        bool $cached,
        int $httpStatus,
        string $message,
        array $items = [],
        ?WP_Error $error = null,
        ?int $timestamp = null,
        float $responseTime = 0.0
    ) {
        $this->success = $success;
        $this->cached = $cached;
        $this->httpStatus = $httpStatus;
        $this->message = $message;
        $this->items = $items;
        $this->error = $error;
        $this->timestamp = $timestamp ?? time();
        $this->responseTime = $responseTime;
    }

    /**
     * Indicates whether the operation succeeded.
     */
    public function isSuccess(): bool
    {
        return $this->success;
    }

    /**
     * Indicates whether the data originated from cache.
     */
    public function isCached(): bool
    {
        return $this->cached;
    }

    /**
     * Returns the HTTP status.
     */
    public function getHttpStatus(): int
    {
        return $this->httpStatus;
    }

    /**
     * Returns the result message.
     */
    public function getMessage(): string
    {
        return $this->message;
    }

    /**
     * Returns the parsed RSS items.
     *
     * @return array<RssItem>
     */
    public function getItems(): array
    {
        return $this->items;
    }

    /**
     * Indicates whether an error is available.
     */
    public function hasError(): bool
    {
        return $this->error !== null;
    }

    /**
     * Returns the error.
     */
    public function getError(): ?WP_Error
    {
        return $this->error;
    }

    /**
     * Returns the timestamp.
     */
    public function getTimestamp(): int
    {
        return $this->timestamp;
    }

    /**
     * Returns the response time.
     */
    public function getResponseTime(): float
    {
        return $this->responseTime;
    }
}