# Timed Combat

`improbable-island/modules/timedcombat.php` · **Category:** Experimental · **Version:** 2009-10-28 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A rhythm mini-game in combat: players who know the skill get a target of 4–7 seconds, and clicking the next fight action at exactly that interval doubles attack and defence. Mostly stock-compatible, but it expects two images and optionally the medals module.

## What it does
- Players learn the skill when taught by another player (timedcombat_teach) or automatically once they have 2,000 or more donation points.
- On each battle page a target time is shown. On the next battle page the elapsed time is compared with the target:
  - Within 0.1 s: "Perfect!" – the buff "timedcombat" (attack x2, defence x2, expires after the fight) is applied for 1 round, or 5, 10 or the rest of the fight if the click was an auto-fight (`auto=five`, `ten`, `full`). Hits and chain count go up.
  - Early or late: the chain resets.
  - A pointer image shows how far off the click was.
- Chain records are stored. On the first 4-chain the player gets a mail saying they can now teach the skill. With the medals module, chains of 5, 10 and 25 award medals.
- Starting a new fight (`creatureencounter`, `gravefight-start`) resets the timer.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| able | Player can use timed combat | 0 |
| willing | Timer is running for the next turn | 0 |
| lasttime | Player's last timestamp | 0 |
| target | Target seconds since the last page load | 5 |
| tries | Total attempts | 0 |
| hits | Total perfect timings | 0 |
| chain | Perfect timings in a row | 0 |
| maxchain | Best chain | 0 |

## Hooks
- `battle` – shows the target, scores the timing, applies the buff.
- `creatureencounter` – resets the timer, grants the skill to donors.
- `gravefight-start` – same as creatureencounter.

## Database & files
- Uses `/images/timedcombat-background.png` and `/images/timedcombat-pointer.png` (absolute paths, not in this repository).
- Uses `medals_award_medal()` from the medals module if active.

## Notes
- `tries` is declared but never incremented.
