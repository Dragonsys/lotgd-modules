# Confirm Race and Specialty

`classic-lotgd/confirmrs.php` · **Category:** RPGSL · **Version:** 1.11 · **Author:** RPGSL
**Requires:** None
**Source:** confirmrs.zip from dragonprime-reborn.ca

## Summary
Gives players a limited "undo" after picking their race or specialty during a new day.

## What it does
- **After choosing a race** (`setrace`): adds "I don't want this race!" if allowed and the player has not used up their changes. Choosing it clears the race, counts one change, and sends the player back to `newday.php` to pick again.
- **After choosing a specialty** (`set-specialty`): same, with "I don't want this specialty!".
- Leaving the Arachnus race doubles charm back (that race halves charm when chosen).
- **Dragon kill**: each counter goes down by one.

## Settings
| Setting | Description | Default |
|---|---|---|
| ra | Allow characters to change their mind when choosing a race? | 1 |
| rat | How many times can they change their mind on race each DK? | 1 |
| sp | Allow characters to change their mind when choosing a specialty? | 1 |
| spt | How many times can they change their mind on specialty each DK? | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| timesr | Race changes used this DK | 0 |
| timess | Specialty changes used this DK | 0 |

## Hooks
- `setrace`: race undo nav.
- `set-specialty`: specialty undo nav.
- `dragonkill`: lowers the counters.

## Database & files
None. Readme in `modules/confirmrs/readme.txt` (install steps only).

## Notes
- The dragon kill hook decreases each counter by one instead of resetting it, so with a limit above 1 the "per DK" allowance does not fully refresh.
- Only the race and specialty fields are cleared. Anything a race or specialty module set when it was chosen (other than the Arachnus charm) is not undone.
