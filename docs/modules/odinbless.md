# Odins' Blessing

`classic-lotgd/odinbless.php` · **Category:** Valhalla Specials · **Version:** 1.0 · **Author:** Ben Wong (Ramius Blessing), Valhalla modification by Kalisiin
**Requires:** None declared (needs the `valhalla` module, which fires the `Odinfavors` hook)
**Source:** ValhallaTenPack.zip from dragonprime-reborn.ca

## Summary
A Valhalla version of Ramius' Blessing: dead players spend a large amount of favor to have Odin bless their weapon or armor until their next dragon kill, with a small chance it is cursed instead.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting the Valhalla blessing.

## What it does
- In Valhalla's Odin favors menu, "Seek a Blessing (N favor)" appears if the player has at least `blesscost` favor, at least `minrez` resurrections, and has not been blessed or cursed this DK.
- The player picks armor or weapon; `blesscost` favor is taken. With `cursechance`% it is a curse.
- Effects are applied as a permanent buff at each new day until the DK:
  - Blessed armor: defense x1.25 and damage shield = current multiplier.
  - Blessed weapon: attack x1.25 and lifetap = current multiplier.
  - Cursed armor: defense x0.8, enemy attack x1.25. Cursed weapon: attack x0.8, enemy defense x1.25.
- The blessing multiplier starts at `basemultiplier`, stays for the first day, then drops by basemultiplier/7 per day down to about 0.2, then by 25% per day, never below 0.01.
- Dragon kill clears everything.

## Settings
| Setting | Description | Default |
|---|---|---|
| blesscost | Favor cost of a blessing | 500 |
| minrez | Minimum resurrections this DK before use (0-10) | 0 |
| cursechance | % chance the blessing becomes a curse (0-50) | 1 |
| basemultiplier | Starting lifetap/damage-shield multiplier (0.25-2.0) | 1.0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| odinblessed | Blessed this DK | 0 |
| odincursed | Cursed this DK | 0 |
| odinarmor | Done to the armor | 0 |
| odinweapon | Done to the weapon | 0 |
| firstday | First day of the buff | 0 |
| currmultiplier | Current buff multiplier | 0 |

## Hooks
- `Odinfavors` (fired by valhalla): offers the blessing.
- `dragonkilltext`: clears the blessing/curse.
- `newday`: decays the multiplier and applies the buff.

## Database & files
None.

## Notes
- The buff only appears from the next new day, not right after the blessing.
- The run page never looks at favor or earlier use again; it trusts that the Odin menu only offered the link when it applied.
- Returns to `runmodule.php?module=valhalla&location=ancienthall&op=enter`.
- Leaves `debug()` output in the newday hook. The top of the file uses old Mac (CR) line endings.
