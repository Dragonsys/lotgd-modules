# Die Kutsche (The Runaway Coach)

`classic-lotgd/kutsche.php` · **Category:** Fertigkeiten - Wald · **Version:** 1.0 · **Author:** Oliver Wellinghoff
**Requires:** fertigkeiten 1.0 (skill system by Oliver Wellinghoff and Michael Jandke), weather 2.0
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
A German-language forest event for the "Fertigkeiten" skill system: a runaway coach comes down the road. The player can jump on and try to control the horses with a series of Riding skill checks, made harder by the current weather.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting the runaway coach.

## What it does
- Forest event, weight 100, at most once a day (`kutsche_gehabt`).
- The current weather (weather module) sets difficulty, required successes and experience reward: sunny (no modifier, 2 checks, +2.5% exp) through fog (-30, 3 checks, +7% exp).
- Choices:
  - **Jump on**: repeated Riding checks (`probe()` from the skill system); each earlier success adds +3. A result below -50 kills the player (3% exp and all gold lost). A failed check may throw the player off (HP loss, possible death, or +2% exp if they survive) or drag them through thorns (small HP loss). The player can jump off at any time (HP loss, +1.5% exp, or death). Enough successes stop the coach and give the experience reward, then:
    - **Say goodbye** – random bonus: 500–4500 gold, 2 gems, a village chat line about a bard's song, or nothing. Plus news and +2 alignment per passenger.
    - **Rob them** – 500–4500 gold and 0–2 gems, -5 alignment, news; may increment `pdvdiebstahl`'s "caught" counter.
    - **Rob and kill them** – same loot, -3 alignment per passenger, anonymous news.
  - **Do nothing** – lose 1–3 turns, -1 alignment.
  - **Do nothing and laugh** – +1 turn, -3 alignment.

## Settings
None.

## Player preferences
None declared. Uses undeclared prefs `kutsche_gehabt` (seen today) and `reiten` (check progress).

## Hooks
- Event hook `forest` – fixed chance 100.
- `newday` – resets `kutsche_gehabt`.

## Database & files
Requires `lib/fert.php` from the Fertigkeiten package (shipped as `modules/fertigkeiten/lib/fert.php`; it must be copied into the game's `lib/` folder). Uses `injectcommentary` on the `village` section.

## Notes
- Weather names are matched against fixed English strings. If the weather module reports anything else, no "jump on" option is shown.
- The "bard" bonus says charm increases but changes no charm.
- Uses bare-word array keys (`$session[user][...]`, `get_fertigkeit(reiten)`), which are fatal errors on PHP 8.
- `user_dies_kutsche()` is a global function name without a module prefix.
- The "Do nothing" penalty is capped at current turns, but the death paths do not cancel the event's `specialinc` in every branch (they do via `user_dies_kutsche`).
