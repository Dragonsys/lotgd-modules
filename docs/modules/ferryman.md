# Ferryman

`classic-lotgd/ferryman.php` · **Category:** Forest Specials · **Version:** 1.2 · **Author:** Ben Wong, based on a concept by Ken Stephens
**Requires:** None

## Summary
Forest special where a hooded ferryman offers to take the player across a river. Paying improves the odds; outcomes range from buffs and small rewards to drowning, a fight, or being ferried to the underworld.

## What it does
- Forest event (chance 100). Talk to the figure, board, then pay `ferrycost` gold, refuse to pay, or leave. Too poor to pay: board anyway or leave.
- Boarding without paying: if you carry at least `highferrycost` gold, he demands that much; pay it or refuse.
- **Outcomes:** paid passage rolls 1-18 (good results are more likely); unpaid rolls 1-9 (each of the nine results equally likely):
  - Nothing happens (paid 4/18, unpaid 1/9).
  - "Ferryman's Song" buff: +20% defense for 10-15 rounds (paid 3/18).
  - Pouch: 10-40 gold, or 1-3 gems with `gaingemchance` percent chance (paid 3/18).
  - +1 forest fight (paid 3/18).
  - Knocked overboard (1/18 paid): swim or climb; `drownchance` percent to drown (die, lose all gold), else lose 1 forest fight.
  - Hypnotised (1/18 paid): lose `losegoldpercent`% of gold, or 1 to `losegemamount` gems, or `losehppercent`% of current HP.
  - Taken across the Styx (1/18 paid): you die but keep your gold, and gain 1 to `maxfavorgain` favor with the death overlord.
  - Attacked (1/18 paid): fight the Ferryman (level +2, your attack, defense and max HP; you always strike first; running is not possible). Win: lose up to `maxfflost` forest fights. Lose: die and lose all gold.
  - Struck by the pole (1/18 paid): 2 to half your current HP in damage; can kill (lose all gold).
- Deaths add a news line "was last seen aboard a small boat".

## Settings
| Setting | Description | Default |
|---|---|---|
| ferrycost | Cost in gold of passage on the ferry | 25 |
| highferrycost | Inflated cost of passage on the ferry | 100 |
| drownchance | Percent chance of drowning when player goes overboard | 30 |
| gaingemchance | Percent chance of gaining a gem reward instead of gold | 25 |
| losegoldpercent | Percent of on-hand gold to lose when hypnotised | 5 |
| losegemamount | Max number of gems to lose when hypnotised | 5 |
| losehppercent | Percent of HP to lose when hypnotised | 20 |
| maxfavorgain | Max favor gained when the death overlord greets them | 15 |
| maxfflost | Max forest fights lost when the ferryman is killed | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| paidferry | Did the player pay for passage on the ferry | No |

## Hooks
- `forest` (event hook) — chance 100.

## Database & files
None.

## Notes
- The setting descriptions for the "lose" settings say "fleeing riverbank", but they apply to the hypnosis outcome.
- Killing the ferryman is punished (lost forest fights) rather than rewarded.
