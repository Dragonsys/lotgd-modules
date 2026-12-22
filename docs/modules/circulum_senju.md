# Circulum Vitae - Mokuton

`classic-lotgd/circulum_senju.php` · **Category:** Circulum Vitae · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** circulum 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Circulum Vitae rebirth benefit for Shinobi Legends: Mokuton (wood release). The module tracks the pick count, shows a bio rank and adds a chat-only trainer (Yamato); the jutsu come from a separate specialty module.

## Resurrection compatibility
**Not planned for conversion.** The Senju benefit belongs to the Circulum Vitae rebirth system, which is left unconverted with all its add-ons.

## What it does
- **Circulum hidden cave**: "Mokuton" in category "Elemental Jutsus". Choosing it raises `stack` by 1.
- **Training grounds** ("Go to Yamato"): **Idle Chitchat** only.
- **Bio**: "Born as <rank> of the Forest": Woodie, Bigwood, Yamato, Senju.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxstack | How many times can this be stacked (1–10) | 4 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| stack | Number of CVs the player has chosen this benefit | 0 |

## Hooks
- `circulum-items`, `circulum-chosen` – offer and record the benefit.
- `biostat` – rank line.
- `traininggrounds` – Yamato nav.
- `training-victory` – registered but not handled.
- `newday` – resets an unused `failed` pref.

## Database & files
None. Wood jutsu are in a separate specialtysystem module.

## Notes
- Exclusivity is checked against `circulum_kaguya` (copy-paste from the taijutsu modules) instead of `circulum_hyouton`, though the message talks about Ice; in any case the entry is always `active`, so neither exclusivity nor `maxstack` is enforced.
