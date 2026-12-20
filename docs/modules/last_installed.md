# Additional Module Operations

`classic-lotgd/last_installed.php` · **Category:** Administrative · **Version:** 0.0.6 · **Author:** MarcTheSlayer
**Requires:** None
**Source:** last_installed_v0.0.6.zip from dragonprime-reborn.ca

## Summary
An admin helper for the module manager. It adds quick lists of the most recently installed, most recently updated and deactivated modules (with activate/deactivate/uninstall/reinstall buttons), and records every module operation in the game log.

## Resurrection compatibility
**Not planned for conversion.** It lists recent installs, but the game installs a fixed list.

## What it does
- **Module manager / Game settings pages**: adds "Module Extras" navs: Last Installed Modules, Last Updated Modules (file changed since install) and Deactivated Modules. Each list shows up to `maxlimit` modules with status, category, name/version, author, and when/by whom installed. Each row has per-module links and checkboxes for mass actions, plus a Settings link for users with `SU_EDIT_CONFIG`.
- **Game log**: every install/uninstall/reinstall/activate/deactivate done through `modules.php` or these pages is written to `gamelog` (categories "modules installed" etc.) with the acting user. It does this by running the operation itself in the `header-modules` hook and then clearing the `op` so core does not repeat it.
- **Game log page**: replaces Next/Previous with numbered page links (500 entries per page) and adds "View by superuser". That page lists log entries grouped by the acting user, filterable by user. The user editor gets a "View game log ops" link.
- **Grotto**: if `grottolink` is on, the core "Manage Modules" link is replaced by one to the Last Installed or Last Updated page (`lastpage`), with configurable text (`grottonav`). The author notes this loads faster than the uninstalled-modules page.
- If `translationwizard` is active, its `header-modules` hook is still called.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxlimit | Max amount of modules to display | 10 |
| grottolink | Replace 'manage modules' link in grotto | (none; off) |
| grottonav | Nav text for the replacement link | `^Manage Modules |
| lastpage | Link to which page (0 Last Installed, 1 Last Updated) | 0 |

## Player preferences
None.

## Hooks
- `header-modules` – performs and logs module operations, adds Module Extras navs.
- `header-configuration` – Module Extras navs.
- `footer-gamelog` – page links and "View by superuser".
- `footer-user` – "View game log ops" in the user editor.
- `changesetting` – adds/removes the `superuser` hook when `grottolink` changes.
- `superuser` (only when `grottolink` is on) – replacement Manage Modules nav for `SU_MANAGE_MODULES`.

## Database & files
Reads `modules`, `accounts`; reads and writes `gamelog`.

## Notes
- `last_installed_run()` has no superuser check of its own; it relies on the navs being offered only in the Grotto. Module names from the mass-action form (POST) go into an unescaped `UPDATE ... WHERE modulename = '$module'` on reinstall. This is reachable only by staff who can manage modules.
- The game-log category filter (`cat`) is also put into SQL unescaped, from the core gamelog page links.
- `grottolink` has no default value in the settings definition.
