# Diancecht's Waterfall

`classic-lotgd/dianfall.php` · **Category:** Gardens · **Version:** 1.41 · **Author:** Chris Vorndran, idea by Josh Elwell
**Requires:** None
**Source:** dianfall.zip from dragonprime-reborn.ca

## Summary
A Gardens location where a druid lets a living player pay gems to resurrect a dead player, or give some of their own favor with Ramius to a dead player. Usable once per day.

## Resurrection compatibility
**Not planned for conversion.** It lets a player pay gems to resurrect others, and its player search has an SQL injection.

## What it does
- "Diancecht's Waterfall" appears under "Explore" in the Gardens when the player is in the `waterloc` city.
- Once per game day (pref `has`) the player can choose one of:
  - **Resurrection** (if `ressing` is on): costs `gem` gems (default 10). The player types part of a name; up to 25 matching dead characters are listed (fuzzy match on name or login). Picking one marks that player for resurrection and posts a news line. The next time the dead player views the Shades or the Graveyard they are redirected to a page telling them who resurrected them, with a "Continue" link to `newday.php?resurrection=true`. On that new day they get 100 favor added back to cancel the core's resurrection cost.
  - **Transfer Favor** (if `trans` is on, and the player has favor above 0): search dead players the same way, pick one, enter an amount. The amount (capped at the player's own favor, sign ignored) is moved to the target.
- If the player has already used the waterfall today, the druid knocks them out of the cave.
- If the game's village name changes and matched `waterloc`, the setting follows it.

## Settings
| Setting | Description | Default |
|---|---|---|
| trans | Allow the transfer of favor to a dead character? | 1 |
| ressing | Allow resurrections? | 1 |
| gem | How many gems does it cost to resurrect? | 10 |
| waterloc | Location of Diancecht's Waterfall (checked against the player's location while in the Gardens) | Main village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| res | Has this user been resurrected? | 0 |
| has | Has this user used any of Diancecht's abilities? | 0 |
| who | Who last resurrected this user | (empty) |

## Hooks
- `footer-shades`, `footer-graveyard` – redirect a player flagged for resurrection to the intervention page.
- `gardens` – adds the waterfall nav.
- `changesetting` – follows village renames.
- `newday` – resets `has`; on the resurrection new day clears `res` and adds 100 favor.

## Database & files
Reads and updates `accounts` (name, login, deathpower). No tables of its own.

## Notes
- **Security:** the typed name (POST `name`) is put into the `LIKE` query without escaping, so the search forms are SQL-injectable on PHP 5.4+.
- The favor transfer writes `deathpower = amount + dp`, where `dp` is the target's favor at the time the list was shown, so any favor the target gained or lost in between is overwritten.
- The gem cost is only checked on the first page; the gems are taken at the end without a second check, on the assumption that the player got there through the links.
- A commented-out hook for a `valhalla` module is left in the source.
