# Superuser: Create a Character from the Grotto

`classic-lotgd/sucreate.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Catscradler
**Requires:** None
**Source:** sucreate.zip from dragonprime-reborn.ca

## Summary
Lets staff open the normal character creation page from the Grotto and create accounts for other people while logged in. Meant for invite-only games together with `nocreate` from the same archive.

## What it does
- Grotto: "Create New Character" nav to `create.php`.
- While logged in, the creation page hides the "index.php" link, shows the superuser nav, and allows posting the form. After creation it shows "Character has been created" (and the e-mail note if validation is required) with a "Create Another Character" link, and suppresses the usual new-account output.
- Hooks are blocked for players who are not logged in, so the normal public creation page is unchanged.
- Readme (`modules/sucreate/readme.txt`): use `nocreate.php` instead of the game setting "Allow creation of new characters" if only admins should create accounts; the game setting would also block this module.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser` – Grotto nav.
- `create-form` – allows the form's POST target.
- `footer-create` – superuser navs on create.php.
- `process-create` – confirmation text after creation.

## Database & files
None. Readme in `modules/sucreate/readme.txt`. Companion module: `modules/nocreate.php`.

## Notes
- The `SU_EDIT_USERS` check lacks braces, so it only guards the "Actions" header; the "Create New Character" link is shown to every superuser who can reach the Grotto. The page itself is the core create page, so any logged-in user could also use it.
