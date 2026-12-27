# Taproom Tales

`enhanced/taproomtales/taproomtales.php` · **Category:** Inn · **Version:** 1.0.0 · **Author:** Eric Baugh
**Requires:** Legend of the Green Dragon Resurrection Enhanced 1.8.0 or later

> **New for Resurrection Enhanced.** Taproom Tales is a clean-room rewrite of the inn modules `innchat` and `backdoor`, merged into one. I wrote it from a description of what those modules do, without using their code or text. It lives in [enhanced/taproomtales/](../../enhanced/taproomtales/README.md), is tested and listed like a converted module, and installs only from the compatible module list.

## Summary
Inn flavour in two parts. The patrons gossip about two dozen new things, among them the village, a training master, today's weather and now and then another player, and the inn gets a back door to its yard, where one of sixteen small scenes is waiting. Four of the scenes change something small, a few times a day.

## What it does
- **Gossip:** the module adds topics to the inn's "something about ..." chatter through the `innchatter` hook. Twenty-two are fixed and silly (the Green Dragon's sweet tooth, the price of ale, the open stable door, the bard who knows half a song). The others are made when the player listens: the village's name, one master's name, today's weather when the Weather module is on and has one, and the name of another player in one of three friendly sentences. The setting `playertopic` turns the player topic off. The player who is listening is never the one talked about.
- **Name cache:** one lookup of a handful of players and masters is kept in the module setting `namecache` for 15 minutes. A dragon kill or a name change empties it.
- **The back door:** the `inn` hook adds "Step out the back door" under "Things to do". It opens a page with the door and a button. The button, a POST with a one-use token, shows one scene out of sixteen. The page then offers "Open the door again" and the way back to the inn.
- **Scenes that only show something (12):** the cook tipping out the peelings, a man asleep in the rain barrel, a stray dog that wants bread, the stars, rain in the yard, a cat on the woodpile, the washing line, a tower of kegs with a sparrow's nest, the herb pots, a goat on the privy roof, the smell of the baker's loaves, and a bard practising four bars of a song.
- **Scenes that change something (4):** a coin (gold, `coingold`), the mud (a charm point, never below 0), the cook's leftover pie (`piehp` percent of maximum hit points, never above the maximum) and a rat (one forest fight, only when the player has one). A scene that cannot change anything, at 0 charm, with full hit points, with no forest fight left or with a coin worth 0, reads differently and does not count.
- **Daily allowance:** `dailyeffects` scenes a day (3 by default) may change something. After that only the twelve scenes that show something come up. The count is the preference `effects`, which the `newday` hook clears.
- **The banner:** the `scene` hook shows `assets/taproomtales/scene.webp` on the back-door pages only, and only when the file is there.

## Settings
| Setting | Description | Default |
|---|---|---|
| playertopic | Let the patrons gossip about a random other player now and then | on |
| namecache | The names the gossip uses, filled in by the module (view only) | empty |
| coingold | Gold in a coin found in the yard | 1 |
| piehp | Percent of maximum hit points that a leftover pie heals | 10 |
| dailyeffects | Scenes that change something, for each player each day (0 for none) | 3 |

## Player preferences
| Preference | Description |
|---|---|
| effects | Back-door scenes that changed something today, cleared at the new day |

## Hooks
Used: `innchatter`, `inn`, `scene`, `newday`, `dragonkill`, `namechange`.

## Database & files
- No tables. The kept names are in a module setting.
- `modules/taproomtales.php` and the banner `assets/taproomtales/scene.webp`.

## Replaces
- [Additional Inn Chat topics](innchat.md) (`innchat`) by JT Traub, which adds a random player or master and a few set topics to the inn's chatter.
- [Inn Backdoor](backdoor.md) (`backdoor`) by Robert, a link in the inn that opens the back door on one of fifteen small random scenes.

## Credits
Taproom Tales is a clean-room rewrite. Its starting ideas, more topics for the inn's chatter with a random player or master, and a back door in the inn with small random scenes, come from `innchat` by JT Traub and `backdoor` by Robert. No code or text from them is used. The original modules are described on their own pages, [Additional Inn Chat topics](innchat.md) and [Inn Backdoor](backdoor.md).
