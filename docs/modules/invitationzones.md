# Fightingzones by Invitation

`classic-lotgd/invitationzones.php` · **Category:** Fighting Zones · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** fightingzone 1.2
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Private role-play duel arenas for the Shinobi Legends `fightingzone` module: a player pays gold to book a commentary-based arena against a chosen opponent, with optional spectators, a terrain description and dice rolls.

## Resurrection compatibility
**Not planned for conversion.** I'm not bringing the duel arenas over.

## What it does
- Adds "Invite for Battle" and "Browse fights" to the fighting zone page.
- **Invite:** fee is `goldcost` × player's dragon kills (default 150 per DK). Search an opponent by name, then choose a fight name, length (1 to `timeout_days`-1 days), start delay (now or 1–48 days), terrain (Desert, Wetlands, Lightning Plains, Fire Valley, Green Lands, Plains, Icelands, Death Valley) and whether spectators may watch and post. Paying stores the booking and sends the opponent a system mail.
- **Browse:** lists the player's own active fights, public active fights, and archived private and public fights (archived = more than length + 14 days after the start date).
- **Arena page:** shows the fight name, the two fighters, the terrain text and image, and a commentary section `fzone-<id>`. Before the start time it shows a countdown; during the fight the fighters (and spectators if allowed) can post and roll 1d2–1d20 dice (result injected into the chat); after the time is up the chat is read-only.
- No refunds.

## Settings
| Setting | Description | Default |
|---|---|---|
| goldcost | Cost per DK in gold | 150 |
| name | Name of the female arena owner | `` `&K`%otori `` |
| timeout_days | How many days an arena can last | 36 |

## Player preferences
None.

## Hooks
- `fightingzones` – adds the invite/browse links.

## Database & files
- Creates table `fightingzones_battles` (battleid, challenger, opponent, date, length, zonetype, individualname, spectators, spectatorcanpost); dropped on uninstall.
- Includes `modules/addimages/addimages_func.php` (Shinobi Legends helper) and shows `modules/fightingzone/*.gif` terrain images if the player enabled `addimages`.

## Notes
- **Security:** the fight name (`individualname`, a POST field) is inserted into the INSERT query without escaping, so a player can inject SQL when booking.
- The opponent id is a hidden POST field cast to int; a player can book against any account id, including nonexistent ones, and is still charged.
- The file defines `mailarchive_uninstall()`, which also exists in `mailarchive.php`. If both files are loaded in one request (e.g. on the module manager page), PHP stops with "Cannot redeclare". Remove that stray function.
- Requires `fightingzone` 1.2; the repo's `fightingzone.php` is 1.0, so it will not install against it.
- The start delay is stored as days but the mail and confirmation text say "hour(s)". An unused `$individualtext` line is dead code, and the arena page calls `page_header` twice.
