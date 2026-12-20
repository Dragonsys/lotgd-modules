# mailrejecters

`classic-lotgd/mailrejecters.php` · **Category:** Mail · **Version:** 1.01 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Shows an admin-written text on the character creation form, used on Shinobi Legends to warn about mail providers that reject the game's mails.

## Resurrection compatibility
**Not planned for conversion.** Its text was written for Shinobi Legends, one other server.

## What it does
- When the `create-form` hook fires, it outputs the `text` setting, turning line breaks into LotGD line breaks.
- Nothing else; there is no player interaction.

## Settings
| Setting | Description | Default |
|---|---|---|
| text | Text to display at the create-form hook (textarea) | (empty) |

## Player preferences
None.

## Hooks
- `create-form`: prints the configured text. This hook is not fired by standard 1.1.x core. It comes from Shinobi Legends' core changes to create.php.

## Database & files
None.

## Notes
- The file defines `OVERRIDE_FORCED_NAV` at load time and sets `override_forced_nav` in its info, though the module has an empty `run()`. Defining the constant globally whenever the file is loaded is a side effect on the page that loaded it.
- The text is printed with `output_notl`, so color codes work; it is admin-controlled.
