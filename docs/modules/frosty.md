# Frosty the Snowman

`classic-lotgd/frosty.php` · **Category:** Village Specials · **Version:** 1.0 · **Author:** Talisman
**Requires:** None

## Summary
Seasonal (winter) village event: a crying girl asks the player to help rebuild her melted snowman. Helping costs a turn and gives a small reward; refusing can bring small penalties.

## Resurrection compatibility
**Not planned for conversion.** A winter event like this one falls under my decision not to offer seasonal modules on Resurrection Enhanced.

## What it does
- Village event in the village set by `frostyloc`, with event chance `rawchance` (0 elsewhere).
- If the player already rebuilt Frosty today, they just see the girl dancing with the snowman.
- **Talk to the kid:** with turns left, choose to rebuild or not. With no turns, someone else helps and nothing happens.
  - **Rebuild** (costs 1 turn): one of +2 forest fights, +1 gem, or 20 x level gold (equal odds). Marks Frosty as rebuilt for the day.
  - **Don't help** (roll 1-4): bobsled hits you for 30% of current HP (min 1 left); lose 1 forest fight (or 1 charm if no turns); lose 40% of gold on hand; or nothing.
- **Ignore the kid:** 1 in 4 chance of slipping on ice for 10% of current HP; otherwise nothing.

## Settings
| Setting | Description | Default |
|---|---|---|
| rawchance | Raw chance of encountering Frosty (5-100) | 50 |
| frostyloc | Where does Frosty appear | capital village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seentoday | Has the player rebuilt Frosty today | No |

## Hooks
- `village` (event hook) — chance `rawchance` in `frostyloc`.
- `newday` — resets `seentoday`.

## Database & files
None.

## Notes
- `frosty_install()` has no `return true;` (it returns nothing), unlike other modules.
- There is no `changesetting` handling, so renaming the capital leaves `frostyloc` pointing at the old name.
- The charm loss in "Don't help" can take charm below 0.
