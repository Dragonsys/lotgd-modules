# The Haunted Library

`classic-lotgd/hauntedlibrary.php` · **Category:** Village · **Version:** 0.5 · **Author:** Chris Murray
**Requires:** None (written for the Ghost Town / Esoterra village)

## Summary
A once-per-day village building where a ghostly librarian offers the player a random book with a small good or bad effect.

## Resurrection compatibility
**Not planned for conversion.** It belongs with the seasonal modules I decided not to offer on Resurrection Enhanced.

## What it does
"The Library" appears in the tavern section of the village nav in the configured village. The player rings the bell and can take the book or flee (fleeing has no effect). Taking it uses the daily read and rolls 1–20:
- 1–3 (15%): +1 charm.
- 4–6 (15%): `goldmin`–`goldmax` gold (5–50).
- 7–9 (15%): heal to full; if already full, HP ×1.10.
- 10–12 (15%): +1 forest fight.
- 13 (5%): +5% experience.
- 14 (5%): +1 specialty use (via `increment_specialty`), or 1 gem if the player has no specialty.
- 15–16 (10%): −1 charm (if above 0).
- 17–18 (10%): −1 forest fight (if above 0).
- 19 (5%): lose `hploss`% (10%) of max HP, never below 1 HP.
- 20 (5%): lose 0.5% of experience.

Resets on new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| hauntedlibraryloc | Where the library appears | main village name |
| hploss | Percent of max HP that can be lost from a book | 10 |
| goldmin | Minimum gold in the book | 5 |
| goldmax | Maximum gold in the book | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| readtoday | Has the user read a book today | No |

## Hooks
- `changesetting` — follows a village rename.
- `newday` — resets `readtoday`.
- `village` — adds the nav in the configured village.

## Database & files
None.

## Notes
- Hardening: the daily limit is checked only on the entry page, so `op=stay` does not check it again and depends on the links that lead to it.
- The librarian greets the player by their login name, not their display name.
- Header comment says version 1.1; getmoduleinfo says 0.5.
