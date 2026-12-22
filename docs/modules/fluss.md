# Der Fluss

`classic-lotgd/fluss.php` · **Category:** Fertigkeiten - Wald · **Version:** 1.0 · **Author:** Oliver Wellinghoff
**Requires:** fertigkeiten 1.0, weather 2.0
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
German weather-dependent forest event for the Fertigkeiten skill system ("The River"): a lost player finds a river and can swim (or, in cold weather, walk across the ice) to save time, using a series of swimming skill checks. Rewards are experience and forest fights; failure can mean losing gold, hitpoints or drowning.

## Resurrection compatibility
**Not planned for conversion.** I have no plans to convert the river event.

## What it does
- Random forest event (weight 100), at most once per game day (`fluss_gehabt`; later triggers just show a safe bridge crossing).
- The weather module's current `weather` text decides the variant: sunny/overcast/warm/hot = calm river; rainy = swollen river (-10); foggy (-5, 5 checks); "cool with blue skies" = frozen river (ice crossing, -35); high winds (-15); thundershowers (-25). The number of successful checks needed is 1–5 depending on weather.
- **Keep searching (Weitersuchen)**: lose 1–4 forest fights (no more than the player has) and the event ends.
- **Swim**: each step is a swimming check (`probe()` from lib/fert.php) with modifier = weather modifier + strength - load.
  - Load: gold x 0.007 + gems x 0.01 + armor defense x 0.75 + weapon damage x 0.25 (rounded).
  - Strength: 10 + (attack + defense - weapon damage - armor defense)/6, max 20.
  - Result below -50: the player drowns.
  - Result -50 to -1: may throw away 10% or 20% of gold (if over 150 gold), and loses 2 to 20% of max HP; dies if that is more than current HP. Can continue swimming.
  - Success: one step closer; after enough successes, the player reaches the other bank: +3.5% experience and possibly +1 to +3 forest fights.
- **Ice crossing**: a hidden ice strength 0–45 (hinted by the text) is compared with the load. If it holds, the player crosses safely (maybe +1 to +3 forest fights). If it breaks, the player falls in and must swim in icy water with higher HP losses; success gives +6% experience and maybe +1/+2 forest fights.
- **Drowning**: the player dies, loses all gold and 3% experience, and a news line is posted.
- All texts are German.

## Settings
None.

## Player preferences
None declared. The code uses undeclared prefs `fluss_gehabt` (had the event today), `schwimmen` (checks passed so far, -1 = not started) and `modifikator` (ice strength).

## Hooks
- Event hook `forest` (chance 100).
- `newday`: resets `fluss_gehabt`.

## Database & files
None. Needs `lib/fert.php` from fertigkeiten (bundled at `modules/fertigkeiten/lib/fert.php`, must be copied to the game's `lib/`).

## Notes
- If the weather text is anything other than the six exact English strings (the weather module's own default "sunny", custom texts, or a translation), no variant is chosen, no navs are added and the player is stuck in the event.
- Uses bare constants throughout (`$session[user][gold]`, `get_fertigkeit(schwimmen)`), which are fatal errors on PHP 8; the module only runs on PHP 7 or older (with warnings).
- After a safe ice crossing `specialinc` is not cleared; the next forest page re-enters the event and shows the bridge text, which clears it.
- Reward texts state the experience gain; it is a percentage of current experience, so it scales with the player.
