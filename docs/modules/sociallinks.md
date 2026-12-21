# Social Links on Bio Page

`classic-lotgd/sociallinks.php` · **Category:** User · **Version:** 2022.11.05 · **Author:** Tifa Zabat
**Requires:** None
**Source:** lotgd-archivist/logd_sociallinks

## Summary
Lets players list usernames for about 110 social sites (Discord, Twitch, GitHub, Steam, etc.) and shows them as icon links on their biography page. The links are output without escaping, so it allows stored cross-site scripting.

## Resurrection compatibility
**Not planned for conversion.** It outputs player-typed usernames without escaping, which allows stored cross-site scripting.

## What it does
- **Bio page**: a "Social Links" section with a 32×32 icon for each site the player filled in and the admin has enabled (`show_<site>`). Most icons link to the site's profile URL with the username inserted; Discord, Nintendo 3DS and Nintendo Switch show the icon plus the username as text. Mastodon and Website use the entered value as the whole URL.
- **Editing**:
  - The `user_<site>` prefs are normal player-editable prefs, so they appear on the core Preferences page.
  - With the `showarea` pref turned on, a village nav (Tavern Street section, named by `social_nav_name`) opens the module's own editor: a table of the player's links with a site drop-down (select2), a username field and Delete, "Add New Social Link" for a new row, and Save.
- Adds a "Social Links" entry to the `footer-prefs` args.

## Settings
| Setting | Description | Default |
|---|---|---|
| social_nav_name | Name of the social links navigation | Social Links |
| show_500px … show_website | Show that site's icon (one bool per site, about 110) | 1 |

There is no `show_youtube`; a stray `user_youtube` text setting is in its place.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| showarea | Show Social Links on Village? | 0 |
| user_500px … user_website | Username (or URL for Mastodon / Website, friend code for Nintendo) for each site | (empty) |

## Hooks
- `bioinfo` (priority 80) – icon list on the bio page.
- `footer-prefs` – adds a prefs entry.
- `village` – editor nav when `showarea` is on.

## Database & files
No tables. Icons are expected in `modules/sociallinks/images/<site>.svg`, but no images are included in this repo; they must be obtained separately (the header suggests Simple Icons or Font Awesome). The editor page needs jQuery and the select2 library, which are not loaded by the module.

## Notes
- **Security – stored XSS:** the username is inserted into `<a href='…'>` and into a `<span>` with `rawoutput()` and no escaping, and the editor puts it into `value='…'`. A value containing `'` breaks out of the attribute, and for Mastodon/Website a `javascript:` URL works directly. Anyone viewing the bio is affected.
- The save op writes `user_` plus the POSTed site name, so a player can create arbitrary `user_*` prefs under this module (harmless beyond clutter).
- YouTube links never show (no `show_youtube` setting). Quora never shows (link data key is `qoura`). 500px uses `url`/`_USER_` instead of `link`/`__USER__` and a different image path, so it shows as plain text. "Swarm" is looked up with a capital S but stored as `swarm`.
- Declares global functions `get_link_data()`, `output_link()` and `searchbox()` without a module prefix, which can collide with other modules.
