# Mute Moderation

`classic-lotgd/mutemod.php` · **Category:** Administrative · **Version:** 1.1 · **Author:** Sneakabout
**Requires:** None

## Summary
Lets staff mute players from commentary, either permanently or for a number of game days, from the player's bio page.

## What it does
- Staff with SU_EDIT_COMMENTS see a "Mute Player Options" nav section on any player's bio: Mute / Un-mute, and Tempmute / Extend tempmute / Un-tempmute. The bio shows the current mute status.
- **Mute:** permanent until lifted.
- **Tempmute:** 1 day; each "Extend" adds 1 day. The count drops by 1 on each of the player's new days (not on resurrection new days).
- A muted player trying to post commentary is blocked and shown a message saying they are muted (and for how many days, if temporary).
- Fires `mute` and `tempmute` module hooks (with user id, staff id, length, time) so other modules can log the action.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| muted | Is this person muted | 0 |
| tempmute | For how many days the player is muted | 0 |

## Hooks
- `insertcomment` — blocks posting and sets the mute message.
- `bioinfo` — processes mute ops and shows staff navs.
- `newday` — counts down tempmute.

## Database & files
None.

## Notes
- `mutemod_domute()` runs before the superuser check in `bioinfo`; the mute actions are only reachable through the staff-only navs (core nav enforcement), not guarded by a permission check of their own.
- Does nothing when `biocomment` is active and the bio is being refreshed.
- Un-mute does not fire a hook, so logging modules only see mutes, not lifts.
- The source file is not UTF-8 (one Windows-1252 apostrophe).
