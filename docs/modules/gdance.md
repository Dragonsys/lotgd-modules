# Aura's Gypsy Dance Hut

`classic-lotgd/gdance.php` · **Category:** Village · **Version:** 1.0 · **Author:** Niksolo
**Requires:** None
**Source:** gdance.zip from dragonprime-reborn.ca

## Summary
A village shop where the player can learn one dance per day for a small buff, extra hitpoints or charm. A price is calculated and checked but never actually charged, so the dances are free.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- Adds **Aura's Gypsy Dance Hut** to the market nav of the village `gdanceloc`.
- Price shown/checked: player level x (DKs + 1) + 250 gold. If the player has at least that much gold and has not danced today, four dances are offered:
  - **Raks al Sharki**: "Gypsy Agility", 20 rounds, defence x1.02.
  - **Duffali Dance**: "Gypsy Strength", 20 rounds, attack x1.05.
  - **Banjara Dance**: +200 hitpoints (can exceed max).
  - **Romany Madrigal**: +5 charm.
- One dance per day; the flag resets at new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| gdanceloc | Where the Hut appears | game's default village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| dancetoday | Has the user danced today | No |

## Hooks
- `newday`: resets `dancetoday`.
- `changesetting`: follows a village rename.
- `village`: shop link.

## Database & files
None.

## Notes
- The gold price is never subtracted; it only acts as a minimum-gold requirement.
- +200 HP and +5 charm per day are strong at low levels compared with the tiny buffs.
- The file does `require_once("common.php")` and has blank lines after the closing `?>`, which are sent as output when the module loads (can cause "headers already sent" warnings).
