# Specialty - Taijutsu

`classic-lotgd/specialtyTaijutsu.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Ann, based on Thieving Skills by Eric Stevens
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
An old-style (non-specialtysystem) Naruto-themed specialty, made by renaming the core Thieving Skills module. It is not selectable as written and it uses the same specialty code `TS` as Thieving Skills, so it clashes with that module; not recommended.

## Resurrection compatibility
**Not planned for conversion.** A renamed copy of the converted core Thieving Skills (`specialtythiefskills`) that uses the same specialty code `TS`, so the two clash.

## What it does
- Specialty code `TS`, colour `` `^ ``, name "Taijutsu".
- Skill points rise by 1 each time the specialty is incremented; every 3 points gives one more daily use. At new day uses = skill/3, plus the game's `specialtybonus` if this is the player's specialty.
- Fight skills (cost in uses):
  - Lion Combo (1): 5 rounds, enemy attack ×0.5.
  - Leaf Grand Spinning Wind (2): 5 rounds, attack ×2.
  - Leaf Violent Wind (3): 5 rounds, enemy attack 0.
  - Lotus (5): 1 round, attack and defence ×5.
  - With too few uses the player trips over their own feet (no effect).
- On dragon kill skill and uses reset to 0. On uninstall, players with specialty `TS` are reset and choose again.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Taijutsu | 0 |
| uses | Uses of Taijutsu allowed | 0 |

## Hooks
- `fightnav-specialties` – adds the skill navs.
- `apply-specialties` – applies the chosen buff and deducts uses.
- `newday` – sets the day's uses.
- `incrementspecialty` – adds a skill point.
- `specialtynames`, `specialtymodules`, `specialtycolor` – name/module/colour for `TS`.
- `dragonkill` – resets skill and uses.

## Database & files
On install it migrates `accounts` columns into module prefs (see Notes) and runs `UPDATE accounts SET specialty='TS' WHERE specialty='3'`.

## Notes
- Cannot be chosen: `choose-specialty` and `set-specialty` are commented out of install, and the `choose-specialty` case starts with `break;`. Players only get it if their specialty is already `TS`.
- Uses the same code `TS` as `specialtythiefskills`. With both active, `TS` players get both modules' fight navs, newday output and buffs, and uninstalling either one resets every `TS` player.
- The install "migration" is a broken copy of the Thieving Skills one: if an `accounts.Taijutsu` column existed it would copy the `thievery` column into `specialtythiefskills` prefs and drop `thievery`. The `specialty='3'` update turns old 0.9.7 thieves into `TS`.
- Lotus uses the misspelt translation schema `module-specialtyTaijutsuu`. Buff names ("Insult", "Poison Attack", "Hidden Attack") were left over from Thieving Skills.
- Unrelated to `specialtysystem_taijutsu`, the specialty-system version.
