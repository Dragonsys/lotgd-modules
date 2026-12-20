# Specialty - Monk Skills

`classic-lotgd/specialtymonkskills.php` · **Category:** Specialties · **Version:** 1.8 · **Author:** Billie Kennedy
**Requires:** None (optional tie-in with lonnycastle)
**Source:** Specialties__specialtymonkskills.zip from dragonprime-reborn.ca

## Summary
An unarmed Monk specialty (code `MN`). Monks fight with fists and a T-shirt: every fight, the module strips their weapon and armour and recalculates attack and defence from level and dragon points. Monks also find less gold. The file uses PHP's short open tag and `each()`, so it fails on many modern setups.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code MN); core accepts only DA/MP/TS from the bundled modules. Details: (S): code MN is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered on the new-day specialty screen to players with no specialty, at least `mindk` dragon kills and total donation points of at least `cost` (nothing is charged). Choosing it gives +1 attack and +1 defence (overwritten at the next fight).
- **Every fight (Monks only):** when the fight nav is built, armour is set to "T-Shirt" and weapon to "Fists", weapon/armour damage, defence and resale values are zeroed, and attack and defence are reset to level x 2 plus the attack/defence dragon points spent. Any other permanent attack/defence bonuses are lost.
- **Gold:** creatures carry `goldloss`% (default 15) less gold for Monks.
- **Shops:** if `disableshop` is on, the village shows a note and the Weapons and Armour shop navs are blocked for Monks.
- **Fight skills** (cost in use points):
  - Block (1) – 2 rounds, enemy attack and defence x0.
  - Fall (2) – 5 rounds, enemy attack x0.5.
  - Punch (3) – 5 rounds, enemy attack, defence and damage x0.9.
  - Kick (5) – 5 rounds, enemy attack, defence and damage x0.5.
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3 + `specialtybonus` if this is the specialty.
- **Skill growth:** every 3 skill levels gives an extra use. **Dragon kill:** skill and uses reset.
- **Castle library (Monks only):** "The five point exploding heart palm technique (2 Turns)" – costs 2 turns, gives +3 skill and +1 use.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | How many DKs do you need before the specialty is available? | 0 |
| cost | How many points do you need before the specialty is available? | 0 |
| goldloss | How much less gold (in percent) do the Monks find? (0–100) | 15 |
| disableshop | Disable the Weapons and Armor shops? | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Monk Skills | 0 |
| uses | Uses of Monk Skills allowed | 0 |

## Hooks
- `choose-specialty` – offers the specialty.
- `set-specialty` – intro text, +1 attack/defence.
- `fightnav-specialties` – strips gear, recalculates attack/defence, skill links.
- `apply-specialties` – applies buffs, deducts uses.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtycolor` – colour `` `Q `` for code `MN`.
- `dragonkill` – resets skill and uses.
- `castlelibbook` / `castlelib` – library book (`op69=monk`).
- `pointsdesc` – lodge description when `cost` > 0.
- `creatureencounter` – reduces creature gold.
- `village-desc` – shop notice and nav blocking.

## Database & files
No tables. Uninstall clears `specialty` for accounts with `MN`.

## Notes
- The file opens with `<?` instead of `<?php`; with `short_open_tag` off the module source is printed instead of loaded.
- Uses `each()`, removed in PHP 8.
- `specialtynames` and `specialtymodules` are not registered, so the specialty's name is missing wherever core or other modules list specialty names (e.g. bios, user editor, specialtyinclusion).
- Gear is stripped and its value zeroed without refund, and attack/defence are rebuilt from scratch every fight, discarding bonuses from other modules (stat potions, etc.).
- The library book subtracts 2 turns without checking the player has them.
