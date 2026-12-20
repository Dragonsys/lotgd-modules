# Rune Scavenging

`classic-lotgd/runes.php` · **Category:** Village · **Version:** 1.32 · **Author:** Chris Vorndran
**Requires:** None
**Source:** runes.zip from dragonprime-reborn.ca

## Summary
Players find rune stones in the forest and graveyard and trade them at a village shop for random rewards or, in combinations, permanent stat increases.

## What it does
- **Finding:** forest and graveyard events (weight 100 each) give one random rune of four kinds, up to `total` runes carried (default 25). Players with the "AR" specialty also gain a specialty point.
- **Jezebelle's Runes** (market section of `runeloc`, `mindk` DKs) can be used `max` times a day (default 2):
  - **Single rune:** one of +1% experience, gold = level x gems held, 1–3 gems, or 1–3 permanent max hitpoints.
  - **Rune 1+2:** +1 attack. **2+3:** +1 defense. **3+4:** +5 max hitpoints. **All four:** +1 attack, +1 defense, +5 max hitpoints. Each combination can be used once per dragon kill.
- Rune counts can be shown in character stats (`user_showrune`).
- Dragon kill clears the combination flags (runes are kept).

## Settings
| Setting | Description | Default |
|---|---|---|
| max | Uses per day | 2 |
| total | Runes a person may carry | 25 |
| first / second / third / fourth | Rune names | Uruz / Ansuz / Raidho / Wunjo |
| mindk | Minimum DK for the shop | 0 |
| runeloc | Shop location | capital |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| amnt1–amnt4 | Runes of each kind | 0 |
| user_showrune | Show runes in stats | 0 |
| times | Uses today | 0 |
| hpinc / atkinc / definc / fullinc | Combination used this DK | 0 |

## Hooks
- `village`: shop link.
- `charstats`: rune counts.
- `newday`: resets daily uses.
- `dragonkilltext`: clears combination flags.
- `changesetting`: follows village renames.
- Event hooks `forest` and `graveyard`: weight 100.

## Database & files
None.

## Notes
- The events set `specialinc` to the module and never clear it.
- A `dktake` setting is read at dragon kill but not defined, so runes are never taken away.
- Single runes can give permanent max hitpoints and gems every day; with weight-100 events this is generous.
