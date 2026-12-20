# A Dragon Mount

`classic-lotgd/dragonmount.php` · **Category:** Mounts · **Version:** 0.4 · **Author:** Maeher
**Requires:** None
**Source:** dragonmount.zip from dragonprime-reborn.ca

## Summary
Adds a "Barely Tamed Dragon" mount to the stables. It is a strong mount but has a will of its own: it may fly off in the forest, fight the player if they try to sell or trade it, or fall in love with the Green Dragon and turn on the player in the dragon's cave.

## What it does
- **Install** creates the mount in the `mounts` table (category "Dragons"): 30000 gold, 120 gems, 20 DK cost, 9 extra forest fights, and a permanent buff where the dragon breathes fire on the enemy each round for up to ceil(((log(DKs + 1) + 1) × level) / 2) damage and lowers enemy attack to ×0.9. Its id is stored in `dragonid`. Uninstall deletes the mount.
- **Stables**: owners cannot open the "examine" page for the dragon (and players whose dragon flew away cannot buy it again there).
- **Selling or trading it**: after the stable transaction the dragon feels betrayed and attacks (level +2, the player's attack/defence plus a bit, max HP + up to 25 × level). Win: it dies. Lose: it spares the player at 2 HP and flies off.
- **Forest event** (weight 100 for owners, and for players whose dragon flew away):
  - Owner: the dragon flies away (mount and buff removed, `flewaway` set).
  - Dragon flew away: it returns. If the player has no mount it rejoins them. If they bought another mount, it kills that mount, then either leaves for good (50%) or attacks the player.
- **Dragon's cave**: when an owner seeks the Green Dragon there is a `fallinlove` (15%) chance their dragon falls in love with it. The mount is lost and the player must kill their own dragon before facing the Green Dragon; losing sends them to the Shades.

## Settings
| Setting | Description | Default |
|---|---|---|
| fallinlove | Probability (%) that the dragon falls in love with the Green Dragon | 15 |
| dragonid | ID of the dragon in the mounts table (view only) | |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| flewaway | Has the player's dragon flown away? | 0 |

## Hooks
- `buffdragon` – love check before the Green Dragon fight.
- `footer-stables` – hides the dragon's examine link.
- `boughtmount`, `soldmount` – start the betrayal fight.
- Event hook `forest` – fly-away/return events, chance 100 for owners or after a fly-away.

## Database & files
Inserts (and on uninstall deletes) a row in `mounts`. No files.

## Notes
- The file starts with a UTF-8 byte-order mark before `<?php`, which is sent as output on every request that loads the module and can cause "headers already sent" errors. Remove it before use.
- With event weight 100, owners will see the dragon fly away often; while it is away they have no mount and no refund.
- Uninstalling deletes the mount row while players may still own it.
- On the cave defeat the player is sent to the Shades without `alive` being set to false by this module.
