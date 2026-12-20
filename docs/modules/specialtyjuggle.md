# Specialty - Juggling Act

`classic-lotgd/specialtyjuggle.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** DaFish
**Requires:** None
**Source:** Specialties__specialtyjuggle.zip from dragonprime-reborn.ca

## Summary
A juggler specialty (code `JA`), based on Hand Techniques, whose skills spend the player's gold and, at the top level, throw away the player's weapon and armour for good. Available from 10 dragon kills.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code JA); core accepts only DA/MP/TS from the bundled modules. Details: (S): code JA is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered on the new-day specialty screen to players with no specialty and at least `mindk` dragon kills.
- **Fight skills** (cost in use points):
  - Coin Toss (1) – 2 + gold/150 rounds (max 10), level/5+2 coin minions hitting for up to gold/80 (between 5 and 15). Costs gold: floor(gold/150) x 150, capped at 1,200.
  - Catch (2) – 5 rounds, enemy attack x0 (the enemy cannot hurt the player).
  - Gold Guard (3) – 1 + gold/400 rounds (max 6), defence x1.3, enemy damage x0. Costs floor(gold/400) x 400 gold, capped at 2,000.
  - Hurl (5) – 5 rounds, attack x2, enemy attack x0.5, and (weapon damage + armour defence)/5 minions hitting for up to weapon damage + armour defence. Afterwards the player's weapon becomes "Bare Hands" and armour "Singlet": attack/defence drop by the gear values and the gear (and its resale value) is lost permanently.
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3, +1 if this is the specialty (flat +1 regardless of `specialtybonus`).
- **Skill growth:** every 3 skill levels gives an extra use. **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | The number of DKs needed before the specialty is available | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Juggling Act | 0 |
| uses | Uses of Juggling Act allowed | 0 |

## Hooks
- `choose-specialty` – offers the specialty.
- `set-specialty` – intro text.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs, spends gold, strips gear on Hurl.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtymodules`, `specialtycolor` – registers code `JA`, multi-colour name.
- `dragonkill` – resets skill and uses.

## Database & files
No tables. Uninstall clears `specialty` for accounts with `JA`.

## Notes
- Hurl permanently destroys the player's weapon and armour with no warning in the nav label; players may complain.
- Catch and Gold Guard make the enemy harmless for several rounds at low cost.
