# Aravis' Talismans

`classic-lotgd/abc.php` · **Category:** Village · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** None
**Source:** abc.zip from dragonprime-reborn.ca

## Summary
A village shop that sells a one-use Talisman for favor. When the player dies, the Talisman can bring them straight back with a new day instead of going to the Shades.

## What it does
- **Village nav** "Aravis' Talismans" (fight nav section) in the `abcloc` village, for players with at least `mindk` dragon kills.
- **Buy a Talisman:** costs `favor` favor (default 100). A player can hold only one at a time.
- **On death** (battle-defeat) while holding a Talisman: the Shades and News links are blocked and replaced with "Continue" to the Talisman page. PvP deaths count only if `pvp` is on. Deaths in the Battle Arena module are ignored.
- **Talisman page:** roll 1–100 against `max` (default 5% malfunction).
  - Success: the Talisman is used up and the player gets "Continue" to `newday.php?resurrection=true` (a resurrection new day).
  - Malfunction: the Talisman is used up and the player stays dead.

## Settings
| Setting | Description | Default |
|---|---|---|
| favor | Favor cost of a Talisman | 100 |
| max | Chance (%) that a Talisman malfunctions (0–10) | 5 |
| tloss | Turns lost on Talisman resurrection (1–10) | 6 |
| pvp | Does a Talisman work after a PvP death? | Yes |
| mindk | Minimum DKs before the shop appears | 0 |
| abcloc | Where Aravis is | capital village |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| has | Player owns a Talisman | 0 |

## Hooks
- `changesetting`: moves `abcloc` when the village is renamed.
- `village`: shop nav.
- `battle-defeat`: replaces the death navs with the Talisman link.

## Database & files
None.

## Notes
- `tloss` is never used, so a resurrection costs no turns beyond what the core resurrection new day does.
- On a malfunction, the page blocks `village.php` and adds no Shades link, so the dead player has no nav out. Players can get stuck there.
- `op=res` never checks that the player is dead or owns a Talisman; it trusts that only the right links are offered.
