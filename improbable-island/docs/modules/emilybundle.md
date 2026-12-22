# Emily Bundle

`improbable-island/modules/emilybundle.php` · **Category:** Lodge · **Version:** 2010-06-30 · **Author:** Dan Hall
**Requires:** medals, plus prefs of many other Improbable Island modules (see Notes)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A limited-stock Hunter's Lodge bundle from a 2010 Improbable Island fundraiser: for 2,500 donator points it unlocks permanent versions of several Lodge customisations and gives extra items. Tied to the Island's own Lodge modules and fundraising text; not useful elsewhere without rewriting.

## What it does
- **Lodge**: while `stock` is above 0 and the player has not bought it, shows "Tell me about the Emily Bundle" and "N Emily Bundles left!".
- The info page is the admin's appeal explaining that the bundle funds his wife Emily becoming the Island's writer. "Yes! (2,500 points)" is offered if the player has `cost` unspent donator points, otherwise "Just N more points!".
- **Buy** gives:
  - permanent flags in `commentaryicons_customrace`, `titlechange`, `namedmount`, `namecolor`, `avatar`, and `customeq` (armour and weapon);
  - 10 gems (cigarettes) and 10,000 gold in the bank;
  - 2 extra `daysave` slots;
  - 10 `specialcomments` uses;
  - the "Emily Bundle Supporter" medal (`medal_emilybundle.png`);
  - then charges `cost` points, reduces `stock` by 1 and marks the player as bought.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Bundle cost in donator points | 2500 |
| stock | Bundles left | 200 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bought | Player has bought the bundle | 0 |

## Hooks
- `lodge`: shows the offer.

## Database & files
No tables. Writes prefs of the modules listed above and calls `medals_award_medal()` from `modules/medals.php`.

## Notes
- Depends on Improbable Island modules `medals`, `specialcomments`, `commentaryicons_customrace` (in this repo) and `titlechange`, `namedmount`, `namecolor`, `avatar`, `customeq`, `daysave` (not in this repo); prefs for missing modules are simply written and ignored.
- The buy step never checks points, stock or `bought` again, and counts on the offer only appearing when all three are fine. The "Yes!" label always says 2,500, whatever `cost` is set to.
- Bug: the `daysave` `days` pref is set to slots + 2 instead of days + 2.
