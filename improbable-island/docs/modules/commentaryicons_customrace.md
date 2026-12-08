# Commentary Icons: Custom Race

`improbable-island/modules/commentaryicons_customrace.php` · **Category:** Commentary Icons · **Version:** 2010-06-29 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A Hunter's Lodge (donation points) purchase that lets a player set a custom race name shown on their comments, instead of their real race. It does not change game mechanics. On Improbable Island it was later replaced by `hunterslodge_customrace`.

## What it does
- **Lodge** ("Custom Race" heading):
  - First change costs `initialpoints` (default 500) donation points; later changes cost `extrapoints` (default 25). The link is greyed out if the player cannot afford it.
  - "Get permanent free Custom Race changes" costs `permanent` (default 1000) points; after that, changes are free.
- **Changing:** the player types up to 25 characters (backticks removed and run through `comment_sanitize()`), sees a preview, then confirms; points are charged on confirm. A blank name returns to the normal race.
- **Comments:** when a custom race is set, each new comment gets a race icon `images/icons/races/customrace.png` with "Male/Female <custom race>" as mouseover (overriding `commentaryicons_race`, since this hook runs later at priority 100).
- Adds a line to the Lodge points description.

## Settings
| Setting | Description | Default |
|---|---|---|
| initialpoints | Donator points needed for the first custom race change | 500 |
| extrapoints | Additional points for each later change | 25 |
| permanent | Points for free unlimited race changes | 1000 |
| totalpoints | Total points spent on this module | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| customrace | The player's custom race | (empty) |
| permanent | Player has permanent free changes | 0 |
| numchanges | Number of times the player has changed their custom race | 0 |

## Hooks
- `postcomment` (priority 100) – adds the custom race icon.
- `lodge` – purchase navs.
- `pointsdesc` – Lodge description line.

## Database & files
- Expects `images/icons/races/customrace.png` (not in this repo).
- Changes `accounts.donationspent`.

## Notes
- Needs Improbable Island's commentary rewrite (`postcomment` with `$args['info']`) and `comment_sanitize()`. The Lodge part uses stock hooks.
- Superseded on II by `hunterslodge_customrace`, which uses the same `customrace` pref name; do not run both.
- Point checks happen only when the Lodge links are built; the confirm step charges without re-checking. The amounts come from settings, not from the form, so this is not exploitable, but a player can end up with `donationspent` above `donation` if points were spent in between.
- The permanent purchase is not added to `totalpoints`.
- The pointsdesc text does not mention the permanent option.
