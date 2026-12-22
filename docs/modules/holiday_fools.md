# Holiday - April Fool's day

`classic-lotgd/holiday_fools.php` · **Category:** Holiday Texts · **Version:** 1.0 · **Author:** JT Traub
**Requires:** None

## Summary
On April 1 (configurable), rewrites game text into Swedish-Chef style "bork bork" speech. Players can opt out.

## Resurrection compatibility
**Not planned for conversion.** I decided not to offer this April Fools filter, or other holiday modules, on Resurrection Enhanced.

## What it does
On the activation date, the `holiday` text hook passes page text through simple string replacements: ". " gets "Bork bork.", ", " gets "bork,", and several letter patterns are stretched (" h" → " hoor", " v" → " veer", "e " → "eer ", "s " → "ses ", etc.).

## Settings
| Setting | Description | Default |
|---|---|---|
| activate | Activation date (mm-dd) | 4-1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_ignore | Ignore April Fools holiday text | No |

## Hooks
- `holiday` — munges `$args['text']` on the activation date.

## Database & files
None.

## Notes
- Uses `split()`, which was removed in PHP 7; the hook will fatal on PHP 7+ whenever it runs for a player who hasn't opted out.
- Replacements are applied to raw text and may touch color codes or HTML.
