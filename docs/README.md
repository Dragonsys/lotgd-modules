# LotGD module documentation

One page per module in `modules/` (1454 modules), grouped by the category each module declares in `getmoduleinfo()`.
Each page covers what the module does, its settings and player preferences, the hooks it uses, any tables or files, and notes on bugs or PHP-version problems found in the source.
Modules beyond the original DragonPrime set were imported from dragonprime-reborn.ca; each of their pages names the source archive, and any readmes, images or SQL from that archive are in the module's own folder.

See [SECURITY.md](SECURITY.md) for the most serious security and data-damage problems found, and which modules must not be deployed as they are.

Security notes assume standard LotGD nav enforcement (`lib/forcednavigation.php` matches the full request URI, query string included, against the links the game just offered), so only form (POST) values and modules that set `override_forced_nav` or `allowanonymous` are treated as player-exploitable. Core does not escape input; these modules were written for the old PHP `magic_quotes_gpc` setting, so "unescaped SQL" findings apply on any PHP 5.4 or later.


## Bundled with Resurrection

[Legend of the Green Dragon Resurrection](https://git.dragonroost.org/Dragonsys/legend-of-the-green-dragon-resurrection) v1.1.0 ships 24 of these modules, the ones that came with LoGD 1.1.2. The Resurrection column in the tables below shows ✅ for these and ❌ for every other module. Resurrection's copies are modified versions of the files here, reworked for PHP 8.4 and its security rules under the same version numbers, so on a Resurrection server use its copies, not these. A fresh Resurrection install activates 23 of them; Five Sixes Dice Game is installed but left inactive.

[Cedrik's Potion Shop](modules/cedrikspotions.md), [Crazy Audrey's Petting Zoo](modules/crazyaudrey.md), [Dag Durnick Bounties](modules/dag.md), [Dark Horse Tavern](modules/darkhorse.md), [Dice Game for DarkHorse](modules/game_dice.md), [Exotic Drinks](modules/drinks.md), [Find Gems](modules/findgem.md), [Find Gold](modules/findgold.md), [Five Sixes Dice Game](modules/game_fivesix.md), [Foilwench](modules/foilwench.md), [Forest Fairy](modules/fairy.md), [Glowing Stream](modules/glowingstream.md), [Gnomish Outhouse](modules/outhouse.md), [Gold Mine](modules/goldmine.md), [Race - Dwarf](modules/racedwarf.md), [Race - Elf](modules/raceelf.md), [Race - Human](modules/racehuman.md), [Race - Troll](modules/racetroll.md), [Seth the Bard's Songs](modules/sethsong.md), [Specialty - Dark Arts](modules/specialtydarkarts.md), [Specialty - Mystical Powers](modules/specialtymysticpower.md), [Specialty - Thieving Skills](modules/specialtythiefskills.md), [Stones Game for DarkHorse](modules/game_stones.md), [Violet and Seth Lovers](modules/lovers.md).

Resurrection's module manager installs only those 24. Any other module is refused as "Not a bundled module" (`resurrection_module_bundled()` in its `lib/module_manager.php`), and its `docs/MODULE-POLICY.md` says no more modules will be added to its releases. Using any other module from here on Resurrection means adding it to the bundled list in your server's own copy and porting it to the rules in its `docs/MODULE-AUTHOR-GUIDE.md`, one module at a time.

## Porting effort

The Port effort column estimates how much work it would take to make each non-bundled module run on Resurrection v1.1.0 (— for the 24 it already ships). It comes from an automated scan of each module's code against Resurrection's rules, plus the PHP 8 problems noted on each module's page, so treat it as a guide, not a promise.

- 🟢 **Easy** (246): no SQL that pastes values into the query, no forms or POST input, no inline script or style, no game state changed from its own run page, and an event chance that is a plain number. Usually only the entry guard line Resurrection requires at the top of each file, plus small fixes.
- 🟡 **Medium** (337): runs on its own but needs real changes, such as SQL rewritten with bound values, forms converted to POST with CSRF and action tokens, state changes on its run page moved behind a POST, HTML or inline styles reworked, an event chance worked out in code (Resurrection only accepts a plain number, so the chance has to become fixed or be added to the core game), a race or specialty choice made by link (Resurrection only accepts a form), or PHP that no longer parses on PHP 8.
- 🔴 **Hard** (847): blocked or a large job. It needs another module that Resurrection does not have (most often Cities, Dwellings, Alignment or Amusement Park), calls functions that only exist in such a module, uses hooks or event types Resurrection never fires, sends mail or opens network connections, uses `eval`, loads content from other sites, has a serious problem listed in [SECURITY.md](SECURITY.md), or adds up to a lot of Medium-type work.

Every port also needs play-testing whatever its grade: Resurrection turns every PHP warning or notice into a fatal error, so an undefined variable or array key that old servers ignored stops the page.


## About

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Download from this Site](modules/aboutdownload.md) | Adds a page to the About section that lists the server's active modules and lets anyone, logged in or not, download their PHP source. |

## Administrative

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟢 Easy | [About Your Site](modules/aboutyou.md) | Adds up to three admin-written info pages linked from the login page, for things like rules or server information. |
| ❌ | 🔴 Hard | [Add News](modules/admnews.md) | Lets moderators post a custom line to the Daily News. |
| ❌ | 🟡 Medium | [Add-A-HoF](modules/addahof.md) | Lets the admin add up to eight extra Hall of Fame pages, each ranking players by a numeric pref from any other module, without writing code. |
| ❌ | 🔴 Hard | [Additional Module Operations](modules/last_installed.md) | An admin helper for the module manager. |
| ❌ | 🟢 Easy | [Additional Payment Methods](modules/addpayment.md) | Adds a Lodge page telling players how to donate by post (cheque or cash) to an address the admin enters. |
| ❌ | 🔴 Hard | [Admin Functions from Bio](modules/adfuncbio.md) | Puts three admin actions on a player's bio page: give a new day, fix navs, and kill the player. |
| ❌ | 🔴 Hard | [Admin Hammer](modules/adminhammer.md) | A punishment tool for staff. |
| ❌ | 🔴 Hard | [Admin News Item Creator](modules/newnews.md) | A Grotto tool for staff to post a custom entry into the Daily News, dated today or any other date. |
| ❌ | 🔴 Hard | [Admin Utilities](modules/adminutils.md) | A beta admin toolkit: grotto links for adding news items and emptying "trash" petitions, plus an automatic spam-petition purge. |
| ❌ | 🔴 Hard | [Advanced Commentary Functions](modules/advcf.md) | A grotto tool for wiping all commentary in a chosen section, or optionally the whole commentary table. |
| ❌ | 🔴 Hard | [Advanced Equipment Editor](modules/adveqedit.md) | A replacement for the core weapon and armor editors that shows both per dragon-kill level on one screen, with bulk delete and bulk rename. |
| ❌ | 🔴 Hard | [Advertising Tracker (inGame)](modules/advertisingtracker.md) | A moderation tool for finding players who advertise other sites in commentary or mail, searching comments and mail, and wiping an abuser's account while archiving their mail and account data. |
| ❌ | 🔴 Hard | [Allprefs Editor](modules/allprefseditor.md) | An editor page for DaveS-style modules that keep all their prefs in one serialized "allprefs" value. |
| ❌ | 🔴 Hard | [Alternate Character Listing](modules/alt_char_list.md) | A staff tool for spotting alternate characters (multi-accounts) by matching last IP, unique ID (cookie) and email address. |
| ❌ | 🔴 Hard | [Alternative Creatures Editor](modules/alternative_creatures_editor.md) | A replacement creature editor for the grotto. |
| ❌ | 🔴 Hard | [Alternative Mounts Editor](modules/alternative_mounts_editor.md) | A replacement for the core mount editor (mounts.php) with category browsing, sorting, search, an owners list, and editing of other modules' per-mount settings (`prefs-mounts`) on the same form. |
| ❌ | 🟡 Medium | [Alternative Sorting](modules/onlinelist.md) | Replaces the "who is online" list (login page sidebar) with two groups: online staff first, then online players, each sorted by level. |
| ❌ | 🔴 Hard | [Analytics](modules/analytics.md) | A simple player-retention report for admins: for each registration date, how many characters were created, how many still exist, and how much they donated. |
| ❌ | 🔴 Hard | [Antispam](modules/antispam.md) | Lets staff "mail mute" players: a muted player can still use the mail window, but everything they send is silently redirected to a dummy account and deleted. |
| ❌ | 🔴 Hard | [Badnaved Players](modules/badnaved_players.md) | An admin helper that counts players stuck on the "badnav" page and lets staff reset their navigation in bulk. |
| ❌ | 🔴 Hard | [Ban Editor](modules/baneditor.md) | A replacement ban manager for the superuser grotto: lists bans by how soon they expire, and adds, edits and deletes IP or unique-ID bans. |
| ❌ | 🔴 Hard | [Banner Exchange](modules/banner_exchange.md) | Manages a list of partner sites for a link exchange: a public page with their banners and descriptions, optional nav links and a random banner on the login page, and a "Link To Us" page with your own site's details. |
| ❌ | 🟡 Medium | [Bear HoF](modules/bearhof.md) | Adds a "Bear Slayers" ranking to the Hall of Fame. |
| ❌ | 🔴 Hard | [Bio Alt](modules/bioalt.md) | Staff tool that adds "possible alts" lookups to character bios, matching other accounts by IP address or by unique (cookie) ID. |
| ❌ | 🟡 Medium | [Bio Commentary](modules/biocomment.md) | Adds a private commentary area to each character's bio, visible and writable only by accounts given permission. |
| ❌ | 🟡 Medium | [Bio Viewing](modules/bioviewing.md) | Shows extra character details (gold, bank, gems, experience, stats, hitpoints, turns, PvP fights, favor, last on) in player bios. |
| ❌ | 🟢 Easy | [Block Core Programs](modules/coreblocker.md) | Lets an admin hide selected core village locations (gardens, bank, inn, PvP and so on) from the village navigation without editing core files. |
| ❌ | 🔴 Hard | [Blocker](modules/blocker.md) | Blocks new account registrations whose email address matches a block list, optionally only warning the admin. |
| ❌ | 🟡 Medium | [Bonus Interest](modules/interest.md) | Players can raise a personal "bonus interest rate" on their bank gold by donating to Elessa the Banker when they meet her in the forest. |
| ❌ | 🔴 Hard | [Brendan Blocker](modules/bblock.md) | Blocks one specific troublemaker ("Brendan", by a hard-coded IP and ID list) and optionally permanently banned players from the login page, showing them a taunt and mailing the admin. |
| ❌ | 🟡 Medium | [Character Cleanup](modules/charclean.md) | A superuser tool to run character expiration by hand: every account not logged in for a chosen number of days is passed to the core character cleanup. |
| ❌ | 🔴 Hard | [Character Restorer](modules/charrestore.md) | Saves a snapshot file of a character (account row plus all module prefs) when it is deleted, and gives staff a grotto tool to search those snapshots and restore a deleted character. |
| ❌ | 🔴 Hard | [Check Superuser Flags](modules/check_flags.md) | A small admin tool that lists every account holding a chosen superuser flag. |
| ❌ | 🔴 Hard | [City Themed Creatures Editor](modules/citythemedcreatures_editor.md) | A replacement creature editor for the superuser grotto that understands City Themed Creatures: it lists creatures by level and by city location, and edits creature fields and all modules' creature prefs on one form. |
| ❌ | 🔴 Hard | [Clan Commentary Overview](modules/clancommentaryoverview.md) | Moderation helper that shows the most recent chat from every clan hall on one page, so staff with clan-moderation rights do not have to open each clan separately. |
| ❌ | 🔴 Hard | [Clan Editor](modules/claneditor.md) | Superuser grotto tool to list, create, edit and delete clans, manage their members, and edit clan module preferences (the clan equivalent of the mount/drink editors). |
| ❌ | 🔴 Hard | [Code String Search](modules/codestring_search.md) | An admin tool that searches the PHP files of the modules folder (and optionally the core) for a text string and shows syntax-highlighted source with the matches marked. |
| ❌ | 🟢 Easy | [commentblock Module](modules/commentblock.md) | Cuts down moderation work on small servers (originally for tournament play) by hiding some social areas: the Curious Rock and clan halls in the village, the inn's conversation area, and the Grassy Field and Dark Horse Tavern chats. |
| ❌ | 🟢 Easy | [Core Modification](modules/coremodify.md) | Adds a notice to the "About" page's module list stating which core files the server has modified, as a courtesy to the GPL/licence requirement of disclosing changes. |
| ❌ | 🔴 Hard | [Core Names: 2 Cities](modules/namemod.md) | Lets the admin rename the village links for core buildings (forest, mercenary camp, lodge, weapons, armor, bank, gypsy, gardens, rock, clan halls) in up to two chosen cities. |
| ❌ | 🟢 Easy | [Core Program Nav Mover](modules/coremove.md) | Moves core village nav links (Forest, PvP, bank, inn, stables, etc.) into a different village nav section (City Gates, Blades Boulevard, Market Street or Tavern Street). |
| ❌ | 🔴 Hard | [Creation Addon](modules/creationaddon.md) | Adds checks to the character creation page: minimum-age, terms and privacy-policy checkboxes, an optional birthday, and a "bad names" word filter with its own admin editor. |
| ❌ | 🔴 Hard | [Creature A.I. Script Tester](modules/aitest.md) | A grotto tool for staff to fight any creature (or up to 20 copies of it) to test creature A.I. |
| ❌ | 🟢 Easy | [Day Randomizer](modules/dayrandomizer.md) | Occasionally changes the server's game-days-per-real-day setting at random, so some real days have more or fewer game days than usual. |
| ❌ | 🔴 Hard | [Delete All Comments](modules/delallcomments.md) | Adds a "Delete All" link to the commentary moderation page that wipes every chat line in the game in one click. |
| ❌ | 🔴 Hard | [Deputy Moderator](modules/deputymoderator.md) | Lets staff deputize ordinary players to delete comments in one specific commentary area, without giving them grotto access. |
| ❌ | 🔴 Hard | [Developer Test Module](modules/devtest.md) | A testing page for developers that other modules can hook into, plus cheat tools for privileged testers to add or remove gold and gems. |
| ❌ | 🟡 Medium | [Developers No Timeout Window](modules/devnotimeout.md) | Gives developers a small popup window that reloads itself shortly before the login timeout, so their session does not expire while they test. |
| ❌ | 🔴 Hard | [Disable Commentary](modules/commdisable.md) | A one-switch "mute everyone" for the whole game: comment moderators can turn off posting in all commentary areas for non-staff players. |
| ❌ | 🟢 Easy | [DK Resets: Align/Gems](modules/resets.md) | On each dragon kill it takes away a share of the player's gems and can reset or pull back the player's alignment toward neutral. |
| ❌ | 🟢 Easy | [DK Stats Reset](modules/dkstatreset.md) | Lets the admin choose which character fields are kept instead of reset when a player kills the dragon (for example keep the mount or charm). |
| ❌ | 🟡 Medium | [Domain Has Moved Notifier](modules/domain_move.md) | Shows a "This website has moved" page instead of the home page when visitors arrive through an old or wrong domain, with a link to the real address. |
| ❌ | 🟡 Medium | [Donation Bar](modules/donation.md) | Shows a monthly donation goal progress bar under the PayPal buttons, and gives every player perks (healing discount, extra forest fights, a defence buff) once this month's donations reach the goal. |
| ❌ | 🟡 Medium | [Donation Incentives](modules/incentives.md) | Shows an admin-written "donation incentives" text page, linked from any of: character stats (popup), villages, the login page, the Lodge and the Shades. |
| ❌ | 🔴 Hard | [DP PayPal Button](modules/dppaypal.md) | Adds an extra PayPal donation button to the page footer. |
| ❌ | 🔴 Hard | [Dwellings Moderate](modules/dwellings_moderate.md) | An admin helper that lists every dwelling's chat and coffers log in the commentary moderation screen, so moderators can jump straight to them. |
| ❌ | 🔴 Hard | [Elite Hindrance](modules/elitehindrance.md) | Difficulty scaling for veteran players: once a player passes a dragon-kill threshold, every enemy they fight gets a percentage boost to attack and defence that grows with further dragon kills. |
| ❌ | 🟡 Medium | [Email String Creator](modules/esc.md) | Megauser tool that lists every player's e-mail address as one comma-separated string, for pasting into a mail client to send a mass e-mail. |
| ❌ | 🔴 Hard | [Faq Addon](modules/faqaddon.md) | A database-backed FAQ editor: admins create FAQ topics with questions and answers in the grotto, and they appear in the game's FAQ table of contents. |
| ❌ | 🟢 Easy | [Farmie Help](modules/farmiehelp.md) | Makes the game a little easier for new players: characters with few or no dragon kills get a hidden buff that weakens every enemy they fight. |
| ❌ | 🟡 Medium | [File Check](modules/filecheck.md) | Admin tool that MD5-checksums the core LotGD files (and core modules) and lists which ones are missing or changed from the original release. |
| ❌ | 🔴 Hard | [Finding Commentary](modules/findcomm.md) | Moderator tool to look up every commentary post a given player has made, grouped by commentary section, and delete selected posts. |
| ❌ | 🔴 Hard | [First YOM](modules/firstyom.md) | Sends a welcome in-game mail (Ye Olde Mail) to every newly created character. |
| ❌ | 🔴 Hard | [Fixnavs in petitions](modules/petitionfixnavs.md) | Adds one-click "fix navs" buttons to the petition viewer for the common "I'm stuck on a page" petition, plus "close and next" shortcuts. |
| ❌ | 🟡 Medium | [Forest Preferences](modules/forestprefs.md) | Server-wide tuning of forest creatures and turns: multipliers for creature gold, experience, HP, attack and defense, creature bonuses scaled to the player's own stats, extra daily turns, weaker creatures for players with no dragon kills, and an optional "auto-train" that levels players up without fighting their master. |
| ❌ | 🔴 Hard | [Forgotten Password Recovery by Mail Input](modules/forgottenmail.md) | Lets a logged-out user request the forgotten-password email by entering their email address instead of their character name. |
| ❌ | 🔴 Hard | [Fund Drive Indicator](modules/funddrive.md) | Shows a monthly donation-goal indicator (text, bar or medallion graphic) next to the PayPal donation button in the page footer, based on donations recorded in the payment log. |
| ❌ | 🔴 Hard | [Fund Drive Rewards](modules/funddriverewards.md) | Rewards all players when the monthly fund drive (from `funddrive`) passes a target: extra forest fights each new day and/or cheaper healing. |
| ❌ | 🔴 Hard | [Game Events](modules/gameevents.md) | A simple notice board for up to four admin-written upcoming events (title, date, description), linked from the village, the login page, or both. |
| ❌ | 🟡 Medium | [Global Hitpoint Limits](modules/globalhp.md) | Controls whether extra max hitpoints survive a dragon kill, and gives megausers a one-shot tool to reset everyone's max HP with a gem refund. |
| ❌ | 🔴 Hard | [Grotto Links](modules/grotlink.md) | A staff convenience: a show/hide drop-down of shortcut links (village, grotto, editors, moderation, etc.) shown in the charstats, page header or footer for users who have been granted access. |
| ❌ | 🟢 Easy | [Grotto Logout](modules/grotto_logout.md) | Adds a "Log Out" link in the Superuser Grotto so staff can log out directly from there and come back to the Grotto at next login. |
| ❌ | 🔴 Hard | [Grotto Warriors Online](modules/grotto_warriorsonline.md) | Adds Grotto links that open popups listing who is online and the newest registered players, with a short bio view, so staff do not have to leave the Grotto. |
| ❌ | 🟢 Easy | [Hidden Players](modules/hiddenplayers.md) | Replaces the "Characters Online" list on the login/home page so that chosen accounts (e.g. |
| ❌ | 🟡 Medium | [Homecounter](modules/homecounter.md) | Shows a live JavaScript countdown to a configured date and time on the login (index) page, e.g. |
| ❌ | 🟡 Medium | [Homepagenotifier](modules/homepagenotifier.md) | Adds an admin-written announcement and optional "top player" lines to the login (index) page. |
| ❌ | 🟡 Medium | [In-game tutor](modules/tutor.md) | Eibwen the imp, a help system for brand-new characters. |
| ❌ | 🔴 Hard | [Inventory Viewer for Admins](modules/inventoryviewer.md) | Shows a player's item inventory inside the Grotto user editor and lets the admin add or delete items. |
| ❌ | 🟡 Medium | [ipcheck](modules/ipcheck.md) | A simple German-language multi-account finder for the Superuser Grotto: lists accounts by id with their last IP and another account sharing that IP. |
| ❌ | 🟢 Easy | [Itemdat Editor](modules/itemdat_editor.md) | A German-language item database ("itemdat") with class-based rules: admins define item prototypes and per-class rules, and the module handles monster drops, PvP looting, loss on death and dragon kill, daily buffs and expiring items. |
| ❌ | 🟢 Easy | [Kick Player](modules/kick.md) | Adds a "Kick Player" link to player bios for staff with user-editing rights, to log a disruptive player out (and optionally lock the account). |
| ❌ | 🔴 Hard | [Letter opener](modules/letteropener.md) | A staff tool for reading players' private mail (Ye Olde Mail). |
| ❌ | 🔴 Hard | [Link Exchange](modules/linkex.md) | A simple page listing up to ten partner websites (name, description, optional banner), linked from the login page, villages and/or the Shades. |
| ❌ | 🔴 Hard | [Linkchecker for your installed modules](modules/linkchecker.md) | An admin tool that checks whether the "download" URL of every installed module still works, and lists the results in a table. |
| ❌ | 🟢 Easy | [Lockdown](modules/lockdown.md) | A prank/punishment tool: a player flagged by staff is sent to the Shades whenever they try to enter the village, the Grotto or the end of a bio. |
| ❌ | 🔴 Hard | [Manual Payment Entry](modules/manualpayment.md) | Admin tool for recording donations received outside PayPal (cash, bank transfer) in the payment log, so donation points can be credited the normal way. |
| ❌ | 🔴 Hard | [Mod Hack](modules/index.md) | A trap placed as `modules/index.php`: anyone browsing the `/modules/` folder URL is shown a warning and their IP is logged. |
| ❌ | 🔴 Hard | [Module Locations](modules/modloc.md) | An admin tool that lists every installed module's "location" setting and which village it points to, and flags modules pointing at villages that no longer exist. |
| ❌ | 🟡 Medium | [Most Donators Ranking](modules/mostdonators.md) | Publicly honours the players who have donated the most real money: a top-10 "Stone of Legends" in the gardens and the single top donor named at the Veterans' Lounge fire. |
| ❌ | 🔴 Hard | [Mundane Module Manager Links](modules/mngmods.md) | A tiny admin convenience module: adds a "Manage Modules" shortcut to the village, forest and shades for superusers who can manage modules. |
| ❌ | 🟢 Easy | [Mute Moderation](modules/mutemod.md) | Lets staff mute players from commentary, either permanently or for a number of game days, from the player's bio page. |
| ❌ | 🔴 Hard | [Name Change Alert](modules/changenamealert.md) | Companion to `changename`: locks out players who are still using a forced placeholder name (the changename "basename" plus a number) until they petition for a new name. |
| ❌ | 🔴 Hard | [Name Change module](modules/changename.md) | Moderator tool for forcibly renaming players with inappropriate names to a numbered placeholder (e.g. |
| ❌ | 🟢 Easy | [Newbie Mute](modules/faqmute.md) | Stops new players (no dragon kills) from posting chat comments until they have opened the FAQ. |
| ❌ | 🟢 Easy | [Newbie Start](modules/newbstart.md) | A one-time starting bonus of gems, gold and favor given at a player's first new day. |
| ❌ | 🟢 Easy | [Newday Log](modules/newdaylog.md) | Writes a snapshot of each player's key stats to the debug log at every new day, to help admins trace cheating or bugs. |
| ❌ | 🔴 Hard | [Newday Sql](modules/newday_sql.md) | Lets admins enter raw SQL and raw PHP in the module settings to be run at each game day (once) and/or at every player's new day. |
| ❌ | 🟢 Easy | [NewDAY! Module](modules/newdayfun.md) | An admin switch that, when turned on, gives every non-staff player a "New Day" link in the village, Shades, graveyard and news, for events like "free new days" weekends. |
| ❌ | 🟢 Easy | [No New Account Creation](modules/nocreate.md) | Closes new account registration: hides the "Create a character" link on the login page and blocks the creation form for visitors who are not logged in. |
| ❌ | 🟢 Easy | [Paypal Area Ad](modules/ppad.md) | Shows an admin-supplied ad snippet (for example AdSense) inside the template's PayPal/donation area on every page. |
| ❌ | 🔴 Hard | [Personal Petition Categories](modules/personalpetitions.md) | Lets admins add their own petition status categories (for example per staff member) to the petition viewer. |
| ❌ | 🟡 Medium | [Petition Antispam](modules/petition_antispam.md) | Reduces spam petitions from people who are not logged in by requiring them to copy a random code, and can reject petitions containing listed spam words. |
| ❌ | 🟢 Easy | [Petition Link](modules/petlink.md) | Puts a "Petition Viewer" link on every page for staff with petition rights, so they can jump to petitions without going through the Grotto. |
| ❌ | 🔴 Hard | [Player Buff Manager](modules/buffmanage.md) | Staff tool to view, remove and edit any player's active buffs. |
| ❌ | 🔴 Hard | [Player Companion Manager](modules/companionmanage.md) | An admin tool, based on the "buffmanage" module, for viewing, giving, editing and removing a player's companions. |
| ❌ | 🟢 Easy | [Points Wage](modules/pointswage.md) | Pays staff (or anyone) a regular wage in donator points every set number of game days. |
| ❌ | 🔴 Hard | [Polling For Propositions](modules/polling.md) | A simple two- or three-option poll for staff, shown in the Superuser Grotto (e.g. |
| ❌ | 🔴 Hard | [Popular Player Themes](modules/popular_theme.md) | A small superuser report listing every installed template (theme) and which players use it. |
| ❌ | 🔴 Hard | [Popup Banners](modules/popupbanners.md) | Adds an admin-supplied block of HTML/JavaScript (intended for a pop-under ad network) to the page header ad area on every page. |
| ❌ | 🔴 Hard | [PQ LotGD Utils](modules/lotgdutil.md) | A bundle of admin utilities (MySQL process killer, admin notices, log cleanup, code search, nav fixer, module version checker, letter opener, developer test area, character reset). |
| ❌ | 🟢 Easy | [Prorated Donator Points](modules/prorate_donations.md) | Adjusts how many donator points a donation earns based on its size, to encourage fewer, larger donations (small ones earn less, large ones earn a bonus). |
| ❌ | 🔴 Hard | [Proxy Blocker](modules/proxyblock.md) | Tries to stop logins from behind proxies by checking the `X-Forwarded-For` header and, on old setups, DNS blacklists. |
| ❌ | 🔴 Hard | [Race Editor](modules/race.md) | A beta in-game editor for creating simple races stored in a database table, without writing a race module per race. |
| ❌ | 🔴 Hard | [Recent SQL/PHP history](modules/recentsql.md) | An admin convenience for the core Raw SQL / Raw PHP page: remembers each admin's recently run statements and lets them save named favourites. |
| ❌ | 🟡 Medium | [Remove News](modules/rmvnews.md) | Admin tool: adds a "Remove News" link to player bios that deletes every news entry belonging to that character. |
| ❌ | 🔴 Hard | [Rules Accept](modules/rulesaccept.md) | Forces every player to click "Accept rules" before they can use the village. |
| ❌ | 🔴 Hard | [Schafweide](modules/schafweide.md) | German-language admin tool against players with unsuitable names. |
| ❌ | 🔴 Hard | [Server Mail](modules/servermail.md) | An admin tool for sending a system mail to groups of players (everyone, admins, non-admins, clanless, a clan, or one account), from System, yourself or any account id. |
| ❌ | 🟡 Medium | [Server Maintenance Suspension](modules/serversuspend.md) | A maintenance switch: while active, the game is closed to everyone except superusers with module-management or megauser rights. |
| ❌ | 🔴 Hard | [Serverbalance](modules/serverbalance.md) | Collects simple statistics at each dragon kill (average game days taken and gold on hand, and number of players, per dragon-kill count) and shows them as a table for megausers. |
| ❌ | 🔴 Hard | [Signature Server Stats Image](modules/sigsstats.md) | Generates a 468x60 banner image with live server statistics (players, online count, day length, next new day, PvP/turns/travel per day, dragons killed, module/race/village/specialty counts) for use as a forum signature or link banner. |
| ❌ | 🔴 Hard | [Site FaQs](modules/sitefaq.md) | Lets staff add up to five custom FAQ pages to the game's FAQ table of contents, edited from the grotto. |
| ❌ | 🟢 Easy | [Spam blocker - list.php](modules/listspam_blocker.md) | Rate-limits the public "List Warriors" page (`list.php`) for logged-out visitors by /24 subnet, to stop crawlers hammering an expensive page. |
| ❌ | 🟡 Medium | [Spam blocker - petition.php](modules/petitionspam_blocker.md) | Blocks spam bots from submitting petitions by adding hidden "honeypot" fields to the petition form. |
| ❌ | 🟢 Easy | [Specialtyinclusion for v1.11](modules/specialtyinclusion.md) | An admin helper that adds every installed specialty's skill points and uses to the main user editor, so staff can view and change them without opening each module's prefs page. |
| ❌ | 🟡 Medium | [Staff List](modules/stafflist.md) | A public page listing the server's staff, ordered by a rank number you set per player, with optional description and online status. |
| ❌ | 🔴 Hard | [Staff MotD/To-Do List](modules/gmotd.md) | A message of the day for staff, shown from the Superuser Grotto, with a "NEW" marker until each staff member has read it. |
| ❌ | 🔴 Hard | [Staff Notes](modules/staffnote.md) | Lets staff attach a private note to a player that is shown at the top of that player's bio page to staff only. |
| ❌ | 🟢 Easy | [Starting HP](modules/starting_hp.md) | Caps a player's maximum hit points after a dragon kill, either per dragon kill or as a fixed overall limit. |
| ❌ | 🔴 Hard | [SU-Priv Module](modules/supriv.md) | Meant to spare superusers from the hunger, bladder and odor needs added by other modules, by resetting them each new day. |
| ❌ | 🔴 Hard | [Superuser IP Access Control](modules/suipcontrol.md) | Restricts each superuser's admin powers to a list of IP addresses or subnets they set in their module prefs. |
| ❌ | 🟢 Easy | [Superuser Link](modules/sulink.md) | Adds a "Superuser Grotto" link to the nav bar of most pages for staff, and clears a stuck forest special when entering the Grotto. |
| ❌ | 🟡 Medium | [Superuser Login](modules/sulogin.md) | Provides a separate login page at `index.php?op=backdoor` so staff can log in when the home page hides the login form because the server is full. |
| ❌ | 🔴 Hard | [Superuser Messaging](modules/supermessage.md) | A Grotto tool to send a system mail bulletin to staff members, grouped by a staff "position" pref the admin sets per user. |
| ❌ | 🟢 Easy | [Superuser: Create a Character from the Grotto](modules/sucreate.md) | Lets staff open the normal character creation page from the Grotto and create accounts for other people while logged in. |
| ❌ | 🔴 Hard | [The Scriptor](modules/scriptor.md) | An admin statistics page in the grotto showing counts of players by mount, sex, marriage, specialty, race, location, alive/dead, level, and totals of gold and gems. |
| ❌ | 🔴 Hard | [The Watcher](modules/watcher.md) | An admin cheat-monitoring tool. |
| ❌ | 🔴 Hard | [Title Change](modules/titlechange2.md) | A free variant of the core title-change module that lets players set a custom title from the village once they have a set number of dragon kills. |
| ❌ | 🟡 Medium | [Title Filter at Creation](modules/createfiltertitle.md) | Blocks new character names that start or end with a dragon-kill title (e.g. |
| ❌ | 🔴 Hard | [Top Web Games](modules/topwebgames.md) | Integration with the topwebgames.com voting site: shows the server's weekly votes and rank in the character stats, a vote button that rewards a gem, and a comment link in the Lodge. |
| ❌ | 🔴 Hard | [Tourney Lock Module](modules/tourneylock.md) | Runs a whole server as a timed race: players can level up before the start date but the dragon is hidden until then; at the first dragon kill everyone is evened out, slow starters get catch-up buttons, and when the set number of days is over everyone is sent to the Shades. |
| ❌ | 🟢 Easy | [Unclean Commentary Tracker](modules/unclean.md) | A moderation aid that records text caught by the bad-word filter. |
| ❌ | 🟡 Medium | [Useless Pref Removal](modules/pref_remove.md) | A one-click cleanup tool that deletes `module_userprefs` rows whose module name is a number, which some buggy modules create. |
| ❌ | 🟢 Easy | [User](modules/user.md) | A German admin tool for punishing individual players through their module preferences: a big message on login, reduced turns for a number of days, banishment to the shades, and removal of donation points. |
| ❌ | 🔴 Hard | [Varied Villages](modules/variedvillage.md) | Intended to change the world's names and monsters as players gain dragon kills: two DK tiers, each with its own forest name and description and its own pool of creatures. |
| ❌ | 🔴 Hard | [View Last Page Hit](modules/su_viewlastpage.md) | Replaces the User Editor's "last page hit" link with one that opens the player's last rendered page in a new window, with iframes and focus scripts disabled. |
| ❌ | 🔴 Hard | [Warning Level and Bans](modules/warnlvl.md) | Lets staff issue warnings to players from their bio page, with an automatic ban after a set number of warnings. |
| ❌ | 🔴 Hard | [Weapon and Armor Editor addon](modules/weaparmoraddon.md) | Adds bulk "range" editing to the core weapon and armour editors, so an admin can create or rename the 15 items of a tier for many dragon-kill levels at once. |

## Alley

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Abandoned House](modules/abh.md) | A flavour-only location for the Dark Alley module: an empty abandoned house with nothing to do. |
| ❌ | 🟡 Medium | [Eva's House](modules/eva.md) | A medium's house in the Dark Alley that replaces the core gypsy: pay gold to hold a seance and chat in the Shades commentary with dead players. |
| ❌ | 🔴 Hard | [Myrrdin's House](modules/myrrdin.md) | A shop in the Dark Alley where players buy an extra use/level of any specialty skill for gold and gems. |
| ❌ | 🔴 Hard | [Nerwen's House](modules/nerwen.md) | An elven fortune teller in the Dark Alley. |
| ❌ | 🔴 Hard | [Raimus' Aide](modules/raide.md) | A Dark Alley shop where players buy favour with Ramius (spelled "Raimus" in the module) for gold. |

## Amusement Park

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Amusement Park](modules/amusementpark.md) | The hub of the Amusement Park package: a village location with an entry fee, a chat area and three "streets" that other park modules (archery, rides, food stalls, prizes) hang their attractions on. |
| ❌ | 🔴 Hard | [Amusement Park Prize Stall](modules/parkprizes.md) | Part of the Amusement Park package: the stall where players trade vouchers won at the park's games for toy prizes, kept or mailed to a friend, plus a "prizes won" ranking. |
| ❌ | 🔴 Hard | [Archery](modules/archery.md) | An archery stall on the Amusement Park's Midway: pay to shoot arrows until the game ends, earn prize vouchers from the score, and compete on a high-score list. |
| ❌ | 🔴 Hard | [Broomstick Ride](modules/broomsticks.md) | A paid ride for the Amusement Park package, plus a random park event where a runaway broomstick flies past the player. |
| ❌ | 🔴 Hard | [Cotton Candy](modules/cottoncandy.md) | A cotton candy stall on the Refreshments street of Kalazaar's Amusement Park, plus a small random park event. |
| ❌ | 🔴 Hard | [Dragon Ride](modules/dragonride.md) | A paid dragon ride on the Amusement Park's "Rides N Stuff" street, plus a random park event. |
| ❌ | 🔴 Hard | [Drinks Booth](modules/drinksbooth.md) | A flavour drinks stand in the Amusement Park's Refreshments street, plus a random "free drink" park event. |
| ❌ | 🔴 Hard | [DropZone](modules/dropzone.md) | A paid drop-tower ride on the Amusement Park's "Rides N Stuff" street, plus a random park event involving falling cages. |
| ❌ | 🔴 Hard | [Dunk Em](modules/dunkem.md) | A dunk-tank game on the Amusement Park Midway, plus a random park event that can hand out a free throw. |
| ❌ | 🔴 Hard | [Pie Throwing Stall](modules/piestall.md) | Amusement Park midway stall where players pay to throw a cream pie at another player, who suffers (or enjoys) a random effect the next time they enter a village. |
| ❌ | 🔴 Hard | [Popcorn](modules/popcorn.md) | Amusement Park refreshment stall selling popcorn for small random bonuses, plus a park event where the player steps in spilled popcorn. |
| ❌ | 🔴 Hard | [Test Your Strength](modules/strengthtest.md) | A strongman booth on the Amusement Park's first street where players pay gold to swing a hammer for prizes, plus a small random park event. |
| ❌ | 🔴 Hard | [The Tent](modules/thetent.md) | A joke "dance show" stall on the Amusement Park midway. |
| ❌ | 🔴 Hard | [Tunnel of Love](modules/tunneloflove.md) | A flavour ride in the Amusement Park. |
| ❌ | 🔴 Hard | [Whack a Dragon](modules/whackadragon.md) | A whack-a-mole style game stall on the Amusement Park midway. |

## Bank

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Bank Modification](modules/bankmod.md) | Adds gem storage and one-click "deposit everything" buttons to the bank. |
| ❌ | 🔴 Hard | [Money Vault](modules/moneyvault.md) | A shared community vault in the bank: players deposit gold and gems into one common pool and can withdraw what they put in plus a borrowing allowance. |
| ❌ | 🔴 Hard | [Rob the Bank](modules/robbank.md) | Lets players rob the bank: on success they take a percentage of the banked gold of every eligible player on the server. |

## Bazaar

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Bazaar Alternate Currencies](modules/bazaarcurrency.md) | A Bazaar shelf that lets players sell their `altcurrency` balances to other players for gold. |
| ❌ | 🔴 Hard | [Bazaar Deathpower](modules/bazaardeathpower.md) | A Bazaar shelf for selling Ramius favor (deathpower) to other players for gold. |
| ❌ | 🔴 Hard | [Bazaar GC Prof](modules/bazaargcprof.md) | A Bazaar shelf for selling raw and refined materials from a "GC" profession module (default `gcherblore`). |
| ❌ | 🔴 Hard | [Bazaar Gems](modules/bazaargems.md) | A Bazaar shelf for selling gems to other players for gold. |
| ❌ | 🔴 Hard | [Bazaar GP Prof](modules/bazaargpprof.md) | A Bazaar shelf for selling ores and bars from a "GP" profession module (default `gpmining`). |
| ❌ | 🔴 Hard | [Bazaar Item System](modules/bazaaritemsystem.md) | A Bazaar shelf ("General Shelf") for selling items from the inventory/item system to other players. |
| ❌ | 🔴 Hard | [Bazaar Witch Garden](modules/bazaarwitch.md) | A Bazaar shelf for selling Witch Garden potion ingredients (monkhood, basilisk venom, hemlock, mandrake, obsidian dragon scale). |
| ❌ | 🔴 Hard | [The Bazaar](modules/bazaar.md) | A player-run market: each player can open a named stall in a village and sell goods to other players for gold. |

## Bkobjects

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Backpack](modules/backpack.md) | A backpack sold in the General Store that gives a "Backpack" inventory page in the village. |
| ❌ | 🟢 Easy | [General Store](modules/generalstore.md) | An empty village shop framework. |

## Boosts

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Attack Boost](modules/boosts_atk.md) | A server-wide "the gods have declared a boost" event: while switched on, every player gets a permanent Attack buff. |
| ❌ | 🟡 Medium | [Boosts - Admin control module](modules/boosts_admin.md) | Superuser page for switching the server-wide "boost" modules (XP, Attack, Defence, Gold) on and off. |
| ❌ | 🔴 Hard | [Defence Boost](modules/boosts_def.md) | A server-wide "the gods have declared a boost" event: while switched on, every player gets a permanent Defence buff. |
| ❌ | 🔴 Hard | [Gold Boost](modules/boosts_gold.md) | A server-wide boost that multiplies the gold forest creatures give while it is switched on. |
| ❌ | 🔴 Hard | [XP Boost](modules/boosts_xp.md) | A server-wide boost that multiplies the experience forest creatures give while it is switched on. |

## Burg

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Der Rittersaal](modules/rittersaal.md) | German-language add-on for the Burg (castle) pack: a knights' hall with chat, a throne room chat for messages to the admins, and a fireplace with risky random rewards. |
| ❌ | 🔴 Hard | [Die Burg](modules/burg.md) | German-language castle location above one village, with a chat courtyard, a tower that gives charm (or kills you), and a tavern selling food and drink for gold. |
| ❌ | 🔴 Hard | [Die Wolkeninsel](modules/wolkeninsel.md) | German-language role-play location for Apollon's castle (`burg`) pack: a castle garden leading to a misty "cloud island" with a pavilion and a chat area reserved for in-character talk. |

## Castle

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [The castle](modules/castle.md) | English translation of the German `burg` module: a castle above one village with a chat courtyard, a tower that gives charm (or kills you), and a tavern selling food and drink. |
| ❌ | 🔴 Hard | [The cloudisland](modules/cloud.md) | A role-play chat location in the Castle module's garden: a short walk to an island in a fog-covered pond with its own commentary area. |

## Circulum Vitae

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Circulum Vitae](modules/circulum.md) | A "rebirth" system: once a player has enough dragon kills they can reset their character in a secret forest cave in exchange for a permanent bonus supplied by add-on modules (circulum_giveturns, circulum_atk, circulum_def, circulum_exp, circulumregen, circulumdmgshld). |
| ❌ | 🔴 Hard | [Circulum Vitae - Additional Turns](modules/circulum_giveturns.md) | The example reward module shipped with Circulum Vitae: each pick gives the player extra forest turns every day, permanently. |
| ❌ | 🟢 Easy | [Circulum Vitae - Attack Rewards](modules/circulum_atk.md) | A reward for the Circulum Vitae rebirth system: each time the player picks it, they get extra attack after every dragon kill or rebirth. |
| ❌ | 🟡 Medium | [Circulum Vitae - Damage Shield Reward](modules/circulumdmgshld.md) | A reward for the Circulum Vitae rebirth system that gives the player a permanent damage-shield buff, stronger with each pick. |
| ❌ | 🟢 Easy | [Circulum Vitae - Defense Rewards](modules/circulum_def.md) | A reward for the Circulum Vitae rebirth system: each time the player picks it, they get extra defense after every dragon kill or rebirth. |
| ❌ | 🔴 Hard | [Circulum Vitae - Dwellings Coffer Emptier](modules/circulum_dwcoffer.md) | A helper for the Circulum Vitae rebirth system that empties the gold and gems in all dwellings the player owns when they are reborn, so wealth cannot be parked in a house across a reset. |
| ❌ | 🟢 Easy | [Circulum Vitae - Experience Bonus](modules/circulum_exp.md) | A reward for the Circulum Vitae rebirth system that permanently raises the experience gained from creatures by a percentage per pick. |
| ❌ | 🟡 Medium | [Circulum Vitae - Regen Buff Reward](modules/circulumregen.md) | A reward for the Circulum Vitae rebirth system that gives the player a permanent in-combat regeneration buff, stronger with each pick and with level. |
| ❌ | 🔴 Hard | [Reset Saver - 98%==Character Restorer](modules/circulum_presave.md) | An adaptation of the core Character Restorer for Circulum Vitae: it saves a snapshot of the character just before a rebirth reset, and lets admins restore a snapshot as a new account. |

## Cities

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [City - Amwayr](modules/cityamwayr.md) | Adds a small extra village (default name Amwayr) to the cities travel system, reachable only from configured cities and with most services blocked. |
| ❌ | 🔴 Hard | [City - Generic 1](modules/citygeneric1.md) | A configurable extra city (default name Corinvale) for the cities travel system, with optional DK and Lodge-point access rules, optional "open to everyone" days, and per-service blocking. |
| ❌ | 🔴 Hard | [City - Generic 2](modules/citygeneric2.md) | A configurable extra city (default name Geneva) for the cities travel system, with optional DK and Lodge-point access rules, optional "open to everyone" days, and per-service blocking. |
| ❌ | 🔴 Hard | [City - Generic 3](modules/citygeneric3.md) | A configurable extra city (default name Teserac) for the cities travel system, with optional DK and Lodge-point access rules, optional "open to everyone" days, and per-service blocking. |
| ❌ | 🔴 Hard | [City Creator](modules/city_creator.md) | A framework for defining any number of cities from a superuser editor instead of one module per city. |
| ❌ | 🔴 Hard | [City Funds](modules/cityfunds.md) | An add-on to City Leaders that gives each city a treasury: players can donate gold or gems, the elected leader can set a daily tax on citizens, and the Hall of Fame lists the richest cities. |
| ❌ | 🔴 Hard | [City Guards](modules/cityguards.md) | An add-on to City Leaders/City Funds: the leader can spend the city treasury to hire guards who intercept every PvP attack in that city. |
| ❌ | 🔴 Hard | [City Images](modules/cityimages.md) | Shows a picture at the top of each village's description, configured per city. |
| ❌ | 🔴 Hard | [City Leaders](modules/cityleaders.md) | Lets the citizens of each city elect a leader through a revolt/campaign/vote cycle. |
| ❌ | 🔴 Hard | [City Prerequisites](modules/city_prerequisites.md) | An add-on to City Creator that restricts travel to (and valid locations in) each city by dragon kills, alignment, charm, gender or available donation points, and lets players buy permanent access to a city with Lodge points. |
| ❌ | 🔴 Hard | [City Routes](modules/city_routes.md) | An add-on to City Creator that limits which cities can be travelled to from each city, so you can build route networks. |
| ❌ | 🔴 Hard | [City Weather](modules/city_weather.md) | A daily weather report for the realm, the Shades and (optionally) each individual city. |
| ❌ | 🔴 Hard | [Stables addon](modules/stablesaddon.md) | Lets an admin turn on the core stables (mount shop) in any village managed by `cityprefs`, with per-village stable name and all the stable-keeper texts customisable. |
| ❌ | 🔴 Hard | [Unique Forests](modules/uniqueforests.md) | Lets each city have its own renamed forest with a custom description, for example a desert. |
| ❌ | 🔴 Hard | [Village Dragon Killers](modules/villagedkers.md) | Shows each village's most recent dragon killer in its village description: "The local villagers are busy erecting a statue to the latest dragon killer of their community". |

## Clan

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Clan Approval](modules/clanadminapproval.md) | Requires staff approval before a newly founded clan can use its clan hall. |
| ❌ | 🔴 Hard | [Clan Automatic DK Rewards](modules/clandkrewards.md) | Pays clan members a reward of gold and/or gems from the clan vault (clanvault module) after each dragon kill, with an optional extra bonus for fast DKs. |
| ❌ | 🔴 Hard | [Clan Avatars](modules/clan_avatars.md) | Lets clan leaders upload an image as their clan's avatar for a gem fee. |
| ❌ | 🔴 Hard | [Clan Barracks](modules/clanbarracks.md) | Lets a clan leader buy a clan dormitory where members can log out safely (like the inn), chat, change a poster, drink at a small bar and play gambling games the leader has hired entertainers for. |
| ❌ | 🔴 Hard | [Clan Buffs](modules/clanbuffs.md) | Clans pool gems into a "buff bank" and spend them on a shared "Clan Aura" combat buff for all members, upgradable in attack, defence, life drain, damage reflection, regeneration and duration, up to an infinite-duration buff. |
| ❌ | 🔴 Hard | [Clan Bulletins](modules/bulletin.md) | A clan newsletter: clan leaders (and optionally officers) can send a mail to every clan member who joined the clan mailing list, and members can read the most recent bulletins. |
| ❌ | 🔴 Hard | [Clan Christmas Trees](modules/clantrees.md) | A seasonal clan event: clans buy a Christmas tree for their hall and members decorate it with turns, gold and gems. |
| ❌ | 🔴 Hard | [Clan Colliseum](modules/colliseum.md) | A turn-based clan cooperative fight: officers register a battle, 3–10 clan members sign up, and they take turns (one hit each, passed along by mail) against a huge arena monster. |
| ❌ | 🔴 Hard | [Clan Forge](modules/clanforge.md) | Clan members can forge custom-named weapons and armour for gems, equip them or put them in a clan shop for other members to buy, and compete in forge-level Hall of Fame lists. |
| ❌ | 🔴 Hard | [Clan Member Cap](modules/clanmembercap.md) | Puts a ceiling on how many players a clan can hold. |
| ❌ | 🔴 Hard | [Clan Moderation](modules/clanmoderate.md) | Lets clan leaders (and officers, if Clan Options allows) delete comments from their own clan hall chat, using a copy of the core moderation screen. |
| ❌ | 🟢 Easy | [Clan News](modules/clannews.md) | Shows the latest news items about a clan's members in that clan's hall. |
| ❌ | 🔴 Hard | [Clan Options](modules/clanoptions.md) | Gives clan leaders a small options page (minimum dragon kills, auto-accept of applicants, officer access) and a private "High Fountain" chat room for leaders and officers. |
| ❌ | 🔴 Hard | [Clan PvP Contest](modules/clanpvpcontest.md) | Runs a recurring contest in which clans compete for the most PvP wins. |
| ❌ | 🔴 Hard | [Clan PvP Tracking](modules/clanpvptrack.md) | Counts every player's lifetime PvP wins and shows clan rankings by total PvP wins in the Hall of Fame and in each clan hall. |
| ❌ | 🔴 Hard | [Clan Pyramid](modules/clanpyramid.md) | A clan-versus-clan territory game: three grid-map pyramids that clans try to capture by breaking through walls and beating guardians, then defend against other clans. |
| ❌ | 🔴 Hard | [Clan Ranks](modules/clanranks.md) | Lets each clan define its own rank titles, up to 30 numbered ranks, instead of the fixed Applicant / Member / Officer / Leader / Founder names. |
| ❌ | 🔴 Hard | [Clan Training Room](modules/trainingroom.md) | A training room in the clan hall where clan members fight a Black Knight for a fixed experience reward, paid for in gold (or gems at higher DKs), with a cooldown of several days between sessions. |
| ❌ | 🔴 Hard | [Clan Turn Training (enhanced)](modules/clantrain.md) | A clan hall training room where members convert forest fights plus gold directly into experience, at three difficulty levels. |
| ❌ | 🔴 Hard | [Clan Vault for gems and gold](modules/clanvault.md) | A shared clan treasury for gold and gems. |
| ❌ | 🔴 Hard | [Clan War System](modules/clanwar.md) | An admin-run war between two named factions. |
| ❌ | 🔴 Hard | [Clan War Vault](modules/clanwarvault.md) | A clan gold pool for the Clan Pyramid game: members donate gold, and the leader (or officers, if allowed) spend it on clan attack and defense points, which Clan Pyramid uses for wall-breaking and wall strength. |
| ❌ | 🟡 Medium | [Clanabteilungen (Clan Departments)](modules/clanabteilungen.md) | A German-language module that adds two rooms to the clan hall: a suggestion room (a chat board) and a vaulted cellar where a dwarf treasurer lets players lock away gold permanently in exchange for permanent attack/defence bonuses, plus a once-a-day random "recess in the wall" with mostly bad effects. |
| ❌ | 🔴 Hard | [Clans HoF](modules/clanhof.md) | Hall of Fame pages for the Clan Pyramid module: clan points per clan, pyramid kills per player and clan points earned per player, both server-wide and for the player's own clan. |
| ❌ | 🟡 Medium | [Dragon kill requirement for guild leaders](modules/dkreq4gldldrs.md) | Prevents players with too few dragon kills from founding a new clan. |
| ❌ | 🟡 Medium | [Internal Clan Description](modules/inclandesc.md) | Lets a clan leader (and optionally officers) write a description that only clan members see at the top of the clan hall. |
| ❌ | 🔴 Hard | [Upgrade Pyramids](modules/pyramidupgrade.md) | A one-time database migration for upgrading an older Clan Pyramid install, moving clan kill/point data to the separate Clan HoF module and deleting obsolete data. |
| ❌ | 🔴 Hard | [Vault Guardian](modules/vaultguardian.md) | Lets players break into other clans' vaults (from the clanvault module) to steal gold and gems, and lets clan leaders hire a demon guardian from a sorcerer to protect their own vault. |
| ❌ | 🔴 Hard | [Vessa's Clan Gem Shop](modules/vessaclan.md) | A clan-hall version of Vessa's gem exchange. |

## Clan add-on

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Clan Weapon and Armor](modules/clanwa.md) | A clan blacksmith that sells one-time upgrades for the player's current weapon and armor. |
| ❌ | 🔴 Hard | [War Castle Plains](modules/warplains.md) | An unfinished skeleton for a clan castle-war map ("The War Plains"). |

