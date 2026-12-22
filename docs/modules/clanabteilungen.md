# Clanabteilungen (Clan Departments)

`classic-lotgd/clanabteilungen.php` · **Category:** Clan · **Version:** 1.00 · **Author:** Arvex
**Requires:** None
**Source:** Clans__clanabteilungen.zip from dragonprime-reborn.ca

## Summary
A German-language module that adds two rooms to the clan hall: a suggestion room (a chat board) and a vaulted cellar where a dwarf treasurer lets players lock away gold permanently in exchange for permanent attack/defence bonuses, plus a once-a-day random "recess in the wall" with mostly bad effects. All text is German.

## What it does
- **Clan hall** (members and above): "Vorschlagzimmer" (suggestion room) and "Gewölbekeller" (vaulted cellar) under "Abteilungen".
- **Vorschlagzimmer**: flavour text and a comment board titled "Vorschläge" for leaving suggestions for the clan leadership.
- **Gewölbekeller**: a cellar with a stone platform and a recess.
  - **Platform** ("Aufs Podest steigen"): the treasurer (`schatzmeister`, default "Wiggl") explains that gold saved here can never be taken out, and that saving `schatzgröße` gold (default 2,500,000) earns a reward.
  - **Save gold** ("Dukaten anhäufen"): with no gold in hand the treasurer punishes the player (50/50: lose 5% experience, or all of it if 100 or less; or lose 2 charm if HP ≤ 10, otherwise HP set to 1). With gold, a door to a private treasure chamber appears; inside, "Dukaten deponieren" moves all gold in hand into the player's permanent savings (`schatzmenge`).
  - When the savings reach `schatzgröße`: +1 attack and +1 defence immediately (only if level > 1), savings reset to 0, `sparungen` +1.
  - **After every dragon kill**: on the first new day at level 1 the player gets +`sparungen` attack and defence (once per DK).
  - **Recess** ("Vertiefung untersuchen", once per game day): a vortex with a random result 1–10: lose a turn; lose charm; HP to 1 (or + level × 7.5 temporary HP if HP ≤ 10); lose about a third of bank gold; lose all favour with Ramius; lose 10% experience at level 8+ (gain 10% below); lose all gems; (2 in 10) lose 80% or 20% of HP; 1 in 10 die from a poisoned blade (turns and HP to 0, news line).

## Settings
| Setting | Description | Default |
|---|---|---|
| schatzmeister | Name of the treasurer | Wiggl |
| schatzgröße | Amount that must be saved for a reward (1,000,000–5,000,000) | 2500000 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| schatzmenge | Amount the player has saved | 0 |
| sparungen | How many times the player has reached the savings goal | 0 |
| bonus | Has received the post-DK bonus | 0 |
| vertiefung | Has examined the recess today | 0 |

## Hooks
- `footer-clan`: links to the two rooms (members and above).
- `newday`: resets the recess and grants the post-DK bonus at level 1.
- `dragonkill`: resets `bonus`.

## Database & files
- Commentary section `Clan - Vorschlag`.
- Helper files in `modules/arvex/clanabteilungen/` (one per page/hook, plus `clanabteilungen_install.php`). `modules/clanabteilungen/arvex/clanabteilungen/` contains the archive copy of the same files.

## Notes
- The files are ISO-8859-1 encoded and the setting name and variables contain `ö`/`ß` bytes (`schatzgröße`); on a UTF-8 database or editor this name can break.
- The suggestion board uses one fixed section name, so all clans share the same board, and it is visible to any member of any clan.
- **Recess bugs:** several "else" branches use assignment instead of comparison (`elseif ($x = 0)`), which sets the value to 0 and then falls through into the next case (there is no `break` in the false branch). Results 8/9 test `hitpoints = maxhitpoints` (assignment), so the player is first fully healed and then loses 80%. Result 4 prints the bank loss before computing it (empty number). The "gain charm" branch adds a turn instead.
- Deposited gold can never be withdrawn; this is by design but players are not asked to confirm the amount.
- The rooms depend on the clan-hall link for the rank check; the run function does not check clan membership again.
