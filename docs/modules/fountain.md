# The Wishing Fountain

`enhanced/fountain/fountain.php` · **Category:** Forest Specials · **Version:** 1.0.2 · **Author:** Eric Baugh
**Requires:** Legend of the Green Dragon Resurrection Enhanced 1.8.0 or later

> **New for Resurrection Enhanced.** The Wishing Fountain is a new module, not a conversion. It takes its idea from two old modules, [Wishingwell](wishingwell.md) and [Well of Enutorf](wellenutorf.md), forest specials in which the player finds a well and makes a wish for power, speed, experience or wealth, or throws gems into it for a good or a bad result, and I wrote it from that description alone, without using their code or text. It lives in [enhanced/fountain/](../../enhanced/fountain/README.md), is tested and listed like a converted module, and installs only from the compatible module list. Its module name is `fountain`, because `wishingwell` and `wellenutorf` belong to the originals.

## Summary
The player finds an old wishing fountain in the forest or on the roads and may make a wish, one per game day or one every few game days, as the staff set, for power, speed, experience or wealth, with up to three gems thrown in first to improve the odds. A wish can go well or badly, and what it gives or takes grows with the player's level.

## What it does
- **Game days between wishes:** the setting `waitdays` (1 to 30, default 1). The player preference `wait` holds the new game days still to wait: a wish sets it to `waitdays` and every new day counts it down by one (a resurrection by Ramius is no new day), and the player may wish again at 0. With 1 that is one wish per game day; with 3 the player cannot wish on the next two new days and may wish on the third. While the count is above 0 the fountain leaves the event draw for that player (the `collect-events` hook gives it chance 0). A page reloaded or an event drawn before the wish shows a short scene of still water that says how many game days to wait.
- **The wishes:** power (a fighting buff of 1.25 attack and 1.15 defence when great, 1.12 and 1.05 when good, a penalty of 0.9 and 0.9 when bad, for rounds that grow with the level), speed (2 or 1 more forest fights, or 1 fewer), experience (3 units, 1 unit, or minus 1 unit; the unit is 15 + 10 per level) and wealth (4 gold units, 1 unit, or minus 1 unit; the unit is 25 + 20 per level), with a lucky coin worth a gem one time in five on a great wish for wealth. A neutral result changes nothing. A loss never takes more than the player has.
- **Gems:** the player may throw in 0, 1, 2 or 3 gems (never more than carried) before wishing. The gems are spent whatever the result. At the default setting the chances of a great, good, neutral and bad result are 3, 27, 35 and 35 percent with no gem; 6, 36, 31 and 27 with one; 9, 45, 27 and 19 with two; 12, 54, 23 and 11 with three. A bad result never falls below 3 percent.
- **Where:** a forest event, and a road event on the Villages travel page. Two pages: the fountain with a link for each wish, and a page of gems with a button for each number the player can pay (the hotkeys are 0 to 3).
- **Chance:** the settings `forestchance` and `travelchance` are weights among the special events of each place (0 turns the event off). The game takes only a plain number as an event's chance, so the module's `collect-events` hook applies them on every draw.
- **News:** with `news` on, a great result puts a line into the daily news.
- **F.A.Q. page:** its own page in the game's F.A.Q., `petition.php?op=faqmodules&module=fountain`, with three questions: what the fountain is, what can be wished for and whether gems help.
- **Safety:** each way to wish is a POST form with the game's form token and a one-use action token bound to the player, the choice, the place and the gems carried. The wish itself runs in the game's player mutation, which locks the account, reads today's wish from the database again and checks the gems. A link, a stale form or a repeated form changes nothing.

## Settings
| Setting | Description | Default |
|---|---|---|
| forestchance | Chance of the fountain among the forest's special events (0 turns it off; 100 makes it as likely as most other events) | 25 |
| travelchance | Chance among the special events on the roads between villages (0 turns it off) | 25 |
| waitdays | Game days between wishes (1 means one wish per game day; 1 to 30) | 1 |
| gemshift | Percentage points each gem thrown in moves from a bad result to a good one (0 to 15; 0 makes gems useless) | 8 |
| news | Add a line to the daily news when a wish is granted in full | on |

## Player preferences
| Preference | Description |
|---|---|
| wait | New game days still to wait before the next wish. Set by a wish, counted down at each new day. |

## Hooks
Used: `collect-events`, `newday`, `scene`, `faq-entries`. Event hooks: `forest` and `travel`.

## Database & files
- No tables. The days still to wait are the player preference `wait`.
- `modules/fountain.php`, `modules/lib/fountain.php` and the banner `assets/fountain/scene.webp`.

## Replaces
- Nothing is converted. The old [Wishingwell](wishingwell.md) (`wishingwell`) and [Well of Enutorf](wellenutorf.md) (`wellenutorf`) stay Not planned; this module is the rewrite of their idea, in one.

## Credits
The idea comes from the Wishingwell module by DaFish, updated by Robert (`wishingwell`, version 1.4), and the Well of Enutorf module by Enhas (`wellenutorf`, version 1.31). No code or text from them is used.
