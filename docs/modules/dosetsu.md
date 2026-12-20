# Fight vs Dosetsu

`classic-lotgd/dosetsu.php` · **Category:** Forest Specials · **Version:** 1.00 · **Author:** fabian2_de, written for Somtaaw
**Requires:** None
**Source:** dosetsufight.zip from dragonprime-reborn.ca

## Summary
An unfinished German forest special template: the sword master Dosetsu can be listened to (experience) or fought. The story text is placeholder ("bla bla bla ... anpassen" = "customise this") and the fight has no result handling, so it is not usable as shipped.

## Resurrection compatibility
**Not planned for conversion.** An unfinished forest event template (in German) that was never completed.

## What it does
Forest special, weight 100. Choices:
- **Listen to him** ("Höre ihm zu"): below level 15, gain 25–250 experience. At level 15, lose `charmlose` (2) charm.
- **Leave** ("Verlasse diesen Ort"): 1 in 3 chance to leave; otherwise Dosetsu blocks the way and the player must fight.
- **Face Dosetsu** ("Stelle dich Dosetsu"): a fight against a creature 4 levels higher with the player's attack +10% and 90% of the player's max HP, plus a 30-round sword buff that hits the player each round with several "minions" (damage based on DKs). Fleeing is refused.

## Settings
| Setting | Description | Default |
|---|---|---|
| charmlose | Charm points lost if the player is level 15 and tries to listen | 2 |

## Player preferences
None.

## Hooks
- Event hook `forest` – the encounter, chance 100.

## Database & files
None.

## Notes
- Victory and defeat only clear the fight; no reward, death handling or navigation is added, so the player is left on a page with no links after the fight. The description promises "many exp" for a win, which is not implemented.
- Dosetsu's defence uses `$session['user']['defence']` (misspelt), so it is always 0.
- The minion count is a random number from level − 3 to level, which is zero or negative at low levels.
- The level-15 debuglog prints a literal `%s`.
- All player text is German placeholder text.
