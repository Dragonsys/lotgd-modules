# Health Bar

`classic-lotgd/healthbar.php` · **Category:** Stat Display · **Version:** 1.0 · **Author:** JT Traub
**Requires:** None

## Summary
Replaces the Hitpoints line in the character stats panel with a coloured health bar and/or numbers. Shows soul points instead while dead.

## Resurrection compatibility
**Not planned for conversion.** The game's character panel already has hitpoint and experience bars.

## What it does
- In "Vital Info", shows current HP (with temporary stat adjustments), optionally "/max", and optionally a 70px bar.
- Bar colour: green above 60%, yellow above 25%, red otherwise (greys/dark red when dead).
- When dead, shows Soulpoints against a max of level×5+50.
- If both number and bar are turned off, the stat reads "hidden".

## Settings
| Setting | Description | Default |
|---|---|---|
| showcurrent | Show current health number | Yes |
| showmax | Show max health (only if current is shown) | Yes |
| showbar | Show health level as a bar | Yes |

## Player preferences
None.

## Hooks
- `charstats` — builds the HP/soulpoints stat line.

## Database & files
None.

## Notes
- `$hicode` is set but unused; `healthbar_run()` is empty.
