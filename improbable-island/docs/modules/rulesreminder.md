# Rules Reminder

`improbable-island/modules/rulesreminder.php` · **Category:** Improbable · **Version:** 2008-11-09 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Shows the site rules ("Don't be a dick" and one more) to each player the first time they enter the forest, and again whenever an admin flags them for a reminder. Stock-compatible; the rules text is hard-coded Improbable Island wording.

## What it does
- On the first forest visit (`seenrules` = 0), the player is redirected to a page where the clown Mister Niploff hands them the rules, and must click to continue to the forest.
- If an admin sets the player's `reminduser` pref to 1 (in the user editor), the next forest visit shows a sadder "reminder" version, after which the flag is cleared.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seenrules | Has the user read the rules | 0 |
| reminduser | Does this user need a reminder (set by staff) | 0 |

## Hooks
- `forest` – redirects to the rules page when needed.

## Database & files
None.

## Notes
- To use elsewhere, edit the rules text in `rulesreminder_run()`.
