---
layout: page
title: Version history
---

# Version history

## Version 7.2.2

### INSTALL

- We advise to use PHP version 8.0 - 8.4 (we tested in PHP version 8.4.27).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://github.com/HuubMons/HuMo-genealogy
- Install or update HuMo-genealogy:
* If your website is important, please test an update in a seperate environment (using a seperate database).
* First backup your database.
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Click the link "Main menu". A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- Ancestor reports: lone mother shown in mother position, thanks to Joe (#184).
- Ancestor chart: choose number of generations (3 to 8), thanks to Joe (#183).

### IMPROVED

- Fanchart image: no serialize/unserialize for PNG data.
- DbFunctions, Editor, EditorEvent, UserSettings and TreeMerge: prepared statements.
- Theme switcher: theme names are escaped.
- CmsPages, Index, ListNames, Photoalbum, StatsPersons and UserSettings models: prepared statements.
- GEDCOM export: spinner instead of progress bar, prepared statements in GedcomExport.
- Fanchart: white borders between cells.
- Ancestor sheet: rounded person boxes with spacing.
- User groups: "Role" label for Standard, Editor or Administrator option.

### BUGS

- Fresh installation fixed: installation page is reachable, no database update screen and no warnings.
- GEDCOM download: only for logged-in administrator or editor.
- Visitor IP: Cloudflare header is only trusted when the request really comes from Cloudflare.
- GEDCOM export: prepared statements.
- Source connections: prepared statement in SourceModel.
- Source page: names with quotes are shown correctly, no HTML codes in text.

## Version 7.2.1 (25-12-2026)

### INSTALL

- We advise to use PHP version 8.0 - 8.4 (we tested in PHP version 8.4.27).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://github.com/HuubMons/HuMo-genealogy
- Install or update HuMo-genealogy:
* If your website is important, please test an update in a seperate environment (using a seperate database).
* First backup your database.
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Click the link "Main menu". A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- User groups: Standard, Editor or Administrator option. Editor users log in with username and password, htaccess login is removed.

### IMPROVED

- Outline report: nicer layout with generation blocks.
- Graphical descendant chart: larger boxes so text fits, spouse name in bold.

### BUGS

- Do not trust visitor IP headers that can be faked (HTTP_CLIENT_IP, HTTP_X_FORWARDED_FOR); use Cloudflare header or remote address.
- Admin always sees the full website, also when the website is limited because of too many visitors (#164).
- GEDCOM download: only .ged files from the gedcom folder can be downloaded, no other files.
- Security fixes, thanks to @Snyatxerr for reporting.

## Version 7.2 (24-12-2026)

### INSTALL

- We advise to use PHP version 8.0 - 8.4 (we tested in PHP version 8.4.27).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://github.com/HuubMons/HuMo-genealogy
- Install or update HuMo-genealogy:
* If your website is important, please test an update in a seperate environment (using a seperate database).
* First backup your database.
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Click the link "Main menu". A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW
- In "Rename places" page: edit latitude, longitude, geocode and delete unused places (by Joe). (#173, #177)
- GEDCOM import: "SNOTE" is now supported. (#171)
- Support SVG favicon upload and display (#178).

### IMPROVED
- Changed Godfather into Godparent (by Joe). (#167)
- Improved links to PDF pages.
- Admin: moved page "World map" from Control to Editor menu.
- New option "Do not resize" added to image upload settings. (#48)
- Clean up Places editor translation strings, using placeholders instead of sentence fragments.

### BUGS
- Editor children: HTML code was shown. (#166)
- Family settings didn't work properly.
- Fix HTML codes shown after GEDCOM upload (#175).
- Fix undefined bk_names key in PDF person data (#165).
- It wasn't possible to show single persons (without family).
- Fix missing comma between residences with sources in PDF export (#129).
- Fix PHP warnings in descendant chart with incomplete data, filling the error log (#135).
- Fix subfolder selection when uploading media on servers where glob() is blocked (#135).
- Show source details (bronvermelding) also with "Show source", not only as footnote (#134).
- Fix dagger and ampersand shown as HTML codes in descendant chart boxes.
- Fix repeated source details in PDF export when a source is used more than once (#130).
- Fix foster parents shown as ancestors after Brother's Keeper GEDCOM import (#162).
- Fix empty maximum visitors setting limiting the website permanently (#140).

## Version 7.1.1 (26-11-2026)

### INSTALL

- We advise to use PHP version 8.0 - 8.4 (we tested in PHP version 8.4.27).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://github.com/HuubMons/HuMo-genealogy
- Install or update HuMo-genealogy:
* If your website is important, please test an update in a seperate environment (using a seperate database).
* First backup your database.
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Click the link "Main menu". A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### IMPROVED

- Added an extra index in table sources for better database performance.
- Allowed some HTML codes in text fields for better formatting.

### BUGS

- RTL characters were shown in person and relation editor page.
- RTL characters were shown in person statistics page.
- Solved bug in using "Open archive" option.
- 2FA status wasn't shown properly in user settings page.

## Version 7.1 (en 7.1a i.v.m. foutje in update) (08-11-2026)

### INSTALL

- We advise to use PHP version 8.0 - 8.4 (we tested in PHP version 8.4.27).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://github.com/HuubMons/HuMo-genealogy
- Install or update HuMo-genealogy:
* If your website is important, please test an update in a seperate environment (using a seperate database).
* First backup your database.
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Click the link "Main menu". A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- Added option to limit website for visitors. When the limit is reached, a message is shown to visitors. Admin users can still login.
- No more access to gendex and sitemap for bots and search engines.

### IMPROVED

- Improved database queries. Values like INT(10) are replaced with INT.

### BUGS

- Solved "Undefined array key" errors in descendant reports.
- Solved security item.
- Solved error message when tree was removed (by Andrys).
- Solved problem in descendant report (by Joe).

## Version 7.0.6 (16-07-2026)

INSTALLEREN:
- We adviseren PHP versie 8.0 - 8.2 te gebruiken (we testen in PHP versie 8.2.19).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://github.com/HuubMons/HuMo-genealogy
- HuMo-genealogy installeren of updaten:
* Als je website belangrijk is, test dan eerst de update in een aparte omgeving (gebruik een andere database).
* Maak eerst een back-up van de database.
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Klik op de link "Hoofdmenu". Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- GEDCOM Export, voorbereid GIVN, SPFX en SURN:
  1 NAME Jan/de Kruijff/
  2 GIVN Jan
  2 SPFX de
  2 SURN Kruijff
VERBETERD:
- Er kan nu gezocht worden op roepnaam (en andere namen) van een echtgenoot bij uitgebreid zoeken.

### BUGS

- Er konden geen fotoboek categorieën toegevoegd worden.
- GEDCOM import: verwerken van foto's van Geneanet werkte niet meer.
- Verbeterde GEDCOM import van bronnen.
- Thumbnails werkten niet goed meer in muteer schermen.
- Enkele foutmeldingen in voorouder en nakomelingen rapporten opgelost.

### INSTALL

- We advise to use PHP version 8.0 - 8.2 (we tested in PHP version 8.2.19).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://github.com/HuubMons/HuMo-genealogy
- Install or update HuMo-genealogy:
* If your website is important, please test an update in a seperate environment (using a seperate database).
* First backup your database.
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Click the link "Main menu". A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- GEDCOM Export, prepared GIVN, SPFX and SURN:
  1 NAME Jan/de Kruijff/
  2 GIVN Jan
  2 SPFX de
  2 SURN Kruijff

### IMPROVED

- Also search for callname (and other names) of spouse in extended search

### BUGS

- It wasn't possible to add Photo Album Categories.
- GEDCOM import: processing of photos from Geneanet didn't work anymore.
- Improved GEDCOM import of sources.
- Thumbnails didn't work properly in editor screens.
- Solved some bugs in descendant and ancestor reports.

## Version 7.0.5 (09-02-2026)

INSTALLEREN:
- We adviseren PHP versie 8.0 - 8.2 te gebruiken (we testen in PHP versie 8.2.19).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://github.com/HuubMons/HuMo-genealogy
- HuMo-genealogy installeren of updaten:
* Als je website belangrijk is, test dan eerst de update in een aparte omgeving (gebruik een andere database).
* Maak eerst een back-up van de database.
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Klik op de link "Hoofdmenu". Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
VERBETERD:
- Muteren van bronnen bij personen, relaties en gebeurtenissen verbeterd.
- Verbeterde debug opties (door Max).
- Verbeterde layout van grafische kwartierstaat.
- Validatie toegevoegd voor gebruikersnaam en wachtwoord bij het toevoegen van een nieuwe gebruiker.
- Controle stamboom consistentie verbeterd.

### BUGS

- Relatie teller in personenlijst was verkeerd.
- Status van de radio knoppen (bij instellingen) was niet zichtbaar in gezinsbladzijde met meerdere relaties.

### INSTALL

- We advise to use PHP version 8.0 - 8.2 (we tested in PHP version 8.2.19).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://github.com/HuubMons/HuMo-genealogy
- Install or update HuMo-genealogy:
* If your website is important, please test an update in a seperate environment (using a seperate database).
* First backup your database.
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Click the link "Main menu". A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

### IMPROVED

- Improved editing of sources for persons, relations and events.
- Improved debug options (by Max).
- Improved layout of graphical ancestorsheet.
- Added validation for username and password when adding a new user.
- Improved family tree consistency check.

### BUGS

- Relation counter in person list was wrong.
- Status of radio buttons (in settings) was not visible in family page with multiple relations.

## Version 7.0.4 (28-12-2025)

INSTALLEREN:
- We adviseren PHP versie 8.0 - 8.2 te gebruiken (we testen in PHP versie 8.2.19).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://github.com/HuubMons/HuMo-genealogy
- HuMo-genealogy installeren of updaten:
* Als je website belangrijk is, test dan eerst de update in een aparte omgeving (gebruik een andere database).
* Maak eerst een back-up van de database.
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Klik op de link "Hoofdmenu". Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- Nieuwe versie GLightbox toegevoegd (voor foto lightbox effect).
- AVIF foto formaat toegevoegd.
VERBETERD:
- Na een update wordt een link getoond naar de admin homepage. Een eventuele database update start dan meteen.
- GEDCOM export: lege 2 TYPE regels verwijderd.
- GEDCOM export: koppeling bron - bewaarplaats ontbrak.
- GEDCOM export: datum, tijd, taal toegevoegd in de header van het bestand.
- GEDCOM export: 1 SUBM @S1@ regel ontbrak in de header van GEDCOM 7 export.
- Layout verbeterd van gebruikers logboek.

### BUGS

- Probleem opgelost in voorouder rapporten.
- GEDCOM import: de timeout werkte niet goed meer.
- Muteren: toevoegen van ouders werkte niet goed.
- Aldfaer GEDCOM import: adoptie werd niet goed meer verwerkt.
- Fotoboek: foutmelding bij foto's gekoppeld aan objecten.
- Fout opgelost in uitgebreide verwantschapsberekening.

### INSTALL

- We advise to use PHP version 8.0 - 8.2 (we tested in PHP version 8.2.19).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://github.com/HuubMons/HuMo-genealogy
- Install or update HuMo-genealogy:
* If your website is important, please test an update in a seperate environment (using a seperate database).
* First backup your database.
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) click the link "Main menu". A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- Added new version of GLightbox (for photo lightbox effect).
- Added AVIF photo format.

### IMPROVED

- After an update a link is shown to the admin homepage. A database update will start immediately.
- GEDCOM export: removed empty 2 TYPE lines.
- GEDCOM export: link source-repository was missing.
- GEDCOM export: added date, time, language in the header of the file.
- GEDCOM export: 1 SUBM @S1@ line was missing in the header of GEDCOM 7 export.
- Improved layout of userlog.

### BUGS

- Solved problem in ancestor reports.
- GEDCOM import: solved timeout problem.
- Editor: solved problem in adding parents.
- Aldfaer GEDCOM import: adoption wasn't processed anymore.
- Photoalbum: solved error message when photo's are connected to an object.
- Solved bug in extended relationship calculator

## Version 7.0.3 (28-11-2025)

*************************************************************************************************
*** Deze versie bevat deel 2 van de grote database update. BACKUP DE DATABASE VOOR DE UPDATE! ***
*************************************************************************************************
INSTALLEREN:
- We adviseren PHP versie 8.0 - 8.2 te gebruiken (we testen in PHP versie 8.2.19).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://github.com/HuubMons/HuMo-genealogy
- HuMo-genealogy installeren of updaten:
* Als je website belangrijk is, test dan eerst de update in een aparte omgeving (gebruik een andere database).
* Maak eerst een back-up van de database.
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- Bij samenvoegen van personen wordt een berekende overeenkomst score getoond.
- Nieuw optioneel "Chat Genealogie" scherm toegevoegd. Met tekst commando's kunnen overzichten worden opgevraagd.
- Tijdens een database update wordt nu een spinner icoon weergegeven.
VERBETERD:
- Het tonen van bronvermeldingen is verbeterd voor HTML, PDF en RTF uitvoer.
- Muteren: relaties kunnen gesorteerd worden met drag & drop.
- Automatisch sorteren van kinderen op leeftijd verbeterd.
- Opslaan van plaatsen voor geolocatie verbeterd.
- GEDCOM import: inlezen van objecten ging erg langzaam.
- Muteren (samenvoegen van personen): delen van script herschreven i.v.m. database normalisatie.
- Weergeven van personen en relaties bij een gedeeld adres verbeterd.

### BUGS

- De back-up procedure is verbeterd voor de nieuwe toegevoegde constraints in de database.
- Muteren: fout bij muteren getuigen opgelost.
- Bij toevoegen relatie werd datum religie en datum beroep niet goed verwerkt.
- Muteren van getuige "andere rol" werkte niet.

*****************************************************************************************************
*** This version contains part 2 of the huge database update. BACKUP YOUR DATABASE BEFORE UPDATE! ***
*****************************************************************************************************

### INSTALL

- We advise to use PHP version 8.0 - 8.2 (we tested in PHP version 8.2.19).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://github.com/HuubMons/HuMo-genealogy
- Install or update HuMo-genealogy:
* If your website is important, please test an update in a seperate environment (using a seperate database).
* First backup your database.
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- When merging persons a calculated match score is shown.
- Added an optional "Chat Genealogy" page. Use text commands to get genealogical data.
- During a database update a spinner icon is shown.

### IMPROVED

- Showing of source citations is improved for HTML, PDF and RTF output.
- Editor: relations can be ordered using drag & drop.
- Improved automatic sorting of children by age.
- Improved editing of places in geolocation table.
- GEDCOM import: reading of objects was slow.
- Editor (merging of persons): rebuild parts of script because of database normalisation.
- Improved showing of persons or relations by shared address.

### BUGS

- The back-up procedure is improved for the newly added constraints in the database.
- Editor: solved bug in witness editor.
- Editor: date religious and date profession wasn't properly processed when adding a new relation.
- Witness editor: other role for witnesses didn't work.

Versie 7.0.1 = update script iets gewijzigd. Zodat "Herladen voor volgende update" niet 2x geklikt kan worden.

## Version 7.0 (08-10-2025)

***************************************************************************************
*** Deze versie bevat een grote database update. BACKUP DE DATABASE VOOR DE UPDATE! ***
***************************************************************************************
INSTALLEREN:
- We adviseren PHP versie 8.0 - 8.2 te gebruiken (we testen in PHP versie 8.2.19).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://github.com/HuubMons/HuMo-genealogy
- HuMo-genealogy installeren of updaten:
* Als je website belangrijk is, test dan eerst de update in een aparte omgeving (gebruik een andere database).
* Maak eerst een back-up van de database.
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- Database normalisatie! Persoon items zoals geboorte, overlijden en relatie items zoals samenwonen, huwelijk etc. staan nu in events tabel.
- Database: plaatsen worden in een centrale tabel opgeslagen (gedeeld voor alle stambomen).
- Database: opslaan van genealogische datums verbeterd (handiger bij sorteren van overzichten).
- Muteren: plaats selectie popup vervangen door autocomplete regel.
- Uitgebreid zoeken: plaats selectie werkt met autocomplete regel.
- Handmatig personen samenvoegen: zoeken op naam verbeterd.
VERBETERD:
- Thumbnail grootte aangepast van 400 px naar 200 px.
- Weergave gewijzigd van thumbnails op smartphone (2 kolommen met foto's).
- Verbeterde gebruikersgroep instellingen voor gast gebruiker.
- GEDCOM import, de optie "Voeg nieuwe locaties toe aan de geo-locatie database" is verwijderd, die is niet meer nodig.
- Landen statistieken: helaas werkt geoplugin niet meer zonder licentie. Deze optie is uitgezet.
- Personen samenvoegen verbeterd: o.a. bronnen, adressen en gebeurtenissen worden beter verwerkt.

### BUGS

- Bladzijde gebruiker registreren werkte niet meer.
- Geboorte of doopdatum ontbrak in zoekresultaten bij verwantschapsberekening.
- In het DNA overzicht werd soms t.o.r. een bronnenlijst getoond (opgelost door Yossi).
- Bij verwijderen van een stamboom werden de repositories niet verwijderd.
- Zoeken op getuigen werkte niet.
- Toevoegen Google Maps API sleutel werkte niet.

*****************************************************************************************
*** This version contains a huge database update. BACKUP YOUR DATABASE BEFORE UPDATE! ***
*****************************************************************************************

### INSTALL

- We advise to use PHP version 8.0 - 8.2 (we tested in PHP version 8.2.19).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://github.com/HuubMons/HuMo-genealogy
- Install or update HuMo-genealogy:
* If your website is important, please test an update in a seperate environment (using a seperate database).
* First backup your database.
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- Database normalisation! Persons items like born, death and relation items like living together, marriage etc. are moved to events table.
- Database: places are stored in general table (shared for all family trees).
- Database: improved saving of genealogical dates (will improve ordering of lists).
- Editor: replaced place selection popup with auto-complete line.
- Extended search: autocomplete is used for place search.

### IMPROVED

- Changed thumbnail size from 400 px to 200 px.
- Changed showing of thumbnails at a smartphone (now using 2 columns).
- Improved usergroup settings for guest user.
- GEDCOM import, the option "Add new locations to geo-location database" is removed, it's not needed anymore.
- Country statistics: unfortunately geoplugin doesn't work anymore without license. This option is disabled.
- Manual merge page: improved search for name.
- Merge persons: improved selection of sources, addresses and events.

### BUGS

- User registration page didn't work anymore.
- Birth or baptism date was missing in search results of relationshipcalculator.
- DNA chart: in some cases a sourcelist was shown (solved by Yossi).
- Repositories were not removed when family tree was removed.
- Search for witnesses didn't work.
- Solved problem in adding Google Maps API key.

## Version 6.9.3 (26-08-2025)

>>> Deze versie bevat al scripts voor een zeer grote database update. Die wordt uitgevoerd in een volgende versie.
INSTALLEREN:
- We adviseren PHP versie 8.0 - 8.2 te gebruiken (we testen in PHP versie 8.2.19).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://github.com/HuubMons/HuMo-genealogy
- HuMo-genealogy installeren of updaten:
* Als je website belangrijk is, test dan eerst de update in een aparte omgeving (gebruik een andere database).
* Maak eerst een back-up van de database.
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- Fotoalbum vernieuwd. De grootte van de foto's wordt nu automatisch aangepast aan de schermgrootte.
- Weergave foto's in gezin aangepast. Er worden grotere foto's getoond.
VERBETERD:
- Layout vernieuwd van kwartierstaat.
- Diverse pop-up scripts vernieuwd.
- Diverse pop-ups werken met mouseover effect.
- Diverse layout aanpassingen gedaan in formulieren.
- Verbeterd Antique thema.
- Verbeterde selectie van voorouders en afstammelingen in Google maps.

### BUGS

- Muteren: de 1e knop om een persoon toe te voegen werkte niet meer.

>>> This version allready contains scripts for a huge database update. Will be executed in a next version.

### INSTALL

- We advise to use PHP version 8.0 - 8.2 (we tested in PHP version 8.2.19).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://github.com/HuubMons/HuMo-genealogy
- Install or update HuMo-genealogy:
* If your website is important, please test an update in a seperate environment (using a seperate database).
* First backup your database.
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- Renewed photoalbum, size of photos is automatically adjusted to screen size.
- Larger photos are shown in family pages.

### IMPROVED

- Renewed ancestorsheet layout.
- Improved several popup scripts.
- Enabled mouseover effect for popup scripts.
- Improved Antique theme.
- Changed several layout items in forms.
- Improved selection of descendants and ascendants in Google maps.

### BUGS

- Editor: first person add button didn't work.

## Version 6.9.2 (08-08-2025)

INSTALLEREN:
- We adviseren PHP versie 8.0 - 8.2 te gebruiken (we testen in PHP versie 8.2.19).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://github.com/HuubMons/HuMo-genealogy
- HuMo-genealogy installeren of updaten:
* Als je website belangrijk is, test dan eerst de update in een aparte omgeving (gebruik een andere database).
* Maak eerst een back-up van de database.
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
VERBETERD:
- Indexeren van geolocaties verbeterd (door Ron).
- Einde regel in alle scripts gewijzigd naar LF.
- Enkele tabel stijlen omgezet naar Bootstrap opmaak.
- Verbeterde labels in voorouder overzichten.
- Update jqueryui.
- Refactor: admin pop-up vervangen door Bootstrap pop-up.
- Refactor: bot detection script.

### BUGS

- Sorteren van items werkte niet meer.
- Muteren: getuigen bij huwelijk selecteren werkt weer.

### INSTALL

- We advise to use PHP version 8.0 - 8.2 (we tested in PHP version 8.2.19).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://github.com/HuubMons/HuMo-genealogy
- Install or update HuMo-genealogy:
* If your website is important, please test an update in a seperate environment (using a seperate database).
* First backup your database.
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### IMPROVED

- Improved indexing of geolocations (by Ron).
- Changed line endings in all scripts to LF.
- Changed some tables into bootstrap style.
- Improved ancestor labels.
- Updated jqueryui.
- Refactor: replaced admin popup with Bootstrap popup.
- Refactor: bot detection script.

### BUGS

- Ordering items didn't work anymore.
- Editor: selecting witnesses by marriage didn't work.

## Version 6.9.1 (13-07-2025)

INSTALLEREN:
- We adviseren PHP versie 8.0 - 8.2 te gebruiken (we testen in PHP versie 8.2.15).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
* Als je website belangrijk is, test dan eerst de update in een aparte omgeving (gebruik een andere database).
* Maak eerst een back-up van de database.
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- Refactor: namespace toegevoegd aan classes.
VERBETERD:
- Teksten in tijdlijn bestanden bijgewerkt.
- Verbeterd htaccess bestand voor Apache 2.4 (door Ron).
- Muteren: verbeterde selectie van adoptieouders.
- Refactor: custom autoload vervangen door composer autoload.
- Link in personen pop-up naar verwantschapsberekening verbeterd.
- Bootstrap update.

### BUGS

- Muteren van teksten werkte niet goed meer.
  https://humo-gen.com/genforum2/viewtopic.php?t=3265
- Verwijderen van bronnen werkte niet goed meer.
  https://humo-gen.com/genforum2/viewtopic.php?t=3264

### INSTALL

- We advise to use PHP version 8.0 - 8.2 (we tested in PHP version 8.2.15).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
* If your website is important, please test an update in a seperate environment (using a seperate database).
* First backup your database.
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- Refactor: added namespaces to classes.

### IMPROVED

- Added texts in timeline text files.
- Improved htaccess file for Apache 2.4 (by Ron).
- Editor: improved selection of adoption parents.
- Refactor: replaced custom autoload with composer autoload.
- Improved link in person pop-up to relationship calculator.
- Bootstrap update.

### BUGS

- Problem solved in editing texts.
  https://humo-gen.com/genforum2/viewtopic.php?t=3265
- Problem solved in deleting sources.
  https://humo-gen.com/genforum2/viewtopic.php?t=3264

## Version 6.9 (04-07-2025)

INSTALLEREN:
- We adviseren PHP versie 8.0 - 8.2 te gebruiken (we testen in PHP versie 8.2.15).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
* Als je website belangrijk is, test dan eerst de update in een aparte omgeving (gebruik een andere database).
* Maak eerst een back-up van de database.
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- Bij uitgebreid zoeken krijgen de ingevulde velden een andere achtergrondkleur.
  https://humo-gen.com/genforum2/viewtopic.php?t=3247
VERBETERD:
- Verbeterde GEDCOM import en export voor bronnen en bewaarplaatsen.
- GEDCOM export: titels, predikaat en bron bij sekse selectie ontbraken bij persoon.
- GEDCOM export: datum en plaats bij bron verbeterd in GEDCOM 7 export.
- Fanchart: verbeterde weergave van naam van hoofdpersoon.
- Refactor: personen class omgebouwd naar kleinere classes: privacy, naam, data, etc.
- Refactor: diverse functies in /include map omgezet naar clas.

### BUGS

- Nieuwe installatie kon foutmelding geven.
  https://humo-gen.com/genforum/viewtopic.php?t=3242
- Inlezen bronnen ging niet altijd goed.
  https://humo-gen.com/genforum/viewtopic.php?t=3229
- PDF export zonder ghostscript werkte niet (opgelost door Ron).

### INSTALL

- We advise to use PHP version 8.0 - 8.2 (we tested in PHP version 8.2.15).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
* If your website is important, please test an update in a seperate environment (using a seperate database).
* First backup your database.
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- Extended search: used fields will be changing color.
  https://humo-gen.com/genforum2/viewtopic.php?t=3247

### IMPROVED

- Improved sources and repositories GEDCOM import and export.
- GEDCOM export: person titles, nobility and source by sex selection were missing.
- GEDCOM export: improved source date and place in GEDCOM 7 export. 
- Fanchart: improved showing of name of main person.
- Refactor: rebuild person class into smaller classes: privacy, name, data, etc.
- Refactor: changed several functions in /include folder into classes.

### BUGS

- In some cases a fault message for new installation.
  https://humo-gen.com/genforum/viewtopic.php?t=3242
- Improved GEDCOM read of sources.
  https://humo-gen.com/genforum/viewtopic.php?t=3229
- Improved PDF export without ghostscript (improoved by Ron).

## Version 6.8.3 (03-04-2025)

INSTALLEREN:
- We adviseren PHP versie 8.0 - 8.2 te gebruiken (we testen in PHP versie 8.2.15).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
* Als uw website belangrijk is, test dan eerst de update in een aparte omgeving (gebruik een andere database).
* Maak eerst een back-up van de database.
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- 403 bladzijde toegevoegd o.a. voor security.
VERBETERD:
- Muteren: sorteren van gebeurtenissen, beroepen, afbeeldingen etc. verbeterd.
- Gedeelde adressen: bladzijde nummers worden getoond.
- Muteren gedeelde adressen: zoekopties toegevoegd.
  https://humo-gen.com/genforum/viewtopic.php?t=3212
- CMS Editor: drag & drop optie toegevoegd.
- Formulier uitgebreid zoeken verbeterd.
  https://humo-gen.com/genforum/viewtopic.php?t=3187
- Afbeeldingen carousel vervangen door Bootstrap carousel.
- Verbeterde sitemap header (door Ron)
  https://humo-gen.com/genforum/viewtopic.php?t=3207

### BUGS

- Verwantschapsberekening: schoonzoon/ schoondochter werd verkeerd weergegeven.
  https://humo-gen.com/genforum/viewtopic.php?t=3186
- Muteren kleuren markering bij afstammelingen en voorouders werkte niet goed (opgelost door Ron)
  https://humo-gen.com/genforum/viewtopic.php?t=3197
- Fout in bronnen bladzijdes opgelost.
  https://humo-gen.com/genforum/viewtopic.php?t=3202
- Muteren en verwijderen van een afbeelding bij een bron verbeterd.

### INSTALL

- We advise to use PHP version 8.0 - 8.2 (we tested in PHP version 8.2.15).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
* If your website is important, please test an update in a seperate environment (using a seperate database).
* First backup your database.
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- To improve security, added a 403 page.

### IMPROVED

- Editor: improved ordering of several items like events, professions and pictures.
- Shared addresses: added pagination.
- Editing of shared addresses: added search options.
  https://humo-gen.com/genforum/viewtopic.php?t=3212
- CMS Editor: added drag & drop option.
- Improved form extended search.
  https://humo-gen.com/genforum/viewtopic.php?t=3187
- Replaced picture carousel with Bootstrap carousel.
- Improved sitemap header (by Ron).
  https://humo-gen.com/genforum/viewtopic.php?t=3207

### BUGS

- Relationshipcalculator: son-in-law/ daughter-in-law was switched.
  https://humo-gen.com/genforum/viewtopic.php?t=3186
- Editing of color marks didn't work properly for ancestors and descendants (solved by Ron).
  https://humo-gen.com/genforum/viewtopic.php?t=3197
- Solved bug in source pages.
  https://humo-gen.com/genforum/viewtopic.php?t=3202
- Editor: improved editing and removing of a picture by a source.

## Version 6.8.2 (30-01-2025)

INSTALLEREN:
- We adviseren PHP versie 8.0 - 8.2 te gebruiken (we testen in PHP versie 8.2.15).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
* Als uw website belangrijk is, test dan eerst de update in een aparte omgeving (gebruik een andere database).
* Maak eerst een back-up van de database.
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- Canonieke url's toegevoegd op gezinsbladzijden.
  https://humo-gen.com/genforum/viewtopic.php?t=3146
VERBETERD:
- Sitemap wordt gesplitst in meerdere bladzijden bij > 50.000 regels.
  https://humo-gen.com/genforum/viewtopic.php?t=3138
- Verbeterde weergave van roepnaam in titel van bladzijde.
  https://humo-gen.com/genforum/viewtopic.php?t=3180
- PDF export verbeterd (by Alexandru).
  https://humo-gen.com/genforum/viewtopic.php?t=3178
BUG:
- Tonen van afbeeldingen verbeterd.
  https://humo-gen.com/genforum/viewtopic.php?t=3118
- GEDCOM import Rootsmagix: verbeterde import van militaire dienst.
  https://humo-gen.com/genforum/viewtopic.php?t=3073
- GEDCOM import: inlezen van achternaam voorzetsels werkte niet altijd goed.
  https://humo-gen.com/genforum/viewtopic.php?t=3175
- Bug in CMS editor opgelost.
  https://humo-gen.com/genforum/viewtopic.php?t=3182
- Bug in upload van afbeeldingen opgelost.
  https://humo-gen.com/genforum/viewtopic.php?t=3177
- Probleem in wachtwoord reset script opgelost.
  https://humo-gen.com/genforum/viewtopic.php?t=3185

### INSTALL

- We advise to use PHP version 8.0 - 8.2 (we tested in PHP version 8.2.15).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
* If your website is important, please test an update in a seperate environment (using a seperate database).
* First backup your database.
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- Added canonical url's in family pages.
  https://humo-gen.com/genforum/viewtopic.php?t=3146

### IMPROVED

- Site map will be splitted into multiple files if > 50.000 records.
  https://humo-gen.com/genforum/viewtopic.php?t=3138
- Improved callname in title of page.
  https://humo-gen.com/genforum/viewtopic.php?t=3180
- Improved PDF export (by Alexandru).
  https://humo-gen.com/genforum/viewtopic.php?t=3178

### BUGS

- Improved showing of pictures.
  https://humo-gen.com/genforum/viewtopic.php?t=3118
- GEDCOM import Rootsmagix: improved import of militaity service.
  https://humo-gen.com/genforum/viewtopic.php?t=3073
- GEDCOM import: improved processing of surname prefixes.
  https://humo-gen.com/genforum/viewtopic.php?t=3175
- Solved bug in CMS editor.
  https://humo-gen.com/genforum/viewtopic.php?t=3182
- Solved bug in upload script of pictures.
  https://humo-gen.com/genforum/viewtopic.php?t=3177
- Solved bug in password reset script.
  https://humo-gen.com/genforum/viewtopic.php?t=3185

## Version 6.8.1 (19-01-2025)

INSTALLEREN:
- We adviseren PHP versie 8.0 - 8.2 te gebruiken (we testen in PHP versie 8.2.15).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
* Als uw website belangrijk is, test dan eerst de update in een aparte omgeving (gebruik een andere database).
* Maak eerst een back-up van de database.
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- Bij gebruikersgroepen privacyprofielen toegevoegd.
VERBETERD:
- Downloaden van update bij Github verbeterd (werkt bij de volgende update).
- Homepage items kunnen makkelijk gesorteerd worden.
- Back-up bladzijde: tabbladen toegevoegd.
- Zweedse relatieverwantschapsberekening verbeterd (door Mauritz).
  https://humo-gen.com/genforum/viewtopic.php?t=3111
- Muteren geboorte en overlijdensaangifte verbeterd.
  https://humo-gen.com/genforum/viewtopic.php?t=3078
- Verbeterde admin grafische statistieken.
  https://humo-gen.com/genforum/viewtopic.php?t=3113
- Verwerken van titels bij een naam aangepast.
  https://humo-gen.com/genforum/viewtopic.php?t=3100
- Achternamen bladzijde: sorteren verbeterd.
- Verbeterde GEDCOM import voor Ahnenblatt.
  https://humo-gen.com/genforum/viewtopic.php?t=3093
- Het thema "dark" is verbeterd (door Teremundani).
  https://humo-gen.com/genforum/viewtopic.php?t=3140
- Scripts voor verwantsschapsberekening herzien.

### BUGS

- Stamboom selecteren op de homepage werkte niet meer.
- PDF overzichten voorouders werkten niet meer.
  https://humo-gen.com/genforum/viewtopic.php?t=3112
- Verbeterde statistieken bladzijden.
  https://humo-gen.com/genforum/viewtopic.php?t=3116
- Probleem in mailformulieren opgelost.
- Foutje in wereldkaart opgelost.
  https://humo-gen.com/genforum/viewtopic.php?t=3135
- Bug in sitemap opgelost.
  https://humo-gen.com/genforum/viewtopic.php?t=3139
- Bug in gendex export.
  https://www.humo-gen.com/genforum/viewtopic.php?t=3153

### INSTALL

- We advise to use PHP version 8.0 - 8.2 (we tested in PHP version 8.2.15).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
* If your website is important, please test an update in a seperate environment (using a seperate database).
* First backup your database.
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- Added privacy profiles to usergroups page.

### IMPROVED

- Improved download of update at Github (will work in next version).
- Improved swedish relationshipcalculator (by Mautitz).
- Backup page: added tab menu.
  https://humo-gen.com/genforum/viewtopic.php?t=3111
- Improved ordering of homepage items.
- Editor: improved processing of birth and death declaration.
  https://humo-gen.com/genforum/viewtopic.php?t=3078
- Improved admin graphical statistics.
  https://humo-gen.com/genforum/viewtopic.php?t=3113
- Changed processing of title by name.
  https://humo-gen.com/genforum/viewtopic.php?t=3100
- List of last names: improved ordering of names.
- Improved GEDCOM import for Ahnenblatt.
  https://humo-gen.com/genforum/viewtopic.php?t=3093
- Improved "dark" theme (by Teremundani).
  https://humo-gen.com/genforum/viewtopic.php?t=3140
- Rebuild relationship calculator scripts.

### BUGS

- Tree selection at homepage didn't work.
- Restored PDF ancestor reports.
  https://humo-gen.com/genforum/viewtopic.php?t=3112
- Improved statistics pages.
  https://humo-gen.com/genforum/viewtopic.php?t=3116
- Solved bug in mailforms.
- Solved bug in World Map.
  https://humo-gen.com/genforum/viewtopic.php?t=3135
- Solved bug in sitemap.
  https://humo-gen.com/genforum/viewtopic.php?t=3139
- Solved bug in gendex export.
  https://www.humo-gen.com/genforum/viewtopic.php?t=3153

## Version 6.8 (20-12-2024)

INSTALLEREN:
- We adviseren PHP versie 8.0 - 8.2 te gebruiken (we testen in PHP versie 8.2.15).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
* Als uw website belangrijk is, test dan eerst de update in een aparte omgeving (gebruik een andere database).
* Maak eerst een back-up van de database.
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- Verbeterde werking van foto scripts er kan nu een subfolder geselecteerd worden bij uploaden (door Christian).
- Media mappen kunnen nu beveiligd worden met htaccess (door Gawrion).
  https://humo-gen.com/genforum/viewtopic.php?t=3085
- Het htaccess bestand is voorbereid voor het blokkeren van ongewenste zoekmachines (door Janus & Maarten).
  https://humo-gen.com/genforum/viewtopic.php?t=2997
- Uitgebreid zoeken zonder achternaam voorvoegsel is nu mogelijk.
  https://humo-gen.com/genforum/viewtopic.php?t=3101
VERBETERD:
- De thumbnails scripts zijn volledig herzien (door Christiaan).
  https://humo-gen.com/genforum/viewtopic.php?t=3069
- Muteren: tekst bij getuige is weer mogelijk
  https://humo-gen.com/genforum/viewtopic.php?t=3065
- Naam van persoon toegevoegd bij link van willekeurige foto (door Gawrion & Huub).
- Verbeterde willekeurige foto in homepage (door Gawrion).
- Sorteren van stambomen gaat nu makkelijker met slepen (drag & drop).
  https://humo-gen.com/genforum/viewtopic.php?t=3090

### BUGS

- Upload van een database back-upbestand werkte niet meer.
  https://humo-gen.com/genforum/viewtopic.php?t=3062
- Thumbnails maken werkte niet meer (door Christian).
  https://humo-gen.com/genforum/viewtopic.php?t=3068
- Link vanaf stamboomzoeker.nl werkte niet meer.
- Toevoegen van aangifte geboorte of overlijden werkte niet bij toevoegen van een nieuwe persoon.
  https://humo-gen.com/genforum/viewtopic.php?t=3078
- Foutmeldingen bij toevoegen nieuwe relatie.
  https://github.com/HuubMons/HuMo-genealogy/issues/65
- Foutmeldingen voorkomen bij een nieuwe stamboom.
  https://github.com/HuubMons/HuMo-genealogy/issues/58
- Dubbele tekst bij huwelijk opgelost.
  https://humo-gen.com/genforum/viewtopic.php?t=3045

### INSTALL

- We advise to use PHP version 8.0 - 8.2 (we tested in PHP version 8.2.15).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
* If your website is important, please test an update in a seperate environment (using a seperate database).
* First backup your database.
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- Improved picture processing and added selection of folder when uploading pictures (by Christian).
- Media folder can be secured with htaccess file (by Gawrion).
  https://humo-gen.com/genforum/viewtopic.php?t=3085
- Het htaccess bestand is voorbereid voor het blokkeren van ongewenste zoekmachines (door Janus & Maarten).
  https://humo-gen.com/genforum/viewtopic.php?t=2997
- Extended search without lastname prefix is optional.
  https://humo-gen.com/genforum/viewtopic.php?t=3101

### IMPROVED

- Rebuild thumbnail scripts (by Christian).
  https://humo-gen.com/genforum/viewtopic.php?t=3069
- Editor: it's possible to add text by witnesses.
  https://humo-gen.com/genforum/viewtopic.php?t=3065
- Added name of person by link of random photo (by Gawrion & Huub).
- Improved random photo in homepage (by Gawrion).
- Improved ordering of family trees (drag & drop).
  https://humo-gen.com/genforum/viewtopic.php?t=3090

### BUGS

- Problem solved in upload of database backup file.
  https://humo-gen.com/genforum/viewtopic.php?t=3062
- Solved thumnail creation problem (by Christian).
  https://humo-gen.com/genforum/viewtopic.php?t=3068
- Link from stamboomzoeker.nl didn't work anymore.
- Improved saving of birth and death declaration when new person is added.
  https://humo-gen.com/genforum/viewtopic.php?t=3078
- Solved some error messages when adding a new relation.
  https://github.com/HuubMons/HuMo-genealogy/issues/65
- Prevent fault messages in new family tree.
  https://github.com/HuubMons/HuMo-genealogy/issues/58
- Solved double marriage texts.
  https://humo-gen.com/genforum/viewtopic.php?t=3045

## Version 6.7.9a (12-11-2024)

Database update probleem opgelost.

## Version 6.7.9 (07-11-2024)

INSTALLEREN:
- We adviseren PHP versie 8.0 - 8.2 te gebruiken (we testen in PHP versie 8.2.15).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
* Als uw website belangrijk is, test dan eerst de update in een aparte omgeving (gebruik een andere database).
* Maak eerst een back-up van de database.
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- Verwerking van ambtenaar en voorganger (muteren en GEDCOM import en export).
- GEDCOM 7 export is nu de standaard export methode.
- Er kan een internet link worden toegevoegd bij een gezin.
  https://humo-gen.com/genforum/viewtopic.php?t=3041
- Muteren bronnen: zoekopties toegevoegd.
  https://humo-gen.com/genforum/viewtopic.php?t=3040
VERBETERD:
- GEDCOM 7 import en export.
  https://humo-gen.com/genforum/viewtopic.php?t=3037
- Wereldkaart: diverse aanpassingen, o.a. updaten en weergave aangepast.
- Wachtwoord herstel script verbeterd (door Ron).
  https://humo-gen.com/genforum/viewtopic.php?t=3010
- Stamboom datum controle bladzijde verbeterd.
  https://humo-gen.com/genforum/viewtopic.php?t=3043
- Muteren: geboorteaangifte en overlijdensaangifte zijn nu aparte te muteren items.

### BUGS

- Automatische update: bestanden in de media map stonden t.o.r. in de lijst met te verwijderen bestanden.
  https://humo-gen.com/genforum/viewtopic.php?t=3034
- Foutje in wachtwoord vergeten script opgelost.
- Peetvader werd niet goed weergegeven.
- Toevoegen van een afbeelding bij een bron werkt weer.
  https://humo-gen.com/genforum/viewtopic.php?t=3048
- Muteren: beroepen toevoegen bij nieuwe ouders werkte niet.
  https://humo-gen.com/genforum/viewtopic.php?t=3050
- Verbeterde consistentie controle.
  https://humo-gen.com/genforum/viewtopic.php?t=3054
- Verbeterde thumbnail weergave voor PDF en DOC bestanden (door Christian).
  https://humo-gen.com/genforum/viewtopic.php?t=3056

### INSTALL

- We advise to use PHP version 8.0 - 8.2 (we tested in PHP version 8.2.15).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
* If your website is important, please test an update in a seperate environment (using a seperate database).
* First backup your database.
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- Processing of clergy and officiator (editor, GEDCOM import and export).
- GEDCOM 7 export is now the default export method.
- An internet link can be added to a family.
  https://humo-gen.com/genforum/viewtopic.php?t=3041
- Source editor: added search options.
  https://humo-gen.com/genforum/viewtopic.php?t=3040

### IMPROVED

- GEDCOM 7 import and export.
  https://humo-gen.com/genforum/viewtopic.php?t=3037
- Worldmap: changed update and showing of worldmap.
- Improved password recovery script (by Ron).
  https://humo-gen.com/genforum/viewtopic.php?t=3010
- Improved family tree date consistency page.
  https://humo-gen.com/genforum/viewtopic.php?t=3043
- Editor: birth declation and death declaration are now seperate events.

### BUGS

- Solved a bug in password retreival script.
- Automatic update: media files were in list of files to be removed.
  https://humo-gen.com/genforum/viewtopic.php?t=3034
- Improved showing of godfather.
- Solved problem when adding a picture to a source.
  https://humo-gen.com/genforum/viewtopic.php?t=3048
- Editor: add occupation with new parents didn't work anymore.
  https://humo-gen.com/genforum/viewtopic.php?t=3050
- Improved consistency check
  https://humo-gen.com/genforum/viewtopic.php?t=3054
- Improved thumbnail error for PDF and DOC files (by Christian).
  https://humo-gen.com/genforum/viewtopic.php?t=3056

## Version 6.7.8 (30-08-2024)

INSTALLEREN:
- We adviseren PHP versie 8.0 - 8.2 te gebruiken (we testen in PHP versie 8.2.15).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
* Als uw website belangrijk is, test dan eerst de update in een aparte omgeving (gebruik een andere database).
* Maak eerst een back-up van de database.
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
VERBETERD:
- De bladzijde "Wereldkaart beheer" is volledig vernieuwd.
- Bladzijde voor herstel wachtwoord is vernieuwd.
- Bladzijde Wereldkaart is vernieuwd. Automatisch inzoomen op kaart is ingesteld.
- Nieuwe instelling toegevoegd: mail - afzender.
  https://humo-gen.com/genforum/viewtopic.php?t=3010
- Verwijderen van oude scripts wordt alleen nog gedaan via update script.
- Polyfill text verwijderd.
  https://humo-gen.com/genforum/viewtopic.php?t=3020
- Muteren van relatie: de wisselknop voor man en vrouw wordt alleen nog getoond als de man en vrouw verwisseld zijn.
  https://humo-gen.com/genforum/viewtopic.php?t=3011
- Verwerking van landenstatistieken verbeterd voor een reverse proxy (door Ron).
  https://humo-gen.com/genforum/viewtopic.php?t=3018
- GEDCOM import verbeterd voor Rootsmagic.
  https://humo-gen.com/genforum/viewtopic.php?t=3021
- Layout van bovenste balk verbeterd voor kleinere schermen.
  https://humo-gen.com/genforum/viewtopic.php?t=3024

### BUGS

- Markeringen op Google Maps werkten niet meer.
  https://humo-gen.com/genforum/viewtopic.php?t=2877
- De QR code om 2FA authenticatie te koppelen werkt weer.
  https://humo-gen.com/genforum/viewtopic.php?t=3020&start=10
- Muteren fotoboek categorieën werkte niet meer.
  https://humo-gen.com/genforum/viewtopic.php?t=3026

### INSTALL

- We advise to use PHP version 8.0 - 8.2 (we tested in PHP version 8.2.15).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
* If your website is important, please test an update in a seperate environment (using a seperate database).
* First backup your database.
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### IMPROVED

- Rebuild "World map administration" page.
- Rebuild password reset page.
- Improved World map and added automatic zoom when tree is selected.
- Added new setting: mail - sender.
  https://humo-gen.com/genforum/viewtopic.php?t=3010
- Removal of old scripts is now only done by update script.
- Removed Polyfill text.
  https://humo-gen.com/genforum/viewtopic.php?t=3020
- Relation editor: man and woman switch button is only shown if both persons are switched.
  https://humo-gen.com/genforum/viewtopic.php?t=3011
- Improved processing of country statistics (by Ron).
  https://humo-gen.com/genforum/viewtopic.php?t=3018
- Improved GEDCOM import for Rootsmagic.
  https://humo-gen.com/genforum/viewtopic.php?t=3021
- Improved layout of topbar for smaller screens.
  https://humo-gen.com/genforum/viewtopic.php?t=3024

### BUGS

- Google Maps: markers didn't work anymore.
  https://humo-gen.com/genforum/viewtopic.php?t=2877
- Restored QR code to activate 2FA authentication.
  https://humo-gen.com/genforum/viewtopic.php?t=3020&start=10
- Editing of photoalbum categories didn't work anymore.
  https://humo-gen.com/genforum/viewtopic.php?t=3026

## Version 6.7.7 (17-07-2024)

INSTALLEREN:
- We adviseren PHP versie 8.0 - 8.2 te gebruiken (we testen in PHP versie 8.2.15).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
* Als uw website belangrijk is, test dan eerst de update in een aparte omgeving (gebruik een andere database).
* Maak eerst een back-up van de database.
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
VERBETERD:
- "Mail: gebruikersnaam" kan gebruikt worden als mail afzender.
  https://humo-gen.com/genforum/viewtopic.php?t=3010
- Outline rapport verbeterd.
  https://humo-gen.com/genforum/viewtopic.php?t=2996
- Weergave van foto's iets aangepast.
  https://humo-gen.com/genforum/viewtopic.php?t=3004
- Verwijderen van oude bestanden met update script (voorbereid voor volgende versie).
- PDF rapport is verbeterd.
- Weergave "Ook bekend als" aangepast.
  https://humo-gen.com/genforum/viewtopic.php?t=3002
- Weergave van bronnen in PDF en RTF rapporten verbeterd.
  https://humo-gen.com/genforum/viewtopic.php?t=2998
- Printen van grafische parenteel verbeterd.
  https://humo-gen.com/genforum/viewtopic.php?t=3011
- Printen van diverse bladzijden is aangepast (gebruik webbrowser print optie).

### BUGS

- Toevoegen van nieuwe relatie verbeterd.
  https://humo-gen.com/genforum/viewtopic.php?t=2999
- Veiligheidsprobleem opgelost.
  https://humo-gen.com/genforum/viewtopic.php?t=2945

### INSTALL

- We advise to use PHP version 8.0 - 8.2 (we tested in PHP version 8.2.12).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
* If your website is important, please test an update in a seperate environment (using a seperate database).
* First backup your database.
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### IMPROVED

- "Mail: username" can be used as mail sender.
  https://humo-gen.com/genforum/viewtopic.php?t=3010
- Improved outline report.
  https://humo-gen.com/genforum/viewtopic.php?t=2996
- Changed showing of photo's.
  https://humo-gen.com/genforum/viewtopic.php?t=3004
- Improved removing of old files in update script (prepared for next version).
- Improved PDF export.
- Changed showing of "Also known as".
  https://humo-gen.com/genforum/viewtopic.php?t=3002
- Improved sources in PDF en RTF reports.
  https://humo-gen.com/genforum/viewtopic.php?t=2998
- Improved print of descendant chart.
  https://humo-gen.com/genforum/viewtopic.php?t=3011
- Changed printing of pages (just use webbrowser print option).

### BUGS

- Improved editing of new relation.
  https://humo-gen.com/genforum/viewtopic.php?t=2999
- Solved security issue.

## Version 6.7.6 (29-05-2024)

INSTALLEREN:
- We adviseren PHP versie 8.0 - 8.2 te gebruiken (we testen in PHP versie 8.2.15).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
* Als uw website belangrijk is, test dan eerst de update in een aparte omgeving (gebruik een andere database).
* Maak eerst een back-up van de database.
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- Er is een 2e "uitgebreide weergave" toegevoegd bij gezinnen om beroepen en adressen weer te geven op meerdere regels.
  https://humo-gen.com/genforum/viewtopic.php?t=2977
VERBETERD:
- Muteren: ID bij afbeelding weer toegevoegd.
  https://humo-gen.com/genforum/viewtopic.php?t=2456
- Verbeterde weergave van relaties in gezinsscherm.
  https://humo-gen.com/genforum/viewtopic.php?t=2963
- Muteren, bron controle: link naar bron werkt nu goed.
  https://humo-gen.com/genforum/viewtopic.php?t=2980
- Verbeterde weergave van personen bij bronnen.
  https://humo-gen.com/genforum/viewtopic.php?t=2841
- Muteren: weergave van bronnen is aangepast (grotere weergave).
  https://humo-gen.com/genforum/viewtopic.php?t=2984
- Muteren: toevoegen van getuigen verbeterd.
  https://humo-gen.com/genforum/viewtopic.php?t=2966
- Database back-up aangepast.
  https://humo-gen.com/genforum/viewtopic.php?t=2979

### BUGS

- Muteren van huwelijk: er werd een verkeerde tekst getoond bij "Instantie".
  https://humo-gen.com/genforum/viewtopic.php?t=2976
- Foutmelding 500 op webserver opgelost.
  https://humo-gen.com/genforum/viewtopic.php?t=2981
- Samenvoegen van getuigen verbeterd.
  https://humo-gen.com/genforum/viewtopic.php?t=2988

### INSTALL

- We advise to use PHP version 8.0 - 8.2 (we tested in PHP version 8.2.12).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
* If your website is important, please test an update in a seperate environment (using a seperate database).
* First backup your database.
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- Family page: Added a second expanded view option to expand occupations and addresses.
  https://humo-gen.com/genforum/viewtopic.php?t=2977

### IMPROVED

- Editor: added ID by pictures.
  https://humo-gen.com/genforum/viewtopic.php?t=2456
- Improved showing of multiple relations in family page.
  https://humo-gen.com/genforum/viewtopic.php?t=2963
- Editor, source check: link to source is now working correctly.
  https://humo-gen.com/genforum/viewtopic.php?t=2980
- Improved showing persons at sources.
  https://humo-gen.com/genforum/viewtopic.php?t=2841
- Editor: edit sources is changed (larger screen).
  https://humo-gen.com/genforum/viewtopic.php?t=2984
- Editor: improved adding of witnesses.
  https://humo-gen.com/genforum/viewtopic.php?t=2966
- Changed database backup.
  https://humo-gen.com/genforum/viewtopic.php?t=2979

### BUGS

- Marriage editor: a wrong text was shown by "Registrar".
  https://humo-gen.com/genforum/viewtopic.php?t=2976
- Prevent 500 webserver error.
  https://humo-gen.com/genforum/viewtopic.php?t=2981
- Improved merging of witnesses.
  https://humo-gen.com/genforum/viewtopic.php?t=2988

## Version 6.7.5 (30-04-2024)

INSTALLEREN:
- We adviseren PHP versie 8.0 - 8.2 te gebruiken (we testen in PHP versie 8.2.15).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- Status balk toegevoegd bij maken van back-up.
  https://humo-gen.com/genforum/viewtopic.php?t=2907
VERBETERD:
- Muteerschermen zijn aangepast.
- Layout relatie van kinderen is aangepast.
  https://humo-gen.com/genforum/viewtopic.php?t=2938
- Fotoboek: kan nu ook 100, 200, 400 of 800 foto's tonen.
  https://humo-gen.com/genforum/viewtopic.php?t=2952
- Verbeterde weergave van relaties in PDF uitvoer.
  https://humo-gen.com/genforum/viewtopic.php?t=2943
- Verbeterd admin menu
  https://humo-gen.com/genforum/viewtopic.php?t=2959
- Overzicht "Laatste wijzigingen" verbeterd.
  https://humo-gen.com/genforum/viewtopic.php?t=2953

### BUGS

- Muteren: koppelen gedeelde adressen werkte niet meer.
  https://humo-gen.com/genforum/viewtopic.php?t=2955
- Verwerken van hebreeuwse overlijdensteken verbeterd.
  https://humo-gen.com/genforum/viewtopic.php?t=2956

### INSTALL

- We advise to use PHP version 8.0 - 8.2 (we tested in PHP version 8.2.12).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- Added progress bar in backup page.
  https://humo-gen.com/genforum/viewtopic.php?t=2907

### IMPROVED

- Changed editor pages.
- Changed layout of relation of children.
  https://humo-gen.com/genforum/viewtopic.php?t=2938
- Photoalbum: it's now possible to show 100, 200, 400 or 800 photo's.
  https://humo-gen.com/genforum/viewtopic.php?t=2952
- Improved showing of relations in PDF export.
  https://humo-gen.com/genforum/viewtopic.php?t=2943
- Improved admin menu
  https://humo-gen.com/genforum/viewtopic.php?t=2959
- Improved page "Latest changes".
  https://humo-gen.com/genforum/viewtopic.php?t=2953

### BUGS

- Editor: problem in connecting shared addresses.
  https://humo-gen.com/genforum/viewtopic.php?t=2955
- Improved processing of hebrew deceased karakter.
  https://humo-gen.com/genforum/viewtopic.php?t=2956

## Version 6.7.4 (03-04-2024)

INSTALLEREN:
- We adviseren PHP versie 8.0 - 8.2 te gebruiken (we testen in PHP versie 8.2.15).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
VERBETERD:
- Muteerschermen zijn aangepast.
- Muteren: bronnen worden geopend in "modal" pop-up scherm.
- Menu weergave verbeterd voor tablet.
  https://humo-gen.com/genforum/viewtopic.php?t=2935
- Relatie berekening voor griekse taal (door mites59).
  https://humo-gen.com/genforum/viewtopic.php?t=2932

### BUGS

- Dubbele melding verwijderd bij verwijderen van gebeurtenis.
  https://humo-gen.com/genforum/viewtopic.php?t=2936
- Tekst "huwelijk" werd niet meer goed weergegeven in parenteel.
  https://humo-gen.com/genforum/viewtopic.php?t=2940
- Zoeken in fotoboek verbeterd.
  https://humo-gen.com/genforum/viewtopic.php?t=2916
- Foto weergave in PDF kwartierstaat hersteld.
  https://humo-gen.com/genforum/viewtopic.php?t=2941
- Muteren: weergeven foto bij bron werkte niet.
  https://humo-gen.com/genforum/viewtopic.php?t=2939
- Huwelijkstekst verbeterd.
  https://humo-gen.com/genforum/viewtopic.php?t=2943

### INSTALL

- We advise to use PHP version 8.0 - 8.2 (we tested in PHP version 8.2.12).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

### IMPROVED

- Changed editor pages.
- Editor: sources will be openened in "modal" popup screen. 
- Improved showing of menu for tablets.
  https://humo-gen.com/genforum/viewtopic.php?t=2935
- Improved relationshipcalculator for Greek language (by mites59).
  https://humo-gen.com/genforum/viewtopic.php?t=2932

### BUGS

- Removed double notice when event was removed.
  https://humo-gen.com/genforum/viewtopic.php?t=2936
- Bug in showing marriage text in descendant report.
  https://humo-gen.com/genforum/viewtopic.php?t=2940
- Improved searching in photoalbum
  https://humo-gen.com/genforum/viewtopic.php?t=2916
- Solved photo problem in ancestor PDF export.
  https://humo-gen.com/genforum/viewtopic.php?t=2941
- Editor: showing of picture by source didn't work.
  https://humo-gen.com/genforum/viewtopic.php?t=2939
- Improved marriage text.
  https://humo-gen.com/genforum/viewtopic.php?t=2943

## Version 6.7.3 (20-02-2024)

INSTALLEREN:
- We adviseren PHP versie 8.0 - 8.2 te gebruiken (we testen in PHP versie 8.2.15).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- Griekse taal toegevoegd (door mites59).

### BUGS

- Muteren: gebruikers ontbraken in lijstje met laatste wijzigingen.
  https://humo-gen.com/genforum/viewtopic.php?t=2929
- Muteren: gedeeld adres toevoegen werkte niet meer.
- Bron toevoegen gaf een foutmelding.
  https://humo-gen.com/genforum/viewtopic.php?t=2920
- Muteren: beroep toevoegen bij nieuw persoon werkte niet.
  https://humo-gen.com/genforum/viewtopic.php?t=2922
- GEDCOM import: bewaarplaatsen werden niet goed ingelezen.
  https://humo-gen.com/genforum/viewtopic.php?t=2923
- Bladzijden nummering aangepast bij diverse bladzijden.
  https://humo-gen.com/genforum/viewtopic.php?t=2926

### INSTALL

- We advise to use PHP version 8.0 - 8.2 (we tested in PHP version 8.2.12).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- Added greek language (by mites59).

### IMPROVED

- Improved showing of menu for tablets.
  https://humo-gen.com/genforum/viewtopic.php?t=2935

### BUGS

- Editor: users were missing in list of latest changes.
  https://humo-gen.com/genforum/viewtopic.php?t=2929
- Editor: it wasn't possible to add a shared address.
- Error message when adding a source.
  https://humo-gen.com/genforum/viewtopic.php?t=2920
- Editor: add profession didn't work when new person was added.
  https://humo-gen.com/genforum/viewtopic.php?t=2922
- GEDCOM: couldn't import repositories.
  https://humo-gen.com/genforum/viewtopic.php?t=2923
- Changed pagination in several pages.
  https://humo-gen.com/genforum/viewtopic.php?t=2926

## Version 6.7.2 (17-02-2024)

* LET OP: deze versie bevat een grote database update. Backup de database voor de upgrade!
INSTALLEREN:
- We adviseren PHP versie 8.0 - 8.2 te gebruiken (we testen in PHP versie 8.2.15).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
VERBETERD:
- Verbeterde werking met proxy server (door Ron).
- Zoeken in verwantschapsberekening is verbeterd.
- Weergave, GEDCOM export en import verbeterd van speciale relaties (o.a. geregistreerd partnerschap).

### BUGS

- Bron weergave bij huwelijk van kinderen verbeterd.
  https://humo-gen.com/genforum/viewtopic.php?t=2892
- Verbeterde linken naar bronnen (bij voetnoot)
  https://humo-gen.com/genforum/viewtopic.php?t=2897
- Fotoboek liep vast bij PDF en RTF bestanden.
  https://humo-gen.com/genforum/viewtopic.php?t=2896
- In sommige gevallen werkte de fanchart niet.
  https://humo-gen.com/genforum/viewtopic.php?t=2886
- Muteren: lijst met favorieten werkte niet goed.
- Muteren: weergave liep vast bij plaatsnaam die begint met een accent teken.
  https://humo-gen.com/genforum/viewtopic.php?t=2906
- PDF export werkte niet goed meer.
  https://humo-gen.com/genforum/viewtopic.php?t=2875

* BE AWARE: this version contains a large database update. Backup your database before the update.

### INSTALL

- We advise to use PHP version 8.0 - 8.2 (we tested in PHP version 8.2.12).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

### IMPROVED

- Improvement for proxy server (by Ron).
- Improved search in relationshipcalculator.
- Improved showing, GEDCOM export and import of special relations like registered partnership.

### BUGS

- Improved sources by marriages of children.
  https://humo-gen.com/genforum/viewtopic.php?t=2892
- Improved links to sources (in footnotes)
  https://humo-gen.com/genforum/viewtopic.php?t=2897
- PDF and RTF files are now filtered in photoalbum
  https://humo-gen.com/genforum/viewtopic.php?t=2896
- In some cases the fanchart didn't work.
  https://humo-gen.com/genforum/viewtopic.php?t=2886
- Editor: solved problem in person favorites.
- Editor: solved problem with place started with accent character.
  https://humo-gen.com/genforum/viewtopic.php?t=2906
- PDF export didn't work properly.
  https://humo-gen.com/genforum/viewtopic.php?t=2875

## Version 6.7.1 (21-01-2024)

INSTALLEREN:
- We adviseren PHP versie 8.0 - 8.2 te gebruiken (we testen in PHP versie 8.2.12).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
VERBETERD:
- Fanchart toegevoegd aan voorouder overzichten.
- Talen editor aangepast.
- Layout verbeterd van plaatsen indexen.

### BUGS

- Link naar grafische parenteel werkte niet altijd goed.
- Soms ontbraken de gebruikersinstellingen in het menu.
- Homepage: optie zoeken in meerdere stambomen werkte niet.
- Homepage: selectie van stamboom werkte niet goed.
- Admin link opent weer op nieuw scherm.
  https://humo-gen.com/genforum/viewtopic.php?t=2878
- GEDCOM import: inlezen Aldfaer getuigen werkt weer.
  https://humo-gen.com/genforum/viewtopic.php?t=2887
- Bladeren door lijst achternamen verbeterd.
  https://humo-gen.com/genforum/viewtopic.php?t=2890
- Afbeeldingen bij een bron worden weer getoond.

### INSTALL

- We advise to use PHP version 8.0 - 8.2 (we tested in PHP version 8.2.12).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

### IMPROVED

- Added fanchart in ancestor page.
- Changed language editor.
- Improved layout of place indexes.

### BUGS

- In some cases link to descendant chart didn't work.
- Sometimes user settings were missing in menu.
- Homepage: search in multiple trees didn't work.
- Homepage: selection of family tree didn't work properly.
- Admin link opens at new page again.
  https://humo-gen.com/genforum/viewtopic.php?t=2878
- GEDCOM import: import of Aldfaer witness is restored.
- Improved searching for names.
  https://humo-gen.com/genforum/viewtopic.php?t=2890
- Picture by source was missing.

## Version 6.7 (07-01-2024)

INSTALLEREN:
- We adviseren PHP versie 8.0 - 8.2 te gebruiken (we testen in PHP versie 8.2.12).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- Nieuwe zijbalk gemaakt bij de admin bladzijden.
- Het hoofdmenu is aangepast in alle thema's.
- Het admin menu is volledig vernieuwd.
- Bootstrap systeem nu ook gekoppeld aan de admin bladzijden.
- Optie voor minimale GEDCOM export (door Peter).
  https://humo-gen.com/genforum/viewtopic.php?t=2869
VERBETERD:
- Layout van voorouder en nakomelingen overzichten gewijzigd.
- De personen popup is gewijzigd.
- Muteren, bij selectie van OpenStreetMap wordt nu ook OpenStreetMap gebruikt bij het tonen van de kleine kaart.
- Losse CMS bladzijde tonen verbeterd:
  https://humo-gen.com/genforum/viewtopic.php?t=2863
- Inlogknop groter gemaakt.
  https://humo-gen.com/genforum/viewtopic.php?t=2864
- Thema "Sky" is verwijderd.

### BUGS

- Verjaardagen lijst werkte niet meer.
  https://humo-gen.com/genforum/viewtopic.php?t=2862
- Probleem opgelost in wijzigen van alle † tekens in ∞ tekens en andersom. 

### INSTALL

- We advise to use PHP version 8.0 - 8.2 (we tested in PHP version 8.2.12).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- Added a new sidebar in admin pages.
- The mainmenu is changes in all pages.
- The admin menu is fully renewed.
- The bootstrap systeem is also used for admin pages.
- Option for minimal GEDCOM export (by Peter).
  https://humo-gen.com/genforum/viewtopic.php?t=2869

### IMPROVED

- Changed layout of ancestor and descendant reports.
- Changed person popups.
- Editor: when OpenStreetMap is selected, now the small map is also shown by OpenStreetMap.
- Improved showing of single CMS page.
  https://humo-gen.com/genforum/viewtopic.php?t=2863
- Larger login button.
  https://humo-gen.com/genforum/viewtopic.php?t=2864
- Removed theme "Sky".

### BUGS

- Anniversary list didn't work anymore.
  https://humo-gen.com/genforum/viewtopic.php?t=2862
- Solved problem in changing all † characters into ∞ characters and reversed. 

## Version 6.6 (15-12-2023)

- Klik na installeren 1x op [CTRL]-F5 of klik op: [CTRL]-Vernieuwen in de browser. De website wordt dan opnieuw geladen met de goede instellingen!
INSTALLEREN:
- We adviseren PHP versie 8.0 - 8.2 te gebruiken (we testen in PHP versie 8.2.12).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- LET OP, nieuwe lay-out met Bootstrap! Nieuwe bladzijden regel, vernieuwde invulformulieren, etc.
- Diverse scripts omgebouwd naar MVC model.
VERBETERD:
- Thema's "Greenfield", "Sky Blue Clear" en "Modern" verwijderd.
- Talen persisch en chinees (traditioneel) verwijderd.
- PDF export werkt in PHP 8.2.
  https://humo-gen.com/genforum/viewtopic.php?t=2810

### BUGS

- Leeg scherm bij bezoeker waarbij geen stamboom getoond wordt.
  https://humo-gen.com/genforum/viewtopic.php?t=2835
  https://humo-gen.com/genforum/viewtopic.php?t=2846
- GEDCOM import: extra optie sorteren op gezinnen werkte niet meer.
  https://humo-gen.com/genforum/viewtopic.php?t=2851
- Muteren: foto's bij een relatie werden niet meer getoond.
  https://humo-gen.com/genforum/viewtopic.php?t=2850
- Editor rechten verbeterd.
  https://humo-gen.com/genforum/viewtopic.php?t=2858
- Muteren van bron verbeterd (tonen van voorbeeld werkt nu ook als url_rewrite aan staat).

- Click after install once at [CTRL]-F5 or click: [CTRL]-Renew browser. The website will be reloaded, and new settings will be used!

### INSTALL

- We advise to use PHP version 8.0 - 8.2 (we tested in PHP version 8.2.12).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- Added a new layout using bootstrap! New pagination lines, renewed forms, etc.
- Rebuild several scripts to MVC model.

### IMPROVED

- Removed themes "Greenfield", "Sky Blue Clear" and "Modern".
- Removed languages persian and chinese (traditonal),
- PDF export now workt in PHP 8.2.
  https://humo-gen.com/genforum/viewtopic.php?t=2810

### BUGS

- Empty screen for visitors without permission to see family trees.
  https://humo-gen.com/genforum/viewtopic.php?t=2835
  https://humo-gen.com/genforum/viewtopic.php?t=2846
- GEDCOM import: solved problem in option to order families. 
  https://humo-gen.com/genforum/viewtopic.php?t=2851
- Editor: didn't show marriage picture anymore.
  https://humo-gen.com/genforum/viewtopic.php?t=2850
- Improved editor permissions
  https://humo-gen.com/genforum/viewtopic.php?t=2858
- Improved source editor (now works if url_rewrite is enabled).

## Version 6.5.2 (12-11-2023)

INSTALLEREN:
- We adviseren PHP versie 8.0 of 8.1 te gebruiken (we testen in PHP versie 8.1.21).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- https://humo-gen.com/genforum/viewtopic.php?t=2814
  Verbeterde verwerking van IP adressen via proxy (door Ron).
VERBETERD:
- Script db_functions herzien (door Barcha).
- De volgende scripts zijn volledig herzien: grafische parenteel en zandloper overzicht.

### BUGS

- Probleem opgelost met wijzigen symbool oneindig (door Yossi).
  https://humo-gen.com/genforum/viewtopic.php?t=2824
- Indexen werken niet goed als de optie "url_rewrite" uit staat.
- De bladzijde admin -> Laatste wijzingen werkte niet goed.
  https://humo-gen.com/genforum/viewtopic.php?t=2821
- Alfabet regel werkte niet altijd als optie "url_rewrite" uit staat.
  http://humo-gen.com/genforum/viewtopic.php?t=2825
- Getuigen bij relatie/ huwelijk werkten niet meer.
  https://humo-gen.com/genforum/viewtopic.php?t=2830
- Fotoboek categorieën werken niet als optie "url_rewrite" uit staat.
  http://humo-gen.com/genforum/viewtopic.php?t=2827
- Probleem opgelost in linken van verwantschapsberekening.
  https://humo-gen.com/genforum/viewtopic.php?t=2820

### INSTALL

- We advise to use PHP version 8.0 or 8.1 (we tested in PHP version 8.1.21).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- https://humo-gen.com/genforum/viewtopic.php?t=2814
  Improved processing of proxy IP address (by Ron).

### IMPROVED

- Rebuild db_functions script (by Barcha).
- Rebuild descendant chart and hourglass report.

### BUGS

- Solved bug in changing symbol into infinity (by Yossi).
  https://humo-gen.com/genforum/viewtopic.php?t=2824
- Solved fault in indexes when "url_rewrite" option is disabled.
- Solved problem in page admin -> latest changes.
  https://humo-gen.com/genforum/viewtopic.php?t=2821
- Alphabet line didn't work properly when option "url_rewrite" is disabled.
  http://humo-gen.com/genforum/viewtopic.php?t=2825
- Problem solved in relation/ marriage witnesses
  https://humo-gen.com/genforum/viewtopic.php?t=2830
- Categories didn't work when option "url_rewrite" was disabled.
  http://humo-gen.com/genforum/viewtopic.php?t=2827
- Solved problems in links for relationshipcalculator.
  https://humo-gen.com/genforum/viewtopic.php?t=2820

- Versie 6.5/ 6.5.1 (27-10-2023)
* >>>> Er wordt een database update gedaan!
* >>>> Er worden oude scripts verwijderd!
INSTALLEREN:
- We adviseren PHP versie 8.0 of 8.1 te gebruiken (we testen in PHP versie 8.1.21).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- Bij personen en relaties kunnen nu png afbeeldingen worden toegevoegd.
  https://humo-gen.com/genforum/viewtopic.php?t=2806
VERBETERD:
- Het externe script voor controle van opslaan gegevens is verwijderd iv.m. security problemen.
- Snelheid verbeterd voor weergave van grote stambomen (database update wordt uitgevoerd).
  https://humo-gen.com/genforum/viewtopic.php?t=2805
- Voettekst staat bij kleine bladzijden nu ook onderaan.
- Grafische overzichten verbeterd.
  http://humo-gen.com/genforum/viewtopic.php?t=2798
- GEDCOM import: snelheid verbeterd van inlezen Aldfaer bestanden.
- GEDCOM import en export: verwerken van getuigen verbeterd.
- Oude CMS plugin variabelen verwijderd.
- Verjaardagen RSS bestand verwijderd.
- Docker bestanden verwijderd (HuMo-genealogy kan geïnstalleerd worden in Docker zonder eigen image).

### BUGS

- Er was in sommige gevallen een foutmelding in admin statistieken.
  http://humo-gen.com/genforum/viewtopic.php?t=2799
- Homepage: linker kolom wordt verborgen als er geen items zijn.
- Foutmelding bij landen statistieken opgelost.
  https://humo-gen.com/genforum/viewtopic.php?t=2815

* >>>> A database update will be done!
* >>>> Old scripts will be removed!

### INSTALL

- We advise to use PHP version 8.0 or 8.1 (we tested in PHP version 8.1.21).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- png media can be added by persons and relations.
  https://humo-gen.com/genforum/viewtopic.php?t=2806

### IMPROVED

- Removed external script to check saving of data because of security problems.
- Improved speed for large family pages (a database update will be done).
  https://humo-gen.com/genforum/viewtopic.php?t=2805
- Foottext is now shown at bottom at small pages.
- Improved graphical reports.
  http://humo-gen.com/genforum/viewtopic.php?t=2798
- GEDCOM import: improved speed of reading Aldfaer files.
- GEDCOM import and export: improved processing of witnesses.
- Removed old CMS plugin variables.
- Removed birthday RSS file.
- Removed docker files (HuMo-genealogy can be installed in Docker without own image).

### BUGS

- In some cases there was a faultmessage in admin statistics.
  http://humo-gen.com/genforum/viewtopic.php?t=2799
- Homepage: left column is hidden when there are no items to show.
- Solved problem in country statistics.
  https://humo-gen.com/genforum/viewtopic.php?t=2815

## Version 6.4 (29-08-2023)

INSTALLEREN:
- Klik na installeren 1x op [CTRL]-F5 of klik op: [CTRL]-Vernieuwen in de browser. De website wordt dan opnieuw geladen met de goede instellingen!

- We adviseren om ten minste PHP versie 8.0 te gebruiken (we testen in PHP versie 8.1.21).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- De homepage is volledig herzien.
- Voettekst wordt nu in een apart blok geplaatst.
- De linken "Help" en "Cookie informatie" zijn verplaatst naar de voettekst.
- Randen aangepast. Minder schaduw en minder ronding om vakken.
VERBETERD:
- Muteren van homepage items worden automatisch gesorteerd op linker, midden en rechter kolom.

### BUGS

- Verjaardagen lijst werkte niet goed als url_rewrite uit stond.
  https://humo-gen.com/genforum/viewtopic.php?t=2783
- Vertaal problemen opgelost in admin instellingen.
  https://humo-gen.com/genforum/viewtopic.php?t=2740
- Probleem opgelost in selecteren van stamboom
  https://humo-gen.com/genforum/viewtopic.php?t=2794
  https://humo-gen.com/genforum/viewtopic.php?t=2793
- Foutmelding in outline report met alle details opgelost.
  https://humo-gen.com/genforum/viewtopic.php?t=2793
- Grafische parenteel: selectie balk en resultaten lopen niet meer door elkaar.
  https://humo-gen.com/genforum/viewtopic.php?t=2798

### INSTALL

- Click after install once at [CTRL]-F5 or click: [CTRL]-Renew browser. The website will be reloaded, and new settings will be used!

- We advise to use at least PHP version 8.0 (we tested in PHP version 8.1.21).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- Redesigned homepage.
- Foottext is now added in a seperate footer block.
- Links "Help" and "Cookie information" are moved to footer.
- Changed borders. Less shadow and less border-radius around boxes.

### IMPROVED

- Editor: items in homepage editor are automatic ordered in left, center and right columns.

### BUGS

- Birthday list didnt work properly when url_rewrite was disabled.
  https://humo-gen.com/genforum/viewtopic.php?t=2783
- Solved some translation problems in admin settings.
  https://humo-gen.com/genforum/viewtopic.php?t=2740
- Solved bug in selecting a family tree
  https://humo-gen.com/genforum/viewtopic.php?t=2794
  https://humo-gen.com/genforum/viewtopic.php?t=2793
- Solved fault message in outline report using all details.
  https://humo-gen.com/genforum/viewtopic.php?t=2793
- Descendant chart: select bar and results are now seperated.
  https://humo-gen.com/genforum/viewtopic.php?t=2798

## Version 6.3 (22-08-2023)

INSTALLEREN:
- We adviseren om ten minste PHP versie 8.0 te gebruiken (we testen in PHP versie 8.1.21).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- Nieuwe linken om snel te wisselen tussen: Kwartierstaat | Kwartierblad | Kwartierstaat (grafisch)
- Nieuwe linken om snel te wisselen tussen: Parenteel | Outline rapport | Parenteel (grafisch)
VERBETERD:
- Vernieuwde layout voor inlogscherm, contact formulier, gebruikersinstellingen en help bladzijde.
- Inloggen voor website en beheer bladzijde gecombineerd.
- Opslaan van cookie verbeterd.

### BUGS

- PDF uitvoer alleen in engels
  https://humo-gen.com/genforum/viewtopic.php?t=2778
- Linken werkend gemaakt als mod_rewrite module ontbreekt in PHP.
  http://humo-gen.com/genforum/viewtopic.php?t=2780

### INSTALL

- We advise to use at least PHP version 8.0 (we tested in PHP version 8.1.21).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- New links to quickly change between: Ancestor Report | Ancestor Sheet | Ancestor Chart.
- New links to quickly change between: Descendant Report | Outline Report | Descendant Chart

### IMPROVED

- Improved layout for login, contact, user settings and help page.
- Combined login for front and admin page.
- Improved saving of cookies.

### BUGS

- PDF reports only in english
  https://humo-gen.com/genforum/viewtopic.php?t=2778
- Restored several links if mod_rewrite module is missing in PHP.
  http://humo-gen.com/genforum/viewtopic.php?t=2780

## Version 6.2 (29-07-2023)

LET OP: ER IS HEEL VEEL CODE GEWIJZIGD IN VERSIE 6.2.
INSTALLEREN:
- We adviseren om ten minste PHP versie 8.0 te gebruiken (we testen in PHP versie 8.1.17).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- Script voor admin landen statistieken volledig vernieuwd. Werkt nu ook met IPv6, er is geen extensie meer nodig.
VERBETERD:
- Muteren van "Homepage template" verbeterd om kleine foutmeldingen te voorkomen.
- Muteren: sorteren van adressen verbeterd.
- Muteren: editor instellingen worden nu opgeslagen in een apart bestand.
  https://humo-gen.com/genforum/viewtopic.php?t=2624
- Muteren: roepnaam wordt nu standaard als 1e getoond bij toevoegen speciale namen.
  https://humo-gen.com/genforum/viewtopic.php?t=2771
- Muteren: bij toevoegen van een nieuw persoon kan meteen een speciale naam worden toegevoegd.

### BUGS

- Muteren: bij 2x klikken op adres toevoegen (zonder verdere gegevens toe te voegen) werd het 1e adres gewist.
  https://humo-gen.com/genforum/viewtopic.php?t=2763
  https://humo-gen.com/genforum/viewtopic.php?t=2766
- Favorieten lijst werd niet meer goed opgeslagen
  https://humo-gen.com/genforum/viewtopic.php?t=2767
- Bron foutmelding opgelost bij PDF export.

### INSTALL

PLEASE NOTE: A LOT OF CODE IS CHANGED IN VERSION 6.2.
- We advise to use at least PHP version 8.0 (we tested in PHP version 8.1.17).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- Fully renewed script for admin country statistics. IPv6 is now also processed, no extension needed anymore.

### IMPROVED

- Editor: improved "Homepage template" to prevent minor fault message.
- Editor: improved ordering of addresses.
- Editor settings are stored in seperate file.
  https://humo-gen.com/genforum/viewtopic.php?t=2624
- Editor: nickname is now shown as first item in list of special names.
  https://humo-gen.com/genforum/viewtopic.php?t=2771
- Editor: when adding a new person, a special name can be added.

### BUGS

- When entering "Add address" twice without further adding data, the first address was erased.
  https://humo-gen.com/genforum/viewtopic.php?t=2763
  https://humo-gen.com/genforum/viewtopic.php?t=2766
- Solved problem in saving favorite list.
  https://humo-gen.com/genforum/viewtopic.php?t=2767
- Solved source error message in PDF export.

## Version 6.1.3a (22-06-2023)

INSTALLEREN:
- We adviseren om ten minste PHP versie 8.0 te gebruiken (we testen in PHP versie 8.1.17).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
VERBETERD:
- DOCTYPE gewijzigd in HTML5.
  https://humo-gen.com/genforum/viewtopic.php?t=2726
- CMS Editor: the editor voor de CMS bladzijden is gewijzigd in TinyMCE editor.
- Verwantschapsberekening verbeterd voor franse taal (door Yossi).
- Voorbereiden van scheiding code en template in scripts.
- Muteren: indeling van scherm verbeterd. Er worden nu 3 i.p.v. 4 kolommen getoond.
- Muteren: objecten uit GEDCOM bestand kunnen nu aangepast worden.
  https://humo-gen.com/genforum/viewtopic.php?t=2654
- Muteren: er is nu een extra controle bij toevoegen van bestaande ouders.
  https://humo-gen.com/genforum/viewtopic.php?t=2727
- Muteren: bij alle linken is nu een handje zichtbaar.
  https://humo-gen.com/genforum/viewtopic.php?t=2722
- Info bladzijde verwijderd (informatie toegevoegd aan help bladzijde).
- Credits bladzijde verplaatst naar CONTRIBUTORS.md bestand.
- Wildcharts helptekst toegevoegd in uitgebreide zoeken scherm (door Erwin Maas).
  https://humo-gen.com/genforum/viewtopic.php?t=2733
- De oude Joomla module aanpassingen zijn verwijderd.
- Toon bladzijde bij bron in het gezinsscherm.
  https://humo-gen.com/genforum/viewtopic.php?t=2752

### BUGS

- GEDCOM import voor MAC GEDCOM bestanden werkt weer.
  https://humo-gen.com/genforum/viewtopic.php?t=2723
- Zoeken op teksten bij personen en gezinnen werkt weer goed.
  https://humo-gen.com/genforum/viewtopic.php?t=2728
- Muteren: in sommige gevallen werd de datum bij een gebeurtenis niet opgeslagen.
  https://humo-gen.com/genforum/viewtopic.php?t=2717

### INSTALL

- We advise to use at least PHP version 8.0 (we tested in PHP version 8.1.17).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### IMPROVED

- Changed DOCTYPE into HTML5.
  https://humo-gen.com/genforum/viewtopic.php?t=2726
- CMS Editor: replaced the editor for CMS pages into TinyMCE editor.
- Improved relationshipcalculator for french language (by Yossi).
- Prepare seperation of code and template in scripts.
- Editor: improved editor page. Now only 3 columns are shown (used to be 4).
- Editor: objects from GEDCOM file can be edited.
  https://humo-gen.com/genforum/viewtopic.php?t=2654
- Editor: added an extra check if parents are added manually.
  https://humo-gen.com/genforum/viewtopic.php?t=2727
- Editor: a hand is visible when hoovering a link.
  https://humo-gen.com/genforum/viewtopic.php?t=2722
- Removed info page (information is added at help page).
- Moved credits page to CONTRIBUTORS.md file.
- Added wildcharts help text in extended search help page (by Erwin Maas).
  https://humo-gen.com/genforum/viewtopic.php?t=2733
- Removed old Joomla module settings.
- Show source page in familyscreen.
  https://humo-gen.com/genforum/viewtopic.php?t=2752

### BUGS

- GEDCOM import is working again for GEDCOM files from MAC computers.
  https://humo-gen.com/genforum/viewtopic.php?t=2723
- Search for texts by person or family didn't work properly.
  https://humo-gen.com/genforum/viewtopic.php?t=2728
- Editor: in some cases date by event wasn't saved.
  https://humo-gen.com/genforum/viewtopic.php?t=2717

LET OP CTRL-VERNIEUWEN!!

## Version 6.1.2 (24-04-2023)

INSTALLEREN:
- We adviseren om ten minste PHP versie 8.0 te gebruiken (we testen in PHP versie 8.1.6).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- Snelzoekvak zoekt nu ook op "Voornaam speciale-naam" (bijv. als speciale naam een achternaam is).
VERBETERD:
- Muteren: weergave van o.a. gebeurtenissen, namen, etc. gewijzigd.
  Admin scherm: klik na installeren 1x op [CTRL]-Vernieuwen in de browser.
- Controle op HuMo-genealogy versie verbeterd.
- Muteren: selecteren van adoptie ouders verbeterd.
  https://humo-gen.com/genforum/viewtopic.php?t=2685
- Captcha scripts verwijderd en vervangen door blok spam vraag.
  https://humo-gen.com/genforum/viewtopic.php?t=2700
- Editor: bij toevoegen van kind patroniem veld leeg laten.
  https://humo-gen.com/genforum/viewtopic.php?t=2715
- GEDCOM inlezen: inlezen van namen verbeterd voor o.a. GensDataPro.

### BUGS

- Zoeken op tekst was heel traag in grote stambomen.
  https://humo-gen.com/genforum/viewtopic.php?t=2704
- Roemeense taal ontbrak.
  http://humo-gen.com/genforum/viewtopic.php?t=2664
- Leeftijdsberekening aangepast.
  https://humo-gen.com/genforum/viewtopic.php?t=2709

### INSTALL

- We advise to use at least PHP version 8.0 (we tested in PHP version 8.1.6).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- Quicksearch now also searches for "Firstname special-name". Special name could be a lastname too.

### IMPROVED

- Editor: changed showing of events, names, etc.
  Admin screen: click after install once at [CTRL]-Renew browser.
- Improved check for HuMo-genealogy version.
- Editor: improved selection of adoption parents.
  https://humo-gen.com/genforum/viewtopic.php?t=2685
- Removed captcha scripts and replaced by block spam question.
  https://humo-gen.com/genforum/viewtopic.php?t=2700
- Editor: when child is added, patronym field will be empty.
  https://humo-gen.com/genforum/viewtopic.php?t=2715
- GEDCOM import: improved processing of names for GensDataPro program.

### BUGS

- Search for text was very slow in very large family trees.
  https://humo-gen.com/genforum/viewtopic.php?t=2704
- Romanian language was missing.
  http://humo-gen.com/genforum/viewtopic.php?t=2664
- Changed calculation of age.
  https://humo-gen.com/genforum/viewtopic.php?t=2709

- Versie 6.1.1.1 (31-03-2023)   GEWIJZIGD IN 6.1.1.1 omdat update script foutje had.
INSTALLEREN:
- We adviseren om ten minste PHP versie 8.0 te gebruiken (we testen in PHP versie 8.1.6).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- Status databaseback-up wordt getoond in admin hoofdscherm.
- Nieuw donker thema (door Erwin Maas).
  https://humo-gen.com/genforum/viewtopic.php?t=2671
- In het <head> deel kunnen extra scripts worden toegevoegd.
  https://humo-gen.com/genforum/viewtopic.php?t=2675
- Optie toegevoegd om leeftijd bij levende personen te verbergen.
  https://humo-gen.com/genforum/viewtopic.php?t=2588
VERBETERD:
- Zoeken op tekst zoekt nu ook in tekst bij gezin.
  https://humo-gen.com/genforum/viewtopic.php?t=2683
  https://humo-gen.com/genforum/viewtopic.php?t=2438
  https://humo-gen.com/genforum/viewtopic.php?t=2489
- Beheer: soms werd t.o.r. gemeld dat HuMo-genealogy up-to-date was. Versie controle is verbeterd.
  https://humo-gen.com/genforum/viewtopic.php?t=2606
  https://humo-gen.com/genforum/viewtopic.php?t=2661
- Standaard wordt nu Github gebruikt voor versie controle.
- Muteren: limieten (2MB en 49MB) verwijderd voor uploaden media.
- Muteren: hele grote afbeeldingen worden automatisch verkleind.
  https://humo-gen.com/genforum/viewtopic.php?f=5&t=2468
- Muteren: in lijst met laatste wijzigingen wordt de datum nu netjes vertaald.
- Muteren: bij zoeken naar personen wordt de datum nu vertaald.
  http://humo-gen.com/genforum/viewtopic.php?t=2664
- Muteren: bij selecteren van afbeeldingen worden thumbnails getoond.
  https://humo-gen.com/genforum/viewtopic.php?t=2654
- Muteren: bij selecteren van een bron kan gezocht worden op GEDCOM nummer.
  https://humo-gen.com/genforum/viewtopic.php?t=2663
- Muteren: tekst "Huwelijk" aangepast naar "Relatie".
  https://humo-gen.com/genforum/viewtopic.php?t=2655
- Muteren: invoervelden wat breder gemaakt.
  https://humo-gen.com/genforum/viewtopic.php?t=2692
- Back-up en herstel scherm verbeterd.
  https://humo-gen.com/genforum/viewtopic.php?t=2682
- Fontsize script uitgeschakeld (was al niet meer in gebruik).
- Fanchart: datums worden nu vertaald.
  http://humo-gen.com/genforum/viewtopic.php?t=2664
- GEDCOM export, bestanden krijgen nu de naam: yyyy_mm_dd_hh_mm_tree_x.ged
- GEDCOM export, bestanden worden opgeslagen in de map: admin/gedcom_files/
- Mobiele website: bij meerdere bladzijden is de witte balk aan rechter zijde weggehaald.
  https://humo-gen.com/genforum/viewtopic.php?t=2671
- Gezinsscherm: afbeeldingen vak iets hoger gemaakt.
- In uitgebreid zoeken de knoppen zoeken en reset omgedraaid zodat de [Enter] knop weer werkt.
  http://humo-gen.com/genforum/viewtopic.php?t=2678
- Zoekscherm: bij klikken op een kind zonder eigen gezin springt het scherm naar het kind in gezin van de ouders.
  https://humo-gen.com/genforum/viewtopic.php?t=2686
- Admin -> Notities: instellingen worden nu opgeslagen in een sessie.
  Als een persoon wordt verwijderd, dan worden ook de notities verwijderd.
  https://humo-gen.com/genforum/viewtopic.php?t=2681
- Weergave van "Getuige bij" verbeterd.
  https://humo-gen.com/genforum/viewtopic.php?t=2619

### BUGS

- Verjaardagenlijst: maand was niet vertaald.
  https://humo-gen.com/genforum/viewtopic.php?t=2664
- Editor: nieuwe afbeelding wordt weer meteen gekoppeld aan persoon of relatie.
  https://humo-gen.com/genforum/viewtopic.php?t=2654
- Editor: In sommige gevallen werd de datum bij een beroep niet opgeslagen.
  https://humo-gen.com/genforum/viewtopic.php?t=2666
- Editor: bij zoeken naar personen soms dubbele resultaten.
  https://humo-gen.com/genforum/viewtopic.php?t=2696
- GEDCOM export werkte niet meer
  https://humo-gen.com/genforum/viewtopic.php?t=2670
- Google maps, foutmelding opgelost: "Loading the Google Maps JavaScript API without callback is not supported".
  https://humo-gen.com/genforum/viewtopic.php?t=2669
- Admin -> Editor notities: link naar familie editor notities werkte niet.
  https://humo-gen.com/genforum/viewtopic.php?t=2684
- PDF export werkte soms niet.
- In sommige gevallen was er een "GROUP BY" foutmelding bij zoeken naar personen.
  https://humo-gen.com/genforum/viewtopic.php?t=2694
- Voorkomen van dubbele zoekresultaten: MySQL optie "ONLY_FULL_GROUP_BY" uitgeschakeld met sessie.
  https://humo-gen.com/genforum/viewtopic.php?t=2500

### INSTALL

- We advise to use at least PHP version 8.0 (we tested in PHP version 8.1.6).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- Show status of database-backup in admin main screen.
- Nieuw donker thema (door Erwin Maas).
  https://humo-gen.com/genforum/viewtopic.php?t=2671
- Extra scripts can be added in <head> part of all pages.
  https://humo-gen.com/genforum/viewtopic.php?t=2675
- Added option to hide age of living persons.
  https://humo-gen.com/genforum/viewtopic.php?t=2588

### IMPROVED

- Search in text will also search in text by family.
  https://humo-gen.com/genforum/viewtopic.php?t=2683
  https://humo-gen.com/genforum/viewtopic.php?t=2438
  https://humo-gen.com/genforum/viewtopic.php?t=2489
- Admin: sometimes the version check didn't work correctly. It showed a false up-to-date message.
  https://humo-gen.com/genforum/viewtopic.php?t=2606
  https://humo-gen.com/genforum/viewtopic.php?t=2661
- Github is now used as the standard method to check for version control.
- Editor: removed limits (2MB en 49 MB) for upload of media.
- Editor: very large pictures will be resized automatically.
  https://humo-gen.com/genforum/viewtopic.php?f=5&t=2468
- Editor: date is now translated in list of latest changes.
- Editor: date in person search results is now translated.
  http://humo-gen.com/genforum/viewtopic.php?t=2664
- Editor: thumbnails will be shown if picture is selected.
  https://humo-gen.com/genforum/viewtopic.php?t=2654
- Editor: it's now possible to search for GEDCOM number if source is selected.
  https://humo-gen.com/genforum/viewtopic.php?t=2663
- Editor: changed text "Marriage" into "Relation".
  https://humo-gen.com/genforum/viewtopic.php?t=2655
- Editor: several text fields are larger now.
  https://humo-gen.com/genforum/viewtopic.php?t=2692
- Improved backup and restore page.
  https://humo-gen.com/genforum/viewtopic.php?t=2682
- Disabled fontsize script (wasn't in use allready).
- Fanchart: dates are now translated.
  http://humo-gen.com/genforum/viewtopic.php?t=2664
- GEDCOM export, files are now named as: yyyy_mm_dd_hh_mm_tree_x.ged
- GEDCOM export, files are stored in folder: admin/gedcom_files/
- Mobile website: removed white space at right side in most pages.
  https://humo-gen.com/genforum/viewtopic.php?t=2671
- Family page: photo box is a bit higher.
- Switched search and reset button in extended search. So it's possible to use [Enter] button.
  http://humo-gen.com/genforum/viewtopic.php?t=2678
- Search page: if a child is clicked in search page, the screen will scroll to this child in family screen.
  https://humo-gen.com/genforum/viewtopic.php?t=2686
- Admin -> Notes: settings are now stored in a session.
  If person is removed, also note is removed.
  https://humo-gen.com/genforum/viewtopic.php?t=2681
- Improved showing of "Witness at"
  https://humo-gen.com/genforum/viewtopic.php?t=2619

### BUGS

- Birthdaylist: month wasn't translated.
  https://humo-gen.com/genforum/viewtopic.php?t=2664
- Editor: new media file wasn't directly connected to person or relation.
  https://humo-gen.com/genforum/viewtopic.php?t=2654
- Editor: In some cases date by occupation wasn't saved.
  https://humo-gen.com/genforum/viewtopic.php?t=2666
- Editor: sometimes double results in person search results.
  https://humo-gen.com/genforum/viewtopic.php?t=2696
- GEDCOM export didn't work anymore.
  https://humo-gen.com/genforum/viewtopic.php?t=2670
- Google maps, solved error message: "Loading the Google Maps JavaScript API without callback is not supported".
  https://humo-gen.com/genforum/viewtopic.php?t=2669
- Admin -> Editor notes: link to family editor note didn't work.
  https://humo-gen.com/genforum/viewtopic.php?t=2684
- PDF export didn't work in some cases.
- In some cases there was a "GROUP BY" error in search results for persons.
  https://humo-gen.com/genforum/viewtopic.php?t=2694
- To prevent double search results: Disabled MySQL option "ONLY_FULL_GROUP_BY" in session.
  https://humo-gen.com/genforum/viewtopic.php?t=2500

## Version 6.1 (22-02-2023)

- Klik na installeren 1x op [CTRL]-Vernieuwen in de browser. De website wordt dan opnieuw geladen met de goede instellingen!
INSTALLEREN:
- We adviseren om ten minste PHP versie 8.0 te gebruiken (we testen in PHP versie 8.1.6).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: https://sourceforge.net/projects/humo-gen/files of: https://humo-gen.com
- HuMo-genealogy installeren of updaten:
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
TALEN:
- Taalbestanden verwerkt van: https://www.transifex.com/organization/humo-gen Dank aan alle vertalers!
NIEUW:
- Betere leeftijdsweergave bij jonge kinderen. O.a. weergave van maanden, weken en dagen.
- Iconen toegevoegd in hoofdmenu en admin hoofdmenu.
VERBETERD:
- Bij database back-up worden nu meerdere back-ups bewaard.
- Weergave van tabellen aangepast (ruimere randen).
- Reset knop bij "Uitgebreid zoeken" werkte niet altijd goed.
- Muteren: lijst met afbeeldingen is nu op alfabetische volgorde.
- Muteren: link voor toevoegen van adressen, afbeeldingen en editor notities aangepast.
- Muteren: automatisch sorteren van kinderen is verbeterd.
- Inlezen van GEDCOM bestanden verbeterd.
- Docker installatie bestanden verbeterd.
- Maken van thumbnails verbeterd voor PHP 8.x.
- Tijdzone selectie verbeterd.
- Op diverse plaatsen CSS opmaak verbeterd.
- Bij media wordt nu ook de plaats getoond.
- Weergave van gebeurtenis "Internet link" is gewijzigd.
- Een internet link bij een afbeelding is nu aanklikbaar.
- Grafische parenteel: weergave relatie verbeterd.
- Gezinsscherm: optionele horizontale scrollbalk uitgezet bij afbeeldingen.

### BUGS

- Gezinsscherm: tekst bij afbeelding pop-up ontbrak.
- PDF kwartierblad: datums werden niet vertaald.
- Muteren: 1 tekst voor religie was niet vertaald.
- Muteren: samenvoegen van bronnen werkte niet goed.
- Hebreeuwse instellingen: database aangepast voor PHP 8.x.
- Datum ontbrak soms bij media.

### INSTALL

- Click after install once at [CTRL]-Renew browser. All files will be reloaded, and new settings will be used!
- We advise to use at least PHP version 8.0 (we tested in PHP version 8.1.6).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: https://sourceforge.net/projects/humo-gen/files or: https://humo-gen.com
- Install or update HuMo-genealogy:
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.

### LANGUAGES

- Updated language files from: https://www.transifex.com/organization/humo-gen Thanks to all translators!

### NEW

- Improved showing of age for children. Now also shows months, weeks and days.
- Added icons in homepage and admin page.

### IMPROVED

- Database backup now stores multiple backups.
- Changed lay-out of tables (increased border).
- Reset button in "Advanced search" didn't work properly.
- Editor: list of pictures is now in alphabetical order.
- Editor: changed link for adding addresses, pictures and editor notes.
- Editor: improved automatic ordering of children.
- Improved reading of GEDCOM files.
- Improved Docker installation files.
- Improved creation of thumbnails in PHP 8.x.
- Improved timezone setting.
- Improved CSS style in several scripts.
- Place by media is shown.
- Changed showing of event "Internet link".
- If an internet link is used in picture text, it will be clickable.
- Graphical descendants: improved showing of relations.
- Family page: removed optional horizontal scrollbar for pictures.

### BUGS

- Familyscreen: text was missing in picture popup.
- PDF Ancestor sheet: dates weren't translated.
- Editor: 1 religion text wasn't translated.
- Editor: merging of sources didn't work properly.
- Hebrew settings: changed database for PHP 8.x.
- In some cases date by media was missing.

## Version 6.0.2 (09-12-2022)

*** INSTALLEREN:**
- We adviseren om ten minste PHP versie 7.4 te gebruiken (we testen in PHP versie 8.1.6).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: <https://sourceforge.net/projects/humo-gen/files> of: <https://humo-gen.com>
- HuMo-genealogy installeren of updaten:
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
*** TALEN:**
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
*** NIEUW:**
- Voorbereidingen gedaan voor HuMo-genealogy in Docker.
- Muteren: er kunnen nu editor notities worden toegevoegd bij personen en gezinnen.
- Muteren: bij toevoegen van een kind kan meteen de geboortetijd en levenloos optie gebruikt worden.
- Muteren: bij toevoegen van personen kan meteen de patroniem worden ingevuld.
- Muteren: selecteren van gebeurtenissen verbeterd.
*** VERBETERD:**
- Zoeken op voornaam met patroniem verbeterd.
- Diverse verbeteringen voor PHP 8.1.
- Lay-out admin menu aangepast.
- Muteren: zoeken naar afbeeldingen is niet hoofdlettergevoelig meer.
*** BUGS:**
- Bij ontbreken van een huwelijksdatum werd een verkeerde trouwleeftijd getoond.
- Toevoegen van persoon: in sommige gevallen werd t.o.r. verkeerde data getoond.
- Muteren: fout opgelost in muteren van datum bij Brit Mila en Bar Mitzvah.
- Muteren: datum teksten voor/na/etc. werden niet altijd opgeslagen.
- Speciale karakters in datum in PDF Outline rapport worden nu goed getoond.

*** INSTALL:**
- We advise to use at least PHP version 7.4 (we tested in PHP version 8.1.6).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: <https://sourceforge.net/projects/humo-gen/files> or: <https://humo-gen.com>
- Install or update HuMo-genealogy:
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.
*** LANGUAGES:**
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
*** NEW:**
- Preparations done for HuMo-genealogy in Docker.
- Editor: it's now possible to add editor notes in person and family pages.
- Editor: when adding a child birth time and stillborn option can be used.
- Editor: if a person is added, patronym can be added immediately.
- Editor: improved selection of events.
*** IMPROVED:**
- Improved searching for firstname and patronymic.
- Several improvements for PHP 8.1.
- Changed admin menu lay-out.
- Editor: search for pictures is now case-insensitive.
*** BUGS:**
- Wrong marriage age was shown if marriage date was missing.
- Editor, add person: in some cases wrong data was shown.
- Editor: solved problem in editing of dates in Brit Mila and Bar Mitzvah items.
- Editor: in some cases date before/after and other items were not stored in database.
- Special characters in Outline report dates are now properly shown.

## Version 6.0.1 (06-11-2022)

*** INSTALLEREN:**
- We adviseren om ten minste PHP versie 7.4 te gebruiken (we testen in PHP versie 8.1.6).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: <https://sourceforge.net/projects/humo-gen/files> of: <https://humo-gen.com>
- HuMo-genealogy installeren of updaten:
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
*** TALEN:**
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
*** NIEUW:**
- Roemeense taal toegevoegd (door Alexandru).
- Twee factor Authenticatie (2FA) toegevoegd om in te loggen.
- Naast het snelzoekvak een klikbaar icoon toegevoegd voor uitgebreid zoeken.
- GEDCOM export en GEDCOM import: eerste voorbereidingen voor GEDCOM 7.0 specificatie.
- GEDCOM export: export van gedeelde adressen is nu optioneel.
*** VERBETERD:**
- Database update: alle plaatsvelden zijn nu 120 karakters groot (volgens GEDCOM specificaties 5.5.1).
- Cache verbeterd voor grote stambomen.
- Muteren: groter pop-up scherm bij selecteren van plaatsen en personen.
- Muteren: toevoegen van getuigen verbeterd.
- Muteren: toevoegen van voorvoegsel, navoegsel, titel en roepnamen nu op 1 regel.
- GEDCOM Import: inlezen van Haza-21 bronnen verbeterd.
- Help bladzijde: tekst bij verwantschapsberekening verbeterd.
- Verbeterd backup herstel script voor PHP 8.0 en PHP 8.1.
- PDF export: aantal jaren gehuwd wordt getoond.
- Verbeterde weergave van geregistreerd partnerschap en enkele andere relaties.
- Aparte kleuren toegevoegd voor man/ vrouw in kwartierblad.
*** BUGS:**
- In sommige gevallen was er een foutmelding bij het tonen van de 1e informatie bladzijde.
- Leeftijd bij huwelijk werd in sommige gevallen verkeerd weergegeven (opgelost door Yossi).
- Admin -> bladzijde met laatste wijzigingen: in sommige gevallen werkte de linken naar de personen niet goed.
- Admin -> thumbnails: verbeterde linken naar personen.
- Verbeterde weergave van bronnen bij een gedeeld adres.
- Verbeterd Outline rapport voor PHP 8.1.

*** INSTALL:**
- We advise to use at least PHP version 7.4 (we tested in PHP version 8.1.6).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: <https://sourceforge.net/projects/humo-gen/files> or: <https://humo-gen.com>
- Install or update HuMo-genealogy:
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.
*** LANGUAGES:**
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
*** NEW:**
- Added Romanian languange (by Alexandru).
- Added Two Factor Authentication (2FA) for login.
- Added a clickable icon for extended search besides the quicksearch button.
- GEDCOM export and GEDCOM import: first preparations for GEDCOM 7.0 specificatie.
- GEDCOM export: export of shared addresses is now optional.
*** IMPROVED:**
- Database update: enlarged all place fields to 120 characters (according GEDCOM 5.5.1 specifications).
- Improved cache for large family trees.
- Editor: larger pop-up for place and person selection.
- Editor: improved adding of witnesses.
- Editor: name prefix, suffix, title and callnames combined in 1 line.
- GEDCOM Import: improved processing of Haza-21 sources.
- Help page: improved text for relationship calculator.
- Improved backup restore script for PHP 8.0 and PHP 8.1.
- PDF export: marriage years are shown.
- Improved texts for registered partnership and some other relations.
- Added seperate colors for man/ woman in Ancestor Sheet.
*** BUGS:**
- In some cases there was a bug in showing of the first information page.
- In some cases a wrong age by marriage was shown (solved by Yossi).
- Admin -> page latest changes: in some cases the links to the persons didn't work.
- Admin -> thumbnails: improved links to persons.
- Improved showing of sources of shared addresses.
- Improved outline report for PHP 8.1.

## Version 6.0 (15-09-2022)

TIP: Een nieuwe versie wordt aangekondigd in de nieuwsbrief. Aanmelden: https://humo-gen.com
*** INSTALLEREN:**
- We adviseren om ten minste PHP versie 7.4 te gebruiken (we testen in PHP versie 8.1.1).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: <https://sourceforge.net/projects/humo-gen/files> of: <https://humo-gen.com>
- HuMo-genealogy installeren of updaten:
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
*** TALEN:**
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
- Tsjechische taal toegevoegd (door Jerry).
*** NIEUW:**
- Verwantschapsberekening: de zoekvelden voornaam en achternaam zijn vervangen door één naam veld. Er kan nu ook gezocht worden op roepnamen etc.
- Deze versie ruimt automatisch oude scripts op als die er nog staan van vorige versies. Dat verbetert de veiligheid en werking van HuMo-genealogy!
- Bij een huwelijk wordt nu de leeftijd van de man en de vrouw getoond.
- Het is nu mogelijk makkelijk een eigen favicon icoon of logo te wijzigen via de beheer -> instellingen bladzijde.
- Als de versie controle op humo-gen.com mislukt, dan wordt gecontroleerd op GitHub.
- De automatische update kan nu ook worden gedownload van GitHub.
- Datum en tijd toegevoegd in voettekst van PDF bladzijden (door Yossi).
- Muteren van personen: een << (eerste persoon in stamboom) en >> (laatste persoon in stamboom) knop toegevoegd.
- Muteren: als de berekende leeftijd < 0 of > 120 dan wordt een melding weergegeven.
- Muteren: zoekveld toegevoegd bij selecteren van een plaats.
- Admin: bij "Laatste wijzigingen" kan nu de editor worden geselecteerd. Mutaties in families worden nu ook getoond.
- Bij "Uitgebreid zoeken" een reset knop toegevoegd.
*** VERBETERD:**
- De CSS opmaak scripts zijn aangepast!
  Klik na installeren 1x op [CTRL]-Vernieuwen in de browser. De website wordt dan opnieuw geladen met de goede instellingen!
- Favorieten icoon aangepast.
- jQuery en jQuery UI vervangen door de nieuwste versies.
- Screenshot script html2canvas bijgewerkt naar nieuwste versie.
- Aangepaste slider (schuif) scripts omgezet naar standaard jQuery UI script.
- Beheer bladzijden: menu teksten verbeterd.
- Leeftijd weergave "xx jaar" gewijzigd in "leeftijd xx jaar".
- Verbeterde PDF export (door Yossi).
- Muteren: als een bron geen ingevulde velden heeft, dan wordt de link naar de bron geel.
- Muteren: bij toevoegen van een persoon (of bij een partner of kind) kan meteen een 1e beroep worden toegevoegd.
- Muteren: bladeren door GEDCOM nummers versneld voor grote stambomen.
- Weergave aangepast als een persoon volledig is gefilterd (met privacy filter).
- Beheer wereldkaart verbeterd voor plaatsnamen met een accent teken erin.
- Telefoonnummers toegevoegd in PDF rapportages.
- Tijdlijn: standaard instellingen verbeterd.
- Weergave verbeterd van datum, plaats en bron bij een roepnaam.
- Verbeterde weergave van de link van een bron bij persoon of gezin.
- Verbeterde weergave van bronnen in de PDF export.
- Verbeterde weergave van text bij object.
- RTF export: bronnen weergave en tekst bij getuigen verbeterd.
- Tekst bij woonplaats gezin aangepast naar "Woonplaats (gezin)".
*** BUGS:**
- Foutmelding opgelost bij nieuwe installatie.
- In sommige gevallen werd een foutmelding getoond bij de stamboomcontrole (pers_address_connect_source).
- Fout opgelost in database controle voor verkeerde datums.
- OpenStreetMap: sommige plaatsen werden niet goed verwerkt en dan niet weergegeven in de OpenStreetMap bladzijde.

TIP: A new version will be announced in the newsletter. Subscribe here: https://humo-gen.com
*** INSTALL:**
- We advise to use at least PHP version 7.4 (we tested in PHP version 8.1.1).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: <https://sourceforge.net/projects/humo-gen/files> or: <https://humo-gen.com>
- Install or update HuMo-genealogy:
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.
*** LANGUAGES:**
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
- Added Chech language (by Jerry).
*** NEW:**
- Relationshipcalculator: search fields firstname and lastname are replaced by one name field. It's now possible to search for special names like nickname.
- This version automatically removes old scripts if these were left from previous versions. This improves safety and stability of HuMo-genealogy!
- Age of man and woman by marriage is shown.
- It's now possible to easily use your own favicon icoon or logo in admin -> control -> settings page.
- If version check fails at humo-gen.com, a version check is done using GitHub.
- The automatic update file can now be downloaded from GitHub.
- Added date and time in footer of PDF pages (by Yossi).
- Editor for persons: addeda << (first person in database) and >> (last person in database) button.
- Editor: if calculated age < 0 or > 120, a fault message will be shown.
- Editor: added a search field in list of places.
- Admin: editor can be selected in page "Latest changes". Also changes in families will be shown.
- Added a reset button in "Advanced search" form.
*** IMPROVED:**
- The CSS layout scripts are changed!
  Click after install once at [CTRL]-Renew browser. All files will be reloaded, and new settings will be used!
- Changed favorite icon.
- Updated jQuery and jQuery UI to most recent versions.
- Updated screenshot script html2canvas to most recent version.
- Changed slider scripts adapted to standard jQuery UI slider script.
- Admin pages: improved menu texts.
- Changed showing of age "xx years" into: "age xx years". 
- Improved PDF export (by Yossi).
- Editor: if a source doesn't have properly filled data, the link to the source will be yellow.
- Editor: a first profession can immediately be added if a new person (or partner or child) is added in the family tree.
- Editor: improved speed of browsing through GEDCOM numbers for large family trees.
- Improved showing of person that is totally filtered (using the privacy filter).
- Improved editing of worldmap for places including accent characters.
- Added phone numbers in PDF reports.
- Timeline: improved default settings.
- Improved showing of date, place and source by nickname.
- Improved link for source by person and source by family.
- Improved export of sources in PDF export.
- Improved showing of text by object.
- RTF export: improved export of sources and text by witnesses.
- Changed text by family residence into "Residence (family)".
*** BUGS:**
- Prevented error message if new installation is done.
- In some cases there was a faultmessage (pers_address_connect_source) in family tree check.
- Solved problem with database check for wrong dates.
- OpenStreetMap: some places were not processed properly, and not shown in OpenStreetMap page.

## Version 5.13 (26-06-2022)

TIP: Een nieuwe versie wordt aangekondigd in de nieuwsbrief. Aanmelden: https://humo-gen.com
*** INSTALLEREN:**
- We adviseren om ten minste PHP versie 7.4 te gebruiken (we testen in PHP versie 8.1.1).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: <https://sourceforge.net/projects/humo-gen/files> of: <https://humo-gen.com>
- HuMo-genealogy installeren of updaten:
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
*** TALEN:**
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
*** NIEUW:**
*** VERBETERD:**
- FPDF script vervangen door TFPDF script (door Yossi).
- Verbeterde weergave van roemeense en griekse letters in alle PDF rapportages (door Yossi).
- Berekening verbeterd van aantal jaren gehuwd (door Yossi).
- Familie bladzijde: als een persoon meerdere keren is gehuwd wordt OpenStreetMap bij elke gezin getoond.
- GEDCOM import: verbeterde opties voor vervangen of toevoegen van een GEDCOM bestand.
- GEDCOM import: importeren van tekst bij gebeurtenissen verbeterd.
- Link in mail naar wachtwoord vergeten bladzijde verbeterd.
- Verbeterde database controle.
- Zoekresultaten verbeterd bij personen met meerdere roepnamen.
- Muteren: verbeterde invoer van duitse datums.
*** BUGS:**
- Muteren: het was niet meer mogelijk een tweede, derde, etc. huwelijk te selecteren.
- Muteren: samenvoegen van adressen en bronnen werkte niet goed.
- Bij toevoegen van een tweede GEDCOM bestand werden t.o.r. @ tekens aan teksten toegevoegd.
- Wereldkaart voor Google: afstammelingen kunnen weer geselecteerd worden.
- GEDCOM import (met optie toevoegen): fout opgelost bij inlezen adressen van HuMo-genealogy GEDCOM bestand.

TIP: A new version will be announced in the newsletter. Subscribe here: https://humo-gen.com
*** INSTALL:**
- We advise to use at least PHP version 7.4 (we tested in PHP version 8.1.1).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: <https://sourceforge.net/projects/humo-gen/files> or: <https://humo-gen.com>
- Install or update HuMo-genealogy:
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.
*** LANGUAGES:**
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
*** NEW:**
*** IMPROVED:**
- Replaced FPDF script by TFPDF script (by Yossi).
- Improved romanian and greek characters in all PDF reports (by Yossi).
- Improved calculation of marriage years (by Yossi).
- Family page: if a person is multiple times marries, the OpenStreetMap is show with every family.
- GEDCOM import: improved settings for adding or replacing a GEDCOM file.
- GEDCOM import: improved processing of event texts.
- Improved link in mail to page for forgotten password.
- Improved database check.
- Improved search results for persons with multiple nicknames.
- Editor: improved processing of german dates.
*** BUGS:**
- Editor: it wasn't possible to select a second, third, etc. marriage.
- Editor: merging of adresses and sources didn't work properly.
- If a second GEDCOM file was added, @ signs were added in texts.
- Worldmap: it wasn't possible to select descendants.
- GEDCOM import (using append option): fixed bug in reading addresses of HuMo-genealogy GEDCOM file.

## Version 5.12 (26-05-2022)

TIP: Een nieuwe versie wordt aangekondigd in de nieuwsbrief. Aanmelden: https://humo-gen.com
*** INSTALLEREN:**
- We adviseren om ten minste PHP versie 7.4 te gebruiken (we testen in PHP versie 8.1.1).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: <https://sourceforge.net/projects/humo-gen/files> of: <https://humo-gen.com>
- HuMo-genealogy installeren of updaten:
1) Ga naar de beheer bladzijde.
2) Installeer de nieuwe HuMo-genealogy versie.
3) Vernieuw de beheer bladzijde. Een eventuele database update kan meteen worden uitgevoerd.
*** TALEN:**
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
*** NIEUW:**
- In de homepage kan nu een eigen script worden toegevoegd (door PCJS).
*** VERBETERD:**
- In sitemap.php wordt nu het volledige pad gebruikt.
- GEDCOM import: afbeeldingen van Geneanet kunnen gekoppeld worden via een bron bij een persoon.
- Improved scripts for PHP 8.1.1.
- Personen pop-up werkt beter met OpenStreetMap.
- Script voor muteren CMS bladzijden verbeterd.
- Muteren van adressen: muteren van bronnen verbeterd (niet meer via pop-up).
*** BUGS:**
- In diverse overzichten werden geen thumbnails getoond bij gebruiken van submappen.
- Muteren: selectie van plaatsen en afbeeldingen bij muteren van een bron werkte niet meer.
- Muteren: toevoegen en wijzigen van kleurmarkering bij nakomelingen werkte niet goed.
- Adres koppelingen bij een bron werden niet goed weergegeven.
- Muteren van bron bij adres gaf soms een foutmelding.
- GEDCOM export gebeurtenis militaire dienst: een deel van de tekst ontbrak.

TIP: A new version will be announced in the newsletter. Subscribe here: https://humo-gen.com
*** INSTALL:**
- We advise to use at least PHP version 7.4 (we tested in PHP version 8.1.1).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: <https://sourceforge.net/projects/humo-gen/files> or: <https://humo-gen.com>
- Install or update HuMo-genealogy:
1) Go to admin page.
2) Install new HuMo-genealogy version.
3) Renew admin page. A message will be shown if there is a database update.
*** LANGUAGES:**
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
*** NEW:**
- An own script can be added at the homepage (by PCJS).
*** IMPROVED:**
- In sitemap.php now a full path is used.
- GEDCOM import: pictures of Geneanet can now be connected using a source by a person.
- Improved scripts for PHP 8.1.1.
- Improved person pop-up if OpenStreetMap is used.
- Improved script for editing CMS pages.
- Address editor: changed editing of sources (no pop-up used anymore).
*** BUGS:**
- In several pages thumbnails were missing if subdirectories were used.
- Editor: selection of places and pictures didn't work in source editor.
- Editor: changing and adding of color mark by ancestors didn't work properly.
- Source: address connections were not properly shown.
- Edit source by address: there was sometimes a fault message.
- GEDCOM export: part of text by event militairy service was missing.

## Version 5.11 (23-04-2022)

TIP: Een nieuwe versie wordt aangekondigd in de nieuwsbrief. Aanmelden: https://humo-gen.com
*** INSTALLEREN:**
- We adviseren om ten minste PHP versie 7.4 te gebruiken (we testen in PHP versie 8.1).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: <https://sourceforge.net/projects/humo-gen/files> of: <https://humo-gen.com>
*** TALEN:**
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
*** NIEUW:**
- OpenStreetMap toegevoegd voor alle kaarten.
*** VERBETERD:**
- Verbeterde instellingen voor sql_mode (door Yossi).
- Aanpassingen gedaan voor PHP 8.1.1.
- Het bronnen systeem bij adressen is gewijzigd (aparte bron voor adres, en voor koppelingen naar persoon of gezin).
- Verbeterde familiekaart instellingen op de familie bladzijde.
*** BUGS:**
- Muteren: opslaan verbeterd van gedeeld adres zonder extra datum, rol of tekst.
- Subpage fout in fotoboek opgelost.
- GEDCOM export: diversen gebeurtenissen onbraken.
- GEDCOM export: afbeeldingen bij gezinnen ontbraken.
- GEDCOM import: Personen GEDCOM nummers met "I_1" werden niet goed verwerkt.
- Bij nieuwe PHP versies liep het admin instellingen scherm vast (opgelost door Yossi).
- In sommige gevallen werkten de linken bij personen in Google maps niet.

TIP: A new version will be announced in the newsletter. Subscribe here: https://humo-gen.com
*** INSTALL:**
- We advise to use at least PHP version 7.4 (we tested in PHP version 8.1).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: <https://sourceforge.net/projects/humo-gen/files> or: <https://humo-gen.com>
*** LANGUAGES:**
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
*** NEW:**
- Added OpenStreetMap to use with maps.
*** IMPROVED:**
- Improved settings for sql_mode (by Yossi).
- Improvements made for PHP 8.1.1.
- Changed address source system. Seperate sources for address and connections to person or family.
- Improved family page - family map setting.
*** BUGS:**
- Editor: improved saving of shared address without extra date, role or text.
- Solved subpage error in photoalbum.
- GEDCOM export: several events were missing.
- GEDCOM export: pictures connected to families were missing.
- GEDCOM import: didn't process person GEDCOM numbers like "I_1".
- Using a new PHP version the admin setting screen stopped (solved by Yossi).
- In some cases personlinks in Google maps didn't work.

## Version 5.10 (27-03-2022)

TIP: Een nieuwe versie wordt aangekondigd in de nieuwsbrief. Aanmelden: https://humo-gen.com
*** INSTALLEREN:**
- We adviseren om ten minste PHP versie 7.4 te gebruiken (we testen in PHP versie 8.1).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: <https://sourceforge.net/projects/humo-gen/files> of: <https://humo-gen.com>
*** TALEN:**
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
*** NIEUW:**
- Muteren: thumbnails in subdirectories worden gemaakt.
*** VERBETERD:**
- Fotoboek: foto's met status privacy worden niet meer weergegeven.
- Fotoboek: alleen gekoppelde foto's (aan de geselecteerde stamboom) worden nog getoond.
- Fotoboek: weergave van foto's in submappen verbeterd.
- Fotoboek: verbeterde verwerking van een (sub)directory als categorie.
- Nieuwe items toegevoegd aan tijdlijn van Australië (door Colin).
- Volgorde verbeterd van fotoboek categorieën.
- Muteren: selecteren van afbeeldingen werkt nu met een pop-up scherm.
- Muteren: het is nu mogelijk media bestanden te selecteren in sub-mappen.
- Muteren: bij toevoegen van een roepnaam kan nu ook op "Opslaan" worden geklikt.
- Muteren: een nieuw beroep kan nu in 1x worden toegevoegd.
- Muteren: verbeterde verwerking van opslag gebeurtenissen en adressen (gebruiker/ datum/ tijd).
- Muteren: bij selecteren van een gedeeld adres wordt ook tekst getoond.
- Muteren: tekstvak wordt groter weergegeven als tekst is ingevoerd (en er meerdere regels zijn).
- GEDCOM MyHeritage: tonen van adoptieouders verbeterd.
- Script voor privacy filter verbeterd.
*** BUGS:**
- De cache op de homepage voor grote stambomen gaf dubbele resultaten.
- Lijst achternamen: gaf een foutmelding bij weergave van alle namen.
- In sommige gevallen werkte het sorteren op datum niet goed.

TIP: A new version will be announced in the newsletter. Subscribe here: https://humo-gen.com
*** INSTALL:**
- We advise to use at least PHP version 7.4 (we tested in PHP version 8.1).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: <https://sourceforge.net/projects/humo-gen/files> or: <https://humo-gen.com>
*** LANGUAGES:**
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
*** NEW:**
- Editor: thumbnails in subdirectories are created.
*** IMPROVED:**
- Photobook: photo's with privacy status are no longer shown.
- Photobook: only connected photo's (to the selected family tree) are shown.
- Photobook: improved showing of photo's in subdir's.
- Photobook: improved processing of (sub)directory as category.
- Added new items to Australië timeline (by Colin).
- Improved order of photoalbum categories.
- Editor: selection of media is now done using a popup window.
- Editor: it's now possible to select media files in sub directories.
- Editor: it's now possible to click "Save" when adding a nickname.
- Editor: a new profession can be entered more easily.
- Editor: improved processing of event data and addresses (user/date/time update).
- Editor: text of address is shown when selecting a shared address.
- Editor: larger textfield is used when text is added (and multiple lines are added).
- GEDCOM MyHeritage: improved showing of adoption parents.
- Improved script for privacy filter.
*** BUGS:**
- Mainpage cache for large family trees gave double results.
- List of lastnames: error when all names were selected.
- In some cases sorting bij date didn't work properly.

## Version 5.9 (28-01-2022)

TIP: Een nieuwe versie wordt aangekondigd in de nieuwsbrief. Aanmelden: https://humo-gen.com
*** INSTALLEREN:**
- We adviseren om PHP versie 7.x te gebruiken (we testen in PHP versie 8.1).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: <https://sourceforge.net/projects/humo-gen/files> of: <https://humo-gen.com>
*** TALEN:**
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
*** NIEUW:**
- Beheer: grootte van database wordt getoond met optie om te optimaliseren.
- Muteren: broers en zussen toegevoegd in de blader pop-up.
- Partner toegevoegd in grafische parenteel (door Yossi).
*** VERBETERD:**
- Bij adressen overzicht en adressen selectie wordt de tekst getoond.
- SMTP mail instellingen worden nu gebruikt in alle mail formulieren.
- Aanpassingen gedaan voor PHP 8.1.
- Muteren: toevoegen en aanpassen van roepnamen verbeterd.
- Muteren: link om foto's te uploaden is nu altijd zichtbaar.
- Muteren: gebruiker toegevoegd in lijstje met laatste wijzigingen.
- Muteren: plaatsen bij gebeurtenissen kunnen geselecteerd worden in pop-up.
- Muteren: weergave van personen versneld in grote stambomen.
- De bladzijde "Plaatsen (bij persoon)" wordt nu veel sneller weergegeven.
- Database: connect_new_user en connect_changed_user toegevoegd.
- GEDCOM Import: de schijf letter wordt verwijderd van een volledig afbeeldingenpad (door Steve P).
*** BUGS:**
- Fout bij weergeven van citaties opgelost.
- Popup tekst viel soms buiten het scherm (door Bertho).
- In sommige gevallen werden foutmeldingen getoond bij adoptie ouders.
- In sommige gevallen werkte het zoekveld in het muteerscherm niet goed (door Chris).
- Enkele foutmeldingen opgelost bij een bezoeker die geen toegang heeft tot stambomen.
- GEDCOM import: in sommige gevallen ontbrak de tekst bij een afbeelding (object).

TIP: A new version will be announced in the newsletter. Subscribe here: https://humo-gen.com
*** INSTALL:**
- We advise to use PHP version 7.x (we tested in PHP version 8.1).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: <https://sourceforge.net/projects/humo-gen/files> or: <https://humo-gen.com>
*** LANGUAGES:**
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
*** NEW:**
- Admin page: size of database is shown and added option to optimize the database.
- Editor: added siblings in browse pop-up.
- Added spouses in Descendants Chart (by Yossi).
*** IMPROVED:**
- Text by addresses in list of addresses and address selection is shown.
- SMTP mail settings are now used in all mail forms.
- Added changes for PHP 8.1.
- Editor: improved editing and adding of nicknames.
- Editor: link to upload photo's is now always shown.
- Editor: added user in list of latest changes.
- Editor: event places can be selected in pop-up.
- Editor: improved speed of showing of persons in large family trees.
- Improved speed of page of "Places (by person)".
- Database: added connect_new_user and connect_changed_user.
- GEDCOM Import: remove drive designator from a full picture path (by Steve P).
*** BUGS:**
- Solved problem in showing of citations.
- Popup text sometimes outside of visible screen (by Bertho).
- In some cases fault messages were shown if there are adoption parents.
- Editor: in some cases the search field in did't work properly.
- Solved some error messages for visitors who don't have access to family trees.
- GEDCOM import: in some cases text by picture object was missing.

## Version 5.8.4 (03-12-2021)

TIP: Een nieuwe versie wordt aangekondigd in de nieuwsbrief. Aanmelden: https://humo-gen.com
*** INSTALLEREN:**
- We adviseren om PHP versie 7.x te gebruiken (we testen in PHP versie 8.0).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: <https://sourceforge.net/projects/humo-gen/files> of: <https://humo-gen.com>
*** TALEN:**
- Turkse en Friulische taal toegevoegd.
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
*** NIEUW:**
- Tekst bij extra namen wordt weergegeven.
- Muteren: gedoopt en begraven toegevoegd bij snel toevoegen van personen.
- Muteren: bij toevoegen van ouders kunnen nu snel namen worden ingevoerd.
- Muteren: afbeeldings ID wordt getoond bij muteren (voor toekomstig gebruik).
- Extra tekst bij adres wordt verwerkt en weergegeven.
*** VERBETERD:**
- Weergave van namen in diverse overzichten verbeterd.
- Verbeterde update controle.
*** BUGS:**
- Fanchart: het was niet mogelijk om 50% of 300% fanchart grootte te selecteren.
- Fanchart: verbeterde weergave van voettekst.

TIP: A new version will be announced in the newsletter. Subscribe here: https://humo-gen.com
*** INSTALL:**
- We advise to use PHP version 7.x (we tested in PHP version 8.0).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: <https://sourceforge.net/projects/humo-gen/files> or: <https://humo-gen.com>
*** LANGUAGES:**
- Added Turkish and Friulian language.
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
*** NEW:**
- Text by extra names is shown.
- Editor: added baptise and buried in person quick add form.
- Editor: it's now possible to quickly add names of parents.
- Editor: picture ID is shown (for future use).
- Extra text by address is processed and shown.
*** IMPROVED:**
- Improved showing of names in several reports.
- Improved update check.
*** BUGS:**
- Fanchart: it wasn't possible to select 50% or 300% fanchart size.
- Fanchart: improved showing of footer text.

## Version 5.8.3 (08-10-2021)

TIP: Een nieuwe versie wordt aangekondigd in de nieuwsbrief. Aanmelden: https://humo-gen.com
*** INSTALLEREN:**
- We adviseren om PHP versie 7.x te gebruiken (we testen in PHP versie 8.0).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: <https://sourceforge.net/projects/humo-gen/files> of: <https://humo-gen.com>
*** TALEN:**
- Added turkish language to HuMo-genealogy.
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
*** NIEUW:**
- De thema's "Sky blue" en "Sky blue clear" zijn aangepast. Minder lijntjes en iconen in de menu balk.
- GEDCOM export: naam van inzender kan worden gewijzigd, adres, land en e-mail adres kan worden toegevoegd.
- Overzicht plaatsen bij personen: plaatsen bij gebeurtenissen (o.a. beroepen) toegevoegd.
*** VERBETERD:**
- Lijst plaatsen bij persoon: alle woonplaatsen van een persoon worden getoond.
- PDF export ondersteunt nu 15 afbeeldingen (door Yossi).
- RTF export ondersteunt meerdere afbeeldingen.
- Lijst namen: standaard kolommen ingesteld op 2, standaard namen ingesteld op 100.
- De back-up bladzijde is verbeterd.
- GEDCOM export: datum, plaats en tekst toegevoegd bij beroepen.
- GEDCOM export: "2 TYPE deceased" wordt niet meer gebruikt als overlijden of begraaf gegevens zijn gebruikt.
- GEDCOM export: "2 _RUFNAME" gewijzigd in "2 _RUFN".
- GEDCOM export: bron titel aangepast.
- Muteren: na uploaden van een afbeelding, wordt die meteen geselecteerd.
- Personen samenvoegen: weergave van namen verbeterd.
*** BUGS:**
- Maanden selecteren werkte niet goed op de trouwdagen bladzijde.
- Muteren: bladeren door personen werkte niet goed.
- Muteren: het voorbeeld scherm werkte niet altijd goed.
- Muteren: plaatsen selecteren bij een nieuwe relatie werkte niet.
- Muteren: bij toevoegen van een gezin werd de gebruiker, datum en tijd niet opgeslagen.
- Muteren: default achternaam (van vader) bij nieuw kind ontbrak.
- GEDCOM import: de import stopte bij een object gekoppeld aan een bron.
- Wisselknop werkte niet goed bij verwantschapsberekening vanuit personen pop-up.
- Tekst pop-up paste niet altijd goed op het scherm.
- Admin favorieten verbeterd (blokkeert niet meer het toevoegen van personen).

TIP: A new version will be announced in the newsletter. Subscribe here: https://humo-gen.com
*** INSTALL:**
- We advise to use PHP version 7.x (we tested in PHP version 8.0).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: <https://sourceforge.net/projects/humo-gen/files> or: <https://humo-gen.com>
*** LANGUAGES:**
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
*** NEW:**
- Changed theme's "Sky blue" and "Sky blue clear". Less lines and icons in menu bar.
- GEDCOM export: submitter name can be changed, address, country and e-mail address can be added.
- Page places by person: added places by events (like occupations).
*** IMPROVED:**
- List places by person: all living places by person will be shown.
- PDF export supports now 15 pictures (by Yossi).
- RTF export supports multiple pictures.
- List names: changed default columns into 2, changed default number of names into 100.
- Improved backup page.
- GEDCOM export: added date, place and text for professions.
- GEDCOM export: don't use "2 TYPE deceased" if buried or death data is used.
- GEDCOM export: "2 _RUFNAME" changed into "2 _RUFN".
- GEDCOM export: changed source title.
- Editor: if a picture is uploaded, it will be selected.
- Merge persons: improved showing of names.
*** BUGS:**
- Selecting months at marriage anniversaries page didn't work properly.
- Editor: browsing through persons didn't work good.
- Editor: in some cases the preview page didn't work.
- Editor: couldn't select places when new relation was added.
- Editor: when adding a family, the user, date and time were not saved.
- Editor: default lastname (of father) was missing when adding a new child.
- GEDCOM import: the import stopped by an object connected to a source.
- Switch button didn't work properly when person pop-up link was used.
- The text pop-up didn't always fit at the screen.
- Improved admin favorites (no longer blocks adding of a new person).

## Version 5.8.2 (06-08-2021)

TIP: Een nieuwe versie wordt aangekondigd in de nieuwsbrief. Aanmelden: https://humo-gen.com
*** INSTALLEREN:**
- We adviseren om PHP versie 7.x te gebruiken (we testen in PHP versie 8.0).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: <https://sourceforge.net/projects/humo-gen/files> of: <https://humo-gen.com>
*** TALEN:**
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
*** NIEUW:**
*** VERBETERD:**
- Persoonslinken in diverse overzichten verbeterd.
- Hulp variabele pers_indexnr wordt niet meer gebruikt.
- Muteren: blader knoppen verbeterd.
- Muteren: muteerbladzijden aangepast.
- Muteren: alle items die gewijzigd zijn blijven nu zichtbaar.
- Muteren: bladzijde "Snel toevoegen familie" is verwijderd.
*** BUGS:**
- GEDCOM import: een object bij een bron werd niet goed verwerkt.
- Muteren: toevoegen van een afbeelding bij een bron was niet mogelijk.
- In bepaalde gevallen werkten de statistieken niet.
- Link van persoon naar muteerscherm werkte niet altijd goed.
- Chinese/ hongaarse naamweergave was niet meer goed.

TIP: A new version will be announced in the newsletter. Subscribe here: https://humo-gen.com
*** INSTALL:**
- We advise to use PHP version 7.x (we tested in PHP version 8.0).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: <https://sourceforge.net/projects/humo-gen/files> or: <https://humo-gen.com>
*** LANGUAGES:**
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
*** NEW:**
*** IMPROVED:**
- Improved links to persons in several reports.
- Help variable pers_indexnr is no longer used.
- Editor: improved browse buttons.
- Editor: changed editor pages.
- Editor: all edited items will remain visible now.
- Editor: removed page "Bulk add family members".
*** BUGS:**
- GEDCOM import: objects connected to a source weren't properly processed.
- Editor: it wasn't possible to add a picture by a source.
- In some cases the statistics didn't work.
- Improved link from person to editor page.
- Improved chinese/ hungarian name order.

## Version 5.8.1 (28-06-2021)

TIP: Een nieuwe versie wordt aangekondigd in de nieuwsbrief. Aanmelden: https://humo-gen.com
*** INSTALLEREN:**
- We adviseren om PHP versie 7.x te gebruiken (we testen in PHP versie 8.0).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: <https://sourceforge.net/projects/humo-gen/files> of: <https://humo-gen.com>
*** TALEN:**
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
*** NIEUW:**
- Methodes van begraven toegevoegd: resomeren, zeemansgraf en geschonken aan de wetenschap.
- In sommige gevallen werkt de automatische update niet. Er is nu een semi-automatische update toegevoegd.
*** VERBETERD:**
- Muteren: bronnen openen nu in het muteerscherm, niet meer in een pop-up scherm.
- Muteren: [+] en [-] wordt niet meer gebruikt bij beroepen, adressen, afbeeldingen en gebeurtenissen.
- PDF kwartierstaat nummering verbeterd.
- Snelheid verbeterd van stamboom controle.
- Muteren: duidelijke weergave van geselecteerde relatie (bij meerdere relaties).
- Maximale weer te geven leeftijd gewijzigd van 100 naar 120.
- Talen converter verbeterd (door Yossi).
- PHPMailer script bijgewerkt.
*** BUGS:**
- Als tijdstip van overlijden was toegevoegd, dan werd de datum en plaats dubbel getoond.
- Muteren: in sommige gevallen was het niet mogelijk te muteren.
- Muteren: bij een 2e huwelijk was het niet mogelijk items te verwijderen.
- Muteren: linken bij "Snel toevoegen familie" werkten niet goed.

TIP: A new version will be announced in the newsletter. Subscribe here: https://humo-gen.com
*** INSTALL:**
- We advise to use PHP version 7.x (we tested in PHP version 8.0).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: <https://sourceforge.net/projects/humo-gen/files> or: <https://humo-gen.com>
*** LANGUAGES:**
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
*** NEW:**
- Added methods of burial: resomated, sailor's grave and donated to science.
- In some cases the automatic update didn't work. Now there is a semi-automatic update.
*** IMPROVED:**
- Sources are now opened in the editor page, source pop-up is no longer used.
- Sources: [+] and [-] is no longer used for professions, addresses, pictures and events.
- Improved PDF ancestor numbering.
- Improved speed of family tree check.
- Editor: improved showing of selected of relation (if there are multiple relations).
- Changed maximum shown age from 100 to 120.
- Improved language editor (by Yossi).
- Updated PHPMailer script.
*** BUGS:**
- If time of death was used, date and place were shown double.
- In some cases the editor didn't work.
- Editor: it wasn't possible to remove items in a second marriage.
- Editor: links in "Bulk add family" didn't work properly.

## Version 5.8 (20-05-2021)

Deze lijst is inclusief wijzigingen van 5.7.3.1 en 5.7.3.2.
TIP: Een nieuwe versie wordt aangekondigd in de nieuwsbrief. Aanmelden: https://humo-gen.com
*** INSTALLEREN:**
- We adviseren om PHP versie 7.x te gebruiken (we testen in PHP versie 8.0).
- Gebruik indien mogelijk een beveiligde website met een https:// link.
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: <https://sourceforge.net/projects/humo-gen/files> of: <https://humo-gen.com>
*** TALEN:**
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
*** NIEUW:**
- Willekeurige foto op homepage is nu aanklikbaar (met lightbox effect).
- Foto's worden nu geopend in GLightbox. Zoomen en bladeren is mogelijk.
- Mailformulier: meerdere e-mail adressen mogelijk (door Yossi).
- Muteren: bij archieven Familysearch en WieWasWie toegevoegd.
*** VERBETERD:**
- De homepage wordt sneller weergegeven bij grote stambomen m.b.v. een cache. De cache wordt elke 2 uur vernieuwd.
- Muteren: persoon scherm versneld voor grote stambomen.
- De spaanse taal blijkt mexicaans te zijn. Dit is aangepast, er is nu een aparte spaanse en mexicaanse taal.
- Muteren: bij toevoegen van bronnen wordt de lijst beter gesorteerd.
- Scripts aangepast voor PHP 8.
- Controle verbeterd voor update van HuMo-genealogy.
- Muteren: weergave van vertaalde datums verbeterd.
- Muteren: als een andere persoon wordt gezocht of geselecteerd, dan wordt het 1e tabblad geopend.
- Muteren: bron-connectie items kunnen leeg worden gemaakt.
- Muteren: na GEDCOM import van een één ouder gezin, kunnen de kinderen worden gemuteerd.
*** BUGS:**
- Bij bron weergave ontbrak de text (als er geen titel is).
- Muteren: bij toevoegen ouders kreeg de 2e ouder een verkeerd GEDCOM nummer.
- Verwantschapsberekening: verbeterd zoeken met GEDCOM nummer.
- De optie "Alleen bron titel tonen" werkte niet goed.
- Muteren: Bij verwijderen van een adres verdween de menu balk.
- Kwartierstaat PDF uitvoer gaf fouten.
- Muteren: in sommige gevallen werd "SECURED PAGE" getoond.
- Foto pop-up: teksten met meerdere regels worden nu goed weergegeven.

This list includes changes of 5.7.3.1 en 5.7.3.2.
TIP: A new version will be announced in the newsletter. Subscribe here: https://humo-gen.com
*** INSTALL:**
- We advise to use PHP version 7.x (we tested in PHP version 8.0).
- If possible use a website containing secured https:// link.
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: <https://sourceforge.net/projects/humo-gen/files> or: <https://humo-gen.com>
*** LANGUAGES:**
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
*** NEW:**
- Random photo at homepage can be opened using lightbox.
- Photo's are can be opened in GLightbox. It's possible to browse and zoom in foto's.
- Mailform: possibility to use multiple mail addresses (by Yossi).
- Editor: added Familysearch and WieWasWie in archives.
*** IMPROVED:**
- Homepage is shown faster for large family trees using a cache.
- Editor: improved speed of person screen for large family trees.
- Spanish language seems to be mexican. This is changed, now there is a seperate spanish and mexican language.
- Editor: if source is added, the source list ordering is improved.
- Improved scripts for PHP 8.
- Improved update check of HuMo-genealogy.
- Editor: improved translation of dates.
- Editor: if another person is found or selected, the first tab is opend.
- Editor: source connection items can be emptied.
- Editor: if GEDCOM import is used, children of one parent family can be edited.
*** BUGS:**
- Source text was missing if there was no title.
- Editor: when adding parents, the second parent got a wrong GEDCOM number.
- Relationship editor: improved GEDCOM number search.
- Option: "Only show source title" didn't work properly.
- Editor: menu disappeared when removing an address.
- Some problems solved in PDF export of ancestor sheet.
- Editor: in some cases "SECURED PAGE" was shown.
- Photo pop-up: multiple text lines are now shown properly.

## Version 5.7.3 (11-04-2021)

TIP: Een nieuwe versie wordt aangekondigd in de nieuwsbrief. Aanmelden: https://humo-gen.com
*** INSTALLEREN:**
- We adviseren om PHP versie 7.x te gebruiken (we testen in PHP versie 8.0).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: <https://sourceforge.net/projects/humo-gen/files> of: <https://humo-gen.com>
*** TALEN:**
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
*** NIEUW:**
- Bij getuigen wordt nu de plaats en text weergegeven.
*** VERBETERD:**
- Tonen van persoon GEDCOM nummer gewijzigd van #5 naar volledig nummer: [I5].
- Muteren: er zijn GEDCOM bestanden met afwijkende GEDCOM nummering, daarom moet nu bij zoeken het volledige ID worden gebruikt.
- Muteren: selecteren van favorieten verbeterd.
- Muteren: genereren van nieuw GEDCOM nummer verbeterd.
*** BUGS:**
- Muteren: na selecteren met GEDCOM nummer werd een persoon verkeerd opgeslagen.

TIP: A new version will be announced in the newsletter. Subscribe here: https://humo-gen.com
*** INSTALL:**
- We advise to use PHP version 7.x (we tested in PHP version 8.0).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: <https://sourceforge.net/projects/humo-gen/files> or: <https://humo-gen.com>
*** LANGUAGES:**
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
*** NEW:**
- Place and text by witnesses is now shown.
*** IMPROVED:**
- Show person GEDCOM number is changed from #5 into full GEDCOM number: [I5].
- Editor: because there are GEDCOM files that uses other GEDCOM numbering, it's now needed to use a full GEDCOM number in search.
- Editor: improved selection of favorites.
- Editor: improved generation of new GEDCOM number.
*** BUGS:**
- Editor: after searching for GEDCOM number a person wasn't save properly.

## Version 5.7.2 (04-04-2021)

TIP: Een nieuwe versie wordt aangekondigd in de nieuwsbrief. Aanmelden: https://humo-gen.com
*** INSTALLEREN:**
- We adviseren om PHP versie 7.x te gebruiken (we testen in PHP versie 8.0).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: <https://sourceforge.net/projects/humo-gen/files> of: <https://humo-gen.com>
*** TALEN:**
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
*** NIEUW:**
- Zoekveld toegevoegd op bronnen bladzijde.
*** VERBETERD:**
- Muteren: de optie "Gedeelde bron" is niet meer nodig en is verwijderd.
- Muteren: verbeterde indeling zoekvelden voor personen.
- Muteren: het is nu mogelijk om een MP4 bestand te uploaden.
- Zoeken in verwantschapsberekening is aangepast.
*** BUGS:**
- Muteren: verkeerde datum verwerking in "Snel toevoegen family"

TIP: A new version will be announced in the newsletter. Subscribe here: https://humo-gen.com
*** INSTALL:**
- We advise to use PHP version 7.x (we tested in PHP version 8.0).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: <https://sourceforge.net/projects/humo-gen/files> or: <https://humo-gen.com>
*** LANGUAGES:**
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
*** NEW:**
- Added a searchfield at sources page.
*** IMPROVED:**
- Editor: option "Shared source" is no longer needed and removed.
- Editor: improved lay-out person searchfield.
- Editor: it's now possible to upload a MP4 file.
- Changed search in relationship calculator.
*** BUGS:**
- Editor: wrong processing of dates in "Bulk add family members"

## Version 5.7.1 (20-03-2021)

TIP: Een nieuwe versie wordt aangekondigd in de nieuwsbrief. Aanmelden: https://humo-gen.com
*** INSTALLEREN:**
- We adviseren om PHP versie 7.x te gebruiken (we testen in PHP versie 8.0).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: <https://sourceforge.net/projects/humo-gen/files> of: <https://humo-gen.com>
*** TALEN:**
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
*** VERBETERD:**
- Muteren: bij datum kan een volledige maandnaam worden ingevoerd.
- Muteren: bij voorvoegsels worden spaties automatisch omgezet naar een _ teken.
- Muteren: in datum veld wordt "en" vertaald.
- Weergave van bron titel en bron tekst verbeterd.
- Inlezen van teksten met referentie verbeterd.
- Muteren: bij personen geboren of gedoopt langer dan 120 jaar geleden wordt automatisch het privacy filter ingesteld.
*** BUGS:**
- PDF Parenteel: bij kinderen werd een verkeerde partner getoond.
- Toevoegen gebruikersnotitie werkte niet meer.
- Favorieten werkten niet als url_rewrite optie aan staat.
- Muteren: automatisch sorteren van kinderen werkte niet meer.
- Soms ontbrak in het menu "Google Maps".
- Nieuw GEDCOM nummer genereren werkte niet goed bij teksten.
- Bladzijde verwantschapsberekening verbeterd.
- Muteren: bladeren door personen werkte niet altijd goed.

TIP: A new version will be announced in the newsletter. Subscribe here: https://humo-gen.com
*** INSTALL:**
- We advise to use PHP version 7.x (we tested in PHP version 8.0).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: <https://sourceforge.net/projects/humo-gen/files> or: <https://humo-gen.com>
*** LANGUAGES:**
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
*** IMPROVED:**
- Editor: it's now possible to use a full monthname in date field.
- Editor: a space in the prefix will be automatically converterd into a _ character.
- Editor: "and" is now translated in date field.
- Improved showing of source title and source text.
- Improved reading of referenced texts.
- Editor: privacy filter is automatic set if person is born or baptised longer then 120 years ago.
*** BUGS:**
- PDF Descendant report: by children a wrong partner was shown.
- User couldn't add a usernote anymore.
- Favourites didn't work if url_rewrite option was used.
- Editor: automatic ordering of children didn't work anymore.
- In some cases the item "Google Maps" was missing in the menu.
- Reassign of new GEDCOM numbers didn't work properly for texts.
- Improved relationship calculator page.
- Editor: browsing through persons didn't work properly in some cases.

## Version 5.7 (01-03-2021)

Speciale HuMo-genealogy versie 5.7 "Adressen en Bronnen":
- LET OP: deze versie bevat een database update. Het is aan te raden eerst een back-up te maken van de database!
- Importeren, exporteren, muteren en tonen van bronnen en adressen volledig herzien.
- De items "Adressen" en "Gedeelde adressen" zijn samengevoegd.
- De items "Bronnen" en "Gedeelde bronnen" zijn samengevoegd.

TIP: Een nieuwe versie wordt aangekondigd in de nieuwsbrief. Aanmelden: https://humo-gen.com
*** INSTALLEREN:**
- We adviseren om PHP versie 7.x te gebruiken (we testen in PHP versie 8.0).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: <https://sourceforge.net/projects/humo-gen/files> of: <https://humo-gen.com>
*** TALEN:**
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
*** VERBETERD:**
- Verbeterd Google Maps beheer (door Yossi).
- Verbeterde weergave van Joodse datums bij PHP > 5.5 (door Yossi).
- Muteren: datums worden nu vertaald bij muteer schermen.
- Spatie verwijderd voor een plaats als datum ontbreekt.
- Bij verwantschapsberekening de help tekst onder het ? teken gezet.
- Verbeterde database controle.
- Weergeven van relatie type bij kinderen is verbeterd.
- Layout van muteerschermen verbeterd.
- Muteren: zoeken en selecteren van personen is verbeterd.
- GEDCOM import: inlezen van "2 _ALIA" verbeterd.
*** BUGS:**
- Favorieten werkte niet meer.
- Selecteren van timeline instellingen werkte niet goed.
- Probleem in modules opgelost van homepage.
- Google maps toonde soms verkeerde gegevens bij een persoon (door Yossi).
- Muteren: fout opgelost bij wijzigen van volgorde van relaties/ huwelijken.
- Controle stamboom gaf soms een onterechte pers_address_source waarschuwing.
- Muteren: geen foutmelding meer na opnieuw inlezen van een GEDCOM bestand.
- Muteren: een (dubbel) voorvoegsel bij sneltoevoegen van een gezin wordt nu goed verwerkt.
- Inlezen van GEDCOM tag _WITN verbeterd.
- Gebruikersgroep instelling "Alleen titels van bronnen weergeven" werkte niet meer.

Special HuMo-genealogy version 5.7 "Addresses and Sources":
- This version contains a database update. We advise to back-up the database first!
- Improved import, export, editing and showing of sources and addresses.
- Items "Addresses" and "Shared addresses" combined.
- Items "Sources" and "Shared sources" combined.

TIP: A new version will be announced in the newsletter. Subscribe here: https://humo-gen.com
*** INSTALL:**
- We advise to use PHP version 7.x (we tested in PHP version 8.0).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: <https://sourceforge.net/projects/humo-gen/files> or: <https://humo-gen.com>
*** LANGUAGES:**
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
*** IMPROVED:**
- Favourites didn't work anymore.
- Improved Google Maps administration.
- Improved showing of Jewish dates for PHP > 5.5 (by Yossi).
- Editor: dates are translated in editor screens.
- Removed space before place if date is missing.
- At the relationship calculator moved the help in the ? popup.
- Improved check of database integrity.
- Improved showing of relation type at children.
- Improved layout of editor screens.
- Editor: improved search and selection of a person.
- GEDCOM import: improved processing of "2 _ALIA".
*** BUGS:**
- Selection of timeline settings didn't work properly.
- Solved problem in main page modules.
- Google maps sometimes showed wrong data at a person (by Yossi).
- Editor: solved problem with changing order of relations and marriages.
- Family tree data check sometimes generated a faulty pers_address_source message.
- Editor: solved fault message if a new GEDCOM file was read.
- Editor: a (double) name prefix is now properly processed with bulk add of a family.
- Improved processing of GEDCOM tab _WITN.
- Usergroup setting "Only show source titles" didn't work anymore.

## Version 5.6.2 (25-12-2020)

TIP: Een nieuwe versie wordt aangekondigd in de nieuwsbrief. Aanmelden: https://humo-gen.com
*** INSTALLEREN:**
- We adviseren om PHP versie 7.x te gebruiken (we testen in PHP versie 8.0).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: <http://sourceforge.net/projects/humo-gen/files> of: <http://humo-gen.com>
*** TALEN:**
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
*** NIEUW:**
- HuMo-genealogy kan nu worden gebruikt met PHP 8.
- Bij een standaard adres kan een postcode worden toegevoegd.
*** VERBETERD:**
- Verbeterde database update als een oude HuMo-gen versie wordt ge-update.
- GEDCOM import: meerdere regels text bij de titel van een object worden nu ingelezen.
- GEDCOM import PRO-GEN: inlezen van CONC verbeterd voor verschillende versies van PRO-GEN.
- Wachtwoord vergeten formulier is aangepast. Nieuwe optie: admin -> beheer -> instellingen "Wachtwoord herstel e-mail adres".
- Bronnen bij gedeelde adressen worden getoond.
- Muteren verbeterd van beroepen.
- Muteren: bij verlaten van de bladzijde zonder opslaan wordt een waarschuwing getoond.
- Datum weergaven aangepast bij woonplaatsen, beroepen en gebeurtenissen.
*** BUGS:**
- Wachtwoord vergeten optie werkte niet.
- In bepaalde gevallen lukte het niet om uit te loggen.
- Bron bij gezinstekst werd niet getoond.
- Volgorde van beroepen was soms niet goed.

TIP: A new version will be announced in the newsletter. Subscribe here: https://humo-gen.com
*** INSTALL:**
- We advise to use PHP version 7.x (we tested in PHP version 8.0).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: <http://sourceforge.net/projects/humo-gen/files> or: <http://humo-gen.com>
*** LANGUAGES:**
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
*** NEW:**
- HuMo-genealogy can now be used with PHP 8.
- By standard address zip code can be added.
*** IMPROVED:**
- Improved database update if older HuMo-gen version is updated to a recent version.
- GEDCOM import: multiple lines by titl of object are now processed.
- GEDCOM import PRO-GEN: processing of CONC improved of several PRO-GEN versions.
- Changed password retreival form. New option: admin -> Control -> Settings -> "Password retreival e-mail address"
- Sources are shown by shared addresses.
- Improved editing of profession.
- Editor: when leaving the editor without saving a message is shown.
- Changed showing of date at living places, occupations and events.
*** BUGS:**
- Password retreival option didn't work.
- In some cases log off didn't work.
- Source by family text wasn't shown.
- In some cases the order of occupations was wrong.

## Version 5.6.1 (29-11-2020)

TIP: Een nieuwe versie wordt aangekondigd in de nieuwsbrief. Aanmelden: https://humo-gen.com
*** INSTALLEREN:**
- Wij adviseren om PHP versie 7.x te gebruiken (er is getest in PHP versie 7.4.6).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: <http://sourceforge.net/projects/humo-gen/files> of: <http://humo-gen.com>
*** TALEN:**
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
*** NIEUW:**
- In deze versie zitten enkele kleine database updates!
- Het is nu mogelijk om afbeeldingen in de database te laten staan bij het inlezen van een GEDCOM bestand (o.a. voor Geneanet).
- Bij de indexen wordt een camera icoon getoond als er foto's zijn.
- Muteren: bij een plaats kan nu ook tekst en een telefoonnummer worden gemuteerd.
*** VERBETERD:**
- In het gezinsscherm wordt nu een extra ruimte getoond tussen de kinderen.
- In het gezinsscherm worden nu eigen linken weergegeven bij vader en moeder.
- Personen met privacy restricties worden niet meer getoond in de verjaardagen en trouwdagen lijst.
- Muteren: bij toevoegen van een bestaand kind aan ouders worden al gekoppelde ouders getoond.
- Muteren: selecteren van een stamboom verbeterd bij o.a. maken van thumbnails.
- Muteren gezin: man en vrouw vervangen door persoon 1 en persoon 2.
- Gedom import: de doopdatum, huwelijksgetuigen en doopheffers van Geneanet/ Geneweb worden nu goed verwerkt.
- Gebruikersgroep instelling "Woonplaats weergeven" gewijzigd in: "Woonplaats en adres weergeven".
*** BUGS:**
- Uitgebreid zoeken gaf bij zoeken op voornaam soms dubbele personen in de resultaten.
- In sommige gevallen was de volgorde van letters in de alfabet regel fout.
- Gezinsscherm: de Google maps optie wordt niet meer getoond bij de instellingen als de Google maps tabel is gewist.
- Bij stamboom controle "controleer consistentie van datums" enkele vertaal fouten aangepast.

TIP: A new version will be announced in the newsletter. Subscribe here: https://humo-gen.com
*** INSTALL:**
- We advise to use PHP version 7.x (we tested in PHP version 7.4.6).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: <http://sourceforge.net/projects/humo-gen/files> or: <http://humo-gen.com>
*** LANGUAGES:**
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
*** NEW:**
- This version contains some small database updates!
- It's now possible to store pictures in the database when reading a GEDCOM file (especially for Geneanet).
- A camera icon is shown in the indexes of photo's are available.
- Editor: it's now possible to edit text and a phone number by places.
*** IMPROVED:**
- Added an extra empty line between children in family screen.
- There are now seperate father and mother links in family screen.
- Don't show persons in birthday and anniversary list with privacy restrictions.
- Editor: when adding an existing child to a family, allready connected parents now shown in the selection list.
- Editor: improved selection of family tree for thumbnail creation.
- Editor family: replaced man & woman by person 1 & person 2.
- Gedcom import: baptise date, marriage witnesses and godfather of Geneanet/ Geneweb are now properly processed.
- User group setting "Show residence" changed into: "Show residence and address".
*** BUGS:**
- In extended search there were sometimes double persons in the results (when searching for firstname).
- In some cases the ordering of letters in the alphabet line was wrong.
- Family screen: Google maps settings is now hidden if the Google maps table is erased.
- Improved some language faults for dutch language in consistency dates check (in familytree data check).

## Version 5.6 (13-06-2020)

TIP: Een nieuwe versie wordt aangekondigd in de nieuwsbrief. Aanmelden: https://humo-gen.com
*** INSTALLEREN:**
- Wij adviseren om PHP versie 7.x te gebruiken (getest in PHP versie 7.4.6).
- Gebruik de automatische update in HuMo-genealogy of ga naar de download bladzijde, voor een handmatige update: <http://sourceforge.net/projects/humo-gen/files> of: <http://humo-gen.com>
*** TALEN:**
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
*** NIEUW:**
- De naam "HuMo-gen" is gewijzigd naar "HuMo-genealogy" (de websites humo-gen.com en www.humogen.com blijven hetzelfde).
*** VERBETERD:**
- Mail instellingen nu te wijzigen in HuMo-genealogy (door Kai Mahnke).
- Verbeterd mail.php script voor gebruik met smtp mail.
- Oude PHP code verwijderd.
- Verbeterde teksten bij controle van admin login gegevens.
*** BUGS:**
- Probleem opgelost voor PHP 7.4 (foutmelding: Trying to access array offset).
- Linken in verjaardagenlijst werkten niet meer met optie url_rewrite aan.
- Uitgebreid zoeken naar "Onderzoek status", beroepen en getuigen werkte niet meer.
- Talen editor: opslaan van talen werkte niet goed meer.
- Probleem opgelost in selectie van standaard tijdlijn selectie.

TIP: A new version will be announced in the newsletter. Subscribe here: https://humo-gen.com
*** INSTALL:**
- We advise to use PHP version 7.x (tested in PHP version 7.4.6).
- Use the automatically update method in HuMo-genealogy or go to download page, for manual update: <http://sourceforge.net/projects/humo-gen/files> or: <http://humo-gen.com>
*** LANGUAGES:**
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
*** NEW:**
- Changed name "HuMo-gen" into "HuMo-genealogy" (websites humo-gen.com and www.humogen.com don't change).
*** IMPROVED:**
- Mail settings can be changed in HuMo-genalogy (by Kai Mahnke).
- Improved mail.php script for use with smtp mail.
- Removed old PHP code.
- Improved texts for admin login checks.
*** BUGS:**
- Problem solved for PHP 7.4 (fault message: Trying to access array offset).
- URL's in birthdaylist didn't work with option url_rewrite enabled.
- Advanced search for "Research status", profession and witnesses didn't work.
- Language editor: it wasn't possible to save languages anymore.
- Solved problem in selecting default timeline setting.

## Version 5.5.2 (02-05-2020)

*** INSTALLEREN:**
- Wij adviseren om PHP versie 7.x te gebruiken.
- Gebruik de automatische update in HuMo-gen of ga naar de download bladzijde, voor een handmatige update: <http://sourceforge.net/projects/humo-gen/files> of: <http://humo-gen.com>
*** TALEN:**
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
*** NIEUW:**
- Muteren: het is nu mogelijk om een datum met tekst vermoedelijk/geschat/berekend in te voeren.
*** VERBETERD:**
- Publicatie link bij bron opent in nieuw venster.
- Gedcom import: 2 TYPE aka bij naam wordt nu weergegeven als "Ook bekend als".
- Gedcom import: verbeterde invoer van namen (geen dubbele spaties meer).
- Muteren: enkele overbodige select knoppen verwijderd.
- Muteren: verbeterde code om kinderen en echtgenoten toe te voegen met GEDCOM-nummers.
- Muteren: selecteren van getuigen verbeterd (o.a. voor grote stambomen).
- Muteren: "[+] Alle" link verbeterd.
- Verbeterde module "Willekeurige foto".
*** BUGS:**
- Muteren: een editor kon niet meer inloggen.
- Muteren: de lijst met laatste wijzigingen werkte niet goed.
- Gedcom export: status werd niet meer getoond.
- Installeren werkte niet altijd goed meer.

*** INSTALL:**
- We advise to use PHP version 7.x.
- Use the automatically update method in HuMo-gen or go to download page, for manual update: <http://sourceforge.net/projects/humo-gen/files> or: <http://humo-gen.com>
*** LANGUAGES:**
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
*** NEW:**
- Editor: it's now possible to add a text estimated/calculated/interpreted by date.
*** IMPROVED:**
- Source publication link now opens in a new browser screen.
- Gedcom import: 2 TYPE aka by name is now shown as "Also known as".
- Gedcom import: improved import of names (no more double spaces in names).
- Editor: removed some unnecessary select buttons.
- Editor: improved code to add children and spouses using GEDCOM numbers.
- Editor: improved selection of witnesses (especially for large family trees).
- Editor: improved "[+] All" link.
- Improved module "Random photo".
*** BUGS:**
- An editor couldn't login the admin family trees.
- Editor: list latest changes didn't work properly.
- Gedcom export: status wasn't shown anymore.
- Installation didn't work properly in some cases.

Versie 5.5.1 snel vrijgegeven, zonder verdere teksten. Bug opgelost voor meerdere editors.

## Version 5.5 (27-03-2020)

Deze versie werkt alleen met PHP versie 5.5.0 en nieuwere versies!
*** INSTALLEREN:**
- Gebruik de automatische update in HuMo-gen of ga naar de download bladzijde, voor een handmatige update: <http://sourceforge.net/projects/humo-gen/files> of: <http://humo-gen.com>
*** TALEN:**
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
*** NIEUW:**
- Muteerscherm: directe linken toegevoegd naar enkele online archieven.
- In het muteer scherm is nu een optionele weergave gemaakt van data uit Open Archieven (door Huub Mons en Bob Coret).
- Muteren: lijstje toegevoegd met laatste wijzigingen.
*** VERBETERD:**
- De help bladzijde is herzien.
- De teksten van het help bestand zijn toegevoegd aan de taalbestanden.
- Grammatica en tekst fouten opgelost in Nederlandse taal (door Software Tester).
- Muteren: verbeterd toevoegen van bestaand kind aan ouders.
- De linken zijn aangepast.
  index.php?database=humo_
  is nu:
  index.php?tree_id=1
- Verbeterde opslag en verwerking van wachtwoorden in de database.
- Tonen van lange website titel in mobiele versie verbeterd.
- Session_regenerate toegevoegd.
- Als een nieuwe database met HuMo-gen wordt gemaakt, dan wordt nu collatie utf8_general_ci ingesteld.
- Verwijderd: verouderd get_magic_quotes_gpc() commando (verouderd in PHP 5.4.0).
*** BUGS:**
- Gedcom van Aldfaer 8 kan worden ingelezen.
- Opmaak fout opgelost bij grafische parenteel.
- Homepage template: link uitgebreid zoeken was niet goed afgesloten.

- This version only works with PHP version 5.5.0 and newer versions!
*** INSTALL:**
- Use the automatically update method in HuMo-gen or go to download page, for manual update: <http://sourceforge.net/projects/humo-gen/files> or: <http://humo-gen.com>
*** LANGUAGES:**
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
*** NEW:**
- Editor: added direct links to some online archives.
- In editor screen there is a optional presentation of data from Open Archives (by Huub Mons and Bob Coret).
- Edtior: added a list to find latest changes.
*** IMPROVED:**
- Changed help page.
- Added the help texts to the languages files.
- Improved grammar and solved text faults in dutch language (by Software Tester).
- Editor: improved selection of existing child to parents.
- URL's are changed:
  index.php?database=humo_
  is changed into:
  index.php?tree_id=1
- Improved saving and processing of passwords in the database.
- Improved showing of website title in mobile website.
- Added session_regenerate.
- If a new database is created using HuMo-gen, then collation utf8_general_ci is used.
- Removed deprecated get_magic_quotes_gpc() command (deprecated in PHP 5.4.0).
*** BUGS:**
- It's now possible to read gedcom from Aldfaer 8 program.
- Solved lay-out bug in graphical descendant report.
- Homepage template: link extended search wasn't properly closed.

## Version 5.4 (14-12-2019)

*** INSTALLEREN:**
- Gebruik de automatische update in HuMo-gen of ga naar de download bladzijde, voor een handmatige update: <http://sourceforge.net/projects/humo-gen/files> of: <http://humo-gen.com>
*** TALEN:**
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
*** NIEUW:**
- Poolse taal toegevoegd (door Jarosław Bochenek).
- Template systeem voor de genealogische homepage! Het is nu mogelijk deze bladzijde volledig aan te passen met modules.
- Trouwdagen toegevoegd bij Verjaardagen lijst (door Yossi).
- Het stamboom hoofdmenu is nu een template! Het is nu mogelijk het stamboom hoofdmenu zelf in te delen.
- De rechter kolom van de stamboom homepage is nu zichtbaar op mobiele apparaten (nodig voor het nieuwe template systeem).
*** VERBETERD:**
- Admin -> Instellingen bladzijden heeft nu tabbladen.
- PDF watermerk ondersteunt nu ook speciale karakters (zoals ë, ï).
- Verbeterde code in list.php (by kintree).
- UTF-8 codering aangezet in mail script (door Yossi).
*** BUGS:**
- In sommige gevallen ging het selecteren van een stamboom bij een gebruiker fout.
- In sommige gevallen werkten de foto album categoriën niet goed.
- MyHeritage gedcom import: bij personen stond (?) bij de naam.
- Bij verwijderen van een favoriet werkte het sorteren van favorieten niet goed meer.
- Inlezen van gedcom verbeterd voor MySQL 5.7 (door Yossi).
- Probleem opgelost bij in- en uitschakelen van update controle.

- ENGELS:
*** INSTALL:**
- Use the automatically update method in HuMo-gen or go to download page, for manual update: <http://sourceforge.net/projects/humo-gen/files> or: <http://humo-gen.com>
*** LANGUAGES:**
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
*** NEW:**
- Added polish language (by Jarosław Bochenek).
- Template system for the genealogical homepage! It's now possible to change this page by using modules.
- Added wedding anniversaries to Anniversary list (by Yossi).
- The family tree homepage is now a template! It's possible to re-arrange th family tree homepage yourself!
- Right column in family tree homepage is now visible at mobile devices (needed for new template system).
*** IMPROVED:**
- Admin -> Settings page now uses tabs.
- PDF watermark now supports extended characters (like ë and ï).
- Improved code in list.php (by kintree).
- Added UTF-8 code in mail script (by Yossi).
*** BUGS:**
- In some cases there was een error when selecting a family tree in the user settings.
- In some cases there was a problem using photo album categories.
- MyHeritage gedcom import: person names had (?) text in name.
- When a favourite was removed, there was a problem with sorting the favourites.
- Improved reading of gedcom for MySQL 5.7 (by Yossi).
- Solved problem with enabling/ disabling of update check.

## Version 5.3 (01-09-2019)

Klik na installeren 1x op [CTRL]-Vernieuwen in de browser. De website wordt dan opnieuw geladen met de goede instellingen!
*** INSTALLEREN:**
- Gebruik de automatische update in HuMo-gen of ga naar de download bladzijde, voor een handmatige update: <http://sourceforge.net/projects/humo-gen/files> of: <http://humo-gen.com>
* Er wordt een database update gedaan!
*** TALEN:**
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
*** NIEUW:**
- Grotere letters ingesteld voor alle bladzijden.
- Nieuwe admininistratie bladzijde: HuMo-gen extensies.
- In Admin -> Beheer -> Extensies kunnen talen worden aan/ uitgezet.
- In Admin -> Beheer -> Extensies kunnen thema's worden aan/ uitgezet.
- Debug front/ admin opties toegevoegd.
- Taal Indonesisch toegevoegd.
*** VERBETERD:**
- Alle thema's verbeterd voor gebruik met smartphones en tablets.
- Bezoekers kunnen nu thema's selecteren door te klikken op een screenshot van het thema.
- Verbeterde database update scripts. Oude databases worden sneller bijgewerkt, de status wordt getoond.
- Link naar internationale HuMo-gen website aangepast.
- Verbeterd Italiaans help bestand (door Levit).
- Gedcom inlezen: toon de server time-out instelling.
- ID's aangepast naar INT(10) in tabellen voor grote stambomen die regelmatig opnieuw worden ingelezen.
- Verbeterde selectie van een stamboom als er restricties zijn ingesteld.
- Muteren: verbeterde mogelijkheden om ouders toe te voegen bij een persoon.
- Tekst aan onderzijde registratie formulier verbeterd.
- Nieuwste PHPMailer scripts gebruikt.
- Gedcom import: verbeterde invoer van zeer hoge gedcom nummers.
- Update controle nu met https link.
*** BUGS:**
- Enkele fouten opgelost in parenteel (by Kintree).
- Enkele bugs opgelost bij muteren met snel toevoegen van familie.
- "Naturalize" vertaald naar: "Naturalise". "Death cause" vertaald naar: "Cause of death".
- Als de hebreeuwse opties werden gebruikt, dan konden geen gebeurtenissen worden gemuteerd (door Yossi).
- Extra instellingen bij gebruikers werkten niet goed (toon/ verberg stambomen voor gebruikers).
- Verbeterde status instelling bij de CMS bladzijden (door Levit).

- ENGELS:
Click after install once at [CTRL]-Renew browser. All files will be reloaded, and new settings will be used!
*** INSTALL:**
- Use the automatically update method in HuMo-gen or go to download page, for manual update: <http://sourceforge.net/projects/humo-gen/files> or: <http://humo-gen.com>
* A database update will be done!
*** LANGUAGES:**
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
*** NEW:**
- Used larger letters in all webpages.
- New admin page: HuMo-gen extensions.
- In Admin -> Control -> Extensions it's possible to enable/ disable languages.
- In Admin -> Control -> Extensions it's possible to enable/ disable theme's.
- Added debug front/ admin options.
- Added language: Indonesian.
*** IMPROVED:**
- Improved all themes for use with smartphones and tablets.
- Visitors can select theme's by clicking at a screenshot of the theme.
- Improved database update scripts. Faster update of old databases, status will be shown.
- Changed link to international HuMo-gen website. 
- Improved italian help file (by Levit).
- Read gedcom: show server time-out setting.
- Changed ID's to INT(10) for large family trees that are re-read regularly.
- Improved selection of family tree when there are restrictions for a family tree.
- Editor: improved posibilities to add parents at a person.
- Improved footer text at registration form.
- Using most recent PHPMailer scripts.
- Improved processing of very high gedcom numbers.
- Update check is now done using a https link.
*** BUGS:**
- Solved some bugs in descendant report (by Kintree).
- Solved some bugs in bulk editor administration.
- "Naturalize" translated into: "Naturalise". Translated "Death cause" into "Cause of death".
- If hebrew options were used, it wasn't possible to edit events (by Yossi).
- Extra settings in Users didn't work properly (show/ hide family trees for users).
- Improved status setting in CMS pages (by Levit).

## Version 5.2.4 (30-04-2019)

* INSTALLEREN:
- Gebruik de automatische update in HuMo-gen of ga naar de download bladzijde, voor een handmatige update: <http://sourceforge.net/projects/humo-gen/files> of: <http://humo-gen.com>
* TALEN:
- Taalbestanden verwerkt van: <https://www.transifex.com/organization/humo-gen> Dank aan alle vertalers!
* NIEUW:
- Joodse instellingen toegevoegd, o.a. verbeteringen voor muteren en weergeven van joodse datum, naam, en weergave holocaust slachtoffers (door Yossi).
- Gedcom inlezen: verwijderen van bestaande stamboom wordt duidelijker weergegeven.
- Gedcom import: verwerk speciale Aldfaer gebeurtenissen (door Yossi).
* VERBETERD:
- Geheugen gebruik bij inlezen van grote gedcom bestanden verbeterd.
- Verbeterd privacy filter in statistieken.
- Duitse Tijdlijn teksten bijgewerkt (door Rainer).
- Betere status meldingen bij inlezen van Aldfaer teksten.
- Verbeterde pdf uitvoer voor php 7.2 (door Yossi).
- Verbeterde teksten in backup script (door Yossi).
- Privacy filter verbeterd bij statistieken scherm.
- Leeftijdsberekening verbeterd voor datums met de optie BC erin (door Yossi).
* BUGS:
- Tijdlijn script verbeterd (door Yossi)
- Fanchart teksten werkten niet meer met PHP 7.2.
- Foutmelding in grafische parenteel opgelost.
- Foutmeldingen in samenvoegen van personen opgelost (door Yossi).

- ENGELS:
* INSTALL:
- Use the automatically update method in HuMo-gen or go to download page, for manual update: <http://sourceforge.net/projects/humo-gen/files> or: <http://humo-gen.com>
* LANGUAGES:
- Updated language files from: <https://www.transifex.com/organization/humo-gen> Thanks to all translators!
* NEW:
- Added jewish settings like improvements for editing and showing of jewish dates, name, and show holocaust victims (by Yossi).
- Gedcom import: removal of existing family tree is more clearly shown.
- Gedcom import: process special Aldfaer events (by Yossi).
* IMPROVED:
- Improved memory use when reading large gedcom files.
- Updated German Timeline texts (by Rainer).
- Improved privacy filter in statistics.
- Better status texts when reading Aldfaer gedcom.
- Improved pdf export for php 7.2 (by Yossi).
- Improved texts in backup script (by Yossi).
- Improved privacy filter for statistics.
- Improved age calculations for dates including option BC (by Yossi).
* BUGS:
- Improved timeline script (by Yossi).
- Missing fanchart texts using PHP 7.2.
- Solved fault message in graphical descendant chart.
- Solved fault messages in merging of persons (by Yossi).

## Version 5.2.3 (01-01-2019)

* NIEUW:
- Debug optie ingebouwd bij inlezen gedcom bestand.
- Gedcom import: mogelijkheid gemaakt voor inlezen van volledig afbeeldingen pad.
* VERBETERD:
- Gedcom inlezen: bladzijde is opnieuw ingedeeld.
- Verwantschapsberekening verbeterd voor grote stambomen (door Yossi).
- Bij selecteren van menu item "Informatie" wordt nu de 1e CMS bladzijde getoond.
- Leeftijdsberekening verbeterd voor personen geboren B.C. (Before Christ), door Yossi.
- Cookie informatie tekst aangepast.
- Foto weergave in zandloper overzicht verbeterd (door Yossi).
* BUGS:
- RTF uitvoer verbeterd voor PHP 7.2.
- Kleine variabele bug verholpen in de editor.
- Umlaut in PDF kwartierblad wordt nu goed weergegeven.
- Kleine foutmelding opgelost bij inlezen van gedcom bestand.
- Verwerken van adoptie/ stiefkinderen in PHP 7.2 ging fout.
- De naam van de stamboom wordt weer getoond bij zoeken in meerdere stambomen (door Yossi).
- Bij RTF uitvoer werden t.o.r. foto's getoond als privacy filter aktief was.
- Editor, plaatsen hernoemen: sorteren van plaatsen verbeterd.

- ENGELS:
* NEW:
- Gedcom import: option added to read full picture path.
- New debug option for reading of gedcom file.
* IMPROVED:
- Read gedcom: page is redesigned.
- Improved relationship calculator for large family trees (by Yossi Beck).
- If menu item "Information" is selected, the 1st CMS page is shown.
- Improved age calculation for persons born B.C. (Before Christ) by Yossi.
- Updated cookie information text.
- Improved showing of photo's in hourglass report (by Yossi).
* BUGS:
- Improved RTF export for PHP 7.2.
- Solved minor variable bug in the editor.
- Improved special characters in PDF Ancestor sheet.
- Solved minor error when reading a gedcom file.
- Solved problem of step/ adoption children for PHP version 7.2.
- Name of family tree is shown again when search in multiple trees is done (by Yossi).
- Photo's were shown in RTF report with active privacy filter.
- Editor, replace places: improved ordering of places.

## Version 5.2.2 (12-07-2018)

* NIEUW:
- Standaard is er nu een "HuMo-gen test gedcomfile" om mee te kunnen testen.
- Het is nu mogelijk om gedcom bestanden te verwijderen.
- Het is nu mogelijk om in te loggen met e-mail adres en wachtwoord.
* VERBETERD:
- Verbeterde statistieken o.a. voor datums als: 2 DATE 15 JAN 979/80 en 2 DATE 15 JAN 979 en datums zonder jaar (door Yossi).
- Het is nu mogelijk om datums in te voeren met komma's: 01,02,2016 (door Yossi).
- Nieuwe languages/default_timelines map gemaakt.
- Veiligheid verbeterd.
- Muteren: hernoemen van plaatsnamen verbeterd.
* BUGS:
- Admin veiligheidsprobleem opgelost.
- Roepnaam verbeterd bij weergave van fotoalbum.
- In sommige gevallen werd "" getoond als er geen roepnaam was.
- Verbeterde blacklist/ blokkeer functie voor IP adressen (door Yossi).
- Genereren van Google Maps tabel is verbeterd (door BJChadduck).

- ENGELS:
* NEW:
- There is now a standard "HuMo-gen test gedcomfile" for test purposes.
- It's now possible to remove gedcom files.
- It's now possible to login using e-mail address and password.
* IMPROVED:
- Improved statistics for dates like: 2 DATE 15 JAN 979/80, 2 DATE 15 JAN 979 and dates without year (by Yossi).
- It's now possible to add dates using comma's: 01,02,2016 (by Yossi).
- Created a new languages/default_timelines folder.
- Improved security.
- Editor: improved renaming of places.
* BUGS:
- Solved admin security problem.
- Improved callname when showing photoalbum.
- In some cases "" was shown if no callname was used.
- Improved blacklist/ block function for IP adresses (by Yossi).
- Improved generation of Google Maps table (by BJChadduck).

## Version 5.2.1 (29-12-2017)

* VERBETERD:
- Teksten met referentie worden nu standaard opgeslagen in de database (Aldfaer, Reunion).
- Veiligheid verbeterd.
- Verbeterde installatie bij providers waarbij de optie "strict mode" aan staat (door Yossi).
- Linken naar oude wiki handleiding gewijzigd naar nieuwe HuMo-gen handleiding.
- Toevoegen van gedcom bestanden verbeterd (gedcom nummering).
- Een roepnaam wordt voortaan tussen aanhalingstekens getoond: "Huub".
- Gedcom item "2 NICK" wordt nu opgeslagen in het veld: roepnaam.
* BUGS:
- Probleem opgelost in lijst met combineren van dubbele personen (de lijst was te lang).
- Aantal personen en aantal gezinnen wordt nu correct bijgewerkt na combineren van personen.
- Verbeterde url_rewrite voor namen bladzijde.

* IMPROVED:
- Texts with reference are now stored as standard texts in the database (Aldfaer and Reunion).
- Improved security.
- Improved installation by providers with option "strict mode" enabled.
- Replaced links to old Wiki manual to new HuMo-gen manual.
- Improved adding a gedcom file (re-assigning of gedcom numbers).
- A callname is now shown between quotiation marks: "Huub".
- Gedcom item "2 NICK" will now be saved in database field: callname.
* BUGS:
- Solved problem with duplicate merge list (the list was too long).
- Number of persons and number of families is now correct after merge of persons.
- Improved url_rewrite for names page.

## Version 5.2 (15-09-2017)

* NIEUW:
- Zoeken naar personen met onbekende ouders (door Yossi).
- Editor: mogelijkheid voor snel toevoegen van familie (door Yossi).
* VERBETERD:
- HuMo-gen werkt nu beter met PHP 7, MySQL 5.7 en nieuwere versies.
- Er kan nu een familienaam geselecteerd worden bij het combineren van dubbele personen (door Yossi).
- De index wordt nu beter bijgewerkt bij het combineren van dubbele personen (door Yossi).
- Verbeterde statistieken voor stambomen met alleen losse personen (door Yossi).
- Het is nu mogelijk om naam voorvoegsels en achtervoegsels te muteren.
* BUGS:
- Weergave van bron bij afbeelding bij huwelijk/ relatie ontbrak.
- Probleem opgelost bij bronnen met restrictie.

- ENGELS:
* NEW:
- Search persons with unknown parents (by Yossi).
- Editor: it's now possible to bulk add family members (by Yossi).
* IMPROVED:
- HuMo-gen is now better compatible with PHP 7, MySQL 5.7 and newer.
- Merge persons: a family name can be selected (by Yossi).
- Better processing of index when merging of persons is used (by Yossi).
- Improved statistics for family trees containing only single persons (by Yossi).
- It's now possible to edit name prefix and suffix.
* BUGS:
- Source by picture by marriage/ relation was missing.
- Solved problem in sources with restriction.

## Version 5.1.15 (16-06-2017)

* NIEUW:
- In de personen index kan nu gezocht worden op gedcomnummer (door Yossi).
- Plaats bij gezin kan nu toegevoegd/ gewijzigd/ verwijderd worden.
- Muteren bij persoon en gezin: adres regel toegevoegd.
* VERBETERD:
- Verbeterde weergave van bron bij persoon en bron bij gezin.
- Verbeterde indeling van muteerschermen (door Kai).
- Verbeterde weergave van "Vandaag in de geschiedenis" (door Yossi).
- Verbeterde weergave van statistieken bladzijde (door Yossi).
- [Enter] toets uitgeschakeld bij muteren van personen (door Yossi).
- Bij de English (US) taal worden nu ook de maandnamen met een hoofdletter getoond.
- Bij English (US) baptised gewijzigd in baptized.
- Enkele "favorite" teksten omgezet naar "favourite".
* BUGS:
- Muteren: probleem met toevoegen van een foto bij een persoon opgelost (door Yossi).
- Bij een foto popup ontbrak de tekst bij de foto.

- ENGELS:
* NEW:
- In personlist it's now possible to search for gedcomnumber (by Yossi).
- Place by family can now be added/ changed/ removed.
- Person and family editing: added a address line.
* IMPROVED:
- Improved layout of source by person and source by family.
- Improved page for editor screens (by Kai).
- Improved layout of "Todat in history" (by Yossi).
- Improved layout of statistics page (by Yossi).
- Disabled [Enter] button in person editor (by Yossi).
- By English (US) language monthnames are shown with a capital.
- Changed baptised into baptized for english (US).
- Converted some "favorite" texts into "favourite".
* BUGS:
- Editor: solved a problem with adding an image by a person (by Yossi).
- Photo popup: text by photo was missing.

## Version 5.1.14 (17-02-2017)

* NIEUW:
- Duitse gedcom item "Rufname" wordt verwerkt (door Yossi).
* VERBETERD:
- Gebruikers met muteer rechten krijgen geen HuMo-gen update mogelijkheden meer te zien.
- Admin statistieken verbeterd (door Yossi).
- Hoofdscherm: ook tijd van laatste update van een stamboom wordt nu weergegeven (door Yossi).
- Enkele aanpassingen gedaan voor MySQL 5.7. (wordt nog verder aan gewerkt!).
- Vertaling van _GERN gewijzigd in roepnaam.
- Enkele teksten in HuMo-gen aangepast voor o.a. duitse taal.
- Weblinken bij foto's verbeterd (door Yossi).
- Zoeken in meerdere stambomen verbeterd (als er dezelfde personen gedcomnummers in staan).
- Teksten met een HTML tabel worden nu netjes verwerkt (door Yossi).
- Gedcom export: na een voornaam wordt nu een spatie toegevoegd (gedcom specificatie 5.5.1).
* BUGS:
- Google maps verbeterd voor websites met https linken (by Yossi).
- In het muteerscherm stond t.o.r. een extra sorteerpijl bij de gezinnen.
- Het wijzigen van de volgorde van favorieten werkte niet meer.
- Bij het inlezen van een gedcom bestand werd een verkeerde maand getoond in het admin scherm (oktober i.p.v. december).
- PDF export voor Canadees-engels werkte niet (door Yossi).
- Het administratie scherm bij provider Hostinger gaf foutmeldingen (curl tijd gewijzigd).

- ENGELS:
* NEW:
- German item "Rufname" is processed (door Yossi).
* IMPROVED:
- Don't show HuMo-gen update options to users with editor rights.
- Improved statistics in admin screen (by Yossi).
- Homepage: time by latest update of family tree is shown (by Yossi).
- Changed some items for MySQL 5.7. (still under construction!).
- Changed translation of _GERN into: given name.
- Changed some texts in HuMo-gen for german language.
- Improved weblinks by photo's (by Yossi).
- Improved search in multiple family trees (with same person gedcomnumbers).
- Texts including a HTML table are now processed properly (by Yossi).
- Gedcom export: added an extra space after firstname (according to gedcom specifications 5.5.1).
* BUGS:
- Improved Google Maps for websites using https links.
- In the editor there was a wrong extra order arrow by families.
- Order of favorites could not be changed.
- Wrong month was shown when reading a gedom file in admin page (october instead of december).
- PDF export for canadian-english didn't work properly (by Yossi).
- Admin screen errors by provider Hostinger (changed curl timing).

## Version 5.1.13 (05-11-2016)

* NIEUW:
- Google maps: er kunnen nu ook voorouders en afstammelingen van een persoon worden getoond (door Yossi).
- Nieuwe gebruikersgroep optie: "Mag wachtwoord wijzigen".
- Nieuwe gebruikersgroep optie: "Toon CMS bladzijden".
* VERBETERD:
- Genereren van Google Maps met API verbeterd (door Yossi).
- Opslag van talen keuze verbeterd.
- Weergave foto categoriën verbeterd in de standaard /media map.
- Selecteren en weergeven van favorieten verbeterd.
- Berekende datums worden nu goed gesorteerd.
- De lijst "Vandaag in de geschiedenis" wordt nu gesorteerd op jaar.
* BUGS:
- Gedcom import: Pro-gen titels _TITL2 en _TITL3 worden verwerkt.
- Wachtwoorden van beheerder en gebruikers konden niet meer gewijzigd worden (door Yossi).
- Muteren: bij meerdere stambomen en koppelen van kinderen werden kinderen uit meerdere stambomen getoond.

- ENGELS:
* NEW:
- Google maps: now show descendants or ascendants of a person (by Yossi).
- New user group option: "Is allowed to change password".
- New user group option: "Show CMS pages".
* IMPROVED:
- Generation of Google Maps with API improved (by Yossi).
- Improved storage of language choice.
- Improved photo categories in standard /media folder.
- Improved showing and selection of favorites.
- Calculated dates are now listed in a proper order.
- List of "Today in history" is now ordered by year.
* BUGS:
- Gedcom import: Pro-gen titles _TITL2 and _TITL3 are now processed.
- Passwords of admin and users couldn't be changed anymore (door Yossi).
- Editor: with multiple family trees multiple children in multiple trees were shown when selecting a new child.

## Version 5.1.12 (10-08-2016)

* NIEUW:
- Google maps: default map type en default zoom niveau kan worden ingesteld (door Yossi).
- Google maps: per 22 juni 2016 is een API sleutel noodzakelijk. Dit kan worden ingesteld (door Yossi).
- Gedcom import: Pro-gen titels _TITL2 en _TITL3 worden verwerkt.
* VERBETERD:
- "Uitgebreide bron" heet nu: "Gedeelde bron" en "Uitgebreid adres" heet nu: "Gedeeld adres".
- Muteren: een (religeus) huwelijks getuige kan nu worden geselecteerd in een pull-down menu.
- Bij een persoon wordt nu vermeld bij welk (religieus) huwelijk hij huwelijks getuige was.
- Gedcom import: er wordt geen extra datum en tijd meer toegevoegd in de titel van een algemene bron. 
- Verbeterde groepsinstellingen voor de inlog bladzijde.
- Teksten voor berekende en geschatte datums verbeterd (door Yossi).
- Achternamen lijst: er kunnen nu meer dan 100.000 namen getoond worden.
- Achternamen lijst: het selecteren van het aantal achternamen en kolommen wordt nu opgeslagen in een sessie.
- Achternamen lijst: bij meer resultaten wordt een bladzijden regel getoond.
* BUGS:
- Gedcom inlezen: objecten met referentie bij een gezin werden niet goed verwerkt.

- ENGELS:
* NEW:
- Google maps: default map type and default zoom level can be set (by Yossi).
- Google maps: per 22 juni 2016 is an API key necessary. The can be set now (by Yossi).
- Gedcom import: Pro-gen titles _TITL2 and _TITL3 are processed now.
* IMPROVED:
- "Extended source" is renamed to: "Shared source" and "Extended address" is renamed to: "Shared address".
- Editor: a witness in a (religious) marriage can now be selected in a pull-down menu.
- By a person it's shown by what (religious) marriage he was a witness.
- Gedcom import: no added extra date and time in title of general source.
- Improved group settings for login screen.
- Improved texts for calculated and estimated dates (by Yossi).
- List of surnames: can now show > 100.000 names.
- List of surnames: selections of number of names and columns are saved in a session.
- List of surnames: if needed a page numbering line is shown.
* BUGS:
- Gedcom reading: referenced objects by a family were not properly processed.

## Version 5.1.11 (03-06-2016)

* NIEUW:
- Optionele citaat vermelding toegevoegd (kan gebruikt worden als bron vermelding).
- Bij een persoon worden nu de gebeurtenissen getoond waarbij hij/ zij getuige was.
- Outline report: nieuwe optie om volledige gegevens te tonen (door Yossi).
- Mogelijkheid ingebouwd voor wachtwoord herstel door een gebruiker (door Yossi).
- Geblokkeerde gebruiker kan weer worden vrijgegeven in het admin menu.
* VERBETERD:
- Verbeterde uitleg bij instellen afbeeldingen pad.
- Administratie scherm: gebruikers notities verbeterd.
- Verbeterde weergave van o.a. PDF, RTF en Media iconen.
- Stamboom controle verbeterd voor grote stambomen.
- Gedcom inlezen voor iFamily programma: beroep wordt beter verwerkt.
- Privacy weergave verbeterd in verwantschapsberekening (door Yossi).
- Automatisch update script verbeterd.
* BUGS:
- Het bladeren door afbeeldingen in KCFinder werkte niet meer.
- Achternamen overzicht: grafische weergave van aantal achternamen hersteld.
- Wijzigen gebruikersgroepen: probleem opgelost bij opslaan van foto categoriën (door Yossi).
- "Uncaught TypeError" opgelost in fachart (door Yossi).

- ENGELS:
* NEW:
- Optional citation text added (can be used as source text).
- Events are now shown by the person who was witness of the event.
- Outline report: new option to show full details (by Yossi).
- It's now possible to reset passwords by a user (by Yossi).
- Blocked user can be released in admin menu.
* IMPROVED:
- Improved help text by picture path settings.
- Admin: improved user notes page.
- Improved showing of PDF, RTF and media icons.
- Improved tree check for large family trees.
- Gedcom reading: improved reading of occupation for iFamily program.
- Improved privacy in relation calculator.
- Improved automatic update script.
* BUGS:
- Browse through pictures in KCFinder didn't work anymore.
- Names page: restored graphical representation of number of lastnames.
- Usergroups: problem solved in photo categories (by Yossi).
- "Uncaught TypeError" solved in fanchart (by Yossi).

## Version 5.1.10 (17-03-2016)

* NIEUW:
- Nieuw optioneel overzicht "Vandaag in de geschiedenis" op de homepage.
- In het snel zoek vak kan nu gezocht worden op patroniem.
- Optionele diashow mogelijk met foto's op de homepage (door HuMo-User).
- Nieuw thema: Sky Blue Clear.
- Muteren: duitse datum invoer toegevoegd (bijv: 10.1.2016).
- Een patroniem wordt nu standaard weergegeven in de naam in meerdere overzichten.
- Er is nu een standaard "media" map voor eigen afbeeldingen in HuMo-gen.
* VERBETERD:
- Lay-out van hoofdmenu gewijzigd (verbeterd voor o.a. smartphones).
- Verbeterde database update voor grote stambomen.
- Afbeeldingen pad verbeterd voor home icoon (mobiele versie) en instellingen icoon.
- Bij grote stambomen wordt de homepage wat sneller weergegeven.
- Eigenaar van stamboom wordt nu ook onderaan de homepage weergegeven.
* BUGS:
- Zoekveld bij "Laatste wijzigingen" werkte niet meer.

- ENGELS:
* NEW:
- New optional item at homepage: "Today in history".
- The quick seach box can now be used to search for patronym too.
- Optional slideshow possible at the homepage (by HuMo-user).
- New theme: Sky Blue Clear.
- Editor: added german date input (10.1.2016).
- A patronym will be shown standard in the name in multiple reports.
- Created a new "media" folder for own pictures in HuMo-gen.
* IMPROVED:
- Changed lay-out of homepage (improved for smartphones).
- Improved database update for large family trees.
- Improved path for home icon (mobile version) and settings icon.
- The homepage will be shown quicker with large family trees.
- Owner of family tree is now also shown at bottom of homepage.
* BUGS:
- Search option in "Latest changes" didn't work.

## Version 5.1.9 (08-02-2016)

Er wordt een database update gedaan!
* NIEUW:
- Admin scherm: controle gemaakt op gebruik van standaard admin gebruikersnaam en admin wachtwoord.
- Bij 10x verkeerd inloggen wordt inloggen geblokkeerd.
- Toegang tot HuMo-gen kan geblokkeerd worden met een zwarte lijst voor IP adressen.
- Foto categorieën kunnen nu per gebruikersgroep worden gefilterd of weergegeven.
- Gedcom import: objecten (afbeeldingen) bij o.a. ondertrouw (wettelijk en kerkelijk) worden ingelezen en weergegeven.
* VERBETERD:
- HuMo-gen versie nummer verwijderd van homepage (het versie nr. is te zien op de admin bladzijde).
- Personen lijst: datum kleiner dan jaar 1000 worden nu beter gesorteerd (door Yossi).
- Gedcom export: gebruik van geheugen verminderd, speciaal voor grote stambomen.
- Gedcom export: bij uitvoer van een gedeeltelijke stamboom kan makkelijker een persoon worden gezocht.
- Gedcom import: eventueel afwijkende datums zoals "2 DATE Bef 1909" (geen hoofdletters), worden omgezet naar hoofdletters.
- Gedcom import: een gedcom bestandsnaam met hoofd- en kleine letters werd niet goed verwerkt (door Yossi).
- Aanpassing gedaan voor websites met https link.
- Extra uitleg toegevoegd voor installeren bij providers met uitgeschakelde PDO driver (door Yossi).
- Verwerken van plaatsen voor Google maps verbeterd voor grote stambomen (door Yossi).
- Groeps instellingen: bij weergeven van het fotoboek, wordt ook het weergeven van afbeeldingen geselecteerd (door Yossi).
- Administratie gebruikers notities: pull-down menu verbeterd (door Yossi).
- Registratie formulier: wachtwoord moet nu minimaal 6 karakters hebben (door Yossi).
* BUGS:
- Gezinsscherm: error melding "Undefined variable" bij weergave van een toegevoegd PDF bestand.
- Nieuw toegevoegde gebruikers notities werden t.o.r. onmiddelijk getoond op de website.

- ENGELS:
A database update will be done!
* NEW:
- Admin page: added a check for use of standard admin username and admin password.
- With 10 wrong access attempts, login will be blocked.
- Access to HuMo-gen can be blocked using a black list for IP addresses.
- Photo categories can be shown or hidden per user group.
- Gedcom import: objects (pictures) for marriage licence (also religieus) are now read and shown.
* IMPROVED:
- Removed HuMo-gen version number from homepage (version nr. can be checked at admin page).
- Person list: dates below 1000 have improved ordering (by Yossi).
- Gedcom export: reduced use of memory, especially for large family trees.
- Gedcom export: when using partial gedcom export, it's easier to select a person.
- Gedcom import: Date "2 DATE Bef 1909", texts are now converted into uppercase.
- Gedcom import: A gedcom filename including upper en lowercase characters wasn't processed properly (by Yossi).
- Improvement made for https websites.
- Added extra information for installation by provider with disabled PDO driver (by Yossi).
- Improved processing of Google maps places for larges family trees (by Yossi).
- Group settings: if photobook is enabled, then "show pictures" is enabled too (by Yossi).
- Admin user notes: improved pull down menu (by Yossi).
- Register form: register password now needs at least 6 characters.
* BUGS:
- Family page: error message "Undefined variable" if added PDF file is shown.
- Newly added user notes were shown immediately (normally must be approved first by admin).

## Version 5.1.8 (31-12-2015)

* NIEUW:
- Nieuwe taal: slowaaks (door dusbaj).
- Zoek en sorteer opties gemaakt in adressen overzicht (door Yossi).
* VERBETERD:
- De verjaardagen lijst wordt nu gesorteerd op dag, en vervolgens op jaar (door Yossi).
- Franse taal verbeterd, en diverse taal items aangepast (door Alphonse Philippe).
- Lay-out verbeterd van admin -> afbeeldingen bladzijde.
- Muteren: nieuw tabblad "Kinderen" toegevoegd.
- Muteren: kinderen kunnen automatisch op volgorde gezet worden.
- Gedcom import: verbeterde veiligheid.
* BUGS:
- HOGE PRIORITEIT ADMIN LOGIN BUG, UPDATE SNEL!
- Dubbele kolom met talen selectie weer hersteld in het menu.
- Fotoboek: tekst van afbeelding-objecten gaf een foutmelding.
- Muteren: afbeeldingen kunnen weer gesorteerd worden (2e poging).
- Muteren: bij verwijderen van een uitgebreide bron worden nu ook alle connecties verwijderd.
- Muteren: bij verwijderen van een uitgebreid adres worden overige adressen opnieuw gesorteerd.
- Gedeeltelijke gedcom uitvoer van geselecteerde persoon die meerdere keren is gehuwd gaf een foutmelding.
- Aldfaer gedcom lezen: eind datum van een relatie wordt weer verwerkt.

- ENGELS:
* NEW:
- New langage: slowak (by dusbaj).
- Added search en order options in addresses page (by Yossi).
* IMPROVED:
- Birthday list is now ordered by day, and then ordered by year (by Yossi).
- Improved french language, and changed several language items (by Alphonse Philippe).
- Improved lay-out of admin -> pictures page.
- Editor: added new tab item "Children".
- Editor: children can be ordered automatic.
- Gedcom import: improved security.
* BUGS:
- HIGH PRIORITY ADMIN LOGIN BUG, UPDATE SOON!
- Restored double column for language selection in menu.
- Photobook: error message when picture-object was shown.
- Editor: pictures can be ordered (2nd attempt).
- Editor: if an extended source is removes, also all connections are removed.
- Editor: when an address is removed, other addresses will be re-ordered.
- Partial gedcom export showed fault message if selected person is married multiple times.
- Read Aldfaer gedcom: end date of relation is processed again.

## Version 5.1.7 (20-11-2015)

* NIEUW:
- De aparte mobiele website is verwijderd. HuMo-gen is nu adaptive voor smartphones.
* VERBETERD:
- Bij uitgebreid zoeken met adres of postcode, wordt nu ook gezocht in uitgebreide adressen.
- Printen verbeterd van relatie berekening (door Yossi).
- Inlezen van Joodse datums uit Dorotree programma verbeterd (door Yossi).
- Icoon favicon.ico verplaatst naar root map van HuMo-gen, voor verbeterd toevoegen van favorieten.
- Toegevoegd spaties achter een datum in een gedcom bestand worden verwijderd (door Yossi).
- Verdere verbeteringen voor een adaptive website: enkele teksten in het gezinsscherm vervangen door iconen.
* BUGS:
- In de personen index ontbrak een <tr> in de resultaten tabel.
- Statistieken bladzijde: aantal personen werd niet meer weergegeven (door Yossi).
- Muteren: afbeeldingen kunnen weer gesorteerd worden.

- ENGELS:
* NEW:
- Removed the seperate mobile website. HuMo-gen is now adaptive for smartphones.
* IMPROVED:
- Extended search for address or zip code, now also shows extended addresses including these items.
- Improved printing of relationship calculator (by Yossi).
- Improved reading of Jewish dates from Dorotree program (by Yossi).
- Moved favicon.ico icon to root folder of HuMo-gen for improved adding of favorites.
- Added spaces after dates in a gedcom file are removed (by Yossi).
- Improvements for adaptive website: replaced some texts in familyscreen by icons.
* BUGS:
- In person index a <tr> line was missing in the results table.
- Statistics page: nr. of persons wasn't shown anymore (by Yossi).
- Editor: pictures can be ordered again.

## Version 5.1.6 (23-09-2015)

DEZE VERSIE HEEFT EEN DATABASE UPDATE!
* NIEUW:
- Engels (Canadees) toegevoegd (door nerdykit).
- In het foto boek zijn nu ook sub-categorieën mogelijk (door Yossi).
- Foto's bij een bron worden ingelezen en getoond.
- Muteren: bij een uitgebreide bron kunnen foto's worden toegevoegd en gewijzigd.
* VERBETERD:
- Standaard character set voor mail gewijzigd in utf-8 (door Yossi).
- Als meerdere foto categorieën niet op het scherm passen worden ze onder elkaar getoond (door Yossi).
- Kleine verbetering bij het opslaan van thumbnails (door Yossi).
- Vernieuwde CKEditor en KCFinder inclusief alle talen.
- KCFinder instellingen: thumbnail pad aangezet, zodat thumbsnails getoond kunnen worden.
- Muteren: alle gebeurtenissen bij een persoon of relatie blijven nu zichtbaar.
- Muteren: datum, plaats en tekst bij een gebeurtenis worden meteen getoond (niet meer via [+] knop).
- Muteren: bij een ongeldige datum, wordt het datum invoervak rood.
- Gedcom import kan nu religie bij doop verwerken (HZ-21): 1 CHR Ned. Herv.
- Verbeterde weergave van afbeeldingen als submappen worden gebruikt (door Peter).
- db_login.php bestand iets aangepast zodat een $ character werkt in een wachtwoord (door Lo).
- Gebruikers notities kunnen worden verwijderd.
- Gedcom export: samenwonen wordt nu geëxporteerd met item "1 _LIV".
* BUGS:
- Gedcom inlezen van afbeelding bij gezin werkte niet meer.
- Fout bij installeren van database opgelost.

- ENGELS:
THIS VERSION HAS A DATABASE UPDATE!
* NEW:
- New english (canadian) language (by nerdykit).
- It's now possible to use sub-categories in photo album (by Yossi).
- Photo's by a source are read and shown.
- Editor: pictures by an extended source can be added and changed.
* IMPROVED:
- Changed standard character set for mail into utf-8 (by Yossi).
- Multiple photo categories are nwo shown below each other if they don't fit at the screen (by Yossi).
- Small improvement for saving of thumbnails (by Yossi).
- Renewed CKEditor and KCFinder including all languages.
- KCFinder settings: enabled thumbnails path, thumbnails can be shown now.
- Editor: all events by a person or relation stays visible.
- Editor: date, place and text by event are now directly shown (no more use of [+] button).
- Editor: if date is invalid, date input field will be red colored.
- Gedcom import can process religion by baptise (HZ-21): 1 CHR Ned. Herv.
- Improved showing of pictures if sub folders are used (by Peter).
- Changed db_login.php for better processing of $ character in password (door Lo).
- User notes can be removed.
- Gedcom export: living together is now exported as item "1 _LIV".
* BUGS:
- Gedcom file: processing of picture by family didn't work.
- Solved a database installation bug.

## Version 5.1.5 (03-08-2015)

* NIEUW:
- Directe link naar verwantschapsberekening in pop-up menu van personen (door Huub & Yossi).
- Foto's kunnen nu worden weergegeven in categorieën (door Yossi).
- Bij de verwantschapsberekening kunnen zoeken op ID nummer van een persoon (door Yossi).
- Foto's kunnen hernoemd worden (door mh5bl, Huub & Yossi).
* VERBETERD:
- CMS bladzijden worden nu ook met een url_rewrite link getoond.
- Bij een ontbrekende afbeelding, wordt de link naar de afbeelding getoond.
- Het is nu mogelijk om een standaard weergave (per taal) in te stellen voor de tijdlijn (door Yossi).
- Enkele verbeteringen voor gebruik in Joomla (door Yossi).
- Uploaden van foto's nu mogelijk bij muteren van een relatie (door Yossi).
- Database controle verbeterd en uitgebreid.
* BUGS:
- Omschakelen van uitgebreid naar standaard gaf soms problemen bij vervolg bladzijden.
- Klikken op foto's werkte niet goed als er vreemde tekens in de foto naam staan (door Yossi).

- ENGELS:
* NEW:
- Direct link to relationship calculator in pop-up menu of persons (by Huub & Yossi).
- It's now possible to show photo categories (by Yossi).
- Search for person ID number in relationship calculator (by Yossi).
- Photo's can be renamed (by mh5bl, Huub & Yossi).
* IMPROVED:
- If url_rewrite is used, also CMS page url's are changed.
- If an image is missing, the link to the image is shown.
- It's now possible to set a default page (per language) for timeline (by Yossi).
- Some improvements for use in Joomla (by Yossi).
- It's now possible to upload pictures in the relation editing page (by Yossi).
- Improved and extended database check.
* BUGS:
- In some cases there were missing pages when switching from extended to standard search.
- If strange characters were used in photo names, it wasn't possible to click the photo (by Yossi).

## Version 5.1.4 (06-06-2015)

* NIEUW:
- Gedcom import: er kan nu een algemene (gedcom import) bron gekoppeld worden aan alle personen.
- Instellingen bij beheer: het is nu mogelijk om tekst of code toe te voegen bij alle bladzijden.
Dit kan gebruikt worden voor bijvoorbeeld statistieken of een teller.
* VERBETERD:
- Verbeterde thema's: Antique, Nightlock, Sky en Modern (Huub en Yossi).
- Muteren: meerdere wijzigingen o.a. weergave van huwelijk.
- Mobiele versie aangepast o.a. voor weergave van CMS bladzijden index.
- Kleurencode bij persoon wordt nu ook getoond in een parenteel.
- Breedte van statistieken tabellen verbeterd (door Yossi).
- Gedcom inlezen voor grote stambomen aangepast.
- Muteren: toevoegen van kleurencode bij voorouders verbeterd.
- Muteren CMS menu: toevoegen en wijzigen van menu's verbeterd.
- Verbeterde HuMo-gen database updates voor oude HuMo-gen versies.
- CSS code voor tabblad in statistieken verplaatst naar gedcom.css.
* BUGS:
- Weergave van afbeeldingen met hoofdletters erin verbeterd (door Freddy).
- Niet werkende linken naar bronnen weggehaald in outline report (door Yossi).
- Het outline report stopte bij een bron bij naam of sexe met een kwaliteit status.
- Muteren: Bestaande ouders aan een persoon toevoegen werkte niet goed (zoeken lukte niet).

- ENGELS:
* NEW:
- Gedcom import: a general (gedcom import) source can now be generated connected to all persons.
- Settings in admin: it's now possible to add a text in the footer of all pages.
This can be used for statistics or a counter.
* IMPROVED:
- Improved themes: Antique, Nightlock, Sky and Modern (Huub and Yossi).
- Editor: several improvements e.g. marriage selection.
- Changed mobile version (show index of CMS pages, etc.).
- Colour code by person is now also shown in descendant chart.
- Improved width of statistics tables (by Yossi).
- Changed gedcom import for large gedcom files.
- Editor: improved adding of colour code by ancestors.
- Edit CMS menu: improved adding and changing of menu's.
- Improved HuMo-gen database updates for old HuMo-gen versions.
- Moved css code for tab menu in statistics to gedcom.css file.
* BUGS:
- Improved showing of pictures including capitals (by Freddy).
- Removed links to sources in outline report (by Yossi).
- The outline report stopped with a source by name or sexe including a quality status.
- Editor: search of existing parents to connect to a person didn't work properly.

## Version 5.1.3 (12-05-2015)

* NIEUW:
- Homepage: lijst met meest voorkomende achternamen gewijzigd in tabel.
- De statistieken bladzijde is uitgebreid met een lijst meest voorkomende achternamen en voornamen (door Yossi).
- Het is nu mogelijk om met "Eigen code" een eigen icoon bij een persoon toe te voegen (door Yossi).
* VERBETERD:
- Het achternamen overzicht wordt nu in een tabel weergegeven.
- Muteren: kleuren code bij personen werkt nu ook bij voorouders en afstammelingen.
- Invoer velden bij inloggen in het admin deel zijn nu groter.
- Verbeterde vertaling van Y-DNA items in het duits (door Wolfgang).
- Weergave van aantal onverwerkte items verbeterd.

- ENGELS:
* NEW:
- Homepage: changed list of "Most frequent surnames" into a table.
- Statistics page: added "Most frequent surnames" and "Most frequent firstnames" (by Yossi).
- It's now possible to add an own icon by a person using "Own code" (by Yossi).
* IMPROVED:
- Surnames in surnames page are now shown using a table.
- Editor: color codes by persons now also works with ancestors and descendants.
- Enlarged login fields for admin part of website.
- Improved translation for Y-DNA items in german (by Wolfgang).
- Improved showing of number of unprocessed items.

## Version 5.1.2 (11-04-2015)

* NIEUW:
- Standaard HuMo-gen bladzijden verbeterd voor weergave op o.a. smartphones.
- Deense taal toegevoegd (door Erik Jensen).
- In grafische overzichten kunnen nu afbeeldingen worden getoond van personen.
- Muteren: 2 knoppen gemaakt om door personen heen te bladeren.
- Gedcom import en export: leeftijd van man en vrouw bij huwelijk wordt verwerkt.
* VERBETERD:
- Betere weergave van spaties en komma's bij gezins-plaatsen lijst.
- Betere weergave van kleuren in grafische print schermen (door Yossi).
- Lay-out wat gewijzigd in administratie schermen.
- Nieuwere CKEditor en KCFinder toegevoegd voor het CMS gedeelte.
* BUGS:
- Bug in privacy filter bij overleden personen.
- Bron bij huwelijk werd niet meer weergegeven.
- Samenvoegen van personen verbeterd (door Yossi).
- Toevoegen van e-mail adres door gebruiker wijzigde t.o.r. het wachtwoord.

- ENGELS:
* NEW:
- Improved HuMo-gen standard pages for smartphones.
- Added danish language (by Erik Jensen).
- View of pictures by persons in graphical reports.
- Editor: added 2 buttons to browse through persons.
- Gedcom import and export: age by man and woman by marriage is processed.
* IMPROVED:
- Improved view of spaces and comma's in family-places list.
- Improved colors in graphical print reports (by Yossi).
- Changed some lay-out in admin screens.
- Added a newer CKEditor and KCFinder for CMS editor.
* BUGS:
- Bug in privacy filter for deceased persons.
- Source by marriage was missing.
- Solved bugs for merge of persons (door Yossi).
- When a user added an e-mail address the password was changed too.

## Version 5.1.1 (03-03-2015)

* NIEUW:
- Russische taal (door Demian Nikonorov)
- HuMo-gen mail (aanmelden, contact etc.) ondersteunt nu het SMTP protocol.
- Nieuwe admin bladzijde: "Berekende geboorte datum". Kan gebruikt worden voor een beter privacy filter.
- Nieuwe gebruikers groep optie: "Gebruiker kan notities/ opmerkingen zien die zijn toegevoegd door andere gebruikers in de stamboom.".
- Toegevoegde gebruikers notities kunnen nu optioneel worden getoond bij een gezin.
- Gedcom import en export: 1 DEAT/ 2 AGE leeftijd bij overlijden wordt nu verwerkt.
- Gedcom import: 1 RESI tekst/ 2 CONC tekst wordt verwerkt. 
- Muteren: nieuw item leeftijd bij overlijden.
- Muteren: geboorte jaar kan automatisch berekend worden als overlijdensjaar en leeftijd is ingevuld of als huwelijksjaar en leeftijd is ingevuld.
- Muteren: leeftijd van man en vrouw bij huwelijk kan worden toegevoegd.
- HuMo-gen werkt nu ook met https:// linken (door Yossi).
* VERBETERD:
- Volgorde van talen verbeterd bij talen selectie.
- Google maps lokaties kunnen nu per stamboom worden verwerkt en weergegeven (door Yossi).
- Inlezen voor hele grote stambomen aangepast.
- Tabellen worden ge-optimaliseerd bij het inlezen van een gedcom bestand.
- Woonplaats bij gezin: tekst gewijzigd in "Woonplaats (gezin)", deze tekst wordt nu vet weergegeven.
- Beheer: bladzijde voor afbeeldingen/ thumbnails verbeterd.
- Knop "Informatie" weer terug gezet in hoofdmenu.
- Verbeterde man/ vrouw iconen (door Doug).
- Verbeterde weergave van tijd bij overlijden.
* BUGS:
- Gedcom inlezen: objecten bij personen werden niet meer ingelezen.
- In sommige gevallen werd een chinese melding getoond bij de Fanchart (door Yossi).
- Woonplaats bij gezin wordt weer getoond.
- De taal "English (US)" werd niet getoond in de instellingen bladzijde (door Doug).

- ENGELS:
* NEW:
- Russian language (by Demian Nikonorov).
- HuMo-gen mail (register, contact etc.) now supports SMTP protocol.
- New admin page: "Calculated birth date". Can be used for an improved privacy filter.
- New user group option: "User can see notes/ remarks added by other users in the family tree.".
- Added user remarks can now be shown optionally by a family.
- Gedcom import and export: 1 DEAT/ 2 AGE age by death is now processed.
- Gedcom import: 1 RESI text/ 2 CONC text is processed.
- Editor: new item age b death.
- Editor: birth year can be automatic added is death year and age is used of if marriage year and age is used.
- Editor: age of man and woman can be added by marriage.
- HuMo-gen now supports https:// links.
* IMPROVED:
- Improved order of languages in language selection.
- Google maps locations can now be processed per family tree (by Yossi).
- Changed reading of large gedcom files.
- Tables are optimized when reading a gedcom file.
- Residence by family: changed text into "Residence (family)", this text is now shown in bold.
- Admin: improved page for pictures and thumbnails.
- Button "Information" moved back to main menu.
- Improved man/ woman icons (by Doug).
- Improved view of time by death.
* BUGS:
- Read gedcom file: person objects were skipped.
- In some cases a chinese message was shown by Fanchart (by Yossi).
- Residence by family is shown again.
- Language "English (US)" was missing in admin setting page (by Doug).

## Version 5.1.0.1 (06-02-2015)

* NIEUW:
- Hongaarse taal toegevoegd (door: Nagy-Vajda Domokos).
- Traditioneel chinees toegevoegd (door joenpeng).
- Gedcom export: uitgebreide adressen worden nu uitgevoerd.
- Nieuw thema "Modern" (door Rajiv).
- Administratie scherm: nieuwe bladzijde gebruikers notities.
- Google maps/ wikipedia bladzijde: opent nu de wikipedia in de geselecteerde taal (door Yossi).
* VERBETERD:
- Verbeterde fout melding als database PDO verbinding niet werkt (door Yossi).
- HuMo-gen versie wordt nu ook getoond op het admin hoofdscherm.
- Muteren: lay-out verbeterd.
- Verbeterde datum controle voor jaartallen tussen de 100 en 999 (door Yossi).
- Thema selectie voor bezoekers verplaatst naar "Instellingen" bladzijde.
- Knop "Informatie" verplaatst naar Stamboom menu.
- Tekst bij geselecteerde taal in menu is verwijderd.
* BUGS:
- Muteren: toevoegen van adressen werkte niet altijd goed.
- Muteren: toevoegen en wijzigen van geboorte en overlijdens aangifte werkte niet meer.
- Muteren: volgorde wijzigen van bron bij personen gebeurtenis werkte niet meer.
- Muteren: In de plaatsen select popup kon geen woonplaats met een accent teken worden geselecteerd.
- Familie scherm: tekst begraven en tekst overlijden overschreef de begraaf/ overlijdensdatum en plaats.
- Bron scherm: bron bij adres werd niet goed weergegeven.

- ENGELS:
* NEW:
- Added Hungarian language (by: Nagy-Vajda Domokos).
- Added traditional chinese language (by joenpeng).
- Gedcom export: extended addresses are now exported.
- New style "Modern" (by Rajiv).
- New admin page: user notes.
- Google maps/ wikipedia page: wikipedia now opens using the selected language (by Yossi).
* IMPROVED:
- Improved fault message if database PDO message fails (by Yossi).
- HuMo-gen version nr. is now also shown in admin main screen.
- Editor: improved lay-out.
- Improved date check for years between 100 and 999 (by Yossi).
- Moved theme selection for visitors to "Settings" page.
- Button "Information" is moved to Family tree menu.
- Removed text from selected language in menu.
* BUGS:
- Editor: sometimes adding of addresses didn't work properly.
- Editor: add and change of birth and death declaration didn't work anymore.
- Editor: change order of person event souce didn't work.
- Editor: in places select popup a residence including a accent character couldn't be selected.
- Family screen: text burial and text death overwrites burial/ death date and place.
- Source screen: source by address didn't show properly.

## Version 5.1 (24-01-2015)

* NIEUW:
- DATABASE UPDATE! In deze versie wordt een database update gedaan t.b.v. database normalisatie...
- Chinese taal toegevoegd (door Dongshan).
- Engels (US) toegevoegd (door Yossi, Brian en Huub).
- Instellingen, datum weergave kan worden aangepast voor Europese, Amerikaanse, Chinese of Israëlische weergave (door Yossi).
- Instellingen, verbeterde volgorde weergave van een chinese naam (door Yossi).
- HuMo-gen update controle kan nu uitgeschakeld worden.
- Bij automatische update van HuMo-gen wordt nu ook het huidige versie nummer getoond.
- Extra linken in homepage kunnen nu op een bepaalde volgorde gezet worden.
- Administratie hoofdmenu: de grootte van de statistieken tabel wordt getoond.
* VERBETERD:
- Inloggen in administratie scherm verbeterd (het menu werd niet altijd meteen getoond).
- Gedcom inlezen: inlezen met server time-out verbeterd. Gecontroleerde time-out gemaakt.
- Als alle CMS bladzijden verborgen zijn, dan verdwijnt de "Informatie" link in het menu (door Yossi).
- Weergave van huwelijken zonder verdere gegevens verbeterd.
- Muteren: huwelijk zonder datum of plaats wordt beter verwerkt.
- Muteren: toevoegen en verwijderen van huwelijk verbetert.
- Muteren: bij handmatige invoer van een persoon i10 wordt dit omgezet in I10.
- Muteren: lay-out van muteren van bronnen verbetert.
- Muteren: bronnen bij plaatsen kunnen nu gemuteerd worden.
- Muteren: muteren verbeterd voor datums met / erin (door Yossi).
- Gezinsscherm: komma verwijderd voor teksten bij o.a. doop, geboorte, overlijden, gebeurtenissen, etc.
- Gezinsscherm: Algemene bron en adres bij persoon begint nu met een vette tekst.
- Fanchart in het chinees ondersteunt nu ook OTF lettertype.
- Weergave van "N.N." in alle schermen voor alle talen verbeterd (door Yossi).
- Hoofdmenu: extra linken worden nu gesorteerd op achternaam.
- Gebruik van fotoboek verbeterd als er heel veel foto's zijn (door Yossi).
- Verbeterde database zoekqueries in indexen voor o.a grote stambomen.
- Gedcom export: verbeterde verwerking van teksten.
- Gedcom export: gebeurtenissen worden nu in de juiste volgorde uitgevoerd.
- Scroll balk bij zoeken op plaatsen en personen in een popup scherm werkt nu ook in Internet Explorer en Firefox (door Yossi).
* BUGS:
- [5.0.9.1] In het hoofdmenu werkten de linken niet naar "Meest voorkomende namen" met een voorzetsel erin.
- [5.0.9.1] Muteren: uploaden van afbeeldingen werkt weer (door Yossi).
- Muteren: muteren van extra regels (datum, plaats en tekst) bij beroepen, getuigen en gebeurtenissen werkt weer (door Yossi).
- Muteren: bron verwijzing bleef in database staan na verwijderen van adres.
- Bronnen bij afbeeldingen en getuigen ontbraken soms.
- Opgelost: session_start fout in fanchart rapport.
- De '<=' link in het fotoboek werkte niet (door Rauno).
- Snel zoeken werkte niet meer als collatie van database was aangepast (door Yossi).
- Gedcom export van bronnen: 1 TITLE gewijzigd in 1 TITL.

- ENGELS:
* NEW:
- DATABASE UPDATE! A database update is done for database normalisation...
- Added Chinese language (by Dongshan).
- Added English (UK) (by Yossi, Brian and Huub).
- Settings, dates can be changed for Europe, America, China or Israël (by Yossi).
- Settings, improved order of chinese names (by Yossi).
- HuMo-gen update check can now be disabled.
- In automatic HuMo-gen update the current HuMo-gen version is shown.
- Extra links in homepage can now be ordered.
- Admin mainmenu: size of statistics tabel is shown.
* IMPROVED:
- Improved login into admin screen (sometimes the menu bar was missing).
- Read gedcom: improved reading with server time-out. New setting: controlled time out.
- If all CMS pages are hidden, the "Information" link isn't shown in the menu (by Yossi).
- Improved showing of marriages without further data.
- Editor: improved processing of marriage without date or place.
- Editor: improved adding and removal of relation.
- Editor: if person i10 is manually added, it's converted into I10.
- Editor: improved lay-out of editing of sources.
- Editor: sources by residences can now be edited.
- Editor: improved editing of dates including / characters.
- Family screen: removed comma before text by birth, baptise, death, etc.
- Family screen: general source by person and address also starts with a bold text.
- Chinese version of fanchart now supports OTF fonts.
- Added "N.N." in all scripts for all languages (by Yossi).
- Mainmenu: extra links are now ordered by lastname.
- Improved photobook if there are a lot of photo's (by Yossi).
- Improved database queries for indexes especially for large family trees.
- Gedcom export: improved processing of texts.
- Gedcom export: events are now processed in poper order.
- Scroll bar for search for places and persons in popup screen now works in Internet Explorer and Firefox (by Yossi).
* BUGS:
- [5.0.9.1] Links to "Most frequent names" including a prefix didn't work properly.
- [5.0.9.1] Editor: picture upload restored (by Yossi).
- Editor: editing of extra lines (date, place and text) by professions, witnesses and events restored (by Yossi).
- Editor: link to source didn't remove from database if address is removed.
- Sources by pictures and witnesses were missing sometimes.
- Solved: session_start error in fanchart report.
- Link '<=' in photoalbum didn't work (by Rauno).
- Quicksearch didn't work if collation was changed (by Yossi).
- Gedcom export of sources: changed 1 TITLE into 1 TITL

## Version 5.0.9 (04-12-2014)

* NIEUW:
- Muteren: kinderen en foto's kunnen nu met handige "drag and drop" acties op volgorde worden gezet (door Yossi).
- Nieuwe instelling "Minimum characters in search box", chinese gebruikers kunnen dit instellen op 1 (door Yossi).
- Fanchart aangepast voor chinese characters (door Yossi).
* VERBETERD:
- Muteren: als een nieuwe afbeelding toegevoegd is, dan wordt eerst een dummy afbeelding getoond.
- Gedcom import verwerkt nu meer ASCII karakters (door Frank).
- Database veld voor doodsoorzaak gewijzigd van 50 naar 255 karakters (door Yossi).
* BUGS:
- PDF rapporten weer hersteld.
- Muteren: muteren van huwelijk afbeeldingen en getuigen (bij persoon met meerdere huwelijken) werkte niet.

- ENGELS:
* NEW:
- Editor: children and photo's can be ordered using a drag and drop action (by Yossi).
- New setting: "Minimum characters in search box", chinese users can set this to 1. (by Yossi).
- Fanchart changed for chinese fonts (by Yossi).
* IMPROVED:
- Editor: when adding a new picture, a dummy picture is shown first.
- Gedcom import processes more ASCII characters (by Frank).
- Changed database field "death cause" from 50 to 255 characters (by Yossi).
* BUGS:
- Restored PDF reports.
- Editor: editing of marriage pictures and witnesses didn't work (for persons with multiple marriages).

## Version 5.0.8 (12-11-2014)

* NIEUW:
- Admin: gebruikers kunnen nu (optioneel) muteren in één of meerdere stambomen (door Michael en Huub).
- LET OP: de globale "muteer stamboom" instelling is nu weg, dit is nu per stamboom in te stellen.
- Muteren: plaatsen kunnen nu geselecteerd worden in een plaatsen lijst.
- Muteren: selecteren van man en vrouw in een relatie kan nu met een popup scherm.
- Gedcom export: kleur markering bij persoon wordt uitgevoerd.
- Gedcom export: gebeurtenissen bij persoon en gezin worden uitgevoerd.
- Gedcom export: bewaarplaats wordt uitgevoerd.
- Begonnen met verbeterde HuMo-gen scripts voor database handelingen (door Michael en Huub).
- Afbeeldingen bij een gezin kunnen worden gemuteerd en toegevoegd.
* VERBETERD:
- Verwantschapsberekeningen verbetert (door Yossi).
- Gezinsscherm: tekst met meer dan 10 regels in een pop-up tekst vak wordt nu getoond met een scroll balk.
- Gezinsscherm: een weblink in een pop-up tekst vak wordt nu correct weergegeven (door Yossi en Huub).
- Zoeken op voorzetsel bij naam verbeterd.
- Menu item "Genealogie" is gewijzigd in "Informatie".
- Bij instellen van de gebruikersgroepen de Ja/ Nee selectie gewijzigd in checkboxen.
- Gebruikersgroepen: "Menu item: toon "Login" voor bezoekers" kan alleen gewijzigd worden voor de bezoekers groep.
- Menu: talen keuze deel iets breder gemaakt.
- Gedcom import: enkele kleine wijzigingen.
- Gedcom export: diverse kleine aanpassingen.
- Gedcom export: gewijzigd van gedcom versie 5.5 naar versie 5.5.1 (o.a. i.v.m. UTF8 export).
- Gedcom export: submitter (SUBM) aangepast naar gedcom 5.5.1 specificaties.
- "Informatie toevoegen" werkt nu beter met url_rewrite aan.
- Kleuren in grafische overzichten gewijzigd in verlopende (gradiënt) kleuren.
- Mailformulier verbeterd, "Reply-To" toegevoegd aan header (door Yossi).
- Verbetert backup script voor grote stambomen: verbeterd geheugen gebruik en status toegevoegd (door Yossi en Huub).
- Bij gedcom export wordt het aantal verwerkte regels getoond.
- Bug in Haza-data gedcom file wordt nu goed ingelezen: "Adelaide ,Australië" wordt: "Adelaide, Australië".
* BUGS:
- Verkeerde kleur in hoofdmenu van "Green_Field" thema.
- Gedcom import (Haza-data): verbeterd verwerken van tekst in naam.
- Inloggen in mobiele website werkte niet meer.
- Verbeterde sitemap (bleef hangen bij een lege regel in stambomen lijst).

- ENGELS:
* NEW:
- Admin: users can be (optionally) added as editor to one or multiple families trees (by Michael and Huub).
- Global "editor" setting is gone, now set the editor option per family tree.
- Editor: places can now be selected in a place list.
- Editor: select man and woman in a relation is now done using a popup screen.
- Gedcom export: color code by person is exported.
- Gedcom export: person and family events are now exported.
- Gedcom export: repository is exported.
- Started with improved HuMo-gen scripts for database handling (by Michael and Huub).
- Pictures by family can now be changed and added.
* IMPROVED:
- Improved relationship calculator (by Yossi).
- Family screen: a weblink in a text pop-up box is now shown correctly.
- Family screen: text including more than 10 lines in a text pop-up box is now shown using a scroll bar (by Yossi and Huub).
- Improved search for prefix by name.
- Changed menu item "Genealogy" into "Information".
- Usergroup settings: changed Yes/ No selection into checboxes.
- Usergroup setting: "Menu item: show "Login" for visitors" can only be changed for guest group.
- Menu: language choice selection box made wider.
- Gedcom import: some small improvements.
- Gedcom export: several small adjustments.
- Gedcom export: changed from gedcom version 5.5 into version 5.5.1 (because of UTF8 export).
- Gedcom export: submitter (SUBM) changed to gedcom 5.5.1 specifications.
- Improved "Add information" if url_rewrite is activated.
- Changed colors in graphical reports into gradiënt colors.
- Improved mailform, added "Reply-To" at header (by Yossi).
- Improved backup script for large family trees: improved memory usage and added a status counter (by Yossi and Huub).
- Gedcom export: number of processed lines is shown.
- Bug in Haza-data gedcom file is now processed properly: "Adelaide ,Australië" is converted to: "Adelaide, Australië".
* BUGS:
- Wrong color in main manu of "Green_Field" theme.
- Gedcom import (Haza-data): improved processing of text by name.
- Login in mobile website failed.
- Improved sitemap (was blocked by an empty line in tree list).

## Version 5.0.7 (05-10-2014)

* NIEUW:
- Nieuwe bladzijde: Plaatsen (bij gezinnen). Deze nieuwe bladzijde geeft een index met (onder)trouw plaatsen.
- Portugese taal toegevoegd (door António Duarte).
- Nieuwe groepsoptie: "Standaard weergave van tekst".
* VERBETERD:
- Als een afbeelding ontbreekt of is verwijderd dan wordt een "ontbrekende afbeelding" getoond om foutmeldingen te voorkomen.
- Weer geactiveerd: verbeterd pop-up menu voor Firefox browser (door Ian).
- Gezinsscherm: de X, & en )( tekens bij relaties van kinderen vervangen door teksten.
- Gezinsscherm: bij weergave van "Eigen code" wordt nu de tekst "Eigen code:" weergegeven.
- De [Tekst] link (bij tekst pop-up optie) wordt niet meer vet weergegeven.
- Kwartierstaat RTF uitvoer: vette en schuine weergave toegevoegd.
- PDF uitvoer: meerdere BK namen bij een persoon worden nu goed weergegeven.
- Het plaatsen selectie vak loopt niet meer over de plaats index heen bij kleine beeld schermen.
- Verbeterd zoeken op personen met o.a. accent teken in het voorzetsel bij een achternaam.
- Homepage: er worden nu 10 veel voorkomende namen getoond (was 5).
- De lay-out van de menubalk van de homepage en admin bladzijde is iets aangepast.
- Engels: de tekst "Non_marital" gewijzigd in "Non marital".
- Overbodige spatie verwijderd als er bij een persoon geen achternaam is.
- PDF uitvoer: de teksten "Beroep(en)" en "Woonplaats(en)" worden vet weergegeven.
- Menu: de talen selectie wordt nu in 2 kolommen weergegeven.
- De stamboom statistieken bladzijde gebruikt nu minder server geheugen.
* BUGS:
- Gezinsscherm: eerste item (bijvoorbeeld "Geboorte" tekst) wordt weer getoond met een hoofdletter.
- De RTF knop in de kwartierstaat werd t.o.r. altijd getoond.
- Gedcom bestand GensDataPro: tekst bij naam wordt nu verwerkt.
- Op de homepage ontbrak de naam van de stamboom.
- Dubbele spatie verwijderd in achternamen overzicht.
- Gedcom inlezen: voorzetsel bij naam werd niet goed opgeslagen in de database.

- ENGELS:
* NEW:
- New page: Places (by families). This new page is a list of marriage (notice) places. 
- Added portuguese language (by António Duarte).
- New group option: "Default presentation of text".
* IMPROVED:
- If a picture is missing or is removed, a "missing picture" is shown to prevent errors.
- Re-activated improvement: Improved pop-up menu for Firefox browser (by Ian).
- Family screen: replaced X, & and )( characters by children relationships by texts.
- Family screen: added text "Own code:" by own code.
- [Text] link (if text pop-up option is selected) isn't shown in bold font anymore.
- Added bold and italic fonts in RTF ancestor report.
- PDF export: multiple BK names are now properly shown.
- In places index the place select box doesn't block the place index anymore using small screens.
- Improved searching for surname prefixes (including a accent character).
- Main page: now showing 10 most frequent names (as 5 names).
- Changed the lay-out of homepage and admin page a little.
- Changed text "Non_marital" into "Non marital".
- Removed space if a person doesn't have a lastname.
- PDF Export: texts "Occupation(s)" and "Residence(s)" are now shown in bold font.
- Menu: language selection is now shown in 2 columns.
- Family tree statistics page now uses less server memory.
* BUGS:
- Familyscreen: first item (e.g. "Birth" text) is shown with a capital letter.
- RTF button in ancestor report was wrongly always shown.
- Gedcom file GensDataPro: text by name is processed now.
- The name of the family tree was missing at the homepage.
- Removed double space in lastname page.
- Gedcom reading: prefix by name wasn't properly saved in database.

## Version 5.0.6 (16-08-2014)

* NIEUW:
- RTF export voor gezin en parenteel.
- RTF export voor kwartierstaat (door Yossi).
- Nieuwe opties: tonen en verbergen van teksten en afbeeldingen in gezinsscherm, PDF en RTF rapport.
- Gezinsscherm, nieuwe optie [EXPERIMENTELE OPTIE]: "Toon teksten in popup scherm".
- Inlezen, weergeven en export van kwaliteit van gegevens bij bronnen.
* VERBETERD:
- Personen index: sorteren op datum en plaats verbeterd.
- Personen index: zoeken op geboorte/ doop en overlijden/ begraven (datum en plaats) is nu gecombineerd.
- Stamboom statistieken: verbeterde verwerking van statistieken, doop datums worden nu ook weergegeven.
- Gezinsscherm: een scheiding zonder verdere gegevens (en privacy filter aan) wordt nu weergegeven.
- Gezinsscherm: tekst items "_SHORT" in gezinsscherm omgezet naar gewone teksten (begr. is nu begraven etc.).
- Gezinsscherm: tekst en bron bij naam wordt nu meteen na de naam weergegeven.
- Gezinsscherm: de teksten "geboorte, doop, overleden, begraven, beroepen, plaatsen" en gebeurtenissen in het gezinsscherm worden nu vet weergegeven.
- Gezinsscherm: een ; teken toegevoegd na een woonplaats bij een beroep.
- Editor: jaartallen van 0 - 99 kunnen ingevoerd worden.
- Editor: datums voor het jaar 0 kunnen ingevoerd worden door BC toe te voegen: 13 oct 1100 BC.
- Editor: selectievakje gemaakt voor een scheiding zonder verdere gegevens.
- Editor: bij het verwijderen van een huwelijk/ relatie is het niet meer nodig om eerst alle kinderen los te koppelen.
- Frans taalbestand bijgewerkt (door Raymond Larche).
- Duits taalbestand bijgewerkt (door Marco Steinhaeuser).
- Hebreeuwse taalbestand bijgewerkt (door Yossi).
- Gedcom inlezen: bij het inlezen van de voornaam worden extra spaties verwijderd.
* BUGS:
- Index personen: sorteren op maand werkt weer goed.
- Uitgebreide bron: de link naar een bron bij adres werd niet goed weergegeven.

- ENGELS:
* NEW:
- Person index: improved ordering by date and place.
- Person index: search for born/ baptised and died/ buried (date and place) is now combined.
- RTF export for Family Group Sheet and Descendant Report.
- RTF export for ancestor report (by Yossi).
- New options: hide and show texts and pictures in familyscreen, PDF and RTF report.
- Familyscreen, new option [EXPERIMENTAL OPTION]: "Show texts in popup screen".
- Read, show and export of quality of data by sources.
* IMPROVED:
- Family tree statistics: improved processing of statistics, baptise dates are now shown.
- Familyscreen: divorce without further data is now shown if privacy filter is active.
- Familyscreen: changed "_SHORT" language items in family screen into standard texts.
- Familyscreen: text and source by name is now shown after a person name directly.
- Familyscreen: texts "birth, baptise, died, buried, occupations, residences" and events in family screen are now shown in bold.
- Familyscreen: added a ; character after living place by occupation.
- Editor: years 0 - 99 can be used now.
- Editor: dates before year 0 can be used by adding BC: 13 oct 1100 BC.
- Editor: added a checkbox for a divorce without further data.
- Editor: it's no longer needed to disconnect all children before removal of a marriage/ relation.
- Updated french language (by Raymond Larche).
- Updated german language (by Marco Steinhaeuser).
- Updated hebrew language (by Yossi).
- Gedcom processing: extra spaces in firstname are removed now.
* BUGS:
- Index persons: restored ordering by month.
- Extended source: a link by source by address wasn't shown properly.

## Version 5.0.5 (27-06-2014)

* NIEUW:
- Nieuw zoekvak "Voorzetsel bij achternaam" toegevoegd bij uitgebreid zoeken.
- Administratie schermen: lay-out aangepast (licht grijze kleuren).
* VERBETERD:
- HuMo-gen update controle geeft nu een melding bij uitgeschakelde extensie php_curl.dll en verkeerde schrijfrechten van update map.
- Gedcom export: regeleinde LF gewijzigd in: CR/LF.
- Muteren: als er één stamboom is, dan kan die niet meer verwijderd worden.
- Gezinsscherm: vette weergave van tekst "Gehuwd met:" was nog niet overal goed.
- Gezinsscherm: verbeterde weergave van "Samenwonen" teksten.
- Personen index: weergave van meerdere relaties verbeterd.
- Muteren: een tabbladen menu toegevoegd bij muteren van personen en huwelijken.
- Muteren: een vak toegevoegd met de namen van de geselecteerde persoon met ouders, relaties en kinderen.
- Muteren: het is nu mogelijk zelf een doodsoorzaak toe te voegen.
- Fins taalbestand bijgewerkt (door Rauno Salomäki).
- Duits taalbestand bijgewerkt (door Marco Steinhaeuser).
* BUGS:
- Achternamen index werkte niet goed bij doorklikken (bij achternaam op meerdere bladzijden).
- Muteren: enkele fouten opgelost bij het toevoegen van personen en families in een nieuwe stamboom.
- Muteren: klein foutje opgelost bij toevoegen van een kind of persoon.
- Taalfoutjes opgelost voor datums (Aldfaer): "tussen" wordt: "van", "en" wordt: "tot".
- Popup verbetering voor smartphones en tablets (voorlopig) weer verwijderd. Niet alle menu knoppen werkten meer goed.

- ENGELS:
* NEW:
- Added a searchfield "Lastname prefix" in extended search.
- Admin screens: changed layout (light grey colors).
* IMPROVED:
- HuMo-gen update now shows a text when exention php_curll.dll is disabled and wrong write settings of update folder.
- Gedcom export: line ending LF changed into: CR/LF.
- Editor: if there is only one family tree, it can't be removed.
- Family screen: some texts "Married  to:" were not shown in bold.
- Family screen: improved showing of "Living together" texts.
- Person index: improved text of multiple relations.
- Editor: added a tab menu in person and marriages editor.
- Editor: added a box with names of selected person, parents, relations and children.
- Editor: it's now possible to add a death cause yourself.
- Updated finnish language (by Rauno Salomäki).
- Updated german language (by Marco Steinhaeuser).
* BUGS:
- Problem in lastnames index (when clicking on a name that uses multiple pages).
- Editor: solved some faults when adding persons and families in a new family tree.
- Editor: solved a small error when adding a child or person.
- Solved language bugs (Aldfaer program): "between" is now: "from", "and" is now "to".
- Removed popup improvement for smartphones and tablets (for now). Some menu buttons didn't work anymore.

## Version 5.0.4 (31-05-2014)

* NIEUW:
- Personen, plaatsen en bronnen indexen: vernieuwde lay-out. Index in tabel met extra kopregel voor sorteer opties.
- O.a. voor Pro-Gen: getuigen bij geboorte en overlijden worden ingelezen en weergegeven.
- Personen index: er kan nu gezocht worden op beroep, postcode, woonplaats, getuigen en tekst bij persooon (bij uitgebreid zoeken).
- Het thema "Elegant green" is vervangen door het nieuwe thema "Green Field".
* VERBETERD:
- Tekst "Mt-DNA" gewijzigd in "mtDNA".
- Gezinsscherm: kind nr. gewijzigd van "1) " naar "1. ".
- Gezinsscherm: lay-out van kind nummers verbeterd: vaste breedte insteld.
- Gezinsscherm: de lijnen tussen de kinderen verwijderd.
- Gezinsscherm: weergave van huwelijken bij kinderen aangepast.
- Gezinsscherm: eerste text bij huwelijk/ relatie regel is vet (Gehuwd, Relatie, etc.). Deze regel is uitgelijnd met de gegevens van de vader.
- Gezinsscherm: getuigen en religie staan nu tussen haakjes.
- Verbeterd pop-up menu voor Firefox browser (door Ian).
- Enkele CSS (stylesheet) items aangepast.
- Opmerkingen toegevoegd in footer.php, zodat duidelijk is waar eigen code toegevoegd kan worden.
* BUGS:
- De standaard gezins instellingen werkten niet goed.

- ENGELS:
* NEW:
- Person, places and sources indexes: renewed lay-out. Index in table with a new headline for sort options.
- For Pro-gen: birth and decease witnesses are read and shown.
- Person index: it's now possible to search for profession, zip-code, living place, witnesses and text by person (in extended search).
- Replaced "Elegant green" theme by the new theme "Green Field".
* IMPROVED:
- Changed text "Mt-DNA" into "mtDNA".
- Family screen: changed child number: "1) " into "1. ".
- Family screen: improved lay-out of child numbers: fixed width.
- Family screen: removed lines between children.
- Family screen: changed lay-out of marriages by children.
- Family screen: first text in marriage/ relation line is bold (Married, Relation, etc.). This line is aligned with the data of the father.
- Family screen: witnesses and religion are now show between brackets.
- Improved pop-up menu for Firefox browser (by Ian).
- Changed some CSS (stylesheets) settings.
- Added remarks in footer.php, now it's clearer where to put your own code.
* BUGS:
- Solved problems in default family settings.

## Version 5.0.3 (09-05-2014)

* NIEUW:
- Nieuw icoon in personen popup: DNA overzichten (door Yossi).
- Afbeeldingen gekoppeld aan geboorte en overlijden worden verwerkt en weergegeven.
- Afbeeldingen gekoppeld aan gebeurtenissen bij een persoon worden ingelezen en weergegeven.
- Beheer > Instellingen: optie om † karakters makkelijker om te zetten naar ∞ karakters in alle taalbestanden.
- Beheer > Instellingen: link en uitleg over sitemap.
- Beheer > Instellingen: watermerk tekst en kleur voor PDF uitvoer kan nu hier ingesteld worden.
- Beheer > Instellingen, optie toegevoegd: "Contact formulier: gebruik nieuwsbrief vraag".
* VERBETERD:
- DNA overzichten verbeterd, alle DNA verwanten van de geselecteerde persoon worden weergeven (door Yossi).
- Functie voor weergeven van namen verbeterd.
- Verbeterde pull-down menu's voor Android tablets en telefoons (door Ian).
- Update script verbeterd, het versie overzicht wordt nog op één scherm getoond (bij de volgende update).
- Duitse taal bijgewerkt (door Peter).
- Zwitserse tijdlijn bestand bij duitse taal toegevoegd (door Peter).
- Update scripts voor HuMo-gen versies ouder dan 4 jaar uitgeschakeld.
- Tekst toegevoegd bij muteren: Het is mogelijk om verborgen teksten of opmerkingen te plaatsen in alle tekst velden met # tekens. Bijv.: #Controleer geboorte datum#
- Tekst bij optie verbeterd: Toon verborgen tekst/ opmerkingen (tekst tussen # tekens in tekst velden, bijv. #controleer geb. datum#)
- Geheugen verbruik bij inlezen van gedcom bestand is verminderd (opslaan van niet verwerkte items).
- Mobiele versie aangepast voor RTL talen, o.a. hebreeuws (door Yossi).
* BUGS:
- Muteren: Het voorbeeldscherm werkte niet goed als er meerdere stambomen zijn.
- Muteren: In sommige gevallen werd een verkeerd huwelijk getoond bij een persoon.
- Muteren: muteer scherm liep vast bij zeer grote stambomen.
- De database regel "SET NAMES 'utf8'" uitgeschakeld in de mobiele versie.

- ENGELS:
* NEW:
- New icon in person popup: DNA Charts (by Yossi).
- Pictures connected to birth and deceased are now processed and shown.
- Pictures connected to a person event are processed and shown.
- Control > Settings: option to change all † characters into ∞ characters in all language files.
- Control > Settings: link and manual for sitemap.
- Control > Settings: watermark text and color can now be set in this page.
- Control > Settings, added the option: "Mail form: use newsletter question".
* IMPROVED:
- Improved DNA charts, all DNA related family members of the selected person are shown (by Yossi).
- Improved function to show names.
- Improved pull-down menu's for Android tablets and phones (by Ian).
- Improved update script: version history is now shown only once (by next humo-gen update).
- Updated german language (by Peter).
- New swiss timeline file by german language (by Peter).
- Disabled updated scripts for HuMo-gen versions older than 4 years.
- Editor, added text: In all text fields it's possible to add a hidden text/ own remarks by using # characters. Example: #Check birthday.#
- Improved text by option: Show hidden text/ own remarks (text between # characters in text fields, example: #check birthday#)
- Improved memory usage with gedcom reading (storage of non-processed items).
- Improved mobile version for RTL languages like hebrew (by Yossi).
* BUGS:
- Editor: Example screen didn't work if there are multiple family trees.
- Editor: In some cases a wrong marriage was shown by a person.
- Editor: editor crashed with very large family trees.
- Disabled "SET NAMES 'utf8'" database line in mobile version.

## Version 5.0.2 (11-03-2014)

* NIEUW:
- Y-DNA en Mt-DNA selectie in de grafische parenteel uitvoer (door Yossi).
- Talen editor: "Fuzzy" teksten worden nu ook getoond en kunnen gewijzigd worden (door Yossi).
- Muteren: datum kan nu ook ingevoerd worden als 2-8-2013 of 2/8/2013 (door Yossi).
- Aldfaer gedcom inlezen: adoptie, stief kind, wettig kind en pleeg kind wordt verwerkt.
* VERBETERD:
- Muteren van plaatsen en adressen is nu geïntegreerd bij muteren van personen.
- Muteren van allerlei namen, titels en getuigen is nu geïntegreerd bij personen en relaties.
- Muteren: toevoegen van ouders en partners verbeterd.
- Muteren: voorbeeld van gezinsscherm wordt nu in een popup weergegeven.
- Muteren: er worden "placeholder" teksten gebruiken bij o.a. data en plaatsen.
- Muteren: zoeken van partner of kind kan nu ook met ID.
- HuMo-gen versie controle wordt nu ook 1x per dag uitgevoerd bij een mislukte verbinding.
- Bijgewerkte franse taal (door Raymond Larche).
- Improved installation of HuMo-gen.
* BUGS:
- Adoptie ouders werden niet meer getoond bij een geadopteerd kind.
- Muteren: toevoegen van afbeeldingen werkte niet meer.
- Muteren: muteren huwelijksgetuigen niet goed.

- ENGELS:
* NEW:
- Y-DNA en Mt-DNA selection in graphical descendant report (by Yossi).
- Language editor: "Fuzzy" items are now shown, and can be edited.
- Editor: it's now possible to add date's with 2-8-2013 or 2/8/2013 (by Yossi).
- Aldfaer gedcom reading: adoption, steph child, legal child and foster child is processed.
* IMPROVED:
- Editor: editing of places and addresses is now integrated with person editing.
- Editing of special names, titles and witnesses is integrated with person and relation editing.
- Editor: improved connecting of parents and partners.
- Editor: example of family screen is now shown in popup screen.
- Editor: using placeholder texts for dates and places.
- Editor: search for partner or child with ID.
- HuMo-gen version control will also be checked once a day if connection failed.
- Updated french language (by Raymond Larche).
- Improved installation of HuMo-gen.
* BUGS:
- Adoption parents were missing by a adopted child.
- Editor: it wasn't possible to add pictures.
- Editor: problem with editing marriage witnesses.

## Version 5.0.1 (22-02-2014)

* VERBETERD:
- Het muteren van gebeurtenissen is volledig herzien. Gebeurtenissen staan nu in het persoons en gezins gedeelte.
- De foto pop-up werkt nu ook bij hele grote foto's (door Yossi).
- Verbeterde relatie berekening, en nieuwe lay-out (door Yossi).
- Update script controleert nu ook op schrijfrechten van de update map.
- Verbeterde weergave van voortgang database backup (door Yossi).
- Bijgewerkt taalbestand fins (door Rauno Salomäki).
- Bijgewerkt taalbestand frans (door Carlos).
- Muteren: bij alle persoons zoekvelden datums toegevoegd.
- In de mail naar de admin wordt nu een link naar het gezin meegestuurd als een gebruiker informatie heeft toegevoegd (aan dat gezin).
* BUGS:
- Geen weergave van personen in mobiele versie.
- Google maps: lijst met personen werkte niet.
- Na toevoegen van een huwelijk bleef het scherm hangen.
- Aantallen personen en gezinnen bij meerdere stambomen niet goed.
- RSS feed werkte niet meer.
- PDO connectie: charset=utf8 gewijzigd in db_login.php.
- Muteren: twee keer klikken op een volgorde pijl bij de gebeurtenissen werkt weer (door Yossi).

- ENGELS:
* IMPROVED:
- Editing of events is completely changed. Events are now shown in the person and family section.
- Photo popup screen also works with very large pictures (by Yossi).
- Improved relationship calculator and new lay-out (door Yossi).
- Update script now checks write permissions of update folder.
- Improved progress texts when database backup is made (by Yossi).
- Updated finnish language (by Rauno Salomäki).
- Updated french language (by Carlos).
- Editor: added dates by all person search results.
- In de admin mail a family link is add if a user added information about the family.
* BUGS:
- No persons shown in mobile version.
- Google maps: no list of persons.
- Screen freezes after adding of a marriage.
- Wrong numbers of persons and families with multiple family trees.
- Problem in RSS feed.
- PDO connection: changed charset=utf8 in db_login.php.
- Editor: double clicking a up/ down arrow by events works again (by Yossi).

********************************************************************
* Let op: HuMo-gen 5.x werkt alleen met PHP versie 5.x of nieuwer! *
********************************************************************

## Version 5.0 (06-02-2014)

* NIEUW:
- De MySQL database queries zijn vervangen door PDO database queries (door Yossi).
- Bij de verwantschapsberekening is een uitgebreide verwantschapsberekening toegevoegd. Er worden nu meer verwantschappen gevonden (door Yossi).
- Er kunnen nu makkelijk "Standaard" (bijv. engelse) teksten ingesteld worden voor alle talen van een stamboom.
- Gebruikers kunnen nu zelf notities of opmerkingen toevoegen bij een persoon in de stamboom (optioneel).
- Nieuwe groepsoptie: "Gebruiker mag notities/ opmerkingen toevoegen bij een stamboom".
- Muteren: in personen scherm kan nu ook op personen ID worden gezocht (door Yossi).
- Schaduw toegevoegd bij personen pop-up menu.
- Nieuwe gebruikers groep optie: Standaard weergave van gezinsscherm (compact/ uitgebreid).
- Nieuwe gebruikers groep optie: Standaard weergave van Google maps in gezinsscherm (verberg/ toon).
* VERBETERD:
- Verbeterde lay-out van Google maps scherm (door Yossi).
- In gebruikersbeheer kan nu een gebruikers e-mail adres worden toegevoegd of gewijzigd.
- In de editor kunnen nu docx bestanden worden toegevoegd bij een persoon (door Yossi).
- Gedcom: inlezen van namen verbeterd. Regels zonder / aan het eind en 3 naam delen worden nu goed verwerkt.
- Gedcom inlezen: meerdere gedcom bestanden worden nu "case-insensitive" gesorteerd (door Yossi).
- Gedcom inlezen: bij herhaaldelijk inlezen van hetzelfde gedcom bestand, wordt dat bestand alvast geselecteerd (door Yossi).
- Gedcom inlezen: datum 0945 wordt nu omgezet naar 945 (door Yossi).
- Bladzijden gemaakt bij de talen editor, om problemen bij sommige provider te voorkomen (door Yossi).
- Bijgewerkte franse taal (door Raymond Larche en Carlos).
- Bijgewerkte duitse taal (door Marco Steinhaeuser).
- Tekst "Eerst inloggen alstublieft." gewijzigd in: "Selecteer een andere stamboom, of log in voor de geselecteerde stamboom.".
- E-mail adres voor gebruikers-registratie formulier kan nu apart worden ingesteld.
- Er wordt nu alleen een melding gestuurd na een succesvolle gebruikersregistratie (door Mark).
* BUGS:
- Gedcom uitvoer van crematie verbeterd.
- Muteren: het was niet mogelijk om een bron toe te voegen in een nieuwe stamboom.
- Diverse bugs opgelost voor "LTR" talen o.a. hebreeuws (door Yossi).
- Personen linken ontbraken bij weergave van een bron.
- Verbeterd gendex bestand, er was geen uitvoer na een lege stamboom regel.
- Bij meer dan 9 gebruikersgroepen werden de nieuwe groepen altijd beheerder (door Mark).

- ENGELS:
********************************************************
* Remark: HuMo-gen 5.x needs PHP version 5.x or newer. *
********************************************************
* NEW:
- Replaced MySQL database queries by PDO queries (by Yossi).
- Improved relationship calculator by adding a extended relationship calculator. This will find more relations in a family tree (by Yossi).
- It's now possible to easily add "Default" (e.g. english) texts for all languages in a family tree.
- Users can now add notes or remarks by a person in the family tree (optional).
- New group option: "User is allowed to add notes/ remarks by a person in the family tree".
- Editor: it's now possible to search persons by person ID (by Yossi).
- Added a shade by person pop-up menu.
- New user group option: Default presentation of family page (compact/ expanded).
- New user group option: Default presentation of Google maps in family page (hide/ show).
* IMPROVED:
- Improved lay-out of Google maps screen (by Yossi).
- In user administration it's now possible to add or change a user e-mail address.
- Docx documents can be added by a person (by Yossi).
- Gedcom: improved reading of names. Lines without a / character at the end and 3 name parts are processed properly.
- Gedcom reading: multiple gedcom files are now order case-insensitive (by Yossi).
- Gedcom reading: if a gedcom file is read multiple times, it's default selected (by Yossi).
- Gedcom reading: date 0945 is converted to 945 (by Yossi).
- Multiple pages in language editor, to prevent errors by some providers (by Yossi).
- Updated french language (by Raymond Larche and Carlos).
- Updated german language (by Marco Steinhaeuser).
- Changed text "Please login first." into: "Select another family tree, or login for the selected family tree.".
- E-mail address for user registration form can now be set seperated.
- A mail is only send after a successfull registration (by Mark).
* BUGS:
- Improved gedcom export of cremation.
- Editor: it wasn't possible to add a new source in a new family tree.
- Solved several bugs for "LTR" language e.g. hebrew (by Yossi).
- Missing person links in a source.
- Improved gendex file. No data if an empty family tree line was added.
- If more then 9 groups were added, the new groups were always admin groups (by Mark).

## Version 4.9.4 (15-12-2013)

* NIEUW:
- Het is nu mogelijk om HuMo-gen deels of volledig opnieuw te installeren met de automatische update.
- Zoeken naar namen in "Andere stambomen" (door Yossi).
* VERBETERD:
- Lay-out aangepast van diverse administratie schermen.
- Administratie scherm: verbeterde status balk bij inlezen van gedcom bestand (door Yossi).
- Muteren: wijzigen van bronnen wordt nu gedaan in een pop-up scherm.
- Muteren: er is nu één knop voor opslaan van meerdere gebeurtenissen en meerdere bronnen.
- Muteren: extra linken toegevoegd voor muteren van o.a. speciale namen, titels en allerlei getuigen.
- Nieuw tabblad menu voor de bladzijde: "Beheer stambomen".
- Tekst "Beroep(en)" vervangen door "Beroep" en "Beroepen" (enkelvoud en meervoud).
- Tekst "Woonplaats(en)" vervangen door "Woonplaats" en "Woonplaatsen" (enkelvoud en meervoud).
- Outline report: relaties werden dubbel weergegeven (door Yossi).
- Verbeterd samenvoegen van onbekende personen (door Yossi).
- Bij zoeken naar namen moeten er nu minimaal 3 karakters ingevoerd worden om hoge server load te voorkomen (o.a. bij grote stambomen).
* BUGS:
- PDF weergave van kwartierstaat was niet meer goed.

- ENGELS:
Download page, for manual update: <http://humo-gen.com/download>
TIP: it's possible to do an automatically update! Go to the [update wiki](http://humo-gen.com/genwiki/index.php?title=Update) for a manual!
* NEW:
- It's now possible to partly or fully re-install HuMo-gen using the automatically update.
- Search for names in "All but selected tree" (by Yossi).
* IMPROVED:
- Changed lay-out of several admin screens.
- Admin screen, reading of gedcom file: improved status bar (by Yossi).
- Editor: editing of sources is now done in a pop-up screen.
- Editor: saving of multiple events and multiple sources is now done with one button.
- Editor: added extra links for editing of special names, titles and witnesses.
- New tab menu for "Family tree administration" page.
- Replaced "Occupations" by "Occupation" and "Occupation" (singular and plural texts).
- Replaced "Residences" by "Residence" and "Residences" (singular and plural texts).
- Outline report: relations were shown twice.
- Improved merging of unknown persons (by Yossi).
- To prevent high server load (especially with large family trees) name search must have 3 characters at least.
* BUGS:
- PDF export of ancestor report didn't work properly.

## Version 4.9.3 (25-10-2013)

* NIEUW:
- In het gezinsscherm worden de relaties en huwelijken bij een kind getoond.
- In stamboom controle: controle geboren binnen 9 maanden na huwelijk ouders, en voor huwelijk ouders (door Yossi).
- In stamboom controle: kinderen geboren binnen 9 maanden na het vorige kind van dezelfde moeder (door Yossi).
- In de namen index worden nu alle huwelijken en relaties bij een persoon getoond.
- Nieuwe gebruikersgroep optie: 'Toon "PDF Rapport" knop in gezinsscherm en rapporten.'.
- Gedcom export is nu ook mogelijk met ANSI uitvoer.
- In de admin map een "gedcom_files" map toegevoegd voor uploaden en inlezen van gedcombestanden.
* VERBETERD:
- De lay-out van de menu balk is aangepast.
- Lay-out van administratie schermen aangepast.
- Als familieleden een relatie hebben of zijn getrouwd, dan worden de dubbele huwelijken in de parenteel uitvoer gefilterd.
- Enkele functies in person_cls.php verbeterd.
- In gezinsscherm de linkerkant marge vergroot bij de persoonsteksten.
- Gezinsscherm: tekst "zoon van/ dochter van" staat nu achter de persoonsnaam.
- Gezinsscherm: personen pop-up wat kleiner gemaakt (regels iets smaller).
- Gezinsscherm: vakken voor personen en kinderen iets ruimer gemaakt.
- Naam zonder / karakters worden nu ingelezen: 1 NAME Living (door Yossi).
- Alias met teveel / karakters worden nu goed verwerkt: 1 ALIA Frederik /McLean/ (door Yossi en Huub).
- Stamboom controle verbeterd, kind - ouder verbinding wordt gecontroleerd en hersteld bij fouten.
* BUGS:
- Einde relatie bij Aldfaer gedcom werd weergegeven als scheiding.
- Namen met een ' teken erin kunnen nu ook worden gevonden met de zoekfunctie.
- Er kunnen nu voorzetsels gemuteerd worden als de optie magic_quotes_gpc aan staat.
- In bepaalde gevallen werd huwelijk of relatie: "X N.N." niet weergegeven in de personen index.

- ENGELS:
Download page, for manual update: <http://humo-gen.com/download>
TIP: it's possible to do an automatically update! Go to the [update wiki](http://humo-gen.com/genwiki/index.php?title=Update) for a manual!
* NEW:
- In the familyscreen relations and marriages of a child are shown.
- Family tree data check: check for birth within 9 month of marriage parents, en birth before marriage of parents (by Yossi).
- Family tree data check: check for children born within 9 months after previous child of same mother (by Yossi).
- In de name index all marriages and relations of a person are shown.
- New usergroup option 'Show "PDF Report" button in family screen and reports'.
- Gedcom export can be done using the ANSI character set.
- Added a "gedcom_files" folder in the admin folder for upload and reading of gedcom files.
* IMPROVED:
- Changed lay-out of menu bar.
- Changed lay-out of admin screens.
- If family members have a relation (or are married), the double marriages in the descendant report are filtered.
- Improved some functions in person_cls.php.
- More left margin in family screen by person texts.
- Family screen: moved text "son of/ daughter of" behind person name.
- Family screen: person pop-up is smaller now (smaller lines).
- Family screen: more padding around persons and children.
- Names without / characters are now read properly: 1 NAME Living (by Yossi).
- Alias with too much / characters is now processed: 1 ALIA Frederik /McLean/ (by Yossi and Huub).
- Improved family tree check, child - parent connection is checked and restored if wrong.
* BUGS:
- Aldfaer gedcom: end of relation was shown as divorse.
- Names including a ' character can now be found using the search engine.
- Prefix editor now can be used if the option magic_quotes_gpc is enabled.
- In some cases marriage or relation: "X N.N." was missing in person index.

## Version 4.9.2 (28-09-2013)

* NIEUW:
* VERBETERD:
- De hourglass chart kan nu zoomen, er kunnen 12 generaties voorouders en 15 generaties nakomelingen worden gekozen (door Yossi).
- Bij de uitgebreide personen pop-up worden nu doop- en begraaf datum/ plaats getoond als geboorte of ovl. datum/ plaats onbekend is.
- Bij grafische overzichten wordt de doop- en begraaf datum/ plaats getoond als er geen geboorte of ovl. datum/ plaats bekend is.
- Google maps: mogelijkheid om de schuif rechts te laten beginnen, laat alle plaatsen zien (door Yossi).
- Verbeterde franse vertaling (door Raymond).
- Verwerken van gedcom MyHeritage items: 2 _AKA/ _MARNM (door Jac Messerschmidt).
- Gedcom export: er kunnen nu teksten met referentie worden geëxporteerd (door Jac Messerschmidt en Huub).
- Gedcom export: het juiste HuMo-gen versie nummer wordt nu geëxporteerd.
- Gedcom export: "Submitter" is toegevoegd (eigenaar stamboom).
- Gedcom export: downloaden van gedcom bestand verbeterd.
- Bij toevoegen van nieuwe gebruikers is de standaard gebruikersgroep nu "family".
- In de mobiele versie worden meer gegevens weergegeven o.a. crematie, relaties en scheiding.
- In de namen index wordt nu het laatste huwelijk bij een persoon weergegeven (i.p.v. een willekeurig 1e, 2e etc. huwelijk).
* BUGS:
- Gedcom export van lengte en breedte graad bij plaatsen werkte niet.
- Bij sommige providers werd een afbeelding beginnend met \ niet goed verwerkt.
- Inlezen van bronnen in MyHeritage gedcom bestand verbeterd.
- Bij klikken op een persoon in de grafische kwartierstaat en parenteel, wordt die persoon de hoofdpersoon.
- Bij inlezen van extra gedcom bestand in een stamboom werden gekoppelde teksten niet goed verwerkt.
- Inlezen van 2e huwelijk in BK gedcom bestand gaf problemen bij andere gedcom bestanden.
- In de mobiele versie werd begraven getoond met de tekst overleden.

- ENGELS:
Download page, for manual update: <http://humo-gen.com/download>
TIP: it's possible to do an automatically update! Go to the [update wiki](http://humo-gen.com/genwiki/index.php?title=Update) for a manual!
* NEW:
* IMPROVED:
- Zoom function in hourglass chart, 12 generations ascendants en descendants (by Yossi).
- In the extended person popup a bapt. or buried date/ place is shown if birth or death date/ place is unknown.
- In graphical screens the bapt. or buried date/ place is shown if birth or death date/ place is unknown.
- Google maps: possibility to set the slider at the right, which will show all places (by Yossi).
- Improved french translations (by Raymond).
- Process gedcom MyHeritage items: 2 _AKA/ _MARNM (by Jac Messerschmidt).
- Gedcom export: referenced texts can be exported (by Jac Messerschmidt and Huub).
- Gedcom export: HuMo-gen version numbering is now the correct version number.
- Gedcom export: submitter is added (owner family tree).
- Gedcom export: improved downloading of gedcom file.
- Default usergroup for new users is now: "family".
- Mobile version: more details are shown like cremation, relations and divorce.
- In name index the last marriage of a person is shown (instead of a random 1st, 2nd etc. marriage).
* BUGS:
- Bug in gedcom export of latitude and longitude of places.
- Pictures starting with \ didn't processed properly.
- Improved reading of sources in MyHeritage gedcom file.
- When clicking a person in graphical ancestor or descendant chart, the person will be the main person.
- When reading a extra gedcom file in a family tree, connected texts didn't process properly.
- Reading of 2nd marriage in BK gedcom file was a problem for other gedcom files.
- In mobile version died was shown in stead of buried by buried data.

## Version 4.9.1 (18-08-2013)

* NIEUW:
- Nieuw grafisch overzicht: Zandloper overzicht (door Yossi).
- Nieuwe optie bij gedcom import: "Sorteer kinderen en huwelijken op datum (alleen nodig als kinderen of huwelijken in verkeerde volgorde staan)"
- Het is nu mogelijk om een parenteel te tonen onder de Fanchart (door Yossi).
- De meeste gedcom inlees opties worden nu bewaard voor de volgende keer inlezen.
* VERBETERD:
- De resultaten van zoek opdrachten worden sneller weergegeven (door Yossi en Huub).
- De weergave van de verjaardagenlijst is aangepast (door PaulR en Huub).
- In editor een query verbeterd, waardoor opslaan van personen sneller gaat (door Yossi).
- Melding na gebruikersregistratie aangepast.
- Administratie: mogelijkheid gemaakt om gebruikers te verwijderen.
- Extra tekst bij bronnen wordt nu weergeven met "bron tekst".
- Inlezen van afbeeldingen met een ' teken in de naam verbeterd (door Yossi en Huub).
- Inlezen van gedcom items verbeterd, teksten met ' en " erin worden beter verwerkt.
- Controle voor "magic_quotes_gpc" in PHP versies > 5.3.0 uitgeschakeld (verouderde functie).
* BUGS:
- Geen afbeeldingen meer in PDF uitvoer (door Yossi).
- Bij instelling "van Mons, Henk", was de volgorde in zoekresultaten niet goed van namen met voorzetsels (door Yossi).
- Volgorde van CMS bladzijden kon soms niet gewijzigd worden.
- PDF uitvoer was niet goed, bij diverse personen werden gegevens getoond van voorgaande personen (door Yossi).
- Bug in automatische update procedure voor beta versies.
- Enkele engelse taalfouten gewijzigd (door PaulR).
- In sommige gevallen waren er dubbele resultaten in de lijst "Laatste wijzigingen". En de sortering van de resultaten is verbeterd.
- Plaatsnamen met bijv. een " karakter in de plaats verstoorden de werking van de Google Maps bladzijde.
- Muteren: muteren van plaatsnamen met o.a. een " karakter verbeterd.

- ENGELS:
Download page, for manual update: <http://humo-gen.com/download>
TIP: it's possible to do an automatically update! Go to the [update wiki](http://humo-gen.com/genwiki/index.php?title=Update) for a manual!
* NEW:
- New graphical chart: Hourglass chart (by Yossi).
- New gedcom import option: "Order children and families by date (only needed if children or families are in wrong order)"
- It's now possible to show a descendant chart below the fan chart (by Yossi).
- Most gedcom read options are now stored for next reading of gedcom file.
* IMPROVED:
- Results of search options are speed up (by Yossi and Huub).
- Redesign of the anniversary list (by PaulR and Huub).
- Improved a query in the editor, which improves speed of saving of persons (by Yossi).
- Changed user registration text.
- Admin: it's now possible to remove a user.
- Extra text by sources is now shown with "source text".
- Improved reading of pictures including a ' character in the name (by Yossi and Huub).
- Improved reading of gedcom items. Texts with ' and " will be better processed.
- Disabled check for "magic_quotes_gpc" in PHP versions > 5.3.0 (deprecated function).
* BUGS:
- No pictures in PDF export (by Yossi).
- Ordering of names with prefixes was wrong when option "van Mons, Henk" was  used.
- Solved problem with order of CMS pages.
- Improved PDF export: data of previous persons was shown in next persons (by Yossi).
- Bug in automatical update procedure for beta versions.
- Changed some english language faults (by PaulR).
- In some cases double results in list "Latest changes". Also improved ordering of results.
- Places including a " character disturbed the Google Maps page.
- Editor: improved editing of places with a " character.

## Version 4.9 (15-06-2013)

* NIEUW:
- Mogelijkheid om een watermerk toe te voegen bij PDF uitvoer (in include\fpdf16\fpdfextend.php. Door Yossi).
- Ingelogde gebruikers kunnen hun wachtwoord wijzigen in een nieuw menu item: Instellingen.
- Na aanmelding van een nieuwe gebruiker wordt een mail gestuurd naar de beheerder.
- In het administratie scherm wordt nu de PHP en MySQL versie getoond, met een eventuele melding bij een oude PHP of MySQL versie.
- In het administratie gebruikers scherm een statistieken kolom toegevoegd.
* VERBETERD:
- PDO database (voorbereid voor toekomstige versie): UTF-8 weergave verbeterd voor letters met accenten.
- Muteren: bij een huwelijk worden niet meer alle personen in het keuzemenu geladen. Daardoor wordt het muteerscherm sneller weergegeven bij grote stambomen.
- Geboorte en doop datum toegevoegd in zoeklijst van verwantschaps berekening.
* BUGS:
- PDO database verbinding uitgeschakeld, i.v.m. problemen bij gebruikers met een oude PHP of MySQL versie op de server.
- Bij het verwijderen van een stamboom werden de tabellen "connections" en "repositories" niet verwijderd.

- ENGELS:
* NEW:
- Now it's possible to add a watermark in PDF export (in include\fpdf16\fpdfextend.php. By Yossi).
- Logged in user can change their password in a new menu item: Settings.
- If a new user registers, a mail is send to the admin.
- In the admin screen the PHP and MySQL version is shown, with a text if an old version is used of PHP or MySQL.
- Added a statistics column in the admin user screen.
* IMPROVED:
- PDO database (preparation for future version): improved accented characters for UTF-8 pages.
- Editor: no more loading of all persons in marriage selection menu, this speeds up the editor screen for large family trees.
- Added birth and baptise date in searchlist of relationship calculator.
* BUGS:
- Disabled PDO database connection because of users with an old PHP or MySQL version of the server.
- If a family tree was removed, the tables "connections" and "repositories" were not removed.

## Version 4.8.9.1 (19-05-2013)

* NIEUW:
- Mogelijkheid om item "Inloggen" in menu te verbergen voor bezoekers. 
- Vernieuwd db_login.php bestand, met nieuwe PDO database verbinding (door Yossi en Huub)
- Het is nu ook mogelijk om van png en gif afbeeldingen thumbnails te genereren (door Yossi).
* VERBETERD:
- HuMo-gen update systeem werkt nu ook als "allow_url_fopen" is uitgeschakeld bij de provider.

- ENGELS:
* NEW:
- Possibillity to hide "Login" for visitors in the menu.
- Renewed db_login.php file, used for new database connection using PDO (by Yossi and Huub).
- It's now possible to generate thumbnails of png and gif pictures (by Yossi).
* IMPROVED:
- Humo-gen update system now alse works if "allow_url_fopen" is disabled by provider.

## Version 4.8.9 (20-04-2013)

* NIEUW:
- Nieuwe optie gemaakt bij lezen van gedcom om inlezen te versnellen met "batch" verwerking.
- Het is nu mogelijk om een gezipt gedcom bestand te uploaden.
- Mogelijkheid gemaakt voor bezoekers om zich te registreren.
- 2 TITL bij een object wordt ingelezen en weergegeven.
- Verborgen optie: humo-gen/languages/change_all.php om overlijdens teken (&amp;#134;) in alle taal bestanden te wijzigen in oneindig symbool: &infin; (door Yossi).
* VERBETERD:
- Update engelse taal (door Paul).
- Update van engelse timeline bestanden (door Paul).
- De rand om afbeeldingen is aangepast, zodat bij een muis beweging de tekst niet meer verspringt.
- Personen gekoppeld met object worden nu in het fotoboek getoond.
- Meerdere beroepen worden nu op volgorde van datum gezet, of als tweede op volgorde uit het gedcom bestand.
- Meerdere foto's in een gezin met en zonder teksten worden nu beter weergegeven.
- Inloggen in administratie met htaccess verbeterd voor editor. 
- 1 IMMI > 2 CONC/ 2 CONT wordt ingelezen en weergegeven.
- 1 PUBL > 2 CONC/ 2 CONT wordt ingelezen en weergegeven.
- 1 OBJE > 2 FORM jpeg wordt ingelezen.
- Gedcom inlezen: verwerken van pers_prefixes.php verbeterd.
- Gedcom inlezen: javascript van voortgangsbalk verbeterd, aparte script bestand is verwijderd.
- Gedcom inlezen: lay-out van voortgangsbalk verbeterd.
- Tekst in bron met verwijziging wordt nu weergegeven.
- Automatisch update script verbeterd (controle op versie nummer).
* BUGS:
- Inlezen van UTF-8 bestanden met een BOM header ging niet goed.
- In PDF export werd een verkeerde overlijdensdatum getoond bij meerdere kinderen (door Yossi).
- Thema selectie vak verbeterd voor Firefox (door Ben).
- Opslaan van gewijzigde talen verbeterd (door Yossi).
- Zoeken in meerdere stambomen gaf soms te weinig of geen resultaten.
- Gedcom lezen liep vast bij foto's met een accent teken erin, bijvoorbeeld: Cote D'azur.jpg
- Installatie probleem opgelost: "BLOB/TEXT column 'page_text' can't have a default value".

- ENGELS:
* NEW:
- A new optionally "batch processing" to speed up reading of gedcom file.
- It's now possible to upload a zipped gedcom file.
- Update of english timeline files (by Paul).
- Possibility for visitors to register themself.
- 2 TITL by an object is read and shown.
- Hidden option: humo-gen/languages/change_all.php to change death symbol (&amp;#134;) in all language files into infinity symbol &infin; (by Yossi).
* IMPROVED:
- Update english language (by Paul).
- Adjusted the border around images, no more text movement if mouse is hoovering the image.
- Persons connected to an object are now shown in the photobook.
- Multiple occupation are now ordered by date, or secondary by gedcom file order.
- Multiple photo's in a family with or without text, are now shown properly.
- Improved htaccess login in administration for editor.
- 1 IMMI > 2 CONC/ 2 CONT is read and shown.
- 1 PUBL > 2 CONC/ 2 CONT is read and shown.
- 1 OBJE > 2 FORM jpeg is read.
- Reading gedcom file, processing of pers_prefixes.php improved.
- Read gedcom file: remove seperate progress bar java script file.
- Read gedcom file: improved layout of progress bar.
- Text in source with reference is shown.
- Improved automatically update script (version numbering)
* BUGS:
- Improved reading of UTF-8 files including a BOM header.
- In PDF export wrong deceased data by multiple children (by Yossi).
- Improved theme selection box for Firefox (by Ben).
- Improved saving of changed languages (by Yossi).
- Sometimes there were no results with search in multiple family trees.
- Gedcom reading stopped if there was a accent character in name of photo, example: Cote D'azur.jpg
- Solved installation problem "BLOB/TEXT column 'page_text' can't have a default value".

## Version 4.8.8 (16-02-2013)

Er wordt een kleine database update gedaan in deze versie!
* NIEUW:
- Ronde hoeken toegepast bij alle overzichten (door Yossi).
- PDF uitvoer in outline overzicht (door Yossi).
- PDF uitvoer in kwartierblad (door Yossi).
- Gebruikersgroepen uitgebreid: meer menu items zijn nu in- en uit te schakelen (door Yossi).
- Nieuwe algemene optie: "Zoekmachines: Verberg stamboom (niet indexeren)/ Toon homepage en CMS bladzijden".
- 1 RESI / 2 ADDR (adres bij woonplaats) wordt nu ingelezen en weergegeven.
- 1 OCCU / 2 PLAC (plaats bij beroep) wordt nu ingelezen en weergegeven.
- Bron bij sexe wordt nu ingelezen en weergegeven.
- Bij gedcom inlezen, worden niet verwerkte items in de database opgeslagen.
* VERBETERD:
- Datums toegevoegd aan zoekresultaten in editor (personen zoekveld).
- Bij muteer scherm wordt doop datum bij kinderen getoond als geb. datum onbekend is.
- Leeftijd berekening verbeterd bij juliaanse/ gregoriaanse opslag van datums:
	"1 Jan 1634/5" of bijvoorbeeld: "25 Dec 1600/4 Jan 1601".
- Jquery bestanden voor mobiele versie in HuMo-gen gezet.
- Gezins statistieken werken nu ook in de mobiele versie.
- "footer.php" gemaakt bij de mobiele versie, zodat er makkelijk een eigen (teller)script is toe te voegen.
- Engelse teksten verbeterd (door Paul).
* BUGS:
- Favoriet toevoegen werkt nu bij een gezin zonder vader.
- Bij toevoegen van een persoon werden niet alle gegevens opgeslagen (o.a. geb., doop, ovl en begr.).
- De "Info" knop werkte niet altijd goed in de mobiele versie.
- "iconv" foutmelding in PDF uitvoer onderdrukt (door Yossi).

- ENGELS:
In this version a small database update will be done!
* NEW:
- Add rounded corners in all reports (by Yossi).
- PDF export in outline report (by Yossi).
- PDF export in ancestor sheet (by Yossi).
- Extended usergroups: more menu items can be enabled/ disabled (by Yossi).
- New general setting: "Search engines: Hide family tree (no indexing)/ Show frontpage and CMS pages"
- 1 RESI / 2 ADDR (address by living place) is read and shown.
- 1 OCCU/ 2 PLAC (place by occupation) is read and shown.
- Source by sexe is read and shown.
- Non processed gedcom tags are now saved in the database when a gedcom file is read.
* IMPROVED:
- Added dates to search results in editor (person search).
- In editor screen, by children, the baptise date is shown if the birth date is unknown.
- Improved calculation of ages if julian and gregorian dates are used:
	"1 Jan 1634/5" or: "25 Dec 1600/4 Jan 1601".
- Added jquery files for mobile version in HuMo-gen.
- Added family statistics in mobile version.
- Added "footer.php" in mobiele version (can be used for own scripts like counters).
- Improved english texts (by Paul).
* BUGS:
- Solved favorite bug in family without a known father.
- Some data was missing when a person was added (birth, baptise, death and burial).
- The "Info" button didn't work properly in the mobile version.
- "iconv" fault message suppressed in PDF export (by Yossi).

## Version 4.8.7 (24-12-2012)

* NIEUW:
- Uitgebreide controle van datums in de stamboom (door Yossi).
* VERBETERD:
- Muteren: lay-out aangepast en [+] [-] items toegevoegd.
- Muteren: bij toevoegen van een bestaand kind aan een gezin kan nu gezocht worden op naam.
- Muteren: bij toevoegen of wijzigen van een huwelijk kan er gezocht worden op naam.
- Muteren: bij toevoegen van ouders kan er gezocht worden op naam.
- Muteren: als een persoon is overleden/ begraven, dan wordt automatisch de "levend" instelling aangepast. 
- Bij de automatische update is het nu mogelijk om bestanden te selecteren en oude bestanden te verwijderen.
- Bij de  automatische update wordt de ip_files map niet meer gecontroleerd.
- Bij het inlezen van een gedcom bestand wordt het "levend" item automatisch aangepast.
- Tijdslimiet verlengd bij de automatische update.
* BUGS:
- Automatisch weergeven van de mobiele website werkte niet meer.
- Muteren: database werd niet goed bijgewerkt na het selecteren van een ander persoon in een huwelijk.
- Opslaan van gewijzigde talen verbeterd. De .mo bestanden werden soms niet opgeslagen.
- Aantal huwelijksjaren werd weergegeven bij een scheiding zonder datum gegevens.

- ENGELS:
* NEW:
- Extensive check of dates in family tree (by Yossi).
* IMPROVED:
- Editor: improved lay-out and added [+] and [-] items.
- Editor: added search box (name) to add an existing child to a family.
- Editor: added search boxes (names) for adding male and female.
- Editor: added search box (name) for adding parents.
- Editor: if a person is deceased/ buried, the "alive" setting is automatically changed.
- It's now possible to select and remove files using the automatically update.
- The ip_files folder is now skipped in the automatically update.
- Item "alive" is automatically changed when a gedcom file is read.
- Longer timelimit for automatically update.
* BUGS:
- Automatical show of mobile website was disabled.
- Editor: database was not properly updated if another person was selected in a marriage.
- Improved saving of changed languages. In some cases the .mo file was not saved.
- Marriage years were shown if there was a divorce without end date.

## Version 4.8.6 (08-12-2012)

* NIEUW:
- Mogelijkheid voor automatische update van HuMo-gen!
- 2e huwelijk van BK gedcom bestand kan ingelezen worden (door Yossi).
* VERBETERD:
- Het antwoord op de anti-spam vraag (mailformulier) is niet meer hoofdlettergevoelig.
- In de menu balk de favorieten lijst en het zoekveld verwisseld.
- In de favorieten lijst wordt nu ook een gedcomnummer getoond.
* BUGS:
- Het mailformulier werkte niet meer als de anti-spam vraag uit stond.
- Google maps markers hadden allemaal één kleur en grootte (door Avarnes).

- ENGELS:
* NEW:
- Possibility to update HuMo-gen automatically!
- 2nd marriage in BK gedcom file can be processed (by Yossi).
* IMPROVED:
- Mailform anti-spam question is no longer case-sensitive.
- Exchanged places in menu bar of favorite list and searchfield.
- Added a gedcomnumber number in the favourites list.
* BUGS:
- Mailform didn't work if anti-spam question was off.
- One colour and size by the Google maps markers (by Avarnes).

## Version 4.8.5 (23-11-2012)

* NIEUW:
- Muteerschermen volledig opnieuw ingedeeld. Er is nu één groot muteerscherm voor een persoon met gezin.
- Mobiele versie van HuMo-gen, wordt automatisch weergegeven voor smartphones! (door René, aangepast door Yossi en Huub).
- Op de administratie bladzijde: een automatische update controle van HuMo-gen.
- Sitemap toegevoegd in hoofdmap van HuMo-gen, kan gebruikt worden voor zoekmachines...
- Betere print mogelijkheden gemaakt voor de grafische kwartierstaat en parenteel (door Yossi).
- "Anti-spam" vraag mogelijkheid toegevoegd bij het mail formulier.
- Mogelijkheid gemaakt om een kleuren markering bij een persoon toe te voegen.
- Bij inlezen van gedcom bestanden kunnen de gedcom ID's opnieuw gegenereerd worden (door Yossi).
- Zweedse taal toegevoegd (door Tobbe).
- Italiaans toegevoegd (door Ambrogio Chiotti).
- Uitgebreidere stamboom controle gemaakt (controle van stamboom tabellen).
* VERBETERD:
- Verbeterd snelzoek vak: Er kan nu gezocht worden op "Huub Mons", "Mons Huub", "Huub van Mons", "van Mons, Huub", "Mons, Huub van" and even "Mons van, Huub" (door Yossi Beck).
- Muteerscherm: zoekvakken voornaam en achternaam samengevoegd.
- Muteerscherm: verwijderen van personen verbeterd.
- Muteerscherm: koppelen en loskoppelen van personen en kinderen verbeterd.
- Spaanse taal verbeterd (door Andres).
- Engelse help scherm verbeterd (door Joel).
- Sliders (by Google maps en grafische parenteel) werkend gemaakt voor o.a. Android tablets en telefoons (door Yossi).
- Opslaan van algemene instellingen verbeterd.
- Verbeterde verwantschapsberekening voor zweeds (door Yossi).
- Teksten "Man" en "Woman" gewijzigd in "Male" en "Female".
- Personen editor: "usualname" gewijzigd in "nickname".
- Samenvoegen van personen: "callname" gewijzigd in "nickname".
- In editor de teksten gewijzigd: "birth" in "born" en "burial" in "buried".
- Zoeken op persoons ID (voor afstammelingen) toegevoegd in Google maps (door Yossi).
- Onderhoud van Google maps database verbeterd (door Yossi).
- Gedcom import en export van HuMo-gen privacy filter verbeterd.
- Inlezen van foto's aangepast: script verbeterd om een pad van een foto bestand te verwijderen.
- Koptekst (o.a. engels) gewijzigd van "Ancestor chart" en "Descendant chart".
- Weergave deense karakters verbeterd in o.a. tijdslijn.
* BUGS:
- Tijdlijn overzicht verbeterd voor personen met alleen een doopdatum, begint dan niet meer bij jaar 0 (door Yossi).
- Fotoalbum kon geopend worden zonder de juiste authorisatie.
- "Zero results" bug opgelost in Google maps admin (door Yossi).

- ENGELS:
* NEW:
- Completely redesigned the editor screen. Now there is one large editor screen for person and family.
- Mobile version of HuMo-gen, automatical shown for smartphones! (by René, updated by Yossi and Huub).
- An automatical update check in the administration page.
- Added sitemap in main folder of HuMo-gen, can be used for search engines...
- Better print screens for graphical descendant and ascendant charts (by Yossi).
- Added a "Block-spam" question to the mail form.
- Colour marks can be added by a person.
- Gedcom ID's can be regenerated if gedcom file is read (by Yossi).
- Added swedish language (by Tobbe).
- Added Italian language (by Ambrogio Chiotti).
- Extended family tree check (checks family tree database tables).
* IMPROVED:
- Improved quicksearch: now you can enter "Huub Mons", "Mons Huub", "Huub van Mons", "van Mons, Huub", "Mons, Huub van" and even "Mons van, Huub" (by Yossi).
- Editor screen: combined search fields firstname and lastname.
- Editor screen: improved removal of persons.
- Editor screen: improved connect and disconnect of persons and children.
- Improved spanish translation (by Andres).
- Improved english help page (by Joel).
- Sliders improved (used in Google maps and graphical descendant chart) for Android tablets and phone's (by Yossi).
- Improved saving of general settings.
- Improved relationship calculator for swedish (by Yossi).
- Changed texts "Man" and "Woman" into "Male" and "Female".
- Person editor: changed "usualname" into "nickname".
- Merge editor: changed "callname" into "nickname".
- In editor dchanged texts: "birth" into "born" and "burial" into "buried".
- Added search of person ID (descendants) in Google maps (by Yossi).
- Improved administration of Google maps database (by Yossi).
- Improved writing and reading of HuMo-gen privacy filter in gedcom file.
- Improved reading of photo's: better script to remove path from a photo filename.
- Changed head texts of "Ancestor chart" and "Descendant chart".
- Improved danish characters in timeline.
* BUGS:
- Improved timeline for persons with baptise date only, it doesn't start by year 0 now (by Yossi).
- Photobook could be used without proper authorisation.
- Solved "Zero results" bug in Google admin screen (by Yossi).

## Version 4.8.4 (02-09-2012)

* NIEUW:
- Het is nu mogelijk om gezinnen op te slaan in een favorieten lijst.
- In het tijdlijn overzicht wordt nu de leeftijd weergegeven.
- Nieuw logo in administratie scherm (door Joel).
- Nieuw thema "Nightlock" (door Joel).
- De CMS welkomst bladzijde kan nu per taal ingesteld worden (door Yossi).
- Media bestanden kunnen ge-upload worden (door Yossi)
- Audio en documenten kunnen getoond worden bij een persoon (door Yossi).
- Afbeeldingen bij gezinnen worden ingelezen en weergegeven.
- In de verwantschapsberekening kan nu ook gezocht worden op gedcom nummer (door Yossi).
- Een nieuw scherm en een link toegevoegd met Cookie informatie in HuMo-gen (i.v.m. Europese wet).
* VERBETERD:
- Pull-down menu in hebreeuwse taal (door Yossi).
- Google map in familie scherm breder gemaakt.
- Ovl. van kinderen toegevoegd in Google map in gezinsscherm.
- Muteerscherm: text "Snelkeuze" gewijzigd in "Favorieten".
- Muteerscherm: knoppen bij stamboom keuze en favorieten verwijderd (kan nu in pull-down menu geselecteerd worden).
- Engelse taal items verbeterd (door Joel).
- Geen huwelijksjaren meer vermelden bij een scheiding zonder datum.
- Functie "basename" weer gebruikt i.p.v. eigen functie voor verwijderen van pad in bestandsnaam.
- Kopregel bij losse personen verbeterd.
- Verbeterde zoekfunctie voor personen bij samenvoegen van personen (door Yossi).
- Verbeterde werking van pop-up menu's in Joomla en WordPress (door Yossi).  
* BUGS:
- In sommige gevallen werkte de personen link niet in de verjaardagen lijst.
- Taalfoutjes opgelost in Nederlands taalbestand.
- Google map in gezinsscherm: bij kinderen werd "ovl." getoond i.p.v. "geb.".
- Bron bij adres bij gezin werd niet goed ingelezen (van gedcom bestand) en weergegeven.
- Editor: aantal bronnen in menu wordt weer weergegeven.

- ENGELS:
* NEW:
- It's now possible to add families in a favorites list.
- In timeline, person's age is shown.
- Added a new logo to the admin screen (by Joel).
- New theme "Nightlock" (by Joel).
- The CMS welcome/ homepage can now be set per language (by Yossi).
- Media files can be uploaded (by Yossi).
- Audio and documents can be shown by a person (by Yossi).
- Pictures by families are read and shown.
- In the relationship calculator, it's now possible to search by gedcomnumber.
- Added a new screen and a link with HuMo-gen cookie information (because of European cookie law).
* IMPROVED:
- Pull-down menu in hebrew language (by Yossi).
- Wider google map in family screen.
- Added death of children in family Google map.
- Improved dutch language file for editor.
- Editor: removed "family tree" and "favorite" selection buttons (can be selected in pull-down menu).
- Improved some english language items (by Joel).
- Don't show marriage years if there is a divorse without date.
- Used function "basename" instead of own function to remove path from a filename.
- Improved header line for single persons (not connected to a family).
- Improved search option for persons in manual merge function (by Yossi).
- Improved pop-up menu's for use in Joomla and Wordpress (by Yossi).
* BUGS:
- In some cases the person link in the birthday list didn't work.
- Solved some language faults in Dutch language file.
- Google family map: wrong text "death" instead of "birth" by children.
- Source by adress by family was not read (from gedcom file) and shown.
- Editor: number of sources in menu is shown again.

## Version 4.8.3 (31-05-2012)

* NIEUW:
- Nieuwe privacy filter optie: weergave voorletters: "D. E. Duck".
- Nieuwe privacy filter optie: filter personen op overlijdensjaar.
- In het familie scherm de volgende tekst toegevoegd: "TIP: gebruik [pop-up icon] voor andere (kwartierstaat en parenteel) overzichten.".
- Adoptie ouders kunnen toegevoegd worden in HuMo-gen.
* VERBETERD:
- Privacy filter toegevoegd aan verjaardagenlijst.
- Config bestand KCFinder gewijzigd ('disabled' => false) i.v.m. veiligheid.
- Bij gefilterde namen in de personen lijst, de tekst "PRIVACY FILTER" gewijzigd in "Naam gefilterd".
- In de personen lijst is "Uitgebreide weergave" nu de default weergave.
- Oude code verwijderd uit index.php en menu.php.
- Bij gebruik van 2 privacy filters:
1) HuMo-gen (levend of overleden), Aldfaer (vinkje ovl.) of Haza-data (levende personen filteren)
2) Privacy filter jaar
Heeft het 2e filter hogere prioriteit als beide filters aktief zijn.
* BUGS:
- Weergave van menu in hebreeuws verbeterd (door Yossi).

- ENGELS:
* NEW:
- New privacy option: show initials: "D. E. Duck".
- New privacy option: filter persons by deceased year.
- Added text in family screen: "Tip: Use [pop-up icon] for other (ancestor and descendant) reports.".
- Adoption parents can be added in HuMo-gen.
* IMPROVED:
- Added a privacy filter to the birthday list.
- Changed KCFinder config file ('disabled' => false) for security reasons.
- In person list (filtered names), changed the tekst "PRIVACY FILTER" into "Name filtered".
- In person list "Expanded view" is now the default value.
- Removed old code from index.php and menu.php.
- If 2 privacy filters are activated:
1) HuMo-gen (alive or deceased), Aldfaer (death sign), Haza-data (filter living persons)
2) Privacy filter year
De second filter is now a higher priority if both filters are used.
* BUGS:
- Improved hebrew menu (by Yossi).

## Version 4.8.2.1 (24-05-2012)

* VERBETERD:
- De HuMo-gen versie regel toegevoegd aan "Stamboom index".
* BUGS:
- Met url_rewrite aan, werkten de stamboom linken niet in Stamboom > Stamboom index.
- Enkele verkeerde teksten in de stamboom statistieken (oudste en jongste geboortedatum moest zijn: overlijdensdatum).

- ENGELS:
* IMPROVED:
- Added the HuMo-gen version line to "Family tree index".
* BUGS:
- If url_rewrite is selected, the tree selection links didn't work in Family tree > Family tree index.
- Some wrong texts in family tree statistics (oldest/ youngest birth date should be: death date).

## Version 4.8.2 (18-05-2012)

* NIEUW:
- Een CMS systeem, waarmee eigen bladzijden kunnen worden toegevoegd aan HuMo-gen!
- Compleet vernieuwde backup en restore methode (door Yossi).
- Een verbeterde talen editor (door Yossi).
- Een google maps kaart bij een gezin (door René, Huub en Yossi).
- Bij de Google maps administratie kan een plaats nu makkelijk op een kaart worden aangegeven of verplaatst (door René en Yossi).
- Een namen-voorzetsel editor (om voorzetsels te kunnen aanpassen, die worden gebruikt bij inlezen van een gedcom).
* VERBETERD:
- Menu wijzigingen: een nieuw menu "Genealogie" voor eigen bladzijden. En een nieuw menu "Stamboom".
- Bij een scheiding zonder datum worden er geen huwelijksjaren meer weergegeven.
- De tekst "Gescheiden met:" gewijzigd in: "Gescheiden van:".
- Huwelijk: de tekst "8 jaar" gewijzigd in: "8 jaar gehuwd".
- Bij een overleden persoon zonder ovl. datum wordt geen leeftijdsberekening meer gedaan.
- Foto's van een persoon met privacy filter worden niet meer weergegeven in het fotoboek.
- Voorzetsel (bij een naam) met een hoofdletter worden weer met een hoofdletter getoond.
* BUGS:
- Weergave van enkele teksten in verwantschapsberekening hersteld (door Yossi).
- De talen editor werkte niet als bij de provider get_magic_quotes_gpc is geactiveerd.

ENGELS:
* NEW:
- A CMS System, so it's possible to add your own pages to HuMo-gen!
- Completely renewed backup and restore method (by Yossi).
- An improved language editor (by Yossi).
- A google map by a family (by René, Huub en Yossi).
- In Google maps administration it's now possible to mark a place on a map, or to move the place (by René and Yossi).
- a name prefix editor (to edit all prefixes needed if a gedcom is read).
* IMPROVED:
- Menu changes: new menu item "Genealogy" for own pages. And a new menu item "Family tree".
- Don't show marriage years if there is a divorce without date.
- Changed the tekst "Divorced to:" into: "Divorced from:".
- Marriage: changed the text "8 years" into: "8 years married".
- No more age calculation if a person is deceased and there isn't a death date.
- Photo's of a privacy person are hidden in the photobook.
- Person prefixes with a capital letter, are shown with a capital letter.
* BUGS:
- Recovered some texts in relation calculation (by Yossi).
- Language editor didn't work if get_magic_quotes_gpc is activated by provider.

## Version 4.8.1 (01-04-2012)

* NIEUW:
- De talen bestanden zijn volledig herzien. De "language.txt" bestanden zijn omgezet naar "xx.po" en "xx.mo" bestanden (door Huub en Yossi).
- De talen zelf zijn nagezien door Rauno Salomäki (Fins), Yossi (Hebreeuws), Huub (Engels, Nederlands, Duits), Avarnes (Noors), en anderen die Launchpad gebruiken.
- Gedcom bestand: adoptie kinderen worden ingelezen en weergegeven.
- Joel heeft de engelse tijdlijn teksten verbeterd.
- Bij het installeren van HuMo-gen kunnen wachtwoorden ingesteld worden.
- Installatie script verbeterd: database instellingen kunnen nu online ingesteld worden.
* VERBETERD:
- Meerdere gemengde teksten (teksten en @Nxx@ verwijzingen) worden nu goed getoond.
- Scheiding zonder verdere gegevens wordt nu ook ingelezen (gedcom) en weergegeven.
- Lay-out van pull-down menu voor RTL talen verbeterd (door Yossi).
- Verbeterde werking van talen vlaggetjes bij muteren stamboom teksten.
- Verbeterd inlezen van geocodes van gedcom file (DECIMAL i.p.v. FLOAT).
- Bij weergave van voetnoten worden bronnen weer gecombineerd.
- Inlezen van gedcom bestanden met extra tekst bij bron is verbeterd.
- Enkele verbeteringen in Google Maps, o.a. automatische update na gedcom inlezen (door Yossi).
- Enkele privacy velden bij de administratie gebruikersgroepen kunnen niet meer leeg worden gemaakt.
- Hebreeuwse taal verder vertaald en nagezien op fouten (door Yossi).
- Verborgen bronnen (restrictie) kunnen worden geëxporteerd en geïmporteerd met gedcom.
- Lengte en breedte graad van plaatsen kan worden geëxporteerd naar gedcom.
* BUGS:
- Inlezen van grote gedcom bestanden ging langzaam sinds versie 4.8.
- Update procedure liep vast als er geen user_log tabel was.
- Weergave van scandinavische letters in PDF uitvoer verbeterd (door Yossi).
- Volledige gedcom export werkte niet meer (sinds versie 4.8).
- Een getuige met een link kon niet worden weergegeven.

ENGELS:
* NEW:
- Completely renewed language files. "language.txt" files are converted into "xx.po" and "xx.mo" files (by Huub & Yossi).
- The languages are updated by Rauno Salomäki (Finnish), Yossi (Hebrew), Huub (Eglish, Dutch, German), Avarnes (Norwegian), and others using Launchpad.
- Gedcom file: adoption children are processed and shown in family sheets.
- Updates english timeline texts by Joel.
- By installation of HuMo-gen, passwords can be set.
- Improved installation script: database settings can be done online.
* IMPROVED:
- Mixed multiple texts (text and @Nxx@ texts) are now properly shown.
- Divorse without a date or text is processed (gedcom) and shown in family screen.
- Pull-down menu lay-out improved for RTL languages (by Yossi).
- Improved language flags by editing of tree texts.
- Improved reading of geocodes from gedcom file (DECIMAL used instead of FLOAT).
- If footnotes are used, the sources are now combined again.
- Improved reading of extra text in source in gedcom file.
- Some improvements for Google Maps, automatical update after gedcom reading (by Yossi).
- Some privacy fields in admin usergroups can't be emptied anymore.
- Updated Hebrew language, and check for faults (by Yossi).
- Hidden sources (restriction) can be exported and imported using gedcom.
- Longitude and latitude of places can be exported to gedcom.
* BUGS:
- Reading of large gedcom files was very slow since version 4.8.
- Update procedure stopped if there was no user_log table.
- Improved nordic letters in PDF reports (by Yossi).
- Fully gedcom export didn't work (since version 4.8).
- A witness with a link could not be shown.

## Version 4.8 (16-02-2012)

NEDERLANDS:
* NIEUW:
- Er kan nu een gedcom bestand toegevoegd worden aan een bestaande stamboom (door Yossi Beck).
- Muteerschermen zijn aangepast, er is een vernieuwd menu.
- Bewaarplaatsen toegevoegd aan HuMo-gen (gedcom import, muteren en weergave bij bronnen).
- Gedcom export: relaties toegevoegd en postcode en telefoon bij adressen toegevoegd.
- Gedcom export: gedeeltelijke gedcom uitvoer mogelijk: parenteel of kwartierstaat van een persoon (door Yossi Beck).
- In Google maps kunnen afstammelingen van een persoon gemarkeerd worden (door Yossi Beck).
- Thema's: "Elegant_Blue" en "Experiment HTML5" verwijderd.
- Thema "Sky_Blue" toegevoegd (door Avarnes).
- Bij personen pop-up menu: ronde randen gemaakt (voor HTML5 browsers).
- Bronnen kunnen verborgen worden, dit is in te stellen per bron en per gebruikersgroep.
- Begonnen met voorbereidingen voor een nieuw taal systeem (met gettext).
* NIEUW BRONNEN SYSTEEM:
- Compleet vernieuwd bronnen systeem.
- Er kan een bewaarplaats aan een bron gekoppeld worden.
- Alle soorten bronnen kunnen nu als voetnoot worden weergegeven.
- Bij elk item (bijv. persoon, geboorte, overlijden, gebeurtenissen, adressen) zijn nu meerdere bronnen mogelijk.
- Bij elk item kan een bron-rol (bijv. schrijver of vader) of bron-bladzijde nr. toegevoegd worden.
- Bron bij een gezin kan nu gemuteerd worden.
- Bron bij tekst-persoon kan nu gemuteerd worden.
- Gedcom import en export van bron-bladzijde, bron-rol en bron-datum bij alle bronnen.
- Gedcom import: bronnen bij gezins-gebeurtenissen worden nu ingelezen.
- Gedcom import: geocodes worden ingelezen (door Yossi & Huub).

* VERBETERD:
- Uiterlijk van de grafische kwartierstaat en parenteel verbeterd (door Avarnes, Yossi en Huub).
- Inlezen van Legacy gedcom bestand verbeterd (o.a. geen foutmeldingen meer bij extra bron teksten).
- Nieuw pull-down icoon in de menu balk (door Avarnes).
- Berekening aantal huwelijksjaren verbeterd.
- De mappen fpdf16, popup_menu, sliderbar, fanchart en lightbox verplaatst naar de map include.
- Het bestand htaccess verwijderd uit de include map.
- De talen noors (door Avarnes), hebreeuws (door Yossi Beck) en spaans (door Amaurer) zijn bijgewerkt.
- Verjaardagen RSS en gendex uitvoer: resultaten van verborgen stambomen worden niet meer weergegeven.
- Een internet link bij een persoon wordt nu in een nieuw scherm geopend.
- Weergave van meerdere bronnen met en zonder bron link (door Huub Mons en Yossi Beck).
- Bronnen pull-down menu ook in parenteel weergave gezet (door Yossi Beck).
- Het bronnen pull-down menu wordt verborgen als bronnen niet weergegeven mogen worden (door Yossi Beck).
- Diverse verbeteringen voor Google maps (door Yossi Beck).
- Verwerken van Google data verbeterd als "allow_url_fopen" UIT staat bij een provider (door Yossi Beck).
- Verbeterde scroll balk in "Laatste wijzigingen" overzicht.
- Gedcom bestand inlezen van Legacy: scheiding wordt nu verwerkt.
- Pull-down menu's weer werkend gemaakt voor iPhone/iPad iOS5 (door Yossi Beck).
- Bij aanklikken van een persoonsvak in de grafische kwartierstaat of parenteel wordt deze persoon weergegeven als hoofdpersoon in dat overzicht.
- In de personen index wordt een extra titel (NSFX) na de voornaam getoond.
- In hoofdmenu selectie vakje "bevat" etc. iets breder gemaakt.

* BUGS:
- Verwerken van accenten gaat fout bij inlezen van een gedcom bestand (fout sinds versie 4.7.1).
- Privacy filter bij huwelijksgegevens werkte niet goed, er werd teveel gefilterd.
- Fout na installatie "duplicate column" in groeps menu opgelost.
- Muteren van gebeurtenissen bij een 2e of later huwelijk gaf problemen.
- Enkele foutjes in de verjaardagen RSS opgelost.
- PDF uitvoer hersteld als bronnen als voetnoot worden weergeven (door Yossi Beck).
- Bron voetnoten werden t.o.r. getoond in de grafische parenteel.

ENGELS:
* NEW:
- It's now possible to merge a gedcom file into a HuMo-gen family tree (by Yossi Beck).
- Improved editing screens, renewed editing menu.
- Added repositories to HuMo-gen (gedcom import, editing and show repository by sources).
- Gedcom export: added relations and added zipcode and telephone by addresses.
- Gedcom export: partial gedcom export possible of ancestors or descendants of a person (by Yossi Beck).
- In Google Maps descendants of one person can be selected.
- Removed "Elegant_Blue" and "Experiment_HTML5" theme.
- Added "Sky_Blue" theme (by Avarnes).
- Added rounded corners by person-popup menu (for HTML5 browsers).
- Sources can be hide, this can be set per source and per user group.
- Did some preparations for a new language system (using gettext system).
* RENEWED SOURCE SYSTEM:
- Completely renewed source system.
- A repository can be connected to a source.
- All kinds of sources can be shown as footnotes.
- By every item (person, birth, death, events, addresses) multiple sources are possible.
- By every item a source-role (writer or father, etc) or source-page nr. can be added.
- Source by family van be edited.
- Source by text-person can be edited.
- Gedcom import and export of source-page, source-role and source-date by all sources.
- Gedcom import: sources by family-events are read.
- Gedcom import: geocodes are processed (door Yossi & Huub).

* IMPROVED:
- Improved lay-out of graphical ancestor report and descendant report (by Avarnes, Yossi and Huub).
- Improved imprt of Legacy gedcom (no more fault messages if extra text by a source is used).
- New pull-down icon in menu bar (by Avarnes).
- Improved calculation of marriage years.
- Moved folders fpdf16, popup_menu, sliderbar, fanchart and lightbox to folder include.
- Removed htaccess file from include folder.
- Updated languages: norwegian (by Avarnes), hebrew (by Yossi Beck) and spanish (by Amaurer).
- Birthday RSS and gendex export: results of hidden family trees are filtered.
- An internet link by a person is opened in a new screen.
- Show multiple sources with or without source link (by Huub Mons and Yossi Beck).
- Added source pull-down menu in ancestor report (by Yossi Beck).
- Hide source pull-down menu if sources are hidden (by Yossi Beck).
- Several improvements in Google maps (by Yossi Beck).
- Improved processing of Google data if "allow_url_fopen" is OFF in provider settings (by Yossi Beck).
- Improved scroll bar in "Latest changes" page.
- Gedcom reading of Legace: divorce is now processed.
- Restored pull-down menu's for iPhone/iPad iOS5 (by Yossi Beck).
- If a personbox is clicked in a graphical ancestor or descendant report, this person will be shown as mainperson in that report.
- In a person index an extra title is shown after the firstname.
- In mainmenu: the "contains" etc. box is a little wider.

* BUGS:
- Bug in reading gedcom with accented letters (fault since version 4.7.1).
- Bug in marriage privacy filter: there was too many filtering of marriage data.
- Solved "duplicate column" error in grous menu after installation.
- Solved editing of second or later marriage events.
- Solved some bugs in birthday RSS.
- Restored PDF export if sources are exported as footnote.
- Source footnotes were shown in graphical descendant report.

## Version 4.7.1.1 (25-12-2011)

* BUG:
- I.v.m. een bug in de gebruikers-groepen administratie, een tussendoor versie. De bug kon voorkomen bij nieuwe installaties en updates...

## Version 4.7.1 (30-10-2011)

NEDERLANDS:
* NIEUW:
- In het gezinsscherm en de parenteel kunnen bronnen weergegeven worden als voetnoten.
- Plaatsen editor voor alle geboorte, doop, overlijden en begrafenis plaatsen.
- Extended personen pop-up bij grafische kwartierstaat, kwartierblad en grafische parenteel.
- In de personen index kan nu gesorteerd worden op achternaam, voornaam, geb. datum, doop datum, overlijdens datum en begrafenis datum (Door Yossi Beck en Huub Mons).
- Wachtwoord generator om htaccess wachtwoorden te genereren.
- Ook doopplaatsen worden nu getoond in Google Maps (door Yossi Beck).
- Gramps: gedcom items "3 STAE" (staat), "3 POST" (postcode), "3 CTRY" (land) en alle "1 FACT" (gebeurtenissen) worden verwerkt.
- Gramps: internet linken worden verwerkt.
- Bronnen en adressen: NEW (nieuw) en CHAN (gewijzigd) datum en tijd wordt verwerkt.
- Muteren: tijd bij geboorte en overlijden kan aangepast worden.

* VERBETERD:
- Collatie voor stambomen alleen nog tonen als de tabellen gemaakt zijn.
- Maandnamen vertaald van stambomen in admin stambomen scherm.
- Gebruikersgroepen kunnen nu verwijderd worden.
- Muteren: het muteren van datums is verbeterd (met o.a. een keuze menu voor "voor", "na", etc.).
- Sorteren van bronnenlijst op datum is verbeterd.
- Bij Google maps kan de beheerder de datum keuze nu zelf ingestellen (door Yossi Beck).
- Contact formulier: er komt nu een pop-up als er geen geldig e-mail adres is ingevuld.

* BUGS:
- Landen statistieken weer hersteld (in administratie scherm).
- Een paar talen foutjes hersteld.
- De namen van de stambomen ontbraken op het admin status scherm.
- In sommige gevallen was er een foutmelding bij de landen statistieken.
- Bug in relatie berekening opgelost voor Noors (door Yossi Beck)
- Zoeken in speciale (persoons)namen werkte niet goed.

ENGELS:
* NEW:
- In family screen and descendant report it's now possible to show sources as footnotes.
- Place editor for all birth, baptise, death and burial places.
- Extended person po-up in graphical ancestor report, ancestor sheet and graphical descendant report.
- It's now possible to order by firstname, lastname, birth date, baptise date, death date, burial date in the person index.
- Password generator for htaccess passwords.
- Baptise places are processed now in Google Maps (by Yossi Beck).
- Gramps: gedcom items "3 STAE" (state), "3 POST" (zip code), "3 CTRY" (country) and all "1 FACT" (events) are processed.
- Gramps: internet links are processed.
- Sources and adresses: NEW and CHAN (changed) date and time is processed.
- Editor: birth and burial time can be changed.

* IMPROVED:
- Only show collation for family trees if tree tables are made.
- Translated month names in admin trees screen.
- Usergroups can be removed now.
- Editor: editing of date's is improved (an extra menu containing "before", "after" etc.).
- Sorteren van bronnenlijst op datum is verbeterd.
- In Google maps: the admin can change the timeline (by Yossi Beck).
- Contact form: a pop-up will be shown if there is no valid e-mail address.

* BUGS:
- Restored country statistics (in administration screen).
- Restored a few language items.
- Names of family trees were missing in admin status screen.
- In some cases there was a fault message in country statistics.
- Solved bug for norwegian in relationship calculater (door Yossi Beck).
- Search for special (person)names didn't work good.

## Version 4.7 (06-10-2011)

NEDERLANDS:

LET OP:
- Het db_login.php bestand is iets gewijzigd. Gebruik geen oud db_login.php bestand!
- Er wordt een database update gedaan (ga naar het administratie scherm voor de update)

* NIEUW:
- Google Maps! (by Yossi Beck).
- Finse en Noorse taal toegevoegd.
- Diverse wijzigingen voor weergave van Finse taal (door Yossi Beck).
- Nieuw thema "Experiment_HTML5". De eerste HTML 5 experimenten!
- De talen keuze staat nu in een pull-down menu. Daardoor zijn nog meer talen mogelijk.
- Bij inloggen wordt het ip adres opgeslagen en user of admin text.
- Na inloggen als beheerder, wordt in het hoofdmenu een link getoond naar het administratie menu.
- De database collatie kan gewijzigd worden (o.a. noodzakelijk voor Noors, zweeds etc).
- Een talen editor toegevoegd in het administratie gedeelte.

* VERBETERD:
- Update procedure volledig herzien.
- Interne PHP code en bestandsnamen verder vertaald naar engels.
- Het persoons pop-up menu iets groter gemaakt.
- Geen tussenscherm meer bij inloggen in het administratiescherm.
- Het privacy filter is aangepast. Privacy items van Haza-data en Aldfaer worden op dezelfde manier verwerkt.
- Berekening aantal jaren gehuwd verbeterd.
- In het snelzoek veld kan nu ook op voor- EN achternaam gelijktijdig worden gezocht.
- Privacy filter van gendex uitvoer verbeterd.
- Huwelijk gegevens toegevoegd in de grafische parenteel (door: Yossi Beck)
- Stijlen keuze en talen keuze wordt niet meer weergegeven bij zoekmachines.
- De "Alfabet" regel is aangepast: er worden alleen nog letters getoond die daadwerkelijk in de stamboom voorkemen.
- Inlezen van lange bron titels verbeterd (met CONT/ CONC in het gedcom bestand).
- Inlezen notes van Gramps verbeterd.
- Weergave van afbeeldingen in diverse overzichten aangepast.
- Weergave van persoonsnamen nagezien in diverse overzichten (o.a. privacy verbeterd).
- Alle plaats velden verhoogd van 50 naar 75 karakters.
- Weergave van namen in relatieberekening aangepast.
- In het scherm "Laatste wijzigingen" worden nu ook nieuw toegevoegde personen weergegeven.
- NSFX tekst bij persoon toegevoegd in personen index.
- Scherm plaatsen: nieuwe layout gemaakt voor het zoekgedeelte.

De eerste installatie van HuMo-gen is aangepast:
- Bij de eerste installatie zijn de standaard gebruikersnamen en gebruikersgroepen "beheer", "familie" en "gast" vertaald naar engels: "admin", "family" en "guest".
- Bij de eerste installatie wordt in het hoofdmenu een link naar het administratie scherm getoond.
- Bij de eerste installatie wordt nu Engels als default taal geselecteerd. Dit is eenvoudig te wijzigen in het administratie scherm.
- Bij een eerste installatie wordt nu de lijst met de gebruikersnamen en wachtwoorden getoond voordat de installatie is afgerond.

* BUGS:
- Enkele bugs in de update procedure opgelost.
- De schermen adressen en adres werkten niet meer.
- Kopteksten in browser hersteld.
- Na vorige updates werkte het zoeken in meerdere stambomen niet meer. Dit wordt opgelost met een kleine database update (pers_stillborn toegevoegd en velden pers_index_bapt en pers_index_death verwijderd).
- Volledig filteren van een naam in een kwartierblad gaf een error.
- Bij muteren van stamboom teksten stonden verkeerde taalnamen bij de taalvlaggen.
- Filteren van huwelijksteksten in gebruikersgroepen werkte niet.
- In het gendex overzicht ontbraken de voorzetsels bij de achternamen.
- De database backup bladzijde is uitgeschakeld. Voorlopig is het beter om een backup te maken met PhpMyadmin.
- Enkele foutjes met een N.N. persoon zijn opgelost (door Yossi Beck)

ENGELS:

Pay attention:
- The db_login.php file is changed. Do NOT use an old db_login.php file!
- A database update is done, go to the admin screen to do the update.

* NEW:
- Google Maps! (by Yossi Beck).
- Added finnish and norwegian language.
- Several changes to show finnish language (by: Yossi Beck).
- New theme "Experiment_HTML5". The first HTML 5 experiments!
- Choice of language is now made in a pull-down menu, more languages are possible now!
- When logged in, the ip address and user/ admin text is saved in log.
- When logged in as administrator, a link to the admin screen will be shown.
- Database collation can be changed (needed for Norwegian, swedish etc).
- Added a language editor in administration screen.

* IMPROVED:
- Completely re-programmed update procedure.
- Internal PHP code and file names translated to english.
- A larger person pop-up menu.
- Removed extra screen after administration login.
- Privacy filter is changed: Haza-Data and Aldfaer privacy items are processed in the same way.
- Improved calculation of years married.
- Quicksearch field can be used to find firstname AND lastname in one search.
- Improved privacy filter in gendex export.
- Marriage data added in graphical ancestor chart (by: Yossi Beck).
- Style choice and language choice is hidden for search engines.
- The "Alphabet" line is changed: only existing characters are shown.
- Improved import  of long source titels (using CONC/ CONT in gedcom file).
- Improved reading of Gramps notes.
- Improved showing of pictures in several reports.
- Improved (privacy filter etc.) person names in several reports.
- Changed all place fields from 50 to 75 characters.
- Improved names in relation calculator.
- New added persons are shown in "Latest changes" screen.
- Added NSFX text by person in person index.
- Screen places: improved lay-out for search places.

The first installation of HuMo-gen is changed:
- New installation: Standard usernames en usergroups "beheer", "familie" and "gast" translated to english: "admin", "family" and "guest".
- New installation: in the mainmenu a link is shown to the administration screen.
- New installation: English is now the default language. This can be changed in the admin screen.
- New installation: If installation is done, a list with usernames and passwords is shown.

* BUGS:
- Solved some bugs in the update procedure.
- Screens addresses and address didn't work any more.
- Restored head texts in the browser.
- After previous updates search in multiple family trees didn't work. Small update will be done to solve this (pers_stillborn added, fields pers_index_bapt and pers_index_death removed).
- Error in ancestor sheet if name was fully filtered..
- In family tree texts, the names of the languages in the flag pop-up was wrong.
- Filter of marriage texts in usergroups didn't work.
- In gendex screen the lastname prefixes were missing.
- The database backup page is disabled. For now it's better to use PhpMyadmin for a database backup.
- Solved some N.N. person bugs (by Yossi Beck).

## Version 4.6.4 (11-06-2011)

* NIEUW:
- Weergave van huwelijksjaren bij een huwelijk.
- Administratie schermen: compleet vernieuwde menu structuur.
- De tijdzone (o.a. voor datum functies) kan gewijzigd worden in het admin menu.
- Gedcom export: getuige bij doop, religie bij persoon, overlijdensoorzaak, crematie.

* VERBETERD:
- Voorbereiding voor Joomla: o.a. updated fanchart en admin schermen (door Yossi Beck)
- HuMo-gen info en credits schermen verbeterd (ander lettertype en betere kop).
- Privacy filter in fanchart verbeterd.
- Verbeterd inlezen van gedcom bestanden voor MAC computers (door Yossi Beck).
- Sky thema aangepast.
- In het mailformulier wordt geen voorbeeld e-mail adres meer getoond.

* BUGS:
- De link "Website" in het admin menu werkte niet meer goed (sinds versie 4.6.3).
- Scherm "Verwantschap berekenen" werkte niet goed meer (sinds versie 4.6.3).
- Het administratie statistieken scherm gaf soms een foutmelding.
- Bij opslaan van wijzigingen in het admin scherm worden weer meteen de nieuwe waarden getoond (fout sinds 4.6.3)
- Als een stamboom was geblokkeerd in de gebruikersgroepen, dan kon de stamboom nog bekeken worden met een directe link of via de cache van Google.
- $_mapping in ansel omzetting uitgeschakeld om foutmeldingen in PHP 4 te voorkomen (variabele werd al niet meer gebruikt?).
- In de Spaanse versie van de calculator zat een foutje in weergave van ooms en neven, waardoor het één generatie mis zat (hersteld door Yossi Beck).

## Version 4.6.3 (23-04-2011)

* NIEUW:
- De link "www.humo-gen.huubmons.nl" in het hoofdmenu is gewijzigd in: "humo-gen.com".
- Menu items (onder het hulp item): HuMo-gen info en HuMo-gen credits.
- Bij zoeken naar personen wordt nu ook gezocht op bijzondere namen zoals roepnaam, bijnaam, enz.
- Gedcom export: roepnaam en andere extra namen, tekst en bron bij namen, woonplaatsen, levenloos geboren kind, enz. enz.
- Zoekveld toegevoegd in het scherm "Laatste wijzigingen" (door Erwin Maas).
- Duitse taal voor de admin bestanden (door Johannes Prost), en verbeterd duits taal bestand.
- Tonko Boekhoud: aanpassingen aan HuMo-gen voor het "CMS Made Simple" systeem:
* Changed all include() to include_once()
* Added CMS_ROOTPATH to src, hrefs, includes, locations, etc where missing
* Updated styleswitcher.

* VERBETERD:
- Gedcom item "NICK" wordt nu altijd verwerkt als "roepnaam". BK gebruikers kunnen zelf de tekst in het taalbestand wijzigen van "roepnaam" in "bijnaam".
- Bij HZ-21 asverstrooiing wordt nu de datum getoond.
- Database veld pers_fams verhoogd van 100 naar 150 karakters. Dit i.v.m. programma's die hele grote gedcomnummers gebruiken (bijvoorbeeld: F1234567890).
- De database velden pers_index_bapt en pers_index_death zijn niet meer in gebruik en volledig vervallen.
- Legacy eigendom (property) wordt beter verwerkt.
- Een aantal gebruikersgroep variabelen vertaald naar engels.
- "Levenloos geboren" wordt apart verwerkt en opgeslagen in de database. Bij muteren, nieuwe optie: "Levenloos geboren kind".
- HuMo-gen is al deels voorbereid als Joomla component. Yossi Beck heeft een aantal rapporten/ bladzijden verder verbeterd voor Joomla.
- Bij een keuze in het menu "Extra", wordt het menu item "Extra" geselecteerd.
- De foto pop-up (lightbox) werkte niet meer goed in nieuwere browsers. Het script is ge-update.
- Het instellen van de tijdzone (voor allerlei tijd berekeningen) gebeurt nu in timezone.php.

* BUGS:
- Bij de administratie login kon er alleen ingelogd worden met maximaal 10 karakters voor de gebruikersnaam en het wachtwoord.
- Inlog script iets aangepast, om eventuele foutmeldingen te voorkomen.
- Het nieuwe editor icoon werkte niet goed bij meerdere stambomen.
- Bij gedcom inlezen worden nu ook foto's verwerkt met een ' teken erin (hoewel ik foto's met dit soort tekens niet zal aanraden...).
- PDF uitvoer van losse personen werkte niet.
- In sommige gevallen werd een leeftijd vermeld bij levenloos geboren kinderen.
- Het mailformulier werkte niet goed meer (in Windows Vista met het Windows Mail programma) sinds versie 4.6.2. (hersteld door Yossi Beck).
- In de editor waren gebeurtenissen niet vertaald.

## Version 4.6.2 (24-02-2011)

* NIEUW:
- Een "Laatste wijzigingen" overzicht voor bezoekers (door Erwin Maas).
- Nieuwe link in het personen pop-up menu: Admin -> Editor.
De beheerder en gebruikers met de groepsrechten "editor" kunnen nu rechtstreeks naar het personen muteer scherm gaan!
- De plaatsen index is herzien. Er is nu één overzicht met geb. pl., doop pl., woonplaats, ovl. en begraafplaatsen.

* VERBETERD:
- Bij de volgende items	kan nu een langere tekst in de eigen code gezocht worden (was 1 karakter).
	"Privacy gegevens van personen WEL weergeven (met de volgende tekst in eigencode)"
	"Privacy gegevens van personen NIET weergeven (met de volgende tekst in eigencode)"
	"Personen TOTAAL filteren (met de volgende tekst in eigencode)"
- Het contact (e-mail) formulier verstuurt nu e-mail met HTML opmaak. In de onderwerp regel worden de HTML codes verwijderd.
- In het admin statistieken scherm een aantal teksten vertaald.
- Inlezen van gedcom 5.5: titel bij naam (NPFX) wordt verwerkt.
- Inlezen van gedcom 5.5: voorzetsel bij naam (SPFX) wordt verwerkt.
- PHP commando "mysql_list_tables" vervangen (deprecated commando).
- De default karakterset voor een database tabel is nu UTF-8.

* BUGS:
- Het filter "Privacy filter jaar" werkte niet goed meer door de update in versie 4.6 en 4.6.1.

## Version 4.6.1 (01-02-2011)

* BUGS:
- De internet browser Opera gaf de lijst personen niet helemaal goed weer bij personen zonder gegevens achter de naam.
- De update procedure voor oudere HuMo-gen versies is verbeterd.
- Bij meerdere stambomen werkte de stamboom selectie in het admin scherm niet goed.
- Bij sommige providers kwam een "Warning: file_exists() [function.file-exists]: open_basedir restriction in effect." error bij het inlezen van een gedcom bestand.
- Bij sommige providers werden de gedcom_ascii/ansi/ansel bestanden niet herkend bij het inlezen van een gedcom bestand.
- Als er aan het eind van het tijdlijn bestand geen lege regel stond, dan werd de laatste regel tekst niet weergegeven.

## Version 4.6 (28-01-2011)

**************************************************************
INSTALLATIE OPMERKINGEN VOOR DEZE VERSIE BIJ EEN UPDATE:
* Dit is een grote update, de database wordt aangepast!
Maak eventueel eerst een database backup.

* Ga NA de installatie naar het admin menu.
Er wordt dan een update gedaan van de stambomen!
**************************************************************
* NIEUW
- De database is geconverteerd naar UTF-8.
- Timeline overzicht (door Yossi Beck).
- Muteerscherm: upload mogelijkheid gemaakt voor foto's, er wordt ook een thumbnail gemaakt.
- Bij uitgebreid zoeken kan nu ook gezocht worden op "Eigen code".
- Spaanse taal toegevoegd (door Andres Maurer).
- HuMo-gen kan nu ook UTF-8 gedcom bestanden verwerken.
- Gedcom export kan in ASCII of UTF-8 formaat.

* VERBETERD
- De versie nummering van HuMo-gen is aangepast. I.p.v. 4.5a, wordt nu 4.5.1 (en eventueel 4.5.1.1) gebruikt.
- De statistieken voor de bezoekers zijn verbeterd. Er wordt nu gecontroleerd op dag, maand en jaar (bij jongste en oudste geboorte datum en jongste en oudste overlijdensdatum).
- De menu kop is niet meer fixed. Door een verbeterd drop-down en pop-up menu is dit niet meer nodig.
  Vooral bij kleinere computerschermen ontbrak een deel van het scherm. Er is nu weer een duidelijke standaard scrollbalk.
- Sorteren van namen met accent tekens erin is verbeterd (door omzetten naar UTF-8).
- De tabellen "persoon" en "gezin" (met de veld namen erin) zijn vertaald naar engels.
- Uitgebreid zoeken maakt nu deel uit van het zoekscherm voor personen (het bestand advsearch.php is niet meer nodig)!
- In het fotoboek wordt het zoekveld nu gebruikt om te zoeken naar namen van personen i.p.v. namen van foto's.
- In het fotoboek werkt het zoekveld nu ook met meerdere bladzijden.
- Index "Plaatsen": het zoek gedeelte staat nu op dezelfde regel als de selectie knoppen "Doop of geboorteplaatsen", "Woonplaatsen" etc.
- Bij het "Clear White" thema was de koptekst bij een gezin niet leesbaar.
- Bij volledig filteren van een persoon wordt de naam ook gefilterd in de index lijst.
- De inhoud van het quicksearch vak blijft nu altijd staan (handig, om opnieuw te zoeken).
- Ook bij gebruik van quicksearch wordt nu een zoek formulier getoond.
- Diverse HTML en CSS validatie fouten opgelost.
- Muteerscherm: bij koppelen van een kind kan nu ook meteen een nieuw kind toegevoegd worden.
- Muteerscherm: afbeelding koppelen aan een persoon is verbeterd.
- Muteerscherm: als een nieuw huwelijk wordt toegevoegd, dan wordt de laatst geselecteerde persoon alvast weergegeven.
- Muteerscherm: bij de iconen persoon en huwelijk toevoegen wordt een mouseover tekstje getoond.
- Muteerscherm: diverse items zijn vertaald.
- Muteerscherm: bij personen wordt het voorzetsel bij een achternaam beter weergegeven.
- Muteerscherm: selecteren van een stamboom is aangepast (pull-down menu van gemaakt).
- Inlezen van ANSI gedcom bestanden is aangepast (teksten met accenten erin).
- RSS uitvoer: er wordt een melding gegeven als er geen resultaten zijn.
- verjaardagen.php hernoemd naar: birthday_list.php
- verjaardag_rss.php hernoemd naar: birthday_rss.php
- De verjaardagen RSS lijst is vertaald. Vanuit een andere website kan met "?lang=nl" een taalkeuze gemaakt worden.
- De tekst "Oeps, dat gaat niet goed..." vervangen door: "U bent niet geautoriseerd voor deze bladzijde." en toegevoegd aan de taalbestanden.
- Bij een aantal thema's ontbrak (bij veel tekst in het hoofdmenu) de tekst "Dit overzicht is gemaakt met HuMo-gen, een freeware genealogisch programma".

* BUGS
- Bij het inlezen van een HuMo-gen gedcom bestand werd de status levend/ overleden niet goed verwerkt.
- Bij verwantschap berekenen werd bij bepaalde voorzetsels (d'Mons) een spatie teveel weergegeven.
- Het php commando set_time_limit geeft geen fout melding meer als safe_mode aan staat.
- Muteerscherm: weergave van de lijst bijzondere namen werkte niet goed (roepnaam, boerderijnaam etc).
- Muteren: verwijderen van een huwelijk werkte niet goed.
- De grafische kwartierstaat werkte niet goed in IE8.
- Bij scrollen in de grafische kwartierstaat en het kwartierblad werkten de pop-up's bij personen niet goed.
- In het muteerscherm (stamboom teksten) zijn de voorbeeld linken verbeterd.
- PDF uitvoer: de tekst bij foto's stond niet meer goed.
- Er wordt nu automatisch gecontroleerd of fotonamen geconverteerd moeten worden naar kleine karakters.
- Gendex uitvoer: de link naar personen zonder eigen gezin ontbrak.
- Gendex uitvoer: de link naar losse personen (zonder eigen gezin of ouders) ontbrak.

- Versie 4.5.1 was versie: 4.5a (28-09-2010)
* NIEUW:
- Een snelzoek vakje in de bovenste balk.

* BUGS:
- Error: "Duplicate column name 'stat_user_agent'" bij eerste installatie is opgelost.
- Error: "Fatal error: Call to undefined function: date_default_timezone_set()" bij oudere PHP versies opgelost.

## Version 4.5 (17-09-2010)

* NIEUW:
- Gekoppelde AVI, WMV, MPG en MOV video bestanden worden getoond als download link (door Yossi Beck).
- Omdat HuMo-gen (HTML) niet langer beschikbaar is, is HuMo-gen (PHP) nu hernoemd naar HuMo-gen.
- Nieuwe thema's: Elegant Corsiva (door Huych Constant), Antique (door Yossi Beck) en Clear White.
- Een aantal bots en crawlers worden niet meer meegeteld in de HuMo-gen statistieken.
- Een aantal bots en crawlers hebben niet meer toegang tot alle rapportages (dat is overbodige indexering).
- De statistieken tabel is uitgebreid met een veld: stat_user_agent. Daarin wordt de "HTTP_USER_AGENT" opgeslagen. Hiermee kan worden gekeken of o.a. bots en crawlers worden meegeteld in de statistieken (dit kan dan weer worden aangepast als in de toekomst meerdere bots problemen geven).
- Administratie scherm -> Bezoekers statistieken: onderaan staan de 50 meest gebruikte user agents (o.a. ter controle van bot bezoekers).
- Er is een zoekveld toegevoegd in het fotoboek. Daarmee kunnen afbeeldingsnamen gezocht worden.

* VERBETERD:
- Het maken van thumbnails is gewijzigd! Er is nu een vaste hoogte (dit was een vaste breedte) bij de thumbnails (door Yossi Beck).
Daarom is ook het fotoboek aangepast, de vakken zijn minder hoog.
- Alle menu zijn gewijzigd naar "fixed". Ze blijven nu bovenaan staan, waardoor ook het pop-up menu goed blijft (na scrollen).
- De thema's "Elegant fixed menu" en "Elegant left menu" zijn verwijderd.
- In de verwantschapsberekening kan nu ook gezocht worden naar achternamen met voorzetsel (door Yossi Beck).
- verwantschapsberekening: als er geen personen waren geselecteerd dan kwam er een verkeerde melding (door Yossi Beck).
- In het muteerscherm kan worden gezocht naar achternamen met voorzetsel.
- Duitse taal nagezien (door Henner Freitag).
- Enkele foutjes in engelse taal bestand opgelost (door Yossi Beck).
- De Help bestanden zijn nagezien (door Yossi, Henner en Huub).
- De vlaggetjes van de talen keuzes zijn naar rechts verplaatst.
- In sommige gevallen ontbrak een "onbekende sexe" icoon (vraagteken) bij een persoon.
- Het grijze onbekende icoon vervangen door een vraagteken.
- In het fotoboek staat nu ook een bladzijden nummering onderaan.

* BUGS:
- Het wijzigen van algemene teksten bij meerdere stambomen en meerdere talen werkte niet meer.
- Als er een andere default taal is gekozen dan nederlands, dan werd het help scherm toch nog in nederlands weergegeven.
- Bij het inlezen van foto's (beginnend met een \ teken, o.a. in Aldfaer gedcom bestanden) werd de foto niet altijd getoond.
- Weergave van tekst bij meerdere afbeeldingen niet altijd goed.
- Foutmelding bij wijzigen in groep "beheer" opgelost.
- Uitgebreid zoeken met "onbekende sexe" is verbeterd (door Yossi Beck).

## Version 4.4 (19-08-2010)

* NIEUW:
- Verwantschapsberekening (door Yossi Beck).
- Nieuw thema: "Mauve left menu". Een thema met het menu aan de linker kant.
- In het mailformulier (mailform.php) is een extra optie: $newsletter_question=false;
	Bij true wordt een extra vraag gesteld om een nieuwsbrief te ontvangen.
- In de gebruikersgroepen is een nieuwe optie "Editor". Deze groep mag muteren.
- In het hoofdmenu is een nieuw item toegevoegd: "Extra". Hieronder staan de linken naar bronnen, adressen, verjaardagenlijst, verwantschap en het contact formulier. Daardoor wordt de hoofdindex van HuMo-gen weer wat rustiger.
- Fotoboek: het aantal weer te geven foto's wordt opgeslagen in een cookie. Dan hoeft dat niet steeds opnieuw gedaan te worden (door Yossi Beck).

* VERBETERD:
- Bij de eerste installatie kan meteen een taal gekozen worden in het administratie menu.
- Bij kwartierherhaling worden personen niet meer weergegeven (door Yossi Beck).
- Diverse linken in HuMo-gen herzien (o.a. om Google beter te laten indexeren bij meerdere stambomen).
- Url_rewrite linken bij vrouwen verbeterd (worden nu weer als hoofdpersoon weergegeven in een gezin).
- Diverse verbeteringen aan het fanchart overzicht, o.a. vertalingen (door Yossi Beck).
- Het Silverline thema gaf RTL talen niet goed weer (verbeterd door Yossi Beck).
- Muteer vak voor "pad naar afbeeldingen" groter gemaakt.
- Standaard lettertype van administratie schermen gewijzigd.
- De opmaak van de landen vlaggen staan nu apart in het CSS bestand, eventuele speciale opmaak per thema is nu mogelijk.
- LTR en RTL taal variabelen worden nu centraal verwerkt.
- In het muteerscherm kunnen personen makkelijker worden gezocht.
- Het e-mail formulier opent niet meer in een volledig scherm, dit werkt beter bij stamboom websites met (i)frames.
- Bij opnieuw inlezen van een gedcom bestand is het veld "eigen code" nu 100 karakters (i.p.v. 50 karakters).
- Muteren: als de sexe van een persoon niet wordt ingevuld, dan komt er een rode balk.
- Veiligheid (van zoekschermen) verbeterd.
- Bij uitgebreid zoeken kan nu ook op onbekende sexe worden gezocht (o.a. om invoerfouten te kunnen vinden).
- Weergave van samenwonen, bijvoorbeeld: "Samenwonend ‎01 jan 2010 ( - ‎2 mrt 2010) met:" gewijzigd in:
"Samenwonend ‎01 jan 2010
Einde samenwonen ‎02 mrt 2010 met:"
- Bij het maken van thumbnails moet nu eerst een map (stamboom) worden gekozen. Er worden niet meer van alle stambomen tegelijk thumbnails gemaakt.
- De talen keuze in het administratie menu gaat nu ook met vlaggetjes.
- Een paar vertaal foutjes opgelost.
- Bij verwijderen van een stamboom wordt duidelijker weergegeven welke stamboom wordt verwijderd.

* BUGS:
- Bij zoeken in meerdere stambomen en weergave met echtgenote werden soms verkeerde namen weergegeven!
- Bij gedcom export werden enkele accent tekens niet goed omgezet.
- Bij PDF uitvoer werden ' tekens niet goed weergegeven.
- Bij PDF uitvoer werd niet altijd de juiste man/ vrouw of onbekend figuur weergegeven.
- Voor IE7 de help pop-up verbeterd bij de grafische parenteel.
- Als url_rewrite aan staat, werkte klikken op het pop-up icoon niet goed.
- Bij het maken van thumbs kwam een foutmelding bij een onbekende map.
- In het fotoboek werkten sommige persoons linken niet goed.
- Het statistieken overzicht gaf foutmeldingen als er geen overlijdens data waren in de stamboom.

## Version 4.3 (10-06-2010)

* NIEUW:
- Nieuwe standaard lay-out, met mogelijkheid om een andere lay-out standaard in te stellen!
- In de grafische kwartierstaat worden nu ook pop-ups getoond bij personen. De kleine afbeeldingen staan nu in de pop-up.
- Nieuwe link op de homepage: "Alle statistieken". Geeft meerdere statistiek gegevens weer (met dank aan: René Janssen).
- Het basis lettertype van HuMo-gen is gewijzigd van Trebuchet naar Verdana.
- Na zoeken op voor- en/of achternaam, worden de zoekvelden ook getoond in de personen index.
- Bij de namen index is nu een alfabet regel toegevoegd.
- Fotoboek heeft nu bladzijden.
- Bij gezinsoverzicht de tekst "Kind" of "Kinderen" toegevoegd.
- O.a. voor BK: bronnen bij (persoons en gezins)teksten worden weergegeven.
- Als er maar één thema is EN dat thema is het standaard thema, dan wordt het thema selectie vak niet meer weergegeven.
- In het administratie menu kunnen oude statistiek gegevens gewist worden.

* VERBETERD:
- Tekst "Hoofdindex A-Z" gewijzigd in: "Hoofdindex".
- Roepnaam in muteerscherm is nu ook roepnaam bij gezinsweergave (was alias).
- Een Ancestry gedcom bestand kan nu ook ingelezen worden.
- Bij diverse overzichten: bij een onbekende sexe wordt een grijs poppetje weergegeven.
- De taalbestanden zijn volledig herzien! Alle variabelen zijn nu vertaald, een aantal items zijn verwijderd.
- Pop-up vakjes in grafische parenteel waren soms te klein (aangepast door Yossi Beck).
- Bij muteren wordt de geb. en ovl. index nu goed bijgewerkt.
- Bij zoeken in meerdere stamboom de tekst: [database: Stamboom1] vervangen door [stamboom: Stamboom1]
- Weergave van de teksten "Geen kinderen" en "Aantal kinderen" bij personen en huwelijken verbeterd.
- Mailformulier wordt nu verwerkt met UTF-8 character set.

* BUGS:
- Weergave van gedcomnummer bij een persoon was niet helemaal goed.
- Bij 1e keer inloggen ontbraken vaak de stamboom namen in het admin menu.
- In IE (in het admin menu) gaf de stambomen lijst een groter lettertype
- In bepaalde gevallen werden gebeurtenissen bij een persoon (in IE8) niet goed weergegeven.
- Bij de grafische kwartierstaat werden alleen thumb afbeeldingen weergegeven.
- Foto's waarbij het pad begint met een \ werden niet goed verwerkt.

- versie 4.2 (15-04-2010)
WAARSCHUWING: Ga NA de installatie METEEN naar het admin menu!!!
Er wordt dan een update gedaan van de talen in de database!!!
Selecteer eventueel opnieuw de default talen.
LET OP 1: Deze versie heeft een nieuwe internationale karakter set (UTF-8).
Als je ANSI gedcom bestanden gebruikt, dan moet je die opnieuw inlezen!
Het grote voordeel: als je in de zoekvelden een karakter met een accent gebruikt,
dan zal die nu goed werken!
LET OP 2: Als je rechtstreekse linken gebruikt met taalkeuze erin dan moeten die gewijzigd worden.
http://link_naar_website/humo-gen/index.php?language=nl
LET OP 3: Een groot aantal bestanden, variabelen etc. is vertaald van nederlands naar engels!
* NIEUW:
- LET OP: deze versie werkt nu met de (internationale) UTF-8 karakter set!
Als letters met accenten niet goed worden weergegeven, lees dan de stamboom opnieuw in!
- LET OP: alle talen staan nu in een nieuwe map languages, waarbij elke taal een eigen map heeft.
- In de nieuwe talen map staat nu ook het algemene help bestand.
- Rechts naar links talen (Hebreeuws en Persisch) worden beter weergegeven (door Yossi Beck).
- Twee nieuwe talen toegevoegd: Hebreeuws en Persisch.
- Grafische uitvoer van een parenteel door Yossi Beck!
- Met de volgende link kun je rechtstreeks van taal wisselen: link http://WEBSITE/humo-gen/index.php?language=nl
- Het laatst bezochte gezin wordt meegestuurd in het mail formulier!
- Bron bij afbeelding wordt weergegeven.
- Gebruikersgroepen: er zijn nu aparte opties voor afbeeldingen weergeven en fotoboek weergeven.
- Gebruikersgroepen: nieuwe optie "Stambomen weergeven/ verbergen per gebruikersgroep".
- Met bovenstaande optie is het ook mogelijk dat gasten geen stambomen meer zien (er moet dan eerst ingelogd worden)!
- Gebruikersgroepen: er kan een nieuwe gebruikersgroep worden toegevoegd.
- PDF bestanden worden nu als link weergegeven (met een PDF icoon).
* VERBETERD:
- Een aantal bestanden hebben nu een engelse naam.
- De lay-out van de grafische parenteel is aangepast (dunnere lijnen).
- Menu in sky thema hersteld.
- Uitprinten van Fanchart verbeterd voor IE (door Yossi Beck).
- Kwartierstaat nummers in PDF uitvoer (hoger dan 10.000) verbeterd (door Yossi Beck).
- Muteren: karakters met accenten worden nu beter opgeslagen (htmlentities).
- Bij inlezen van een ASCII of ANSEL bestand wordt het ' karakter omgezet in een htmlentitie.
- Zoeken op letters met accenten erin is verbeterd (werkt nu ook met ASCII en ANSEL stambomen!).
- In het admin gedeelte is nu ook een character set gedefineerd.
- Afbeeldingen worden nu ook via het privacy filter getoond.
- Bij een persoon, foto pop-up: ook tekst bij foto wordt weergeven.
- Gedcom export:
* Export van gezinnummering was niet goed.
* Export van woonplaatsen verbeterd.
* Datum, bron en tekst bij afbeeldingen wordt uitgevoerd.
* Privacy filter (optie: levend) wordt geëxporteerd als:
	1 EVEN
	2 TYPE living
* Datum en dag nieuw/ veranderd in database (bij persoon en gezins tabel)
	1 _NEW
	2 DATE 04 AUG 2004
	3 TIME 13:39:58
	1 CHAN
	2 DATE 04 AUG 2004
	3 TIME 13:39:58
- Gedcom import:
Datum en bron bij afbeeldingen wordt ingelezen.
Inlezen HuMo-gen gedcom file verbeterd ;-)
Inlezen van een ANSI bestand verbeterd: karakters met accenten worden omgezet naar htmlentities.
- De tijdlimiet bij statistieken weergave is aangepast.
- Weergeven van personen indexen bij grote stambomen wat versneld (index bij tabel gezin gemaakt).
- Er komt geen foutmelding meer als een afbeelding ontbreekt.
- De maandnaam bij "laatste update" wordt nu vertaald.
- Weergave van een 2e, 3e etc. huwelijk aangepast.
* BUGS:
- Het pop-up menu gaf soms een foutmelding bij zoeken in meerdere stambomen.
- Muteren: een woonplaats met een accent teken erin gaf een foutmelding.
- Statistiek foutmelding in gezinsscherm is opgelost.
- Bij uitgebreid zoeken werden geen personen gevonden in een 2e, 3e, etc. huwelijk.
- Na uitgebreid zoeken, werkten de indexen niet goed meer op vervolgbladzijden.
- Klikken op [bronnen] werkte niet goed meer (gaf t.o.r. een parenteel).

- versie 4.1a (09-02-2010)
* NIEUW:
- Bij klikken op een foto wordt de foto getoond met een Lightbox effect.
* VERBETERD:
- In het administratie menu krijgt de geselecteerde stamboom een andere kleur.
- Bij een provider die "magic_quotes_gpc" UIT heeft staan kunnen nu stamboom namen en teksten met een accent erin worden gezet.
- Administratie menu: Stamboom controle verbeterd en uitgebreid.
- Gedcom export: knop toegevoegd om gegenereerd gedcom bestand weer te verwijderen.
- Pop-up menu is verbeterd door Yossi Beck.
- Afbeeldingen in HuMo-gen worden niet meer omgezet naar kleine letters.
- Te grote afbeeldingen (in een gezinsscherm) bij een persoon worden nu automatisch verkleind weergegeven.
- Gedcom uitvoer verbeterd.
* BUGS:
- Het pop-up menu in het outline report werd niet helemaal goed weergegeven (opgelost door Yossi Beck).
- Bij sommige providers werden de voorzetsels (bij een achternaam) niet meer goed opgeslagen.
- De verjaardagen knop werd meestal niet weergegeven.

- versie 4.1 (15-01-2010)
* NIEUW:
- Bij muteren van een persoon, bron of adres staat nu een voorbeeld van de uitvoer.
- In het administratie menu is een "Stamboom controle" toegevoegd.
- Diverse iconen bij een persoon (o.a. kwartierstaat, parenteel) zijn vervangen door een pop-up menu.
* VERBETERD:
- Een voorzetsel met een hoofdletter (bij een naam) wordt nu goed verwerkt.
- In IE werd bij de moeder in een gezin t.o.r. een extra lege regel weergegeven.
- Geen foutmelding meer bij verkeerd inloggen.
- Bij de PDF uitvoer worden nu ook uitgebreide bronnen getoond (door Yossi Beck).
- Het indexen bestand is volledig herzien.
- Voettekst wordt nu ook getoond bij losse personen.
- Oude ereg_replace code vervangen door str_replace.
- Muteren: Een uitgebreid adres en een uitgebreide bron kunnen verwijderd worden.
- Muteren: Er kunnen nu ouders gekoppeld worden aan een persoon.
- Gedcom export: scheidingsgegevens worden ge-exporteerd.
- Filteren van een naam verbeterd.
* BUGS:
- Bij klikken op [Bronnen] in een parenteel, werd de parenteel niet meer weergegeven.
- "Volgt" link in parenteel weer hersteld (fout sinds 4.0a).
- Foutje in PDF uitvoer als kind geen "volgt" link heeft.
- INDEX: Na het selecteren van een achternaam met voorzetsel, werkte de index niet goed meer (bij de vervolgbladzijden).
- INDEX: Na zoeken op woonplaats bij plaatsen index, werd t.o.r. altijd op deze woonplaats gezocht (zonder ingevuld zoekveld).
- INDEX: De sortering in de plaatsen indexen was niet goed bij namen met deze (internationale)weergave "Van Mons".
- INDEX: Een achternaam met voorzetsel in de lijst "meest voorkomende namen" wordt beter verwerkt.

versie 4.0b (24-12-2009)

### BUGS

* Klein foutje in stylesheet keuze opgelost.
* Foutje in paarse style sheet opgelost.
* Foutje opgelost bij weergave van bron bij adres/ woonplaats.
* Fout opgelost in weergeven van gezin (ook met PDF uitvoer).
* Tekst bij een beroep gaf een foutmelding.

versie 4.0a (23-12-2009)
NIEUW:
* PDF uitvoer bij gezinnen en kwartierstaat door Yossi Beck.
* Kwartierblad uitvoer door Yossi Beck.
VERBETERD:
* In ALLE php scripts tab inspringen gebruikt i.p.v. spaties.
* Verwerken van url_rewrite is herzien.
* Bij diverse linken de stamboom tabel toegevoegd. Zodat linken naar een gezin beter werkt (bijvoorbeeld een link opgestuurd per e-mail).
* Muteerscherm:
- Bronnen worden nu weergegeven op volgorde van bron naam.
- Adressen worden weergegeven op volgorde van woonplaats en straat.
- Berekenen van aantal personen en gezinnen verbeterd.
- Tekst "experimenteel" bij muteerscherm is verwijderd.
* Gedcom export:
- Voorzetsel bij naam wordt nu ook ge-exporteerd.
- Adressen, bronnen en foto's worden ge-exporteerd.
* Een bron met veel vermeldingen wordt ongeveer 6x sneller weergegeven.
* De opmaak (kleuren) van de grafische kwartierstaat staat in het CSS bestand.
* Bij inlezen van Haza-Data afbeeldingen bleef t.o.r. een extra spatie staan.
* De stamboom zoekvelden worden nu ook met "url_rewrite aan" gereset.
* Het veld publicatie van een bron is vergroot van 50 naar 150 karakters.
* Als de map "fanchart" wordt verwijderd of hernoemd, dan worden de fanchart icoontjes uitgeschakeld.
* Bij een bron (veld publicatie) wordt nu ook een https:// link weergegeven.

### BUGS

* Het php.ini bestand in de root map van HuMo-gen gaf soms problemen (bij fanchart), en is verwijderd.
* Bij samenwonen en meerdere relaties werd t.o.r. "1e huwelijk relatie" weergegeven.
* Bron bij een scheiding werd op een verkeerde plaats weergegeven.
* Pro-gen: bij inlezen nickname werd t.o.r. aangegeven dat het niet werd verwerkt.
* Muteerscherm: bij uitgebreide bronnen en uitgebreide adressen werd een verkeerd gedcomnummer gegenereerd.
* Bij url_rewrite ontbrak soms het favicon icon.
* Bij personen die meerdere keren gehuwd zijn, ontbrak het parenteel icoon als er bij het 1e huwelijk
geen kinderen zijn.

versie 4.0 (05-12-2009)
************************************************************
* LET OP: DE DATABASE IS DRASTISCH GEWIJZIGD!
* UPDATE PROCEDURE:
* 1) Installeer de nieuwe HuMo-gen bestanden
* 2) Lees alle stambomen opnieuw in (met gedcom bestanden).
************************************************************
NIEUW:
* NIEUW: Muteer mogelijkheden van genealogische gegevens.
* NIEUW: Fanchart uitvoer door Yossi Beck.
* NIEUW: Helpscherm voor bezoekers door Erwin Maas.
* NIEUW: Thema keuze (met meerdere thema's!) door Erwin Maas.
* Gedcom 5.5 UITVOER! Dit is nog in ontwikkeling!
* NEW en CHANGED datum en tijd wordt opgeslagen in database.
* Religie bij huwelijk wordt weergegeven.
* Nieuwe optie bij gebruikersgroepen: "Statistiek gegevens opslaan". Opslaan van statistiek gegevens kan per groep aan- en uitgezet worden.
* Bronnen: bewaarplaats, archief en bladzijde worden weergegeven.
* Haza-data:
- Datum bij afbeelding wordt weergegeven.
- Trouw- en scheidingsinstantie wordt weergegeven.
- Overlijdensoorzaak wordt weergegeven.
VERBETERD:
* Weergave van foto's in het fotoboek verbeterd.
* Foto's bij een persoon worden nu naast elkaar weergegeven met de tekst eronder.
* Inloggen in administratie menu is aangepast, teksten zijn vertaald.
* Weergeven van huwelijkgegevens (en scheiding) verbeterd.
* Verwerken en weergeven van: geboorte- en overlijdensaangifte, doop- en begrafenisgetuige, (kerkelijk) huwelijksgetuigen herzien.
* Weergave van gebeurtenissen aangepast (soort gebeurtenis werd vaak 2x weergegeven).
* Weergave van woonplaatsen aangepast (bij een persoon zonder verdere gegevens).
* De administratie PHP bestanden zijn volledig herzien.
* De installatie procedure is aangepast.
* Er staan nu php.ini bestanden in de root map en admin map van HuMo-gen.
Deze worden gebruikt om eventuele foutmeldingen te onderdrukken.
* Administratie hoofdmenu: stambomen lijstje wordt netter weergegeven.
* Administratie menu: lay-out verder aangepast.
* Gezinnen in een opgevraagde genealogie worden niet meer in de statistieken gezet.
Om te voorkomen dat de statistieken tabellen heel snel erg groot worden.
* favicon.ico wordt weergegeven.
* Bij doodsoorzaak de tekst "doodsoorzaak" toegevoegd.
* Maken van thumbnails verbeterd.
* De duitse taal is verwijderd bij de administratie schermen. Kan later eventueel weer toegevoegd worden.
* Leeftijdsberekening verbeterd bij datums die beginnen met een 0, zoals "08 AUG 1999"
* Indexlijst van personen verbeterd (bij vervolgschermen ontbrak het item "Bevat/ Gelijk aan")
* Verkeerde tekst aangepast bij bezoekers statistieken: "Aantal bezochte gezinnen in de vorige 12 maanden"
* Bron: als bij publicatie een link wordt ingevuld, dan wordt die aanklikbaar.
* Aldfaer:
- Heerlijkheid bij een naam wordt nu op de juiste plaats weergegeven.
- Titels worden nu op de juiste plaats weergegeven (in de handleiding staan alle titels vermeld!).
Bijvoorbeeld: Prof., Dr., Ir., Mr. en Drs. worden VOOR de voornaam geplaats.
Adellijke titels worden TUSSEN voornaam en achternaam geplaatst: prins, prinses, hertog, hertogin, graaf, gravin, baron, barones, ridder
Overige titels worden NA de naam geplaatst.
DATABASE AANPASSINGEN:
* Losse personen worden beter opgeslagen in de database.
* Afbeeldingen en bijbehorende teksten, bronnen en adressen worden beter opgeslagen in de database.

### BUGS

* Pro-gen bestanden die inspringen worden nu goed ingelezen.
* De afbeeldingen op de parenteel en kwartierstaatknoppen in IE8, Safari, Opera, Chrome werden niet goed weergegeven.
* De nieuwe statistieken tabel werd t.o.r. gewist bij een update in het installatie menu.
* De default keuze van een taal werkt nu in alle administratie bladzijden.
* Het gezinsoverzicht gaf bij sommige providers een set_time_limit alarm.

versie 3.2a (26-09-2009)
NIEUW:
* HuMo-gen is nu voorzien van de GNU-GPL licentie. Het is toegestaan HuMo-gen bestanden te wijzigen, mits de bron altijd wordt toegevoegd.
* Er is nu ook een statistieken overzicht van het aantal bezoekers per land (door Yossi Beck).
* Bij statistieken worden nu ook de bezoekers aantallen weergegeven.
* Opmerkingen, variabelen etc. IN de PHP bestanden van HuMo-gen worden voortaan in het engels gedaan.
Dit heeft verder geen gevolgen voor de werking van het programma.
VERBETERD:
* Gezinsscherm: bij een persoon is de lange zin in meerdere stukken verdeeld. "Beroep" en "Zoon/ dochter van" begint nu meteen hoofdletter.
* Als er in het hoofdmenu een andere stamboom wordt geselecteerd, dan worden de zoekschermen gewist.
* Lay-out van administratie menu wat gewijzigd.
* Inlezen gedcom: meerdere gedcom bestanden worden nu op alfabetische volgorde getoond.
* De maximale leeftijd in de leeftijdsberekening is terug gebracht van 110 naar 100 jaar.

### BUGS

* Grafische statistieken weergave (op datum) verbeterd voor Internet Explorer (door Yossi Beck).
* Persoonsfilter werkt nu ook als er maar 1 karakter in de eigen code staat.
* Haza-21: De tekst bij een afbeelding werd niet volledig ingelezen.

versie 3.2 (07-08-2009)
================================================================
LET OP om de nieuwe statistieken te laten werken:
* Ga NA de update naar het administratie menu, er wordt dan een automatische update gedaan van de database!
================================================================
NIEUW:
* Administratie: Stambomen overzicht veranderd. Diverse items staan nu op aparte bladzijden, hopelijk is dit overzichtelijker...
* Statistieken weergave in administratie menu volledig vernieuwd (weergave van laatst bezochte gezinnen, meest bezochte gezinnen, kalender, enz.)
* Statistieken: laatste update datum bij de stambomen gezet.
* Een persoon kan nu volledig gefilterd worden (dus ook de naam) met een bepaald karakter in de eigen code.
* Mogelijkheid om een lege regel in de stambomenlijst te zetten (via het administratie menu).
* Naam van backup bestand kan gewijzigd worden.
* Administratie bladzijden: er zijn meer items vertaald naar engels.
* Tekst "doodgeboren" gewijzigd in "levenloos geboren"
* Extra teksten toegevoegd bij geboortetijd: "10:00" is nu: "om 10:00 uur".
BUGS en VERBETERINGEN:
* Bij de kwartierstaat (tekst versie) worden nu ook N.N. personen weergegeven.
* URL rewrite gaf problemen als HuMo-gen in de root van een website was geinstalleerd.
* Bij wisselen van taal en stamboom kon er een foutmelding komen bij sommige providers.
* Alle relatietekens in de index worden nu uit het taalbestand gehaald.
* Losse personen werden meegeteld als een gezin. Dit is aangepast, maar werkt pas NA het opnieuw inlezen van de gedcom bestanden!
* Verwerken van namenlijst verbeterd. Bij klikken op Mons wordt o.a. Monsma niet meer getoond. En voorzetsels met een ' teken worden beter verwerkt.
* In gezinsscherm de tekst "Bron:" gewijzigd in "bron:"
* Het muteer vak (administratie menu) "Extra bron in hoofdmenu" iets groter gemaakt.
* In de BETA versie zat een foutje: de huidige dag bij de statistieken kreeg niet altijd een andere kleur.

## Version 3.1d (29-06-2009)

NIEUW:
* Bij de plaatsen index kan nu gezocht worden op een plaatsnaam.
* Bij de browsers Chrome en Safari wordt geen Reset knop meer weergegeven voor de lettergrootte.
* In de personenlijst wordt nu ook X weergegeven bij een kerkelijk huwelijk.
* Haza-21: tekst bij een afbeelding wordt nu verwerkt (gedcom moet opnieuw ingelezen worden!).
* Leeftijd wordt ook weergegeven als er alleen een doop en overlijdens datum bekend is.
* Leeftijd levende personen wordt weergegeven (< 110 jaar).
VERBETERD:
* Afbeeldingen in een gezin (zonder tekst) worden netter weergegeven
* De relatie tekens X, & en )( zijn in de taalbestanden te wijzigen.

### BUGS

* Bij zoeken in meerdere stambomen werd niet altijd de goede stamboom vermeld in de personenlijst.
* In de plaatsen index wordt een geselecteerde knop weer blauw na selectie.
* Bij weergeven van de leeftijd werd "or" niet vertaald.

versie 3.1c (17-06-2009)
NIEUW:
* Indien mogelijk wordt de leeftijd bij een persoon weergegeven. Script door Yossi Beck.
* In het administratie menu kan nu een backup van de database gemaakt worden.
* Met A+, A-, en Reset kan nu makkelijk de lettergrootte aangepast worden. Script door Yossi Beck.
* De kleur van de echtgeno(o)t(e) in de indexlijst is nu groen. Dit is te wijzigen in het CSS bestand.
* In de uitgebreide personenlijst wordt een & teken bij relaties, een X teken bij huwelijken en een )( bij een scheiding weergegeven.
VERBETERD:
* Administratie menu: extra waarschuwing gemaakt bij de bladzijde "Installeren".
* Na toevoegen van een nieuwe stamboom wordt deze meteen geselecteerd (om gegevens te kunnen wijzigen).

### BUGS

* Als er niet was ingelogd dan stond er "Gehuwd Relatie met" bij relaties.
* Installeren van HuMo-gen op een lokale pc verbeterd (database aanmaken lukte niet altijd).

versie 3.1b (03-06-2009)

### BUGS

* Het administratie menu van de stambomen werkte WEL in Mozilla Firefox, maar NIET in Internet Explorer.
* Weergave stambomen in administratie menu aangepast.

versie 3.1a (31-05-2009)
VERBETERD:
* Als er bij een gekozen taal geen stamboom naam bekend is, dan wordt een andere stamboom naam weergegeven.

### BUGS

* De knop "Uitgebreide weergave" in de personenlijst werkt nu beter.
* Statistieken bladzijde werkt weer (fout sinds 3.1).
* Bij zoeken in meerdere stambomen werd de naam van de database niet meer weergegeven.

versie 3.1 (28-05-2009)
================================================================
LET OP:
* Ga NA de update METEEN naar het administratie menu, er wordt dan een automatische update gedaan van de database!
* Voor Aldfaer gebeurtenissen moet het gedcom bestand opnieuw ingelezen worden!
================================================================
NIEUW:
* In de indexen is een knop Uitgebreide/ Verkorte weergave om ook de echtgeno(o)t(e) weer te kunnen geven.
* Bij ELKE stamboom zijn de volgende items PER TAAL in te stellen:
- Stamboom naam
- Tekst van stamboom in hoofdmenu
- Bron van stamboom in hoofdmenu
- Tekst aan bovenzijde van gezinsblad
- Tekst aan anderzijde van gezinsblad
* Aldfaer: predikaat en titel bij een persoon wordt weergegeven.
* Aldfaer: de gebeurtenissen functie en onderscheiding worden nu verwerkt.
WIJZIGINGEN:
* Bij e-mail adressen (Aldfaer) werd een dubbele @@ weergegeven.
* Weergave van een gedcomnummer bij een persoon gewijzigd van #I5 naar #5.
* Bronnenlijst wordt nu hetzelfde uitgelijnd als de personenlijst.
* Diverse wijzigingen in het administratie menu, o.a. namen taalbestanden gewijzigd.
* Stamboom beheer menu is gewijzigd i.v.m. wijzigen items bij elke taal.
* Database login bestand gewijzigd.
* Installatie procedure op een lokale pc verbeterd.

### BUGS

* Gebeurtenissen voor Aldfaer verbeterd. Soms werd de tekst bij geboorte- of overlijdens aangifte niet weergegeven.
* Uitleg administratie menu voor php.ini verbeterd. O.a. "display_errors off" moet zijn "display_errors = Off"
* Bij engelse weergave ontbrak een spatie na 2nd bij: "2ndmarriage"
* Weergave van een 2e huwelijk verbeterd, "2e huwelijk met: Voornaam Achternaam" gewijzigd in "2e huwelijk Voornaam Achternaam"
* Bij meerdere stambomen: de volgorde blijft nu goed werken als een stamboom (halverwege) verwijderd wordt.

versie 3.0d (12-05-2009)
* NIEUW: in het scherm "Uitgebreid zoeken" kan gezocht worden op de voor- en achternaam van de echtgeno(o)t/(e).
* Weergave van ongehuwde personen (BK) verbeterd.
* E-mail formulier: onderwerp toegevoegd en de mogelijkheid om de kleuren van de vakken te wijzigen (door Yossi Beck).
* In hoofdmenu de tekst "Laatste update" toegevoegd.
BUG:
* Statistieken weergave hersteld (fout sinds 3.0b)

versie 3.0c (25-03-2009)
NIEUW:
* Bij een lange lijst stambomen in het hoofdmenu wordt een scroll balk getoond.
* Administratie menu bij gebruikersgroepen: weergeven van bronnen beter in te stellen
Keuze uit: Geen bronnen weergeven/ alleen de titels van bronnen weergeven/ bronnen volledig weergeven
* De weergave van huwelijksgegevens wordt nu geregeld in 1 class (bestanden huwelijk.php en huwelijkstandaardtekst zijn vervallen).
* Bij het ontbreken van relatie gegevens wordt de tekst: "huwelijk/ relatie" weergegeven. Dit is zelf te wijzigen in de taalbestanden.
* Personenlijsten worden nu links uitgelijnd met een kantlijn (zelf in te stellen in het CSS opmaak bestand).

### BUGS

* sinds versie 3.0b: naam van persoon werd niet meer weergegeven bij aanklikken van een foto.
* sinds versie 3.0b: gekoppelde getuigen (Aldfaer) werden niet meer bij een huwelijk weergegeven.
* In een parenteel werkten de "volgt: I-a" linken niet goed bij klikken vanuit persoonslijst.

versie 3.0b (23-02-2009)
De methode om persoonsgegevens op het scherm te zetten is vrij drastisch gewijzigd. Ik heb zo uitgebreid mogelijk getest, maar er zou best nog een foutje in kunnen zitten...
- De weergave van persoonsgegevens wordt nu geregeld in 1 class (o.a. betere werking privacy filter).
- Het database login bestand is vereenvoudigd, het is nu makkelijker in te stellen!
- Naam privacy filter werkt nu ook bij weergeven getuigen en ouders.
- "Naam gefilterd" toegevoegd aan talen bestanden.
- De index lijst kan nu makkelijk uitgelijnd worden (links of gecentreerd) in het CSS bestand.
Zie de class: "index_personen".

### BUGS

- De optie "Namen filteren bij privacy" werkte niet in de indexen.
- Weergave van Haza-data+ adressen hersteld.

versie 3.0a (13-01-2009)
LET OP: om "Uitgebreid zoeken" te laten werken moet ALLE gedcom bestanden opnieuw worden ingelezen!
NIEUW:
- Inlogbestand aangepast, zodat HuMo-gen makkelijk is te installeren op een pc met USBWebserver.
- Nieuwe bladzijde: "Uitgebreid zoeken". Deze bladzijde is gemaakt door Yossi Beck.
- Roepnaam en alias van een Pro-gen gedcom bestand wordt beter verwerkt.
DIVERSEN:
- Outline Report is vertaald.
- Administratie menu: database en tabellen controle verbeterd.
- Class in hoofdindex iets aangepast.
- Als bij een een bron geen titel bekend is, dan wordt de auteur of het onderwerp getoond als titel.
- Uitleg in bestand db_login.php gewijzigd.
- Extra zoektabel is niet meer nodig. Inlezen gedcom bestanden gaat daarom wat sneller.
- Waarschuwingen in administratie menu aangepast en uitleg erbij gezet.

### BUGS

- Gendex uitvoer werkte niet meer!
- Bij zoeken in meerdere stambomen werkte het parenteel en outline icoon niet goed.
- Tekst bij de optie "Zoekmachines tegenhouden" kan weer gewijzigd worden.

versie 3.0 (08-11-2008)
NIEUW:
- Outline report door Yossi Beck.
VEILIGHEID:
- In het .htaccess bestand zijn de regels:
"display_errors off", "register_globals off", en "magic_quotes_gpc on" voorbereid.
Standaard staan deze regels uit, na installatie is het veiliger deze regels aan te zetten.
- Veiligheid van alle bladzijden verbeterd.
- In administratie menu: uitleg beveiligen met .htaccess verbeterd.
- In administratie menu: controle op waarde "register_globals" en "magic_quotes_gpc" (zal niet meer nodig zijn in PHP 6.0)
ALGEMEEN:
- I.s.m. Yossi Beck en Jef Paredaens het hoofdmenu volledig herzien:
* Het hoofdmenu wordt compacter weergeven.
* De geselecteerde stamboom wordt weergeven in een scrollvenster.
* Het mouseover effect (voor meerdere stambomen) weer weggehaald (bleek niet zo handig).
- Bij gezinsoverzicht: de tekst bij kinderen springt nu verder in.
- In de tekst kwartierstaat wordt bij elke generatie "ouders", "grootouders" etc. vermeld.
- Privacy filter van huwelijkgegevens eenvoudiger gemaakt (er wordt nu gecontroleerd op het filteren van de man of vrouw).

### BUGS

- Aanmaken van bronnen tabel verbeterd (PRIMARY KEY gewijzigd in KEY).
- Gebruikersnaam en wachtwoord langer dan 10 karakters werkte niet.

versie 2.9h (04-10-2008)
- gendex uitvoer:
- De gendex uitvoer wordt nu beter volgens de specificaties uitgevoerd
- Gendex uitvoer is nu in TXT uitvoer i.p.v. HTML
- Accenten worden niet meer als HTML entities uitgevoerd.
- Administratie menu zwaarder beveiligd.
- De duitse taalbestanden zijn door een vertaalster nagekeken.
- In hoofdmenu de tekst "Eigenaar Database:" gewijzigd in: "Eigenaar stamboom:"
- Alleen voor meerdere stambomen:
- Lay-out hoofdmenu aangepast: met een "mouseover" effect worden de stamboom gegevens getoond.
- De aparte bladzijde "Stambomen" is vervallen!
- Ook de optie om deze aparte bladzijde te tonen is vervallen!
- Bij inloggen met PHP-MySQL in het administratie menu wordt een oranje melding gegeven.
- BUG:
- Muteren van een website link "bron bij stamboom" werkte niet.

versie 2.9g (23-09-2008)
- Lay-out gezin aangepast:
- De gegevens van een persoon springen nu in (alinea).
- Achtergrond van "Gezinsblad" regel mooier gemaakt (door: YB)
- Alle afbeeldingen in een aparte map "images" gezet.
- Admin menu: extra uitleg om een website link te maken in hoofdmenu.
- BUGS:
- Foutmelding bij huwelijk (zonder verdere gegevens) in de kwartierstaat.
- Nummering en tabel voorvoegsel bij toevoegen van meerdere stambomen verbeterd.

versie 2.9f (19-09-2008)
====================================================================================
| Er was af en toe verwarring over de namen van HuMo-gen en HuMo-php programma's. |
| Het HuMo-gen programma is nu hernoemd naar: HuMo-gen (HTML) |
| Het HuMo-php programma is nu hernoemd naar: HuMo-gen (PHP) |
====================================================================================
- NIEUW:
- Nieuwe optie:
Voorkom rechtsteeks overnemen van je stamboom met de "Genealogische kopieer beveiliging".
Bladeren door gezinnen wordt uitgeschakeld, er wordt geen parenteel of kwartierstaat weergegeven.
- In het administratie menu wordt nu de status van diverse HuMo-gen onderdelen weergegeven!
- Installatie van HuMo-php is verbeterd (o.a. bestand "database.php" is vervallen).
- Administratie menu nu ook in engels en duits beschikbaar (vertaling door Yossi beck).
- E-mail formulier is vertaald (met dank aan Yossi beck).
- Er kan nu een standaard taal worden gekozen voor HuMo-gen en het administratie menu!
HuMo-gen zal dan steeds met die taal opstarten.
- Administratie menu: update bladzijde verwijderd (overbodig geworden).
- Enkele oude "automatische update procedures" verwijderd.
- Voor ANSI gedcom bestanden een META karakter set (ISO-8859-1) regel toegevoegd.
- Verbeterd:
- Huwelijksteksten verder verbeterd ("Gehuwd met:" "Relatie met:").
- Na verwijderen van alle stambomen kon geen stamboom meer worden toegevoegd.

versie 2.9e (08-09-2008)
LET OP: BIJ DEZE VERSIE IS HET NOODZAKELIJK DE GEDCOM BESTANDEN OPNIEUW IN TE LEZEN!
- NIEUW:
- BK bronnen: Auteur, uitgever/ jaar en afkorting worden verwerkt.
- De mogelijkheid om ALLE personen van een stamboom weer te geven of te filteren.
- De bladzijde met de gebruikersgroepen overzichtelijker gemaakt.
De gebruikersgroep "gast" is nu de standaard weergave.
- De tekst "Gezinsblad" staat nu in de taalbestanden!
- De huwelijkstekst "met:" gewijzigd in: "Gehuwd met:" of "Relatie met:" (hier is een nieuwe functie voor gemaakt).
- Nieuwe privacy filter optie: "Personen ZONDER datum gegevens weergeven".
HuMo-php kan bij personen zonder datum gegevens niet bepalen of deze gefilterd moeten worden.
Met deze optie kan er naar keuze bepaald worden of personen zonder datum gegevens wel/ niet gefilterd worden.
- Er kan apart worden ingelogd in HuMo-php en het administratie menu, dit is niet meer gekoppeld!
Daardoor kan er veel beter getest worden met meerdere gebruikersgroepen.
- Administratie menu: het is nu mogelijk om uit te loggen (na inloggen met PHP).
- Na de tekst "Bron" staat nu een ":", bijvoorbeeld: "Bron: Archief Amsterdam, Bron: Persoonskaarten"
- Weergave van Aldfaer relaties verder verbeterd.
- Deze regel:
1e huwelijk 2e huwelijk Voornaam Achternaam 3e huwelijk Voornaam Achternaam
gewijzigd in:
1e huwelijk met: Voornaam Achternaam, 2e huwelijk met: Voornaam Achternaam, 3e huwelijk met: Voornaam Achternaam
- PRIVACY FILTER:
- Variabelen van privacyfilter aangepast, verwerken Aldfaer en Haza-data privacy iets gewijzigd.
- Ovl. vinkje van Aldfaer wordt voortaan altijd meeberekend.
- BUGS:
- De knop "Uitgebreide weergave" werkte niet goed bij een gezin met de vrouw als hoofdpersoon.

versie 2.9d (29-08-2008)
- BUG: in versie 2.9c zat een foutje, daardoor stond er bij de huwelijken "Gehuwd Ondertrouwd".

versie 2.9c (28-08-2008)
- NIEUW:
- In de gezinnen en de personenlijst wordt bij elke persoon een man of vrouw figuurtje weergegeven (idee en ontwerp door Yossi Beck).
- Nieuwe standaard achtergrond afbeelding (met dank aan Yossi Beck).
- Deze Aldfaer relaties worden nu weergegeven: partner, registratie en onbekende relatie (het is noodzakelijk om het gedcom bestand opnieuw in te lezen.)
- VERBETERD:
- I.s.m. Jan Maat het privacy filter herzien.
* Het privacyfilter filtert nu meer als er op datum wordt gefilterd.
* Er wordt nu ook gecontroleerd op de doopdatum en begrafenis datum.
- Privacy filter van gezin en indexen samengevoegd in 1 functie.
- De tabs (knoppen) in de menu balk iets kleiner gemaakt.
- BUG:
- Bij een titel van een bron (Aldfaer gedcom) ontbrak het eerste woord.

versie 2.9b (24-08-2008)
- NIEUW i.s.m. Yossi Beck:
* Bij klikken op een vrouw wordt haar gezin weergegeven met zijzelf als hoofdpersoon.
* Ook de parenteel is nu verbeterd! Meerdere huwelijken van een vrouw worden nu beter verwerkt.
De gezinnen en parentelen uitvoer komen nu veel beter overeen met een standaard genealogische uitvoer!
- VERBETERD:
* Knop uitgebreide weergave veranderd nu van tekst i.p.v. kleur.
* 2e, 3e, etc huwelijk van een persoon wordt nu duidelijker weergegeven.
- Yossi Beck heeft de print versie van het gezinsoverzicht verder verbeterd.
- Administratie menu: privacy filter iets aangepast.
- BUG: In sommige gevallen kwam er een foutmelding in de groepen bladzijde van het adminstratie menu.

versie 2.9a (21-08-2008)
- NIEUW, gemaakt door Yossi Beck:
* Gezin bladzijde en indexen printer vriendelijk gemaakt (o.a. geen menu items bij printen.)!
* Bij een gezin overzicht en de indexen kan nu de "BACK/ TERUG" knop van de webbrowser gebruikt worden.
* De interne linken van een parenteel verbeterd (de link zit niet meer onder de menu balk).
- Instellen van privacy filter in administratie menu veranderd.
- Enkele teksten bij instellingen (administratie menu) aangepast.
- BUG: Na het klikken op het parenteel icoon in de personenlijst, werkte het doorklikken op de romeinse cijfers niet meer goed.

versie 2.9 (05-08-2008)
Google crawl statistieken van mijn stamboom met HuMo-php nadat de nieuwe url_rewrite optie gebruikt is:

Afbeelding

Google zoekresultaten van mijn genealogische site met HuMo-php (3 stambomen met ongeveer 1850 gezinnen):
begin juli: Aantal zoekresultaten: 18
31-07-2008: Aantal zoekresultaten: 172
01-08-2008: Aantal zoekresultaten: 347
05-08-2008: Aantal zoekresultaten: 444
13-08-2008: Aantal zoekresultaten: 670
19-08-2008: Enz., enz. de zoekresultaten stijgen nog steeds...

- Lay-out hoofdmenu gewijzigd.
- NIEUWE OPTIE: url_rewrite, om indexeren door Google te verbeteren:
LET OP: deze optie werkt ALLEEN als de Apache module "mod_rewrite" is geactiveerd door de provider!
De URL : http://127.0.0.1/humo-php/gezin.php?id=F12
Wordt dan: http://127.0.0.1/humo-php/gezin/F12/
- Rechtstreekse linken naar gezinnen verbeterd (vooral bij meerdere databases).
- Stambomen selecteren in bladzijde "Stambomen" met url_rewrite optie gemaakt.
- Linken naar ouders en kinderen met url_rewrite optie gemaakt.
- Tabbladen selecteren verbeterd (niet meer via $_GET variabele).
- Minder variabelen in linken bij indexen (bij meerdere bladzijden).
- A - Z linken in hoofdmenu verbeterd.
- NIEUW:
- E-mail adressen worden niet meer weergegeven (in het hoofdmenu), er staat nu een link naar een e-mail formulier. Dit om spam te voorkomen!
- Hoofdmenu gewijzigd, bij 1 of meerdere stabomen worden alle gegevens weergegeven in een tabel.
- *, † en X tekens in kwartierstaat zijn nu zelf te wijzigen in de taalbestanden.
- Aldfaer: tekst bij beroepen, adressen en gebeurtenissen wordt weergegeven.
- VERBETERD:
- Stambomen tabel wordt in 1x goed aangemaakt bij 1e installatie.
- De lijst met achternamen staan nu in een eigen php bestand.
- Het parenteel icoon (bij gezinnen en indexen) wordt alleen nog weergegeven als er daadwerkelijk nakomelingen zijn.
- Querie's van indexen herzien.
- Alle datum velden veranderd van 25 naar 35 karakters, zodat een periode goed wordt weergegeven.
- BUGS:
- Bij niet invullen van een e-mail adres werd de verkeerde (of geen) naam op het index scherm weergegeven.
- Afbeeldingen zonder pad in een gedcom bestand werden niet weergegeven.
- Afbeeldingen in kwartierstaat werden niet meer weergegeven.
- Bij de indexen van een achternaam met voorzetsel werd in de vervolgbladzijden niet meer gezocht op voorzetsel.
- De laatste tekst van Aldfaer werd niet verwerkt.
- Als er aan een persoon meerdere afbeeldingen waren gekoppeld dan ontbraken deze afbeeldingen in de kwartierstaat.

versie 2.8c (21-06-2008)
- BUG: Bij hele grote gezinnen (meer dan ongeveer 15 kinderen) ontbraken de laatste kinderen.
- Inlezen van afbeeldingen aangepast:
Het lijkt erop dat bij sommige providers het php commando "basename" niet goed werkt.
Dit is vervangen door een eigen functie.

versie 2.8b (01-06-2008)
- BUG: er werden t.o.r. wit regels weergegevens bij teksten bij een persoon.
- VERBETERD: niet alle teksten werden op dezelfde manier verwerkt, verwerken van meerdere regels ging wel eens fout.
Alle teksten worden nu op dezelfde manier verwerkt.
- VERBETERD: ANSEL gedcom bestand wordt nu beter verwerkt.

versie 2.8a (07-05-2008)
- NIEUW: bij inlezen wordt automatisch ASCII, ANSI of ANSEL geselecteerd.
- Doodgeboren kinderen komen niet meer in de lijst "Meest voorkomende namen".
- Thumbnails worden nu gemaakt van alle afbeeldingen van alle stambomen!
- Afbeeldingen van HZ-21 worden nu verwerkt.
- Bij sommige providers werden de afbeeldingen niet verwerkt.
- Een achternaam met een é erin werd niet goed verwerkt in de index.

versie 2.8 (26-04-2008)
***********************************************************************************************
LET OP: Het e-mail adres, de eigenaar en de afbeeldingen map worden nu PER STAMBOOM opgeslagen,
NA installatie deze instellingen nazien in het administratie menu!
***********************************************************************************************
- NIEUW: Nu ook zoeken op delen ("Bevat", "Gelijk aan" of "Begint met") van de voor en/ of achternaam.
- Kleur tabellen aangepast.
- BUG: Extra tekst bij een stamboom werd niet gecentreerd in het hoofdmenu.
- De extra tekst bij een stamboom kan nu weergegeven worden op meerdere regels.
- Administratie menu "Stambomen" gewijzigd.
- Inlezen gedcom bestand wordt nu gedaan in het "Stambomen" overzicht.
Voor meerdere stambomen:
- NIEUW: E-mail adres, eigenaar, afbeeldingen pad en een extra bronvermelding worden PER STAMBOOM opgeslagen!
- NIEUW: De bladzijde met meerdere stambomen is vanuit de menubalk aan te klikken.
- NIEUW: Per database is een eigen afbeeldingen map (pad) in te stellen!
- Het beheer van meerdere stambomen is aangepast.
- Bij het verwijderen van een stamboom worden nu ook de bijbehorende tabellen verwijderd.

versie 2.7a (17-04-2008)
- Nieuwe weergave van de tabbladen (m.b.v. afbeeldingen).
- Het tabbladen menu heeft een eigen CSS bestand.
- Sorteren van gezinnen en kinderen voor (nieuwe) Aldfaer gedcom is niet meer nodig, dus uitgeschakeld.

versie 2.7 (08-04-2008)
- NIEUW: De kwartierstaten (grafisch en tekst) zijn volledig aangepast:
* Lay-out aangepast.
* Er worden meer gegevens getoond (foto's en verdere gegevens).
* Privacy filter werkt nu (aanzienlijk) beter.
- NIEUW: HuMo-php is aangepast zodat tientallen stambomen met 1 HuMo-php installatie beter kunnen worden weergegeven.
- NIEUW: Weergave verjaardagen lijst & RSS is nu in te stellen per gebruiker (in de gebruikersgroepen).
- BUG: verwerken losse adressen ging fout (o.a. Haza-data, sinds 2.6e BETA).
- BUG: kwartierstaat en parenteel iconen ontbraken in personenlijst (sinds 2.6e BETA).
- De lay-out van administratie menu: gebruikersgroepen is aangepast.
- De speciale optie om Haza-21 bestanden in te lezen is niet meer nodig, en dus verwijderd.
- Beter beveiligd tegen ongeautoriseerd opvragen:
fotoboek, bronnenlijst, bron, adressenlijst, adres, verjaardagenlijst.

versie 2.6g (29-03-2008)
- BUG: In het administratie menu werkte de statistieken niet meer (sinds 2.6e BETA).

## Version 2.6f (20-03-2008)

- NIEUW: bladzijden gemaakt bij bronnen overzicht.
- Lay-out menu balk aangepast (lijkt iets meer op een tabblad).
- Admin menu "stambomen": lay-out aangepast.
- Admin menu "gebruikers": lege naam bij gebruiker niet meer toegestaan.
- Bij achternamen met een kleine letter werkte de alfabet index niet goed (sinds 2.6e BETA).
- Veld: indexnr in database is groter gemaakt (verbetering van 2.6e BETA versie).

Versie 2.6e BETA VERSIE (11-03-2008)
- LET OP: dit is een BETA versie i.v.m. diverse wijzigingen in de database!
- Weergeven van gezinnen is sneller geworden (vooral bij grote databases)!
- Weergeven van hoofdmenu is versneld (vooral bij grote databases)!
- Gedcom id's met een letter erin worden nu ook verwerkt (o.a. voor Family Tree Legend).
- Het vermelden van een gedcom id gewijzigd van "10" naar het volledige id: "I10".
- Verwijzing bij bron verbeterd.

versie 2.6d (07-03-2008)
- NIEUW: bij het inlezen is er een nieuwe optie om Haza-21 bestanden in te kunnen lezen.
- NIEUW: er kan nu online een (nieuw) gedcom bestand ge-upload worden.
- Gezinsoverzicht geoptimaliseerd (wordt iets sneller weergegeven):
* extra index in tabel vermeldingen
* extra index in tabel persoon
* database: id's gewijzigd van INT(11) naar MEDIUMINT(6).
- time limit verhoogd voor de parenteel en bronnen uitvoer (bij hele grote parentelen bij sommige providers een time-out).
- Bij de bron staan nu ook verwijzigen voor o.a. samenwonen bron, (kerk)ondertrbron, (kerk)huwelijksbron en scheiding.
- Inlezen van bron titel verbeterd.
- Verwerken van Aldfaer teksten bij persoon gewijzigd.
- Bij gebeurtenissen ontbrak een spatie.

versie 2.6c (14-02-2008)
- BUG: door een fout in de parenteel uitvoer ontbraken soms de laatste generaties.
- René Janssen mailde een aangepaste grafische kwartierstaat, dit is grotendeels in HuMo-php verwerkt:
* Kleuren toegevoegd.
* Meer gegevens bij de 1e generaties.
* Bij 1e generaties wordt een eventuele afbeelding klein weergegeven.
* Bij klikken op persoon wordt het gezinsscherm geopend.
* Bij klikken op de oudste generaties (>>>>) wordt een nieuw kwartierstaat getoond.
* Privacy filter toegevoegd.

## Version 2.6b (30-01-2008)

- Paar foutjes er uit gehaald:
* Bij Aldfaer en BK ontbrak dag 1 t/m 9 in de verjaardagenlijst.
* Grafische kwartierstaat: gaf soms een foutmelding bij personen met voorzetsel.
* Privacy filter bij bronnen bij huwelijk verbeterd.

## Version 2.6a (19-01-2008)

- NIEUW: Gebruikers kunnen met een knop kiezen voor Grafische of Tekst kwartierstaat!
De grafische kwartierstaat is oorspronkelijk gemaakt door: Theo Huitema.
- Aldfaer:
* Bij meerdere huwelijksgetuigen, stond de komma verkeerd.
* Bron bij geboorte en doop staat nu voor de aangiftegetuigen.
* Weergave van geb. en ovl. aangifte met getuigen aangepast.
* Gekoppelde overlijden- en begrafenisgetuigen toegevoegd.

## Version 2.6 (11-01-2008)

- LET OP: Voor nieuwe Aldfaer mogelijkheden gedcom bestand(en) opnieuw inlezen!
- NIEUW: gebruikers kunnen kiezen of een gezin compact of uitgebreid wordt weergegeven!
- Geboorte- en overlijdenstijd wordt in een nieuw veld in de database opgeslagen.
- Voor o.a. Aldfaer en Pro-gen de indexering van personen verbeterd.
Bij het klikken op een persoon werd het gezin van de ouders getoond i.p.v. het eigen gezin.
- Bij sommige PHP versies ging werd de kop "generatie xx" bij de kwartierstaat niet goed weergegeven.
- Layout van kwartierstaat is aangepast.
- Bij het fotoboek werden t.o.r. de thumbnails EN de gewone foto's (dubbel dus) getoond.
- Aldfaer:
* Bron bij een gebeurtenis wordt weergegeven.
* Ondertrouw werd 2x vermeld.
* Tekst bij persoon wordt op een nieuwe regel weergegeven.
* Geboorte- en overlijden-aangifte wordt nu weergegeven bij de geboorte of overlijden met de bron.
* Geboortetijd wordt weer weergegeven.
- Pro-gen:
* Geboorte- en overlijdens-tijd wordt weergegeven.
- Fotoboek:
* Alleen jpg afbeeldingen werden verkleind weergegeven. Nu ook gif, png etc.
- BUG: bij zoeken in meerdere stambomen klopten de linken van de kwartierstaat en parenteel niet!

## Version 2.5d (31-12-2007)

- BUG: In versie 2.5c werdt de zoekresultaten lijst aangepast naar 30 personen per bladzijde.
Hierin zat een fout, niet alle personen werden meer weergegeven!!!
- Aldfaer: mogelijkheid om "ovl. vinkje" als privacy filter te gebruiken (aan zetten bij gebruikersgroepen).
- Scherm van gebruikersgroepen aangepast

## Version 2.5c (30-12-2007)

- "set_time_limit(3000);" toegevoegd in het bestand voor het maken van de thumbnails.
- Bij de resultaten van een zoekopdracht in meerdere stambomen wordt de menu tekst aangepast.
- Bij zoekresultaten staat de regel: "Bladzijde 1 2 3 4 5 6 7 8 9 10 11 12 13 14 15 16 17 18 19 20 =>" nu ook onderaan.
- In het administratie menu kan het aantal weer te geven personen (bij zoekresultaten) gewijzigd worden.
Het standaard aantal weer te geven personen is gewijzigd van 100 in 30.
- De grootte van de thumbnails is nu zelf in te stellen.
- De kwartierstaat en parenteel knoppen zijn iets kleiner gemaakt, de grootte is nu aan te passen in het CSS bestand.
- Aldfaer: datum aanduidingen "FROM" en "TO" worden nu goed weergegeven.
- Aldfaer: door de weergave van de geboorteTIJD werkte het privacy filter niet meer.
De geboortetijd wordt voorlopig niet meer weergegeven (wordt later hersteld).
NIEUW:
- gekoppelde geboorte-, doopgetuigen en (kerkelijk)huwelijk getuigen van Aldfaer worden weergegeven (met link).

## Version 2.5b (23-12-2007)

- I.V.M. DE BRONNEN BUG MOETEN DE GEDCOM BESTANDEN OPNIEUW WORDEN INGELEZEN.
- BUG: bronnen van o.a. Pro-gen werden niet meer weergegeven (fout sinds versie 2.4).
- BUG: bij sommige providers werkten de taal knoppen niet goed.
- De zoeklijst (bij meerdere stambomen) had een maximum van: 65.535 personen, dit is nu een veelvoud daarvan.
- Hoofdmenu "Meest voorkomende namen" laat nu ook voorzetsels bij de achternamen zien.
- In index "Namen" (achternamen lijst) worden nu ook de voorzetsels weergegeven.
- Database login bestand is aangepast om foutmeldingen te voorkomen als database nog niet gemaakt is.
- Berekenen generaties in parenteel verbeterd.
NIEUW:
- Het administratie menu wordt na het installeren automatisch beveiligd met PHP-MySQL.
Het is dan noodzakelijk om in te loggen! Er kan ook beveilig worden met een htaccess bestand.
- In het administratie menu kan het aantal weer te geven generaties van de parenteel gewijzigd worden.
- Linken naar parenteel en kwartierstaat gewijzigd in knoppen.
- In het gezinsoverzicht meer namen vet gemaakt (namen zijn nu duidelijker zichtbaar):
* Link met namen van ouders (deze is te wijzigen in het css bestand).
* Kinderen met linken.
* Linken bij vrouwen die meerdere keren gehuwd zijn.

## Version 2.5a (07-12-2007)

- NIEUW:
* Bij zoeken in meerdere databases wordt de naam van de database ook getoond bij de resultaten.
* De zoekvelden in het hoofdmenu worden onthouden.
* Op diverse plaatsen linken vervangen door knoppen.
* Datum begin en einde van een relatie (voor Haza-data) wordt weergegeven.
- Standaard opties aangepast, bij groep gasten en familie deze opties AAN gezet:
* Plaatsen bij doop, geb., ovl. en begr. weergeven
- Extra controle gemaakt of een bestaande stamboom wordt gekozen.
- Zoekscherm nagekeken (o.a. querie's herzien).
- In indexen zoeken van "Doodgeboren kinderen" nagezien.
- In hoofdmenu bij "Meest voorkomende namen" wordt de laatste "/" niet meer weergegeven.
- taalbestand (engels):
"Married notice (church)" gewijzigd in: "Married notice (religious)"
"Married (church)" gewijzigd in: "Married (religious)"
- BUGS:
* Bronweergave in kwartierstaat hersteld.
* Bij weergave "van Mons, Henk" ging de namenlijst fout.

## Version 2.5 (16-10-2007)

- Om SESSID in url te voorkomen (bij sommige providers) de volgende regel toegevoegd:
ini_set('url_rewriter.tags','');
- BUG: Gebeurtenissen bij personen en huwelijken werden altijd weergegeven, ook als dit uit stond.
- In de patroniemen lijst ontbrak een spatie bij de namen.
- De talen deens en fries zijn verwijderd, voorlopig alleen duits, engels, frans en nederlands.
- Lege regel na weergeven van de moeder is nu weg.
- De volledige applicatie is doorgenomen en nagezien:
- Enkele integer variabelen aangepast om eventuele foutmeldingen te voorkomen.
- Enkele dubbele includes verwijderd.
- Weergave van persoonsnaam in alle bestanden gestandaardiseerd (nieuwe functie gemaakt).
Bestanden taalnaam.php en standaardnaam.php zijn vervallen.
- Functie huwelijkgegevens aangepast.
- Weergave fotoboek versneld (zoeken naar persoonsgegevens is verbeterd).
- Meer global variabelen gebruikt ipv includes.
- Instellingen privacy filter verbeterd.
- NIEUW:
Louis Ywema heeft een nieuwe functie gemaakt: verjaardag_rss.php
Dit is een RSS uitvoer voor de verjaardagen van de huidige dag!
Deze nieuwe functie is aan en uit te schakelen in het beheer menu (staat standaard UIT).

## Version 2.4 (31-07-2007)

- LET OP: DIT IS EEN GROTE UPDATE, het is noodzakelijk om de gedcom bestanden opnieuw in te lezen!!!
- NIEUW: er kunnen nu meerdere personen gelijktijdig in alle stambomen zoeken.
- Wijzigingen opmaak:
* Een lege regel voor en na de huwelijksgegevens gezet.
* Alle opmaak items in het CSS bestand gezet, instellingen menu is eenvoudiger gemaakt.
* Bij een gebeurtenis wordt de tekst "Gebeurtenis: " niet meer weergegeven.
* Eenvoudiger standaard achtergrond bij de site gezet. De oude werkte niet altijd goed.
- Meerdere teksten bij een gezin worden verwerkt.
- Zoeken van extra linken in hoofdmenu versneld.
- Bij het inlezen van een gedcom worden geen tijdelijke tabellen meer gebruikt.
- Na een timeout (bij sommige providers) wordt de voortgangsbalk weer weergegeven.
- Selectie en sorteren van indexen met optie "Weergave van naam in indexen" als: "van Mons, Henk" verbeterd.
* Bij keuze om te sorteren op voorzetsel bijv. "van Mons", staat deze naam onder de index "V".
* In zoekscherm kan bij achternaam gezocht worden op "van Mons".
- Voor o.a. BK gedcom:
* Bron bij naam.
* Bij het ontbreken van de titel van een bron, wordt het onderwerp de titel.
* De volgende items worden nu verwerkt:
Soorten namen BK: ook bekend als, bijnaam, verkort voor rapporten, adoptienaam, hebreeuwse naam,
censusnaam, huwelijksnaam, roepnaam, boerderijnaam, geboortenaam, indiaanse naam, officiele naam,
huidige naam, soldatennaam, voorheen bekend als, kloosternaam, andere naam.
En de volgende gebeurtenissen:
Geadopteerd, Adoptie door vader, Adoptie door moeder, LDS gedoopt, Bar Mitzvah, Bat Mitzvah, Inzegening,
Census, Volwassendoop, Bevestigd, LDS Bevestigd, Geëmigreerd, LDS onderdompeling, Eerste communie,
Herbegraven, Gepromoveerd, Ge-immigreerd, Genaturaliseerd, Ingetreden, Testament opgesteld, Gepensioneerd,
LDS kindzegeling, Testament getekend, Yartzeit, Asbus begraven, Brit Mila, Leeft niet meer, Nooit getrouwd,
Geen kinderen uit deze persoon, Opleiding, Nationaliteit, Kaste, Ref. nr. (eigen code), AFN nr., SoFi nr.,
Eigen nr., ID nr., Lengte, Gewicht, Kleur ogen, Kleur haar, Beschrijving, Medische conditie,
Aantal kinderen van deze persoon, Interesse (voorouders), Interesse (nakomelingen), Eigendom,
Huwelijkstoezegging, Huwelijkscontract, Huwelijkstoestemming, Huwelijksovereenkomst, Echtscheiding aangevraagd,
Ongeldig verklaard, Verloofd, LDS huwelijkszegeling, Census (gezin), Niet getrouwd, Samenwonend,
Geen kinderen uit dit huwelijk, Huwelijks ID nr., Huwelijk ref.nr.
- Voor o.a. BK en Aldfaer gedcom:
* NIEUW: Bron(nen) bij gezin.
* NIEUW: Adres(sen)bij gezin.
* Nieuwe tabel gemaakt voor beroepen, alle adressen komen nu in de adressen tabel.
Tekst, datum en bron bij beroepen wordt nu weergegeven.
Tekst, datum en bron bij adressen wordt nu weergegeven.
* Bij een bron wordt een link naar persoon-geb.-doop-ovl.-begr.-beroep en adres weergegeven waar die bron voorkomt.
- 'PRIMARY KEY' gemaakt in de tabellen bronnen en adressen.

## Version 2.3b (01-07-2007)

- Inlezen gedcom bestand voor timeout iets gewijzigd om gegevens verlies te voorkomen.
- Optie "Weergave van naam in indexen (Henk van Mons / van Mons, Henk)" werkt nu

## Version 2.3a (29-06-2007)

- Het README.TXT bestand (installeer gedeelte) is herschreven.
- BUG: Bij installeren op een lokale pc werd de database niet aangemaakt.
- Verder met optimaliseren van inlezen gedcom bestand (vooral voor een timeout):
* Inlezen van gedcom bestand met een pointer, aanzienlijke snelheids verbetering bij time-out.
* Inlezen van losse personen versneld.
* Inlezen van stap 2 en 3 verwisseld.
* Voorzetsels worden sneller gecontroleerd.

## Version 2.3 (25-06-2007)

Er komen steeds vaker problemen met providers die een time-limit hebben ingeschakeld (30 seconden).
Daarom heb ik het inlezen verder verbeterd:
- Converteren van ASCII naar HTML handiger uitgevoerd, inlezen van ASCII bestanden gaat zeker 2x sneller.
- Extra stap toegevoegd bij inlezen gedcom bestand (inlezen en verwerken gaat nu apart).
- Bij een "Maximum execution time of 30 seconds exceeded" kan het inlezen vervolgd worden met een knop!

## Version 2.2a (17-03-2007)

- Een wijziging voor meerdere stambomen had grote gevolgen en gaf nog enkele fouten:
- In de menu balk werd de naam van de database niet meer weergegeven.
- Stambomen selecteren bij "Statistieken" werkte niet meer.
- gendex.php gaf geen goede uitvoer meer!
- Klein foutje bij de lay-out van meerdere huwelijken bij een vrouw.
- Foutje bij zoeken in "Alle stambomen" opgelost.
- De naam van een stamboom mag nu 100 karakters zijn i.p.v. 25.

## Version 2.2 (26-02-2007)

- LET OP: Het verwerken van de stambomen is gewijzigd!
Na de update: ga naar het beheer menu en klik in het menu op "update"!
- "Databases" is gewijzigd in: "Stambomen".
- Stamboom wijzigingen:
* In het hoofdmenu wordt de datum waarop de stamboom is gegenereerd weergegeven.
* Beheer menu: stamboom beheer is verbeterd (o.a. wijzigen van volgorde met pijltjes).
* Hoofdmenu wordt sneller weergegeven
(berekening aantal personen en gezinnen wordt nog maar 1x uitgevoerd bij het inlezen).
- In gedcom.css is de regel: "img { width:100px; }" uitgeschakeld.
Bij klikken op een thumbnail wordt nu een grote foto getoond
(thumbnails zijn aan te maken in het beheer scherm).
- Bij openen van de verjaardagenlijst wordt de huidige datum goed weergegeven.
- Beheer:
* databases.php gewijzigd in stambomen.php
- Installatie procedure gaf t.o.r. enkele foutmeldingen.

## Version 2.1 (12-01-2007)

- LET OP i.v.m. diverse wijzigingen: lees gedcom bestand(en) opnieuw in!!
- NIEUW:
* Na klikken op een foto wordt deze getoond in een nieuw scherm.
Bij de foto worden linken van personen getoond waaraan de foto is gekoppeld!
* In hoofdmenu keuze op zoeken op "Voor en achternaam", "Voornaam" of "Achternaam".
* Parenteel uitvoer is volledig herschreven, standaard: maximaal 4 generaties op scherm.
* in beheer menu de mogelijkheid om thumbnails te maken van afbeeldingen!
* geboorte, doop, overlijden en begraaf bronnen van Aldfaer (nieuwe versie!) worden weergegeven.
* (o.a. Aldfaer): bronnen bij samenwonen, huwelijk en scheiding worden weergegeven.
* Aldfaer tijd bij geboorte, doop, begraven en overlijden wordt weergegeven.
- Inlezen van gedcom aangepast (o.a. voor grote gedcom bestanden):
* Bij inlezen van gedcom bestand wordt een voortgangsbalk weergegeven.
* Bij inlezen van gedcom kan gekozen worden om itemnummers weer te geven.
- Bestand parenteel.php is vervallen.
- Gebeurtenissen:
* Persoon en Gezin gebeurtenissen worden in een aparte tabel opgeslagen.
Hierdoor is de uitvoer eenvoudiger aan te passen.
* Geen overbodige spaties meer bij de gebeurtenissen.
* 2 TYPE tekst wordt ook weergegeven.
- Gezin met man die meerdere keren is gehuwd wordt beter weergegeven.
- Foto bestanden met een accent in de bestandsnaam worden nu ook verwerkt.
- Bij gezinsoverzicht de volgende tekst toegevoegd:
"TIP: klik bij de persoon op: [Icoon kwartierstaat] voor een kwartierstaat
en op: [Icoon parenteel] voor een parenteel!"
Dit is nog niet in de taalbestanden opgenomen (nog even aanzien of deze extra tekst wel bevalt).
- Spaties aan het einde van een gedcom regel werden t.o.r. verwijderd.

## Version 2.0d (17-10-2006)

- NIEUW: gendex.php bestand maakt een gendex aan (zit een globaal privacy filter in).
Aanmelden bij http://www.stamboomzoeker.nl is mogelijk! Gegevens worden automatisch bijgehouden!
Eenvoudig "favicon.ico" toegevoegd voor weergave bij http://www.stamboomzoeker.nl.
- Code verbeterd om foto's weer te geven in fotoboek.
- toegevoegd in kop.php (alleen voor optie afbeelding per database)
- In Aldfaer staat soms een extra \ bij een foto link: "2 FILE \bestand.JPG" foto wordt nu ook weergegeven

## Version 2.0c (14-10-2006)

- Standaard achtergrond afbeelding toegevoegd.
- Opmaak tabellen wordt nu geregeld in CSS bestand.
- Er was geen scroll balk bij lange gezinnen in Internet Explorer.
- CSS Opmaak fotoboek verbeterd.
- Opmaak instellingen menu voor Firefox verbeterd.
- Login.php verbeterd o.a.:
- tekst 'paswoord' is nu 'wachtwoord'.
- teksten worden nu vertaald.

## Version 2.0b (06-10-2006)

- Menu balk blijft bovenaan staan bij scrollen!
- Statistieken (administratie): nu met keuze van databases.
- Uitleg toegevoegd voor o.a. het htacces bestand.

## Version 2.0a (15-09-2006)

- Bij 1e installatie waren er enkele foutmeldingen.

## Version 2.0 (14-09-2006)

- Style sheet staat in gedcom.css (niet meer via beheer menu).
- Lay-out beheer menu verbeterd.
- Bestand index2.php vervallen
- Bestand logout.php vervallen
- Verjaardagenlijst, lay-out iets aangepast, huidige dag heeft andere kleur.

## Version 1.2b (10-09-2006)

- ERNSTIGE BEVEILIGINGSFOUT OPGELOST (versie 1.2 en 1.2a) in taalkeuze gedeelte.
- Installatie en beheer bestanden in aparte map gezet.
- Nieuwe installatie procedure!!!

## Version 1.2a (30-08-2006)

BIJ EEN UPDATE: start 1x update.php!
- Lettertype gewijzigd bij alle bladzijden (in CSS style sheet instellingen):
font-family: Trebuchet MS, Arial, sans-serif;
- Lay-out wijziging bij alle bladzijden (soort "tabblad systeem" van gemaakt):
1) in de menubalk krijgt de geselecteerde bladzijde een andere kleur
2) de (nu overbodige) koppen van de bladzijden zijn weggehaald.
- Pro-Gen:
Alias: (2 _ALIA) wordt verwerkt.
Adres: (2 ADDR Landstraat 18) voorbereid.
- Veranderd: titel van bron (o.a. HZ) wordt altijd weergegeven, link alleen bij toestemming.

## Version 1.2 (07-07-2006)

- NIEUW:
- Bestand humo.php volledig herzien, gedcom bestanden worden 3x zo snel verwerkt.
Personen, gezinnen, bronnen en adressen worden apart verwerkt.
- Bij inlezen van een gedcom kan naar keuze een lijstje getoond worden
met "Niet verwerkte items uit het gedcom bestand".
- Ook bij gezinsoverzicht linken naar kwartierstaat en parenteel!
- Fotoboek toegevoegd.
- Bestand "voet.php", deze sluit elke uitvoer af.
- Bij meerdere huwelijken vrouw wordt (bij de man) ook patroniem getoond.
- In het hoofdmenu bij "Meest voorkomende namen", GEEN personen meer zonder achternaam.
- Talen keuze in hoofdmenu is met linken i.p.v. pull-down menu.
- Lay-out verjaardagskalender wat aangepast.
- Lay-out inlezen gedcom wat gewijzigd.
- Hoofdmenu (en taalbestanden!):
- Weergave van "francais" gewijzigd in "français"
- "Aantal personen: 2270, Aantal gezinnen: 866" gewijzigd in: "2270 personen, 866 gezinnen"
- "Namen in alfabetisch volgorde", nu ook in het frans.
- Parenteel: lay-out aangepast.
- Kwartierstaat:
tekst "kwartierdrager" vervangen door: "generatie I"
tekst "parentatie" vervangen door "generatie" met romeins cijfer.
- Bij alle talen toegevoegd: generatie, meeestenamen, selecteerdatabase, geschat (nog niet in gebruik),
doopofgeboorte, woonplaatsen, overlijdenofbegraven, verjaardagen, dag, verjnaam, geboortejaar,
overlijden, sorterendatum, sorterentitel
Helaas zijn deze items niet in alle talen netjes vertaald, aanvullingen zijn welkom!

## Version 1.1 (23-06-2006)

- LET OP i.v.m. diverse wijzigingen:
- 1x update noodzakelijk met "update.php" om de CSS (opmaak) weer goed weer te geven.
- Database opnieuw inlezen om personen zonder achternaam goed weer te geven.
- NIEUW:
- Verwerken van personen zonder achternaam en patroniemen gewijzigd:
In een GEZIN niet meer '...' bij de achternaam.
De weergave in de INDEX kan gewijzigd worden in de taalbestanden (is standaard '...').
- Link naar homepage in hoofdmenu VERWIJDERD!
Deze link staat ook al linksboven in het menu.
- In hoofdmenu klein lijstje met meest voorkomende achternamen.
- Lay-out hoofdmenu is gewijzigd.
- Bij meerdere databases komt de naam van de database in de menubalk te staan!
- Bij meer dan 1 bron bij een persoon wordt eerst een linkje weergeven.
Na klikken worden alle bronnen weergegeven.
- Bij instellingen kan het e-mail adres leeg gemaakt worden.
De link naar het e-mail adres in het hoofdmenu verdwijnt dan.
- Verwerken van meerdere databases aangepast. Diverse items worden automatisch toegevoegd.
- Database keuze in hoofdmenu is nu met linken i.p.v. pull-down menu.
- Hoofdmenu is gevalideerd en aangepast met behulp van http://validator.w3.org/.
- CSS gedeelte in beheer menu is aangepast.
- Querie namenlijst verbeterd.
- Filteren van Haza-data werkteksten werkte niet goed als de tekst begon met een werktekst.
- Voorzetsels bij namen in verjaardagenlijst worden weergegeven en datum weergave verbeterd.
- Als gezin.php als los bestand wordt aangeroepen, wordt het eerste gezin getoond.
- BUG: losse personen (o.a. Aldfaer gedcom) werden niet goed verwerkt.

## Version 1.0b (13-05-2006)

- BUG: zoekscherm in hoofdmenu werkte niet meer.

## Version 1.0a (12-05-2006)

- Haza-data "getuige a i.p.v. getuige b" wordt verwerkt (wordt later nog verbeterd).
- Volgorde van meerdere databases kan veranderd worden.
- hoofdmenu: taalkeuze en database keuze omgedraaid.
- Beheer menu: " " tekens bij diverse items nu mogelijk.
- Tijdslimiet voor inlezen gedcom verlengt van 600 naar 3000 seconden.
- nieuwe versie "verjaardagen.php" door Louis Ywema.
O.a. alle maanden zijn nu weer te geven!

### BUGS

- Als "magic_quotes" aan staan t.o.r. enkele \ tekens in instellingen.
- Kerkelijk huwelijk Pro-gen ontbrak.

## Version 1.0 (28-04-2006)

NA DE UPDATE MINSTENS 1 GEDCOM BESTAND OPNIEUW INLEZEN!!!
- 2 nieuwe submenu's in menu beheer:
Instellingen = vervangt de instellingen uit het bestand "algemeen.php".
Extra linken = extra link in hoofdmenu instellen naar een persoon.
- CSS instellingen online via beheer menu!
Het bestand "gedcom.css" is vervallen.
- Adressen Haza-Data Plus worden verwerkt.
- Menu item adressen (voor o.a. Haza-Data Plus).
- Nieuw veld "gewijzigd" in persoonstabel. Wordt wel gevuld, maar nog niet in gebruik.
- Bij o.a. bronnen, adressen en foto's wordt TARGET="_blank" niet meer gebruikt.
De link opent in hetzelfde scherm.
- Menu item "bronnen" en "adressen" wordt alleen nog weergegeven
als er echt bronnen of adressen zijn.
- Weergave bronrol verbeterd
- Lay-out beheer van gebruikersgroepen.
- Filteren van meerdere Haza-data werkteksten (teksten tussen # tekens).
- Icoontje voor parenteel is nu transparant.

### BUGS

- Optie "Zoekmachines tegenhouden" stond t.o.r. altijd aan.
- Kinderen en huwelijken sorteren voor o.a. Aldfaer werkte niet meer.
- Accenten in teksten bij afbeeldingen werden afgebroken.

## Version 0.9b (16-04-2006)

- Beheerssysteem voor meerdere genealogische databases totaal veranderd, kan nu in 1 scherm worden bijgewerkt!
Meerdere databases worden nu bijgehouden in een nieuwe tabel: humo_instellingen.
Het bestand algemeen.php is aangepast.
- Bronnenlijst kan naar keuze op titel of datum worden gesorteerd.
- Verjaardagen lijst (door: Louis Ywema) op hoofdmenu, wordt alleen weergegeven als privacy filter uit staat.
Verwijder verjaardagen.php om het menu item volledig te verwijderen!
- Extra controles bij eerste nieuwe database.

### BUGS

- Gedcom invoer liep vast als er een ' in een Aldfaer tekst stond.
- Bij lange teksten bij huwelijksgetuigen werd t.o.r. een 'n' toegevoegd in de tekst.

## Version 0.9a (08-04-2006)

- O.a. Aldfaer en Pro-gen: bronnen bij geb., doop., ovl. en begr. worden nu verwerkt.
tbl_persoon: nieuwe velden geboortebron, doopbron, overlijdensbron en begrafenisbron.
- Aldfaer: alias wordt verwerkt (1 NICK).
- tbl_persoon en tbl_gezin: id is nu auto_increment
- Bij inlezen gedcom bestand worden nu gedcom nummers weergegeven (handiger bij zoeken van problemen).

### BUGS

- Menu gebruikersgroepen: karakters van persoonfilter werden niet goed opgeslagen.
- Bij meerdere databases werden de huwelijken niet goed weergegeven.
- Standaard voorvoegsel was altijd "humo_" is vervangen door de waarde uit algemeen.php.

## Version 0.9 (31-03-2006)

DIT IS EEN FORSE UPDATE: GEBRUIKERS TABEL MOET OPNIEUW INGEVULD WORDEN!!
- Gebruikerspaswoorden worden versleuteld met MD5.
- Gebruikersbeheer is veranderd:
- Bij elke gebruiker is nu een gebruikersgroep te kiezen.
- Er zijn nu nog meer items per gebruiker (groep) in te stellen!
- Meerdere databases mogelijk! Bij meerdere databases komt er in het hoofdmenu een keuze voor databases!
- Nieuwe variabele $optie["homepage_omschrijving"] in algemeen.php voor de omschrijving van de link in het hoofdmenu.
- Na inloggen komt in de menubalk de gebruikersnaam te staan.
- Taalkeuze en zoekscherm gedeelte worden nu ook in Firefox browser gecentreerd.

## Version 0.8d (12-03-2006)

- BUG: nieuwe methode van inlezen via tabel was nog niet goed. Enkele items werden niet meer verwerkt!
- Inlezen liep vast als na een familie nog een persoon in de gedcom staat (komt weinig voor).
- engelse uitvoer: "birth" gewijzigd in "born".
- Logboek beheerder: laatste login komt nu bovenaan te staan.

## Version 0.8c (29-01-2006)

Bij inlezen van het gedcom bestand zijn er de volgende opties:
- Gebruikers-tabel opnieuw maken, standaard gebruikers-tabel wordt gemaakt.
- Groeps-tabel opnieuw maken, standaard groeps-tabel wordt gemaakt.
- Logboek-tabel opnieuw maken, logboek wordt leeg.
- Inlezen en verwerken gedcom aangepast (gaat nu via een tijdelijke tabel).
- Verwerking van Aldfaer teksten veranderd, worden nu in tijdelijke tabel opgeslagen.
- Nieuwe bestanden (map 'include\'): persoon.php, huwelijk.php en werktekstomzet.
Nieuwe functies gemaakt voor verwerken persoons en huwelijksgegevens.
- Bestand account.php hernoemd naar gebruiker.php en gebruikersvariabelen (voor o.a. privacy filter) in een array gezet.
- Parenteel en kwartierstaat icoon zijn nu beiden zwart, tevens een tekst toegevoegd.
- Parenteel uitvoer verbeterd (kortere lijst met personen, lay-out en nummering aangepast).
- BUG: link in parenteel werkte niet altijd goed.

## Version 0.8b (04-01-2006)

- Kinderen en huwelijken uit o.a. Aldfaer gedcom kunnen gesorteerd worden (toevoeging door Jeroen Beemster)!
- Keuze Ascii / Ansi bij inlezen gedcombestand.
- Bestand ansihtml hernoemd naar asciihtml.
- Weergeven van geselecteerde taal werkte niet goed.
- Kwartierstaat uitvoer is aangepast door Jeroen Beemster. Gaf problemen bij PHP versie kleiner dan: 4.3.0

## Version 0.8a (02-01-2006)

- kinderen uit o.a. Aldfaer gedcom kunnen gesorteerd worden (toevoeging door Jeroen Beemster)!
- Teksten bij afbeeldingen worden weergegeven.
- Aldfaer foto's en tekst, door Jeroen Beemster.
- In hoofdmenu: naam van website en link naar website wordt nu beter weergegeven.
- Primary key's: NOT NULL toegevoegd.
- Aldfaer gezinnen: "0 @X1@ FAM" werdt niet goed verwerkt, opgelost door Jeroen Beemster.
- Indexen (lijst.php) gewijzigd, zat oude Session methode in.

## Version 0.8 (15-12-2005)

- TIP: VERWIJDER DE OUDE BESTANDEN VOOR EEN UPDATE NAAR DEZE VERSIE.
- NIEUW: o.a. Haza-data en PG: datum, plaats en tekst "samenwonen" wordt weergegeven.
- Haza-data tekst met "* bij naam" wordt verwerkt.
- Meerdere huwelijken en relaties bij vrouw tekst verbeterd en uitgebreid:
bijvoorbeeld: "1e relatie 2e huwelijk Jan Janssen"
Ook taalbestand is aangepast (1e, 2e, 3e, 4e voor o.a. engelse taal).
- Verwerken van de voorzetsels gewijzigd (en het voorzetsel.php bestand).
- Tekst "Overzicht nakomelingen" gewijzigd in "parenteel"
- Bestand "nakomelingen.php" hernoemd naar "parenteel.php"
- Bestand "kwartieren.php" hernoemd naar "kwartierstaat.php"
- De help en het versie overzicht in 1 text bestand gezet.
- BUG: Pro-gen: deel met onecht kind, vrouw zonder man aangepast.
Bij andere programma's ontbrak hierdoor de huwelijkssoort.

## Version 0.7b (19-09-2005)

- NIEUW: Nakomelingen overzicht toegevoegd, gemaakt door Klaas van Winkel!

## Version 0.7a (18-09-2005)

- NIEUW: Kwartierstaat toegevoegd, gemaakt door Klaas van Winkel!
- Statistieken weergave verbeterd.
- Fries: personen gewijzigd in persoanen.
- Op enkele plaatsen global variabelen toegepast.
- In persoonstabel index op gedcomnummer gemaakt.

## Version 0.7 (14-09-2005)

- BUG: fout in verwerken bronnen, ook personen konden fout gaan.
- Bronnen voor Pro-gen voorlopig uitgeschakeld (bij geb. doop etc.).
- Privacy filter in index werkt beter.
- Pro-gen:
- onechte kinderen worden beter weergegeven.
- tekst bij beroepen wordt goed weergegeven.
- Bij "dochter van " worden nu ook voorzetsels weergegeven.
- taal engels verbeterd:
alfabetical -> alphabetical
patroniemen -> patronyms
- Primary key in tabel humo_persoon en humo_gezin.
- Sorteren in "Doop of geboorteplaatsen" en "Overlijdens of begraafplaatsen" was niet goed.

## Version 0.6 (12-08-2005)

- Gebruikers kunnen toegevoegd worden.
- Bij update van gedcom blijft de logboek tabel intact.
- Vervolgbladzijden in index werkt bij zoeken en klikken op alfabet.
- Engelse 1st, 2nd, 3rd, 4th marriage verbeterd.
- PG:
Patroniemen worden weergegeven, ook in de patroniemen index.
Huwgetuigen worden weergegeven.
- Beheer: bevoegdheden gebruikers verbeterd.
- Doop en begraven werkt nu ook in de Plaatsen index.
- Opties gedcomnummer, filternaam en filterovl werken.
- Losse personen worden weergegeven.
- Privacy filter verbeterd.
- Weergave huwelijksdata verbeterd (als er geen data is: "met" op aparte regel).
- In hoofdmenu directe linken naar personen mogelijk.

## Version 0.5 (31-07-2005)

- Uitgebreid gebruikers beheer toegevoegd (inloggen als beheerder)!
Er is per gebruiker in te stellen wat toegestaan is.
- Gasten hoeven niet meer in te loggen
- Aldfaer teksten werken.
- Bestand "db_login.php" kan automatisch worden aangemaakt.
- Menu items gecentreerd.
- Privacy filter werkt deels.

## Version 0.4 (25-07-2005)

- Lay out van Plaatsen index veranderd (personen gegroepeerd per plaats).
- Indexen worden gecentreerd weergegeven.
- Huw. getuigen worden weergegeven.
- Personen weergeven bij bronnen.
- Bronnen weergeven bij personen.
- Privacy filter Haza-data werkt.
- En nog veel meer, o.a. gebeurtenissen, voorzetsels, afbeeldingen.

## Version 0.3 (21-07-2005)

- Getest op Windows XP met EasyPHP 1.8.
- Teksten bij huwelijk.
- Begonnen met afbeeldingen bij personen.

## Version 0.2 (20-07-2005)

- Verwerking aangepast voor hogere versies van PHP (o.a. EasyPHP 1.8)
- Bronnen werken.
- Meerdere huwelijken van man op 1 bladzijde
- Data bij huwelijk werkt

## Version 0.1 (16-07-2005)

- Eerste versie omzetten van gedcom naar PHP met MySQL database d.m.v. php bestanden.