# Specialty - Alchemist

`classic-lotgd/specialtyalchemist.php` · **Category:** Specialties · **Version:** 5.0 · **Author:** Ignatus / Kyle Spence, DaveS Modifications
**Requires:** None
**Source:** Races__races specialties.zip from dragonprime-reborn.ca

## Summary
An alchemy specialty (code `XX`) with four combat skills. Free to choose within a dragon-kill range; outside that range it can be bought in the Hunter's Lodge for donation points and lasts a set number of dragon kills.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**; a conversion is not planned. This is a new specialty with the code `XX`, but the core knows only `DA`, `MP` and `TS` from the bundled modules. The game never offers it (`specialty_onboarding.php:14,98,111`) and refuses its abilities in combat (`specialty_combat.php:21-24`), and a player who held it would fail the new-day check (`newday_daily.php:96-97`).

## What it does
- **Choosing:** offered on the new-day specialty screen if the player has between `mindk` and `maxdk`-1 dragon kills, or has bought it.
- **Lodge purchase:** when the player is outside the DK range, the Lodge shows "Study Alchemy (`cost` points)". J. C. Petersen checks the player has enough points and has not already bought it, then the potion sets the specialty to Alchemist immediately, spends `cost` points and sets `bought`. After `dklast` dragon kills `bought` is cleared.
- **Fight skills** (cost in use points):
  - Rock Transmutation (1) – 5 rounds, attack x1.75, but enemy defence x1.9.
  - Animal Transmutation (2) – 5 rounds, 3 minions doing 3–8 damage.
  - Panacea (3) – 4 rounds, regenerate 10 HP per round.
  - Philosopher Stone (5) – 13 rounds, attack x1.8, defence x2.
  Too few points gives a 1-round "can't find anything to transform" buff.
- **Skill growth/new day:** standard – every 3 skill levels gives an extra use; uses per day = skill/3 + `specialtybonus` if this is the specialty.
- **Dragon kill:** skill and uses reset; counts DKs since purchase.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | How many dks do you need before the specialty is available? | 15 |
| maxdk | Maximum dks for which this specialty is available? | 30 |
| cost | Cost of Specialty in Lodge Points | 50 |
| dklast | After purchase in the lodge this specialty wears off after this many dks | 8 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Alchemy | 0 |
| uses | Uses of Alchemy allowed | 0 |
| bought | Has Alchemist Specialty been bought | 0 |
| dksince | How many dks since the player purchased the specialty | 0 |

## Hooks
- `choose-specialty` – offers the specialty (in range or bought).
- `set-specialty` – intro text.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies skill buffs, deducts uses.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtymodules`, `specialtycolor` – registers code `XX`, colour `` `4 ``.
- `dragonkill` – resets skill/uses, counts down the purchase.
- `pointsdesc` – lodge description (only shown outside the DK range).
- `lodge` – purchase link.

## Database & files
No tables. Uninstall clears `specialty` for accounts with `XX`.

## Notes
- The `lodge` condition lacks parentheses (`!$bought && dk < mindk || dk >= maxdk`), so players at or above `maxdk` see the link even after buying; the run page still refuses because it checks `bought`.
- `op=yes` does not check points again; the Yes link is only offered after `op=start` has checked them.
- The code `XX` is generic and could clash with another specialty using the same code.
- Bullet characters in the fight nav are stored in a single-byte encoding and show as broken characters on a UTF-8 server.
