# Name Color Change

`classic-lotgd/namecolorchange.php` · **Category:** Lodge · **Version:** 1.2 · **Author:** Billie Kennedy
**Requires:** None
**Source:** namecolorchange.zip from dragonprime-reborn.ca

## Summary
A Hunter's Lodge perk that lets donators recolor their character name (same letters, new color codes) once they reach a donation threshold, and again every additional block of points. It does not spend points.

## Resurrection compatibility
**Not planned for conversion.** I decided against converting this recolouring perk.

## What it does
- "Custom Name Colors" appears in the Lodge when total donation points >= `ninitialpoints` + (changes bought so far x `nextrapoints`).
- The player types the name with color codes (max 25 characters in the form). The preview rejects it unless, with colors stripped, it equals the current base name. On confirm the name is set via `change_player_name()` (title kept) and the purchase counter goes up.
- Adds a description line to the Lodge points list.

## Settings
| Setting | Description | Default |
|---|---|---|
| ninitialpoints | Donator points needed for the first change | 5000 |
| nextrapoints | Additional points needed for each later change | 1000 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| ntimespurchased | How many name color changes have been bought | 0 |

## Hooks
- `lodge`: nav link if eligible.
- `pointsdesc`: description line.

Fires `namechange` after a change.

## Database & files
None.

## Notes
- The final name travels in the confirm link's query string; forced navigation keeps it equal to the previewed value.
- Any color codes are allowed, including ones a server may not want (e.g. black on black).
- The eligibility check is only in the Lodge link; the run pages don't repeat it.
