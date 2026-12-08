# Donation Reminder

`improbable-island/modules/donationreminder.php` · **Category:** Administrative · **Version:** 2010-06-01 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Shows a one-time, long personal letter from the Improbable Island admin asking for donations to players who have loaded over 3,000 pages and never donated. The text is specific to Improbable Island and its admin, so it would need rewriting for another server.

## What it does
- When a player enters the village with `donation == 0`, `gentimecount > 3000` and has not seen the message, they are redirected to the letter page.
- The letter (by "CavemanJoe") explains the cost of running the game, the Island's forum URL, Supporter Points, Supply Crates and Extended Play. It is marked as seen as soon as it is shown; "Continue" returns to the village.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seenmsg | Player has seen the message | 0 |

## Hooks
- `village`: redirects eligible players to the letter once.

## Database & files
None. Text mentions `http://enquirer.improbableisland.com`.

## Notes
- Runs on stock core (uses only `donation` and `gentimecount`), but the content refers to Island-only features (Hunter's Lodge points, Supply Crates, Extended Play).
