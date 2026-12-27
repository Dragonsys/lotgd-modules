# Stat Display Control Panel

`classic-lotgd/displaycp.php` · **Category:** Stat Display · **Version:** 1.22 · **Author:** Chris Vorndran
**Requires:** None (drunkenness display reads the `drinks` module's pref)
**Source:** displaycp.zip from dragonprime-reborn.ca

## Summary
Adds optional lines to the character stats panel (specialty, dragon kills, days since DK, charm, gold in bank, seen master, favor, donation points, drunkenness bar, PvPs). Each player chooses which to show; the admin can disable any of them.

## Resurrection compatibility
**Not planned for conversion.** A clean-room rewrite, [Stat Panel](statpanel.md) (`statpanel`), replaces it, together with the nine other stat display modules: a new module for Resurrection Enhanced, in [enhanced/statpanel/](../../enhanced/statpanel/README.md).

## What it does
- Each item is shown only if both the player's preference and the matching admin override are on:
  - Specialty (Vital Info), Dragonkills and Days Since DK (Extra Info), Charm, Gold in Bank and Seen Master (Personal Info).
  - Favor while alive, under the heading chosen by `wo`.
  - Donation points available and/or total (Extra Info).
  - Drunkenness: a coloured bar with a label from the six level names, based on the `drinks` module's `drunkeness` pref (0–100; thresholds 5, 20, 40, 60, 80).
  - Player fights left today.

## Settings
| Setting | Description | Default |
|---|---|---|
| sober | Name of true soberness | Sober |
| level1 | Name of level one of drunkenness | Buzzed |
| level2 | Name of level two of drunkenness | Tipsy |
| level3 | Name of level three of drunkenness | Sloshed |
| level4 | Name of level four of drunkenness | Stumbling |
| level5 | Name of true drunkenness | Crap-Faced |
| wo | Which heading favor falls under (Vital, Personal, Extra Info) | Vital Info |
| spec | Allow users to show Specialty | 1 |
| charm | Allow users to show Charm | 1 |
| dk | Allow users to show Dragonkills | 1 |
| dsdk | Allow users to see Days Since DK | 1 |
| gib | Allow users to show Gold in Bank | 1 |
| mast | Allow users to show Seen Master | 1 |
| fav | Allow users to show Favor | 1 |
| donate | Allow users to show Donation Points | 1 |
| drunk | Allow users to show Drunkenness | 1 |
| pf | Allow users to show PvPs | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_showspec | Show Specialty | 1 |
| user_showcharm | Show Charm | 0 |
| user_showdk | Show Dragonkills | 1 |
| user_showdsdk | Show Days Since DK | 1 |
| user_showgib | Show Gold in Bank | 0 |
| user_showmast | Show whether you fought your master today | 0 |
| user_sfav | Show Favor whilst alive | 0 |
| user_showpart | Show current Donation Points | 0 |
| user_showfull | Show total Donation Points | 0 |
| user_showdrunk | Show Drunkenness | 0 |
| user_showpf | Show PvPs | 0 |

## Hooks
- `charstats` – adds the chosen stat lines.

## Database & files
None.

## Notes
- Calls the `specialtynames` hook on every hook call, even when specialty is not shown.
- If `drinks` is not installed the drunkenness bar always shows "Sober".
