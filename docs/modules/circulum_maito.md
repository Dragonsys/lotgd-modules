# Circulum Vitae - Hachimon Tonkou

`classic-lotgd/circulum_maito.php` · **Category:** Circulum Vitae · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** circulum 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Circulum Vitae rebirth benefit for Shinobi Legends: the player becomes a taijutsu fighter trained by Maito Gai (the Eight Gates). Weapons are blocked and fist damage is raised by training.

## Resurrection compatibility
**Not planned for conversion.** Like the rest of the Circulum Vitae add-ons, this taijutsu benefit is left unconverted with the rebirth system.

## What it does
- **Circulum hidden cave**: "Hachimon Tonkō" in category "Taijutsu". Choosing it raises `stack` by 1. The text says one pick unlocks 5 gates and the second unlocks all.
- **Weapons**: while active, weapons are marked unavailable.
- **Training victory**: +1 weapon damage and +1 attack if weapon damage is below level + 1.
- **Training grounds** ("Go to Gai"):
  - **Improve your Fists** – 2 in 3 chance of +1 weapon damage and +1 attack; failure (with a joke about push-ups) locks training until the next new day. Repeatable on success while weapon damage is below 16.
  - **Idle Chitchat** – random line.
- **Bio**: "Born as Lee / Gai of the Lotus".

## Settings
| Setting | Description | Default |
|---|---|---|
| maxstack | How many times can this be stacked (1–10) | 2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| stack | Number of CVs the player has chosen this benefit | 0 |

## Hooks
- `circulum-items`, `circulum-chosen` – offer and record the benefit.
- `biostat` – rank line.
- `training-victory` – weapon damage/attack gain.
- `modify-weapon` (priority INT_MAX) – blocks weapons.
- `traininggrounds` – Gai nav.
- `newday` – resets `failed`.

## Database & files
None. The gates themselves are implemented in a separate specialty module, not here.

## Notes
- Uses Shinobi Legends core hooks (`modify-weapon`, `training-victory`, `traininggrounds`).
- Exclusivity with `circulum_kaguya` and `maxstack` are not enforced (entry always `active`).
- The `failed` pref it uses is not declared in `prefs`.
