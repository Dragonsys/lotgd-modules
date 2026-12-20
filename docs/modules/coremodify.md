# Core Modification

`classic-lotgd/coremodify.php` · **Category:** Administrative · **Version:** 3.0 · **Author:** DaveS
**Requires:** None
**Source:** coremodify.zip from dragonprime-reborn.ca

## Summary
Adds a notice to the "About" page's module list stating which core files the server has modified, as a courtesy to the GPL/licence requirement of disclosing changes.

## Resurrection compatibility
**Not planned for conversion.** The game already has an About license page.

## What it does
- On `about.php?op=listmodules` it prints the `wording` text followed by the `coremodify` list (centered, green) at the top of the page.
- Nothing else; no player interaction.

## Settings
| Setting | Description | Default |
|---|---|---|
| wording | Announcement shown on the modules listing page | The following core modules have been modified. Please  contact the site administrator if you wish copies or to review the modifications: |
| coremodify | Which core files have been modified | commentary.php, motd.php |

## Player preferences
None.

## Hooks
- `header-about` – prints the notice when `op=listmodules`.

## Database & files
None.

## Notes
- The default list ("commentary.php, motd.php") is just an example; change it to match your server or blank it out.