## Clanwar

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Bloodbank - Addon](modules/warbloodbank_addon.md) | A clanwar add-on for the bloodbank module: during a clan war, players can give "war blood" to Vladimir to earn Sneak Points for their clan's side, with a growing risk of dying. |
| ❌ | 🔴 Hard | [Frosty the Snowman - Addon](modules/warfrosty_addon.md) | A clanwar add-on for the Frosty the Snowman village event. |
| ❌ | 🔴 Hard | [Grassy Field - Addon](modules/wargrassyfield_addon.md) | A clanwar add-on for the Grassy Field forest event: during a clan war, the player can attack a member of an opposing side there for Sneak Points. |
| ❌ | 🔴 Hard | [War Potions](modules/warpotion_addon.md) | Add-on to CortalUX's clan war pack. |

## Coins

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Coins Module](modules/coins.md) | A light collecting side-game: players find rare coins in the forest one at a time and can sell some of them at a village coin shop. |

## Collectibles

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Collectibles Editor](modules/collecteditor.md) | The admin side of the Collectibles set: it creates the collectibles tables and gives superusers an editor to add, edit and delete the souvenirs sold in the Collectibles Shop. |
| ❌ | 🔴 Hard | [Collectibles Shop](modules/collectshop.md) | Up to seven village souvenir shops selling purely decorative collectibles for gold and gems. |

## Commentary

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Call for Moderator](modules/callformod.md) | Adds a "Call for moderator" link to every commentary box. |
| ❌ | 🟡 Medium | [Hide Meaningless Appo Codes](modules/meaninglesscode.md) | Strips backtick ("appo") formatting codes from commentary posts when they don't mean anything, so stray codes don't clutter chat. |
| ❌ | 🟡 Medium | [Nice Comments Comment Sanitizer](modules/nicecomments.md) | Rewrites chat shorthand and shouting in commentary into more in-character text (for example "lol" becomes an emote, "u" becomes "you", ALL CAPS gets lowered). |
| ❌ | 🟡 Medium | [Online Chat Icon](modules/onlinechaticon.md) | Puts a small status icon in front of every commentary line showing whether the poster is offline, online elsewhere, or online in the same chat area. |

## Companions

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟡 Medium | [Companions Rarity](modules/comprarity.md) | Makes each mercenary-camp companion available only on some days, by a per-companion percentage chance, modelled on the Mount Rarity module. |
| ❌ | 🟡 Medium | [Mass Companion Healing](modules/mch.md) | Adds a "Heal all companions" option to the mercenary camp so players with several injured companions can heal them in one step. |
| ❌ | 🔴 Hard | [Subordinates by rank](modules/companions_rank_bleach.md) | Written for a Bleach-themed server: at each new day, players are given free companion "subordinates" (fighters, healers and kidou/magic casters) according to their dragon-kill rank, up to a cap based on dragon kills. |

## Converter

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Doppleganger Converter](modules/dopplegangerconvert.md) | A one-time migration tool for upgrading the Doppleganger module from a version before 5.0 to 5.x, which packs most per-player prefs into one serialized `allprefs` value. |
| ❌ | 🔴 Hard | [Fruit Orchard Converter](modules/orchardconvert.md) | One-time migration tool for upgrading from the old Fruit Orchard (pre-5.0, like the `orchard` 2.0 in this repo) to DaveS's "Orchard XL" 5.x, which stores all player data in a single serialized `allprefs` pref. |
| ❌ | 🔴 Hard | [Jobs Converter](modules/jobsconvert.md) | A one-time migration tool for upgrading the old Jobs module (before 5.0) to DaveS's "Jobs Plus" 5.0, which stores player data in a single serialized `allprefs` pref. |
| ❌ | 🔴 Hard | [Lost Ruins Converter](modules/lostruinsconvert.md) | A one-time migration tool for upgrading the Lost Ruins module from a pre-5.0 version (separate prefs) to 5.x (a single serialized `allprefs` pref). |
| ❌ | 🔴 Hard | [Lumberyard Converter](modules/lumberyardconvert.md) | A one-time migration tool for upgrading the Lumber Yard from a pre-5.0 version (separate prefs) to 5.x (a single serialized `allprefs` pref). |
| ❌ | 🔴 Hard | [Musicshop Converter](modules/musicshopconvert.md) | A one-time migration tool that moves pre-5.0 Music Shop data (about 40 separate prefs per player) into the single serialized `allprefs` pref that musicshop 5.x uses. |
| ❌ | 🔴 Hard | [Signet Converter](modules/signetconvert.md) | A one-time migration tool for servers upgrading the Signet Series dungeons from a pre-5.0 release. |
| ❌ | 🔴 Hard | [Trading Converter](modules/tradingconvert.md) | A one-time admin tool that migrates player data from the old Trading module (separate prefs per good) to DaveS's modified Trading 5.x, which stores everything in a single serialized `allprefs` pref. |
| ❌ | 🟡 Medium | [treeguard Converter](modules/treeguardconvert.md) | A one-time admin tool that migrates Tree Guard data from versions before 5.0 (separate prefs) to the 5.x format (one serialized `allprefs` pref). |

## Darkhorse Game

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Black Jack Game for DarkHorse](modules/game_black_jack.md) | Adds a simple blackjack game to the old man's table in the Dark Horse Tavern. |
| ✅ | — | [Dice Game for DarkHorse](modules/game_dice.md) | A simple gambling game with the old man in the Dark Horse Tavern: both sides roll one die up to three times, highest kept roll wins the bet. |
| ✅ | — | [Five Sixes Dice Game](modules/game_fivesix.md) | A jackpot dice game at the Dark Horse Tavern: pay a small fee to roll five dice; five sixes wins the growing jackpot, three or four sixes win a share of it. |
| ✅ | — | [Stones Game for DarkHorse](modules/game_stones.md) | A gambling game at the Dark Horse Tavern: the old man draws pairs of coloured stones from a bag, and the player bets on whether pairs will match or not. |

## Der Platz der Voelker

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [PdV - Apfelschuss](modules/pdvapfelschuss.md) | A German player-versus-player festival stall for the Platz der Voelker: one player pays to shoot an arrow at an apple on another player's head (or deliberately at the head). |
| ❌ | 🔴 Hard | [PdV - Begegnungen](modules/begegnungen.md) | Random flavour encounters ("Begegnungen") on the Platz der Völker, the festival square of the German skills/competition system. |
| ❌ | 🔴 Hard | [PdV - Der Platz der Völker](modules/wettkampf.md) | German-language "Square of the Peoples": the hub of the Fertigkeiten (skills) system. |
| ❌ | 🔴 Hard | [PdV - Diebstahl](modules/pdvdiebstahl.md) | German pickpocket system for the Platz der Voelker: a player "goes on a theft tour" and the next eligible player who walks onto the square is either robbed or catches the thief, who is fined from the bank. |
| ❌ | 🔴 Hard | [PdV - Erzieherin](modules/pdverzieherin.md) | German festival stall where a governess teaches manners: players trade gems for charm points, up to 250 charm. |
| ❌ | 🔴 Hard | [PdV - Hütchenspieler (Shell Game Hustler)](modules/hspieler.md) | A German-language stall for the "Platz der Völker" festival square (wettkampf module): Trajan the shell-game hustler lets players bet gold on finding a pea under one of three cups and hires out henchmen for gems. |
| ❌ | 🔴 Hard | [PdV - Missionar](modules/pdvmissionar.md) | German festival stall for the Vanthira race: a "missionary" converts players of other races into Vanthira by killing them, and frees "slaves of Ramius" for gems. |
| ❌ | 🔴 Hard | [PdV - Schmied](modules/pdvschmied.md) | German festival stall where two travelling smiths permanently improve the player's current weapon or armor once. |
| ❌ | 🔴 Hard | [PdV - Spezialhändler, Fertigkeitenitems](modules/fertitemhaendler.md) | An unfinished (version 0.1) trader stall for the Platz der Voelker festival that sells items giving permanent bonuses to the Fertigkeiten skills. |
| ❌ | 🔴 Hard | [PdV - Tätowierer](modules/pdvtaet.md) | German festival stall run by the troll Phral: players buy free-text tattoos on 35 body locations, which then show in their bio. |

## Donator Rewards

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟢 Easy | [Player Gifting Module](modules/playergifts.md) | Gives every player a one-time gift of gems and/or gold with a message at their next new day, e.g. |

## Dragon

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟢 Easy | [Dragon PowerUp](modules/dragonup.md) | Replaces the Green Dragon with one of five named variants that have altered stats. |

## Dragon Expansion

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Dragon Egg Library](modules/dlibrary.md) | Part of the Dragon Eggs expansion: a library that shows which town locations are open for dragon-egg research today and a "wall" of the allies players have met. |
| ❌ | 🔴 Hard | [Dragon Egg Points](modules/dragoneggpoints.md) | The currency of the Dragon Eggs expansion: players earn a Dragon Egg Point for each egg they destroy (including one per dragon kill) and can spend points at several town locations. |
| ❌ | 🔴 Hard | [Dragon Eggs Docks](modules/docks.md) | Part of the Dragon Eggs expansion: a fishing area reached from the forest, with a bait shop, dock fishing, a deep-sea fishing ship with a map, fishing leaderboards and a server-wide record fish. |
| ❌ | 🔴 Hard | [Dragon Eggs Expansion](modules/dragoneggs.md) | A large expansion for players past a set number of dragon kills: they get a few "research" turns per day to search up to 25 town locations for dragon eggs. |
| ❌ | 🔴 Hard | [Dragon Eggs Jail](modules/djail.md) | Part of the Dragon Eggs expansion: a forest sheriff who may arrest players, a village jail (used only when the separate `jail` module is not installed), and a paid "Deputy" job that protects the player from arrest and gives extra turns. |
| ❌ | 🔴 Hard | [Order of the Inner Sanctum](modules/sanctum.md) | Part of the Dragon Eggs expansion: an invitation-only club. |
| ❌ | 🔴 Hard | [Rumors](modules/rumors.md) | Part of the Dragon Eggs expansion: while searching for dragon eggs, players pick up "rumors" (quests) that they dispel at a fixed place in town for charm, gems or dragon egg points. |
| ❌ | 🔴 Hard | [The Sheldon Gang](modules/sheldon.md) | Part of the Dragon Eggs expansion: players can join an outlaw gang in the forest, then use a hideout in one village to chat and go on a daily raid for gold, gems or turns, at the risk of jail, losing gold, or fights with the police and sheriff. |

## Dragon Mods

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Dragon Buffercizer](modules/dragonbuffercizer.md) | Lets the admin change how the Green Dragon's attack, defense and hit points are calculated, and optionally gives the dragon a fire-breath buff. |

## Dragonkill

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟢 Easy | [Keep Favor](modules/keepfavor.md) | A tiny module that lets players keep their favor with Ramius (`deathpower`) through a dragon kill instead of having it reset. |
| ❌ | 🟢 Easy | [Keep Money](modules/keepgold.md) | Lets players keep a percentage of their gold on hand and/or in the bank through a dragon kill. |

## Dragonpoint Spending

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Forest Fight value for dragonpoints](modules/dkspent_ffsvalue.md) | Changes how dragon points buy forest fights: instead of the core "+1 forest fight per point", a forest-fight purchase costs several dragon points (using saved points from the Save Points module). |
| ❌ | 🔴 Hard | [Save dragonpoints](modules/dkspent_savepoints.md) | Adds a "Save Points" option to the dragon-point spending page so players can bank dragon points for later. |
| ❌ | 🔴 Hard | [Site points for dragonpoints](modules/dkspent_sitepoints.md) | Lets players spend dragon points on donation ("site") points on the new-day dragon-point page. |

## Dwellings

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Additional Keys](modules/additionalkeys.md) | An add-on for the Dwellings pack that lets owners buy extra keys for their dwelling at a "Keymaker", raising its key limit. |
| ❌ | 🔴 Hard | [Castle Dwellings](modules/dwcastles.md) | Adds castles as an expensive, high-DK dwelling type for the Dwellings system. |
| ❌ | 🔴 Hard | [City Property Values](modules/citypropvalue.md) | Makes dwellings cost more (or less) depending on the city they are built in, through per-city gold and gem multipliers. |
| ❌ | 🔴 Hard | [Coffers only for Dwelling Owner](modules/owncof.md) | Small add-on for the Dwellings system that hides the coffers link inside a dwelling from everyone except its owner. |
| ❌ | 🔴 Hard | [Dwelling additionalrooms](modules/additionalrooms.md) | Adds an "Interior Designer" shop where dwelling owners buy extra rooms (inventory items of class "Rooms"). |
| ❌ | 🔴 Hard | [Dwelling Editor](modules/dwellingseditor.md) | The superuser editor for the Dwellings system: list, create, edit and delete dwellings, manage their keys, read their commentary and coffer logs, and edit per-dwelling and per-type object prefs from other dwelling modules. |
| ❌ | 🔴 Hard | [Dwelling Key Holders](modules/dwkey_holders.md) | Adds a "Key Holders" page inside dwellings that lists everyone who currently holds a key. |
| ❌ | 🔴 Hard | [Dwelling Open House Policy](modules/dwopenhouse.md) | Lets a dwelling owner buy (with donation points) an "open house" policy so that anyone can walk in without a key. |
| ❌ | 🔴 Hard | [Dwelling Upkeep](modules/upkeep.md) | Makes dwelling owners pay regular maintenance (turns, gold and gems) on their dwellings. |
| ❌ | 🔴 Hard | [Dwellings Antiplunder](modules/dwellings_antiplunder.md) | Lets a player log out as a night guard at a dwelling's coffers. |
| ❌ | 🔴 Hard | [Dwellings Coffer Ban](modules/coffer_ban.md) | Lets a dwelling owner stop specific key holders from using the dwelling's coffers, with a mailed reason. |
| ❌ | 🔴 Hard | [Dwellings Core](modules/dwellings.md) | The framework for player housing. |
| ❌ | 🔴 Hard | [Dwellings Cost Copper](modules/dwcostcopper.md) | Adds copper from the `metalmine` module as an extra building cost for Dwellings. |
| ❌ | 🔴 Hard | [Dwellings Cost Dragon Egg Points](modules/dwellingscostde.md) | Lets dwelling types cost Dragon Egg Points (from the Dragon Eggs expansion) in addition to gold and gems. |
| ❌ | 🔴 Hard | [Dwellings Cost Iron](modules/dwcostiron.md) | Adds iron from the `metalmine` module as an extra building cost for Dwellings. |
| ❌ | 🔴 Hard | [Dwellings Cost Mithril](modules/dwcostmithril.md) | Adds mithril from the `metalmine` module as an extra building cost for Dwellings. |
| ❌ | 🔴 Hard | [Dwellings Cost Site Points](modules/dwellingscostsp.md) | Lets dwelling types cost donation (site) points in addition to gold and gems. |
| ❌ | 🔴 Hard | [Dwellings Cost Stone](modules/dwcoststone.md) | Adds stone from the `quarry` module as an extra building cost for Dwellings. |
| ❌ | 🔴 Hard | [Dwellings Cost Wood](modules/dwcostwood.md) | Adds wood from the `lumberyard` module as an extra building cost for Dwellings. |
| ❌ | 🔴 Hard | [Dwellings Plunder The Dwelling](modules/dwellings_plunder.md) | Lets players break into other players' dwellings in the same village to steal gold from the coffers. |
| ❌ | 🔴 Hard | [Dwellings PvP](modules/dwellings_pvp.md) | Allows player-vs-player attacks on characters sleeping in dwellings, and lets dwelling owners hire guards that make their dwelling immune. |
| ❌ | 🔴 Hard | [Faerie Tree Dwellings](modules/faerietrees.md) | A dwelling type for Sixf00t4's Dwellings system: faerie trees that only characters of the Faerie race can establish and enter. |
| ❌ | 🔴 Hard | [Farmhouse Dwellings](modules/farmhouses.md) | A dwelling type for Sixf00t4's Dwellings system: farmhouses, a mid-priced home with more keys and bigger coffers than the basic types, available from 3 dragon kills. |
| ❌ | 🔴 Hard | [Furniture Store](modules/furniture.md) | A shop in the Dwellings hamlet that sells chairs, tables and beds for player dwellings. |
| ❌ | 🔴 Hard | [Itemssystem for Dwellings](modules/dwitems.md) | A village shop ("Maeher's Household Supply") selling furnishings for player dwellings. |
| ❌ | 🔴 Hard | [Shacks as dwellings](modules/dwshacks.md) | Adds shacks, the cheapest dwelling type, to the Dwellings system. |
| ❌ | 🔴 Hard | [User controlled inns as dwellings](modules/dwinns.md) | A dwelling type that lets players own and run an inn. |

## Eliwoods Module

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Die Hoehle (Waldspecial) (The Cave, forest special)](modules/elis_special_hoehle.md) | German forest special: the player finds a hollow in a rock, which is either a small treasure or a hidden cave with an altar of gold and rings where greed is often fatal. |
| ❌ | 🟡 Medium | [Forestfindmount](modules/elis_forestfindmount.md) | Forest special in which a player without a mount sees a young wild animal (a random entry from the mounts table) and can try to catch it with a rope. |
| ❌ | 🟡 Medium | [Kampfspezialisierung - Basismodul (Fighting Specialization - Base Module)](modules/elis_fightspec.md) | Framework (German) that makes each player pick a "fighting specialization" (e.g. |
| ❌ | 🟢 Easy | [Seltene Rüstungen (Rare Armours)](modules/elis_rarearmors.md) | On random "rare days" (default 1 in 20), Pegasus's armour shop sells a much stronger set of armors: every item gets defense 16–30 instead of 1–15, at high prices. |
| ❌ | 🟢 Easy | [Seltene Waffen (Rare Weapons)](modules/elis_rareweapons.md) | On random "rare days" (default 1 in 20), MightyE's weapon shop sells a much stronger set of weapons: every item gets damage 16–30 instead of 1–15, at high prices. |

## Equipment Shop

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Equipment Buffs](modules/mysticalshop_buffs.md) | Add-on for the Equipment Shop (`mysticalshop`) that lets admins define combat buffs and attach one to each shop item. |
| ❌ | 🔴 Hard | [Equipment Shop](modules/mysticalshop.md) | A large admin-stocked shop selling magical rings, amulets, weapons, armor, cloaks, helmets, gloves, boots and miscellaneous items that permanently change attack, defense, charm, max HP, turns and favor. |

## Event

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟢 Easy | [Death](modules/death.md) | A random event that simply kills the player (drinking a strange vial, or a bucket of acid falling on them) with no choice and no way to avoid it. |

## Exclusive

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [BBCodes](modules/bbcodes.md) | Lets staff and selected players use BBCode tags (bold, underline, overline, italic, strike, blink, links) in commentary. |

