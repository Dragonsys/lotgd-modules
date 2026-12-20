# River of Souls

`styx.php` · **Category:** Graveyard Specials · **Version:** 2.0.1 · **Author:** A. Rauch (anpera)

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A special event in the Land of the Shades. While searching the graveyard a dead player can find the River of Souls and:
- try to **escape from death**: one try in four works, and the player returns to the village alive with 1 hit point, in a bad mood, and 2 forest fights short;
- **explore** the place: nothing, a way to **haunt** the world of the living (a chat in a public place, paid with 1 favor for each page), or the dead merchant Hatetepe, who sells one grave fight for 1 gem,
  three grave fights for 5 gems, 10 favor for 2 gems, and 1 gem for 5 favor.

Other modules can add links to Hatetepe's stall through the `styx` hook.
The module was translated from German. The original's German support notes carry personal e-mail addresses, so they are not staged.

## Installing on Resurrection
1. Unzip `styx.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `styx.php` in
   `modules/` and this README in `docs/styx/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `styx` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'styx'` to `resurrection_bundled_modules()` and
   `'styx' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None. The event appears only while the game's graveyard special chance setting ("gravechance") is above 0, as for every graveyard event.

## Changes from the original
- Version raised from 25082004 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/styx/styx.zip>). Nothing else changed from the tested 2.0.
- Version raised from 25082004 (the original "25082004ger" is one character too long for the game's module table, which keeps 10) to 2.0 when it is shipped, the download link blanked, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`; removed the debug message and the install step that wrote English translations into the translation table (it used `each()`, which PHP no longer has), and the uninstall step that deleted them.
- **Translated from German into English:** all text, the links and the news line, now written in English in the code (no translation rows are needed). The module keeps its name. The file is saved as UTF-8 (the original was Latin-1).
- The original's `op=download` page that printed the module's own source is removed.
- **Escaping from death** now costs one grave fight for every try (the original cost none), and a soul with no grave fights left cannot get away (as in the original). A new day that is due is taken first, and the player's companions come back with the living.
  The escape is not the god's resurrection: it costs no favor and does not count as one of the player's resurrections.
- **Haunting** can reach only the game's public places (village, inn, grassy field, gardens). The original picked any chat section of the game at random, which showed clan halls and other private chats to the dead.
- Hatetepe's trades check the player's gems and favor again when the link is used, and only work from his stall. The original did not check, so a forged or replayed link could take gems or favor below zero, or give the goods without a stall.
- The call to `checkday()` and the schema override inside the event are gone (the game handles both); a living player who somehow reaches the event is sent to the village.
- The `styx` hook for other modules is kept.

## Limits on Resurrection
- The event shows only while graveyard events are on (the "gravechance" setting is above 0).
- Finding the River costs no grave fight; only an escape try does.
- Hatetepe's links, like every graveyard event link, are ordinary links of the game's graveyard page; a replayed link finds the event already over and changes nothing.

## Original
The unconverted module and its documentation: [`classic-lotgd/styx.php`](../../classic-lotgd/styx.php),
[`docs/modules/styx.md`](../../docs/modules/styx.md).
