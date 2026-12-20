# Trading Converter

`classic-lotgd/tradingconvert.php` · **Category:** Converter · **Version:** 5.0 · **Author:** DaveS
**Requires:** None (used once, together with the old and new `trading` modules)
**Source:** tradingmodified.zip from dragonprime-reborn.ca

## Summary
A one-time admin tool that migrates player data from the old Trading module (separate prefs per good) to DaveS's modified Trading 5.x, which stores everything in a single serialized `allprefs` pref. Uninstall it after use.

## Resurrection compatibility
**Not planned for conversion.** A one-time migration tool for old installs; a fresh game has nothing to migrate.

## What it does
- **On install**: for every account, reads the 37 old `trading` prefs (goods, prices, availability, daily trades, last shop) and stores them as one serialized array in this module's `allprefs` pref. It then tells the admin to uninstall the old trading module and install the new one.
- **Grotto → Converters → Convert trading**: copies each account's `allprefs` into the new `trading` module's `allprefs` pref, then says the converter can be uninstalled.
- Upgrade order (from `modules/tradingconvert/tradingmodified/trading/readme.txt`): install converter, uninstall old trading and remove its files, copy in the new trading files, install it, run Convert trading, uninstall the converter. The readme also says to view any user's converter prefs first; in this version the copy already happens at install.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allprefs | Preferences for trading (view only) | (empty) |

## Hooks
- `superuser` – "Convert trading" link under Converters.

## Database & files
- Reads all `accounts` and `module_userprefs` entries for `trading`.
- Bundled install material in `modules/tradingconvert/tradingmodified/`:
  - `trading/` – readme and the helper folder of the modified Trading 5.x (`trading/trading/trading.php`, `trading_build.php`, `trading_event.php`, `dohook/*.php`). The new main `trading.php` is not in the bundle.
  - `lonnycastle/` – Lonny's Castle 5.x room files (`lonnycastle/lonnycastle/*.php`, `castle.gif`) and readme (rooms moved from `modules/lib` into `modules/lonnycastle`).

## Notes
- The `modules/trading.php` in this repo is the old 2.2 version (separate prefs); this converter only makes sense if you upgrade to the modified 5.x version.
- The install loop calls `get_module_pref` 37 times per account, which can be slow on a large user table.
- The Converters link is shown to every staff member who can open the grotto.
