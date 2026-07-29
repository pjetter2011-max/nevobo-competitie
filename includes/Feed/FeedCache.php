<?php
/**
 * Feed cache service.
 *
 * @package NevoboCompetitie
 */

declare(strict_types=1);

namespace NevoboCompetitie\Feed;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles feed caching using WordPress Transients.
 */
final class FeedCache {

	/**
	 * Transient prefix.
	 *
	 * @var string
	 */
	private const TRANSIENT_PREFIX = 'nevobo_feed_';

	/**
	 * Default cache lifetime in seconds.
	 *
	 * @var int
	 */
	private const DEFAULT_TTL = 3600;

	/**
	 * Retrieve a cached value.
	 *
	 * @param string $key Cache key.
	 * @return mixed|null
	 */
	public function get( string $key ) {
		$data = get_transient( $this->buildKey( $key ) );

		if ( false === $data || ! is_array( $data ) ) {
			return null;
		}

		return $data['value'] ?? null;
	}

	/**
	 * Store a value in cache.
	 *
	 * @param string   $key        Cache key.
	 * @param mixed    $value      Value to cache.
	 * @param int|null $expiration Cache lifetime in seconds.
	 * @return bool
	 */
	public function set( string $key, $value, ?int $expiration = null ): bool {

		$ttl = $expiration ?? $this->getDefaultTtl();

		$data = array(
			'value'    => $value,
			'metadata' => array(
				'created' => time(),
				'expires' => time() + $ttl,
				'ttl'      => $ttl,
			),
		);

		return set_transient(
			$this->buildKey( $key ),
			$data,
			$ttl
		);
	}

	/**
	 * Delete a cached value.
	 *
	 * @param string $key Cache key.
	 * @return bool
	 */
	public function delete( string $key ): bool {
		return delete_transient( $this->buildKey( $key ) );
	}

	/**
	 * Clear cache.
	 *
	 * @param array<int,string> $keys Optional cache keys.
	 * @return void
	 */
	public function clear( array $keys = array() ): void {

		if ( empty( $keys ) ) {

			// TODO: Remove all Nevobo feed transients when cache registry is implemented.

			return;
		}

		foreach ( $keys as $key ) {
			$this->delete( $key );
		}
	}

	/**
	 * Check if cache exists.
	 *
	 * @param string $key Cache key.
	 * @return bool
	 */
	public function exists( string $key ): bool {
		return null !== $this->get( $key );
	}

	/**
	 * Determine whether cache is expired.
	 *
	 * @param string $key Cache key.
	 * @return bool
	 */
	public function isExpired( string $key ): bool {

		$data = get_transient( $this->buildKey( $key ) );

		if ( false === $data || ! is_array( $data ) ) {
			return true;
		}

		if ( ! isset( $data['metadata']['expires'] ) ) {
			return true;
		}

		return time() >= (int) $data['metadata']['expires'];
	}

	/**
	 * Get cache age in seconds.
	 *
	 * @param string $key Cache key.
	 * @return int
	 */
	public function age( string $key ): int {

		$data = get_transient( $this->buildKey( $key ) );

		if ( false === $data || ! isset( $data['metadata']['created'] ) ) {
			return 0;
		}

		return max( 0, time() - (int) $data['metadata']['created'] );
	}

	/**
	 * Get remaining cache lifetime.
	 *
	 * @param string $key Cache key.
	 * @return int
	 */
	public function remainingLifetime( string $key ): int {

		$data = get_transient( $this->buildKey( $key ) );

		if ( false === $data || ! isset( $data['metadata']['expires'] ) ) {
			return 0;
		}

		return max( 0, (int) $data['metadata']['expires'] - time() );
	}

	/**
	 * Build transient key.
	 *
	 * @param string $key Cache key.
	 * @return string
	 */
	private function buildKey( string $key ): string {
		return self::TRANSIENT_PREFIX . sanitize_key( $key );
	}

	/**
	 * Get default cache lifetime.
	 *
	 * Falls back to one hour until the Settings service
	 * is connected in a later sprint.
	 *
	 * @return int
	 */
	private function getDefaultTtl(): int {

		$options = get_option( 'nevobo_competitie_settings', array() );

		if (
			is_array( $options ) &&
			isset( $options['cache_duration'] ) &&
			is_numeric( $options['cache_duration'] )
		) {
			return max( 60, (int) $options['cache_duration'] );
		}

		return self::DEFAULT_TTL;
	}
}