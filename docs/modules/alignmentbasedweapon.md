# Weapons based on alignment

`classic-lotgd/alignmentbasedweapon.php` · **Category:** Forest Specials · **Version:** not set · **Author:** Christian Rutsch for shinobilegends.com
**Requires:** None declared (needs the Shinobi Legends `alignment` module and its `modules/alignment/func.php`)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A forest/travel event with a sword in a stone that only a player of the matching alignment and demeanor can draw. Winning a fight against a ghostly monk gives a strong permanent weapon (until the next dragon kill), and a garden shrine lets the owner meditate on it for a daily combat buff.

## What it does
- **Event** (forest chance `chanceforest`, default 100; travel chance `chancetravel`, default 50; 0 if the player already has the weapon or got one this DK): a random sword is shown, its fog colour hinting at the alignment (white good, grey neutral, black evil) and its flashes at the demeanor (icy lawful, watery neutral, lightning chaotic).
  - **Leave** – nothing happens.
  - **Draw the sword** – fails unless the sword's type matches the player's current demeanor/alignment (from the alignment module) and the player is at least `minlevel` (default 5).
  - On a match the ghost `oldmonk` attacks. Its HP is player max HP × 1.0–`healthmultiplier` (default 1.4), attack/defence are the player's × `attackmultiplier`/`defensemultiplier` (default 1.7). Player buffs and companions are suspended.
- **Win:** the player gets the weapon named in the matching setting, weapon damage set to 16 (attack adjusted), value 0, weapon shop disabled for them. 50% chance HP is restored to its pre-fight value. A news line is posted.
- **Lose:** lose `exploss` % experience (default 10) and all gold, die.
- **Meditation Shrine** (gardens): owners with turns left who have not meditated today can meditate for 1 turn. If their alignment/demeanor no longer matches the weapon, it shatters (weapon becomes Fists, damage 0, HP 1). Otherwise they get a 20–25 round buff: lawful +30% defence, neutral +15% attack and defence, chaotic +30% attack and 80–100% defence; good adds a 10–50 damage strike, neutral adds lifetap and regeneration (and 5–10 extra rounds), evil adds 2–4 minions of 0–15/20 damage.
- Dragon kill clears the weapon and the once-per-DK flag; new day resets the meditation flag.

## Settings
| Setting | Description | Default |
|---|---|---|
| lawful-good … chaotic-evil (9 settings) | Name of the weapon for each alignment/demeanor combination | Mighty Super Power Force |
| chanceforest | Chance to appear in the forest (0–100) | 100 |
| chancetravel | Chance to appear during travels (0–100) | 50 |
| minlevel | Minimum level to draw the sword | 5 |
| oldmonk | Name of the old monk | `#Old Sensei |
| healthmultiplier | Monk health multiplier (0.8–2.5) | 1.4 |
| attackmultiplier | Monk attack multiplier (0.5–5) | 1.7 |
| defensemultiplier | Monk defence multiplier (0.5–5) | 1.7 |
| leveladd | Monk level modifier (-2 to 5) | 2 |
| exploss | Percent of experience lost on defeat | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasweapon | Has an alignment-based weapon | 0 |
| typeofweapon | Weapon type (two digits: demeanor, alignment) | 11 |
| meditatedtoday | Has already meditated today | 0 |
| gainedaweaponthisdk | Gained a weapon this DK | 0 |
| hitpointsafer | Hitpoints before the fight (view only) | 1 |

## Hooks
- Event hooks `forest` and `travel` – sword in the stone.
- `gardens` – adds the Meditation Shrine nav.
- `dragonkill` – clears `hasweapon` and `gainedaweaponthisdk`.
- `newday` – clears `meditatedtoday`.
- `modify-weapon` – marks all shop weapons unavailable while the player owns the alignment weapon.

## Database & files
No tables. Includes `modules/alignment/func.php` for `is_good()`, `is_evil()`, `is_lawful()`, `is_chaotic()`.

## Notes
- The repo's `modules/alignment/func.php` is a different file that does not define `is_good`/`is_evil`/`is_lawful`/`is_chaotic`; this module needs the Shinobi Legends version (with demeanor support) or it fatals as soon as the event or shrine runs.
- `creaturelevel` uses `min(1, level + leveladd)`, so the monk is always level 1 or lower (meant to be `max`), making `leveladd` useless.
- On defeat, suspended buffs and companions are not unsuspended.
- The shrine nav is shown to everyone in the gardens even without a weapon.
