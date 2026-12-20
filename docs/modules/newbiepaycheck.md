# Newbie Paycheck

`classic-lotgd/newbiepaycheck.php` · **Category:** Newday · **Version:** 1.0 · **Author:** Maynard Price
**Requires:** None
**Source:** newbiepaycheck.zip from dragonprime-reborn.ca

## Summary
Gives low-DK players a daily gold "paycheck" at each new day that shrinks as their character ages, to help new players get started.

## What it does
- On the first day (age 1, 0 DKs) a welcome message names the game (`gamename`).
- At each new day, players with at most `dk` dragon kills and more than `turns` forest turns get level x payment gold, where payment depends on age (days since last DK): up to 6 `payment1`, up to 11 `payment2`, up to 16 `payment3`, up to 21 `payment4`, after that nothing.
- If the player has `turns` or fewer turns (assumed to be a resurrection), they get "You don't get a paycheck after a resurrection!".

## Settings
| Setting | Description | Default |
|---|---|---|
| payment1 | Gold per level per day, age interval 1-5 | 125 |
| payment2 | Gold per level per day, age interval 6-10 | 100 |
| payment3 | Gold per level per day, age interval 11-15 | 75 |
| payment4 | Gold per level per day, age interval 16-20 | 50 |
| turns | Player must have more than this many turns at new day to be paid | 6 |
| gamename | Game acronym shown to new players | LoGD |
| dk | Only players at or below this many DKs get paid | 4 |

## Player preferences
None.

## Hooks
- `newday`: pays the check.

## Database & files
None.

## Notes
- The code's age bands are 1-6, 7-11, 12-16, 17-21, one day off from the setting labels.
- The message shows the per-level rate, not the amount actually paid.
- Resurrection is detected only by turn count, so a server with few turns (or a module that removes turns) can block payment and show the resurrection message.
- Age resets at each DK, so qualifying players get the full schedule again after each of their first `dk` kills.
