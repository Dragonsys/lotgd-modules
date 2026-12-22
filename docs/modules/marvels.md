# Far East Marvels

`classic-lotgd/marvels.php` · **Category:** Village · **Version:** 1.2 · **Author:** Robert
**Requires:** None
**Source:** marvels0.zip from dragonprime-reborn.ca

## Summary
A village shop where an old merchant sells five items for gems, each giving a small random boost (attack, defence, turns, hitpoints or charm). Limited to a number of purchases per day.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting the merchant's shop.

## What it does
- "Far East Marvels" appears in the village market nav section, only in the `marvelsloc` city and only for players with at least `mindk` dragon kills.
- On entering, if the player has already bought `marvelsperday` items today (default 1) they are told to come back tomorrow. Otherwise five items are offered (all default 10 gems):
  - **Grizzly Claw**: +1–2 attack (permanent).
  - **Porcupine Quill**: +1–2 defence (permanent).
  - **Sugar Beets**: +`minturns`–`maxturns` forest turns (default 1–2).
  - **Rhino Horn**: +`minhp`–`maxhp` current hitpoints, not max HP (default 5–10).
  - **Rose Petals**: +`mincharm`–`maxcharm` charm (default 1–2).
- Without enough gems the player is told to come back later.
- Purchases count reset on new day. If the village is renamed, `marvelsloc` follows it.

## Settings
| Setting | Description | Default |
|---|---|---|
| marvelsperday | Visits (purchases) allowed each day | 1 |
| grizzly | Gem price of Grizzly Claw (attack) | 10 |
| quill | Gem price of Porcupine Quill (defence) | 10 |
| beets | Gem price of Sugar Beets (turns) | 10 |
| rhino | Gem price of Rhino Horn (temporary HP) | 10 |
| rose | Gem price of Rose Petals (charm) | 10 |
| minturns / maxturns | Turns from sugar beets | 1 / 2 |
| minhp / maxhp | HP from rhino horn | 5 / 10 |
| mincharm / maxcharm | Charm from rose petals | 1 / 2 |
| marvelsloc | City where the shop appears | game's village name |
| mindk | Minimum dragon kills to see the shop | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| totaltoday | Marvels bought today | 0 |
| attkpaid | Attack gained today | 0 |
| defpaid | Defence gained today | 0 |
| turnspaid | Turns gained today | 0 |
| hppaid | Temporary HP gained today | 0 |
| charmpaid | Charm gained today | 0 |
| totaldk | Total times the shop was used | 0 |

## Hooks
- `village`: shop link.
- `changesetting`: follow village renames.
- `newday`: reset daily counters.

## Database & files
None.

## Notes
- The purchase ops do not re-check the daily limit; they rely on the limit check on the entry page that offers the links (fine under forced navigation).
- Text bugs: buying the Grizzly Claw says "You spend N gems for the Rhino Horn"; the Rose Petals message prints an undefined `$rost`, so the price shows blank.
- `totaldk` is set to today's count instead of being incremented, so it is not a lifetime total. Newday also resets a nonexistent `rosepaid` pref.
- Permanent attack/defence purchases with no lifetime cap.
