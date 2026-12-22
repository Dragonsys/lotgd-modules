# Internal Clan Description

`classic-lotgd/inclandesc.php` · **Category:** Clan · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** None
**Source:** inclandesc.zip from dragonprime-reborn.ca

## Summary
Lets a clan leader (and optionally officers) write a description that only clan members see at the top of the clan hall.

## What it does
- In the clan hall (main page) members see "Internal Clan Description: by <name>" followed by the text (colour codes and line breaks allowed).
- The clan leader, and officers if the clan's officer setting is on, get a "Change Internal Description" nav that opens a textarea form.
- The leader also gets a nav to turn the officer setting on or off.

## Settings
None.

## Player preferences
Clan object prefs (`prefs-clans`):

| Preference | Description | Default |
|---|---|---|
| offset | Officers may change the description | 0 |
| intclandesc | Internal clan description | empty |
| id | Account id of whoever last set it | empty |

## Hooks
- `header-clan` – shows the description and the change nav.

## Database & files
Reads the setter's name from `accounts`.

## Notes
- Every visit to the change page without `offset=1` in the URL resets the officer setting to off, so officers lose permission whenever anyone opens the editor normally.
- After saving, the page shows the old description instead of the new one.
- The run function doesn't check clan rank itself. It depends on the nav only being offered to the right ranks.
