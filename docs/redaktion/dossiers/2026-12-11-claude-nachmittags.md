# Merzenich Aktuell – Nachmittagslauf (Claude), 11. Dezember 2026

Umsetzungsdossier nach `docs/redaktion/CLAUDE-LAUF.md`. Sonderstart auf Auftrag des Betreibers („runne die News neu“), Bearbeitung 12:00 bis 13:45 Uhr (Europe/Berlin). Vergleichsbasis: letzter Claude-Lauf [25.11. morgens](2026-11-25-claude-morgens.md); seither ChatGPT-Dossiers 25.11. bis 11.12. mittags, ohne Claude-Umsetzung (die festen Läufe 09:13/14:43 liefen in dieser Zeit nicht). Basis-Commit `7756cb8`.

## 0. Kurzfassung in Zahlen

| Größe | Zahl | Anmerkung |
|---|---:|---|
| Neue Meldungen | 6 | 5 Kurzmeldungen (326 bis 361 Wörter), 1 Standard (Wochenvorschau) |
| Aktualisierte oder korrigierte Bestandsmeldungen | 1 | Glühwein-Nachbericht, Korrekturauftrag MA-KORR-GLUEH-NACHBERICHT-2911 |
| Neue Termine (live / Entwurf zur Freigabe) | 0 / 0 | |
| Umkreis-Einträge | 0 | |
| Drei-Quellen-Quote, Prüfprotokoll vollständig | 5/6, 6/6 | P+R: Vorlage und Förderrichtlinie (offizielle Quelle trägt die Kurzmeldung) |
| Sportstand | unverändert | |
| Bilder gefunden / geprüft / integriert | 0 / 6 / 6 | nur vorhandene Poolfotos |
| Kette / QA / redaktion-lauf | zweimal, --check unverändert, 0 Fehler | |
| Dauer des Laufs | etwa 105 Minuten | Recherche in drei Teilagenten, Stichprobe der Belege durch den Lauf |

## 1. Umgesetzt

| ID | Ergebnis | Pfad | Prüfumfang |
|---|---|---|---|
| MA-ELLEBACHWINKEL-BAUSTART-04122026 | „Baustart am Ellebachwinkel in Merzenich: Erste vier Häuser auf dem alten Sportplatz“ | `inhalte/meldungen/2026-12-11-recherche-claude-nachmittags.json` → `/rathaus/merzenich-ellebachwinkel-baustart-erste-vier-einfamilienhaeuser-alter-sportplatz-c8/` | Gemeindebeitrag Heimat-Info 04.12., Pressemitteilung Spatenstich 2024, Infoseite C8; Widersprüche (Bauträger, Grundstücksgrößen) offen benannt |
| MA-BUERGERBUS-02122026 | „Neuer Bürgerbus für Merzenicher Vereine: Vermietung voraussichtlich ab Anfang 2027“ | dto. → `/vereine/merzenich-neuer-buergerbus-vereine-folierung-vermietung-anfang-2027/` | Gemeindebeitrag 02.12., Bürgerbus-Infoseite 2022, Sponsorenseite 2018, Umsatzsteuer-Aufstellung RIS; Sitzplatzangaben offen benannt |
| MA-KREISUMLAGE-M160-04122026 | „Kreisumlage: Merzenichs Bürgermeister und Amtskollegen verweigern dem Kreis Düren das Benehmen“ | dto. → `/rathaus/merzenich-kreisumlage-2027-2028-buergermeister-verweigern-benehmen-kreis-dueren/` | M160/2026, Kreisbrief 28.09. (Scan, vier Seiten gelesen), beide Stellungnahmen der Bürgermeister, Vorlage 132/2026; Planwerte als Planstände, abweichende Sätze offen benannt |
| MA-PR-BAHNHOF-M157-03122026 | „S-Bahnhof Merzenich: Parkgebühren am P+R-Platz wären laut Verwaltung jetzt erlaubt“ | dto. → `/rathaus/s-bahnhof-merzenich-p-r-anlage-parkgebuehren-zweckbindung-go-rheinland-m157-2026/` | M157/2026 1. Nachtrag, Förderrichtlinie go.Rheinland Nr. 1.5.2.1; als Darstellung der Verwaltung gekennzeichnet, keine Gebühr behauptet |
| MA-EHRENAMTSFEST-2026-2811 | „Ehrenamtsfest in Merzenich: Heimatpreis geht an die KG Mir hahle Poohl Golzheim“ | dto. → `/vereine/ehrenamtsfest-merzenich-2026-heimatpreis-kg-golzheim-tennis-ehrennadeln/` | Pressemitteilung der Gemeinde, Gemeindebeitrag und Tennisbericht in Heimat-Info; nur Vereinsfunktionen, keine Privatpersonen |
| Wochenvorschau | „Merzenich vom 14. bis 20. Dezember: Weihnachtsfenster am Rathaus, Funky Monkeys in der Weinberghalle“ | dto. → `/leben/merzenich-14-bis-20-dezember-2026-weihnachtsfenster-rathaus-funky-monkeys-weinberghalle/` | Heimat-Info-Kalender und Detailseiten, Gemeindebeitrag Adventskalender, Amtsblatt 11/2026, KOMM Düren, Ratsinfo |
| MA-KORR-GLUEH-NACHBERICHT-2911 | Absatz 2 neu: Ortsfolge als Ankündigung, abweichende Ortsangaben von Amtsblatt/Kulturkalender (Lindenplatz) und Gemeindeeinladung (Bürgerhausvorplatz) genannt, Korrekturvermerk | `inhalte/meldungen/2026-11-28-recherche-claude-einsendung-gluehweinabend.json` | Amtsblatt 12 S. 17, Kulturkalender, Heimat-Info 26.11. |

