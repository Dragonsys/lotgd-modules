# Name Change Alert

`classic-lotgd/changenamealert.php` · **Category:** Administrative · **Version:** 0.1 · **Author:** dying
**Requires:** changename 1.13

## Summary
Companion to `changename`: locks out players who are still using a forced placeholder name (the changename "basename" plus a number) until they petition for a new name. Meant to be enabled only temporarily.

## Resurrection compatibility
**Not planned for conversion.** It only works alongside `changename`, which is not planned, so it is left out too.

## What it does
When a player reaches the village or forest, if their base name is exactly changename's `basename` followed by a number from 1 to `alertnum` (no leading zero), the page shows a bold warning asking them to Petition for Help (link opens in a new window), records that they saw it, blocks every nav, and ends the page. The player cannot play until staff rename them.

## Settings
| Setting | Description | Default |
|---|---|---|
| alertnum | Alert players whose name is the basename followed by a number up to this value | 0 |

(Includes a note recommending the module be deactivated when no one needs alerting.)

## Player preferences
| Preference | Description | Default |
|---|---|---|
| alerthit | Has the user seen the alert (view only) | No |

## Hooks
- `village` – checks the name and blocks navs.
- `forest` – same.

## Database & files
None.

## Notes
- With the default `alertnum` of 0 nobody is ever alerted.
- The `alertnum` type is written `, int|0` (leading space), so the editor may not treat it as an integer field.
- Calls `page_footer()` inside the hook to stop the page early.
