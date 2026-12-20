# Rob the Bank

`classic-lotgd/robbank.php` · **Category:** Bank · **Version:** 20060911 · **Author:** Sixf00t4, fixes by DaveS and SexyCook
**Requires:** None (uses jail, dag, alignment if present)
**Source:** robbank.zip from dragonprime-reborn.ca

## Summary
Lets players rob the bank: on success they take a percentage of the banked gold of every eligible player on the server. On failure they fight a guard and go to jail or die.

## What it does
- On the bank page, with `robchance` percent per page view (default 25) and while under `maxrobs` robberies today (default 1), a "Rob the bank" link appears.
- **Go for it:** the player grabs a bag (sets the jail module's `wantedlevel` to 1) and either runs (`runchance`% success, default 10, if `runactive`) or fights the guard.
- **Guard fight:** level 15 creature with the player's attack x `guardatk`, defense x `guarddef`, max HP x `guardhp` (defaults 1, 1, 2). Specialties allowed if `allowspecial`.
  - Win: proceed to count the loot.
  - Lose with `tojail` on: sent to jail (sets jail `injail`), hitpoints 1. With `tojail` off: dies and loses `xploss` experience (flat, default 100).
- **Count:** for every other account with at least `mingold` in the bank (default 50), `mindk` DKs and level `minlevel` (default 3), takes random 0–`robpercent`% (default 10) of their bank gold, capped at `maxgoldrobbed` (default 10000) per victim, and mails each victim. The total goes to the robber's hand gold, with a news line. If nobody qualifies, the robber gets chocolate coins and full hitpoints.
- After counting: a dag bounty of `bounty` x level is added (if dag is active) and alignment drops by `robevil` (if alignment is active).
- `robbedbank` is reset for all players on the system new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| robchance | Chance out of 100 the rob option appears | 25 |
| maxrobs | Robberies per day (0 = unlimited) | 1 |
| mindk | Minimum DK to be robbed | 0 |
| minlevel | Minimum level to be robbed | 3 |
| mingold | Minimum gold in victim's account | 50 |
| robpercent | Max percent of gold taken per victim | 10 |
| maxgoldrobbed | Max gold a victim can lose | 10000 |
| runactive | Can they run from the guard | 1 |
| runchance | Chance out of 100 to run | 10 |
| guardname | Guard name | Old man McGee |
| guardweapon | Guard weapon | wrinkly old fists |
| guardatk | Multiplier of player's attack | 1 |
| guarddef | Multiplier of player's defense | 1 |
| guardhp | Multiplier of player's max HP | 2 |
| xploss | XP lost on defeat | 100 |
| allowspecial | Allow specialties against the guard | 1 |
| tojail | Defeat sends to jail instead of death | 1 |
| robevil | Evil added when robbing | 20 |
| bounty | Bounty per level added | 1000 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| robbedbank | Robberies today | 0 |
| mailonrob | Receive mail when the bank is robbed (not used) | 1 |

## Hooks
- `newday-runonce`: resets `robbedbank`.
- `footer-bank`: the rob link.

## Database & files
Updates `accounts.goldinbank` for all victims, inserts into `bounty` (dag), writes `module_userprefs` directly.

## Notes
- One robbery hits every qualifying account on the server, which can move a lot of gold; tune the settings.
- `set_module_pref("robbedbank",+1)` sets the value to 1 rather than incrementing, so `maxrobs` above 1 has no effect beyond 1; the jail `wantedlevel` is set the same way.
- `mailonrob` is read as a setting that does not exist and mail is always sent. `robchance` has a typo'd type (`in`).
- Jail defeat assumes the jail module exists; without it the link leads nowhere.
