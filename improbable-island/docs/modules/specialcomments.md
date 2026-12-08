# Special Comments

`improbable-island/modules/specialcomments.php` · **Category:** Experimental · **Version:** 2009-03-15 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Sells "Special Comments" in the Hunter's Lodge for donation points: anonymous commentary lines posted with `/special`, used for scene-setting and roleplay. It relies on Improbable Island's rewritten commentary system (`postcomment` with `commentline` and `info['gamecomment']`), so it will not work on stock 1.1.x without porting.

## What it does
- In the Lodge, adds a "Special Comments" nav group. Links are only active if the player has enough unspent donation points:
  - 1 comment for 25 points, 5 for 100, 60 for 1000, 200 for 2000.
- Buying adds the comments to the `commentsleft` pref, adds the cost to `donationspent`, and shows instructions and etiquette rules.
- Posting a comment that starts with `/special` uses one stored comment: the text is posted as a game comment without the player's name. The player is told how many remain. With none left the comment is ignored.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| commentsleft | Special Comments the player has left | 0 |

## Hooks
- `lodge` – adds the purchase links.
- `postcomment` – handles the `/special` prefix (Improbable Island commentary hook).
- `commentary` – registered but not handled.

## Database & files
None.

## Notes
- **Bug:** the run function does `$config = array_push($config, ...)`. `array_push` returns the new array length, so `$session['user']['donationconfig']` is overwritten with a plain integer, wiping the player's existing donation log on every purchase.
- A `pointsdesc` handler exists but the hook is never registered, so the description never shows on the Lodge points page.
- The run function does not re-check the point balance; it relies on the Lodge only offering links the player can afford (forced navigation stops direct requests).
