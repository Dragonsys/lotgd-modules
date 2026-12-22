# The Twin Rats

`twinrats.php` · **Category:** Forest Specials · **Version:** 1.0.2 · **Author:** Eric Baugh

**Status:** ✨ New for Resurrection Enhanced

Needs Resurrection Enhanced 1.8.0 or later. It replaces the old Lady Erwin (`ladyerwin`) and Mr. Black (`mrblack`) modules, which are not converted.

Download: <https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/twinrats/twinrats.zip>

## What it does
This forest special event has two faces, linked by what the player did to the first. Pearl, a small white rat, sits by the path.
Soot, her twin, a great black rat, comes by later and answers to how she was treated.

- **The white rat (Pearl):** the page shows her and up to five buttons.
  - "Pet her": she climbs into the player's hand and goes.
  - "Buy her a meal (N gold)": costs the setting `feedgold`. It is offered only to a player who has the gold, and not at all
    while `feedgold` is 0.
  - "Share your ration (N forest fights)": costs the setting `feedturns` forest fights. It is offered only to a player who has
    them, and not at all while `feedturns` is 0.
  - "Kick her": she is thrown against the oak and runs. A line goes into the daily news (setting `news`).
  - "Walk away": nothing happens.

  What the player did is kept in the player preference `treat`: `petted`, `fed` (a meal or a ration), `kicked`, `walked` or, once Soot is beaten, `settled`.
  The white rat is only met once between two dragon kills.
- **The black rat (Soot)** answers to the memory. Every player can meet him, and what he does depends on `treat`:

  | The player | What Soot does |
  |---|---|
  | never met the white rat | looks the player over for a long time and leaves; nothing changes |
  | walked away from her | stands aside to let the player by; nothing changes |
  | petted her | one reward, picked at random: gold (the player's level times `rewardgold`), a gem, or a blessing |
  | fed her | the blessing and one more gift, gold or a gem |
  | kicked her | hunts the player (see below) |

  The blessing is a buff, "Soot's Blessing": `blessbonus` percent more attack and defense for `blessrounds` rounds of fighting.
  A reward the settings switch off (`rewardgold` 0, or `blessrounds` or `blessbonus` 0) is not picked.
- **The hunt:** the page shows Soot barring the track and two buttons.
  - "Stand and fight": a forest fight with Soot is stored in the player's account, in the game's own forest fight format
    (type `forest`). The page then offers the game's fight page, `forest.php?op=fight`, which runs the fight, with its
    rewards and its losses, as for any forest fight.
    - Soot starts from a forest creature of the player's level (with the game's own buff for dragon kills) and moves a
      share of the way up to the creature of the next level in attack, defense and hitpoints. He has some more hitpoints
      on top, his own name and words, and no gold. The setting `sootstrength` scales that extra: at 100 percent a player
      whose weapon and armor are fit for their level wins about four fights in five, at 50 percent more, at 200
      percent far fewer.
    - The fight page shows him with his own picture (`assets/twinrats/soot.webp`) on a game that supports pictures for a
      module's foes (game issue #212; the module's `creatureportrait` hook names it in the `src` key), and with the
      game's beast picture otherwise. It never shows the picture of the creature his strength was taken from (his fight
      carries an ID that no creature of the game has).
    - When the game has no forest creature to take the strength from, he curses the player instead. Beating him settles
      the grudge (see below).
  - "Run for it": with the chance `escapechance` the player gets away. Otherwise Soot catches the player and lays "Soot's
    Curse" on them: a buff that takes `cursepenalty` percent off attack and defense for `curserounds` rounds of
    fighting. With `curserounds` or `cursepenalty` 0 there is no curse, and Soot only knocks the player down.

  Soot hunts a player at most once a day (the preference `hunted` is cleared by the new day), and he keeps coming back
  every day until the dragon kill, unless the player beats him. The module's `battle-victory` hook knows Soot's fight (it
  is marked in the stored fight) and, when the player wins, sets `treat` to `settled`. The grudge is then over, and
  neither rat has anything more to do with the player until the next dragon kill. Losing the fight, or leaving it,
  settles nothing. A line goes into the daily news when the fight starts and when the curse falls.
