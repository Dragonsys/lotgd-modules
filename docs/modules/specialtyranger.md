# Specialty - Ranger

`classic-lotgd/specialtyranger.php` · **Category:** Specialties · **Version:** 5.0 · **Author:** CortalUX - Buffs fixed by XChrisX, DaveS Modifications
**Requires:** None
**Source:** Races__races specialties.zip from dragonprime-reborn.ca

## Summary
A nature specialty (code `RS`, "Ranger Senses") with animal and plant skills. Free within a dragon-kill range (4–23 by default); outside it, it can be bought in the Hunter's Lodge for a limited number of dragon kills.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The core offers and runs only `DA`, `MP` and `TS` from the bundled modules, and the module's `RS` is turned away at each step. It is never offered (`specialty_onboarding.php:14,98,111`), its abilities are refused (`specialty_combat.php:21-24`), and a player holding it fails the new-day check (`newday_daily.php:96-97`).

## What it does
- **Choosing:** offered at new day if the player has `mindk` to `maxdk`-1 dragon kills, or has bought it.
- **Lodge purchase:** outside the range the Lodge shows "Study Ranger (`cost` points)". Accepting sets the specialty immediately, spends `cost` points and sets `bought`; it expires after `dklast` dragon kills.
- **Fight skills:**
  - Bear Necessities (1) – one minion hitting 1 to level x2, 5 rounds.
  - Wolf Call (2) – one hit of 30 to DKs x3 damage.
  - Tree Growth (3) – attack x0, defence x2, lifetap 2, 5 rounds.
  - Singing Bow (5) – 150% damage shield, 5 rounds.
- **Skill growth/new day:** standard – extra use every 3 levels; uses = skill/3 + `specialtybonus`.
- **Dragon kill:** skill and uses reset; counts DKs since purchase.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | DKs needed before the specialty is available | 4 |
| maxdk | Maximum DKs for which this specialty is available | 24 |
| cost | Cost of Specialty in Lodge Points | 25 |
| dklast | After purchase this specialty wears off after this many DKs | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Ranger Senses | 0 |
| uses | Uses of Ranger Senses allowed | 0 |
| bought | Has Ranger Specialty been bought | 0 |
| dksince | DKs since the player purchased the specialty | 0 |

## Hooks
- `choose-specialty`, `set-specialty` – offer and intro text.
- `fightnav-specialties`, `apply-specialties` – skill links and buffs.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtycolor`, `specialtymodules` – code `RS`, colour `` `@ ``.
- `dragonkill` – resets skill/uses, counts down the purchase.
- `pointsdesc` – Lodge description (outside the range only).
- `lodge` – purchase link.

## Database & files
No tables. Uninstall clears `RS`.

## Notes
- Wolf Call: when DKs x3 is below 30 (under 10 DKs), the maximum is lower than the minimum.
- Tree Growth sets attack to 0, so its lifetap heals nothing.
- Singing Bow defines `minbadguydamage` twice and no maximum; `effectnodmg` is a misspelled key.
- `lodge` condition lacks parentheses (link shown after buying at high DK; run page still checks `bought`). `op=yes` does not check points again; it assumes the menu only offered it after a successful check.
