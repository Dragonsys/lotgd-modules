# Doppleganger

`classic-lotgd/doppleganger.php` · **Category:** Forest Specials · **Version:** 5.2 · **Author:** DaveS
**Requires:** None (optional `allprefseditor` for the admin pref editor)
**Source:** doppleganger0.zip from dragonprime-reborn.ca

## Summary
A forest special that honours experienced players: a shapeshifter takes the name, weapon and armour of a random qualifying player and duels whoever meets it, shouting that player's staff-approved battle cries. Players earn the right to be copied and to submit battle cries by reaching dragon-kill thresholds.

## What it does
- **Encounter**: forest special with chance `forest` (100), once per game day, for players with at least `mindk` (1) dragon kills. It shows a randomly chosen player who has accepted a doppleganger (or the default "King Arthur" with Plate Mail and Excalibur if none) — possibly the player themselves.
- **Fight**: the doppleganger is one level above the player, with the player's attack × `dgatt` (0.9), defence × `dgdef` (1.1) and max HP × `dghp` (0.9). Auto-fight is blocked. On each round there is a chance it shouts one of the copied player's approved battle cries.
  - **Win**: +level × 30 + DK × 3 experience. If the doppleganger was you, it updates to your current weapon/armour/name. Players with enough DKs are offered the chance to change a battle cry (resubmitted on the next new day).
  - **Loss**: lose all gold and `perexpl`% (15%) experience; depending on `death` (default 50% of the time) the player dies or is left at 1 HP. News line with a taunt.
  - If `dopyom` is on and the copied player has `user_stat` on, they get a system mail about each win or loss "in their guise".
- **Becoming a doppleganger / battle cries**: on the new day after reaching `doppledk` (1), `phrase1dk` (2), `phrase2dk` (3) or `phrase3dk` (4) dragon kills, the player is blocked from the village and news until they visit the Doppleganger page. There they are copied (name, weapon, armour, sex) and/or asked to type a battle cry (colours allowed) or decline. Submitted cries are "pending" until approved.
- **Staff approval**: users with the `super` pref see "Process Doppleganger Phrase N (count)" in the Grotto, listing pending cries; they approve (system mail to the player) or deny with a reason (mail; the player can resubmit next new day).
- **Allprefs editor**: if `allprefseditor` is installed, admins can edit the packed per-player data.

## Settings
| Setting | Description | Default |
|---|---|---|
| forest | Chance to encounter in the forest (5–100) | 100 |
| mindk | Minimum DKs for a player to encounter the Doppleganger | 1 |
| doppledk | DKs needed to have a Doppleganger of the player | 1 |
| phrase1dk | DKs needed to have phrase 1 | 2 |
| phrase2dk | DKs needed to have phrase 2 | 3 |
| phrase3dk | DKs needed to have phrase 3 | 4 |
| dopyom | Send the copied player a mail with the battle result? | 1 |
| perexpl | Percentage of experience lost if defeated | 15 |
| death | Kill player if they lose? (No / Yes / 50% of the time) | 50% of the time |
| dghp | Multiplier for the Doppleganger's hitpoints (0.7–2.0) | 0.9 |
| dgatt | Multiplier for the Doppleganger's attack | 0.9 |
| dgdef | Multiplier for the Doppleganger's defence | 1.1 |
| name | Doppleganger's name if no one is available | King Arthur |
| armor | Doppleganger's armour if no one is available | Plate Mail |
| weapon | Doppleganger's weapon if no one is available | Excalibur |
| sex | Doppleganger's sex if no one is available | Male |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| super | Admin/Moderator Doppleganger phrase approval? | 0 |
| dopplename | Has the player received a Doppleganger? (NA / Yes / No) | 0 |
| user_stat | Receive a mail when your Doppleganger fights another player? | 1 |
| allprefs | Packed (serialized) data: encounter flag, last opponent, the player's copied name/weapon/armour/sex, three phrases and their approval states | (empty) |

## Hooks
- `newday` – resets the daily encounter flag; forces the choose page when a new threshold is reached.
- `superuser` – approval navs for `super` users.
- `allprefs`, `allprefnavs` – links into the Allprefs Editor.
- Event hook `forest` – the encounter, chance from `doppleganger_chance()`.

## Database & files
- Code in `modules/doppleganger/` (`doppleganger.php` main pages and fight, `_enter`, `_choose`, `_fwin`, `_super1` approval, `dohook/*.php`).
- `modules/doppleganger/readme.txt` – explains converting from versions before 5.0 using the `dopplegangerconvert` module.
- Reads `accounts` and `module_userprefs`.

## Notes
- **Security:** a player's submitted battle cry is printed with HTML enabled on the staff approval list (`output(..., true)`), so a player can inject HTML/JavaScript into a moderator's page (stored XSS). The cry also travels unencoded in a nav URL (`&phrase1=...`), which breaks on `&` or `#`.
- The Grotto hook and approval page load the prefs of every account one by one on each visit, which is slow on large servers.
- The level cap code sets an unused `$targetlevel`, so at level 15 the doppleganger is level 16.
- Approval pages rely on the Grotto nav for access; there is no superuser check in the run code.
