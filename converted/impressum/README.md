# Legal Notice (Impressum)

`impressum.php` · **Category:** Informative · **Version:** 2.0.1 · **Author:** Arvex

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a **Legal Notice** link to the login page. It opens a page anyone can read without signing in, showing the
server operator's name, address and contact details, an optional second responsible person, the person responsible
for the content and an optional disclaimer. Every detail is a module setting. The module was written for the German
"Impressum" (the legal notice German law requires on a website); the text was translated from German.

## Installing on Resurrection
1. Copy `impressum.php` and the `impressum/` folder into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `impressum` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'impressum'` to `resurrection_bundled_modules()` and
   `'impressum' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it, and fill in
   its settings.

## Settings
| Setting | Description | Default |
|---|---|---|
| vorname / nachname | Operator's first / last name | (empty) |
| straße / hausnr | Street / house number | (empty) |
| plz / wohnort | Postcode / town or city | (empty) |
| teleanz | Show the operator's phone number (bool) | 0 |
| tele | Operator's phone number, shown as written: include the country code (text) | (empty) |
| email | Operator's email address | (empty) |
| icqanz | Show the ICQ number (bool) | 1 |
| icq | ICQ number (text) | (empty) |
| pseu | Operator's pseudonym | (empty) |
| mivorhanden | Is there a second responsible person? (bool) | 1 |
| mivorname / minachname | Second person's first / last name | (empty) |
| mistraße / mihausnr / miplz / miwohnort | Second person's street, house number, postcode, town or city | (empty) |
| miemail | Second person's email address | (empty) |
| verantwortlich | Heading above the person responsible for the content (new) | Responsible for the content: |
| yor | Show a disclaimer? (bool) | 1 |
| haftung | Disclaimer, colour codes allowed (textarea) | Disclaimer: Despite careful checks of the content we accept no liability for texts written by other players. The operators of linked sites are solely responsible for their content. |

No player preferences. Everything entered here is public: anyone who opens the page sees it.

## Changes from the original
- Version raised from 1.02 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/impressum/impressum.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- Translated every visible text into plain English: the module name ("Impressum" is now "Legal Notice"), the
  category ("Informativ" is now "Informative"), the link on the login page, the page title and headings, the nav
  labels, the setting labels and notes, and the default disclaimer. The setting keys are unchanged (`vorname`,
  `straße`, `haftung` and the rest). The file is saved as UTF-8 (the original was Latin-1), so the two keys with "ß"
  (`straße`, `mistraße`) are now stored with their UTF-8 bytes.
- The page code the original included from `modules/arvex/impressum/impressum_run.php` is now the function
  `impressum_page()` in `impressum.php`. That folder lay outside the module's own folder and would have needed its own
  entry guard; the module is now one file plus its version history.
- The line "Impressum gemäß TDG; inhaltlich Verantwortlicher gemäß § 10 Absatz 3 MDStV" cited two German laws that
  were repealed in 2007 (TDG and MDStV). It is now the new text setting `verantwortlich`, "Responsible for the
  content:" by default, so a host can name the law that applies to them.
- The phone number was an `int` setting printed after a fixed German "+49 " (the note asked for the number without
  the leading zero). It is now a `text` setting shown exactly as written, so any country's number fits and a leading
  "+" or zero is kept. An empty default is not a valid `int` on Resurrection either. The ICQ number is a `text`
  setting for the same reason.
- Every operator detail is shown as plain text: colour and format codes are taken out (`full_sanitize()`), and
  `output()` escapes any HTML. The disclaimer keeps its colour codes, as before, with HTML escaped.
- Settings are read with the module named (`get_module_setting($name, "impressum")`), and the bool settings are
  compared as integers.
- The note "Die Vorwahl ohne führende Null angeben" (enter the area code without the leading zero) was dropped; the
  phone setting's own label now says how to enter the number.
- The version history (`impressum/arvex/impressum/Impressum_versionhistory.txt`) is kept in German, re-saved as UTF-8.

## Limits on Resurrection
- The `index` hook fires on Resurrection's login page (`home.php`), under the cards, where the page shows its links as
  a row; the Legal Notice link shows there. The page itself opens for visitors who are not signed in
  (`allowanonymous`); it changes nothing, so it needs no POST form. A signed-in player has no link to it.
- The page links back to the login page, and, when they are active, to the `rassenbesch` (race list) and `rules`
  modules. Neither is part of Resurrection; without them the links do not show.
- ICQ was shut down in 2024; the ICQ line still shows by default (`icqanz` is 1, as in the original). Set it to 0 to
  hide it.
- Empty settings still print their labels (for example "Pseudonym:" with nothing after it), as in the original.
- Whether a legal notice is required, and what it must contain, depends on the host's country; the module only shows
  what is entered.

## Original
The unconverted module and its documentation: [`classic-lotgd/impressum.php`](../../classic-lotgd/impressum.php),
[`classic-lotgd/impressum/`](../../classic-lotgd/impressum/), [`classic-lotgd/arvex/impressum/`](../../classic-lotgd/arvex/impressum/),
[`docs/modules/impressum.md`](../../docs/modules/impressum.md).
