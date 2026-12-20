# Dwarven Fight

`classic-lotgd/dwarvenfight.php` · **Category:** Forest Specials · **Version:** 1.11 · **Author:** Strider, converted by Chris Vorndran
**Requires:** None (uses the `bounty` table from the Dag Durnick module if bounties are on)
**Source:** dwarvenfight.zip from dragonprime-reborn.ca

## Summary
A forest event around a dwarven patrol. Dwarf players are welcomed and get free rewards; everyone else can attack the patrol for gold at the risk of being robbed, and winners get a bounty put on their head.

## What it does
Forest event, chance 100.

**Players with no gems**: Dwarves dig up 1 gem; other races see the camp and back away.

**Dwarf players (with gems)** choose:
- Look for Creatures: full heal and a 5–10 round ×1.5 attack buff.
- Search the Mines: with more than 10 gems, +25–500 experience; otherwise +2–6 gems.
- Visit the Smith: armour permanently improved (+1 defence, +1 armour def, armour value ×1.33, "+" added to the name).
- ATTACK: the patrol fight below.

**Other races (with gems)** may attack or leave; leaving has a 2-in-3 chance of being ambushed into the fight.

**The fight**: "Dwarven Soldiers" at level +1, attack = player's -1, defence = player's +2, health 90% of player max HP, plus a 3-round "Swinging Axes" buff that hits the player (minions = level, up to 1 + DK/10 damage each). No running.
- **Victory**: if the player has more than 5 DKs, 1 in 3 times Old Knaught appears and takes all gold. Otherwise the player gets (`bountymax` from `dag`, or 200) × level / 6 gold and a full heal; if `bountyset` is on, `bountyamnt` (default 6000) is added to a bounty on the player in the `bounty` table.
- **Defeat**: all gold lost, 1 forest fight lost, player woken in the inn with full hitpoints and a room paid for.

## Settings
| Setting | Description | Default |
|---|---|---|
| bountyset | Does this set a bounty at all | Yes |
| bountyamnt | Bounty the dwarves put on someone's head | 6000 |

## Player preferences
None.

## Hooks
- Event hook `forest` – chance 100.

## Database & files
Reads/writes the `bounty` table (created by the Dag Durnick module); there is no check that it exists.

## Notes
- The Dwarf-only Smith option gives a permanent armour boost every time the event fires (chance 100), which is a large free advantage for Dwarf players.
- The gem losses on defeat and to Old Knaught use an undefined `$costlose`, so no gems are ever taken although the text says so.
- If `bountyset` is off, the victory news wrongly says the player fell to Old Knaught.
- Bounty SQL uses the player's numeric account id only; no user input is involved.
