# House Rooms - Bedroom Vault

`classic-lotgd/housebedroomvault.php` · **Category:** House System · **Version:** 2.56 · **Author:** Rowne-Wuff Mastaile/Lonny Luberts
**Requires:** houserooms 2.5
**Source:** housepack-098.zip from dragonprime-reborn.ca

## Summary
Moves the House System's gold/gem chest (and optionally the Sleep/logout link) into the bedroom as a "Vault".

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert the House System or its add-ons; the best ideas are kept for Dwellings ([#277](https://github.com/Dragonsys/lotgd-modules/issues/277)). This one is an add-on for the House System.

## What it does
- **Bedroom:** if `blockbed` is on, a "Catch Some Z's" nav logs the player out using the house module's sleep. Always shows the Vault navs: withdraw/deposit gold, withdraw/deposit gems.
- In the house main hall the house module's Sleep (when `blockbed`), and chest withdraw/deposit navs are blocked.
- **Vault pages** use the house module's settings: withdraw up to level × `goldperlevel` (gems: `gemperlevel`), `goldwith`/`gemwith` times a day, deposit capped by `treasuresize`/`maxgems`. The house owner gets a system mail for every transaction (also their own).

## Settings
| Setting | Description | Default |
|---|---|---|
| blockbed | Show the Sleep nav only in the bedroom | 1 |

## Player preferences
None (uses the house module's `golddone`/`gemdone` and the `houserooms` bedroom prefs).

## Hooks
- `roomsdefines` – switches on the bedroom prefs.
- `housenavs` – blocks the main-hall chest/sleep navs.
- `bedroomcontents` – bedroom text and navs.
- `houseroomswherecan` – "door labeled Bedroom" text.

## Database & files
Uses the house module's object prefs `treasure`/`gemtreasure`.

## Notes
- **Gold/gem duplication:** the vault reads the chest balance from the *player's own* house (`acctid`) but writes the result to the house being visited (`id`). A key holder visiting a friend's house can withdraw up to their own chest's balance from the friend's vault without their own chest changing, and the friend's chest is overwritten with a wrong value. Deposits likewise overwrite the friend's chest.
- **Negative gem deposit:** in the gem deposit op the deposit code runs even when the posted amount is ≤ 0, so posting a negative number gives the player gems and lowers the chest.
- Deposit maximum uses `goldperlevel`/`gemperlevel` instead of the house module's deposit settings; the daily withdraw limit is only checked when showing the form, and the gem check uses core `transferredtoday`.
- The vault forms post to a URL with `frombedroom=1` while the navs use `bedroomfrom=1`.
- Same install loop bug as the other house pack modules (only the first account is updated).
