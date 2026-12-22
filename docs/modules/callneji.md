# Admin Call

`classic-lotgd/callneji.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
An "emergency call" page in the superuser grotto that emails (and on Shinobi Legends, texted) the head admin "Neji". The default address is the original author's private email, so it must be changed before use.

## Resurrection compatibility
**Not planned for conversion.** It mails a hard-coded private address.

## What it does
- In the grotto, any user with a non-zero superuser value sees **Call Neji** under "Emergencies".
- The page shows who called last and when, an explanation of when to call (e.g. ad spam or harassment that banning cannot stop), a subject/body form, and a staff commentary area "blocker_emails" for notes.
- Submitting sends a plain PHP `mail()` to `adminmail` and records the caller's login and time.

## Settings
| Setting | Description | Default |
|---|---|---|
| lastcaller | Who called last (view only) | (empty) |
| timestamp | Last time called (view only) | (empty) |
| adminmail | Address to mail | the original author's personal address |

## Player preferences
None.

## Hooks
- `superuser` – adds the nav for staff.

## Database & files
- Uses PHP `mail()`; commentary section `blocker_emails`.

## Notes
- **Change `adminmail` before enabling**, or staff calls go to the module's author.
- Visible to any superuser value above 0, including flags such as SU_NEVER_EXPIRE that are not real staff. The run page does not check permissions itself and counts on the grotto navigation.
- Subject and body go straight to `mail()` without filtering line breaks.
- The text is written for one admin named Neji; translate it for your own staff.
