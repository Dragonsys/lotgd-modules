# Der Henker im Wald

`classic-lotgd/derhenker.php` · **Category:** Stadttor · **Version:** 1.0 · **Author:** BansheeElhayn
**Requires:** None (part of the Stadttor pack; uses the `bounty` table and writes a setting of the `henkerstube` module)
**Source:** stadttor-pack.zip from dragonprime-reborn.ca

## Summary
A German forest special ("The Hangman in the Forest"): each game day a list of random players is drawn, and if a listed player meets the hangman in the forest they are hanged and die. Text is in German.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting the hangman event.

## What it does
- Forest special event with fixed weight 100.
- Once per game day (`newday-runonce`) the module picks `opferzahl` (default 5) distinct random character names and stores them as a space-separated list.
- When a player meets the hangman, he checks his list:
  - **On the list (and not yet hanged today):** the player is dragged to the gallows and killed. Gold is set to 0, experience is reduced by 10%, all open bounties on the player (`bounty` table) are marked as paid to the treasury, and a news line is posted. The hanged player's name is stored in the `henkerstube` module's `gspieler` setting. Only a "Daily News" nav is offered.
  - **Not on the list:** he wishes the player a nice day; nothing happens.
- The bundled readme (German) says to copy all files of the pack into `modules/` and install each module from the Grotto; no other install steps.

## Settings
| Setting | Description | Default |
|---|---|---|
| opferzahl | How many random victims the hangman hunts per day | 5 |

Hidden setting `opferliste` holds today's victim list.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| heutetot | Already hanged today (not declared in getmoduleinfo) | 0 |

## Hooks
- `newday-runonce` – builds the day's victim list and clears `heutetot` (for the triggering player only).
- Event hook `forest` – the hangman encounter, chance 100.

## Database & files
- Reads `accounts` (names) and reads/updates the `bounty` table (created by another module, e.g. the bounty/Dag module).
- `modules/derhenker/readme.txt` – German readme for the whole Stadttor pack.
- `modules/derhenker/stadttor/` – a copy of the pack's helper folder (arena, gallows, bounty, sneaking pages). These belong to the `stadttor`/`henkerstube` modules and are not used by this module.

## Notes
- The victim-list builder runs one `SELECT` per account id (0 to max acctid − 1), so the highest account id is never eligible and large servers do many queries.
- If there are fewer distinct named accounts than `opferzahl` (e.g. many deleted ids), the picking loop never ends (`$i--` on duplicates), hanging the new-day request.
- Victim matching uses `substr_count` on the name list, so a player whose name is part of a listed name (e.g. "Bob" vs "Bobby") can also be hanged, and a player listed twice by substring is skipped.
- `heutetot` is only reset in `newday-runonce`, which affects whichever player triggers it, so for everyone else it stays 1 after their first hanging and they can never be hanged again.
- Marks all bounties with `target` = player as paid, not just open ones.
- `$row[amount]` uses a bare constant, which is a fatal error on PHP 8.
