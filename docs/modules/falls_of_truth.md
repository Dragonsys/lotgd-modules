# The Falls of Truth

`classic-lotgd/falls_of_truth.php` · **Category:** Village · **Version:** 1.0 · **Author:** Kurt Mills
**Requires:** None declared (uses the alignment module)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A once-a-day village location where the player fights their "true self" and their alignment shifts by one point, good or evil at random.

## What it does
- "Falls of Truth" link in the tavern nav section of the configured village (default the capital; the code comment says Kumogakure on Shinobi Legends).
- Once per game day the player can "Face your true self". Flavour text depends on current alignment (evil, neutral, good), then a 50/50 roll changes the alignment module's `alignment` pref by -1 (more evil) or +1 (more good).
- After that the falls are closed for the day.
- If the village is renamed, the location setting follows.

## Settings
| Setting | Description | Default |
|---|---|---|
| falls_of_truthloc | Where the falls appear | village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seentoday | Has the player been to the falls today | 0 |

## Hooks
- `village`: adds the link in the right village.
- `newday`: resets `seentoday`.
- `changesetting`: follows village renames.

## Database & files
None.

## Notes
- Reads and writes the `alignment` module's settings and pref but does not list it in "requires"; without it the visit does nothing useful.
- The text for evil players says "the evil in you heart" (typo in the original).