Quellenausnahmen: P+R mit zwei Quellen (offizielle Quelle trägt die Kurzmeldung, SCHREIBREGELN Abschnitt 0).

## 2. Sofort sichtbar

Korrektur im Glühwein-Nachbericht (siehe oben), erscheint mit dem nächsten Abgleich.

## 3. Bewusst nicht umgesetzt

- MA-AMTSBLATT13-FRIST-08122026: kein Nachrichtenwert mehr, Frist abgelaufen (T2 bleibt).
- MA-GHV-CONTAINER-GRAFFITI-10122026: Projekt und Förderung nicht bestätigt (T2).
- MA-BAHN-HORREM-SIGNAL-10122026, Wetter- und Glättekarten: abgelaufen bzw. ohne örtliche Bestätigung.
- MA-ABGABEN-2027 (Summenkorrektur Hundesteuer) und Ratsergebnisse vom 03.12.: Niederschrift noch nicht gelesen; nächster Lauf.
- Offene Korrekturen MA-KORR-GIRB-SCHLICH-AUSFALL-2711 und MA-KORR-MALWETTBEWERB-BILDBESCHREIBUNG-1411: nächster Lauf (Bildbeschreibung braucht Backend-Zugang).

## 4. Quellen dieses Laufs

| Quelle | Weg | Ergebnis |
|---|---|---|
| Rohdaten `imports/quellen/` | Stand Quellen-Abruf 10.12. abends | nicht neu ausgewertet, Themen aus den Dossiers |
| Polizei Düren RSS | über ChatGPT-Dossier 11.12. mittags | keine Meldung mit Merzenich-Bezug |
| Kreis Düren Presse | Kreisbrief über RIS | Kreisumlage |
| Heimat-Info | Beiträge und Veranstaltungskalender direkt (Playwright) | Ellebachwinkel, Bürgerbus, Ehrenamtsfest, Termine 14.–20.12. |
| Ratsinformationssystem | Vorlagen M157, M160, 132/2026, Sitzungskalender | P+R, Kreisumlage; keine Sitzung 14.–20.12. |
| Feuerwehr | Automatik, Einsätze 150 und 151 bereits online | nichts Neues |
| gemeinde-merzenich.de | Playwright (curl erhält 428) | Pressemitteilung Ehrenamtsfest, Infoseiten C8 und Bürgerbus |

Sperren und Umwege: gemeinde-merzenich.de antwortet curl mit 428, Abruf per Browser.

## 5. Sport

Unverändert.

## 6. Kalenderpflege

Arbeitsliste `node qa/redaktion-lauf.mjs --kalender` (20 Termine bis 09.02.2027). Heimat-Info-Veranstaltungskalender der Gemeinde am 11.12. vollständig gelesen; die Termine der Wochenvorschau an ihren Detailseiten bestätigt.

