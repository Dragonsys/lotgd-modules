# Taxation System

`taxation.php` · **Category:** General · **Version:** 3.0.2 · **Author:** Sneakabout

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
While the tax is on, each new day taxes the player's bank balance: nothing below a tax-free amount (with an optional
small rebate), a low rate on the band above it, and a high rate above a second limit, or with "redistribution" on, 10%
of all gold above a gold limit. A forest event (chance 100) leads to the tax office: unless the taxman is switched off,
the player may enter or snoop around, and may be chased off, steal gold, read the tax rules or their tax record, be
caught as a tax avoider (all gold on hand and half the bank confiscated) or, snooping, have to fight a Tax Office Guard
for his gold.

## Installing on Resurrection
1. Unzip `taxation.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `taxation.php` in `modules/` and this README in `docs/taxation/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `taxation` 3.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'taxation'` to `resurrection_bundled_modules()` and
   `'taxation' => '3.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| taxon | Is the tax active? | bool | 0 |
| taxfree | How much do you get tax-free? | int | 5000 |
| lowrate | What is the low rate (percentage)? | range 0-100 | 15 |
| highrate | What is the high rate (percentage)? | range 0-100 | 30 |
| highlow | What is the top limit for the low rate? | int | 10000 |
| redistribution | Is there an upper gold limit? | bool | 0 |
| highestgold | What is the gold limit? | int | 25000 |
| taxman | Is the taxman in the forest active? | bool | 0 |
| rebate | Is there a rebate? | bool | 0 |

| Preference | Description | Type | Default |
|---|---|---|---|
| taxavoidance | Has this player avoided tax? | bool | 0 |
| taxpaid | How much tax has this player paid? | int | 0 |
| encounter | The forest encounter id of the guard fight the player is in (empty when none); new, shown only | viewonly | (empty) |

## Changes from the original
- Version raised from 2.0 to 3.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 3.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/taxation/taxation.zip>). Nothing else changed from the tested 3.0.
- Version 3.0.2 fixes the battle card: the `creatureportrait` hook now also requires that the stored fight is this module's own (the stored fight holds this module's encounter id), as the `newday` hook already does. The preference alone stays set after a successful Run until the next new day, so another module's special fight (creature id 2147483647) showed this module's picture. Nothing else changed from 3.0.1.
- Added the entry guard (the original had no closing `?>`).
- **The event is part of the module file.** 1.1.2 kept it in `modules/lib/taxation_event.php` and the guard fight in
  `modules/lib/taxation.php` (run from `runmodule.php`); neither file is shipped. The event's text and outcomes are
  unchanged; the repeated confiscation, theft, chase and tax-rules steps became small functions in the module.
- **The guard fight is handed to the forest.** In 1.1.2 the "Fight the guard" link ran the fight on the module's own
  page (`battle.php`, `fightnav()`, its own creature type `tax`, the fight state changed on GET). Now, when the guard
  appears (snooping, 1 in 15):
  1. The event page ends the event and stores the guard as an ordinary forest fight (type `forest`, a fresh encounter
     id; the original's name, weapon, player's level, 80% of the player's attack and defense, 50% of the player's
     maximum hitpoints), after the forest's own check that the player may start a fight. The stored fight is checked
     again with the forest's reader; if either check fails nothing is stored and the guard "hurries off to his post".
  2. The player gets one link, **Fight the guard**, to the forest's fight page (`forest.php?op=fight`), with the normal
     Fight and Run buttons and specialty abilities. Every round is a POST on the forest's own route.
  3. The forest turn the original spent when the fight began is spent when the fight is stored (never below 0).
  4. A win or a loss is settled by the forest (`forestvictory()` / `forestdefeat()`). The guard carries 0 gold and 0
     experience (the original paid no experience); the `battle-victory` hook, only for this fight, prints the
     original's victory text and pays the original's 90 to level x 100 gold. The forest's page then adds "You have
     slain Tax Office Guard!" and "You receive 0 total experience!".
  5. A flawless win gives no extra turn (the original gave none): the fight carries the forest's `denyflawless` text.
     The forest's random gem on a win is suppressed through `alter-gemchance` (1 in 2147483647).
  6. The original's death text is the guard's win line, shown by the forest's defeat page.
  7. The guard's `creatureid` is 2147483647 (no creatures-table row); its card shows the humanoid portrait
     (`creatureportrait`).
  8. New hooks: `battle-victory`, `battle-defeat`, `alter-gemchance`, `creatureportrait`; the `newday` hook also
     clears a fight mark left by a fight that ended another way (Run), unless that fight is still stored.
