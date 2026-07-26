<?php
/**
 * Feed downloader service.
 *
 * Provides the foundation for downloading external feeds.
 *
 * @package NevoboCompetitie
 */

declare(strict_types=1);

namespace NevoboCompetitie\Feed;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles downloading remote feeds.
 */
final class FeedDownloader {

	/**
	 * Default HTTP timeout.
	 */
	private const REQUEST_TIMEOUT = 15;

	/**
	 * Maximum number of redirects.
	 */
	private const REQUEST_REDIRECTION = 3;

	/**
	 * HTTP protocol version.
	 */
	private const HTTP_VERSION = '1.1';

	/**
	 * User-Agent string.
	 */
	private const USER_AGENT = 'Nevobo Competitie WordPress Plugin';

	/**
	 * Expected successful HTTP status.
	 */
	private const HTTP_STATUS_OK = 200;

	/**
	 * Log message: download started.
	 */
	private const LOG_DOWNLOAD_STARTED = 'Download started.';

	/**
	 * Log message: download completed.
	 */
	private const LOG_DOWNLOAD_COMPLETED = 'Download completed.';

	/**
	 * Log message: download failed.
	 */
	private const LOG_DOWNLOAD_FAILED = 'Download failed.';

	/**
	 * Logger instance.
	 *
	 * @var FeedLogger
	 */
	private FeedLogger $logger;

	/**
	 * Constructor.
	 *
	 * @param FeedLogger $logger Logger service.
	 */
	public function __construct( FeedLogger $logger ) {
		$this->logger = $logger;
	}

	/**
	 * Download a remote feed.
	 *
	 * @param string $url Remote URL.
	 * @return FeedResult
	 *
	 * @throws FeedDownloadException When validation or downloading fails.
	 */
	public function download( string $url ): FeedResult {

		$this->validateUrl( $url );

		$this->logDownloadStarted( $url );

		try {

			$response = $this->performRequest( $url );

			$this->validateResponse( $response );

			$statusCode    = $this->getStatusCode( $response );
			$headers       = $this->getHeaders( $response );
			$contentType   = $this->getContentType( $headers );
			$contentLength = $this->getContentLength( $headers );
			$body          = $this->getBody( $response );

			if ( '' === trim( $body ) ) {
				throw new FeedDownloadException( 'Empty response body.' );
			}

			$this->logDownloadCompleted(
				$url,
				$statusCode,
				$contentType,
				$contentLength
			);

		} catch ( FeedDownloadException $exception ) {

			$this->logDownloadFailed(
				$url,
				$exception->getMessage()
			);

			throw $exception;
		}

		return new FeedResult(
			true,
			false,
			$statusCode,
			'',
			$body,
			time(),
			0.0
		);
	}

	/**
	 * Validate a download URL.
	 *
	 * @param string $url URL to validate.
	 * @return void
	 *
	 * @throws FeedDownloadException When the URL is invalid.
	 */
	private function validateUrl( string $url ): void {

		$url = trim( $url );

		if ( '' === $url ) {
			throw new FeedDownloadException( 'URL is empty.' );
		}

		$url = esc_url_raw( $url );

		if ( false === filter_var( $url, FILTER_VALIDATE_URL ) ) {
			throw new FeedDownloadException( 'Invalid URL.' );
		}

		$scheme = wp_parse_url( $url, PHP_URL_SCHEME );

		if ( ! in_array( $scheme, array( 'http', 'https' ), true ) ) {
			throw new FeedDownloadException( 'Unsupported URL scheme.' );
		}
	}

	/**
	 * Returns the default HTTP request arguments.
	 *
	 * @return array<string, mixed>
	 */
	private function getRequestArguments(): array {

		return array(
			'timeout'     => self::REQUEST_TIMEOUT,
			'redirection' => self::REQUEST_REDIRECTION,
			'httpversion' => self::HTTP_VERSION,
			'sslverify'   => true,
			'user-agent'  => $this->getUserAgent(),
		);
	}

