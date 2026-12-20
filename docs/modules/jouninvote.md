# Vote

`classic-lotgd/jouninvote.php` · **Category:** Diplomacy · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A one-off, hard-coded player poll from a Shinobi Legends story event: Leaf and Wind players vote on how much to pay Rice Field Country for help in a war.

## Resurrection compatibility
**Not planned for conversion.** Only useful on Shinobi Legends (a Naruto-themed server): a one-off story poll hard-coded to that server's villages and countries.

## What it does
- In the "Wind Country" and "Fire Country" villages, players of race Leaf or Wind with more than 7 DKs see "<name>'s Meeting".
- The question and five options (from "Nothing" up to "500,000 gold and 800 gems") are hard-coded. Voting costs nothing.
- Each player can vote once, ever (no reset). Results are stored in the `votes` setting as a serialized count per option; the text says results will be announced in the MoTD.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name of the female owner | `` `yO`grihime `` |
| votes | Votes so far (view only, serialized) | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hadjouninvote | Has voted (view only) | (empty) |

## Hooks
- `village-Wind Country`, `village-Fire Country` (priority 50) – add the vote link.

## Database & files
None.

## Notes
- Tied to Shinobi Legends race and city names; to reuse it, edit the question, options, hooks and race check in the code, and clear the `hadjouninvote` prefs for a new poll.
- Sister modules: `jouninvote2` (yes/no vote) and `jouninvote_multiple` (Mist players).
