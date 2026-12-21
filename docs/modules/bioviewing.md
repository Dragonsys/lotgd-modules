# Bio Viewing

`classic-lotgd/bioviewing.php` · **Category:** Administrative · **Version:** 3.01 · **Author:** DaveS
**Requires:** None
**Source:** bioviewing0.zip from dragonprime-reborn.ca

## Summary
Shows extra character details (gold, bank, gems, experience, stats, hitpoints, turns, PvP fights, favor, last on) in player bios. Each field can be made public by setting, or visible only to chosen players (e.g. staff) by preference.

## Resurrection compatibility
**Not planned for conversion.** It only adds extra character details to player bios.

## What it does
- In the bio stat list, for each field: if the matching setting is on (or `masterssee`), everyone sees it in yellow; else if the viewer has the matching pref on (or `mastersee`), that viewer sees it in red.
- Weapon and armor lines are skipped when the `bioequip` module is active.
- By default only "Last On" is public.

## Settings
| Setting | Description | Default |
|---|---|---|
| masterssee | Everyone sees all details | 0 |
| sseegold | Everyone sees gold | 0 |
| sseegoldbank | Everyone sees gold in bank | 0 |
| sseegems | Everyone sees gems | 0 |
| sseeexp | Everyone sees experience | 0 |
| sseecharm | Everyone sees charm | 0 |
| sseeweapon | Everyone sees weapon | 0 |
| sseearmor | Everyone sees armor | 0 |
| sseeattack | Everyone sees attack | 0 |
| sseedefense | Everyone sees defense | 0 |
| sseehitpoints | Everyone sees current hitpoints | 0 |
| sseemaxhitpoints | Everyone sees max hitpoints | 0 |
| sseeturns | Everyone sees turns | 0 |
| sseepvps | Everyone sees PvP fights | 0 |
| sseefavor | Everyone sees favor | 0 |
| sseelaston | Everyone sees last time on | 1 |

## Player preferences
Set by the admin per player (viewer rights):
| Preference | Description | Default |
|---|---|---|
| mastersee | This player sees all details in other bios | 0 |
| seegold, seegoldbank, seegems, seeexp, seecharm, seeweapon, seearmor, seeattack, seedefense, seehitpoints, seemaxhitpoints, seeturns, seepvps, seefavor, seelaston | This player sees that field | 0 |

## Hooks
- `biostat`: prints the fields.
- `bioequip`: registered but not handled.

## Database & files
Reads `accounts` for the bio's `char` id.

## Notes
- `$row2[login] = rawurlencode($row2[login]);` uses a bare constant (fatal on PHP 8) and `login` is not selected anyway.
- "Last On" is printed as a raw date-time, unlike Bio: Last On.
