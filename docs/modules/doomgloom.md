# Doom and Gloom

`classic-lotgd/doomgloom.php` · **Category:** Forest Specials · **Version:** 1.01 · **Author:** ThricebornPhoenix
**Requires:** None
**Source:** doomgloom.zip from dragonprime-reborn.ca

## Summary
A Ramius-themed forest special: on a grey road a ghostly carriage approaches, and the player can pray, wait, or run. Outcomes range from favor, gems and special gear (Spectral Sword, Shield of Ramius) to curses, a deadly fight with an evil clone, or death.

## What it does
Forest special, weight 100. "Favor gain" below is `favorgain` (20) plus the player's `spirits` value.
- **Pray for safety**:
  - With at least `favorcheck` (250) favor: gain favor.
  - Otherwise 50%: a 25-round buff (attack ×1.3, defence ×1.2).
  - Otherwise: the player's armour is replaced by the "Shield of Ramius" (armour value ×1.1, +1 armour defence, +1 defence). If already wearing it, a one-round "death" buff that deals `death` (9999) damage to the next enemy.
- **Wait for it...** then:
  - **Jump aside**: lose 1 forest fight; 50% chance also lose 20% of current HP and get an 8-round dizziness debuff (×0.95 attack/defence).
  - **Stand your ground**: 50% drop to 1 HP, 50% gain 2–`gems` (5) gems.
  - **Wave down carriage**: with favor ≤ `fnegbuff` (50) a 13-round curse that damages the player each round; otherwise 1 to (favor × 2) gold and 2–`gems` gems.
- **Run away!** (costs 1 forest fight), one of three:
  - Lose favor.
  - Gain `expgain`% (5%) experience.
  - Meet an evil clone. With less than `clonefavor` (80) favor the player dies and loses 5% experience. Otherwise they fight a clone (level +2, slightly stronger than the player). Win: +7.5% experience and the Spectral Sword replaces the weapon (weapon value ×1.1–1.2, +1–2 damage and attack), or favor if already carrying it. Lose: die and lose all gold.
- **New day**: carrying the Spectral Sword gives +3 × level soul points (if `sword`); wearing the Shield of Ramius gives a permanent ×1.05 defence buff (if `shield`).

## Settings
| Setting | Description | Default |
|---|---|---|
| favorgain | Base favor gained or lost | 20 |
| favorcheck | Favor at which praying gives favor instead of other things | 250 |
| fnegbuff | Maximum favor for the carriage curse | 50 |
| expgain | Percent of experience gained (1–100) | 5 |
| gems | Upper limit of gems that may be gained (lower limit is 2) | 5 |
| clonefavor | Favor needed to fight the clone instead of dying | 80 |
| death | Power of the one-hit death buff | 9999 |
| sword | Spectral Sword daily soul point bonus? | 1 |
| shield | Shield of Ramius daily defence buff? | 1 |

## Player preferences
None.

## Hooks
- `newday` – Spectral Sword and Shield of Ramius bonuses (checked by exact weapon/armour name).
- Event hook `forest` – the encounter, chance 100.

## Database & files
None.

## Notes
- The "instant death" clone branch sets hitpoints to 0 but not `alive = false`.
- Favor can go negative from running away.
- Gear is recognised only by its exact coloured name; renaming the weapon or armour (e.g. by another module) loses the bonus.
