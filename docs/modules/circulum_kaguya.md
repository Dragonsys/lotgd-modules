# Circulum Vitae - Kaguya Ichizoku

`classic-lotgd/circulum_kaguya.php` · **Category:** Circulum Vitae · **Version:** 1.0 · **Author:** Gyururu, based on work by Oliver Brendel
**Requires:** circulum 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Circulum Vitae rebirth benefit for Shinobi Legends: the player is reborn into the Kaguya clan (Shikotsumyaku, bone weapons). Like the Hyuuga benefit, weapons are blocked and weapon damage is raised by training with Kimimaro.

## Resurrection compatibility
**Not planned for conversion.** The Kaguya benefit is an add-on of the unconverted Circulum Vitae rebirth system.

## What it does
- **Circulum hidden cave**: "Kaguya Ichizoku" in category "Taijutsu". Choosing it raises `stack` by 1.
- **Weapons**: while active, weapons are marked unavailable ("Your bones are deadly enough").
- **Training victory**: +1 weapon damage and +1 attack if weapon damage is below level + 1.
- **Training grounds** ("Go to Kimimaro"):
  - **Improve your Shikotsumyaku** – 2 in 3 chance of +1 weapon damage and +1 attack; failure locks training until the next new day. Repeatable on success while weapon damage is below 16.
  - **Idle Chitchat** – random line.
- **Bio**: "Born as Foot Soldier / Warlord of the Kaguya Ichizoku".

## Settings
| Setting | Description | Default |
|---|---|---|
| maxstack | How many times can this be stacked (1–10) | 2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| stack | Number of CVs the player has chosen this benefit | 0 |
| failure | Has he failed the Kaguya training today (declared but unused; the code uses `failed`) | 0 |

## Hooks
- `circulum-items`, `circulum-chosen` – offer and record the benefit.
- `biostat` – rank line.
- `training-victory` – weapon damage/attack gain.
- `modify-weapon` (priority INT_MAX) – blocks weapons.
- `traininggrounds` – Kimimaro nav.
- `newday` – resets `failed`.

## Database & files
None. The jutsu set is in `specialtysystem_kekkei_genkai_kaguya`.

## Notes
- Uses Shinobi Legends core hooks (`modify-weapon`, `training-victory`, `traininggrounds`).
- Exclusivity with `circulum_maito` and `maxstack` are not enforced (entry always `active`).
- Training odds are twice as good as Hyuuga's (2/3 vs 1/3).
- A leftover `debug($stack)` runs in the bio hook.
