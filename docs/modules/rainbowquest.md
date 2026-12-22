# Rainbow Quest - Hunt for Gold

`classic-lotgd/rainbowquest.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Kalazaar
**Requires:** None (`witchgarden` optional)
**Source:** arena.zip from dragonprime-reborn.ca

## Summary
A long, multi-day forest quest chasing a leprechaun through fairy-tale scenes (an old witch, a basilisk, a friendly giant, a castle, Pegasus). Catching him gives a charm; players who also found a bracelet gain attack and defence from their charms at every dragon kill. It has several balance problems, including a repeatable free-experience loop.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
- **Forest event** (weight 100, once per day; the `today` pref blocks it after it is seen). Progress is saved in the `section`/`runaway` prefs, so each day's encounter continues where the player left off. All quest pages run through `runmodule.php?module=rainbowquest`.
- **Start:** chase the leprechaun or give up. Repeatedly giving up has escalating pranks: −2 charm ("Kick Me" sign), −2 forest fights (slingshot), −1 gem (tripwire), then green paint and a news item.
- **Crossroads / old woman:** carry her basket for a 20-round ×1.05 attack buff, or refuse and fight "The Wizened Hag" plus a swarm of imps (winning gives experience and a mirror).
- **Left road:** fall into a hole; climbing out is random (1-in-7 per try); exploring gives 1–3 gems but sets forest fights to 0. Later: a Friendly Giant — fight him (exp), hide (HP set to 3, −3 turns, quest reset), or talk to him and find his wishing cloak. Returning the cloak gives 2000 gold and the bracelet, then a castle choice: Sleeping Beauty (back to section 1), Blarney Stone (reset), Rapunzel (+5 forest fights, +500 gold). Wearing the cloak sends the player to a random stage.
- **Right road:** +2 charm, then a lagoon (swim: random HP loss, +2 gems or a buff; relax: +5% HP), a maiden asking for help against a basilisk (needs the mirror; without it HP drops to 1 and the quest resets; winning gives exp, optionally `witchgarden` venom, then +1250 gold, +5 gems and a choice of six bridles), or a unicorn (death: all gold lost, −10% exp, bracelet and charms lost).
- **Chasm:** drag a log, use the bridge or go around; random outcomes include falling (HP 1), losing gold/gems/turns, or crossing. Barbarians/Amazons and Felynes have special outcomes.
- **Pegasus:** only the Gold bridle catches him; then he carries the player to the leprechaun.
- **Castle** (reached via the "ignore" path): doors and dungeon have a 1-in-10 Giant Ogre fight, 1-in-10 route onward, otherwise "try again". Searching the gardens has a 1-in-10 chance to go straight to the final reward. Knocking twice stamps "DupitS" on the player's forehead (news item, shown in bio for 7 days).
- **Final reward:** +1 leprechaun charm; the quest resets.
- **Dragon kill:** players with the bracelet gain round(charms × 0.5) attack and defence.
- Losing a fight kills the player (all gold, −5% exp).

## Settings
| Setting | Description | Default |
|---|---|---|
| extrahps | How many hitpoints Rainbow Quest can give (1–5) | 3 |
| carrydk | Do max hitpoints gained carry across DKs? | 1 |
| mindk | Minimum DKs for the bracelet | 31 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| section | Quest stage | (empty) |
| runaway | Has the player run away, and at what stage | (empty) |
| today | Seen the special today | (empty) |
| charms | Charms collected | (empty) |
| mirror | Has the mirror | (empty) |
| bracelet | Has the bracelet | (empty) |
| fightnum | Which creature the player is facing | (empty) |
| bridle | Which bridle (old, Gold, Silver, Bronze, Platinum, Leather, Pyrite) | (none) |
| dupits | Has "DupitS" on their forehead | (empty) |
| dupitsday | Days until DupitS disappears | (empty) |

## Hooks
- Event hook `forest` — chance 100 unless seen today.
- `newday` — clears `today`, counts down DupitS (7 days).
- `dragonkilltext` — bracelet attack/defence bonus.
- `biostat` — shows charms and DupitS on a player's bio.
- `hprecalc` — subtracts an `extrahps` pref (see Notes).

## Database & files
No tables. Reads `accounts` in `biostat`; may write `witchgarden` pref `venom`.

## Notes
- **Exploit:** the castle door/dungeon loops ("Try again"/"Try another door") cost no forest fights and can trigger Ogre fights over and over, each giving level × 10–27 + DK × 5 experience. The loop can be repeated indefinitely in one visit.
- **Stacking bonus:** the dragon-kill bonus re-applies round(charms × 0.5) attack and defence at *every* dragon kill, and charms are never reset (except by the unicorn death), so the bonus grows without limit.
- The bracelet check uses `get_module_pref("mindk")` (a pref that does not exist) instead of the setting, so everyone gets the bracelet regardless of DKs.
- The final reward line `$session['user']['attack']+1;` has no effect; only the charm is given. `chasmbridge` has a similar no-op (`hitpoints*1.5`).
- `extrahps` is a setting, but `hprecalc` reads a never-set pref of that name; the setting and `carrydk` do nothing.
- `biostat` looks up the player with `login='$char'` (unescaped), but core bio links usually pass an account id, so the lookup can fail and the viewer's own prefs are shown instead.
- Gem and turn losses can push values negative (no floor checks).
