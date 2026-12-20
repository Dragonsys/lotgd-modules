# Hall of Myths

`classic-lotgd/hallofmyth.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Zachery Delafosse
**Requires:** None
**Source:** hallofmyth.zip from dragonprime-reborn.ca

## Summary
A forest event at a temple altar where the player can pray, offer all their gold, or sacrifice themselves. Outcomes are large swings, including a free 16–20 damage weapon, so it is generous for a forest special.

## What it does
Forest special event (weight 60). "Do you continue?" Yes/No; at the altar:
- **Pray**: 1 in 15 chance of no answer (all forest fights lost); otherwise one of three equally likely results: +5–15 forest fights, +5–10% experience, or hitpoints set to twice max HP.
- **Offer Gold** (all gold on hand; nothing happens with 0 gold), one of three:
  - gold taken;
  - gold x1.2;
  - gems = gold / 900–1100, minimum 2. The gold is kept.
- **Sacrifice Yourself**:
  - 1 in 4: weapon replaced by a random "Spirit/Angel/Demon Slayer/s Bane/'s Sword" with 16–20 damage (value 0) and full HP, with a news line.
  - Otherwise: forest fights set to 0 and HP to 1.
- **Run Away / No**: nothing happens.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 60).

## Database & files
None.

## Notes
- The sacrifice weapon (16–20 damage, above the 15 of the best shop weapon) is a big power jump for a 25% roll; the gold-to-gems result also returns the gold.
- The 1-in-15 "no answer" roll runs after the main roll, so the actual odds are about 31% each for the three good results and 7% for losing all fights.
- Calls `page_header()` inside the event and uses `rand()`/`addnews` with untranslatable concatenated strings. The header comment mentions a "die" outcome that is not implemented.
- Has no `dohook` function (not needed since it registers no hooks).
