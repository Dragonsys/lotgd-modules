# Tournaments

`classic-lotgd/tournaments.php` · **Category:** General · **Version:** 1.1 · **Author:** Seeker
**Requires:** None
**Source:** tournaments.zip from dragonprime-reborn.ca

## Summary
A simple notice board page: a "Tournaments" link in the village shows a fixed intro and an admin-written description of this week's tournament. No game mechanics.

## Resurrection compatibility
**Not planned for conversion.** A link to one text page.

## What it does
- Adds **Tournaments** under "Other" in every village.
- The page shows a hard-coded intro ("TFR Tournaments will be posted here...") followed by the `tourneyinfo` text, and a link back to the village.

## Settings
| Setting | Description | Default |
|---|---|---|
| tourneyinfo | What is this tournament about (text area) | enter the tournament info here |

## Player preferences
None.

## Hooks
- `village` – nav link.

## Database & files
None.

## Notes
- The intro text names "TFR" (the author's server); edit the source to change it.
- `tourneyinfo` is passed to `output()` as the format string, so a `%` in it can break the display.
- Sets `allowanonymous`, which is unnecessary; the page only shows the admin text.
- Broken markup `<fontsize='+3'>`.
