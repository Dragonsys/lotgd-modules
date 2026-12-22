# Specialty - Warrior Skills

`classic-lotgd/specialtywarriorskills.php` · **Category:** Specialties · **Version:** 5.0 · **Author:** Daniel Cannon, DaveS Modifications
**Requires:** None
**Source:** Races__races specialties.zip from dragonprime-reborn.ca

## Summary
A joke "warrior" specialty (code `WS`) built from the core Dark Arts module. Free within a dragon-kill range (1–20 by default); outside it, it can be bought in the Hunter's Lodge for a limited number of dragon kills.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The specialty code `WS` is not one of the three the core accepts, which are `DA`, `MP` and `TS`. The relevant code is in `lib/newday_daily.php:96-97`, `lib/specialty_onboarding.php:13-21` and `lib/specialty_combat.php:58-62`.

## What it does
- **Choosing:** offered at new day if the player has `mindk` to `maxdk`-1 dragon kills, or has bought it.
- **Lodge purchase:** outside the range the Lodge shows "Study Warrior Skills (`cost` points)"; accepting sets the specialty, spends `cost` points and sets `bought`, which expires after `dklast` dragon kills.
- **Fight skills** (nav labels still read Skeleton Crew / Voodoo / Curse Spirit / Wither Soul):
  - Metal Blades (1) – level/3+1 minions, up to level/2+1 damage, 5 rounds.
  - Red button (2) – one hit for attack x1.5 to x3.
  - Time Machine (3) – enemy damage x0.5, 5 rounds.
  - Choking (5) – enemy attack and defence x0, 5 rounds.
- **Skill growth/new day:** standard – extra use every 3 levels; uses = skill/3 + `specialtybonus`.
- **Dragon kill:** skill and uses reset; counts DKs since purchase.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | DKs needed before the specialty is available | 1 |
| maxdk | Maximum DKs for which this specialty is available | 21 |
| cost | Cost of Specialty in Lodge Points | 25 |
| dklast | After purchase this specialty wears off after this many DKs | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Warrior Skills | 0 |
| uses | Uses of Warrior Skills allowed | 0 |
| bought | Has Warrior Skills Specialty been bought | 0 |
| dksince | DKs since the player purchased the specialty | 0 |

## Hooks
- `choose-specialty`, `set-specialty` – offer and intro text.
- `fightnav-specialties`, `apply-specialties` – skill links and buffs.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtycolor`, `specialtymodules` – code `WS`, colour `` `^ ``.
- `dragonkill` – resets skill/uses, counts down the purchase.
- `pointsdesc` – Lodge description (outside the range only).
- `lodge` – purchase link.

## Database & files
No tables. Uninstall clears `WS`.

## Notes
- Buffs are named `da1`–`da5`/`da0`, the same names the core Dark Arts uses, so they overwrite each other.
- The Lodge "No" link is misspelled (`module=specialtywarriroskills`) and leads to a missing module.
- The new-day message test is inverted (`$bonus == 2` prints "1 extra use").
- The `lodge` condition lacks parentheses, and `op=yes` takes the earlier points check on trust.