## FAQ

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟢 Easy | [FAQ - Add Your Own](modules/faq_addown.md) | Lets the admin add a custom FAQ section and a "Site Rules" page by typing text into the module settings, without editing any files. |

## Fertigkeiten - Wald

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Der Fluss](modules/fluss.md) | German weather-dependent forest event for the Fertigkeiten skill system ("The River"): a lost player finds a river and can swim (or, in cold weather, walk across the ice) to save time, using a series of swimming skill checks. |
| ❌ | 🔴 Hard | [Die Fallgrube (The Pit Trap)](modules/fallgrube.md) | German forest special for the "Fertigkeiten" (skills) system: the player falls into a concealed pit and must climb out (a Climbing skill check), wait, shout for help or give up. |
| ❌ | 🔴 Hard | [Die Jagd (The Hunt)](modules/jagd.md) | A German-language forest event for the "Fertigkeiten" (skills) system: the player stalks a game animal and shoots it with a bow, using their Bogen (bow) and Schleichen (sneaking) skills. |
| ❌ | 🔴 Hard | [Die Kutsche (The Runaway Coach)](modules/kutsche.md) | A German-language forest event for the "Fertigkeiten" skill system: a runaway coach comes down the road. |
| ❌ | 🔴 Hard | [Pilze, Kräuter und Beeren](modules/pilze.md) | German skill-based forest event: players find mushrooms, herbs or berries, try to identify them with their cooking/herbalism skill, and either eat them in battle for buffs (or poison) or sell them to the lizard Phsela in the Küchenhaus on the Platz der Voelker. |

