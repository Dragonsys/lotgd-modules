# Holiday - Talk like Naruto

`classic-lotgd/holiday_naruto.php` · **Category:** Holidays|Holiday Texts · **Version:** 1.0 · **Author:** Based on work by JT Traub, edited by Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A joke text filter based on the core "Talk like a Pirate" holiday: between two dates the game's output is rewritten with Naruto-style nicknames and verbal tics.

## Resurrection compatibility
**Not planned for conversion.** Only useful on Shinobi Legends (a Naruto-themed server): a text filter that rewrites the game's output with Naruto nicknames.

## What it does
- Between `start` and `end` (month and day), all text passed through the core `holiday` hook is altered, unless the player turned it off in preferences.
- Examples: Genin → Elite Warrior, Jounin → Uber Warrior, Tsunade → Tsunade Oobaa-san, Neji → Wobbly Tobbly, Lee → Fuzzy Eyebrows, Naruto → The Main Boy, forest → war zone, Bank → Gama Treasury, gold/money → pieces o' gold, "-ing " → "-in' ", "he"/"she" → "that gutless moron", "hello" → "dattebayo", and random ", 'tebayo." / ", ne..ne," / ". Avast," insertions.

## Settings
| Setting | Description | Default |
|---|---|---|
| start | Activation date (mm-dd) | 4-17 |
| end | End date (mm-dd) | 4-19 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_ignore | Ignore Talk Like Naruto text | 0 |

## Hooks
- `holiday` – rewrites the text.

## Database & files
None.

## Notes
- The date test requires the month and the day to each be within range separately, so ranges spanning two months (e.g. 4-28 to 5-02) never match.
- The `"[^`]!"` replacement uses `str_replace`, not a regex, so it never matches.
- Plain substring replacements also hit parts of other words (e.g. "Lee" or "lost" inside longer words).
