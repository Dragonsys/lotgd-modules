# Trick or Treat

`classic-lotgd/trickortreat.php` · **Category:** Village · **Version:** 1.0 · **Author:** Kalazaar
**Requires:** None
**Source:** trickortreat.zip from dragonprime-reborn.ca

## Summary
A Halloween village feature: a hidden door sometimes appears in the village, and behind it a randomly chosen staff member (names set by the admin) plays trick or treat with the player, with big good or bad effects.

## Resurrection compatibility
**Not planned for conversion.** The same trick-or-treat door as `trickortreathh`, which runs it in the Haunted House, and I decided not to offer holiday modules on Resurrection Enhanced.

## What it does
- Each time the village description is shown there is a `villagepercent` chance (default 10%) that "A strange door has appeared" with a **Hidden Door** link in the gates section.
- Entering picks one of nine staff members (settings `staff1`–`staff9`), then a 50/50 Trick or Treat. Effects by staff slot:

| Slot | Trick | Treat |
|---|---|---|
| 1 | Killed (sent to the Shades) | Weapon replaced by "The Gift" with `weapon` attack (default 20) |
| 2 | All gold lost, drunkenness 50 (`drinks`), attack ×0.5 for 25 rounds | Attack ×1.2 for 25 rounds |
| 3 | All gold lost, attack ×0.5 for 25 rounds | All gold lost, attack ×1.2 for 25 rounds |
| 4 | Lose `gold` (100) from the bank, sent to the bank | Nothing (a bag of quicklime) |
| 5 | Mount buff removed | Attack ×1.3 for 25 rounds |
| 6 | Attack ×0.5 for 25 rounds | Attack ×1.5 for 25 rounds |
| 7 | -5 charm and a news line | +10 charm |
| 8 | Attack ×0.5 for 25 rounds | +`exp` (20) bonus experience on each of the next 30 forest victories |
| 9 | Armor eaten ("They ate It!!"), its defense removed | "Protection" buff (intended invulnerability, 25 rounds) |

- No daily limit: the door can be used whenever it appears.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagepercent | Percent chance of the door appearing | 10 |
| staff1 … staff9 | Names of the nine staff members | the author's staff names (e.g. Kalazaar, Dubya, ...) |
| weapon | Attack of the gift weapon | 20 |
| gold | Bank gold taken by staff 4 | 100 |
| exp | Bonus experience per forest fight | 20 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| experience | Forest victories left with bonus experience | (empty) |

## Hooks
- `village-desc` – rolls for the door (falls through into the `village` case).
- `village` – Hidden Door link.
- `battle-victory` – bonus experience for forest wins.

## Database & files
None.

## Notes
- The default staff names belong to the author's server; change them before enabling.
- Treat 9's buff key is misspelled `invulnerabile`, so the protection buff does nothing.
- Trick 9 subtracts the armor's defense but leaves `armordef` unchanged, so buying new armor later subtracts it again and permanently lowers defense.
- Treat 1 gives a 20-attack weapon (worth 0 gold) at any level, which is a big boost for low-level players.
- Slot 3's "treat" also takes all the player's gold.
- Undefined `$time`/`$timeout` and `$playermount` are used (no effect / mount buff still stripped by name).
- Setting types are declared as `int` for the name fields; they still save as text.
