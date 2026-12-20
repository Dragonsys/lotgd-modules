# The Sheldon Gang

`classic-lotgd/sheldon.php` · **Category:** Dragon Expansion · **Version:** 1.0 · **Author:** DaveS
**Requires:** dragoneggs 1.0 (Dragon Eggs Expansion by DaveS)
**Source:** dragoneggs0.zip from dragonprime-reborn.ca

## Summary
Part of the Dragon Eggs expansion: players can join an outlaw gang in the forest, then use a hideout in one village to chat and go on a daily raid for gold, gems or turns, at the risk of jail, losing gold, or fights with the police and sheriff.

## What it does
**Forest event** (chance `chance`, default 30, once per day; only for players with at least the dragoneggs `mindk` dragon kills):
- Non-members: 1 in 10 chance to meet Razor Sheldon, who recruits for 4 gems or 1 Dragon Egg Point (dragoneggpoints module). Otherwise just flavour. After paying, the player must visit the hideout before the next new day or the offer lapses.
- Members (random 1-5):
  - 1-2, the sheriff: if jail (1 in 8) or djail (1 in 3) is active, an arrest scene with options to run (3 turns), bribe (1000 gold), surrender (go to jail) or fight the sheriff (level 16, the player's attack +3, defense x1.3, HP 120-140% of max). Winning gives level x44 + DK x4 experience; losing kills the player and takes all gold and 10% experience. Without the arrest, the player loses 1 turn, or pays 1000 gold, 3 turns, 3 gems, or is beaten to 1 HP and loses all gold.
  - 3-4, rampage: nothing, +50 gold, a gem (see Notes), or a 15-round curse (attack x0.8, defense x0.9).
  - 5, robbery: 1 in 5 chance to steal 10% (max 500) of a random player's gold; the victim gets a mail naming the robber.

**Hideout** (village nav in `sheldonloc`, for members and pending recruits):
- First visit: a three-page initiation; the player's HP is halved and they get a member number. Their bio then shows the gang scar.
- Members see a chat (section `sheldon`), the newest member's name, a paginated **Gang List**, and **Raid the Village** once per day. Raid outcomes (1-11): robbing the bank (200-300 gold, or caught: 1 HP and possibly jail), raiding the healer (random pills: -2 to +4 turns or a stomach debuff), the weapons shop (nothing or 1-2 gems), nothing, a police fight (win: level x50 + DK x5 exp and 10 gold; lose: 5% exp, all gold, 1 HP and possibly jail; surrender: all gold lost), or a 1 in 18 chance of being kicked out of the gang.
- Membership ends at the next dragon kill.

## Settings
| Setting | Description | Default |
|---|---|---|
| sheldonloc | Where the Sheldon Gang is located | game's village name |
| newestmember | Name of the last player to join the gang | empty |
| chance | Chance to encounter the sheriff in the forest (0-100) | 30 |

Hidden setting `sheldonnum` counts members joined.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| member | Member number (-1 = paid but not yet initiated) | 0 |
| raid | Has the player been on a raid today | 0 |
| sheriff | Seen the sheriff today | 0 |

## Hooks
- `changesetting`: follows a village rename.
- `newday-runonce`: resets everyone's `raid`.
- `newday`: drops unfinished recruits (`member` -1 to 0) and resets `sheriff`.
- `village`: hideout link in `sheldonloc` for members/recruits.
- `bioinfo`: shows the gang scar for members.
- `dragonkill`: ends membership.
- Event hook `forest`: `sheldon_chance()`.
- Provides hook `sheldon-enter` in the hideout.

## Database & files
No tables. Uses `module_userprefs`, `accounts` (random robbery victim), commentary section `sheldon`. Hideout code in `modules/sheldon/sheldon.php`. Uses prefs of `dragoneggpoints`, `jail`/`djail` (`injail`, `sheriffname`) when present.

## Notes
- **Bug:** in the forest arrest scene "Run for 3 Turns" links to `op2=gold`, so running charges 1000 gold instead of 3 turns, and can be chosen without 1000 gold (gold goes negative).
- **Bug:** the forest "gem" result increments `$session['user']['gem']` (typo), so no gem is given. The weapons-shop raid's 3-gem case (roll 16) can never happen with `e_rand(1,15)`.
- Jail checks are written `jail || djail && rand`, so with the jail module active a player is always jailed in those branches. Surrendering to police always takes all gold, even when jailed.
- The forest robbery (case 5) runs its random-player query twice; the victim mail publicly names the robber.
