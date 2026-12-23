# Mass Mail

`classic-lotgd/massmail.php` · **Category:** Mail · **Version:** 1.1 · **Author:** Kalazaar
**Requires:** None
**Source:** massmail.zip from dragonprime-reborn.ca

## Summary
Adds bulk-mail buttons to the mail popup: clan leaders/officers can mail all online clan members, and megausers can mail all online players or every account. Has no permission check on the sending page.

## Resurrection compatibility
**Not planned for conversion.** The game's own mail covers bulk mailing, and this module's sending page has no permission check, so I'm leaving it out.

## What it does
- **Mail popup (`mailfunctions`):** clan leaders and officers see "ClanMail"; superusers with the Megauser flag see "All Online" and "All".
- Each opens a textarea form in the mail popup. On submit:
  - **ClanMail:** a system mail with subject "Clan Mail" to every member of the sender's clan who is logged in and active within the login timeout.
  - **All Online:** a system mail "Server News from <sender>" to every logged-in, recently active player.
  - **All:** the same to every account in the database.

## Settings
None.

## Player preferences
None.

## Hooks
- `mailfunctions`: adds the buttons.

## Database & files
Reads `accounts`; sends via core `systemmail()`.

## Notes
- **Security:** the module sets `override_forced_nav` and `massmail_run()` checks neither clan rank nor superuser flags; the checks exist only where the buttons are shown. Any logged-in player can therefore POST to `runmodule.php?module=massmail&op=adminall` and send a "Server News from <name>" mail to every account (or use `op=clanmail`; a clanless player would mail every online player with clan id 0). Add the rank/flag checks in the run function before enabling.
- "All" loops over every account row with `SELECT *`, which is slow on large games.
- The forms emit a duplicate `</form>` tag (cosmetic).
