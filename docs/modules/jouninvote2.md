# Vote

`classic-lotgd/jouninvote2.php` · **Category:** Diplomacy · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A one-off yes/no poll from a Shinobi Legends story event: Sound players vote on whether to offer mercenary support to Water Country.

## Resurrection compatibility
**Not planned for conversion.** Only useful on Shinobi Legends (a Naruto-themed server): a one-off story poll hard-coded to that server's villages and countries.

## What it does
- In the "Rice Field Country" village, players of race Sound with more than 7 DKs see "<name>'s Sound Meeting".
- The question is hard-coded; the player votes Yes or No once (never reset). Counts go into the `Yes` and `No` settings.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name of the female owner | `` `yP`Rarissa `` |
| Yes | Voted Yes (view only) | (empty) |
| No | Voted No (view only) | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hadjouninvote2 | Has voted (view only) | (empty) |

## Hooks
- `village-Rice Field Country` (priority 50) – adds the vote link.

## Database & files
None.

## Notes
- The vote step subtracts an undefined `$cost` from gold (no actual change, but a PHP notice).
- Tied to Shinobi Legends race and city names; see also `jouninvote` and `jouninvote_multiple`.
