# Huts

`classic-lotgd/huts.php` · **Category:** PQcomp · **Version:** 2.1 · **Author:** Lonny Luberts
**Requires:** None declared (needs lonnycastle; refers to trading, voodoopriestess, pqgiftshop)
**Source:** huts98.zip from dragonprime-reborn.ca

## Summary
Three villager huts (Abby, Blayze, Hopper by default) that players can search for loot when the owner is out, or chat with when the owner is home. Part of Lonny Luberts' PQcomp/Lonny's Castle set.

## What it does
- **Village nav** "<name>'s Hut" in the tavern section of each hut's configured village.
- On entering, 75% of the time nobody is home and the player can **Explore**; otherwise the owner invites them in to **Talk**.
- **Explore** (uses one of the daily `searches`, reset to `maxsearches` each new day): cupboards, under the bed, floorboards, garbage, mattress. Each has an 18% chance to find something; otherwise "nothing".
  - Finds come from `find()` in the lonnycastle module (trade goods, gold, etc.).
  - Cupboards: with usechow active, 1 in 6 finds give a food item (if the player holds fewer than 5).
  - Floorboards: with the potions module active, 1 in 6 finds give a healing potion (max 5).
  - Garbage: with odor active, 1 in 3 chance odor −1; 11% chance the town gossip sees it: −1 charm and a news item.
- **Talk:** a keyword chatbot. The player types a sentence; the first matching keyword out of ~108 (village, dragon, gold, castle rooms, inn characters, etc.) picks a canned answer. Words from the core bad-word list cost 1 charm. Unknown input gets a random reply (sometimes echoing the input).

## Settings
| Setting | Description | Default |
|---|---|---|
| hut1loc / hut2loc / hut3loc | Village where hut N appears | game's village name |
| hut1name / hut2name / hut3name | Occupant name | Abby / Blayze / Hopper |
| hut1sex / hut2sex / hut3sex | Occupant sex (he/she) | she / he / he |
| maxsearches | Maximum hut searches per day | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| searches | Hut searches left today | 25 |

## Hooks
- `village` – hut navs (only registered if lonnycastle is active at install).
- `newday` – resets searches.

## Database & files
Reads the core `nastywords` table. Page code in `modules/lib/huts.php`, chatbot in `modules/lib/huts_func.php` (`talkto()`). Uses lonnycastle's `castleloc` setting in answers.

## Notes
- `find()` is defined inside lonnycastle's `everyhit` hook; without lonnycastle active, a successful search is a fatal "undefined function" error.
- Install only registers hooks if lonnycastle is active at that moment.
- Random reply 12 assigns to a misspelled variable (`$relpy`), so it prints an empty answer.
