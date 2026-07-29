# Sprint 4.2.19 -- NevoboMatch Foundation

> Gebaseerd op **Sprint Template v2.2 (bevroren)**

## Project

Je bent de lead developer van het open-source WordPress-project **Nevobo
Competitie**.

Werk verder op de bestaande codebasis.

**Sprint:** 4.2.19 -- NevoboMatch Foundation

------------------------------------------------------------------------

# Referentie

Bij deze prompt is de meest recente projectversie (het ZIP-bestand van
Sprint 4.2.18) toegevoegd.

Gebruik deze codebasis als uitgangspunt.

Volg exact de bestaande projectstijl zoals zichtbaar in de huidige
codebasis.

Gebruik de reeds aanwezige implementaties en PHPUnit-tests uitsluitend
als referentie voor:

-   namespace
-   codeopmaak
-   PHPDoc
-   exception-afhandeling
-   projectconventies

Wanneer de bestaande projectstijl afwijkt van algemene PHP- of
WordPress-conventies heeft de bestaande projectstijl altijd voorrang.

------------------------------------------------------------------------

# Architectuur

De implementatie moet voldoen aan:

-   Single Responsibility Principle
-   Open/Closed Principle
-   Dependency Inversion Principle
-   Immutable Value Object
-   Deterministisch gedrag
-   Geen side-effects
-   Testbaar zonder WordPress
-   Backward compatible publieke API

------------------------------------------------------------------------

# Doel

Implementeer uitsluitend het domeinobject **NevoboMatch**.

NevoboMatch vertegenwoordigt één volleybalwedstrijd.

Het object:

-   bevat uitsluitend wedstrijdgegevens;
-   is uitsluitend verantwoordelijk voor het opslaan en beschikbaar
    stellen van wedstrijdgegevens;
-   voert **geen** parsing uit;
-   voert **geen** validatie uit;
-   leest **geen** XML;
-   kent **geen** WordPress-afhankelijkheden.

------------------------------------------------------------------------

# Sprintscope

Bij strijdigheid tussen deze prompt en de bestaande codebasis geldt:

**STOP.**

Implementeer niets buiten de sprintscope en rapporteer eerst de gevonden
afwijking.

Implementeer uitsluitend:

-   `includes/Domain/NevoboMatch.php`

Voeg uitsluitend toe:

-   `tests/Domain/NevoboMatchTest.php`

Wijzig geen overige bestaande bestanden.

Indien tijdens de implementatie blijkt dat wijzigingen buiten deze
sprint noodzakelijk zijn, stop dan direct en rapporteer dit.

------------------------------------------------------------------------

# Public API

Gebruik exact de constructor:

``` php
public function __construct(
    string $homeTeam,
    string $awayTeam,
    string $description,
    \DateTimeImmutable $matchDate,
    string $link
)
```

Voeg uitsluitend toe:

``` php
public function getHomeTeam(): string
public function getAwayTeam(): string
public function getDescription(): string
public function getMatchDate(): \DateTimeImmutable
public function getLink(): string
```

-   Voeg geen setters toe.
-   Voeg geen overige publieke methoden toe.
-   De constructorvolgorde maakt onderdeel uit van de publieke API en
    mag niet worden gewijzigd.

------------------------------------------------------------------------

# Functionele eisen

NevoboMatch moet:

-   immutable zijn;
-   uitsluitend data bevatten;
-   uitsluitend wedstrijdgegevens opslaan;
-   geen businesslogica bevatten;
-   geen parsing uitvoeren;
-   geen validatie uitvoeren;
-   geen WordPress-functies gebruiken;
-   geen globale variabelen gebruiken;
-   geen systeemtijd gebruiken.

Na constructie mag de toestand van het object niet meer gewijzigd kunnen
worden.

Alle constructorwaarden worden ongewijzigd opgeslagen.

Het ontvangen `DateTimeImmutable`-object mag rechtstreeks worden
opgeslagen.

------------------------------------------------------------------------

# Niet toegestaan

Deze sprint introduceert **NIET**:

