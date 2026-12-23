# Heads Hunter

`classic-lotgd/headhunters.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Oberon of 'Fantasy Italia'
**Requires:** None declared; uses `alignment` (optional) and `jail`
**Source:** headhunters.zip from dragonprime-reborn.ca

## Summary
An Italian-language forest event in which a masked bounty hunter confronts players with low (evil) alignment and either jails them or fights them. Good-aligned players get 10 gold. All player text is in Italian.

## Resurrection compatibility
**Not planned for conversion.** An Italian-only bounty hunter who jails or fights low-alignment players, and it depends on `jail`, which is not planned.

## What it does
Forest special event (weight 100). The hunter's name defaults to "Cacciatore Oberon".
- If the `alignment` module is active and the player's alignment is at or below `alignmin` (default 50):
  - **Arrenditi (surrender)**: the player is jailed (sets the `jail` module's `injail` pref) and sent to the jail.
  - **Fuggi (flee)**: the hunter catches up; the player must surrender or fight.
  - **Attacca! (attack)**: fight the hunter (level 15, attack 50, defense 50, 100 HP by default); running is blocked.
    - Win: level x 45 gold, 1–3 gems and level x 20 experience.
    - Lose: all gold on hand is lost, the player is jailed, and a news line is posted.
- Otherwise (good alignment, or alignment module not active): the hunter leaves; the player sees their alignment and, on continuing, finds 10 gold "for your honesty".

## Settings
| Setting | Description | Default |
|---|---|---|
| huntername | Hunter's name | Cacciatore Oberon |
| alignmin | Alignment at or below which players are hunted | 50 |
| weaponhunter | Hunter's weapon | Spadone pesantissimo |
| attackhunter | Hunter's attack | 50 |
| defensehunter | Hunter's defense | 50 |
| hphunter | Hunter's hitpoints | 100 |
| lvlhunter | Hunter's level | 15 |

## Player preferences
None declared (writes `jail`'s `injail`, and an undeclared `seenspook` pref).

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- Depends on the `jail` module (`modules/jail.php`) without declaring it; without it, surrender/defeat links to a missing module.
- The default `alignmin` of 50 is above the alignment module's evil threshold (33), so neutral players are hunted too.
- Attack/defense 50 are fixed values far above a typical player's stats at most levels; the fight is very hard.
- On defeat the player is not marked dead and HP is left at 0 when sent to jail.
- The victory text uses `$1` instead of `%s`, so the weapon name is not shown; `set_module_pref("seenspook",1)` is a leftover from another module.
- Text contains broken non-UTF-8 accented characters.