| Termin | Slug | Aktion | Quelle | Stand |
|---|---|---|---|---|
| Weihnachtsfenster am Rathaus, 15.12. 18 Uhr | weihnachtsfenster-lebendiger-adventskalender-rathaus-merzenich-2026-12-15 | bestätigt | https://www.heimat-info.de/beitraege/8819ff5f-1a4b-4d2a-a123-dce7be60f55f | 2026-12-11 |
| Skatrunde, 16.12. 9 Uhr | maennergruppe-skatrunde-fuer-senioren-merzenich-2026-12-16 | bestätigt | https://www.heimat-info.de/veranstaltungen/64f218bc-fc04-44aa-b333-2284658cc951 | 2026-12-11 |
| Frühstückstreff, 16.12. 9 Uhr | fruehstuecks-und-spieletreff-fuer-senior-innen-merzenich-2026-12-16 | bestätigt | https://www.heimat-info.de/veranstaltungen/1e7ef287-4294-47cc-9365-72b1c4876a98 | 2026-12-11 |
| Workshops Weinberghalle, 19.12. 16 Uhr | breakdance-workshop-funky-monkeys-weinberghalle-2026-12-19 | bestätigt | https://www.gemeinde-merzenich.de/bindata/amtsblatt-2026/Merzenich_11_2026-web.pdf#page=35 | 2026-12-11 |
| „XMAS FUN“, 20.12. 16 Uhr | funky-monkeys-xmas-fun-weinberghalle-2026-12-20 | bestätigt | https://www.gemeinde-merzenich.de/bindata/amtsblatt-2026/Merzenich_11_2026-web.pdf#page=35 | 2026-12-11 |

Offene Hinweise: AWO-Weihnachtsfeier 11.12., Kindergottesdienst und Friedenslicht 13.12., Seniorentermine 23.12. in diesem Lauf nicht erneut an der Quelle geprüft (nächster Lauf).

## 7. QA, Commit, Abgleich

Commits `4689b95` (Inhalte) und der folgende Dokumentationscommit. Konflikte: keine. Abgleich: Anstoß `angestossen: true`. Live-Nachweis im nächsten Schritt.

## 8. Bildprüfung

| Meldung | Bildklasse | Motiv | Foto | Lizenz | passt, weil |
|---|---|---|---|---|---|
| merzenich-ellebachwinkel-baustart-erste-vier-einfamilienhaeuser-alter-sportplatz-c8 | rathaus.rat | rathaus-merzenich | Gemeinde: Rathaus Merzenich, Vorplatz mit Fahnen | Gemeindebild | Vorhaben der Gemeinde, kein Baustellenfoto im Pool; Rathaus als Absender |
| merzenich-neuer-buergerbus-vereine-folierung-vermietung-anfang-2027 | rathaus.rat | rathaus-merzenich | Gemeinde: Rathaus Merzenich, Vorplatz mit Fahnen | Gemeindebild | Angebot der Gemeindeverwaltung; kein freies Foto des Busses |
| merzenich-kreisumlage-2027-2028-buergermeister-verweigern-benehmen-kreis-dueren | rathaus.rat | rathaus-merzenich | Gemeinde: Rathaus Merzenich, Eingang | Gemeindebild | Gemeindefinanzen, Rathaus als Ort der Verwaltung |
| s-bahnhof-merzenich-p-r-anlage-parkgebuehren-zweckbindung-go-rheinland-m157-2026 | verkehr.bahn | s-bahn | 423194 Porz-Wahn Nah.jpg | CC BY 2.5 | S-Bahn der Linie, Symbolbild für den Bahnhof |
| ehrenamtsfest-merzenich-2026-heimatpreis-kg-golzheim-tennis-ehrennadeln | leben.veranstaltung | seminarraum | 2006-02-06 Kloster Walberberg CRW 8776.jpg | CC BY-SA 3.0 de | Saal für eine Feier; kein Foto vom Fest verfügbar |
| merzenich-14-bis-20-dezember-2026-weihnachtsfenster-rathaus-funky-monkeys-weinberghalle | leben.brauchtum.advent | adventsmarkt | Schloss Merode Weihnachtsmarkt.jpg | CC BY-SA 4.0 | Adventszeit, Symbolbild |

Neu importierte Fotos: keine.

## 8a. Prüfung und Eigenformulierung

| Meldung | Wörter | Quellen | Aussagen im Prüfprotokoll (offiziell / Selbstauskunft) | Eigenformulierung |
|---|---:|---:|---|---|
| Ellebachwinkel | 361 | 3 | 4 (3 / 1) | 0 Fehler |
| Bürgerbus | 326 | 4 | 5 (4 / 1) | 0 Fehler |
| Kreisumlage | 353 | 5 | 7 (7 / 0) | 0 Fehler |
| P+R Bahnhof | 349 | 2 | 6 (6 / 0) | 0 Fehler, eine Passage umformuliert |
| Ehrenamtsfest | 355 | 4 | 6 (4 / 2) | 0 Fehler, Kategoriennamen als Zitat |
| Wochenvorschau | 805 (QA) | 10 | 7 (2 / 5) | 0 Fehler |
