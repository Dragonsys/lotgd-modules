# Egg Hunt

`classic-lotgd/egghunt.php` · **Category:** Village · **Version:** 0.8 · **Author:** Catscradler
**Requires:** None (optional: dag, darkhorse)
**Source:** egghunt.zip from dragonprime-reborn.ca

## Summary
A one-time scavenger hunt: players sign up at a village booth, then find up to 11 coloured eggs hidden around the game and cash them in for a share of a gold and gem prize. Works on its own; Dag Durnick and the Dark Horse Tavern add one extra egg each.

## Resurrection compatibility
**Not planned for conversion.** I decided against offering holiday and seasonal modules on Resurrection Enhanced, and this egg hunt is one of them.

## What it does
- **Booth**: "The Egg Hunt" under the market nav in the `egghuntloc` village. Players join (random scoresheet number), view progress, or end the hunt.
- **Eggs** (only while hunting):
  - Red – open the game settings page linked from the Daily News (`showsettings`).
  - Orange – "Look Behind the Orange Flower" in the Gardens.
  - Blue – given by a superuser via a "Give player egg" link in the player's bio.
  - Green – forest special event (always eligible while the egg is missing).
  - Yellow – 1 in 20 after any non-PvP, non-training victory.
  - Pink – win a PvP fight; until then all PvP opponents appear as a "Giant Chicken" with a "Giant Pecker".
  - White – "Egg Nog" at the bartender for 100 gold; also a 5-round +1 attack/defence buff and -10 HP (min 1).
  - Gray – Ramius favour "Unborn Chicken" for 50 favour.
  - Black – lose to your training master.
  - Brown – ask Dag Durnick about bounties (if `dag` active).
  - Purple – the Dark Horse old man's unwinnable egg game (1 gold per guess); "Threaten" is offered at first and after 5 losses (if `darkhorse` active).
- **End hunt**: prize = found / total × `prizegold` gold and × `prizegems` gems (total is 9, plus 1 each for dag and darkhorse). The player is then marked finished and cannot join again.
- Killing the dragon while hunting wipes all of the player's egghunt prefs (eggs lost, can rejoin).

## Settings
| Setting | Description | Default |
|---|---|---|
| egghuntloc | Where does the Egg Hunt appear | capital village name |
| prizegold | Maximum gold prize | 10000 |
| prizegems | Maximum gem prize | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hunting | Player is participating in the hunt | 0 |
| sheetnum | Number on the player's scoresheet | 42 |
| foundeggs | Bitfield of eggs found | 0 |
| finished | Player is finished with the hunt | 0 |

## Hooks
- `changesetting` – follows village renames.
- `village` – booth link.
- `validateprefs` – converts the bitfield pref editor values; stops hunting+finished both being set.
- `bioinfo` – superuser "Give player egg" (blue) link and handling.
- `showsettings` – red egg.
- `dagnav`, `gardens`, `darkhorsegame`, `ale`, `ramiusfavors` – navs for brown, orange, purple, white, gray eggs.
- `battle-victory` – yellow egg.
- `pvpadjust`, `pvpwin`, `pvploss` – Giant Chicken disguise and pink egg; takes over the PvP news lines.
- `training-defeat` – black egg.
- `dragonkilltext` – deletes the player's egghunt prefs.
- Event hook `forest` – green egg (chance 100 while hunting without it).

## Database & files
No tables; uses `module_userprefs` (deletes its own rows on dragon kill).

## Notes
- The bio permission check is `superuser && SU_EDIT_COMMENTS` (logical, not bitwise), so any superuser flag shows the "Give player egg" link.
- `validateprefs` uses `each()`, removed in PHP 8.
