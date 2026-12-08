# Tips

`improbable-island/modules/tips.php` · **Category:** Stat Display · **Version:** 2009-07-21 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Shows one fixed hint in the stats panel: "Have a good look around the Museum - there's more there than meets the eye." Runs on stock core, but the hint is specific to Improbable Island.

## What it does
- Adds a "Tips" stat block with the hard-coded tip text. To change it, edit the source.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| itemstaken | Number of items taken today | 0 |

This pref (titled "Human Council Loot user prefs") is copied from another module and not used.

## Hooks
- `charstats` – shows the tip.

## Database & files
None.

## Notes
- The tip HTML uses `<td colspan=2>` inside `setcharstat()`, which can break the stats table layout in some templates.
