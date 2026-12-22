# Holiday - Talk like a Pirate day

`classic-lotgd/holiday_pirate.php` · **Category:** Holiday Texts · **Version:** 1.0 · **Author:** JT Traub
**Requires:** None

## Summary
On September 19 (Talk Like a Pirate Day, configurable), rewrites game text into pirate speak. Players can opt out.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving this holiday filter out, along with the other seasonal modules, on Resurrection Enhanced.

## What it does
On the activation date, text replacements are applied: you/your → ye/yer, the → th', "-ing " → "-in' ", it's → it be, is/am → be, he/she → "that scalliwag", gold/money → "pieces o' eight", hello → ahoy, and so on. Some additions are random (1 in 5 each): ", arr.", ", matey,", ". Avast,".

## Settings
| Setting | Description | Default |
|---|---|---|
| activate | Activation date (mm-dd) | 9-19 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_ignore | Ignore Talk Like A Pirate text | No |

## Hooks
- `holiday` — munges `$args['text']` on the activation date.

## Database & files
None.

## Notes
- Uses `split()`, removed in PHP 7; it will fatal on modern PHP when it runs.
- `str_replace("[^`]!", ", har!", ...)` treats the pattern literally, so the "har!" replacement never happens.
- The "you" → "ye" replacement runs before the regex that turns " you " into " yer scurvey self ", so that later regex rarely matches.
