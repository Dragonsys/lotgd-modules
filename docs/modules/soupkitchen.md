# Soup Kitchen

`classic-lotgd/soupkitchen.php` · **Category:** Village · **Version:** 1.2 · **Author:** Robert
**Requires:** None
**Source:** soupkitchen_v1x.zip from dragonprime-reborn.ca

## Summary
A small flavour shop in the village ("senseless mod" per its own description): players can rob it once a day for a few gold at the cost of the same amount of charm, or donate gold to gain charm.

## Resurrection compatibility
**Not planned for conversion.** A self-described senseless shop.

## What it does
- **Soup Kitchen** link in the tavern section of `storeloc`.
- **Rob the Place** (once per day): gain `minch`-`maxch` gold (default 1-3) and lose the same amount of charm; adds a news line naming the player and race.
- After robbing, every further visit that day the vagrants attack: HP drops to 75% (if the player has at least 10 HP).
- **Make Donation** (once per day, only if the player has at least `donatecost` gold and less than `stopch` charm): pay `donatecost` gold (default 2000) for +`chgive` charm (default 1), with a news line.

## Settings
| Setting | Description | Default |
|---|---|---|
| storeloc | Where the store appears | game's village name |
| minch | Min charm lost (and gold gained) for robbing | 1 |
| maxch | Max charm lost (and gold gained) for robbing | 3 |
| stopch | Only players with less than this charm can donate | 20 |
| donatecost | Donation amount | 2000 |
| chgive | Charm gained for a donation | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| robtoday | Robbed today | 0 |
| robtotal | Total robberies | 0 |
| donatetoday | Donated today | 0 |
| donatetotal | Total donations | 0 |

## Hooks
- `changesetting`: follows a village rename.
- `newday`: resets the daily flags.
- `village`: store link.

## Database & files
None.

## Notes
- The donation text and debuglog always say "2000" regardless of `donatecost`, and the debuglog prints the robbery amount instead of the charm gained.
- Charm can go negative from robbing.
