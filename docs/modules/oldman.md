# Old Man

`classic-lotgd/oldman.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Eric Stevens, Necromancer by Colin Harvie
**Requires:** None (optional `specialtydarkarts`, `globalhp`)

## Summary
A forest special with a strange old man who may be harmless, a gambler or an evil necromancer. Outcomes range from charm and gems to losing max HP or dying.

## What it does
Forest event (chance 100). The player can back away (nothing happens) or talk. Talking picks one of five old men at random (1 in 5 each):
1. **Pretty Stick:** +1 charm.
2. **Ugly Stick:** −1 charm (if above 0).
3. **Lost man:** walk him to town for −1 forest turn, then 50/50 +1 charm or +1 gem; or leave him.
4. **Guessing game:** bet any amount of gold you hold, then guess a number 1–100 in 6 tries with higher/lower hints. Win = gain the bet; fail = lose the bet. Out-of-range guesses don't use a try.
5. **Necromancer** (then 1–15):
   - 1/15: you die, lose all gold and 5% experience. A news item is posted.
   - 2/15: if max HP is above `level × 10`, lose 1 max HP (recorded in `extrahps`); take 25% of max HP as damage (never below 1 HP). News item.
   - 7/15: he asks for a gem. Give it: 50% gain 5–20 favor with the death overlord; 33% gain a Dark Arts specialty point if `specialtydarkarts` is active (otherwise he just steals it); 17% he steals it. Refuse: take 10% of max HP damage. Agree with no gems: 20% damage.
   - 5/15: an inn bodyguard appears and he vanishes.

## Settings
| Setting | Description | Default |
|---|---|---|
| carrydk | Do max hitpoints lost carry across DKs | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| extrahps | How many extra hitpoints the user has lost (stored as a negative number) | (none) |

## Hooks
- `hprecalc` — on dragon kill, subtracts `extrahps` from `total`; if `carrydk` is off, also subtracts it from `extra` and resets `extrahps` to 0.
- Event hook `forest` — chance 100.

## Database & files
None.

## Notes
- `extrahps` is decremented (−1 per loss), so `total -= extrahps` actually adds to `total`. Check the core `hprecalc` behaviour before relying on `carrydk`.
- The HP-loss message says "temporarily" if `carrydk` is off here or in `globalhp`.
- "Walk him to town" takes a forest turn without checking that the player has one (turns can go negative).
- The favor message always says "Ramius" even though the death overlord name is a setting.
- The guessing game is favourable: binary search finds the number within 6 tries most of the time (7 are needed to guarantee it).
