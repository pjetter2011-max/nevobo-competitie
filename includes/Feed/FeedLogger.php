<?php
/**
 * Feed logger service.
 *
 * @package NevoboCompetitie
 */

declare(strict_types=1);

namespace NevoboCompetitie\Feed;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Logger service for feed-related events.
 */
final class FeedLogger {

	/**
	 * WordPress option name.
	 *
	 * @var string
	 */
	private const OPTION_NAME = 'nevobo_feed_logs';

	/**
	 * Maximum number of log entries.
	 *
	 * @var int
	 */
	private const MAX_LOGS = 100;

	/**
	 * INFO log level.
	 *
	 * @var string
	 */
	public const LEVEL_INFO = 'INFO';

	/**
	 * WARNING log level.
	 *
	 * @var string
	 */
	public const LEVEL_WARNING = 'WARNING';

	/**
	 * ERROR log level.
	 *
	 * @var string
	 */
	public const LEVEL_ERROR = 'ERROR';

	/**
	 * DEBUG log level.
	 *
	 * @var string
	 */
	public const LEVEL_DEBUG = 'DEBUG';

	/**
	 * Add a log entry.
	 *
	 * @param string $level   Log level.
	 * @param string $message Log message.
	 *
	 * @return void
	 */
	public function log( string $level, string $message ): void {

		if ( self::LEVEL_DEBUG === $level && ! $this->isDebugEnabled() ) {
			return;
		}

		$logs = $this->getLogs();

		$logs[] = array(
			'timestamp' => current_time( 'mysql' ),
			'level'     => strtoupper( $level ),
			'message'   => $message,
		);

		$logs = $this->limitLogs( $logs );

		update_option( self::OPTION_NAME, $logs, false );
	}

	/**
	 * Log INFO message.
	 *
	 * @param string $message Log message.
	 *
	 * @return void
	 */
	public function info( string $message ): void {
		$this->log( self::LEVEL_INFO, $message );
	}

	/**
	 * Log WARNING message.
	 *
	 * @param string $message Log message.
	 *
	 * @return void
	 */
	public function warning( string $message ): void {
		$this->log( self::LEVEL_WARNING, $message );
	}

	/**
	 * Log ERROR message.
	 *
	 * @param string $message Log message.
	 *
	 * @return void
	 */
	public function error( string $message ): void {
		$this->log( self::LEVEL_ERROR, $message );
	}

	/**
	 * Log DEBUG message.
	 *
	 * @param string $message Log message.
	 *
	 * @return void
	 */
	public function debug( string $message ): void {
		$this->log( self::LEVEL_DEBUG, $message );
	}

	/**
	 * Get all log entries.
	 *
	 * @return array<int, array<string, string>>
	 */
	public function getLogs(): array {

		$logs = get_option( self::OPTION_NAME, array() );

		return is_array( $logs ) ? $logs : array();
	}

	/**
	 * Clear all log entries.
	 *
	 * @return void
	 */
	public function clearLogs(): void {
		delete_option( self::OPTION_NAME );
	}

	/**
	 * Limit the number of log entries.
	 *
	 * @param array<int, array<string, string>> $logs Log entries.
	 *
	 * @return array<int, array<string, string>>
	 */
	public function limitLogs( array $logs ): array {

		if ( count( $logs ) <= self::MAX_LOGS ) {
			return $logs;
		}

		return array_slice( $logs, - self::MAX_LOGS );
	}

	/**
	 * Determine whether debug logging is enabled.
	 *
	 * Placeholder for future settings integration.
	 *
	 * @return bool
	 */
	private function isDebugEnabled(): bool {
		return true;
	}
}