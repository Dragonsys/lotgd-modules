# Polling For Propositions

`classic-lotgd/polling.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** None
**Source:** polling.zip from dragonprime-reborn.ca

## Summary
A simple two- or three-option poll for staff, shown in the Superuser Grotto (e.g. "Hiring New Staff: Yes/No").

## Resurrection compatibility
**Not planned for conversion.** A poll for staff in the grotto, not a poll for players, so it stays unconverted.

## What it does
- While `isactive` is on, the Grotto shows "Poll For: <subject>" under "*Check Often*".
- The poll page shows the subject, the optional blurb and one lever per option; each user can vote once. Anyone can view the results (vote counts per option).
- Megausers can wipe the poll: resets all counts and votes and deactivates it.

## Settings
| Setting | Description | Default |
|---|---|---|
| isactive | Poll active | 0 |
| subject | Subject line | Hiring New Staff |
| blurb | Description | (empty) |
| one / two / three | Option texts (three optional) | Yes / No / (empty) |
| voteone / votetwo / votethree | Vote counts (view only) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasvote | Has voted | 0 |

## Hooks
- `superuser`: poll nav.

## Database & files
No tables.

## Notes
- Only users who can reach the Grotto can vote; it is not a player poll.
- The vote ops do not check `hasvote` again; they rely on the navigation only being shown to players who have not voted.
- Typo `%s3` prints a literal "3" after option one when three options exist.
