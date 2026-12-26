# Merzenich Aktuell – Nachhol-Lauf (Claude), 26. Dezember 2026

Umsetzungsdossier nach `docs/redaktion/CLAUDE-LAUF.md`. Auftrag des Betreibers am 26.12.: alle ausgefallenen Läufe nachholen, auch die älteren. Zeitraum der Nachrecherche: **25.11. bis 26.12.2026**. In dieser Zeit liefen nur der Sonderlauf am 11.12. und Einsendungen; die festen Läufe 09:13/14:43, die Eil-Prüfungen und ab 12.12. mittags auch die Recherche-Dossiers fielen aus. Bearbeitung 26.12. abends (Europe/Berlin), Basis-Commit `68c8d71a`, Umsetzung `e0057f75`.

Nachgeholt wird ehrlich: Alle Meldungen tragen das heutige Datum, im Text steht, wann das Ereignis war. Vergangene Termine wurden nicht als Ankündigung angelegt. Es wurden keine Dossiers mit vergangenen Datumsangaben erzeugt.

Ab 27.12. laufen wieder vier geplante Aufgaben (Recherche 07:13/12:13, Redaktion 09:13 und 14:43, Eil-Prüfung sechsmal täglich).

## 0. Kurzfassung in Zahlen

| Größe | Zahl | Anmerkung |
|---|---:|---|
| Neue Meldungen | 9 | 3 Standard (Rat, Jahreswechsel, Fußball), 6 Kurzmeldungen |
| Aktualisierte oder korrigierte Bestandsmeldungen | 0 | |
| Neue Termine (live / Entwurf) | 37 / 0 | 27.12.2026 bis 28.02.2027; Abgleich übernimmt höchstens 20 neue Beiträge je Lauf, Rest in den nächsten Stundenläufen |
| Sportstand | neu | `chatgpt-site/api/sport-current.json`, Stand nach dem 13.12. |
| Bilder gefunden / geprüft / integriert | 0 / 9 / 9 | nur vorhandene Poolfotos |
| Kette / QA / redaktion-lauf / eigenformulierung | zweimal, --check unverändert, 0 Fehler je Paket | |

## 1. Umgesetzt

| ID | Titel | Pfad |
|---|---|---|
| MA-RAT-BESCHLUESSE-03122026 | „Gemeinderat Merzenich beschließt höhere Grundsteuer, Hundesteuer und Abwassergebühren für 2027“ | `inhalte/meldungen/2026-12-26-recherche-claude-nachhol-rat.json` → `/rathaus/gemeinderat-merzenich-3-dezember-2026-beschluesse-hebesaetze-hundesteuer-abwasser-2027/` |
| MA-HAUSHALT2027-VERSCHOBEN-13012027 | „Haushalt 2027 in Merzenich: Einbringung verschoben, Sondersitzung des Rates am 13. Januar“ | `inhalte/meldungen/2026-12-26-recherche-claude-nachhol-rat.json` → `/rathaus/merzenich-haushalt-2027-einbringung-verschoben-sondersitzung-13-januar-2027/` |
| MA-JAHRESWECHSEL-SERVICE-2026 | „Merzenich zwischen den Jahren: Rathaus zu, Notdienst am 28. Dezember, Weihnachtsbäume am 14. Januar“ | `inhalte/meldungen/2026-12-26-recherche-claude-nachhol-service.json` → `/rathaus/merzenich-zwischen-den-jahren-rathaus-notdienst-abfuhr-weihnachtsbaeume-2027/` |
| MA-FUSSBALL-WINTERPAUSE-2026 | „Fußball in Merzenich: Bilanz zur Winterpause, SC Zweiter und Morschenich Tabellenführer“ | `inhalte/meldungen/2026-12-26-recherche-claude-nachhol-sport.json` → `/sport/fussball-merzenich-winterpause-bilanz-sc-zweiter-golzheim-sechster-morschenich-tabellenfuehrer-2026-12-13/` |
| NH-HAMBACH-LOOP-2026 | „Merzenich am Hambach Loop: Bund und Land geben 10,6 Millionen Euro für 23 Kilometer Rundweg“ | `inhalte/meldungen/2026-12-26-recherche-claude-nachhol-kurz.json` → `/rathaus/merzenich-hambach-loop-foerderung-10-6-millionen-euro-erste-23-kilometer/` |
| MA-A4-DECKENSANIERUNG-PHASE2-2026 | „A4 bei Merzenich: Engstellen Richtung Aachen bis 15. März wegen Deckensanierung“ | `inhalte/meldungen/2026-12-26-recherche-claude-nachhol-kurz.json` → `/leben/a4-merzenich-langerwehe-deckensanierung-engstellen-richtung-aachen-bis-15-maerz-2027/` |
| MA-FESTSCHRIFT-800-JAHRE-2026 | „Festschrift „800 Jahre Merzenich“ erschienen: 35 Euro im Rathaus, ab Februar 40 Euro“ | `inhalte/meldungen/2026-12-26-recherche-claude-nachhol-kurz.json` → `/leben/festschrift-800-jahre-merzenich-erschienen-preis-35-euro-verkauf-rathaus/` |
| MA-BUERGEWALD-KIRCHE-WORKSHOPS-2027 | „Bürgewald (Merzenich): Kirche gestützt, Workshops zum Gemeinschaftsort am 2. Februar und 4. März“ | `inhalte/meldungen/2026-12-26-recherche-claude-nachhol-kurz.json` → `/rathaus/buergewald-merzenich-kirche-stuetzkonstruktion-workshops-gemeinschaftlicher-ort-februar-maerz-2027/` |
| MA-FEUERWEHR-WEHRLEITUNG-2026 | „Feuerwehr Merzenich: Wehrleitung bestätigt, erstmals zweiter stellvertretender Wehrleiter“ | `inhalte/meldungen/2026-12-26-recherche-claude-nachhol-kurz.json` → `/rathaus/feuerwehr-merzenich-wehrleitung-bestaetigt-zweiter-stellvertretender-wehrleiter-2026/` |

