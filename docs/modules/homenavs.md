# Home Navs

`classic-lotgd/homenavs.php` · **Category:** PQcomp · **Version:** 1.12 · **Author:** Lonny Luberts
**Requires:** None
**Source:** homenavs98.zip from dragonprime-reborn.ca

## Summary
Lets the admin add up to ten custom links (with headings) to the nav bar of the login/home page, for example to forums or a wiki.

## Resurrection compatibility
**Not planned for conversion.** It only adds up to ten custom links to the login page navigation.

## What it does
- On the home page, for each configured slot that has a heading, a name and a link, it adds the heading and a nav link. Links open in a new window (popup flag) and are added without forced-nav registration.

## Settings
| Setting | Description | Default |
|---|---|---|
| nav1heading ... nav10heading | Nav heading for slot N | empty |
| nav1name ... nav10name | Link text for slot N | empty |
| nav1link ... nav10link | URL for slot N | empty |

## Player preferences
None.

## Hooks
- `index` – adds the links.

## Database & files
None.

## Notes
- **Bug:** the loop runs for slots 0–9, so slot 10 is never shown (and slot 0 does not exist). Only slots 1–9 work.
- The uninstall message says "Installing".
