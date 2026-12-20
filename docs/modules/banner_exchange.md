# Banner Exchange

`classic-lotgd/banner_exchange.php` · **Category:** Administrative · **Version:** 0.0.4 · **Author:** MarcTheSlayer, ideas from JT Traub, Rolland
**Requires:** None
**Source:** banner_exchange_v0.0.4.zip from dragonprime-reborn.ca

## Summary
Manages a list of partner sites for a link exchange: a public page with their banners and descriptions, optional nav links and a random banner on the login page, and a "Link To Us" page with your own site's details.

## Resurrection compatibility
**Works on Resurrection v1.1.0, with one part lost.** Partner banners loaded from other sites are blocked; locally stored banners work. The host can lift that block by turning the page security policy off (the `csp_mode` setting), but the policy is on by default. Details: Banner `<img src>` uses partner URLs; `img-src 'self'` at `src/Http/SecurityHeaders.php:19`. List, links and "Link To Us" page unaffected. (Core file paths are in the Resurrection v1.1.0 source.)

## What it does
- **Login page** (`footer-home`): under the `homenav` heading, a nav to the exchange page (`homelink`, default "Our Friends' Sites"), or "Link To Us" if `homelink` is blank and `showdetails` is on. Each banner marked "Link on home.php" gets its own nav. If `home` is on, one random visible banner is shown at the foot of the page under `hometext`.
- **Exchange page** (open to visitors not logged in): every visible site with name, description and banner (resized to at most `override` pixels wide), optionally shuffled.
- **Link To Us**: your site name, URL, description and banner for other admins to copy.
- **Banner Exchange Editor** (grotto, `SU_EDIT_CONFIG`): edit, delete or add banners (show flag, home nav flag, name, URL, description, banner URL, width, height). Data is stored serialized in the `allprefs` setting.

## Settings
| Setting | Description | Default |
|---|---|---|
| homelink | Nav link text for the exchange page (blank = no page link) | Our Friends' Sites |
| homenav | Home page nav section header | Link Exchange |
| shuffle | Shuffle the order of the banners? | No |
| home | Display a random banner at the foot of home.php? | No |
| hometext | Text above the home.php banner | Link Exchange |
| override | Maximum banner width | 468 |
| allprefs | Banner data (view only, edit in the grotto) | empty array |
| showdetails | Show your banner details? | Yes |
| sitename | Your site name | Legend of the Green Dragon |
| siteurl | Your site URL | game's serverurl |
| sitedesc | Your site description | game's serverdesc |
| bannerurl | Your banner URL | serverurl + templates/jade/logo.jpg |
| bannersize | Your banner dimensions (width::height) | 465::71 |

## Player preferences
None.

## Hooks
- `footer-home` (priority 40): navs and random banner.
- `superuser`: editor nav.

## Database & files
No tables. Links to and loads images from the external sites the admin enters.

## Notes
- `allowanonymous` is set so logged-out visitors can view the page; the editor checks `SU_EDIT_CONFIG` itself.
- Admin-entered URLs and names are output into HTML attributes without escaping (admin-trusted data).
- On the Link To Us page the banner `<img>` uses `$sizes` before it is defined, so it has empty width/height.
