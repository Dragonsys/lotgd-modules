# Estate Breakin

`classic-lotgd/estbreak.php` · **Category:** House System · **Version:** 1.2 · **Author:** Chris Vorndran
**Requires:** house 1.75
**Source:** house.zip from dragonprime-reborn.ca

## Summary
Add-on for the `house` estate system that lets players break into estates: either PvP-attack players sleeping in their estates or steal gold/gems from estate treasure chests, usually after beating an Estate Guardian. Also adds an "Estate Sizes" Hall of Fame page.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert the House System or its add-ons; the best ideas are kept for Dwellings ([#277](https://github.com/Dragonsys/lotgd-modules/issues/277)). This one is an add-on for the House System.

## What it does
- **Estate page** (`housenavs`, main view only): "Attack Residents" (if `attack`) and "Plunder Estates" (if `plunder`), while the player's daily plunder count is within `times`; otherwise "the Guardian is more wary today".
- **Guardian** (if `guardian`): before either action you fight the "Guardian of the Estates" (your level + 5, attack × `atk`, defence × `def`, HP × `hp` of yours). Your mount is suspended during the fight. Losing costs 10% experience and all gold on hand (news entry, link to the Shades).
- **Attack**: lists players sleeping in their estates (`house` pref `location_saver`), level −1 to +2, alive, offline, past PvP immunity (older than `days` days, or has a DK/PK, or more than `exp` experience). Attacking uses the core PvP victory/defeat code and a PvP fight, with its own news lines. If `heal` is on, a bard heals you to `hpheal`% of max HP on the list page.
- **Plunder**: a map of all estates in your village; choose one, pick Gold or Gem storage (depending on `house` settings `enabletreasure`/`enablegems`). If the chest holds at least level × `gold` gold (or level × `gems` gems), you steal a random level…level × `gold` gold, or level/5…level × `gems` gems; the owner gets a mail and you are thrown into the Gardens lake.
- **Hall of Fame**: "Estate Sizes" ranks estates by `house` pref `housesize`, `pp` per page (if `hof`).
- Optional alignment loss via the `alignment` module (`aliaff`).

## Settings
| Setting | Description | Default |
|---|---|---|
| aliaff | Is alignment affected by breaking in | 1 |
| alplun | Alignment decrease after stealing | 5 |
| alatk | Alignment decrease after attacking | 5 |
| hof | Display an HoF page | 1 |
| pp | Entries per HoF page | 10 |
| attack | Is attacking allowed | 1 |
| timespv | Times a person can enter an estate to attack (1–5) | 2 |
| days | Days a person is immune from PvP (1–10) | 5 |
| exp | PvP immunity until this much experience | 1500 |
| plunder | Is plundering allowed | 1 |
| times | Times a person can enter an estate to steal (1–5) | 2 |
| gold | Level multiplier for gold that can be stolen | 100 |
| gems | Level multiplier for gems that can be stolen | 1 |
| guardian | Does a guardian protect the estates | 1 |
| atk | Guardian attack multiplier (0–2) | 1.7 |
| def | Guardian defence multiplier (0–2) | 1.7 |
| hp | Guardian HP multiplier (0–2) | 2 |
| heal | Heal user after guardian battle | 1 |
| hpheal | Percent of max HP healed | 75 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| count | Times broken in to steal today | 0 |
| countpv | Times broken in to attack | 0 |

## Hooks
- `housenavs` – Breakin navs on the estate page.
- `pvpcount` – "people sleeping in their Estates" line for the Estate Housing location.
- `newday` – resets `count`.
- `footer-hof` – Estate Sizes link.

## Database & files
No own tables; reads/writes `house` module prefs and objprefs (`treasure`, `gemtreasure`, `housesize`, `name`, `village`, `location_saver`). Part of the `house.zip` package.

## Notes
- The attack page is allowed if the player has PvP fights left **or** `countpv` ≤ `timespv`, and the combat step does not check `playerfights`, so players can make estate attacks with no PvP fights left (the counter goes negative). `countpv` is never reset.
- `count <= times` allows one more plunder than configured.
- `alplun`/`alatk` are read with `get_module_pref` instead of `get_module_setting`, so the alignment penalty is always 0.
- The bard heal on the attack/plunder list pages fires on every visit or "Refresh List", giving free healing to 75% of max HP.
- The plunder map includes your own estate.
- Guardian defeat does not set `alive` to false itself. The gem choice text says "stealing Gold".
- The file `require`s `common.php` at the top.