	/**
	 * Returns the HTTP User-Agent string.
	 *
	 * @return string
	 */
	private function getUserAgent(): string {
		return self::USER_AGENT;
	}

	/**
	 * Performs the HTTP request.
	 *
	 * @param string $url URL to request.
	 * @return array<string, mixed>
	 *
	 * @throws FeedDownloadException When the request fails.
	 */
	private function performRequest( string $url ): array {

		$response = wp_remote_get(
			$url,
			$this->getRequestArguments()
		);

		if ( is_wp_error( $response ) ) {
			throw new FeedDownloadException(
				$response->get_error_message()
			);
		}

		return $response;
	}

	/**
	 * Returns the HTTP status code.
	 *
	 * @param array<string, mixed> $response HTTP response.
	 * @return int
	 */
	private function getStatusCode( array $response ): int {
		return wp_remote_retrieve_response_code( $response );
	}

	/**
	 * Returns the HTTP headers.
	 *
	 * @param array<string, mixed> $response HTTP response.
	 * @return array<string, mixed>
	 */
	private function getHeaders( array $response ): array {

		$headers = wp_remote_retrieve_headers( $response );

		if ( is_object( $headers ) && method_exists( $headers, 'getAll' ) ) {
			return $headers->getAll();
		}

		if ( is_array( $headers ) ) {
			return $headers;
		}

		return array();
	}

	/**
	 * Returns the response body.
	 *
	 * @param array<string, mixed> $response HTTP response.
	 * @return string
	 */
	private function getBody( array $response ): string {
		return wp_remote_retrieve_body( $response );
	}

	/**
	 * Returns the Content-Type header.
	 *
	 * @param array<string, mixed> $headers HTTP headers.
	 * @return string
	 */
	private function getContentType( array $headers ): string {
		return isset( $headers['content-type'] )
			? (string) $headers['content-type']
			: '';
	}

	/**
	 * Returns the Content-Length header.
	 *
	 * @param array<string, mixed> $headers HTTP headers.
	 * @return int
	 */
	private function getContentLength( array $headers ): int {
		return isset( $headers['content-length'] )
			? (int) $headers['content-length']
			: 0;
	}

	/**
	 * Validates the HTTP response.
	 *
	 * @param array<string, mixed> $response HTTP response.
	 * @return void
	 *
	 * @throws FeedDownloadException When the response is invalid.
	 */
	private function validateResponse( array $response ): void {

		$status = $this->getStatusCode( $response );

		if ( self::HTTP_STATUS_OK !== $status ) {
			throw new FeedDownloadException(
				sprintf(
					'Unexpected HTTP status: %d',
					$status
				)
			);
		}
	}

	/**
	 * Logs the start of a download.
	 *
	 * @param string $url Download URL.
	 * @return void
	 */
	private function logDownloadStarted( string $url ): void {

		$this->logger->info(
			sprintf(
				'%s URL: %s',
				self::LOG_DOWNLOAD_STARTED,
				$url
			)
		);
	}

	/**
	 * Logs a completed download.
	 *
	 * @param string $url           Download URL.
	 * @param int    $statusCode    HTTP status code.
	 * @param string $contentType   Content type.
	 * @param int    $contentLength Content length.
	 * @return void
	 */
	private function logDownloadCompleted(
		string $url,
		int $statusCode,
		string $contentType,
		int $contentLength
	): void {

		$this->logger->info(
			sprintf(
				'%s URL: %s HTTP: %d Content-Type: %s Content-Length: %d',
				self::LOG_DOWNLOAD_COMPLETED,
				$url,
				$statusCode,
				$contentType,
				$contentLength
			)
		);
	}

	/**
	 * Logs a failed download.
	 *
	 * @param string $url     Download URL.
	 * @param string $message Failure message.
	 * @return void
	 */
	private function logDownloadFailed(
		string $url,
		string $message
	): void {

		$this->logger->error(
			sprintf(
				'%s URL: %s Error: %s',
				self::LOG_DOWNLOAD_FAILED,
				$url,
				$message
			)
		);
	}
}