# House Rooms - Cellar

`classic-lotgd/housecellar.php` · **Category:** House System · **Version:** 1.0.7 · **Author:** Rowne-Wuff Mastaile, altered by Enderandrew
**Requires:** houserooms 1.0.4
**Source:** housecellar.zip from dragonprime-reborn.ca

## Summary
Fills the House Rooms cellar with a once-a-day random encounter and an optional secret tunnel that teleports the player to admin-chosen module locations.

## Resurrection compatibility
**Not planned for conversion.** The cellar belongs to the House System, and I decided not to convert that system or any of its add-ons. The best ideas are kept for Dwellings ([#277](https://github.com/Dragonsys/lotgd-modules/issues/277)).

## What it does
- The cellar room shows a trapdoor with "Enter!". Once per day (superusers unlimited) one of four outcomes (equal odds):
  1. Ghostly noises scare the player away (no effect).
  2. A random other player jumps out as "the leprechaun": the player loses half their hitpoints.
  3. A random player is filming a cooking show: with `usechow` active the player should get a food item, otherwise gains 1–10 HP.
  4. A mysterious tunnel. If travel (`opmain`) is on, one of 15 slots is rolled; if that slot is enabled the player is moved to its city and given a "Continue" link to its module, otherwise "the tunnel seems to continue" and they can roll again.
- New day resets the daily use and switches the cellar on for house owners.

## Settings
| Setting | Description | Default |
|---|---|---|
| opmain | Enable tunnel travel | 0 |
| loc1 ... loc15 | Module name the tunnel leads to | modulename |
| city1 ... city15 | Village the player is placed in | game's village name |
| desc1 ... desc15 | Arrival text | You push yourself up from under a rock and find yourself in ... |
| on1 ... on15 | Slot enabled | 0 |
| brand | Brand of the intruder's torch | MusTEK |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasused | Used the cellar today | 0 |

## Hooks
- `cellarcontents` – trapdoor text and nav.
- `newday` – resets `hasused`, enables the cellar.

## Database & files
Reads a random row from `accounts`. Readme: `modules/housecellar/readme.txt`.

## Notes
- **Will not load on PHP 7+:** the "already used today" branch uses `break` outside a loop/switch, a compile-time fatal error.
- Tunnel slot 10 checks `on1` instead of `on10`.
- If travel is off the tunnel page has no navs at all, leaving the player stuck.
- The usechow food code starts with `$done = 1`, so no food is ever added.
- The newday code sets `cellarnavs` as a module setting instead of a pref.
