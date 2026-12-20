# Mount Age

`classic-lotgd/mountage.php` · **Category:** General · **Version:** 1.06 · **Author:** Enhas
**Requires:** None (optional: prizemount)
**Source:** mountage.zip from dragonprime-reborn.ca

## Summary
Mounts grow older each game day; old mounts sometimes tire (shorter buff) and very old mounts can die of old age.

## What it does
- Each new day the player's mount ages by one day (except the prize mount from the prizemount module).
- From `ageweak` days on, there is a 1-in-5 chance each new day that the mount is "dazed": its buff rounds for the day are halved.
- From `agedie` days on, there is a 1-in-10 chance each new day that the mount dies: it is removed, its buff stripped, and the player loses 25% of their forest turns for the day.
- Buying a different mount resets the age to 0. The prize mount does not age; its age is backed up so that switching away and back is handled.

## Settings
| Setting | Description | Default |
|---|---|---|
| ageweak | Game days after which mounts can weaken | 75 |
| agedie | Game days after which mounts can die | 200 |
| prizemountid | ID of the prize mount (filled in automatically, view only) | (blank) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| mountage | Age of the current mount | 0 |
| agebackup | Backup age used around the prize mount (view only) | (blank) |
| oldmountid | ID of the mount being tracked (view only) | (blank) |

## Hooks
- `newday` – ages the mount, rolls weakness and death.
- `stable-mount` – restores the age after buying back a non-prize mount.

## Database & files
None. Uses core `lib/mountname.php`.

## Notes
- The weakness check runs in the same new-day hook as the core mount buff, so whether the halving applies depends on hook order relative to core's mount buff setup.
- All the age bookkeeping runs on every hook call, and `set_module_setting("prizemountid")` is written on every call, which is unnecessary database work.
- There is no notice to the player about the mount's age before it weakens or dies.
