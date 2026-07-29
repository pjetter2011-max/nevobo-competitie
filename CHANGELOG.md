# Changelog

Alle belangrijke wijzigingen aan **Nevobo Competitie** worden in dit bestand vastgelegd.

Dit project volgt de principes van **Keep a Changelog** en gebruikt **Semantic Versioning**.

---

## [Onuitgebracht]

### Toegevoegd

- Nog geen wijzigingen.

### Gewijzigd

- Nog geen wijzigingen.

### Opgelost

- Nog geen wijzigingen.

---

## [0.4.0-alpha] - 2026-07-29

### Toegevoegd

- Eerste werkende frontend-shortcode `[nevobo_programma]`.
- `ProgrammaShortcode` als controller voor de programmaweergave.
- `ProgrammaRenderer` voor de scheiding tussen logica en presentatie.
- Integratie van `TemplateLoader` voor frontendtemplates.
- Template `templates/programma-table.php`.
- Definitief domeinmodel `CompetitionMatch`.
- Uitbreiding van `CompetitionRepository` met filters op:
  - team;
  - competitie;
  - poule;
  - locatie;
  - eerstvolgende wedstrijden.

### Gewijzigd

- Pluginarchitectuur voorbereid op renderers en templates.
- RSS-parser aangepast aan de huidige Nevobo RSS-feed.
- Plugin-bootstrap uitgebreid voor de nieuwe programma-shortcode.
- Developer Test aangepast aan de vernieuwde repositorystructuur.

### Opgelost

- Wedstrijddatum wordt correct uit de RSS-feed gelezen.
- Compatibiliteit met de actuele Nevobo RSS-feed hersteld.
- Diverse parserproblemen opgelost.
- Fatale fout bij registratie van shortcodes opgelost.
- De shortcode `[nevobo_programma]` werkt stabiel.

### Intern

- `TemplateLoader` is de standaard voor frontend-rendering.
- Basis gelegd voor `StandingsRenderer`.
- Basis gelegd voor `ResultsRenderer`.

---

## [0.3.1-alpha] - 2026-07-26

### Opgelost

- Statusblok toont direct de actuele verenigingsnaam.
- Statusblok toont direct de actuele verenigingscode.
- Dashboard toont **Klaar voor feedkoppeling** zodra een verenigingscode is opgeslagen.
- Statusinformatie wordt opnieuw uit de WordPress-optieopslag gelezen.
- Mailchimp for WordPress-meldingen worden verborgen op beheerpagina's van Nevobo Competitie.
- WordPress core-notices en pluginmeldingen blijven zichtbaar.

### Verbeterd

- Professionelere pluginheader.
- Duidelijke versiebadge.
- Visuele statusbadges.
- Verbeterde typografie en kaartopmaak.
- Verbeterde responsive weergave.
- Consistente stijl voor Dashboard en Instellingen.

---

## [0.3.0-alpha] - 2026-07-26

### Toegevoegd

- Dashboard en Instellingen als submenu's.
- Instellingenmodule op basis van de WordPress Settings API.
- Instellingen voor:
  - verenigingscode;
  - verenigingsnaam;
  - standaardregio;
  - cacheduur;
  - debugmodus.
- Validatie en sanitization van alle instellingen.
- Beveiliging met WordPress-capabilities en Settings API-nonces.
- Afzonderlijke controller voor de instellingenpagina.
- Afzonderlijke class voor beheerassets.
- Responsive instellingeninterface.
- Dashboardlink naar de instellingenpagina.

### Gewijzigd

- Pluginversie verhoogd naar `0.3.0-alpha`.
- Centrale pluginclass uitgebreid met instellingenservices.
- Adminmenu uitgebreid met submenu's.
- Dashboardstatus gekoppeld aan de opgeslagen verenigingscode.
- Beheer-CSS uitgebreid.

### Beveiliging

- Alleen gebruikers met `manage_options` kunnen instellingen wijzigen.
- Invoer wordt gevalideerd en gesanitized.
- Uitvoer wordt contextafhankelijk ge-escaped.
- De Settings API verzorgt de beveiligde formulierverwerking.

---

## [0.2.0-alpha] - 2026-07-26

### Toegevoegd

- Beheerdashboard.
- Statuskaarten.
- Systeeminformatie.
- Conditioneel geladen beheer-CSS.
- GitHub-projectlink.
- Onafhankelijkheidsverklaring.

---

## [0.1.0-alpha] - 2026-07-26

### Toegevoegd

- Eerste werkende WordPress-pluginbasis.
- Hoofdpluginbestand.
- Centrale pluginclass.
- WordPress-beheermenu.
- Activatiehook.
