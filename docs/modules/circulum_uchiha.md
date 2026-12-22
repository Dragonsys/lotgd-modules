# Circulum Vitae - Uchiha Ichizoku

`classic-lotgd/circulum_uchiha.php` · **Category:** Circulum Vitae · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** circulum 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Circulum Vitae rebirth benefit for Shinobi Legends: the Uchiha clan (Sharingan). It grants five specialty increments once per dragon kill and adds a chat-only trainer (Sasuke); the "Uchiha Techniques" specialty is a separate module.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting Circulum Vitae, so the Uchiha benefit is left out with the other add-ons.

## What it does
- **Circulum hidden cave**: "Uchiha Ichizoku" in category "Doujutsu". Choosing it raises `stack` by 1. The text notes the Mangekyō Sharingan needs two picks.
- **New day**: the first new day after each change in dragon kill count calls core `increment_specialty()` five times (for the player's current specialty).
- **Training grounds** ("Go to Sasuke"): **Idle Chitchat** only.
- **Bio**: "Born as <rank> of the Uchiha Ichizoku": Initiate, Honoured Member, Master, Grand Master.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxstack | How many times can this be stacked (1–10) | 4 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| stack | Number of CVs the player has chosen this benefit | 0 |
| dkgot | DK count when the bonus was last given (view only) | (empty) |

## Hooks
- `circulum-items`, `circulum-chosen` – offer and record the benefit.
- `biostat` – rank line.
- `traininggrounds` – Sasuke nav.
- `newday` – per-DK specialty bonus.

## Database & files
None. Uses core `lib/increment_specialty.php`.

## Notes
- The description promises "Fire with 5 use points every day"; the code gives five increments of the current specialty once per DK, not daily and not specifically Fire.
- Exclusivity with `circulum_hyuuga` and `maxstack` are not enforced (entry always `active`).
