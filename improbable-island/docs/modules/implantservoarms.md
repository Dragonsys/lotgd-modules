# Implant - Servo Arms

`improbable-island/modules/implantservoarms.php` · **Category:** Implants · **Version:** 2008-11-24 · **Author:** Dan Hall, based on generic Specialty files by Eric Stevens et al
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A battery-powered specialty (code `SR`) for players with 2+ dragon kills: two extra robotic arms that can be set to an offensive or defensive stance during fights. Uses only stock specialty hooks and should run on a stock server with little change.

## What it does
- Offered at new day to players with at least 2 dragon kills and no specialty.
- **Stances** (fight menu): Offensive gives attack ×1.25, Defensive gives defence ×1.25, or Off. Can be changed mid-fight.
- **Battery**: starts at 100; each round fought with the arms active costs 1 point (counted with a 1000-round tracking buff). At 0 the arms switch off.
- **Recharge**: beating the level master (`incrementspecialty`) sets the battery to 100 + level×5.
- The arms switch off after each fight, at new day and when entering the village.
- **Dragon kill**: battery and status set to 0.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| battery | Power left in the battery | 100 |
| status | 1 Offensive, 2 Defensive, 0 Off | 0 |

## Hooks
- `choose-specialty`, `set-specialty`, `specialtynames`, `specialtymodules`, `specialtycolor` – specialty registration.
- `fightnav-specialties` – battery accounting and stance navs.
- `apply-specialties` – sets the stance buff.
- `incrementspecialty` – new battery after beating the master.
- `battle-victory`, `battle-defeat` – final drain and switch-off.
- `newday`, `village` – switch off.
- `dragonkill` – empties the battery.

## Database & files
None.

## Notes
- The `choose-specialty` hook sets battery to 100 and status 0 for any player with 2+ dragon kills who sees the specialty choice, regardless of which specialty they pick.
- Buffs use the schema `module-implantlaser` (copy-paste from the laser module).
- `atkmod`/`defmod` are given as strings ("1.25"); PHP converts them, so this works.
