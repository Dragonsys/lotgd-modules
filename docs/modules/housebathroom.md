# House Rooms - Bathroom

`classic-lotgd/housebathroom.php` · **Category:** House System · **Version:** 2.56 · **Author:** Rowne-Wuff Mastaile/Lonny Luberts
**Requires:** odor 1.4, bladder 1.3, houserooms 2.5
**Source:** housepack-098.zip from dragonprime-reborn.ca

## Summary
Fills the House Rooms bathroom: a bath that removes body odour and a toilet that empties the bladder (for Lonny Luberts' odor and bladder modules) and shows the latest news.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert the House System or its add-ons; the best ideas are kept for Dwellings ([#277](https://github.com/Dragonsys/lotgd-modules/issues/277)). This one is an add-on for the House System.

## What it does
- In the bathroom: "Draw a Bath" and "Gottago!" navs.
- **Bath:** sets the `odor` module's `odor` pref to 0.
- **Toilet:** shows the 5 newest news items ("Lonny's Latest", with a link to pqcomp.com), sets `bladder` to 0 and `emptied` to 1 in the bladder module.
- Both pages offer the other action, the room exits and the Main Hall. No cost or daily limit.

## Settings
| Setting | Description | Default |
|---|---|---|
| toiletname | Brand of the toilet | MusteliCo MusTEK |

## Player preferences
None (sets the `houserooms` prefs `bathroomfull`/`bathroomnavs`).

## Hooks
- `roomsdefines` – switches on the player's bathroom prefs.
- `housenavs` – registered, no handler.
- `bathroomcontents` – room text and navs.

## Database & files
Reads the `news` table. Notes for the house pack are in `modules/housebathroom/` (`notes.txt`, `house.txt`).

## Notes
- The install/uninstall loops fetch only the first account row, so they set the prefs for one account only; `roomsdefines` fixes this per player at runtime.
- Uses `each()` (removed in PHP 8) and `or die(db_error(LINK))`.