## 2. Bewusst nicht umgesetzt

- Polizei Düren 25.11. bis 26.12.: 89 Meldungen im Zeitraum geprüft, keine mit Tat- oder Unfallort in der Gemeinde; vier nennen Merzenich nur als Wohnort (SCHREIBREGELN 0b, kein Ortsbezug).
- Schiedsperson: Niederschrift und Amtsblatt widersprechen sich; erst nach Rückfrage bei der Gemeinde.
- Spendenaufrufe und Großspenden von Privatpersonen, ein Aufruf betrifft ein Kind: nicht veröffentlicht.
- NH-OEKOSYSTEM-2026 (Korridor Bürgewald): Datum der Quelle nicht belegt.
- Rurtalbus-Fahrplanwechsel, Deutschlandticket, Windwarnung: kein Ortsbezug bzw. keine Folgen in Merzenich.
- Mobil-Ticket Kreis Düren ab 01.01.2027: Ortsbezug nicht belegt.
- Einsatz 152/26 auf der A4: ohne Ortsteil und kaum Inhalt.

## 3. Quellen dieses Laufs

| Quelle | Weg | Ergebnis |
|---|---|---|
| Polizei Düren | RSS und Listenseiten nr/8 bis ?start=81, 111 Meldungen im Volltext | kein Ortsbezug |
| gemeinde-merzenich.de | Playwright (curl 428), Bekanntmachungen per Download-Ereignis | Satzungen 2027, Öffnungszeiten, Festschrift |
| Ratsinformationssystem | Jahresliste, Niederschrift Rat 03.12., Bürgewald-Ausschuss 26.11., termine.ics | Ratsmeldung, Haushalt, Bürgewald, Termine |
| Amtsblatt 13/2026 | PDF | Abfuhr, Wehrleitung, Termine |
| Heimat-Info | Beiträge und Veranstaltungskalender | Service, Hambach Loop, Termine |
| Neuland Hambach, Autobahn GmbH | Webseite bzw. Baustellen-Datensatz | Hambach Loop, A4 |
| FUSSBALL.DE, FuPa, Vereinsseiten | direkt, `qa/vereinsseiten.mjs` | Fußball, Karneval, Kirche |
| Kreis Düren, Straßen.NRW, Bezirksregierung | nicht erreichbar (Connection reset, 503) | nächster Lauf |

## 4. Kalenderpflege

Heimat-Info-Veranstaltungskalender vollständig gelesen (eine Seite, 3 Einträge: 06.01. und 13.02. schon vorhanden, einer im Oktober 2027). Dazu Ratsinfo, Amtsblatt 13/2026, 16. Kulturkalender, Pfarrbrief 10/26 und Vereinsseiten.

- **Neu:** 37 Termine in `inhalte/termine/2026-12-26-recherche-claude-nachhol.json` (Ratssitzungen 13.01., 14.01., 28.01., 02.02., 17.02., 18.02., Jugendgremium 13.01.; Karneval; Sternsinger; Schadstoffmobil 08.01.; Weihnachtsbaumabfuhr 14.01.; Rathaus-Notdienst 28.12. u. a.).
- **Geändert:** keine. Krätzchensitzung 23.01. bleibt bei der Uhrzeit der Gemeinde (14 Uhr), die KG nennt 15 Uhr.
- **Abgesagt:** keine gefunden.
- **Nachgeprüft:** 11 bestehende Termine an der Quelle bestätigt.
- **Weggelassen:** Damensitzung 28.01. (kein Ort), Blutspende 19.01. (DRK-Seite 403), mitgliederinterne Termine.

