# Race - Saurian

`classic-lotgd/racesaurian.php` · **Category:** Races · **Version:** 1.0 · **Author:** Sneakabout
**Requires:** `racetroll` must be installed (install refuses otherwise)
**Source:** Races__racesaurian.zip from dragonprime-reborn.ca

## Summary
A lizard-folk player race that lives in the troll city. Saurians get a very large attack bonus and an extra PvP fight each day, but lose a quarter of their forest fights every day.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. New day would fail for anyone who picked this race. `racesaurian` adds the race by setting `accounts.race` through `chooserace`/`setrace`, but Resurrection only accepts Human, Elf, Dwarf and Troll: `resurrection_newday_validate()` throws "Invalid bundled identity" for the rest (`lib/newday_daily.php:96-97`, Resurrection v1.1.0 source).

## What it does
- Offered on the race choice screen to players with at least `mindk` dragon kills (default 5). Home city is the `racetroll` village (main village if that module is inactive); with `cities` active the home city is set on race selection and corrected every new day.
- **Combat buff "Saurian Strength"** (every new day, permanent, also in PvP and training): `atkmod` of 2 + (1+floor(level/5))/attack, i.e. attack is roughly tripled (see Notes).
- **Every new day:** loses 25% of the day's forest fights (rounded) and gains one PvP fight.
- **Mine:** `minedeathchance`% (default 85) chance to die in the mine, with its own save message.
- **PvP defence:** when a Saurian is attacked, their attack is raised by 2+floor(level/5).
- **Character stats:** shows Race under Vital Info.
- On uninstall all Saurians are reset to the unknown race.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance for Saurians to die in the mine | 85 |
| mindk | DKs needed before the race is available | 5 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — race selection text/link and home city.
- `newday` — racial buff, turn loss, extra PvP fight, home city check.
- `charstats` — Race line.
- `raceminedeath` — mine death chance and message.
- `pvpadjust` — attack boost when defending.

## Database & files
None. Uninstall updates `accounts.race`.

## Notes
- The `atkmod` formula looks like it was meant to add a flat 2 + small bonus, but `atkmod` is a multiplier, so a Saurian's attack is multiplied by about 2–3. This makes the race far stronger than the description suggests.
- The "skip the PvP bonus when resurrected" check tests `$session['user']['spirite']` (typo for `spirits`), so the extra PvP fight is always granted.
- Does not register with the `racenames` hook.
