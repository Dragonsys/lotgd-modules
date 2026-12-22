# Roman Bath

`classic-lotgd/romanbath.php` · **Category:** Village · **Version:** 20071206 · **Author:** Sixf00t4, edited by Oliver Brendel
**Requires:** None
**Source:** romanbath.zip from dragonprime-reborn.ca

## Summary
An exclusive chat room for the top dragon killers (and players an admin grants access to), linked from the gardens or the inn.

## Resurrection compatibility
**Not planned for conversion.** I am leaving the chat room for the top dragon killers in the archive.

## What it does
- Once per system new day the top `howmany` players by dragon kills (default 10; unlocked, non-superuser, at least 1 DK) are stored as the allowed list.
- Allowed players and those with `bathoverride` see "Roman Bath" in the gardens (all villages, or only `bathloc` if `allvil` is off) or, if `village` is off, in the inn.
- The bath shows the names of the allowed players, a `romanbath` hook, and a commentary area (`roman-bath`).

## Settings
| Setting | Description | Default |
|---|---|---|
| dkers | Base access on top dragon killers (not checked) | 1 |
| howmany | How many DKers have access | 10 |
| village | Show link in gardens (else inn) | 1 |
| allvil | Show in all villages' gardens | 1 |
| bathloc | Village if single village | capital |
| allowed | Allowed account ids (view only) | |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bathoverride | Always has access | 0 |

## Hooks
- `newday-runonce`: rebuilds the allowed list.
- `gardens`, `inn`: the link.
- `changesetting`: follows village renames.

## Database & files
Reads `accounts`; cached query `romanbath-names`. Commentary section `roman-bath`.

## Notes
- If no player has a DK, the allowed list is empty and the name query (`IN ()`) fails with an SQL error.
- The exit link always goes to `village.php` even when entered from the inn.
