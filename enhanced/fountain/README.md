# The Wishing Fountain

`fountain.php` · **Category:** Forest Specials · **Version:** 1.0.2 · **Author:** Eric Baugh

**Status:** ✨ New for Resurrection Enhanced

Needs Resurrection Enhanced 1.8.0 or later. It replaces the old Wishingwell (`wishingwell`) and Well of Enutorf (`wellenutorf`) modules, which are not converted.

Download: <https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/fountain/fountain.zip>

## What it does
This is a forest and travel special event. The player finds an old wishing fountain and may make a wish: for power, speed,
experience or wealth. The staff set the time between wishes in game days (the setting `waitdays`, one wish per game day by
default). A wish can go well or badly, and what it gives or takes grows with the player's level. Before wishing
the player may throw in one, two or three gems to improve the odds. More gems mean better odds, and no number of gems makes a
result certain.

- **Game days between wishes:** the setting `waitdays` (1 to 30, default 1) is the time between wishes in game days. The module
  keeps a player preference `wait`, the new game days the player still has to wait. A wish sets it to `waitdays` and every
  new day counts it down by one (a resurrection by Ramius is no new day). The player can wish again when it reaches 0. With 1
  the wish is once per game day. With 3, a player who wishes cannot wish on the next two new days and may wish again on the
  third. While the count is above 0 the fountain also leaves the event draw for that player, so it never takes
  the place of another event. The quiet scene (the water lies still, "Come back after your next new day" or "Come back in N
  game days") is a fallback for an event that was drawn before the wish or a page that is reloaded. A change of `waitdays`
  counts from the next wish; a count already running is not changed.
- **The offer:** the page describes the fountain and has a link for each wish (Power, Speed, Experience, Wealth) and one to
  walk on. Walking on costs nothing and does not use the wish.
- **The gems page:** after the wish is picked, the page shows one button per number of gems the player can pay: none, 1,
  2 or 3 (never more than the player carries). The buttons' hotkeys are the numbers 0, 1, 2 and 3. A wish with no gem has the
  worst odds. The gems are always spent, whatever the result.
- **The result:** each wish has four results: great, good, neutral and bad. The chances depend on the gems (see the table).
  The result is drawn with the game's random numbers when the wish is made.
- **Where it happens:** the forest, and the Villages module's roads (the `travel` event). Each has its own chance setting.
- **News:** with the setting `news` on, a wish granted in full (a great result) puts a line into the daily news.
- **F.A.Q.:** its own page in the game's F.A.Q., `petition.php?op=faqmodules&module=fountain`, titled "The Wishing Fountain:
  Frequently Asked Questions", with three questions: what the fountain is, what a player can wish for and whether gems help.
  The answer about gems follows the setting `gemshift`.
- **Banner:** the event page shows a banner (`assets/fountain/scene.webp`) when the picture is there; the module works
  without it.

## The wishes
A level here is the player's level, kept between 1 and 15. The experience unit is 15 + 10 × level (25 at level 1, 165 at
level 15). The gold unit is 25 + 20 × level (45 at level 1, 325 at level 15).

| Wish | Great | Good | Neutral | Bad |
|---|---|---|---|---|
| Power | A buff of 1.25 attack and 1.15 defence for 30 + 3 × level fight rounds | 1.12 attack and 1.05 defence for 20 + 2 × level rounds | Nothing | 0.9 attack and 0.9 defence for 15 + level rounds |
| Speed | 2 more forest fights | 1 more forest fight | Nothing | 1 forest fight fewer (none if the player has none) |
| Experience | 3 experience units | 1 unit | Nothing | Loses 1 unit (never more than the player has) |
| Wealth | 4 gold units, and one time in five a lucky coin worth a gem | 1 gold unit | Nothing | Loses 1 gold unit (never more than the gold carried) |

The buffs are the game's own (name, rounds, attack and defence), in the schema `module-fountain`. They count in forest fights
only (not in duels), and a new day clears them. A bad result never takes gold from the bank,
gems the player carries or hitpoints.

## The odds
In percent, at the default gem shift of 8:

| Gems thrown | Great | Good | Neutral | Bad |
|---|---|---|---|---|
| 0 | 3 | 27 | 35 | 35 |
| 1 | 6 | 36 | 31 | 27 |
| 2 | 9 | 45 | 27 | 19 |
| 3 | 12 | 54 | 23 | 11 |

The setting `gemshift` (0 to 15, default 8) is how many percentage points each gem takes from a bad result (a bad result never
falls below 3 percent). Each gem also takes half as many points from the neutral results (never below 10 percent), and a
quarter of everything taken goes to a great result, the rest to a good one. With a shift of 0 gems make no difference.

## Pages
The module has no page of its own. The event runs under the forest (`forest.php`) and the Villages travel page.

