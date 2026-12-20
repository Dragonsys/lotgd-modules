# Lonestrider's Band

`classic-lotgd/thieves.php` · **Category:** Forest Specials · **Version:** 1.8 · **Author:** Shawn Strider
**Requires:** None (optionally interacts with `specialtythiefskills`, `dag`, `jeweler`)

## Summary
A forest special where the elven thief Lonestrider and his gang demand a share of the player's gems. The player can pay, try to distract them, or fight. The more gems a player carries, the more often it happens. Optionally friendly to elves.

## What it does
- Forest event whose chance scales with gems carried: 10 at or below `mingems`, rising linearly to 100 at 5x `mingems`.
- **Too few gems** (<= `mingems`): roughed up, -1 charm (if any), -5 HP (min 1), news item.
- **Otherwise** (costs are % of gems carried, rounded, at least 1 for pay/distract):
  - **Give** `costwin`% of gems: they leave.
  - **Run** by throwing `costrun`% of gems: `chancedistract`% chance to escape; otherwise forced to fight.
  - **Stand and fight**: no fleeing.
- **Fight setup** (`usemultis`: Yes, No, or per the core `multifightdk` setting):
  - Multi-enemy: Lonestrider (untargetable, effectively infinite HP, flees once his men are dead) plus ceil(min(15, level)/3) thieves, each with 66% of the player's max HP and the player's attack/defense, level+1.
  - Single: one "Lonestrider's Thieves" enemy (105% max HP, player's attack/defense) plus a 15-round "Stabbing Knives" debuff with min(15, level) minions hitting for 0 to 1 + DK/10.
  - Below level 4 enemies are 10% weaker and one level lower.
- **Win**: healed to full by a found potion; if `dag` is active, a bounty of `dag` `bountymax` x level / 6 gold.
- **Lose**: lose `costlose`% of gems, -1 forest fight, healed to full and moved to the capital's inn with a room paid for; if `jeweler` is active, may lose a piece of jewelry; news item.
- **Elves** (race "Elf", when `elffriend` is on): Lonestrider is friendly. With 0 gems, he gives 1 gem. Otherwise the player picks a reply: creatures (full heal, or +1 forest fight if already full), money (if gems > 3x `mingems`: level x 10-100 gold, else 2-3 gems), thief skill (Thieving Skills players only: pay 1 gem for +1 specialty level), fine (4-round "Gladesinging" buff, attack x2), or attack him (fight as above).

## Settings
| Setting | Description | Default |
|---|---|---|
| mingems | Gems needed before Lonestrider will actually bother you (1-20) | 5 |
| costwin | Percent of gems Lonestrider demands to leave player alone | 5 |
| costlose | Percent of gems Lonestrider takes if player loses | 10 |
| costrun | Percent of gems needed to try and distract Lonestrider | 2.5 |
| chancedistract | Chance that Lonestrider will be distracted (0-100) | 50 |
| chancebackstab | Chance that Lonestrider gets a nasty backstab (0-100) | 0 |
| elffriend | Will Lonestrider help out elves | No |
| losegold | Will Lonestrider steal gold as well | No |
| usemultis | Use multiple enemies for the fight? (Yes / No / according to game settings and DK requirements) | setting |

## Player preferences
None (reads/writes `jeweler` prefs when that module is active).

## Hooks
- `forest` (event hook): chance from `thieves_chance()`.

## Database & files
None.

## Notes
- The backstab code reads setting `backstabchance`, but the declared setting is `chancebackstab`, so the backstab (and with it `losegold`) never happens.
- The unreachable backstab branch also uses `$session[user][name]` (unquoted keys), which is a fatal error on PHP 8.
- Typo `$baduyhp` in the single-enemy setup means the level 10+ HP boost is never applied.
- In `thieves_jewels`, `$losechance == -1` is a comparison, not an assignment, and `debuglog("lost a ... to LoneStrider")` runs even when nothing was taken.
- On defeat the player's location is set to the capital, even when fighting near another village.
