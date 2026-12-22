# Popup Banners

`classic-lotgd/popupbanners.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Billie Kennedy
**Requires:** None
**Source:** popupbanners.zip from dragonprime-reborn.ca

## Summary
Adds an admin-supplied block of HTML/JavaScript (intended for a pop-under ad network) to the page header ad area on every page. Only useful if you run that kind of advertising.

## Resurrection compatibility
**Not planned for conversion.** It only shows ad banners, and ad code can go in the template instead.

## What it does
- On every page footer it appends the `bannercode` setting to `$args['headerad']`, which the template prints in the header ad slot.
- The default code loads a pop-under script from `popuptraffic.com` tied to the original author's account (`l=imperialx`). Change or clear it before enabling.
- There is no player-facing feature and no run page.

## Settings
| Setting | Description | Default |
|---|---|---|
| bannercode | HTML/JavaScript inserted into the header ad area | `<SCRIPT ... src='http://www.popuptraffic.com/assign.php?l=imperialx&mode=behind'></script>` |

## Player preferences
None.

## Hooks
- `everyfooter`: adds `bannercode` to the `headerad` list.

## Database & files
No tables. External URL in the default setting: `http://www.popuptraffic.com/assign.php`.

## Notes
- The default value points to a third-party ad network under someone else's affiliate ID; that domain may now serve anything. Clear or replace it.
- The setting is output raw, so anyone with module-settings access can inject arbitrary script into every page (expected for an ad module).
- Reads an unused `cost` setting; `popupbanners_run()` is empty.
