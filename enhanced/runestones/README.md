# The Rune Stones

`runestones.php` · **Category:** Forest Specials · **Version:** 1.0.2 · **Author:** Eric Baugh

**Status:** ✨ New for Resurrection Enhanced

Needs Resurrection Enhanced 1.8.0 or later. It replaces the old Aris' Stones module (`aris_stones`) and its Hall of Fame add-on (`stones_hof`), which are not converted.

Download: <https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/runestones/runestones.zip>

## What it does
Twenty unique rune stones lie in a spring that players find as a forest and travel special event. A player holds one stone at a
time and gets a small gift from it on every new day. Two of the stones are cursed and cost their holder something instead. A Hall
of Fame page lists all twenty stones and who holds each. Players never see a stone's name or what it does before they take it.

- **Finding the spring:** a forest event and a road event (the Villages module's `travel` event). By default a player can
  find the spring once in a new day (the setting `perday`). The spring shows one stone, drawn at random from the stones
  the player does not hold, and every stone looks the same there: "a smooth grey stone with a rune cut into it", with no
  name and no look of its own. The stone is chosen when the page is first shown and kept while the event is open (in the
  player's `specialmisc`, as `runestones:<number>`), so reloading the page does not change it.
- **A stone nobody holds:** the page shows the shared description, and the player can take it or put it back. A player can hold only
  one stone. If they already hold another, the page says that taking this one puts the old one back and that they would be swapping
  blind. Only after taking it do they see the stone's name, what it looks like and what it does, with the amounts worked out for
  their level and the strength settings.
- **A stone somebody holds:** the page says whose it is (a mark on its back) and ends the event, without naming the stone. A stone
  cannot be taken from its holder.
- **The daily gift:** on every new day the stone's holder gets its bonus, with a line on the new day page. The settings
  `giftstrength` and `cursestrength` scale the amounts (gold, experience, hitpoints, buff strength, extra fights) in
  percent, from 0 to 300 with 100 as normal. An amount that rounds to nothing gives nothing that day. The chance of a
  gift ("one new day in four") is not scaled, only the amount. Ramius's early resurrection is not a new day.
- **Cursed stones:** two of the twenty cost their holder something every new day. A cursed stone cannot be put down or
  swapped for another stone. The curse ends in one of two ways: it wears off after a number of new days (setting
  `cursedays`, 5 by default), or the holder finds the spring again and casts the stone back for gold (the setting
  `curseprice` per level, 25 by default). The spring does not say which stones are cursed, so nobody can tell the two
  cursed stones from the rest until one has been picked up. The setting `warncursed` makes the spring warn a finder,
  before they take a stone, when it is cursed.
- **Stones coming back:** a stone goes back to the spring when its holder is deleted, when its holder hasn't played for `idledays`
  days (30 by default, 0 for never), when its holder kills the Green Dragon (setting `dkreturn`, on by default), when a cursed
  stone's curse ends or is paid off, and at a game reset. A stone held by an account that no longer exists also goes back.
- **Hall of Fame:** the page `runmodule.php?module=runestones`, linked as "The Rune Stones" under Warrior Rankings on the Hall of
  Fame. It lists all twenty stones and who holds each ("In the spring" when nobody does). The page never shows what a stone does, held or
  not, whatever `warncursed` says. The player's own row is marked.
- **Elsewhere:** the stone a player holds shows in the character panel (Equipment Info, "Rune Stone") and in the player's bio. With
  the setting `news` on, the daily news says when a stone is taken and when a cursed stone is cast back.
- **F.A.Q.:** its own page in the game's F.A.Q., `petition.php?op=faqmodules&module=runestones`, titled "The Rune Stones: Frequently
  Asked Questions", with four questions. The answers follow the settings and don't name a stone or say what any of them does.
- **Banner:** the spring's page and the Hall of Fame page show a banner (`assets/runestones/scene.webp`) when the picture is there;
  the module works without it.

## The stones
This table is for admins: the game never says which stones are cursed. The numbers are for a player of level 10 where a level
matters, and "one new day in N" means a draw on each new day.

| # | Stone | Daily gift |
|---|---|---|
| 1 | Rune of the Oak | One more forest fight |
| 2 | Rune of the Hawk | One more player fight |
| 3 | Rune of the Coin | Gold: 20, and 5 more per level (70) |
| 4 | Rune of the Glint | One new day in 8, a gem |
| 5 | Rune of the Rose | One new day in 4, a point of charm |
| 6 | Rune of the Scholar | Experience: 5, and 5 more per level (55) |
| 7 | Rune of the Boar | A buff for the day's fights: attack 5% higher |
| 8 | Rune of the Tortoise | A buff: defense 5% higher |
| 9 | Rune of the Wolf | A buff: attack and defense 3% higher |
| 10 | Rune of the Moss | A buff: heal 2 hitpoints in every round |
| 11 | Rune of the Bear | A tenth more hitpoints than the maximum, for the day |
| 12 | Rune of the Raven | A buff: enemies' blows 5% weaker |
| 13 | Rune of the Ember | A buff: a damage shield, a tenth of the damage taken goes back at the enemy |
| 14 | Rune of the Dawn | 2 more hitpoints per level, for the day (20) |
| 15 | Rune of the Tide | One new day in 2, 10 gold per level (100) |
| 16 | Rune of the Lantern | One new day in 2, one more forest fight |
| 17 | Rune of the Hearth | A buff: heal 3 hitpoints in each of the first 10 rounds |
| 18 | Rune of the Gale | One new day in 3, two more forest fights |
| 19 | Rune of the Willow (cursed) | One forest fight fewer (never below 0) |
| 20 | Rune of the Thistle (cursed) | A tenth of the hitpoints fewer for the day (at least 1 is left) |

The buffs are one buff, named `runestone`, which lasts for the day's fights (200 rounds, 10 for the Hearth) and ends at the next
new day or when the stone is put back. Extra hitpoints and fights are for the day only. The stones' names, descriptions and
numbers are the module's own. The amounts in this table are the normal ones (100%); `giftstrength` and `cursestrength` scale them.

## Who holds which stone
The holder of each stone is kept in the game's object preferences of the module: the object type `stones`, one row per stone
(number 1 to 20) with the setting `owner`, which holds the account ID of the holder, or 0 while the stone lies in the spring. No
table is needed, and the game's daily clean-up of module settings does not touch object preferences. The rows are added when the
module is installed.

A stone is taken with one conditional statement that changes the row only while its value is still 0, so two players who reach for
the same stone at the same time cannot both get it. A player's own request is serialised by the lock on the account, so a player
cannot end up with two stones.

## Pages
The spring runs under the forest (`forest.php`) and the Villages travel page. The module has one page of its own, the Hall of Fame
list: `runmodule.php?module=runestones`.

## Design
### The chance
The game takes a plain number and nothing else as an event chance. The module therefore registers the spring's forest
and road events with the stand-in chances 10 and 20, only to tell them apart, and its `collect-events` hook replaces
each one on every draw with `forestchance` or `travelchance`. The hook uses 0 instead when the player has already found
the spring as often as `perday` allows today. It then shares the draw out among the events again, as the game does. The
chance is a weight among the special events of the place: `100` is about as likely as most of the others, and `0` turns
the event off.

### Safe against repeated and forged requests
- The event runs only while the game has it open for the player (`specialinc`, set when a search or a journey draws it).
- The page that shows a stone changes nothing but the open event, and a GET of the take or put-back address shows the
  offer again.
- "Take the stone", "Cast it into the spring" and "Put it back" are POST forms with the game's form token and their own
  one-use action token (`resurrection_consume_action`). The token ties the form to the player, the choice, the address
  the event runs under (forest or road), the stone shown and the stone the player holds. A form for the forest therefore
  does not work on a road, and a form for one choice cannot do another. A form that has been used is refused when it is
  sent again, and so is one whose stone changed after it was shown. A refused request changes nothing and ends on the
  game's refusal page, with a way back.
- The change itself runs in the game's player mutation (`resurrection_player_mutation`), one transaction that locks the
  account and refuses to go on if the account changed since the page loaded (two clicks at once). It checks everything
  again (the player holds the stone he thinks he does, a cursed stone is not swapped, the stone is still in the spring,
  the gold is there) before it writes the stone, the gold and the cleared event state together.

## Installing on Resurrection
1. Unzip `runestones.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `runestones.php` in
   `modules/`, `lib/runestones.php` in `modules/lib/`, its `LICENSE` in `assets/runestones/` and this README in
   `docs/runestones/README.md`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `runestones` is on the game's compatible module
   list once it has been tested, and the Modules page installs it only while each of its PHP files is the tested one (line ends
   aside). On Resurrection itself, which installs only its bundled modules, add `'runestones'` to `resurrection_bundled_modules()`
   and `'runestones' => '1.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

I used the game's `collect-events` hook for the chance, `newday` for the gifts, `delete_character`, `dragonkill`, `game-reset` and
`newday-runonce` for the returns, `footer-hof` for the Hall of Fame link, `charstats` and `biostat` for the stone's name, and
`scene` for the banner.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| forestchance | How likely the spring is among the forest's special events (0 turns it off; 100 is about as likely as most of the others) | int 0 to 100 | 25 |
| travelchance | How likely the spring is among the special events on the roads between villages (0 turns it off) | int 0 to 100 | 25 |
| perday | Times a player can find the spring in one new day (0 for no limit) | int 0 to 20 | 1 |
| idledays | Days a player may stay away before the stone goes back to the spring (0 for never) | int 0 to 3650 | 30 |
| dkreturn | A stone goes back to the spring when its holder kills the Green Dragon | bool | on |
| cursedays | New days a cursed stone stays with its holder before it goes back to the spring (0 for no end) | int 0 to 365 | 5 |
| curseprice | Gold per level to cast a cursed stone back into the spring at once (0 means it cannot be bought off) | int 0 to 10000 | 25 |
| giftstrength | How strong the gifts are in percent (100 is the normal amount; 0 turns the gifts off) | int 0 to 300 | 100 |
| cursestrength | How strong the curses are in percent (100 is the normal amount; 0 turns the curses off) | int 0 to 300 | 100 |
| warncursed | The spring warns a finder before they take a stone that it is cursed | bool | off |
| news | Add a line to the daily news when a stone is taken or a cursed stone is cast back | bool | on |

## Player preferences
| Preference | Description |
|---|---|
| days | New days the player has held the current stone (kept by the module, view only) |
| finds | Times the player has found the spring in this new day (kept by the module, view only) |

## Tables
None. The holders are in the game's object preferences (see "Who holds which stone"), the two counters in the players'
preferences, and the stone shown for an open event in the player's `specialmisc` while the event is open. Uninstalling the module
removes the settings, the preferences and the stone rows with it, and every stone goes back to the spring.

## Changes in 1.0.2
- I cleaned up the wording of the setting descriptions, the F.A.Q. answers and the code comments. Nothing else changed.

## Changes in 1.0.1
- The settings page no longer fails with "Invalid or stale settings." Two settings had commas in their text, and the game reads a comma in a setting as the start of its type. I removed the commas from the texts of `giftstrength` and `cursestrength`. The settings, their limits and their defaults are unchanged, and nothing needs to be reinstalled.

## Limits on Resurrection
- A stone's gift is added at the new day. Hitpoints above the maximum last only for the day, as with other modules that add
  to them.
- Gold, gems, experience and charm that a stone has already given are kept when it goes back.
- The module needs nothing else: without the Villages module there are no travel events, and the forest event works alone.

## Credits
The idea comes from the Aris' Stones module (`aris_stones`, version 1.3.2) by Excalibur, converted by Dragon89, modified by
MarcTheSlayer, and its Aris Stones HoF module (`stones_hof`, version 1.1) by Excalibur, converted by Dragon89: twenty unique
stones found at a spring, each held by one player at a time, with a Hall of Fame page for them. This is a new module, not a
conversion. I wrote it from that description alone, and nothing from the originals' code, text, names or numbers is used.

## License
My own work, released under the Creative Commons Attribution-NonCommercial-ShareAlike 4.0 International license
([legal code](https://creativecommons.org/licenses/by-nc-sa/4.0/legalcode)), as stated in [LICENSE](../../LICENSE). If you share
or change it, keep its credits, do not use it for commercial gain, and share your version under the same license. The banner
picture (`assets/runestones/scene.webp`) is generated by Dragonsys and licensed CC BY-SA 4.0; see
`assets/runestones/LICENSE`.
