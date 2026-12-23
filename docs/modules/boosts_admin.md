# Boosts - Admin control module

`classic-lotgd/boosts_admin.php` · **Category:** Boosts · **Version:** 1.2 · **Author:** R4000
**Requires:** None
**Source:** boosts.zip from dragonprime-reborn.ca

## Summary
Superuser page for switching the server-wide "boost" modules (XP, Attack, Defence, Gold) on and off. It does nothing by itself; it is the control panel for boosts_xp, boosts_atk, boosts_def and boosts_gold. The save routine is buggy (see Notes).

## Resurrection compatibility
**Not planned for conversion.** It is only the control panel for the four boost modules (`boosts_xp`, `boosts_atk`, `boosts_def` and `boosts_gold`), none of which is planned, and its save routine is buggy, so I'm leaving it out.

## What it does
- Grotto: staff with the Edit Mounts flag (`SU_EDIT_MOUNTS`) get a "Boost Control" link under Actions.
- The page lists which boost modules are active and offers one nav per boost.
- Each boost shows a small form: "Is Boost Enabled?" (No/Yes) and "Boost Multiplier?". Saving writes directly to the boost module's `booston` and `multip` settings in `module_settings`.
- The install screen warns the boost system is beta and once gave a player 40000+ experience.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser`: adds the Boost Control link for staff with `SU_EDIT_MOUNTS`.
- Provides `boosts-admin-editor` (called on every editor page, empty args) for other modules.

## Database & files
Updates rows in `module_settings` for `boosts_xp`, `boosts_atk`, `boosts_def`, `boosts_gold`.

## Notes
- **Save bug:** both UPDATE queries write the "enabled" value; the multiplier query uses `$active` instead of `$multip`. Saving a boost as enabled sets its multiplier to 1 (no effect), saving it disabled sets the multiplier to 0. Use each boost module's own settings page instead.
- The UPDATEs only change existing rows; if a setting has never been saved, nothing is written. It also bypasses LotGD's module-settings cache, so changes may not show until the cache is refreshed.
- The edit form always shows the defaults (disabled, multiplier 2) rather than the current values.
- When boosts_gold is active it is stored under the `def` key, replacing the Defence entry, so Defence cannot be edited while Gold is active.
- POST values go into SQL unescaped (staff-only form).
