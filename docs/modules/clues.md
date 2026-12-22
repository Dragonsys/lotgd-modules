# Hoan's Mystery

`classic-lotgd/clues.php` · **Category:** Village · **Version:** 1.01 · **Author:** DaveS, idea by Sasquatch with bug fixes by Afkamm
**Requires:** petshop, hauntedlibrary, holidayhotel, kitchen, haberdasher, sichshop (any version)
**Source:** clues0.zip from dragonprime-reborn.ca

## Summary
A recurring server-wide "Cluedo"-style mystery. Every few days one of the king's aides is assaulted; players gather clues at shops around the game to deduce the assailant, weapon and location, submit one answer, and a random correct solver wins gold and gems.

## Resurrection compatibility
**Not planned for conversion.** The mystery needs six other shops that are not converted.

## What it does
- **Cycle** (server new day): a mystery runs for `days` game days (default 20). When it ends, a winner is drawn at random from players with the correct answer: they get `gold` gold (to the bank) and `gems` gems; other correct players get `token` gold in the bank. Everyone correct gets a mail, and there is a news line. After a gap of `between` days a new mystery starts, picking a random victim plus assailant, weapon and location from the first `involved` (6–10) entries of each list, and resetting player progress. It can be announced by news, a mail to every player (respecting `user_yom`), and/or a scrolling banner in the village (`announce`).
- **Hoan's Detective Agency** (market nav in `cluesloc` while a mystery is open or just solved): first visit explains the case and the rules; later visits show a form to submit one solution (one chance only). After the mystery closes, the office shows the answer and the list of correct detectives.
- **Research** at the possible locations (Pet Shop, Haunted Library, Igloo Inn, Saucy's Kitchen, Haberdashery, Sichae's Apple Shop, Hall of Fame, Training, Bank, Gardens; only the first `involved` are used). Each costs one inquiry; players get +1 inquiry per server day, up to 3 saved:
  - **Ask about the Location**: yes/no for this location.
  - **Ask about the Weapon / Assailant**: names one random weapon or person that was *not* involved.
  - **Chat** (up to 3 times a day, `turns` forest fights each): one random location each day has "inside knowledge"; chatting there reveals the weapon (and uses the inquiry). Elsewhere it only costs the turns.
- **Hall of Fame**: "Detectives" ranks players by mysteries solved.
- New-day message reminds players of an open mystery (pref `user_newday`).

## Settings
| Setting | Description | Default |
|---|---|---|
| cluesloc | Where is Detective Hoan's Office? | main village |
| involved | Number of possible locations/suspects/weapons (6–10) | 6 |
| days | System days allowed to solve the assault | 20 |
| between | System days between assaults (at least 2) | 5 |
| gems | Gems for the winner | 2 |
| gold | Gold for the winner | 1000 |
| token | Token gold for other correct participants | 100 |
| name | Name of the last winner | empty |
| announce | Announcement: None, News, Mass YoM, Scroll, or combinations | 7 (all three) |
| scroll | Is the announcement scrolling today? | 0 |
| who | Victim (internal) | Palace Guard |
| left | Days left (negative = countdown to next assault) | -1 |
| aweapon | Weapon used (internal) | None |
| alocation | Location of the assault (internal) | None |
| aperson | Assailant (internal) | None |
| inloc | Location with inside knowledge today (internal) | None |
| turns | Turns needed to chat for inside knowledge | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| start | Visited Hoan since the assault started | 0 |
| asked | Inquiries available today (0–3) | 1 |
| turns | Times turns were spent for inside knowledge today | 0 |
| solved | Solved this mystery (No / Yes / Wrong Guess) | 0 |
| solvedhof | Mysteries solved correctly | 0 |
| user_yom | Receive a YoM when a new mystery starts | 1 |
| user_newday | Receive a new-day notice while a mystery is ongoing | 1 |

## Hooks
- `village`: office nav and scrolling banner.
- `newday-runonce`: runs the mystery cycle, awards prizes, refreshes inquiries.
- `newday`: reminder text.
- `footer-petshop`, `footer-hauntedlibrary`, `footer-holidayhotel`, `footer-kitchen`, `footer-haberdasher`, `footer-sichshop`, `footer-hof`, `footer-train`, `footer-bank`, `footer-gardens`: "Mystery Research" navs at each location; `footer-hof` also adds the "Detectives" ranking.

## Database & files
No tables; module settings/prefs, with bulk `UPDATE module_userprefs` resets and direct `UPDATE accounts` for rewards. Code in `modules/clues/clues.php` and `modules/clues/dohook/<hookname>.php` (duplicate copy in `modules/clues/clues/`).

## Notes
- The six required modules provide the first six locations; Hall of Fame, Training, Bank and Gardens are core pages (Gardens is core `gardens.php`).
- The "Return to..." navs after researching at the Hall of Fame and Training point to `runmodule.php?module=hof` / `module=train`, which do not exist; Gardens points to `module=gardens`. Players have to use the village link.
- The daily +1 inquiry is a bulk SQL update of existing pref rows, so a player who has never used an inquiry stays at the default 1 instead of saving up to 3.
- The submit page counts on the form being shown only to players who have not answered; it does not check `solved` again.
