# Signature Server Stats Image

`classic-lotgd/sigsstats.php` · **Category:** Administrative · **Version:** 0.0.2 · **Author:** MarcTheSlayer
**Requires:** None (PHP GD with FreeType, and a TrueType font file)
**Source:** sigsstats_v0.0.2.zip from dragonprime-reborn.ca

## Summary
Generates a 468x60 banner image with live server statistics (players, online count, day length, next new day, PvP/turns/travel per day, dragons killed, module/race/village/specialty counts) for use as a forum signature or link banner. As shipped, the image script uses the removed `mysql_*` functions and will not run on PHP 7+.

## Resurrection compatibility
**Not planned for conversion.** A forum signature banner.

## What it does
- The module itself only stores settings. When an admin sets **Refresh data** to Yes and saves, it gathers counts (active modules, races, specialties, villages, cities travel allowance, PvP/turn/day settings) plus all its settings and saves them as one serialized setting `allprefs`. This must be redone after any settings change.
- The standalone script `modules/sigsstats/sigsstats.php` is linked as an image (`<img src="http://yoursite/modules/sigsstats/sigsstats.php">`). It connects to the database directly using `dbconnect.php`, reads the saved data, counts players/online/total dragon kills, and draws the banner with GD (optional background image with a semi-transparent layer).
- **Hotlink protection:** if `siteallowed` is set, requests whose Referer host is neither the game host nor in the list get nothing, or a "No Hotlinking" image.
- **Caching:** optionally saves the banner to `outputpath/outputname` and reuses it until it is older than the refresh interval.
- The bundled `modules/sigsstats/.htaccess` disables directory listings and has commented `AddType` lines so the script can be renamed to `.png`/`.gif`/`.jpg` for forums that require an image extension (Apache only).
- Saving `outputpath` checks that the folder exists and is 0777; saving `outputname` checks the extension.

## Settings
| Setting | Description | Default |
|---|---|---|
| sitename | Website name | The Legend of Six |
| siteurl | Website url | www.legendofsix.com |
| siteallowed | Websites allowed to show the banner (comma separated, empty = any) | dragonprime.net |
| hotlinking | Show a hotlink image to sites not allowed | 0 |
| hotlinkmsg | Message on the hotlink image | No Hotlinking Allowed |
| allprefs | Cached data (view only) | empty |
| reset | Refresh data | 0 |
| banneruse | Use a background image | 0 |
| bannerpath | Background image path (468x60 JPG/PNG/GIF) | ./images/banner.png |
| alpha | Apply a semi-transparent layer over the image | 1 |
| alphatrans | Layer transparency (0-127) | 80 |
| alphared / alphagreen / alphablue | Layer colour | 0 / 0 / 0 |
| bannerred / bannergreen / bannerblue | Background colour without an image | 0 / 0 / 0 |
| fontface | Path to a TrueType font | ./images/arial.ttf |
| bannertype | Output format (GIF, JPEG, PNG) | GIF |
| typejpeg | JPEG quality | 85 |
| typepng | PNG compression | 2 |
| outputsave | Save the banner as a file | 0 |
| outputpath | Folder for the saved banner | ./images/ |
| outputname | Saved banner filename | statsbanner_468x60.jpg |
| bannerrefresh1 | Rebuild interval | 1 hour |
| bannerrefresh2 | Rebuild interval under an hour (overrides) | No |

## Player preferences
None.

## Hooks
- `changesetting`: rebuilds cached data on Refresh, validates the output path and filename.

## Database & files
Reads `modules`, `module_settings`, `settings`, `accounts`. Image script `modules/sigsstats/sigsstats.php` and `modules/sigsstats/.htaccess` (both must stay in that folder). Needs a font file at `fontface` (not included).

## Notes
- The image script uses `mysql_connect`/`mysql_query`, removed in PHP 7, so on modern PHP it fails (or shows the "MySQL Error" image).
- The script is reachable by anyone without login; it only outputs aggregate numbers.
- The hotlink check relies on the browser Referer header, which is easy to omit or fake.
- The default `siteallowed` (dragonprime.net) blocks every other site, and the default output name `.jpg` does not match the default GIF format.
- If game settings are missing, `array_merge($settings, ...)` is called without assigning the result, so the defaults are never applied.
