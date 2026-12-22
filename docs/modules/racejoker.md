# Race - Joker

`classic-lotgd/racejoker.php` · **Category:** Races · **Version:** 1.0 · **Author:** Dan Hall, based on the Humans race by Eric Stevens
**Requires:** None (the village needs `cities`)
**Source:** improbable_races.zip from dragonprime-reborn.ca

## Summary
A chaotic "Improbable Island" race whose stats are re-rolled at random every day, with its own village (AceHigh) and four once-per-use combat powers. Fun but swingy; several parts of the random-regeneration logic do not work as written.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. New day would fail for anyone who picked this race. `racejoker` adds the race by setting `accounts.race` through `chooserace`/`setrace`, but Resurrection only accepts Human, Elf, Dwarf and Troll: `resurrection_newday_validate()` throws "Invalid bundled identity" for the rest (`lib/newday_daily.php:96-97`, Resurrection v1.1.0 source).

## What it does
- **Race choice:** offered once the player has `mindk` dragon kills (default 7). Sets the `cities` home city; brand-new characters are moved there.
- **New day:** resets the player's power uses to `uses` (default 2); forest fights change by a random -4 to +5; a permanent buff gives a random attack and defense multiplier, each 0.1 to 2.0; a random -9 to +10 travel adjustment is stored for the day.
- **Travel:** the stored adjustment is added to the `cities` travel allowance (`count-travels`), so some days a Joker has fewer travels.
- **Powers of Improbability** (fight navs while uses remain, one use each):
  - **Re-Roll the Dice** — re-rolls attack/defense multipliers and the travel adjustment.
  - **Cast Down** — one hit of 1×-2× the player's attack.
  - **Vanish** — enemy attack ×0 for 5 rounds.
  - **Drain** — 50% lifetap for 3 rounds.
- **Mine:** `minedeathchance`% (default 90).
- **Village (with `cities`):** Victorian town with exploding gentlemen, clockwork clock, chat section `village-Joker`; stables unblocked and named "Mike's Chop Shop"; standard travel links (city name urlencoded).
- Uninstall moves residents to the capital and resets Jokers to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the joker village | AceHigh |
| minedeathchance | Chance for Jokers to die in the mine (0-100) | 90 |
| mindk | Dragon kills needed before the race is available | 7 |
| uses | Uses of Powers of Improbability awarded at new day | 2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Points in Joker Talents (unused) | 0 |
| uses | Remaining uses of Joker Talents | 0 |
| travel | Joker travel point adjustment | 5 |

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday` — daily random stats.
- `fightnav-specialties`, `apply-specialties` — the four powers.
- `count-travels` — travel adjustment.
- `raceminedeath`, `racenames`.
- `villagetext`, `travel`, `validlocation`, `validforestloc`, `moderate`, `changesetting` — the village.
- `stabletext`, `stablelocs`, `newday-intercept`, `village`, `forest` — registered but not handled.

## Database & files
No tables.

## Notes
- The regeneration/bleeding effect never triggers: the code tests a misspelled variable (`$jokerregenchange`) that is always unset.
- On Re-Roll, when the (correctly spelled) chance is below 80 the player is told about internal bleeding and an empty `racialbenefit3` buff is applied, which does nothing except replace any existing one.
- The power links use an undefined `$spec`, so they carry `skill=` (empty); `apply-specialties` matches only because `'' == null`. This could clash with other code that reacts to an empty skill.
- `$jokergold` and `$jokercharm` are rolled but never used; the `skill` pref is unused; `download` is "fix this".
- The chooserace text passes `$city` to `output()` with no placeholder.
