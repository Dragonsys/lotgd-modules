# Village Stocks

`classic-lotgd/stocks.php` · **Category:** Village · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None

## Summary
A flavor item in the capital: a set of stocks that one player at a time can get stuck in by examining them, freeing whoever was there before.

## Resurrection compatibility
**Not planned for conversion.** A flavour item with no real effect.

## What it does
- In the capital's village description, shows the stocks with an "Examine Stocks" link: empty, or with the current victim's name.
- Clicking it frees the current victim and traps the clicking player (stored as `victim`). The trapped player sees a description of being mocked by children.
- There are no gameplay effects; it only changes text. Being "stuck" does not stop the player from doing anything.

## Settings
| Setting | Description | Default |
|---|---|---|
| victim | Who is in the stocks? (account id) | (empty) |

## Player preferences
None.

## Hooks
- `village-desc`: shows the stocks and handles `village.php?op=stocks`.
- `dragonkill`, `namechange`: clear the cached victim name if the victim's name changed.

## Database & files
No tables. Reads `accounts.name` (cached as `stocks`). Calls a custom `stocksenter` hook when a player gets trapped, for other modules to react.

## Notes
- If the victim's account is deleted, the name shows blank.
