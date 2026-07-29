# Changelog

Alle belangrijke wijzigingen aan Nevobo Competitie worden in dit bestand vastgelegd.

Het project gebruikt versienummers volgens Semantic Versioning.

## [0.3.1-alpha] - 2026-07-26

### Opgelost

- Het statusblok op de instellingenpagina toont nu direct de actuele opgeslagen verenigingsnaam.
- Het statusblok toont nu direct de actuele opgeslagen verenigingscode.
- Het dashboard toont nu `Klaar voor feedkoppeling` zodra een verenigingscode is opgeslagen.
- De opgeslagen instellingen worden voor statusweergaven opnieuw uit de WordPress-optieopslag opgehaald.
- Mailchimp for WordPress-meldingen worden gericht verborgen op de beheerpagina’s van Nevobo Competitie.
- WordPress core notices en meldingen van Nevobo Competitie blijven zichtbaar.

### Verbeterd

- Professionelere pluginheader.
- Duidelijke versiebadge.
- Visuele statusbadges.
- Dashicons in kaarten en sectiekoppen.
- Verbeterde typografie, spacing en kaartopmaak.
- Verbeterde responsive weergave.
- Gelijke visuele stijl voor Dashboard en Instellingen.

## [0.3.0-alpha] - 2026-07-26

### Toegevoegd

- Submenu's voor Dashboard en Instellingen.
- Instellingenmodule op basis van de WordPress Settings API.
- Instelling voor verenigingscode.
- Instelling voor verenigingsnaam.
- Instelling voor standaardregio.
- Instelling voor cacheduur.
- Instelling voor debugmodus.
- Validatie en sanitization van alle instellingen.
- Beveiliging met WordPress-capabilities en Settings API-nonces.
- Afzonderlijke controller voor de instellingenpagina.
- Afzonderlijke class voor beheerassets.
- Responsive instellingeninterface.
- Dashboardlink naar de instellingenpagina.

### Gewijzigd

- Pluginversie verhoogd naar 0.3.0-alpha.
- Centrale pluginclass uitgebreid met instellingenservices.
- Adminmenu uitgebreid met submenu's.
- Dashboardstatus gekoppeld aan de opgeslagen verenigingscode.
- Beheer-CSS uitgebreid voor de instellingenpagina.

### Beveiliging

- Instellingen kunnen alleen worden gewijzigd door gebruikers met `manage_options`.
- Invoer wordt gevalideerd en gesanitized voordat deze wordt opgeslagen.
- Uitvoer wordt contextafhankelijk ge-escaped.
- De Settings API verzorgt de beveiligde formulierverwerking.

## [0.2.0-alpha] - 2026-07-26

### Toegevoegd

- Beheerdashboard.
- Statuskaarten.
- Systeeminformatie.
- Conditioneel geladen beheer-CSS.
- GitHub-projectlink.
- Onafhankelijkheidsverklaring.

## [0.1.0-alpha] - 2026-07-26

### Toegevoegd

- Eerste werkende WordPress-pluginbasis.
- Hoofdpluginbestand.
- Centrale pluginclass.
- WordPress-beheermenu.
- Activatiehook.