# Voodoo Priestess

`classic-lotgd/voodoopriestess.php` · **Category:** PQcomp · **Version:** 2.1 · **Author:** Lonny Luberts (alignment by WebPixie, spelling fixes by DaveS)
**Requires:** None (uses alignment, odor, usechow, bladder if active)
**Source:** voodoopriestess.zip from dragonprime-reborn.ca

## Summary
A village hut where players pay gold to put a curse or a blessing on another player. The effect hits the target the next time they visit a village.

## What it does
- Nav **Voodoo Priestess** under the tavern heading in the village set in `voodooloc`.
- One cast per player per day (`cast`). Options are shown only if the player has the gold:

| Spell | Cost | Effect on target |
|---|---|---|
| Curse of Poverty | 1000 | -500 gold in the bank (can go negative) |
| Curse of Stench (odor active) | 1000 | +10 odor |
| Curse of Famine (usechow active) | 1000 | +60 hunger |
| Curse of WeeWee (bladder active) | 1000 | +10 bladder |
| Curse of Ugliness | 2000 | -2 charm |
| Curse of Sleep | 3000 | -3 forest turns |
| Curse of Drunkeness | 4000 | drunkenness set to 80 |
| Curse of Weakness | 5000 | -1 max HP (only if above level x 10) |
| Curse of Death (if `death` on) | 20000 | target is killed |
| Spell of Wealth | 1000 | +500 gold |
| Spell of Beauty | 2000 | +3 charm |
| Spell of Vitality | 4000 | +3 forest turns |
| Spell of Strength | 8000 | +1 max HP |

- The caster types part of a name, picks the target from a list, pays, and gets ±2 alignment (curse -2, spell +2) if alignment is active. A news line is posted and the target gets a system mail.
- The target's effect is stored in their `curse` pref and applied (with a message) on their next village page view. Curse of Death redirects them to a "You are dead" page.

## Settings
| Setting | Description | Default |
|---|---|---|
| death | Allow Death Curse | 0 |
| voodooloc | Where the Voodoo Priestess appears | capital |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| curse | Pending curse or spell | (empty) |
| cast | Has cast a spell today | 0 |
| ctoday | Has been cursed today | 0 |

## Hooks
- `newday`: resets `cast` and `ctoday`.
- `village`: shop nav; applies a pending curse or spell.

## Database & files
No tables. The run page is in `modules/voodoopriestess/voodoopriestess.php`. Adds a credit link to pqcomp.com.

## Notes
- The "already cursed" check reads the pref `today`, which does not exist (the pref is `ctoday`), so the same target can be cursed by any number of players per day; only the last pending curse applies.
- The run file starts with the short tag `<?`, so it needs PHP's `short_open_tag`.
- Spell, cost and alignment travel in the URL and are used as-is (`$_GET`) for the gold deduction and the name lookup; core nav checking keeps players from changing them, but the page itself does not recheck the price or the player's gold.
- `align()` is called without loading `modules/alignment/func.php`; if no earlier hook loaded it, the cast fails with an undefined function error when alignment is active.
- Curse of Death can be cast on any unlocked player, including staff.