## 5. Bildprüfung

| Meldung | Bildklasse | Motiv | Foto (Commons) | Lizenz | passt, weil |
|---|---|---|---|---|---|
| merzenich-hambach-loop-foerderung-10-6-millionen-euro-erste-23-kilometer | rathaus.tagebau | tagebau | Düren (DE), Tagebau Hambach, Schaufelradbagger 286 -- 2023 -- 0431.jpg | CC BY-SA 4.0 | selbst angesehen: Tagebau Hambach mit Schaufelradbagger, der Loop führt um diesen Tagebau |
| a4-merzenich-langerwehe-deckensanierung-engstellen-richtung-aachen-bis-15-maerz-2027 | verkehr.baustelle | baustelle | FFH-Gebiet Moore bei Buxtehude - A26 Baustelle.jpg | CC BY-SA 4.0 | selbst angesehen: Straßenbaustelle mit Erdarbeiten, Symbol für die Bauarbeiten an der A4 |
| festschrift-800-jahre-merzenich-erschienen-preis-35-euro-verkauf-rathaus | rathaus.rat | rathaus-merzenich | Gemeinde:Rathaus Merzenich abends angestrahlt | Gemeindebild, zur Veröffentlichung überlassen | selbst angesehen: Rathaus Merzenich, dort wird die Festschrift verkauft |
| buergewald-merzenich-kirche-stuetzkonstruktion-workshops-gemeinschaftlicher-ort-februar-maerz-2027 | leben.buergewald | morschenich-alt-leerstand | Unterstraße Morschenich 01 Juli 2021.jpg | CC BY-SA 4.0 | selbst angesehen: Straße im verlassenen Ortskern Bürgewald (Morschenich-Alt), um den es geht |
| feuerwehr-merzenich-wehrleitung-bestaetigt-zweiter-stellvertretender-wehrleiter-2026 | rathaus.feuerwehr | feuerwehrhaus | Feuerwehr Bünde (1).jpg | Public domain | selbst angesehen: Feuerwehrhaus mit Fahrzeughalle, Symbol für die Feuerwehr |
| gemeinderat-merzenich-3-dezember-2026-beschluesse-hebesaetze-hundesteuer-abwasser-2027 | rathaus.rat | rathaus-merzenich | Gemeinde:Rathaus Merzenich abends angestrahlt | Gemeindebild, zur Veröffentlichung überlassen | selbst angesehen: Rathaus Merzenich, Sitz des Gemeinderats |
| merzenich-haushalt-2027-einbringung-verschoben-sondersitzung-13-januar-2027 | rathaus.rat | rathaus-merzenich | Gemeinde:Rathaus Merzenich Rosenbeet | Gemeindebild, zur Veröffentlichung überlassen | selbst angesehen: Rathaus Merzenich, dort tagt der Rat am 13. Januar |
| merzenich-zwischen-den-jahren-rathaus-notdienst-abfuhr-weihnachtsbaeume-2027 | gemeinde.abfall | papiertonne | Blaue Altpapiertonne Richen Juni 2014.JPG | CC BY-SA 3.0 | selbst angesehen: Blaue Altpapiertonne, Abfuhrtermine sind Hauptinhalt |
| fussball-merzenich-winterpause-bilanz-sc-zweiter-golzheim-sechster-morschenich-tabellenfuehrer-2026-12-13 | sport.spielbericht | fussball | Eichstätt Schottenau -Kunstrasenplatz Spielfeld (2018-07 2).jpg | CC0 | selbst angesehen: Fußballplatz mit Kunstrasen, Sportmeldung |

## 6. Offen für die nächsten Läufe

- Kreis-Düren-Pressemitteilungen neu abrufen (Kreishaushalt 21.12., Ehrenpreise 08.12.).
- Bahn: Vormerkung Knoten Köln 08. bis 19.01.2027, Betroffenheit S 19 ab Merzenich prüfen.
- Bekanntmachungen Entwässerungs- und Kleinkläranlagensatzung, E3-Aufstellungsbeschluss.
- Offene Korrekturen MA-KORR-GIRB-SCHLICH-AUSFALL-2711 und MA-KORR-MALWETTBEWERB-BILDBESCHREIBUNG-1411 (Backend).
- Sport: Widerspruch Tabellenplatz SC nach dem 06.12., Girbelsrath-Spiele 20.11. und 29.11.
