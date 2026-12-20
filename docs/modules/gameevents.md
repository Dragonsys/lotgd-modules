# Game Events

`classic-lotgd/gameevents.php` · **Category:** Administrative · **Version:** 0.5 · **Author:** ShadowRaven
**Requires:** None
**Source:** gameevents.zip from dragonprime-reborn.ca

## Summary
A simple notice board for up to four admin-written upcoming events (title, date, description), linked from the village, the login page, or both.

## What it does
- Shows a `[Upcoming events]` link (name configurable) at the top of the village and/or on the login (index) page, per the `where` setting.
- The page lists each event whose "show" switch is on, in a boxed table: event name, date text and description. If none are switched on it says no events are scheduled.
- Works for logged-out visitors (allowanonymous); they get a "Login Page" link back, logged-in players a "Return to village" link.
- All content is entered in the module settings; there is no separate editor.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name of events board | Upcoming events |
| where | Where the link shows (0 village, 1 index page, 2 both) | (none; behaves as 0) |
| show, show2, show3, show4 | Show event 1–4 | No |
| evename, evename2, evename3, evename4 | Name/title of event 1–4 | (empty) |
| date, date2, date3, date4 | Free-text date of event 1–4 | (empty) |
| event, event2, event3, event4 | Description of event 1–4 | (empty) |

## Player preferences
None.

## Hooks
- `village`: board link when `where` is 0 or 2.
- `index`: board link on the login page when `where` is 1 or 2.

## Database & files
None.

## Notes
- Event 4 is displayed with event 2's date (`$date2`), and its title variable `$evename4` is never loaded, so event 4 always shows a blank title.
- The page uses fixed light background colours (`#E1E1E1`, `#EDEFED`), which may clash with dark skins.
