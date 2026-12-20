# Player Companion Manager

`classic-lotgd/companionmanage.php` · **Category:** Administrative · **Version:** 0.0.2 · **Author:** MarcTheSlayer
**Requires:** None (core companions, 1.1.1+)
**Source:** companionmanage_v0.0.2.zip from dragonprime-reborn.ca

## Summary
An admin tool, based on the "buffmanage" module, for viewing, giving, editing and removing a player's companions.

## What it does
- **Player bio** (superusers with Edit Users): lists the player's companions and adds "Edit Companions".
- **User editor**: "Edit Companions" under Operations.
- **View**: dumps every field of each companion, with Edit and Remove navs. Companions without a `companionid` (e.g. ones added by modules) get a random id 5000–15000 so they can be managed, and the array is saved.
- **Give Companion**: lists active companions from the core `companions` table; giving one adds it (or resets it if already owned), respecting the game's "companions allowed" limit unless `limit` is on.
- **Edit**: a form with all companion fields; saving writes the edited array back.
- **Remove**: deletes the companion. Actions are logged to the debug log of the player.
- Works on the admin's own session directly, or on other accounts via `accounts.companions`.

## Settings
| Setting | Description | Default |
|---|---|---|
| limit | Override the "max companions allowed" game setting when giving | empty (no) |

## Player preferences
None.

## Hooks
- `biostat`: companion list and nav on bios.
- `footer-user`: nav in the user editor.

## Database & files
Reads `companions`; reads and writes `accounts.companions`.

## Notes
- `run` does not check superuser flags; it relies on the navs only being shown to Edit Users superusers.
- When giving to another player, stats are scaled with the admin's own level, not the target's.
- The edit form is saved as submitted (via `httpallpost`), so any field can be set to anything; admin use only.
- Uses `each()` when saving your own companion (removed in PHP 8).
