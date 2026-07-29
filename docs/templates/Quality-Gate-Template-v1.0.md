# Quality Gate Template v1.0 (Bevroren)

> **Status:** Definitief bevroren. Deze template wordt gebruikt na
> iedere implementatiesprint en vóór een release.

# Project

Je bent de lead software architect en maintainer van het open-source
WordPress-project:

`<PROJECTNAAM>`

De implementatiesprint is reeds voltooid.

Voer **GEEN nieuwe functionaliteit** toe.

Deze kwaliteitsronde is uitsluitend bedoeld om de opgeleverde sprint te
controleren en waar nodig te verbeteren **binnen de bestaande
sprintscope**.

------------------------------------------------------------------------

# Doel

Controleer de volledige implementatie alsof deze morgen als open-source
release gepubliceerd wordt.

De kwaliteitsronde mag uitsluitend bestaan uit:

-   codekwaliteit;
-   consistentie;
-   architectuur;
-   documentatie;
-   testkwaliteit;
-   formattering;
-   maintainability.

Voeg **GEEN** nieuwe functionaliteit toe.

------------------------------------------------------------------------

# Verboden

Tijdens deze kwaliteitsronde is **NIET** toegestaan:

-   nieuwe features;
-   uitbreiding van de Public API;
-   nieuwe dependencies;
-   nieuwe classes;
-   nieuwe interfaces;
-   nieuwe services;
-   nieuwe factories;
-   nieuwe repositories;
-   nieuwe helper classes;
-   wijzigingen buiten de oorspronkelijke sprintscope.

------------------------------------------------------------------------

# Controlepunten

## Architectuur

Controleer:

-   Single Responsibility
-   SOLID
-   Clean Architecture
-   Value Object-principes (indien van toepassing)
-   Immutable gedrag
-   geen verborgen state
-   geen side-effects

## Codekwaliteit

Controleer:

-   dode code
-   ongebruikte imports
-   ongebruikte variabelen
-   overbodige comments
-   consistente naamgeving
-   consistente visibility
-   consistente `final` classes
-   consistente `strict_types`
-   consistente PHPDoc

## Projectconsistentie

Controleer of de implementatie exact aansluit op:

-   namespace-structuur
-   mapstructuur
-   bestaande codestijl
-   bestaande PHPUnit-stijl
-   bestaande exception-afhandeling
-   bestaande formattering

Pas de implementatie hierop aan.

## PHP

Controleer:

-   minimale PHP-versie
-   type declarations
-   nullable types
-   readonly-compatibiliteit
-   return types
-   constructorcontracten

## WordPress

Controleer:

-   geen ongewenste WordPress-afhankelijkheden
-   correcte ABSPATH-guard
-   geen globale state

## Tests

Controleer:

-   PHPUnit-tests volledig
-   duidelijke testnamen
-   geen dubbele tests
-   alle publieke methoden getest
-   edge-cases indien relevant

## Documentatie

Controleer:

-   PHPDoc compleet
-   correcte parameterbeschrijvingen
-   correcte return types
-   consistente stijl

## Formattering

Controleer:

-   PSR-conventies
-   whitespace
-   lege regels
-   imports
-   volgorde van methods

## Release Stability

Controleer:

-   backwards compatibility
-   geen breaking changes
-   geen wijzigingen aan bestaande Public API
-   bestaande tests blijven compileren
-   geen regressies zichtbaar
-   implementatie is deterministisch
-   geen verborgen afhankelijkheden
-   geen tijdelijke debugcode
-   geen TODO's of FIXMEs achtergelaten

## Performance Review

Controleer:

-   geen overbodige objectcreatie
-   geen dubbele berekeningen
-   geen onnodige geheugenallocatie
-   geen onnodige mutaties
-   eenvoudige en voorspelbare uitvoering

## Security Review

Controleer:

-   geen verborgen WordPress-afhankelijkheden
-   geen globale state
-   geen dynamische code-uitvoering
-   geen `eval()`
-   geen onnodig `serialize()` / `unserialize()`
-   geen onveilige file-operaties
-   geen afhankelijkheid van systeemtijd tenzij expliciet vereist

------------------------------------------------------------------------

# Oplevering

Lever uitsluitend op:

-   verbeterde broncode;
-   verbeterde tests;
-   een nieuw ZIP-bestand met behoud van de projectstructuur.

------------------------------------------------------------------------

# Technische rapportage

Rapporteer:

1.  Overzicht van alle wijzigingen.
2.  Motivatie per wijziging.
3.  Welke code bewust **NIET** gewijzigd is.
4.  Risicoanalyse.
5.  Controle per onderdeel:
    -   Architectuur
    -   Codekwaliteit
    -   Testkwaliteit
    -   Maintainability
    -   Consistentie
6.  Resterende technische schuld.
7.  Advies: **Is deze sprint releasewaardig?** (Ja/Nee + motivatie)

Geef daarnaast een eindscore (0--10) voor:

-   Architectuur
-   Codekwaliteit
-   Testbaarheid
-   Open Source-kwaliteit
-   Onderhoudbaarheid

------------------------------------------------------------------------

# Definition of Done

De kwaliteitsronde is voltooid wanneer:

-   geen functionele wijzigingen zijn toegevoegd;
-   geen wijzigingen buiten de sprintscope zijn gedaan;
-   de implementatie maximaal aansluit op de bestaande projectstijl;
-   alle kwaliteitsbevindingen zijn verwerkt;
-   de code gereed is voor een open-source release.
