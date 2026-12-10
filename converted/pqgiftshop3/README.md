# PQ Gift Shop 3

`pqgiftshop3.php` · **Category:** PQcomp · **Version:** 3.0.1 · **Author:** Lonny Luberts

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A village gift shop (themed as gifts for "Fellow Warriors") where a player buys one of twelve gifts for another
player. The player picks a gift they can afford, searches for the recipient by name, picks them from the list and
writes an optional note; the price is paid in gold and the recipient gets a "You have recieved a gift!" mail with the
gift and the note (worded as the card's text when the gift's name contains "card"). No daily limit.

## Installing on Resurrection
1. Copy `pqgiftshop3.php` into the game's `modules/` folder, and `lib/pqgiftshop.php` into `modules/lib/` (the
   original keeps its page code in the shared `modules/lib/pqgiftshop.php`; the layout is kept). This converted
   `lib/pqgiftshop.php` replaces the original shared file; the other PQ gift shops (`pqgiftshop`, `pqgiftshop2`) that
   include it would need the same conversion.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `pqgiftshop3` 3.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'pqgiftshop3'` to `resurrection_bundled_modules()` and
   `'pqgiftshop3' => '3.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| gsloc | Where does the Gift Shop appear (village name) | string | the server's village name |
| gsowner | Gift Shop Clerk Name | text | Moejo |
| gsheshe | Gift Shop Owner Sex (pronoun in the text) | text | he |
| special | Shop Specialty | text | Fellow Warriors |
| gift1 / gift1price … gift12 / gift12price | Each gift and its gold price | text / int | Piece of Petrified Pony Dung / 0 … Stained Glass Pentacle / 3000 |

## Changes from the original
- Version raised from 2.22 to 3.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 3.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/pqgiftshop3/pqgiftshop3.zip>). Nothing else changed from the tested 3.0.
- Replaced the short open tag `<?` with `<?php`, added the entry guard to both PHP files and removed their closing `?>`.
- `gsloc` was a `location` setting, a type Resurrection refuses (the module could not be configured); it is now a
  `string` holding the village name, with the same default.
- **Sending a gift is a POST.** 1.1.2 took the gold and sent the mail on the note form's submit with no token. The note
  form is now the game's protected form with a one-use action token (`resurrection_content_form()`); the send checks it
  (`resurrection_consume_action()`), and the gold and the mail are one transaction (`resurrection_player_mutation()`,
  the mail's notice sent after it commits, as the bank's transfer mail is). A repeated or stale form is refused and
  nothing changes.
- **The gift's name and price are no longer in the address.** 1.1.2 carried them in the links (`op2=<name>&price=<n>`,
  unencoded, so names with quotes or `&` broke the links; doc's Notes). The address now carries the gift's number
  (1-12), and the name and price are read from the settings.
- The price is checked against the player's gold when the gift is sent (1.1.2 relied on the list showing only
  affordable gifts); without enough gold the gift is not sent and nothing changes.
- The recipient is checked when the note form is shown and again inside the send (it must exist and not be the buyer).
- The recipient search is a POST with the form token (`resurrection_csrf_field()` / `resurrection_require_post()`); its
  SQL now binds the name pattern and the buyer's id (1.1.2 pasted them into the SQL). The pattern is the same: the typed
  letters with `%` between each. A GET of the search address shows the search form again.
- Refusals (unknown step, unknown gift, missing recipient, note too long for the game's mail, not enough gold, the
  send address opened without its form) answer in the game's frame with "Return to the Gift Shop" and change nothing.
- The gift links lost their inline `style` span (the colour is now the `` `3 `` colour code); each link is escaped and
  registered with `addnav('')` as before. The forms got labels and `class="button"`; the table lost its presentational
  attributes.
- Gift prices and gold are compared as integers; request values are cast before use; the posted name and note are read
  with defaults.
- Loads `lib/player_mutation.php`, `lib/content_editor.php` and `lib/systemmail.php` itself.

## Limits on Resurrection
- Text spellings of the original ("recieved", "You gift of a ...", "No on matching ...") are kept.
- No daily limit, as in the original.

## Original
The unconverted module and its documentation: [`modules/pqgiftshop3.php`](../../modules/pqgiftshop3.php),
[`modules/lib/pqgiftshop.php`](../../modules/lib/pqgiftshop.php),
[`docs/modules/pqgiftshop3.md`](../../docs/modules/pqgiftshop3.md).
