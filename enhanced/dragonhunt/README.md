# The Dragon Hunts

`dragonhunt.php` · **Category:** Forest Specials · **Version:** 1.0.1 · **Author:** Eric Baugh

**Status:** ✨ New for Resurrection Enhanced

Needs Resurrection Enhanced 1.8.0 or later.

The module is named `dragonhunt` and shows "The Dragon Hunts" in the game. It replaces the old module `dragonattack`
(The Dragon Attacks), which is in `classic-lotgd/`.

Download: <https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/dragonhunt/dragonhunt.zip>

## What it does
A warrior who stays at level 15 and keeps away from the Green Dragon is warned first and then hunted. The module counts
the new days a player spends at level 15 or more without having faced the dragon. After a grace period it shows signs of
the dragon on the village and forest pages, getting worse from day to day. When the signs are over, a forest or travel
special event lets the dragon swoop down and carry the player to its cave, where the game's own Green Dragon fight begins.

- **Counting:** at each new day, a player at level 15 or more is one day further on (the preference `days`). A player
  below level 15 starts again at 0, so a dragon kill, which sends the player back to level 1, clears it. Ramius's early
  resurrection is not a new day and counts for nothing. The count also goes back to 0 when the player's Green Dragon
  fight starts (the game's `buffdragon` hook, which fires when a player presses "Confront the Green Dragon", or
  "Restart encounter" for a developer) and when the dragon is slain (`dragonkill`). Standing at the cave's entrance or
  running away from it (the game offers that once, from the forest's "Seek Out the Green Dragon") does not stop the
  count, because the player has not faced the dragon. The count never goes above 1,000,000.
- **Stages:** with `gracedays` (3) and `warndays` (5), days 1 to 3 are quiet, days 4 to 8 show the signs (one to five,
  a new one each day) and from day 9 the dragon hunts. When there are more or fewer than five warning days, the five
  steps are spread over them, so the first warning day always shows the first sign and the last one shows the last.
  With one warning day only the first sign is shown. With `warndays` at 0 there are no signs, and the hunt starts on the
  day after the grace days.
- **The signs:** a vast shadow over the forest, scorched fields, rumours in the market, a burned farm, a roar that
  shakes the village. Each step has a paragraph under the village's description and another under the forest's and,
  when `news` is on, a line in the daily news that names the player. Once the signs are over, a last text says that the
  player is hunted. Only the player a sign is about sees it, and only while alive and at level 15 or more.
- **The swoop:** the module registers one special event for the forest and one for the road (the travel event of the
  Villages module). Resurrection accepts only a plain number as an event chance, so both are registered with 100, and
  the game's `collect-events` hook gives them their real share. While a player is hunted, the swoop takes
  `swoopchance` percent (30) of the special events drawn for him, and the other events split the rest in proportion to
  the chances they have then. For any other player, or in any other place, the swoop is taken out and the others are
  shared out as if it did not exist. The hook runs late (priority 90, where the default is 50), so a module that works
  out a share of its own event before it (The Lost Bean, for one) keeps its share in proportion, and the swoop gets
  the percentage from the setting.
- **When the swoop runs:** the swoop is checked again when the event starts, so a state that changed between the draw
  and the event only shows a harmless line. The event does not touch gold, gems, turns or hitpoints. It records the
  swoop (the preference `swoops`, the debug log and, when `news` is on, a news line), tells the player that the dragon
  has carried him to its cave, and offers one link, "Enter the cave", to `dragon.php?nointro=1`, the game's own Green
  Dragon page. The fight belongs to the game: the module neither starts nor ends it.
- **No fleeing:** the game's Green Dragon page has no way out once the player is in the cave. The flight to the inn
  ("Run away like a baby") is offered only to a player who chose "Seek Out the Green Dragon" in the forest, never after
  a swoop, so nothing a swoop does leaves a way to avoid the fight.
- **After a defeat:** pressing "Confront the Green Dragon" starts the fight and counts as facing the dragon, so the
  count goes back to 0. A player who loses (and is dead until the next new day) is therefore not hunted again until
  the grace days and the signs have passed once more, and the swoop is never drawn for a dead player or during a
  fight.
- **F.A.Q.:** the module has its own page in the game's F.A.Q., `petition.php?op=faqmodules&module=dragonhunt`, titled
  "The Dragon Hunts: Frequently Asked Questions". It has five questions: what happens when a player stays at level 15,
  what the signs are, what happens in the swoop, what happens after a defeat and how to stop the hunt. The numbers are
  read from the settings. The questions are not on the shared module page.
- **Safety:** the module has no page and no form of its own. Its only link, "Enter the cave", is a plain link to the
  game's Green Dragon page, where the "Confront the Green Dragon" button is the game's own form with its one-use
  action token and CSRF token (`resurrection_consume_action`, inside `resurrection_player_mutation`). The changes the
  module makes itself, the count at the new day, in the dragon's fight and at the kill, all happen inside the game's
  own player mutations. The swoop's preference and news line are written by the event, which the game's own POST
  drew (the forest search or the journey). No link, GET request or stale form of the module changes anything.

## Pages
The module has no pages of its own. It adds text to the village and forest pages (the hooks `village-desc` and
`forest-desc`), one special event to the forest and the road, and a page in the F.A.Q.

## Design
### Why the count is the module's own
The game's `seendragon` field means "went to seek the dragon today" and is cleared at every new day, so it cannot say that
a player has been avoiding the dragon for days. The module keeps its own count per player, raised at the new day. Facing the
dragon is recognised by the game's `buffdragon` hook, which fires inside the game's own dragon-fight transaction when the
fight starts, never by a plain visit to a page.

### Why the event chance is a share
The game's event chances are normalised against the other events of the same place and are a fixed number. A swoop
that was only one event among the others would be rare, or would show for players who are not hunted. The `collect-events`
hook runs on every draw, so the share is worked out for the player and the place on each one: `swoopchance` for a hunted
player in the forest or on the Villages module's roads, and nothing for everybody else.

### The swoop and the forest search
A forest search that draws the event stores it, commits, and then the page runs it, as the game does for every special
event. The event is shown once: the game clears the stored event before running it. A journey on the Villages module's road
draws the swoop the same way. The cave's page begins with `nointro=1` so the game's own text about creeping in is not shown
to a player who was carried there.

## Installing on Resurrection
1. Unzip `dragonhunt.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `dragonhunt.php` in `modules/`, `lib/dragonhunt.php` in `modules/lib/`, its `LICENSE` and banner in `assets/dragonhunt/`
   and this README in `docs/dragonhunt/README.md`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `dragonhunt` is on the game's compatible
   module list once it has been tested, and the Modules page installs it only while each of its PHP files is the tested one
   (line ends aside). On Resurrection itself, which installs only its bundled modules, add `'dragonhunt'` to
   `resurrection_bundled_modules()` and `'dragonhunt' => '1.0.1'` to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php` instead.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| gracedays | New days at level 15 without facing the dragon before the first sign (0 to 365) | int | 3 |
| warndays | New days the signs last before the hunt begins (0 to 60; 0 is no signs) | int | 5 |
| swoopchance | Percent of the forest's and the road's special events that become the swoop once the signs are over (0 to 100; 0 is never) | int | 30 |
| news | Add a line to the daily news for each sign and for the swoop | bool | on |

## Preferences
| Preference | Description |
|---|---|
| days | New days at level 15 without facing the Green Dragon (view only) |
| swoops | Times the dragon has carried the player off (view only) |

## Hooks
Used: `newday`, `buffdragon`, `dragonkill`, `village-desc`, `forest-desc`, `collect-events`, `scene`, `faq-entries`, and
the event hooks `forest` and `travel`. The module installs and uninstalls cleanly: it has no table of its own, and its
settings and preferences go with it.

## Changes in 1.0.1
- I went through the module's wording and cleaned up a few stiff setting descriptions, code comments and one F.A.Q. sentence. Nothing else changed, so there is nothing to reinstall.

## Limits on Resurrection
- The swoop is drawn on the forest and on the road of the Villages module. Another module's own events (a village event, the
  inn, the graveyard) never draw it.
- It sends a player to the dragon only while the game's special events are drawn. A player who never searches in the forest or
  travels sees the signs but meets no swoop.
- The signs are about level 15, the level from which the game offers the Green Dragon.

## Credits
The idea comes from the old module The Dragon Attacks (`dragonattack`), which pushes players who linger at level 15 into
fighting the Green Dragon. This is a new module, not a conversion: it was written from a description of what that module
does, and no code, text or template of the original is used.

## License
My own work, released under the Creative Commons Attribution-NonCommercial-ShareAlike 4.0 International license
([legal code](https://creativecommons.org/licenses/by-nc-sa/4.0/legalcode)), as stated in [LICENSE](../../LICENSE). If you share
or change it, keep its credits, do not use it for commercial gain, and share your version under the same license. The banner
picture (`assets/dragonhunt/scene.webp`) is generated by Dragonsys and licensed CC BY-SA 4.0; see
`assets/dragonhunt/LICENSE`.
