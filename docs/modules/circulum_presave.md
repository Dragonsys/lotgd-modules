# Reset Saver - 98%==Character Restorer

`classic-lotgd/circulum_presave.php` · **Category:** Circulum Vitae · **Version:** 1.0 · **Author:** Eric Stevens for Character Restorer, Oliver Brendel for little adaptions
**Requires:** None (works with circulum)
**Source:** circulum.zip from dragonprime-reborn.ca

## Summary
An adaptation of the core Character Restorer for Circulum Vitae: it saves a snapshot of the character just before a rebirth reset, and lets admins restore a snapshot as a new account.

## Resurrection compatibility
**Not planned for conversion.** This snapshot saver exists for Circulum Vitae, so it stays unconverted with the rest of the rebirth system.

## What it does
- When circulum fires `circulum-prereset`, it reads the player's full `accounts` row and all `module_userprefs` rows, serializes them, and writes them to a file in `snapshot_dir` named `<login>|<YYYYMMDD>|DK_<dragonkills>`.
- **Grotto** (SU_EDIT_USERS): "Restore a circulum-reset char".
  - Search snapshots by login substring and/or after/before dates.
  - Pick a snapshot to see login, name, last on, email, DKs, level and total hits. If the login already exists, a new login must be entered.
  - "Do the restore" inserts a new `accounts` row from the snapshot (dropping columns that no longer exist, setting `laston` to yesterday) and restores prefs for installed modules. If the original account id is taken, a new id is used and links to news/mail etc. are lost.
- Because the original account still exists after a rebirth, a restore normally creates a second account, which needs a new login.

## Settings
| Setting | Description | Default |
|---|---|---|
| auto_snapshot | Create character snapshots upon each circulum | 1 |
| snapshot_dir | Location to store snapshots | ../circulum_snapshots |

## Player preferences
None.

## Hooks
- `circulum-prereset`: writes the snapshot.
- `superuser`: restore link for SU_EDIT_USERS.

## Database & files
- Reads `accounts` and `module_userprefs`; inserts into `accounts` on restore.
- Snapshot files in `snapshot_dir` (default one level above the game folder; the directory must exist and be writable, write errors are silently ignored).

## Notes
- `auto_snapshot` is never checked; snapshots are always written.
- The search page mentions `lvl_threshold`/`dk_threshold` settings that this module does not have (left over from Character Restorer).
- Snapshot file names contain `|`, which is not allowed on Windows file systems, so snapshots fail silently there.
- The new login typed on the restore form is put into SQL unescaped (admin-only SQL injection). The file name comes from a link and is protected by forced navigation.
- Uses `each()` (removed in PHP 8).
