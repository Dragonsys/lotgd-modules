# Vote

`classic-lotgd/jouninvote_multiple.php` · **Category:** Diplomacy · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A one-off multiple-choice poll from a Shinobi Legends story event: Mist players vote on which shop to "steal" from Wind Country or which facility to shut down for a month. A copy of `jouninvote` with different text.

## Resurrection compatibility
**Not planned for conversion.** Only useful on Shinobi Legends (a Naruto-themed server): a copy of `jouninvote`, the same hard-coded story poll with different text.

## What it does
- In the "Water Country" village, players of race Mist with more than 7 DKs see "<name>'s Meeting".
- Options (hard-coded): nothing, Petra's Tattoo Parlor, Bertold's Beasts, or shut down the clan halls / mission HQ / gardens for a month. Voting is free.
- One vote per player, never reset. Counts per option are kept serialized in the `votes` setting. The vote itself changes nothing in the game; staff act on the result.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name of the female owner | `` `yO`grihime `` |
| votes | Votes so far (view only, serialized) | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hadjouninvote_multiple | Has voted (view only) | (empty) |

## Hooks
- `village-Water Country` (priority 50) – adds the vote link.

## Database & files
None.

## Notes
- Tied to Shinobi Legends race and city names. A stray backtick at the end of the "Note" line may affect the colour of the following text.
