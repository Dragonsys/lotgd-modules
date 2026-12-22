# Specialty - Daemonic Powers

`classic-lotgd/specialtydaemon.php` · **Category:** Specialties · **Version:** 5.0 · **Author:** Chris Vorndran, DaveS Modifications
**Requires:** None (optional: alignment)
**Source:** Races__races specialties.zip from dragonprime-reborn.ca

## Summary
A demonic specialty (code `DP`) that summons daemons and lowers the player's alignment when chosen and every day after. Free to choose within a dragon-kill range (9–28 by default); outside it, it can be bought in the Hunter's Lodge for a limited number of dragon kills.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, and I am not planning a conversion. Resurrection takes only the three bundled specialties (`DA`, `MP`, `TS`), and the code `DP` belongs to none of them. Players are never offered it (`specialty_onboarding.php:14,98,111`), combat refuses its abilities (`specialty_combat.php:21-24`), and a character holding it fails at new day (`newday_daily.php:96-97`).

## What it does
- **Choosing:** offered on the new-day specialty screen if the player has between `mindk` and `maxdk`-1 dragon kills, or has bought it. When chosen there, alignment drops by `loss` (40) if the alignment module is active.
- **Lodge purchase:** outside the DK range the Lodge shows "Study Daemonic Powers (`cost` points)". J. C. Petersen checks points and that it is not already bought; the potion sets the specialty immediately, spends `cost` points and sets `bought`. After `dklast` dragon kills `bought` is cleared. (The alignment loss does not apply to a Lodge purchase, since `set-specialty` is not run.)
- **Fight skills** (cost in use points, all 5 rounds):
  - Bloodlust (1) – attack x1.75 but defence x0.1.
  - Daemon Summoning (2) – skill/3 minions hitting for level/4 to level/2 (none below skill 2).
  - Winged Slayer (3) – one minion hitting for level/2 to level x 1.5.
  - Overlord's Wrath (5) – attack x1.75 and lifetap 1 (heals the damage dealt).
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3, +1 if this is the specialty (flat +1 regardless of `specialtybonus`). Daemons lose 1 alignment per day when the alignment module is active.
- **Skill growth:** every 3 skill levels gives an extra use. **Dragon kill:** skill and uses reset; counts DKs since purchase.

## Settings
| Setting | Description | Default |
|---|---|---|
| loss | How much Alignment is lost when specialty is chosen | 40 |
| mindk | How many dks do you need before the specialty is available? | 9 |
| maxdk | Maximum dks for which this specialty is available? | 29 |
| cost | Cost of Specialty in Lodge Points | 30 |
| dklast | After purchase in the lodge this specialty wears off after this many dks | 6 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Daemon Powers | 0 |
| uses | Uses of Daemon Powers allowed | 0 |
| bought | Has Daemonic Powers Specialty been bought | 0 |
| dksince | How many dks since the player purchased the specialty | 0 |

## Hooks
- `choose-specialty` – offers the specialty (in range or bought).
- `set-specialty` – intro text, alignment loss.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs, deducts uses.
- `newday` – recalculates uses, -1 alignment.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtycolor`, `specialtymodules` – registers code `DP`, colour `` `) ``.
- `dragonkill` – resets skill/uses, counts down the purchase.
- `pointsdesc` – lodge description (only outside the DK range).
- `lodge` – purchase link.

## Database & files
No tables. Writes the `alignment` pref of the alignment module. Uninstall clears `specialty` for accounts with `DP`.

## Notes
- `lodge` condition lacks parentheses (link shows at or above `maxdk` even after buying; the run page refuses via `bought`). `op=yes` does not repeat the points check and trusts the navigation instead.
- Winged Slayer's wear-off text mentions a rune (copy/paste).
