# PdV - Hütchenspieler (Shell Game Hustler)

`classic-lotgd/hspieler.php` · **Category:** Der Platz der Voelker · **Version:** 1.0 · **Author:** Michael Jandke
**Requires:** wettkampf 1.0 (Platz der Völker by Oliver Wellinghoff)
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
A German-language stall for the "Platz der Völker" festival square (wettkampf module): Trajan the shell-game hustler lets players bet gold on finding a pea under one of three cups and hires out henchmen for gems.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving Trajan's shell game out of the conversion.

## What it does
- Appears as a stall ("Zwielichter Geselle") on the festival square while the wettkampf festival is running; each game day there is a `chance`% chance he is present.
- **Shell game:** bet up to `maxeinsatz` × player level gold. The pea's position is random (1 in 3). A correct guess pays the bet × `gewinnfaktor` (default 3, so the game is break-even on average). After `winsprotag` wins in a day he refuses to play; losses are unlimited. A running house balance is kept in the `bilanz` setting.
- **Rules** page explains the game; "Häh?" gets the player chased off.
- **Hire a henchman** (if `anheuern`), 2 gems each, no daily limit:
  - Troll – buff for 15–25 rounds, attack ×1.3, defense ×1.1.
  - Mensch (human) – minion buff for 15–35 rounds dealing up to attack/3 + DK/4 damage, (level−1)/5+1 minions.
  - Kleiner Junge (boy) – lasts turns×7 rounds; forest creatures drop `jungegold`% more gold.
  - Troll/human replace the boy and vice versa.
- New day resets the win counter and stored game state.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxeinsatz | Maximum bet per player level (1–200) | 30 |
| gewinnfaktor | Winnings as a multiple of the bet (1–10) | 3 |
| winsprotag | Maximum wins per day (1–5) | 3 |
| bilanz | The hustler's balance (view only) | 0 |
| anheuern | Henchmen can be hired | 1 |
| jungegold | Extra forest gold with the boy, percent | 20 |
| chance | Chance he appears during the festival, percent | 100 |
| appear | Stall present now (festival only) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| anzwins | Wins today | 0 |
| playedtoday | Played today | 0 |
| hit | Cup hiding the pea (view only) | 0 |
| gewinn | Pending winnings (view only) | 0 |

## Hooks
- `newday` – resets prefs.
- `newday-runonce` – rolls whether he appears (only while wettkampf's `fest` setting is 1).
- `pdvstände` – registers the stall with the wettkampf square.
- `creatureencounter` – boosts creature gold while the boy buff is active.

## Database & files
None. Part of the "Fertigkeiten" (skills) system; German documentation in `modules/fertigkeiten/dokumentation.txt`.

## Notes
- All text is German. The hook name contains an umlaut, so the file's encoding (Latin-1) must match the wettkampf module's.
- The henchman ops never check for 2 gems themselves; they count on the nav only being offered to players who have them.
- The troll text contains `%\"`, an invalid format specifier: a warning on PHP 7, an error (ValueError) on PHP 8.
