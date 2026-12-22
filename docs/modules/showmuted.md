# Show Muted for Grotto

`classic-lotgd/showmuted.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** mutemod 1.0 (Mute Moderation, "Core with Extensions by Oliver Brendel")
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A grotto overview of currently temp-muted players and who muted them, plus a private discussion chat for the moderators who handle mutes.

## What it does
- **Grotto**: staff with comment-editing or petition-editing rights get "Muted Player Overview" under Mechanics.
- The page lists every player whose mutemod `tempmute` pref is above 0, with the days remaining and the `whomuted` value, sorted by login.
- Below the table is a commentary area "Muter Discussions" (section `MuterDiscussions`).

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser` – grotto nav for SU_EDIT_COMMENTS or SU_EDIT_PETITIONS.

## Database & files
Reads `accounts` and mutemod's rows in `module_userprefs`. Uses the core `commentary` table.

## Notes
- Only players with a `whomuted` pref are listed. That pref comes from Oliver Brendel's extended mutemod; the repo's `mutemod.php` (v1.1) has `tempmute` but not `whomuted`, so with it the list is always empty.
- The run page never checks superuser flags itself and depends on only staff being offered the link.
