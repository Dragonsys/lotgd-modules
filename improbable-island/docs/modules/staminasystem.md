# Expanded Stamina System - Core

`improbable-island/modules/staminasystem.php` · **Category:** Stamina · **Version:** 20090329 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
The module shell for Improbable Island's Stamina system, which replaces turns with a Stamina bar and per-action costs that drop as players level up each action. In this version almost all logic has moved into Improbable Island's core (`lib/stamina/stamina.php`, not in this repository), and the installer registers no hooks, so on a stock 1.1.x server it does nothing useful. Many other Improbable Island modules depend on it.

## What it does
- **Install:** only makes sure the `actionsarray` setting holds a serialized array. The hook registrations (`charstats`, `newday`, `dragonkill`, `superuser`) are commented out.
- **Hook handlers** (in `staminasystem/dohook/`, used only if something registers or calls them):
  - `charstats` – adds a "Recent Actions" block with each action used this page (level, XP gained, progress bar) and an optional mini-HOF, converts turns above or below 10 into Stamina (between `turns_emulation_base` and `turns_emulation_ceiling` per turn) and then forces turns back to 10, and draws the red/amber/green Stamina bar under "Vital Info" with a link to the details popup. New players with low Stamina get a hint about eating and smoking.
  - `newday` – calls `stamina_process_newday()`.
  - `dragonkill` and `superuser` – empty (code commented out).
- **Run pages** (`runmodule.php?module=staminasystem&op=…`, file `staminasystem/run/case_<op>.php`):
  - `show` – popup with the player's Stamina total (out of 1,000,000), amber and red thresholds, and a table of every action: experience, natural cost, buff modifier and final cost; then the active Stamina buffs.
  - `superuser` – table of all installed actions and their default values, link to the player editor.
  - `editplayer` – search for a player, then edit their serialized actions array as text (`key=>value;;…`) and save it, or reset it to defaults.
  - `editactions` – delete an action (and its rows in a `stamina` table) or add a new one to `actionsarray`.
  - `editabis` – leftover code from Nicolas Harter's Abilities system (`abi_basic`).

## Settings
| Setting | Description | Default |
|---|---|---|
| actionsarray | Array of actions in the game that use Stamina (view only) | (empty) |
| turns_emulation_base | Minimum Stamina a turn is worth when converting turns from unhooked events (0 disables) | 20000 |
| turns_emulation_ceiling | Maximum Stamina a turn is worth | 30000 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| stamina | Player's current Stamina | 0 |
| red | Amount of the bar taken up by Red Stamina | 200000 |
| amber | Amount of the bar taken up by Amber Stamina | 400000 |
| actions | Player's actions array | array() |
| buffs | Player's Stamina buffs array | array() |
| user_minihof | Show the mini-HOF for Stamina-related actions | true |

## Hooks
None registered (see above for the handler files that exist).

## Database & files
- `staminasystem/lib/lib.php` only does `require_once("lib/stamina/stamina.php")` – an Improbable Island core file not included here. It provides `install_action`, `process_action`, `get_stamina`, `addstamina`, `removestamina`, `apply_stamina_buff`, `stamina_process_newday` and the rest.
- `staminasystem/run/case_editplayer-backup.php` is an older copy of the player editor.
- `editactions` deletes from a `stamina` table that this module does not create.

## Notes
- **Security:** `"override_forced_nav"=>true` is set and none of the admin run pages checks superuser flags. Any logged-in player can request `op=editplayer&op2=save&id=<any>` with POST data and overwrite any player's action levels and experience, use `op2=defaults` to wipe them, or reach `op=editactions` to delete actions. `op=editactions&op2=del&key=…` also puts the unescaped `key` into a `DELETE` query (only reached if `actions_list()` exists in the core library).
- `staminasystem_run()` includes `staminasystem/run/case_$op.php` with `op` taken from the URL; with forced navigation off, this should be restricted to a fixed list of ops.
- `editabis` calls `ability_list()` and settings of `abi_basic`, which do not exist here; it is dead code.
- The charstats handler sets turns to 10 on every page, so turn-based features of other modules stop working when it is active.
