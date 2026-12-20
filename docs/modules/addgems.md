# Add Gems module

`classic-lotgd/addgems.php` · **Category:** Village · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None

## Summary
A one-off giveaway: every player gets 2 gems once, on their next new day. Written for a November 2004 Child's Play charity thank-you.

## Resurrection compatibility
**Not planned for conversion.** A one-off giveaway written for one other server.

## What it does
On a player's first new day after the module is active, they receive 2 gems and a boxed message thanking players for Child's Play donations made "during November". The player is then flagged and never receives the bonus again.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| gotgems | Has the player received their gems yet | 0 |

## Hooks
- `newday` – grants 2 gems and shows the thank-you message once per player.

## Database & files
None.

## Notes
- The gem amount (2) and the message text are hard-coded; edit the source to reuse it for another event.
- To run it again you would need to reset the `gotgems` pref (e.g. uninstall/reinstall the module).
