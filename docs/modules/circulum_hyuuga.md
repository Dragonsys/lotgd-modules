# Circulum Vitae - Hyuuga Ichizoku

`classic-lotgd/circulum_hyuuga.php` · **Category:** Circulum Vitae · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** circulum 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Circulum Vitae rebirth benefit for Shinobi Legends: the player is reborn into the Hyuuga clan (Byakugan, Jyuuken). They cannot use weapons but instead raise their bare-hand weapon damage through training. The "Hyuuga Techniques" specialty comes from a separate module.

## Resurrection compatibility
**Not planned for conversion.** Circulum Vitae is not being converted, and the Hyuuga benefit goes with it like every other add-on.

## What it does
- **Circulum hidden cave**: offered as "Hyūga Ichizoku" in the category "Doujutsu". Choosing it raises `stack` by 1.
- **Weapons**: while active, the `modify-weapon` hook marks weapons unavailable and prints a note that a Jyuuken user needs no weapon.
- **Training victory**: each time the player beats their master, if weapon damage is below level + 1, weapon damage and attack go up by 1.
- **Training grounds** ("Go to Neji"):
  - **Improve your Jyuuken** – 1 in 3 chance to gain +1 weapon damage and +1 attack; on failure training is locked for the rest of the day. On success the player may train again immediately. Only offered while weapon damage is below 16.
  - **Idle Chitchat** – random line.
- **Bio**: "Born as <rank> of the Hyuuga Ichizoku": Initiate, Honoured Member, Master, Grand Master.
- New day clears the training failure flag.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxstack | How many times can this be stacked (1–10) | 4 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| stack | Number of CVs the player has chosen this benefit | 0 |
| failure | Has he failed the Hyuuga training today (declared but unused; the code uses an undeclared `failed` pref) | 0 |

## Hooks
- `circulum-items`, `circulum-chosen` – offer and record the benefit.
- `biostat` – rank line in the bio.
- `training-victory` – +1 weapon damage/attack after beating the master.
- `modify-weapon` (priority INT_MAX) – blocks weapon purchase.
- `traininggrounds` – Neji nav.
- `newday` – resets `failed`.

## Database & files
None. Specialty "Hyuuga Techniques" is in `specialtysystem_kekkei_genkai_hyuuga`.

## Notes
- `modify-weapon`, `training-victory` and `traininggrounds` are Shinobi Legends core hooks, not in standard 1.1.x.
- The exclusivity with Uchiha and the `maxstack` limit are only shown in the text; the entry is always `active`, so they are not enforced by this module.
- Training success repeats in the same day until the first failure, so a lucky player can gain several points at once (cap 16 weapon damage).
