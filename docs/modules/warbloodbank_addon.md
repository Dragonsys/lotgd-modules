# Bloodbank - Addon

`classic-lotgd/warbloodbank_addon.php` · **Category:** Clanwar · **Version:** 1.1 · **Author:** CortalUX
**Requires:** clanwar 1.9, bloodbank 2.0
**Source:** Clans__clanwarpack.zip from dragonprime-reborn.ca

## Summary
A clanwar add-on for the bloodbank module: during a clan war, players can give "war blood" to Vladimir to earn Sneak Points for their clan's side, with a growing risk of dying. As written, the entry link never appears.

## Resurrection compatibility
**Not started.** Would need a complete rewrite: it needs the unconverted Blood Bank, and its link never appears.

## What it does
- Meant to add **Give Blood for the War** to the blood bank's main page while a clan war is running (clanwar `warstat` = 2).
- Each donation:
  - After 5 donations, each further one has a 1 in 5 chance of killing the player (dead, -5% experience, news line), which also costs the clan side `die` points.
  - Otherwise the clan side gains `snkp` points (via clanwar), the player loses 10 HP (not below 1), and the blood bank menu is shown again with another donation link.
- Points count as "Sneak Points" in the clanwar points table.

## Settings
| Setting | Description | Default |
|---|---|---|
| snkp | Points gained for giving blood | 0 |
| die | Points lost for dying | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| blood | Blood taken today | 0 |

Per clan (`prefs-clans`): `snkp`, sneak points earned (0).

## Hooks
- `clanwar-points`: adds this module's points to "Sneak Points".
- `footer-runmodule`: adds the donation link on the blood bank page.

## Database & files
None. Includes `modules/clanwar.php` at file level and uses `clanwar_module_pointinc()`.

## Notes
- The link condition ends with `op==""` (missing `$`). On PHP 7 the constant becomes the string `"op"`, which never equals `""`, so the link is never shown; on PHP 8 it is a fatal error on every blood bank page.
- `blood` is never reset (no newday hook), so after five donations ever, every donation has the 20% death risk.
- Both point settings default to 0, so nothing is awarded until configured.
