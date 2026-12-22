# Die Fallgrube (The Pit Trap)

`classic-lotgd/fallgrube.php` · **Category:** Fertigkeiten - Wald · **Version:** 1.0 · **Author:** Michael Jandke
**Requires:** fertigkeiten 1.0, alignment 1.12
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
German forest special for the "Fertigkeiten" (skills) system: the player falls into a concealed pit and must climb out (a Climbing skill check), wait, shout for help or give up. Outcomes range from experience to an ogre fight or death. Once per day per player.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting this pit event.

## What it does
- Forest special (weight 100, at most once per game day). After a crack in the undergrowth, "walk on carefully":
  - 10%: you spot the pit – gain 10–20% of the experience needed for your level.
  - 90%: you fall in; 30% chance to lose 10% of max HP (not below 1). Then choose:
- **Klettern (climb)**: a `probe()` check against the player's `klettern` (climbing) skill, modified by exhaustion and adrenaline. Critical success: escape via a root. Critical failure: broken neck – death (all gold, 10% experience, news). Otherwise by margin: big fail −40% max HP, fail −25% max HP, near miss, success with −6% max HP, clean success. Each failure adds exhaustion; if HP would drop to 0 you die.
- **Warten (wait, −1 forest fight)**: 1–10 roll: 1 = an ogre either misses you or drags you out to fight; 2–3 = adrenaline boost for the next climb; 4–9 = nothing (rest, exhaustion recovers); 10 = a ranger rescues you for 25% of your gold. The 4th wait always rescues. With no forest fights left, a forester rescues you for free.
- **Rufen (shout)**: 3 in 7 someone appears ("plead for help"); 4 in 7 an ogre pulls you out and attacks. If `mod_rp` is active, 1 in 6 shouts posts a system comment in the `village` commentary.
- **Flehe (plead)**: a random logged-in player is named as the passer-by. Your spouse always rescues you; an evil-aligned player (below the alignment module's `evilalign`) laughs and leaves; a good one (above `goodalign`) rescues you; a neutral one 50/50. If nobody is online, "Balduin der Förster" rescues you. Rescue costs 1 forest fight.
- **Ogre fight**: "Blutrünstiger Oger" (your level, attack ×1.25, defence ×0.75, HP ×1.3 max HP). Win: 50% nothing, 25% 20–40 × level gold, 25% 5–10% of level experience. Lose: death, all gold and 10% experience, news.
- **Einsehen (give up)**: honourable suicide – death, news entry, all gold lost but converted to experience at gold/10.
- After climbing out: cover the pit again (alignment −2) or mark it (alignment +2).

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| anzahlwarten | How often the player has waited | 0 |
| hadevent | Had the event today? | 0 |

Also stores undeclared prefs `erschoepfung` (exhaustion) and `adrenalin`.

## Hooks
- `newday` – resets `hadevent`.
- Event hook `forest` – the pit (chance 100 unless already had today).

## Database & files
No tables. Needs `lib/fert.php` from the fertigkeiten package (in this repo at `modules/fertigkeiten/lib/fert.php`, to be copied to the game's `lib/`) for `get_fertigkeit()` and `probe()`.

## Notes
- `ogre_fight()` is declared as a named function inside `fallgrube_runevent()`; if the event function ran twice in one request PHP would fail with "Cannot redeclare".
- `elseif($erschoepfung=-5)` is an assignment, so the third exhaustion message always shows instead of the last one (text only).
- The village system comment is hard-coded to the `village` section (noted in the source as not multi-city compatible).
- Source header (German) asks that servers using the skill system publish their changes and e-mail the authors.
