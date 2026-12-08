# Pub Jokes

`improbable-island/modules/pubjokes.php` · **Category:** Inn Specials · **Version:** 1.0 · **Author:** Dan Hall (CavemanJoe)
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
An inn random event that shows one of eight old "a man walks into a bar" jokes featuring the barkeep. Pure flavour text with no game effect, and stock-compatible.

## What it does
- When the inn event fires, one of eight jokes is picked at random (frog, duck, Midget, bartender Mick, SpiderKitty, horse, barred man, giraffe). The barkeep's name comes from the core `barkeep` setting.
- No choices, costs or rewards.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `inn` – shows a joke.

## Database & files
None.

## Notes
- The event chance is registered as `require_once("modules/pubjokes.php"); 100;` with no `return`. On stock core the chance string is evaluated and returns nothing, so the event chance is effectively 0 and the jokes never appear. Re-register it with `"return 100;"` to make it work.
