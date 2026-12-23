# Suspension Announce

`classic-lotgd/suspendannounce.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel, based on Server Maintenance Suspension by Eric Stevens
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Shows a large red "the server will be suspended for maintenance shortly, please log out" banner, with an admin-set reason, on every page. Activate it shortly before maintenance and deactivate it afterwards; it does not block anything itself.

## Resurrection compatibility
**Not planned for conversion.** The game is getting a maintenance closure of its own ([lotgd-resurrection-enhanced#230](https://github.com/Dragonsys/lotgd-resurrection-enhanced/issues/230)), and this banner only announces a shutdown without blocking anything, so I removed its converted copy.

## What it does
- On every page hit it outputs a heading: "The server will be suspended for maintenance shortly, please log out immediately at a location you prefer." followed by "Reason: <reason>".
- On the home/login pages, and for users with Manage Modules or Megauser rights, logged-in viewers also see extra text copied from the original suspension module ("This means YOU. Get your upgrades done and deactivate the server suspension module you fool!" and a note that navigating users are returned to the village or shades). That text describes the real suspension module, not this one.

## Settings
| Setting | Description | Default |
|---|---|---|
| reason | Reason shown with the announcement | (empty) |

## Player preferences
None.

## Hooks
- `everyhit` – prints the announcement on every page.

## Database & files
None.

## Notes
- Meant to be used before the core-style "Server Maintenance Suspension" module, which actually blocks play.
- The reason text is shown through `output_notl()`, so colour codes work and it is not HTML-escaped (admin-set only).
- Output from `everyhit` happens before the page header on some pages, so the banner may appear at the very top of the page.
