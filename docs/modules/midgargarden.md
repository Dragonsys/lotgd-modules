# Garden of Honor

`classic-lotgd/midgargarden.php` · **Category:** Village · **Version:** 1.0 · **Author:** Gilwen
**Requires:** None
**Source:** gardenofhonor.zip from dragonprime-reborn.ca

## Summary
A small decorative village location with a commentary area for players to chat, plus a stone plaque honouring the village chief. Mostly flavour.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving the garden out of the conversion.

## What it does
- Adds "Garden of Honor" to the fight nav section of the village set in `midgargardenloc`.
- Pages: an entrance, the garden, the "white rock" (a fixed inscription that ends with the placeholder text "Enter name of village chief"), and the benches, which show a 30-line commentary section `midgargarden`.
- The readme (`modules/midgargarden/gardenofhonor.txt`) says admins are meant to edit the rock text to put their own name in, which requires editing the module source.

## Settings
| Setting | Description | Default |
|---|---|---|
| midgargardenloc | Where the gardens appear (label is in German) | game village name |

## Player preferences
None.

## Hooks
- `changesetting` – follows a village rename.
- `village` – adds the garden link.
- `newday` – registered but not handled.

Fires its own `midgargarden` hook on the benches page so other modules can add content.

## Database & files
Uses the core commentary table (section `midgargarden`). Readme in `modules/midgargarden/gardenofhonor.txt`.

## Notes
- The settings title and label are German with mis-encoded umlauts ("Midgar G�rten").
- The "download" field says `core_module`, though it is not a core module.
- Reads an undeclared pref `looktoday` that is never used. The commentary section is not registered with the `moderate` hook.
- `require_once("common.php")` at the top of a module file is unnecessary.