- **How long they remember:** until the player's next dragon kill. The hook `dragonkill` clears `treat`, the black rat's answer
  (`soot`) and the day's mark (`hunted`), so the white rat can be met again and any grudge is gone, settled or not.
- **Who is drawn:** the module's one forest event is drawn for a player when at least one rat has something to do with them: the
  white rat while the player has not met her since the last dragon kill, the black rat while he has an answer to give (or, for a
  player who kicked her, while he has not hunted today). The event is then Pearl or Soot by their chances; see "The chance".
- **Banner:** the event page shows a banner (`assets/twinrats/scene.webp`) when the picture is there; the module works without it.
- **F.A.Q.:** its own page in the game's F.A.Q., `petition.php?op=faqmodules&module=twinrats`, titled "The Twin Rats: Frequently
  Asked Questions", with four questions: who the rats are, what the black rat does, what feeding the white rat costs (the answer
  follows the settings) and how long they remember.

## Pages
The module has no page of its own. The event runs under the forest (`forest.php`), and the fight with Soot under the forest's own
fight page. There is no travel event: a fight with Soot is a forest fight, and the module is for the forest only.

## Design
### The chance
The game takes only a plain number as an event chance, so the module registers its one forest event with the chance 10,
which just marks it. On every draw its `collect-events` hook sets the event's chance to the two rats' chances added up
(the settings `whitechance` and `blackchance`, at most 100), counting a rat only while it has something to do with the
player. When neither has, the event gets 0 and never takes the place of another event. The hook then shares the draw
out among the events again, as the game does. The chance is a weight among the special events of the forest: `100` is
about as likely as most of the others, and `0` turns the rat off. Once the event is drawn, the page chooses between the
rats by the same two numbers.

### Safe against repeated and forged requests
- The event runs only while the game has it open for the player (`specialinc`, set when a search draws it), so a request
  sent with no event open does nothing.
- The pages that offer a choice (Pearl's, and Soot's hunt) change nothing, and a GET of a choice's address shows the
  offer again.
- The choices are POST forms with the game's form token and a one-use action token of their own
  (`resurrection_consume_action`). The action token is tied to the player, the choice, the address the event runs under,
  the rat and what the rats remember now (`treat`, `soot` and `hunted`). A form for one choice therefore cannot carry
  out another, a form is refused when it is sent a second time, and a form is refused when the memory changed after it
  was shown. A refused request changes nothing and ends on the game's refusal page, with a way back.
- Every change happens in the game's player mutation (`resurrection_player_mutation`), one transaction that locks the
  account and refuses to go on if the account changed since the page loaded (two clicks at once). It checks everything
  again (the white rat not met yet, the gold or forest fights a meal costs, the hunt still on) before it writes the
  payment, the memory, the buff or the stored fight, and the cleared event state together.
- Soot's answer to a player who was not unkind has no choice to make, so it needs no form. The event is closed before
  it runs, the answer is recorded in the same transaction as the reward, and the black rat gives each answer once until
  what the player did changes, so a reload or a second request has nothing to repeat.

## Installing on Resurrection
1. Unzip `twinrats.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `twinrats.php` in `modules/`, `lib/twinrats.php` in `modules/lib/`, its `LICENSE` in `assets/twinrats/` and this README
   in `docs/twinrats/README.md`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `twinrats` is on the game's compatible
   module list once it has been tested, and the Modules page installs it only while each of its PHP files is the tested one
   (line ends aside). On Resurrection itself, which installs only its bundled modules, add `'twinrats'` to
   `resurrection_bundled_modules()` and `'twinrats' => '1.0.2'` to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php` instead.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

