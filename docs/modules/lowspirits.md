# Low Spirits

`classic-lotgd/lowspirits.php` · **Category:** Inn · **Version:** 1.3 · **Author:** Deedee and Mentaloid
**Requires:** None
**Source:** SEDD_LowSpirits.zip from dragonprime-reborn.ca

## Summary
An inn option where players pay gems to go upstairs with a named companion to raise their daily spirits, which also gives extra forest fights. Adult-themed text.

## What it does
- Adds "Go upstairs with <name>" under "Things to do" in the inn. Male players get a random name from `wenches` plus Daydream and Saucy; female players get one from `gigolos` plus Whitlock, Marcus, MightyE, Kendaer and Talisman (hard-coded).
- Once per day (`been` pref, reset on new day):
  - Not enough gems (`cost`, default 2): refused.
  - Spirits already above 1 (i.e. "very high"): refused with an `excuses2` line; no gems taken, but the daily visit is used up.
  - Otherwise: gems are taken, spirits are set to a random value from (current spirits + 1, capped at 2) up to 2, and the player gains forest fights equal to the increase.
- Second visit the same day gives a random `excuses` line.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Gems per visit | 2 |
| wenches | Names offered to male players (comma separated) | Ruby,Sophia,Eliza,Charity,Elvira |
| gigolos | Names offered to female players (comma separated) | Bertram,Cecil,Horatio,Victor,Cosmo |
| excuses | Refusal lines for a second visit (colon separated) | five lines |
| excuses2 | Refusal lines when spirits are already very high (colon separated) | three lines |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| been | Visits today | 0 |

## Hooks
- `inn` – adds the nav with a random companion.
- `newday` – resets `been`.

## Database & files
None.

## Notes
- Turns gained equal the spirit increase, so a player with very low spirits (e.g. after resurrection, where core sets spirits far below -2) can gain several extra forest fights for one visit.
- Uses `rand()` rather than `e_rand()`. The companion's name is passed in the URL and only displayed.
