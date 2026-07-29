<?php
/**
 * Tests for the match title parser.
 *
 * @package NevoboCompetitie
 */

declare(strict_types=1);

namespace NevoboCompetitie\Tests\Parser;

use NevoboCompetitie\Parser\TitleParser;
use PHPUnit\Framework\TestCase;

/**
 * Tests the Nevobo match title parser.
 */
final class TitleParserTest extends TestCase {

	/**
	 * Test parsing a valid Nevobo match title.
	 *
	 * @return void
	 */
	public function testParsesValidMatchTitle(): void {

		$parser = new TitleParser();

		$result = $parser->parse(
			'Flash/Veendam DS 2 - Krathos DS 1'
		);

		self::assertSame(
			'Flash/Veendam DS 2',
			$result['homeTeam']
		);

		self::assertSame(
			'Krathos DS 1',
			$result['awayTeam']
		);
	}

	/**
	 * Test that surrounding whitespace is removed.
	 *
	 * @return void
	 */
	public function testTrimsTeamNames(): void {

		$parser = new TitleParser();

		$result = $parser->parse(
			'  Flash/Veendam DS 2  -  Krathos DS 1  '
		);

		self::assertSame(
			'Flash/Veendam DS 2',
			$result['homeTeam']
		);

		self::assertSame(
			'Krathos DS 1',
			$result['awayTeam']
		);
	}

	/**
	 * Test that an empty title is rejected.
	 *
	 * @return void
	 */
	public function testRejectsEmptyTitle(): void {

		$this->expectException( \InvalidArgumentException::class );
		$this->expectExceptionMessage(
			'Match title cannot be empty.'
		);

		$parser = new TitleParser();

		$parser->parse( '' );
	}

	/**
	 * Test that a title without a separator is rejected.
	 *
	 * @return void
	 */
	public function testRejectsTitleWithoutSeparator(): void {

		$this->expectException( \InvalidArgumentException::class );
		$this->expectExceptionMessage(
			'Match title does not contain a valid team separator.'
		);

		$parser = new TitleParser();

		$parser->parse(
			'Flash/Veendam DS 2 Krathos DS 1'
		);
	}
}