# Die Jagd (The Hunt)

`classic-lotgd/jagd.php` · **Category:** Fertigkeiten - Wald · **Version:** 1.0 · **Author:** Michael Jandke
**Requires:** fertigkeiten 1.0 (Oliver Wellinghoff and Michael Jandke)
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
A German-language forest event for the "Fertigkeiten" (skills) system: the player stalks a game animal and shoots it with a bow, using their Bogen (bow) and Schleichen (sneaking) skills. A good shot pays gold for the pelt.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- Random forest event (weight 100). A random animal is chosen: deer, boar, fox (value ×1.2) or stag (×1.5), starting at a distance of 25 (shown as about 56–64 m).
- **Shoot (Schiessen):** a bow skill check with the distance as a penalty (`probe(bogen, -distance)` from `lib/fert.php`: skill + modifier − roll of 0–100).
  - Critical success (roll ≤ 2.5): perfect shot, level × 90 × value × 4 gold.
  - Critical failure (roll ≥ 97.5): the bowstring snaps, lose 6% of max HP (not below 1).
  - Otherwise by result: below −25 a miss; −25 to 0 the animal is wounded and flees; 0–25 → level × result × value gold; 25–50 → ×2; 50+ → ×4.
- **Sneak closer (Anschleichen):** a sneaking check where closeness makes it harder. Above +25 the distance drops by 25 (down to −25, which gives a bonus to the shot); −25 to +25 no progress; below −25 or a critical failure scares the animal away. A critical success puts the player as close as possible.
- **Leave:** the animal is left in peace; +1 alignment if the alignment module is active.

## Settings
None.

## Player preferences
None declared. The code stores undeclared prefs `entfernung` (distance) and `schlüssel` (chosen animal).

## Hooks
- Event hook `forest` – the hunt (chance 100).

## Database & files
Uses `lib/fert.php` (`get_fertigkeit`, `probe`), shipped in `modules/fertigkeiten/lib/fert.php` and to be copied to the game's `lib/`. German documentation: `modules/fertigkeiten/dokumentation.txt`.

## Notes
- All text is German.
- `align()` is called without loading `modules/alignment/func.php`; unless another module has already loaded it, choosing "Leave" with alignment active causes a fatal error.
- Unlimited sneak attempts while the check stays in the middle band.
