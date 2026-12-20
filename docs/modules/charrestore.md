# Character Restorer

`classic-lotgd/charrestore.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None

## Summary
Saves a snapshot file of a character (account row plus all module prefs) when it is deleted, and gives staff a grotto tool to search those snapshots and restore a deleted character.

## What it does
- **On deletion:** depending on how the character was deleted, writes a snapshot to `snapshot_dir`:
  - expired (auto-deleted) characters – if `auto_snapshot` is on and the character is above the thresholds: more than `dk_threshold` dragon kills (default 5), or exactly that many and at least level `lvl_threshold` (default 0);
  - manually deleted by staff – if `manual_snapshot` (default off);
  - self-deleted – if `suicide_snapshot` (default off);
  - perma-death – if `permadeath_snapshot` (the core has no perma-death; reserved).
  The file is named `<login>|YYYYMMDD` and contains a serialized array of all account fields (except `output` and `allowednavs`) and all module prefs.
- **Restoring (Superuser grotto > Character Restore > "Restore a deleted char", needs Edit Users):** search snapshots by login substring and/or date range, pick one, review login/name/last on/email/DKs/level/hits, and restore. If the login is already taken, a new login must be entered. The account is re-inserted (columns no longer in the table are dropped, last-on set to yesterday); if the original account id is already in use a new id is assigned and old news/mail/comments lose their link. Module prefs are restored for installed modules only. A link to edit the restored user is shown.

## Settings
| Setting | Description | Default |
|---|---|---|
| auto_snapshot | Snapshot characters on expiration | 1 |
| dk_threshold | Dragon kill threshold for expiration snapshots | 5 |
| lvl_threshold | Level within that DK above which snapshots are taken | 0 |
| manual_snapshot | Snapshot when a character is manually deleted | 0 |
| suicide_snapshot | Snapshot when a user deletes themselves | 0 |
| permadeath_snapshot | Snapshot on perma-death (not implemented in core) | 1 |
| snapshot_dir | Folder to store snapshots | ../logd_snapshots |

## Player preferences
None.

## Hooks
- `delete_character` – writes the snapshot.
- `superuser` – adds the restore link for Edit Users staff.

## Database & files
- Writes snapshot files to `snapshot_dir` (default one level above the game folder; must exist and be writable, failures are silent).
- Snapshots include password hashes and email addresses; keep the folder outside the web root.
- No tables.

## Notes
- The `|` in snapshot file names is not allowed on Windows file systems, so snapshots fail there.
- Hardening (Edit Users staff only, not a player attack surface): the `file` URL parameter is appended to the snapshot path without sanitising, and the posted `newlogin` goes into SQL unescaped.
- The search page note says characters are saved from "level X in DK Y", which only describes the auto-expiry rule.
- Uses `each()`, removed in PHP 8.
