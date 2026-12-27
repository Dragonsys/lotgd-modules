# Taproom Tales

`taproomtales.php` · **Category:** Inn · **Version:** 1.0.0 · **Author:** Eric Baugh

**Status:** ✨ New for Resurrection Enhanced

Replaces `innchat` (by JT Traub) and `backdoor` (by Robert), two small inn modules: more things for the patrons to chatter about, and a back door with a random scene behind it. Taproom Tales is a clean-room rewrite that merges both. I wrote it from a description of what the old modules do, and no code and no text is taken from them. Every topic and every scene is new.

Download: <https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/taproomtales/taproomtales.zip>

## What it does
Two small things for the inn, both only for flavour. It is not a quest and needs no other module.

**Gossip.** When a player sits down to listen, the inn says "You can't quite make out what he is saying, but it's something about ...". Taproom Tales adds about two dozen new things for him to be saying. Most are fixed and a bit silly: whether the Green Dragon has a sweet tooth, the price of ale going up again, who keeps leaving the stable door open, a bard who only knows half a song. A few are made fresh each time from the game:
- the name of the village;
- the name of one of the training masters;
- today's weather, when the Weather module is on and has a weather for the day;
- the name of another player, in one of three friendly sentences. The player who is listening is never the one talked about, and the setting `playertopic` turns this topic off.

The names come from one lookup that is kept in a module setting for 15 minutes, so a busy inn does not ask the database every time. It keeps a handful of players and masters and picks among them. A dragon kill or a name change empties it, so a name that is gone or changed is not heard for long.

**The back door.** The inn gets the link "Step out the back door" under "Things to do". It opens a page about the door, with a button that steps outside. Every step shows one scene out of sixteen, and the page offers the button again as "Open the door again", and a way back to the inn. Twelve of the scenes are only to look at: the cook tipping out the peelings, a man asleep in the rain barrel, a stray dog that wants your bread, stars over the rooftops, rain in the yard, a cat on the woodpile, and so on. Four change something small:
- a coin in the cobbles gives `coingold` gold (1 by default);
- a slip in the mud costs a charm point, never below 0;
- the cook's leftover pie heals `piehp` percent of the player's maximum hit points (10 by default), never above the maximum;
- a rat bites the ankle and costs a forest fight, when the player has one.

A scene only counts as having changed something if it really did: at 0 charm, with full hit points, with no forest fights left or with a coin worth nothing, the scene reads differently and costs nothing against the day's allowance. Each player can have `dailyeffects` scenes that change something a day (3 by default). When they are used up, only the scenes that are only to look at come up, until the new day clears the count.

Rolling a scene is a POST with the game's one-use token, so a reload of the page, or a link pressed twice, never pays or takes a second time.

If `scene.webp` is in `assets/taproomtales/`, it is shown above the text of the back-door pages and nowhere else. The module works without it.

## Installing on Resurrection
Needs Resurrection Enhanced 1.8.0 or later.

1. Unzip `taproomtales.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `taproomtales.php` in `modules/`, its banner and `LICENSE` in `assets/taproomtales/` and this README in
   `docs/taproomtales/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `taproomtales` is on the game's compatible module list once it has been tested, and the Modules page installs it only while each of its PHP files is the tested one (line ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection itself, which installs only its bundled modules, add `'taproomtales'` to `resurrection_bundled_modules()` and `'taproomtales' => '1.0.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module and activate it.

If `innchat` or `backdoor` is installed, turn it off first, or the inn shows both sets of topics and two back doors.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| playertopic | Let the patrons gossip about a random other player now and then | bool | on |
| namecache | The names the gossip uses, filled in by the module and renewed every 15 minutes (view only) | text | empty |
| coingold | Gold in a coin found in the yard | 0 to 1000 | 1 |
| piehp | Percent of maximum hit points that a leftover pie heals | 0 to 100 | 10 |
| dailyeffects | Scenes that change something, for each player each day (0 for none) | 0 to 50 | 3 |

## Preferences
Kept by the module (administrators can see them on the Accounts page).

| Preference | Description |
|---|---|
| effects | Back-door scenes that changed something today, cleared at the new day |

## Limits
- The back door changes only gold, one charm point, hit points and one forest fight, and only by the amounts above. It never kills, never takes gold and never touches gems or experience.
- The names come from players that are not locked. The player who is listening is left out of the pick.
- With the Weather module off, or with no weather set, the weather topic is simply not there.
- The module does nothing at a dragon kill except empty the kept names; the game keeps the player's progress.

## Credits
Taproom Tales is a clean-room rewrite. Its starting ideas, extra topics for the inn's chatter, with a random player or master, and a back door in the inn with small random scenes, come from `innchat` by JT Traub and `backdoor` by Robert. No code or text from them is used.

## License
My own work, released under the Creative Commons Attribution-NonCommercial-ShareAlike 4.0 International license ([legal code](https://creativecommons.org/licenses/by-nc-sa/4.0/legalcode)), as stated in [LICENSE](../../LICENSE). If you share or change it, keep its credits, do not use it for commercial gain, and share your version under the same license. The banner picture (`assets/taproomtales/scene.webp`) was generated by Dragonsys and is licensed CC BY-SA 4.0; see `assets/taproomtales/LICENSE`.
