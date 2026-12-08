# Lights Out

`improbable-island/modules/lights_out.php` · **Category:** Improbable · **Version:** 2010-02-02 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
An unfinished "Lights Out" puzzle game playable from the village: a 3x3 grid of switches where each switch toggles itself and 2–4 other random lights; the goal is to turn all lights off. It is marked as playtesting in the code, takes no stake and pays nothing. It uses only stock features, but needs images that are not in the repo.

## What it does
- **Village nav** "Play Lights Out" in every village.
- **Start**: builds 9 lights; each light is linked to 2–4 other random lights it also toggles. Five random switches are pressed to scramble the board. The board is saved in the `lights` pref.
- **Switch**: clicking a light image toggles it and its linked lights; the move counter goes up and the displayed jackpot rises by 5 (starting at 200).
- When all lights are off, the page says "You won <jackpot> Req, for your stake of <moves x 10>", but no gold changes hands.

## Settings
| Setting | Description | Default |
|---|---|---|
| moneyin | Amount of money taken in (unused) | 0 |
| moneyout | Amount of money paid out (unused) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| lights | Serialized board state | array() |

## Hooks
- `village` – Play Lights Out nav.

## Database & files
Expects images `images/cogswitch/cogswitch_<1-9>_on.png` / `_off.png`, which are not included in the repo.

## Notes
- Unfinished: no stake is charged and no prize paid; `moneyin`/`moneyout` are never used. Board state is dumped with `debug()`.
- Because links are chosen at random, a board may not be solvable in a simple pattern, although it can always be solved by undoing the five scramble presses.
- `$maxchangesperlight` and other "playtesting" variables are declared but unused.
