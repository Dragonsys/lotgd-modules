# Equipment Buff Helper

`improbable-island/modules/eqbuffhelper.php` · **Category:** Improbable · **Version:** 2008-08-25 · **Author:** Dan Hall
**Requires:** mysticalshop (Equipment Shop, not in this repo)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Applies a permanent self-damage buff to players who wield two joke weapons from the Equipment Shop (item 80, Chainsaw-Chuks; items 86/87, SpiderKitty Launcher), and removes it otherwise. Only meaningful with the Island's Equipment Shop item ids.

## What it does
- In the forest, the village and at each new day it reads the `weaponid` pref of `mysticalshop`:
  - id 80: buff "Chainsaw-Chuk Fail", permanent, 6 minions each hitting the player for 0–20.
  - id 86 or 87: buff "SpiderKitty Launcher Fail", permanent, 10 minions each hitting the player for 0–20.
  - any other weapon (or none): strips both buffs.

## Settings
None.

## Player preferences
None.

## Hooks
- `forest`, `village`, `newday`: apply or strip the buffs.

## Database & files
None.

## Notes
- Item ids are hard-coded; on another server ids 80/86/87 will be different items.
- `eqbuffhelper_applyorstrip()` returns an undefined `$args` (harmless).
- Works on stock core with mysticalshop installed, given matching item ids.