- **Safe without townfinance and cities** (neither is part of Resurrection). 1.1.2 read the cities `homecity` pref and
  the townfinance `hightaxtown`/`notaxtown` settings unconditionally: without those modules both sides were empty and
  compared equal, so every player got both town messages. The town rules now apply only while `cities` and
  `townfinance` are active and the town matches; the treasury (`totalcash`) is read and written only while
  `townfinance` is active, and the tax rules parchment shows the town lines only then.
- `$notax==1` was a comparison (the town exemption never worked; doc's Notes); now an assignment.
- `$taxloss`, `$taxrebate`, `$notax` and the snoop step's `$continue` were unset on some paths and then read (fatal
  notices on Resurrection); they now start at 0.
- The tax-avoidance check read `goldinhand`, which is not an account field (a fatal notice on Resurrection); it reads
  it with a default of 0, which keeps 1.1.2's result: anyone holding more than 1000 gold at new day is flagged.
- The first event page's "Return to the Forest" link was `forest.php?op==leave`, which matched no step (doc's Notes);
  it is now `op=leave`.
- The tax record read `taxpaid` as a module setting, so it always showed a blank amount (doc's Notes); it now reads
  the player's preference.
- "He takes 10% of your gold!" printed nothing in 1.1.2 (the bare `%` broke its format); the `%` is now escaped.
- Hitpoints (halved when chased off), the bank after confiscation and every tax amount are whole numbers; turns never
  go below 0; settings are cast to numbers.
- `debuglog()` was given the amount as its second argument (the target player); the amount is now in the message.
- The `validatesettings` hook (which refused a tax-free amount above the low-rate limit, and that above the gold limit)
  no longer fires on Resurrection and is no longer registered.

## Limits on Resurrection
- **No settings check.** Resurrection's settings editor checks only types, so nothing stops a tax-free amount above
  the low-rate limit or a low-rate limit above the gold limit. Keep `taxfree` < `highlow` < `highestgold` yourself.
- **The player can now flee the guard.** The forest's fight always offers Run (1 in 3 succeeds); the original had no
  Run. A successful flee ends the fight with no reward or penalty (the turn is already spent).
- **Losing to the guard is death.** The original's text said "you are dead! ... Your soul drifts to the shades" but only
  took the gold, leaving the player alive (doc's Notes). The forest's defeat now kills: all gold lost (as before), plus
  the forest's experience loss (`forestexploss`, 10% by default) and the forest's news line, and the Shades.
- The original's "Return to the News" link after a loss is the forest's death navigation.
- The win page reads as a forest win ("You have slain Tax Office Guard!", "You receive 0 total experience!").
- The cities and townfinance integrations do nothing on Resurrection, which has neither module.
- As in the original: the event fires at chance 100 even with `taxon` off; with redistribution on, balances between
  `highlow` and `highestgold` pay no tax and the recorded tax above the limit is the player's whole wealth (doc's Notes).
- Another module's `alter-gemchance` hook that runs after this one could change the gem chance back.

## Original
The unconverted module and its documentation: [`classic-lotgd/taxation.php`](../../classic-lotgd/taxation.php),
[`classic-lotgd/lib/taxation_event.php`](../../classic-lotgd/lib/taxation_event.php),
[`classic-lotgd/lib/taxation.php`](../../classic-lotgd/lib/taxation.php),
[`docs/modules/taxation.md`](../../docs/modules/taxation.md).
