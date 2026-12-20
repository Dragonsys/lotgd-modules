# Alignment Buffs

`classic-lotgd/alignmentbuffs.php` · **Category:** General · **Version:** 1.0 · **Author:** SexyCook
**Requires:** alignment (Alignment Core)
**Source:** alignmentbuffs.zip from dragonprime-reborn.ca

## Summary
Gives a daily combat buff based on how good or evil the player is. Evil players gain attack and lose defense; good players the reverse.

## What it does
At each new day the player's alignment is checked against six thresholds and at most one buff (id `alignment`) is applied, with a message:

| Alignment | Default buff | Rounds | Attack | Defense |
|---|---|---|---|---|
| ≤ -90 | Bad to the bones | 500 | ×1.3 | ×0.85 |
| ≤ -75 | Son of the devil | 250 | ×1.2 | ×0.9 |
| ≤ -30 | A wee bit bad | 100 | ×1.1 | ×0.95 |
| ≥ 90 | Protector of the world | 500 | ×0.8 | ×1.3 |
| ≥ 75 | Shield of faith | 250 | ×0.85 | ×1.2 |
| ≥ 30 | In accord with nature | 100 | ×0.9 | ×1.1 |

Values between -30 and 30 get nothing. All names, rounds and modifiers are settings.

## Settings
| Setting | Description | Default |
|---|---|---|
| activate1 / buffname1 / buffturns1 / buffatt1 / buffdef1 | Buff 1: alignment at or under, name, rounds, attack mod, defense mod | -90 / Bad to the bones / 500 / 1.3 / 0.85 |
| activate2 / buffname2 / buffturns2 / buffatt2 / buffdef2 | Buff 2 | -75 / Son of the devil / 250 / 1.2 / 0.9 |
| activate3 / buffname3 / buffturns3 / buffatt3 / buffdef3 | Buff 3 | -30 / A wee bit bad / 100 / 1.1 / 0.95 |
| activate4 / buffname4 / buffturns4 / buffatt4 / buffdef4 | Buff 4: alignment at or over | 30 / In accord with nature / 100 / 0.9 / 1.1 |
| activate5 / buffname5 / buffturns5 / buffatt5 / buffdef5 | Buff 5 | 75 / Shield of faith / 250 / 0.85 / 1.2 |
| activate6 / buffname6 / buffturns6 / buffatt6 / buffdef6 | Buff 6 | 90 / Protector of the world / 500 / 0.8 / 1.3 |

## Player preferences
None.

## Hooks
- `newday`: applies the buff.

## Database & files
None.

## Notes
- The thresholds assume an alignment scale centred on 0 (−100 to 100). Alignment Core's default Good/Evil limits are 33/66, so on a 0–100 scale almost everyone gets a "good" buff.
- The `requires` entry has no version number (`"Alignment Core, Chris Vorndran"`), so the version check is meaningless.
