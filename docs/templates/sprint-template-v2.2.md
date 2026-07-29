# Sprint Template v2.2 (Bevroren)

> **Status:** Definitief bevroren. Nieuwe verbeteringen komen
> uitsluitend in een nieuwe templateversie.

## Project

Je bent de lead developer van het open-source WordPress-project:

`<PROJECTNAAM>`

Werk verder op de bestaande codebasis.

**Sprint**

`<SPRINTNUMMER> – <SPRINTNAAM>`

------------------------------------------------------------------------

## Referentie

Gebruik de meest recente projectversie (ZIP van de vorige sprint) als
uitgangspunt.

Volg exact de bestaande projectstijl. Gebruik bestaande implementaties
en PHPUnit-tests als referentie voor namespace, codeopmaak, PHPDoc,
exception-afhandeling en projectconventies.

Wanneer de bestaande projectstijl afwijkt van algemene PHP- of
WordPress-conventies heeft de bestaande projectstijl voorrang.

------------------------------------------------------------------------

## Architectuur

De implementatie moet voldoen aan:

-   Single Responsibility Principle
-   Open/Closed Principle
-   Dependency Inversion Principle
-   Immutable Value Object (indien van toepassing)
-   Deterministisch gedrag
-   Geen side-effects
-   Testbaar zonder WordPress
-   Backward compatible publieke API

------------------------------------------------------------------------

## Doel

`<DOEL>`

## Sprintscope

Bij strijdigheid tussen deze prompt en de bestaande codebasis geldt:
**STOP**.

Implementeer uitsluitend:

`<BESTANDEN_IMPLEMENTEREN>`

Voeg uitsluitend toe:

`<NIEUWE_BESTANDEN>`

Wijzig geen overige bestanden.

------------------------------------------------------------------------

## Public API

`<PUBLIC_API>`

-   Voeg geen overige publieke methoden toe.
-   Constructorvolgorde maakt onderdeel uit van de publieke API.

------------------------------------------------------------------------

## Functionele eisen

`<FUNCTIONELE_EISEN>`

------------------------------------------------------------------------

## Niet toegestaan

Geen nieuwe dependencies, interfaces, abstracte klassen, traits, helper
classes, utility classes, factories, services, repositories, mappers,
enums, configuratiebestanden of wijzigingen buiten de sprintscope.

------------------------------------------------------------------------

## Validatie

`<VALIDATIE>`

------------------------------------------------------------------------

## Coding Standards

Gebruik:

-   `declare(strict_types=1);`
-   `final class` (indien van toepassing)
-   dezelfde namespace
-   dezelfde ABSPATH-guard
-   volledige PHPDoc

Respecteer de minimale PHP-versie van het project.

Geen dode code, ongebruikte imports of ongebruikte variabelen.

------------------------------------------------------------------------

## Tests

Voeg uitsluitend toe:

`<NIEUWE_TESTBESTANDEN>`

Test minimaal:

`<TESTLIJST>`

------------------------------------------------------------------------

## Acceptatiecriteria

`<ACCEPTATIECRITERIA>`

------------------------------------------------------------------------

## Definition of Done

De sprint is voltooid zodra:

-   alle acceptatiecriteria zijn behaald;
-   uitsluitend de toegestane bestanden zijn gewijzigd;
-   geen wijzigingen buiten de sprintscope zijn aangebracht;
-   alle gevraagde tests zijn toegevoegd;
-   de implementatie voldoet aan de architectuurregels.

Voer daarna geen extra verbeteringen of uitbreidingen meer uit.

------------------------------------------------------------------------

## Controle

Voer lint- en PHPUnit-controles uit indien mogelijk.

Rapporteer eerlijk:

-   uitgevoerde controles;
-   geslaagde controles;
-   niet-uitgevoerde controles;
-   reden indien niet uitgevoerd.

------------------------------------------------------------------------

## Oplevering

Lever uitsluitend de bestanden binnen de sprintscope op, inclusief een
ZIP-bestand.

Voeg een technische samenvatting toe met:

1.  Ontwerpkeuzes
2.  Testdekking
3.  Aannames
4.  Beperkingen
5.  Mogelijke verbeteringen voor volgende sprint
6.  Uitgevoerde technische controles
7.  Architecture Review

### Architecture Review

Beantwoord kort:

-   Exact één verantwoordelijkheid?
-   Publieke API stabiel?
-   Constructorcontract behouden?
-   Immutable (indien van toepassing)?
-   Onafhankelijk van WordPress (indien vereist)?
-   Architectuurregels nageleefd?