## Forest

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟢 Easy | [Auto Level Up](modules/autolevel.md) | An opt-in player preference that levels the character up automatically after a winning fight once they have enough experience, instead of challenging their master at the training ground. |
| ❌ | 🟡 Medium | [Banking Eagle](modules/bankeagle.md) | An "Instant Bank" link in the forest: an eagle carries all the player's gold (and optionally gems) to the bank without returning to the village. |
| ❌ | 🔴 Hard | [City Themed Creatures](modules/citythemedcreatures.md) | Lets admins tie forest creatures to a city so that, in that city's forest, location-specific monsters replace generic ones. |
| ❌ | 🟡 Medium | [Companion Heal](modules/companionheal.md) | Lets players heal their companions at the forest Healer's Hut, using the same pricing formula as the core mercenary camp. |
| ❌ | 🟡 Medium | [Creature Weapon and Armour Drop](modules/creature_weapondrop.md) | Lets admins give individual creatures a named weapon and/or armour that the player may pick up after defeating them. |
| ❌ | 🔴 Hard | [Crying Fairy](modules/cryingfairy.md) | A long, multi-day quest for high-DK players: the fairy Lexa asks the player to gather materials for a magical machine across several other modules' locations, which turns out to be a trap. |
| ❌ | 🟢 Easy | [Donator Kills](modules/donatorkills.md) | Gives players donation points for every fight they win. |
| ❌ | 🔴 Hard | [Door Arena](modules/doorarena.md) | A forest gold sink for high-level players: pay a fee to fight a shapeshifter copy of yourself behind one of three doors, winning gems if you survive. |
| ❌ | 🟢 Easy | [Dragon AI Script](modules/dragon_aiscript.md) | Lets the admin give the Green Dragon a creature AI script, the same kind of PHP snippet the core supports for normal creatures. |
| ❌ | 🟢 Easy | [Dragon Any Level](modules/dragonanylevel.md) | Lets players seek out the Green Dragon before level 15. |
| ❌ | 🔴 Hard | [Dragon Place](modules/dragonplace.md) | Makes the Green Dragon live in a different forest each day (per player), so level 15 players have to find the right village's forest. |
| ❌ | 🔴 Hard | [Flawless Fight Cap](modules/flawlesscap.md) | Limits how many flawless forest fight rewards (the extra turn for taking no damage) a player can earn per day. |
| ❌ | 🟡 Medium | [Forest Banking Vulture](modules/forestbankvulture.md) | A secret, keyboard-only shortcut in the forest (a port of the banking vulture from LoRD): pressing "B" in the forest deposits all gold on hand into the bank. |
| ❌ | 🔴 Hard | [Forest Nav for Golinda](modules/golinda_eznav.md) | Convenience add-on for the core Golinda healer: once a player has paid Golinda for the day, the forest's normal healer link is replaced by a direct "Visit Golinda" link. |
| ❌ | 🔴 Hard | [Forst Modification inspired by XChrisX](modules/forestmod.md) | Convenience navs in the forest: a "Complete Healing" link that heals without visiting the healer, and "till the end" search links that fight a forest creature automatically to the finish. |
| ❌ | 🟡 Medium | [Forst Modification inspired by XChrisX for 1.1.1 DP Version](modules/forestmod_new.md) | 1.1.1+ version of forestmod: adds a "Complete Healing" link in the forest and "till the end" search links that use core forest.php's own `auto=full` support. |
| ✅ | — | [Gnomish Outhouse](modules/outhouse.md) | A joke forest location with a paid and a free toilet. |
| ❌ | 🟡 Medium | [Instant Banking](modules/instabank.md) | Adds "Eagle Banking" links to the forest so players can deposit gold into the bank without walking back to the village. |
| ❌ | 🔴 Hard | [Isolde Banking](modules/isoldebanking.md) | A forest nav to call Isolde, an Elwetritsche (a Palatinate folklore bird), who carries all the player's gold to the bank, with a small chance of mishaps. |
| ❌ | 🟢 Easy | [Item Drop Module](modules/itemdrop.md) | Creatures killed by veteran players occasionally drop a rare weapon or armour that replaces the player's current one. |
| ❌ | 🟡 Medium | [Keep Track of Monster Kills](modules/monsterkills.md) | Counts each player's forest monster kills and adds a "Most Monster Kills" Hall of Fame page. |
| ❌ | 🟢 Easy | [Mini Bosses](modules/miniboss.md) | Once per dragon kill, players reaching a set level must defeat a "mini boss" before they can keep training or fight the Green Dragon. |
| ❌ | 🟢 Easy | [Mount Summoning](modules/mountsummon.md) | Lets players switch their mount's combat buff off and on for free at the healer, for those who want to fight without their mount's help. |
| ❌ | 🔴 Hard | [Ocean Quest](modules/oceanquest.md) | A large quest area reached from the forest: the Docks, with fishing, a pub, a trade store and ships. |
| ❌ | 🔴 Hard | [Penguin Overlord](modules/penguin.md) | A once-per-dragon-kill forest boss: the player visits a penguin city and fights the radioactive Penguin Overlord, whose stats scale from the player's own. |
| ❌ | 🟢 Easy | [Poveas's Pheasant Hunt](modules/poveas.md) | A forest side activity: buy a hunting dog, a bow and arrows, then spend a few daily hunting turns for small random rewards (gold, experience, favor, stats, gems) or minor penalties. |
| ❌ | 🟡 Medium | [The Desert](modules/desert.md) | Turns the forest of one chosen city into a desert: new description, desert-only creatures, an experience bonus and no forest special events there. |
| ❌ | 🔴 Hard | [Witch Hut](modules/witchhut.md) | German-language forest shop ("Das Hexenhaus") where a witch sells extra forest fights, a guaranteed forest special, a random potion, and gem-priced resets of once-per-day actions (master challenge, dragon search, flirting, outhouse, bard, lottery). |

## Forest Events

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟡 Medium | [Alien Encounter](modules/alienencounter.md) | A comic forest event: two small green aliens beam down. |
| ❌ | 🔴 Hard | [Hidden Chest](modules/hiddenchest.md) | A forest event that gives the player a private chest in the woods for storing gold and gems that survives dragon kills (with a chance to forget it). |

## Forest Specials

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟢 Easy | [12 year olds beat up players](modules/kids.md) | A forest event that punishes veteran players: once a player has `dks` dragon kills, a gang of 12-year-olds with bats takes away some permanent max hitpoints. |
| ❌ | 🟡 Medium | [Adventures of 2 Warriors](modules/twowarriors.md) | A joke forest event about two named warriors (by default the author's friends Lykidy and Nightsflame). |
| ❌ | 🔴 Hard | [Alignment Events](modules/alignmentevents.md) | A once-a-day forest event that presents one of 12 small moral choices (spiders, a sinking boat, a lion with a thorn, Red Riding Hood, Hansel and Gretel…). |
| ❌ | 🟡 Medium | [Altar](modules/altar.md) | A forest event with an altar holding six items. |
| ❌ | 🟢 Easy | [Annoying Kid](modules/annoyingkid.md) | A one-page joke event in the forest and on travel: a warrior shoves a whining kid, and the player either picks up a dropped gem or is knocked into a ditch. |
| ❌ | 🔴 Hard | [Anti-Acronymist Movement](modules/antiacronym.md) | A humorous forest event: a mob of scholars is about to launch a chat-speak (or leet-speak) user into the sky on a giant firework. |
| ❌ | 🔴 Hard | [Aris Stones](modules/stones.md) | A forest event at "Aris' Spring" where players can win one of 20 unique magic stones; each stone gives its owner a daily new-day effect (mostly good, one cursed). |
| ❌ | 🔴 Hard | [Aris Stones HoF](modules/stones_hof.md) | A Hall of Fame page listing the 20 "Aris' Stones" and which player currently owns each one. |
| ❌ | 🔴 Hard | [Aris' Stones](modules/aris_stones.md) | Twenty unique magic stones found at a forest/travel spring, each owned by one player at a time and giving a bonus every new day (one is cursed). |
| ❌ | 🟢 Easy | [Battered Shrine](modules/batteredshrine.md) | A forest event where a knight at a dragon-ravaged shrine asks for a gem; in return a squire archer accompanies the player for a number of combat rounds. |
| ❌ | 🟢 Easy | [Bee Hive](modules/beehive.md) | A one-page forest event: the player breaks open an old bee hive and either gains or loses 2 forest fights. |
| ❌ | 🔴 Hard | [Bellerophontes' Turm](modules/bellerophontes.md) | A long German-language forest event: the player tries to reach the tower of the Greek hero Bellerophon and then chooses how to approach it. |
| ❌ | 🔴 Hard | [Black Unicorn](modules/blunicorn.md) | A forest event where the player must fight a Black Unicorn and can try to capture it as a mount. |
| ❌ | 🟢 Easy | [Bluff Fight](modules/blufffight.md) | A forest event where a man in a Green Dragon costume guards a cave of treasure. |
| ❌ | 🟢 Easy | [Bluspring's Encounter](modules/bluspring.md) | A forest event for players who already challenged their master today: beat Bluspring at a small contest and you may challenge your master again. |
| ❌ | 🟢 Easy | [bobcat](modules/bobcat.md) | A one-line event: a bobcat stalks the player, who drops a gem while running away. |
| ❌ | 🟢 Easy | [Brambles](modules/brambles.md) | A short, purely negative forest event: the player stumbles into a bramble patch and loses half their hitpoints and a tenth of their forest fights. |
| ❌ | 🔴 Hard | [Bridge of Death](modules/bridge.md) | A Monty Python and the Holy Grail spoof: the bridgekeeper asks three questions. |
| ❌ | 🟡 Medium | [Brothers in Arms](modules/brother.md) | Forest event where an old wandering warrior challenges the player to chess. |
| ❌ | 🟢 Easy | [Bubble](modules/bubble.md) | A mostly harmful forest event based on the "bubbles of evil" from the Wheel of Time books. |
| ❌ | 🟢 Easy | [Butter Cup](modules/buttercup.md) | A tiny forest event: the player naps among flowers and either heals 5 hitpoints or loses a forest fight. |
| ❌ | 🔴 Hard | [Cave of Mystery](modules/mysterycave.md) | A once-per-day forest event where the player can enter a cave and get one of ten random outcomes, from a free new day or gems to losing all gold and turns. |
| ❌ | 🟢 Easy | [Coin Flip](modules/coinflip.md) | A forest event where a dwarf offers a coin-flip bet for a fixed amount of gold. |
| ❌ | 🟢 Easy | [Cora im Wald (Cora in the Forest)](modules/cora.md) | A German-language joke forest event: the player finds Cora (a ranting woman, name configurable) stuck in a tree and can help her, taunt her, fight her or walk away. |
| ✅ | — | [Crazy Audrey's Petting Zoo](modules/crazyaudrey.md) | A forest special and occasional village visitor: Crazy Audrey and her baskets of kittens (the animal is configurable). |
| ❌ | 🟢 Easy | [Critter](modules/critter.md) | A short forest event where a shifting, many-coloured "Wolf" either ignores the player, or knocks them out and trades experience for a hit-point boost and gems. |
| ❌ | 🟢 Easy | [Damsel In Distress](modules/distress.md) | Simple forest special. |
| ✅ | — | [Dark Horse Tavern](modules/darkhorse.md) | Core forest/travel special: a hidden tavern in the mist with a bartender who sells information on other players, a commentary area, and an old man who hosts gambling mini-games supplied by other modules. |
| ❌ | 🔴 Hard | [Dark Sorceress](modules/darksorceress.md) | A forest event with a "helpless" young sorceress whose reaction depends on the player's choice and alignment. |
| ❌ | 🔴 Hard | [Das kleine Wesen im Wald (The Little Creature in the Forest)](modules/kleineswesen.md) | A German-language forest event: the player finds a fingernail-sized creature that looks like a known character, the last player (or NPC) who was shrunk. |
| ❌ | 🟢 Easy | [DaVinci the Painter](modules/davinci.md) | A small forest event: a painter offers gold, based on the player's charm, in exchange for sitting for a portrait, which costs a few forest fights. |
| ❌ | 🟢 Easy | [Dead Warrior](modules/deadwarrior.md) | A one-screen forest event: the player trips over a dead warrior and finds a pouch of gold. |
| ❌ | 🔴 Hard | [Deck of Many Things](modules/deckofmanythings.md) | A once-per-day forest event with an old gypsy who, for a price, lets the player draw one of 20 tarot-style cards (inspired by the D&D artifact and NetHack). |
| ❌ | 🟡 Medium | [Deedee's Rich Ogre](modules/richogre.md) | A forest event where the player can follow a careless ogre: either pick up gold he drops or have gold taken by him. |
| ❌ | 🔴 Hard | [Der Fremde (The Stranger)](modules/derfremde.md) | A German-language forest event in which a hooded stranger (Ramius in disguise) confronts the player. |
| ❌ | 🟢 Easy | [Doom and Gloom](modules/doomgloom.md) | A Ramius-themed forest special: on a grey road a ghostly carriage approaches, and the player can pray, wait, or run. |
| ❌ | 🔴 Hard | [Doppleganger](modules/doppleganger.md) | A forest special that honours experienced players: a shapeshifter takes the name, weapon and armour of a random qualifying player and duels whoever meets it, shouting that player's staff-approved battle cries. |
| ❌ | 🔴 Hard | [Dragon Queen](modules/dragonqueen.md) | A multi-step forest event in which the player explores a cavern looking for the Dragon Queen. |
| ❌ | 🔴 Hard | [Dragon Reject](modules/dragonreject.md) | A forest event that gives the player a short-sighted "Dragon Reject" companion, which adds a limited-use special attack to the fight menu. |
| ❌ | 🟢 Easy | [Dragon Tracks](modules/dragontracks.md) | A one-screen flavour event: the player finds fresh dragon tracks in the forest and fails to follow them. |
| ❌ | 🟡 Medium | [Drowning Villager](modules/drowning.md) | A forest event where the player can rescue or ignore a drowning villager. |
| ❌ | 🟡 Medium | [Druid](modules/druid.md) | Forest special where an old druid offers a bowl of broth. |
| ❌ | 🟡 Medium | [Duel of Honor](modules/duelofhonor.md) | A forest event where an offended young nobleman challenges the player to a duel. |
| ❌ | 🟡 Medium | [Dwarf Pak](modules/dwarfpak.md) | Seven small forest events about dwarves (or whoever `nameset` names), shown in a fixed rotation. |
| ❌ | 🔴 Hard | [Dwarven Fight](modules/dwarvenfight.md) | A forest event around a dwarven patrol. |
| ❌ | 🟢 Easy | [Ear Scoop](modules/earscoop.md) | A forest special based on a Chinese fairy tale: a poor old woman offers to sell her silver ear scoop for 10 gems. |
| ❌ | 🟢 Easy | [Elessas Waterfall](modules/elessasfall.md) | A gender-sensitive forest special where the player comes across an elven maiden bathing at a waterfall and can watch, talk to her (male characters) or provoke her (female characters). |
| ❌ | 🟢 Easy | [Ent Grove](modules/entwoods.md) | Forest special modelled on Sneakabout's Troll Bridge: the player finds a "No Trespassing" stone in an ancient grove and may cross, meeting a hostile Ent who can be talked down, tricked, fled from or fought. |
| ❌ | 🟡 Medium | [Ero Sennin - The Perverted Hermit](modules/erosennin.md) | A Naruto-themed forest special: the player finds an old hermit (Jiraiya/"Ero-Sennin") peeping into a bath house and can join him, scold him (and fight his summoned frogs), or walk away. |
| ❌ | 🟡 Medium | [Exhausted Traveller](modules/extrav.md) | Forest and travel special: a traveller offers to swap his blanket-covered mount for yours, sight unseen. |
| ❌ | 🟢 Easy | [Fallen Samurai](modules/fallensam.md) | Tiny forest special: the player finds a dead samurai and takes the gold in his pouch. |
| ❌ | 🟢 Easy | [Fallen Samurai II](modules/fallensam2.md) | Variant of Fallen Samurai where the player also reads the samurai's journal. |
| ❌ | 🟡 Medium | [Ferryman](modules/ferryman.md) | Forest special where a hooded ferryman offers to take the player across a river. |
| ❌ | 🟢 Easy | [Fight vs Dosetsu](modules/dosetsu.md) | An unfinished German forest special template: the sword master Dosetsu can be listened to (experience) or fought. |
| ❌ | 🟢 Easy | [Find Donation Points](modules/finddp.md) | A one-screen forest/travel event in which the player simply finds donation (Lodge) points. |
| ✅ | — | [Find Gems](modules/findgem.md) | Simplest possible special event: the player finds one gem. |
| ❌ | 🟢 Easy | [Find Gems II](modules/findgem2.md) | Replacement for the core Find Gem forest event: the player finds one gem, with one of ten random flavour texts instead of one. |
| ✅ | — | [Find Gold](modules/findgold.md) | Simple special event: the player finds some gold, scaled by level. |
| ❌ | 🟢 Easy | [Find Gold II](modules/findgold2.md) | Replacement for the core Find Gold forest event: the player finds level-scaled gold, with one of ten random flavour texts. |
| ❌ | 🟢 Easy | [Find Gold III](modules/findgold3.md) | An additional (not replacement) find-gold forest event with twelve flavour texts, mostly small rewards for helping someone. |
| ❌ | 🟢 Easy | [Find Lodge Points](modules/findlp.md) | Forest/travel event in which the player finds a coupon worth Lodge (donation) points. |
| ❌ | 🟢 Easy | [Find Potion](modules/findpotion.md) | A forest/travel event where the player trips over a small bottle and can drink it: either a charm boost or the loss of half their hitpoints. |
| ❌ | 🟡 Medium | [Find Ring](modules/findring.md) | Small special event: the player finds a pearl ring and can put it on for a chance at +1 charm or a small HP loss. |
| ❌ | 🟢 Easy | [Find Vial](modules/findvial.md) | A forest/travel event with a glowing bottle by the roadside and five choices, with small random rewards and penalties, some depending on the player's race. |
| ❌ | 🔴 Hard | [Find Weenie Tots](modules/findweenietots.md) | A joke reskin of Find Gold: the player stumbles on "Al's" hidden stash of Weenie Tots and Al pays them to go away. |
| ❌ | 🟡 Medium | [Foil Wench Part 2](modules/foilwench2.md) | A variant of the core Foilwench forest event: for one gem, Foilwench refreshes the player's specialty uses for the day (instead of raising the specialty level). |
| ❌ | 🟡 Medium | [Foil Wench Part 3](modules/foilwench3.md) | A Foilwench variant where she hits the player with a giant "wand": the player's specialty level goes up by one but hitpoints drop to 1. |
| ✅ | — | [Foilwench](modules/foilwench.md) | Classic forest special: an old woman offers to teach the player's specialty in exchange for a gem. |
| ✅ | — | [Forest Fairy](modules/fairy.md) | Classic forest special: a fairy asks for a gem. |
| ❌ | 🟢 Easy | [Forest Fire](modules/forestfire.md) | A one-screen forest event: the forest is on fire and the player loses a forest fight while running away. |
| ❌ | 🟡 Medium | [Forest Fool](modules/forestfool.md) | A silly forest event: a random other player "jumps out of the bushes" and hits the player in the face with a pie, wet trout or similar, and it is reported in the news. |
| ❌ | 🟢 Easy | [Forest Goat](modules/goat.md) | One-screen forest event: after a nap in an abandoned house, a goat follows the player around for 40 combat rounds. |
| ❌ | 🟡 Medium | [Forest Spook](modules/forestspook.md) | A light-hearted forest event: a ghost approaches and the player can yell "Boo!" at it or run away. |
| ❌ | 🟢 Easy | [Forest Turn win/lose](modules/forestturn.md) | Simple forest event that randomly gives or takes one forest fight. |
| ❌ | 🟢 Easy | [Found Snake](modules/foundsnake.md) | A one-screen forest event: the player startles a snake and is bitten, losing a percentage of current hitpoints. |
| ❌ | 🟡 Medium | [Four Sword](modules/foursword.md) | Meant as a forest/travel event where the player pulls a cursed sword from a pedestal and splits into four: three coloured copies join as fighting companions. |
| ❌ | 🟢 Easy | [Fruit Tree](modules/fruittree.md) | A one-screen forest event: the player eats fruit from a tree and either picks up two mildly annoying fly buffs or regains some hitpoints. |
| ❌ | 🟢 Easy | [Geisha Girls](modules/geisha.md) | One-screen forest event: the player chases off a bandit and receives a gold reward. |
| ❌ | 🟢 Easy | [Geisha Wagon](modules/geishawagon.md) | A forest event with mildly adult-themed text: a wagon of Geisha offers "service" for a gem. |
| ❌ | 🟢 Easy | [Gem Giant](modules/gemgiant.md) | A forest event where a giant mugs the player, taking a percentage of their gems (and optionally gold) and some turns. |
| ❌ | 🔴 Hard | [Gem's Gnome](modules/gnomogemme.md) | A forest gambling event: a gnome with a bag of gems lets the player pay gems to guess dice rolls on dice with an increasing number of faces. |
| ❌ | 🟡 Medium | [Get even with the old man](modules/gewtom.md) | A forest event tied to the Dark Horse Tavern's dice game: players who have gambled may catch the old man with cheating gear and beat him to recover part of their dice losses, or wrongly accuse him and be shut out of his games for the day. |
| ❌ | 🟡 Medium | [Get Flu](modules/getflu.md) | A contagious illness: players can catch the flu in the forest or while travelling, which gives a small attack/defence penalty for several game days. |
| ❌ | 🟢 Easy | [Getting Lost](modules/gotlost.md) | One-line forest event: the player gets lost and loses one forest turn. |
| ✅ | — | [Glowing Stream](modules/glowingstream.md) | A classic forest/travel special event: drink from a magic stream for a random reward or a chance of death. |
| ❌ | 🟢 Easy | [Goblin Chest](modules/goblinchest.md) | Forest event: two goblins argue over a chest. |
| ✅ | — | [Gold Mine](modules/goldmine.md) | Forest special event where the player can spend a forest fight digging in an abandoned mine for gold and gems, with a small chance of a deadly cave-in. |
| ❌ | 🟢 Easy | [Goose Walk](modules/goosewalk.md) | One-line forest event: wading through a flock of geese, the player finds some gold. |
| ❌ | 🟢 Easy | [Gopher Hole](modules/gopherhole.md) | One-screen forest event: the player steps into a gopher hole and traps a leprechaun, who pays gold for his freedom. |
| ❌ | 🟡 Medium | [Grassy Field](modules/grassyfield.md) | A core forest event: a peaceful field where the player is fully healed and, if they have a mount, the mount's buff is recharged at the cost of a forest fight. |
| ❌ | 🟢 Easy | [Grave Digger](modules/gravedigger.md) | A short forest event: the player meets the grave digger's corpse cart and may catch an illness that lowers attack and defense for 20 rounds. |
| ❌ | 🟢 Easy | [Guiniveres Smile](modules/smile.md) | A one-page forest event: a noble lady rides past and smiles at the player, who gains 1 charm. |
| ❌ | 🟢 Easy | [Gypsy Camp](modules/gypsycamp.md) | A forest event where the player wanders into a gypsy camp and picks one of eight activities, each a 50/50 gamble on hitpoints, forest fights, charm, gold or a buff. |
| ❌ | 🟢 Easy | [Hall of Myths](modules/hallofmyth.md) | A forest event at a temple altar where the player can pray, offer all their gold, or sacrifice themselves. |
| ❌ | 🟡 Medium | [Heads Hunter](modules/headhunters.md) | An Italian-language forest event in which a masked bounty hunter confronts players with low (evil) alignment and either jails them or fights them. |
| ❌ | 🟢 Easy | [Hollow Tree Finds](modules/hollowtreefind.md) | A short forest event: the player reaches into a hollow tree and finds gems or gold, or gets bitten by a snake and loses forest fights. |
| ❌ | 🟢 Easy | [Hoodlems](modules/hoodlems.md) | A tiny forest event: hoodlems either beat the player up (lose a forest fight) or the player avoids them and gains one. |
| ❌ | 🔴 Hard | [Jail Tease](modules/jailinator.md) | A joke forest event: a retired sheriff offers to jail any player for a day, but if the player names someone, the sheriff only reports the attempt in the news and the player loses alignment. |
| ❌ | 🔴 Hard | [Jewelry Monster](modules/jewelmonster.md) | A forest special fight against a Gorgon-like monster that is weaker the more jewelry (from `jeweler`) the player wears. |
| ❌ | 🔴 Hard | [Lady Erwin - The White Rat](modules/ladyerwin.md) | A forest event in which the player meets a white rat, "Lady Erwin", and can pet, feed, kick or walk away from her. |
| ❌ | 🟢 Easy | [LadyLake](modules/ladylake.md) | A forest event at a sacred lake: the player can gaze at their reflection, which tells them their charm and may raise or lower it, or toss in a gold coin for a small random reward or penalty. |
| ❌ | 🟢 Easy | [Leprechaun](modules/lep.md) | A one-page forest event: the player finds a leprechaun's unattended pot of gold and takes some. |
| ❌ | 🟢 Easy | [Lightning Rod](modules/lightningrod.md) | A harsh forest event: lightning strikes the player's weapon. |
| ❌ | 🔴 Hard | [Lonestrider's Band](modules/thieves.md) | A forest special where the elven thief Lonestrider and his gang demand a share of the player's gems. |
| ❌ | 🟢 Easy | [Lose Bank Gold](modules/losebankgold.md) | A forest special where the player is knocked out and an impostor withdraws some of their bank gold. |
| ❌ | 🟢 Easy | [Lose Gems](modules/losegem.md) | A forest special where the player falls off a cliff and loses some gems. |
| ❌ | 🟢 Easy | [Lose Gold](modules/losegold.md) | A forest special where the player drops all the gold they are carrying. |
| ❌ | 🔴 Hard | [Lost Little Girl](modules/littlegirl.md) | Based on a LORD2 event: the player meets a lost girl in the forest and can escort her. |
| ❌ | 🟡 Medium | [Lost Sorceress](modules/lostsorceress.md) | A forest special where the player meets a lost young sorceress and can help her, ignore her or rob her, each with random rewards or penalties and optional alignment changes. |
| ❌ | 🟢 Easy | [Lu-Tze, History Monk](modules/lutze.md) | A forest and travel random event based on Lu-Tze from Terry Pratchett's Discworld. |
| ❌ | 🟢 Easy | [Mad Shepherd](modules/madshepherd.md) | A forest event where looking at a stray sheep provokes a fight with its shepherd. |
| ❌ | 🟢 Easy | [Magic Clown Chest](modules/clownchest.md) | A forest event with a charm-locked chest. |
| ❌ | 🟢 Easy | [Masked Bandit](modules/maskedbandit.md) | A tiny forest event: a bandit steals a random amount of gold. |
| ❌ | 🟢 Easy | [Maynerd's Dungeon](modules/mayndung.md) | A comic forest event where the player trips a trap and wakes up in a torture dungeon. |
| ❌ | 🟡 Medium | [Mercenaries](modules/mercs.md) | A random event where the player can hire a mercenary for gems; the mercenary is a temporary combat buff. |
| ❌ | 🔴 Hard | [Mieser kleiner Heckenschütze ("Nasty little sniper")](modules/tell.md) | A German-language forest event parodying William Tell: the player may walk through a sunken lane and is either shot by a crossbow bolt, finds gold, or finds a gem. |
| ❌ | 🟢 Easy | [Money Tree](modules/moneytree.md) | A forest event with a tree of "golden leaves": low-level players usually get some gold, higher-level players are more likely to be ambushed by slavers. |
| ❌ | 🟢 Easy | [Morna, a Sandeman W'woman](modules/morna.md) | A forest encounter with a warrior woman grooming a "black unicorn". |
| ❌ | 🔴 Hard | [Mr. Black - The Black Rat](modules/mrblack.md) | A companion event to Lady Erwin: a black rat in the forest who can bless, reward or curse the player, and who hunts down anyone who once kicked Lady Erwin. |
| ❌ | 🔴 Hard | [Mushroom Forest Event](modules/mushrooms.md) | A rewrite of the Mushroom Strength event: the player finds a mushroom patch and may take a bite. |
| ❌ | 🟢 Easy | [mysteriousfighter](modules/mysteriousfighter.md) | A comic forest event parodying the 8-bit Theater web comic: a dim red-armoured fighter is looking for his lost friends. |
| ❌ | 🟢 Easy | [Mystischer See (Mystic Lake)](modules/mysticsea.md) | A German-language forest event: the player finds a mysterious lake and can swim, skip a stone, or look at the weeping willows, each with random rewards or penalties. |
| ❌ | 🟢 Easy | [Old Bridge](modules/oldbridge.md) | A forest event with a rickety bridge over a ravine. |
| ❌ | 🟡 Medium | [Old Hag](modules/oldhag.md) | A forest event where an old hag asks for a gem in exchange for healing, or +1 max HP if the player is already at full health. |
| ❌ | 🔴 Hard | [Old Man](modules/oldman.md) | A forest special with a strange old man who may be harmless, a gambler or an evil necromancer. |
| ❌ | 🟢 Easy | [Oli der Tanzbär (Oli the Dancing Bear)](modules/olibear.md) | A German-language forest event: a small circus woman asks the player to liven up her lazy dancing bear. |
| ❌ | 🔴 Hard | [Pinata](modules/pinata.md) | A green-dragon pinata the player can swat for a random reward or mishap. |
| ❌ | 🟢 Easy | [Pit Of Doom?](modules/pitofdoom.md) | Forest event where the player falls into a spiked pit: usually they land on a corpse and may loot it, sometimes they die. |
| ❌ | 🟡 Medium | [Poked](modules/poked.md) | Small forest event where someone pokes the player and runs off. |
| ❌ | 🟢 Easy | [Pool of Water](modules/pool.md) | Tiny forest event: a clear pool; drinking from it gives a small bonus. |
| ❌ | 🟡 Medium | [Power Bee](modules/powerbee.md) | A tiny random event: a bee stings the player and temporarily raises their current hit points. |
| ❌ | 🔴 Hard | [Prancing Ninny](modules/ninny.md) | A forest event where the player meets a silly prancing man and can trip him (random reward or harm, one outcome is death) or let him be. |
| ❌ | 🟡 Medium | [Punji Stakes](modules/punjistakes.md) | A harsh trap event: the player walks into punji stakes and either dies, loses a random amount of hit points, or avoids them. |
| ❌ | 🔴 Hard | [Pvps to forest fights](modules/pvpstoforest.md) | A forest event where a hobbit woman trades the player's remaining PvP fights for extra forest fights. |
| ❌ | 🟡 Medium | [Quicksand](modules/quicksand.md) | A forest hazard: the player falls into quicksand, loses forest fights while struggling, and is always rescued with 1 hit point left. |
| ❌ | 🟢 Easy | [Rabbit Hole](modules/rabbithole.md) | A one-page forest event: the player either trips in a rabbit hole and loses a forest fight, or avoids it, rests and gains one. |
| ❌ | 🟢 Easy | [Rabid Werewolf](modules/rabidwerewolf.md) | A forest fight event against a rabid werewolf. |
| ❌ | 🔴 Hard | [Rainbow Quest - Hunt for Gold](modules/rainbowquest.md) | A long, multi-day forest quest chasing a leprechaun through fairy-tale scenes (an old witch, a basilisk, a friendly giant, a castle, Pegasus). |
| ❌ | 🟡 Medium | [Random Bounty](modules/rndbounty.md) | A forest event where "the authorities" place a random bounty on the player, which other players can then collect through Dag Durnick's bounty system. |
| ❌ | 🟡 Medium | [Random Doppleganger](modules/randop.md) | A harmless forest joke event: the player meets a "doppelganger" of a random other player and ends up with that player's weapon *name*. |
| ❌ | 🟡 Medium | [Random Encounter](modules/randomencounter.md) | A forest event where the player pokes a bush, startles a sleeping (offline) player, and the two swap weapons in the scuffle. |
| ❌ | 🟢 Easy | [Random Events](modules/rvent.md) | A flavor forest event with five short scenes whose text and small reward depend on whether the player is good, evil or neutral. |
| ❌ | 🟢 Easy | [Random Forest Healer](modules/forestheal.md) | A one-screen forest event: a wandering healer either heals the player a random amount or, as an "evil healer", takes hitpoints away. |
| ❌ | 🟢 Easy | [Raven Swoop](modules/ravenswoop.md) | A short, always-negative forest event: a raven swoops at the player with one of four small penalties. |
| ❌ | 🟢 Easy | [Realm Flavor](modules/realmflavor.md) | A text-only forest event that shows one of 20 short atmospheric scenes (noises, tracks, a raiding party, fairies playing). |
| ❌ | 🔴 Hard | [Riddling Gnome](modules/riddles.md) | A forest event where a gnome asks a riddle from a database of 157 classic riddles. |
| ❌ | 🔴 Hard | [Riddling Gnome (Evil Riddles)](modules/evilriddles.md) | A harsher copy of the core Riddling Gnome (`riddles`) forest special: a correct answer usually pays 10 gems, a wrong answer kills the player. |
| ❌ | 🟡 Medium | [Riding Accident 1.1](modules/ridingaccident.md) | A harsh forest/travel event: a player with a mount loses it permanently; a player without one finds a gem. |
| ❌ | 🔴 Hard | [River Sword](modules/riversword.md) | A forest event, available on days when someone has killed the dragon, where the player spots a sword in a river and trades their weapon for a "River Sword" that is a little better or a little worse. |
| ❌ | 🟡 Medium | [Robin Hood and his band of Merry Men](modules/robinhood.md) | A forest event where Robin Hood demands the gold of wealthier players and gives it to players with empty bank accounts. |
| ❌ | 🔴 Hard | [Ruin World 1: Advanced Weapons Shop](modules/ruinworld1.md) | A forest special (also reachable from the Lost Ruins module) that drops the player into a modern gun shop. |
| ❌ | 🔴 Hard | [Ruin World 2: Dinosaur World](modules/ruinworld2.md) | A large forest special (also a Lost Ruins location) set in a land of dinosaurs: a native village market, a cave with a dinosaur and eggs that hatch into dinosaur mounts, a pterodactyl hunt, and a plain with a shaman and magic flowers. |
| ❌ | 🔴 Hard | [Ruin World 3: The Pyramid](modules/ruinworld3.md) | A low-risk, graphical maze forest special (also a Lost Ruins location): the player walks around a pyramid to find the entrance, then explores an inner chamber with an urn and an altar that grants a blessing for an offering. |
| ❌ | 🟢 Easy | [Samurai](modules/samurai.md) | A very generous forest event: below level 15 the player gains a full level for their remaining turns; at level 15 they get a large gold payment. |
| ❌ | 🟢 Easy | [Save Fairy](modules/savefairy.md) | A tiny forest event: the player frees a fairy from a spider web and gains 1 charm. |
| ❌ | 🔴 Hard | [Secret Cave](modules/jonescave.md) | A three-part forest adventure, a parody of the opening of an Indiana Jones film: hire two guides, reach a cave, fight spiders, swing over a pit and escape a boulder with an artifact. |
| ❌ | 🟢 Easy | [Showing Off](modules/showoff.md) | A small forest event where the player meets a crowd and may show off: usually they gain charm and gold, sometimes they get pelted with tomatoes and lose charm. |
| ❌ | 🔴 Hard | [Sicilian Encounter (a PrincessBride Parody)](modules/sicilian.md) | A Princess Bride parody forest event: a Sicilian kidnapper challenges the player to a battle of wits over two glasses of wine, one poisoned. |
| ❌ | 🟢 Easy | [Small Girl](modules/smallgirl.md) | A small forest event: a lost girl asks to be walked back to the village. |
| ❌ | 🟢 Easy | [Small Hut](modules/smallhut.md) | A small forest event (converted from a 0.9.7 event): an injured player finds a hut, which may contain a peasant woman offering healing tea. |
| ❌ | 🟡 Medium | [Smiythe the Smith](modules/smith.md) | A travelling blacksmith who, for 1 gem, tries to improve the player's weapon or armor by +1. |
| ❌ | 🟢 Easy | [Solar Eclipse](modules/solar.md) | A small forest event: a solar eclipse happens; watching it may give or cost a few turns, ignoring it costs 5 HP. |
| ❌ | 🟡 Medium | [Spelling Bee](modules/spellingbee.md) | A humorous forest event where the player stumbles onto a stage and must spell three words correctly to win a spelling bee hosted by a snobbish bee, or can attack the bee instead. |
| ❌ | 🟡 Medium | [Squash a Fairy](modules/squashfairy.md) | A small comic forest event: the player sits or steps on a fairy. |
| ❌ | 🟡 Medium | [St. Patrick's Day Leprechaun](modules/stpatsday.md) | A short three-step forest quest: meet a leprechaun who lost his pot of gold, find the pot, return it and choose gold or gems as a reward. |
| ❌ | 🟡 Medium | [Staggering Warrior](modules/staggeringwarrior.md) | A forest event in which a struggling figure turns out to be a reanimated skeleton. |
| ❌ | 🟢 Easy | [Stonehenge](modules/stonehenge.md) | The classic forest special: a stone circle the player can step into for an unpredictable result, from extra gems or max HP to instant death. |
| ❌ | 🟡 Medium | [Strange Box](modules/strangebox.md) | A once-a-day forest event: the player finds a box with a button and may push it to gain or lose a stat. |
| ❌ | 🔴 Hard | [Strigoi Tower](modules/strigoitower.md) | A multi-visit forest quest (at least six visits, one per game day) through a vampire's tower: find a stake, fight an Obliviax, search the library and bedroom for keys and clues, clear the bats, and finally kill Strigoi the Vampire for gold, gems, experience and a bio title. |
| ❌ | 🟢 Easy | [Stumble](modules/stumble.md) | A one-page forest event: the player trips, hits their head and loses a share of max hitpoints, then finds gems if they survive. |
| ❌ | 🟢 Easy | [Sudden Storm](modules/suddenstorm.md) | A one-page forest event where a storm costs the player forest turns. |
| ❌ | 🔴 Hard | [Tattoo Monster](modules/tatmonster.md) | A forest fight against a three-headed beast whose strength depends on how many tattoos the player has bought from Petra: more tattoos make it weaker. |
| ❌ | 🟢 Easy | [The Balrog](modules/balrog.md) | A rare, hard forest boss for veteran players: a Balrog attacks near the village. |
| ❌ | 🔴 Hard | [The Corpse in the Forest](modules/forestcorpse.md) | A forest event with a freshly killed animal by the trail. |
| ❌ | 🟡 Medium | [The Dragon Attacks](modules/dragonattack.md) | Pushes players who linger at level 15 into fighting the Green Dragon: after a grace period, the dragon can swoop down in the forest or while travelling and carry them to its cave. |
| ❌ | 🟢 Easy | [the Flower](modules/theflower.md) | A tiny forest event: the player finds wild flowers and either gains or loses 1 charm. |
| ❌ | 🟡 Medium | [The Flu](modules/theflu.md) | Players can catch the flu in the forest, while travelling, or from a sick clan member. |
| ❌ | 🟡 Medium | [The Haunted Museum](modules/haunted.md) | A forest event where the player falls into an underground museum and picks a door: small gold or charm rewards, a long-lasting combat buff, or a tough mummy fight. |
| ❌ | 🟡 Medium | [The Mad Hatter](modules/madhatter.md) | A once-per-day forest event with a mad dwarf in a giant hat. |
| ❌ | 🟡 Medium | [The Mad Monk](modules/madmonk.md) | A forest event where the player finds a monk in a ruined tower. |
| ❌ | 🔴 Hard | [The Punishers - Swift and Sharp](modules/punishers.md) | A forest event where a vigilante group (default "ANBU") stops the player and reacts to their alignment: evil players must fight, neutral ones are let go, good ones are healed. |
| ❌ | 🟢 Easy | [The RSP gnome](modules/rspgnome.md) | A forest special event where a three-armed gnome challenges the player to rock-paper-scissors for gold. |
| ❌ | 🔴 Hard | [The Squirrel Lady](modules/squirrellady.md) | A two-part event: in the village a mad lady (Lady Kate Grillet) complains that squirrels stole her bird feeder; later the same day the player may meet the squirrels in the forest and fight or bribe them. |
| ❌ | 🟢 Easy | [The Strange Rock](modules/rock.md) | A small forest event: the player trips over a rock that may hold gold or bounce back and cost charm. |
| ❌ | 🟡 Medium | [The Villain's Cave](modules/villain.md) | A forest and travel event where the player is knocked out and wakes up tied to a table in the cave of Balufac, a would-be world ruler who explains his evil plan. |
| ❌ | 🟡 Medium | [The Wandering Holy Man](modules/wanderingholyman.md) | A forest event where an old holy man asks for donations for an orphan school. |
| ❌ | 🟢 Easy | [Thunder Storm](modules/thunderstorm.md) | A forest event where the player is caught in a storm and may catch a cold or the flu, costing forest fights on the following days. |
| ❌ | 🟡 Medium | [Toji, the Breathless Trooper](modules/toji.md) | A forest event where the player finds a dead trooper and can search his body for a random reward (gold, experience, a turn, or permanent attack/defense) or a penalty (damaged weapon/armor). |
| ❌ | 🟢 Easy | [Travelers](modules/travelers.md) | A short forest event: the player shares a drink at a stream with another traveler and gains 1 charm. |
| ❌ | 🟡 Medium | [Trogdor the Burninator](modules/trogdor.md) | A joke forest event (Homestar Runner's Trogdor): investigating a strange light either gets the player burninated (killed) or gives them a gem. |
| ❌ | 🔴 Hard | [Two Fighters](modules/twofighters.md) | A forest event where the player finds two men fighting, each claiming the other is a bandit. |
| ❌ | 🟢 Easy | [Vampire Lord](modules/vampirelord.md) | A forest event where the player can visit a vampire lord's castle once and beg for strength, vitality or wealth, at the cost of permanent max hit points. |
| ❌ | 🟡 Medium | [Village Idiot Pak](modules/villageidiot.md) | Six short forest encounters with the Village Idiot, shown in rotation (1 through 6, then back to 1). |
| ❌ | 🟢 Easy | [Violet Pond](modules/violetpond.md) | A one-screen forest event: the player catches Violet (or Seth, for female players) skinny dipping in a pond, is caught watching, and loses 1 charm. |
| ❌ | 🟢 Easy | [Wannabe Knight 1](modules/wannabe1.md) | A one-screen forest event: a "Wannabe Knight" attacks, the player's armour protects them, he runs away, and the player gains 2% of their current experience. |
| ❌ | 🟢 Easy | [Wannabe Knight II](modules/wannabe2.md) | A forest event where the player fends off a Wannabe Knight (gaining 2% experience) and can chase him for a random result, from more experience or gold to death. |
| ❌ | 🟢 Easy | [Waterfall](modules/waterfall.md) | A forest special where a hidden trail leads to a waterfall. |
| ❌ | 🟢 Easy | [Weather Plus](modules/weatherplus.md) | A forest special (modelled on Stonehenge) where the player finds a weather-control staff with a button. |
| ❌ | 🟢 Easy | [Well of Enutorf](modules/wellenutorf.md) | A forest special where the player finds a golden wishing well and can throw in 1, 2 or 3 gems (or the salesman's rare gold coin) for a random good or bad result. |
| ❌ | 🟡 Medium | [White Screen of Death](modules/whitesod.md) | A joke forest encounter: the "White Screen of Death" (a nod to blank-page server errors) attacks as a monster matched to the player's stats and may steal forest turns during the fight. |
| ❌ | 🟢 Easy | [Wishingwell](modules/wishingwell.md) | A simple forest special: the player finds a wishing well with a slide and wishes for power, speed, experience or wealth, with a mix of small rewards and penalties. |
| ❌ | 🔴 Hard | [Witches Garden](modules/witchgarden.md) | Forest special from Kalazaar's arena package where players collect potion ingredients (monkhood, basilisk venom, hemlock, mandrake, obsidian dragon scale) from a witch's walled garden, either by asking politely or by stealing. |
| ❌ | 🟡 Medium | [Zork](modules/zork.md) | A once-per-day forest special parodying the Zork text adventure: in the growing dark the player must make three right choices before a Grue finds them. |

## Forest Specials - Holiday

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟢 Easy | [Easter Egg](modules/easteregg.md) | A forest special where the player finds a painted egg. |

## Forums

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [phpbb Integration](modules/phpbb.md) | When a new game account is created, also creates a matching user in a phpBB (2.x-style) forum database. |
| ❌ | 🔴 Hard | [SMF Integration](modules/smfbridge.md) | When a new game account is created, also creates a matching member in a Simple Machines Forum (SMF 1.x) database with a random temporary password, and mails the forum login to the player at their first new day. |

## Games

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Mad Max](modules/madmax.md) | "Mad Max - TwentyOne", a multi-player bluffing dice game (the German drinking game *Mäxchen*) played turn by turn inside the `playergames` parlor. |
| ❌ | 🔴 Hard | [Minesweeper](modules/minesweeper.md) | A classic Minesweeper game played in the village for forest turns, with gold rewards and best-time Hall of Fame lists. |
| ❌ | 🔴 Hard | [Player Games](modules/playergames.md) | A "Gameparlor" framework for turn-based multiplayer games between players. |
| ❌ | 🔴 Hard | [UNO](modules/uno.md) | A multiplayer UNO card game played turn by turn through the playergames parlour. |
| ❌ | 🔴 Hard | [Word Python](modules/wordpython.md) | A turn-based storytelling game for the `playergames` parlor: players take turns adding one sentence each to a shared story. |

## Garden

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟢 Easy | [Garden Sounds](modules/gardensounds.md) | Adds an occasional random atmosphere line (birds, wind, a squirrel, children playing, etc.) to the gardens page. |

## Gardens

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Diancecht's Waterfall](modules/dianfall.md) | A Gardens location where a druid lets a living player pay gems to resurrect a dead player, or give some of their own favor with Ramius to a dead player. |
| ❌ | 🟢 Easy | [Frog Pond](modules/frogpond.md) | Flavour-only location in the gardens: a "Frog Pond" link shows one of five short random scenes. |
| ❌ | 🟡 Medium | [Gaerten der Rassen](modules/rassengaerten.md) | A German-language module meant to add race-only roleplay gardens (Elves, Humans, Dwarves, Trolls, Dark Elves) to the Gardens, each with its own description and commentary. |
| ❌ | 🟢 Easy | [Garden Bench](modules/gardenbench.md) | Flavour-only gardens location: "Sit on a bench" shows one of six short random scenes. |
| ❌ | 🟡 Medium | [Garden Party](modules/gardenparty.md) | A scheduled event for the Gardens: during a set time window the barkeep runs a party (default: a birthday party) selling cake and drinks. |
| ❌ | 🔴 Hard | [Garden Pond](modules/gardenpond.md) | A pond in the gardens where players can relax or swim once a day each for random small rewards or mishaps (turns, healing, gold, gems, short buffs, hitpoint and charm losses). |
| ❌ | 🔴 Hard | [Gardener](modules/gardener.md) | A once-per-day quiz that teaches the rules of the Gardens chat area: a gardener asks a true/false question about Gardens etiquette and rewards correct answers with gold or a gem. |
| ❌ | 🟢 Easy | [Gardens Roster](modules/gardensroster.md) | Shows a line in the gardens listing which logged-in players are currently there ("Looking around the Gardens you see..."). |
| ❌ | 🟢 Easy | [Gartenareale (Garden Areas)](modules/gardenareas.md) | German-language module that adds four extra roleplay chat areas to the gardens, each with a short description and its own commentary section. |
| ❌ | 🔴 Hard | [Lily Pond](modules/lilypond.md) | A once-a-day spot in the gardens where a sober player can relax by a pond for a small random bonus. |
| ❌ | 🟢 Easy | [Tale Teller](modules/taleteller.md) | Flavour only: a storyteller in the Gardens who tells one of 14 darkly twisted fairy tale summaries at random. |
| ❌ | 🔴 Hard | [Temple of Shadow and Light](modules/temple.md) | A forest event where players help or harm people in distress to shift their alignment and earn points, and a temple in the Gardens where those points buy specialty uses, attack or defense. |
| ❌ | 🟢 Easy | [the Tablet](modules/tablet.md) | Flavour only: a memorial stone tablet in the Gardens dedicated to the heroes of a city who fell to the Green Dragon. |
| ❌ | 🟢 Easy | [Topiary](modules/topiary.md) | A flavour-only page in the Gardens describing hedges trimmed into shapes. |
| ❌ | 🟢 Easy | [Wooden Horse](modules/woodenhorse.md) | A tiny flavour addition to the gardens: the player can sit on a children's wooden horse and gets one of three short humorous texts. |

## General

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟢 Easy | [About Page Server Info](modules/aboutinfo.md) | Lets the admin add free text (with HTML and colour codes) to the game's About page without editing `about.php`. |
| ❌ | 🟢 Easy | [Activity Core](modules/activity.md) | A small core module that keeps a per-player pool of "activity turns" for other modules to spend. |
| ❌ | 🟢 Easy | [Additional Bioinfos](modules/additionalbioinfos.md) | Lets players add extra free text and simple physical details (age, height, eye and hair colour) to their bio, set from their preferences page. |
| ❌ | 🔴 Hard | [Advertising](modules/advertising.md) | Framework for showing banner ads on every page, with an approval queue for user-submitted banners and a Hunter's Lodge option for players to pay donator points to opt out of ads. |
| ❌ | 🔴 Hard | [Advertising -- Amazon](modules/advertising_amazon.md) | Ad provider for the `advertising` module that supplies Amazon Associates banners tagged with your tracking ID. |
| ❌ | 🔴 Hard | [Advertising -- Google](modules/advertising_google.md) | Ad provider for the `advertising` module that serves Google AdSense text/image ads, plus optional Google conversion tracking on the signup page. |
| ❌ | 🔴 Hard | [Advertising -- SplitReason](modules/advertising_splitreason.md) | Ad provider for the `advertising` module that supplies two SplitReason (merchandise store) affiliate banners. |
| ❌ | 🔴 Hard | [Alignment Buffs](modules/alignmentbuffs.md) | Gives a daily combat buff based on how good or evil the player is. |
| ❌ | 🟡 Medium | [Alignment for HoF](modules/alignmenthof.md) | Adds a Hall of Fame page that ranks players by their Alignment Core value, most good first. |
| ❌ | 🔴 Hard | [Alternate Currencies](modules/altcurrency.md) | Adds admin-defined extra currencies (for example "Salt") that players find in the forest and in battle, trade at the bank, and that other modules can price items in. |
| ❌ | 🔴 Hard | [Alternate Titles](modules/atitles.md) | Lets admins define dragon-kill titles (and in theory shop weapons and armour) that depend on the player's alignment and race. |
| ❌ | 🟡 Medium | [AutoResurrection](modules/autoresurrection.md) | Marks dead characters as alive again after a number of real-time days, even if the player has not logged in, so they come back as PvP targets. |
| ❌ | 🔴 Hard | [Avatars](modules/avatars.md) | Lets players show an avatar picture in their bio, either by entering an image URL in preferences or by uploading a GIF/JPG/PNG to the server, with optional admin approval. |
| ❌ | 🔴 Hard | [Background Music](modules/background_music.md) | Plays a looping music file on the login (home) page via an HTML `<embed>` tag. |
| ❌ | 🟡 Medium | [Battlepics](modules/battlepics.md) | Shows a picture of the opponent at the top of battle pages, chosen by creature name and level, with default pictures for forest, graveyard, master and PvP fights. |
| ❌ | 🟢 Easy | [Bio: Last On](modules/bio_laston.md) | Adds a "Last On" line to player bios showing when that player was last online, as a relative date (e.g. |
| ❌ | 🔴 Hard | [Bio: Personal Website](modules/perws.md) | Players can enter a personal website name and URL in their preferences, which is shown as a link in their bio; staff can ban individual URLs. |
| ❌ | 🟡 Medium | [Bio: Show Weapon/Armor](modules/bioequip.md) | Shows the weapon and armor names of the player whose bio is being viewed. |
| ❌ | 🟢 Easy | [Calendar](modules/calendar.md) | Adds an in-game fantasy calendar (named months and weekdays) that advances one day per game day and is announced on new day and in the village. |
| ❌ | 🟢 Easy | [Carry over turns](modules/turns.md) | Unused forest fights carry over to the next game day, up to a configurable limit. |
| ❌ | 🟢 Easy | [Chains from the Shades](modules/chains.md) | A penalty for being resurrected: a resurrected player may wake up wrapped in chains that weaken them in combat for a number of rounds. |
| ❌ | 🟡 Medium | [Change Player](modules/changeplayer.md) | A developer utility, with no player-facing content. |
| ❌ | 🔴 Hard | [City Preferences Addon](modules/cityprefs.md) | A library/editor module that gives each city an id so other modules can store per-city settings (`prefs-city` object prefs). |
| ❌ | 🔴 Hard | [Collapsible Content Sections](modules/collapse.md) | Lets players fold away blocks of page text and nav sections with a small [-]/[+] handle, remembering their choice. |
| ❌ | 🟢 Easy | [Configure Starting Equipment](modules/configstartingeq.md) | Lets the admin change the names of the starting weapon and armor from the usual "Fists" and "T-Shirt". |
| ❌ | 🟡 Medium | [Creature Addon](modules/creatureaddon.md) | Adds per-creature extras in the creature editor: bonus hit points, attack, defence and gold, a description and an image shown when the creature is encountered, and an intended gem-drop chance (which does not work). |
| ❌ | 🟢 Easy | [Creature Targets](modules/creaturetargets.md) | Lets admins give a creature up to six "hit areas" (e.g. |
| ❌ | 🔴 Hard | [Credits](modules/credits.md) | Adds a "Credits" link to every page footer that opens a popup listing the authors of the server's active modules, with a per-author view of their modules. |
| ❌ | 🟢 Easy | [Date Display on Index](modules/timeindex.md) | Shows the current real-world date ("Today is: Monday the 1st of January, 2007") on the login page. |
| ❌ | 🟡 Medium | [Default Commentary Color Selection](modules/defaultcolor.md) | Lets each player choose a default colour code that is automatically put in front of their chat lines, and a separate one for emotes. |
| ❌ | 🔴 Hard | [Disaster Strikes](modules/disaster.md) | Lets a volcano or tornado strike one of the villages, either started by an admin or at random. |
| ❌ | 🟢 Easy | [DK DonationPoints](modules/dpafterdk.md) | A German module that gives a random number of donation points for every dragon kill, with bigger amounts for veterans. |
| ❌ | 🟢 Easy | [Donation Day](modules/donationday.md) | Hands out free donation points: a few every new day and more for each dragon kill. |
| ❌ | 🟡 Medium | [Dragonkill Sum Display](modules/dksum.md) | Shows a line on the login page with the total number of dragon kills on the server, worded like "Soaring high over {city}, you can see {count} Dragon banners whipped about in the wind." |
| ❌ | 🟡 Medium | [DragonKills & Reg Users](modules/dkreguser.md) | Shows two lines on the login (index) page: the total number of dragon kills on the server and the number of registered players. |
| ❌ | 🔴 Hard | [Easter Egg Hunt](modules/easteregghunt.md) | An unfinished letter-collecting competition: players gather lettered eggs and redeem words ("codes") at the Easter Bank for points shown in a Hall of Fame list. |
| ❌ | 🟡 Medium | [Edelsteine (An- und Verkauf) (Gem Trading)](modules/gemverkauf.md) | German-language module that lets the gypsy in the village buy and sell gems for gold from a shared server-wide stock. |
| ❌ | 🔴 Hard | [Election System](modules/election.md) | Mayoral elections run from the Town Finance City Hall. |
| ❌ | 🟢 Easy | [Estates Refund](modules/refund.md) | A one-off migration helper for servers that removed an Estates/housing district: every player who owns a house gets a fixed gold and gem refund once, on their next new day, with a system mail explaining why. |
| ❌ | 🟡 Medium | [External Links](modules/extlinks.md) | Adds up to five admin-defined external links (forums, wiki, Discord and so on) to the nav bar on the login page, the villages and/or the Shades. |
| ❌ | 🟡 Medium | [External Links v2](modules/extlinks2.md) | Adds a JavaScript drop-down menu bar of up to 20 admin-defined external links, grouped by heading, to every page of the game (including the login page). |
| ❌ | 🔴 Hard | [FAQ for Classic Server](modules/faq_central_server.md) | Example module from the lotgd.net Classic Server that adds a "Customs on this Server" page to the FAQ. |
| ❌ | 🔴 Hard | [Fertigkeiten](modules/fertigkeiten.md) | Base module of the German "Fertigkeiten" (skills) system. |
| ❌ | 🟡 Medium | [Game Day Accumulation](modules/daysave.md) | Lets players bank the game days they miss while offline (up to a cap) and use them later for extra new days. |
| ❌ | 🟢 Easy | [Game Setting (special)](modules/gameset.md) | For servers that do not want races or specialties: forces every player's race and specialty to fixed values (default "Human" and a dummy specialty code `AA`), so the race and specialty choice screens are skipped. |
| ❌ | 🟢 Easy | [Gift for a Date](modules/gforadate.md) | Gives every player a gem gift at their first new day on an admin-chosen date, with an admin-written reason. |
| ❌ | 🟡 Medium | [Gravatar](modules/gravatar.md) | Shows each player's Gravatar (looked up by their registered email address) on their bio page. |
| ❌ | 🟡 Medium | [Guido the Goblin](modules/guido.md) | Stops players with a negative bank balance (bank debt) from fighting the Green Dragon until they pay the debt from gold on hand. |
| ❌ | 🔴 Hard | [Hall of Fame: Clan Dragon Kills](modules/hofclandk.md) | Adds a Hall of Fame page ranking clans by the total dragon kills of their members. |
| ❌ | 🟢 Easy | [Hit Counter](modules/hitcount.md) | Shows a simple hit counter on the login (index) page and counts each view. |
| ❌ | 🔴 Hard | [Improbable Travel Agents](modules/catapult.md) | A comic travel agency (from Improbable Island) that catapults the player to any other village for gold. |
| ❌ | 🔴 Hard | [Information Center](modules/infocenter.md) | A small popup help/info system: an "Information Center" link in every page footer opens a contents page with up to ten admin-written text pages, optional FAQ/petition links and up to five extra external links. |
| ❌ | 🔴 Hard | [Language Selector](modules/languageselect.md) | Adds a language dropdown to the home (login) page and to the character creation form, using the server's configured language list. |
| ❌ | 🔴 Hard | [Lays](modules/lays.md) | In the spirit of LoRD, counts how many times each player has "got laid" with their lover. |
| ❌ | 🔴 Hard | [Liver Cirrhosis](modules/cirrhosis.md) | A long-term consequence for heavy drinking at the inn (drinks module): accumulated drunkenness can give the player cirrhosis, which slowly eats max hitpoints until a donor liver is found or bought from a shady dealer in the forest. |
| ❌ | 🔴 Hard | [LotGD Forum](modules/forum.md) | A message-board forum inside the game: category parents containing forums, threads with replies, signatures, tag-lines, post counts and optional avatars, with admin tools for creating, locking, moving, deleting and pruning. |
| ❌ | 🔴 Hard | [Magic Mirror](modules/magicmirror.md) | A small AJAX "chat room" that opens in a popup window from the character stats panel. |
| ❌ | 🟡 Medium | [Map](modules/mapmodule.md) | Shows an admin-supplied map image of the game world on its own page, linked from the village and the login page. |
| ❌ | 🔴 Hard | [Market Place](modules/marketplace.md) | A German-language cross-server chat area ("Marktplatz von Renais"): several chat rooms whose comments are stored on a central remote server shared by multiple LotGD games. |
| ❌ | 🔴 Hard | [Marriage](modules/marriage.md) | The original CortalUX marriage system: players propose, marry, divorce and (optionally) flirt in a "Loveshack" before they may propose. |
| ❌ | 🔴 Hard | [Messenger Contacts](modules/messengercontacts.md) | Lets players enter AIM, Yahoo, MSN, ICQ and web page contacts in their preferences and shows them as icons or text in their bio. |
| ❌ | 🔴 Hard | [MightyE Blogs Public Release](modules/mightyblogs.md) | A simple staff/news blog inside the game. |
| ❌ | 🔴 Hard | [Moderate Roleplay](modules/mod_rp.md) | Tools for roleplay moderators: they can post "system" narration lines into any commentary area under a blank NPC account, and add a custom description text to each village. |
| ❌ | 🟢 Easy | [Moons](modules/moons.md) | Flavour module that tracks up to three moons with their own lunar cycles and shows their phases. |
| ❌ | 🔴 Hard | [Most Populated Cities](modules/popcities.md) | Adds a Hall of Fame page ranking the villages by how many players have them as home city. |
| ❌ | 🔴 Hard | [Most Recent Accounts](modules/recentaccounts.md) | Adds a "Most Recent Accounts" page linked from the Warrior List, listing the newest characters that have no dragon kills yet and are still young. |
| ❌ | 🔴 Hard | [MotD on News Page](modules/newsmotd.md) | Shows the most recent Message of the Day at the top of the Daily News page. |
| ❌ | 🟢 Easy | [Mount Age](modules/mountage.md) | Mounts grow older each game day; old mounts sometimes tire (shorter buff) and very old mounts can die of old age. |
| ❌ | 🟡 Medium | [Mouse Over Script](modules/mouseover.md) | Adds tooltip pop-ups to the weapon and armor lines in the character stats showing their attack/defense and value, using the bundled domTT JavaScript library. |
| ❌ | 🔴 Hard | [Multiklassen (german)](modules/multispeciality.md) | A database-driven specialty ("class") system: instead of one module per specialty, admins create any number of classes with up to `anw` combat skills each in an in-game editor. |
| ❌ | 🟡 Medium | [Navigation Demon](modules/navigationdemon.md) | A self-service "fix my navs" tool. |
| ❌ | 🔴 Hard | [Navigation Demon - Test](modules/navdemon_test.md) | A test helper for the Navigation Demon module: gives staff a page with no navigation links so they can see the demon's recovery link appear. |
| ❌ | 🟡 Medium | [New Day Pop-Up](modules/newdaypopup.md) | Opens a pop-up window at each player's new day, showing either an admin-chosen URL or an admin-written text (MotD style) with an optional image. |
| ❌ | 🔴 Hard | [Newbie Island](modules/newbieisland.md) | Puts new characters in a separate, simplified starting village ("Isle of Wen") with extra turns, healing and no death until they choose to leave. |
| ❌ | 🟢 Easy | [Newbie Turns](modules/newbieturns.md) | Gives players extra forest turns during their first days (since the last dragon kill), tapering off each day. |
| ❌ | 🟡 Medium | [Oneliners](modules/oneline.md) | Shows a random joke one-liner on the login (index) page. |
| ❌ | 🟡 Medium | [Poke](modules/poke.md) | Adds a "Poke User" link to player bios that sends the target a "You have been poked" mail. |
| ❌ | 🟡 Medium | [Prize Mount](modules/prizemount.md) | Rewards donations with temporary use of a special mount: each $5 donated gives a number of game days with the prize mount, after which the player's old mount comes back. |
| ❌ | 🔴 Hard | [Rainy Weather Addon](modules/rainyweather.md) | Adds a falling-rain JavaScript animation to every village page. |
| ❌ | 🔴 Hard | [Random Quotes](modules/quotes.md) | Shows a random quote in the page header or footer, with a quote editor and a way for staff to "quote" lines straight from commentary. |
| ❌ | 🟡 Medium | [Registration Date](modules/regdate.md) | Records the date and time each new character is created and shows it on their bio page. |
| ❌ | 🟢 Easy | [Restore Specialty](modules/restorespecialty.md) | A repair tool for corrupted databases: on each player's next new day it rewrites their specialty skill points from their level, once per player. |
| ❌ | 🟢 Easy | [Resurrection Abuse Protection](modules/dieabuse.md) | Stops players from using a resurrection to get a full set of forest fights back: after a resurrection the player only gets the forest fights they had left when they died, minus a penalty. |
| ❌ | 🔴 Hard | [RSS News Feeds](modules/rss.md) | Publishes RSS 2.0 feeds of the daily news, who's online, and Messages of the Day. |
| ❌ | 🔴 Hard | [Rucksack und Equipment (german)](modules/rsequip.md) | German-language backpack popup for Antic's item system: lists the player's items and lets them drop or give items to other players. |
| ❌ | 🟢 Easy | [Save turns](modules/sturns.md) | Lets players "bank" game days they missed: if the server has had more new days than the player has taken, a "Newday" link lets them take the missed ones later. |
| ❌ | 🔴 Hard | [Show Modules link on Home page](modules/modules.md) | Adds a "Module Info" link to the login page that lists the server's installed modules. |
| ❌ | 🔴 Hard | [Slap Challenge](modules/slap.md) | A dueling-glove PvP challenge: a player who finds a glove can "slap" others from their bio page, which mails them a challenge; if accepted, the challenged player logs out and the challenger can attack them from the PvP list regardless of level. |
| ❌ | 🟢 Easy | [SysAdmin's Birth Day Gifts module](modules/adminsbday.md) | On one set date each year (the admin's birthday), every player gets a one-time gift of donation points, gems and gold. |
| ❌ | 🟢 Easy | [Taxation System](modules/taxation.md) | Taxes players' bank balances on each new day (tax-free allowance, low and high bands, optional "redistribution" cap) and adds a forest event at the tax office where players can steal gold, read the tax rules, or be caught for tax avoidance. |
| ❌ | 🔴 Hard | [Text Talk - Test](modules/text_talk_demo.md) | An example module showing how to add a speech style to Text Transformation (`text_talk`). |
| ❌ | 🟡 Medium | [Text Transformation](modules/text_talk.md) | A player preference that rewrites the player's chat lines in a mock "elvish" (thee/thy, "Greetings") or "trollish" (dialect spellings, grunts) style. |
| ❌ | 🔴 Hard | [The Mystic's Den](modules/mysticden.md) | A hidden shop for Mystical Powers users. |
| ❌ | 🟡 Medium | [The Sky](modules/landsky.md) | A decorative module that shows a small moving sky image (a window onto a wide sky picture, scrolled by game time of day) with a label such as "Morning" or "Night". |
| ❌ | 🟡 Medium | [Time Played Counter](modules/timeplayed.md) | Estimates how long each character has been played and shows it on their bio. |
| ❌ | 🔴 Hard | [Total Inventory Module](modules/totalinventory.md) | Adds a "View Contents" link to the character stats that opens a popup showing everything the player carries, gathered from the core and many popular add-on modules. |
| ❌ | 🔴 Hard | [Tournaments](modules/tournaments.md) | A simple notice board page: a "Tournaments" link in the village shows a fixed intro and an admin-written description of this week's tournament. |
| ❌ | 🔴 Hard | [Town Donation](modules/towndonate.md) | Lets players donate spare gold to the town treasury from City Hall, with a Hall of Fame list of the most generous donors. |
| ❌ | 🔴 Hard | [Town Finance System](modules/townfinance.md) | Adds a City Hall to the village with a town treasury fed by taxes. |
| ❌ | 🟢 Easy | [Turn cap for dragonkillers](modules/turnscap.md) | Caps the number of forest turns a player can have at the start of a new day. |
| ❌ | 🔴 Hard | [Tynan the Bodybuilder](modules/tynan.md) | A gym where players spend forest fights to shift stats between attack, defense and max hitpoints. |
| ❌ | 🟢 Easy | [Weather](modules/weather.md) | Picks a random weather description each game day and shows it in the villages, gardens, Shades and login page. |
| ❌ | 🔴 Hard | [WeatherFX](modules/weatherfx.md) | Cosmetic add-on to Talisman's weather module: shows animated rain, snow or falling soot on the village, gardens and shades pages when the current weather matches. |
| ❌ | 🔴 Hard | [Who's There](modules/whosthere.md) | Rewrite of "Who's Here" that lists the other players currently at a chat section, shown above that section's commentary. |

## Graveyard

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟢 Easy | [Brimstone Cave](modules/bcave.md) | A flavour location in the Shades with nine pointless activities to pass the time while dead. |
| ❌ | 🟡 Medium | [Casper RPS](modules/casper.md) | A rock-paper-scissors game against a spirit, for dead players in the Shades. |
| ❌ | 🟢 Easy | [Configure Torments](modules/tormentsconfig.md) | Changes how many graveyard torments (grave fights) players get each new day, optionally only within a dragon-kill range. |
| ❌ | 🟡 Medium | [Consolation Prize](modules/consolation.md) | A small graveyard extra for players who end up with exactly 99 favor with Ramius and no torments left. |
| ❌ | 🔴 Hard | [Dead City](modules/dc.md) | Adds a "dead city" reachable from the Shades for players with enough dragon kills: rent a Poe guide with favour, visit a gypsy for a random boon or curse, chat in the Killing Fields, and drink at a tavern. |
| ❌ | 🔴 Hard | [Gems Demon](modules/gemsdemon.md) | A shop in the Shades where dead players trade gems for favor with Ramius (`favor` per gem, default 15). |
| ❌ | 🟡 Medium | [Grave Speak](modules/gravespeak.md) | Lets dead players buy, for favor, the ability to read and post in a living village's chat from the Shades ("speaks from beyond"). |
| ❌ | 🟡 Medium | [Ramius is Pleased](modules/ramiuspleased.md) | An admin-switchable "Ramius is pleased" mode. |
| ❌ | 🔴 Hard | [Ramius' Blessing](modules/gravebless.md) | A favor sink in the graveyard: for a large amount of favor (default 500), the death overlord blesses the player's armor or weapon for the rest of the dragon kill, with a small chance of a curse instead. |
| ❌ | 🟡 Medium | [Ramius' Crystals](modules/ramcry.md) | A gem-for-favour exchange: players give Ramius a gem and receive a random amount of favour, a limited number of times per day. |
| ❌ | 🔴 Hard | [Soul Doodads](modules/souldoodad.md) | A graveyard "gem" equivalent: dead players sometimes find doodads when they win graveyard torments, and can trade them to the death overlord for extra torments. |
| ❌ | 🔴 Hard | [The Dark Den](modules/darkden.md) | A hidden Necromancer's shop for Dark Arts players: find a token at a sepulcher in the cemetery, then use it at the Dark Horse Tavern to reach a shop selling specialty training, Ramius favour, curses on other players, extra PvP fights, combat items and a permanent "Dark Pact" with Ramius. |
| ❌ | 🟢 Easy | [The Graveyard Clock](modules/graveclock.md) | Meant to show dead players, in the graveyard description, how long until the next game day. |
| ❌ | 🔴 Hard | [Tunnel](modules/tunnel.md) | Gives dead players another way out of the Shades: pay torments to climb Hades' tunnel, with a random outcome that may resurrect them, send them back, cost them favor, or make them fight a monster for their freedom. |

## Graveyard Specials

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟢 Easy | [Altar of Ramius](modules/ramiusaltar.md) | A simple graveyard event: the dead player relights a candle at an altar to Ramius and gains a little favour. |
| ❌ | 🟢 Easy | [Dead Cat](modules/deadcat.md) | A tiny graveyard event: the dead player squashes something with a tombstone; if it was a cat, Ramius is pleased. |
| ❌ | 🟢 Easy | [Dieing Warrior](modules/dieingwarrior.md) | A small graveyard special: a dying warrior begs for water, and the outcome randomly costs or gains the player some favor with the underworld lord. |
| ❌ | 🟢 Easy | [Grave Gem](modules/gravegem.md) | A graveyard special event where the dead player finds 6 gems. |
| ❌ | 🟢 Easy | [Grave Gold](modules/gravegold.md) | A graveyard special event where the dead player finds pouches of gold. |
| ❌ | 🟢 Easy | [Grave of Dragons](modules/graveofdragons.md) | A graveyard (Shades) special event: dead players find a cavern full of dragon bones that they can search for gold, gems and favor, at some risk to their soul points and favor. |
| ❌ | 🟢 Easy | [Holy Man](modules/holyman.md) | A small graveyard event: a holy man repels the dead player, costing a torment and some favour with Ramius. |
| ❌ | 🟡 Medium | [Lich Encounter](modules/lichencounter.md) | A graveyard event for dead players: a lich asks for a gem and gives a random favor in return. |
| ❌ | 🟢 Easy | [oasis](modules/oasis.md) | A graveyard (death realm) event: a sprite at an oasis offers gold, gems or wisdom. |
| ❌ | 🟢 Easy | [Praying to Ramius](modules/pray.md) | A graveyard random event where a dead player may pray to Ramius for favor, with a one-in-three chance of losing favor instead. |
| ❌ | 🟡 Medium | [River of Souls](modules/styx.md) | A graveyard (shades) special in which dead players may try to escape death, trade with an old soul, or "haunt" a random chat area of the living world. |
| ❌ | 🟡 Medium | [Scavenger](modules/scavenge.md) | A graveyard special where a dead player can loot a pit of bodies, with a follow-up village event in which a wraith comes back to reward or punish them. |
| ❌ | 🟢 Easy | [Soul Gems](modules/soulgem.md) | A tiny, purely beneficial graveyard event: a dead player finds a glowing gem that grants an extra grave fight and a little favor. |
| ❌ | 🟢 Easy | [Talk Ramius](modules/talktoram.md) | A graveyard event where the dead player chats with Ramius and gains grave fights and favor. |

## Gypsy

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟡 Medium | [Gypsy Addon - Poison Healing](modules/antidote.md) | Lets the Gypsy sell an antidote that removes a named "poison" buff and fully heals the player. |
| ❌ | 🔴 Hard | [Gypsy Addon - Spring a Soul](modules/springsoul.md) | Adds a "Free a Soul" option to the Gypsy's tent: for a gem price the player can give a dead player 100 favor with Ramius so they can resurrect. |

## Holiday Texts

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟡 Medium | [Holiday - ALL CAPS day](modules/holiday_allcaps.md) | A holiday text filter that turns all game text into capital letters on one day of the year (default October 22, "Caps Lock Day"). |
| ❌ | 🟡 Medium | [Holiday - April Fool's day](modules/holiday_fools.md) | On April 1 (configurable), rewrites game text into Swedish-Chef style "bork bork" speech. |
| ❌ | 🟡 Medium | [Holiday - Christmas](modules/holiday_xmas.md) | During a date window (default December 15–25), re-themes game text for Christmas: the forest becomes the Winter Wonderland, the dragon the Abominable Snowman, and so on. |
| ❌ | 🟡 Medium | [Holiday - JCP's Birthday (l33t speak)](modules/holiday_leet.md) | On April 28 (JCP's birthday, configurable), rewrites game text into "l33t speak" with deliberate typos. |
| ❌ | 🟡 Medium | [Holiday - Talk like a Pirate day](modules/holiday_pirate.md) | On September 19 (Talk Like a Pirate Day, configurable), rewrites game text into pirate speak. |
| ❌ | 🟡 Medium | [Holiday - Talk like a Troll day](modules/holiday_troll.md) | A holiday text filter that rewrites game text in "troll speak" on one day (default September 19). |
| ❌ | 🟡 Medium | [Holiday - Thanksgiving](modules/holiday_thanksgiving.md) | A holiday text filter that swaps game words for Thanksgiving jokes on one day (default November 24). |

## House System

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Estate Breakin](modules/estbreak.md) | Add-on for the `house` estate system that lets players break into estates: either PvP-attack players sleeping in their estates or steal gold/gems from estate treasure chests, usually after beating an Estate Guardian. |
| ❌ | 🔴 Hard | [Estate Storage](modules/storage.md) | Adds a purchasable storage room to a player's house where they can swap a stored weapon/armor and stash trade goods from the trading module. |
| ❌ | 🔴 Hard | [House Rooms](modules/houserooms.md) | The framework of the "house pack": adds Bedroom, Bathroom, Kitchen, Lounge, Cellar and Garden rooms to houses of the House System. |
| ❌ | 🔴 Hard | [House Rooms - Bathroom](modules/housebathroom.md) | Fills the House Rooms bathroom: a bath that removes body odour and a toilet that empties the bladder (for Lonny Luberts' odor and bladder modules) and shows the latest news. |
| ❌ | 🔴 Hard | [House Rooms - Bedroom Vault](modules/housebedroomvault.md) | Moves the House System's gold/gem chest (and optionally the Sleep/logout link) into the bedroom as a "Vault". |
| ❌ | 🔴 Hard | [House Rooms - Cellar](modules/housecellar.md) | Fills the House Rooms cellar with a once-a-day random encounter and an optional secret tunnel that teleports the player to admin-chosen module locations. |
| ❌ | 🔴 Hard | [House Rooms - Kitchen](modules/housekitchen.md) | Fills the House Rooms kitchen with meals that reduce hunger (Lonny Luberts' usechow module) at the cost of forest fights, and a jar of risky "Power Cookies". |
| ❌ | 🔴 Hard | [House Rooms - Lounge Keycutter](modules/houseloungekeys.md) | Moves key handling of the House System into the lounge as a "Keycutter": the owner can give and withdraw house keys there. |
| ❌ | 🔴 Hard | [House System](modules/house.md) | A player housing system: players build a house in a village, extend it, store gold and gems in a chest, give keys to friends, chat inside and log out ("sleep") there. |

## Incity

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Beach - Sandcastle Contest](modules/beach_sandcastle.md) | A daily gold gamble at the Beach Resort (a reskin of the Pumpkin Carving Contest), plus an option to trample other people's sandcastles. |
| ❌ | 🟡 Medium | [Beach Resort](modules/beach.md) | A beach location in one village that other modules can add shops, activities and random events to. |
| ❌ | 🔴 Hard | [Mermaid's Rock (Beach)](modules/beach_mermaid.md) | A gem-offering shrine at the Beach Resort, based on the core forest fairy: throw a gem into the sea for a random blessing from the water dragon. |

## Informativ

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟢 Easy | [Impressum](modules/impressum.md) | Adds a German-style legal notice ("Impressum") page linked from the login page, showing the server operator's name, address and contact details as required by German law (TDG/MDStV) at the time. |

## Inn

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟡 Medium | [Additional Inn Chat topics](modules/innchat.md) | Adds extra topics to the inn's "people are talking about..." chatter, including a random player or training master. |
| ❌ | 🔴 Hard | [Arcade Game](modules/arcadegame.md) | An arcade machine in the inn. |
| ❌ | 🔴 Hard | [Breakin Module](modules/breakin.md) | Adds a hidden back door to the inn, reached from the capital's stables, letting players with PvP fights left try to sneak in and attack sleeping inn guests. |
| ❌ | 🔴 Hard | [Cedrik's Lottery](modules/lottery.md) | A daily lottery run from the inn. |
| ✅ | — | [Cedrik's Potion Shop](modules/cedrikspotions.md) | Modular version of the classic "give Cedrik gems for a potion" bartender option in the inn. |
| ❌ | 🔴 Hard | [Christmas Stocking](modules/stocking.md) | A seasonal inn fireplace with its own chat area. |
| ✅ | — | [Dag Durnick Bounties](modules/dag.md) | Core bounty system. |
| ❌ | 🟢 Easy | [Drink DK Requirement](modules/drinksreq.md) | Lets the admin restrict individual Exotic Drinks to a range of dragon kills. |
| ✅ | — | [Exotic Drinks](modules/drinks.md) | Core drinks and drunkenness system for the inn bar. |
| ❌ | 🔴 Hard | [Flirt with Others](modules/flirt.md) | Player-to-player flirting at the Inn: send one flirt a day to an unmarried player of the opposite sex, who can accept or ignore it for an experience gain or loss. |
| ❌ | 🔴 Hard | [Free Ale](modules/freeale.md) | Players can pay for a round of ale at the Inn bar; the paid ales are then free for other players (one free ale per player per day). |
| ❌ | 🟡 Medium | [Inn Backdoor](modules/backdoor.md) | A flavour link in the inn: open the back door and see one of fifteen small random scenes, a few of which give or take a trifle. |
| ❌ | 🔴 Hard | [Inn Cellar](modules/cellar.md) | Adds an explorable cellar to the inn with a daily number of "cellar moves". |
| ❌ | 🔴 Hard | [Kneipenerweiterungen (Inn Extensions)](modules/kneipenerweiterung.md) | German-language additions to the inn: buy a round of free ale for everyone, die of alcohol poisoning when too drunk, and a paid bulletin board ("Schwarzes Brett") shown in the inn description. |
| ❌ | 🟡 Medium | [Low Spirits](modules/lowspirits.md) | An inn option where players pay gems to go upstairs with a named companion to raise their daily spirits, which also gives extra forest fights. |
| ✅ | — | [Seth the Bard's Songs](modules/sethsong.md) | The classic "Listen to Seth the Bard" option at the inn, moved into a module. |
| ❌ | 🔴 Hard | [Six's Super Six](modules/supersix.md) | A scratch-off lottery card sold at the inn: six numbers 1–6 are compared with six scratched numbers and matches pay out gold. |
| ❌ | 🟡 Medium | [The Thieves Den and Upstairs](modules/thiefden.md) | Lets players prowl the Inn's upstairs corridors for random good and bad outcomes, including Cedrik's storeroom and a hidden thieves' shop run by Randall that sells combat items, a gold-boosting gem, extra PvP fights and Thief Skills training. |
| ✅ | — | [Violet and Seth Lovers](modules/lovers.md) | The core inn romance system: male players flirt with Violet (the barmaid), female players with Seth (the bard), gaining or losing charm and eventually marrying them. |

## Inn Specials

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟡 Medium | [Crying Lady](modules/crying.md) | An inn event that pays off the diamond ring found by breaking into the inn (`breakin` module). |
| ❌ | 🟡 Medium | [Drunkard](modules/drunkard.md) | Small inn event: a drunk patron bumps into the player, who either gets ale spilled on them (lose 1 charm) or helps him to a chair (gain 1 charm). |
| ❌ | 🟡 Medium | [Shady Salesman](modules/salesman.md) | An inn special event where a shady salesman offers a mystery item for gold. |
| ❌ | 🟡 Medium | [Sneeze](modules/sneeze.md) | An inn event where a sick patron sneezes on the player, who wakes up next day with a cold (a defense penalty). |

## Inventory

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Basic Item Shop](modules/basicitemshop.md) | "The Loiterer", a village shop for the item system that buys and sells items of class "Loot". |
| ❌ | 🔴 Hard | [Creature Item Drop](modules/creaturedrop.md) | Lets each creature drop one inventory item with a set chance when defeated. |
| ❌ | 🔴 Hard | [Find Loot](modules/findloot.md) | Part of Christian Rutsch's item/inventory system: after winning a forest or travel fight, the player may find a random "Loot" item on the creature's body. |
| ❌ | 🔴 Hard | [Inventory Basic System](modules/inventory.md) | The core of Christian Rutsch's item system: database tables for items, player inventories and item buffs, an admin Item Editor, and hooks that let items be used from the forest, village, shades, training ground, fight menu and at new day. |
| ❌ | 🔴 Hard | [Inventory Popup System](modules/inventorypopup.md) | Adds an "Open Inventory" link to the character stats that opens a popup listing the player's items, with buttons to equip/unequip, activate and drop them. |
| ❌ | 🔴 Hard | [Stat changing values for items](modules/inv_statvalues.md) | An item-system add-on that lets items raise attack, defense and max hitpoints while equipped. |

## Jail

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Jail Break](modules/jailbreak.md) | Lets a jailed player dig an escape tunnel. |
| ❌ | 🔴 Hard | [The Jail](modules/jail.md) | A jail and court system for wanted or evil characters. |
| ❌ | 🔴 Hard | [Visit a foe](modules/jailvisit.md) | Adds PvP inside the jail: players can attack sleeping characters who are in jail, optionally having to beat the sheriff first or afterwards. |

## Joke

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟢 Easy | [Big Red Button](modules/bigredbutton.md) | A joke module that takes over every village and forest page with a single "SLAY DRAGON" button. |

## Kampfspezialisierung

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Kampfspezialisierung - Grundkampfarten](modules/fightspec_base.md) | German add-on for Eliwood's fighting-specialisation system (elis_fightspec) that provides the two basic fighting styles, sword fighting (Schwertkampf) and axe fighting (Axtkampf). |

## Lenny's Modules

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [vonrohr](modules/vonrohr.md) | A German joke forest event: the player meets two Swiss TV personalities (Roman Kilchsperger and Chris von Rohr) who insist on performing their show. |

## Library

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Brother and Sister](modules/book_brotherandsister.md) | A book for the Library module: the Grimm fairy tale "Brother and Sister", readable by players with a library card, with a chance of an experience bonus. |
| ❌ | 🔴 Hard | [Cinderella](modules/book_cinderella.md) | A Library add-on that puts the Brothers Grimm tale "Cinderella" on the Library shelves. |
| ❌ | 🔴 Hard | [Clever Elsie](modules/book_cleverelsie.md) | A Library add-on that puts the Brothers Grimm tale "Clever Elsie" on the Library shelves. |
| ❌ | 🔴 Hard | [Clever Hans](modules/book_cleverhans.md) | A Library add-on that puts the Brothers Grimm tale "Clever Hans" on the Library shelves. |
| ❌ | 🔴 Hard | [Courting Ione - A Love Ballad](modules/book_ione.md) | A Library add-on book: a seven-page ballad by Enderandrew (T. |
| ❌ | 🔴 Hard | [Fairies (Book)](modules/book_fairies.md) | A lore book for the Crying Fairy quest: a four-chapter guide "All About Fairies" in the Library, visible only to players who have accepted the Crying Fairy's quest. |
| ❌ | 🔴 Hard | [Faithful John](modules/book_faithfuljohn.md) | A Library add-on that puts the Brothers Grimm tale "Faithful John" on the Library shelves. |
| ❌ | 🔴 Hard | [Famous Quotes (book)](modules/book_quotes.md) | A Library add-on book: seven pages of famous quotations (Emerson, Helen Keller and others), compiled by Enderandrew (T. |
| ❌ | 🔴 Hard | [Fitcher's Bird](modules/book_fitchersbird.md) | A Library add-on that puts the Brothers Grimm tale "Fitcher's Bird" on the Library shelves. |
| ❌ | 🔴 Hard | [Frau Trude](modules/book_frautrude.md) | A Library add-on that puts the Brothers Grimm tale "Frau Trude" on the Library shelves. |
| ❌ | 🔴 Hard | [Godfather Death](modules/book_godfatherdeath.md) | A Library add-on that puts the Brothers Grimm tale "Godfather Death" on the Library shelves. |
| ❌ | 🔴 Hard | [Hansel and Gretel](modules/book_hanselandgretel.md) | A Library add-on that puts the Brothers Grimm tale "Hansel and Gretel" on the Library shelves. |
| ❌ | 🔴 Hard | [How Do You...](modules/book_howdoyou.md) | A Library add-on that puts a short untitled love poem ("How do you explain? How do you describe?...", credited to "Unknown") on the Library shelves under the "Grimms Fairy Tales" heading. |
| ❌ | 🔴 Hard | [Iron John](modules/book_ironjohn.md) | A Library add-on that puts the Brothers Grimm tale "Iron John" on the Library shelves. |
| ❌ | 🔴 Hard | [King Thrushbeard](modules/book_kingthrushbeard.md) | A Library add-on that puts the Brothers Grimm tale "King Thrushbeard" on the Library shelves. |
| ❌ | 🔴 Hard | [Lazy Harry](modules/book_lazyharry.md) | A Library add-on that puts the Brothers Grimm tale "Lazy Harry" on the Library shelves. |
| ❌ | 🔴 Hard | [Mother Holle](modules/book_motherholle.md) | A Library add-on that puts the Brothers Grimm tale "Mother Holle" on the Library shelves. |
| ❌ | 🔴 Hard | [No Food for Jenny (Book)](modules/book_nffj.md) | A short children's picture-book style story about Jenny the dog, added to the Library under a "Children's Section" heading. |
| ❌ | 🔴 Hard | [Old Sultan](modules/book_oldsultan.md) | A Library add-on that puts the Brothers Grimm tale "Old Sultan" on the Library shelves. |
| ❌ | 🔴 Hard | [Our Ladys Child](modules/book_ourladyschild.md) | A Library add-on that puts the Brothers Grimm tale "Our Ladys Child" on the Library shelves. |
| ❌ | 🔴 Hard | [Rapunzel](modules/book_rapunzel.md) | A Library add-on that puts the Brothers Grimm tale "Rapunzel" on the Library shelves. |
| ❌ | 🔴 Hard | [Rumpelstiltskin](modules/book_rumpelstiltskin.md) | A Library add-on that puts the Brothers Grimm tale "Rumpelstiltskin" on the Library shelves. |
| ❌ | 🔴 Hard | [Sandemans: A brief look at their race and culture (Book)](modules/book_sandeman.md) | A Library lore book describing the Sandeman race (a genetically engineered warrior people by Ann Wilson), intended as background for a Sandeman race module. |
| ❌ | 🔴 Hard | [Sweet Porridge](modules/book_sweetporridge.md) | A Library add-on that puts the Brothers Grimm tale "Sweet Porridge" on the Library shelves. |
| ❌ | 🔴 Hard | [The Crystal Ball](modules/book_crystalball.md) | A Library add-on that puts the Brothers Grimm tale "The Crystal Ball" on the Library shelves. |
| ❌ | 🔴 Hard | [The Donkey](modules/book_thedonkey.md) | A Library add-on that puts the Brothers Grimm tale "The Donkey" on the Library shelves. |
| ❌ | 🔴 Hard | [The Frog King](modules/book_frogking.md) | A Library add-on that puts the Brothers Grimm tale "The Frog King" on the Library shelves. |
| ❌ | 🔴 Hard | [The Godfather](modules/book_godfather.md) | A Library add-on that puts the Brothers Grimm tale "The Godfather" on the Library shelves. |
| ❌ | 🔴 Hard | [The Golden Bird](modules/book_goldenbird.md) | A Library add-on that puts the Brothers Grimm tale "The Golden Bird" on the Library shelves. |
| ❌ | 🔴 Hard | [The Golden Goose](modules/book_goldengoose.md) | A Library add-on that puts the Brothers Grimm tale "The Golden Goose" on the Library shelves. |
| ❌ | 🔴 Hard | [The Good Bargain](modules/book_goodbargain.md) | A Library add-on that puts the Brothers Grimm tale "The Good Bargain" on the Library shelves. |
| ❌ | 🔴 Hard | [The Hare's Bride](modules/book_haresbride.md) | A Library add-on that puts the Brothers Grimm tale "The Hare's Bride" on the Library shelves. |
| ❌ | 🔴 Hard | [The Knights Tale](modules/book_knightstale.md) | A Library add-on that puts Chaucer's "The Knight's Tale" (a modern verse rendering, about 2,250 lines) on the Library shelves. |
| ❌ | 🔴 Hard | [The Library](modules/library.md) | A village library: players can read books provided by other modules ("library" add-on books) and novels written by veteran players, which staff must validate first. |
| ❌ | 🔴 Hard | [The Moon](modules/book_themoon.md) | A Library add-on that puts the Brothers Grimm tale "The Moon" on the Library shelves. |
| ❌ | 🔴 Hard | [The Nail](modules/book_thenail.md) | A Library add-on that puts the Brothers Grimm tale "The Nail" on the Library shelves. |
| ❌ | 🔴 Hard | [The Pink](modules/book_thepink.md) | A Library add-on that puts the Brothers Grimm tale "The Pink" on the Library shelves. |
| ❌ | 🔴 Hard | [The Queen Bee](modules/book_queenbee.md) | A Library add-on that puts the Brothers Grimm tale "The Queen Bee" on the Library shelves. |
| ❌ | 🔴 Hard | [The Raven](modules/book_theraven.md) | A Library add-on that puts the Brothers Grimm tale "The Raven" on the Library shelves. |
| ❌ | 🔴 Hard | [The Riddle](modules/book_theriddle.md) | One of the "Grimms Fairy Tales" add-on books for the Library module. |
| ❌ | 🔴 Hard | [The Rose](modules/book_therose.md) | One of the "Grimms Fairy Tales" add-on books for the Library module. |
| ❌ | 🔴 Hard | [The Seven Ravens](modules/book_sevenravens.md) | A Library add-on that puts the Brothers Grimm tale "The Seven Ravens" on the Library shelves. |
| ❌ | 🔴 Hard | [The Shroud](modules/book_theshroud.md) | One of the "Grimms Fairy Tales" add-on books for the Library module. |
| ❌ | 🔴 Hard | [The Singing Bone](modules/book_singingbone.md) | A Library add-on that puts the Brothers Grimm tale "The Singing Bone" on the Library shelves. |
| ❌ | 🔴 Hard | [The Six Swans](modules/book_sixswans.md) | A Library add-on that puts the Brothers Grimm tale "The Six Swans" on the Library shelves. |
| ❌ | 🔴 Hard | [The Three Brothers](modules/book_threebrothers.md) | One of the "Grimms Fairy Tales" add-on books for the Library module. |
| ❌ | 🔴 Hard | [The Three Feathers](modules/book_threefeathers.md) | One of the "Grimms Fairy Tales" add-on books for the Library module. |
| ❌ | 🔴 Hard | [The Three Spinners](modules/book_threespinners.md) | One of the "Grimms Fairy Tales" add-on books for the Library module. |
| ❌ | 🔴 Hard | [The Twelve Brothers](modules/book_twelvebrothers.md) | One of the "Grimms Fairy Tales" add-on books for the Library module. |
| ❌ | 🔴 Hard | [The Twelve Huntsmen](modules/book_twelvehuntsmen.md) | One of the "Grimms Fairy Tales" add-on books for the Library module. |
| ❌ | 🔴 Hard | [The White Snake](modules/book_whitesnake.md) | One of the "Grimms Fairy Tales" add-on books for the Library module. |
| ❌ | 🔴 Hard | [Thumbling](modules/book_thumbling.md) | One of the "Grimms Fairy Tales" add-on books for the Library module. |

## Library Specials

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Tome of Destruction](modules/tomeofdestruction.md) | A purely harmful random event in the Library: the player opens a cursed book and suffers one of ten penalties. |

## Lifestats

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Food Module for LoGD](modules/food.md) | A hunger and thirst system: every new day the player starts thirsty (defense penalty) and slowly grows weaker unless they spend forest turns in a village "Picnic Area" to drink and eat. |

## Lodge

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟡 Medium | [Amulet of Ru](modules/amuletru.md) | A Hunter's Lodge item bought with donation points. |
| ❌ | 🔴 Hard | [Bio Avatars](modules/avatar.md) | Hunter's Lodge purchase that lets players pay donator points for a race/gender portrait shown at the top of their bio page. |
| ❌ | 🔴 Hard | [Buy a blog](modules/buyablog.md) | Lets players buy blogging permission for the MightyE Blogs module with donator points in the Hunter's Lodge, and set a blog signature. |
| ❌ | 🔴 Hard | [Buy travel](modules/lodgetravel.md) | Intended to let players spend Lodge points on extra daily travels between cities. |
| ❌ | 🟡 Medium | [Chronos Gem](modules/chronosgem.md) | A Hunter's Lodge item bought with donation points that the player can later use to get an immediate new day. |
| ❌ | 🔴 Hard | [Custom Equipment](modules/customeq.md) | Hunter's Lodge purchase that lets players spend donator points to give their weapon and armour custom names. |
| ❌ | 🔴 Hard | [Delete Commentary](modules/commentdelete.md) | A Hunter's Lodge item: players spend donation points on "magic ink" to delete their own most recent comment anywhere in the game. |
| ❌ | 🔴 Hard | [Donator Skin](modules/donatorskin.md) | Restricts any display skin whose file name contains "donator" to players who have bought access in the Hunter's Lodge, either per game day or permanently. |
| ❌ | 🟡 Medium | [Dragon points reset](modules/dragonpoints.md) | A Hunter's Lodge purchase that clears a player's spent dragon points so they can redistribute them, for donation points. |
| ❌ | 🟡 Medium | [Extended Mount Buff Rounds](modules/lodgemountbuff.md) | A Hunter's Lodge purchase: for donator points, the player's mount buff lasts longer (by a percentage) for a number of game days. |
| ❌ | 🔴 Hard | [Extra Forest Fights](modules/extrafights.md) | Hunter's Lodge (donation points) item: spend points for one extra forest fight per game day for a set number of days. |
| ❌ | 🟡 Medium | [Extra Turns](modules/extraturns.md) | Hunter's Lodge item: players spend donation points on "vials" of 10 extra forest fights, stored and used from the forest whenever they like. |
| ❌ | 🔴 Hard | [Fairy Dust](modules/fairydust.md) | Hunter's Lodge item: buy bottles of fairy dust for donation points plus a gem, then use them in the forest for the same random rewards as the Forest Fairy event, optionally with a small defense buff. |
| ❌ | 🟡 Medium | [Golinda](modules/golinda.md) | A Hunter's Lodge perk: for a daily donation-point fee, players can use Golinda, a healer charging a fraction of the normal healer's price, from the Lodge and (once paid) from the forest. |
| ❌ | 🟡 Medium | [Healer Discount](modules/healerdiscount.md) | A Hunter's Lodge item: spend donation points for a wooden token that gives a percentage discount at the healer for a number of game days. |
| ❌ | 🟡 Medium | [Inn Coupons](modules/inncoupons.md) | A Hunter's Lodge perk: spend donation points for ten free inn stays, then use them from the inn's room menu. |
| ❌ | 🔴 Hard | [Lodge - Account Never Expires](modules/lodgeneverexpire.md) | Lets players buy a "never expire" flag with Lodge (donation) points, and awards it automatically to big spenders and veteran dragon slayers. |
| ❌ | 🔴 Hard | [Lodge Gems](modules/lodgegems.md) | Lets players spend donator (lodge) points on gems in the Hunter's Lodge, at three configurable price tiers. |
| ❌ | 🔴 Hard | [Lodge Gold](modules/lodgegold.md) | Lets players spend donator (lodge) points on gold in the Hunter's Lodge, at three configurable price tiers. |
| ❌ | 🟡 Medium | [Lodge Incentives](modules/lodge_incentives.md) | Adds a public "Donation Incentives" page, linked from the login page, explaining donations and listing what donator (lodge) points can buy. |
| ❌ | 🔴 Hard | [Mount Naming](modules/mountname.md) | A Hunter's Lodge donation-point perk that lets players give their mount a personal name, shown in the stats bar and in bios (e.g. |
| ❌ | 🔴 Hard | [Name Armor or Weapon](modules/nameaw.md) | A Hunter's Lodge option ("Wolf Den") that lets players give their current weapon or armor a custom name for donation points. |
| ❌ | 🔴 Hard | [Name Color Change](modules/namecolorchange.md) | A Hunter's Lodge perk that lets donators recolor their character name (same letters, new color codes) once they reach a donation threshold, and again every additional block of points. |
| ❌ | 🔴 Hard | [Name Colorization](modules/namecolor.md) | A Hunter's Lodge item that lets donators add colour codes (and optionally bold/italics) to their character name for donation points. |
| ❌ | 🔴 Hard | [Named Mounts](modules/namedmount.md) | A Hunter's Lodge item that lets donators give their mount a personal name, shown as "Name the Mountname". |
| ❌ | 🟡 Medium | [Newday Button](modules/newdaybutton.md) | A Hunter's Lodge item bought with donation points that adds a "Get Newday" link in the village and the Shades, giving the player instant new days up to a limit. |
| ❌ | 🔴 Hard | [Ostrich Lodge Award](modules/ostrichlodge.md) | Lets players spend donation points in the Hunter's Lodge on an Ostrich Egg mount from Garland's Stables. |
| ❌ | 🔴 Hard | [Point Parlor](modules/pointparlor.md) | A Lodge shop where players spend donation points on permanent stat boosts, gold, experience, favor, items for other modules, a level-20 weapon/armor, and extra new days. |
| ❌ | 🔴 Hard | [Points Transfer](modules/pointstransfer.md) | Lets players give some of their donator points to another player from the Hunter's Lodge, optionally anonymously and with a note. |
| ❌ | 🟡 Medium | [Revival Potion](modules/revivalpotion.md) | A Hunter's Lodge item bought with donation points: a dead player can drink it in the Shades to come back to life with a fresh new day. |
| ❌ | 🔴 Hard | [Revive Serum](modules/revive.md) | Tournament add-on: a Lodge item that lets a dead player come back from the Shades with a new day, limited to five purchases per tournament. |
| ❌ | 🟡 Medium | [Scroll Of Escape](modules/scrollofescape.md) | A Lodge item meant to cost donation points: during a fight the player reads the scroll to escape to the village, at the cost of a charm point. |
| ❌ | 🔴 Hard | [Smoke Bomb](modules/smokebomb.md) | A Hunter's Lodge item: players spend donation points on smoke bombs, which let them escape Lonestrider's thieves forest event instead of paying or fighting. |
| ❌ | 🔴 Hard | [Title Change](modules/titlechange.md) | A Hunter's Lodge reward that lets donors set a custom title (the prefix before their name). |
| ❌ | 🔴 Hard | [User Rename](modules/namechange.md) | A German-language Lodge option meant to let players change their character name (and login) for donation points. |
| ❌ | 🔴 Hard | [Wolf Den](modules/den.md) | A referral and points shop linked from the village and the Hunter's Lodge: shows the player's referral link and referral rankings, a donation address, and lets players spend donation/referral points on charm, gold, gems and custom weapon/armor names. |

## Made By Night

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Cookie Jar](modules/cookiejar.md) | A village "steal a cookie" jar with 32 equally likely random results, from small boosts to death, a sex change or a free new day. |
| ❌ | 🟡 Medium | [Reward the Shadows](modules/rewardtheshadows.md) | A Shades link where a spirit offers dead players a random gift box: favor, extra torments, or (intended) a new weapon or armor name. |

## Mail

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Friend List](modules/friendlist.md) | Adds a friend list and ignore list to the Ye Olde Mail popup. |
| ❌ | 🔴 Hard | [Mail Archiver](modules/mailarchiver.md) | Adds an "Archive" link to the mail popup that lets a player download all of their in-game mail as a single mbox (mboxrd) text file readable by desktop mail clients. |
| ❌ | 🔴 Hard | [Mail as petition](modules/mailaspetition.md) | Lets staff turn a player's in-game mail into a support petition, for players who mail an admin instead of using the petition system. |
| ❌ | 🔴 Hard | [Mail Options](modules/mailoptions.md) | Adds an "Options" page to the mail popup with one-click bulk actions: delete all, all system or all read messages, and mark all, system or player messages as read. |
| ❌ | 🔴 Hard | [Mass Mail](modules/massmail.md) | Adds bulk-mail buttons to the mail popup: clan leaders/officers can mail all online clan members, and megausers can mail all online players or every account. |
| ❌ | 🔴 Hard | [Outbox](modules/outbox.md) | Adds an "Outbox" tab to Ye Olde Poste Office so players can see mail they have sent and, optionally, unsend it. |

## Map

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [World Map](modules/worldmap.md) | Replaces the `cities` module's direct travel with a grid world map: players leave a city gate and walk square by square across terrain (plains, forest, river, ocean, desert, swamp, mountains), spending travel points and risking monster fights, until they reach another city. |
| ❌ | 🔴 Hard | [World Map](modules/worldmapen.md) | A later, extended fork of Aes's World Map (see `worldmap.md`) under the module name `worldmapen`. |

## Maps

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟡 Medium | [Cartographer](modules/cartographer.md) | An empty village shop that other map modules plug into. |
| ❌ | 🔴 Hard | [template Map](modules/templatemap.md) | A template for writing map add-ons for the Cartographer module, not a finished module. |

## Marriage

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Chocolates for Marriage](modules/marriagechocolates.md) | An example plug-in that adds "Buy someone some chocolates" as a flirt action in the Loveshack of the overhauled marriage module. |
| ❌ | 🔴 Hard | [Marriage Flirt Items](modules/marriageitems.md) | Adds up to ten admin-configurable flirt items or actions (gifts, serenades, punches, and so on) to the Loveshack of DaveS's "Marriage Expanded" module. |
| ❌ | 🔴 Hard | [MarriageConvert](modules/marriageconvert.md) | A one-time admin tool for upgrading from CortalUX's marriage 3.0 to Oliver Brendel's overhauled marriage: it converts every player's old flirt points into the new storage format. |
| ❌ | 🔴 Hard | [marriage_faq FAQ addon](modules/marriage_faq.md) | A small add-on that moves the marriage FAQ out of Oliver Brendel's "overhauled" marriage module into its own module, linked from the petition FAQ page. |

## Materials

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Material Store](modules/materialstore.md) | A village shop that sells building materials (wood, stone, metal) for gold, as an alternative to gathering them in the Lumberyard, Quarry or Metal Mine modules. |
| ❌ | 🔴 Hard | [Metal Mine](modules/metalmine.md) | A large forest-side mining mini-game. |
| ❌ | 🔴 Hard | [Metal Mine Race Death Chances](modules/metalmine_raceminedeath.md) | A settings-only helper for the Metal Mine: it supplies the per-race chance of being caught in the mine's cave-in event, so race modules no longer need their own `minedeathchance` setting. |
| ❌ | 🔴 Hard | [The Lumber Yard](modules/lumberyard.md) | A forest location where players spend turns chopping trees in three phases to earn "squares of wood", which they can sell to the foreman for gold or keep for other modules that use wood. |
| ❌ | 🔴 Hard | [The Quarry](modules/quarry.md) | A village work site where players spend daily quarry turns (and forest fights) cutting blocks of stone, with random fights, gems, gold and the occasional Stone Giant siege. |

## Moi

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟢 Easy | [Display charm in Bio](modules/biocharm.md) | Meant to show a player's charm in their bio, but it shows the viewer's own charm instead. |

## Mounts

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [A Dragon Mount](modules/dragonmount.md) | Adds a "Barely Tamed Dragon" mount to the stables. |
| ❌ | 🔴 Hard | [Aging Mounts](modules/dragonstable.md) | Installs a set of dragon mounts in ten age stages (egg, hatchling, baby, young, juvenile, adolescent, adult, mature, immortal, celestial) and ages the player's dragon after each dragon kill, eventually retiring it. |
| ❌ | 🟢 Easy | [Mount DK and ID Display for Mount Editor](modules/mountdkdisplay.md) | Adds a mount's dragon-kill requirement and database ID to the list of mount features. |
| ❌ | 🔴 Hard | [Mount Prerequisites and Bestiary](modules/mountprereq.md) | Adds per-mount purchase requirements (alignment, favor, charm, donation points, race, gender, plus optional favor/point costs) and a "Bestiary" book in the stables describing each mount's stats and requirements. |
| ❌ | 🟡 Medium | [Mount Rarity](modules/mountrarity.md) | Gives each mount a daily percentage chance of being in stock at the stables. |
| ❌ | 🔴 Hard | [Mount Upgrade](modules/mountupgrade.md) | Lets a mount turn into another mount (or disappear) once the player has met configured requirements: dragon kills, levels, game days and forest fights while owning it. |

## Multi Specials

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟡 Medium | [Dread Pirate Roberts](modules/dpr.md) | A short village/travel special: the Dread Pirate Roberts barrels through town, and a player who nods to him either receives a few gems or has to pay him gold. |

## Multichecker

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Multichecker](modules/multichecker.md) | An admin tool for finding multi-accounts and self-referrals by shared IP address or cookie ID, with one-click "derefer" and a whitelist. |

## Newday

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟢 Easy | [Newbie Paycheck](modules/newbiepaycheck.md) | Gives low-DK players a daily gold "paycheck" at each new day that shrinks as their character ages, to help new players get started. |

## NPCs

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Marktfrau Petra](modules/marktfraupetra.md) | A chatter NPC ("market woman Petra") based on Lonny Luberts's Violet NPC: a real account that appears online in one village and now and then posts a random line into the village commentary. |
| ❌ | 🔴 Hard | [NPC Characters - Cedrick](modules/cedricknpc.md) | Creates a fake player account, "Barkeep Cedrick", that always appears online and occasionally posts random chat lines (many of them insults aimed at the current player) in the village. |
| ❌ | 🔴 Hard | [NPC Characters - Dag](modules/dagnpc.md) | Creates a real player account for "Dag Durnik" that always appears online in a chosen village and randomly posts lines in the village chat, many of them insults aimed at the player who triggered them by name. |
| ❌ | 🔴 Hard | [NPC Characters - Ramius](modules/ramiusnpc.md) | Creates a real player account for Ramius that always appears online in the Shades and occasionally posts taunting lines in the Shades commentary. |
| ❌ | 🔴 Hard | [NPC Characters - Santa](modules/santanpc.md) | Creates a "Santa Clause" NPC account that always appears online in one village and randomly posts Christmas comments, gossip about players and news lines into the village chat. |
| ❌ | 🔴 Hard | [NPC Characters - Seth](modules/sethnpc.md) | Creates a fake player account for Seth the Bard that appears online in a chosen village and occasionally posts random (German) lines into the village chat, including teasing remarks aimed at the player who triggered it. |
| ❌ | 🔴 Hard | [NPC Characters - Spike](modules/spikenpc.md) | Creates a fake player account, "Vampire Spike" (from Buffy), that appears online in a chosen village and randomly posts Buffy-style quips and insults into the village chat, or into the news. |
| ❌ | 🔴 Hard | [NPC Characters - Violet](modules/violetnpc.md) | Creates an NPC account, "Barmaid Violet", who appears online and occasionally says things in village chat: greetings, gossip about random players, references to other installed modules, and insults aimed at the player viewing the page. |

## Pets

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Extra Pets](modules/extrapets.md) | One-shot installer that adds 30 extra pets to Eth's Pet Shop and then uninstalls itself. |
| ❌ | 🔴 Hard | [Fairy Dragon](modules/fairydragon.md) | A rare forest find: a tiny "fairy dragon" companion that the player names. |
| ❌ | 🔴 Hard | [Gargoyle](modules/gargoyle.md) | A companion pet found in a forest event. |
| ❌ | 🔴 Hard | [Pet Shop](modules/petshop.md) | A village pet shop: players buy one pet (common or exotic), name it, pay daily upkeep, and get flavour text around the game; some pets can attack in battle and some give charm. |
| ❌ | 🔴 Hard | [Wild Pets](modules/wildpets.md) | Add-on for Eth's pet shop: a forest event where the player meets a wild animal and may tame it as a free pet. |

## Poseidon Pool

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Bait Shop](modules/bait.md) | Kerra's Baitshop at the Poseidon Pool: players buy worms and minnows for fishing, and it grants daily fishing turns to players with dragon kills. |
| ❌ | 🔴 Hard | [Fishing Module](modules/fish.md) | The Fishing Hole at Poseidon Pool: players spend bait (worms or minnows) and fishing turns, both owned by the Bait Shop module, for random results ranging from gold and gems to permanent stat boosts, loss of all gold and gems, or death. |

## Potions

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Dart Potions](modules/dartpotion.md) | Players buy dart vials in CortalUX's potion shop and "fire" them at other players for prank or helpful effects: talk in a giant or pixie voice, rainbow-coloured chat, Swedish-Chef text, farting in the village chat, extra turns, healing, buffs, resurrection and more. |
| ❌ | 🔴 Hard | [Death Door Potions](modules/deathdoorpotion.md) | An expensive potion sold in CortalUX's potion shop that lets a dead player resurrect themselves immediately from the Shades. |
| ❌ | 🔴 Hard | [Heal Potions](modules/healpotions.md) | Adds healing potions (from Lonny's `potions` module) to CortalUX's Magical Potion Shoppe. |
| ❌ | 🔴 Hard | [Home Potions](modules/homepotions.md) | Adds a "Home Potion" to CortalUX's potion shop that teleports the player to a house they have a key to. |
| ❌ | 🔴 Hard | [Marriage Potions](modules/marriagepotion.md) | Sells a potion in CortalUX's potion shop that teleports a married player to the village their (online) spouse is in. |
| ❌ | 🔴 Hard | [Motion Potions](modules/movepotion.md) | Sells single-use "Motion Potions", each tied to a destination city; drinking one teleports the player there instantly from a village, skipping normal travel. |
| ❌ | 🔴 Hard | [Notion Potions](modules/notionpotion.md) | A potion sold in CortalUX's Potion Shop that lets a player spy on another player's stats (level, HP, gold, weapon, location, attack, defense, etc.), as an alternative to the Dark Horse Tavern. |
| ❌ | 🔴 Hard | [Recharge Potions](modules/rechargepotion.md) | Adds a "Recharge Potion" to CortalUX's Potion Shop. |
| ❌ | 🔴 Hard | [Reverse Potions](modules/reversepotion.md) | Adds a "Reverse Potion" to CortalUX's potion shop. |
| ❌ | 🔴 Hard | [The Potion Shop](modules/potionshop.md) | A shared village shop that lists potions supplied by CortalUX's potion modules (movepotion, homepotions, marriagepotion, dartpotion, deathdoorpotion, etc.). |

## PQ

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Module Builder](modules/modulebuilder.md) | A superuser tool that generates PHP source for simple new modules (library books, races, cities, specialties, special events, questpack quests) from web forms. |

## PQcomp

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Abandoned Castle Maze](modules/abandoncastle.md) | Meant to be a dangerous maze dungeon reached from the village or a forest event. |
| ❌ | 🟢 Easy | [Add Images](modules/addimages.md) | Shows a centred picture at the top of common locations (village, inn, forest, gardens, etc.), with a separate "drunk" picture when the player is drunk. |
| ❌ | 🔴 Hard | [Amulets](modules/amulets.md) | Twenty unique amulets, each held by at most one player at a time, handed out by a god in a forest or travel event. |
| ❌ | 🔴 Hard | [bannerman2](modules/bannerman2.md) | Shows one randomly chosen block of raw HTML (an ad or banner code) at the bottom of every page, with a simple editor for the codes. |
| ❌ | 🔴 Hard | [Battle Arena](modules/battlearena.md) | A village arena where players pay gold and a turn to fight a ladder of ten fixed gladiators, earning "battle points", gold and a spot on a ranking list. |
| ❌ | 🔴 Hard | [Battle Potions](modules/battlepotions.md) | A village shop that sells up to 20 admin-defined potions, paid for in alternate currencies, which players can drink during forest fights for one-round attack, defence or healing effects. |
| ❌ | 🔴 Hard | [BlackJack](modules/blackjack.md) | A blackjack table for the PQcomp casino. |
| ❌ | 🟡 Medium | [Bladder](modules/bladder.md) | A "needs" stat: the player's bladder fills up (mostly through other modules such as food and drink), and if it gets too full they wet themselves and lose charm. |
| ❌ | 🟢 Easy | [Casino](modules/pqcasino.md) | A village casino with a chat area and a simple "High Card" game against the dealer. |
| ❌ | 🔴 Hard | [Elvin gift Shop](modules/elvingiftshop.md) | A village gift shop (elven-themed copy of Lonny Luberts' PQ gift shop) where players pay gold to send another player a named gift with an optional note. |
| ❌ | 🔴 Hard | [Emoticons](modules/emoticons.md) | Replaces `*keyword*` codes in commentary with small smiley images and shows a row of clickable smilies under the chat box, with a popup tool for adding, renaming and deleting emoticons. |
| ❌ | 🟡 Medium | [Garland's Stables](modules/garlandstable.md) | A village stable that sells an ostrich egg mount. |
| ❌ | 🟢 Easy | [Home Navs](modules/homenavs.md) | Lets the admin add up to ten custom links (with headings) to the nav bar of the login/home page, for example to forums or a wiki. |
| ❌ | 🟡 Medium | [Huts](modules/huts.md) | Three villager huts (Abby, Blayze, Hopper by default) that players can search for loot when the owner is out, or chat with when the owner is home. |
| ❌ | 🔴 Hard | [Jobs](modules/jobs.md) | A job system: players apply for work at five village workplaces (farm, mill, textile mill, brewery, foundry), staff approve applications, and employees trade forest turns for gold and job experience. |
| ❌ | 🔴 Hard | [Lonny's Castle](modules/lonnycastle.md) | A large explorable castle reached from one village. |
| ❌ | 🔴 Hard | [Medallion Contest](modules/medcontest.md) | A server-wide scavenger hunt: players pay 2 gems to join, then randomly "find" medallions while clicking around the game and turn them in for points. |
| ❌ | 🟡 Medium | [Morgue](modules/morgue.md) | A German-language village morgue ("Leichenschauhaus") listing up to 50 currently dead players and how they died. |
| ❌ | 🔴 Hard | [Odor](modules/odor.md) | A hygiene system: players get smellier each day and from fights, lose charm while stinky, and must bathe at a village bath house or a forest river. |
| ❌ | 🔴 Hard | [Portable Potions](modules/potions.md) | Lets players carry up to 5 healing potions, bought from the Healer or found as random events, and drink one from the character stats bar to heal fully. |
| ❌ | 🔴 Hard | [Secondaryweapon](modules/secondweapon.md) | Adds a ranged second weapon (bow, crossbow or sling) bought with gems. |
| ❌ | 🟢 Easy | [Secret Laboratory](modules/secretlab.md) | A forest special where the player mixes three of six coloured chemicals into a potion and drinks it. |
| ❌ | 🔴 Hard | [Stones](modules/stonesgame.md) | A gem gambling game for Lonny's PQ Casino: an old woman draws three stones and pays out in gems depending on the combination. |
| ❌ | 🟢 Easy | [The Cell](modules/thecell.md) | A moderation "jail": staff with access can lock a player into an interrogation room where the only thing they can do is talk with staff. |
| ❌ | 🟢 Easy | [Top Donators](modules/topdonators.md) | Adds a "Top Donators" page to the Hall of Fame listing the ten players with the most donation points. |
| ❌ | 🟡 Medium | [Trading](modules/trading.md) | A trading post in every village where players buy and sell twelve trade goods at prices that re-roll per town, carrying up to 50 items in a pack. |
| ❌ | 🔴 Hard | [Uploadavatars](modules/uploadavatars.md) | Adds "Upload Avatar" links to the preferences page that open standalone upload scripts placed in a web folder. |
| ❌ | 🔴 Hard | [Use Chow](modules/usechow.md) | Adds hunger and a small food pack. |
| ❌ | 🟡 Medium | [Village News](modules/villagenews.md) | Shows the latest few news lines in the village description, and optionally on the login (home) page. |
| ❌ | 🔴 Hard | [Voodoo Priestess](modules/voodoopriestess.md) | A village hut where players pay gold to put a curse or a blessing on another player. |
| ❌ | 🔴 Hard | [Who's Here](modules/whoshere.md) | Shows a "Who Else is here:" line listing other logged-in players who are on the same page (village, forest, inn, etc.) in the same city. |

## Profession

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟡 Medium | [GP Profession Module -- Mining](modules/gpmining.md) | A gathering-and-crafting profession: players mine ores in a quarry, smelt them into bars and smith bars into weapons and armour (attack/defence 1–15) that they can wear or sell to a shared shop. |
| ❌ | 🟡 Medium | [GP Profession Module -- Prof. 1](modules/gpprof1.md) | A blank, fully admin-configured "gathering and production" profession: players gather raw materials, refine them, and craft weapons or armor (1–15 attack/defense) they can wear or sell. |
| ❌ | 🟡 Medium | [GP Profession Module -- Prof. 2](modules/gpprof2.md) | A blank, fully admin-configured "gathering and production" profession: players gather raw materials, refine them, and craft weapons or armor (1–15 attack/defense) they can wear or sell. |
| ❌ | 🟡 Medium | [GP Profession Module -- Prof. 3](modules/gpprof3.md) | A blank, fully admin-configured "gathering and production" profession: players gather raw materials, refine them, and craft weapons or armor (1–15 attack/defense) they can wear or sell. |
| ❌ | 🟡 Medium | [GP Profession Module -- Prof. 4](modules/gpprof4.md) | A blank, fully admin-configured "gathering and production" profession: players gather raw materials, refine them, and craft weapons or armor (1–15 attack/defense) they can wear or sell. |
| ❌ | 🟡 Medium | [GP Profession Module -- Prof. 5](modules/gpprof5.md) | A blank, fully admin-configured "gathering and production" profession: players gather raw materials, refine them, and craft weapons or armor (1–15 attack/defense) they can wear or sell. |
| ❌ | 🟡 Medium | [GP Profession Module -- Skinning](modules/gpskinning.md) | A preset of the GP gathering and production profession: players skin hides at "The Slaughterhouse", tan them into leather and craft leather armor (1–15 defense) to wear or sell. |
| ❌ | 🟡 Medium | [GP Profession Module -- Woodcutting](modules/gpwoodcutting.md) | A preset of the GP gathering and production profession: players chop tree trunks at "The Lumberyard", saw them into logs and fletch bows (1–15 attack) to wear or sell. |

## PVP

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟡 Medium | [Admin PvP Immunity](modules/adminpvp.md) | Makes listed admin accounts immune to PvP: they cannot be attacked and are shown sleeping among roses. |
| ❌ | 🔴 Hard | [Horcrux](modules/horcrux.md) | Evil players who win enough PvP fights gain horcruxes, each of which automatically brings them back to life once when they die. |
| ❌ | 🟡 Medium | [PvP Balancing based on DKs](modules/pvpbalance.md) | Restricts PvP targets by dragon kills, so veterans cannot attack much newer players (and optionally the reverse). |
| ❌ | 🔴 Hard | [PvP Block](modules/pvpblock.md) | Restricts player-vs-player attacks by dragon-kill band and by clan, and punishes players who try to break the rules. |
| ❌ | 🟢 Easy | [PVP Immunity](modules/pvpimmunity.md) | Lets players opt out of PvP entirely: they can't attack or be attacked, and lose any PvP-related benefit. |
| ❌ | 🟡 Medium | [PvP NoCheat](modules/pvpnocheat.md) | Hides PvP targets that share the attacker's browser ID (uniqueid cookie) or last IP address, to stop players farming their own alternate characters. |

## Quest

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Aladdin's Lamp](modules/dagaladdin.md) | A quest offered by Dag Durnick in the inn (through the dagquests framework): search old ruins for an artifact guarded by a Djinn, for a gold and gem reward. |
| ❌ | 🔴 Hard | [Artifact Quest](modules/artsearch.md) | A once-per-dragon-kill quest given at Lightbringer's Shrine (lament module): explore the dungeons near the old cemetery, beat a flesh golem and claim a named artifact plus gold and gems. |
| ❌ | 🔴 Hard | [Artifact Quest](modules/dagartifact.md) | A Dag Durnick quest in which a clan leader hires the player to recover a stolen relic from an enemy's keep: a chain of four fights, a boss, and a one-in-three door choice. |
| ❌ | 🔴 Hard | [Bandits Quest](modules/dagbandits.md) | A Dag Durnick quest for mid-level players with some reputation: hunt down a team of five bandits (scout, archer, two swordsmen, captain) at their camp outside the capital, then return to Dag for gold and gems. |
| ❌ | 🟡 Medium | [Dags Quests](modules/dagquests.md) | Framework module for Dag Durnick's quest line. |
| ❌ | 🔴 Hard | [Dark Wizard's Tower](modules/dagdarkwizard.md) | A Dag Durnick quest: travel to a dark wizard's tower, kill four lesser wizards and then the Dark Wizard himself for a gold/gem bounty. |
| ❌ | 🔴 Hard | [Manticore Quest](modules/dagmanticore.md) | A Dag Durnick quest for high-level players: search the trails for a manticore that destroyed a wagon, kill it, and keep the loot found at the wreck. |
| ❌ | 🔴 Hard | [Minotaur Quest](modules/dagminotaur.md) | A Dag Durnick quest for mid-level players: search the caves for a minotaur, kill it, and bring its head back to Dag for gold and gems. |
| ❌ | 🔴 Hard | [Quest - Gemtears](modules/quest_gemtears.md) | A multi-step quest for the questbasics system: help the elf Elessa recover stolen gems by finding clues in the forest and the dwarven village, then defeating a Gem Phantasm. |
| ❌ | 🔴 Hard | [Quest - Lost Son](modules/quest_lostson.md) | A questbasics quest, closely copied from Quest - Gemtears: find Angul's missing child via clues in the forest and the troll village, then defeat the "Cone Clown Marionette". |
| ❌ | 🔴 Hard | [Quest - Search for the Lost Bean](modules/quest_beanquest.md) | A short beginner quest for the questbasics quest system: find a man's lost bean via Deimos the haberdasher. |
| ❌ | 🔴 Hard | [Quester](modules/quester.md) | Cedrik the bartender hands out randomly generated multi-stage quests: find named items or kill named monsters in the forest of a given city, ending with a boss. |
| ❌ | 🔴 Hard | [roc Quest](modules/dagroc.md) | A short Dag Durnick quest for high-level players: lie in wait at a village near the forest and kill a giant Roc bird. |
| ❌ | 🔴 Hard | [Shad0w Quest](modules/dagshad0w.md) | A Dag Durnick quest to hunt a "Shad0w" monster in the village sewers. |

## Questhut

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Quest to Points Conversion](modules/qpconversion.md) | Lets players convert Quest points (from the questbasics quest hut) into Hunter's Lodge donation points, and optionally the reverse. |

## Race Specialities

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Race/Specialty - Lion](modules/racespecialtylion.md) | A re-skin of CortalUX's `racespecialtyreptile` template as a Lion race with its own city (Raor) and a "Lion Powers" specialty. |
| ❌ | 🔴 Hard | [Race/Specialty - Reptile](modules/racespecialtyreptile.md) | A combined race and specialty: a Reptile race with its own city (Sslyther) and stable, plus a "Reptile Powers" specialty only Reptiles may take, split into magic, melee and ranged sub-schools. |

## Races

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟡 Medium | [Race - Adony](modules/raceadony.md) | A vain human offshoot race that lives in the human city. |
| ❌ | 🟡 Medium | [Race - Amazon](modules/raceamaz.md) | A female-only player race unlocked after a number of dragon kills. |
| ❌ | 🔴 Hard | [Race - Angel](modules/raceangel.md) | A high-level "good" player race with a defense bonus and its own cloud village, Sidhielar. |
| ❌ | 🔴 Hard | [Race - Archangel](modules/racearchangel_city.md) | A high-level "good" race with its own village (Vicus Sanctum). |
| ❌ | 🟡 Medium | [Race - Barbarian](modules/racebarb.md) | A male-only race unlocked after a few dragon kills. |
| ❌ | 🟡 Medium | [Race - Birdy](modules/racebirdy.md) | A bird-folk race with a large defense bonus and its own village, Cliff Side. |
| ❌ | 🟡 Medium | [Race - Byrd](modules/racebyrd.md) | A winged tree-dwelling race that lives in the Elf village. |
| ❌ | 🔴 Hard | [Race - Byrd (city)](modules/racebyrdc.md) | The Byrd race (pet Hawk minion, more attack, less defense) with its own treetop village, Neergreve, and a temple where players buy short attack buffs. |
| ❌ | 🔴 Hard | [Race - canadian](modules/racecanadian.md) | A joke race (Canadians "jazzed on Timmy's") that copies the core Human race: extra forest fights each day, plus a village (Ottawa) with its own rebranded stable, "Petland". |
| ❌ | 🔴 Hard | [Race - Celestial](modules/racecelestial.md) | A cloud-dwelling race with a small combat buff and its own village, Tyranith. |
| ❌ | 🔴 Hard | [Race - Centaur](modules/racecentaur.md) | A horse-folk race that lives in the Human village and gets extra travel between cities each day. |
| ❌ | 🟢 Easy | [Race - Custom Troll Weapons](modules/customweapons_troll.md) | Gives Troll characters their own list of weapon names (sticks, clubs, flails, morningstars) and keeps them out of the normal weapon shop except in the Dwarf city. |
| ❌ | 🔴 Hard | [Race - Cyclops](modules/racecyclops.md) | A fully configurable "giant" race from a generic race-pack template: every stat bonus is a setting, and the race itself levels up as the player wins fights. |
| ❌ | 🟡 Medium | [Race - Dark Elf](modules/racedarkelf.md) | A Dark Elf race with a very small defense bonus and its own gloomy village, Kemsley. |
| ❌ | 🟡 Medium | [Race - Dark Felyne](modules/racedarkfelyne.md) | A dark variant of the core Felyne (cat) race with a defense bonus. |
| ❌ | 🟡 Medium | [Race - Dark Pixie](modules/racedarkpixie.md) | A small attack-bonus race that lives in the Draconis village. |
| ❌ | 🔴 Hard | [Race - Demon](modules/racedemon.md) | A high-level "evil" player race with an attack bonus and its own underworld village, Tartaros. |
| ❌ | 🔴 Hard | [Race - Demonic Angel](modules/racedemonangel.md) | A donator-only race bought in the Hunter's Lodge. |
| ❌ | 🟡 Medium | [Race - Deryni](modules/racederyni.md) | A Human-style race (one extra forest fight a day) with its own forest village, Cor Culdi, whose stables are rebranded as "Pandora's Ranch". |
| ❌ | 🔴 Hard | [Race - Donator only Dragon Rider](modules/racedragonr.md) | A donator race bought in the Hunter's Lodge. |
| ❌ | 🔴 Hard | [Race - Draconis (city)](modules/racedraconis.md) | A half-dragon race whose power grows the more evil the player's alignment is, with its own village, Cecrops. |
| ❌ | 🟡 Medium | [Race - Draconus](modules/racedraconus.md) | A late-game, female-only dragon-folk race living in the Human village, adapted from a Succubus race. |
| ❌ | 🟡 Medium | [Race - Dragon Rider](modules/racedrider.md) | The original, free version of the Dragon Rider race (living in the Elf village). |
| ❌ | 🔴 Hard | [Race - Dragoon](modules/racedragoon.md) | A donator race bought in the Hunter's Lodge and usable after enough dragon kills. |
| ❌ | 🔴 Hard | [Race - Drakling](modules/racedrakling.md) | A "dragon-blooded" race built on the same configurable race-pack template as `racecyclops`: every bonus is a setting and the race levels up through forest and PvP wins. |
| ❌ | 🟡 Medium | [Race - Drow](modules/racedrow.md) | A dark-elf race that lives in the Elf village and gets extra hitpoints each day based on its favor with Ramius. |
| ✅ | — | [Race - Dwarf](modules/racedwarf.md) | The core Dwarf player race. |
| ❌ | 🔴 Hard | [Race - Elemental](modules/raceelemental.md) | A race with its own village, Elemenia, that gets one of four random elemental buffs each day (flame shield, healing, stone skin or wind blades). |
| ✅ | — | [Race - Elf](modules/raceelf.md) | The core Elf player race. |
| ❌ | 🟡 Medium | [Race - Equine](modules/racehorse.md) | A horse-folk race whose only bonus is 20 extra travel points per day, plus its own grassland village (Breyar by default) with a re-themed stable. |
| ❌ | 🟡 Medium | [Race - Faerie](modules/racefaer.md) | A female-only race living in the Elf village, with a defense bonus that grows with the player's charm (capped). |
| ❌ | 🟡 Medium | [Race - Felyne](modules/racecat.md) | A cat-people player race that lives in the human city. |
| ❌ | 🟡 Medium | [Race - Ferengi](modules/raceferengi.md) | A Star Trek joke race that is a near-copy of the core Human race: one extra forest fight a day and its own village, Ferenginar, with Bertold's Bestiary as the stable. |
| ❌ | 🔴 Hard | [Race - Fiend](modules/racefiend.md) | A fire-and-brimstone race with a small defense bonus and its own village, Pythirian. |
| ❌ | 🔴 Hard | [Race - Formorian Monk](modules/raceformorianmonk.md) | A monk race living in the Troll village, built from the core Felyne code. |
| ❌ | 🟡 Medium | [Race - Gargoyle](modules/racegargoyle.md) | A slow, tough cave race living in the Dwarf village: roughly double defense and an extra PvP fight a day, but a quarter of the day's forest fights lost. |
| ❌ | 🟡 Medium | [Race - Geek](modules/racegeek.md) | A joke computer-geek race with a defense bonus and its own village, "Program Files". |
| ❌ | 🔴 Hard | [Race - Gefallener Engel (Fallen Angel)](modules/racefallenangel.md) | A German high-level donator race, "Fallen Angel", living in the Vampire village. |
| ❌ | 🟡 Medium | [Race - Ghoul](modules/raceghoul.md) | An undead race living in the Vampire village that gets extra hitpoints each day based on its favor with Ramius. |
| ❌ | 🟡 Medium | [Race - Giant](modules/racegiant.md) | A player race of Giants with extra hit points and attack that grows with level, plus their own village (Elbaf by default) when `cities` is active. |
| ❌ | 🟡 Medium | [Race - Gnome (city)](modules/racegnome.md) | A gem-obsessed Gnome race with its own village (Elysombra by default). |
| ❌ | 🟡 Medium | [Race - God](modules/racegod.md) | A male-only, high-DK "God" race with a flat +30% attack buff. |
| ❌ | 🟡 Medium | [Race - Goddess](modules/racegoddess.md) | Intended as the female-only counterpart of `racegod` (+30% attack, high DK requirement). |
| ❌ | 🔴 Hard | [Race - Goth](modules/racegoth.md) | A Goth race (based on the Vampire race) whose attack bonus grows with the player's favor with Ramius, plus its own village, "Music City". |
| ❌ | 🟡 Medium | [Race - Greedy Barbarian](modules/racegreedy_barbarian.md) | A Barbarian variant that earns extra forest experience and has its own sky city (Hrothgar by default) with a "Misty Cloud" ale bar. |
| ❌ | 🟡 Medium | [Race - Greedy Dwarf](modules/racegreedydwarf.md) | A Dwarf variant whose attack bonus is meant to grow with the gold on hand, and which earns extra creature gold. |
| ❌ | 🔴 Hard | [Race - Green Dragon](modules/racedragon.md) | Lets players be a young Green Dragon after a few dragon kills: a fire-breath minion and a defense bonus, living in the Human village. |
| ❌ | 🟡 Medium | [Race - Half-Elf](modules/racehalfelf.md) | A Half-Elf race living in the Elf village: one extra forest fight per day and a defense buff, but less gold. |
| ❌ | 🟡 Medium | [Race - Halfling](modules/racehalf.md) | A simple Halfling race with +20% creature gold and its own western village, "Overthere". |
| ❌ | 🔴 Hard | [Race - Halfling](modules/racehalfling.md) | A sneaky Halfling race meant to live in the Gnome village: +30% creature gold, a defense buff, thief specialty, and fewer PvP fights. |
| ❌ | 🔴 Hard | [Race - Harpy](modules/raceharpy.md) | A female-only, fully configurable "levelling" race from Thanatos's RacePack (siblings: `raceminotaur`, `raceorc`). |
| ✅ | — | [Race - Human](modules/racehuman.md) | The core Human player race. |
| ❌ | 🟡 Medium | [Race - Imp](modules/raceimp.md) | A male-only Imp race living in the Elf village, with an attack buff based on the player's charm. |
| ❌ | 🔴 Hard | [Race - Joker](modules/racejoker.md) | A chaotic "Improbable Island" race whose stats are re-rolled at random every day, with its own village (AceHigh) and four once-per-use combat powers. |
| ❌ | 🔴 Hard | [Race - Kittymorph](modules/racekittymorph.md) | An "Improbable Island" cat-person race: more attack and charm, less defense, extra travel, bonus favor in the graveyard and a "Nude Fighting" combat power, with its own village (Kittania). |
| ❌ | 🟡 Medium | [Race - klingon](modules/raceklingon.md) | A Star Trek-themed copy of the core Human race: one extra forest fight per day, plus a "space city" village (Quo'nos) with its own stable. |
| ❌ | 🔴 Hard | [Race - Kronos](modules/racekronos.md) | A defensive race (modelled on the core Troll/Dwarf pattern) from a war-ruined brimstone city, Athanasius. |
| ❌ | 🔴 Hard | [Race - Lich](modules/racelich.md) | An evil undead race that lives in the Vampire city. |
| ❌ | 🟡 Medium | [Race - Lizardman](modules/racelzrd.md) | A Lizardman race with a flat attack bonus and its own desert city, Xargathus. |
| ❌ | 🔴 Hard | [Race - Lupine](modules/racelupe.md) | A wolf-folk race with a tribal encampment village (Thundarulf), a short daily ancestral-spirits combat buff, and an optional "spirit ride" that teleports the player home at the cost of all HP and turns. |
| ❌ | 🔴 Hard | [Race - Lycan](modules/racelycan.md) | A half-vampire, half-werewolf race for veteran players (50 DKs by default) living in the Vampire village. |
| ❌ | 🔴 Hard | [Race - Mermaid](modules/racemermaid.md) | An undersea Mermaid race (a reskin of the core Human race) with its own city, Atlantis, and a Sea Witch stable. |
| ❌ | 🔴 Hard | [Race - Midget](modules/racemidget.md) | A crude-humour "Improbable Island" race: strong attack and defense buffs and a once-a-day "Midget Rage", offset by fewer travels, lower charm and lost graveyard favor. |
| ❌ | 🔴 Hard | [Race - Minotaur](modules/raceminotaur.md) | A male-only, fully configurable "levelling" race from Thanatos's RacePack (same code as `raceharpy` and `raceorc`). |
| ❌ | 🟡 Medium | [Race - Monkie](modules/racemonkie.md) | A joke re-text of `raceimp`: a male-only monkey race living in the Elf village, with an attack buff based on charm. |
| ❌ | 🔴 Hard | [Race - Mutant](modules/racemutant.md) | An "Improbable Island" mutant race: +20% attack and defense and a life-draining "Noodly Appendage" power, at the cost of charm and graveyard favor. |
| ❌ | 🟡 Medium | [Race - Ninja](modules/raceninja.md) | A "Shadow Warrior" Ninja race with a level-scaling defense buff and its own valley village, "Shadow Realm". |
| ❌ | 🔴 Hard | [Race - Orc](modules/raceorc.md) | A configurable "levelling" Orc race from Thanatos's RacePack (same code as `raceharpy` and `raceminotaur`, without the gold bonus). |
| ❌ | 🟢 Easy | [Race - Ork](modules/raceork.md) | A German-language Ork race that lives in the Troll village. |
| ❌ | 🔴 Hard | [Race - Paladin](modules/racepaladin.md) | An alignment-based Paladin race with its own village, LightHaven: the better the player's alignment, the more daily hit points and forest fights. |
| ❌ | 🔴 Hard | [Race - Penguin based on Race - Storm Giant by Chris Vorndran](modules/racepenguin.md) | A cute Penguin race living in the `icetown` village, plus a premium "Emperor Penguin" variant bought in the Hunter's Lodge for donation points. |
| ❌ | 🔴 Hard | [Race - Pirate](modules/racepirate.md) | A Pirate race (a reskin of the core Troll race) with a level-scaling attack bonus and its own port village, Port Royal. |
| ❌ | 🔴 Hard | [Race - Raver](modules/raceraver.md) | A copy of `racelycan` re-themed as party-going Ravers living in the Goth village. |
| ❌ | 🔴 Hard | [Race - Robot](modules/racerobot.md) | An "Improbable Island" Robot race: more attack, much less defense, per-round self-repair, switchable over/underclock modes and a daily OverDrive, but no access to the healer. |
| ❌ | 🟡 Medium | [Race - Samurai](modules/racesamu.md) | A Samurai race living in the Human village, with a defense buff, frequent gem finds that also raise attack permanently, and almost no mine deaths. |
| ❌ | 🟡 Medium | [Race - Sandeman](modules/racesandeman.md) | A nomadic warrior race living in the Human village (based on the core Felyne race): attack and defense bonuses, occasional gems, less gold. |
| ❌ | 🟡 Medium | [Race - Saurian](modules/racesaurian.md) | A lizard-folk player race that lives in the troll city. |
| ❌ | 🔴 Hard | [Race - Searinoa](modules/racesearinoa.md) | A water-wielding swamp race bought with donation points in the Hunter's Lodge. |
| ❌ | 🔴 Hard | [Race - Selkie](modules/raceselkie.md) | A rare water-fey race that only unlocks for experienced Elf or Human players skilled in Mystical Powers. |
| ❌ | 🟡 Medium | [Race - Slug](modules/raceslug.md) | A joke player race that lives in the human city. |
| ❌ | 🟡 Medium | [Race - Smurf](modules/race_smurf.md) | A joke race for players with enough dragon kills. |
| ❌ | 🔴 Hard | [Race - Storm Giant](modules/racestorm.md) | A premium player race bought with donator points in the Hunter's Lodge. |
| ❌ | 🔴 Hard | [Race - Titan (city)](modules/racetitan.md) | A half-god player race with its own city, Promethopolis, whose daily bonuses depend on the player's alignment (from the `alignment` module). |
| ❌ | 🟡 Medium | [Race - Toki](modules/racebunny.md) | A rabbit-folk race ("Toki") with a defense bonus and its own hill village, Under Hill. |
| ✅ | — | [Race - Troll](modules/racetroll.md) | The core Troll player race. |
| ❌ | 🟡 Medium | [Race - Urgal](modules/raceurgal.md) | A player race based on the Urgals of the Inheritance books, with its own fire-and-brimstone village (Orthiad). |
| ❌ | 🔴 Hard | [Race - Vampire](modules/racevamp.md) | A Vampire race whose attack bonus grows with the player's favour with Ramius. |
| ❌ | 🔴 Hard | [Race - Vampire](modules/racevampire.md) | A fully configurable Vampire race with a race-level system: every `cre_req` wins raises the player's Vampire level, which increases the race bonuses. |
| ❌ | 🔴 Hard | [Race - Viking](modules/racevik.md) | A Viking race that is free inside a dragon-kill window (default 28–47 DKs) and can otherwise be bought in the Hunter's Lodge for a limited number of dragon kills. |
| ❌ | 🟡 Medium | [Race - Vulcan](modules/racevulcan.md) | A copy of the core Human race module renamed to "Vulcan", with its own village (default "Vulcan") and stable. |
| ❌ | 🟡 Medium | [Race - Water Elf](modules/racewaterelf.md) | An elf sub-race living in the elf city with a strong defence bonus and a small gem bonus, at the cost of less gold and slightly more damage taken. |
| ❌ | 🔴 Hard | [Race - Werewolf](modules/racewerewolf.md) | A temporary race: Humans who have been infected (by the `rabidwerewolf` forest event) may turn into Werewolves on a full-moon new day. |
| ❌ | 🟡 Medium | [Race - Whitelighter](modules/racewhitelighter.md) | A "guardian angel" race (from the TV show Charmed) living in the human city. |
| ❌ | 🔴 Hard | [Race - Zombie](modules/racezombie.md) | A comic Zombie race from Improbable Island, with its own village (New Pittsburgh). |
| ❌ | 🔴 Hard | [Race Creator](modules/race_creator.md) | A database-driven replacement for individual race modules: staff create, edit, activate and delete races in the Grotto, including per-race newday buffs and optional raw PHP hook code. |
| ❌ | 🔴 Hard | [Race Customise Text](modules/race_customisetext.md) | An add-on for race_creator that lets staff replace the village, stables, armour shop, weapon shop and mercenary camp text for each created race. |
| ❌ | 🔴 Hard | [Race Mine Death Chance](modules/race_minedeathchance.md) | Adds a "Mine Death Chance" tab to the race_creator editor. |
| ❌ | 🔴 Hard | [Race Prerequisites](modules/race_prerequisites.md) | A race_creator add-on that limits which created races a player can pick, based on dragon kills, alignment, charm, gender or available donation points. |
| ❌ | 🔴 Hard | [Race Weapon/Armour Names](modules/race_weaponarmour.md) | A race_creator add-on that renames the 15 weapon and 15 armour levels and can make them cheaper for each created race, but only in that race's home village. |
| ❌ | 🔴 Hard | [Rasse - Echse](modules/racesaur.md) | An old (0.9.8-era) German-language lizard-folk race ("Echse", from LoGD ext GER) with its own underground cave city, Zachazzas, and a "Zoo" stable. |
| ❌ | 🟡 Medium | [Rasse - Echse (Race - Lizard)](modules/raceechse.md) | A German lizard-folk race ("Echse") that lives in the Human village and sometimes regenerates after forest fights by shedding its skin. |
| ❌ | 🔴 Hard | [Rasse - Vampir](modules/racevampir.md) | A German-language Vampire race from the "Fertigkeiten" (skills) package. |
| ❌ | 🔴 Hard | [Rasse - Vanthira](modules/racevanthira.md) | A German-language race of "wanderers between worlds" from the Fertigkeiten package. |

## Racial Buff

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟢 Easy | [Bloodlust](modules/rbufftroll.md) | A racial bonus (intended for Trolls) that adds attack based on the player's number of PvP kills. |
| ❌ | 🟡 Medium | [Gold Fever](modules/rbuffdwarf.md) | A racial bonus (intended for Dwarves) that raises the player's maximum hit points according to the gold they carry. |

## Rassen

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Rasse - Lilty](modules/racelilty.md) | A German-language race of lance-wielding Lilty (from Final Fantasy Crystal Chronicles) with their own capital, Altamira. |
| ❌ | 🔴 Hard | [Rasse - Morph](modules/racemorph.md) | A German-language race of hardy "Morphs" from a miserable slum town, Jahkt Sadal, with extra max HP and a short regeneration buff. |

## Rewards

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟢 Easy | [Donation points for DKs](modules/dkdonationreward.md) | Gives players free donation points every N dragon kills, with an optional message on the dragon-kill screen. |
| ❌ | 🟢 Easy | [Newbie gem gift](modules/newbiegemgift.md) | Gives each new player a one-time gift of gems, with a thank-you message, after a set number of new days. |

## RPG

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Charm Drain](modules/cpdrain.md) | A small staff tool for roleplay-heavy servers: adds a form to the village page where staff can type a player's login to take 1 charm from them and announce it in the village chat and news. |

## RPGSL

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟢 Easy | [Acid Dragon](modules/aciddragon.md) | A forest event in which a dragon may spit acid at players who have more charm than their dragon kills allow, burning off part of the excess. |
| ❌ | 🟡 Medium | [Confirm Race and Specialty](modules/confirmrs.md) | Gives players a limited "undo" after picking their race or specialty during a new day. |
| ❌ | 🟢 Easy | [Forest Labyrinth](modules/forest_labyrinth.md) | A forest event meant as a balancing tool: players whose max hitpoints exceed a limit based on dragon kills and level can get lost in a labyrinth and permanently lose some of the excess max HP. |
| ❌ | 🔴 Hard | [Multi Slots](modules/slots.md) | Seven gold slot machines (Dragon, Gem, Death, Fruit, Color, LOTGD, Number) for the PQ Casino, each with its own cost, progressive jackpot and mini-jackpot. |
| ❌ | 🟢 Easy | [Mushroom Strength](modules/mushstrength.md) | The original mushroom forest event: a coin flip between +1 attack with a full heal and -1 attack. |
| ❌ | 🔴 Hard | [Race - Arachnus](modules/racearachnus.md) | A high-level spider-folk race with strong attack and defense bonuses and two extra PvP fights a day, paid for with half the player's charm and reduced forest gold. |
| ❌ | 🔴 Hard | [Race - Archdemon](modules/racearchdemon_city.md) | A high-level "evil" race with its own village (Vicus Nefastus). |
| ❌ | 🟡 Medium | [Race - Greedy Samurai](modules/racegreedy_samurai.md) | A gold-and-gem-hungry variant of the Samurai race (`racesamu`): extra creature gold, a chance at gems in forest fights, and a defense buff that also makes enemies hit much harder. |
| ❌ | 🔴 Hard | [Super Dragon Slots](modules/superslots.md) | A 3x3 slot machine for the PQ Casino with eight paylines, a progressive jackpot, a progressive mini-jackpot and gem prizes. |
| ❌ | 🟢 Easy | [Time Warp](modules/timewarp.md) | A forest event with a swirling time warp in a puddle; jumping in gives the player an extra new day, limited to a set number of uses per day. |
| ❌ | 🔴 Hard | [Turn Tavern](modules/turntavern.md) | A village tavern that sells extra forest turns for gold, with a daily limit. |
| ❌ | 🔴 Hard | [Usechow Bathroom Module](modules/usechow_bathroom.md) | Adds a paid bathroom to Draco's Diner (from usechow). |

## Rule Modules

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟢 Easy | [Site Rules](modules/siterules.md) | A simple "The Law" page listing up to 10 rules and 15 notes typed into the module settings, linked from the village. |
| ❌ | 🟢 Easy | [Staff Rules](modules/staffrules.md) | A page in the superuser grotto listing up to ten staff rules and ten notes, entered by the admin in the module settings. |

## Serialised Editor

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Serialised Editor](modules/serialisededitor.md) | A superuser tool for viewing and editing serialized arrays stored in other modules' player prefs, for modules that have no editor of their own. |

## Shades

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Alternative Resurrection](modules/alternativeresurrect.md) | Replaces the death overlord's normal resurrection with one that does not grant a new day. |
| ❌ | 🟢 Easy | [GraveStones](modules/gravestones.md) | A flavour page in the Shades where dead players read a random joke epitaph. |
| ❌ | 🔴 Hard | [Kill a Foe](modules/killfoe.md) | Adds a Ramius favor in the graveyard: for `favor` points (default 500) a dead player can have Ramius kill any other player. |
| ❌ | 🟡 Medium | [Other Way Resurrection](modules/otherwayresurrect.md) | Adds a cheaper alternative resurrection from Ramius in exchange for a weakened, smelly body: low hitpoints, lost turns and charm, a combat debuff, and (optionally) no forest or PvP for the rest of the day. |
| ❌ | 🔴 Hard | [PvP in Shades](modules/pvpshades.md) | Lets dead players attack other dead, logged-out players in the Shades, fighting with soul points for favor. |
| ❌ | 🟡 Medium | [Restore Soul from Graveyard](modules/restoresoul.md) | Adds a graveyard link that lets a dead player pay favor to Ramius to restore their soul points to full. |

## Shadowblack

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟡 Medium | [Forest Special Race](modules/racefs.md) | A forest event ("a strange light") that can temporarily transform the player into a special race (default "Ice Lizard") for a number of days, with its own combat skill and aura buffs. |

## Signet Series

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Signet Maze 1: Aria Dungeon](modules/signetd1.md) | The first of the five Signet Series dungeons (based on the 1985 game Phantasie). |
| ❌ | 🔴 Hard | [Signet Maze 2: Aarde Temple](modules/signetd2.md) | The second Signet Series dungeon, a temple maze unlocked by buying the Earth map from signetsale after earning the Air Signet in signetd1. |
| ❌ | 🔴 Hard | [Signet Maze 3: Wasser's Castle](modules/signetd3.md) | The third Signet Series dungeon, a castle maze unlocked by buying the Water map after earning the Earth Signet. |
| ❌ | 🔴 Hard | [Signet Maze 4: Fiamma's Fortress](modules/signetd4.md) | The fourth Signet Series dungeon, a fortress maze unlocked by buying the Fire map after earning the Water Signet. |
| ❌ | 🔴 Hard | [Signet Maze 5: Dark Lair](modules/signetd5.md) | The final Signet Series dungeon. |
| ❌ | 🟡 Medium | [Signet Sale](modules/signetsale.md) | The hub of the Signet Series: a map vendor who sells, one at a time, the maps that unlock the five Signet dungeons (signetd1-d5). |

## Specialties

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Black Knight](modules/blackknight.md) | A specialty ("Black Knight", code `BK`) with four necromantic combat skills, plus a broken "Necromancer Hall" shop that cannot be reached. |
| ❌ | 🟡 Medium | [Gunsmanship](modules/gunsmanship.md) | A gun-themed player specialty (code `GS`) with four combat skills. |
| ❌ | 🟢 Easy | [Mana Core](modules/mana.md) | A base "mana" resource for other skill/spell modules to use. |
| ❌ | 🔴 Hard | [Skill Editor](modules/skilleditor.md) | A superuser editor for the `skills` table used by the mana skill system: list, add, edit and delete skills (name, specialty type, level requirement, mana cost and the buff fields the skill applies). |
| ❌ | 🔴 Hard | [Specialty - Alchemist](modules/specialtyalchemist.md) | An alchemy specialty (code `XX`) with four combat skills. |
| ❌ | 🔴 Hard | [Specialty - Arcane Runes](modules/specialtyarcanerunes.md) | A rune-magic specialty (code `AR`) with four combat skills. |
| ❌ | 🟡 Medium | [Specialty - Arcanist Skills](modules/specialtyarcanistskills.md) | A spellcaster specialty (code `AS`) with four combat skills, including dragon-form transformations, plus a book in Lonny's Castle library that raises the skill. |
| ❌ | 🟡 Medium | [Specialty - Archer](modules/specialtyarcher.md) | A bow-themed specialty (code `AR`) with five combat skills costing 1–5 use points. |
| ❌ | 🟡 Medium | [Specialty - Barbarian](modules/specialtybarbarian.md) | A D&D-style Barbarian specialty (code `BB`) with fairly modest combat buffs, offset by +1 max hit point every time the player beats a master. |
| ❌ | 🔴 Hard | [Specialty - Bard](modules/specialtybard.md) | A charm-based Bard specialty (code `BA`) whose buff duration and daily uses grow with the player's charm. |
| ❌ | 🔴 Hard | [Specialty - Beast Calling](modules/specialtybeastcall.md) | A nature specialty (code `BC`) that summons animals in combat. |
| ❌ | 🔴 Hard | [Specialty - Black Knight](modules/specialtyblackknight.md) | An evil-knight specialty (code `BK`) restricted to players with low alignment and 25+ dragon kills. |
| ❌ | 🟡 Medium | [Specialty - Blood Magus](modules/specialtybloodmagus.md) | A blood-magic specialty (code `BM`), loosely based on the D&D prestige class, whose stronger skills scale with the player's current hit points. |
| ❌ | 🟡 Medium | [Specialty - CanadiaNinja](modules/specialtycanadianinja.md) | A joke specialty (code `CN`) built around Tim Hortons coffee shop gags: timbit companions, stale coffee and an attack beaver. |
| ❌ | 🔴 Hard | [Specialty - Care of Magical Creatures](modules/specialtymagicalcreatures.md) | A Harry Potter themed specialty (code `MC`) that summons magical creatures in combat. |
| ❌ | 🟡 Medium | [Specialty - Castellan](modules/castellan.md) | A high-level specialty ("Summon Mythical Creatures") available only after `mindk` dragon kills (default 100). |
| ❌ | 🟡 Medium | [Specialty - Chaos Master](modules/specialty_chm.md) | A player specialty (chosen at new day) with four combat skills themed on soul/elemental power. |
| ❌ | 🔴 Hard | [Specialty - Charms](modules/specialtycharms.md) | A Harry Potter themed specialty (code `CH`) with four charm spells. |
| ❌ | 🟡 Medium | [Specialty - Chicken Mage](modules/specialtychickenmage.md) | A joke specialty whose powers summon attacking chickens. |
| ❌ | 🟡 Medium | [Specialty - Chronomancy](modules/specialtychronomancer.md) | A time-magic specialty (code `CH`) based on Enderandrew's Druid module, with four combat skills and a Lonny's Castle library book. |
| ❌ | 🔴 Hard | [Specialty - Cleric](modules/specialtycleric.md) | A healing-focused D&D Cleric specialty (code `CL`). |
| ❌ | 🟡 Medium | [Specialty - Combat Tactics](modules/specialtycombattactics.md) | A modern-military specialty (code `CT`) built on the core Dark Arts template: backup troops, a knife ambush, disarm and a flashbang. |
| ❌ | 🔴 Hard | [Specialty - Daemonic Powers](modules/specialtydaemon.md) | A demonic specialty (code `DP`) that summons daemons and lowers the player's alignment when chosen and every day after. |
| ✅ | — | [Specialty - Dark Arts](modules/specialtydarkarts.md) | One of the three core specialties (code `DA`): necromantic powers including a skeleton companion, a voodoo strike, a damage-halving curse and a total disable. |
| ❌ | 🔴 Hard | [Specialty - Diebeskünste (Thieving Skills, Fertigkeiten version)](modules/specialtythiefskillsfw.md) | A German replacement for the core Thieving Skills specialty, part of the "Fertigkeiten" skill system. |
| ❌ | 🔴 Hard | [Specialty - Draconic Magic](modules/specialtydraconicmagic.md) | A mana-based specialty (code `DM`) for Thanatos's Mana Core. |
| ❌ | 🟡 Medium | [Specialty - Dragoon Specialty](modules/specialtydragoon.md) | A warrior specialty (code `dgr`) themed on fighting the Green Dragon, with mild heal/defence/attack buffs and one strong 10-round fury. |
| ❌ | 🔴 Hard | [Specialty - Druide](modules/specialtydruid.md) | A German-language Druid specialty (code `DR`) from the "Fertigkeiten" (skills) system. |
| ❌ | 🔴 Hard | [Specialty - Elementalist Skills](modules/specialtyelementalistskills.md) | An elemental-summoning specialty (code `EL`). |
| ❌ | 🟡 Medium | [Specialty - Fighter](modules/specialtyfighter.md) | A D&D-style Fighter specialty (code `FI`) with straightforward attack/defence feats and a Lonny's Castle library book. |
| ❌ | 🔴 Hard | [Specialty - Forbidden Arts](modules/specialtyforbiddenarts.md) | A mana-based specialty (code `FA`) for Thanatos's Mana Core. |
| ❌ | 🟡 Medium | [Specialty - Fruit Thrower](modules/specialtyfruit.md) | A joke specialty (code `FT`) where the player throws apples, drops banana peels and eats fruit. |
| ❌ | 🔴 Hard | [Specialty - Geek](modules/specialtygeek.md) | A joke computer-geek specialty (code `GK`) made by re-texting Lexington's White Knight. |
| ❌ | 🟡 Medium | [Specialty - Geomancy](modules/specialtygeomancy.md) | An earth-magic specialty (code `GE`) based on the core Mystical Powers module. |
| ❌ | 🟡 Medium | [Specialty - Gladiator](modules/specialtygladiator.md) | An arena-fighter specialty (code `GL`) based on the core Mystical Powers module. |
| ❌ | 🟡 Medium | [Specialty - Goth Rocker](modules/specialtygothrocker.md) | A rock-music specialty (code `GR`) built from the Lunarian Powers template. |
| ❌ | 🟡 Medium | [Specialty - Green Dragon Magics](modules/specialtygreendragon.md) | A fire-breathing specialty (code `GD`) meant to accompany the Green Dragon race, based on the Chicken Mage specialty. |
| ❌ | 🟡 Medium | [Specialty - Grey Knight](modules/specialtygreyknight.md) | A neutral-knight specialty (code `GK`) restricted to players with middling alignment, part of a set with the White and Black Knights. |
| ❌ | 🟡 Medium | [Specialty - Hand Techniques](modules/specialtyhand.md) | An assassin-style martial specialty (code `HT`) with enemy-weakening skills. |
| ❌ | 🟡 Medium | [Specialty - Jedi](modules/specialtyjedi.md) | A Star Wars "light side of the Force" specialty (code `FJ`) whose skills scale with the player's level. |
| ❌ | 🟡 Medium | [Specialty - Juggling Act](modules/specialtyjuggle.md) | A juggler specialty (code `JA`), based on Hand Techniques, whose skills spend the player's gold and, at the top level, throw away the player's weapon and armour for good. |
| ❌ | 🟡 Medium | [Specialty - Laziness](modules/specialty_laziness.md) | A joke player specialty about doing nothing, with four combat skills (Wait, Con, Daydream, Make Excuses). |
| ❌ | 🟡 Medium | [Specialty - Lunarian Powers](modules/specialtylunarianpowers.md) | A moon-magic specialty (code `LP`) built with Lonny's Module Builder template. |
| ❌ | 🔴 Hard | [Specialty - Magician](modules/specialtymagician.md) | A stage-magician specialty (code `MA`) with rabbit-themed skills. |
| ❌ | 🟡 Medium | [Specialty - Merchant Skills](modules/specialtymerchantskills.md) | A wealthy-merchant specialty (code `ME`) whose skills are themed on money (flashing wealth, bribes, hired help). |
| ❌ | 🔴 Hard | [Specialty - Monk Skills](modules/specialtymonkskills.md) | An unarmed Monk specialty (code `MN`). |
| ❌ | 🔴 Hard | [Specialty - Mystical Powers](modules/specialtymysticalpowers.md) | A mana-based specialty (code `MP`) for Thanatos's Mana Core. |
| ✅ | — | [Specialty - Mystical Powers](modules/specialtymysticpower.md) | One of the three core specialties (code `MP`): elemental magic with regeneration, area damage, life steal and a damage-reflecting aura. |
| ❌ | 🟡 Medium | [Specialty - Nekomancer](modules/specialtynekomancer.md) | A cat-summoning specialty (code `NM`) with five skills, a "Class Proficiency" level that grows over time, and extra perks for Felyne-race players. |
| ❌ | 🟡 Medium | [Specialty - Ninja](modules/specialtyninja.md) | A basic stealth/assassin specialty (code `NI`) with four combat skills, available to everyone with no restrictions. |
| ❌ | 🔴 Hard | [Specialty - Paladin](modules/specialtypaladin.md) | A holy-warrior specialty (code `PL`, "Paladin Gifts") whose daily uses depend on good alignment. |
| ❌ | 🟡 Medium | [Specialty - Profit Skills](modules/specialtyprofitskills.md) | A gold-and-greed themed specialty (code `PS`) built as a reskin of the core Dark Arts module. |
| ❌ | 🟡 Medium | [Specialty - Psionic Skills](modules/specialtypsionicskills.md) | A mind-power specialty (code `PS`) with four combat skills, optionally gated by dragon kills and donation points. |
| ❌ | 🟡 Medium | [Specialty - Psychic Powers](modules/specialtypsychic.md) | A psychic specialty (code `PE`) with anticipation, damage, healing and a blast skill. |
| ❌ | 🔴 Hard | [Specialty - Quidditch Skills](modules/specialtyquidditch.md) | A Harry Potter themed specialty (code `QS`) for a Voldemort-flavoured server, adapted from a Tactics specialty. |
| ❌ | 🔴 Hard | [Specialty - Ranger](modules/specialtyranger.md) | A nature specialty (code `RS`, "Ranger Senses") with animal and plant skills. |
| ❌ | 🔴 Hard | [Specialty - Rhetoric](modules/specialtyrhetoric.md) | A comic "power of words" specialty (code `RH`, "Rhetoric Skills"). |
| ❌ | 🟡 Medium | [Specialty - Rogue](modules/specialtyrogue.md) | A D&D-style Rogue specialty (code `RO`, "Rogue Feats") with four combat skills, unlocked by dragon kills. |
| ❌ | 🔴 Hard | [Specialty - Seductive Skills](modules/specialtyseductiveskills.md) | A charm/seduction specialty (code `SE`). |
| ❌ | 🟡 Medium | [Specialty - Sith](modules/specialtysith.md) | A Star Wars "dark side of the Force" specialty (code `FS`) with four Force powers. |
| ❌ | 🔴 Hard | [Specialty - Stratomancer](modules/specialtystratomancer.md) | A weather-magic specialty (code `ST`, "Weather Control") with four combat skills, plus a button in the village (and Shades) that lets the player spend a use point to change the `weather` module's current weather. |
| ❌ | 🟡 Medium | [Specialty - Summoner](modules/specialtysummoner.md) | A summoning specialty (code `SU`) whose four skills call minions that scale with the player's level. |
| ❌ | 🟡 Medium | [Specialty - Swordsman](modules/specialtyswordsman.md) | A plain fighter specialty (code `SW`) with four melee skills, available to everyone. |
| ❌ | 🟡 Medium | [Specialty - Tactics](modules/specialtytacticsskills.md) | A strategy specialty (code `TA`, "Tactics Skills") with four combat skills, unlocked by dragon kills. |
| ❌ | 🔴 Hard | [Specialty - Telekinesis](modules/specialtytelekinesis.md) | A mind-over-matter specialty (code `TK`) built from the core Dark Arts module, available to everyone. |
| ✅ | — | [Specialty - Thieving Skills](modules/specialtythiefskills.md) | One of the three core specialties (code `TS`): rogue tricks that weaken the enemy or multiply the player's attack and defense. |
| ❌ | 🟡 Medium | [Specialty - Unholy Powers](modules/specialtydemon.md) | A dark-magic specialty (code `UP`) whose powers come from the death overlord (Ramius). |
| ❌ | 🔴 Hard | [Specialty - Vengeance](modules/specialtyvengeance.md) | A forest-magic revenge specialty (code `VN`) for a survivor of a dragon attack, with four skills. |
| ❌ | 🟡 Medium | [Specialty - Waffenmeister (Weapon Master)](modules/specialtywaffenmeister.md) | A German weapon-master specialty (code `WM`) from the "Fertigkeiten" package, meant to replace the core Thieving Skills as the basic fighter specialty (since the Fertigkeiten thief now needs Sneaking skill). |
| ❌ | 🔴 Hard | [Specialty - Waldläufer (Ranger, Fertigkeiten version)](modules/specialtywaldlaeufer.md) | A German forest-ranger specialty (code `WA`) from the "Fertigkeiten" package. |
| ❌ | 🔴 Hard | [Specialty - Warrior Skills](modules/specialtywarriorskills.md) | A joke "warrior" specialty (code `WS`) built from the core Dark Arts module. |
| ❌ | 🔴 Hard | [Specialty - White Knight](modules/specialtywhiteknight.md) | A holy-knight specialty (code `WK`) for good-aligned players, with healing and strong buff skills. |
| ❌ | 🟡 Medium | [Specialty - Whitelighter Skills](modules/specialty_whitelighterskills.md) | A specialty (code `WS`) themed on the Whitelighters from the TV show Charmed, with four combat skills. |

## Spezialrassen

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Race - gefallener Engel](modules/racegefallenerengel.md) | A German "fallen angel" race with its own village, Glorfindal (a copy of the Elf village text). |
| ❌ | 🔴 Hard | [Race - Schwertjaeger](modules/raceschwertjaeger.md) | A German-language player race ("sword hunters") with its own village, Khorinis. |

## Stadttor

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Das Stadttor (The City Gate)](modules/stadttor.md) | A German module that puts a guarded city gate and city wall between the village and the outside world (forest, travel). |
| ❌ | 🔴 Hard | [Der Henker im Wald](modules/derhenker.md) | A German forest special ("The Hangman in the Forest"): each game day a list of random players is drawn, and if a listed player meets the hangman in the forest they are hanged and die. |
| ❌ | 🔴 Hard | [Der Richtplatz](modules/richtplatz.md) | German-language add-on for the Stadttor (city gate) pack: an execution ground outside the gate with a chat area and two random-outcome searches, one of which can kill the player. |
| ❌ | 🔴 Hard | [Der Torshop](modules/torshop.md) | A German-language potion shop at the town gate (`stadttor`) selling multi-day combat buffs and extra forest fights for gold. |
| ❌ | 🔴 Hard | [Die Henkerstube und der Galgen (The Executioner's Room and the Gallows)](modules/henkerstube.md) | A German-language add-on for the execution square (`richtplatz`) at the city gate. |
| ❌ | 🔴 Hard | [Kopfgeldliste (Bounty List)](modules/kopfgeldliste.md) | German-language popup showing the players with the highest open bounties, linked from the character stats sidebar. |
| ❌ | 🔴 Hard | [Stadtmauer-Geheimgang (City Wall Secret Passage)](modules/geheimgang.md) | German-language add-on for the Stadttor (city gate) module: while sneaking along the city wall, the player may find a secret passage and walk it step by step, finding gold, gems, treasure chests, a wall ghost to fight, or a deadly rolling boulder. |

## Stat Display

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟢 Easy | [Age](modules/age.md) | Shows the character's age in the stat bar. |
| ❌ | 🟡 Medium | [Alignment Core](modules/alignment.md) | Gives every player a numeric Good/Neutral/Evil alignment that other modules (and certain kills) raise or lower. |
| ❌ | 🟢 Easy | [Banked Gold Display](modules/bankedgold.md) | Shows the player's bank balance in the character stats panel. |
| ❌ | 🟢 Easy | [Charm Display](modules/showcharm.md) | Adds the player's charm value to the character stats bar. |
| ❌ | 🟡 Medium | [Collectibles HoF](modules/collecthof.md) | Adds a Hall of Fame page ranking players by how many collectibles they own. |
| ❌ | 🟢 Easy | [DragonKill Display](modules/dragonkills.md) | Lets players show their dragon-kill count in the character stats panel. |
| ❌ | 🟢 Easy | [Drunk Display](modules/drunkdisp.md) | Shows the player's drunkenness from the core drinks module as a coloured "Sobriety" description in the character stats. |
| ❌ | 🟢 Easy | [Drunkness Bar](modules/drnknsbar.md) | Shows the player's drunkenness level from the core drinks module as a word in the character stats. |
| ❌ | 🔴 Hard | [Dwelling Stats Display](modules/dwellingstats.md) | Adds a "Dwellings" block to the character stats showing how many finished dwellings the player owns, the gold and gems in their coffers and their guards. |
| ❌ | 🟡 Medium | [Experience Bar](modules/expbar.md) | Replaces the Experience line in the character stats panel with a small progress bar toward the next level, optionally alongside the number and the target. |
| ❌ | 🔴 Hard | [Fertigkeiten-Anzeige (Skill Display)](modules/statsfert.md) | Shows the seven "Fertigkeiten" skill values (archery, climbing, cooking, music, riding, sneaking, swimming) in the character stats sidebar, as numbers, coloured bars, or both. |
| ❌ | 🔴 Hard | [Gems Inbank](modules/gembank.md) | Tiny display add-on for Spider's bank module: shows the number of gems the player has stored in the bank next to their gems in the character stats. |
| ❌ | 🟡 Medium | [Health Bar](modules/healthbar.md) | Replaces the Hitpoints line in the character stats panel with a coloured health bar and/or numbers. |
| ❌ | 🔴 Hard | [Kampfspezialisierung Stat-display](modules/fightspeccharstats.md) | Meant to show the player's fighting specialisation (from elis_fightspec) as "Kampfspezialität" in the "Vital Info" section of the character stats. |
| ❌ | 🟢 Easy | [National Flags](modules/nationflag.md) | Players pick their nationality in their preferences, and a flag image is shown on their bio page. |
| ❌ | 🟡 Medium | [New Day Bar](modules/newdaybar.md) | Adds a "Next day" countdown to the Personal Info stat panel, as text, as a small progress bar, or both. |
| ❌ | 🟢 Easy | [New Day Info in Stats](modules/newdaystats.md) | Shows the real time remaining until the next game day in the stat panel. |
| ❌ | 🟡 Medium | [PK Tracking](modules/pktrack.md) | Counts each player's PvP kills, shows the count in the stat bar and bio, and adds a "Player Kills" Hall of Fame ranking. |
| ❌ | 🟡 Medium | [Skill Bar](modules/skillbar.md) | Shows each specialty the player has uses left in as a "current / max" line with a small coloured bar in the character stats. |
| ❌ | 🟡 Medium | [Stat Display Control Panel](modules/displaycp.md) | Adds optional lines to the character stats panel (specialty, dragon kills, days since DK, charm, gold in bank, seen master, favor, donation points, drunkenness bar, PvPs). |
| ❌ | 🔴 Hard | [Stat Tracker](modules/stattracker.md) | Records per-dragon-kill statistics for each player (fights, flawless rate, PvP results, base stats, days to kill) and shows them as a table from the player's bio. |

## Streets

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Streets Plus](modules/streetsplus.md) | A reworked Streets module: up to five named "city streets" reachable from the village and five "forest streets" reachable from the forest, each with an admin-written description, up to 10 configurable links and its own chat. |
| ❌ | 🔴 Hard | [The Arcadian District](modules/arcadiadist.md) | An add-on for the Streets Plus module that turns its fifth street into a private chat area for veteran players (many dragon kills) or players an admin lets in. |

## Städte (Cities)

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟢 Easy | [Village - Tokyo](modules/villagetokyo.md) | A German-language extra village for the cities module, called Tokyo by default, with its own village and stable texts. |

## Testing

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟡 Medium | [Testing Module](modules/testmodule.md) | The sample/template module shipped with LotGD for developers. |

## Tournament

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟡 Medium | [Hypnosis](modules/hypnotise.md) | A forest event for tournament play: a brownie offers to hypnotise new players, boosting their experience. |

## Translations

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Translation Wizard](modules/translationwizard.md) | An admin tool for translating the game: a much richer replacement for the core `untranslated.php` that lets translators work through untranslated texts by namespace, clean up the tables, scan module source for translatable strings, and pull/push translation packs from a central translation server. |

## Travel

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Caravan Module](modules/caravan.md) | Seasonal travel to the Ghost Town: for a window each year (by default from 24 October for 14 days, i.e. |
| ❌ | 🔴 Hard | [Hitchhiking Module](modules/hitch.md) | Lets a player who is stuck in an outlying village (no free travels and no forest fights left) hitch a wagon ride to the capital, in exchange for doing errands at the next new day. |
| ❌ | 🔴 Hard | [Hurl Player](modules/hurl.md) | A last-resort travel option: a catapult that throws a stranded player to another village once a day when they have no travels and no forest fights left. |
| ❌ | 🔴 Hard | [Ice Caravan](modules/icecaravan.md) | Seasonal ticketed transport to the Ice Town. |
| ❌ | 🔴 Hard | [TravelAgent Module](modules/travelagent.md) | Lets players who have used up both their free travels and their forest fights pay gold for a coach ride to another village, with a small risk of being robbed, wounded or killed on the way. |

## Travel Specials

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [The Sphinx](modules/sphinx.md) | A travel event where a Sphinx blocks the road between cities and demands a fight. |
| ❌ | 🔴 Hard | [The Troll Booth](modules/trollbooth.md) | A travel event: a troll's toll booth on the road between villages. |
| ❌ | 🔴 Hard | [Traveller's Grave](modules/grave.md) | A small travel event: the player can spend a forest fight praying at a roadside grave to gain favor with the death overlord (Ramius). |
| ❌ | 🔴 Hard | [Troll Bridge](modules/trollbridge.md) | A travel event on the road to or from the troll village: a hungry troll under a bridge that the player must talk past, trick, flee from, or fight. |

## Underworld

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟡 Medium | [Resurrection Balance Protection](modules/resbalance.md) | Adds penalties to the new day a player gets when resurrected by Ramius: lost forest fights and, optionally, no visit to the training master that day. |
| ❌ | 🔴 Hard | [valhalla](modules/valhalla.md) | An alternative afterlife for good-aligned players. |

## User Interface

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟡 Medium | [Extra Stats](modules/extrastats.md) | Adds three numbers to the character stats panel: weapon damage, armour strength and drunkenness. |

## Valhalla

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Asgard, Valhalla City of Heroes](modules/hc.md) | A city reached from the Valhalla Ancient Hall for players with enough dragon kills. |
| ❌ | 🔴 Hard | [Bifrost Bridge](modules/bifrost.md) | A way for dead players in the Valhalla afterlife to return to life: walk the Bifrost Bridge for 5 grave fights and get a random result, from instant resurrection to a fight with a monster. |
| ❌ | 🔴 Hard | [Freya's Fjord](modules/ffjord.md) | A flavour-only location for the Valhalla afterlife: a "Freya's Fjord" link in the Ancient Hall leads to a page of nine idle activities with no game effect. |
| ❌ | 🔴 Hard | [Valhalla Gravestones](modules/graves.md) | A flavour page in the Valhalla Ancient Hall where players read a random joke epitaph. |

## Valhalla Specials

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟡 Medium | [Draug Encounter](modules/draugencounter.md) | A once-per-day event in Valhalla's Ancient Hall: a draug asks the dead player for a gem in exchange for a random boon. |
| ❌ | 🔴 Hard | [Odins' Blessing](modules/odinbless.md) | A Valhalla version of Ramius' Blessing: dead players spend a large amount of favor to have Odin bless their weapon or armor until their next dragon kill, with a small chance it is cursed instead. |
| ❌ | 🔴 Hard | [Restore Soul from Ancient Halls](modules/refreshsoul.md) | The Valhalla equivalent of Ramius' "restore soul": in the Ancient Halls, dead players can pay favour to Odin to refill their soul points. |
| ❌ | 🔴 Hard | [Spring of Urda](modules/urda.md) | A random event in the Valhalla module's Ancient Hall (the afterlife for good-aligned players). |
| ❌ | 🔴 Hard | [Talk Odin](modules/talktoodin.md) | A Valhalla version of Talk to Ramius: in the Ancient Halls the player chats with Odin and gains grave fights and favor. |
| ❌ | 🟡 Medium | [Yggdrasil - The Tree Of Life](modules/yggdrasil.md) | A gem sink: at the Tree of Life in a chosen village, players offer gems to Odin for favour (`deathpower`), up to a daily limit, optionally at the cost of forest fights or grave fights. |

## Village

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟢 Easy | [Add Gems module](modules/addgems.md) | A one-off giveaway: every player gets 2 gems once, on their next new day. |
| ❌ | 🔴 Hard | [Additional Tattoos](modules/additionaltattoos.md) | Adds three extra designs to Petra's tattoo parlor that unlock based on player achievements. |
| ❌ | 🔴 Hard | [Advance Village Statue](modules/astatue.md) | An extended version of the core village statue: each village shows a statue of its latest dragon slayer, which takes several days to build. |
| ❌ | 🔴 Hard | [Advanced Hunting Grounds](modules/ahg.md) | An unfinished high-level hunting area meant to let veteran players level past 15. |
| ❌ | 🟡 Medium | [Aelia's Gem Shop](modules/aelia.md) | A village shop that sells donation (lodge) points for gems, with a cap on points per dragon kill. |
| ❌ | 🟡 Medium | [Allow Newday Purchasing](modules/newday.md) | A "Newday machine" in the village market that sells an immediate new day for gold. |
| ❌ | 🔴 Hard | [Aloysius' Market](modules/aloysius.md) | A village trader who takes forest fights in exchange for a chance at one extra PvP fight. |
| ❌ | 🔴 Hard | [Amleine's Music Shop](modules/musicshop.md) | A long-term village shop where players study one of 15 music disciplines per dragon kill. |
| ❌ | 🔴 Hard | [Angul's Alchemy](modules/alchemy.md) | A village shop where players pay gold and gems for a random elixir: combat buffs, charm, extra forest fights or experience. |
| ❌ | 🟡 Medium | [Apothecary/Clinic](modules/clinic.md) | Players can catch poison ivy in the forest (a small permanent attack/defense penalty) and get it cured at a village apothecary, either directly for a fee or by collecting three herbal ingredients found while fighting in the forest. |
| ❌ | 🟡 Medium | [Aravis' Talismans](modules/abc.md) | A village shop that sells a one-use Talisman for favor. |
| ❌ | 🟡 Medium | [Arcadia Village](modules/arcadia.md) | A private "City of Gods" page for veteran players (default 31+ dragon kills) or players an admin lets in: a chat area plus up to ten admin-configured shortcut navs. |
| ❌ | 🟡 Medium | [Atlantis Fishnet](modules/fishnet.md) | A harmless village gag for a city named "Port Royal": a nautical display with a fishnet. |
| ❌ | 🔴 Hard | [Aura's Gypsy Dance Hut](modules/gdance.md) | A village shop where the player can learn one dance per day for a small buff, extra hitpoints or charm. |
| ❌ | 🔴 Hard | [Bank w/Gem interest](modules/bankgems.md) | Adds gem deposits and withdrawals to the bank, daily gem interest, and a flat extra gold interest. |
| ❌ | 🔴 Hard | [Beggars Lane](modules/beggarslane.md) | A village chat area where players can beg, and other players can give alms. |
| ❌ | 🔴 Hard | [Blacksmith](modules/blacksmith.md) | Replaces the core weapon and armor shops with a blacksmith who gives each player one personally named weapon and armor that improve through kills and gems, in five tiers. |
| ❌ | 🔴 Hard | [Blood Bank](modules/bloodbank.md) | A vampire-themed copy of the core bank for a second village (written for Esoterra). |
| ❌ | 🔴 Hard | [Blood Donations](modules/blooddonations.md) | A village blood bank: non-vampires donate blood once a day for a defence buff; players of the Vampire race drink donated blood for an attack buff. |
| ❌ | 🔴 Hard | [Calle Trader](modules/calletrader.md) | Vernon's market stall: trades calle shells for gems (the currency used to reach the High City) and sells caravan tickets to the Ghost Town and Ice Town. |
| ❌ | 🔴 Hard | [Cemetery Spook Module](modules/cemetery.md) | A cross-world chat gimmick: living players in one village get an "Old Cemetery" where they can whisper to the dead, and dead players in the Shades can "haunt" that village. |
| ❌ | 🔴 Hard | [Charmed One's Shop](modules/charmshop.md) | A village shop (themed on the TV show Charmed) that gives either extra forest fights or an attack buff, a limited number of times per day. |
| ❌ | 🟢 Easy | [Chat Combat](modules/chatcombat.md) | Three role-play chat rooms for "typed" combat. |
| ❌ | 🔴 Hard | [Christmas Ornament Contest](modules/ornament.md) | A Christmas reskin of the pumpkin-carving contest: players pay gold to make an ornament and may win gold prizes and a display spot in the village. |
| ❌ | 🔴 Hard | [City Events](modules/cityevents.md) | Atmosphere module that occasionally posts a random "/game" line (a dragon flies overhead, an imp scuttles past...) into the village chat. |
| ❌ | 🟡 Medium | [City News](modules/citynews.md) | Shows the most recent game news item(s) and the time until the next game day in the village description, and the new-day timer in the Shades. |
| ❌ | 🔴 Hard | [Coffee Shop](modules/coffeeshop.md) | A village coffee shop (named "Starbucks" or "Tim Hortons") selling coffee and doughnuts that give extra forest turns and hit points, with a "Roll up the Rim" prize draw after buying coffee. |
| ❌ | 🔴 Hard | [Color World Store](modules/colorworld.md) | A village shop where veteran players can recolour their name and, later, their title, once per dragon kill by default, with a fee that grows with dragon kills. |
| ❌ | 🔴 Hard | [Community Brothel](modules/brothel.md) | An adult-themed village shop where players pay gems for time with a staff member, with a random reward afterwards. |
| ❌ | 🟡 Medium | [Confections Shop](modules/robertconf.md) | A village candy shop: each confection costs a little gold and heals a few hitpoints, but eating too many gives a tummy ache that bans the player for a few days and costs hitpoints each morning. |
| ❌ | 🔴 Hard | [Configurable Statue Shoppe](modules/statueshop.md) | Players find up to three named statues in the forest, get a small new-day bonus while carrying them, and can trade them in at a village shop for experience, gems or max HP (each with a drawback). |
| ❌ | 🔴 Hard | [Cory's Caricatures](modules/caricature.md) | A village shop that paints a caricature for gold. |
| ❌ | 🔴 Hard | [Costume Shop](modules/costumeshop.md) | A seasonal shop ("Haunter's Lodge" for Halloween, or "Costume Shop" with Christmas text) where players rent a costume for a few game days. |
| ❌ | 🔴 Hard | [Costume Shop No. 2](modules/costumeshop2.md) | A copy of Booger's costume shop ("Haunter's Lodge" / Count Nesretep) that can be placed in another village. |
| ❌ | 🔴 Hard | [Costume Shop No. 3](modules/costumeshop3.md) | A copy of Booger's costume shop ("Haunter's Lodge" / Count Nesretep) that can be placed in another village. |
| ❌ | 🔴 Hard | [Dark Slayer's Guild](modules/slayerguild.md) | An evil-aligned village guild: members collect the souls of "graveyard" creatures they kill in the forest and trade them for specialty uses, gems, and permanent attack/defense/max HP. |
| ❌ | 🔴 Hard | [Deimos' Haberdashery](modules/haberdasher.md) | A pure-luxury gold sink: players buy and upgrade a hat whose "size" grows with the gold spent, and can compare hats on a public customer list. |
| ❌ | 🔴 Hard | [Derek's Stat Shop](modules/derek.md) | A village shop where players buy and sell permanent stat points (attack, defense, hit points, forest fights, charm) for gold, with daily limits and a shared stock. |
| ❌ | 🔴 Hard | [Dispeller](modules/dispeller.md) | A village shop where Retsac the Dispeller removes any active buff from the player (good or bad) for gold or a gem, and gives a rough verdict on how helpful or harmful each buff is. |
| ❌ | 🔴 Hard | [Dr. Paprika MD](modules/drpap.md) | A village shop where players can pay to switch their character's gender, a limited number of times. |
| ❌ | 🔴 Hard | [Dreidel](modules/dreidel.md) | A seasonal (Hanukkah) village stall where players buy sugared peanuts and play dreidel against three NPC children for small attack buffs. |
| ❌ | 🔴 Hard | [Dwarven Gem Shop](modules/dwarvengemshop.md) | A village gem exchange with a shared stock of gems. |
| ❌ | 🔴 Hard | [Dycedarg's Academy](modules/academy.md) | A village academy where players buy a Squire companion with gems. |
| ❌ | 🔴 Hard | [Easter Bank](modules/easterbank.md) | "Whitton's Egg Bank", a reskinned copy of the core bank (based on Shannon Brown's icebank) for the Easter Town village, where the core bank is blocked. |
| ❌ | 🟢 Easy | [Easter Town](modules/eastertown.md) | Adds an extra village (default "Haystable", "the town of Easter"), based on Shannon Brown's icetown. |
| ❌ | 🔴 Hard | [Egg Hunt](modules/egghunt.md) | A one-time scavenger hunt: players sign up at a village booth, then find up to 11 coloured eggs hidden around the game and cash them in for a share of a gold and gem prize. |
| ❌ | 🔴 Hard | [Ella's Dance Studio](modules/ella.md) | A village shop where players trade forest turns and permanent max hit points for charm by taking dance lessons, with a cooldown of several days between lessons. |
| ❌ | 🔴 Hard | [Elvin Bank](modules/elvinbank.md) | "Finwe's Bank", a reskinned copy of the core bank for one village (made for an elven city), replacing the core bank there. |
| ❌ | 🔴 Hard | [Exchange](modules/exchange.md) | A "forge" where players pay gold and gems to rename their current weapon or armour to any text they type. |
| ❌ | 🟡 Medium | [Exodus Specialty](modules/exodus.md) | A village shop where a chained demon, Exodus, raises the player's specialty skill in exchange for gems and gold, a limited number of times per dragon kill. |
| ❌ | 🔴 Hard | [Far East Marvels](modules/marvels.md) | A village shop where an old merchant sells five items for gems, each giving a small random boost (attack, defence, turns, hitpoints or charm). |
| ❌ | 🔴 Hard | [Fruit Orchard](modules/orchard.md) | A long-running seed quest: the orchard keeper Elendir tells the player where to find each of ten fruit seeds in turn; each planted seed grows into a tree that later lets the player eat fruit for extra hitpoints once a day. |
| ❌ | 🟡 Medium | [Funk & Wagnalls](modules/funkwagnalls.md) | A village shop (a Johnny Carson "Carnac" joke) where high-level players pay gold and gems to seal gold in an enchanted mayonnaise jar, which they can only open after they drop below the minimum level again, i.e. |
| ❌ | 🟢 Easy | [Garden of Honor](modules/midgargarden.md) | A small decorative village location with a commentary area for players to chat, plus a stone plaque honouring the village chief. |
| ❌ | 🔴 Hard | [Garrison's Training Center](modules/garrisons.md) | A village gym where players can take one lesson a day each from two trainers for permanent attack, defence or max hitpoint gains, and get a daily massage for a random bonus. |
| ❌ | 🟢 Easy | [Ghost Town](modules/ghosttown.md) | A Halloween-themed extra village ("Esoterra" by default) with its own village text and nav section names. |
| ❌ | 🔴 Hard | [Ghost Town Villager's Hut](modules/ghosthut.md) | A Halloween "trick or treat" hut in a village. |
| ❌ | 🔴 Hard | [Gladiator Arena's](modules/arena.md) | A "Battlegrounds" in the village where registered players challenge each other to turn-based, real-time duels that do not affect their real hitpoints or kill them. |
| ❌ | 🟡 Medium | [Goblin Hotel](modules/goblinhotel.md) | A Halloween-themed bar in a village selling two cheap novelty drinks that heal a little, add drunkenness and give a short attack buff. |
| ❌ | 🔴 Hard | [Goody Shop](modules/goodyshop.md) | A village bakery ("Gizmo's Goodies") with a shop cat. |
| ❌ | 🟡 Medium | [Grog House](modules/groghouse.md) | A pirate-themed tavern in one village that sells two drinks which heal a little, give a short attack buff and raise drunkenness (tracked by the core `drinks` module). |
| ❌ | 🔴 Hard | [Hara's Bakery](modules/bakery.md) | A village bakery selling one pastry per day with random, mostly positive effects, plus an expensive "special cake" with a file baked in that can be eaten for a strong buff or smuggled to a jailed player (jail module). |
| ❌ | 🔴 Hard | [Heidi Donate All](modules/heididonateall.md) | Adds a "Donate all" option to Heidi's well (core `heidi` module): give away all gold on hand, in the bank, or both, for a longer "Unselfishness" defense buff. |
| ❌ | 🔴 Hard | [Hikaru's Literature](modules/hiklit.md) | A village shop where players read comics for small daily boosts (forest fights, experience, hitpoints) or, once per dragon kill each, books that give +1 attack, +1 defense or charm. |
| ❌ | 🔴 Hard | [Hoan's Mystery](modules/clues.md) | A recurring server-wide "Cluedo"-style mystery. |
| ❌ | 🔴 Hard | [Hoj's Restaurant](modules/hojsrest.md) | A village restaurant where players buy a table for the day and pay to invite other players, giving them a private chat area. |
| ❌ | 🔴 Hard | [Holiday Gift Shop](modules/giftshoppe.md) | A seasonal shop where players buy gifts for other players, which recipients open under the tree at the `stocking` module's fireplace on the holiday. |
| ❌ | 🔴 Hard | [Holiday Hotel](modules/holidayhotel.md) | A generic, renameable version of the Goblin Hotel for any holiday town: a bar selling two novelty drinks that heal a little, add drunkenness and give a short attack buff. |
| ❌ | 🔴 Hard | [Holiday Marquee](modules/marquee.md) | A holiday-town food tent where players buy one meal a day for a small random buff or penalty. |
| ❌ | 🔴 Hard | [Holy Redeemer's Guild](modules/holyguild.md) | A joinable guild shop in one village. |
| ❌ | 🔴 Hard | [House Party](modules/party.md) | Add-on for Kalazaar's Houses: house owners can build a Party Room, decorate it from a Party Supplies shop, hire a bartender, and invite friends to a chat room that lasts until the next new day. |
| ❌ | 🔴 Hard | [Houses](modules/houses.md) | A simple standalone house module (not related to the House System): players build a hut, farmhouse, townhouse or castle from wood and stone gathered with the lumberyard and quarry modules, then get a private gold/gem chest, a logout bedroom and an optional closet to swap a second weapon and armour. |
| ❌ | 🟢 Easy | [Ice Town](modules/icetown.md) | A winter-holiday extra village ("Polareia Borealis" by default) with its own village text, renamed nav headings and a ski-slope PvP area. |
| ❌ | 🔴 Hard | [Integra the Tailor](modules/integra.md) | A village shop where players pay gems to rename their current weapon or armour. |
| ❌ | 🔴 Hard | [Jeweler](modules/jeweler.md) | "Oliver's Jewelry", a village shop selling five pieces of jewelry for gems, with sell-back at a reduced price. |
| ❌ | 🔴 Hard | [Jeweler Addon - BioStats Display/Gift](modules/jewmod.md) | Add-on for the core Jeweler module that lets players send a piece of jewelry they own to another player as a gift. |
| ❌ | 🔴 Hard | [Jewels By Kiara](modules/jewels.md) | A village jewel shop: players buy jewels for gold and get a random bonus of hitpoints, forest turns or gems. |
| ❌ | 🔴 Hard | [Job Center](modules/jobcenter.md) | A village job board run by "Harold": players take a job to kill a specific forest monster or find an item in the forest, then return for a gold reward. |
| ❌ | 🔴 Hard | [Kitchen of DOOM](modules/kitchen.md) | "Saucy's Kitchen", a once-a-day village eatery with mystery meals that give random small bonuses (turns, charm, HP, a gem) or penalties. |
| ❌ | 🔴 Hard | [Lightbringer's Lament](modules/lament.md) | A village shrine where players pay gold for a random aura: rarely a strong fighting buff, sometimes a small heal, sometimes a cowardice curse. |
| ❌ | 🔴 Hard | [Long Beach](modules/longbeach.md) | A beach location reached from one village, with a chat area, a swimsuit sold in the general store, and once-a-day sunbathing and swimming for small charm, turn and healing effects (and a small chance to drown). |
| ❌ | 🔴 Hard | [Lost Reindeer](modules/reindeer.md) | A Christmas scavenger hunt: Santa in the village asks the player to find his nine reindeer, which turn up one per day at fixed places around the game. |
| ❌ | 🔴 Hard | [Lucky Dip](modules/luckydip.md) | A cheap village stand where players pay a few gold for a random prize. |
| ❌ | 🔴 Hard | [Magical Arena](modules/magicarena.md) | An add-on to the Arena module that adds a second, potion-based player-vs-player arena. |
| ❌ | 🟡 Medium | [Mayors House](modules/mayor.md) | A simple village building where players can read admin notices, see the staff list and post problem reports in a commentary area. |
| ❌ | 🔴 Hard | [Melagos the Smith](modules/melagos.md) | A village smith who, once per dragon kill, reforges the player's weapon (+1 attack) and/or armor (+1 defense) for a gem fee. |
| ❌ | 🟡 Medium | [Minzer's Skill Shop](modules/skillshop.md) | A village shop where the player pays gold to refresh the uses of their current specialty, normally once per day. |
| ❌ | 🟡 Medium | [Mischief and Mayhem, Attorneys-at-Law](modules/mephisto.md) | A village law office where a devilish lawyer removes all bounties on the player's head for one gem. |
| ❌ | 🔴 Hard | [Money Box](modules/moneybox.md) | A village jackpot machine: players feed gold into a shared box, and whoever puts in the coin that pushes it past a hidden threshold wins 90% of the pot. |
| ❌ | 🔴 Hard | [Movie Theater](modules/movietheater.md) | A village movie theater with opening hours, a snack stand and three films that can each be watched once per day for a small reward. |
| ❌ | 🔴 Hard | [Muad's Smoothie Shoppe](modules/muad.md) | A village smoothie shop selling a combat buff that is addictive: regular drinkers grow more addicted, prices rise, and skipping a day brings a withdrawal debuff. |
| ❌ | 🔴 Hard | [Multiple Cities](modules/cities.md) | The core multi-village system. |
| ❌ | 🔴 Hard | [Mystie's Sweet Shoppe](modules/sweets.md) | A village sweet shop where players buy random sweets for a random boon, chat in a back room, and prank other players with chocolate (cosmetic dumping or "Choco-Guns" that cost the victim a turn). |
| ❌ | 🔴 Hard | [Noswal's Zoo](modules/zoo.md) | A village zoo, either a permanent shop in one city or a random village event, where players pay a small fee to visit one animal enclosure for a chance at a short combat buff, charm or an extra forest fight (or the opposite). |
| ❌ | 🔴 Hard | [Pawn Shop](modules/pawnshop.md) | A village shop where players sell gems for a random amount of gold, a few per day. |
| ❌ | 🔴 Hard | [Petra the Tattoo Artist](modules/petra.md) | A village tattoo parlour where players spend gems on tattoos. |
| ❌ | 🔴 Hard | [Plastic surgeon](modules/surgeon.md) | A village clinic ("Black Jack's Clinic") where players pay gems for an operation that raises or lowers charm, followed by a multi-day healing period with hitpoint loss. |
| ❌ | 🔴 Hard | [Prankatorium](modules/prankstore.md) | A village shop that sometimes appears and sells one prank per day against another player: a mass mail, a news line, a scrolling village banner, a silly weapon or title for a day, or fake "vital info". |
| ❌ | 🔴 Hard | [Pumpkin Carving Contest](modules/pumpkin.md) | A Halloween village attraction: pay gold to carve a pumpkin and maybe win gold back. |
| ❌ | 🟡 Medium | [Quiz Game 1](modules/quizgame1.md) | A "New Player Exam": seven riddles about core game locations, plus a final anagram riddle built from one letter of each answer. |
| ❌ | 🔴 Hard | [Quiz Game 2: Gods and Goddesses](modules/quizgame2.md) | A mythology quiz of up to 8 riddles about gods from various pantheons, for players with at least 10 dragon kills. |
| ❌ | 🟡 Medium | [Quiz Loader](modules/quizload.md) | A village "Quiz HQ" where players answer up to 8 multiple-choice riddles, one attempt per day, and win gold, gems and an optional title when all are solved. |
| ❌ | 🔴 Hard | [Recent Players List](modules/recentplayers.md) | A "Most Recent Players" page listing who has been online most recently, linked from the village, the login screen and the Warrior List. |
| ❌ | 🔴 Hard | [Roman Bath](modules/romanbath.md) | An exclusive chat room for the top dragon killers (and players an admin grants access to), linked from the gardens or the inn. |
| ❌ | 🔴 Hard | [Rune Scavenging](modules/runes.md) | Players find rune stones in the forest and graveyard and trade them at a village shop for random rewards or, in combinations, permanent stat increases. |
| ❌ | 🔴 Hard | [Sabu the Snakecharmer](modules/sabusnake.md) | A village shop where the player pays gems to a snakecharmer for a gamble: extra forest fights, extra PvP fights, or death by cobra. |
| ❌ | 🔴 Hard | [Sanctuary](modules/sanctuary.md) | A village temple that heals for gold and gives a random blessing for gems. |
| ❌ | 🟡 Medium | [Scrying Pool](modules/scry.md) | Lets players pay the Gypsy Seer to view and talk in another village's chat. |
| ❌ | 🔴 Hard | [Seaendithas Smithe](modules/seaendithassmithe.md) | Monsters drop metal nuggets that a village smith is supposed to turn into an improved weapon or armor. |
| ❌ | 🔴 Hard | [Secret Order of Masons](modules/masons.md) | An invitation-only secret society. |
| ❌ | 🟡 Medium | [Sichae's Apple Bobbing](modules/applebob.md) | A small village market stand where players pay gold to bob for apples, with a chance of a small defence buff, a small defence penalty, or a minor heal. |
| ❌ | 🔴 Hard | [Sichae's Apple Shop](modules/sichshop.md) | A village shop selling magic apples for a small, level-based gold price. |
| ❌ | 🔴 Hard | [Skinning and Tanning](modules/skintan.md) | A hunting side-job: players buy a skinning knife at a tanner's tent, skin forest monsters after winning fights, level up their skinning skill and sell the hides for gold. |
| ❌ | 🔴 Hard | [Skronky Pot](modules/skronkypot.md) | A crude-humour village gag (from Improbable Island): players cough phlegm into a bucket kept by two midgets for a little gold each time. |
| ❌ | 🔴 Hard | [Snow Bank](modules/snowbank.md) | A holiday-themed copy of the core bank, run by one of Santa's elves, placed in one village. |
| ❌ | 🔴 Hard | [Snowman Building Contest](modules/snowbuild.md) | A winter village minigame: pay gold to build a snowman and possibly win prize money; the latest first-prize winner is named in the village description. |
| ❌ | 🔴 Hard | [Soup Kitchen](modules/soupkitchen.md) | A small flavour shop in the village ("senseless mod" per its own description): players can rob it once a day for a few gold at the cost of the same amount of charm, or donate gold to gain charm. |
| ❌ | 🔴 Hard | [Statue Gallery](modules/statuegallery.md) | A village gallery where players with enough dragon kills can spend gems to commission a statue of themselves (or a pet or object) with a custom name and inscription, shown in a public gallery. |
| ❌ | 🔴 Hard | [Street Pharmacist](modules/streetpham.md) | A village shop selling herbal buffs and flu cures (for The Flu module), plus a service to infect another player with the flu. |
| ❌ | 🟢 Easy | [Streets](modules/streets.md) | Reduces village clutter by moving configured village links onto four sub-pages ("streets"), each with its own chat. |
| ❌ | 🔴 Hard | [Tactical Studio](modules/tactics.md) | An opt-in statistics service: after signing up, a player's forest searches are counted by type (normal, slumming, thrillseeking, suicidal) and shown as percentages and ratios. |
| ❌ | 🟡 Medium | [TalentWagon](modules/talentwagon.md) | A village job board where charming players perform as minstrel, actor, dancer or piper for gold; the job's charm requirement decides success or a humiliating failure. |
| ❌ | 🔴 Hard | [Tattoo DK Rewards](modules/tatdk.md) | Gives players bonus charm, gems and/or gold after a dragon kill, scaled by how many tattoos they have from the Petra module. |
| ❌ | 🔴 Hard | [Temple of Suimar](modules/templesuimar.md) | A village temple where a priestess sells a small blessing buff or, for a much higher price, removes curse buffs left by other modules and fully heals the player. |
| ❌ | 🔴 Hard | [Thanksgiving Feast Contest](modules/turkey.md) | A seasonal village shop where players pay a small fee to cook a Thanksgiving feast and may win gold; the best result puts the player's name on a display in the village. |
| ❌ | 🟡 Medium | [The Dark Alley](modules/darkalley.md) | Adds a "Dark Alley" location off the village with its own chat area and its own random-event slot (`darkalley`). |
| ❌ | 🔴 Hard | [The Gauntlet](modules/gauntlet.md) | A village building where players pay gold and take random losses in charm, turns and health in exchange for a small permanent maximum hitpoint increase. |
| ❌ | 🔴 Hard | [The Haunted Library](modules/hauntedlibrary.md) | A once-per-day village building where a ghostly librarian offers the player a random book with a small good or bad effect. |
| ❌ | 🟡 Medium | [The Ice Castle](modules/icecastle.md) | A winter attraction (shown as "The Ice Palace") in a village: the player wanders through coloured ice rooms and gets a random small reward or scare. |
| ❌ | 🔴 Hard | [The Kissing Booth](modules/kissingbooth.md) | A once-per-day booth (in a village or the gardens) where players pay a small level-based donation to kiss a named NPC for a random small bonus or mishap. |
| ❌ | 🔴 Hard | [The Lost Ruins](modules/lostruins.md) | A village location where players spend forest turns exploring ancient ruins, drawing one of 25 random events (gold, gems, buffs, fights, jokes, and a few player-versus-player pranks). |
| ❌ | 🔴 Hard | [The Marauder's Map](modules/maraudersmap.md) | A single, server-wide magic map (based on the Harry Potter one) that one player at a time can own. |
| ❌ | 🔴 Hard | [The Old Church](modules/oldchurch.md) | A spooky village location run by a shady priest. |
| ❌ | 🟡 Medium | [The Old House](modules/oldhouse.md) | A haunted-house village location for a holiday/Halloween town. |
| ❌ | 🔴 Hard | [The Starry Sky](modules/starrysky.md) | An unfinished village add-on (the readme marks it UNSTABLE): a "Starshrine" that lifts the player into a 20x20 starry sky grid with an alignment-based title while inside. |
| ❌ | 🟡 Medium | [The Strategy Hut](modules/strategyhut.md) | A newbie help shop: for a few gold, Atrus gives a random gameplay tip. |
| ❌ | 🔴 Hard | [The Temporal Mistress](modules/temporal.md) | A spirit in the village (and the Shades) who occasionally grants a stored "saved day" that a player can later spend on an immediate new day. |
| ❌ | 🟡 Medium | [The Tucker Prince](modules/tucker.md) | A holiday-themed village version of the RSP gnome: play "candy cane, latke, rasgulla" (rock-paper-scissors) against a dwarf prince for a gem and a small attack buff. |
| ❌ | 🔴 Hard | [Throw Produce](modules/throwstuff.md) | Adds a produce peddler next to the core Village Stocks: players pay gems to throw rotten vegetables at whoever is in the stocks, which costs the victim a point of charm. |
| ❌ | 🔴 Hard | [Toad Temple](modules/toadtemple.md) | A Naruto-themed temple in one village where players can buy a strong combat buff with gold or gems, trade forest fights for an even stronger "Sage Mode" buff, chat, and get a random fortune. |
| ❌ | 🔴 Hard | [Tournament](modules/tournament.md) | A long-running points contest: players pay an entry fee, then take one random-score challenge per character level (1–15). |
| ❌ | 🔴 Hard | [Town Fountain](modules/townfountain.md) | A small fountain in one village where players can toss a coin for a wish, chat, or splash around once a day. |
| ❌ | 🔴 Hard | [Training](modules/training.md) | A "Training School" where players rent a room for the day and trade forest fights for experience, meant to help with the early levels (up to about level 4). |
| ❌ | 🔴 Hard | [Tree Guard](modules/treeguard.md) | An add-on to the Orchard XL and Lumberyard modules that lets players protect their orchard fruit tree from being chopped down by lumberjacks, by building a fence and/or hiring a guard. |
| ❌ | 🔴 Hard | [Trick or Treat](modules/trickortreat.md) | A Halloween village feature: a hidden door sometimes appears in the village, and behind it a randomly chosen staff member (names set by the admin) plays trick or treat with the player, with big good or bad effects. |
| ❌ | 🔴 Hard | [Trollish Spa](modules/spa.md) | A spa in the troll village where players trade gold and forest fights for a 15-round attack or defense buff. |
| ❌ | 🔴 Hard | [User-Run Booth](modules/constand.md) | A village booth run by a chosen player (usually staff), who posts what the booth is "offering" while other players leave requests in its commentary. |
| ❌ | 🔴 Hard | [Velle's Flower Shop](modules/velleshop.md) | A village flower shop. |
| ❌ | 🔴 Hard | [Vessa's Gem Shop](modules/vessa.md) | A village gem exchange where players buy gems for gold and sell gems back, with daily limits, a level range and a shared stock of gems. |
| ❌ | 🔴 Hard | [Village Events](modules/villageevents.md) | Posts random atmospheric lines (a dragon flying over, an imp scuttling past, a goat nibbling a player's clothes) into village chat, posted by an NPC account the module creates. |
| ❌ | 🟡 Medium | [Village module switcher](modules/vmodswitch.md) | Adds variety to the village by picking a few random village modules each server day and either hiding them (so they are "closed" that day) or showing only them. |
| ❌ | 🟡 Medium | [Village Statue](modules/statue.md) | Flavor module that honours the most recent dragon slayer with a statue in the capital and, optionally, a line on the login page. |
| ❌ | 🟡 Medium | [Village Stocks](modules/stocks.md) | A flavor item in the capital: a set of stocks that one player at a time can get stuck in by examining them, freeing whoever was there before. |
| ❌ | 🔴 Hard | [Villager's Hut](modules/villhut.md) | A small seasonal village stop (trick-or-treat style): take bags of sweets from an unattended porch for a little healing, but greed is punished. |
| ❌ | 🔴 Hard | [Vypera the Gainer](modules/vypera.md) | A village shop where players trade forest turns for experience at a reduced rate, for players short on time. |
| ❌ | 🔴 Hard | [Well-wisher module](modules/heidi.md) | "Heidi's Place", a village hut where players can trade PvP fights for forest fights, donate gold for a small buff, and (optionally) pay gems to re-choose their dragon point allocation. |
| ❌ | 🔴 Hard | [Wholly Mackerel Ice Fishing](modules/icefishing.md) | An ice-fishing shop in the Ice Town village. |
| ❌ | 🔴 Hard | [Wrongful Wraiths](modules/wraiths.md) | A risqué-humour village shop, "Wraiths House of Spanking": players pay gold once per day to spank (male characters) or be spanked by (female characters) one of five NPCs, for a small random bonus of forest fights, hitpoints or charm. |
| ❌ | 🔴 Hard | [Zeratul's Hideout](modules/zeratul.md) | A StarCraft-themed forest duel plus village shop. |

## Village Gallows

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🔴 Hard | [Gallows](modules/gallows.md) | A village decoration that publicly lists "condemned" (banned or troublesome) players with a reason, maintained by staff through a small Grotto editor. |

## Village Specials

| Resurrection | Port effort | Module | Summary |
|:---:|:---:|---|---|
| ❌ | 🟡 Medium | [Abigail the Street Hawker](modules/abigail.md) | A random village/gardens encounter with an elf peddler who sells a gift for the player's partner. |
| ❌ | 🟡 Medium | [Ambumule](modules/ambumule.md) | A small flavour event: the village "ambulance" (a mule cart) runs into the player. |
| ❌ | 🟡 Medium | [Azrael the Spook](modules/azrael.md) | A Halloween-style "trick or treat" village encounter with a child in a sheet. |
| ❌ | 🟡 Medium | [City Events (Elves)](modules/cityevents2b.md) | The elven-city counterpart of City Events 1b: eight flavour events for one chosen village, with small HP, charm, gold, gem and turn effects. |
| ❌ | 🟡 Medium | [City Events 1b (Toki)](modules/cityevents1b.md) | A set of eight flavour events for one chosen village, written for a Toki (rabbit) race city. |
| ❌ | 🔴 Hard | [Drunk Stumble](modules/drunkstumble.md) | A village event where a drunk player stumbles around and may lose gold, gems, a forest fight or charm. |
| ❌ | 🟢 Easy | [Find Lodge Coupons](modules/findlodgecoupons.md) | A village event where someone hands out flyers that turn out to be coupons for Lodge (donation) points. |
| ❌ | 🟡 Medium | [Frosty the Snowman](modules/frosty.md) | Seasonal (winter) village event: a crying girl asks the player to help rebuild her melted snowman. |
| ❌ | 🔴 Hard | [Gem's Eternal Mysteries](modules/mysterygems.md) | A village gem shop (G.E.M.) where players buy cheap magic stones that give a random good, bad or terrible effect on hitpoints, gems, turns, experience, mount or favor. |
| ❌ | 🟡 Medium | [Hepzibah the Spook](modules/hepzibah.md) | A Halloween village event: a creepy old woman hands the player a free pizza voucher for the Marquee. |
| ❌ | 🟢 Easy | [Lady or Gentleman](modules/ladyorgent.md) | A village event in which a passing lady (for male players) or gentleman (for female players) drops an earring or hat ornament. |
| ❌ | 🔴 Hard | [Needy Beggar](modules/beggar.md) | A village event with an old beggar who asks for a coin. |
| ❌ | 🟡 Medium | [Offering Special](modules/offering.md) | A village random event where a strange woman asks for a gold "offering" to the death overlord; paying it gives favor with the overlord. |
| ❌ | 🟡 Medium | [Peer Pressure](modules/peerpressure.md) | Pushes players who sit at level 15 too long into fighting the Green Dragon: villagers carry them to the dragon's cave and give them a small combat buff. |
| ❌ | 🟡 Medium | [Random Bandit Attack](modules/randombandit.md) | A village event where a bandit attacks the player once a day. |
| ❌ | 🟢 Easy | [Sentry Duty](modules/sentryduty.md) | A village event where the Mayor drafts the player for guard duty once per dragon kill, costing a few forest turns. |
| ❌ | 🟡 Medium | [Spooky Gold](modules/spookygold.md) | A village special where the player spots a dark alley with a gem or gold coin lying in it. |
| ❌ | 🟡 Medium | [Thalia's Cookie Stand](modules/cookie.md) | A village event where Thalia offers a free cookie sample, with a small random good or bad result. |
| ❌ | 🔴 Hard | [The Avatars](modules/theavatars.md) | A random event that can strike almost anywhere: the player is pulled into a fog and meets one of three Avatars (good, balance, evil). |
| ❌ | 🔴 Hard | [The Barrel](modules/barrel.md) | A village event: two men leave a barrel behind the bank. |
| ❌ | 🟢 Easy | [The Gem Trader](modules/gemtrader.md) | A village event where a trader offers to buy one gem for a random amount of gold, intended as a gem sink on servers where players hoard gems. |
| ❌ | 🟡 Medium | [The Little Old Lady](modules/littleoldlady.md) | A village event: a little old lady with groceries walks by and the player can help her, trip her or ignore her. |
| ❌ | 🔴 Hard | [The Vampire](modules/ethvampire.md) | A random event in which a vampire bites the player once per dragon kill. |
| ❌ | 🟡 Medium | [Vending Machine](modules/vending.md) | A village event where the player finds a vending machine and can buy a soda for gold. |
| ❌ | 🟡 Medium | [Village Klutz](modules/klutz.md) | A tiny village event: a clumsy lady bumps into the player, who helps her pick up her things and may be rewarded with a gem. |
| ❌ | 🟡 Medium | [Village Shell Giver](modules/calleman.md) | A random village event: a strange man who hands out free caravan tickets, or calle shells to players wearing the crying lady's tiger tooth bracelet. |
| ❌ | 🟡 Medium | [Village Thief](modules/villagethief.md) | A once-per-day village event where the player is jostled by a stranger (children, a passer-by, a pretty stranger) and may find their money pouch lighter afterwards. |
| ❌ | 🔴 Hard | [Wise Man](modules/wiseman.md) | A village event from Kalazaar's arena package: an old hermit gives a random hint about the potion-brewing ingredients and recipes used by the arena/witch garden modules. |
