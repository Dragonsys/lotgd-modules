# Poke

`poke.php` · **Category:** General · **Version:** 1.0.1 · **Author:** Josh Elwell - Sanctum, from an idea by Eragonlive.com

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a "Poke User" link to other players' bios. It opens a page that asks "Do you want to poke ...?"; confirming sends the
player a mail "You have been poked by ...". A player can poke a limited number of players a day, cannot poke the same person
again while they are among the last ones poked, and the bio can show how many times a player has been poked.

## Installing on Resurrection
1. Copy `poke.php` into the game's `modules/` folder. Copy the `assets/poke` folder into the game's `assets/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `poke` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'poke'` to `resurrection_bundled_modules()` and
   `'poke' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxpokes | Max pokes a day (0 to 50; 0 switches poking off) | 5 |
| timespoked | Show how many times the player has been poked in the bio | 1 |

Player preferences, kept by the module: `poked` (pokes made today), `pokinghistory` (shown only), `beenpoked` (times poked).

## Changes from the original
- Version raised from 0.10 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/poke/poke.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard and removed the closing `?>`.
- The poke is a POST form with the game's tokens; opening the link only shows the question. A form sent twice or made by hand
  is refused, and the checks are made again inside the one transaction that sends the mail and updates the counts.
- The player must be a whole number that names a player who exists and whose account is not locked (the original did not
  check that the account exists). A bad value gets a refusal page, never an error.
- A poke counts against the game's mail sending limit, and a full mailbox of the target takes no more; the player is told why.
- The link is not shown on a player's own bio, to visitors, or when `maxpokes` is 0, and it sits under an "Actions" heading.
- The return link is checked by the game (an outside address is not followed).
- The line the original added to the news when a player poked themselves is gone (it let anyone fill the news). Poking yourself is just refused.
- `maxpokes` is limited (`int,0,50`). The history is read safely: a damaged value counts as an empty history, and no objects are loaded from it.
- The module has its own banner picture (`assets/poke/scene.webp`), shown above the poke page through the game's `scene` hook
  (Resurrection Enhanced 1.8.0 or later). The picture shipped is a placeholder copy of another module's banner until I generate this module's own.

## Limits on Resurrection
- The game has no ignore or block feature, so a poke cannot be blocked by the target other than by a full mailbox.
- The banner needs the game's `scene` hook with the `file` key (Resurrection Enhanced 1.8.0 or later).

## Original
The unconverted module and its documentation: [`classic-lotgd/poke.php`](../../classic-lotgd/poke.php),
[`docs/modules/poke.md`](../../docs/modules/poke.md).
