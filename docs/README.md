# LotGD module documentation

One page per module in `modules/` (187 modules), grouped by the category each module declares in `getmoduleinfo()`.
Each page covers what the module does, its settings and player preferences, the hooks it uses, any tables or files, and notes on bugs or PHP-version problems found in the source.

Security notes assume standard LotGD nav enforcement (`lib/forcednavigation.php` matches the full request URI, query string included, against the links the game just offered), so only form (POST) values and modules that set `override_forced_nav` are treated as player-exploitable. Core does not escape input; these modules were written for the old PHP `magic_quotes_gpc` setting, so "unescaped SQL" findings apply on any PHP 5.4 or later.


## Administrative

| Module | Summary |
|---|---|
| [Bio Alt](modules/bioalt.md) | Staff tool that adds "possible alts" lookups to character bios, matching other accounts by IP address or by unique (cookie) ID. |
| [Bio Commentary](modules/biocomment.md) | Adds a private commentary area to each character's bio, visible and writable only by accounts given permission. |
| [Character Restorer](modules/charrestore.md) | Saves a snapshot file of a character (account row plus all module prefs) when it is deleted, and gives staff a grotto tool to search those snapshots and restore a deleted character. |
| [Clan Commentary Overview](modules/clancommentaryoverview.md) | Moderation helper that shows the most recent chat from every clan hall on one page, so staff with clan-moderation rights do not have to open each clan separately. |
| [Clan Editor](modules/claneditor.md) | Superuser grotto tool to list, create, edit and delete clans, manage their members, and edit clan module preferences (the clan equivalent of the mount/drink editors). |
| [Deputy Moderator](modules/deputymoderator.md) | Lets staff deputize ordinary players to delete comments in one specific commentary area, without giving them grotto access. |
| [Domain Has Moved Notifier](modules/domain_move.md) | Shows a "This website has moved" page instead of the home page when visitors arrive through an old or wrong domain, with a link to the real address. |
| [Fund Drive Indicator](modules/funddrive.md) | Shows a monthly donation-goal indicator (text, bar or medallion graphic) next to the PayPal donation button in the page footer, based on donations recorded in the payment log. |
| [Fund Drive Rewards](modules/funddriverewards.md) | Rewards all players when the monthly fund drive (from `funddrive`) passes a target: extra forest fights each new day and/or cheaper healing. |
| [Global Hitpoint Limits](modules/globalhp.md) | Controls whether extra max hitpoints survive a dragon kill, and gives megausers a one-shot tool to reset everyone's max HP with a gem refund. |
| [In-game tutor](modules/tutor.md) | Eibwen the imp, a help system for brand-new characters. |
| [Module Locations](modules/modloc.md) | An admin tool that lists every installed module's "location" setting and which village it points to, and flags modules pointing at villages that no longer exist. |
| [Mute Moderation](modules/mutemod.md) | Lets staff mute players from commentary, either permanently or for a number of game days, from the player's bio page. |
| [Name Change Alert](modules/changenamealert.md) | Companion to `changename`: locks out players who are still using a forced placeholder name (the changename "basename" plus a number) until they petition for a new name. |
| [Name Change module](modules/changename.md) | Moderator tool for forcibly renaming players with inappropriate names to a numbered placeholder (e.g. |
| [Newbie Mute](modules/faqmute.md) | Stops new players (no dragon kills) from posting chat comments until they have opened the FAQ. |
| [Points Wage](modules/pointswage.md) | Pays staff (or anyone) a regular wage in donator points every set number of game days. |
| [Prorated Donator Points](modules/prorate_donations.md) | Adjusts how many donator points a donation earns based on its size, to encourage fewer, larger donations (small ones earn less, large ones earn a bonus). |
| [Recent SQL/PHP history](modules/recentsql.md) | An admin convenience for the core Raw SQL / Raw PHP page: remembers each admin's recently run statements and lets them save named favourites. |
| [Server Maintenance Suspension](modules/serversuspend.md) | A maintenance switch: while active, the game is closed to everyone except superusers with module-management or megauser rights. |
| [Spam blocker - list.php](modules/listspam_blocker.md) | Rate-limits the public "List Warriors" page (`list.php`) for logged-out visitors by /24 subnet, to stop crawlers hammering an expensive page. |
| [Spam blocker - petition.php](modules/petitionspam_blocker.md) | Blocks spam bots from submitting petitions by adding hidden "honeypot" fields to the petition form. |
| [Staff List](modules/stafflist.md) | A public page listing the server's staff, ordered by a rank number you set per player, with optional description and online status. |
| [Superuser IP Access Control](modules/suipcontrol.md) | Restricts each superuser's admin powers to a list of IP addresses or subnets they set in their module prefs. |
| [Title Filter at Creation](modules/createfiltertitle.md) | Blocks new character names that start or end with a dragon-kill title (e.g. |
| [Top Web Games](modules/topwebgames.md) | Integration with the topwebgames.com voting site: shows the server's weekly votes and rank in the character stats, a vote button that rewards a gem, and a comment link in the Lodge. |
| [Unclean Commentary Tracker](modules/unclean.md) | A moderation aid that records text caught by the bad-word filter. |

## Clan

| Module | Summary |
|---|---|
| [Clan Christmas Trees](modules/clantrees.md) | A seasonal clan event: clans buy a Christmas tree for their hall and members decorate it with turns, gold and gems. |
| [Clan News](modules/clannews.md) | Shows the latest news items about a clan's members in that clan's hall. |

## Commentary

| Module | Summary |
|---|---|
| [Hide Meaningless Appo Codes](modules/meaninglesscode.md) | Strips backtick ("appo") formatting codes from commentary posts when they don't mean anything, so stray codes don't clutter chat. |
| [Nice Comments Comment Sanitizer](modules/nicecomments.md) | Rewrites chat shorthand and shouting in commentary into more in-character text (for example "lol" becomes an emote, "u" becomes "you", ALL CAPS gets lowered). |

## Darkhorse Game

| Module | Summary |
|---|---|
| [Dice Game for DarkHorse](modules/game_dice.md) | A simple gambling game with the old man in the Dark Horse Tavern: both sides roll one die up to three times, highest kept roll wins the bet. |
| [Five Sixes Dice Game](modules/game_fivesix.md) | A jackpot dice game at the Dark Horse Tavern: pay a small fee to roll five dice; five sixes wins the growing jackpot, three or four sixes win a share of it. |
| [Stones Game for DarkHorse](modules/game_stones.md) | A gambling game at the Dark Horse Tavern: the old man draws pairs of coloured stones from a bag, and the player bets on whether pairs will match or not. |

## Dragon Mods

| Module | Summary |
|---|---|
| [Dragon Buffercizer](modules/dragonbuffercizer.md) | Lets the admin change how the Green Dragon's attack, defense and hit points are calculated, and optionally gives the dragon a fire-breath buff. |

## Forest

| Module | Summary |
|---|---|
| [Dragon Place](modules/dragonplace.md) | Makes the Green Dragon live in a different forest each day (per player), so level 15 players have to find the right village's forest. |
| [Flawless Fight Cap](modules/flawlesscap.md) | Limits how many flawless forest fight rewards (the extra turn for taking no damage) a player can earn per day. |
| [Gnomish Outhouse](modules/outhouse.md) | A joke forest location with a paid and a free toilet. |

## Forest Specials

| Module | Summary |
|---|---|
| [Crazy Audrey's Petting Zoo](modules/crazyaudrey.md) | A forest special and occasional village visitor: Crazy Audrey and her baskets of kittens (the animal is configurable). |
| [Damsel In Distress](modules/distress.md) | Simple forest special. |
| [Dark Horse Tavern](modules/darkhorse.md) | Core forest/travel special: a hidden tavern in the mist with a bartender who sells information on other players, a commentary area, and an old man who hosts gambling mini-games supplied by other modules. |
| [Druid](modules/druid.md) | Forest special where an old druid offers a bowl of broth. |
| [Ferryman](modules/ferryman.md) | Forest special where a hooded ferryman offers to take the player across a river. |
| [Find Gems](modules/findgem.md) | Simplest possible special event: the player finds one gem. |
| [Find Gold](modules/findgold.md) | Simple special event: the player finds some gold, scaled by level. |
| [Find Ring](modules/findring.md) | Small special event: the player finds a pearl ring and can put it on for a chance at +1 charm or a small HP loss. |
| [Foilwench](modules/foilwench.md) | Classic forest special: an old woman offers to teach the player's specialty in exchange for a gem. |
| [Forest Fairy](modules/fairy.md) | Classic forest special: a fairy asks for a gem. |
| [Forest Turn win/lose](modules/forestturn.md) | Simple forest event that randomly gives or takes one forest fight. |
| [Glowing Stream](modules/glowingstream.md) | A classic forest/travel special event: drink from a magic stream for a random reward or a chance of death. |
| [Gold Mine](modules/goldmine.md) | Forest special event where the player can spend a forest fight digging in an abandoned mine for gold and gems, with a small chance of a deadly cave-in. |
| [Grassy Field](modules/grassyfield.md) | A core forest event: a peaceful field where the player is fully healed and, if they have a mount, the mount's buff is recharged at the cost of a forest fight. |
| [Jewelry Monster](modules/jewelmonster.md) | A forest special fight against a Gorgon-like monster that is weaker the more jewelry (from `jeweler`) the player wears. |
| [Lonestrider's Band](modules/thieves.md) | A forest special where the elven thief Lonestrider and his gang demand a share of the player's gems. |
| [Mercenaries](modules/mercs.md) | A random event where the player can hire a mercenary for gems; the mercenary is a temporary combat buff. |
| [Old Man](modules/oldman.md) | A forest special with a strange old man who may be harmless, a gambler or an evil necromancer. |
| [Pinata](modules/pinata.md) | A green-dragon pinata the player can swat for a random reward or mishap. |
| [Riddling Gnome](modules/riddles.md) | A forest event where a gnome asks a riddle from a database of 157 classic riddles. |
| [Smiythe the Smith](modules/smith.md) | A travelling blacksmith who, for 1 gem, tries to improve the player's weapon or armor by +1. |
| [Stonehenge](modules/stonehenge.md) | The classic forest special: a stone circle the player can step into for an unpredictable result, from extra gems or max HP to instant death. |
| [Tattoo Monster](modules/tatmonster.md) | A forest fight against a three-headed beast whose strength depends on how many tattoos the player has bought from Petra: more tattoos make it weaker. |
| [The Dragon Attacks](modules/dragonattack.md) | Pushes players who linger at level 15 into fighting the Green Dragon: after a grace period, the dragon can swoop down in the forest or while travelling and carry them to its cave. |
| [The RSP gnome](modules/rspgnome.md) | A forest special event where a three-armed gnome challenges the player to rock-paper-scissors for gold. |
| [Waterfall](modules/waterfall.md) | A forest special where a hidden trail leads to a waterfall. |

## Gardens

| Module | Summary |
|---|---|
| [Garden Party](modules/gardenparty.md) | A scheduled event for the Gardens: during a set time window the barkeep runs a party (default: a birthday party) selling cake and drinks. |
| [Gardener](modules/gardener.md) | A once-per-day quiz that teaches the rules of the Gardens chat area: a gardener asks a true/false question about Gardens etiquette and rewards correct answers with gold or a gem. |

## General

| Module | Summary |
|---|---|
| [Advertising](modules/advertising.md) | Framework for showing banner ads on every page, with an approval queue for user-submitted banners and a Hunter's Lodge option for players to pay donator points to opt out of ads. |
| [Advertising -- Amazon](modules/advertising_amazon.md) | Ad provider for the `advertising` module that supplies Amazon Associates banners tagged with your tracking ID. |
| [Advertising -- Google](modules/advertising_google.md) | Ad provider for the `advertising` module that serves Google AdSense text/image ads, plus optional Google conversion tracking on the signup page. |
| [Advertising -- SplitReason](modules/advertising_splitreason.md) | Ad provider for the `advertising` module that supplies two SplitReason (merchandise store) affiliate banners. |
| [Calendar](modules/calendar.md) | Adds an in-game fantasy calendar (named months and weekdays) that advances one day per game day and is announced on new day and in the village. |
| [Collapsible Content Sections](modules/collapse.md) | Lets players fold away blocks of page text and nav sections with a small [-]/[+] handle, remembering their choice. |
| [External Links](modules/extlinks.md) | Adds up to five admin-defined external links (forums, wiki, Discord and so on) to the nav bar on the login page, the villages and/or the Shades. |
| [FAQ for Classic Server](modules/faq_central_server.md) | Example module from the lotgd.net Classic Server that adds a "Customs on this Server" page to the FAQ. |
| [MightyE Blogs Public Release](modules/mightyblogs.md) | A simple staff/news blog inside the game. |
| [Moons](modules/moons.md) | Flavour module that tracks up to three moons with their own lunar cycles and shows their phases. |
| [Newbie Island](modules/newbieisland.md) | Puts new characters in a separate, simplified starting village ("Isle of Wen") with extra turns, healing and no death until they choose to leave. |
| [Prize Mount](modules/prizemount.md) | Rewards donations with temporary use of a special mount: each $5 donated gives a number of game days with the prize mount, after which the player's old mount comes back. |
| [RSS News Feeds](modules/rss.md) | Publishes RSS 2.0 feeds of the daily news, who's online, and Messages of the Day. |
| [Time Played Counter](modules/timeplayed.md) | Estimates how long each character has been played and shows it on their bio. |
| [Tynan the Bodybuilder](modules/tynan.md) | A gym where players spend forest fights to shift stats between attack, defense and max hitpoints. |
| [Weather](modules/weather.md) | Picks a random weather description each game day and shows it in the villages, gardens, Shades and login page. |

## Graveyard

| Module | Summary |
|---|---|
| [Ramius' Blessing](modules/gravebless.md) | A favor sink in the graveyard: for a large amount of favor (default 500), the death overlord blesses the player's armor or weapon for the rest of the dragon kill, with a small chance of a curse instead. |

## Graveyard Specials

| Module | Summary |
|---|---|
| [Grave of Dragons](modules/graveofdragons.md) | A graveyard (Shades) special event: dead players find a cavern full of dragon bones that they can search for gold, gems and favor, at some risk to their soul points and favor. |
| [Scavenger](modules/scavenge.md) | A graveyard special where a dead player can loot a pit of bodies, with a follow-up village event in which a wraith comes back to reward or punish them. |
| [Soul Gems](modules/soulgem.md) | A tiny, purely beneficial graveyard event: a dead player finds a glowing gem that grants an extra grave fight and a little favor. |

## Holiday Texts

| Module | Summary |
|---|---|
| [Holiday - April Fool's day](modules/holiday_fools.md) | On April 1 (configurable), rewrites game text into Swedish-Chef style "bork bork" speech. |
| [Holiday - Christmas](modules/holiday_xmas.md) | During a date window (default December 15–25), re-themes game text for Christmas: the forest becomes the Winter Wonderland, the dragon the Abominable Snowman, and so on. |
| [Holiday - JCP's Birthday (l33t speak)](modules/holiday_leet.md) | On April 28 (JCP's birthday, configurable), rewrites game text into "l33t speak" with deliberate typos. |
| [Holiday - Talk like a Pirate day](modules/holiday_pirate.md) | On September 19 (Talk Like a Pirate Day, configurable), rewrites game text into pirate speak. |

## Inn

| Module | Summary |
|---|---|
| [Additional Inn Chat topics](modules/innchat.md) | Adds extra topics to the inn's "people are talking about..." chatter, including a random player or training master. |
| [Breakin Module](modules/breakin.md) | Adds a hidden back door to the inn, reached from the capital's stables, letting players with PvP fights left try to sneak in and attack sleeping inn guests. |
| [Cedrik's Lottery](modules/lottery.md) | A daily lottery run from the inn. |
| [Cedrik's Potion Shop](modules/cedrikspotions.md) | Modular version of the classic "give Cedrik gems for a potion" bartender option in the inn. |
| [Christmas Stocking](modules/stocking.md) | A seasonal inn fireplace with its own chat area. |
| [Dag Durnick Bounties](modules/dag.md) | Core bounty system. |
| [Exotic Drinks](modules/drinks.md) | Core drinks and drunkenness system for the inn bar. |
| [Seth the Bard's Songs](modules/sethsong.md) | The classic "Listen to Seth the Bard" option at the inn, moved into a module. |
| [Violet and Seth Lovers](modules/lovers.md) | The core inn romance system: male players flirt with Violet (the barmaid), female players with Seth (the bard), gaining or losing charm and eventually marrying them. |

## Inn Specials

| Module | Summary |
|---|---|
| [Crying Lady](modules/crying.md) | An inn event that pays off the diamond ring found by breaking into the inn (`breakin` module). |
| [Drunkard](modules/drunkard.md) | Small inn event: a drunk patron bumps into the player, who either gets ale spilled on them (lose 1 charm) or helps him to a chair (gain 1 charm). |
| [Shady Salesman](modules/salesman.md) | An inn special event where a shady salesman offers a mystery item for gold. |

## Lodge

| Module | Summary |
|---|---|
| [Bio Avatars](modules/avatar.md) | Hunter's Lodge purchase that lets players pay donator points for a race/gender portrait shown at the top of their bio page. |
| [Custom Equipment](modules/customeq.md) | Hunter's Lodge purchase that lets players spend donator points to give their weapon and armour custom names. |
| [Extra Forest Fights](modules/extrafights.md) | Hunter's Lodge (donation points) item: spend points for one extra forest fight per game day for a set number of days. |
| [Fairy Dust](modules/fairydust.md) | Hunter's Lodge item: buy bottles of fairy dust for donation points plus a gem, then use them in the forest for the same random rewards as the Forest Fairy event, optionally with a small defense buff. |
| [Golinda](modules/golinda.md) | A Hunter's Lodge perk: for a daily donation-point fee, players can use Golinda, a healer charging a fraction of the normal healer's price, from the Lodge and (once paid) from the forest. |
| [Inn Coupons](modules/inncoupons.md) | A Hunter's Lodge perk: spend donation points for ten free inn stays, then use them from the inn's room menu. |
| [Name Colorization](modules/namecolor.md) | A Hunter's Lodge item that lets donators add colour codes (and optionally bold/italics) to their character name for donation points. |
| [Named Mounts](modules/namedmount.md) | A Hunter's Lodge item that lets donators give their mount a personal name, shown as "Name the Mountname". |
| [Points Transfer](modules/pointstransfer.md) | Lets players give some of their donator points to another player from the Hunter's Lodge, optionally anonymously and with a note. |
| [Title Change](modules/titlechange.md) | A Hunter's Lodge reward that lets donors set a custom title (the prefix before their name). |

## Mounts

| Module | Summary |
|---|---|
| [Mount Rarity](modules/mountrarity.md) | Gives each mount a daily percentage chance of being in stock at the stables. |
| [Mount Upgrade](modules/mountupgrade.md) | Lets a mount turn into another mount (or disappear) once the player has met configured requirements: dragon kills, levels, game days and forest fights while owning it. |

## PVP

| Module | Summary |
|---|---|
| [PvP Block](modules/pvpblock.md) | Restricts player-vs-player attacks by dragon-kill band and by clan, and punishes players who try to break the rules. |
| [PVP Immunity](modules/pvpimmunity.md) | Lets players opt out of PvP entirely: they can't attack or be attacked, and lose any PvP-related benefit. |

## Quest

| Module | Summary |
|---|---|
| [Bandits Quest](modules/dagbandits.md) | A Dag Durnick quest for mid-level players with some reputation: hunt down a team of five bandits (scout, archer, two swordsmen, captain) at their camp outside the capital, then return to Dag for gold and gems. |
| [Dags Quests](modules/dagquests.md) | Framework module for Dag Durnick's quest line. |
| [Manticore Quest](modules/dagmanticore.md) | A Dag Durnick quest for high-level players: search the trails for a manticore that destroyed a wagon, kill it, and keep the loot found at the wreck. |
| [Minotaur Quest](modules/dagminotaur.md) | A Dag Durnick quest for mid-level players: search the caves for a minotaur, kill it, and bring its head back to Dag for gold and gems. |

## Races

| Module | Summary |
|---|---|
| [Race - Dwarf](modules/racedwarf.md) | The core Dwarf player race. |
| [Race - Elf](modules/raceelf.md) | The core Elf player race. |
| [Race - Felyne](modules/racecat.md) | A cat-people player race that lives in the human city. |
| [Race - Human](modules/racehuman.md) | The core Human player race. |
| [Race - Storm Giant](modules/racestorm.md) | A premium player race bought with donator points in the Hunter's Lodge. |
| [Race - Troll](modules/racetroll.md) | The core Troll player race. |

## Specialties

| Module | Summary |
|---|---|
| [Specialty - Chicken Mage](modules/specialtychickenmage.md) | A joke specialty whose powers summon attacking chickens. |
| [Specialty - Dark Arts](modules/specialtydarkarts.md) | One of the three core specialties (code `DA`): necromantic powers including a skeleton companion, a voodoo strike, a damage-halving curse and a total disable. |
| [Specialty - Mystical Powers](modules/specialtymysticpower.md) | One of the three core specialties (code `MP`): elemental magic with regeneration, area damage, life steal and a damage-reflecting aura. |
| [Specialty - Thieving Skills](modules/specialtythiefskills.md) | One of the three core specialties (code `TS`): rogue tricks that weaken the enemy or multiply the player's attack and defense. |

## Stat Display

| Module | Summary |
|---|---|
| [Experience Bar](modules/expbar.md) | Replaces the Experience line in the character stats panel with a small progress bar toward the next level, optionally alongside the number and the target. |
| [Health Bar](modules/healthbar.md) | Replaces the Hitpoints line in the character stats panel with a coloured health bar and/or numbers. |
| [Stat Tracker](modules/stattracker.md) | Records per-dragon-kill statistics for each player (fights, flawless rate, PvP results, base stats, days to kill) and shows them as a table from the player's bio. |

## Testing

| Module | Summary |
|---|---|
| [Testing Module](modules/testmodule.md) | The sample/template module shipped with LotGD for developers. |

## Travel

| Module | Summary |
|---|---|
| [Caravan Module](modules/caravan.md) | Seasonal travel to the Ghost Town: for a window each year (by default from 24 October for 14 days, i.e. |
| [Hitchhiking Module](modules/hitch.md) | Lets a player who is stuck in an outlying village (no free travels and no forest fights left) hitch a wagon ride to the capital, in exchange for doing errands at the next new day. |
| [Ice Caravan](modules/icecaravan.md) | Seasonal ticketed transport to the Ice Town. |

## Travel Specials

| Module | Summary |
|---|---|
| [Traveller's Grave](modules/grave.md) | A small travel event: the player can spend a forest fight praying at a roadside grave to gain favor with the death overlord (Ramius). |
| [Troll Bridge](modules/trollbridge.md) | A travel event on the road to or from the troll village: a hungry troll under a bridge that the player must talk past, trick, flee from, or fight. |

## Village

| Module | Summary |
|---|---|
| [Add Gems module](modules/addgems.md) | A one-off giveaway: every player gets 2 gems once, on their next new day. |
| [Additional Tattoos](modules/additionaltattoos.md) | Adds three extra designs to Petra's tattoo parlor that unlock based on player achievements. |
| [Blood Bank](modules/bloodbank.md) | A vampire-themed copy of the core bank for a second village (written for Esoterra). |
| [Calle Trader](modules/calletrader.md) | Vernon's market stall: trades calle shells for gems (the currency used to reach the High City) and sells caravan tickets to the Ghost Town and Ice Town. |
| [Cemetery Spook Module](modules/cemetery.md) | A cross-world chat gimmick: living players in one village get an "Old Cemetery" where they can whisper to the dead, and dead players in the Shades can "haunt" that village. |
| [Costume Shop](modules/costumeshop.md) | A seasonal shop ("Haunter's Lodge" for Halloween, or "Costume Shop" with Christmas text) where players rent a costume for a few game days. |
| [Deimos' Haberdashery](modules/haberdasher.md) | A pure-luxury gold sink: players buy and upgrade a hat whose "size" grows with the gold spent, and can compare hats on a public customer list. |
| [Dreidel](modules/dreidel.md) | A seasonal (Hanukkah) village stall where players buy sugared peanuts and play dreidel against three NPC children for small attack buffs. |
| [Ella's Dance Studio](modules/ella.md) | A village shop where players trade forest turns and permanent max hit points for charm by taking dance lessons, with a cooldown of several days between lessons. |
| [Ghost Town](modules/ghosttown.md) | A Halloween-themed extra village ("Esoterra" by default) with its own village text and nav section names. |
| [Ghost Town Villager's Hut](modules/ghosthut.md) | A Halloween "trick or treat" hut in a village. |
| [Goblin Hotel](modules/goblinhotel.md) | A Halloween-themed bar in a village selling two cheap novelty drinks that heal a little, add drunkenness and give a short attack buff. |
| [Holiday Gift Shop](modules/giftshoppe.md) | A seasonal shop where players buy gifts for other players, which recipients open under the tree at the `stocking` module's fireplace on the holiday. |
| [Holiday Hotel](modules/holidayhotel.md) | A generic, renameable version of the Goblin Hotel for any holiday town: a bar selling two novelty drinks that heal a little, add drunkenness and give a short attack buff. |
| [Holiday Marquee](modules/marquee.md) | A holiday-town food tent where players buy one meal a day for a small random buff or penalty. |
| [Ice Town](modules/icetown.md) | A winter-holiday extra village ("Polareia Borealis" by default) with its own village text, renamed nav headings and a ski-slope PvP area. |
| [Jeweler](modules/jeweler.md) | "Oliver's Jewelry", a village shop selling five pieces of jewelry for gems, with sell-back at a reduced price. |
| [Kitchen of DOOM](modules/kitchen.md) | "Saucy's Kitchen", a once-a-day village eatery with mystery meals that give random small bonuses (turns, charm, HP, a gem) or penalties. |
| [Lucky Dip](modules/luckydip.md) | A cheap village stand where players pay a few gold for a random prize. |
| [Multiple Cities](modules/cities.md) | The core multi-village system. |
| [Petra the Tattoo Artist](modules/petra.md) | A village tattoo parlour where players spend gems on tattoos. |
| [Pumpkin Carving Contest](modules/pumpkin.md) | A Halloween village attraction: pay gold to carve a pumpkin and maybe win gold back. |
| [Scrying Pool](modules/scry.md) | Lets players pay the Gypsy Seer to view and talk in another village's chat. |
| [Sichae's Apple Bobbing](modules/applebob.md) | A small village market stand where players pay gold to bob for apples, with a chance of a small defence buff, a small defence penalty, or a minor heal. |
| [Snow Bank](modules/snowbank.md) | A holiday-themed copy of the core bank, run by one of Santa's elves, placed in one village. |
| [Snowman Building Contest](modules/snowbuild.md) | A winter village minigame: pay gold to build a snowman and possibly win prize money; the latest first-prize winner is named in the village description. |
| [The Gauntlet](modules/gauntlet.md) | A village building where players pay gold and take random losses in charm, turns and health in exchange for a small permanent maximum hitpoint increase. |
| [The Haunted Library](modules/hauntedlibrary.md) | A once-per-day village building where a ghostly librarian offers the player a random book with a small good or bad effect. |
| [The Ice Castle](modules/icecastle.md) | A winter attraction (shown as "The Ice Palace") in a village: the player wanders through coloured ice rooms and gets a random small reward or scare. |
| [The Kissing Booth](modules/kissingbooth.md) | A once-per-day booth (in a village or the gardens) where players pay a small level-based donation to kiss a named NPC for a random small bonus or mishap. |
| [The Old Church](modules/oldchurch.md) | A spooky village location run by a shady priest. |
| [The Old House](modules/oldhouse.md) | A haunted-house village location for a holiday/Halloween town. |
| [The Strategy Hut](modules/strategyhut.md) | A newbie help shop: for a few gold, Atrus gives a random gameplay tip. |
| [The Tucker Prince](modules/tucker.md) | A holiday-themed village version of the RSP gnome: play "candy cane, latke, rasgulla" (rock-paper-scissors) against a dwarf prince for a gem and a small attack buff. |
| [Trollish Spa](modules/spa.md) | A spa in the troll village where players trade gold and forest fights for a 15-round attack or defense buff. |
| [Village Statue](modules/statue.md) | Flavor module that honours the most recent dragon slayer with a statue in the capital and, optionally, a line on the login page. |
| [Village Stocks](modules/stocks.md) | A flavor item in the capital: a set of stocks that one player at a time can get stuck in by examining them, freeing whoever was there before. |
| [Villager's Hut](modules/villhut.md) | A small seasonal village stop (trick-or-treat style): take bags of sweets from an unattended porch for a little healing, but greed is punished. |
| [Well-wisher module](modules/heidi.md) | "Heidi's Place", a village hut where players can trade PvP fights for forest fights, donate gold for a small buff, and (optionally) pay gems to re-choose their dragon point allocation. |

## Village Specials

| Module | Summary |
|---|---|
| [Abigail the Street Hawker](modules/abigail.md) | A random village/gardens encounter with an elf peddler who sells a gift for the player's partner. |
| [Azrael the Spook](modules/azrael.md) | A Halloween-style "trick or treat" village encounter with a child in a sheet. |
| [Frosty the Snowman](modules/frosty.md) | Seasonal (winter) village event: a crying girl asks the player to help rebuild her melted snowman. |
| [Hepzibah the Spook](modules/hepzibah.md) | A Halloween village event: a creepy old woman hands the player a free pizza voucher for the Marquee. |
| [Offering Special](modules/offering.md) | A village random event where a strange woman asks for a gold "offering" to the death overlord; paying it gives favor with the overlord. |
| [Peer Pressure](modules/peerpressure.md) | Pushes players who sit at level 15 too long into fighting the Green Dragon: villagers carry them to the dragon's cave and give them a small combat buff. |
| [Spooky Gold](modules/spookygold.md) | A village special where the player spots a dark alley with a gem or gold coin lying in it. |
| [Village Klutz](modules/klutz.md) | A tiny village event: a clumsy lady bumps into the player, who helps her pick up her things and may be rewarded with a gem. |
| [Village Shell Giver](modules/calleman.md) | A random village event: a strange man who hands out free caravan tickets, or calle shells to players wearing the crying lady's tiger tooth bracelet. |
