# Exodus Specialty

`classic-lotgd/exodus.php` · **Category:** Village · **Version:** 1.3 · **Author:** Chris Vorndran
**Requires:** None
**Source:** exodus.zip from dragonprime-reborn.ca

## Summary
A village shop where a chained demon, Exodus, raises the player's specialty skill in exchange for gems and gold, a limited number of times per dragon kill.

## Resurrection compatibility
**Not planned for conversion.** It is one of three versions of the same shop that sells extra specialty uses, and I'm keeping none of them. I removed the converted copy.

## What it does
- "Exodus Specialty" under the market nav in the `exodusloc` village for players with at least `mindk` dragon kills.
- Price: `gemcost` gems and `goldcost` × level gold. Usable `dktimes` times per dragon kill.
- Accepting adds 3 to the `skill` pref of the player's current specialty module (shown as "an extra skill point").
- Dragon kill resets the counter.

## Settings
| Setting | Description | Default |
|---|---|---|
| dktimes | Times Exodus can be used per DK | 3 |
| goldcost | Gold cost, multiplied by level | 100 |
| gemcost | Gem cost | 3 |
| mindk | Minimum DK before the shop appears | 0 |
| exodusloc | Where does Exodus appear | capital village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| times | Times a player has used Exodus | 0 |

## Hooks
- `changesetting` – follows village renames.
- `village` – shop link.
- `dragonkilltext` – resets `times`.

## Database & files
None; writes specialty modules' `skill` pref (via `specialtymodules`, `specialtynames`, `specialtycolor` hooks).

## Notes
- The code also tries to add a use point, but `$b = $uses++` assigns the old value, so `uses` is unchanged; only `skill` +3 is applied.
- A player with no specialty pays but gets nothing.
