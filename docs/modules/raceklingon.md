# Race - klingon

`classic-lotgd/raceklingon.php` · **Category:** Races · **Version:** 1.0 · **Author:** Daniel Cannon
**Requires:** None (the village needs `cities`)
**Source:** Races__raceklingon.zip from dragonprime-reborn.ca

## Summary
A Star Trek-themed copy of the core Human race: one extra forest fight per day, plus a "space city" village (Quo'nos) with its own stable. The default village name's apostrophe breaks the module's unescaped SQL.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The module adds a playable race, but a player who picks it could never finish a new day. It writes the race to `accounts.race` through `chooserace`/`setrace`, and `resurrection_newday_validate()` (`lib/newday_daily.php`, lines 96-97 of the Resurrection v1.1.0 source) throws "Invalid bundled identity" for anything except Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** always offered (the text is still the Human one about "the city of men"). Sets the `cities` home city; brand-new characters are moved there.
- **New day:** +1 forest fight.
- No combat buff.
- **Mine:** `minedeathchance`% (default 90).
- **Character stats:** "Race: Klingon".
- **Village (with `cities`):** space-colony text, sundial clock and calendar, chat section `village-Klingon`; stables unblocked and re-themed as "Bertold's Bestiary" (copied from the core Human stable texts); registered as a stable location.
- **Travel:** standard safer/more dangerous and superuser travel links.
- Uninstall moves residents to the capital and resets Klingons to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Klingon village | Quo'nos |
| minedeathchance | Chance for Klingons to die in the mine (0-100) | 90 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday` — extra turn.
- `charstats`, `raceminedeath`.
- `villagetext`, `travel`, `validlocation`, `moderate` — the village.
- `stabletext`, `stablelocs` — village stable.
- `changesetting` — follow a village rename.

## Database & files
No tables.

## Notes
- The default name `Quo'nos` contains a quote; the uninstall and rename SQL insert village names without escaping, so those queries fail with the default name (and the travel URL is not urlencoded).
- `raceklingon_checkcity()` compares against lowercase "klingon", so it never repairs a Klingon's home city.
- No `racenames` hook.
