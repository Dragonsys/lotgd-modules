# Artifact Quest

`classic-lotgd/dagartifact.php` · **Category:** Quest · **Version:** 0.9.1 · **Author:** ratbastid, based on code by Sneakabout
**Requires:** dagquests 1.1 (by Sneakabout)
**Source:** dagartifact.zip from dragonprime-reborn.ca

## Summary
A Dag Durnick quest in which a clan leader hires the player to recover a stolen relic from an enemy's keep: a chain of four fights, a boss, and a one-in-three door choice. The reward is gold, gems, reputation and optionally membership in a chosen clan. Names, places and the hiring clan are all configurable.

## What it does
- **Offer:** in Dag's quest list, players of level `minlevel`–`maxlevel` (default 5–11) with at least `minrep` Dag reputation (default 3) who have not done it this DK meet the clan leader. Take the job or refuse (refusing closes the quest for this DK).
- **Journey** (capital village, City Gates: "Head for <enemyloc> (3 turns)"): costs 3 forest turns. Then:
  - Approach: 40% chance of a wolf pack fight (level −1, 0.9× attack, 0.6× defence, 1.02× HP; win 0.6–1.2% exp). "Chicken out" ends the quest and refunds 1 turn.
  - Gate guards fight (very weak, see Notes; win 2% exp and a heal of 80% of missing HP).
  - Entryway: let the gates shut, or run back to them and get a 3 HP pinch (can kill).
  - Animated armor (player's own attack/defence, 1.15× HP; win 3% exp).
  - Three Royal Guards (player's stats, 1.2× HP; win 4% exp). If the player has lost over 60% HP, they get a 10-round "Super PISSED!" buff (attack ×1.2, defence ×1.3).
  - Boss (level +1, 1.05× attack/defence, 1.2× HP; win exp × (`experience` − 1), default +5%).
  - Three doors, random: the relic (1/3), a treasure chest with 1200 gold and 7 gems but no relic (quest over), or a mummy that drops the player to 3 HP (quest over).
- Death in any fight: lose all gold and 10% experience; the quest stays active so the player can try again.
- **Hand-in:** next time the player visits Dag's quest list with the relic, they get `rewardgold` (5000) and `rewardgems` (2), +3 Dag reputation and a news line. If `clanmember` is on and they are not in `whichclan`, they are offered membership in that clan.
- If a player with the quest active passes `maxlevel`, the next new day abandons it with −1 reputation. Everything resets at dragon kill.

## Settings
| Setting | Description | Default |
|---|---|---|
| rewardgold | Gold reward | 5000 |
| rewardgems | Gem reward | 2 |
| experience | Boss exp multiplier (× current exp) | 1.05 |
| minlevel | Minimum level | 5 |
| maxlevel | Maximum level | 11 |
| minrep | Minimum Dag reputation | 3 |
| clan | Which clan is hiring (display name) | Lords of The Lamp |
| leadername | Name of the clan leader | ratbastid |
| leaderheshe | Leader is he/she | he |
| lostobj | Lost object | Lava Lamp of Qom-Riyadh |
| enemy | Enemy's name | King Chronos |
| enemyweapon | Enemy's attack | Time Manipulation Powers |
| enemyloc | Where the enemy lives | Chronos Keep |
| clanmember | Offer clan membership on completion | 1 |
| whichclan | Clan to offer membership in (dropdown of existing clans) | (none) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| status | 0 none, 1 active, 2 done/failed, 3 failed (mummy), 4 refused/abandoned, 5 relic in hand | 0 |

## Hooks
- `village` – journey link in the capital.
- `dragonkilltext` – resets status.
- `newday` – abandons the quest when over level, −1 rep.
- `dagquests` – hands out the reward or offers the quest.

## Database & files
Reads the `clans` table in `getmoduleinfo` to build the clan dropdown. Changes the player's `clanid`, `clanrank` and `clanjoindate` on accepting membership. Uses `dagquests_alterrep()` from dagquests.

## Notes
- `getmoduleinfo` runs `LOCK TABLES clans, accounts READ LOCAL` and a query every time module info is loaded (module manager, settings pages), which is unusual and can interfere with other queries in that request.
- Accepting clan membership sets `clanjoindate` to the literal string `"NOW()"` instead of a date, does not check the clan still exists, and moves the player out of any current clan without the normal leave handling (a clan leader could leave their clan leaderless).
- The gate guards use 0.08× attack and 0.09× defence, almost certainly meant to be 0.8/0.9, so that fight is trivial.
- The road text says 20% chance of wolves; the code uses 40%.
- `$session[user][sex]` (bare-word keys) on the reward screen is a fatal error in PHP 8.
- The treasure-door "return" link is hardcoded as "Return to Degolburg".
