# Discord Index Display

`classic-lotgd/discord_widget.php` · **Category:** Social · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Embeds the Shinobi Legends Discord server widget at the bottom of the login page.

## Resurrection compatibility
**Not planned for conversion.** The whole module is a single Discord widget line.

## What it does
- Outputs a 350×500 sandboxed iframe of `https://discord.com/widget?id=419477377349845014&theme=dark` on the index page.

## Settings
None.

## Player preferences
None.

## Hooks
- `index_bottom` (priority 10) – outputs the iframe.

## Database & files
External URL: `https://discord.com/widget?id=419477377349845014`.

## Notes
- The Discord server ID is hard-coded to Shinobi Legends' server; edit the source to use your own.
- `index_bottom` is a Shinobi Legends core hook, not in standard 1.1.x, so on a stock core nothing is shown.
