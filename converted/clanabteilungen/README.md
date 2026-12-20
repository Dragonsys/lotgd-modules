# Clan Departments

`clanabteilungen.php` · **Category:** Clan · **Version:** 2.0.1 · **Author:** Arvex

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds two rooms to the clan hall for every clan member (not applicants), reached from the clan page:
- the **Suggestion Room**: a comment board where the members of a clan leave suggestions for their leaders (each clan has its own board);
- the **Vault Cellar**: a dwarf treasurer looks after gold a player locks away for good in a private treasure chamber. When the savings reach the goal (a setting) the player gets +1 attack and +1 defense
  (at level 1 the reward is paid at the next new day instead, as the original did after a dragon kill). Once a day a player can also examine a recess in the wall, which does something good or bad to the player (one try in ten kills).

The module was translated from German. The original's German support notes carry personal e-mail addresses, so they are not staged.

## Installing on Resurrection
1. Unzip `clanabteilungen.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `clanabteilungen.php` in `modules/`, its banner and `LICENSE` in `assets/clanabteilungen/` and this README in
   `docs/clanabteilungen/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `clanabteilungen` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'clanabteilungen'` to `resurrection_bundled_modules()` and
   `'clanabteilungen' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| schatzmeister | The treasurer's name (text) | Wiggl |
| schatzgroesse | The savings goal that earns the reward (range 1,000,000 to 5,000,000, step 250,000) | 2,500,000 |

| Player preference | Description | Default |
|---|---|---|
| schatzmenge | Gold the player has locked away so far | 0 |
| sparungen | How many times the player reached the goal | 0 |
| bonus | Whether the level 1 reward was already paid since the last dragon kill | 0 |
| vertiefung | Whether the player examined the recess today | 0 |

## Changes from the original
- Version raised from 1.00 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/clanabteilungen/clanabteilungen.zip>). Nothing else changed from the tested 2.0.
- Version raised from 1.00 to 2.0 when it is shipped, the download link blanked, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`. The twelve small files of the original's `modules/arvex/clanabteilungen/` folder are merged into the one module file, as with the other converted modules.
- **Translated from German into English:** all text, links, headings and setting labels. The file is saved as UTF-8 (the original was Latin-1). The module keeps its name; "Dukaten" is called gold, the game's money.
- The setting `schatzgröße` (with an umlaut in its key) is called `schatzgroesse`. The setting key is saved ASCII-only; a game that had the old key set must set the value again.
- **Members only, checked on every page and again inside every change:** a player must be in a clan with the rank of member or higher and alive (the original let anyone who knew the link in, applicants and players without a clan too, and the dead).
- **Each clan has its own suggestion board** (`clansug-<clan number>`, shown to moderators with the clan's name). The original gave all clans one board shared by everybody, under a section name the game now refuses (it has spaces).
- **Everything that changes the player is a form with a one-time token,** never a link, and is done in one locked step: depositing gold, the recess, and the treasurer's punishment for coming without gold.
  The original deposited all the gold in the player's hand by a plain link, so reloading or replaying it, or two tabs, could be used again and again. Depositing now asks first on a page of its own, because the gold can never be taken out again.
  Gold above the goal is still lost, as in the original, and the page says so.
- The recess is checked again inside the locked step, so it works once a day; a game day that is due is taken first. The "used today" mark stays through the god of the dead's early resurrection, which is not a new day.
- Bugs fixed in the recess and the punishment: `=` where `==` was meant (the original healed the player before it checked for full health, and set charm instead of comparing); missing `break` lines that let one result run into the next (the original gave a forest fight together with the charm result);
  the bank loss was printed before it was worked out and could go negative; experience, charm and gold can no longer go below zero (the game's columns are unsigned). The death result uses the game's death note and the news line is written in English.
- The reward for the savings goal at level 1 was granted twice in the original (once at once, once at the next new day); it is granted once.
- The `dragonkill` hook names the module when it clears the bonus mark (the original left the module name out, so it cleared nothing).
- `footer-clan` shows the links only to members.
- The Vault Cellar pages show a banner picture (`assets/clanabteilungen/scene.webp`) through the game's `scene` hook (Resurrection Enhanced 1.8.0 or later). The Suggestion Room has none.

## Limits on Resurrection
- The banner needs the game's `scene` hook with the `file` key (Resurrection Enhanced 1.8.0 or later).
- The suggestion board is for reading and posting by members only; the clan leaders have no extra tools on it (the moderators of the game can remove posts through the usual comment moderation).
- Gold locked in the chamber cannot be taken out again, and is not counted anywhere else (for instance on the bank page).
- A clan that is deleted leaves its suggestion board behind in the comments; it shows to moderators as "a clan that no longer exists".

## Original
The unconverted module and its documentation: [`classic-lotgd/clanabteilungen.php`](../../classic-lotgd/clanabteilungen.php),
[`docs/modules/clanabteilungen.md`](../../docs/modules/clanabteilungen.md).
