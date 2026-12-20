# User-settable Chat Colors

`classic-lotgd/chatcolor.php` · **Category:** General · **Version:** 1.0 · **Author:** JT Traub
**Requires:** None
**Source:** lotgd-archivist/lotgd_1.x (1.0.6+classic+jt+ext/modules)

## Summary
Lets each player pick a default colour code for their chat lines and emotes, applied automatically when they post commentary that does not already start with a colour code.

## What it does
- Two preferences in the player's preferences page: a colour code for speech and one for emotes (for example `` `@ ``). Values that do not start with a backtick are ignored.
- When a comment is posted:
  - If it already starts with `` ` `` nothing changes.
  - Emotes (`:`, `::` or `/me`) are rewritten to `:` + emote colour + text.
  - Normal speech gets the speech colour prefixed.
- Also supplies the colours to a `commentary-js` hook (used by the jt+ext core's chat preview script).

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_speech | Colour code to use for speaking | (empty) |
| user_emote | Colour code to use for emotes | (empty) |

## Hooks
- `commentary`: prefixes the colour codes on new comments.
- `commentary-js`: passes the colours to the chat preview script (not called by stock 1.1.x).

## Database & files
None.

## Notes
- Uses `{}` string offsets (`$comment{0}` and others) throughout, a fatal error on PHP 8. An empty comment or pref also gives "uninitialized string offset" notices on older PHP.
