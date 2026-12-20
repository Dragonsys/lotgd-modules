# Experience Bar

`classic-lotgd/expbar.php` · **Category:** Stat Display · **Version:** 1.0 · **Author:** JT Traub, based on an idea by Dan Van Dyke
**Requires:** None

## Summary
Replaces the Experience line in the character stats panel with a small progress bar toward the next level, optionally alongside the number and the target.

## Resurrection compatibility
**Not planned for conversion.** The game's character panel already has hitpoint and experience bars.

## What it does
- In the stats sidebar ("Personal Info" > "Experience"), shows any combination of:
  - the current experience number (`showexpnumber`);
  - "/ required exp" for the next level (`shownextgoal`, only with the number);
  - a 70 px bar: filled white for progress from the previous level's requirement to the next, red for the rest; turns blue once you have enough to challenge your master.
- If both number and bar are off, it shows "hidden".

## Settings
| Setting | Description | Default |
|---|---|---|
| showexpnumber | Show current experience number | Yes |
| shownextgoal | Show the exp needed for next level (only if current exp is shown) | No |
| showbar | Show the experience toward next level as a bar | Yes |

## Player preferences
None.

## Hooks
- `charstats` — rewrites the Experience stat.

## Database & files
None.

## Notes
- The experience value is built as a string with `check_temp_stat("experience",1)` appended. When a temporary experience modifier is active, that string is then compared numerically, so the bar percentage can be off in that case.
