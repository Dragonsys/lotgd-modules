# House Rooms - Lounge Keycutter

`classic-lotgd/houseloungekeys.php` · **Category:** House System · **Version:** 2.56 · **Author:** Rowne-Wuff Mastaile/Lonny Luberts
**Requires:** houserooms 2.5
**Source:** housepack-098.zip from dragonprime-reborn.ca

## Summary
Moves key handling of the House System into the lounge as a "Keycutter": the owner can give and withdraw house keys there.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert the House System or its add-ons; the best ideas are kept for Dwellings ([#277](https://github.com/Dragonsys/lotgd-modules/issues/277)). This one is an add-on for the House System.

## What it does
- In the lounge the owner sees "Cut a Key" and "Withdraw Key"; visitors only see the description.
- The house main hall's Give/Withdraw Key navs are blocked.
- **Cut a Key:** shows how many "rooms" are left (house `maxkeys` minus keys already issued), searches players by name and adds a `housekeys` row for the chosen player, who gets a system mail.
- **Withdraw Key:** lists flatmates; clicking one deletes their key and mails them.

## Settings
| Setting | Description | Default |
|---|---|---|
| brand | Brand of the keycutter | MusteliCo MusTEK |
| race | Race of the makers | Mustelids |

## Player preferences
None (sets `houserooms` lounge prefs).

## Hooks
- `roomsdefines` – switches on the lounge prefs.
- `housenavs` – blocks the main-hall key navs.
- `loungecontents` – lounge text and navs.
- `houseroomswherecan` – "door labeled Lounge" text.

## Database & files
Reads/writes the house module's `housekeys` table.

## Notes
- Keys cut here are free and limited only by `maxkeys`; the house module's bought-key count (`keyamnt`/`keysgiven`) is bypassed and not updated.
- **SQL injection (POST):** the posted `acc` goes unquoted into `DELETE ... WHERE ownerid=$acc`, and the posted `to` is put into SELECT/INSERT unescaped.
- Uses `mysql_fetch_row/array` and `ereg_replace` (removed in PHP 7). Same install loop bug as the other house pack modules.
