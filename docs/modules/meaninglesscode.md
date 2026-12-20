# Hide Meaningless Appo Codes

`classic-lotgd/meaninglesscode.php` · **Category:** Commentary · **Version:** 0.1 · **Author:** dying
**Requires:** None

## Summary
Strips backtick ("appo") formatting codes from commentary posts when they don't mean anything, so stray codes don't clutter chat. Optionally strips everything except colour codes.

## What it does
On every commentary post it scans the text; any backtick followed by a character not in the allowed list is removed (both characters). Allowed by default: the colour codes `01234567!@#$%^&qQ)RVvgGTt~eEjJlLxXyYkKpPmM`, plus `c t > < H b i n w` and a doubled backtick. With `colorandgraveonly` on, the non-colour codes (`c t > < H b i n w`) are stripped too, so centring, bold, italics, newlines etc. are removed.

## Settings
| Setting | Description | Default |
|---|---|---|
| colorandgraveonly | Strip all appo codes except colour codes and the grave accent | 0 |

## Player preferences
None.

## Hooks
- `commentary` — rewrites `commentline` before it is saved.

## Database & files
None.

## Notes
- Uses `$string{$i}` curly-brace string offsets, which were removed in PHP 8 (fatal parse error there).
- The allowed-code list is hard-coded; if the server adds new colour codes they will be stripped until this list is updated.
