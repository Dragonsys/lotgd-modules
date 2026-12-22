# Spooky Gold

`classic-lotgd/spookygold.php` · **Category:** Village Specials · **Version:** 0.7 · **Author:** Dan Norton
**Requires:** None

## Summary
A village special where the player spots a dark alley with a gem or gold coin lying in it. Usually a tiny reward, with small chances of a big cache, a monster fight, or embarrassment for running.

## Resurrection compatibility
**Not planned for conversion.** It is a seasonal special, and I decided not to offer holiday or seasonal modules on Resurrection Enhanced.

## What it does
- Village event with chance `rawchance`, until the player has made `visitmax` visits today (visits reset at new day).
- The player can go down the alley or ignore it (ignoring counts as a visit).
- In the alley there is a gem or a gold piece (50/50). Choices: pick it up, or run.
- **Gem** (roll 1-100): up to `beastchance` = the Bonemarrow Beast attacks; roughly the top `cachechance`% = 5 gems; otherwise 1 gem.
- **Gold**: up to `cachechance` = a cache of level x 159-211 gold; otherwise 1 gold.
- **Run**: `cowardicechance`% chance the player's partner sees them, -2 charm (min 0).
- **Bonemarrow Beast**: level+2, with the player's own attack, defense and max HP. The player cannot flee. Win: may try to pick up the gem again (re-rolls, so another beast can appear). Lose: not killed; HP set to 1, then -5 forest fights if more than 5 remain, otherwise -1 charm; news item.

## Settings
| Setting | Description | Default |
|---|---|---|
| cowardicechance | Percent chance something bad happens when running away (0-100) | 10 |
| visitmax | Number of times allowed to visit the alley per day | 3 |
| beastchance | Percent chance the beast attacks (0-100) | 10 |
| rawchance | Raw chance of seeing the alley (5-50) | 25 |
| cachechance | Chance of finding a cache of gems or gold (0-100) | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| visits | How many visits to the alley the player made today | 0 |

## Hooks
- `village` (event hook): chance `rawchance` while visits < `visitmax`, else 0.
- `newday`: resets `visits`.

## Database & files
None.

## Notes
- `visits` is declared as `bool` in the prefs list but is used as a counter; in the user editor it shows as a yes/no field.
- `spookygold_install()` has no `return true`.
- Uses `lib/partner.php` for the partner's name.
