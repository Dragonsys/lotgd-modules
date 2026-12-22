# The Rune Stones

`enhanced/runestones/runestones.php` · **Category:** Forest Specials · **Version:** 1.0.2 · **Author:** Eric Baugh
**Requires:** Legend of the Green Dragon Resurrection Enhanced 1.8.0 or later

> **New for Resurrection Enhanced.** The Rune Stones is a new module, not a conversion. It takes its idea from the old [Aris' Stones](aris_stones.md) module and its [Hall of Fame add-on](stones_hof.md), twenty unique stones found at a spring, and I wrote it from a short description of that idea alone, without using their code, text, names or numbers. It lives in [enhanced/runestones/](../../enhanced/runestones/README.md), is tested and listed like a converted module, and installs only from the compatible module list. Its module name is `runestones`, because `aris_stones` and `stones_hof` belong to the originals.

## Summary
Twenty unique rune stones lie in a spring that players find as a forest and travel special event. Each stone belongs to one player at a time and gives its holder a small gift on every new day (an extra fight, gold, a gem, a buff and so on). Two of the stones are cursed and cost their holder something each day. A Hall of Fame page lists the stones and who holds them. Players never see a stone's name or what it does before they take it.

## What it does
- **Finding the spring:** a forest event and a road event on the Villages travel page, once in a new day by default. The spring shows one stone at random, never the one the player holds, and every stone looks the same there: a smooth grey stone with a rune cut into it, with no name.
- **Taking a stone:** a stone nobody holds can be taken or put back. A player holds one stone only; taking another puts the old one back in the spring. A player who already holds one is told they would be swapping blind. Once a stone is taken, the page shows its name, how it looks and what it does, with the amounts for the player's level. A stone somebody holds cannot be taken: the page says whose it is, without naming the stone.
- **The gifts:** one for each stone, given on the new day: forest fights, a player fight, gold, a gem or a point of charm now and then, experience, extra hitpoints for the day, or a buff for the day's fights (attack, defense, regeneration, a weaker enemy, a damage shield). The full list is in the module's README. `giftstrength` and `cursestrength` scale the amounts in percent (not the chances).
- **Cursed stones:** the Rune of the Willow (one forest fight fewer each new day) and the Rune of the Thistle (a tenth of the hitpoints fewer for the day). A cursed stone cannot be put down or swapped. The curse wears off after `cursedays` new days, or the holder can cast the stone back at the spring for `curseprice` gold for each level.
- **Coming back:** a stone returns to the spring when its holder is deleted or gone, hasn't played for `idledays` days, kills the Green Dragon (`dkreturn`), at a game reset, and when a curse ends.
- **Hall of Fame:** `runmodule.php?module=runestones`, linked under Warrior Rankings on the Hall of Fame: the twenty stones and who holds them. It never shows what a stone does, so the page does not give the cursed ones away.
- **Elsewhere:** the stone shows in the character panel and the bio, a line goes into the daily news when a stone is taken or cast back (`news`), and the module has its own F.A.Q. page, `petition.php?op=faqmodules&module=runestones`.
- **Safety:** the choices are POST forms with the game's form token and a one-use action token bound to the player, the choice, the place, the stone shown and the stone held. The change is made in the game's player mutation, which locks the account and checks everything again, and a stone is claimed with one conditional statement so two players cannot get the same stone. A link, a stale form or a repeated form changes nothing.

## Settings
| Setting | Description | Default |
|---|---|---|
| forestchance | How likely the spring is among the forest's special events (0 turns it off; 100 is about as likely as most of the others) | 25 |
| travelchance | How likely the spring is among the special events on the roads between villages (0 turns it off) | 25 |
| perday | Times a player can find the spring in one new day (0 for no limit) | 1 |
| idledays | Days a player may stay away before the stone goes back to the spring (0 for never) | 30 |
| dkreturn | A stone goes back to the spring when its holder kills the Green Dragon | on |
| cursedays | New days a cursed stone stays with its holder (0 for no end) | 5 |
| curseprice | Gold per level to cast a cursed stone back into the spring at once (0 means it cannot be bought off) | 25 |
| giftstrength | How strong the gifts are in percent (0 to 300) | 100 |
| cursestrength | How strong the curses are in percent (0 to 300) | 100 |
| warncursed | The spring warns a finder before they take a stone that it is cursed | off |
| news | A line in the daily news when a stone is taken or a cursed stone is cast back | on |

## Player preferences
| Preference | Description |
|---|---|
| days | New days the player has held the current stone (view only) |
| finds | Times the player has found the spring in this new day (view only) |

## Hooks
Used: `collect-events`, `newday`, `newday-runonce`, `dragonkill`, `delete_character`, `game-reset`, `footer-hof`, `charstats`, `biostat`, `scene`, `faq-entries`. Event hooks: `forest` and `travel`. Run page: `runmodule.php?module=runestones`.

## Database & files
- No tables. The holder of each stone is the game's object preference `owner` of the object type `stones` (objects 1 to 20); the counters are player preferences; the stone shown for an open event is kept in the player's `specialmisc`.
- `modules/runestones.php`, `modules/lib/runestones.php` and the banner `assets/runestones/scene.webp`.

## Replaces
- Nothing is converted. The old [Aris' Stones](aris_stones.md) (`aris_stones`) and its [Hall of Fame add-on](stones_hof.md) (`stones_hof`) stay Not planned; this module is the rewrite of their idea.

## Credits
The idea comes from the Aris' Stones module (`aris_stones`, version 1.3.2) by Excalibur, converted by Dragon89, modified by MarcTheSlayer, and its Aris Stones HoF module (`stones_hof`, version 1.1) by Excalibur, converted by Dragon89. No code, text, name or number from them is used.
