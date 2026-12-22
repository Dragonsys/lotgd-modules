# The Twin Rats

`enhanced/twinrats/twinrats.php` · **Category:** Forest Specials · **Version:** 1.0.2 · **Author:** Eric Baugh
**Requires:** Legend of the Green Dragon Resurrection Enhanced 1.8.0 or later

> **New for Resurrection Enhanced.** The Twin Rats is a new module, not a conversion. It takes its idea from the old [Lady Erwin - The White Rat](ladyerwin.md) and [Mr. Black - The Black Rat](mrblack.md) modules, a pair of linked forest events, and I wrote it from a short description alone, without using their code, text or names. It lives in [enhanced/twinrats/](../../enhanced/twinrats/README.md), is tested and listed like a converted module, and installs only from the compatible module list. Its module name is `twinrats`, because `ladyerwin` and `mrblack` belong to the originals.

## Summary
A forest special in two linked parts. A small white rat sits by the path, and the player may pet her, feed her, kick her or walk away. Later her twin, a great black rat, comes by and answers to what the player did: a blessing or a gift for kindness, a long look for indifference, and for cruelty a hunt that ends in a fight or a curse. The rats remember until the player's next dragon kill.

## What it does
- **The white rat (Pearl):** one forest event with up to five buttons: pet her, buy her a meal (costs the setting `feedgold` gold), share your ration (costs `feedturns` forest fights), kick her or walk away. The choice is remembered in the player preference `treat` (`petted`, `fed`, `kicked` or `walked`). She is met once between two dragon kills. Kicking her puts a line in the daily news.
- **The black rat (Soot):** the same event, met later. Every player can meet him, and what he does depends on `treat`.
  - If the player never met the white rat, or walked away, he only looks them over and nothing changes.
  - If the player petted her, he gives one reward at random: gold of the player's level times `rewardgold`, a gem, or a blessing.
  - If the player fed her, he gives the blessing and one more gift.
  - If the player kicked her, he hunts.
  - He gives each answer once, until what the player did changes.
- **The blessing and the curse** are buffs: "Soot's Blessing" adds `blessbonus` percent attack and defense for `blessrounds` rounds; "Soot's Curse" takes `cursepenalty` percent off both for `curserounds` rounds. A rounds or percent setting of 0 switches the buff off.
- **The hunt:** once a day at most, Soot bars the track for a player who kicked her twin.
  - "Stand and fight" stores a forest fight with Soot in the game's own forest fight format and offers the game's fight page (`forest.php?op=fight`).
  - Soot starts from a forest creature of the player's level (with the game's buff for dragon kills). He moves 40% of the way up to the creature of the next level in attack, defense and hitpoints, gets 15% more hitpoints on top and has no gold. The setting `sootstrength` scales that extra.
  - In a simulation with the game's own damage rolls, a player with a weapon and armor fit for their level wins about four fights in five at every level.
  - The fight page shows him with his own picture (`assets/twinrats/soot.webp`) on a game that supports pictures for a module's foes (game issue #212), where the `creatureportrait` hook names it in the `src` key, and with the game's beast picture otherwise.
  - "Run for it" gets the player away with the chance `escapechance`; otherwise the curse falls.
  - The grudge stays until the dragon kill, unless the player beats Soot: the module's `battle-victory` hook then sets `treat` to `settled`, and neither rat troubles the player again until then. Losing the fight settles nothing.
- **The dragon kill** (the `dragonkill` hook) clears what the rats remember, and the new day (`newday`) lets Soot hunt again.
- **Chance:** the settings `whitechance` and `blackchance` are weights among the special events of the forest (0 turns a rat off). The game takes only a plain number as an event's chance, so the module's `collect-events` hook gives the event the two chances added up on every draw, counting a rat only while it has something to do with the player, and 0 when neither has.
- **F.A.Q. page:** its own page in the game's F.A.Q., `petition.php?op=faqmodules&module=twinrats`, with four questions whose answers follow the settings.
- **Safety:** the choices are POST forms with the game's form token and a one-use action token bound to the player, the choice, the place, the rat and what the rats remember. Each change goes through the game's player mutation, which locks the account and checks everything again. A link, a stale form or a repeated form changes nothing.

## Settings
| Setting | Description | Default |
|---|---|---|
| whitechance | How likely the white rat is among the forest's special events (0 turns her off; 100 is about as likely as most of the others) | 25 |
| blackchance | How likely the black rat is among the forest's special events (0 turns him off) | 25 |
| feedgold | Gold it costs to buy the white rat a meal (0 takes this choice away) | 10 |
| feedturns | Forest fights it costs to share your own ration with the white rat (0 takes this choice away) | 1 |
| rewardgold | Gold in his gift per level of the player (0 for no gold) | 25 |
| blessrounds | Rounds of fighting his blessing lasts (0 for no blessing) | 30 |
| blessbonus | Percent his blessing adds to attack and defense | 10 |
| escapechance | Chance in percent that a player who runs from him gets away (0 for never) | 50 |
| curserounds | Rounds of fighting his curse lasts (0 for no curse) | 30 |
| cursepenalty | Percent his curse takes off attack and defense | 15 |
| sootstrength | How hard Soot fights in percent (100 is meant to be a fair fight; 50 is easier and 200 much harder) | 100 |
| news | Add a line to the daily news when a rat is kicked and when the black rat blesses or curses or fights a player | on |

## Player preferences
All three are view only and kept by the module.

| Preference | Description |
|---|---|
| treat | How the player treated the white rat since the last dragon kill (`petted`, `fed`, `walked`, `kicked` or `settled`; empty when not met) |
| soot | What the black rat last answered to (`none` or a treatment; empty when he has not met the player since the last dragon kill) |
| hunted | `1` when the black rat hunted the player today; cleared by the new day |

## Hooks
Used: `collect-events`, `newday`, `dragonkill`, `battle-victory`, `creatureportrait`, `scene`, `faq-entries`. Event hook: `forest`.

## Database & files
- No tables. The memory is the game's player preferences, and the rat of an open event is kept in the player's `specialmisc` while the event is open. A fight with Soot is stored in the player's `badguy`, as for any forest fight.
- `modules/twinrats.php`, `modules/lib/twinrats.php`, the banner `assets/twinrats/scene.webp` and Soot's portrait `assets/twinrats/soot.webp`.

## Replaces
- Nothing is converted. The old [Lady Erwin - The White Rat](ladyerwin.md) (`ladyerwin`) and [Mr. Black - The Black Rat](mrblack.md) (`mrblack`) stay Not planned; this module is the rewrite of their idea, as one module.

## Credits
The idea comes from the Lady Erwin - The White Rat module (`ladyerwin`, version 1.06) and the Mr. Black - The Black Rat module (`mrblack`, version 1.0), both by Oliver Brendel. No code, text or names from them are used.
