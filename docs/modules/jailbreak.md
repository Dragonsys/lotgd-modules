# Jail Break

`classic-lotgd/jailbreak.php` · **Category:** Jail · **Version:** 2.0 · **Author:** Dager - snippets from sixf00t4 and DaveS, debugged by DaveS
**Requires:** jail (The Jail by Sixf00t4, Niksolo, and Lonny)
**Source:** jailbreak.zip from dragonprime-reborn.ca

## Summary
Lets a jailed player dig an escape tunnel. A few outcomes punish other, uninvolved players: draining up to 30% of their bank gold, or killing everyone sleeping in the inn. Admins should read the outcomes before enabling it.

## Resurrection compatibility
**Not planned for conversion.** It needs `jail`, which is not planned, and some of its outcomes punish uninvolved players by draining their bank gold or killing everyone sleeping in the inn.

## What it does
- Adds "Examine the Cell" inside the jail. If the player has attempts left (`breaksallowed`), they can dig a tunnel for 3 turns.
- With `breakpercent`% odds the escape works: the player is freed and gets the title "ExCon".
- Otherwise one of 8 outcomes is picked at random (equal odds):
  1. **Bank vault collapse:** every other player above level 4 with more than 1000 gold in the bank loses 1-30% of their bank gold and gets a mail about it. The digger dies and loses all gold in hand, loses 3 alignment, and, if the dag module is active, gets a bounty of `bounty` × level.
  2. **Sheriff's chambers:** the digger is beaten by the sheriff and dies (gold lost, -5 alignment).
  3. **Tunnel to the Shades:** the digger dies and loses all gold in hand, but is released from jail.
  4. Back in the cell with -2 charm.
  5. **Escape as "Escapee":** freed with 3 gold and a 20-round buff of 0.7 attack and 0.7 defence.
  6. **Escape without pants:** freed, but loses up to 3 turns, 4 charm and all gold and gems. Dag bounty if active.
  7. **Into the bank vault:** the player is freed and can type an amount to plunder. A random target between `mintake` and `maxtake` is rolled. Asking for that much or more gets them caught and jailed again, with all gold lost. Asking for less (but at least half of `mintake`) gives them that gold plus 2 forest fights. Smaller amounts are paid out with a taunt.
  8. **Inn explosion:** the player is left with 1 HP and has a 50% chance of staying in jail. Every player who bought an inn room today is killed (HP 0, not alive) and gets a mail. Dag bounty if active.

## Settings
| Setting | Description | Default |
|---|---|---|
| breaksallowed | Attempts per day | 1 |
| breakpercent | Chance a break is successful | 10 |
| mintake | Minimum gold to be taken from the bank (cannot be 0) | 1000 |
| maxtake | Maximum gold to be taken from the bank | 10000 |
| gemstake | Gems the sheriff takes if the player gets in a fight | 10 |
| bounty | Dag bounty per level for the bank vault collapse | 350 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| attempts | Attempts made today | 0 |

## Hooks
- `injail` – adds "Examine the Cell" in the jail.
- `newday-runonce` – meant to reset `attempts`.

## Database & files
- Updates `accounts` directly (bank gold of other players, inn sleepers' HP and alive flag). If dag is active it inserts into the `bounty` table.
- Uses the jail module's `injail` pref and `sheriffname` setting.

## Notes
- Outcomes 1 and 8 harm other players who took no part. Any jailed player can trigger them once a day. The bank drain removes gold from every qualifying account and gives it to no one.
- `newday-runonce` calls `set_module_pref("attempts", 0)` without a user ID, so it resets only the player who triggered the run-once new day. Everyone else keeps `attempts` = 1 forever after their first dig. The dig also sets `attempts` to 1 instead of increasing it, so `breaksallowed` above 1 means unlimited digs.
- In the `fightsheriff` op `$gemstake` is never set (it is only read in outcome 3), so no gems are taken. The text still says "10 gems".
- The plunder amount comes from POST, but it is cast with `abs((int))`. The form can be submitted only once, from the page that offers it, so it is not exploitable.
- The focus script looks for an element with id `input`, which does not exist. This is harmless.
