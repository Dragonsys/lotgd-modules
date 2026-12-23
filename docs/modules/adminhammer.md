# Admin Hammer

`classic-lotgd/adminhammer.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Kalazaar, from an idea by WheezingWeasel
**Requires:** None
**Source:** Module Packs__modules_all.zip from dragonprime-reborn.ca

## Summary
A punishment tool for staff. From a player's bio, a "Hammer" takes hitpoints, then gold, then gems, getting harsher with use, and mails the player a warning.

## Resurrection compatibility
**Not planned for conversion.** I decided against converting this one. Its escalation steps are counted on the admin's own prefs instead of the target's, so it never gets harsher on the player being punished.

## What it does
- Players with Edit Users see "Hammer" under "Superuser" on every bio.
- The punishment depends on the `used` count: 0–2 takes `hp` hitpoints (not below 1), 3–4 takes `gold`, 5–6 takes `gems`, 7+ takes all three (gold/gems not below 0). Each step asks for confirmation.
- The target gets a system mail "Warning!" saying what they lost. The change is written straight to `accounts`.

## Settings
| Setting | Description | Default |
|---|---|---|
| hp | Hitpoints to strip | 1 |
| gold | Gold to strip | 500 |
| gems | Gems to strip | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| used | Times hit | 0 |

## Hooks
- `bioinfo`: adds the Hammer nav.

## Database & files
Updates `accounts` (hitpoints, gold, gems).

## Notes
- **The escalation counts the wrong player.** `used` is read and raised on the admin's own prefs, not the target's, so it measures how often that admin has used the hammer.
- Updates go straight to the database. If the target is online, their next page save can overwrite the change with their session values.
- The run page does not check superuser access itself and counts on the bio navigation.
- Nothing is written to the debug log.
