# Twitter Display

`classic-lotgd/twitter.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Embeds the Shinobi Legends Twitter timeline (@NejiSL) in the navigation area of the login page. Hard-coded to that account, so it is only useful after editing the source.

## Resurrection compatibility
**Not planned for conversion.** Only useful on Shinobi Legends (a Naruto-themed server): it embeds that server's Twitter timeline, and the embed loads a script from another site, which Resurrection refuses.

## What it does
- On every page footer, if the script is `/home.php`, it appends a block containing a Twitter timeline widget for `https://twitter.com/NejiSL` (widget id 300514420239515648) to the `nav` footer slot.
- No player options.

## Settings
| Setting | Description | Default |
|---|---|---|
| narutokun | Register and display Narutokun? | 1 (yes) |

## Player preferences
None.

## Hooks
- `everyfooter` – adds the timeline widget on the home page.

## Database & files
No tables. External script: `//platform.twitter.com/widgets.js`.

## Notes
- The `narutokun` setting is never read.
- The page check compares `SCRIPT_NAME` to exactly `/home.php`, so it only works when the game is installed at the web root.
- Twitter's old `data-widget-id` timeline embeds were discontinued; the widget probably renders only as a plain link today.
- The file has no closing `?>` (harmless).
