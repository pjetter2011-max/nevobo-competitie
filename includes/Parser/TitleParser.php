<?php
/**
 * Match title parser.
 *
 * Parses a Nevobo match title into home and away team names.
 *
 * @package NevoboCompetitie
 */

declare(strict_types=1);

namespace NevoboCompetitie\Parser;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Parses Nevobo match titles.
 */
final class TitleParser {

	/**
	 * Team separator used in Nevobo match titles.
	 */
	private const TEAM_SEPARATOR = ' - ';

	/**
	 * Parse a match title.
	 *
	 * @param string $title Match title.
	 * @return array{homeTeam: string, awayTeam: string}
	 *
	 * @throws \InvalidArgumentException When the title cannot be parsed.
	 */
	public function parse( string $title ): array {

		$title = trim( $title );

		if ( '' === $title ) {
			throw new \InvalidArgumentException(
				'Match title cannot be empty.'
			);
		}

		$teams = explode(
			self::TEAM_SEPARATOR,
			$title,
			2
		);

		if ( 2 !== count( $teams ) ) {
			throw new \InvalidArgumentException(
				'Match title does not contain a valid team separator.'
			);
		}

		$homeTeam = trim( $teams[0] );
		$awayTeam = trim( $teams[1] );

		if ( '' === $homeTeam || '' === $awayTeam ) {
			throw new \InvalidArgumentException(
				'Match title must contain both a home and away team.'
			);
		}

		return array(
			'homeTeam' => $homeTeam,
			'awayTeam' => $awayTeam,
		);
	}
}