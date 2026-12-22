# Circulum Vitae - Sennin Mōdo

`classic-lotgd/circulum_sage.php` · **Category:** Circulum Vitae · **Version:** 1.0 · **Author:** ShinobIceSlayer, based on work by Oliver Brendel
**Requires:** circulum 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Circulum Vitae rebirth benefit for Shinobi Legends: a toad summoning contract and Sage Mode. This module handles the bio rank, daily cleanup of toad companions, and a training-grounds visit to Mount Myōboku where high-stack players can set up a "clone" that gathers natural chakra.

## Resurrection compatibility
**Not planned for conversion.** Sage Mode is a Circulum Vitae add-on, and the whole rebirth system and its add-ons are left unconverted.

## What it does
- **Circulum hidden cave**: "Sennin Mōdo" in category "Sage Arts". Choosing it raises `stack` by 1.
- **New day** (when active): removes any summoned toad companions (Gamatatsu, Gamakichi, Gamahiro, Gamaken, Gamabunta, Shima, Fukasaku, Gamakiri) and clears the daily `bonus` flag.
- **Training grounds** ("Visit Myōbokuzan"):
  - **Idle Chitchat** with Fukasaku.
  - **Ask about Clones** – only if no clone is active and `stack` is above 4. Costs 5 specialtysystem chakra uses; applies a 40-round "Clone Gathering" buff and sets `clone`.
- **Bio**: "Born as <rank> to the Toads of Myōbokuzan": Contract Signer, Boss, Elder, Sage, Great Toad Sage, Child of Prophecy.
- Toad summoning and Sage Mode in combat come from `specialtysystem_kekkei_genkai_sage` and `modules/sage/functions.php`.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxstack | How many times can this be stacked (1–10) | 4 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| stack | Number of CVs the player has chosen this benefit | 0 |
| clone | Does the user have a clone at the academy | 0 |
| bonus | Has the user already received the Sage Mode chakra boost today | 0 |

## Hooks
- `circulum-items`, `circulum-chosen` – offer and record the benefit.
- `biostat` – rank line.
- `traininggrounds` – Myōbokuzan nav.
- `newday` – strips toad companions, resets `bonus`.

## Database & files
None of its own. Uses `modules/specialtysystem/functions.php`; the shared Sage Mode code is in `modules/sage/functions.php` (copied from Shinobi Legends), used by the specialty module.

## Notes
- With the default `maxstack` of 4 the clone option (needs stack > 4) can never appear; raise `maxstack` to 5 or more to use it.
- The description uses an undefined `$doujutsu` variable, so it always shows the "cannot choose this AND another kekkei genkai" line. Exclusivity with Rinnegan and `maxstack` are not enforced (entry always `active`).
- The newday companion check `!isset($session['user']['companions'])` is effectively never true, so that "reset fix" line does nothing.
