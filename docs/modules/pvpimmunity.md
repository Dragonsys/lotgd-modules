# PVP Immunity

`classic-lotgd/pvpimmunity.php` · **Category:** PVP · **Version:** 1.0 · **Author:** JT Traub
**Requires:** None (interacts with `heidi`)

## Summary
Lets players opt out of PvP entirely: they can't attack or be attacked, and lose any PvP-related benefit. The choice can only be changed once per dragon kill.

## What it does
- Adds a "Willing to engage in PvP?" option to the player's Preferences page with an explanation.
- The option can be changed only while the player is not "locked". Players are unlocked when created and after each dragon kill. Changing the option, attacking someone in PvP, or burning a blue candle at Heidi's locks it until the next dragon kill.
- Unwilling players:
  - are removed from everyone's PvP target list;
  - have the village PvP nav and the inn's "list upstairs" (attack sleepers) nav blocked;
  - can't use Heidi's blue candle (PvP turn trade).
- Willing, unlocked players see a warning before attacking that the first attack locks them in. Heidi also explains their status.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| locked | Player is blocked from changing immunity status | 1 |
| check_willing | Willing to engage in PvP (player-editable) | 1 |

## Hooks
- `pvpwarning` (priority 20) — warns and locks on first attack.
- `pvpmodifytargets` (priority 100) — hides unwilling targets.
- `heidi-end` — blocks the blue candle, explains status, locks on use.
- `dragonkill` — unlocks.
- `village` — blocks the PvP nav for unwilling players.
- `checkuserpref` — makes the option view-only while locked.
- `process-create` — unlocks new characters.
- `notifyuserprefchange` — locks after the option is changed.
- `header-inn` — blocks attacking sleepers for unwilling players.

## Database & files
None.

## Notes
- Because `locked` defaults to 1, existing players can't change the option until their next dragon kill after the module is installed.
- `newbieisland` explicitly allows this module on the island.
