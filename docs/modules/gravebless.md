# Ramius' Blessing

`classic-lotgd/gravebless.php` · **Category:** Graveyard · **Version:** 1.1 · **Author:** Ben Wong
**Requires:** None

## Summary
A favor sink in the graveyard: for a large amount of favor (default 500), the death overlord blesses the player's armor or weapon for the rest of the dragon kill, with a small chance of a curse instead.

## What it does
- In Ramius' favors menu, "Seek a Blessing (500 favor)" appears if the player has enough favor, has not been blessed or cursed this DK, and has at least `minrez` resurrections.
- Player picks armor or weapon. Roll 1–100: above `cursechance` (default 1) is a blessing, otherwise a curse. Favor is deducted either way.
- The effect starts at the next new day and is re-applied every new day until the dragon kill:
  - **Blessed armor:** defense ×1.25 plus a damage shield of the current multiplier.
  - **Blessed weapon:** attack ×1.25 plus lifetap of the current multiplier.
  - Blessing multiplier starts at `basemultiplier` (1.0), drops by basemultiplier/7 each day while above 0.2, then ×0.75 per day, never below 0.01.
  - **Cursed armor:** defense × multiplier, enemy attack ×1.25. **Cursed weapon:** attack × multiplier, enemy defense ×1.25. Curse multiplier starts at `cursemultiplier` (0.8) and rises by `curserate`% per day, capped at 0.99.
- All flags are cleared on dragon kill.

## Settings
| Setting | Description | Default |
|---|---|---|
| blesscost | Cost in favor for a blessing | 500 |
| minrez | Minimum resurrections the player must have accrued in a DK | 0 |
| cursechance | Percent chance the blessing becomes a curse | 1 |
| basemultiplier | Starting multiplier for lifetap / damage shield | 1.0 |
| cursemultiplier | Starting multiplier for the curse's atkmod/defmod | 0.8 |
| curserate | Rate the curse degrades, percent per day | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| ramiusblessed | Blessed this DK | No |
| ramiuscursed | Cursed this DK | No |
| ramiusarmor | Was this done to the armor | No |
| ramiusweapon | Was this done to the weapon | No |
| firstday | First day of use for the buff | No |
| currmultiplier | Current buff effect multiplier | 0 |

## Hooks
- `ramiusfavors` — adds the blessing option in the graveyard favors menu.
- `dragonkilltext` — clears all prefs.
- `newday` — decays the multiplier and applies the `ramiusbuff` buff.

## Database & files
None.

## Notes
- Hardening: `blessop=armor` / `weapon` don't re-check favor, rez count or prior blessing; they rely on the Seek a Blessing link only being offered when those checks pass.
- Description in the source says default `minrez` is 1; the actual default is 0.