I used the game's `collect-events` hook for the chance, `newday` and `dragonkill` for the memory, `battle-victory` to settle the grudge when Soot is beaten, `creatureportrait` for his picture, and `scene` for the banner.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| whitechance | How likely the white rat is among the forest's special events (0 turns her off; 100 is about as likely as most of the others) | int 0 to 100 | 25 |
| blackchance | How likely the black rat is among the forest's special events (0 turns him off) | int 0 to 100 | 25 |
| feedgold | Gold it costs to buy the white rat a meal (0 takes this choice away) | int 0 to 10000 | 10 |
| feedturns | Forest fights it costs to share your own ration with the white rat (0 takes this choice away) | int 0 to 5 | 1 |
| rewardgold | Gold in his gift per level of the player (0 for no gold) | int 0 to 500 | 25 |
| blessrounds | Rounds of fighting his blessing lasts (0 for no blessing) | int 0 to 500 | 30 |
| blessbonus | Percent his blessing adds to attack and defense | int 0 to 100 | 10 |
| escapechance | Chance in percent that a player who runs from him gets away (0 for never) | int 0 to 100 | 50 |
| curserounds | Rounds of fighting his curse lasts (0 for no curse) | int 0 to 500 | 30 |
| cursepenalty | Percent his curse takes off attack and defense | int 0 to 90 | 15 |
| sootstrength | How hard Soot fights in percent (100 is meant to be a fair fight; 50 is easier and 200 much harder) | int 50 to 200 | 100 |
| news | Add a line to the daily news when a rat is kicked and when the black rat blesses or curses or fights a player | bool | on |

## Player preferences
All three are view only and kept by the module.

| Preference | Description |
|---|---|
| treat | How the player treated the white rat since the last dragon kill: `petted`, `fed`, `walked`, `kicked` or `settled` (the player kicked her and then beat Soot); empty when not met |
| soot | What the black rat last answered to: `none` (the player had not met the white rat) or a treatment; empty when he has not met the player since the last dragon kill |
| hunted | `1` when the black rat hunted the player today; cleared by the new day |

## Tables
None. The module keeps what the rats remember in the game's player preferences, and the rat of an open event in the player's
`specialmisc` (`twinrats:white` or `twinrats:black`) while the event is open. Uninstalling the module removes the settings and the
preferences with it.

## Changes in 1.0.2
- I cleaned up the wording of the setting descriptions and the code comments. Nothing else changed.

## Changes in 1.0.1
- The settings page no longer fails with "Invalid or stale settings." Two settings and one preference had commas in their texts, and the game reads a comma in the text as the start of its type. I removed the commas from the texts of `sootstrength`, `news` and the preference `treat`. The settings, their limits and their defaults are unchanged, and nothing needs to be reinstalled.

## Limits on Resurrection
- Forest only. The module has no event on the roads between villages.
- The fight with Soot is an ordinary forest fight: the game's fight page runs it, and its victory and defeat follow the forest's
  rules (experience, the loss of gold and experience when the player dies). Winning the fight settles the grudge until
  the dragon kill. Losing it, or running from it on the fight page, does not: he hunts again the next day.
- The black rat's blessing and curse are buffs of the game's own buff list, so a new day's buff clearing, a dragon kill or
  another module's buff removal ends them as it ends any buff.
- The module needs nothing else.

## Credits
The idea comes from the Lady Erwin - The White Rat module (`ladyerwin`, version 1.06) and the Mr. Black - The Black Rat module
(`mrblack`, version 1.0), both by Oliver Brendel: a pair of linked forest events about a white rat and a black rat. This is a new
module, not a conversion: I wrote it from a short description alone, and no code, text, name or template of the originals is used.

## License
My own work, released under the Creative Commons Attribution-NonCommercial-ShareAlike 4.0 International license
([legal code](https://creativecommons.org/licenses/by-nc-sa/4.0/legalcode)), as stated in [LICENSE](../../LICENSE). If you share
or change it, keep its credits, do not use it for commercial gain, and share your version under the same license. The banner
picture (`assets/twinrats/scene.webp`) and Soot's portrait (`assets/twinrats/soot.webp`) are generated by Dragonsys and licensed
CC BY-SA 4.0; see `assets/twinrats/LICENSE`.
