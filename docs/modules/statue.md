# Village Statue

`classic-lotgd/statue.php` · **Category:** Village · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None

## Summary
Flavor module that honours the most recent dragon slayer with a statue in the capital and, optionally, a line on the login page.

## Resurrection compatibility
**Not planned for conversion.** It is a flavor module that only puts up a statue of the latest dragon slayer.

## What it does
- In the capital's village description: if no one has killed the dragon yet, shows a statue of "MightyE"; otherwise says a statue is being built for the newest hero, by name.
- On the home/login page (if `showonindex`): "The most recent hero of the realm is: <name>".
- Whenever any player kills the dragon, they become the hero.

## Settings
| Setting | Description | Default |
|---|---|---|
| hero | Who is the statue of? (account id) | (empty) |
| showonindex | Should the last dragonkill be shown on the home page? | Yes |

## Player preferences
None.

## Hooks
- `village-desc`: statue text in the capital.
- `index`: latest hero line on the home page.
- `dragonkill`: sets `hero` to the player and clears the cached name.
- `namechange`: clears the cached name if the hero renamed.

## Database & files
No tables. Reads `accounts.name` (cached as `lasthero`).

## Notes
- If the hero's account is deleted the name shows blank.
- No `statue_run` function; the module has no page of its own.
