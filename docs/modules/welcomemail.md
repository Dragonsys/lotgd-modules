# Welcome Mail

`classic-lotgd/welcomemail.php` · **Category:** Mail · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Sends every newly created character a system mail welcoming them to the game. The text is hard-coded for Shinobi Legends and must be edited before use elsewhere.

## What it does
- When an account is created, the new player receives a system mail titled "Welcome To Shinobi Legends" telling them to petition for errors, use the "Call for Moderators" button for offensive content, and visit `http://wiki.shinobilegends.com`.

## Settings
None.

## Player preferences
None.

## Hooks
- `process-create` – sends the welcome mail to `$args['acctid']`.

## Database & files
None (uses the core `systemmail`).

## Notes
- The game name, wiki URL and the "Call for Moderators" button are Shinobi Legends specific; edit the text in the source.
- Uses `translate_mail()`, so the text can be translated through the translation tool.
