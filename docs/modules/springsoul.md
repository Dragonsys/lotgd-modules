# Gypsy Addon - Spring a Soul

`classic-lotgd/springsoul.php` · **Category:** Gypsy · **Version:** 1.0 · **Author:** Eth
**Requires:** None
**Source:** springsoul.zip from dragonprime-reborn.ca

## Summary
Adds a "Free a Soul" option to the Gypsy's tent: for a gem price the player can give a dead player 100 favor with Ramius so they can resurrect. Once per day. Contains an SQL injection in the player search.

## Resurrection compatibility
**Not planned for conversion.** It lets a player pay gems to give another favor, and its player search has an SQL injection.

## What it does
- At the Gypsy, players with at least `dkreq` dragon kills who have not used it today see **Seance > Free a Soul**.
- The gypsy names her price (`cost` gems). If the player has enough gems they can agree and type part of a player name.
- A list of matching dead, unlocked players (other than the player) is shown with level and current favor. Clicking a name spends the gems, adds 100 to that player's `deathpower` (favor), and sends them a system mail.
- The `sprung` flag blocks further use until new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Labelled "Chance to appear?" but is actually the price in gems | 2 |
| dkreq | DKs needed to ask the gypsy for the favor | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| sprung | Has used the service today | 0 |

## Hooks
- `gypsy` – adds the Free a Soul link (or a "wait another day" message).
- `newday` – resets `sprung`.

## Database & files
Reads `accounts`, updates `accounts.deathpower`, sends system mail.

## Notes
- **SQL injection:** the search uses `$_POST['whom']` directly in a `LIKE '%...%'` clause without escaping.
- The WHERE clause is `name OR login LIKE ... AND ...`, so operator precedence makes the `name` term separate from the dead/locked/self filters; the results may include unintended accounts (in practice `name` usually evaluates false in MySQL).
- Only `login` is matched, not the display name. The table header row is repeated for every result.
- Players below `dkreq` see the "already paid" message instead of nothing.
- The `done` step does not check gems again and counts on the menu having done so.
- The module calls `require_once("common.php")` at the top, which is unusual for a module file.
