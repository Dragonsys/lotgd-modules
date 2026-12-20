# Riddling Gnome

`classic-lotgd/riddles.php` · **Category:** Forest Specials · **Version:** 1.2 · **Author:** Joe Naylor
**Requires:** None

## Summary
A forest event where a gnome asks a riddle from a database of 157 classic riddles. A right answer earns gems or a small boon; a wrong one costs gold, a turn or charm. Includes an admin riddle editor.

## What it does
Forest event (chance 100). The player can decline (nothing happens) or accept. A random riddle is shown and the player types an answer. Both the answer and the stored answer(s) are lowercased, leading filler words (a, an, and, the, my, your, someone('s), his, her, s) are dropped, endings "s", "ing", "ed" are trimmed, and spaces removed. Answers longer than 2 characters accept up to 2 typos (Levenshtein distance); short ones must match exactly. Multiple answers are separated by `;`. An empty guess is always wrong.

- **Correct (1–10):** 1–4 one gem; 5–7 two gems; 8–9 +1 forest turn; 10 +1 specialty use (or level×10 experience if the player has no specialty).
- **Wrong (1–6):** 1–3 lose 1 to level×10 gold (no more than carried); 4–5 lose a forest turn, or 1 charm if no turns left; 6 lose 1 charm.

**Riddle Editor:** superusers with SU_EDIT_RIDDLES, or players with the `canedit` pref, get "Riddle Editor" in the grotto. It lists all riddles with answers and author, and allows add, edit and delete.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| canedit | Has access to the riddle editor | 0 |

## Hooks
- `superuser` — adds the Riddle Editor nav.
- Event hook `forest` — chance 100.

## Database & files
- Creates table `riddles` (id, riddle, answer, author) on install if missing, filled from `modules/riddles/riddles_install.php` (157 riddles from Mark Manning's NetBook of Riddles). Uninstall drops the table and any custom riddles.

## Notes
- The CREATE TABLE uses `TYPE=InnoDB`, which MySQL 5.5+ rejects, so install fails to create the table on modern MySQL (the riddles insert then fails too).
- The punctuation-stripping step for stored answers is overwritten by the next line, so only the player's guess has punctuation replaced; answers containing punctuation (e.g. "The letter 'M'") rely on their alternative answers.
- The check meant to re-show the same riddle uses `!strpos(..., "Riddle")`, which is always true (match at position 0), so a fresh random riddle is picked each time the question page loads.
- The editor puts posted `id`, `riddle` and `answer` values into SQL without escaping in the module.
- The editor help text lists "hers" as a filtered word; the code filters "her".
