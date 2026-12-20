# The Akatsuki - Swift and Sharp

`classic-lotgd/akatsuki.php` · **Category:** Travel Specials · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None declared (needs `slayerguild` to ever trigger)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A travel event that punishes Slayer Guild ("Akatsuki") members who left a large bank debt at their last dragon kill: city guards stop them at the gate and force a fight. Written for Shinobi Legends' cities.

## Resurrection compatibility
**Not planned for conversion.** Only useful on Shinobi Legends (a Naruto-themed server): a travel event for its Akatsuki guild and ninja villages.

## What it does
- At each dragon kill, if the player is in the Slayer Guild and has less than -499 gold in the bank, the pref `slayercheater` is set; otherwise it is cleared.
- While `slayercheater` is set, the travel event fires with chance 100 on every journey (0 otherwise, and 0 if `slayerguild` is inactive).
- Guards (named by the `name` setting, or by the `punishers`/`evil_punishers` module settings when those are active; `evil_punishers` is used for Iwagakure) block entry. Choices:
  - **Ignore them and enter** – they surround you; with chance 1 in `overwhelm` (default 6) their leader `chiefname` joins. Then fight.
  - **Fight them** – straight to the fight.
  - **Back off** – return to the current village, nothing lost.
- The fight cannot be fled. Enemy level is player level +1–3; attack/defence = level + DKs + a random bonus that scales with level and DKs; HP = level×10 + 50 + bonus×20. A "Kunais!" buff (2 rounds, 1–5 damage per round) is applied each round.
- **Win:** no experience, a news line. **Loss:** lose `experienceloss` % of experience (default 10) and all gold, news line, link to the shades.
- Developers (SU_DEVELOPER) get an "Escape to Village" link during the fight.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Coloured name of the organisation | `4A`$N`2B`4U (ANBU) |
| overwhelm | 1 in x chance the leader joins (2–25) | 6 |
| chiefname | Name of the overwhelming leader | Kakashi (coloured) |
| experienceloss | Percent of experience lost after losing (1–100) | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| slayercheater | Had large debts at last DK | 0 |

## Hooks
- `dk-preserve` – sets or clears `slayercheater`.
- Event hook `travel` – chance from `modules/akatsuki/akatsuki_chance.php` (100 while flagged, else 0).

## Database & files
- `modules/akatsuki/akatsuki_chance.php` – the event chance function.

## Notes
- Shinobi Legends specific: references Iwagakure and Orochimaru, and reads `punishers` / `evil_punishers` settings. The repo has a different `modules/punishers.php` than the Shinobi Legends one this module expects; it does have `name` and `chiefname` settings.
- The flag is only re-evaluated at the next DK, so the player meets the guards on every trip for a whole DK cycle.
- `e_rand(1,3)` is always true, so the Kunai buff is applied every round, not one time in three.
- On defeat the module does not set `alive` to false or HP to 0 itself; the player is at 0 HP from the battle but still alive, and `shades.php` redirects living players to the village.
- `akatsuki_get()` (alignment helper) is unused. `$over` is undefined when the leader does not appear (PHP notice).
