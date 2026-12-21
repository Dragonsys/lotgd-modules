# Altered Charlist (Shorten names)

`classic-lotgd/alteredcharlist.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Replaces the core "Online Characters" sidebar list with one that shortens long names, splits staff from players, and can show staff descriptions as hover tooltips. It also writes the online count to a hard-coded log file on the Shinobi Legends server.

## Resurrection compatibility
**Not planned for conversion.** It replaces the core online list and writes the online count to a hard-coded log file on one server.

## What it does
- Takes over the online character list: lists every logged-in, unlocked account seen within the login timeout, ordered by level.
- Names are cut to 27 visible characters (colour codes not counted), with `...` added; italics codes are removed; holiday name changes are applied.
- With `differmods` on, superusers (except those with only SU_GIVE_GROTTO or SU_NEVER_EXPIRE) are listed separately under "Staff Characters". If the `visalogin` module is active with its `superuser` setting on, staff are not counted in the total.
- If the `stafflist` module is active, a tooltip with each staff member's `stafflist` description appears when hovering over their name (the tooltip divs and JavaScript are printed on the login page via the `index` hook).

## Settings
| Setting | Description | Default |
|---|---|---|
| differmods | Differ between normal users and superusers | 1 (yes) |

## Player preferences
None.

## Hooks
- `onlinecharlist` (priority 50) – builds the list and marks it handled.
- `index` (priority 50) – prints `stafflist` tooltip divs and the tooltip script.

## Database & files
- Reads `accounts` and `module_userprefs` (`stafflist` / `desc`).
- Runs `system("echo '<date>: <count>' >> /var/log/naruto/Onlineplayers.log")` every time the list is built.

## Notes
- **Remove the `system()` call before use:** it shells out on every page that shows the online list, to a path that only existed on the Shinobi Legends server. The values are not user-controlled, but on hosts that disable `system()` it errors, and elsewhere it silently fails or writes to an unexpected path.
- `override_forced_nav` is set but the module has no run function, so it has no effect.
- The tooltip `<div>`s are only printed on the login page (`index`), so hovering on other pages calls `showWMTT` on a missing element and causes a JavaScript error.
