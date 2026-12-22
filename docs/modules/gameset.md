# Game Setting (special)

`classic-lotgd/gameset.php` · **Category:** General · **Version:** 1.0 · **Author:** Robert
**Requires:** None
**Source:** gameset0.zip from dragonprime-reborn.ca

## Summary
For servers that do not want races or specialties: forces every player's race and specialty to fixed values (default "Human" and a dummy specialty code `AA`), so the race and specialty choice screens are skipped. Meant as a base for other custom game-wide settings.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so I have no plans to convert it. Its whole purpose is to force every player to one race and a dummy specialty (`AA`) and skip the choice screens. Resurrection's new day accepts only the bundled races (Human, Elf, Dwarf, Troll) and specialties (DA, MP, TS). Anything else makes `resurrection_newday_validate()` in `lib/newday_daily.php` throw "Invalid bundled identity", so the forced specialty would stop every player's new day.

## What it does
- On login, if the player's race or specialty differs from the configured values, they are overwritten.
- At new day, if the player has unspent dragon points (i.e. just after a dragon kill, when race/specialty were reset), race and specialty are set again before the choice screens.
- The author suggests using the translator to hide race/specialty text in bios and elsewhere.
- Uninstall clears the specialty of every account that has the `specset` code.

## Settings
| Setting | Description | Default |
|---|---|---|
| raceset | Name of everyone's race | Human |
| specname | Name of everyone's specialty | none |
| specset | Specialty code stored on accounts ("do not change") | AA |

## Player preferences
None.

## Hooks
- `newday-intercept`: re-sets race and specialty after a dragon kill.
- `player-login`: forces race and specialty on every login.

## Database & files
Updates `accounts.specialty` on uninstall. No tables of its own.

## Notes
- `specname` is never used in the code.
- Do not combine with race or specialty modules: their choices are overwritten on the next login.
- The `specset` setting is inserted into the uninstall SQL unescaped (admin-controlled value).
