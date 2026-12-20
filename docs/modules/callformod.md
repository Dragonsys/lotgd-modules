# Call for Moderator

`classic-lotgd/callformod.php` · **Category:** Commentary · **Version:** 1.1 · **Author:** Oliver Brendel, idea by XChrisX
**Requires:** None
**Source:** mod.zip from dragonprime-reborn.ca

## Summary
Adds a "Call for moderator" link to every commentary box. Players use it to send an urgent mail (with the last 15 lines of chat) to a random online moderator, or a petition if no moderator is online. Useful, but it has several real security problems.

## What it does
- Every commentary input gets a "Call for moderator" link that opens a popup.
- The popup looks for online accounts with the Edit Comments flag (`SU_EDIT_COMMENTS`), picks one at random, and shows a text box pre-filled with a report template and the player's name.
- On submit:
  - If a moderator was found, that moderator gets a system mail "Urgent Help Request" naming the section, the caller, the last 15 comments in the section and the reason.
  - If none was online, a petition is created with the same text (and emailed to the admin if `emailpetitions` is on).

## Settings
None.

## Player preferences
None.

## Hooks
- `insertcomment` (priority 25): draws the Call for moderator link.

## Database & files
Reads `commentary` and `accounts`; inserts into `petitions`; sends system mail.

## Notes
- **Security:** the module sets `override_forced_nav`, so its URLs are reachable directly:
  - `section` from the query string goes into SQL unescaped (`WHERE section='$section'`): SQL injection for any logged-in player.
  - `section` is also echoed into the form's `action` attribute without escaping (reflected XSS in the popup).
  - The moderator id is a hidden POST field. A player can set it to any account id (including their own) to mail anyone an "Urgent Help Request", or to read the last 15 lines of any commentary section (private clan halls, staff sections) by mailing them to themselves.
- Petition code uses `join($ip, ".")` (old argument order, fatal on PHP 8). The admin email overwrites `$msg` before appending it, so its "Body" repeats the header lines instead of the petition text.
- Defines global functions `getmods()` and `rep()`, which may collide with other modules.
