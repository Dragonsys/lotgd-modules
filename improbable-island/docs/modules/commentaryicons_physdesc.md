# Commentary Icons: Avatar and Physical Description

`improbable-island/modules/commentaryicons_physdesc.php` · **Category:** Commentary Icons · **Version:** 2010-06-02 · **Author:** Dan Hall
**Requires:** None declared (uses `hunterslodge_avatar` prefs)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Lets players write a short physical description of their character (up to 160 characters) that appears, with their avatar, in the mouseover of their comments.

## What it does
- In Preferences, players enter a description and choose whether to show their avatar.
- When a player posts, the mouseover gets:
  - their avatar from `hunterslodge_avatar` (if set and `user_showmyavatar` is on), scaled to fit 100x100 pixels, and
  - their description, HTML-escaped, with bold/italic codes removed.
- Viewers can stop seeing other people's descriptions (`user_showdesc`).

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_physdesc | Short physical description shown in commentary mouseovers (160 chars max) | (empty) |
| user_showmyavatar | Show my avatar in commentary mouseovers | 1 |
| user_showdesc | Show other people's physical descriptions in commentary mouseovers | 1 |

## Hooks
- `postcomment` (priority 50) – builds the avatar/description mouseover.
- `commentbuffer` – removes it for viewers who turned descriptions off.

## Database & files
None.

## Notes
- Needs Improbable Island's commentary rewrite (`postcomment` with `$args['info']`, `commentbuffer`) and the `hunterslodge_avatar` module.
- To scale the avatar it calls `getimagesize()` on the avatar URL every time the player posts. For a remote URL this makes the server fetch it (slow, and a server-side request to a player-chosen address). The avatar URL is also put into the `src` attribute unescaped; both rely on how `hunterslodge_avatar` validates the URL.
- `$closetable` is not initialised when there is no avatar (PHP notice), and the closing tags are in the wrong order (`</tr></td></table>`).
