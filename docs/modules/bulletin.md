# Clan Bulletins

`classic-lotgd/bulletin.php` · **Category:** Clan · **Version:** 1.51 · **Author:** Chris Vorndran
**Requires:** None
**Source:** bulletin.zip from dragonprime-reborn.ca

## Summary
A clan newsletter: clan leaders (and optionally officers) can send a mail to every clan member who joined the clan mailing list, and members can read the most recent bulletins.

## Resurrection compatibility
**Not planned for conversion.** A clan newsletter mailed to members. `clannews` and the clan hall already cover telling the clan things, so this adds little.

## What it does
- Clan hall: a "Clan Bulletin" nav for members (rank Member and up).
- **Mailing List:** members join or unsubscribe, and see a paged list of subscribers with their clan rank.
- **Send Newsletter** (leaders, and officers if enabled): a text box; the message is sent as a system mail with subject `subject` to every subscribed member of the clan, and saved to the clan's recent-bulletins list.
- **Recent Bulletins:** the last `rec` bulletins (default 5) with author and rank.
- Leaders can toggle "Officer Sending" on and off.

## Settings
| Setting | Description | Default |
|---|---|---|
| subject | Subject of bulletin mails | Clan Matters |
| pp | Subscribers per page in the mailing list | 50 |
| rec | Number of recent bulletins kept | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| onm | Is this user on the clan mailing list | 0 |

Clan object prefs (`prefs-clans`):

| Preference | Description | Default |
|---|---|---|
| bulletins | Stored recent bulletins (serialized, view only) | (empty) |
| eno | Officers may send bulletins | 0 |

## Hooks
- `footer-clan`: Clan Bulletin nav on the main clan page.

## Database & files
On install it drops an old `clanbullet` table if one exists (from an earlier version). Uses `module_userprefs` and `module_objprefs`.

## Notes
- The `onm` pref is not cleared when a player leaves a clan; it only matters for the clan the player is currently in.
- The send and officer-toggle ops do not check rank again; the links are only shown to leaders and officers.
- Defines a global function `getname()`, which may collide with other modules that define the same name.
