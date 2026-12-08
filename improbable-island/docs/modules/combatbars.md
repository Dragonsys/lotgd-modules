# Combat Bars

`improbable-island/modules/combatbars.php` · **Category:** General · **Version:** 2008-08-13 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Shows graphical health bars for the player, companions and enemies during combat, with the hitpoint number drawn as "nixie tube" digit images.

## What it does
- During battle, adds an empty `combatbars` placeholder.
- At the end of every page, fills that placeholder by JavaScript with one bar per combatant: a red/green bar image offset by the hitpoint percentage, the number (or "K.O."), the nixie digits and the name. Enemies with `hidehitpoints` get a "???" bar.
- All bars are scaled against the **player's** maximum hitpoints, so companions and enemies stronger than the player show over-full or odd bars.

## Settings
None.

## Player preferences
None.

## Hooks
- `battle` – prints the placeholder div.
- `endofpage` – builds the bars (runs on every page, not only in battle).

## Database & files
- Bundled: `modules/combatbars/lifebar-bottom.png`, `modules/combatbars/lifebar-top.png` (referenced as `/modules/combatbars/...`, so the game must be at the web root).
- Not bundled: nixie digit images `images/numbers/nixies/2/nixie_<0-9|blank>.png`, and `images/numbers/*.png` for the unused `combatbars_hitpoints()` function.

## Notes
- The `endofpage` code runs on every page; on pages without a battle the script refers to a missing element (JavaScript error) and loops over the `$enemies` global, which may be unset (PHP warning).
- Uses only the `battle` and `endofpage` hooks and the `$enemies`/`$companions` globals, which modules in the main collection also use, so it could run on a stock 1.1.x server once the nixie images are supplied (or the call switched to plain numbers).
- Defines a global function `nixienumbers()` without the module prefix, which may clash with other code defining the same name.
- Names are passed through `appoencode` and `addslashes` into a JavaScript string; a name containing a newline or `</script>` would break the script.