-   nieuwe dependencies
-   interfaces
-   abstracte klassen
-   traits
-   helper classes
-   utility classes
-   factories
-   services
-   repositories
-   mappers
-   enums
-   configuratiebestanden
-   wijzigingen aan bestaande tests
-   wijzigingen buiten de sprintscope

------------------------------------------------------------------------

# Validatie

Deze sprint introduceert geen validatie.

Alle invoer wordt verondersteld reeds gevalideerd te zijn door:

-   TitleParser
-   DescriptionParser
-   DateParser
-   LinkParser

------------------------------------------------------------------------

# Coding Standards

Gebruik:

-   `declare(strict_types=1);`
-   `final class`
-   dezelfde namespace
-   dezelfde ABSPATH-guard
-   volledige PHPDoc

Respecteer de minimale PHP-versie van het project.

Nieuwe code mag geen:

-   dode code
-   ongebruikte imports
-   ongebruikte variabelen

bevatten.

Gebruik geen WordPress-functies.

------------------------------------------------------------------------

# Tests

Voeg uitsluitend toe:

-   `tests/Domain/NevoboMatchTest.php`

Test minimaal:

-   object wordt correct aangemaakt
-   alle getters
-   `getMatchDate()` retourneert `DateTimeImmutable`
-   object bevat geen setters
-   alle getters retourneren exact de constructorwaarden

------------------------------------------------------------------------

# Acceptatiecriteria

De sprint is gereed wanneer:

-   NevoboMatch.php is geïmplementeerd
-   NevoboMatchTest.php is toegevoegd
-   overige bestanden ongewijzigd zijn
-   NevoboMatch exact één verantwoordelijkheid heeft
-   de publieke API stabiel is
-   de constructorvolgorde behouden is
-   het object immutable is
-   alle tests slagen
-   het object onafhankelijk is van WordPress
-   aan alle architectuurregels is voldaan

------------------------------------------------------------------------

# Definition of Done

De sprint is voltooid zodra:

-   alle acceptatiecriteria zijn behaald;
-   uitsluitend de toegestane bestanden zijn gewijzigd;
-   geen wijzigingen buiten de sprintscope zijn aangebracht;
-   alle gevraagde tests zijn toegevoegd;
-   de implementatie voldoet aan de architectuurregels.

Voer na het behalen van deze voorwaarden geen extra verbeteringen,
optimalisaties of uitbreidingen uit.

------------------------------------------------------------------------

# Controle

Voer indien mogelijk uit:

``` bash
php -l includes/Domain/NevoboMatch.php
php -l tests/Domain/NevoboMatchTest.php
```

Voer PHPUnit uit wanneer mogelijk.

Rapporteer eerlijk:

-   uitgevoerde controles
-   geslaagde controles
-   niet-uitgevoerde controles
-   reden indien niet uitgevoerd

Claim nooit dat PHPUnit succesvol is uitgevoerd wanneer dit niet
daadwerkelijk is gebeurd.

------------------------------------------------------------------------

# Oplevering

Lever uitsluitend op:

-   `includes/Domain/NevoboMatch.php`
-   `tests/Domain/NevoboMatchTest.php`

Wijzig uitsluitend bestanden binnen de sprintscope.

Lever daarnaast een ZIP-bestand met behoud van de juiste mapstructuur.

Voeg een technische samenvatting toe met:

1.  Ontwerpkeuzes
2.  Testdekking
3.  Aannames
4.  Beperkingen
5.  Mogelijke verbeteringen voor Sprint 4.2.20
6.  Uitgevoerde technische controles
7.  Architecture Review

## Architecture Review

Beantwoord kort:

-   Heeft NevoboMatch exact één verantwoordelijkheid?
-   Is de publieke API stabiel gebleven?
-   Is de constructorvolgorde behouden gebleven?
-   Is het object immutable?
-   Zijn ontwerpkeuzes gemaakt die in een volgende sprint moeten worden
    herzien?
-   Is het object onafhankelijk van WordPress?
-   Zijn alle architectuurregels aantoonbaar nageleefd?
