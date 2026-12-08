# Race - Generic Human

`modules/racegeneric.php` · **Category:** Theming · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (gemdust_wayback)

## Summary
For servers without races: every character silently becomes "Human" with no bonuses, and the race selection step is skipped.

## What it does
- At race selection (`chooserace`), it sets the race to "Human" and redirects straight back to `newday.php`, so the player never sees a choice.
- Human characters die in the mine with `minedeathchance`% (default 40).
- On each new day, if the cities module is active, the player's home city is set to the capital (`villagename`).
- Uninstall resets all "Human" characters to the unknown race.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance for Generic Humans to die in the mine | 40 |

## Player preferences
None.

## Hooks
- `racenames`: registers "Human".
- `raceminedeath`: mine death chance and save text.
- `chooserace`: forces Human and redirects.
- `newday`: resets home city to the capital.

## Database & files
None (uninstall updates `accounts.race`).

## Notes
- The header comments say to disable Cedrik's transmutation potion and uninstall all other race modules first. With another race module active, the forced redirect would skip that module's choices.
- The comment says the home city defaults to "Degolburg"; the code actually uses the `villagename` game setting.
- It uses the race name "Human", the same as the core racehuman module, so the two should not be active together.
