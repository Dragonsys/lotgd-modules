# Training Grounds (Bleach)

`classic-lotgd/training_bleach.php` · **Category:** Training · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** specialtysystem 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Bleach-themed "Training Grounds" page off the training master's yard where players pay gold to raise attack or defense, switch their active specialty-system specialty, and suspend or restore their mount buff. Meant for Shinobi Legends' specialty system.

## Resurrection compatibility
**Not planned for conversion.** Naruto or Bleach content for a system that is not converted or not planned.

## What it does
- **Training yard** (`train.php`, main view or after a question): a "Training Grounds" nav.
- The grounds page (with an `addimages` header image if that module is active) offers:
  - **Switch your specialty** (if `specialtysystem` is active) – costs `level × 75` gold. A drop-down lists specialties registered with the specialty system that the player's dragon kills allow, excluding disabled ones (requirement -1) and the current one. Choosing one makes it the active specialty and sets the core `specialty` field to `SS`. Old skills are kept.
  - **Summon / Unsummon your mount** (only if the player has a `mount` buff) – costs half of `level × 75` gold; suspends or restores the mount buff.
  - **Train your Offensive Zanpakutou Skills** – +1 attack and +1 `weapondmg`. Cost comes from a fixed table indexed by the current `weapondmg` (48, 225, 585, 990, … up to 32,000 gold); other modules can change it via `training-costs-o`. 1 in 11 chance of +20 favour.
  - **Train your Defensive Zanpakutou Skills** – the same for defense/`armordef` (hook `training-costs-d`); 1 in 11 chance of 2–20 favour.
  - Training links are offered only while `weapondmg`/`armordef` is below 25 and their sum below 30, and the "Train Yourself" link only when the player can afford it.
  - **Wise Man – Ask...** – shows one of ten sayings, chosen by the day of the month.

## Settings
None.

## Player preferences
None.

## Hooks
- `footer-train` – adds the Training Grounds link.

Calls `traininggrounds`, `training-costs-o` and `training-costs-d` for other modules.

## Database & files
No tables. Uses `modules/specialtysystem/datafunctions.php` and core `lib/battle-skills.php`; optional image `modules/addimages/header-train.gif`.

## Notes
- **Specialty switch trusts POST:** `setspecialty` stores whatever `ssystem` value is posted without checking it against the offered list, so a player can edit the form to pick a specialty whose dragon-kill requirement they do not meet, one marked disabled, or an arbitrary string.
- Training raises `weapondmg`/`armordef` directly. On a server with normal weapon/armor shops, buying new equipment resets those fields to the item's value, so the trained points are lost (and later trainings become cheap again). This fits Shinobi Legends' setup, not a stock game.
- The train and summon steps never look at gold or the 25/30 caps again; they count on the nav offering only affordable, allowed links.
- The defensive debuglog line says "+1 attack".
