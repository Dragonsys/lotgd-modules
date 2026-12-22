# Halleys Corner (PvP->Travel)

`classic-lotgd/halleyscorner.php` · **Category:** Village · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A small inn in the Konohagakure village where players trade PvP fights for extra travels, plus a chat room. Built for Shinobi Legends; only appears in a city named "Konohagakure".

## Resurrection compatibility
**Not planned for conversion.** Only useful on Shinobi Legends (a Naruto-themed server): an inn that only appears in its Konohagakure village.

## What it does
- Adds "Halley's Corner" to the market nav of the Konohagakure village for players with at least 1 dragon kill.
- **Take a sip of the drink** – costs `cost` PvP fights (default 1) and gives `gain` extra travels (default 1) for today, by lowering the `cities` module's `traveltoday` pref. The option only shows when the player has enough PvP fights left. Logged with `debuglog`.
- **Converse with patrons** – a commentary section (`halleyscorner`).
- No daily limit: the player can keep trading as long as PvP fights remain.

## Settings
| Setting | Description | Default |
|---|---|---|
| owner | Name of the owner (female) | `` `4Ha`1ll`gey `` |
| cost | PvP fights per drink (0–20) | 1 |
| gain | Travels gained per drink (0–20) | 1 |

## Player preferences
None.

## Hooks
- `village-Konohagakure` – adds the market nav link (the dohook uses `default:` so any hook would do the same).

## Database & files
No tables. Writes the `traveltoday` pref of the core `cities` module. Commentary section `halleyscorner`.

## Notes
- Only useful with the `cities` module and a village called Konohagakure (Shinobi Legends city name); rename the hook for other servers.
- The drink step doesn't check the PvP count again; it counts on the link only being offered when the player can afford it.
