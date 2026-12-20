# Mount Summoning

`classic-lotgd/mountsummon.php` · **Category:** Forest · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** mountsummon.zip from dragonprime-reborn.ca

## Summary
Lets players switch their mount's combat buff off and on for free at the healer, for those who want to fight without their mount's help.

## Resurrection compatibility
**Not planned for conversion.** A free toggle that few players would want.

## What it does
- On the healer's page (only reached when the player is wounded, which the author says is deliberate), adds "Special Services > Unsummon your mount" or "Summon your mount" if the player has a mount buff, plus a line saying the service is free.
- Unsummon suspends the `mount` buff; Summon unsuspends it. Remaining buff rounds are kept.

## Settings
None.

## Player preferences
None.

## Hooks
- `potion` – adds the nav on the healer page.

## Database & files
None; uses core `lib/battle-skills.php`.

## Notes
- The service text is printed even when the player has no mount buff.
- A suspended mount buff is replaced on the next new day by the core's fresh mount buff.
