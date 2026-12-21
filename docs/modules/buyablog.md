# Buy a blog

`classic-lotgd/buyablog.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** mightyblogs 1.1
**Source:** buyablog.zip from dragonprime-reborn.ca

## Summary
Lets players buy blogging permission for the MightyE Blogs module with donator points in the Hunter's Lodge, and set a blog signature.

## Resurrection compatibility
**Not planned for conversion.** It needs `mightyblogs`, which is not planned.

## What it does
- Hunter's Lodge: "Blog permission (400 points)" if the player cannot blog yet, otherwise "Change blog signature (free)".
- Buying checks the player has `cost` unspent donation points (default 400), then sets the mightyblogs `canblog` pref to 1 and charges the points. The player can then set a signature.
- Signature: a one-line text field saved into the mightyblogs `blogsig` pref.
- The points description page (`pointsdesc`) lists the blog permission and its cost.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Donator points for the blog permission | 400 |

## Player preferences
None (writes the mightyblogs prefs `canblog` and `blogsig`).

## Hooks
- `lodge`: buy or signature nav.
- `pointsdesc`: line on the donation points description.

## Database & files
None of its own.

## Notes
- The signature is stored as typed (colour codes allowed); how safely it is displayed depends on mightyblogs. The form pre-fills it with `addslashes()` rather than HTML escaping, so a signature containing `'` breaks the input field.
- Revoking permission is done by staff through the mightyblogs pref; this module offers no refund.
