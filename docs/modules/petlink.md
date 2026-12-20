# Petition Link

`classic-lotgd/petlink.php` · **Category:** Administrative · **Version:** 1.1 · **Author:** CortalUX
**Requires:** None
**Source:** petlink.zip from dragonprime-reborn.ca

## Summary
Puts a "Petition Viewer" link on every page for staff with petition rights, so they can jump to petitions without going through the Grotto.

## Resurrection compatibility
**Not planned for conversion.** The game already puts a Petition link on every page.

## What it does
- On every page except the Grotto and the petition viewer, staff with the `SU_EDIT_PETITIONS` flag get a "Superuser > Petition Viewer" nav.
- Each staff member can turn it off in their preferences ("Show petition link?"); the preference is only offered to users with petition rights.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| check_link | Show petition link | 1 |

## Hooks
- `everyfooter`: adds the nav.
- `checkuserpref`: shows the preference only to petition editors.

## Database & files
None. Readme: `modules/petlink/readme.txt`.

## Notes
- Sets `override_forced_nav` in its module info although it has no run function; harmless here but unnecessary.
