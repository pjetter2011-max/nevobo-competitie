<?php
/**
 * Immutable value object representing a single RSS item.
 *
 * @package NevoboCompetitie
 */

declare(strict_types=1);

namespace NevoboCompetitie\Feed;

defined('ABSPATH') || exit;

/**
 * Represents a single RSS item.
 */
final class RssItem
{
    /**
     * RSS title.
     */
    private string $title;

    /**
     * RSS description.
     */
    private string $description;

    /**
     * RSS publication date.
     */
    private string $pubDate;

    /**
     * RSS link.
     */
    private string $link;

    /**
     * RSS GUID.
     */
    private string $guid;

    /**
     * Constructor.
     */
    public function __construct(
        string $title,
        string $description,
        string $pubDate = '',
        string $link = '',
        string $guid = ''
    ) {
        $this->title = trim($title);
        $this->description = trim($description);
        $this->pubDate = trim($pubDate);
        $this->link = trim($link);
        $this->guid = trim($guid);
    }

    /**
     * Returns the title.
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * Returns the description.
     */
    public function getDescription(): string
    {
        return $this->description;
    }

    /**
     * Returns the publication date.
     */
    public function getPubDate(): string
    {
        return $this->pubDate;
    }

    /**
     * Returns the link.
     */
    public function getLink(): string
    {
        return $this->link;
    }

    /**
     * Returns the GUID.
     */
    public function getGuid(): string
    {
        return $this->guid;
    }

    /**
     * Indicates whether this item has a GUID.
     */
    public function hasGuid(): bool
    {
        return $this->guid !== '';
    }

    /**
     * Returns the item as an array.
     *
     * @return array<string,string>
     */
    public function toArray(): array
    {
        return [
            'title'       => $this->title,
            'description' => $this->description,
            'pubDate'     => $this->pubDate,
            'link'        => $this->link,
            'guid'        => $this->guid,
        ];
    }
}