# Dark Wizard's Tower

`classic-lotgd/dagdarkwizard.php` · **Category:** Quest · **Version:** 1.0 · **Author:** John M, based on Bandits Quest by Sneakabout
**Requires:** dagquests 1.1 (by Sneakabout)
**Source:** dagdarkwizard.zip from dragonprime-reborn.ca

## Summary
A Dag Durnick quest: travel to a dark wizard's tower, kill four lesser wizards and then the Dark Wizard himself for a gold/gem bounty. Losing can permanently retitle the character "Zombie" or "wraith" and apply a long weakening curse.

## What it does
- **Offer:** in Dag's quest list for players of level `minlevel`–`maxlevel` (default 5–11) with at least `minrep` Dag reputation (default 2). Take or refuse (refusing closes it for this DK).
- **Travel** (capital village, City Gates: "Travel to the Dark Tower (3 turns)"): costs 3 turns. 75% chance a Wraith attacks at the entrance; otherwise the player slips in.
- **Search the tower** (no turn cost, repeatable): 1 in 5 a Wraith; 1 in 5 a crossbow trap (with at least half HP the player loses 10–40% of current HP, otherwise dies); 1 in 5 a full heal; 2 in 5 the next wizard in sequence:
  1. Necromancer (with a 10-round zombie minion),
  2. Melvyn the Great (5-round −10% attack curse),
  3. Apprentice Wizard (5-round darkness, attack and defence halved),
  4. Lich (10-round doppelganger minion),
  5. the Dark Wizard `name` (level +1, 1.25× attack, 1.9× defence, 1.15× HP, 10-round soul drain up to a third of max HP per hit).
- Each win gives 0.6–1.2% exp; beating the Dark Wizard adds exp × (`experience` − 1) (default +10%) and marks the quest done.
- **Hand-in:** at Dag's quest list: `rewardgold` (5000) and `rewardgems` (2), +3 reputation, a news line.
- **Defeat by a Wraith:** die, lose all gold and 10% exp, title becomes "wraith", and a 300-round curse (attack/defence ×0.75, lifetap, survives new day, works in PvP/training). The quest stays open.
- **Defeat by a wizard:** die, lose all gold and 15% exp, title becomes "Zombie", the same 300-round curse without lifetap, −2 reputation, and the quest is failed.
- Passing `maxlevel` with the quest open abandons it at new day (−1 reputation). Everything resets at dragon kill.

## Settings
| Setting | Description | Default |
|---|---|---|
| rewardgold | Gold reward | 5000 |
| rewardgems | Gem reward | 2 |
| experience | Experience multiplier for the final win (1.01–1.3) | 1.1 |
| minlevel | Minimum level | 5 |
| maxlevel | Maximum level | 11 |
| minrep | Minimum Dag reputation | 2 |
| name | Name of the Dark Wizard | Alkaroth |
| heshe | Dark Wizard's pronoun | he |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| status | 0 none, 1 active, 2 done, 3 failed, 4 refused/abandoned, 5 ready to hand in | 0 |

An undeclared pref `queststatus` holds a serialized counter of wizards found.

## Hooks
- `village` – travel link in the capital.
- `dragonkilltext` – resets status and the wizard counter.
- `newday` – abandons the quest when over level, −1 rep.
- `dagquests` – reward hand-in and quest offer.

## Database & files
None. Uses `dagquests_alterrep()` from dagquests.

## Notes
- The Zombie/wraith title replaces the player's dragon-kill title until it is next changed (normally the next dragon kill).
- The wraith curse includes `lifetap` 1.3, which actually heals the player from damage dealt, so it is partly a benefit.
- Two `output()` calls have a `%s` with no argument (newday abandonment text, wraith defeat text), so a literal "%s" appears.
- Tower searches cost no turns, so a player can keep searching until they meet all wizards in one visit.
