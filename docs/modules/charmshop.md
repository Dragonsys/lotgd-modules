# Charmed One's Shop

`classic-lotgd/charmshop.php` · **Category:** Village · **Version:** 1.1 · **Author:** Seeker
**Requires:** None
**Source:** charmshop0.zip from dragonprime-reborn.ca

## Summary
A village shop (themed on the TV show Charmed) that gives either extra forest fights or an attack buff, a limited number of times per day. Free, and generous with the defaults.

## What it does
- Market nav "Charmed One's Shop" in `location`, for players with at least `minidk` dragon kills.
- The player can visit `timesallowed` times per day (default 1) and choose:
  - **Charmed Ones Cloak:** "Leowyatt's Protection" buff, attack × (1 + `ffgain`/100) for `ffgain` + 10 rounds (default ×1.10 for 20 rounds).
  - **The Book of Shadows:** gain `ffgain` forest fights (default 10).
- Nothing is charged.

## Settings
| Setting | Description | Default |
|---|---|---|
| ffgain | Forest fights gained (also sets buff strength/length) | 10 |
| timesallowed | Visits per day | 1 |
| minidk | Dragon kills before the shop appears | 0 |
| location | Village where the shop appears | default village |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| timestoday | Visits today | 0 |

## Hooks
- `village`: shop nav.
- `newday`: resets visits.

## Database & files
None.

## Notes
- 10 free forest fights a day is a large boost; consider lowering `ffgain`.
- Outputs broken HTML (`<fontsize='+3'>` and an unclosed `</font`).
- Has no `changesetting` hook, so renaming the village leaves the shop at the old name.
