# Specialty - Geek

`classic-lotgd/specialtygeek.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** God R4000 (Peter Corcoran)
**Requires:** None (optional: alignment)
**Source:** Specialties__specialtygeek.zip from dragonprime-reborn.ca

## Summary
A joke computer-geek specialty (code `GK`) made by re-texting Lexington's White Knight. Its buffs are very strong (10-round x2–x3 attack boosts), it raises alignment daily, and it shares its code with the Grey Knight specialty.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code GK); core accepts only DA/MP/TS from the bundled modules. Details: (S): code GK is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered on the new-day specialty screen to players with no specialty, at least `mindk` dragon kills and `cost` unspent points. The `alignment` setting is never checked.
- **Fight skills** (cost in use points; the nav labels are leftovers from White Knight):
  - "Healing Light" (1) – Blue screen of death: level+5 rounds, regenerate level HP per round, enemy attack x0.75.
  - "Sword of Sunder" (2) – Reboot: 10 rounds, attack x3.
  - "Retribution" (3) – Hack: 10 rounds, attack and defence x2, enemy damage and defence x0.25.
  - "Smite" (5) – Virii: 10 rounds, attack and defence x3, enemy attack and defence x0.1.
  - Disk toss (4) exists in code but has no nav link.
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3, +1 if this is the specialty (flat +1). Geeks gain 2 alignment per day when the alignment module is active.
- **Skill growth:** every 3 skill levels gives an extra use. **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| alignment | What is the alignment requirement for this specialty? (not used) | 66 |
| mindk | How many DKs do you need before the specialty is available? | 10 |
| cost | How many points do you need before the specialty is available? | 0 |
| gain | How much Alignment is gained when specialty is chosen | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Geek | 0 |
| uses | Uses of Geek allowed | 0 |

## Hooks
- `choose-specialty` – offers the specialty.
- `set-specialty` – intro text, points and alignment change.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs, deducts uses.
- `newday` (registered twice) – recalculates uses, +2 alignment.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtymodules`, `specialtycolor` – registers code `GK`, multi-colour name.
- `dragonkill` – resets skill and uses.
- `pointsdesc` – lodge points description (always shown).

## Database & files
No tables. Install: if an `accounts.geek` column exists it is copied to prefs and then `accounts.whiteknight` is dropped (wrong column); `geekuses` is migrated and dropped; every account with specialty `'1'` is set to `GK`. Uninstall clears `GK`.

## Notes
- Uses code `GK`, the same as specialtygreyknight; do not enable both (uninstalling either wipes the other's players).
- `set-specialty` subtracts `cost` from `donationspent` (refund instead of charge) and adds an undefined `$gain`, so the alignment gain on choosing is 0.
- The newday hook calls `align()` without including `modules/alignment/func.php`; this is a fatal undefined-function error unless the alignment module loaded that file earlier in the request.
- Install converts all players with old specialty code `'1'` to Geek.
