# Valentine

`classic-lotgd/valentine.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Valentine's Day random event: a hooded figure asks the player to be their valentine, and saying yes earns 1–5 gems the next morning. Despite the theme, the event is not limited to February 14 (see Notes).

## Resurrection compatibility
**Not planned for conversion.** I'm not offering holiday modules on Resurrection Enhanced, and this one is built around Valentine's Day.

## What it does
- Random event in the forest and the village.
- A figure in a red cloak asks "Will you be my valentine?".
  - **Yes** – the figure turns out to be a beautiful man or woman (based on the player's `sexuality` preference) with random hair and eye colours; they spend the day together. The `valentine` pref is set to 1.
  - **No** – the player walks away; nothing happens.
- On the next new day, if the pref is 1, the player finds a thank-you note with 1–5 gems (random), and the pref is reset.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| valentine | Gift pending (1 after accepting) | 0 |

## Hooks
- `newday` – delivers the 1–5 gem gift and clears the pref.
- Event hook `forest` – chance from `valentine_chance()`.
- Event hook `village` – same.

## Database & files
None.

## Notes
- `valentine_chance()` returns 0 only when the player already accepted **and** today is 02-14; on every other day it returns 100. So the event is active all year with weight 100 and can be repeated (one gift per new day). Admins should only activate the module around Valentine's Day.
- Hair colour codes such as `` `y ``, `` `x ``, `` `g `` are Shinobi Legends extended colours and may show as plain text on a stock server.
