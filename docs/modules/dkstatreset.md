# DK Stats Reset

`classic-lotgd/dkstatreset.php` · **Category:** Administrative · **Version:** 0.0.2 · **Author:** MarcTheSlayer
**Requires:** None
**Source:** dkstatreset_v0.0.2.zip from dragonprime-reborn.ca

## Summary
Lets the admin choose which character fields are kept instead of reset when a player kills the dragon (for example keep the mount or charm).

## Resurrection compatibility
**Not planned for conversion.** The game already decides what a dragon kill keeps and what it resets, so a second admin page for the same choice would only get in its way. I removed the converted copy.

## What it does
- On a dragon kill, each listed field set to "No" (do not reset) is marked to be preserved; fields set to "Yes" are reset as normal. The readme note says gold, gems and hitpoints are always reset by the core.

## Settings
| Setting | Description | Default |
|---|---|---|
| race | Reset race? | 1 |
| specialty | Reset specialty? | 1 |
| hashorse | Reset mount? | 0 |
| goldinbank | Reset gold in bank? | 1 |
| companions | Reset companions? | 1 |
| charm | Reset charm? | 0 |
| weapon | Reset weapon? | 1 |
| armor | Reset armour? | 1 |
| defense | Reset defence? | 1 |
| attack | Reset attack? | 1 |
| weaponvalue | Reset weapon value? | 1 |
| armorvalue | Reset armour value? | 1 |
| weapondmg | Reset weapon damage? | 1 |
| armordef | Reset armour defence? | 1 |
| soulpoints | Reset soulpoints? | 1 |
| gravefights | Reset torments? | 1 |
| deathpower | Reset favour? | 1 |
| resurrections | Reset resurrections? | 1 |

## Player preferences
None.

## Hooks
- `dk-preserve` – sets each field's preserve flag from the settings.

## Database & files
None.

## Notes
- It also sets the flag for fields set to "Yes", so it can override another module that wanted to preserve one of these fields.
