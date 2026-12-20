# Specialty - Charms

`classic-lotgd/specialtycharms.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** JollyGG
**Requires:** None
**Source:** harry-potter-specialty-pack-2-JollyGG.zip from dragonprime-reborn.ca

## Summary
A Harry Potter themed specialty (code `CH`) with four charm spells. Available to everyone. It is a copy of the core Mystical Powers specialty, and its install and uninstall routines still act on Mystical Powers players (code `MP`), so it is unsafe to install alongside that core specialty as is.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty; core offers and runs only the three bundled specialty modules. Details: (S). Reuses code MP so newday_daily.php:96-97 passes, but specialty_onboarding.php:14 maps MP only to specialtymysticpower, so this module is never chosen nor used in combat (specialty_combat.php:21-24). (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered on the new-day specialty screen to any player without a specialty.
- **Fight skills** (cost in use points, all 5 rounds):
  - Cheering Charm (1) – regenerate HP equal to level each round; also heals companions (aura).
  - Silencio (2) – one minion hitting for 1 to level x 3 (area damage).
  - Wingardium Leviosa (3) – same as Silencio.
  - Body Bind Curse (5) – damage shield 2 (reflects double the damage taken).
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3 + `specialtybonus` if this is the specialty.
- **Skill growth:** every 3 skill levels gives an extra use. **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | Minimum DK for specialty (not used by the code) | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Charms | 0 |
| uses | Uses of Charms allowed | 0 |

## Hooks
- `choose-specialty` – offers the specialty.
- `set-specialty` – intro text.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs, deducts uses.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtymodules`, `specialtycolor` – registers code `CH`, colour `` `^ ``.
- `dragonkill` – resets skill and uses.

## Database & files
No tables. See Notes for the install/uninstall SQL.

## Notes
- **Data damage:** install copies old `accounts.magic`/`magicuses` columns into this module's prefs (if present) and runs `UPDATE accounts SET specialty='MP' WHERE specialty='2'`. Uninstall runs `SET specialty='' WHERE specialty='MP'`, which wipes the specialty of every core Mystical Powers player. Neither touches the module's own code `CH`.
- Buff IDs `mp0`–`mp5` are the same as the core Mystical Powers buffs, so the two can overwrite each other's active buffs.
- `mindk` is never checked; the settings note uses an undefined `$spec_version`.
- Body Bind Curse start message is cut off mid-word.
