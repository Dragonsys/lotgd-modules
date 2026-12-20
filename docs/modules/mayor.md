# Mayors House

`classic-lotgd/mayor.php` · **Category:** Village · **Version:** 1.2 · **Author:** Robert
**Requires:** None
**Source:** mayor.zip from dragonprime-reborn.ca

## Summary
A simple village building where players can read admin notices, see the staff list and post problem reports in a commentary area. Purely informational.

## What it does
- Adds "Mayor's House" to the market nav of every village.
- The front office shows flavour text with a clerk (race and name configurable), the forum URL, two town notices, and a commentary section titled "Found a problem?" (section `mayor`, 20 lines) for reporting game errors.
- "Staff List" shows the three staff text settings.

## Settings
| Setting | Description | Default |
|---|---|---|
| where | Where is the Mayors House located? | game village name |
| clerk | Race of the town clerk | Troll |
| clerkname | Name of the town clerk | Teddy |
| forumurl | URL of the game's forum | http://www.mywebsite.com/forum |
| notice1 | Town notice | none at the moment - all is well |
| notice2 | Second notice | none at the moment - all is well |
| staff | Main admin | Admin Robert |
| staff1 | Admins | Admin: |
| staff2 | Moderators | Moderators: |

## Player preferences
None.

## Hooks
- `village` – adds the Mayor's House link.
- `moderate` – registers the `mayor` commentary section for moderators.

## Database & files
Uses the core commentary table (section `mayor`).

## Notes
- The `where` setting is read but never compared, so the house appears in every village.
- A `newday-runonce` case uses an undefined `$vloc` and a `place` setting; it is dead code because that hook is never registered.
- The forum URL is shown as text, not a link.
