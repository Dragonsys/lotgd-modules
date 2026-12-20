# National Flags

`classic-lotgd/nationflag.php` · **Category:** Stat Display · **Version:** 1.0 · **Author:** Chris Vorndran (idea: Robert)
**Requires:** None
**Source:** nationflag.zip from dragonprime-reborn.ca

## Summary
Players pick their nationality in their preferences, and a flag image is shown on their bio page.

## What it does
- The `user_nationality` preference is a drop-down built from every file in `modules/nationflag/` (about 190 country flag JPGs plus `blank.jpg`); the label is the file name without extension.
- On a player's bio, if a nationality is set, the flag and country name are shown either in the nav column under "Nationality" (`where` = In Nav) or in the bio stats as "Nationality: [flag] (Country)" (`where` = Amongst Bio).

## Settings
| Setting | Description | Default |
|---|---|---|
| where | Where to display the flag (0 In Nav, 1 Amongst Bio) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_nationality | What is your nationality? (flag file name) | none |

## Hooks
- `biotop`: flag in the nav column.
- `biostat` (priority 100): flag in the bio stats.

## Database & files
Flag images in `modules/nationflag/*.jpg` (must stay there; the module reads that directory and links images from it).

## Notes
- The stored pref value is written raw into `<img src='./modules/nationflag/...'>` and into a nav label. Pref values come from a POSTed form; if core does not restrict them to the enum choices, a crafted value would inject HTML into everyone viewing that bio. Escaping the value would close this.
- The directory is scanned every time `getmoduleinfo` runs. Any non-image file placed in the folder appears as a nationality.
