# Holiday - JCP's Birthday (l33t speak)

`classic-lotgd/holiday_leet.php` · **Category:** Holiday Texts · **Version:** 1.0 · **Author:** JT Traub
**Requires:** None

## Summary
On April 28 (JCP's birthday, configurable), rewrites game text into "l33t speak" with deliberate typos. Players can opt out.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
On the activation date, text is split into words and punctuation and:
- Known words are swapped (their/there/they're shuffled, "kill" → "pwn"/"ownzor", "dragon" → "hax0r", "MightyE" → "Teh 1337 hax0r in da sky", "the" → "teh"/"da"/nothing, etc.); punctuation gets "OMG!!1!1", "LOL.", "?? ne1??" and similar.
- Unchanged words have a 1-in-11 chance of number substitution (a→4, e→3, o→0…) and a 1-in-11 chance of being upper-cased.
- About one character in five is replaced by a neighbouring keyboard key, skipping color codes.

## Settings
| Setting | Description | Default |
|---|---|---|
| activate | Activation date (mm-dd) | 4-28 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_ignore | Ignore L33t speak | No |

## Hooks
- `holiday` — munges `$args['text']` on the activation date.

## Database & files
None.

## Notes
- Uses `split()` (removed in PHP 7) and `each()` (removed in PHP 8); it will fatal on modern PHP when active.
- The typo pass can alter HTML in the text.
