# Dwarf Pak

`classic-lotgd/dwarfpak.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Robert
**Requires:** None (optional: alignment)
**Source:** dwarfpak.zip from dragonprime-reborn.ca

## Summary
Seven small forest events about dwarves (or whoever `nameset` names), shown in a fixed rotation. Most give a little gold; one takes half the player's gold. Some outcomes depend on alignment.

## Resurrection compatibility
**Not planned for conversion.** It has seven small forest events about dwarves in a fixed rotation, with little gameplay.

## What it does
Forest event, chance 50. Each time it fires the player sees the next event in the cycle (stored in the `event` pref, 1→7 then back to 1):
1. Sleeping dwarf: steal 1–`goldset` gold, `goldset`/2 gold, or level × `goldset` gold.
2. Dwarf stuck in a snare: shaken for 1–`goldset`, `goldset`/2 or `goldset` gold. Alignment ≤30: beat him (-1 alignment); ≥70: cut him down (+1).
3. Dazed dwarf: evil (≤30) players kill him for 1–`goldset` gold (-1 alignment); good (≥70) take him home for the same reward (+1); others get a warning.
4. Dwarf carcass: neutral players find 1–`goldset` gold; evil/good get text only (thresholds from the alignment module's `evilalign`/`goodalign`).
5. Dwarf village: if the player has 10+ gold, half of it is stolen.
6. Dwarf under a tree: good or evil players get level × `goldset` gold; neutral nothing.
7. Remains under a tree: `goldset` gold.

Gold gains are written to the debug log.

## Settings
| Setting | Description | Default |
|---|---|---|
| turnset | Turns to gain or lose (1–10) | 1 |
| goldset | Gold to gain or lose (2–100) | 20 |
| nameset | Who appears in these events | Dwarf |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| event | Which event comes next (1–7) | 1 |

## Hooks
- Event hook `forest` – chance 50.

## Database & files
None.

## Notes
- `turnset` is not used anywhere.
- When the alignment module is not active, `$alignment`, `$evil` and `$good` are undefined, so the "evil" branches run (null ≤ 30) and the code still calls `increment_module_pref(..., 'alignment')`.
- Event 5 (lose half your gold) is unconditional and comes around every seventh trigger.
