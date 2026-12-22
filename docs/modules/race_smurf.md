# Race - Smurf

`classic-lotgd/race_smurf.php` · **Category:** Races · **Version:** 1.1.0 · **Author:** Simon Welsh
**Requires:** None
**Source:** Races__race_smurf.tar0.gz from dragonprime-reborn.ca

## Summary
A joke race for players with enough dragon kills. Smurfs get extra bank interest each day and sometimes gain a Smurf companion in battle.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The race it adds cannot be played here: once a player picks it, the new day stops working. The module puts a non-bundled race into `accounts.race` through `chooserace`/`setrace`, and the check at `lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source (`resurrection_newday_validate()`) throws "Invalid bundled identity" for any race other than Human, Elf, Dwarf or Troll.

## What it does
- **Choosing:**
  - Offered at race selection when the player has at least `mindk` dragon kills and their DK count is a multiple of `multi`. It is also always offered at exactly `mindk`.
  - Choosing the race wraps the player's name in the `` `L `` colour code. The colour prefix is removed again at the dragon kill.
- **Newday:**
  - Removes any leftover Smurf companion.
  - If the day's interest rate is 1 (no interest), the player gets a gem instead.
  - Otherwise, the player gets extra bank interest equal to twice the normal interest gain (`|bank| x (rate - 1) x 2`). For players in debt, this amount pays down the debt.
- **Battle:**
  - When companions are enabled, there is a 1-in-10 chance per battle page of adding a Smurf companion.
  - The Smurf has half the player's max HP, and attack and defence equal to half the player's base stats (not counting weapon and armour).
  - It ignores the companion limit.
- **Mine:** sets the mine death chance.

## Settings
| Setting | Description | Default |
|---|---|---|
| mine | Percent chance for a Smurf to die in the mine (1-100) | 25 |
| mindk | Minimum dragon kills for the race | 2 |
| multi | DK count must be a multiple of this (except at exactly mindk) | 3 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace`, `racenames`
- `newday`, `dragonkill`, `battle`, `raceminedeath` (all limited to Smurfs by a hook condition)

## Database & files
On uninstall, every Smurf's race is reset to unknown.

## Notes
- The extra interest ignores the core `maxgoldforinterest` cap, so a large bank balance earns unlimited extra gold each day.
- The 1-in-10 roll runs on every battle page, so a Smurf companion appears in most longer fights. With `ignorelimit`, it does not count against the companion cap.
- The race name colour is added to `name` directly. Title changes or renames between setrace and the dragon kill can leave or remove the colour code oddly.
- The hook conditions are stored PHP strings, which is the normal way for older modules. They are fine on PHP 8.
