# User-Run Booth

`classic-lotgd/constand.php` · **Category:** Village · **Version:** 0.1 · **Author:** Chris Vorndran
**Requires:** None
**Source:** constand.zip from dragonprime-reborn.ca

## Summary
A village booth run by a chosen player (usually staff), who posts what the booth is "offering" while other players leave requests in its commentary. The module itself gives nothing out; the owner handles requests by hand.

## Resurrection compatibility
**Not planned for conversion.** It is a booth that the owner runs by hand.

## What it does
- **Village** (market nav, in `staloc`, only while `open` is on): "<owner>'s Booth". The owner is the first account with the `back` pref set.
- **Entering**: a short description of the owner and a sign showing the current offer (`curgive`).
- **Backroom** (owner only): a textarea to change the offer text.
- **Commons**: a commentary area (section `sta`) for requests, which also appears in the moderation list.

## Settings
| Setting | Description | Default |
|---|---|---|
| open | Is the Booth open? | 0 |
| curgive | What is the Booth currently giving? | empty |
| staloc | Location of the Stand | main village |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| back | Does this user run the Booth? | 0 |

## Hooks
- `village`: booth nav.
- `changesetting`: follows a village rename.
- `moderate`: adds the `sta` section to moderation.

## Database & files
Uses `commentary` (section `sta`); uninstall deletes that section's comments.

## Notes
- Set an owner (`back`) before opening the booth, or the name shows blank.
- Every hook call runs a query to find the owner, including on each village page view.
