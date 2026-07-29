# PROJECT_CHARTER.md

## 1. Versie-informatie

  Eigenschap           Waarde
  -------------------- ------------------------------------------------
  Document             PROJECT_CHARTER.md
  Project              Nevobo Competitie
  Versie               1.0
  Status               Definitief
  Auteur               Projectteam Nevobo Competitie
  Eigenaar             Project Maintainer
  Laatste wijziging    2026
  Wijzigingshistorie   Versie 1.0 -- Eerste officiële project charter

## 2. Projectdoel

Nevobo Competitie is een open-source WordPress-plugin waarmee
competitiegegevens van de Nederlandse Volleybalbond (Nevobo) automatisch
kunnen worden opgehaald, verwerkt en weergegeven binnen WordPress.

Het project heeft als doel volleybalverenigingen, vrijwilligers en
websitebeheerders een betrouwbare, onderhoudbare en toekomstbestendige
oplossing te bieden voor het tonen van competitie-informatie, zonder
afhankelijk te zijn van handmatige invoer of gesloten systemen.

Het primaire doel is een stabiele en onderhoudbare plugin die jarenlang
kan worden doorontwikkeld.

## 3. Doelgroep

Dit document is bedoeld voor:

-   projectmaintainers;
-   nieuwe ontwikkelaars;
-   AI-assistenten;
-   reviewers;
-   testers;
-   toekomstige contributors;
-   GitHub-beheerders.

## 4. Projectvisie

Het project wordt ontwikkeld volgens het principe dat software eenvoudig
moet blijven. Nieuwe functionaliteit mag nooit leiden tot onnodige
complexiteit.

Uitgangspunten:

-   eenvoud;
-   onderhoudbaarheid;
-   betrouwbaarheid;
-   uitbreidbaarheid;
-   voorspelbaarheid;
-   hoge codekwaliteit;
-   langdurige stabiliteit.

## 5. Kernprincipes

-   SOLID
-   Clean Architecture
-   Testability First
-   Immutable Value Objects waar passend
-   Deterministisch gedrag
-   Simplicity over Cleverness
-   Public API Stability

## 6. Architectuurfilosofie

De architectuur bestaat uit vier logisch gescheiden lagen:

-   Domain Layer
-   Parser Layer
-   Infrastructure Layer
-   WordPress Layer

Businesslogica blijft volledig gescheiden van WordPress.

## 7. Coding Filosofie

Binnen het project gelden onder andere:

-   kleine overzichtelijke klassen;
-   kleine methoden;
-   duidelijke naamgeving;
-   expliciete types;
-   volledige PHPDoc;
-   geen verborgen logica;
-   geen globale state;
-   geen side-effects;
-   geen premature optimalisatie.

## 8. Teststrategie

Uitgangspunten:

-   PHPUnit;
-   unit tests;
-   deterministische tests;
-   geen afhankelijkheid van WordPress;
-   geen afhankelijkheid van internet;
-   reproduceerbare resultaten.

## 9. Open Source Principes

Het project streeft naar:

-   leesbare code;
-   goede documentatie;
-   voorspelbare releases;
-   reproduceerbare builds;
-   transparante besluitvorming;
-   backwards compatibility van de Public API.

## 10. Releaseproces

``` text
Sprint
   ↓
Quality Gate
   ↓
Release
   ↓
Git Tag
   ↓
GitHub Release
```

## 11. Projectstructuur

Belangrijke onderdelen:

-   docs/
-   docs/templates/
-   includes/
-   tests/
-   assets/
-   languages/
-   releases/

## 12. Niet-doelen

Het project is geen:

-   verenigingsadministratie;
-   ledenadministratie;
-   financieel systeem;
-   wedstrijdadministratiesysteem.

## 13. Toekomstvisie

Toekomstige uitbreidingen kunnen bestaan uit:

-   extra Nevobo-functionaliteit;
-   aanvullende presentatievormen;
-   REST API-uitbreidingen;
-   cachingverbeteringen;
-   internationale ondersteuning.

## 14. Besluitvormingsprincipes

1.  Onderhoudbaarheid boven prestaties.
2.  Eenvoud boven complexiteit.
3.  Leesbaarheid boven optimalisatie.
4.  Testbaarheid boven ontwikkelsnelheid.
5.  Stabiliteit boven nieuwe functionaliteit.
6.  Backwards compatibility boven ingrijpende wijzigingen.

## 15. Wijzigingsbeleid

Wijzigingen aan dit charter zijn uitsluitend toegestaan wanneer de
fundamentele architectuur, visie of governance verandert.
Sprintwerkzaamheden leiden nooit rechtstreeks tot wijzigingen van dit
document.

## 16. Referenties

Dit charter vormt de basis voor:

-   ARCHITECTURE.md
-   CODING_STANDARDS.md
-   ROADMAP.md
-   RELEASE_PROCESS.md
-   RELEASE_CHECKLIST.md
-   Sprint Templates
-   Quality Gate Templates

## 17. Gerelateerde documenten

-   ARCHITECTURE.md
-   CODING_STANDARDS.md
-   ROADMAP.md
-   RELEASE_PROCESS.md
-   RELEASE_CHECKLIST.md

## 18. Eigenaarschap

De projectmaintainer is verantwoordelijk voor de inhoud, versiebeheer en
goedkeuring van wijzigingen.

## 19. Samenvatting

Nevobo Competitie wordt ontwikkeld als een professioneel
open-sourceproject waarin eenvoud, onderhoudbaarheid, testbaarheid en
stabiliteit centraal staan. Architectuur gaat vóór implementatie en
publieke API's blijven stabiel.
