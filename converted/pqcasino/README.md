# Casino

`pqcasino.php` · **Category:** PQcomp · **Version:** 3.0.1 · **Author:** Lonny Luberts

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A village casino with a chat area (commentary section `casino`) and a "High Card" table. At the table the player picks
one of four fixed bets (25/50/75/100 gold by default; a bet of 0 hides it); player and dealer each draw a card, the
higher card wins the bet, the lower loses it, and equal values are a push. It also fires its own `pqcasino` hook on the
lobby page so other casino game modules can add links there.

## Installing on Resurrection
1. Copy `pqcasino.php` into the game's `modules/` folder, and `lib/pqcasino.php` into `modules/lib/` (the original keeps
   its page code in `modules/lib/pqcasino.php`; the layout is kept).
2. Copy the 53 card images from `pqcasino/images/` into the game's own `images/` folder (the page shows
   `images/<card>of<suit>.gif`).
3. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `pqcasino` 3.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'pqcasino'` to `resurrection_bundled_modules()` and
   `'pqcasino' => '3.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
4. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| casinoloc | Where does the Casino appear (village name) | string | the server's village name |
| bet1 | Hi-Low bet amount 1 | int | 25 |
| bet2 | Hi-Low bet amount 2 | int | 50 |
| bet3 | Hi-Low bet amount 3 | int | 75 |
| bet4 | Hi-Low bet amount 4 | int | 100 |

## Changes from the original
- Version raised from 2.0 to 3.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 3.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/pqcasino/pqcasino.zip>). Nothing else changed from the tested 3.0.
- Added the entry guard to both PHP files and removed their closing `?>`.
- `casinoloc` was a `location` setting, a type Resurrection refuses (the module could not be configured); it is now a
  `string` holding the village name, with the same default.
- **Betting is a POST.** 1.1.2 offered the bets as links (`...&do=play&bet=N`) and changed the player's gold on the
  GET. The bets are now buttons in forms with the game's one-use action token (`resurrection_content_form()`); the
  draw and the gold change run in `resurrection_player_mutation()`. The bet is checked against the four offered
  amounts (1.1.2 relied on forced navigation for that). A bet larger than the player's gold is refused with the same
  message as before ("You do not have enough money to bet...") in the game's frame, with a link back to the table, and
  nothing changes. "Play Again" still leads back to the choice of bets.
- A loss keeps gold at 0 or more (gold is unsigned; the bet can never exceed the gold, so this does not change play).
- The `<marquee>` welcome banner used inline style, `<font>` colours and `onMouseover`/`onMouseout`, which the
  Content Security Policy refuses; it is now a centred line in colour codes with the same words.
- The card images get `alt` text; the credit link to pqcomp.com lost its inline style and its unclosed `<div>` is
  closed.
- `villagenav()` is now loaded with `require_once("lib/villagenav.php")` (the doc's Notes: the original relied on it
  being loaded already).
- `httpget()` values are cast to strings and the bet to an integer before use.

## Limits on Resurrection
- The credit link points to `http://www.pqcomp.com`, which may no longer exist. It is a plain link (nothing is loaded
  from it); remove it if you prefer.
- The `pqcasino` hook it fires for other casino games is the module's own; no Resurrection module adds to it.
- No daily play limit, as in the original.

## Original
The unconverted module and its documentation: [`modules/pqcasino.php`](../../modules/pqcasino.php),
[`modules/lib/pqcasino.php`](../../modules/lib/pqcasino.php), [`modules/pqcasino/`](../../modules/pqcasino/),
[`docs/modules/pqcasino.md`](../../docs/modules/pqcasino.md).
