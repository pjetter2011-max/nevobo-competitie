<?php
/**
 * Feed parser service.
 *
 * Provides the foundation for parsing downloaded feed content.
 *
 * @package NevoboCompetitie
 */

declare(strict_types=1);

namespace NevoboCompetitie\Feed;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles parsing downloaded feeds.
 */
final class FeedParser {

	/**
	 * Expected successful HTTP status.
	 */
	private const HTTP_STATUS_OK = 200;

	/**
	 * Parse a downloaded feed result.
	 *
	 * @param FeedResult $result Downloaded feed result.
	 * @return array<int, mixed>
	 *
	 * @throws FeedParseException When the feed result or XML document is invalid.
	 */
	public function parse( FeedResult $result ): array {

		$this->validateFeedResult( $result );

		$document = $this->createXmlDocument( $result->getContent() );

		$this->validateXmlStructure( $document );

		$xpath = $this->createXPath( $document );

		$this->validateXPath( $xpath );
		$this->validateRssStructure( $xpath );
		$this->validateItemStructure( $xpath );

		$items      = $this->collectItems( $xpath );
		$first_item = $items->item( 0 );

		if ( ! $first_item instanceof \DOMElement ) {
			throw new FeedParseException(
				'Invalid RSS item element.'
			);
		}

		$this->parseItem( $first_item );

		return array();
	}

	/**
	 * Validate whether a feed result is suitable for parsing.
	 *
	 * @param FeedResult $result Downloaded feed result.
	 * @return void
	 *
	 * @throws FeedParseException When the feed result is invalid.
	 */
	private function validateFeedResult( FeedResult $result ): void {

		if ( ! $result->isSuccess() ) {
			throw new FeedParseException(
				'Feed download was not successful.'
			);
		}

		if ( self::HTTP_STATUS_OK !== $result->getHttpStatus() ) {
			throw new FeedParseException(
				'Unexpected HTTP status.'
			);
		}

		if ( '' === trim( $result->getContent() ) ) {
			throw new FeedParseException(
				'Feed content is empty.'
			);
		}
	}

	/**
	 * Create a DOM document from XML content.
	 *
	 * @param string $content XML content.
	 * @return \DOMDocument
	 *
	 * @throws FeedParseException When the XML document cannot be loaded.
	 */
	private function createXmlDocument( string $content ): \DOMDocument {

		$previous_error_handling = libxml_use_internal_errors( true );
		$document                = new \DOMDocument();

		try {
			$is_loaded = $document->loadXML(
				$content,
				LIBXML_NONET
			);
		} finally {
			libxml_clear_errors();
			libxml_use_internal_errors( $previous_error_handling );
		}

		if ( ! $is_loaded ) {
			throw new FeedParseException(
				'Invalid XML document.'
			);
		}

		return $document;
	}

	/**
	 * Validate the basic XML document structure.
	 *
	 * @param \DOMDocument $document XML document.
	 * @return void
	 *
	 * @throws FeedParseException When the XML structure is invalid.
	 */
	private function validateXmlStructure( \DOMDocument $document ): void {

		$root_element = $document->documentElement;

		if ( null === $root_element ) {
			throw new FeedParseException(
				'XML document has no root element.'
			);
		}

		if ( '' === trim( $root_element->nodeName ) ) {
			throw new FeedParseException(
				'XML root element is empty.'
			);
		}
	}

	/**
	 * Create a DOMXPath instance.
	 *
	 * @param \DOMDocument $document XML document.
	 * @return \DOMXPath
	 */
	private function createXPath( \DOMDocument $document ): \DOMXPath {

		return new \DOMXPath( $document );
	}

	/**
	 * Validate the XPath foundation.
	 *
	 * @param \DOMXPath $xpath DOMXPath instance.
	 * @return void
	 *
	 * @throws FeedParseException When the XML root element cannot be located.
	 */
	private function validateXPath( \DOMXPath $xpath ): void {

		$root_nodes = $xpath->query( '/*' );

		if ( false === $root_nodes || 1 !== $root_nodes->length ) {
			throw new FeedParseException(
				'XPath could not locate the XML root element.'
			);
		}
	}

	/**
	 * Validate the basic RSS document structure.
	 *
	 * @param \DOMXPath $xpath DOMXPath instance.
	 * @return void
	 *
	 * @throws FeedParseException When the RSS structure is invalid.
	 */
	private function validateRssStructure( \DOMXPath $xpath ): void {

		$rss_nodes = $xpath->query( '/rss' );

		if ( false === $rss_nodes || 1 !== $rss_nodes->length ) {
			throw new FeedParseException(
				'RSS root element not found.'
			);
		}

		$channel_nodes = $xpath->query( '/rss/channel' );

		if ( false === $channel_nodes || 1 !== $channel_nodes->length ) {
			throw new FeedParseException(
				'RSS channel element not found.'
			);
		}
	}

	/**
	 * Validate that the RSS feed contains at least one item.
	 *
	 * @param \DOMXPath $xpath DOMXPath instance.
	 * @return void
	 *
	 * @throws FeedParseException When the RSS feed contains no items.
	 */
	private function validateItemStructure( \DOMXPath $xpath ): void {

		$item_nodes = $xpath->query( '/rss/channel/item' );

		if ( false === $item_nodes || 0 === $item_nodes->length ) {
			throw new FeedParseException(
				'RSS feed contains no items.'
			);
		}
	}

	/**
	 * Collect all RSS item nodes.
	 *
	 * @param \DOMXPath $xpath DOMXPath instance.
	 * @return \DOMNodeList
	 *
	 * @throws FeedParseException When the RSS items cannot be collected.
	 */
	private function collectItems( \DOMXPath $xpath ): \DOMNodeList {

		$item_nodes = $xpath->query( '/rss/channel/item' );

		if ( false === $item_nodes ) {
			throw new FeedParseException(
				'RSS feed contains no items.'
			);
		}

		return $item_nodes;
	}

	/**
	 * Parse the foundation of an RSS item.
	 *
	 * @param \DOMElement $item RSS item element.
	 * @return void
	 *
	 * @throws FeedParseException When the element is not an RSS item.
	 */
	private function parseItem( \DOMElement $item ): void {

		if ( 'item' !== $item->tagName ) {
			throw new FeedParseException(
				'Invalid RSS item element.'
			);
		}

		$this->getChildElementValue( $item, 'title' );
	}

	/**
	 * Get the value of the first matching child element.
	 *
	 * @param \DOMElement $parent   Parent element.
	 * @param string      $tagName Element tag name.
	 * @return string
	 */
	private function getChildElementValue(
		\DOMElement $parent,
		string $tagName
	): string {

		$elements = $parent->getElementsByTagName( $tagName );
		$element  = $elements->item( 0 );

		if ( null === $element ) {
			return '';
		}

		return trim( $element->textContent );
	}
}