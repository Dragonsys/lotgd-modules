# Specialty - Paladin

`classic-lotgd/specialtypaladin.php` · **Category:** Specialties · **Version:** 5.0 · **Author:** Enderandrew aka T. J. Brumfield, DaveS Modifications
**Requires:** alignment 1.13
**Source:** Races__races specialties.zip from dragonprime-reborn.ca

## Summary
A holy-warrior specialty (code `PL`, "Paladin Gifts") whose daily uses depend on good alignment. Free within a dragon-kill range (55–74 by default); outside it, it can be bought in the Hunter's Lodge for a limited number of dragon kills.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Resurrection recognises only three specialties from the bundled modules, `DA`, `MP` and `TS`, so a new one with the code `PL` has nowhere to go. It is never offered (`specialty_onboarding.php:14,98,111`), its abilities are refused in combat (`specialty_combat.php:21-24`), and a player holding it fails the check at new day (`newday_daily.php:96-97`).

## What it does
- **Choosing:** offered at new day if the player has `mindk` to `maxdk`-1 dragon kills, or has bought it. Choosing it adds `gain` alignment.
- **Lodge purchase:** outside the DK range the Lodge shows "Study Paladin (`cost` points)". J. C. Petersen checks points and `bought`; accepting sets the specialty immediately, spends `cost` points and sets `bought`. After `dklast` dragon kills `bought` is cleared.
- **New day:** only for Paladins with alignment of 50 or more: uses = skill/3 + 1, plus alignment-49 divided by 10. Below 50 alignment the player gets no uses that day.
- **Fight skills:**
  - Smite Evil (1) – attack x1.5 for 5 rounds.
  - Divine Grace (2) – defence x1.5 for 10 rounds.
  - Lay on Hands (3) – regenerate level x1.5 HP per round for 5 rounds.
  - Paladin Mount (5) – 50% damage shield plus a minion hitting for attack x1.5–2.5, 5 rounds.
- **Skill growth:** standard, extra use every 3 levels.
- **Dragon kill:** skill and uses reset; counts DKs since purchase.

## Settings
| Setting | Description | Default |
|---|---|---|
| gain | Alignment gained when specialty is chosen | 20 |
| mindk | DKs needed before the specialty is available | 55 |
| maxdk | Maximum DKs for which this specialty is available | 75 |
| cost | Cost of Specialty in Lodge Points | 100 |
| dklast | After purchase in the lodge this specialty wears off after this many DKs | 12 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Paladin Senses | 0 |
| uses | Uses of Paladin Senses allowed | 0 |
| bought | Has Paladin Specialty been bought | 0 |
| dksince | DKs since the player purchased the specialty | 0 |

## Hooks
- `choose-specialty`, `set-specialty` – offer, intro text, alignment gain.
- `fightnav-specialties`, `apply-specialties` – skill links and buffs.
- `newday` – alignment-based uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtycolor`, `specialtymodules` – code `PL`, colour `` `# ``.
- `dragonkill` – resets skill/uses, counts down the purchase.
- `pointsdesc` – Lodge description (only outside the DK range).
- `lodge` – purchase link.

## Database & files
No tables. Uninstall clears `specialty` for accounts with `PL`.

## Notes
- **Bug (free points):** `set-specialty` does `donationspent -= cost`, i.e. it refunds `cost` donation points every time the specialty is chosen at new day. A player in the free DK range can pick Paladin repeatedly and gain 100 points each time (and `donationspent` can go negative).
- Each new-day choice also adds `gain` alignment again.
- The `lodge` condition lacks parentheses, so players at or above `maxdk` see the link even after buying; the run page still refuses via the `bought` check. `op=yes` counts on the first check having passed and does not check points again.
- On new day only Paladins have `uses` recalculated; other players' leftover Paladin uses are not reset (harmless).
- Calls `tlschema("fightnav")` on every hook without restoring it.