## Design
### The chance
The game accepts only a plain number as an event chance, so the module registers its forest and travel events with 10
and 20, numbers that only tell the two apart. On every draw its `collect-events` hook swaps in the value of the setting
`forestchance` or `travelchance`, then shares the draw out among the events again, as the game does. The chance is a
weight among the place's special events: `100` is about as likely as most of the others and `0` turns the event off. A
player who still has to wait for the next wish gets `0`, and the quiet scene stays as a fallback.

### Safe against repeated and forged requests
- The event runs only while the game has it open for the player (`specialinc`, set when a search or a journey draws
  it), so a request sent with no event open does nothing.
- The offer and the gems page change nothing. Asking for the address of a wish with a plain GET just shows the gems
  page again.
- Each way to wish (a wish and a number of gems) is a POST form with the game's form token and a one-use action token
  of its own (`resurrection_consume_action`). That token is tied to the player, the choice, the address the event runs
  under (forest or road) and the gems the player carries. So a form for the forest fails on a road, a form for one
  choice cannot carry out another, and a form is refused if it is sent twice or if the player's gems changed after it
  was shown. A refused request changes nothing and ends on the game's refusal page, with a way back.
- The wish itself runs in the game's player mutation (`resurrection_player_mutation`), one transaction that locks the
  account and stops if the account changed since the page loaded (two clicks at once). It reads the days to wait from
  the database again, so two forms of the same page cannot both wish, checks that the player carries the gems, and
  writes the gems, the result, the buff and the preference together.

## Installing on Resurrection
1. Unzip `fountain.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `fountain.php` in `modules/`, `lib/fountain.php` in `modules/lib/`, its `LICENSE` in `assets/fountain/` and this README
   in `docs/fountain/README.md`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `fountain` is on the game's compatible
   module list once it has been tested, and the Modules page installs it only while each of its PHP files is the tested one
   (line ends aside). On Resurrection itself, which installs only its bundled modules, add `'fountain'` to
   `resurrection_bundled_modules()` and `'fountain' => '1.0.2'` to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php` instead.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

I used the game's `collect-events` hook for the chance, `newday` for the daily wish, `scene` for the banner and `faq-entries`
for the F.A.Q.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| forestchance | Chance of the fountain among the forest's special events (0 turns it off; 100 makes it as likely as most other events) | int 0 to 100 | 25 |
| travelchance | Chance of the fountain among the special events on the roads between villages (0 turns it off) | int 0 to 100 | 25 |
| waitdays | Game days between wishes (1 means one wish per game day; after a wish the player must wait this many new game days before wishing again) | range 1 to 30 | 1 |
| gemshift | Percentage points each gem thrown in moves from a bad result to a good one (0 makes gems useless) | int 0 to 15 | 8 |
| news | Add a line to the daily news when a wish is granted in full | bool | on |

## Player preferences
| Preference | Description |
|---|---|
| wait | The new game days the player must still wait before the next wish. A wish sets it to `waitdays`, every new day counts it down by one. Staff can set it to 0 in the user editor to give a player another wish. |

## Changes in 1.0.2
- I went through the module's wording and cleaned up a few stiff setting descriptions and code comments. Nothing else changed, so there is nothing to reinstall.

## Changes in 1.0.1
- The user editor no longer fails with "Invalid or stale settings." The text of the preference `wait` contained a comma, which the game reads as the start of the preference's type. I removed the comma. The preference and its default are unchanged, and nothing needs to be reinstalled.

## Tables
None. The module keeps the days to wait in a preference of the player. Uninstalling the module removes the settings and the
preference with it.

## Limits on Resurrection
- The time between wishes is counted in game days, not real days: the count goes down when the player takes the new day.
- The lucky coin of a great wish for wealth is a single gem, and it comes one time in five. A great result is rare (3 to 12
  percent), so the fountain is no source of gems.
- The module needs nothing else: without the Villages module there are no travel events, and the forest event works alone.

## Credits
The idea comes from two old modules: Wishingwell by DaFish, updated by Robert (`wishingwell`, version 1.4), and Well of Enutorf
by Enhas (`wellenutorf`, version 1.31). Both are forest specials in which the player finds a well and makes a wish for power,
speed, experience or wealth, or throws gems into it, for a good or a bad result. This is a new module, not a conversion: I wrote
it from that description alone, and no code, text or template of the originals is used.

## License
My own work, released under the Creative Commons Attribution-NonCommercial-ShareAlike 4.0 International license
([legal code](https://creativecommons.org/licenses/by-nc-sa/4.0/legalcode)), as stated in [LICENSE](../../LICENSE). If you share
or change it, keep its credits, do not use it for commercial gain, and share your version under the same license. The banner
picture (`assets/fountain/scene.webp`) is generated by Dragonsys and licensed CC BY-SA 4.0; see
`assets/fountain/LICENSE`.
