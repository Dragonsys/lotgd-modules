# LotGD module documentation

**Conversion status** (the Conversion column in the tables below):

- 📦 **Resurrection Enhanced** (26)
- ✅ **Converted** (249)
- ✨ **New or Rewritten** (12)
- 🚧 **Converted - Not Tested** (0)
- ➖ **Not Started** (355)
- 📋 **Planned** (0)
- ❌ **Not Planned** (1166)

✨ New or Rewritten is a new module, or a clean-room rewrite of an old one, made for Resurrection Enhanced and kept in [enhanced/](../enhanced/README.md) instead of `converted/`. It is tested and listed like a converted module. An original that a rewrite replaces stays ❌ Not Planned, and its Summary points to the new module.

One page per module in `classic-lotgd/` (1794 modules), plus pages for the modules Resurrection Enhanced bundles that are not from 1.1.2 (Daily Contracts and Villages) and for the new modules in [enhanced/](../enhanced/README.md) (Quest Hall, The Lost Bean, The Ronin's Oath, The Would-Be Knight, Taproom Tales, Cartographer, The Mount Swap, The Dragon Hunts, The Wishing Fountain, The Twin Rats, The Rune Stones and Stat Panel), grouped by the category each module declares in `getmoduleinfo()`.
Each page covers what the module does, its settings and player preferences, the hooks it uses, any tables or files, and notes on bugs or PHP-version problems found in the source.

The Module column gives each module's display name, then its slug in brackets, for example [Multiple Cities](modules/cities.md) (`cities`). The slug is the module's own name: its file name in `classic-lotgd/` and `converted/`, its page name here, and the name the game and the compatible module list use.

Modules beyond the original DragonPrime set were imported from dragonprime-reborn.ca; each of their pages names the source archive, and any readmes, images or SQL from that archive are in the module's own folder.
The others came from these places:

- 236 modules from the [lotgd-archivist/1.x_modules](https://github.com/lotgd-archivist/1.x_modules) archive, most of them from the Shinobi Legends server (a Naruto-themed game). Their pages name the archive collection, and many expect Shinobi Legends' other modules and core changes.
- 79 modules from other [lotgd-archivist](https://github.com/lotgd-archivist) repositories (lotgd_1.x, lotbd-modules, lotgd_avanae, smok, dragonprime_lotgd.de, logd_modules and a few single-module repos). Their pages name the repo. The lotbd-modules ones were written for Legend of the Blue Dragon and the lotgd_avanae ones for Avanae, so several need that game's newer core.
- 21 modules from [NB-Core/modules](https://github.com/NB-Core/modules), the module collection for Oliver Brendel's "+nb" core edition (some of them expect that core), and from the old DragonPrime download archives kept in that repo.
- 3 modules, the quest pack by XChrisX (Christian Rutsch), from the Wayback Machine's copy of the old lotgd.de download `questpack.zip`. Their pages say so, and the pack's readme and German copies are in `classic-lotgd/questbasics/`.
- 1 module, the Poseidon Pool hub (`pool`), from Kevin Hatfield's `poseidon98.zip`, also from the Wayback Machine. It has the same file name as the unrelated Pool of Water, so it sits in `classic-lotgd/poseidonpool/pool.php`.

The 180 Improbable Island modules from the same archive are kept apart in [improbable-island/](../improbable-island/README.md), with their own pages, because they need Improbable Island's own core.

See [SECURITY.md](SECURITY.md) for the most serious security and data-damage problems found, and which modules must not be deployed as they are.

Security notes assume standard LotGD nav enforcement (`lib/forcednavigation.php` matches the full request URI, query string included, against the links the game just offered), so only form (POST) values and modules that set `override_forced_nav` or `allowanonymous` are treated as player-exploitable. Core does not escape input; these modules were written for the old PHP `magic_quotes_gpc` setting, so "unescaped SQL" findings apply on any PHP 5.4 or later.


## Bundled with Resurrection

Legend of the Green Dragon Resurrection v1.1.0, and [Legend of the Green Dragon Resurrection Enhanced](https://github.com/Dragonsys/lotgd-resurrection-enhanced), which is built on it, ship 24 of these modules, the ones that came with LoGD 1.1.2. Resurrection Enhanced also bundles two modules of its own that are not from 1.1.2: Daily Contracts, and from 1.8.0 Villages, which replaces Multiple Cities. Their code lives in the game's repository, and their pages here describe them.

In the tables below, the Resurrection column shows ✅ for all of these and ❌ for every other module, and their Conversion column shows 📦 Resurrection Enhanced. Resurrection's copies are modified versions of the files here, reworked for PHP 8.4 and its security rules under the same version numbers, so on a Resurrection server use its copies, not these. A fresh Resurrection install activates 23 of them; Five Sixes Dice Game is installed but left inactive.

[Cedrik's Potion Shop](modules/cedrikspotions.md), [Crazy Audrey's Petting Zoo](modules/crazyaudrey.md), [Dag Durnick Bounties](modules/dag.md), [Dark Horse Tavern](modules/darkhorse.md), [Dice Game for DarkHorse](modules/game_dice.md), [Exotic Drinks](modules/drinks.md), [Find Gems](modules/findgem.md), [Find Gold](modules/findgold.md), [Five Sixes Dice Game](modules/game_fivesix.md), [Foilwench](modules/foilwench.md), [Forest Fairy](modules/fairy.md), [Glowing Stream](modules/glowingstream.md), [Gnomish Outhouse](modules/outhouse.md), [Gold Mine](modules/goldmine.md), [Race - Dwarf](modules/racedwarf.md), [Race - Elf](modules/raceelf.md), [Race - Human](modules/racehuman.md), [Race - Troll](modules/racetroll.md), [Seth the Bard's Songs](modules/sethsong.md), [Specialty - Dark Arts](modules/specialtydarkarts.md), [Specialty - Mystical Powers](modules/specialtymysticpower.md), [Specialty - Thieving Skills](modules/specialtythiefskills.md), [Stones Game for DarkHorse](modules/game_stones.md), [Violet and Seth Lovers](modules/lovers.md). Bundled by Resurrection Enhanced only: [Daily Contracts](modules/contracts.md), [Villages](modules/villages.md).

Resurrection's module manager installs only those 24. Any other module is refused as "Not a bundled module" (`resurrection_module_bundled()` in its `lib/module_manager.php`), and its `docs/MODULE-POLICY.md` says no more modules will be added to its releases. Using any other module from here on Resurrection means adding it to the bundled list in your server's own copy and porting it to the rules in its `docs/MODULE-AUTHOR-GUIDE.md`, one module at a time.

[Dragonsys/lotgd-resurrection-enhanced](https://github.com/Dragonsys/lotgd-resurrection-enhanced), a modified Resurrection, also installs the modules marked ✅ or ✨ in the Conversion column below: it ships a compatible module list made from this repository, with each tested module's version and a SHA-256 of each of its PHP files, and its Modules page installs a module only while its files are exactly the tested ones. See [converted/README.md](../converted/README.md#the-compatible-module-list) and [enhanced/README.md](../enhanced/README.md).

The conversions are made for Resurrection Enhanced only, not for newer versions of LotGD (1.1.2 DragonPrime Edition or later, NB-Core's +nb edition or other modernised cores), where they do not load; see [converted/README.md](../converted/README.md#which-game-the-conversions-are-for). The Conversion column below is about Resurrection Enhanced alone.

## Porting effort

The Port effort column estimates how much work it would take to make each non-bundled module run on Resurrection v1.1.0 (— for the 24 it already ships). It comes from an automated scan of each module's code against Resurrection's rules, plus the PHP 8 problems noted on each module's page, so treat it as a guide, not a promise.

- 🟢 **Easy** (297): no SQL that pastes values into the query, no forms or POST input, no inline script or style, no game state changed from its own run page, and an event chance that is a plain number. Usually only the entry guard line Resurrection requires at the top of each file, plus small fixes.
- 🟡 **Medium** (301): runs on its own but needs real changes, such as SQL rewritten with bound values, forms converted to POST with CSRF and action tokens, state changes on its run page moved behind a POST, HTML or inline styles reworked, an event chance worked out in code (Resurrection only accepts a plain number, so the chance has to become fixed or be added to the core game), a race or specialty choice made by link (Resurrection only accepts a form), or PHP that no longer parses on PHP 8.
- 🔴 **Hard** (956): blocked or a large job. It needs another module that Resurrection does not have (most often Cities, Dwellings, Alignment or Amusement Park), calls functions that only exist in such a module, uses hooks or event types Resurrection never fires, sends mail or opens network connections, uses `eval`, loads content from other sites, has a serious problem listed in [SECURITY.md](SECURITY.md), or adds up to a lot of Medium-type work.
- ⚪ **Incompatible** (215): cannot work on Resurrection v1.1.0 even after conversion, because the core refuses what the module exists to do (a second new day in one game day, custom creature AI, races or specialties outside the bundled ones, and so on). Each one is marked Not planned, its Summary says why in brief, and its page has a "Resurrection compatibility" section with the details.

Every port also needs play-testing whatever its grade: Resurrection turns every PHP warning or notice into a fatal error, so an undefined variable or array key that old servers ignored stops the page.

Some modules with other grades are also marked ❌ Not Planned. That covers unfinished stubs, modules that only work with another module that is not planned, and the holiday and seasonal modules, which I decided not to offer on Resurrection Enhanced. It also covers many more that are not worth converting or that I decided not to convert: shops, gardens, mail and chat tools, most Hunter's Lodge perks, the library books, the amusement park and Valhalla, the House System with its add-ons, the marriage and tattoo packs, the boost modules, and many staff and moderation tools, among others. Their Summary gives the reason after **Not planned:**, and their page's "Resurrection compatibility" section says the same.

Modules whose Summary says **Needs game core changes:** stay ➖ Not Started until the game itself supports what they need. A few other ➖ Not Started modules carry a **Not started:** note instead. They would need a complete rewrite, a rewrite to work with the bundled Villages module, or a rewrite on the game's shared race helper (the two race modules, whose earlier conversions were removed, are waiting on that). None of these is planned yet.


## About

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Download from this Site](modules/aboutdownload.md) (`aboutdownload`) | Adds a page to the About section that lists the server's active modules and lets anyone, logged in or not, download their PHP source. **Not planned:** The converted modules are kept on GitHub, where each one has its download link and zip, so a page serving module source from the game is not needed. Its block list also does not work and its download handler accepts arbitrary paths. |

## Account

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ✅ | [Creation Color](modules/creationColor.md) (`creationColor`) | New characters pick a name colour on the character creation form, and any character whose name does not start with a colour code gets one added automatically. Uses only stock hooks and works on 1.1.x. |
| ❌ | 🟢 | ❌ | [Guest Book](modules/guestbook.md) (`guestbook`) | An unfinished stub from Legend of the Blue Dragon (a modernised LotGD fork) meant to add a guestbook to player bios. It contains only module info and an install function; nothing works. Do not enable it. **Not planned:** Unfinished stub that does nothing. |
| ❌ | 🟢 | ❌ | [Karma](modules/karma.md) (`karma`) | An unfinished stub from Legend of the Blue Dragon for a player karma (+k/-k) system on bios. Only module info and hook registration exist. Do not enable it. **Not planned:** It is an unfinished stub with no working code. |
| ❌ | 🟢 | ❌ | [Login Data](modules/logins.md) (`logins`) | An unfinished stub from Legend of the Blue Dragon meant to let players see their recent logins. Only module info and hook registration exist. Do not enable it. **Not planned:** A stub that was never finished and does nothing. |
| ❌ | 🟢 | ❌ | [Real Life Age](modules/rlage.md) (`rlage`) | An unfinished stub from Legend of the Blue Dragon meant to record a player's date of birth and whether they are an adult. Only the module info and install function exist; it does nothing and should not be enabled. **Not planned:** Unfinished stub that does nothing. |

## Administrative

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Abandoned Castle Maze Editor](modules/abandoncastleeditor.md) (`abandoncastleeditor`) | A browser-based editor for drawing Abandoned Castle maze layouts and saving them as text files on the server. It only works alongside the newer Shinobi Legends Abandoned Castle module, whose support files are not in this repo. **Not started:** Would need a complete rewrite: it is the editor for the unfinished `abandoncastle` maze stub. |
| ❌ | 🟢 | ❌ | [About this Server](modules/aboutthisserver.md) (`aboutthisserver`) | Replaces the core About page with a module page showing your server name and a free-text description of the server. Written for Legend of the Blue Dragon (LotBD); on stock 1.1.x it mostly works but the nav-rewriting part looks for a LotBD nav section name. **Not planned:** It only replaces the About page text with a server name and a short description. |
| ❌ | 🟢 | ❌ | [About Your Site](modules/aboutyou.md) (`aboutyou`) | Adds up to three admin-written info pages linked from the login page, for things like rules or server information. **Not planned:** It only adds up to three static info pages to the login page. |
| ❌ | 🔴 | ❌ | [Add News](modules/admnews.md) (`admnews`) | Lets moderators post a custom line to the Daily News. **Not planned:** `newnews` does a similar job, and neither is planned. |
| ❌ | 🟡 | ✅ | [Add-A-HoF](modules/addahof.md) (`addahof`) | Lets the admin add up to eight extra Hall of Fame pages, each ranking players by a numeric pref from any other module, without writing code. |
| ❌ | 🟡 | ❌ | [Additional Commentary Args](modules/viewcommentaryargs.md) (`viewcommentaryargs`) | A helper for other modules from Legend of the Blue Dragon: it enriches each commentary line passed through the `viewcommentary` hook with the comment's id, raw text, date, section and author details. It has no visible effect on its own and adds two database queries per displayed comment. **Not planned:** A Legend of the Blue Dragon helper with no effect of its own, and no module in this repo reads the details it adds. |
| ❌ | 🔴 | ❌ | [Additional Module Operations](modules/last_installed.md) (`last_installed`) | An admin helper for the module manager. **Not planned:** It lists recent installs, but the game installs a fixed list. |
| ❌ | 🟢 | ❌ | [Additional Payment Methods](modules/addpayment.md) (`addpayment`) | Adds a Lodge page telling players how to donate by post (cheque or cash) to an address the admin enters. **Not planned:** Its text was written for one other server. |
| ❌ | 🔴 | ❌ | [Admin Call](modules/callneji.md) (`callneji`) | An "emergency call" page in the superuser grotto that emails (and on Shinobi Legends, texted) the head admin "Neji". The default address is the original author's private email, so it must be changed before use. **Not planned:** It mails a hard-coded private address. |
| ❌ | 🔴 | ❌ | [Admin Functions from Bio](modules/adfuncbio.md) (`adfuncbio`) | Puts three admin actions on a player's bio page: give a new day, fix navs, and kill the player. **Not planned:** Its give-a-new-day action would not work on Resurrection v1.1.0 anyway. |
| ❌ | 🔴 | ❌ | [Admin Hammer](modules/adminhammer.md) (`adminhammer`) | A punishment tool for staff. **Not planned:** Its escalation counts the admin's own uses, not the target's. |
| ❌ | 🔴 | ❌ | [Admin News Item Creator](modules/newnews.md) (`newnews`) | A Grotto tool for staff to post a custom entry into the Daily News, dated today or any other date. **Not planned:** `admnews` does the same job, and neither is planned. |
| ❌ | 🔴 | ➖ | [Admin Quickbar](modules/admin_quickbar.md) (`admin_quickbar`) | Adds a small command box at the top of every page for staff, so they can jump straight to user editing, logs, settings, raw SQL and similar admin pages by typing a short command. |
| ❌ | 🔴 | ❌ | [Admin Utilities](modules/adminutils.md) (`adminutils`) | A beta admin toolkit: grotto links for adding news items and emptying "trash" petitions, plus an automatic spam-petition purge. **Not planned:** A beta grab-bag where each piece belongs somewhere else. |
| ❌ | 🔴 | ❌ | [Advanced Commentary Functions](modules/advcf.md) (`advcf`) | A grotto tool for wiping all commentary in a chosen section, or optionally the whole commentary table. **Not planned:** Wipes chat sections with no confirmation or undo. |
| ❌ | 🔴 | ❌ | [Advanced Equipment Editor](modules/adveqedit.md) (`adveqedit`) | A replacement for the core weapon and armor editors that shows both per dragon-kill level on one screen, with bulk delete and bulk rename. **Not planned:** Its bulk edit is unreliable. |
| ❌ | 🔴 | ➖ | [Advertising Tracker (inGame)](modules/advertisingtracker.md) (`advertisingtracker`) | A moderation tool for finding players who advertise other sites in commentary or mail, searching comments and mail, and wiping an abuser's account while archiving their mail and account data. |
| ❌ | 🔴 | ➖ | [Allprefs Editor](modules/allprefseditor.md) (`allprefseditor`) | An editor page for DaveS-style modules that keep all their prefs in one serialized "allprefs" value. |
| ❌ | 🔴 | ❌ | [Altered Charlist (Shorten names)](modules/alteredcharlist.md) (`alteredcharlist`) | Replaces the core "Online Characters" sidebar list with one that shortens long names, splits staff from players, and can show staff descriptions as hover tooltips. It also writes the online count to a hard-coded log file on the Shinobi Legends server. **Not planned:** It replaces the core online list and writes the online count to a hard-coded log file on one server. |
| ❌ | 🔴 | ❌ | [Alternate Character Listing](modules/alt_char_list.md) (`alt_char_list`) | A staff tool for spotting alternate characters (multi-accounts) by matching last IP, unique ID (cookie) and email address. **Not planned:** A staff list of possible alternate characters. |
| ❌ | 🔴 | ➖ | [Alternative Creatures Editor](modules/alternative_creatures_editor.md) (`alternative_creatures_editor`) | A replacement creature editor for the grotto. |
| ❌ | 🔴 | ➖ | [Alternative Mounts Editor](modules/alternative_mounts_editor.md) (`alternative_mounts_editor`) | A replacement for the core mount editor (mounts.php) with category browsing, sorting, search, an owners list, and editing of other modules' per-mount settings (`prefs-mounts`) on the same form. |
| ❌ | 🟡 | ❌ | [Alternative Sorting](modules/onlinelist.md) (`onlinelist`) | Replaces the "who is online" list (login page sidebar) with two groups: online staff first, then online players, each sorted by level. **Not planned:** It only splits the online list into staff and players. |
| ❌ | 🔴 | ❌ | [Analytics](modules/analytics.md) (`analytics`) | A simple player-retention report for admins: for each registration date, how many characters were created, how many still exist, and how much they donated. **Not planned:** A retention report that only counts deleted characters from install time. |
| ❌ | 🔴 | ❌ | [Antispam](modules/antispam.md) (`antispam`) | Lets staff "mail mute" players: a muted player can still use the mail window, but everything they send is silently redirected to a dummy account and deleted. **Not planned:** A setting-name typo makes new-character mutes permanent. |
| ❌ | 🔴 | ❌ | [API](modules/api.md) (`api`) | A small JSON endpoint framework from Legend of the Blue Dragon: other modules register functions through an `api` hook and JavaScript can call them at `runmodule.php?module=api&mod=<module>&act=<action>`. On its own it does nothing useful; in this repo `jQueryCommentary` and `ngchat` register API functions. **Not planned:** I have no plans to convert this API framework. |
| ❌ | 🔴 | ❌ | [Availability API](modules/availabilityapi.md) (`availabilityapi`) | A read-only JSON API that tells outside tools (for example Discord bots) which mounts and Ninja Merchant items are available today. Each player can create a personal API token in their preferences. It is written for the NB-Core 2.x core (Doctrine DBAL) and will not run on a DragonPrime 1.1.x core. **Not planned:** It was written for another core and needs Ninja Merchant items. |
| ❌ | 🔴 | ❌ | [Badnaved Players](modules/badnaved_players.md) (`badnaved_players`) | An admin helper that counts players stuck on the "badnav" page and lets staff reset their navigation in bulk. **Not planned:** An admin helper that bulk-resets players stuck on the badnav page. |
| ❌ | 🔴 | ❌ | [Ban Editor](modules/baneditor.md) (`baneditor`) | A replacement ban manager for the superuser grotto: lists bans by how soon they expire, and adds, edits and deletes IP or unique-ID bans. **Not planned:** The core already sets up, lists and removes bans. |
| ❌ | 🔴 | ❌ | [Banner Exchange](modules/banner_exchange.md) (`banner_exchange`) | Manages a list of partner sites for a link exchange: a public page with their banners and descriptions, optional nav links and a random banner on the login page, and a "Link To Us" page with your own site's details. **Not planned:** A partner-site link exchange; banners from other sites are blocked by the game's page security policy. |
| ❌ | 🟡 | ❌ | [Bear HoF](modules/bearhof.md) (`bearhof`) | Adds a "Bear Slayers" ranking to the Hall of Fame. **Not planned:** The converted `addahof` already does the same. |
| ❌ | 🔴 | ❌ | [Bio Alt](modules/bioalt.md) (`bioalt`) | Staff tool that adds "possible alts" lookups to character bios, matching other accounts by IP address or by unique (cookie) ID. **Not planned:** Staff bio lookups for possible alts by IP or cookie ID. |
| ❌ | 🟡 | ❌ | [Bio Commentary](modules/biocomment.md) (`biocomment`) | Adds a private commentary area to each character's bio, visible and writable only by accounts given permission. **Not planned:** It only adds a private commentary area to bios for permitted accounts. |
| ❌ | 🟡 | ❌ | [Bio Viewing](modules/bioviewing.md) (`bioviewing`) | Shows extra character details (gold, bank, gems, experience, stats, hitpoints, turns, PvP fights, favor, last on) in player bios. **Not planned:** It only adds extra character details to player bios. |
| ❌ | 🟢 | ✅ | [Block Core Programs](modules/coreblocker.md) (`coreblocker`) | Lets an admin hide selected core village locations (gardens, bank, inn, PvP and so on) from the village navigation without editing core files. |
| ❌ | 🔴 | ❌ | [Block Forgotten Passwords when Maxon reached](modules/forgottenpasswordblocker.md) (`forgottenpasswordblocker`) | Enforces the "max players online" limit in places core does not: it blocks logins and account e-mail validation while the server is full, and blocks self-referral sign-ups. Contains an SQL injection on the account-creation page. **Not planned:** I'm not planning to convert it. |
| ❌ | 🔴 | ➖ | [Blocker](modules/blocker.md) (`blocker`) | Blocks new account registrations whose email address matches a block list, optionally only warning the admin. |
| ❌ | 🟡 | ❌ | [Bonus Interest](modules/interest.md) (`interest`) | Players can raise a personal "bonus interest rate" on their bank gold by donating to Elessa the Banker when they meet her in the forest. **Not planned:** It only adds a bonus to bank interest through a forest encounter. |
| ❌ | 🔴 | ❌ | [Brendan Blocker](modules/bblock.md) (`bblock`) | Blocks one specific troublemaker ("Brendan", by a hard-coded IP and ID list) and optionally permanently banned players from the login page, showing them a taunt and mailing the admin. **Not planned:** It blocks one person by a hard-coded IP address. |
| ❌ | 🔴 | ❌ | [Captcha](modules/captcha.md) (`captcha`) | Anti-bot check: after a random number of page hits (about 75) the player's page is replaced by an image captcha; wrong answers several times in a row lock the account out for some hours. Correct answers can earn one gem per real day. Needs the GD extension with FreeType and TrueType fonts you supply. **Not planned:** I decided not to add captcha modules. |
| ❌ | 🟡 | ❌ | [Changelog](modules/changelog.md) (`changelog`) | A public "Server Changelog" page built from the core game log: module installs (and, on LotBD, translation saves and git updates from the `git` module) are logged under a changelog category and listed 25 per page. Written for Legend of the Blue Dragon; most of it works on 1.1.x, which has the `gamelog` table. **Not planned:** The game log and the staff home page already show recent changes. |
| ❌ | 🟡 | ❌ | [Character Cleanup](modules/charclean.md) (`charclean`) | A superuser tool to run character expiration by hand: every account not logged in for a chosen number of days is passed to the core character cleanup. **Not planned:** The game already deletes expired accounts in its daily maintenance. |
| ❌ | 🔴 | ➖ | [Character Restorer](modules/charrestore.md) (`charrestore`) | Saves a snapshot file of a character (account row plus all module prefs) when it is deleted, and gives staff a grotto tool to search those snapshots and restore a deleted character. |
| ❌ | 🔴 | ❌ | [Check Superuser Flags](modules/check_flags.md) (`check_flags`) | A small admin tool that lists every account holding a chosen superuser flag. **Not planned:** A small megauser page listing who holds a staff flag. |
| ❌ | 🔴 | ❌ | [City Themed Creatures Editor](modules/citythemedcreatures_editor.md) (`citythemedcreatures_editor`) | A replacement creature editor for the superuser grotto that understands City Themed Creatures: it lists creatures by level and by city location, and edits creature fields and all modules' creature prefs on one form. **Not planned:** The editor is only useful together with Cities (`cities`), which is not planned because the Villages module replaces it. |
| ❌ | 🔴 | ➖ | [Clan Commentary Overview](modules/clancommentaryoverview.md) (`clancommentaryoverview`) | Moderation helper that shows the most recent chat from every clan hall on one page, so staff with clan-moderation rights do not have to open each clan separately. |
| ❌ | 🔴 | ➖ | [Clan Editor](modules/claneditor.md) (`claneditor`) | Superuser grotto tool to list, create, edit and delete clans, manage their members, and edit clan module preferences (the clan equivalent of the mount/drink editors). |
| ❌ | 🔴 | ❌ | [Code String Search](modules/codestring_search.md) (`codestring_search`) | An admin tool that searches the PHP files of the modules folder (and optionally the core) for a text string and shows syntax-highlighted source with the matches marked. **Not planned:** It is a developer source search, and any player could use it to read core files. |
| ❌ | 🔴 | ❌ | [Color Picker](modules/colorpicker.md) (`colorpicker`) | An unfinished Legend of the Blue Dragon tool for defining new colour codes from the Superuser Grotto. It relies on a `color-codes` hook that stock 1.1.x does not have, and the CSS it writes is invalid, so it has no effect on 1.1.x. **Not planned:** It is unfinished, and the CSS it writes is invalid. |
| ❌ | 🟢 | ❌ | [commentblock Module](modules/commentblock.md) (`commentblock`) | Cuts down moderation work on small servers (originally for tournament play) by hiding some social areas: the Curious Rock and clan halls in the village, the inn's conversation area, and the Grassy Field and Dark Horse Tavern chats. **Not planned:** Hides a few social areas to save moderation work; its converted copy is removed. |
| ❌ | 🟢 | ❌ | [Core Blocknavs](modules/blockcorenavs.md) (`blockcorenavs`) | Lets the admin hide any core nav link on every page by listing its URL in a setting. Works on stock 1.1.x. **Not planned:** Only hides the core nav links listed in one setting; its converted copy is removed. |
| ❌ | 🟢 | ❌ | [Core Modification](modules/coremodify.md) (`coremodify`) | Adds a notice to the "About" page's module list stating which core files the server has modified, as a courtesy to the GPL/licence requirement of disclosing changes. **Not planned:** The game already has an About license page. |
| ❌ | 🔴 | ❌ | [Core Names: 2 Cities](modules/namemod.md) (`namemod`) | Lets the admin rename the village links for core buildings (forest, mercenary camp, lodge, weapons, armor, bank, gypsy, gardens, rock, clan halls) in up to two chosen cities. **Not planned:** Only matters with Cities (`cities`), which is not planned because the Villages module replaces it. |
| ❌ | 🟢 | ❌ | [Core Program Nav Mover](modules/coremove.md) (`coremove`) | Moves core village nav links (Forest, PvP, bank, inn, stables, etc.) into a different village nav section (City Gates, Blades Boulevard, Market Street or Tavern Street). **Not planned:** Only moves core village links under another nav heading; its converted copy is removed. |
| ❌ | 🔴 | ➖ | [Creation Addon](modules/creationaddon.md) (`creationaddon`) | Adds checks to the character creation page: minimum-age, terms and privacy-policy checkboxes, an optional birthday, and a "bad names" word filter with its own admin editor. |
| ❌ | 🟡 | ❌ | [Creation Addon Index Display](modules/creationaddon_indexdisplay.md) (`creationaddon_indexdisplay`) | Adds "Privacy Policy" and "Terms and Agreements" links to the login (index) page, showing the texts configured in the Creation Addon module. **Not planned:** An add-on for `creationaddon`, which the coreblocker rewrite ([#294](https://github.com/Dragonsys/lotgd-modules/issues/294)) replaces. |
| ❌ | 🔴 | ❌ | [Creature A.I. Script Tester](modules/aitest.md) (`aitest`) | A grotto tool for staff to fight any creature (or up to 20 copies of it) to test creature A.I. **Not planned:** A developer test page, and the core refuses custom creature AI. |
| ❌ | 🟢 | ❌ | [CSS](modules/css.md) (`css`) | A helper from Legend of the Blue Dragon that lets other modules add a stylesheet to every page. Modules return `['Name' => 'file']` from a `css` hook and this module inserts `<link rel='stylesheet' href='modules/css/file.css'>` into the page head. Needed by `donationBar` and `faq`. **Not planned:** It is a Legend of the Blue Dragon helper that injects stylesheets into the page head, and Resurrection Enhanced has its own styling. donationBar, which needs it, is not planned, and faq would have to be converted to work without it. |
| ❌ | 🔴 | ➖ | [Datenerfassung Verbrauch](modules/statistics.md) (`statistics`) | "Consumption data collection": counts per day how often weapons, armour, drinks and kitchen items are bought, and shows the counts to megausers. A simple economy-tracking tool; its interface is in German. **Not started:** Would need a complete rewrite: it only has German purchase counts. |
| ❌ | 🟢 | ✅ | [Day Randomizer](modules/dayrandomizer.md) (`dayrandomizer`) | Occasionally changes the server's game-days-per-real-day setting at random, so some real days have more or fewer game days than usual. |
| ❌ | 🔴 | ❌ | [Delete All Comments](modules/delallcomments.md) (`delallcomments`) | Adds a "Delete All" link to the commentary moderation page that wipes every chat line in the game in one click. **Not planned:** One click erases every chat line, with no confirmation. |
| ❌ | 🔴 | ❌ | [Deputy Moderator](modules/deputymoderator.md) (`deputymoderator`) | Lets staff deputize ordinary players to delete comments in one specific commentary area, without giving them grotto access. **Not planned:** Junior Moderator derives from it, and neither is planned. |
| ❌ | 🔴 | ❌ | [Developer Test Module](modules/devtest.md) (`devtest`) | A testing page for developers that other modules can hook into, plus cheat tools for privileged testers to add or remove gold and gems. **Not planned:** It is a cheat page for developers. |
| ❌ | 🟡 | ❌ | [Developers No Timeout Window](modules/devnotimeout.md) (`devnotimeout`) | Gives developers a small popup window that reloads itself shortly before the login timeout, so their session does not expire while they test. **Not planned:** The whole module is an inline-JavaScript page that reloads itself, which Resurrection refuses. |
| ❌ | 🔴 | ➖ | [Disable Commentary](modules/commdisable.md) (`commdisable`) | A one-switch "mute everyone" for the whole game: comment moderators can turn off posting in all commentary areas for non-staff players. |
| ❌ | 🟢 | ❌ | [DK Resets: Align/Gems](modules/resets.md) (`resets`) | On each dragon kill it takes away a share of the player's gems and can reset or pull back the player's alignment toward neutral. **Not planned:** The game already decides what a dragon kill keeps. The gem share is one more rule on top of that, and the pull toward neutral is part of the planned alignment module. |
| ❌ | 🟢 | ❌ | [DK Stats Reset](modules/dkstatreset.md) (`dkstatreset`) | Lets the admin choose which character fields are kept instead of reset when a player kills the dragon (for example keep the mount or charm). **Not planned:** The game already decides what a dragon kill keeps, in `lib/dragon_outcomes.php`, so a second page for it would only get in the way. |
| ❌ | 🟡 | ❌ | [Domain Has Moved Notifier](modules/domain_move.md) (`domain_move`) | Shows a "This website has moved" page instead of the home page when visitors arrive through an old or wrong domain, with a link to the real address. **Not planned:** It was written for one other server's domain move. |
| ❌ | ⚪ | ❌ | [Donation Bar](modules/donation.md) (`donation`) | Shows a monthly donation goal progress bar under the PayPal buttons, and gives every player perks (healing discount, extra forest fights, a defence buff) once this month's donations reach the goal. **Incompatible:** Donation-goal bar and perks read PayPal income, which Resurrection never records. |
| ❌ | 🟢 | ❌ | [Donation Bar](modules/donationBar.md) (`donationBar`) | Shows a fund-raising progress bar next to the PayPal button on every page, filled according to the donations recorded since install against a goal you set. **Not planned:** Its bar goes into the `{paypal}` footer area, which Resurrection always empties because payments are removed, and it needs the `css` module, which is not planned. |
| ❌ | 🟡 | ❌ | [Donation Incentives](modules/incentives.md) (`incentives`) | Shows an admin-written "donation incentives" text page, linked from any of: character stats (popup), villages, the login page, the Lodge and the Shades. **Not planned:** A page asking players to donate; the game takes no payment, and contributor points are granted by staff. |
| ❌ | 🔴 | ❌ | [Donation Points for All](modules/alldp.md) (`alldp`) | A megauser tool that gives every regular player the same number of donation points in one go and sends each of them a system mail about it. **Not planned:** I have no plans to convert this donation-points tool. |
| ❌ | 🔴 | ❌ | [Donation Points for Everybody](modules/playerdp.md) (`playerdp`) | A megauser tool to give every account the same number of donation points at once, with a system mail to each. **Not planned:** The same donation-point grant as `alldp`, which adds the missing request check. |
| ❌ | 🔴 | ❌ | [Donation Points for Staff](modules/staffdp.md) (`staffdp`) | A megauser tool that gives the same number of donation points to every staff member at once and sends each of them a system mail about it. **Not planned:** It is a megauser tool for handing out donation points to the staff, and it stays in the archive. |
| ❌ | ⚪ | ❌ | [DP PayPal Button](modules/dppaypal.md) (`dppaypal`) | Adds an extra PayPal donation button to the page footer. **Incompatible:** Adds a PayPal donate button; payments are disabled and the PayPal area is always emptied. |
| ❌ | 🟢 | ❌ | [Drop the T](modules/dropthet.md) (`dropthet`) | A joke text filter from lotgd.net: it wraps every letter "t" in game text in the `` `t `` colour code so it can be greyed out ("drop the T"). Enable it only as a deliberate gag. **Not planned:** It is flavour or a joke and has no gameplay. |
| ❌ | 🔴 | ➖ | [Dwellings Moderate](modules/dwellings_moderate.md) (`dwellings_moderate`) | An admin helper that lists every dwelling's chat and coffers log in the commentary moderation screen, so moderators can jump straight to them. |
| ❌ | 🔴 | ➖ | [Elite Hindrance](modules/elitehindrance.md) (`elitehindrance`) | Difficulty scaling for veteran players: once a player passes a dragon-kill threshold, every enemy they fight gets a percentage boost to attack and defence that grows with further dragon kills. |
| ❌ | 🔴 | ➖ | [Email from petitions](modules/mailfrompetition.md) (`mailfrompetition`) | Lets staff answer a petition by real email from the petition viewer. It also logs petition status changes and sent emails as comments on the petition. |
| ❌ | 🟡 | ❌ | [Email String Creator](modules/esc.md) (`esc`) | Megauser tool that lists every player's e-mail address as one comma-separated string, for pasting into a mail client to send a mass e-mail. **Not planned:** A small staff helper that only lists e-mail addresses. |
| ❌ | 🔴 | ❌ | [Faq Addon](modules/faqaddon.md) (`faqaddon`) | A database-backed FAQ editor: admins create FAQ topics with questions and answers in the grotto, and they appear in the game's FAQ table of contents. **Not planned:** Its FAQ pages have no access control, so anonymous visitors can delete FAQs and inject SQL. |
| ❌ | 🟢 | ✅ | [Farmie Help](modules/farmiehelp.md) (`farmiehelp`) | Makes the game a little easier for new players: characters with few or no dragon kills get a hidden buff that weakens every enemy they fight. |
| ❌ | 🟡 | ❌ | [File Check](modules/filecheck.md) (`filecheck`) | Admin tool that MD5-checksums the core LotGD files (and core modules) and lists which ones are missing or changed from the original release. **Not planned:** Does nothing on this game: it only has checksums for LotGD 1.0.0–1.0.6. |
| ❌ | 🔴 | ❌ | [Finding Commentary](modules/findcomm.md) (`findcomm`) | Moderator tool to look up every commentary post a given player has made, grouped by commentary section, and delete selected posts. **Not planned:** A moderator lookup for one player's chat posts. |
| ❌ | 🔴 | ❌ | [First YOM](modules/firstyom.md) (`firstyom`) | Sends a welcome in-game mail (Ye Olde Mail) to every newly created character. **Not planned:** The converted `welcomemail` already does the same. |
| ❌ | 🔴 | ❌ | [Fixnavs in petitions](modules/petitionfixnavs.md) (`petitionfixnavs`) | Adds one-click "fix navs" buttons to the petition viewer for the common "I'm stuck on a page" petition, plus "close and next" shortcuts. **Not planned:** Only adds fix-navs and close-and-next buttons to the petition viewer. |
| ❌ | 🟡 | ✅ | [Forest Preferences](modules/forestprefs.md) (`forestprefs`) | Server-wide tuning of forest creatures and turns: multipliers for creature gold, experience, HP, attack and defense, creature bonuses scaled to the player's own stats, extra daily turns, weaker creatures for players with no dragon kills, and an optional "auto-train" that levels players up without fighting their master. |
| ❌ | 🔴 | ❌ | [Forgotten Password Recovery by Mail Input](modules/forgottenmail.md) (`forgottenmail`) | Lets a logged-out user request the forgotten-password email by entering their email address instead of their character name. **Not planned:** The core already recovers passwords by mail. |
| ❌ | ⚪ | ❌ | [Fund Drive Indicator](modules/funddrive.md) (`funddrive`) | Shows a monthly donation-goal indicator (text, bar or medallion graphic) next to the PayPal donation button in the page footer, based on donations recorded in the payment log. **Incompatible:** It shows donation-goal progress from PayPal payments, but Resurrection removed payments, so nothing is ever recorded. |
| ❌ | ⚪ | ❌ | [Fund Drive Rewards](modules/funddriverewards.md) (`funddriverewards`) | Rewards all players when the monthly fund drive (from `funddrive`) passes a target: extra forest fights each new day and/or cheaper healing. **Incompatible:** Rewards depend on funddrive's donation percentage, which can never rise without payments. |
| ❌ | 🔴 | ➖ | [Game Events](modules/gameevents.md) (`gameevents`) | A simple notice board for up to four admin-written upcoming events (title, date, description), linked from the village, the login page, or both. |
| ❌ | 🔴 | ❌ | [Git Management](modules/git.md) (`git`) | For servers whose game folder is a git checkout: adds a "Pull LotGD Source" button to the Superuser Grotto and posts the latest core and modules commit messages to the changelog. Hard-wired to the author's GitHub repositories. **Not planned:** The game's own update check and compatible module list already cover it. |
| ❌ | 🟡 | ❌ | [Global Hitpoint Limits](modules/globalhp.md) (`globalhp`) | Controls whether extra max hitpoints survive a dragon kill, and gives megausers a one-shot tool to reset everyone's max HP with a gem refund. **Not planned:** The game already decides which hit points survive a dragon kill, and `starting_hp` does nearly the same job. |
| ❌ | 🔴 | ❌ | [GM Log (ban-based)](modules/gmlog.md) (`gmlog`) | Keeps a permanent per-account log of bans, so staff can see a character's ban history from its bio even after the ban itself has expired. **Not planned:** A staff-only ban history that stays unconverted. |
| ❌ | 🔴 | ❌ | [Google ReCaptcha Plugin](modules/recaptcha.md) (`recaptcha`) | Puts a Google reCAPTCHA (v2 checkbox) on the character creation form and the petition form, and rejects submissions whose captcha does not verify. Useful against bot sign-ups and petition spam if you have Google site keys. **Not planned:** I'm not adding captcha modules. |
| ❌ | 🔴 | ➖ | [Greet the n00bs](modules/newbiegreeting.md) (`newbiegreeting`) | Shows a one-time Shinobi Legends welcome page to brand-new characters before their first new day and gives them a starter pack of items. **Not started:** Would need a complete rewrite: it is a Shinobi Legends welcome page with starter items. |
| ❌ | 🔴 | ❌ | [Grotto Links](modules/grotlink.md) (`grotlink`) | A staff convenience: a show/hide drop-down of shortcut links (village, grotto, editors, moderation, etc.) shown in the charstats, page header or footer for users who have been granted access. **Not planned:** The core already shows Superuser links on every game page. |
| ❌ | 🟢 | ❌ | [Grotto Logout](modules/grotto_logout.md) (`grotto_logout`) | Adds a "Log Out" link in the Superuser Grotto so staff can log out directly from there and come back to the Grotto at next login. **Not planned:** It is only a single link for staff. |
| ❌ | 🔴 | ❌ | [Grotto Warriors Online](modules/grotto_warriorsonline.md) (`grotto_warriorsonline`) | Adds Grotto links that open popups listing who is online and the newest registered players, with a short bio view, so staff do not have to leave the Grotto. **Not planned:** The core online list and account list already cover it. |
| ❌ | 🟢 | ❌ | [Hidden Players](modules/hiddenplayers.md) (`hiddenplayers`) | Replaces the "Characters Online" list on the login/home page so that chosen accounts (e.g. **Not planned:** It only hides chosen accounts from the online list on the login page. |
| ❌ | 🟡 | ✅ | [Homecounter](modules/homecounter.md) (`homecounter`) | Shows a live JavaScript countdown to a configured date and time on the login (index) page, e.g. |
| ❌ | 🔴 | ➖ | [Homepage Cookie Note](modules/homepagecookies.md) (`homepagecookies`) | Shows a cookie-consent bar on the login page using an external script, with the privacy-policy link hard-coded to shinobilegends.com. Needs editing before use on any other server. **Not started:** Would need a complete rewrite: it uses an external script and a hard-coded privacy link. |
| ❌ | 🟡 | ✅ | [Homepagenotifier](modules/homepagenotifier.md) (`homepagenotifier`) | Adds an admin-written announcement and optional "top player" lines to the login (index) page. |
| ❌ | 🟡 | ✅ | [In-game tutor](modules/tutor.md) (`tutor`) | Eibwen the imp, a help system for brand-new characters. |
| ❌ | 🔴 | ❌ | [Inactive Moderators](modules/inactivemods.md) (`inactivemods`) | A superuser grotto page listing staff accounts that have not logged in for a set number of days. **Not planned:** A grotto list of staff accounts that have gone idle. |
| ❌ | 🔴 | ❌ | [Insert into tables from CSV](modules/tableinsertfromcsv.md) (`tableinsertfromcsv`) | A staff tool that fetches a semicolon-separated file from a URL and inserts every line as a row into any database table. Powerful and unsafe; only enable it for fully trusted admins, and preferably not at all. **Not planned:** It can read any local file. |
| ❌ | 🔴 | ➖ | [Inventory Viewer for Admins](modules/inventoryviewer.md) (`inventoryviewer`) | Shows a player's item inventory inside the Grotto user editor and lets the admin add or delete items. |
| ❌ | 🟡 | ❌ | [ipcheck](modules/ipcheck.md) (`ipcheck`) | A simple German-language multi-account finder for the Superuser Grotto: lists accounts by id with their last IP and another account sharing that IP. **Not planned:** The game's own staff tools already do this with proper permission checks: the ban setup lists accounts sharing a browser ID or a similar last IP, and the account search finds accounts by IP, email or browser ID. The original also looped over every account with unescaped SQL. |
| ❌ | 🟢 | ❌ | [Itemdat Editor](modules/itemdat_editor.md) (`itemdat_editor`) | A German-language item database ("itemdat") with class-based rules: admins define item prototypes and per-class rules, and the module handles monster drops, PvP looting, loss on death and dragon kill, daily buffs and expiring items. **Not planned:** A framework or shell module whose users are not converted, so it does nothing alone. |
| ❌ | 🔴 | ❌ | [Junior Moderator](modules/juniormoderator.md) (`juniormoderator`) | Lets staff give selected players a "delete stick" for public chat areas without full superuser access. Each deletion is kept for review, and staff can validate it (move it to the moderated comments log) or restore the comment. Derived from the deputy moderator module. **Not planned:** Derived from Deputy Moderator, which is not planned either. |
| ❌ | 🟢 | ✅ | [Kick Player](modules/kick.md) (`kick`) | Adds a "Kick Player" link to player bios for staff with user-editing rights, to log a disruptive player out (and optionally lock the account). |
| ❌ | 🔴 | ➖ | [Letter opener](modules/letteropener.md) (`letteropener`) | A staff tool for reading players' private mail (Ye Olde Mail). |
| ❌ | 🔴 | ❌ | [Link Exchange](modules/linkex.md) (`linkex`) | A simple page listing up to ten partner websites (name, description, optional banner), linked from the login page, villages and/or the Shades. **Not planned:** A page of partner site links; banners from other sites are blocked by the game's page security policy. |
| ❌ | 🔴 | ❌ | [Linkchecker for your installed modules](modules/linkchecker.md) (`linkchecker`) | An admin tool that checks whether the "download" URL of every installed module still works, and lists the results in a table. **Not planned:** The game's fixed compatible module list already covers it. |
| ❌ | 🟢 | ❌ | [Lockdown](modules/lockdown.md) (`lockdown`) | A prank/punishment tool: a player flagged by staff is sent to the Shades whenever they try to enter the village, the Grotto or the end of a bio. **Not planned:** A prank tool for sending a flagged player to the Shades; its converted copy is removed. |
| ❌ | 🔴 | ➖ | [Manual Payment Entry](modules/manualpayment.md) (`manualpayment`) | Admin tool for recording donations received outside PayPal (cash, bank transfer) in the payment log, so donation points can be credited the normal way. |
| ❌ | 🔴 | ❌ | [Mass Commentary Post](modules/mass_commentary_post.md) (`mass_commentary_post`) | A superuser tool that posts one comment, as the admin, into every commentary section that has ever been used. Useful for server-wide announcements in chat areas. **Not planned:** It posts into every chat room without asking for confirmation. |
| ❌ | 🟡 | ✅ | [Mass Module Things](modules/massmodule.md) (`massmodule`) | A megauser tool in the Grotto to activate, deactivate or force-reinstall all modules at once, or all modules in one category. |
| ❌ | 🔴 | ❌ | [Mod Hack](modules/index.md) (`index`) | A trap placed as `modules/index.php`: anyone browsing the `/modules/` folder URL is shown a warning and their IP is logged. **Not planned:** A decoy file with an SQL injection. |
| ❌ | 🟢 | ✅ | [Modify Creature Stats](modules/creaturestats.md) (`creaturestats`) | Adds per-creature fields to the creature editor so an admin can add or subtract hit points, attack, defence, gold and gem chance for individual forest creatures without editing the base creature formula. |
| ❌ | 🔴 | ➖ | [Module Locations](modules/modloc.md) (`modloc`) | An admin tool that lists every installed module's "location" setting and which village it points to, and flags modules pointing at villages that no longer exist. **Not started:** Needs a rewrite to work with the bundled Villages module. |
| ❌ | ⚪ | ❌ | [Most Donators Ranking](modules/mostdonators.md) (`mostdonators`) | Publicly honours the players who have donated the most real money: a top-10 "Stone of Legends" in the gardens and the single top donor named at the Veterans' Lounge fire. **Incompatible:** Ranks donors by PayPal payment totals; payments are disabled, so the core records none. |
| ❌ | 🔴 | ❌ | [MPDF Content Downloader (Mails/Chats)](modules/mpdf_downloader.md) (`mpdf_downloader`) | Lets players download a chat section as a PDF or text file, and download selected mails as a PDF. Useful for roleplay logs, but it needs mPDF and a modernised core, and as written it lets any player download any chat section and any player's mail. **Not planned:** Any player can download any chat or mail. |
| ❌ | 🔴 | ❌ | [Mundane Module Manager Links](modules/mngmods.md) (`mngmods`) | A tiny admin convenience module: adds a "Manage Modules" shortcut to the village, forest and shades for superusers who can manage modules. **Not planned:** The core's staff links already do the same. |
| ❌ | 🟢 | ✅ | [Mute Moderation](modules/mutemod.md) (`mutemod`) | Lets staff mute players from commentary, either permanently or for a number of game days, from the player's bio page. |
| ❌ | 🔴 | ❌ | [Name Change Alert](modules/changenamealert.md) (`changenamealert`) | Companion to `changename`: locks out players who are still using a forced placeholder name (the changename "basename" plus a number) until they petition for a new name. **Not planned:** Needs `changename`, which is not planned either. |
| ❌ | 🔴 | ❌ | [Name Change module](modules/changename.md) (`changename`) | Moderator tool for forcibly renaming players with inappropriate names to a numbered placeholder (e.g. "NewName12"). **Not planned:** `changenamealert` needs it, and neither is planned. |
| ❌ | 🟢 | ❌ | [New Petitions](modules/newpetition.md) (`newpetition`) | An unfinished stub from Legend of the Blue Dragon meant to replace the petition form and viewer. Only module info and hook registration exist. Do not enable it. **Not planned:** It is an unfinished stub that does nothing. |
| ❌ | 🟢 | ✅ | [Newbie Mute](modules/faqmute.md) (`faqmute`) | Stops new players (no dragon kills) from posting chat comments until they have opened the FAQ. |
| ❌ | 🟢 | ✅ | [Newbie Start](modules/newbstart.md) (`newbstart`) | A one-time starting bonus of gems, gold and favor given at a player's first new day. |
| ❌ | 🟢 | ❌ | [Newday Log](modules/newdaylog.md) (`newdaylog`) | Writes a snapshot of each player's key stats to the debug log at every new day, to help admins trace cheating or bugs. **Not planned:** A developer helper that only writes stats to the debug log. |
| ❌ | 🔴 | ❌ | [Newday Sql](modules/newday_sql.md) (`newday_sql`) | Lets admins enter raw SQL and raw PHP in the module settings to be run at each game day (once) and/or at every player's new day. **Not planned:** It runs raw SQL and PHP from its settings. |
| ❌ | ⚪ | ❌ | [NewDAY! Module](modules/newdayfun.md) (`newdayfun`) | An admin switch that, when turned on, gives every non-staff player a "New Day" link in the village, Shades, graveyard and news, for events like "free new days" weekends. **Incompatible:** Resurrection allows one new day per game day, so the extra "New Day" link only reaches a refusal. |
| ❌ | 🟢 | ❌ | [No New Account Creation](modules/nocreate.md) (`nocreate`) | Closes new account registration: hides the "Create a character" link on the login page and blocks the creation form for visitors who are not logged in. **Not planned:** The game already has a setting that closes new sign-ups. |
| ❌ | ⚪ | ❌ | [Paypal Area Ad](modules/ppad.md) (`ppad`) | Shows an admin-supplied ad snippet (for example AdSense) inside the template's PayPal/donation area on every page. **Incompatible:** Resurrection always empties the template's PayPal area, so the ad has nowhere to show. |
| ❌ | ⚪ | ❌ | [Personal Petition Categories](modules/personalpetitions.md) (`personalpetitions`) | Lets admins add their own petition status categories (for example per staff member) to the petition viewer. **Incompatible:** Adds custom petition statuses; core's status list is fixed, it never fires petition-status and it refuses unknown statuses. |
| ❌ | 🟡 | ❌ | [Petition Antispam](modules/petition_antispam.md) (`petition_antispam`) | Reduces spam petitions from people who are not logged in by requiring them to copy a random code, and can reject petitions containing listed spam words. **Not planned:** Its converted copy is removed; it only guards petitions with a code and a spam word list. |
| ❌ | 🟢 | ❌ | [Petition Link](modules/petlink.md) (`petlink`) | Puts a "Petition Viewer" link on every page for staff with petition rights, so they can jump to petitions without going through the Grotto. **Not planned:** The game already puts a Petition link on every page. |
| ❌ | 🔴 | ➖ | [Player Buff Manager](modules/buffmanage.md) (`buffmanage`) | Staff tool to view, remove and edit any player's active buffs. |
| ❌ | 🔴 | ➖ | [Player Companion Manager](modules/companionmanage.md) (`companionmanage`) | An admin tool, based on the "buffmanage" module, for viewing, giving, editing and removing a player's companions. |
| ❌ | 🟢 | ✅ | [Points Wage](modules/pointswage.md) (`pointswage`) | Pays staff (or anyone) a regular wage in donator points every set number of game days. |
| ❌ | 🔴 | ❌ | [Polling For Propositions](modules/polling.md) (`polling`) | A simple two- or three-option poll for staff, shown in the Superuser Grotto (e.g. "Hiring New Staff: Yes/No"). **Not planned:** A poll for staff only, not for players. |
| ❌ | ⚪ | ❌ | [Popular Player Themes](modules/popular_theme.md) (`popular_theme`) | A small superuser report listing every installed template (theme) and which players use it. **Incompatible:** Reports which skin each player uses; core has one template, skins and the template cookie are removed. |
| ❌ | 🔴 | ❌ | [Popup Banners](modules/popupbanners.md) (`popupbanners`) | Adds an admin-supplied block of HTML/JavaScript (intended for a pop-under ad network) to the page header ad area on every page. **Not planned:** It only shows ad banners, and ad code can go in the template instead. |
| ❌ | 🔴 | ❌ | [PQ LotGD Utils](modules/lotgdutil.md) (`lotgdutil`) | A bundle of admin utilities (MySQL process killer, admin notices, log cleanup, code search, nav fixer, module version checker, letter opener, developer test area, character reset). **Not planned:** It needs helper files that were never published. |
| ❌ | ⚪ | ❌ | [Prorated Donator Points](modules/prorate_donations.md) (`prorate_donations`) | Adjusts how many donator points a donation earns based on its size, to encourage fewer, larger donations (small ones earn less, large ones earn a bonus). **Incompatible:** Resurrection has payments disabled, so the donation hook it adjusts never runs for a real donation. |
| ❌ | 🔴 | ❌ | [Proxy Blocker](modules/proxyblock.md) (`proxyblock`) | Tries to stop logins from behind proxies by checking the `X-Forwarded-For` header and, on old setups, DNS blacklists. **Not planned:** Its proxy detection is weak and outdated. |
| ❌ | ⚪ | ❌ | [Race Editor](modules/race.md) (`race`) | A beta in-game editor for creating simple races stored in a database table, without writing a race module per race. **Incompatible:** Race Editor exists to create new database races; any player of one cannot get a new day. |
| ❌ | ⚪ | ❌ | [Recent SQL/PHP history](modules/recentsql.md) (`recentsql`) | An admin convenience for the core Raw SQL / Raw PHP page: remembers each admin's recently run statements and lets them save named favourites. **Incompatible:** Adds history/favourites to the Raw SQL page, which Resurrection removed. |
| ❌ | 🟡 | ❌ | [Remove News](modules/rmvnews.md) (`rmvnews`) | Admin tool: adds a "Remove News" link to player bios that deletes every news entry belonging to that character. **Not planned:** Its staff link goes to `superuser.php`, which moves into `staff/` in game 2.0.0 with no redirect from the old address, and I'm not keeping the module going. |
| ❌ | 🔴 | ❌ | [Rules Accept](modules/rulesaccept.md) (`rulesaccept`) | Forces every player to click "Accept rules" before they can use the village. **Not planned:** Requires `creationaddon`, which the coreblocker rewrite ([#294](https://github.com/Dragonsys/lotgd-modules/issues/294)) replaces. |
| ❌ | 🟢 | ❌ | [Rules of this Server](modules/rulesofthisgame.md) (`rulesofthisgame`) | A static "Rules of this Game" page linked from the login page and the village. The rules text is Shinobi Legends' own and hard-coded, so you must edit the PHP to use it on another server. **Not planned:** Only useful on Shinobi Legends (a Naruto-themed server): its rules text is that server's own and hard-coded. |
| ❌ | 🔴 | ➖ | [Schafweide](modules/schafweide.md) (`schafweide`) | German-language admin tool against players with unsuitable names. **Not started:** Would need a complete rewrite: it is German-only and broken on PHP 8. |
| ❌ | 🔴 | ❌ | [Server Cost Log](modules/servercostlog.md) (`servercostlog`) | A grotto tool for the server owner to record hosting payments and compare them month by month against PayPal donations in the core `paylog`. Admin-only bookkeeping; no player impact. **Not planned:** Owner bookkeeping. |
| ❌ | 🔴 | ❌ | [Server FAQ](modules/faq.md) (`faq`) | Replaces the core FAQ link with a popup FAQ whose articles are supplied by other modules (in this repo `superuserList` adds a "Superusers" article). **It lets anyone, including logged-out visitors, call any PHP function on the server; do not enable it.** **Not planned:** It lets anyone run any PHP function. The core may get its own FAQ hook that modules can use instead. |
| ❌ | 🔴 | ❌ | [Server Mail](modules/servermail.md) (`servermail`) | An admin tool for sending a system mail to groups of players (everyone, admins, non-admins, clanless, a clan, or one account), from System, yourself or any account id. **Not planned:** The game's own mail already covers staff bulk mail. |
| ❌ | 🟡 | ✅ | [Server Maintenance Suspension](modules/serversuspend.md) (`serversuspend`) | A maintenance switch: while active, the game is closed to everyone except superusers with module-management or megauser rights. |
| ❌ | 🔴 | ❌ | [Serverbalance](modules/serverbalance.md) (`serverbalance`) | Collects simple statistics at each dragon kill (average game days taken and gold on hand, and number of players, per dragon-kill count) and shows them as a table for megausers. **Not planned:** Its Clear Stats does not work and its averages are unreliable. |
| ❌ | 🔴 | ❌ | [Serverdisclaimer](modules/serverdisclaimer.md) (`serverdisclaimer`) | A static disclaimer page linked from the login page and the village. The text is Shinobi Legends' own, including the original server holder's name and postal address, so it must be rewritten before use anywhere else. **Not planned:** It uses another server's operator address. |
| ❌ | 🟡 | ❌ | [Show Last Regs for Grotto](modules/showlastregistered.md) (`showlastregistered`) | A grotto page listing the 30 most recently registered accounts with their last IP and unique ID, to help moderators spot multi-accounts and spam sign-ups. **Not planned:** The game's account list already shows each account's last IP and browser ID. |
| ❌ | 🔴 | ➖ | [Show Muted for Grotto](modules/showmuted.md) (`showmuted`) | A grotto overview of currently temp-muted players and who muted them, plus a private discussion chat for the moderators who handle mutes. |
| ❌ | 🔴 | ❌ | [Signature Server Stats Image](modules/sigsstats.md) (`sigsstats`) | Generates a 468x60 banner image with live server statistics (players, online count, day length, next new day, PvP/turns/travel per day, dragons killed, module/race/village/specialty counts) for use as a forum signature or link banner. **Not planned:** A forum signature banner. |
| ❌ | 🔴 | ❌ | [Site FaQs](modules/sitefaq.md) (`sitefaq`) | Lets staff add up to five custom FAQ pages to the game's FAQ table of contents, edited from the grotto. **Not planned:** Its editor has no access control, so any logged-in player can replace the FAQ pages. |
| ❌ | 🔴 | ❌ | [Small Petition Captcha](modules/smallcaptcha_111.md) (`smallcaptcha_111`) | Adds a simple 4-digit captcha to the petition (help request) form to stop spam bots. This version is written for PHP 7.4+; the check can be bypassed trivially. **Not planned:** I decided not to add captcha modules. |
| ❌ | 🟢 | ❌ | [Spam blocker - list.php](modules/listspam_blocker.md) (`listspam_blocker`) | Rate-limits the public "List Warriors" page (`list.php`) for logged-out visitors by /24 subnet, to stop crawlers hammering an expensive page. **Not planned:** The player list is cheap to serve, and flooding is better stopped at Cloudflare for every page. |
| ❌ | 🟡 | ❌ | [Spam blocker - petition.php](modules/petitionspam_blocker.md) (`petitionspam_blocker`) | Blocks spam bots from submitting petitions by adding hidden "honeypot" fields to the petition form. **Not planned:** Only hidden honeypot fields on the petition form; its converted copy is removed. |
| ❌ | 🟢 | ❌ | [Specialtyinclusion for v1.11](modules/specialtyinclusion.md) (`specialtyinclusion`) | An admin helper that adds every installed specialty's skill points and uses to the main user editor, so staff can view and change them without opening each module's prefs page. **Not planned:** A small staff helper for the user editor. |
| ❌ | 🟡 | ❌ | [Staff List](modules/stafflist.md) (`stafflist`) | A public page listing the server's staff, ordered by a rank number you set per player, with optional description and online status. **Not planned:** A public staff list by rank; its converted copy is removed. |
| ❌ | 🔴 | ❌ | [Staff MotD/To-Do List](modules/gmotd.md) (`gmotd`) | A message of the day for staff, shown from the Superuser Grotto, with a "NEW" marker until each staff member has read it. **Not planned:** A message of the day shown only to staff. |
| ❌ | 🔴 | ❌ | [Staff Notes](modules/staffnote.md) (`staffnote`) | Lets staff attach a private note to a player that is shown at the top of that player's bio page to staff only. **Not planned:** It only shows a private staff note at the top of a player's bio. |
| ❌ | 🟢 | ❌ | [Starting HP](modules/starting_hp.md) (`starting_hp`) | Caps a player's maximum hit points after a dragon kill, either per dragon kill or as a fixed overall limit. **Not planned:** A near copy of `globalhp`, and the game already sets a player's hit points after a dragon kill. |
| ❌ | 🔴 | ❌ | [SU-Priv Module](modules/supriv.md) (`supriv`) | Meant to spare superusers from the hunger, bladder and odor needs added by other modules, by resetting them each new day. **Not planned:** It resets hunger and hygiene for staff. |
| ❌ | 🔴 | ➖ | [Superuser IP Access Control](modules/suipcontrol.md) (`suipcontrol`) | Restricts each superuser's admin powers to a list of IP addresses or subnets they set in their module prefs. |
| ❌ | 🟢 | ❌ | [Superuser Link](modules/sulink.md) (`sulink`) | Adds a "Superuser Grotto" link to the nav bar of most pages for staff, and clears a stuck forest special when entering the Grotto. **Not planned:** The game already shows staff links on every page. |
| ❌ | 🔴 | ❌ | [Superuser List](modules/superuserList.md) (`superuserList`) | Adds a "Superusers" article to the modular FAQ from Legend of the Blue Dragon, listing chosen staff members with their names and email addresses. It does nothing without the `faq` module. **Not planned:** `stafflist` does the same job and is not planned either. |
| ❌ | 🟡 | ❌ | [Superuser Login](modules/sulogin.md) (`sulogin`) | Provides a separate login page at `index.php?op=backdoor` so staff can log in when the home page hides the login form because the server is full. **Not planned:** An older version of `visalogin`, the same staff login page with a visa preference and a hook added. |
| ❌ | 🔴 | ❌ | [Superuser Messaging](modules/supermessage.md) (`supermessage`) | A Grotto tool to send a system mail bulletin to staff members, grouped by a staff "position" pref the admin sets per user. **Not planned:** The game's own mail covers staff bulletins. |
| ❌ | 🟢 | ✅ | [Superuser: Create a Character from the Grotto](modules/sucreate.md) (`sucreate`) | Lets staff open the normal character creation page from the Grotto and create accounts for other people while logged in. |
| ❌ | 🟢 | ❌ | [Suspension Announce](modules/suspendannounce.md) (`suspendannounce`) | Shows a large red "the server will be suspended for maintenance shortly, please log out" banner, with an admin-set reason, on every page. Activate it shortly before maintenance and deactivate it afterwards; it does not block anything itself. **Not planned:** The game is getting a maintenance closure of its own ([lotgd-resurrection-enhanced#230](https://github.com/Dragonsys/lotgd-resurrection-enhanced/issues/230)). |
| ❌ | 🟢 | ❌ | [Thawte Seal on homepage](modules/thawteseal.md) (`thawteseal`) | Shows a Thawte SSL "site seal" on the login (index) page when the page is served over HTTPS. Only useful if your certificate is from Thawte and the seal service still exists. **Not planned:** Loads a script from Thawte, which Resurrection refuses (nothing from other sites), and Thawte's seal service is retired. |
| ❌ | 🔴 | ❌ | [The Scriptor](modules/scriptor.md) (`scriptor`) | An admin statistics page in the grotto showing counts of players by mount, sex, marriage, specialty, race, location, alive/dead, level, and totals of gold and gems. **Not planned:** An admin statistics page for the grotto. |
| ❌ | 🔴 | ➖ | [The Watcher](modules/watcher.md) (`watcher`) | An admin cheat-monitoring tool. |
| ❌ | 🔴 | ❌ | [Title Change](modules/titlechange2.md) (`titlechange2`) | A free variant of the core title-change module that lets players set a custom title from the village once they have a set number of dragon kills. **Not planned:** A free village copy of `titlechange` whose form posts to `titlechange`. |
| ❌ | 🟡 | ✅ | [Title Filter at Creation](modules/createfiltertitle.md) (`createfiltertitle`) | Blocks new character names that start or end with a dragon-kill title (e.g. |
| ❌ | 🔴 | ❌ | [Tools Translators](modules/toolstrans.md) (`toolstrans`) | A small superuser report that counts how many translation rows each current translator has written, per language or in total. **Not planned:** Translation counts per translator. |
| ❌ | 🔴 | ❌ | [Top Web Games](modules/topwebgames.md) (`topwebgames`) | Integration with the topwebgames.com voting site: shows the server's weekly votes and rank in the character stats, a vote button that rewards a gem, and a comment link in the Lodge. **Not planned:** Its vote callback lets anyone grant gems. |
| ❌ | 🔴 | ➖ | [Tourney Lock Module](modules/tourneylock.md) (`tourneylock`) | Runs a whole server as a timed race: players can level up before the start date but the dragon is hidden until then; at the first dragon kill everyone is evened out, slow starters get catch-up buttons, and when the set number of days is over everyone is sent to the Shades. |
| ❌ | 🟡 | ❌ | [Twitter Display](modules/twitter.md) (`twitter`) | Embeds the Shinobi Legends Twitter timeline (@NejiSL) in the navigation area of the login page. Hard-coded to that account, so it is only useful after editing the source. **Not planned:** Only useful on Shinobi Legends (a Naruto-themed server): it embeds that server's Twitter timeline, and the embed loads a script from another site, which Resurrection refuses. |
| ❌ | 🟢 | ❌ | [Unclean Commentary Tracker](modules/unclean.md) (`unclean`) | A moderation aid that records text caught by the bad-word filter. **Not planned:** It sends staff to the bad-word editor (`badword.php`), which moves into `staff/` in game 2.0.0 with no redirect from the old address, and I'm not keeping the module going. |
| ❌ | 🟡 | ❌ | [Useless Pref Removal](modules/pref_remove.md) (`pref_remove`) | A one-click cleanup tool that deletes `module_userprefs` rows whose module name is a number, which some buggy modules create. **Not planned:** It is a one-off repair tool. |
| ❌ | 🟢 | ❌ | [User](modules/user.md) (`user`) | A German admin tool for punishing individual players through their module preferences: a big message on login, reduced turns for a number of days, banishment to the shades, and removal of donation points. **Not planned:** A German punishment tool set through player preferences; its converted copy is removed. |
| ❌ | 🔴 | ➖ | [Varied Villages](modules/variedvillage.md) (`variedvillage`) | Intended to change the world's names and monsters as players gain dragon kills: two DK tiers, each with its own forest name and description and its own pool of creatures. **Not started:** Would need a complete rewrite: it is mostly broken. |
| ❌ | 🔴 | ❌ | [View Last Page Hit](modules/su_viewlastpage.md) (`su_viewlastpage`) | Replaces the User Editor's "last page hit" link with one that opens the player's last rendered page in a new window, with iframes and focus scripts disabled. **Not planned:** The user editor already has a last-page view. |
| ❌ | 🔴 | ❌ | [Visa Login (formerly Superuserlogin)](modules/visalogin.md) (`visalogin`) | Adds a separate "Entry for staff members" login page so staff, and players given a "visa" pref, can log in when the home page hides the login form because the server is full. **Not planned:** I have no plans to convert this staff login page. |
| ❌ | 🔴 | ❌ | [Warning Level and Bans](modules/warnlvl.md) (`warnlvl`) | Lets staff issue warnings to players from their bio page, with an automatic ban after a set number of warnings. **Not planned:** Its warning counter and its ban are both broken. |
| ❌ | 🔴 | ❌ | [Weapon and Armor Editor addon](modules/weaparmoraddon.md) (`weaparmoraddon`) | Adds bulk "range" editing to the core weapon and armour editors, so an admin can create or rename the 15 items of a tier for many dragon-kill levels at once. **Not planned:** A typo in its weapon editor hook is a fatal error on PHP 8. |

## Alignment

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Alignment in HOF](modules/hofalignment.md) (`hofalignment`) | Adds two Hall of Fame lists: the most good and the most evil players by the `alignment` module's alignment value. **Not planned:** The converted `alignmenthof` already does the same. |
| ❌ | 🔴 | ➖ | [Alignment Modifications](modules/debt.md) (`debt`) | Adds alignment (good/evil) and demeanor (lawful/chaotic) consequences to choices in several common events, and punishes bank debt at dragon kill for slayer-guild members. No interface of its own. |
| ❌ | 🔴 | ❌ | [Demeanor in HOF](modules/hofdemeanor.md) (`hofdemeanor`) | Adds two Hall of Fame lists, most lawful and most chaotic players, using the demeanor value of the Shinobi Legends version of the `alignment` module. **Not planned:** The converted `addahof` already does the same. |

## Alley

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Abandoned House](modules/abh.md) (`abh`) | A flavour-only location for the Dark Alley module: an empty abandoned house with nothing to do. **Not planned:** An empty house with one line of text. |
| ❌ | 🟡 | ❌ | [Eva's House](modules/eva.md) (`eva`) | A medium's house in the Dark Alley that replaces the core gypsy: pay gold to hold a seance and chat in the Shades commentary with dead players. **Not planned:** It repeats the Gypsy Tent, and its Dark Alley (`darkalley`) is not planned either. |
| ❌ | 🔴 | ❌ | [Myrrdin's House](modules/myrrdin.md) (`myrrdin`) | A shop in the Dark Alley where players buy an extra use/level of any specialty skill for gold and gems. **Not planned:** It is one of three versions of the same shop that sells extra specialty uses, and it sits in the Dark Alley, which is not planned. |
| ❌ | 🔴 | ❌ | [Nerwen's House](modules/nerwen.md) (`nerwen`) | An elven fortune teller in the Dark Alley. **Not planned:** A small fortune teller in the Dark Alley, which is not planned. |
| ❌ | 🔴 | ❌ | [Raimus' Aide](modules/raide.md) (`raide`) | A Dark Alley shop where players buy favour with Ramius (spelled "Raimus" in the module) for gold. **Not planned:** A small favour shop in the Dark Alley, which is not planned. |

## Amusement Park

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Amusement Park](modules/amusementpark.md) (`amusementpark`) | The hub of the Amusement Park package: a village location with an entry fee, a chat area and three "streets" that other park modules (archery, rides, food stalls, prizes) hang their attractions on. **Not planned:** I'm not converting the Amusement Park hub. |
| ❌ | 🔴 | ❌ | [Amusement Park Prize Stall](modules/parkprizes.md) (`parkprizes`) | Part of the Amusement Park package: the stall where players trade vouchers won at the park's games for toy prizes, kept or mailed to a friend, plus a "prizes won" ranking. **Not planned:** I have no plans to convert the Prize Stall. |
| ❌ | 🔴 | ❌ | [Archery](modules/archery.md) (`archery`) | An archery stall on the Amusement Park's Midway: pay to shoot arrows until the game ends, earn prize vouchers from the score, and compete on a high-score list. **Not planned:** The archery stall stays unconverted. |
| ❌ | 🔴 | ❌ | [Broomstick Ride](modules/broomsticks.md) (`broomsticks`) | A paid ride for the Amusement Park package, plus a random park event where a runaway broomstick flies past the player. **Not planned:** I'm not converting the broomstick ride. |
| ❌ | 🔴 | ❌ | [Cotton Candy](modules/cottoncandy.md) (`cottoncandy`) | A cotton candy stall on the Refreshments street of Kalazaar's Amusement Park, plus a small random park event. **Not planned:** I'm leaving the cotton candy stall unconverted. |
| ❌ | 🔴 | ❌ | [Dragon Ride](modules/dragonride.md) (`dragonride`) | A paid dragon ride on the Amusement Park's "Rides N Stuff" street, plus a random park event. **Not planned:** I'm skipping the dragon ride. |
| ❌ | 🔴 | ❌ | [Drinks Booth](modules/drinksbooth.md) (`drinksbooth`) | A flavour drinks stand in the Amusement Park's Refreshments street, plus a random "free drink" park event. **Not planned:** I'm not converting the drinks booth. |
| ❌ | 🔴 | ❌ | [DropZone](modules/dropzone.md) (`dropzone`) | A paid drop-tower ride on the Amusement Park's "Rides N Stuff" street, plus a random park event involving falling cages. **Not planned:** I'm skipping the drop tower ride. |
| ❌ | 🔴 | ❌ | [Dunk Em](modules/dunkem.md) (`dunkem`) | A dunk-tank game on the Amusement Park Midway, plus a random park event that can hand out a free throw. **Not planned:** I'm not converting the dunk tank. |
| ❌ | 🔴 | ❌ | [Pie Throwing Stall](modules/piestall.md) (`piestall`) | Amusement Park midway stall where players pay to throw a cream pie at another player, who suffers (or enjoys) a random effect the next time they enter a village. **Not planned:** I'm leaving the pie stall out of Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [Popcorn](modules/popcorn.md) (`popcorn`) | Amusement Park refreshment stall selling popcorn for small random bonuses, plus a park event where the player steps in spilled popcorn. **Not planned:** I have no plans to convert the popcorn stall. |
| ❌ | 🔴 | ❌ | [Test Your Strength](modules/strengthtest.md) (`strengthtest`) | A strongman booth on the Amusement Park's first street where players pay gold to swing a hammer for prizes, plus a small random park event. **Not planned:** I'm not converting this Amusement Park strength booth. |
| ❌ | 🔴 | ❌ | [The Tent](modules/thetent.md) (`thetent`) | A joke "dance show" stall on the Amusement Park midway. **Not planned:** I'm not converting this dance-show stall. |
| ❌ | 🔴 | ❌ | [Tunnel of Love](modules/tunneloflove.md) (`tunneloflove`) | A flavour ride in the Amusement Park. **Not planned:** I'm not converting this Amusement Park ride. |
| ❌ | 🔴 | ❌ | [Whack a Dragon](modules/whackadragon.md) (`whackadragon`) | A whack-a-mole style game stall on the Amusement Park midway. **Not planned:** I'm not converting this Amusement Park game stall. |

## AW-Specialties

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ❌ | [Class Hall of Fame](modules/classhof.md) (`classhof`) | Adds a "Class HoF" page to the Hall of Fame listing the highest-ranked players of each class specialty. Specialty modules supply the data; in this repo only `specialtydrunkenmaster` does. **Not planned:** The converted `addahof` already does this and ranks any numeric preference. |
| ❌ | 🟡 | ❌ | [Class HoF - Drunken Master](modules/drunkenhof.md) (`drunkenhof`) | A Hall of Fame page ranking players of the Drunken Master specialty by their class level, shown as rank titles. A standalone variant of `classhof` hard-wired to `specialtydrunkenmaster`. **Not planned:** It is `classhof` hard-wired to the drunken master specialty, and `classhof` already covers it. |
| ❌ | 🔴 | ➖ | [Specialty - Drunken Master](modules/specialtydrunkenmaster.md) (`specialtydrunkenmaster`) | A premium specialty bought with donation points in the Hunter's Lodge. Drunken Masters fuel combat skills with drunkenness from the `drinks` module, gain a "Class Proficiency" level over many level-ups, and unlock stronger skills and permanent buffs up to proficiency 56, after which the specialty is free to pick. |

## Bank

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Bank Modification](modules/bankmod.md) (`bankmod`) | Adds gem storage and one-click "deposit everything" buttons to the bank. |
| ❌ | 🔴 | ➖ | [Money Vault](modules/moneyvault.md) (`moneyvault`) | A shared community vault in the bank: players deposit gold and gems into one common pool and can withdraw what they put in plus a borrowing allowance. |
| ❌ | 🔴 | ➖ | [Rob the Bank](modules/robbank.md) (`robbank`) | Lets players rob the bank: on success they take a percentage of the banked gold of every eligible player on the server. |

## Bazaar

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Bazaar Alternate Currencies](modules/bazaarcurrency.md) (`bazaarcurrency`) | A Bazaar shelf that lets players sell their `altcurrency` balances to other players for gold. **Not planned:** Needs `bazaar` and `altcurrency`; the bazaar set is not planned. |
| ❌ | 🔴 | ❌ | [Bazaar Deathpower](modules/bazaardeathpower.md) (`bazaardeathpower`) | A Bazaar shelf for selling Ramius favor (deathpower) to other players for gold. **Not planned:** A favor shelf for `bazaar`, which is not planned. |
| ❌ | 🔴 | ❌ | [Bazaar GC Prof](modules/bazaargcprof.md) (`bazaargcprof`) | A Bazaar shelf for selling raw and refined materials from a "GC" profession module (default `gcherblore`). **Not planned:** A profession shelf for `bazaar`, which is not planned. |
| ❌ | 🔴 | ❌ | [Bazaar Gems](modules/bazaargems.md) (`bazaargems`) | A Bazaar shelf for selling gems to other players for gold. **Not planned:** A gem shelf for `bazaar`, which is not planned. |
| ❌ | 🔴 | ❌ | [Bazaar GP Prof](modules/bazaargpprof.md) (`bazaargpprof`) | A Bazaar shelf for selling ores and bars from a "GP" profession module (default `gpmining`). **Not planned:** A profession shelf for `bazaar`, which is not planned. |
| ❌ | 🔴 | ❌ | [Bazaar Item System](modules/bazaaritemsystem.md) (`bazaaritemsystem`) | A Bazaar shelf ("General Shelf") for selling items from the inventory/item system to other players. **Not planned:** Needs `bazaar`, which is not planned, and the inventory system. |
| ❌ | 🔴 | ❌ | [Bazaar Witch Garden](modules/bazaarwitch.md) (`bazaarwitch`) | A Bazaar shelf for selling Witch Garden potion ingredients (monkhood, basilisk venom, hemlock, mandrake, obsidian dragon scale). **Not planned:** Needs `bazaar`, which is not planned, and `witchgarden`. |
| ❌ | 🔴 | ❌ | [The Bazaar](modules/bazaar.md) (`bazaar`) | A player-run market: each player can open a named stall in a village and sell goods to other players for gold. **Not planned:** A large stall system with seven add-ons, open to negative-number exploits. |

## Bio

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ❌ | [Forehead Protectors](modules/forehead.md) (`forehead`) | Shows a village forehead-protector (Naruto headband) image at the top of a player's bio, chosen by race. On Shinobi Legends the "races" are the ninja villages. **Not planned:** Only useful on Shinobi Legends (a Naruto-themed server): it shows a Naruto village headband chosen by the server's ninja-village races. |
| ❌ | 🔴 | ❌ | [Grössere Bio](modules/bigbio.md) (`bigbio`) | A German-language "extended biography": players can write a long bio (default up to 2048 characters) shown on a separate page linked from their normal bio. Meant to be reviewed by staff, but the review editor was never written. **Not planned:** A German-language long bio page whose staff review editor was never written. |

## Bkobjects

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Backpack](modules/backpack.md) (`backpack`) | A backpack sold in the General Store that gives a "Backpack" inventory page in the village. |
| ❌ | 🟢 | ❌ | [General Store](modules/generalstore.md) (`generalstore`) | An empty village shop framework. **Not planned:** A shell module whose add-ons are not converted, so it does nothing alone. |

## Boosts

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Attack Boost](modules/boosts_atk.md) (`boosts_atk`) | A server-wide "the gods have declared a boost" event: while switched on, every player gets a permanent Attack buff. **Not planned:** Needs `boosts_admin`, which is not planned either. |
| ❌ | 🟡 | ❌ | [Boosts - Admin control module](modules/boosts_admin.md) (`boosts_admin`) | Superuser page for switching the server-wide "boost" modules (XP, Attack, Defence, Gold) on and off. **Not planned:** Only controls the other boost modules, none of which is planned, and its save is buggy. |
| ❌ | 🔴 | ❌ | [Defence Boost](modules/boosts_def.md) (`boosts_def`) | A server-wide "the gods have declared a boost" event: while switched on, every player gets a permanent Defence buff. **Not planned:** Needs `boosts_admin`, which is not planned either. |
| ❌ | 🔴 | ❌ | [Gold Boost](modules/boosts_gold.md) (`boosts_gold`) | A server-wide boost that multiplies the gold forest creatures give while it is switched on. **Not planned:** Needs `boosts_admin`, which is not planned, and its multiplier may apply twice. |
| ❌ | 🔴 | ❌ | [XP Boost](modules/boosts_xp.md) (`boosts_xp`) | A server-wide boost that multiplies the experience forest creatures give while it is switched on. **Not planned:** Needs `boosts_admin`, which is not planned either. |

## Burg

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Der Rittersaal](modules/rittersaal.md) (`rittersaal`) | German-language add-on for the Burg (castle) pack: a knights' hall with chat, a throne room chat for messages to the admins, and a fireplace with risky random rewards. No English version exists; converting it means translating it and moving it from `burg` to `castle`, once `castle` is converted. |
| ❌ | 🔴 | ❌ | [Die Burg](modules/burg.md) (`burg`) | German-language castle location above one village, with a chat courtyard, a tower that gives charm (or kills you), and a tavern selling food and drink for gold. **Not planned:** The German version of `castle`, which is the author's English translation. |
| ❌ | 🔴 | ❌ | [Die Wolkeninsel](modules/wolkeninsel.md) (`wolkeninsel`) | German-language role-play location for Apollon's castle (`burg`) pack: a castle garden leading to a misty "cloud island" with a pavilion and a chat area reserved for in-character talk. **Not planned:** The German version of `cloud`, the English cloud island. |

## Calendar

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Display current events](modules/current_events.md) (`current_events`) | Shows an admin-written "Current Events" box with a day countdown in the village until a set end date. **Not planned:** The core MOTD and village text already cover it. |

## Castle

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [The castle](modules/castle.md) (`castle`) | English translation of the German `burg` module: a castle above one village with a chat courtyard, a tower that gives charm (or kills you), and a tavern selling food and drink. |
| ❌ | 🔴 | ➖ | [The cloudisland](modules/cloud.md) (`cloud`) | A role-play chat location in the Castle module's garden: a short walk to an island in a fog-covered pond with its own commentary area. |

## Character

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ❌ | [NewdayRückblick (New Day Review)](modules/newdayreview.md) (`newdayreview`) | Lets a player re-read the text of their last new day in a popup. German-language nav labels. Small and useful, but it depends on an `accounts_output.newdaytext` column that stock 1.1.x does not have. **Not planned:** It re-reads a `newdaytext` column that only the LotBD core writes; the game keeps no copy of the new-day text to show. |

## Chat

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [RP Chat Commands](modules/rp_chatcommands.md) (`rp_chatcommands`) | Adds a `::start_rp` chat command that replaces the player's comment with a randomly generated roleplay prompt. Depends on a commentary hook that only the Shinobi Legends core provides. **Not planned:** It needs a hook that only Shinobi Legends has. |

## Circulum Vitae

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Circulum in HOF](modules/circulum_hof.md) (`circulum_hof`) | Adds two Hall of Fame lists for the Circulum Vitae (rebirth/"Kekkei Genkai") system: players who gave up the most dragon kills and the most gems by resetting. **Not planned:** These Hall of Fame lists belong to Circulum Vitae, whose rebirth system and add-ons are all left unconverted. |
| ❌ | 🔴 | ❌ | [Circulum Pref Reset](modules/circulum_prefreset.md) (`circulum_prefreset`) | Lets the admin choose which other modules' player preferences are wiped when a player does a Circulum Vitae reset, and optionally clears the player's inventory. **Not planned:** The preference reset is an add-on of Circulum Vitae, and I'm not converting that rebirth system or anything built on it. |
| ❌ | 🔴 | ❌ | [Circulum Vitae](modules/circulum.md) (`circulum`) | A "rebirth" system: once a player has enough dragon kills they can reset their character in a secret forest cave in exchange for a permanent bonus supplied by add-on modules (circulum_giveturns, circulum_atk, circulum_def, circulum_exp, circulumregen, circulumdmgshld). **Not planned:** None of the Circulum Vitae rebirth system or its add-ons is being converted. |
| ❌ | 🔴 | ❌ | [Circulum Vitae - Additional Turns](modules/circulum_giveturns.md) (`circulum_giveturns`) | The example reward module shipped with Circulum Vitae: each pick gives the player extra forest turns every day, permanently. **Not planned:** It is the example reward for Circulum Vitae, and the rebirth system is not being converted with any of its add-ons. |
| ❌ | 🟢 | ❌ | [Circulum Vitae - Attack Rewards](modules/circulum_atk.md) (`circulum_atk`) | A reward for the Circulum Vitae rebirth system: each time the player picks it, they get extra attack after every dragon kill or rebirth. **Not planned:** This attack reward belongs to the Circulum Vitae rebirth system, which is not being converted, add-ons included. |
| ❌ | 🟡 | ❌ | [Circulum Vitae - Damage Shield Reward](modules/circulumdmgshld.md) (`circulumdmgshld`) | A reward for the Circulum Vitae rebirth system that gives the player a permanent damage-shield buff, stronger with each pick. **Not planned:** The damage shield reward is another Circulum Vitae add-on, and the rebirth system as a whole stays unconverted. |
| ❌ | 🟢 | ❌ | [Circulum Vitae - Defense Rewards](modules/circulum_def.md) (`circulum_def`) | A reward for the Circulum Vitae rebirth system: each time the player picks it, they get extra defense after every dragon kill or rebirth. **Not planned:** As an add-on to the Circulum Vitae rebirth system, this defense reward stays unconverted along with it. |
| ❌ | 🔴 | ❌ | [Circulum Vitae - Dwellings Coffer Emptier](modules/circulum_dwcoffer.md) (`circulum_dwcoffer`) | A helper for the Circulum Vitae rebirth system that empties the gold and gems in all dwellings the player owns when they are reborn, so wealth cannot be parked in a house across a reset. **Not planned:** This helper only makes sense inside the Circulum Vitae rebirth system, which is left unconverted with all its add-ons. |
| ❌ | 🟢 | ❌ | [Circulum Vitae - Experience Bonus](modules/circulum_exp.md) (`circulum_exp`) | A reward for the Circulum Vitae rebirth system that permanently raises the experience gained from creatures by a percentage per pick. **Not planned:** The experience reward is one of the Circulum Vitae add-ons, and I'm leaving the whole rebirth system unconverted. |
| ❌ | 🔴 | ❌ | [Circulum Vitae - Hachimon Tonkou](modules/circulum_maito.md) (`circulum_maito`) | A Circulum Vitae rebirth benefit for Shinobi Legends: the player becomes a taijutsu fighter trained by Maito Gai (the Eight Gates). Weapons are blocked and fist damage is raised by training. **Not planned:** Like the rest of the Circulum Vitae add-ons, this taijutsu benefit is left unconverted with the rebirth system. |
| ❌ | 🔴 | ❌ | [Circulum Vitae - Hyouton](modules/circulum_hyouton.md) (`circulum_hyouton`) | A Circulum Vitae rebirth benefit for Shinobi Legends: the player becomes a Hyouton (ice release) user. The module itself only tracks how often it was chosen, shows a bio rank and adds a trainer (Haku) who chats and can change the player's gender; the actual jutsu come from a separate specialty module. **Not planned:** The Hyouton benefit is part of the Circulum Vitae rebirth system, which I'm leaving unconverted along with its other add-ons. |
| ❌ | 🔴 | ❌ | [Circulum Vitae - Hyuuga Ichizoku](modules/circulum_hyuuga.md) (`circulum_hyuuga`) | A Circulum Vitae rebirth benefit for Shinobi Legends: the player is reborn into the Hyuuga clan (Byakugan, Jyuuken). They cannot use weapons but instead raise their bare-hand weapon damage through training. The "Hyuuga Techniques" specialty comes from a separate module. **Not planned:** Circulum Vitae is not being converted, and the Hyuuga benefit goes with it like every other add-on. |
| ❌ | 🔴 | ❌ | [Circulum Vitae - Kaguya Ichizoku](modules/circulum_kaguya.md) (`circulum_kaguya`) | A Circulum Vitae rebirth benefit for Shinobi Legends: the player is reborn into the Kaguya clan (Shikotsumyaku, bone weapons). Like the Hyuuga benefit, weapons are blocked and weapon damage is raised by training with Kimimaro. **Not planned:** The Kaguya benefit is an add-on of the unconverted Circulum Vitae rebirth system. |
| ❌ | 🔴 | ❌ | [Circulum Vitae - Mokuton](modules/circulum_senju.md) (`circulum_senju`) | A Circulum Vitae rebirth benefit for Shinobi Legends: Mokuton (wood release). The module tracks the pick count, shows a bio rank and adds a chat-only trainer (Yamato); the jutsu come from a separate specialty module. **Not planned:** The Senju benefit belongs to the Circulum Vitae rebirth system, which is left unconverted with all its add-ons. |
| ❌ | 🟡 | ❌ | [Circulum Vitae - Regen Buff Reward](modules/circulumregen.md) (`circulumregen`) | A reward for the Circulum Vitae rebirth system that gives the player a permanent in-combat regeneration buff, stronger with each pick and with level. **Not planned:** This regeneration reward belongs to Circulum Vitae, which I'm not converting along with its add-ons. |
| ❌ | 🔴 | ❌ | [Circulum Vitae - Rinnegan](modules/circulum_rinnegan.md) (`circulum_rinnegan`) | A Circulum Vitae rebirth benefit for Shinobi Legends: the Rinnegan and the Six Paths of Pain. It gives a permanent combat buff, lets the player switch chakra specialty at will, and adds a "Human Path" spy ability in the dwellings. The Paths themselves are fought with through a separate specialty module. **Not planned:** The Rinnegan benefit comes with the Circulum Vitae rebirth system, none of which is being converted. |
| ❌ | 🔴 | ❌ | [Circulum Vitae - Sennin Mōdo](modules/circulum_sage.md) (`circulum_sage`) | A Circulum Vitae rebirth benefit for Shinobi Legends: a toad summoning contract and Sage Mode. This module handles the bio rank, daily cleanup of toad companions, and a training-grounds visit to Mount Myōboku where high-stack players can set up a "clone" that gathers natural chakra. **Not planned:** Sage Mode is a Circulum Vitae add-on, and the whole rebirth system and its add-ons are left unconverted. |
| ❌ | 🔴 | ❌ | [Circulum Vitae - Uchiha Ichizoku](modules/circulum_uchiha.md) (`circulum_uchiha`) | A Circulum Vitae rebirth benefit for Shinobi Legends: the Uchiha clan (Sharingan). It grants five specialty increments once per dragon kill and adds a chat-only trainer (Sasuke); the "Uchiha Techniques" specialty is a separate module. **Not planned:** I'm not converting Circulum Vitae, so the Uchiha benefit is left out with the other add-ons. |
| ❌ | 🔴 | ❌ | [Reset Saver - 98%==Character Restorer](modules/circulum_presave.md) (`circulum_presave`) | An adaptation of the core Character Restorer for Circulum Vitae: it saves a snapshot of the character just before a rebirth reset, and lets admins restore a snapshot as a new account. **Not planned:** This snapshot saver exists for Circulum Vitae, so it stays unconverted with the rest of the rebirth system. |

## Cities

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [City - Amwayr](modules/cityamwayr.md) (`cityamwayr`) | Adds a small extra village (default name Amwayr) to the cities travel system, reachable only from configured cities and with most services blocked. |
| ❌ | 🔴 | ➖ | [City - Generic 1](modules/citygeneric1.md) (`citygeneric1`) | A configurable extra city (default name Corinvale) for the cities travel system, with optional DK and Lodge-point access rules, optional "open to everyone" days, and per-service blocking. |
| ❌ | 🔴 | ❌ | [City - Generic 2](modules/citygeneric2.md) (`citygeneric2`) | A configurable extra city (default name Geneva) for the cities travel system, with optional DK and Lodge-point access rules, optional "open to everyone" days, and per-service blocking. **Not planned:** It is identical to `citygeneric1` apart from the default city name, and only `citygeneric1` will be converted. |
| ❌ | 🔴 | ❌ | [City - Generic 3](modules/citygeneric3.md) (`citygeneric3`) | A configurable extra city (default name Teserac) for the cities travel system, with optional DK and Lodge-point access rules, optional "open to everyone" days, and per-service blocking. **Not planned:** Apart from its default city name it matches `citygeneric1`, which is the only one that will be converted. |
| ❌ | 🔴 | ➖ | [City Creator](modules/city_creator.md) (`city_creator`) | A framework for defining any number of cities from a superuser editor instead of one module per city. |
| ❌ | 🔴 | ➖ | [City Funds](modules/cityfunds.md) (`cityfunds`) | An add-on to City Leaders that gives each city a treasury: players can donate gold or gems, the elected leader can set a daily tax on citizens, and the Hall of Fame lists the richest cities. |
| ❌ | 🔴 | ➖ | [City Guards](modules/cityguards.md) (`cityguards`) | An add-on to City Leaders/City Funds: the leader can spend the city treasury to hire guards who intercept every PvP attack in that city. |
| ❌ | 🔴 | ➖ | [City Images](modules/cityimages.md) (`cityimages`) | Shows a picture at the top of each village's description, configured per city. |
| ❌ | 🔴 | ➖ | [City Leaders](modules/cityleaders.md) (`cityleaders`) | Lets the citizens of each city elect a leader through a revolt/campaign/vote cycle. |
| ❌ | 🔴 | ➖ | [City Prerequisites](modules/city_prerequisites.md) (`city_prerequisites`) | An add-on to City Creator that restricts travel to (and valid locations in) each city by dragon kills, alignment, charm, gender or available donation points, and lets players buy permanent access to a city with Lodge points. |
| ❌ | 🔴 | ➖ | [City Routes](modules/city_routes.md) (`city_routes`) | An add-on to City Creator that limits which cities can be travelled to from each city, so you can build route networks. |
| ❌ | 🔴 | ➖ | [City Weather](modules/city_weather.md) (`city_weather`) | A daily weather report for the realm, the Shades and (optionally) each individual city. |
| ❌ | 🔴 | ➖ | [Hokage City](modules/hokagevillage.md) (`hokagevillage`) | An extra city for the multi-city (`cities`) system, reached by "dangerous travel". In Shinobi Legends it is the Uzushiogakure ("Secret Home of the Whirlpools") island village; several shops and modules are blocked there. |
| ❌ | 🔴 | ➖ | [Stables addon](modules/stablesaddon.md) (`stablesaddon`) | Lets an admin turn on the core stables (mount shop) in any village managed by `cityprefs`, with per-village stable name and all the stable-keeper texts customisable. |
| ❌ | 🔴 | ➖ | [Unique Forests](modules/uniqueforests.md) (`uniqueforests`) | Lets each city have its own renamed forest with a custom description, for example a desert. |
| ❌ | 🔴 | ➖ | [Village Dragon Killers](modules/villagedkers.md) (`villagedkers`) | Shows each village's most recent dragon killer in its village description: "The local villagers are busy erecting a statue to the latest dragon killer of their community". |

## Ciuf

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Ekwipunek (Equipment)](modules/eq.md) (`eq`) | An unfinished Polish equipment system: item slots in the character stats, a smith's shop, random item drops, upgrade stones and a player market for stones. It cannot equip items, depends on constants and files it does not include, and has SQL injection and item-duplication holes. Not usable as-is. **Not started:** Would need a complete rewrite: it is an unfinished Polish module that cannot equip anything. |
| ❌ | 🟡 | ❌ | [Finalna walka ze Smokiem (Final Dragon Fight)](modules/final.md) (`final`) | A stub for an end-game fight against "The Final Green Dragon" from the Polish "smok" server. Nothing links to it and the texts are placeholders, so it has no effect on a normal game. **Not planned:** An unfinished Polish stub: nothing links to it and its texts are placeholders. |
| ❌ | 🟡 | ❌ | [Reputacja](modules/rep.md) (`rep`) | An unfinished Polish "reputation" module. It only displays a player's reputation and the total reputation of their home city in the character stats; nothing in the module awards reputation. **Not planned:** It is an unfinished Polish reputation module that only shows a value nothing ever awards. |
| ❌ | 🔴 | ❌ | [Status Donatora (Donator Status)](modules/donator.md) (`donator`) | An unfinished Polish module that sells a timed "Donator" status in the Hunter's Lodge for donation points, giving a title. The benefits text is a placeholder and the expiry is still set to a 3-minute test value. **Not planned:** It is an unfinished Polish module. |
| ❌ | 🔴 | ❌ | [Tytuly](modules/titles.md) (`titles`) | An unfinished Polish module for admin-awarded custom titles ("Tytuły"): admins give players named titles with a reason, the titles appear on the bio page, and players can pick one as their name prefix. Adding and removing titles call functions that do not exist, so it does not work. **Not planned:** An unfinished Polish module. |
| ❌ | 🔴 | ❌ | [Walka z Bossem (Boss Fight)](modules/boss.md) (`boss`) | An unfinished Polish replacement for the dragon kill: at level 15 the player must first find a "pokeball" (crystal) in a forest fight, then fight a boss in a specific city; winning counts as a dragon kill and resets the character. Text is Polish with many `[FIXME]` placeholders, and it depends on a database table and city names from the original "smok" server. **Not planned:** An unfinished Polish module. |

## Clan

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Avatars in PvP](modules/pvpavatars.md) (`pvpavatars`) | Shows the defender's validated avatar picture at the top of the PvP fight page. **Not planned:** It needs `avatar`, which is not planned. |
| ❌ | 🟢 | ✅ | [Clan Admin Functions](modules/clanadmin.md) (`clanadmin`) | Lets clan leaders close their clan to new applications, and blocks applications to closed clans. |
| ❌ | 🔴 | ➖ | [Clan Approval](modules/clanadminapproval.md) (`clanadminapproval`) | Requires staff approval before a newly founded clan can use its clan hall. |
| ❌ | 🔴 | ➖ | [Clan Automatic DK Rewards](modules/clandkrewards.md) (`clandkrewards`) | Pays clan members a reward of gold and/or gems from the clan vault (clanvault module) after each dragon kill, with an optional extra bonus for fast DKs. |
| ❌ | 🔴 | ➖ | [Clan Avatars](modules/clan_avatars.md) (`clan_avatars`) | Lets clan leaders upload an image as their clan's avatar for a gem fee. |
| ❌ | 🔴 | ➖ | [Clan Barracks](modules/clanbarracks.md) (`clanbarracks`) | Lets a clan leader buy a clan dormitory where members can log out safely (like the inn), chat, change a poster, drink at a small bar and play gambling games the leader has hired entertainers for. |
| ❌ | 🔴 | ➖ | [Clan Buffs](modules/clanbuffs.md) (`clanbuffs`) | Clans pool gems into a "buff bank" and spend them on a shared "Clan Aura" combat buff for all members, upgradable in attack, defence, life drain, damage reflection, regeneration and duration, up to an infinite-duration buff. |
| ❌ | 🔴 | ❌ | [Clan Bulletins](modules/bulletin.md) (`bulletin`) | A clan newsletter: clan leaders (and optionally officers) can send a mail to every clan member who joined the clan mailing list, and members can read the most recent bulletins. **Not planned:** A clan newsletter, which `clannews` and the clan hall already cover. |
| ❌ | 🔴 | ❌ | [Clan Christmas Trees](modules/clantrees.md) (`clantrees`) | A seasonal clan event: clans buy a Christmas tree for their hall and members decorate it with turns, gold and gems. **Not planned:** Christmas trees are seasonal, and I'm not offering seasonal modules on Resurrection Enhanced. |
| ❌ | 🔴 | ➖ | [Clan Colliseum](modules/colliseum.md) (`colliseum`) | A turn-based clan cooperative fight: officers register a battle, 3–10 clan members sign up, and they take turns (one hit each, passed along by mail) against a huge arena monster. |
| ❌ | 🔴 | ➖ | [Clan Forge](modules/clanforge.md) (`clanforge`) | Clan members can forge custom-named weapons and armour for gems, equip them or put them in a clan shop for other members to buy, and compete in forge-level Hall of Fame lists. |
| ❌ | 🟡 | ✅ | [Clan Log (Who Did What)](modules/clanlog.md) (`clanlog`) | Keeps a per-clan log of rank changes and removals, viewable by clan leaders, who can also add notes. |
| ❌ | 🔴 | ❌ | [Clan Mail](modules/clanmail.md) (`clanmail`) | Lets a clan leader send one mail to every clan member for a gold fee. **Not planned:** A paid mass mail to the clan, which `clannews` and the clan hall already cover. |
| ❌ | 🔴 | ➖ | [Clan Member Cap](modules/clanmembercap.md) (`clanmembercap`) | Puts a ceiling on how many players a clan can hold. |
| ❌ | 🔴 | ➖ | [Clan Moderation](modules/clanmoderate.md) (`clanmoderate`) | Lets clan leaders (and officers, if Clan Options allows) delete comments from their own clan hall chat, using a copy of the core moderation screen. |
| ❌ | 🟢 | ✅ | [Clan News](modules/clannews.md) (`clannews`) | Shows the latest news items about a clan's members in that clan's hall. |
| ❌ | 🔴 | ➖ | [Clan Options](modules/clanoptions.md) (`clanoptions`) | Gives clan leaders a small options page (minimum dragon kills, auto-accept of applicants, officer access) and a private "High Fountain" chat room for leaders and officers. |
| ❌ | 🔴 | ➖ | [Clan PvP Contest](modules/clanpvpcontest.md) (`clanpvpcontest`) | Runs a recurring contest in which clans compete for the most PvP wins. |
| ❌ | 🔴 | ➖ | [Clan PvP Tracking](modules/clanpvptrack.md) (`clanpvptrack`) | Counts every player's lifetime PvP wins and shows clan rankings by total PvP wins in the Hall of Fame and in each clan hall. |
| ❌ | 🔴 | ➖ | [Clan Pyramid](modules/clanpyramid.md) (`clanpyramid`) | A clan-versus-clan territory game: three grid-map pyramids that clans try to capture by breaking through walls and beating guardians, then defend against other clans. |
| ❌ | 🔴 | ➖ | [Clan Ranks](modules/clanranks.md) (`clanranks`) | Lets each clan define its own rank titles, up to 30 numbered ranks, instead of the fixed Applicant / Member / Officer / Leader / Founder names. |
| ❌ | 🟢 | ✅ | [Clan Requirements](modules/clanrequirements.md) (`clanrequirements`) | Requires a minimum number of dragon kills before a player can found a clan. |
| ❌ | 🟢 | ✅ | [Clan Rooms (Chatroom)](modules/clanrooms.md) (`clanrooms`) | A private chat room per clan for its senior ranks. |
| ❌ | 🔴 | ➖ | [Clan Training Room](modules/trainingroom.md) (`trainingroom`) | A training room in the clan hall where clan members fight a Black Knight for a fixed experience reward, paid for in gold (or gems at higher DKs), with a cooldown of several days between sessions. |
| ❌ | 🔴 | ➖ | [Clan Turn Training (enhanced)](modules/clantrain.md) (`clantrain`) | A clan hall training room where members convert forest fights plus gold directly into experience, at three difficulty levels. |
| ❌ | 🔴 | ➖ | [Clan Vault for gems and gold](modules/clanvault.md) (`clanvault`) | A shared clan treasury for gold and gems. |
| ❌ | 🔴 | ➖ | [Clan War System](modules/clanwar.md) (`clanwar`) | An admin-run war between two named factions. |
| ❌ | 🔴 | ➖ | [Clan War Vault](modules/clanwarvault.md) (`clanwarvault`) | A clan gold pool for the Clan Pyramid game: members donate gold, and the leader (or officers, if allowed) spend it on clan attack and defense points, which Clan Pyramid uses for wall-breaking and wall strength. |
| ❌ | 🟡 | ✅ | [Clanabteilungen (Clan Departments)](modules/clanabteilungen.md) (`clanabteilungen`) | A German-language module that adds two rooms to the clan hall: a suggestion room (a chat board) and a vaulted cellar where a dwarf treasurer lets players lock away gold permanently in exchange for permanent attack/defence bonuses, plus a once-a-day random "recess in the wall" with mostly bad effects. |
| ❌ | 🔴 | ➖ | [Clans HoF](modules/clanhof.md) (`clanhof`) | Hall of Fame pages for the Clan Pyramid module: clan points per clan, pyramid kills per player and clan points earned per player, both server-wide and for the player's own clan. |
| ❌ | 🟡 | ✅ | [Dragon kill requirement for guild leaders](modules/dkreq4gldldrs.md) (`dkreq4gldldrs`) | Prevents players with too few dragon kills from founding a new clan. |
| ❌ | 🟡 | ✅ | [Internal Clan Description](modules/inclandesc.md) (`inclandesc`) | Lets a clan leader (and optionally officers) write a description that only clan members see at the top of the clan hall. |
| ❌ | 🔴 | ❌ | [Upgrade Pyramids](modules/pyramidupgrade.md) (`pyramidupgrade`) | A one-time database migration for upgrading an older Clan Pyramid install, moving clan kill/point data to the separate Clan HoF module and deleting obsolete data. **Not planned:** This only migrates older installs, so a fresh game has nothing for it to do. |
| ❌ | 🔴 | ➖ | [Vault Guardian](modules/vaultguardian.md) (`vaultguardian`) | Lets players break into other clans' vaults (from the clanvault module) to steal gold and gems, and lets clan leaders hire a demon guardian from a sorcerer to protect their own vault. |
| ❌ | 🔴 | ❌ | [Vessa's Clan Gem Shop](modules/vessaclan.md) (`vessaclan`) | A clan-hall version of Vessa's gem exchange. **Not planned:** A clan copy of a gem shop with a negative-amount bug. |

## Clan add-on

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Clan Weapon and Armor](modules/clanwa.md) (`clanwa`) | A clan blacksmith that sells one-time upgrades for the player's current weapon and armor. |
| ❌ | 🔴 | ➖ | [War Castle Plains](modules/warplains.md) (`warplains`) | An unfinished skeleton for a clan castle-war map ("The War Plains"). **Not started:** Would need a complete rewrite: it is unfinished and breaks pages when enabled. |

## Clanwar

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Bloodbank - Addon](modules/warbloodbank_addon.md) (`warbloodbank_addon`) | A clanwar add-on for the bloodbank module: during a clan war, players can give "war blood" to Vladimir to earn Sneak Points for their clan's side, with a growing risk of dying. **Not started:** Would need a complete rewrite: it needs the unconverted Blood Bank, and its link never appears. |
| ❌ | 🔴 | ❌ | [Frosty the Snowman - Addon](modules/warfrosty_addon.md) (`warfrosty_addon`) | A clanwar add-on for the Frosty the Snowman village event. **Not planned:** It belongs to the Frosty the Snowman holiday event, and I'm not offering holiday modules on Resurrection Enhanced. |
| ❌ | 🔴 | ➖ | [Grassy Field - Addon](modules/wargrassyfield_addon.md) (`wargrassyfield_addon`) | A clanwar add-on for the Grassy Field forest event: during a clan war, the player can attack a member of an opposing side there for Sneak Points. **Not started:** Would need a complete rewrite: its attack link never appears. |
| ❌ | 🔴 | ➖ | [War Potions](modules/warpotion_addon.md) (`warpotion_addon`) | An add-on to CortalUX's clan war pack. |

## Coins

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Coins Module](modules/coins.md) (`coins`) | A light collecting side-game: players find rare coins in the forest one at a time and can sell some of them at a village coin shop. |

## Collectibles

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Collectibles Editor](modules/collecteditor.md) (`collecteditor`) | The admin side of the Collectibles set: it creates the collectibles tables and gives superusers an editor to add, edit and delete the souvenirs sold in the Collectibles Shop. |
| ❌ | 🔴 | ➖ | [Collectibles Shop](modules/collectshop.md) (`collectshop`) | Up to seven village souvenir shops selling purely decorative collectibles for gold and gems. |

## Commentary

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Call for Moderator](modules/callformod.md) (`callformod`) | Adds a "Call for moderator" link to every commentary box. |
| ❌ | 🔴 | ❌ | [GM Comments for Players](modules/gm_rp_talk.md) (`gm_rp_talk`) | Lets players use "game master" style comments in role-play fight chat sections. It only works with Shinobi Legends' modified commentary code, which fires the `gmcommentarea` hook. **Not planned:** It needs Shinobi Legends commentary code. |
| ❌ | 🟡 | ✅ | [Hide Meaningless Appo Codes](modules/meaninglesscode.md) (`meaninglesscode`) | Strips backtick ("appo") formatting codes from commentary posts when they don't mean anything, so stray codes don't clutter chat. |
| ❌ | 🔴 | ❌ | [Mail Downloader 1.1.1nb](modules/commentary_download.md) (`commentary_download`) | Adds a "Grab commentlines as PDF" form under commentary areas so players can download the last 100–1000 lines of a chat area as a PDF. Despite the name, it exports commentary, not mail. It has a serious SQL injection and lets any player read any commentary section. **Not planned:** It has an SQL injection and needs FPDF, which is not shipped. |
| ❌ | 🟡 | ✅ | [Nice Comments Comment Sanitizer](modules/nicecomments.md) (`nicecomments`) | Rewrites chat shorthand and shouting in commentary into more in-character text (for example "lol" becomes an emote, "u" becomes "you", ALL CAPS gets lowered). |
| ❌ | 🟡 | ❌ | [Online Chat Icon](modules/onlinechaticon.md) (`onlinechaticon`) | Puts a small status icon in front of every commentary line showing whether the poster is offline, online elsewhere, or online in the same chat area. **Not planned:** I'm leaving these status icons out of Resurrection Enhanced. |
| ❌ | 🔴 | ➖ | [Sectioned Chats](modules/sectionedchats.md) (`sectionedchats`) | Splits the village, superuser grotto and clan chats into two tabs each: a roleplay chat and an out-of-character (OOC) chat. A tab turns blue when it has unread posts. |

## Companions

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ✅ | [Companions Rarity](modules/comprarity.md) (`comprarity`) | Makes each mercenary-camp companion available only on some days, by a per-companion percentage chance, modelled on the Mount Rarity module. |
| ❌ | 🟡 | ✅ | [Mass Companion Healing](modules/mch.md) (`mch`) | Adds a "Heal all companions" option to the mercenary camp so players with several injured companions can heal them in one step. |
| ❌ | 🔴 | ❌ | [Subordinates by rank](modules/companions_rank_bleach.md) (`companions_rank_bleach`) | Written for a Bleach-themed server: at each new day, players are given free companion "subordinates" (fighters, healers and kidou/magic casters) according to their dragon-kill rank, up to a cap based on dragon kills. **Not planned:** It is Naruto or Bleach content for a system that is not converted or not planned. |

## Converter

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Doppleganger Converter](modules/dopplegangerconvert.md) (`dopplegangerconvert`) | A one-time migration tool for upgrading the Doppleganger module from a version before 5.0 to 5.x, which packs most per-player prefs into one serialized `allprefs` value. **Not planned:** It is a one-time migration tool for old installs, and a fresh game has nothing to migrate. |
| ❌ | 🔴 | ❌ | [Fruit Orchard Converter](modules/orchardconvert.md) (`orchardconvert`) | One-time migration tool for upgrading from the old Fruit Orchard (pre-5.0, like the `orchard` 2.0 in this repo) to DaveS's "Orchard XL" 5.x, which stores all player data in a single serialized `allprefs` pref. **Not planned:** It is a one-time migration tool for old installs, and a fresh game has nothing to migrate. |
| ❌ | 🔴 | ❌ | [Jobs Converter](modules/jobsconvert.md) (`jobsconvert`) | A one-time migration tool for upgrading the old Jobs module (before 5.0) to DaveS's "Jobs Plus" 5.0, which stores player data in a single serialized `allprefs` pref. **Not planned:** It only migrates data from the old Jobs module, and a fresh game has none to migrate. |
| ❌ | 🔴 | ❌ | [Lost Ruins Converter](modules/lostruinsconvert.md) (`lostruinsconvert`) | A one-time migration tool for upgrading the Lost Ruins module from a pre-5.0 version (separate prefs) to 5.x (a single serialized `allprefs` pref). **Not planned:** This is a one-time upgrade tool for old Lost Ruins installs, which a fresh game doesn't have. |
| ❌ | 🔴 | ❌ | [Lumberyard Converter](modules/lumberyardconvert.md) (`lumberyardconvert`) | A one-time migration tool for upgrading the Lumber Yard from a pre-5.0 version (separate prefs) to 5.x (a single serialized `allprefs` pref). **Not planned:** A fresh game starts without the old Lumber Yard data that this one-time migration tool exists to move. |
| ❌ | 🔴 | ❌ | [Musicshop Converter](modules/musicshopconvert.md) (`musicshopconvert`) | A one-time migration tool that moves pre-5.0 Music Shop data (about 40 separate prefs per player) into the single serialized `allprefs` pref that musicshop 5.x uses. **Not planned:** Only servers with old Music Shop data would ever run this one-time migration. |
| ❌ | 🔴 | ❌ | [Signet Converter](modules/signetconvert.md) (`signetconvert`) | A one-time migration tool for servers upgrading the Signet Series dungeons from a pre-5.0 release. **Not planned:** A one-time migration tool for old installs; a fresh game has nothing to migrate. |
| ❌ | 🔴 | ❌ | [Trading Converter](modules/tradingconvert.md) (`tradingconvert`) | A one-time admin tool that migrates player data from the old Trading module (separate prefs per good) to DaveS's modified Trading 5.x, which stores everything in a single serialized `allprefs` pref. **Not planned:** A one-time migration tool for old installs; a fresh game has nothing to migrate. |
| ❌ | 🟡 | ❌ | [treeguard Converter](modules/treeguardconvert.md) (`treeguardconvert`) | A one-time admin tool that migrates Tree Guard data from versions before 5.0 (separate prefs) to the 5.x format (one serialized `allprefs` pref). **Not planned:** A one-time migration of pre-5.0 Tree Guard data; a Resurrection server has no such data to convert. |

## Darkhorse Game

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Black Jack Game for DarkHorse](modules/game_black_jack.md) (`game_black_jack`) | Adds a simple blackjack game to the old man's table in the Dark Horse Tavern. |
| ✅ | — | 📦 | [Dice Game for DarkHorse](modules/game_dice.md) (`game_dice`) | A simple gambling game with the old man in the Dark Horse Tavern: both sides roll one die up to three times, highest kept roll wins the bet. |
| ✅ | — | 📦 | [Five Sixes Dice Game](modules/game_fivesix.md) (`game_fivesix`) | A jackpot dice game at the Dark Horse Tavern: pay a small fee to roll five dice; five sixes wins the growing jackpot, three or four sixes win a share of it. |
| ✅ | — | 📦 | [Stones Game for DarkHorse](modules/game_stones.md) (`game_stones`) | A gambling game at the Dark Horse Tavern: the old man draws pairs of coloured stones from a bag, and the player bets on whether pairs will match or not. |

## Data Privacy

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Data Privacy Module and Downloader](modules/gdpr.md) (`gdpr`) | A GDPR helper: players can read what personal data the server stores, download a text file of their data, and mark their character as "never restore" before deleting it. Built for Shinobi Legends' database; the export queries tables that a stock install does not have. |

## Der kleine Angler

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Anglernpc](modules/Anglernpc.md) (`Anglernpc`) | A fake "player" NPC, Der kleine Angler ("the little angler"), who is kept permanently online and randomly posts rude or teasing comments in the village chat, often insulting the player who is viewing the page. Part of the German "Der kleine Angler" set (with duell, news and a stones event) and adapted from Lonny Luberts' Violet NPC. **Not planned:** A German insult NPC that always shows as online. |
| ❌ | 🟡 | ❌ | [Duel](modules/duell.md) (`duell`) | A village random event from the German "Der kleine Angler" set: the Angler challenges the player to a duel. The player can fight a mirror-strength opponent, bribe him, or (supposedly) run. Losing halves gold and turns and replaces the player's title with "Fisch". Several bugs, including a PHP 8 crash on defeat. **Not planned:** The game cannot run this village duel, and the module is in German and buggy. |
| ❌ | 🔴 | ❌ | [news](modules/news.md) (`news`) | Part of the German "Der kleine Angler" set: on random village page views it adds a made-up news item about Der kleine Angler to the daily news, often naming (and insulting) the player who triggered it. **Not planned:** It only adds made-up Angler news, in German. |

## Der Platz der Voelker

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [PdV - Apfelschuss](modules/pdvapfelschuss.md) (`pdvapfelschuss`) | A German player-versus-player festival stall for the Platz der Voelker: one player pays to shoot an arrow at an apple on another player's head (or deliberately at the head). **Not planned:** I'm leaving the apple-shooting stall unconverted. |
| ❌ | 🔴 | ❌ | [PdV - Begegnungen](modules/begegnungen.md) (`begegnungen`) | Random flavour encounters ("Begegnungen") on the Platz der Völker, the festival square of the German skills/competition system. **Not planned:** I'm not bringing the Begegnungen encounters across. |
| ❌ | 🔴 | ❌ | [PdV - Der Platz der Völker](modules/wettkampf.md) (`wettkampf`) | German-language "Square of the Peoples": the hub of the Fertigkeiten (skills) system. **Not planned:** I'm not converting this skills hub. |
| ❌ | 🔴 | ❌ | [PdV - Diebstahl](modules/pdvdiebstahl.md) (`pdvdiebstahl`) | German pickpocket system for the Platz der Voelker: a player "goes on a theft tour" and the next eligible player who walks onto the square is either robbed or catches the thief, who is fined from the bank. **Not planned:** I won't be converting the pickpocket system. |
| ❌ | 🔴 | ❌ | [PdV - Erzieherin](modules/pdverzieherin.md) (`pdverzieherin`) | German festival stall where a governess teaches manners: players trade gems for charm points, up to 250 charm. **Not planned:** The governess's stall stays unconverted. |
| ❌ | 🔴 | ❌ | [PdV - Hütchenspieler (Shell Game Hustler)](modules/hspieler.md) (`hspieler`) | A German-language stall for the "Platz der Völker" festival square (wettkampf module): Trajan the shell-game hustler lets players bet gold on finding a pea under one of three cups and hires out henchmen for gems. **Not planned:** I'm leaving Trajan's shell game out of the conversion. |
| ❌ | ⚪ | ❌ | [PdV - Missionar](modules/pdvmissionar.md) (`pdvmissionar`) | German festival stall for the Vanthira race: a "missionary" converts players of other races into Vanthira by killing them, and frees "slaves of Ramius" for gems. **Incompatible:** Converts players to the Vanthira race, which stops their new day; also requires the racevanthira race module. |
| ❌ | 🔴 | ❌ | [PdV - Schmied](modules/pdvschmied.md) (`pdvschmied`) | German festival stall where two travelling smiths permanently improve the player's current weapon or armor once. **Not planned:** I'm not converting the smiths' stall. |
| ❌ | 🔴 | ❌ | [PdV - Spezialhändler, Fertigkeitenitems](modules/fertitemhaendler.md) (`fertitemhaendler`) | An unfinished (version 0.1) trader stall for the Platz der Voelker festival that sells items giving permanent bonuses to the Fertigkeiten skills. **Not planned:** I'm skipping this stall. |
| ❌ | 🔴 | ❌ | [PdV - Tätowierer](modules/pdvtaet.md) (`pdvtaet`) | German festival stall run by the troll Phral: players buy free-text tattoos on 35 body locations, which then show in their bio. **Not planned:** I have no plans to convert the tattoo stall. |

## Diplomacy

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ❌ | [Relations](modules/relations.md) (`relations`) | Flavour text showing diplomatic relations between the Shinobi Legends villages. The village names and relations are hard-coded, so it is only useful on a server with exactly those villages. **Not planned:** Only useful on Shinobi Legends (a Naruto-themed server): the village names and relations it shows are hard-coded. |
| ❌ | 🟡 | ❌ | [Vote](modules/jouninvote.md) (`jouninvote`) | A one-off, hard-coded player poll from a Shinobi Legends story event: Leaf and Wind players vote on how much to pay Rice Field Country for help in a war. **Not planned:** Only useful on Shinobi Legends (a Naruto-themed server): a one-off story poll hard-coded to that server's villages and countries. |
| ❌ | 🟡 | ❌ | [Vote](modules/jouninvote2.md) (`jouninvote2`) | A one-off yes/no poll from a Shinobi Legends story event: Sound players vote on whether to offer mercenary support to Water Country. **Not planned:** This is a one-off story poll for Shinobi Legends (a Naruto-themed server), hard-coded to that server's villages and countries. |
| ❌ | 🟡 | ❌ | [Vote](modules/jouninvote_multiple.md) (`jouninvote_multiple`) | A one-off multiple-choice poll from a Shinobi Legends story event: Mist players vote on which shop to "steal" from Wind Country or which facility to shut down for a month. A copy of `jouninvote` with different text. **Not planned:** It is a copy of `jouninvote`, so it is just as tied to Shinobi Legends (a Naruto-themed server), with a different story poll text. |

## Donation

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Donation Receipt + Thanks](modules/donationreceipt.md) (`donationreceipt`) | Sends an HTML "thank you" e-mail receipt to a PayPal donor. The server name, admin name and e-mail address are hard-coded for Shinobi Legends, so the file must be edited before use. **Not planned:** It is hard-coded for one server. |

## Donator Rewards

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ✅ | [Player Gifting Module](modules/playergifts.md) (`playergifts`) | Gives every player a one-time gift of gems and/or gold with a message at their next new day, e.g. |

## Dragon

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ✅ | [Dragon PowerUp](modules/dragonup.md) (`dragonup`) | Replaces the Green Dragon with one of five named variants that have altered stats. |
| ❌ | 🟢 | ❌ | [Spawn Orochimaru](modules/spawnorochi.md) (`spawnorochi`) | Makes the final boss (the "dragon", Orochimaru on Shinobi Legends) harder for veteran players: from 25 dragon kills he can split off clones during the fight, and very experienced players also face extra enemies. **Not planned:** It gives the dragon a creature AI script that spawns clones in the fight, and Resurrection does not run creature AI scripts or spawn creatures mid-fight. Its texts and reinforcements are also Shinobi Legends ones. |

## Dragon Expansion

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Dragon Egg Library](modules/dlibrary.md) (`dlibrary`) | Part of the Dragon Eggs expansion: a library that shows which town locations are open for dragon-egg research today and a "wall" of the allies players have met. |
| ❌ | 🔴 | ➖ | [Dragon Egg Points](modules/dragoneggpoints.md) (`dragoneggpoints`) | The currency of the Dragon Eggs expansion: players earn a Dragon Egg Point for each egg they destroy (including one per dragon kill) and can spend points at several town locations. |
| ❌ | 🔴 | ❌ | [Dragon Eggs Docks](modules/docks.md) (`docks`) | Part of the Dragon Eggs expansion: a fishing area reached from the forest, with a bait shop, dock fishing, a deep-sea fishing ship with a map, fishing leaderboards and a server-wide record fish. **Not planned:** It is an older, cut-down copy of the docks in `oceanquest`, and the two use the same forest nav, so they cannot run together. |
| ❌ | 🔴 | ➖ | [Dragon Eggs Expansion](modules/dragoneggs.md) (`dragoneggs`) | A large expansion for players past a set number of dragon kills: they get a few "research" turns per day to search up to 25 town locations for dragon eggs. |
| ❌ | 🔴 | ➖ | [Dragon Eggs Jail](modules/djail.md) (`djail`) | Part of the Dragon Eggs expansion: a forest sheriff who may arrest players, a village jail (used only when the separate `jail` module is not installed), and a paid "Deputy" job that protects the player from arrest and gives extra turns. |
| ❌ | 🔴 | ➖ | [Order of the Inner Sanctum](modules/sanctum.md) (`sanctum`) | Part of the Dragon Eggs expansion: an invitation-only club. |
| ❌ | 🔴 | ➖ | [Rumors](modules/rumors.md) (`rumors`) | Part of the Dragon Eggs expansion: while searching for dragon eggs, players pick up "rumors" (quests) that they dispel at a fixed place in town for charm, gems or dragon egg points. |
| ❌ | 🔴 | ➖ | [The Sheldon Gang](modules/sheldon.md) (`sheldon`) | Part of the Dragon Eggs expansion: players can join an outlaw gang in the forest, then use a hideout in one village to chat and go on a daily raid for gold, gems or turns, at the risk of jail, losing gold, or fights with the police and sheriff. |

## Dragon Mods

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Dragon Buffercizer](modules/dragonbuffercizer.md) (`dragonbuffercizer`) | Lets the admin change how the Green Dragon's attack, defense and hit points are calculated, and optionally gives the dragon a fire-breath buff. |

## Dragonkill

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ❌ | [Keep Favor](modules/keepfavor.md) (`keepfavor`) | A tiny module that lets players keep their favor with Ramius (`deathpower`) through a dragon kill instead of having it reset. **Not planned:** The game already decides what a dragon kill keeps, and this is one more switch for the same choice. |
| ❌ | 🟢 | ❌ | [Keep Money](modules/keepgold.md) (`keepgold`) | Lets players keep a percentage of their gold on hand and/or in the bank through a dragon kill. **Not planned:** The game already decides what a dragon kill keeps, and this is one more switch for the same choice. |

## Dragonpoint Spending

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Forest Fight value for dragonpoints](modules/dkspent_ffsvalue.md) (`dkspent_ffsvalue`) | Changes how dragon points buy forest fights: instead of the core "+1 forest fight per point", a forest-fight purchase costs several dragon points (using saved points from the Save Points module). **Not planned:** It changes what a dragon point buys and needs `dkspent_savepoints`, which is not planned. |
| ❌ | 🔴 | ❌ | [Save dragonpoints](modules/dkspent_savepoints.md) (`dkspent_savepoints`) | Adds a "Save Points" option to the dragon-point spending page so players can bank dragon points for later. **Not planned:** Banking dragon points changes how every dragon point module works, and the two modules that use the saved points are not planned either. |
| ❌ | 🔴 | ❌ | [Site points for dragonpoints](modules/dkspent_sitepoints.md) (`dkspent_sitepoints`) | Lets players spend dragon points on donation ("site") points on the new-day dragon-point page. **Not planned:** Turning dragon points into Lodge points would undercut the Lodge's own economy. |

## Dwellings

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Additional Keys](modules/additionalkeys.md) (`additionalkeys`) | An add-on for the Dwellings pack that lets owners buy extra keys for their dwelling at a "Keymaker", raising its key limit. |
| ❌ | 🔴 | ➖ | [Castle Dwellings](modules/dwcastles.md) (`dwcastles`) | Adds castles as an expensive, high-DK dwelling type for the Dwellings system. |
| ❌ | 🔴 | ➖ | [City Property Values](modules/citypropvalue.md) (`citypropvalue`) | Makes dwellings cost more (or less) depending on the city they are built in, through per-city gold and gem multipliers. |
| ❌ | 🔴 | ➖ | [Cityhouse Dwellings](modules/dwcityhouses.md) (`dwcityhouses`) | Adds "cityhouses" as a dwelling type for the Dwellings system. It is only a type definition; all buying, keys, coffers and sleeping are handled by the dwellings module. |
| ❌ | 🔴 | ➖ | [Coffers only for Dwelling Owner](modules/owncof.md) (`owncof`) | Small add-on for the Dwellings system that hides the coffers link inside a dwelling from everyone except its owner. |
| ❌ | 🔴 | ➖ | [Dwelling additionalrooms](modules/additionalrooms.md) (`additionalrooms`) | Adds an "Interior Designer" shop where dwelling owners buy extra rooms (inventory items of class "Rooms"). |
| ❌ | 🔴 | ➖ | [Dwelling Editor](modules/dwellingseditor.md) (`dwellingseditor`) | The superuser editor for the Dwellings system: list, create, edit and delete dwellings, manage their keys, read their commentary and coffer logs, and edit per-dwelling and per-type object prefs from other dwelling modules. |
| ❌ | 🔴 | ➖ | [Dwelling Key Holders](modules/dwkey_holders.md) (`dwkey_holders`) | Adds a "Key Holders" page inside dwellings that lists everyone who currently holds a key. |
| ❌ | 🔴 | ➖ | [Dwelling Open House Policy](modules/dwopenhouse.md) (`dwopenhouse`) | Lets a dwelling owner buy (with donation points) an "open house" policy so that anyone can walk in without a key. |
| ❌ | 🔴 | ➖ | [Dwelling Upkeep](modules/upkeep.md) (`upkeep`) | Makes dwelling owners pay regular maintenance (turns, gold and gems) on their dwellings. |
| ❌ | 🔴 | ➖ | [Dwellings Antiplunder](modules/dwellings_antiplunder.md) (`dwellings_antiplunder`) | Lets a player log out as a night guard at a dwelling's coffers. |
| ❌ | 🔴 | ➖ | [Dwellings Coffer Ban](modules/coffer_ban.md) (`coffer_ban`) | Lets a dwelling owner stop specific key holders from using the dwelling's coffers, with a mailed reason. |
| ❌ | 🔴 | ➖ | [Dwellings Core](modules/dwellings.md) (`dwellings`) | The framework for player housing. **Needs game core changes:** It requires `cityprefs`, which needs the Cities module, and Resurrection does not include Cities. It stays Not Started until the game supports it, and so do the modules that need it. |
| ❌ | 🔴 | ➖ | [Dwellings Cost Copper](modules/dwcostcopper.md) (`dwcostcopper`) | Adds copper from the `metalmine` module as an extra building cost for Dwellings. |
| ❌ | 🔴 | ➖ | [Dwellings Cost Dragon Egg Points](modules/dwellingscostde.md) (`dwellingscostde`) | Lets dwelling types cost Dragon Egg Points (from the Dragon Eggs expansion) in addition to gold and gems. |
| ❌ | 🔴 | ➖ | [Dwellings Cost Iron](modules/dwcostiron.md) (`dwcostiron`) | Adds iron from the `metalmine` module as an extra building cost for Dwellings. |
| ❌ | 🔴 | ➖ | [Dwellings Cost Mithril](modules/dwcostmithril.md) (`dwcostmithril`) | Adds mithril from the `metalmine` module as an extra building cost for Dwellings. |
| ❌ | 🔴 | ➖ | [Dwellings Cost Site Points](modules/dwellingscostsp.md) (`dwellingscostsp`) | Lets dwelling types cost donation (site) points in addition to gold and gems. |
| ❌ | 🔴 | ➖ | [Dwellings Cost Stone](modules/dwcoststone.md) (`dwcoststone`) | Adds stone from the `quarry` module as an extra building cost for Dwellings. |
| ❌ | 🔴 | ➖ | [Dwellings Cost Wood](modules/dwcostwood.md) (`dwcostwood`) | Adds wood from the `lumberyard` module as an extra building cost for Dwellings. |
| ❌ | 🟢 | ➖ | [Dwellings made private](modules/privatedwellings.md) (`privatedwellings`) | Hides commentary areas that belong to dwellings, so chat inside player houses is blocked from general commentary views. |
| ❌ | 🔴 | ➖ | [Dwellings Plunder The Dwelling](modules/dwellings_plunder.md) (`dwellings_plunder`) | Lets players break into other players' dwellings in the same village to steal gold from the coffers. |
| ❌ | 🔴 | ➖ | [Dwellings PvP](modules/dwellings_pvp.md) (`dwellings_pvp`) | Allows player-vs-player attacks on characters sleeping in dwellings, and lets dwelling owners hire guards that make their dwelling immune. |
| ❌ | ⚪ | ❌ | [Faerie Tree Dwellings](modules/faerietrees.md) (`faerietrees`) | A dwelling type for Sixf00t4's Dwellings system: faerie trees that only characters of the Faerie race can establish and enter. **Incompatible:** Only the Faerie race can use it, and that race cannot exist on Resurrection. |
| ❌ | 🔴 | ➖ | [Farmhouse Dwellings](modules/farmhouses.md) (`farmhouses`) | A dwelling type for Sixf00t4's Dwellings system: farmhouses, a mid-priced home with more keys and bigger coffers than the basic types, available from 3 dragon kills. |
| ❌ | 🔴 | ➖ | [Furniture Store](modules/furniture.md) (`furniture`) | A shop in the Dwellings hamlet that sells chairs, tables and beds for player dwellings. |
| ❌ | 🔴 | ➖ | [Itemssystem for Dwellings](modules/dwitems.md) (`dwitems`) | A village shop ("Maeher's Household Supply") selling furnishings for player dwellings. |
| ❌ | 🔴 | ➖ | [Shacks as dwellings](modules/dwshacks.md) (`dwshacks`) | Adds shacks, the cheapest dwelling type, to the Dwellings system. |
| ❌ | 🔴 | ➖ | [User controlled inns as dwellings](modules/dwinns.md) (`dwinns`) | A dwelling type that lets players own and run an inn. |

## EGW Systems

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ❌ | [EGW Stamina System](modules/stamina.md) (`stamina`) | EarthGoneWrong's stamina system, meant to replace forest turns with a stamina pool that fights use up, plus daily fullness and intoxication counters for food and drink modules. Marked beta, and several parts do not work as written. **Not planned:** An unfinished (beta) system to replace forest turns. Its forest check does not stop the fight, and every battle gets a drunkenness debuff until an admin sets a value. Its resurrection penalty and level-up bonus also stay idle without EGW's `afterlife` module and an add-on that fires an `autolevel` hook, neither of which is in this repo. |

## Eliwoods Module

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Die Hoehle (Waldspecial) (The Cave, forest special)](modules/elis_special_hoehle.md) (`elis_special_hoehle`) | German forest special: the player finds a hollow in a rock, which is either a small treasure or a hidden cave with an altar of gold and rings where greed is often fatal. |
| ❌ | 🟡 | ✅ | [Forestfindmount](modules/elis_forestfindmount.md) (`elis_forestfindmount`) | Forest special in which a player without a mount sees a young wild animal (a random entry from the mounts table) and can try to catch it with a rope. |
| ❌ | 🟡 | ❌ | [Kampfspezialisierung - Basismodul (Fighting Specialization - Base Module)](modules/elis_fightspec.md) (`elis_fightspec`) | Framework (German) that makes each player pick a "fighting specialization" (e.g. **Not planned:** German-only, does nothing alone, and has just two styles to offer. |
| ❌ | 🟢 | ✅ | [Seltene Rüstungen (Rare Armours)](modules/elis_rarearmors.md) (`elis_rarearmors`) | On random "rare days" (default 1 in 20), Pegasus's armour shop sells a much stronger set of armors: every item gets defense 16–30 instead of 1–15, at high prices. |
| ❌ | 🟢 | ✅ | [Seltene Waffen (Rare Weapons)](modules/elis_rareweapons.md) (`elis_rareweapons`) | On random "rare days" (default 1 in 20), MightyE's weapon shop sells a much stronger set of weapons: every item gets damage 16–30 instead of 1–15, at high prices. |

## Equipment Modifications

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ✅ | [EquipmentAvailability](modules/availability.md) (`availability`) | Gives the weapon and armor shops a limited, server-wide stock per item level. Buying uses up stock, low stock raises prices for experienced players, and stock is refilled every game day. |

## Equipment Shop

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Equipment Buffs](modules/mysticalshop_buffs.md) (`mysticalshop_buffs`) | Add-on for the Equipment Shop (`mysticalshop`) that lets admins define combat buffs and attach one to each shop item. **Not planned:** Buffs for `mysticalshop`, which is not planned. |
| ❌ | 🔴 | ❌ | [Equipment Shop](modules/mysticalshop.md) (`mysticalshop`) | A large admin-stocked shop selling magical rings, amulets, weapons, armor, cloaks, helmets, gloves, boots and miscellaneous items that permanently change attack, defense, charm, max HP, turns and favor. **Not planned:** A big item shop that adds little. |

## Event

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ❌ | [Death](modules/death.md) (`death`) | A random event that simply kills the player (drinking a strange vial, or a bucket of acid falling on them) with no choice and no way to avoid it. **Not planned:** It kills the player and takes 15 percent of experience, with no choice. |

## Events

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Weekend Events](modules/corona_virus.md) (`corona_virus`) | A "Corona Support" bonus written during the 2020 lockdowns: on certain days players get extra forest fights at new day. The code was meant to rotate five weekend bonuses but, as shipped, only the forest-fight bonus is used, and it runs on weekdays. **Not planned:** It is a copy of `weekend_events` with bigger bonuses, and its rotation is stuck on forest fights. |
| ❌ | 🔴 | ➖ | [Weekend Events](modules/weekend_events.md) (`weekend_events`) | Gives every player a bonus on each new day during weekends (Friday to Sunday, server time). The bonus rotates by which weekend of the month it is: PvP fights, forest fights, gold, an attack buff, or a companion. |

## Exclusive

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [BBCodes](modules/bbcodes.md) (`bbcodes`) | Lets staff and selected players use BBCode tags (bold, underline, overline, italic, strike, blink, links) in commentary. |

## Extraordinary Abilities

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Curse Seals](modules/curse_seal.md) (`curse_seal`) | Orochimaru's Curse Seal for evil characters: a risky procedure at the Vampire Lord grants a seal with two levels of combat power-ups. Level 1 doubles specialty uses; Level 2 doubles attack and defence but permanently erodes max HP. Level 2 is earned by sparring with the Sound Five in a forest event. **Not planned:** This Naruto or Bleach content belongs to a system that is not converted or not planned. |
| ❌ | 🔴 | ❌ | [Seven Star Tattoo](modules/sevenstar.md) (`sevenstar`) | A long quest for good-aligned, experienced players: beat a masked Seven Star Warrior in the forest, earn a mark, and have Petra ink the seven-part tattoo one star at a time (10 gems, max HP and a "Special Ink" item per star). The finished tattoo gives a permanent combat buff and a once-per-day "chakra doubling" fight skill. Built for Shinobi Legends and tied to its versions of alignment, petra, inventory, curse_seal and the specialty system. **Not planned:** It is built for Shinobi Legends and tied to that server's versions of alignment, petra, inventory, curse_seal and the specialty system. |
| ❌ | 🔴 | ❌ | [Susanoo, Gyururu Memorial](modules/susanoo.md) (`susanoo`) | A Shinobi Legends add-on for Uchiha bloodline players: a risky eye transplant (the Eternal Mangekyō Sharingan) offered at the Vampire Lord, then levelled up by sparring with a trainer in the forest. The seal level unlocks the Susanoo forms in `specialtysystem_kekkei_genkai_uchiha` and gives extra daily chakra. **Not planned:** Naruto or Bleach content for a system that is not converted or not planned. |

## FAQ

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ❌ | [FAQ - Add Your Own](modules/faq_addown.md) (`faq_addown`) | Lets the admin add a custom FAQ section and a "Site Rules" page by typing text into the module settings, without editing any files. **Not planned:** It only adds a custom FAQ section and a rules page from text typed into its settings. |

## Fertigkeiten - Wald

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Der Fluss](modules/fluss.md) (`fluss`) | German weather-dependent forest event for the Fertigkeiten skill system ("The River"): a lost player finds a river and can swim (or, in cold weather, walk across the ice) to save time, using a series of swimming skill checks. **Not planned:** I have no plans to convert the river event. |
| ❌ | 🔴 | ❌ | [Die Fallgrube (The Pit Trap)](modules/fallgrube.md) (`fallgrube`) | German forest special for the "Fertigkeiten" (skills) system: the player falls into a concealed pit and must climb out (a Climbing skill check), wait, shout for help or give up. **Not planned:** I'm not converting this pit event. |
| ❌ | 🔴 | ❌ | [Die Jagd (The Hunt)](modules/jagd.md) (`jagd`) | A German-language forest event for the "Fertigkeiten" (skills) system: the player stalks a game animal and shoots it with a bow, using their Bogen (bow) and Schleichen (sneaking) skills. **Not planned:** I'm leaving the hunt unconverted. |
| ❌ | 🔴 | ❌ | [Die Kutsche (The Runaway Coach)](modules/kutsche.md) (`kutsche`) | A German-language forest event for the "Fertigkeiten" skill system: a runaway coach comes down the road. **Not planned:** I'm not converting the runaway coach. |
| ❌ | 🔴 | ❌ | [Pilze, Kräuter und Beeren](modules/pilze.md) (`pilze`) | German skill-based forest event: players find mushrooms, herbs or berries, try to identify them with their cooking/herbalism skill, and either eat them in battle for buffs (or poison) or sell them to the lizard Phsela in the Küchenhaus on the Platz der Voelker. **Not planned:** I'm not converting the mushroom event. |

## Fighting Zones

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Fightingzones by Invitation](modules/invitationzones.md) (`invitationzones`) | Private role-play duel arenas for the Shinobi Legends `fightingzone` module: a player pays gold to book a commentary-based arena against a chosen opponent, with optional spectators, a terrain description and dice rolls. **Not planned:** I'm not bringing the duel arenas over. |

## Forest

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ✅ | [Auto Level Up](modules/autolevel.md) (`autolevel`) | An opt-in player preference that levels the character up automatically after a winning fight once they have enough experience, instead of challenging their master at the training ground. |
| ❌ | 🟡 | ❌ | [Baluski](modules/baluski.md) (`baluski`) | A one-off favour for a single Shinobi Legends player: the account with login "Baluski" or account id 7 gets a forest link that summons the Ninja Merchant event up to 10 times. Not useful on other servers. **Not planned:** A favour for one Shinobi Legends player (login "Baluski" or account 7) that summons that server's Ninja Merchant. |
| ❌ | 🟢 | ❌ | [Bank Ninja](modules/banknin.md) (`banknin`) | Adds a forest nav to deposit all gold on hand into the bank for a percentage fee, a limited number of times per day. **Not planned:** Forest banking that skips the risk of carrying gold. |
| ❌ | 🟡 | ❌ | [Banking Eagle](modules/bankeagle.md) (`bankeagle`) | An "Instant Bank" link in the forest: an eagle carries all the player's gold (and optionally gems) to the bank without returning to the village. **Not planned:** Forest banking skips the trip to the bank, and its gem banking corrupts balances. |
| ❌ | 🔴 | ❌ | [City Themed Creatures](modules/citythemedcreatures.md) (`citythemedcreatures`) | Lets admins tie forest creatures to a city so that, in that city's forest, location-specific monsters replace generic ones. **Not planned:** It only matters with Cities (`cities`), which is not planned because the Villages module replaces it. |
| ❌ | 🟡 | ❌ | [Companion Heal](modules/companionheal.md) (`companionheal`) | Lets players heal their companions at the forest Healer's Hut, using the same pricing formula as the core mercenary camp. **Not planned:** The game's own Healer's Hut already heals companions with the same price formula and texts, so the module would only add a second copy of the same offer. |
| ❌ | 🟡 | ✅ | [Creature Weapon and Armour Drop](modules/creature_weapondrop.md) (`creature_weapondrop`) | Lets admins give individual creatures a named weapon and/or armour that the player may pick up after defeating them. |
| ❌ | 🔴 | ❌ | [Crying Fairy](modules/cryingfairy.md) (`cryingfairy`) | A long, multi-day quest for high-DK players: the fairy Lexa asks the player to gather materials for a magical machine across several other modules' locations, which turns out to be a trap. **Not planned:** It needs eight other modules that are not converted (Materials, Beach, Library and more). |
| ❌ | 🟡 | ❌ | [Der Adlerfelsen](modules/adlerfelsen.md) (`adlerfelsen`) | A German-language forest location, "The Eagle Rock", where players can send all the gold they carry to the bank for a small fee, without going back to town. **Not planned:** It is a near copy of `bankeagle` (send the gold you carry to the bank from the forest), which is not planned either, adding only a flat fee. |
| ❌ | 🟢 | ❌ | [Donator Kills](modules/donatorkills.md) (`donatorkills`) | Gives players donation points for every fight they win. **Not planned:** I have no plans to convert donation points for won fights. |
| ❌ | 🔴 | ➖ | [Door Arena](modules/doorarena.md) (`doorarena`) | A forest gold sink for high-level players: pay a fee to fight a shapeshifter copy of yourself behind one of three doors, winning gems if you survive. |
| ❌ | ⚪ | ❌ | [Dragon AI Script](modules/dragon_aiscript.md) (`dragon_aiscript`) | Lets the admin give the Green Dragon a creature AI script, the same kind of PHP snippet the core supports for normal creatures. **Incompatible:** Resurrection runs no custom creature AI scripts, so a dragon script would break the dragon fight. |
| ❌ | ⚪ | ❌ | [Dragon Any Level](modules/dragonanylevel.md) (`dragonanylevel`) | Lets players seek out the Green Dragon before level 15. **Incompatible:** Resurrection refuses the dragon fight below level 15, so the early link only reaches a refusal. |
| ❌ | 🔴 | ➖ | [Dragon Place](modules/dragonplace.md) (`dragonplace`) | Makes the Green Dragon live in a different forest each day (per player), so level 15 players have to find the right village's forest. **Not started:** It needs a rewrite to work with the bundled Villages module. |
| ❌ | 🔴 | ❌ | [Elite Forest](modules/eliteforest.md) (`eliteforest`) | A separate high-level forest ("Elite Forest Arena") with a daily fight limit, built as a copy of core `forest.php`. As shipped it offers two boss fights against the Kyuubi (Nine-Tailed Fox) and logs every result to a table. **Not planned:** Naruto or Bleach content for a system that is not converted or not planned. |
| ❌ | 🔴 | ❌ | [Ero Sennin - Rasengan Extension](modules/erosennin_rasengan.md) (`erosennin_rasengan`) | Extends the Ero Sennin (Jiraiya) forest encounter with a three-stage training quest that teaches the Rasengan jutsu from the Shinobi Legends specialty system. Naruto-themed, with comic and mildly suggestive text. **Not planned:** Naruto or Bleach content for a system that is not converted or not planned. |
| ❌ | 🟢 | ❌ | [Flawless Enemy Boost](modules/flawlessboost.md) (`flawlessboost`) | Makes forest enemies stronger the more flawless (no damage taken) fights a player wins in a row, to slow down "perfect fight" farming. **Not planned:** A small tweak to the flawless-fight streak, not worth a module of its own. |
| ❌ | 🟢 | ❌ | [Flawless Enemy Boost (forest_scaling)](modules/forest_scaling.md) (`forest_scaling`) | Meant to weaken forest creatures for players with very high dragon kill counts (1000+). As shipped it does nothing, because the hook it needs is never registered. Its display name is copied from `flawlessboost`. **Not planned:** Unfinished: it never registers the hook it needs, so it does nothing. |
| ❌ | 🟢 | ❌ | [Flawless Enemy Pause](modules/flawlesspause.md) (`flawlesspause`) | Denies the "perfect fight" bonus forest turn after a streak of 3–5 flawless victories, so players cannot chain extra turns indefinitely. **Not planned:** A small tweak to the flawless-fight streak, not worth a module of its own. |
| ❌ | 🔴 | ❌ | [Flawless Fight Cap](modules/flawlesscap.md) (`flawlesscap`) | Limits how many flawless forest fight rewards (the extra turn for taking no damage) a player can earn per day. **Not planned:** A small tweak to the flawless-fight rewards, not worth a module of its own. |
| ❌ | 🟡 | ❌ | [Forest Banking Vulture](modules/forestbankvulture.md) (`forestbankvulture`) | A secret, keyboard-only shortcut in the forest (a port of the banking vulture from LoRD): pressing "B" in the forest deposits all gold on hand into the bank. **Not planned:** A secret key that skips the trip to the bank. |
| ❌ | 🔴 | ❌ | [Forest Nav for Golinda](modules/golinda_eznav.md) (`golinda_eznav`) | Convenience add-on for the core Golinda healer: once a player has paid Golinda for the day, the forest's normal healer link is replaced by a direct "Visit Golinda" link. **Not planned:** I'm not converting this add-on either. |
| ❌ | 🟡 | ✅ | [Forest Special Ops(=call events)](modules/forest_ops.md) (`forest_ops`) | Gives players a daily "Special Mission" link in the forest that starts a chosen forest special event directly instead of waiting for it to come up at random. |
| ❌ | 🔴 | ❌ | [Forst Modification inspired by XChrisX](modules/forestmod.md) (`forestmod`) | Convenience navs in the forest: a "Complete Healing" link that heals without visiting the healer, and "till the end" search links that fight a forest creature automatically to the finish. **Not planned:** The 1.1.0 version of `forestmod_new`, the same author's forest navs for 1.1.1 and later. |
| ❌ | 🟡 | ✅ | [Forst Modification inspired by XChrisX for 1.1.1 DP Version](modules/forestmod_new.md) (`forestmod_new`) | 1.1.1+ version of forestmod: adds a "Complete Healing" link in the forest and "till the end" search links that use core forest.php's own `auto=full` support. |
| ✅ | — | 📦 | [Gnomish Outhouse](modules/outhouse.md) (`outhouse`) | A joke forest location with a paid and a free toilet. |
| ❌ | 🟢 | ❌ | [Healer removes bad buffs](modules/healer_buffremoval.md) (`healer_buffremoval`) | Lets the healer's hut remove listed harmful buffs (poisons and similar) for gold. The admin lists which buff names count as "bad". **Not planned:** I'm leaving this one unconverted. |
| ❌ | 🟡 | ❌ | [Instant Banking](modules/instabank.md) (`instabank`) | Adds "Eagle Banking" links to the forest so players can deposit gold into the bank without walking back to the village. **Not planned:** The older version of `bankeagle`, and neither is planned. |
| ❌ | 🔴 | ❌ | [Isolde Banking](modules/isoldebanking.md) (`isoldebanking`) | A forest nav to call Isolde, an Elwetritsche (a Palatinate folklore bird), who carries all the player's gold to the bank, with a small chance of mishaps. **Not planned:** Forest banking by bird, skipping the trip to the bank. |
| ❌ | 🟢 | ✅ | [Item Drop Module](modules/itemdrop.md) (`itemdrop`) | Creatures killed by veteran players occasionally drop a rare weapon or armour that replaces the player's current one. |
| ❌ | 🟡 | ❌ | [Jutsu-using forest creatures](modules/jutsucreatures.md) (`jutsucreatures`) | Lets specific named forest creatures use a Naruto jutsu against the player. Each supported creature has a small PHP file in `modules/jutsucreatures/` named after it; the jutsu is applied as a buff at the start of the fight. **Not planned:** Only useful on Shinobi Legends (a Naruto-themed server): each of its files gives a Naruto-character creature that character's jutsu. |
| ❌ | 🟡 | ✅ | [Keep Track of Monster Kills](modules/monsterkills.md) (`monsterkills`) | Counts each player's forest monster kills and adds a "Most Monster Kills" Hall of Fame page. |
| ❌ | 🟡 | ✅ | [Mini Bosses](modules/miniboss.md) (`miniboss`) | Once per dragon kill, players reaching a set level must defeat a "mini boss" before they can keep training or fight the Green Dragon. |
| ❌ | 🟢 | ❌ | [Mount Summoning](modules/mountsummon.md) (`mountsummon`) | Lets players switch their mount's combat buff off and on for free at the healer, for those who want to fight without their mount's help. **Not planned:** A free toggle that few players would want. |
| ❌ | 🔴 | ➖ | [Ocean Quest](modules/oceanquest.md) (`oceanquest`) | A large quest area reached from the forest: the Docks, with fishing, a pub, a trade store and ships. |
| ❌ | 🔴 | ➖ | [Penguin Overlord](modules/penguin.md) (`penguin`) | A once-per-dragon-kill forest boss: the player visits a penguin city and fights the radioactive Penguin Overlord, whose stats scale from the player's own. |
| ❌ | 🟢 | ✅ | [Poveas's Pheasant Hunt](modules/poveas.md) (`poveas`) | A forest side activity: buy a hunting dog, a bow and arrows, then spend a few daily hunting turns for small random rewards (gold, experience, favor, stats, gems) or minor penalties. |
| ❌ | 🔴 | ❌ | [Tattoo Removal](modules/tattoo_b_gone.md) (`tattoo_b_gone`) | Lets players pay gems at the healer to have one of their Petra tattoos removed, at the cost of some charm and a healing period before the next removal. This copy is the Shinobi Legends version (the healer is "Sakura"). **Not planned:** It builds on the tattoos from Petra's parlour, and Petra is not planned either. |
| ❌ | 🟡 | ➖ | [The Desert](modules/desert.md) (`desert`) | Turns the forest of one chosen city into a desert: new description, desert-only creatures, an experience bonus and no forest special events there. |
| ❌ | 🔴 | ➖ | [Witch Hut](modules/witchhut.md) (`witchhut`) | German-language forest shop ("Das Hexenhaus") where a witch sells extra forest fights, a guaranteed forest special, a random potion, and gem-priced resets of once-per-day actions (master challenge, dragon search, flirting, outhouse, bard, lottery). |

## Forest Events

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ✅ | [Alien Encounter](modules/alienencounter.md) (`alienencounter`) | A comic forest event: two small green aliens beam down. |
| ❌ | 🔴 | ➖ | [Hidden Chest](modules/hiddenchest.md) (`hiddenchest`) | A forest event that gives the player a private chest in the woods for storing gold and gems that survives dragon kills (with a chance to forget it). |

## Forest Specials

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ✅ | [12 year olds beat up players](modules/kids.md) (`kids`) | A forest event that punishes veteran players: once a player has `dks` dragon kills, a gang of 12-year-olds with bats takes away some permanent max hitpoints. |
| ❌ | 🟡 | ✅ | [Adventures of 2 Warriors](modules/twowarriors.md) (`twowarriors`) | A joke forest event about two named warriors (by default the author's friends Lykidy and Nightsflame). |
| ❌ | 🔴 | ❌ | [Alignment Events](modules/alignmentevents.md) (`alignmentevents`) | A once-a-day forest event that presents one of 12 small moral choices (spiders, a sinking boat, a lion with a thorn, Red Riding Hood, Hansel and Gretel…). **Not planned:** Twelve small forest choices that add little. |
| ❌ | 🟡 | ✅ | [Altar](modules/altar.md) (`altar`) | A forest event with an altar holding six items. |
| ❌ | 🟢 | ❌ | [Alter Mann im Wald](modules/strangeoldman.md) (`strangeoldman`) | A German-language version of the core "old man in the forest" event: a strange old man hits the player with a stick (charm up or down) or asks to be walked back to the village for a reward. **Not planned:** A one-screen event with one small effect and no real choice. |
| ❌ | 🟢 | ❌ | [Annoying Kid](modules/annoyingkid.md) (`annoyingkid`) | A one-page joke event in the forest and on travel: a warrior shoves a whining kid, and the player either picks up a dropped gem or is knocked into a ditch. **Not planned:** A one-screen event with one small effect and no real choice. |
| ❌ | 🔴 | ➖ | [Anti-Acronymist Movement](modules/antiacronym.md) (`antiacronym`) | A humorous forest event: a mob of scholars is about to launch a chat-speak (or leet-speak) user into the sky on a giant firework. |
| ❌ | 🔴 | ❌ | [Aris Stones](modules/stones.md) (`stones`) | A forest event at "Aris' Spring" where players can win one of 20 unique magic stones; each stone gives its owner a daily new-day effect (mostly good, one cursed). **Not planned:** An older version of `aris_stones`, MarcTheSlayer's rewrite of the same Magic Stones with settings, a Hall of Fame and bug fixes. |
| ❌ | 🔴 | ❌ | [Aris Stones HoF](modules/stones_hof.md) (`stones_hof`) | A Hall of Fame page listing the 20 "Aris' Stones" and which player currently owns each one. **Not planned:** It is not planned as a conversion, because a clean-room rewrite replaces it. Replaced by [The Rune Stones](modules/runestones.md) (`runestones`), a new module with the same idea: twenty unique stones found at a spring, each held by one player at a time. |
| ❌ | 🔴 | ❌ | [Aris' Stones](modules/aris_stones.md) (`aris_stones`) | Twenty unique magic stones found at a forest/travel spring, each owned by one player at a time and giving a bonus every new day (one is cursed). **Not planned:** It is not planned as a conversion, because a clean-room rewrite replaces it. Replaced by [The Rune Stones](modules/runestones.md) (`runestones`), a new module with the same idea: twenty unique stones found at a spring, each held by one player at a time. |
| ❌ | — | ✨ | [The Rune Stones](modules/runestones.md) (`runestones`) | A new forest and travel special that takes its idea from Aris' Stones and its Hall of Fame add-on above: twenty unique rune stones lie in a spring, each held by one player at a time and giving its holder a small gift on every new day, two of them cursed, with a Hall of Fame page that lists the stones and their holders. |
| ❌ | 🔴 | ➖ | [Assassins](modules/assassins.md) (`assassins`) | A forest event with a wandering ninja who will, for gold and gems, hunt down another player. Marked players are attacked by the ninja on their next encounter and receive the buyer's note. Contains a serious price-tampering and SQL injection problem. |
| ❌ | 🔴 | ❌ | [Bankai](modules/bankai.md) (`bankai`) | A one-time flavour forest event: a Bleach-style swordsman shouts the player's name and "Ban Kai!", and the player wakes up thinking it was a dream. Almost no game effect. **Not planned:** A one-time shout with almost no effect. |
| ❌ | 🟢 | ✅ | [Battered Shrine](modules/batteredshrine.md) (`batteredshrine`) | A forest event where a knight at a dragon-ravaged shrine asks for a gem; in return a squire archer accompanies the player for a number of combat rounds. |
| ❌ | 🟢 | ❌ | [Bee Hive](modules/beehive.md) (`beehive`) | A one-page forest event: the player breaks open an old bee hive and either gains or loses 2 forest fights. **Not planned:** A one-page forest event that only gives or takes 2 forest fights. |
| ❌ | 🔴 | ➖ | [Bellerophontes' Turm](modules/bellerophontes.md) (`bellerophontes`) | A long German-language forest event: the player tries to reach the tower of the Greek hero Bellerophon and then chooses how to approach it. |
| ❌ | 🔴 | ❌ | [Bijuu Hunters](modules/bijuuhunters.md) (`bijuuhunters`) | A Naruto-themed forest event where the Akatsuki pair Kakuzu and Hidan hunt players who have a tailed-beast (Bijuu) mount or a large bounty. Losing as a Bijuu holder seals the mount's power for several days. **Not planned:** Naruto or Bleach content for a system that is not converted or not planned. |
| ❌ | 🔴 | ➖ | [Black Unicorn](modules/blunicorn.md) (`blunicorn`) | A forest event where the player must fight a Black Unicorn and can try to capture it as a mount. |
| ❌ | 🟢 | ✅ | [Bluff Fight](modules/blufffight.md) (`blufffight`) | A forest event where a man in a Green Dragon costume guards a cave of treasure. |
| ❌ | 🟢 | ✅ | [Bluspring's Encounter](modules/bluspring.md) (`bluspring`) | A forest event for players who already challenged their master today: beat Bluspring at a small contest and you may challenge your master again. |
| ❌ | 🟢 | ❌ | [bobcat](modules/bobcat.md) (`bobcat`) | A one-line event: a bobcat stalks the player, who drops a gem while running away. **Not planned:** A one-screen event with one small effect and no real choice. |
| ❌ | 🔴 | ➖ | [Book of Death](modules/bookofdeath.md) (`bookofdeath`) | A gamble event in the forest and on travel: a skin-bound "Book of Death" that either kills the reader outright or, after costing forest fights, grants a reward. With the alignment module, reading it makes you more evil and trying to burn it makes you more good (and dead). |
| ❌ | 🟢 | ❌ | [Brambles](modules/brambles.md) (`brambles`) | A short, purely negative forest event: the player stumbles into a bramble patch and loses half their hitpoints and a tenth of their forest fights. **Not planned:** A one-page forest event that only takes hitpoints and a forest fight. |
| ❌ | 🔴 | ➖ | [Bridge of Death](modules/bridge.md) (`bridge`) | A Monty Python and the Holy Grail spoof: the bridgekeeper asks three questions. |
| ❌ | 🟡 | ✅ | [Brothers in Arms](modules/brother.md) (`brother`) | Forest event where an old wandering warrior challenges the player to chess. |
| ❌ | 🟢 | ✅ | [Bubble](modules/bubble.md) (`bubble`) | A mostly harmful forest event based on the "bubbles of evil" from the Wheel of Time books. |
| ❌ | 🟢 | ❌ | [Butter Cup](modules/buttercup.md) (`buttercup`) | A tiny forest event: the player naps among flowers and either heals 5 hitpoints or loses a forest fight. **Not planned:** A tiny forest event that only heals 5 hitpoints or takes a forest fight. |
| ❌ | 🔴 | ➖ | [Cave of Mystery](modules/mysterycave.md) (`mysterycave`) | A once-per-day forest event where the player can enter a cave and get one of ten random outcomes, from a free new day or gems to losing all gold and turns. |
| ❌ | 🔴 | ❌ | [Chipmunk Boos](modules/chipmunk_boss.md) (`chipmunk_boss`) | A boss fight add-on for the `chipmunks` module: follow a gold-stealing chipmunk to its hoard and fight the Giant Chipmunk Boss, whose AI gets angrier and acts more often as the fight goes on. Also shows a "most gold lost to chipmunks" list in the village and on the login page. **Not planned:** It is a boss for the `chipmunks` joke event, and that event is not planned either. |
| ❌ | 🟢 | ❌ | [Chipmunks](modules/chipmunks.md) (`chipmunks`) | A one-screen joke event in which a chipmunk steals a small amount of gold from the player. The closing text ("Lirpa Loof", April Fool backwards) suggests it was meant to be switched on for April 1st. **Not planned:** The event fits on one screen, has one small effect and gives the player no real choice. |
| ❌ | 🟢 | ✅ | [Coin Flip](modules/coinflip.md) (`coinflip`) | A forest event where a dwarf offers a coin-flip bet for a fixed amount of gold. |
| ❌ | 🟢 | ❌ | [Confront](modules/confront.md) (`confront`) | A short joke encounter with MightyE (the LotGD author) who either ties the player to a tree, costing turns, or wanders off, sometimes handing over a turn. **Not planned:** It is a single screen with one small effect and no real choice for the player. |
| ❌ | 🟢 | ✅ | [Cora im Wald (Cora in the Forest)](modules/cora.md) (`cora`) | A German-language joke forest event: the player finds Cora (a ranting woman, name configurable) stuck in a tree and can help her, taunt her, fight her or walk away. |
| ✅ | — | 📦 | [Crazy Audrey's Petting Zoo](modules/crazyaudrey.md) (`crazyaudrey`) | A forest special and occasional village visitor: Crazy Audrey and her baskets of kittens (the animal is configurable). |
| ❌ | 🟢 | ✅ | [Critter](modules/critter.md) (`critter`) | A short forest event where a shifting, many-coloured "Wolf" either ignores the player, or knocks them out and trades experience for a hit-point boost and gems. |
| ❌ | 🟢 | ✅ | [Damsel In Distress](modules/distress.md) (`distress`) | Simple forest special. |
| ✅ | — | 📦 | [Dark Horse Tavern](modules/darkhorse.md) (`darkhorse`) | Core forest/travel special: a hidden tavern in the mist with a bartender who sells information on other players, a commentary area, and an old man who hosts gambling mini-games supplied by other modules. |
| ❌ | 🔴 | ➖ | [Dark Sorceress](modules/darksorceress.md) (`darksorceress`) | A forest event with a "helpless" young sorceress whose reaction depends on the player's choice and alignment. |
| ❌ | 🔴 | ➖ | [Das kleine Wesen im Wald (The Little Creature in the Forest)](modules/kleineswesen.md) (`kleineswesen`) | A German-language forest event: the player finds a fingernail-sized creature that looks like a known character, the last player (or NPC) who was shrunk. |
| ❌ | 🟢 | ✅ | [DaVinci the Painter](modules/davinci.md) (`davinci`) | A small forest event: a painter offers gold, based on the player's charm, in exchange for sitting for a portrait, which costs a few forest fights. |
| ❌ | 🟢 | ❌ | [Dead Warrior](modules/deadwarrior.md) (`deadwarrior`) | A one-screen forest event: the player trips over a dead warrior and finds a pouch of gold. **Not planned:** The forest event fits on one screen and only gives a pouch of gold. |
| ❌ | 🔴 | ➖ | [Deck of Many Things](modules/deckofmanythings.md) (`deckofmanythings`) | A once-per-day forest event with an old gypsy who, for a price, lets the player draw one of 20 tarot-style cards (inspired by the D&D artifact and NetHack). |
| ❌ | 🟡 | ❌ | [Deedee's Rich Ogre](modules/richogre.md) (`richogre`) | A forest event where the player can follow a careless ogre: either pick up gold he drops or have gold taken by him. **Not planned:** The same event as `dpr` moved to the forest, where it never appears on servers with more than one village. |
| ❌ | 🔴 | ➖ | [Der Fremde (The Stranger)](modules/derfremde.md) (`derfremde`) | A German-language forest event in which a hooded stranger (Ramius in disguise) confronts the player. |
| ❌ | 🟢 | ✅ | [Doom and Gloom](modules/doomgloom.md) (`doomgloom`) | A Ramius-themed forest special: on a grey road a ghostly carriage approaches, and the player can pray, wait, or run. |
| ❌ | 🔴 | ➖ | [Doppleganger](modules/doppleganger.md) (`doppleganger`) | A forest special that honours experienced players: a shapeshifter takes the name, weapon and armour of a random qualifying player and duels whoever meets it, shouting that player's staff-approved battle cries. |
| ❌ | 🔴 | ➖ | [Dragon Queen](modules/dragonqueen.md) (`dragonqueen`) | A multi-step forest event in which the player explores a cavern looking for the Dragon Queen. |
| ❌ | ⚪ | ❌ | [Dragon Reject](modules/dragonreject.md) (`dragonreject`) | A forest event that gives the player a short-sighted "Dragon Reject" companion, which adds a limited-use special attack to the fight menu. **Incompatible:** Its purpose is a fight-menu special attack; core fights never show or accept module abilities. |
| ❌ | 🟢 | ❌ | [Dragon Tracks](modules/dragontracks.md) (`dragontracks`) | A one-screen flavour event: the player finds fresh dragon tracks in the forest and fails to follow them. **Not planned:** It is only flavour or a joke, with no gameplay. |
| ❌ | 🟡 | ✅ | [Drowning Villager](modules/drowning.md) (`drowning`) | A forest event where the player can rescue or ignore a drowning villager. |
| ❌ | 🟡 | ✅ | [Druid](modules/druid.md) (`druid`) | Forest special where an old druid offers a bowl of broth. |
| ❌ | 🟡 | ✅ | [Duel of Honor](modules/duelofhonor.md) (`duelofhonor`) | A forest event where an offended young nobleman challenges the player to a duel. |
| ❌ | 🟡 | ❌ | [Dwarf Pak](modules/dwarfpak.md) (`dwarfpak`) | Seven small forest events about dwarves (or whoever `nameset` names), shown in a fixed rotation. **Not planned:** It has seven small forest events about dwarves in a fixed rotation, with little gameplay. |
| ❌ | 🔴 | ➖ | [Dwarven Fight](modules/dwarvenfight.md) (`dwarvenfight`) | A forest event around a dwarven patrol. |
| ❌ | 🟢 | ✅ | [Ear Scoop](modules/earscoop.md) (`earscoop`) | A forest special based on a Chinese fairy tale: a poor old woman offers to sell her silver ear scoop for 10 gems. |
| ❌ | 🟢 | ✅ | [Elessas Waterfall](modules/elessasfall.md) (`elessasfall`) | A gender-sensitive forest special where the player comes across an elven maiden bathing at a waterfall and can watch, talk to her (male characters) or provoke her (female characters). |
| ❌ | 🟢 | ✅ | [Ent Grove](modules/entwoods.md) (`entwoods`) | Forest special modelled on Sneakabout's Troll Bridge: the player finds a "No Trespassing" stone in an ancient grove and may cross, meeting a hostile Ent who can be talked down, tricked, fled from or fought. |
| ❌ | 🟡 | ❌ | [Ero Sennin - The Perverted Hermit](modules/erosennin.md) (`erosennin`) | A Naruto-themed forest special: the player finds an old hermit (Jiraiya/"Ero-Sennin") peeping into a bath house and can join him, scold him (and fight his summoned frogs), or walk away. **Not planned:** Only useful on Shinobi Legends (a Naruto-themed server): a Naruto forest event with that series' characters (Jiraiya and his toad summons). |
| ❌ | 🟡 | ❌ | [Exhausted Traveller](modules/extrav.md) (`extrav`) | Forest and travel special: a traveller offers to swap his blanket-covered mount for yours, sight unseen. **Not planned:** It is not planned as a conversion, because a clean-room rewrite replaces it. Replaced by [The Mount Swap](modules/mountswap.md) (`mountswap`), a new module with the same idea: a stranger offers to swap a blanket-covered mount for the player's own, with the mounts he may offer chosen in the Mount Editor. |
| ❌ | — | ✨ | [The Mount Swap](modules/mountswap.md) (`mountswap`) | A new forest and travel special that takes its idea from the Exhausted Traveller above: a weary stranger leading a mount hidden under a blanket offers to swap it for the player's own, sight unseen, with no gold or gems changing hands. The mounts he may offer are the ones the staff flag in the Mount Editor. |
| ❌ | 🟢 | ❌ | [Fallen Samurai](modules/fallensam.md) (`fallensam`) | Tiny forest special: the player finds a dead samurai and takes the gold in his pouch. **Not planned:** It is not planned as a conversion, because a clean-room rewrite replaces it. Replaced by [The Ronin's Oath](modules/roninoath.md) (`roninoath`), a new quest on Quest Hall that starts from a dead swordsman in the forest and lets the player bury him, win back his sword and choose what to do with it. |
| ❌ | 🟢 | ❌ | [Fallen Samurai II](modules/fallensam2.md) (`fallensam2`) | Variant of Fallen Samurai where the player also reads the samurai's journal. **Not planned:** It is not planned as a conversion, because a clean-room rewrite replaces it. Replaced by [The Ronin's Oath](modules/roninoath.md) (`roninoath`), which also takes the place of Fallen Samurai and gives its reward at the end of a quest. |
| ❌ | 🟡 | ✅ | [Ferryman](modules/ferryman.md) (`ferryman`) | Forest special where a hooded ferryman offers to take the player across a river. |
| ❌ | 🟢 | ❌ | [Fight vs Dosetsu](modules/dosetsu.md) (`dosetsu`) | An unfinished German forest special template: the sword master Dosetsu can be listened to (experience) or fought. **Not planned:** It is a forest event template in German that was never completed. |
| ❌ | 🟢 | ❌ | [Find Donation Points](modules/finddp.md) (`finddp`) | A one-screen forest/travel event in which the player simply finds donation (Lodge) points. **Not planned:** This event isn't on my conversion list. |
| ✅ | — | 📦 | [Find Gems](modules/findgem.md) (`findgem`) | Simplest possible special event: the player finds one gem. |
| ❌ | 🟢 | ✅ | [Find Gems II](modules/findgem2.md) (`findgem2`) | Replacement for the core Find Gem forest event: the player finds one gem, with one of ten random flavour texts instead of one. |
| ✅ | — | 📦 | [Find Gold](modules/findgold.md) (`findgold`) | Simple special event: the player finds some gold, scaled by level. |
| ❌ | 🟢 | ✅ | [Find Gold II](modules/findgold2.md) (`findgold2`) | Replacement for the core Find Gold forest event: the player finds level-scaled gold, with one of ten random flavour texts. |
| ❌ | 🟢 | ✅ | [Find Gold III](modules/findgold3.md) (`findgold3`) | An additional (not replacement) find-gold forest event with twelve flavour texts, mostly small rewards for helping someone. |
| ❌ | 🟢 | ❌ | [Find Lodge Points](modules/findlp.md) (`findlp`) | Forest/travel event in which the player finds a coupon worth Lodge (donation) points. **Not planned:** I'm leaving it unconverted. |
| ❌ | 🟢 | ✅ | [Find Potion](modules/findpotion.md) (`findpotion`) | A forest/travel event where the player trips over a small bottle and can drink it: either a charm boost or the loss of half their hitpoints. |
| ❌ | 🟡 | ❌ | [Find Ring](modules/findring.md) (`findring`) | Small special event: the player finds a pearl ring and can put it on for a chance at +1 charm or a small HP loss. **Not planned:** It is the converted `findpotion` with a ring instead of a potion, using the same event and odds, so `findpotion` is all that's needed. |
| ❌ | 🟢 | ✅ | [Find Vial](modules/findvial.md) (`findvial`) | A forest/travel event with a glowing bottle by the roadside and five choices, with small random rewards and penalties, some depending on the player's race. |
| ❌ | 🔴 | ❌ | [Find Weenie Tots](modules/findweenietots.md) (`findweenietots`) | A joke reskin of Find Gold: the player stumbles on "Al's" hidden stash of Weenie Tots and Al pays them to go away. **Not planned:** A joke reskin of Find Gold, which the game already has. |
| ❌ | 🟡 | ✅ | [Foil Wench Part 2](modules/foilwench2.md) (`foilwench2`) | A variant of the core Foilwench forest event: for one gem, Foilwench refreshes the player's specialty uses for the day (instead of raising the specialty level). |
| ❌ | 🟡 | ✅ | [Foil Wench Part 3](modules/foilwench3.md) (`foilwench3`) | A Foilwench variant where she hits the player with a giant "wand": the player's specialty level goes up by one but hitpoints drop to 1. |
| ✅ | — | 📦 | [Foilwench](modules/foilwench.md) (`foilwench`) | Classic forest special: an old woman offers to teach the player's specialty in exchange for a gem. |
| ✅ | — | 📦 | [Forest Fairy](modules/fairy.md) (`fairy`) | Classic forest special: a fairy asks for a gem. |
| ❌ | 🟢 | ❌ | [Forest Fire](modules/forestfire.md) (`forestfire`) | A one-screen forest event: the forest is on fire and the player loses a forest fight while running away. **Not planned:** A one-screen forest event that only takes a forest fight. |
| ❌ | 🟡 | ✅ | [Forest Fool](modules/forestfool.md) (`forestfool`) | A silly forest event: a random other player "jumps out of the bushes" and hits the player in the face with a pie, wet trout or similar, and it is reported in the news. |
| ❌ | 🟢 | ❌ | [Forest Goat](modules/goat.md) (`goat`) | One-screen forest event: after a nap in an abandoned house, a goat follows the player around for 40 combat rounds. **Not planned:** Only flavour or a joke, with no gameplay. |
| ❌ | 🔴 | ❌ | [Forest Special - Draw Item](modules/forest_special_drawitem.md) (`forest_special_drawitem`) | On some days a magic deck of cards appears in the forest and lets the player draw a random inventory item, with weighted Common/Uncommon/Rare item categories. The author line says it was AI-generated, and as shipped the draw itself fails on a normal install (see Notes). **Not planned:** Only matters with the Inventory system (`inventory`), which is not converted. |
| ❌ | 🟡 | ✅ | [Forest Spook](modules/forestspook.md) (`forestspook`) | A light-hearted forest event: a ghost approaches and the player can yell "Boo!" at it or run away. |
| ❌ | 🟢 | ❌ | [Forest Turn win/lose](modules/forestturn.md) (`forestturn`) | Simple forest event that randomly gives or takes one forest fight. **Not planned:** A forest event that only gives or takes one forest fight. |
| ❌ | 🟢 | ❌ | [Found Snake](modules/foundsnake.md) (`foundsnake`) | A one-screen forest event: the player startles a snake and is bitten, losing a percentage of current hitpoints. **Not planned:** A one-screen forest event that only takes a percentage of hitpoints. |
| ❌ | 🟡 | ❌ | [Four Sword](modules/foursword.md) (`foursword`) | Meant as a forest/travel event where the player pulls a cursed sword from a pedestal and splits into four: three coloured copies join as fighting companions. **Not planned:** It does not compile on PHP 7 or later, and it gives three full-strength companions with no daily limit. |
| ❌ | 🟢 | ✅ | [Fruit Tree](modules/fruittree.md) (`fruittree`) | A one-screen forest event: the player eats fruit from a tree and either picks up two mildly annoying fly buffs or regains some hitpoints. |
| ❌ | 🔴 | ❌ | [Fuujin & Raijin](modules/fuujinraijin.md) (`fuujinraijin`) | A Naruto-themed rework of the core Tattoo Monster event: the food-obsessed brothers Fuujin and Raijin ambush the player. The player can flee, bribe them with food from the inventory, or fight both at once; tattoos from Petra make the fight easier. **Not planned:** Naruto or Bleach content for a system that is not converted or not planned. |
| ❌ | 🟢 | ❌ | [Geisha Girls](modules/geisha.md) (`geisha`) | One-screen forest event: the player chases off a bandit and receives a gold reward. **Not planned:** A one-screen event with one small effect and no real choice. |
| ❌ | 🟢 | ✅ | [Geisha Wagon](modules/geishawagon.md) (`geishawagon`) | A forest event with mildly adult-themed text: a wagon of Geisha offers "service" for a gem. |
| ❌ | 🟢 | ✅ | [Gem Giant](modules/gemgiant.md) (`gemgiant`) | A forest event where a giant mugs the player, taking a percentage of their gems (and optionally gold) and some turns. |
| ❌ | 🔴 | ➖ | [Gem's Gnome](modules/gnomogemme.md) (`gnomogemme`) | A forest gambling event: a gnome with a bag of gems lets the player pay gems to guess dice rolls on dice with an increasing number of faces. |
| ❌ | 🟡 | ❌ | [Get even with the old man](modules/gewtom.md) (`gewtom`) | A forest event tied to the Dark Horse Tavern's dice game: players who have gambled may catch the old man with cheating gear and beat him to recover part of their dice losses, or wrongly accuse him and be shut out of his games for the day. **Not planned:** I'm not planning to convert this event. |
| ❌ | 🟡 | ❌ | [Get Flu](modules/getflu.md) (`getflu`) | A contagious illness: players can catch the flu in the forest or while travelling, which gives a small attack/defence penalty for several game days. **Not planned:** An illness that only takes a few percent off attack and defence. |
| ❌ | 🟢 | ❌ | [Getting Lost](modules/gotlost.md) (`gotlost`) | One-line forest event: the player gets lost and loses one forest turn. **Not planned:** A one-line forest event that only takes a forest fight. |
| ✅ | — | 📦 | [Glowing Stream](modules/glowingstream.md) (`glowingstream`) | A classic forest/travel special event: drink from a magic stream for a random reward or a chance of death. |
| ❌ | 🟢 | ✅ | [Goblin Chest](modules/goblinchest.md) (`goblinchest`) | Forest event: two goblins argue over a chest. |
| ✅ | — | 📦 | [Gold Mine](modules/goldmine.md) (`goldmine`) | Forest special event where the player can spend a forest fight digging in an abandoned mine for gold and gems, with a small chance of a deadly cave-in. |
| ❌ | 🟢 | ❌ | [Goose Walk](modules/goosewalk.md) (`goosewalk`) | One-line forest event: wading through a flock of geese, the player finds some gold. **Not planned:** A one-screen event with one small effect and no real choice. |
| ❌ | 🟢 | ❌ | [Gopher Hole](modules/gopherhole.md) (`gopherhole`) | One-screen forest event: the player steps into a gopher hole and traps a leprechaun, who pays gold for his freedom. **Not planned:** A one-screen forest event that only pays some gold. |
| ❌ | 🟡 | ❌ | [Grassy Field](modules/grassyfield.md) (`grassyfield`) | A core forest event: a peaceful field where the player is fully healed and, if they have a mount, the mount's buff is recharged at the cost of a forest fight. **Not planned:** It only heals the player and recharges a mount buff, and it can take forest fights below zero. |
| ❌ | 🟢 | ✅ | [Grave Digger](modules/gravedigger.md) (`gravedigger`) | A short forest event: the player meets the grave digger's corpse cart and may catch an illness that lowers attack and defense for 20 rounds. |
| ❌ | 🟢 | ❌ | [Guiniveres Smile](modules/smile.md) (`smile`) | A one-page forest event: a noble lady rides past and smiles at the player, who gains 1 charm. **Not planned:** A one-screen event with one small effect and no real choice. |
| ❌ | 🟢 | ✅ | [Gypsy Camp](modules/gypsycamp.md) (`gypsycamp`) | A forest event where the player wanders into a gypsy camp and picks one of eight activities, each a 50/50 gamble on hitpoints, forest fights, charm, gold or a buff. |
| ❌ | 🟢 | ✅ | [Hall of Myths](modules/hallofmyth.md) (`hallofmyth`) | A forest event at a temple altar where the player can pray, offer all their gold, or sacrifice themselves. |
| ❌ | 🟡 | ❌ | [Heads Hunter](modules/headhunters.md) (`headhunters`) | An Italian-language forest event in which a masked bounty hunter confronts players with low (evil) alignment and either jails them or fights them. **Not planned:** An Italian-only bounty hunter that depends on `jail`, which is not planned. |
| ❌ | 🟢 | ✅ | [Hollow Tree Finds](modules/hollowtreefind.md) (`hollowtreefind`) | A short forest event: the player reaches into a hollow tree and finds gems or gold, or gets bitten by a snake and loses forest fights. |
| ❌ | 🟢 | ❌ | [Hoodlems](modules/hoodlems.md) (`hoodlems`) | A tiny forest event: hoodlems either beat the player up (lose a forest fight) or the player avoids them and gains one. **Not planned:** A tiny forest event that only gives or takes a forest fight. |
| ❌ | 🔴 | ❌ | [Jail Tease](modules/jailinator.md) (`jailinator`) | A joke forest event: a retired sheriff offers to jail any player for a day, but if the player names someone, the sheriff only reports the attempt in the news and the player loses alignment. **Not planned:** Needs the `jail` system, which is not converted. |
| ❌ | 🔴 | ❌ | [Jewelry Monster](modules/jewelmonster.md) (`jewelmonster`) | A forest special fight against a Gorgon-like monster that is weaker the more jewelry (from `jeweler`) the player wears. **Not planned:** The Gorgon fight is one I left out. |
| ❌ | 🔴 | ❌ | [Keeper of the Keys](modules/keykeeper.md) (`keykeeper`) | A forest event in castle ruins where the player can fight the Keeper of the Keys to win one of seven coloured key items, or explore a side room for small rewards or a curse. Needs the inventory module and key items set up. **Not planned:** The key items it fights for need the Inventory system (`inventory`), which is not converted. |
| ❌ | 🔴 | ❌ | [Lady Erwin - The White Rat](modules/ladyerwin.md) (`ladyerwin`) | A forest event in which the player meets a white rat, "Lady Erwin", and can pet, feed, kick or walk away from her. **Not planned:** Replaced by the clean-room rewrite [The Twin Rats](modules/twinrats.md) (`twinrats`). |
| ❌ | 🟢 | ✅ | [LadyLake](modules/ladylake.md) (`ladylake`) | A forest event at a sacred lake: the player can gaze at their reflection, which tells them their charm and may raise or lower it, or toss in a gold coin for a small random reward or penalty. |
| ❌ | 🟢 | ❌ | [Leprechaun](modules/lep.md) (`lep`) | A one-page forest event: the player finds a leprechaun's unattended pot of gold and takes some. **Not planned:** A one-page forest event that only gives some gold. |
| ❌ | 🟢 | ✅ | [Lightning Rod](modules/lightningrod.md) (`lightningrod`) | A harsh forest event: lightning strikes the player's weapon. |
| ❌ | 🔴 | ➖ | [Lonestrider's Band](modules/thieves.md) (`thieves`) | A forest special where the elven thief Lonestrider and his gang demand a share of the player's gems. |
| ❌ | 🟢 | ❌ | [Lose Bank Gold](modules/losebankgold.md) (`losebankgold`) | A forest special where the player is knocked out and an impostor withdraws some of their bank gold. **Not planned:** A forest event that only takes some bank gold. |
| ❌ | 🟢 | ❌ | [Lose Gems](modules/losegem.md) (`losegem`) | A forest special where the player falls off a cliff and loses some gems. **Not planned:** A forest event that only takes some gems. |
| ❌ | 🟢 | ❌ | [Lose Gold](modules/losegold.md) (`losegold`) | A forest special where the player drops all the gold they are carrying. **Not planned:** A forest event that only takes the gold the player carries. |
| ❌ | 🔴 | ➖ | [Lost Little Girl](modules/littlegirl.md) (`littlegirl`) | Based on a LORD2 event: the player meets a lost girl in the forest and can escort her. |
| ❌ | 🟡 | ✅ | [Lost Sorceress](modules/lostsorceress.md) (`lostsorceress`) | A forest special where the player meets a lost young sorceress and can help her, ignore her or rob her, each with random rewards or penalties and optional alignment changes. |
| ❌ | 🟢 | ✅ | [Lu-Tze, History Monk](modules/lutze.md) (`lutze`) | A forest and travel random event based on Lu-Tze from Terry Pratchett's Discworld. |
| ❌ | 🟢 | ✅ | [Mad Shepherd](modules/madshepherd.md) (`madshepherd`) | A forest event where looking at a stray sheep provokes a fight with its shepherd. |
| ❌ | 🟢 | ✅ | [Magic Clown Chest](modules/clownchest.md) (`clownchest`) | A forest event with a charm-locked chest. |
| ❌ | 🟢 | ❌ | [Masked Bandit](modules/maskedbandit.md) (`maskedbandit`) | A tiny forest event: a bandit steals a random amount of gold. **Not planned:** A small penalty or joke screen with almost no text. |
| ❌ | 🟢 | ✅ | [Maynerd's Dungeon](modules/mayndung.md) (`mayndung`) | A comic forest event where the player trips a trap and wakes up in a torture dungeon. |
| ❌ | 🔴 | ❌ | [Meet the Kirin (Chinese New Year)](modules/chinesenewyear.md) (`chinesenewyear`) | A seasonal forest event: the player finds a scale and is attacked by the Kirin, a legendary beast. Win for a red-packet reward. It is once per character and has no date check, so it runs all year until every player has had it. **Not planned:** I'm not offering seasonal events like this one on Resurrection Enhanced. |
| ❌ | 🟡 | ✅ | [Mercenaries](modules/mercs.md) (`mercs`) | A random event where the player can hire a mercenary for gems; the mercenary is a temporary combat buff. |
| ❌ | 🔴 | ❌ | [Mieser kleiner Heckenschütze ("Nasty little sniper")](modules/tell.md) (`tell`) | A German-language forest event parodying William Tell: the player may walk through a sunken lane and is either shot by a crossbow bolt, finds gold, or finds a gem. **Not planned:** A German-language joke forest event with a small gold or gem reward or a shot. |
| ❌ | ⚪ | ❌ | [Money Tree](modules/moneytree.md) (`moneytree`) | A forest event with a tree of "golden leaves": low-level players usually get some gold, higher-level players are more likely to be ambushed by slavers. **Incompatible:** Losing to the slavers leaves the player alive (1 hitpoint, gold and charm taken); Resurrection's forest fights always kill on a loss. |
| ❌ | 🟢 | ✅ | [Morna, a Sandeman W'woman](modules/morna.md) (`morna`) | A forest encounter with a warrior woman grooming a "black unicorn". |
| ❌ | 🔴 | ❌ | [Mount Feeder](modules/mount_feeder.md) (`mount_feeder`) | A creepy old man who sells "Mount Feed" inventory items, in the forest as a random event and in the stables. Feeding the item restores the mount's buff, usually. **Not planned:** Mount Feed is an item of the Inventory system (`inventory`), and that system is not converted. |
| ❌ | 🔴 | ❌ | [Mr. Black - The Black Rat](modules/mrblack.md) (`mrblack`) | A companion event to Lady Erwin: a black rat in the forest who can bless, reward or curse the player, and who hunts down anyone who once kicked Lady Erwin. **Not planned:** Replaced by the clean-room rewrite [The Twin Rats](modules/twinrats.md) (`twinrats`). |
| ❌ | — | ✨ | [The Twin Rats](modules/twinrats.md) (`twinrats`) | A new forest special in two linked parts that takes its idea from the Lady Erwin and Mr. Black pair above: a small white rat can be petted, fed, kicked or left alone, and her twin, a great black rat, answers later with a blessing, a gift, a long look, or a hunt that ends in a fight or a curse. What the player did is remembered until the next dragon kill. |
| ❌ | 🔴 | ❌ | [Mushroom Forest Event](modules/mushrooms.md) (`mushrooms`) | A rewrite of the Mushroom Strength event: the player finds a mushroom patch and may take a bite. **Not planned:** A rewrite of `mushstrength`, which is not planned. |
| ❌ | 🟢 | ✅ | [mysteriousfighter](modules/mysteriousfighter.md) (`mysteriousfighter`) | A comic forest event parodying the 8-bit Theater web comic: a dim red-armoured fighter is looking for his lost friends. |
| ❌ | 🟢 | ✅ | [Mystischer See (Mystic Lake)](modules/mysticsea.md) (`mysticsea`) | A German-language forest event: the player finds a mysterious lake and can swim, skip a stone, or look at the weeping willows, each with random rewards or penalties. |
| ❌ | 🔴 | ❌ | [Ninja Merchant](modules/ninjamerchant.md) (`ninjamerchant`) | A forest event with a travelling merchant who buys and sells inventory items. His stock is re-rolled every game day. **Not planned:** Only matters with the Inventory system (`inventory`), which is not converted. |
| ❌ | 🟢 | ✅ | [Old Bridge](modules/oldbridge.md) (`oldbridge`) | A forest event with a rickety bridge over a ravine. |
| ❌ | 🟡 | ❌ | [Old Hag](modules/oldhag.md) (`oldhag`) | A forest event where an old hag asks for a gem in exchange for healing, or +1 max HP if the player is already at full health. **Not planned:** It is a forest event that only trades a gem for healing or one max hitpoint. |
| ❌ | 🔴 | ➖ | [Old Man](modules/oldman.md) (`oldman`) | A forest special with a strange old man who may be harmless, a gambler or an evil necromancer. |
| ❌ | 🟢 | ✅ | [Oli der Tanzbär (Oli the Dancing Bear)](modules/olibear.md) (`olibear`) | A German-language forest event: a small circus woman asks the player to liven up her lazy dancing bear. |
| ❌ | 🔴 | ➖ | [Pinata](modules/pinata.md) (`pinata`) | A green-dragon pinata the player can swat for a random reward or mishap. |
| ❌ | 🟢 | ✅ | [Pit Of Doom?](modules/pitofdoom.md) (`pitofdoom`) | Forest event where the player falls into a spiked pit: usually they land on a corpse and may loot it, sometimes they die. |
| ❌ | 🟡 | ❌ | [Poked](modules/poked.md) (`poked`) | Small forest event where someone pokes the player and runs off. **Not planned:** This forest event only pokes the player, with at most a small charm, hitpoint or gold change. |
| ❌ | 🟢 | ❌ | [Pool of Water](modules/pool.md) (`pool`) | Tiny forest event: a clear pool; drinking from it gives a small bonus. **Not planned:** It is a tiny forest event that gives a small bonus or nothing. |
| ❌ | 🟡 | ✅ | [Potion Peddler](modules/potionpeddler.md) (`potionpeddler`) | A forest peddler who sells potions for gems that permanently raise (or lower) maximum hitpoints. Two rare potions appear on some days. |
| ❌ | 🟡 | ❌ | [Power Bee](modules/powerbee.md) (`powerbee`) | A tiny random event: a bee stings the player and temporarily raises their current hit points. **Not planned:** This tiny event only raises the player's current hitpoints. |
| ❌ | 🔴 | ➖ | [Prancing Ninny](modules/ninny.md) (`ninny`) | A forest event where the player meets a silly prancing man and can trip him (random reward or harm, one outcome is death) or let him be. |
| ❌ | 🟡 | ❌ | [Punji Stakes](modules/punjistakes.md) (`punjistakes`) | A harsh trap event: the player walks into punji stakes and either dies, loses a random amount of hit points, or avoids them. **Not planned:** This trap event only kills the player, takes hitpoints or does nothing. |
| ❌ | 🔴 | ❌ | [Pvps to forest fights](modules/pvpstoforest.md) (`pvpstoforest`) | A forest event where a hobbit woman trades the player's remaining PvP fights for extra forest fights. **Not planned:** I'm leaving this PvP-for-forest-fights trade unconverted. |
| ❌ | 🟡 | ✅ | [Quicksand](modules/quicksand.md) (`quicksand`) | A forest hazard: the player falls into quicksand, loses forest fights while struggling, and is always rescued with 1 hit point left. |
| ❌ | 🟢 | ❌ | [Rabbit Hole](modules/rabbithole.md) (`rabbithole`) | A one-page forest event: the player either trips in a rabbit hole and loses a forest fight, or avoids it, rests and gains one. **Not planned:** It is a one-page forest event that only gives or takes a forest fight. |
| ❌ | 🟢 | ✅ | [Rabid Werewolf](modules/rabidwerewolf.md) (`rabidwerewolf`) | A forest fight event against a rabid werewolf. |
| ❌ | 🔴 | ❌ | [Rainbow Quest - Hunt for Gold](modules/rainbowquest.md) (`rainbowquest`) | A long, multi-day forest quest chasing a leprechaun through fairy-tale scenes (an old witch, a basilisk, a friendly giant, a castle, Pegasus). **Not planned:** I've left it out of Resurrection Enhanced along with the other holiday and seasonal modules. |
| ❌ | 🟡 | ✅ | [Random Bounty](modules/rndbounty.md) (`rndbounty`) | A forest event where "the authorities" place a random bounty on the player, which other players can then collect through Dag Durnick's bounty system. |
| ❌ | 🟡 | ❌ | [Random Doppleganger](modules/randop.md) (`randop`) | A harmless forest joke event: the player meets a "doppelganger" of a random other player and ends up with that player's weapon *name*. **Not planned:** It is a forest joke that only gives the player another player's weapon name. |
| ❌ | 🟡 | ❌ | [Random Encounter](modules/randomencounter.md) (`randomencounter`) | A forest event where the player pokes a bush, startles a sleeping (offline) player, and the two swap weapons in the scuffle. **Not planned:** It swaps weapons with a sleeping player, and its update query has an SQL injection through the weapon name. |
| ❌ | 🟢 | ❌ | [Random Events](modules/rvent.md) (`rvent`) | A flavor forest event with five short scenes whose text and small reward depend on whether the player is good, evil or neutral. **Not planned:** A flavor forest event with five short scenes and at most a few gold or favor. |
| ❌ | 🟢 | ❌ | [Random Forest Healer](modules/forestheal.md) (`forestheal`) | A one-screen forest event: a wandering healer either heals the player a random amount or, as an "evil healer", takes hitpoints away. **Not planned:** A one-screen forest event that only heals or hurts the player a little. |
| ❌ | 🟢 | ❌ | [Raven Swoop](modules/ravenswoop.md) (`ravenswoop`) | A short, always-negative forest event: a raven swoops at the player with one of four small penalties. **Not planned:** It is a small penalty or joke screen with almost no text. |
| ❌ | 🟢 | ❌ | [Realm Flavor](modules/realmflavor.md) (`realmflavor`) | A text-only forest event that shows one of 20 short atmospheric scenes (noises, tracks, a raiding party, fairies playing). **Not planned:** This text-only forest event has no rewards or penalties. |
| ❌ | 🔴 | ➖ | [Riddling Gnome](modules/riddles.md) (`riddles`) | A forest event where a gnome asks a riddle from a database of 157 classic riddles. |
| ❌ | 🔴 | ❌ | [Riddling Gnome (Evil Riddles)](modules/evilriddles.md) (`evilriddles`) | A harsher copy of the core Riddling Gnome (`riddles`) forest special: a correct answer usually pays 10 gems, a wrong answer kills the player. **Not planned:** A harsher copy of `riddles` that cannot be installed as shipped (wrong file name and include) and clashes with it. |
| ❌ | 🟡 | ✅ | [Riding Accident 1.1](modules/ridingaccident.md) (`ridingaccident`) | A harsh forest/travel event: a player with a mount loses it permanently; a player without one finds a gem. |
| ❌ | 🔴 | ❌ | [River Sword](modules/riversword.md) (`riversword`) | A forest event, available on days when someone has killed the dragon, where the player spots a sword in a river and trades their weapon for a "River Sword" that is a little better or a little worse. **Not planned:** A forest event that only swaps the player's weapon for one a little better or worse, and only after a dragon kill. |
| ❌ | 🟡 | ➖ | [Robin Hood and his band of Merry Men](modules/robinhood.md) (`robinhood`) | A forest event where Robin Hood demands the gold of wealthier players and gives it to players with empty bank accounts. |
| ❌ | 🔴 | ➖ | [Ruin World 1: Advanced Weapons Shop](modules/ruinworld1.md) (`ruinworld1`) | A forest special (also reachable from the Lost Ruins module) that drops the player into a modern gun shop. |
| ❌ | 🔴 | ➖ | [Ruin World 2: Dinosaur World](modules/ruinworld2.md) (`ruinworld2`) | A large forest special (also a Lost Ruins location) set in a land of dinosaurs: a native village market, a cave with a dinosaur and eggs that hatch into dinosaur mounts, a pterodactyl hunt, and a plain with a shaman and magic flowers. |
| ❌ | 🔴 | ➖ | [Ruin World 3: The Pyramid](modules/ruinworld3.md) (`ruinworld3`) | A low-risk, graphical maze forest special (also a Lost Ruins location): the player walks around a pyramid to find the entrance, then explores an inner chamber with an urn and an altar that grants a blessing for an offering. |
| ❌ | 🟢 | ✅ | [Samurai](modules/samurai.md) (`samurai`) | A very generous forest event: below level 15 the player gains a full level for their remaining turns; at level 15 they get a large gold payment. |
| ❌ | 🟢 | ❌ | [Save Fairy](modules/savefairy.md) (`savefairy`) | A tiny forest event: the player frees a fairy from a spider web and gains 1 charm. **Not planned:** A tiny forest event that only gives 1 charm. |
| ❌ | 🔴 | ➖ | [Secret Cave](modules/jonescave.md) (`jonescave`) | A three-part forest adventure, a parody of the opening of an Indiana Jones film: hire two guides, reach a cave, fight spiders, swing over a pit and escape a boulder with an artifact. |
| ❌ | 🟢 | ✅ | [Showing Off](modules/showoff.md) (`showoff`) | A small forest event where the player meets a crowd and may show off: usually they gain charm and gold, sometimes they get pelted with tomatoes and lose charm. |
| ❌ | 🔴 | ➖ | [Sicilian Encounter (a PrincessBride Parody)](modules/sicilian.md) (`sicilian`) | A Princess Bride parody forest event: a Sicilian kidnapper challenges the player to a battle of wits over two glasses of wine, one poisoned. |
| ❌ | 🟢 | ❌ | [Sleeping Dwarf](modules/sleeping.md) (`sleeping`) | A tiny forest event: the player finds a sleeping dwarf and always walks away with some level-scaled gold. No choices, no risk. **Not planned:** A tiny forest event that always gives some gold, with no choices or risk. |
| ❌ | 🟢 | ✅ | [Small Girl](modules/smallgirl.md) (`smallgirl`) | A small forest event: a lost girl asks to be walked back to the village. |
| ❌ | 🟢 | ❌ | [Small Hut](modules/smallhut.md) (`smallhut`) | A small forest event (converted from a 0.9.7 event): an injured player finds a hut, which may contain a peasant woman offering healing tea. **Not planned:** A small forest event that only heals a few hitpoints. |
| ❌ | 🟡 | ✅ | [Smiythe the Smith](modules/smith.md) (`smith`) | A travelling blacksmith who, for 1 gem, tries to improve the player's weapon or armor by +1. |
| ❌ | 🟢 | ❌ | [Solar Eclipse](modules/solar.md) (`solar`) | A small forest event: a solar eclipse happens; watching it may give or cost a few turns, ignoring it costs 5 HP. **Not planned:** A small forest event that only gives or takes a few turns or hitpoints. |
| ❌ | 🟡 | ✅ | [Spelling Bee](modules/spellingbee.md) (`spellingbee`) | A humorous forest event where the player stumbles onto a stage and must spell three words correctly to win a spelling bee hosted by a snobbish bee, or can attack the bee instead. |
| ❌ | 🟡 | ✅ | [Squash a Fairy](modules/squashfairy.md) (`squashfairy`) | A small comic forest event: the player sits or steps on a fairy. |
| ❌ | 🟡 | ❌ | [St. Patrick's Day Leprechaun](modules/stpatsday.md) (`stpatsday`) | A short three-step forest quest: meet a leprechaun who lost his pot of gold, find the pot, return it and choose gold or gems as a reward. **Not planned:** St. Patrick's Day is a holiday, and I'm not offering holiday modules on Resurrection Enhanced. |
| ❌ | 🟡 | ✅ | [Staggering Warrior](modules/staggeringwarrior.md) (`staggeringwarrior`) | A forest event in which a struggling figure turns out to be a reanimated skeleton. |
| ❌ | 🟢 | ❌ | [Stonehenge](modules/stonehenge.md) (`stonehenge`) | The classic forest special: a stone circle the player can step into for an unpredictable result, from extra gems or max HP to instant death. **Not planned:** A forest gamble with random rewards or death, much like the bundled `glowingstream`. |
| ❌ | 🟡 | ✅ | [Strange Box](modules/strangebox.md) (`strangebox`) | A once-a-day forest event: the player finds a box with a button and may push it to gain or lose a stat. |
| ❌ | 🔴 | ➖ | [Strigoi Tower](modules/strigoitower.md) (`strigoitower`) | A multi-visit forest quest (at least six visits, one per game day) through a vampire's tower: find a stake, fight an Obliviax, search the library and bedroom for keys and clues, clear the bats, and finally kill Strigoi the Vampire for gold, gems, experience and a bio title. |
| ❌ | 🟢 | ❌ | [Stuck Dwarf](modules/stuckdwarf.md) (`stuckdwarf`) | A tiny forest event: a dwarf hangs upside down in a snare and the player shakes gold out of him. Always a flat gold gain, no choices. **Not planned:** A tiny forest event that always gives a flat amount of gold. |
| ❌ | 🟢 | ❌ | [Stumble](modules/stumble.md) (`stumble`) | A one-page forest event: the player trips, hits their head and loses a share of max hitpoints, then finds gems if they survive. **Not planned:** A one-page forest event that takes hitpoints and may give gems. |
| ❌ | 🟢 | ❌ | [Sudden Storm](modules/suddenstorm.md) (`suddenstorm`) | A one-page forest event where a storm costs the player forest turns. **Not planned:** A one-page forest event that only takes forest fights. |
| ❌ | 🔴 | ❌ | [Tattoo Monster](modules/tatmonster.md) (`tatmonster`) | A forest fight against a three-headed beast whose strength depends on how many tattoos the player has bought from Petra: more tattoos make it weaker. **Not planned:** It builds on the tattoos from Petra's parlour, and Petra is not planned either. |
| ❌ | 🟢 | ❌ | [Team Samui](modules/samui.md) (`samui`) | A Naruto-themed forest event: three Kumogakure ninja (Karui, Omoi, Samui) ask about Uchiha Sasuke. The player can help, refuse, flee or fight; the fight scales with the player's level and can involve all three. **Not planned:** Only useful on Shinobi Legends (a Naruto-themed server): a Naruto forest event with that series' characters. |
| ❌ | 🟢 | ✅ | [The Balrog](modules/balrog.md) (`balrog`) | A rare, hard forest boss for veteran players: a Balrog attacks near the village. |
| ❌ | 🔴 | ❌ | [The Corpse in the Forest](modules/forestcorpse.md) (`forestcorpse`) | A forest event with a freshly killed animal by the trail. **Not planned:** A small forest event that adds little. |
| ❌ | 🟡 | ❌ | [The Dragon Attacks](modules/dragonattack.md) (`dragonattack`) | Pushes players who linger at level 15 into fighting the Green Dragon: after a grace period, the dragon can swoop down in the forest or while travelling and carry them to its cave. **Not planned:** A clean-room rewrite replaces it, so the conversion is withdrawn. Replaced by [The Dragon Hunts](modules/dragonhunt.md) (`dragonhunt`), a new module that warns players first, with signs of the dragon in the village and the forest, and then has the dragon swoop down and carry them to its cave. |
| ❌ | — | ✨ | [The Dragon Hunts](modules/dragonhunt.md) (`dragonhunt`) | A new module that takes its idea from The Dragon Attacks above: players who stay at level 15 without facing the Green Dragon are pushed into it. After a grace period the dragon shows signs of itself in the village and the forest, and when the signs are over a forest or travel special event has it swoop down and carry the player to its cave, where the normal Green Dragon fight begins and cannot be fled. |
| ❌ | 🔴 | ❌ | [The Evil Punishers - Swifter and Sharper](modules/evil_punishers.md) (`evil_punishers`) | An "evil" counterpart to the Punishers forest event: in the village of Kirigakure a band of evil ninja (ANBU) attacks good-aligned players, ignores neutral ones and heals evil ones. Elsewhere it hands off to the normal `punishers` module if that is active. **Not planned:** The mirror of `punishers` that only runs in a village named "Kirigakure" (a Shinobi Legends village). |
| ❌ | 🟢 | ❌ | [the Flower](modules/theflower.md) (`theflower`) | A tiny forest event: the player finds wild flowers and either gains or loses 1 charm. **Not planned:** A tiny forest event that only gives or takes 1 charm. |
| ❌ | 🟡 | ❌ | [The Flu](modules/theflu.md) (`theflu`) | Players can catch the flu in the forest, while travelling, or from a sick clan member. **Not planned:** An older version of `getflu`, a rewrite that adds PvP spread, a Hall of Fame and a cure with tissues. |
| ❌ | 🟡 | ✅ | [The Haunted Museum](modules/haunted.md) (`haunted`) | A forest event where the player falls into an underground museum and picks a door: small gold or charm rewards, a long-lasting combat buff, or a tough mummy fight. |
| ❌ | 🟡 | ❌ | [The Mad Hatter](modules/madhatter.md) (`madhatter`) | A once-per-day forest event with a mad dwarf in a giant hat. **Not planned:** A once-per-day forest event with little to it; its hat enlargement needs `haberdasher`, which is not planned. |
| ❌ | 🟡 | ✅ | [The Mad Monk](modules/madmonk.md) (`madmonk`) | A forest event where the player finds a monk in a ruined tower. |
| ❌ | 🔴 | ❌ | [The penguin Lady](modules/penguinlady.md) (`penguinlady`) | A two-part daily event, a penguin reskin of CortalUX's Squirrel Lady. A madman in the village asks for help, and the player then meets the thread-stealing penguins in the forest, to fight them for a big gold reward or try to bribe them. **Not planned:** It is a penguin reskin of `squirrellady` with stronger monsters, and `squirrellady` already covers it. |
| ❌ | 🔴 | ❌ | [The Punishers - Swift and Sharp](modules/punishers.md) (`punishers`) | A forest event where a vigilante group (default "ANBU") stops the player and reacts to their alignment: evil players must fight, neutral ones are let go, good ones are healed. **Not planned:** A vigilante punishment event, like the jail set. |
| ❌ | 🟢 | ✅ | [The RSP gnome](modules/rspgnome.md) (`rspgnome`) | A forest special event where a three-armed gnome challenges the player to rock-paper-scissors for gold. |
| ❌ | 🔴 | ➖ | [The Squirrel Lady](modules/squirrellady.md) (`squirrellady`) | A two-part event: in the village a mad lady (Lady Kate Grillet) complains that squirrels stole her bird feeder; later the same day the player may meet the squirrels in the forest and fight or bribe them. |
| ❌ | 🟢 | ✅ | [The Strange Rock](modules/rock.md) (`rock`) | A small forest event: the player trips over a rock that may hold gold or bounce back and cost charm. |
| ❌ | 🟡 | ✅ | [The Villain's Cave](modules/villain.md) (`villain`) | A forest and travel event where the player is knocked out and wakes up tied to a table in the cave of Balufac, a would-be world ruler who explains his evil plan. |
| ❌ | 🟡 | ✅ | [The Wandering Holy Man](modules/wanderingholyman.md) (`wanderingholyman`) | A forest event where an old holy man asks for donations for an orphan school. |
| ❌ | 🔴 | ❌ | [The Wedgie Man!](modules/wedgieman.md) (`wedgieman`) | A joke forest event in which a bully, the "Wedgie Man", pranks the player. Outcomes are meant to depend on attribute checks (dexterity, constitution, intelligence, strength), but a bug makes every check fail. **Not planned:** A bug makes every check fail. |
| ❌ | 🟢 | ✅ | [Thunder Storm](modules/thunderstorm.md) (`thunderstorm`) | A forest event where the player is caught in a storm and may catch a cold or the flu, costing forest fights on the following days. |
| ❌ | 🟡 | ✅ | [Toji, the Breathless Trooper](modules/toji.md) (`toji`) | A forest event where the player finds a dead trooper and can search his body for a random reward (gold, experience, a turn, or permanent attack/defense) or a penalty (damaged weapon/armor). |
| ❌ | 🟢 | ❌ | [Travelers](modules/travelers.md) (`travelers`) | A short forest event: the player shares a drink at a stream with another traveler and gains 1 charm. **Not planned:** A short forest event that always gives 1 charm. |
| ❌ | 🔴 | ❌ | [Treasure Chest](modules/treasure.md) (`treasure`) | A forest event in which the player climbs a cliff to a treasure chest with a coloured lock and, if they carry a matching key item, opens it for a random reward (or death). Depends on the inventory system and on key/reward items existing in it. **Not planned:** Only matters with the Inventory system (`inventory`), which is not converted. |
| ❌ | 🟡 | ✅ | [Trogdor the Burninator](modules/trogdor.md) (`trogdor`) | A joke forest event (Homestar Runner's Trogdor): investigating a strange light either gets the player burninated (killed) or gives them a gem. |
| ❌ | 🟢 | ❌ | [Tsunade's Field Trip](modules/tsunade.md) (`tsunade`) | A Naruto-themed forest event with Tsunade and Sakura: gamble with Tsunade, help Sakura and test her elixir, or walk away. Outcomes range from gold and buffs to losing all gold or dying. **Not planned:** Only useful on Shinobi Legends (a Naruto-themed server): a Naruto forest event with that series' characters. |
| ❌ | 🔴 | ❌ | [Two Fighters](modules/twofighters.md) (`twofighters`) | A forest event where the player finds two men fighting, each claiming the other is a bandit. **Not planned:** A short forest event that adds little. |
| ❌ | 🟡 | ❌ | [Valentine](modules/valentine.md) (`valentine`) | A Valentine's Day random event: a hooded figure asks the player to be their valentine, and saying yes earns 1–5 gems the next morning. Despite the theme, the event is not limited to February 14 (see Notes). **Not planned:** I'm not offering holiday modules on Resurrection Enhanced, and this one is built around Valentine's Day. |
| ❌ | 🟢 | ✅ | [Vampire Lord](modules/vampirelord.md) (`vampirelord`) | A forest event where the player can visit a vampire lord's castle once and beg for strength, vitality or wealth, at the cost of permanent max hit points. |
| ❌ | 🔴 | ❌ | [Vampire Lord's Bride](modules/vampirelord_bride.md) (`vampirelord_bride`) | A forest event in which the player stumbles onto the wedding scene of the Vampire Lord's bride. Depending on alignment and choices she rewards the player, resets their alignment with a kiss, or fights them with a scripted AI. Tied to Shinobi Legends (alignment, curse seal, inventory, Bleach/Naruto names). **Not planned:** Naruto or Bleach content for a system that is not converted or not planned. |
| ❌ | 🟡 | ✅ | [Village Idiot Pak](modules/villageidiot.md) (`villageidiot`) | Six short forest encounters with the Village Idiot, shown in rotation (1 through 6, then back to 1). |
| ❌ | 🟢 | ❌ | [Violet Pond](modules/violetpond.md) (`violetpond`) | A one-screen forest event: the player catches Violet (or Seth, for female players) skinny dipping in a pond, is caught watching, and loses 1 charm. **Not planned:** A small penalty or joke screen with almost no text. |
| ❌ | 🟢 | ❌ | [Wannabe Knight 1](modules/wannabe1.md) (`wannabe1`) | A one-screen forest event: a "Wannabe Knight" attacks, the player's armour protects them, he runs away, and the player gains 2% of their current experience. **Not planned:** It is not planned as a conversion, because a clean-room rewrite replaces it. Replaced by [The Would-Be Knight](modules/wouldbeknight.md) (`wouldbeknight`), a new quest on Quest Hall in which the would-be knight ambushes the player in the forest, can be chased to his camp, and is beaten in a duel. |
| ❌ | 🟢 | ❌ | [Wannabe Knight II](modules/wannabe2.md) (`wannabe2`) | A forest event where the player fends off a Wannabe Knight (gaining 2% experience) and can chase him for a random result, from more experience or gold to death. **Not planned:** It is not planned as a conversion, because a clean-room rewrite replaces it. Replaced by [The Would-Be Knight](modules/wouldbeknight.md) (`wouldbeknight`), which also takes the place of Wannabe Knight 1 and puts the chase and its outcome in a quest. |
| ❌ | 🔴 | ➖ | [Warren's Bun Event](modules/warrens_buns.md) (`warrens_buns`) | A light-hearted forest event: three youngsters tending a crowd of rabbits in a hidden clearing. Most choices give a small buff or reward; attacking them knocks the player's HP down. The clearing has its own chat area. |
| ❌ | 🟢 | ✅ | [Waterfall](modules/waterfall.md) (`waterfall`) | A forest special where a hidden trail leads to a waterfall. |
| ❌ | 🔴 | ➖ | [Weapons based on alignment](modules/alignmentbasedweapon.md) (`alignmentbasedweapon`) | A forest/travel event with a sword in a stone that only a player of the matching alignment and demeanor can draw. Winning a fight against a ghostly monk gives a strong permanent weapon (until the next dragon kill), and a garden shrine lets the owner meditate on it for a daily combat buff. |
| ❌ | 🟢 | ❌ | [Weather Plus](modules/weatherplus.md) (`weatherplus`) | A forest special (modelled on Stonehenge) where the player finds a weather-control staff with a button. **Not planned:** A forest gamble with buffs, permanent hitpoints or death, much like `stonehenge`, which is not planned. |
| ❌ | 🟢 | ❌ | [Well of Enutorf](modules/wellenutorf.md) (`wellenutorf`) | A forest special where the player finds a golden wishing well and can throw in 1, 2 or 3 gems (or the salesman's rare gold coin) for a random good or bad result. **Not planned:** It is not planned as a conversion, because a clean-room rewrite replaces it. Replaced by [The Wishing Fountain](modules/fountain.md) (`fountain`), a new module with the same idea, which also takes the place of Wishingwell: a wishing fountain where a player makes a wish (one for each game day by default), with gems thrown in to improve the odds. |
| ❌ | 🟡 | ✅ | [White Screen of Death](modules/whitesod.md) (`whitesod`) | A joke forest encounter: the "White Screen of Death" (a nod to blank-page server errors) attacks as a monster matched to the player's stats and may steal forest turns during the fight. |
| ❌ | 🟢 | ❌ | [Wishingwell](modules/wishingwell.md) (`wishingwell`) | A simple forest special: the player finds a wishing well with a slide and wishes for power, speed, experience or wealth, with a mix of small rewards and penalties. **Not planned:** It is not planned as a conversion, because a clean-room rewrite replaces it. Replaced by [The Wishing Fountain](modules/fountain.md) (`fountain`), a new module with the same idea, which also takes the place of the Well of Enutorf: a wishing fountain where a player makes a wish (one for each game day by default), with gems thrown in to improve the odds. |
| ❌ | — | ✨ | [The Wishing Fountain](modules/fountain.md) (`fountain`) | A new forest and travel special that takes its idea from the Wishingwell and Well of Enutorf modules: the player finds a wishing fountain and may make a wish (one per game day by default), for power, speed, experience or wealth, with one to three gems thrown in first to improve the odds. A wish can give a good, a neutral or a bad result, scaled to the player's level. |
| ❌ | 🔴 | ➖ | [Witches Garden](modules/witchgarden.md) (`witchgarden`) | A forest special from Kalazaar's arena package where players collect potion ingredients (monkhood, basilisk venom, hemlock, mandrake, obsidian dragon scale) from a witch's walled garden, either by asking politely or by stealing. |
| ❌ | 🔴 | ➖ | [Zombie Outbreak](modules/zombie.md) (`zombie`) | A zombie infection: infected players get a weakening debuff and the title "Zombie", can pass it on to anyone who beats them in PvP, and can buy a cure from a figure at the gypsy. The forest event that starts the outbreak is installed with chance 0, so an admin must change it to start one. |
| ❌ | 🟡 | ✅ | [Zork](modules/zork.md) (`zork`) | A once-per-day forest special parodying the Zork text adventure: in the growing dark the player must make three right choices before a Grue finds them. |

## Forest Specials - Holiday

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ❌ | [Easter Egg](modules/easteregg.md) (`easteregg`) | A forest special where the player finds a painted egg. **Not planned:** It is a seasonal module, and I decided not to offer those on Resurrection Enhanced. |

## Forums

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [phpbb Integration](modules/phpbb.md) (`phpbb`) | When a new game account is created, also creates a matching user in a phpBB (2.x-style) forum database. **Not planned:** It links the game to an outside forum (phpBB) that the game does not support. |
| ❌ | 🔴 | ❌ | [SMF Integration](modules/smfbridge.md) (`smfbridge`) | When a new game account is created, also creates a matching member in a Simple Machines Forum (SMF 1.x) database with a random temporary password, and mails the forum login to the player at their first new day. **Not planned:** It links the game to an outside forum (SMF) that the game does not support. |

## Gameplay

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Angular Chat](modules/ngchat.md) (`ngchat`) | An experimental AngularJS replacement for the commentary box: it loads the current section plus a global OOC section through an API endpoint and posts, edits and deletes comments without page reloads. Written for Legend of the Blue Dragon and unfinished; it will not run on stock 1.1.x. **Not planned:** I'm leaving this experimental chat box out of Resurrection Enhanced. |
| ❌ | 🔴 | ➖ | [Coin Pouch](modules/coinPouch.md) (`coinPouch`) | Caps how much gold a player can carry at their "pouch" size (100 gold by default), with pouch upgrades meant to be bought at the bank. The upgrade shop does not work and the cap silently destroys gold, so this is not ready to use. Written for Legend of the Blue Dragon. **Not started:** A complete rewrite would be needed, because its shop does not work and its cap destroys gold. |
| ❌ | 🟢 | ❌ | [Items System](modules/items.md) (`items`) | An early, unfinished skeleton of an item/inventory/bazaar system from Legend of the Blue Dragon. It defines table layouts but never creates them, and the only working code is a newday clean-up of two JSON prefs. Not usable as is. **Not planned:** An unfinished skeleton of an item system: it never creates its tables and has nothing players can use. The `inventory` module is the finished item system. |
| ❌ | 🔴 | ❌ | [jQuery Commentary](modules/jQueryCommentary.md) (`jQueryCommentary`) | Replaces the page-reload commentary with a JavaScript (AJAX) chat that shows the current section's roleplay chat plus a global OOC chat, with inline edit and delete. Written for Legend of the Blue Dragon; it relies on core functions, hooks and an API endpoint that stock 1.1.x does not have, and the client-side JavaScript is not included. **Not planned:** I decided to leave the AJAX chat unconverted. |
| ❌ | 🔴 | ➖ | [New Mail](modules/mail.md) (`mail`) | Replaces the Ye Olde Mail popup with threaded group conversations (invite and leave), contacts and a block list. Written for Legend of the Blue Dragon and needs its mail table and helpers; on stock 1.1.x it does not work. It also has several serious security holes, so do not enable it on a live server without rework. |

## Games

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Mad Max](modules/madmax.md) (`madmax`) | "Mad Max - TwentyOne", a multi-player bluffing dice game (the German drinking game *Mäxchen*) played turn by turn inside the `playergames` parlor. **Not planned:** A dice minigame for `playergames`, which is not planned. |
| ❌ | 🔴 | ➖ | [Minesweeper](modules/minesweeper.md) (`minesweeper`) | A classic Minesweeper game played in the village for forest turns, with gold rewards and best-time Hall of Fame lists. |
| ❌ | 🔴 | ❌ | [Player Games](modules/playergames.md) (`playergames`) | A "Gameparlor" framework for turn-based multiplayer games between players. **Not planned:** A parlor for thin minigames. |
| ❌ | 🔴 | ❌ | [UNO](modules/uno.md) (`uno`) | A multiplayer UNO card game played turn by turn through the playergames parlour. **Not planned:** A card minigame for `playergames`, which is not planned. |
| ❌ | 🔴 | ❌ | [Word Python](modules/wordpython.md) (`wordpython`) | A turn-based storytelling game for the `playergames` parlor: players take turns adding one sentence each to a shared story. **Not planned:** A story minigame for `playergames`, which is not planned. |

## Garden

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ✅ | [Garden Sounds](modules/gardensounds.md) (`gardensounds`) | Adds an occasional random atmosphere line (birds, wind, a squirrel, children playing, etc.) to the gardens page. |

## Gardens

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Diancecht's Waterfall](modules/dianfall.md) (`dianfall`) | A Gardens location where a druid lets a living player pay gems to resurrect a dead player, or give some of their own favor with Ramius to a dead player. **Not planned:** It lets a player pay gems to resurrect others, and its player search has an SQL injection. |
| ❌ | 🟢 | ✅ | [Frog Pond](modules/frogpond.md) (`frogpond`) | Flavour-only location in the gardens: a "Frog Pond" link shows one of five short random scenes. |
| ❌ | 🟡 | ❌ | [Gaerten der Rassen](modules/rassengaerten.md) (`rassengaerten`) | A German-language module meant to add race-only roleplay gardens (Elves, Humans, Dwarves, Trolls, Dark Elves) to the Gardens, each with its own description and commentary. **Not planned:** I'm not converting the race gardens. |
| ❌ | 🟢 | ✅ | [Garden Bench](modules/gardenbench.md) (`gardenbench`) | Flavour-only gardens location: "Sit on a bench" shows one of six short random scenes. |
| ❌ | 🟡 | ❌ | [Garden Party](modules/gardenparty.md) (`gardenparty`) | A scheduled event for the Gardens: during a set time window the barkeep runs a party (default: a birthday party) selling cake and drinks. **Not planned:** I decided not to offer holiday or seasonal modules on Resurrection Enhanced, and this scheduled party counts as one. |
| ❌ | 🔴 | ➖ | [Garden Pond](modules/gardenpond.md) (`gardenpond`) | A pond in the gardens where players can relax or swim once a day each for random small rewards or mishaps (turns, healing, gold, gems, short buffs, hitpoint and charm losses). |
| ❌ | 🔴 | ➖ | [Gardener](modules/gardener.md) (`gardener`) | A once-per-day quiz that teaches the rules of the Gardens chat area: a gardener asks a true/false question about Gardens etiquette and rewards correct answers with gold or a gem. |
| ❌ | 🟢 | ❌ | [Gardens Roster](modules/gardensroster.md) (`gardensroster`) | Shows a line in the gardens listing which logged-in players are currently there ("Looking around the Gardens you see..."). **Not planned:** I don't plan to convert the roster line. |
| ❌ | 🟢 | ❌ | [Gartenareale (Garden Areas)](modules/gardenareas.md) (`gardenareas`) | German-language module that adds four extra roleplay chat areas to the gardens, each with a short description and its own commentary section. **Not planned:** I'm leaving the garden areas out. |
| ❌ | 🔴 | ❌ | [Lily Pond](modules/lilypond.md) (`lilypond`) | A once-a-day spot in the gardens where a sober player can relax by a pond for a small random bonus. **Not planned:** I left the lily pond out. |
| ❌ | 🔴 | ❌ | [Loveshack](modules/loveshack.md) (`loveshack`) | A flirting bar reached from the Gardens, where players can send each other drinks, roses, kisses or slaps by system mail, and chat at the bar. This is a cut-down version of CortalUX's marriage-module Loveshack, and much of its flirt-point logic is commented out. **Not planned:** I'm not converting it. It only plugs into a marriage module, and the marriage modules are not planned either. |
| ❌ | 🔴 | ❌ | [Snowball](modules/snowball.md) (`snowball`) | A winter toy in the Gardens: throw a snowball at another player, who gets a system mail about it. The daily limit is never enforced, so it can be used to spam mail. **Not planned:** Its daily limit is never enforced, so it is a mail-spam toy. |
| ❌ | 🟢 | ✅ | [Tale Teller](modules/taleteller.md) (`taleteller`) | Flavour only: a storyteller in the Gardens who tells one of 14 darkly twisted fairy tale summaries at random. |
| ❌ | 🔴 | ➖ | [Temple of Shadow and Light](modules/temple.md) (`temple`) | A forest event where players help or harm people in distress to shift their alignment and earn points, and a temple in the Gardens where those points buy specialty uses, attack or defense. |
| ❌ | 🟢 | ✅ | [the Tablet](modules/tablet.md) (`tablet`) | Flavour only: a memorial stone tablet in the Gardens dedicated to the heroes of a city who fell to the Green Dragon. |
| ❌ | 🟢 | ✅ | [Topiary](modules/topiary.md) (`topiary`) | A flavour-only page in the Gardens describing hedges trimmed into shapes. |
| ❌ | 🔴 | ❌ | [Wedding Party, based on gardenparty by Eric Stevens](modules/weddingparty.md) (`weddingparty`) | A copy of the core `gardenparty` module re-themed as a wedding celebration (originally for two Shinobi Legends players). During a set time window the gardens sell cake and drinks that post an emote to the garden chat and give a mild defense buff. **Not planned:** A wedding-themed copy of `gardenparty`, and the couple's name never shows in the gardens because of a bug. |
| ❌ | 🟢 | ✅ | [Wooden Horse](modules/woodenhorse.md) (`woodenhorse`) | A tiny flavour addition to the gardens: the player can sit on a children's wooden horse and gets one of three short humorous texts. |

## Garten

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Städtegärten (City Gardens)](modules/citygardens.md) (`citygardens`) | Adds one extra chat area to the gardens in each race city and the capital. German-language texts; purely a roleplay/commentary module. **Not planned:** I'm leaving the city gardens commentary out of the conversion. |

## General

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ❌ | [About Page Server Info](modules/aboutinfo.md) (`aboutinfo`) | Lets the admin add free text (with HTML and colour codes) to the game's About page without editing `about.php`. **Not planned:** The game's About page already has a field for the operator's own text. |
| ❌ | 🟢 | ❌ | [Activity Core](modules/activity.md) (`activity`) | A small core module that keeps a per-player pool of "activity turns" for other modules to spend. **Not planned:** A framework or shell module whose users are not converted, so it does nothing alone. |
| ❌ | 🟢 | ✅ | [Add HOF](modules/addhof.md) (`addhof`) | Adds a "Hall of Fame" link to the village, the shades and the graveyard so players can reach the Hall of Fame from more places, including while dead. |
| ❌ | 🟢 | ✅ | [Additional Bioinfos](modules/additionalbioinfos.md) (`additionalbioinfos`) | Lets players add extra free text and simple physical details (age, height, eye and hair colour) to their bio, set from their preferences page. |
| ❌ | 🔴 | ❌ | [Advertising](modules/advertising.md) (`advertising`) | Framework for showing banner ads on every page, with an approval queue for user-submitted banners and a Hunter's Lodge option for players to pay donator points to opt out of ads. **Not planned:** It only shows ad banners and has no gameplay, and ad code can go in the template. |
| ❌ | 🔴 | ❌ | [Advertising -- Amazon](modules/advertising_amazon.md) (`advertising_amazon`) | Ad provider for the `advertising` module that supplies Amazon Associates banners tagged with your tracking ID. **Not planned:** It only shows ad banners and has no gameplay, and ad code can go in the template. |
| ❌ | 🔴 | ❌ | [Advertising -- Google](modules/advertising_google.md) (`advertising_google`) | Ad provider for the `advertising` module that serves Google AdSense text/image ads, plus optional Google conversion tracking on the signup page. **Not planned:** It only shows ad banners and has no gameplay, and ad code can go in the template. |
| ❌ | 🔴 | ❌ | [Advertising -- SplitReason](modules/advertising_splitreason.md) (`advertising_splitreason`) | Ad provider for the `advertising` module that supplies two SplitReason (merchandise store) affiliate banners. **Not planned:** It only shows ad banners and has no gameplay, and ad code can go in the template. |
| ❌ | 🔴 | ➖ | [Alignment Buffs](modules/alignmentbuffs.md) (`alignmentbuffs`) | Gives a daily combat buff based on how good or evil the player is. |
| ❌ | 🟡 | ✅ | [Alignment for HoF](modules/alignmenthof.md) (`alignmenthof`) | Adds a Hall of Fame page that ranks players by their Alignment Core value, most good first. |
| ❌ | 🔴 | ➖ | [Alternate Currencies](modules/altcurrency.md) (`altcurrency`) | Adds admin-defined extra currencies (for example "Salt") that players find in the forest and in battle, trade at the bank, and that other modules can price items in. |
| ❌ | 🔴 | ❌ | [Alternate Titles](modules/atitles.md) (`atitles`) | Lets admins define dragon-kill titles (and in theory shop weapons and armour) that depend on the player's alignment and race. **Not planned:** The weapon part does not work and the armor part ignores its conditions. |
| ❌ | 🟡 | ✅ | [AutoResurrection](modules/autoresurrection.md) (`autoresurrection`) | Marks dead characters as alive again after a number of real-time days, even if the player has not logged in, so they come back as PvP targets. |
| ❌ | 🔴 | ❌ | [Avatars](modules/avatars.md) (`avatars`) | Lets players show an avatar picture in their bio, either by entering an image URL in preferences or by uploading a GIF/JPG/PNG to the server, with optional admin approval. **Not planned:** It has serious security holes in its uploads and image URLs, and player avatar pictures are not planned. |
| ❌ | 🔴 | ❌ | [Background Music](modules/background_music.md) (`background_music`) | Plays a looping music file on the login (home) page via an HTML `<embed>` tag. **Not planned:** It plays music automatically on the login page. |
| ❌ | 🟡 | ❌ | [Battlepics](modules/battlepics.md) (`battlepics`) | Shows a picture of the opponent at the top of battle pages, chosen by creature name and level, with default pictures for forest, graveyard, master and PvP fights. **Not planned:** The bundled set has only about 45 old, low-resolution creature pictures, so most fights would show a default picture. |
| ❌ | 🟢 | ❌ | [Bio: Last On](modules/bio_laston.md) (`bio_laston`) | Adds a "Last On" line to player bios showing when that player was last online, as a relative date (e.g. "2 days"). **Not planned:** It only adds a Last On line to bios; the Warrior List already shows when a player was last on. |
| ❌ | 🔴 | ❌ | [Bio: Personal Website](modules/perws.md) (`perws`) | Players can enter a personal website name and URL in their preferences, which is shown as a link in their bio; staff can ban individual URLs. **Not planned:** Its bio link is output without escaping, which allows stored script injection. |
| ❌ | 🟡 | ❌ | [Bio: Show Weapon/Armor](modules/bioequip.md) (`bioequip`) | Shows the weapon and armor names of the player whose bio is being viewed. **Not planned:** It only shows the weapon and armor names in bios. |
| ❌ | 🟢 | ✅ | [Calendar](modules/calendar.md) (`calendar`) | Adds an in-game fantasy calendar (named months and weekdays) that advances one day per game day and is announced on new day and in the village. |
| ❌ | 🟢 | ✅ | [Carry over turns](modules/turns.md) (`turns`) | Unused forest fights carry over to the next game day, up to a configurable limit. |
| ❌ | 🟢 | ✅ | [Chains from the Shades](modules/chains.md) (`chains`) | A penalty for being resurrected: a resurrected player may wake up wrapped in chains that weaken them in combat for a number of rounds. |
| ❌ | 🟡 | ❌ | [Change Player](modules/changeplayer.md) (`changeplayer`) | A developer utility, with no player-facing content. **Not planned:** A developer helper with no content of its own, and no module in this repo calls it. |
| ❌ | 🟢 | ❌ | [Chatrefresh Tool](modules/ajax_chat.md) (`ajax_chat`) | Optional automatic chat and mail refresh every 10 seconds for players who switch it on. It only emits JavaScript; the server side it calls (`ajax.php`) is a core file from the original German server and is not part of stock 1.1.x or this module. **Not planned:** Its auto-refresh is inline JavaScript, which Resurrection refuses, and it calls an `ajax.php` from another server's core that LotGD does not have. |
| ❌ | 🔴 | ➖ | [City Preferences Addon](modules/cityprefs.md) (`cityprefs`) | A library/editor module that gives each city an id so other modules can store per-city settings (`prefs-city` object prefs). |
| ❌ | 🔴 | ➖ | [Collapsible Content Sections](modules/collapse.md) (`collapse`) | Lets players fold away blocks of page text and nav sections with a small [-]/[+] handle, remembering their choice. |
| ❌ | 🟢 | ✅ | [Configure Starting Equipment](modules/configstartingeq.md) (`configstartingeq`) | Lets the admin change the names of the starting weapon and armor from the usual "Fists" and "T-Shirt". |
| ❌ | 🟡 | ❌ | [Creature Addon](modules/creatureaddon.md) (`creatureaddon`) | Adds per-creature extras in the creature editor: bonus hit points, attack, defence and gold, a description and an image shown when the creature is encountered, and an intended gem-drop chance (which does not work). **Not planned:** Its gem-drop chance does not work, and the rest only adds small extras to creatures. |
| ❌ | ⚪ | ❌ | [Creature Targets](modules/creaturetargets.md) (`creaturetargets`) | Lets admins give a creature up to six "hit areas" (such as a head or a battery) that the player can aim for in combat, each with its own hit points. **Incompatible:** Resurrection's combat refuses its extra enemy fields and its AI script, so the fight would stop. |
| ❌ | 🔴 | ❌ | [Credits](modules/credits.md) (`credits`) | Adds a "Credits" link to every page footer that opens a popup listing the authors of the server's active modules, with a per-author view of their modules. **Not planned:** The footer Credits link and the About page already cover it. |
| ❌ | 🟢 | ❌ | [Date Display on Index](modules/timeindex.md) (`timeindex`) | Shows the current real-world date ("Today is: Monday the 1st of January, 2007") on the login page. **Not planned:** A single line of text on the login page. |
| ❌ | 🟡 | ✅ | [Default Commentary Color Selection](modules/defaultcolor.md) (`defaultcolor`) | Lets each player choose a default colour code that is automatically put in front of their chat lines, and a separate one for emotes. |
| ❌ | 🔴 | ➖ | [Disaster Strikes](modules/disaster.md) (`disaster`) | Lets a volcano or tornado strike one of the villages, either started by an admin or at random. **Not started:** It needs a rewrite to work with the bundled Villages module. |
| ❌ | 🟢 | ❌ | [DK DonationPoints](modules/dpafterdk.md) (`dpafterdk`) | A German module that gives a random number of donation points for every dragon kill, with bigger amounts for veterans. **Not planned:** I'm not converting this donation points reward. |
| ❌ | 🟢 | ❌ | [Donation Day](modules/donationday.md) (`donationday`) | Hands out free donation points: a few every new day and more for each dragon kill. **Not planned:** I'm not converting the Donation Day handout. |
| ❌ | 🟡 | ❌ | [Dragonkill Sum Display](modules/dksum.md) (`dksum`) | Shows a line on the login page with the total number of dragon kills on the server, worded like "Soaring high over {city}, you can see {count} Dragon banners whipped about in the wind." **Not planned:** It only shows the total dragon kills as a line on the login page. |
| ❌ | 🟡 | ✅ | [DragonKills & Reg Users](modules/dkreguser.md) (`dkreguser`) | Shows two lines on the login (index) page: the total number of dragon kills on the server and the number of registered players. |
| ❌ | 🔴 | ❌ | [Easter Egg Hunt](modules/easteregghunt.md) (`easteregghunt`) | An unfinished letter-collecting competition: players gather lettered eggs and redeem words ("codes") at the Easter Bank for points shown in a Hall of Fame list. **Not planned:** I'm not offering seasonal modules like this Easter hunt on Resurrection Enhanced. It is also unfinished and marked unstable, so it would need a complete rewrite. |
| ❌ | 🟡 | ✅ | [Edelsteine (An- und Verkauf) (Gem Trading)](modules/gemverkauf.md) (`gemverkauf`) | German-language module that lets the gypsy in the village buy and sell gems for gold from a shared server-wide stock. |
| ❌ | 🔴 | ➖ | [Election System](modules/election.md) (`election`) | Mayoral elections run from the Town Finance City Hall. |
| ❌ | 🟢 | ❌ | [Estates Refund](modules/refund.md) (`refund`) | A one-off migration helper for servers that removed an Estates/housing district: every player who owns a house gets a fixed gold and gem refund once, on their next new day, with a system mail explaining why. **Not planned:** Only refunds players who own a house in the `house` module, which is not planned. |
| ❌ | 🟡 | ❌ | [External Links](modules/extlinks.md) (`extlinks`) | Adds up to five admin-defined external links (forums, wiki, Discord and so on) to the nav bar on the login page, the villages and/or the Shades. **Not planned:** It only adds a few admin-set external links to the login page, villages and Shades. |
| ❌ | 🟡 | ❌ | [External Links v2](modules/extlinks2.md) (`extlinks2`) | Adds a JavaScript drop-down menu bar of up to 20 admin-defined external links, grouped by heading, to every page of the game (including the login page). **Not planned:** Its drop-down menu is inline JavaScript, which Resurrection refuses. |
| ❌ | 🔴 | ❌ | [FAQ for Classic Server](modules/faq_central_server.md) (`faq_central_server`) | Example module from the lotgd.net Classic Server that adds a "Customs on this Server" page to the FAQ. **Not planned:** It holds lotgd.net text that would have to be rewritten for any server. |
| ❌ | 🟡 | ❌ | [FAQ for the Naruto Theme Server](modules/faq_naruto.md) (`faq_naruto`) | Two extra FAQ pages written for Shinobi Legends: a server rules ("customs") page and a Naruto-specific FAQ. The text is entirely about that server and would need rewriting for any other game. **Not planned:** Only useful on Shinobi Legends (a Naruto-themed server): its FAQ and rules pages are entirely about that server. |
| ❌ | 🔴 | ❌ | [Fertigkeiten](modules/fertigkeiten.md) (`fertigkeiten`) | Base module of the German "Fertigkeiten" (skills) system. **Not planned:** I'm not planning to convert this base module. |
| ❌ | ⚪ | ❌ | [Game Day Accumulation](modules/daysave.md) (`daysave`) | Lets players bank the game days they miss while offline (up to a cap) and use them later for extra new days. **Incompatible:** Banks missed game days to spend later as extra new days; core allows one new day per game day. |
| ❌ | ⚪ | ❌ | [Game Setting (special)](modules/gameset.md) (`gameset`) | For servers that do not want races or specialties: forces every player's race and specialty to fixed values (default "Human" and a dummy specialty code `AA`), so the race and specialty choice screens are skipped. **Incompatible:** Resurrection's new day refuses races and specialties outside the bundled ones, so its forced values would block every new day. |
| ❌ | 🟢 | ✅ | [Gift for a Date](modules/gforadate.md) (`gforadate`) | Gives every player a gem gift at their first new day on an admin-chosen date, with an admin-written reason. |
| ❌ | 🟡 | ❌ | [Gravatar](modules/gravatar.md) (`gravatar`) | Shows each player's Gravatar (looked up by their registered email address) on their bio page. **Not planned:** Loads each player's picture from gravatar.com, and Resurrection loads nothing from other sites. |
| ❌ | 🟡 | ✅ | [Guido the Goblin](modules/guido.md) (`guido`) | Stops players with a negative bank balance (bank debt) from fighting the Green Dragon until they pay the debt from gold on hand. |
| ❌ | 🔴 | ➖ | [Hall of Fame: Clan Dragon Kills](modules/hofclandk.md) (`hofclandk`) | Adds a Hall of Fame page ranking clans by the total dragon kills of their members. |
| ❌ | 🔴 | ➖ | [Hall of Fame: Clan Player Kills](modules/hofclanpk.md) (`hofclanpk`) | A Hall of Fame list ranking clans by the total player kills of their members, using the `pktrack` module's counts. |
| ❌ | 🔴 | ❌ | [Helping Options for Core Edits](modules/gameoptions.md) (`gameoptions`) | A storage module for the German dragonprime_lotgd.de server's core edits: it only defines player preferences those edits read and restores a saved chat input. On a stock 1.1.x core it does nothing useful. **Not planned:** It stores preferences that another server's core edits read. |
| ❌ | 🟢 | ❌ | [Hit Counter](modules/hitcount.md) (`hitcount`) | Shows a simple hit counter on the login (index) page and counts each view. **Not planned:** It only shows a hit counter on the login page. |
| ❌ | 🔴 | ❌ | [Improbable Travel Agents](modules/catapult.md) (`catapult`) | A comic travel agency (from Improbable Island) that catapults the player to any other village for gold. **Not planned:** Only matters with Cities (`cities`), which is not planned because the Villages module replaces it. |
| ❌ | 🔴 | ❌ | [Information Center](modules/infocenter.md) (`infocenter`) | A small popup help/info system: an "Information Center" link in every page footer opens a contents page with up to ten admin-written text pages, optional FAQ/petition links and up to five extra external links. **Not planned:** A popup of a few admin-written info pages; the game's FAQ and petitions cover this. |
| ❌ | 🔴 | ❌ | [Language Selector](modules/languageselect.md) (`languageselect`) | Adds a language dropdown to the home (login) page and to the character creation form, using the server's configured language list. **Not planned:** The game is English only. |
| ❌ | 🔴 | ❌ | [Lays](modules/lays.md) (`lays`) | In the spirit of LoRD, counts how many times each player has "got laid" with their lover. **Not planned:** A joke counter. |
| ❌ | 🔴 | ➖ | [Liver Cirrhosis](modules/cirrhosis.md) (`cirrhosis`) | A long-term consequence for heavy drinking at the inn (drinks module): accumulated drunkenness can give the player cirrhosis, which slowly eats max hitpoints until a donor liver is found or bought from a shady dealer in the forest. |
| ❌ | 🔴 | ❌ | [LoGD Store](modules/store.md) (`store`) | lotgd.net's old merchandise page: a "LoGD Merchandise" link that shows a table of CafePress T-shirts, mugs and similar items. The hardcoded items are lotgd.net's own old CafePress links, so it has little use on another server. **Not planned:** It has old lotgd.net merchandise links. |
| ❌ | 🔴 | ❌ | [LotGD Forum](modules/forum.md) (`forum`) | A message-board forum inside the game: category parents containing forums, threads with replies, signatures, tag-lines, post counts and optional avatars, with admin tools for creating, locking, moving, deleting and pruning. **Not planned:** An unfinished in-game message board, and its post form is not otherwise restricted. |
| ❌ | 🔴 | ❌ | [Magic Mirror](modules/magicmirror.md) (`magicmirror`) | A small AJAX "chat room" that opens in a popup window from the character stats panel. **Not planned:** The core chat areas already cover it. |
| ❌ | 🟡 | ✅ | [Map](modules/mapmodule.md) (`mapmodule`) | Shows an admin-supplied map image of the game world on its own page, linked from the village and the login page. |
| ❌ | 🔴 | ❌ | [Market Place](modules/marketplace.md) (`marketplace`) | A German-language cross-server chat area ("Marktplatz von Renais"): several chat rooms whose comments are stored on a central remote server shared by multiple LotGD games. **Not planned:** Its chat rooms are on a remote server that no longer exists. |
| ❌ | 🔴 | ❌ | [Marriage](modules/marriage.md) (`marriage`) | The original CortalUX marriage system: players propose, marry, divorce and (optionally) flirt in a "Loveshack" before they may propose. **Not planned:** I decided not to convert the marriage system. |
| ❌ | 🔴 | ❌ | [Messenger Contacts](modules/messengercontacts.md) (`messengercontacts`) | Lets players enter AIM, Yahoo, MSN, ICQ and web page contacts in their preferences and shows them as icons or text in their bio. **Not planned:** AIM, ICQ and MSN links, which are dead services. |
| ❌ | 🔴 | ❌ | [MightyE Blog](modules/blog.md) (`blog`) | A staff blog ("MightyBlogs") readable from the village, the shades and the login page, with a calendar, per-author browsing, hit counts and HTML posts. It was private code from lotgd.net and has serious security problems for logged-out visitors; do not enable it on a public server without fixing them. **Not planned:** A staff blog with serious security holes for logged-out visitors; the game's news and message of the day cover this. |
| ❌ | 🔴 | ❌ | [MightyE Blogs Public Release](modules/mightyblogs.md) (`mightyblogs`) | A simple staff/news blog inside the game. **Not planned:** A blog with SQL injection in its post form and unrestricted HTML; the game's news and message of the day cover this. |
| ❌ | 🔴 | ❌ | [Moderate Roleplay](modules/mod_rp.md) (`mod_rp`) | Tools for roleplay moderators: they can post "system" narration lines into any commentary area under a blank NPC account, and add a custom description text to each village. **Not planned:** I decided not to convert the roleplay tools. |
| ❌ | 🟢 | ✅ | [Moons](modules/moons.md) (`moons`) | Flavour module that tracks up to three moons with their own lunar cycles and shows their phases. |
| ❌ | 🔴 | ➖ | [Most Populated Cities](modules/popcities.md) (`popcities`) | Adds a Hall of Fame page ranking the villages by how many players have them as home city. **Not started:** Needs a rewrite to work with the bundled Villages module. |
| ❌ | 🔴 | ❌ | [Most Recent Accounts](modules/recentaccounts.md) (`recentaccounts`) | Adds a "Most Recent Accounts" page linked from the Warrior List, listing the newest characters that have no dragon kills yet and are still young. **Not planned:** It only lists the newest young characters on a page linked from the Warrior List. |
| ❌ | 🟡 | ❌ | [MotD JS Popup](modules/motd_js_popup.md) (`motd_js_popup`) | Opens the Message of the Day in a modal popup on the village page when there is a MoTD the player has not read yet. **Not planned:** Inline JavaScript that needs jQuery and scripts from a CDN, which Resurrection refuses. |
| ❌ | 🔴 | ❌ | [MotD on News Page](modules/newsmotd.md) (`newsmotd`) | Shows the most recent Message of the Day at the top of the Daily News page. **Not planned:** All it does is show the newest MOTD on the news page. |
| ❌ | 🟢 | ✅ | [Mount Age](modules/mountage.md) (`mountage`) | Mounts grow older each game day; old mounts sometimes tire (shorter buff) and very old mounts can die of old age. |
| ❌ | 🟡 | ✅ | [Mouse Over Script](modules/mouseover.md) (`mouseover`) | Adds tooltip pop-ups to the weapon and armor lines in the character stats showing their attack/defense and value, using the bundled domTT JavaScript library. |
| ❌ | ⚪ | ❌ | [Multiklassen (german)](modules/multispeciality.md) (`multispeciality`) | A database-driven specialty ("class") system: instead of one module per specialty, admins create any number of classes with up to `anw` combat skills each in an in-game editor. **Incompatible:** Admin-defined specialty classes with their own codes; any non-bundled specialty stops the player's new day. |
| ❌ | 🔴 | ❌ | [Musik](modules/sutitles.md) (`sutitles`) | Meant to play a background music file on the login (index) page. Despite the file name `sutitles`, it is a renamed copy of a "music.php" module from logd-diablo.at. As shipped the file has a syntax error and cannot be loaded. **Not planned:** It has a PHP parse error. |
| ❌ | 🟡 | ✅ | [Navigation Demon](modules/navigationdemon.md) (`navigationdemon`) | A self-service "fix my navs" tool. |
| ❌ | 🔴 | ❌ | [Navigation Demon - Test](modules/navdemon_test.md) (`navdemon_test`) | A test helper for the Navigation Demon module: gives staff a page with no navigation links so they can see the demon's recovery link appear. **Not planned:** A developer test page. |
| ❌ | 🟡 | ❌ | [New Day Pop-Up](modules/newdaypopup.md) (`newdaypopup`) | Opens a pop-up window at each player's new day, showing either an admin-chosen URL or an admin-written text (MotD style) with an optional image. **Not planned:** Opens a pop-up window (optionally of another site's page) with inline JavaScript, which Resurrection refuses. |
| ❌ | 🔴 | ➖ | [Newbie Island](modules/newbieisland.md) (`newbieisland`) | Puts new characters in a separate, simplified starting village ("Isle of Wen") with extra turns, healing and no death until they choose to leave. |
| ❌ | 🟢 | ✅ | [Newbie Turns](modules/newbieturns.md) (`newbieturns`) | Gives players extra forest turns during their first days (since the last dragon kill), tapering off each day. |
| ❌ | 🔴 | ❌ | [NPC Chat](modules/npcchat.md) (`npcchat`) | Adds chat commands that let players speak or emote as their squire (Dycedarg's Academy), their pet (Pet Shop), or any named NPC. Generic NPC speech is off by default. **Not planned:** I'm leaving these chat commands unconverted. |
| ❌ | 🟡 | ❌ | [Oneliners](modules/oneline.md) (`oneline`) | Shows a random joke one-liner on the login (index) page. **Not planned:** It is only a joke line on the login page, with no gameplay. |
| ❌ | 🟡 | ❌ | [Poke](modules/poke.md) (`poke`) | Adds a "Poke User" link to player bios that sends the target a "You have been poked" mail. **Not planned:** A poke is only flavour, with no gameplay. |
| ❌ | 🔴 | ❌ | [Privacy Policy](modules/privacy.md) (`privacy`) | Adds a "Privacy Policy" popup linked from the login page, the About page and the character creation form. The text is the original lotgd.net / logd.dragoncat.net policy, so any other server must rewrite it before using the module. **Not planned:** The core already has a privacy page. |
| ❌ | 🟡 | ❌ | [Prize Mount](modules/prizemount.md) (`prizemount`) | Rewards donations with temporary use of a special mount: each $5 donated gives a number of game days with the prize mount, after which the player's old mount comes back. **Not planned:** Rewards real-money donations in $5 steps; the game takes no payment. |
| ❌ | 🔴 | ❌ | [Rainy Weather Addon](modules/rainyweather.md) (`rainyweather`) | Adds a falling-rain JavaScript animation to every village page. **Not planned:** It has syntax errors and uses an old Netscape script. |
| ❌ | 🔴 | ➖ | [Random Quotes](modules/quotes.md) (`quotes`) | Shows a random quote in the page header or footer, with a quote editor and a way for staff to "quote" lines straight from commentary. |
| ❌ | 🟡 | ✅ | [Registration Date](modules/regdate.md) (`regdate`) | Records the date and time each new character is created and shows it on their bio page. |
| ❌ | 🟢 | ❌ | [Restore Specialty](modules/restorespecialty.md) (`restorespecialty`) | A repair tool for corrupted databases: on each player's next new day it rewrites their specialty skill points from their level, once per player. **Not planned:** A one-off repair tool. |
| ❌ | 🟢 | ✅ | [Resurrection Abuse Protection](modules/dieabuse.md) (`dieabuse`) | Stops players from using a resurrection to get a full set of forest fights back: after a resurrection the player only gets the forest fights they had left when they died, minus a penalty. |
| ❌ | 🔴 | ❌ | [RSS News Feeds](modules/rss.md) (`rss`) | Publishes RSS 2.0 feeds of the daily news, who's online, and Messages of the Day. **Not planned:** It only publishes RSS feeds of the news, the online list and the message of the day. |
| ❌ | 🔴 | ❌ | [RSS News Feeds Display Nav](modules/rss_nav.md) (`rss_nav`) | Adds an "RSS News Feeds" link to the village that opens a page explaining the game's RSS feeds and linking to them. Companion to the `rss` module. **Not planned:** It needs `rss`, which is not planned. |
| ❌ | 🔴 | ❌ | [Rucksack und Equipment (german)](modules/rsequip.md) (`rsequip`) | German-language backpack popup for Antic's item system: lists the player's items and lets them drop or give items to other players. **Not planned:** Only matters with the Inventory system (`inventory`), which is not converted. |
| ❌ | 🟡 | ✅ | [Save Days](modules/savedays.md) (`savedays`) | Gives players extra forest turns for game days they missed, so occasional players can catch up. Players can opt out. |
| ❌ | ⚪ | ❌ | [Save turns](modules/sturns.md) (`sturns`) | Lets players "bank" game days they missed: if the server has had more new days than the player has taken, a "Newday" link lets them take the missed ones later. **Incompatible:** Resurrection allows one new day per game day, so banked days can never be taken. |
| ❌ | 🔴 | ❌ | [Show Modules link on Home page](modules/modules.md) (`modules`) | Adds a "Module Info" link to the login page that lists the server's installed modules. **Not planned:** It only adds a link to the core's own module list page, `about.php?op=listmodules`. |
| ❌ | 🔴 | ❌ | [Slap Challenge](modules/slap.md) (`slap`) | A dueling-glove PvP challenge: a player who finds a glove can "slap" others from their bio page, which mails them a challenge; if accepted, the challenged player logs out and the challenger can attack them from the PvP list regardless of level. **Not planned:** The core PvP already covers it. |
| ❌ | 🟢 | ❌ | [SysAdmin's Birth Day Gifts module](modules/adminsbday.md) (`adminsbday`) | On one set date each year (the admin's birthday), every player gets a one-time gift of donation points, gems and gold. **Not planned:** It only does anything on one date a year, and I'm not offering holiday or seasonal modules on Resurrection Enhanced. |
| ❌ | 🟢 | ✅ | [Taxation System](modules/taxation.md) (`taxation`) | Taxes players' bank balances on each new day (tax-free allowance, low and high bands, optional "redistribution" cap) and adds a forest event at the tax office where players can steal gold, read the tax rules, or be caught for tax avoidance. |
| ❌ | 🟡 | ❌ | [Template Module](modules/TemplateModule.md) (`TemplateModule`) | A developer template sketching a proposed declarative module format for a "new core" of Legend of the Blue Dragon. It is not a working module and cannot be loaded: the file has a syntax error. **Not planned:** A developer template that is not a working module and does not even load (syntax error). |
| ❌ | 🔴 | ❌ | [Text Talk - Test](modules/text_talk_demo.md) (`text_talk_demo`) | An example module showing how to add a speech style to Text Transformation (`text_talk`). **Not planned:** An example for developers. |
| ❌ | 🟡 | ✅ | [Text Transformation](modules/text_talk.md) (`text_talk`) | A player preference that rewrites the player's chat lines in a mock "elvish" (thee/thy, "Greetings") or "trollish" (dialect spellings, grunts) style. |
| ❌ | 🔴 | ❌ | [The Mystic's Den](modules/mysticden.md) (`mysticden`) | A hidden shop for Mystical Powers users. **Not planned:** A hidden shop tied to the Mystical Powers specialty. |
| ❌ | 🟡 | ✅ | [The Sky](modules/landsky.md) (`landsky`) | A decorative module that shows a small moving sky image (a window onto a wide sky picture, scrolled by game time of day) with a label such as "Morning" or "Night". |
| ❌ | 🟡 | ❌ | [Time Played Counter](modules/timeplayed.md) (`timeplayed`) | Estimates how long each character has been played and shows it on their bio. **Not planned:** It only estimates and shows the time played in bios. |
| ❌ | 🔴 | ❌ | [Total Inventory Module](modules/totalinventory.md) (`totalinventory`) | Adds a "View Contents" link to the character stats that opens a popup showing everything the player carries, gathered from the core and many popular add-on modules. **Not planned:** Only matters with the Inventory system (`inventory`), which is not converted. |
| ❌ | 🔴 | ❌ | [Tournaments](modules/tournaments.md) (`tournaments`) | A simple notice board page: a "Tournaments" link in the village shows a fixed intro and an admin-written description of this week's tournament. **Not planned:** A link to one text page. |
| ❌ | 🔴 | ➖ | [Town Donation](modules/towndonate.md) (`towndonate`) | Lets players donate spare gold to the town treasury from City Hall, with a Hall of Fame list of the most generous donors. |
| ❌ | 🔴 | ➖ | [Town Finance System](modules/townfinance.md) (`townfinance`) | Adds a City Hall to the village with a town treasury fed by taxes. |
| ❌ | 🟢 | ✅ | [Turn cap for dragonkillers](modules/turnscap.md) (`turnscap`) | Caps the number of forest turns a player can have at the start of a new day. |
| ❌ | 🔴 | ➖ | [Tynan the Bodybuilder](modules/tynan.md) (`tynan`) | A gym where players spend forest fights to shift stats between attack, defense and max hitpoints. |
| ❌ | 🔴 | ➖ | [User-settable Chat Colors](modules/chatcolor.md) (`chatcolor`) | Lets each player pick a default colour code for their chat lines and emotes, applied automatically when they post commentary that does not already start with a colour code. |
| ❌ | ⚪ | ❌ | [Weapon/Armour Navs (For Translators)](modules/weaponnavs.md) (`weaponnavs`) | Adds each weapon and armor in the shops as its own "Buy..." nav link with name and price, so items can be bought from the nav bar (the title says it is meant to help translators). **Incompatible:** Its "Buy" nav links cannot buy anything: Resurrection's shops buy only through their own POST form with a one-use token. |
| ❌ | 🟢 | ✅ | [Weather](modules/weather.md) (`weather`) | Picks a random weather description each game day and shows it in the villages, gardens, Shades and login page. |
| ❌ | 🔴 | ➖ | [WeatherFX](modules/weatherfx.md) (`weatherfx`) | Cosmetic add-on to Talisman's weather module: shows animated rain, snow or falling soot on the village, gardens and shades pages when the current weather matches. |
| ❌ | 🔴 | ➖ | [Who's There](modules/whosthere.md) (`whosthere`) | A rewrite of "Who's Here" that lists the other players currently at a chat section, shown above that section's commentary. |
| ❌ | 🟢 | ❌ | [WK DonationPoints](modules/dpafterwk.md) (`dpafterwk`) | A tiny German module that grants donation points for a flawless ("perfect") thrill-seeking forest fight. "WK" is German shorthand for Waldkampf (forest fight). **Not planned:** I'm leaving this forest fight reward out of the conversion. |

## Graveyard

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ❌ | [Brimstone Cave](modules/bcave.md) (`bcave`) | A flavour location in the Shades with nine pointless activities to pass the time while dead. **Not planned:** Filler text with nine pointless activities. |
| ❌ | 🟡 | ❌ | [Casper RPS](modules/casper.md) (`casper`) | A rock-paper-scissors game against a spirit, for dead players in the Shades. **Not planned:** The same rock-paper-scissors game as `casperhh`, which runs it in the Haunted House, and I decided not to offer holiday modules on Resurrection Enhanced. |
| ❌ | 🟢 | ✅ | [Configure Torments](modules/tormentsconfig.md) (`tormentsconfig`) | Changes how many graveyard torments (grave fights) players get each new day, optionally only within a dragon-kill range. |
| ❌ | 🟡 | ❌ | [Consolation Prize](modules/consolation.md) (`consolation`) | A small graveyard extra for players who end up with exactly 99 favor with Ramius and no torments left. **Not planned:** It only helps in one very narrow case. |
| ❌ | 🔴 | ➖ | [Dead City](modules/dc.md) (`dc`) | Adds a "dead city" reachable from the Shades for players with enough dragon kills: rent a Poe guide with favour, visit a gypsy for a random boon or curse, chat in the Killing Fields, and drink at a tavern. |
| ❌ | 🔴 | ➖ | [Gems Demon](modules/gemsdemon.md) (`gemsdemon`) | A shop in the Shades where dead players trade gems for favor with Ramius (`favor` per gem, default 15). |
| ❌ | 🟡 | ✅ | [Grave Speak](modules/gravespeak.md) (`gravespeak`) | Lets dead players buy, for favor, the ability to read and post in a living village's chat from the Shades ("speaks from beyond"). |
| ❌ | 🔴 | ❌ | [Graveyard Haunting](modules/graveyard_haunt.md) (`graveyard_haunt`) | The core "Haunt a foe" graveyard favour pulled out into a module for Shinobi Legends' graveyard. It is unfinished: its hooks only run for account id 7 and the haunting itself is buggy. **Not planned:** The core already has Haunt a Foe. |
| ❌ | 🟡 | ✅ | [Ramius is Pleased](modules/ramiuspleased.md) (`ramiuspleased`) | An admin-switchable "Ramius is pleased" mode. |
| ❌ | 🟡 | ❌ | [Ramius liebling](modules/ramiusdarling.md) (`ramiusdarling`) | A small flavour module that shows a gravestone naming the player with the most resurrections as "Ramius' Darling" (Ramius Liebling). Text is German. **Not planned:** It is only a decoration, with no gameplay. |
| ❌ | 🔴 | ➖ | [Ramius' Blessing](modules/gravebless.md) (`gravebless`) | A favor sink in the graveyard: for a large amount of favor (default 500), the death overlord blesses the player's armor or weapon for the rest of the dragon kill, with a small chance of a curse instead. |
| ❌ | 🟡 | ✅ | [Ramius' Crystals](modules/ramcry.md) (`ramcry`) | A gem-for-favour exchange: players give Ramius a gem and receive a random amount of favour, a limited number of times per day. |
| ❌ | 🔴 | ➖ | [Soul Doodads](modules/souldoodad.md) (`souldoodad`) | A graveyard "gem" equivalent: dead players sometimes find doodads when they win graveyard torments, and can trade them to the death overlord for extra torments. |
| ❌ | 🔴 | ❌ | [The Dark Den](modules/darkden.md) (`darkden`) | A hidden Necromancer's shop for Dark Arts players: find a token at a sepulcher in the cemetery, then use it at the Dark Horse Tavern to reach a shop selling specialty training, Ramius favour, curses on other players, extra PvP fights, combat items and a permanent "Dark Pact" with Ramius. **Not planned:** Needs `cemetery`, which is not planned, and has a gem-duplication exploit. |
| ❌ | 🟢 | ❌ | [The Graveyard Clock](modules/graveclock.md) (`graveclock`) | Meant to show dead players, in the graveyard description, how long until the next game day. **Not planned:** The game already shows the time to the next new day in the page footer. |
| ❌ | 🔴 | ➖ | [Tunnel](modules/tunnel.md) (`tunnel`) | Gives dead players another way out of the Shades: pay torments to climb Hades' tunnel, with a random outcome that may resurrect them, send them back, cost them favor, or make them fight a monster for their freedom. |

## Graveyard Specials

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ❌ | [Altar of Ramius](modules/ramiusaltar.md) (`ramiusaltar`) | A simple graveyard event: the dead player relights a candle at an altar to Ramius and gains a little favour. **Not planned:** It is a simple graveyard event that only gives a little favor. |
| ❌ | 🟢 | ❌ | [Dead Cat](modules/deadcat.md) (`deadcat`) | A tiny graveyard event: the dead player squashes something with a tombstone; if it was a cat, Ramius is pleased. **Not planned:** This tiny graveyard event only changes a little favor with Ramius. |
| ❌ | 🟢 | ❌ | [Dieing Warrior](modules/dieingwarrior.md) (`dieingwarrior`) | A small graveyard special: a dying warrior begs for water, and the outcome randomly costs or gains the player some favor with the underworld lord. **Not planned:** This small graveyard event only gives or takes some favor. |
| ❌ | 🟢 | ❌ | [Grave Gem](modules/gravegem.md) (`gravegem`) | A graveyard special event where the dead player finds 6 gems. **Not planned:** A graveyard event that only gives 6 gems. |
| ❌ | 🟢 | ❌ | [Grave Gold](modules/gravegold.md) (`gravegold`) | A graveyard special event where the dead player finds pouches of gold. **Not planned:** A graveyard event that only gives some gold. |
| ❌ | 🟢 | ✅ | [Grave of Dragons](modules/graveofdragons.md) (`graveofdragons`) | A graveyard (Shades) special event: dead players find a cavern full of dragon bones that they can search for gold, gems and favor, at some risk to their soul points and favor. |
| ❌ | 🟢 | ❌ | [Holy Man](modules/holyman.md) (`holyman`) | A small graveyard event: a holy man repels the dead player, costing a torment and some favour with Ramius. **Not planned:** A small graveyard event that only costs a torment and some favor. |
| ❌ | 🟡 | ✅ | [Lich Encounter](modules/lichencounter.md) (`lichencounter`) | A graveyard event for dead players: a lich asks for a gem and gives a random favor in return. |
| ❌ | 🟢 | ✅ | [oasis](modules/oasis.md) (`oasis`) | A graveyard (death realm) event: a sprite at an oasis offers gold, gems or wisdom. |
| ❌ | 🟢 | ❌ | [Praying to Ramius](modules/pray.md) (`pray`) | A graveyard random event where a dead player may pray to Ramius for favor, with a one-in-three chance of losing favor instead. **Not planned:** It is a graveyard event that only gives or takes a little favor. |
| ❌ | 🟡 | ✅ | [River of Souls](modules/styx.md) (`styx`) | A graveyard (shades) special in which dead players may try to escape death, trade with an old soul, or "haunt" a random chat area of the living world. |
| ❌ | 🟡 | ✅ | [Scavenger](modules/scavenge.md) (`scavenge`) | A graveyard special where a dead player can loot a pit of bodies, with a follow-up village event in which a wraith comes back to reward or punish them. |
| ❌ | 🟢 | ❌ | [Soul Gems](modules/soulgem.md) (`soulgem`) | A tiny, purely beneficial graveyard event: a dead player finds a glowing gem that grants an extra grave fight and a little favor. **Not planned:** A tiny graveyard event that only gives an extra grave fight and a little favor. |
| ❌ | 🟢 | ❌ | [Talk Ramius](modules/talktoram.md) (`talktoram`) | A graveyard event where the dead player chats with Ramius and gains grave fights and favor. **Not planned:** A graveyard event that only gives grave fights and favor. |

## Gypsy

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ✅ | [Clanleader Secret Room (Chatroom)](modules/clanleadersecretroom.md) (`clanleadersecretroom`) | Two private chat rooms behind the Gypsy's curtain for clan leaders and founders of all clans. |
| ❌ | 🔴 | ❌ | [Find the crimson leaf clover!](modules/crimsonleaf.md) (`crimsonleaf`) | A monthly PvP "capture the item" contest: one unique Crimson Leaf Clover item exists, it changes hands in PvP, and whoever holds it at the end of the month is recorded as winner. In the last week of the month the holder can be attacked even when normally protected. **Not planned:** It only matters with the Inventory system (`inventory`), which is not converted. |
| ❌ | 🟡 | ✅ | [Gypsy Addon - Poison Healing](modules/antidote.md) (`antidote`) | Lets the Gypsy sell an antidote that removes a named "poison" buff and fully heals the player. |
| ❌ | 🔴 | ❌ | [Gypsy Addon - Spring a Soul](modules/springsoul.md) (`springsoul`) | Adds a "Free a Soul" option to the Gypsy's tent: for a gem price the player can give a dead player 100 favor with Ramius so they can resurrect. **Not planned:** It lets a player pay gems to give another favor, and its player search has an SQL injection. |
| ❌ | 🟢 | ❌ | [Jounin Secret Room (Chatroom)](modules/jouninsecretroom.md) (`jouninsecretroom`) | Two private chat rooms behind the gypsy's tent for players with 8+ dragon kills ("Jounin" rank on Shinobi Legends). In this version the rooms are closed and only show a notice. **Not planned:** A copy of `clanleadersecretroom` gated by dragon kills, and its rooms never open because of a bug. |
| ❌ | 🔴 | ❌ | [Show the Crimson Leaf Clover in HOF](modules/hofcrimsonleaf.md) (`hofcrimsonleaf`) | Adds a Hall of Fame page listing the monthly winners recorded by the `crimsonleaf` (Crimson Leaf Clover) module. **Not planned:** Only matters with the Inventory system (`inventory`), which is not converted. |

## Haunted House

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Casper RPS Game - Haunted House](modules/casperhh.md) (`casperhh`) | A rock-paper-scissors game against the ghost Casper, played from a room of the Haunted House module. No stakes. **Not planned:** I'm not offering holiday modules on Resurrection Enhanced, and this Haunted House game is one of them. |
| ❌ | ⚪ | ❌ | [Pumpkin Carving - Haunted Castle](modules/pumpkinhouse.md) (`pumpkinhouse`) | A Halloween pumpkin-carving contest in the Haunted House garden. Pay a little gold to carve, with a chance to win gold back and a 1-in-30 chance to have your pumpkin displayed in the village. **Incompatible:** Its `pumpkinloc` setting uses the `location` type, which Resurrection Enhanced's settings check does not accept, so its settings page always answers "Invalid or stale settings.". |
| ❌ | 🔴 | ❌ | [Trick or Treat - Haunted House](modules/trickortreathh.md) (`trickortreathh`) | A Halloween room inside the Haunted House: the player knocks on a locked door, meets one of nine monsters and gets a random "trick" (bad) or "treat" (good) outcome. Several outcomes are harsh (death, losing all gold) and there is no daily limit. **Not planned:** It is a Halloween module, and I'm leaving holiday modules off Resurrection Enhanced. |

## Holiday Texts

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ❌ | [Holiday - ALL CAPS day](modules/holiday_allcaps.md) (`holiday_allcaps`) | A holiday text filter that turns all game text into capital letters on one day of the year (default October 22, "Caps Lock Day"). **Not planned:** I'm not offering holiday modules on Resurrection Enhanced, and this text filter is one. |
| ❌ | 🟡 | ❌ | [Holiday - April Fool's day](modules/holiday_fools.md) (`holiday_fools`) | On April 1 (configurable), rewrites game text into Swedish-Chef style "bork bork" speech. **Not planned:** I decided not to offer this April Fools filter, or other holiday modules, on Resurrection Enhanced. |
| ❌ | 🟡 | ❌ | [Holiday - Christmas](modules/holiday_xmas.md) (`holiday_xmas`) | During a date window (default December 15–25), re-themes game text for Christmas: the forest becomes the Winter Wonderland, the dragon the Abominable Snowman, and so on. **Not planned:** I decided not to offer holiday modules like this Christmas theme on Resurrection Enhanced. |
| ❌ | 🟡 | ❌ | [Holiday - JCP's Birthday (l33t speak)](modules/holiday_leet.md) (`holiday_leet`) | On April 28 (JCP's birthday, configurable), rewrites game text into "l33t speak" with deliberate typos. **Not planned:** Holiday text filters like this one are not something I'm offering on Resurrection Enhanced. |
| ❌ | 🟡 | ❌ | [Holiday - Talk like a Pirate day](modules/holiday_pirate.md) (`holiday_pirate`) | On September 19 (Talk Like a Pirate Day, configurable), rewrites game text into pirate speak. **Not planned:** I'm leaving this holiday filter out, along with the other seasonal modules, on Resurrection Enhanced. |
| ❌ | 🟡 | ❌ | [Holiday - Talk like a Troll day](modules/holiday_troll.md) (`holiday_troll`) | A holiday text filter that rewrites game text in "troll speak" on one day (default September 19). **Not planned:** It is a holiday module, and I'm not offering those on Resurrection Enhanced. |
| ❌ | 🟡 | ❌ | [Holiday - Thanksgiving](modules/holiday_thanksgiving.md) (`holiday_thanksgiving`) | A holiday text filter that swaps game words for Thanksgiving jokes on one day (default November 24). **Not planned:** I decided not to offer holiday modules such as this Thanksgiving filter on Resurrection Enhanced. |

## Holidays/Christmas

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Holiday Christmas Gift Shop (timelocked)](modules/xmasshoppe.md) (`xmasshoppe`) | The core holiday gift shop, in Shinobi Legends' copy: before Christmas players buy gifts for other players, and from Christmas Day they open their presents at the `stocking` module's fireplace, plus an optional free gift from "Santa". This copy only shows the shop in the village Sunagakure, and it trusts prices sent back in the form. **Not planned:** I'm not offering holiday modules on Resurrection Enhanced, and this is a Christmas gift shop. |
| ❌ | 🟡 | ❌ | [Merry Christmas](modules/merry_xmas.md) (`merry_xmas`) | Shows a big rainbow-animated "Merry Christmas, <player name>!" banner on the login (index) page while active. **Not planned:** I'm leaving out Christmas along with every other holiday or seasonal module on Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [Santa Neji](modules/santaneji.md) (`santaneji`) | A one-time Christmas event for Shinobi Legends where "Santa Neji" lets each player pick one large present (gold, gems, turns, PvP fights, donation points and more). The rewards are very generous and several options depend on other Shinobi Legends modules; enable it only for a holiday and review the amounts first. **Not planned:** It is a Shinobi Legends Christmas event, and several of its options depend on other Shinobi Legends modules that are not converted. |
| ❌ | 🔴 | ❌ | [The Grinch Miniboss](modules/thegrinch.md) (`thegrinch`) | A Christmas "Winter Challenge" arena reached from the forest, with 12 difficulty tiers of level-19 boss creatures plus minions, item loot, and a per-tier hall of fame shown in the village. Built on a copy of Shinobi Legends' "Elite Forest" and needs specially prepared creatures and inventory items. **Not planned:** Naruto or Bleach content for a system that is not converted or not planned. |
| ❌ | 🔴 | ❌ | [Winter Snow on HP (timelocked)](modules/wintersnow_home.md) (`wintersnow_home`) | Decorates the login (home) page with falling snow during a date window, and with fireworks on the day after it ends (New Year's Day with the defaults). Purely cosmetic. **Not planned:** It only runs inside a holiday date window, and I'm not offering holiday modules on Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [Xmas Discount on mounts (timelocked)](modules/xmasdiscount.md) (`xmasdiscount`) | Lowers the gold and gem price of mounts at the stables during a configurable date window (by default December 24–27). **Not planned:** It is a Christmas sale, and I'm not offering holiday modules on Resurrection Enhanced. |

## Holidays/Easter Holiday

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Eggbert](modules/eggbert.md) (`eggbert`) | A seasonal Easter shop: in the weeks before 27 April a chicken-like vendor sets up in one village and buys one Easter egg item per player per year for donation points or gems. **Not planned:** Only matters with the Inventory system (`inventory`), which is not converted. |

## Holidays/Forest Specials

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ❌ | [Find Fools Gold](modules/findfoolgold.md) (`findfoolgold`) | An April Fools' joke event: on 1 April players "find" a huge random amount of gold and gems, then learn it was a prank. Nothing is actually awarded. **Not planned:** Only flavour or a joke, with no gameplay. |

## Holidays/Halloween

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Halloween Ghosts by Yvo (timelocked)](modules/halloweenghosts.md) (`halloweenghosts`) | A short Halloween forest event, active only between set dates, about the ghosts of a brother and sister who died apart in the "Third Great Ninja War". Meeting both peacefully reunites them; attacking one is a very hard fight. The text is written for the Naruto-themed Shinobi Legends game. **Not planned:** I'm not offering holiday or seasonal events like this Halloween one on Resurrection Enhanced. |
| ❌ | 🟢 | ❌ | [Halloween Surprise](modules/halloween.md) (`halloween`) | A Halloween PvP free-for-all: everyone gets at least 30 PvP fights a day, every player can be attacked from anywhere, and some PvP attacks turn into a fight against a Halloween monster. There is no date check, so it is active whenever the module is enabled. **Not planned:** I'm not offering Halloween modules on Resurrection Enhanced, so this one is staying out. |
| ❌ | 🟢 | ❌ | [Halloween XP (timelocked)](modules/halloween_xp.md) (`halloween_xp`) | Gives a percentage experience bonus on forest victories during a date range and shows a "Happy Halloween" buff as a reminder. **Not planned:** I decided not to offer seasonal modules like this Halloween bonus on Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [Haunted House](modules/hauntedhouse.md) (`hauntedhouse`) | A Halloween hub area reached from the village gates: a set of descriptive rooms with chat sections that link out to other Halloween modules (gravestones, pumpkin patch, trick-or-treat door, Casper's games). On its own it is mostly text and commentary. **Not planned:** This Halloween hub falls under my decision not to offer holiday or seasonal modules on Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [Holiday - Monsters at Halloween](modules/halloween_monsters.md) (`halloween_monsters`) | During a set date range, replaces the names, weapons and messages of forest enemies with Halloween monsters (ghosts, zombies, witches and so on), with a picture for each. The default dates make it never activate until the admin sets them. **Not planned:** Seasonal modules such as this Halloween monster set are not on my list for Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [The Pumpkin King in the Forest](modules/pumpkinking.md) (`pumpkinking`) | A Halloween forest event where the "Pumpkin King" demands candy. Players who give candy items receive random Halloween-class items in return. **Not planned:** Only matters with the Inventory system (`inventory`), which is not converted. |

## Holidays/Holiday Texts

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ❌ | [Holiday - Talk like Naruto](modules/holiday_naruto.md) (`holiday_naruto`) | A joke text filter based on the core "Talk like a Pirate" holiday: between two dates the game's output is rewritten with Naruto-style nicknames and verbal tics. **Not planned:** Only useful on Shinobi Legends (a Naruto-themed server): a text filter that rewrites the game's output with Naruto nicknames. |

## Holidays/Lunar New Year

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Meet the Kirin (Lunar New Year) (fixed dates till 2043, when I retire)](modules/lunarnewyear.md) (`lunarnewyear`) | A Lunar New Year module: during the festival players get a "Lucky Red Envelope" of gold every new day and can meet the legendary Kirin once in the forest for a random reward. It uses a +nb/NB-Core class (`Lotgd\Battle`) and will not run unchanged on a DragonPrime 1.1.x core. **Not planned:** Lunar New Year is a seasonal festival, and I decided against holiday modules on Resurrection Enhanced. |

## Holidays/Thanksgiving

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Thanksgiving Special Treat in the village](modules/thanksgiving.md) (`thanksgiving`) | A seasonal village event: the player suddenly finds themselves at a Thanksgiving table and is healed to full HP. Meant to be activated only around Thanksgiving. **Not planned:** I'm not planning to offer holiday modules like this Thanksgiving event on Resurrection Enhanced. |

## House System

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Estate Breakin](modules/estbreak.md) (`estbreak`) | Add-on for the `house` estate system that lets players break into estates: either PvP-attack players sleeping in their estates or steal gold/gems from estate treasure chests, usually after beating an Estate Guardian. **Not planned:** I decided not to convert the House System or its add-ons; the best ideas are kept for Dwellings ([#277](https://github.com/Dragonsys/lotgd-modules/issues/277)). |
| ❌ | 🔴 | ❌ | [Estate Storage](modules/storage.md) (`storage`) | Adds a purchasable storage room to a player's house where they can swap a stored weapon/armor and stash trade goods from the trading module. **Not planned:** I decided not to convert the House System or its add-ons; the best ideas are kept for Dwellings ([#277](https://github.com/Dragonsys/lotgd-modules/issues/277)). |
| ❌ | 🔴 | ❌ | [House Rooms](modules/houserooms.md) (`houserooms`) | The framework of the "house pack": adds Bedroom, Bathroom, Kitchen, Lounge, Cellar and Garden rooms to houses of the House System. **Not planned:** This is the framework for the House System's add-ons, and I decided not to convert the House System or any of them. The best ideas are kept for Dwellings ([#277](https://github.com/Dragonsys/lotgd-modules/issues/277)). |
| ❌ | 🔴 | ❌ | [House Rooms - Bathroom](modules/housebathroom.md) (`housebathroom`) | Fills the House Rooms bathroom: a bath that removes body odour and a toilet that empties the bladder (for Lonny Luberts' odor and bladder modules) and shows the latest news. **Not planned:** I'm not converting the House System or its add-ons, and this bathroom is one of them. The best ideas are kept for Dwellings ([#277](https://github.com/Dragonsys/lotgd-modules/issues/277)). |
| ❌ | 🔴 | ❌ | [House Rooms - Bedroom Vault](modules/housebedroomvault.md) (`housebedroomvault`) | Moves the House System's gold/gem chest (and optionally the Sleep/logout link) into the bedroom as a "Vault". **Not planned:** This vault is an add-on for the House System, which I decided not to convert; the best ideas are kept for Dwellings ([#277](https://github.com/Dragonsys/lotgd-modules/issues/277)). |
| ❌ | 🔴 | ❌ | [House Rooms - Cellar](modules/housecellar.md) (`housecellar`) | Fills the House Rooms cellar with a once-a-day random encounter and an optional secret tunnel that teleports the player to admin-chosen module locations. **Not planned:** The cellar belongs to the House System, and I decided not to convert that system or any of its add-ons. The best ideas are kept for Dwellings ([#277](https://github.com/Dragonsys/lotgd-modules/issues/277)). |
| ❌ | 🔴 | ❌ | [House Rooms - Kitchen](modules/housekitchen.md) (`housekitchen`) | Fills the House Rooms kitchen with meals that reduce hunger (Lonny Luberts' usechow module) at the cost of forest fights, and a jar of risky "Power Cookies". **Not planned:** I'm leaving the House System and its add-ons unconverted, kitchen included. The best ideas go into Dwellings ([#277](https://github.com/Dragonsys/lotgd-modules/issues/277)). |
| ❌ | 🔴 | ❌ | [House Rooms - Lounge Keycutter](modules/houseloungekeys.md) (`houseloungekeys`) | Moves key handling of the House System into the lounge as a "Keycutter": the owner can give and withdraw house keys there. **Not planned:** This is an add-on for the House System, which I decided not to convert, and the best ideas are kept for Dwellings ([#277](https://github.com/Dragonsys/lotgd-modules/issues/277)). |
| ❌ | 🔴 | ❌ | [House System](modules/house.md) (`house`) | A player housing system: players build a house in a village, extend it, store gold and gems in a chest, give keys to friends, chat inside and log out ("sleep") there. **Not planned:** Would need a full rewrite: form values go straight into SQL in three places, it uses PHP functions removed in PHP 7 (`mysql_*`, `ereg_replace`), and it creates MyISAM tables. The best ideas are kept for Dwellings ([#277](https://github.com/Dragonsys/lotgd-modules/issues/277)). |

## Images

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ❌ | [Log Slow Modules](modules/logslowmodules.md) (`logslowmodules`) | A tiny debugging helper from Shinobi Legends that writes a debug line when a module is reported as slow. It does nothing on a standard core. **Not planned:** Its hook only fires on the Shinobi Legends core, so it does nothing elsewhere. |

## Incity

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Beach - Sandcastle Contest](modules/beach_sandcastle.md) (`beach_sandcastle`) | A daily gold gamble at the Beach Resort (a reskin of the Pumpkin Carving Contest), plus an option to trample other people's sandcastles. **Not planned:** I'm not offering holiday or seasonal modules on Resurrection Enhanced, and this contest falls under that. |
| ❌ | 🟡 | ➖ | [Beach Resort](modules/beach.md) (`beach`) | A beach location in one village that other modules can add shops, activities and random events to. |
| ❌ | 🔴 | ➖ | [Mermaid's Rock (Beach)](modules/beach_mermaid.md) (`beach_mermaid`) | A gem-offering shrine at the Beach Resort, based on the core forest fairy: throw a gem into the sea for a random blessing from the water dragon. |

## Informativ

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ❌ | [Impressum](modules/impressum.md) (`impressum`) | Adds a German-style legal notice ("Impressum") page linked from the login page, showing the server operator's name, address and contact details as required by German law (TDG/MDStV) at the time. **Not planned:** The game's About page already has a field for the server operator's own text. |

## Inn

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ❌ | [Additional Inn Chat topics](modules/innchat.md) (`innchat`) | Adds extra topics to the inn's "people are talking about..." chatter, including a random player or training master. **Not planned:** It is not planned as a conversion, because a clean-room rewrite replaces it. Replaced by [Taproom Tales](modules/taproomtales.md) (`taproomtales`), a new inn module that merges it with the inn's back door and gives the patrons more to say. |
| ❌ | 🔴 | ➖ | [Arcade Game](modules/arcadegame.md) (`arcadegame`) | An arcade machine in the inn. |
| ❌ | 🔴 | ➖ | [Billboard](modules/billboard.md) (`billboard`) | A notice board in the inn where each player can pin one short offer per game day. Posts expire after a set number of days, and there is a chat area under the board. |
| ❌ | 🔴 | ➖ | [Breakin Module](modules/breakin.md) (`breakin`) | Adds a hidden back door to the inn, reached from the capital's stables, letting players with PvP fights left try to sneak in and attack sleeping inn guests. |
| ❌ | 🔴 | ➖ | [Cedrik's Lottery](modules/lottery.md) (`lottery`) | A daily lottery run from the inn. |
| ❌ | 🔴 | ❌ | [Cedrik's lottery](modules/donationlottery.md) (`donationlottery`) | A version of the core village lottery that is bought with gold but pays out donation points. Players pick four digits; if their digits match the daily draw (in any order) they share the jackpot. **Not planned:** I'm leaving Cedrik's lottery unconverted. |
| ✅ | — | 📦 | [Cedrik's Potion Shop](modules/cedrikspotions.md) (`cedrikspotions`) | Modular version of the classic "give Cedrik gems for a potion" bartender option in the inn. |
| ❌ | 🔴 | ❌ | [Christmas Stocking](modules/stocking.md) (`stocking`) | A seasonal inn fireplace with its own chat area. **Not planned:** I'm not offering holiday modules on Resurrection Enhanced, and a Christmas fireplace is exactly that. |
| ✅ | — | 📦 | [Dag Durnick Bounties](modules/dag.md) (`dag`) | Core bounty system. |
| ❌ | ⚪ | ❌ | [Drink DK Requirement](modules/drinksreq.md) (`drinksreq`) | Lets the admin restrict individual Exotic Drinks to a range of dragon kills. **Incompatible:** Resurrection's drinks editor cannot save per-drink settings, so its limits always stay 0. |
| ✅ | — | 📦 | [Exotic Drinks](modules/drinks.md) (`drinks`) | Core drinks and drunkenness system for the inn bar. |
| ❌ | 🔴 | ❌ | [Flirt with Others](modules/flirt.md) (`flirt`) | Player-to-player flirting at the Inn: send one flirt a day to an unmarried player of the opposite sex, who can accept or ignore it for an experience gain or loss. **Not planned:** I'm leaving this one out. It only plugs into a marriage module, and the marriage modules are not planned either. |
| ❌ | 🔴 | ➖ | [Free Ale](modules/freeale.md) (`freeale`) | Players can pay for a round of ale at the Inn bar; the paid ales are then free for other players (one free ale per player per day). |
| ❌ | 🟡 | ❌ | [Inn Backdoor](modules/backdoor.md) (`backdoor`) | A flavour link in the inn: open the back door and see one of fifteen small random scenes, a few of which give or take a trifle. **Not planned:** It is not planned as a conversion, because a clean-room rewrite replaces it. Replaced by [Taproom Tales](modules/taproomtales.md) (`taproomtales`), a new inn module that merges it with the extra inn chatter and has sixteen new scenes behind the door. |
| ❌ | 🔴 | ➖ | [Inn Cellar](modules/cellar.md) (`cellar`) | Adds an explorable cellar to the inn with a daily number of "cellar moves". |
| ❌ | 🔴 | ❌ | [Kneipenerweiterungen (Inn Extensions)](modules/kneipenerweiterung.md) (`kneipenerweiterung`) | German-language additions to the inn: buy a round of free ale for everyone, die of alcohol poisoning when too drunk, and a paid bulletin board ("Schwarzes Brett") shown in the inn description. **Not planned:** I decided against converting these inn additions. |
| ❌ | 🟡 | ✅ | [Low Spirits](modules/lowspirits.md) (`lowspirits`) | An inn option where players pay gems to go upstairs with a named companion to raise their daily spirits, which also gives extra forest fights. |
| ✅ | — | 📦 | [Seth the Bard's Songs](modules/sethsong.md) (`sethsong`) | The classic "Listen to Seth the Bard" option at the inn, moved into a module. |
| ❌ | 🔴 | ❌ | [Six's Super Six](modules/supersix.md) (`supersix`) | A scratch-off lottery card sold at the inn: six numbers 1–6 are compared with six scratched numbers and matches pay out gold. **Not planned:** I have no plans to convert this scratch-off card. |
| ❌ | — | ✨ | [Taproom Tales](modules/taproomtales.md) (`taproomtales`) | A new inn module with two parts: the patrons gossip about two dozen new things, among them the village, a training master, the weather and now and then another player, and a back door in the inn opens on one of sixteen small scenes in the yard, four of which give or take a trifle a few times a day. A clean-room rewrite of `innchat` and `backdoor`, in [enhanced/](../enhanced/taproomtales/README.md). |
| ❌ | 🟡 | ❌ | [The Thieves Den and Upstairs](modules/thiefden.md) (`thiefden`) | Lets players prowl the Inn's upstairs corridors for random good and bad outcomes, including Cedrik's storeroom and a hidden thieves' shop run by Randall that sells combat items, a gold-boosting gem, extra PvP fights and Thief Skills training. **Not planned:** A hidden thieves' den whose prowling adds little. |
| ✅ | — | 📦 | [Violet and Seth Lovers](modules/lovers.md) (`lovers`) | The core inn romance system: male players flirt with Violet (the barmaid), female players with Seth (the bard), gaining or losing charm and eventually marrying them. |

## Inn Specials

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ❌ | [Crying Lady](modules/crying.md) (`crying`) | An inn event that pays off the diamond ring found by breaking into the inn (`breakin` module). **Not planned:** It does nothing without the unconverted `breakin` ring and its event chain. |
| ❌ | 🟡 | ✅ | [Drunkard](modules/drunkard.md) (`drunkard`) | Small inn event: a drunk patron bumps into the player, who either gets ale spilled on them (lose 1 charm) or helps him to a chair (gain 1 charm). |
| ❌ | 🟡 | ✅ | [Shady Salesman](modules/salesman.md) (`salesman`) | An inn special event where a shady salesman offers a mystery item for gold. |
| ❌ | 🟡 | ✅ | [Sneeze](modules/sneeze.md) (`sneeze`) | An inn event where a sick patron sneezes on the player, who wakes up next day with a cold (a defense penalty). |

## Inventory

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Basic Item Shop](modules/basicitemshop.md) (`basicitemshop`) | "The Loiterer", a village shop for the item system that buys and sells items of class "Loot". |
| ❌ | 🔴 | ➖ | [Creature Item Drop](modules/creaturedrop.md) (`creaturedrop`) | Lets each creature drop one inventory item with a set chance when defeated. |
| ❌ | 🔴 | ❌ | [EGW Inventory Core](modules/inv.md) (`inv`) | The core of Gary Hartzell's "Earth Gone Wrong" inventory system: a backpack page that lists items, plus shared include files that each item module uses for buy, take, use and drop pages. Each item is its own module (e.g. `item_bottle_water`). It was built for the author's own server and calls an EGW library that is not included, so the backpack page fails on a stock server. **Not planned:** This is the core of a rival item system, and it calls a library that is not included. |
| ❌ | 🔴 | ➖ | [Find Loot](modules/findloot.md) (`findloot`) | Part of Christian Rutsch's item/inventory system: after winning a forest or travel fight, the player may find a random "Loot" item on the creature's body. |
| ❌ | 🔴 | ➖ | [Inventory Basic System](modules/inventory.md) (`inventory`) | The core of Christian Rutsch's item system: database tables for items, player inventories and item buffs, an admin Item Editor, and hooks that let items be used from the forest, village, shades, training ground, fight menu and at new day. |
| ❌ | 🔴 | ➖ | [Inventory Popup System](modules/inventorypopup.md) (`inventorypopup`) | Adds an "Open Inventory" link to the character stats that opens a popup listing the player's items, with buttons to equip/unequip, activate and drop them. |
| ❌ | 🔴 | ➖ | [Stat changing values for items](modules/inv_statvalues.md) (`inv_statvalues`) | An item-system add-on that lets items raise attack, defense and max hitpoints while equipped. |

## Items

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Item Mixer](modules/itemmixer.md) (`itemmixer`) | A crafting workshop: players who own recipe items and the listed ingredients can forge a new item for gold. Built on the Shinobi Legends inventory module; recipes and ingredients must be set up by the admin in the database. |

## Items: Food

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Item: Bottle of Water](modules/item_bottle_water.md) (`item_bottle_water`) | A sample item for the EGW inventory system: a bottle of water that restores 1 stamina in the separate EGW stamina system. It is incomplete (there is no way to buy it) and, because of `override_forced_nav`, anyone can use it any number of times. **Not planned:** It is a sample item for that rival item system, which depends on a library that is not included. |

## Jail

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Jail Break](modules/jailbreak.md) (`jailbreak`) | Lets a jailed player dig an escape tunnel. **Not planned:** Needs `jail`, and punishes uninvolved players. |
| ❌ | 🔴 | ❌ | [The Jail](modules/jail.md) (`jail`) | A jail and court system for wanted or evil characters. **Not planned:** A player jail and court system that doesn't fit the game. |
| ❌ | 🔴 | ❌ | [Visit a foe](modules/jailvisit.md) (`jailvisit`) | Adds PvP inside the jail: players can attack sleeping characters who are in jail, optionally having to beat the sheriff first or afterwards. **Not planned:** PvP against prisoners; needs `jail`, which is not planned. |

## Joke

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ❌ | [Big Red Button](modules/bigredbutton.md) (`bigredbutton`) | A joke module that takes over every village and forest page with a single "SLAY DRAGON" button. **Not planned:** A one-day gag with no gameplay that also blocks play. |

## Kampfspezialisierung

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Kampfspezialisierung - Grundkampfarten](modules/fightspec_base.md) (`fightspec_base`) | German add-on for Eliwood's fighting-specialisation system (elis_fightspec) that provides the two basic fighting styles, sword fighting (Schwertkampf) and axe fighting (Axtkampf). **Not planned:** Two flavour-only styles for `elis_fightspec`, which is not planned. |

## Lenny's Modules

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [vonrohr](modules/vonrohr.md) (`vonrohr`) | A German joke forest event: the player meets two Swiss TV personalities (Roman Kilchsperger and Chris von Rohr) who insist on performing their show. **Not planned:** A German joke about two TV personalities. |

## Libraries

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ❌ | [Library Module for Date mechanics (on/off) for use in modules](modules/datemanager.md) (`datemanager`) | A helper library with no game content. Seasonal modules (Halloween Ghosts, Winter Snow on HP) use it to check whether today falls inside a yearly date window. Install and activate it if one of those modules is used. **Not planned:** It is a date helper with no content of its own, and only unconverted seasonal modules use it. |

## Library

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Author's Alcove (Book)](modules/book_authorguide.md) (`book_authorguide`) | A one-page "book" for the Library module telling players they can submit their own stories or poems by petition. **Not planned:** I'm not converting the Author's Alcove. |
| ❌ | 🔴 | ❌ | [Brother and Sister](modules/book_brotherandsister.md) (`book_brotherandsister`) | A book for the Library module: the Grimm fairy tale "Brother and Sister", readable by players with a library card, with a chance of an experience bonus. **Not planned:** I'm leaving this book out of the conversion work. |
| ❌ | 🔴 | ❌ | [Cinderella](modules/book_cinderella.md) (`book_cinderella`) | A Library add-on that puts the Brothers Grimm tale "Cinderella" on the Library shelves. **Not planned:** The story stays in the archive only. |
| ❌ | 🔴 | ❌ | [Clever Elsie](modules/book_cleverelsie.md) (`book_cleverelsie`) | A Library add-on that puts the Brothers Grimm tale "Clever Elsie" on the Library shelves. **Not planned:** I won't be bringing Clever Elsie across. |
| ❌ | 🔴 | ❌ | [Clever Hans](modules/book_cleverhans.md) (`book_cleverhans`) | A Library add-on that puts the Brothers Grimm tale "Clever Hans" on the Library shelves. **Not planned:** I have no plans to convert this book. |
| ❌ | 🔴 | ❌ | [Courting Ione - A Love Ballad](modules/book_ione.md) (`book_ione`) | A Library add-on book: a seven-page ballad by Enderandrew (T. J. Brumfield) about a fisherman, O'Connor/Erik, courting a dancer named Ione. **Not planned:** I won't be bringing the Ione ballad across. |
| ❌ | 🔴 | ❌ | [Fairies (Book)](modules/book_fairies.md) (`book_fairies`) | A lore book for the Crying Fairy quest: a four-chapter guide "All About Fairies" in the Library, visible only to players who have accepted the Crying Fairy's quest. **Not planned:** I'm leaving the fairy lore book unconverted. |
| ❌ | 🔴 | ❌ | [Faithful John](modules/book_faithfuljohn.md) (`book_faithfuljohn`) | A Library add-on that puts the Brothers Grimm tale "Faithful John" on the Library shelves. **Not planned:** I'm not taking this one forward. |
| ❌ | 🔴 | ❌ | [Famous Quotes (book)](modules/book_quotes.md) (`book_quotes`) | A Library add-on book: seven pages of famous quotations (Emerson, Helen Keller and others), compiled by Enderandrew (T. J. Brumfield). **Not planned:** I have no plans to convert the quotations book. |
| ❌ | 🔴 | ❌ | [Farmies' Guide To The Lands (Book)](modules/book_newbieguide.md) (`book_newbieguide`) | A short beginner's guide "book" for the Library module with six gameplay tips. **Not planned:** I'm not converting the beginner's guide. |
| ❌ | 🔴 | ❌ | [Fitcher's Bird](modules/book_fitchersbird.md) (`book_fitchersbird`) | A Library add-on that puts the Brothers Grimm tale "Fitcher's Bird" on the Library shelves. **Not planned:** I'm not converting Fitcher's Bird. |
| ❌ | 🔴 | ❌ | [Frau Trude](modules/book_frautrude.md) (`book_frautrude`) | A Library add-on that puts the Brothers Grimm tale "Frau Trude" on the Library shelves. **Not planned:** This tale stays on the archive shelf. |
| ❌ | 🔴 | ❌ | [Godfather Death](modules/book_godfatherdeath.md) (`book_godfatherdeath`) | A Library add-on that puts the Brothers Grimm tale "Godfather Death" on the Library shelves. **Not planned:** I'm leaving this book out of the conversion work. |
| ❌ | 🔴 | ❌ | [Hansel and Gretel](modules/book_hanselandgretel.md) (`book_hanselandgretel`) | A Library add-on that puts the Brothers Grimm tale "Hansel and Gretel" on the Library shelves. **Not planned:** Hansel and Gretel remains an archived module. |
| ❌ | 🔴 | ❌ | [How Do You...](modules/book_howdoyou.md) (`book_howdoyou`) | A Library add-on that puts a short untitled love poem ("How do you explain? How do you describe?...", credited to "Unknown") on the Library shelves under the "Grimms Fairy Tales" heading. **Not planned:** I'm not converting this poem. |
| ❌ | 🔴 | ❌ | [Iron John](modules/book_ironjohn.md) (`book_ironjohn`) | A Library add-on that puts the Brothers Grimm tale "Iron John" on the Library shelves. **Not planned:** I'm not converting Iron John. |
| ❌ | 🔴 | ❌ | [King Thrushbeard](modules/book_kingthrushbeard.md) (`book_kingthrushbeard`) | A Library add-on that puts the Brothers Grimm tale "King Thrushbeard" on the Library shelves. **Not planned:** This tale stays on the archive shelf. |
| ❌ | 🔴 | ❌ | [Lazy Harry](modules/book_lazyharry.md) (`book_lazyharry`) | A Library add-on that puts the Brothers Grimm tale "Lazy Harry" on the Library shelves. **Not planned:** I'm not bringing this book to Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [Mother Holle](modules/book_motherholle.md) (`book_motherholle`) | A Library add-on that puts the Brothers Grimm tale "Mother Holle" on the Library shelves. **Not planned:** I've left Mother Holle unconverted. |
| ❌ | 🔴 | ❌ | [No Food for Jenny (Book)](modules/book_nffj.md) (`book_nffj`) | A short children's picture-book style story about Jenny the dog, added to the Library under a "Children's Section" heading. **Not planned:** I'm leaving Jenny's story in the archive. |
| ❌ | 🔴 | ❌ | [Old Sultan](modules/book_oldsultan.md) (`book_oldsultan`) | A Library add-on that puts the Brothers Grimm tale "Old Sultan" on the Library shelves. **Not planned:** I'm leaving this book out of the conversion work. |
| ❌ | 🔴 | ❌ | [Our Ladys Child](modules/book_ourladyschild.md) (`book_ourladyschild`) | A Library add-on that puts the Brothers Grimm tale "Our Ladys Child" on the Library shelves. **Not planned:** The story stays in the archive only. |
| ❌ | 🔴 | ❌ | [Rapunzel](modules/book_rapunzel.md) (`book_rapunzel`) | A Library add-on that puts the Brothers Grimm tale "Rapunzel" on the Library shelves. **Not planned:** I have no plans to convert this book. |
| ❌ | 🔴 | ❌ | [Rumpelstiltskin](modules/book_rumpelstiltskin.md) (`book_rumpelstiltskin`) | A Library add-on that puts the Brothers Grimm tale "Rumpelstiltskin" on the Library shelves. **Not planned:** Rumpelstiltskin remains an archived module. |
| ❌ | 🔴 | ❌ | [Sandemans: A brief look at their race and culture (Book)](modules/book_sandeman.md) (`book_sandeman`) | A Library lore book describing the Sandeman race (a genetically engineered warrior people by Ann Wilson), intended as background for a Sandeman race module. **Not planned:** I'm not converting the Sandeman lore book. |
| ❌ | 🔴 | ❌ | [Staff Primer (Book)](modules/book_staffinfo.md) (`book_staffinfo`) | A staff-only "book" in the Library where the admin can write an introduction and up to eleven staff rules. **Not planned:** I'm leaving the Staff Primer unconverted. |
| ❌ | 🔴 | ❌ | [Sweet Porridge](modules/book_sweetporridge.md) (`book_sweetporridge`) | A Library add-on that puts the Brothers Grimm tale "Sweet Porridge" on the Library shelves. **Not planned:** I'm not bringing this book to Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [The Art of Roleplay (Book)](modules/book_rpginfo.md) (`book_rpginfo`) | A roleplaying guide "book" for the Library module, in seven short chapters. **Not planned:** The roleplay guide stays archived; I'm not converting it. |
| ❌ | 🔴 | ❌ | [The Crystal Ball](modules/book_crystalball.md) (`book_crystalball`) | A Library add-on that puts the Brothers Grimm tale "The Crystal Ball" on the Library shelves. **Not planned:** The Crystal Ball remains an archived module. |
| ❌ | 🔴 | ❌ | [The Donkey](modules/book_thedonkey.md) (`book_thedonkey`) | A Library add-on that puts the Brothers Grimm tale "The Donkey" on the Library shelves. **Not planned:** I've left The Donkey unconverted. |
| ❌ | 🔴 | ❌ | [The Frog King](modules/book_frogking.md) (`book_frogking`) | A Library add-on that puts the Brothers Grimm tale "The Frog King" on the Library shelves. **Not planned:** I'm not bringing this book to Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [The Godfather](modules/book_godfather.md) (`book_godfather`) | A Library add-on that puts the Brothers Grimm tale "The Godfather" on the Library shelves. **Not planned:** I've left The Godfather unconverted. |
| ❌ | 🔴 | ❌ | [The Golden Bird](modules/book_goldenbird.md) (`book_goldenbird`) | A Library add-on that puts the Brothers Grimm tale "The Golden Bird" on the Library shelves. **Not planned:** The story stays in the archive only. |
| ❌ | 🔴 | ❌ | [The Golden Goose](modules/book_goldengoose.md) (`book_goldengoose`) | A Library add-on that puts the Brothers Grimm tale "The Golden Goose" on the Library shelves. **Not planned:** I won't be bringing The Golden Goose across. |
| ❌ | 🔴 | ❌ | [The Good Bargain](modules/book_goodbargain.md) (`book_goodbargain`) | A Library add-on that puts the Brothers Grimm tale "The Good Bargain" on the Library shelves. **Not planned:** I have no plans to convert this book. |
| ❌ | 🔴 | ❌ | [The Hare's Bride](modules/book_haresbride.md) (`book_haresbride`) | A Library add-on that puts the Brothers Grimm tale "The Hare's Bride" on the Library shelves. **Not planned:** I'm not taking this one forward. |
| ❌ | 🔴 | ❌ | [The Knights Tale](modules/book_knightstale.md) (`book_knightstale`) | A Library add-on that puts Chaucer's "The Knight's Tale" (a modern verse rendering, about 2,250 lines) on the Library shelves. **Not planned:** I'm not converting The Knights Tale. |
| ❌ | 🔴 | ❌ | [The Library](modules/library.md) (`library`) | A village library: players can read books provided by other modules ("library" add-on books) and novels written by veteran players, which staff must validate first. **Not planned:** I decided not to bring the library over. |
| ❌ | 🔴 | ❌ | [The Moon](modules/book_themoon.md) (`book_themoon`) | A Library add-on that puts the Brothers Grimm tale "The Moon" on the Library shelves. **Not planned:** I'm leaving this book out of the conversion work. |
| ❌ | 🔴 | ❌ | [The Nail](modules/book_thenail.md) (`book_thenail`) | A Library add-on that puts the Brothers Grimm tale "The Nail" on the Library shelves. **Not planned:** The story stays in the archive only. |
| ❌ | 🔴 | ❌ | [The Pink](modules/book_thepink.md) (`book_thepink`) | A Library add-on that puts the Brothers Grimm tale "The Pink" on the Library shelves. **Not planned:** I won't be bringing The Pink across. |
| ❌ | 🔴 | ❌ | [The Queen Bee](modules/book_queenbee.md) (`book_queenbee`) | A Library add-on that puts the Brothers Grimm tale "The Queen Bee" on the Library shelves. **Not planned:** I won't be bringing The Queen Bee across. |
| ❌ | 🔴 | ❌ | [The Raven](modules/book_theraven.md) (`book_theraven`) | A Library add-on that puts the Brothers Grimm tale "The Raven" on the Library shelves. **Not planned:** I have no plans to convert this book. |
| ❌ | 🔴 | ❌ | [The Riddle](modules/book_theriddle.md) (`book_theriddle`) | One of the "Grimms Fairy Tales" add-on books for the Library module. **Not planned:** The Riddle remains an archived module. |
| ❌ | 🔴 | ❌ | [The Rose](modules/book_therose.md) (`book_therose`) | One of the "Grimms Fairy Tales" add-on books for the Library module. **Not planned:** I'm not taking this one forward. |
| ❌ | 🔴 | ❌ | [The Seven Ravens](modules/book_sevenravens.md) (`book_sevenravens`) | A Library add-on that puts the Brothers Grimm tale "The Seven Ravens" on the Library shelves. **Not planned:** I'm not taking this one forward. |
| ❌ | 🔴 | ❌ | [The Shroud](modules/book_theshroud.md) (`book_theshroud`) | One of the "Grimms Fairy Tales" add-on books for the Library module. **Not planned:** I'm not converting The Shroud. |
| ❌ | 🔴 | ❌ | [The Singing Bone](modules/book_singingbone.md) (`book_singingbone`) | A Library add-on that puts the Brothers Grimm tale "The Singing Bone" on the Library shelves. **Not planned:** I'm not converting The Singing Bone. |
| ❌ | 🔴 | ❌ | [The Six Swans](modules/book_sixswans.md) (`book_sixswans`) | A Library add-on that puts the Brothers Grimm tale "The Six Swans" on the Library shelves. **Not planned:** This tale stays on the archive shelf. |
| ❌ | 🔴 | ❌ | [The Three Brothers](modules/book_threebrothers.md) (`book_threebrothers`) | One of the "Grimms Fairy Tales" add-on books for the Library module. **Not planned:** This tale stays on the archive shelf. |
| ❌ | 🔴 | ❌ | [The Three Feathers](modules/book_threefeathers.md) (`book_threefeathers`) | One of the "Grimms Fairy Tales" add-on books for the Library module. **Not planned:** I'm not bringing this book to Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [The Three Spinners](modules/book_threespinners.md) (`book_threespinners`) | One of the "Grimms Fairy Tales" add-on books for the Library module. **Not planned:** I've left The Three Spinners unconverted. |
| ❌ | 🔴 | ❌ | [The Twelve Brothers](modules/book_twelvebrothers.md) (`book_twelvebrothers`) | One of the "Grimms Fairy Tales" add-on books for the Library module. **Not planned:** The story stays in the archive only. |
| ❌ | 🔴 | ❌ | [The Twelve Huntsmen](modules/book_twelvehuntsmen.md) (`book_twelvehuntsmen`) | One of the "Grimms Fairy Tales" add-on books for the Library module. **Not planned:** I won't be bringing The Twelve Huntsmen across. |
| ❌ | 🔴 | ❌ | [The White Snake](modules/book_whitesnake.md) (`book_whitesnake`) | One of the "Grimms Fairy Tales" add-on books for the Library module. **Not planned:** I have no plans to convert this book. |
| ❌ | 🔴 | ❌ | [Thumbling](modules/book_thumbling.md) (`book_thumbling`) | One of the "Grimms Fairy Tales" add-on books for the Library module. **Not planned:** I'm leaving this book out of the conversion work. |

## Library Specials

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Tome of Destruction](modules/tomeofdestruction.md) (`tomeofdestruction`) | A purely harmful random event in the Library: the player opens a cursed book and suffers one of ten penalties. |

## Lifestats

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Food Module for LoGD](modules/food.md) (`food`) | A hunger and thirst system: every new day the player starts thirsty (defense penalty) and slowly grows weaker unless they spend forest turns in a village "Picnic Area" to drink and eat. |

## Lodge

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ✅ | [Amulet of Fingol](modules/fingol.md) (`fingol`) | A Hunter's Lodge item: an amulet bought with donation points that, for a few game days, gives extra forest fights and a small attack/defence buff each morning. |
| ❌ | 🟡 | ❌ | [Amulet of Ru](modules/amuletru.md) (`amuletru`) | A Hunter's Lodge item bought with donation points. **Not planned:** A renamed rework of `fingol`, the original Lodge amulet. |
| ❌ | 🔴 | ❌ | [Bio Avatars](modules/avatar.md) (`avatar`) | Hunter's Lodge purchase that lets players pay donator points for a race/gender portrait shown at the top of their bio page. **Not planned:** Player avatar pictures are not planned; this one sells portraits from three bundled image sets for donator points. |
| ❌ | 🔴 | ❌ | [Buy a blog](modules/buyablog.md) (`buyablog`) | Lets players buy blogging permission for the MightyE Blogs module with donator points in the Hunter's Lodge, and set a blog signature. **Not planned:** It needs `mightyblogs`, which is not planned. |
| ❌ | 🟡 | ❌ | [Buy Attack](modules/buyattack.md) (`buyattack`) | Sells +1 attack for donation points in the Hunter's Lodge, meant to be limited to five per dragon kill. The author's own header comment calls it unbalancing and advises against installing it. **Not planned:** The author warns it is unbalancing, and the bonus is lost at the next dragon kill. |
| ❌ | 🔴 | ❌ | [Buy non-expiration account](modules/lodgenonexpiration.md) (`lodgenonexpiration`) | A Hunter's Lodge purchase that makes the player's account never expire, by setting the core "never expire" superuser flag. Also shows an "Eternal Ninja" label on the MoTD link. **Not planned:** I decided against converting the account-never-expires purchase. |
| ❌ | 🔴 | ❌ | [Buy travel](modules/lodgetravel.md) (`lodgetravel`) | Intended to let players spend Lodge points on extra daily travels between cities. **Not planned:** It never gives the extra travels it sells (see its page's "What it does"). `extratravels` does the same job and works, so only `extratravels` is kept (it is Not Started: it needs a rewrite to work with Villages). |
| ❌ | ⚪ | ❌ | [Chronos Gem](modules/chronosgem.md) (`chronosgem`) | A Hunter's Lodge item bought with donation points that the player can later use to get an immediate new day. **Incompatible:** Its whole purpose is an instant extra new day bought with Lodge points; core allows one new day per game day. |
| ❌ | 🔴 | ❌ | [Custom Equipment](modules/customeq.md) (`customeq`) | Hunter's Lodge purchase that lets players spend donator points to give their weapon and armour custom names. **Not planned:** I have no plans to convert the custom equipment names. |
| ❌ | 🔴 | ➖ | [Delete Commentary](modules/commentdelete.md) (`commentdelete`) | A Hunter's Lodge item: players spend donation points on "magic ink" to delete their own most recent comment anywhere in the game. |
| ❌ | ⚪ | ❌ | [Donator Skin](modules/donatorskin.md) (`donatorskin`) | Restricts any display skin whose file name contains "donator" to players who have bought access in the Hunter's Lodge, either per game day or permanently. **Incompatible:** Sells access to "donator" skins; Resurrection has one template and no skin choice. |
| ❌ | 🟡 | ❌ | [Dragon points reset](modules/dragonpoints.md) (`dragonpoints`) | A Hunter's Lodge purchase that clears a player's spent dragon points so they can redistribute them, for donation points. **Not planned:** I'm not converting the dragon points reset. |
| ❌ | 🟡 | ✅ | [Energy Potion](modules/energypotion.md) (`energypotion`) | A Hunter's Lodge item: spend donation points on a potion that usually gives one extra forest fight, sometimes none and sometimes several. |
| ❌ | 🟡 | ✅ | [Extended Mount Buff Rounds](modules/lodgemountbuff.md) (`lodgemountbuff`) | A Hunter's Lodge purchase: for donator points, the player's mount buff lasts longer (by a percentage) for a number of game days. |
| ❌ | 🔴 | ❌ | [Extra Forest Fights](modules/extrafights.md) (`extrafights`) | Hunter's Lodge (donation points) item: spend points for one extra forest fight per game day for a set number of days. **Not planned:** I'm not planning to convert this Lodge item. |
| ❌ | 🔴 | ➖ | [Extra Travels](modules/extratravels.md) (`extratravels`) | A Hunter's Lodge purchase that gives one extra city-to-city travel per game day for a set number of days, modelled on the core Extra Forest Fights lodge item. **Not started:** Needs a rewrite to work with the bundled Villages module. |
| ❌ | 🟡 | ✅ | [Extra Turns](modules/extraturns.md) (`extraturns`) | Hunter's Lodge item: players spend donation points on "vials" of 10 extra forest fights, stored and used from the forest whenever they like. |
| ❌ | 🔴 | ➖ | [Fairy Dust](modules/fairydust.md) (`fairydust`) | Hunter's Lodge item: buy bottles of fairy dust for donation points plus a gem, then use them in the forest for the same random rewards as the Forest Fairy event, optionally with a small defense buff. |
| ❌ | 🟡 | ❌ | [Golinda](modules/golinda.md) (`golinda`) | A Hunter's Lodge perk: for a daily donation-point fee, players can use Golinda, a healer charging a fraction of the normal healer's price, from the Lodge and (once paid) from the forest. **Not planned:** I'm leaving Golinda out of the conversion. |
| ❌ | 🟡 | ✅ | [Healer Discount](modules/healerdiscount.md) (`healerdiscount`) | A Hunter's Lodge item: spend donation points for a wooden token that gives a percentage discount at the healer for a number of game days. |
| ❌ | 🟡 | ✅ | [Inn Coupons](modules/inncoupons.md) (`inncoupons`) | A Hunter's Lodge perk: spend donation points for ten free inn stays, then use them from the inn's room menu. |
| ❌ | 🔴 | ❌ | [Kekkei Genkai Reset](modules/kg_reset.md) (`kg_reset`) | A Hunter's Lodge (donation points) option that lets players redistribute the reset points they have put into Kekkei Genkai bloodline abilities of the Shinobi Legends `circulum` system. **Not planned:** Naruto or Bleach content for a system that is not converted or not planned. |
| ❌ | 🔴 | ❌ | [Lodge - Account Never Expires](modules/lodgeneverexpire.md) (`lodgeneverexpire`) | Lets players buy a "never expire" flag with Lodge (donation) points, and awards it automatically to big spenders and veteran dragon slayers. **Not planned:** I chose not to convert this Lodge perk. |
| ❌ | 🔴 | ➖ | [Lodge Color Table](modules/lodge_colortable.md) (`lodge_colortable`) | Adds a colour-code reference page to the Hunter's Lodge with a box to preview text in colour. Small and harmless, but it calls an output method that stock 1.1.x does not have. |
| ❌ | 🟡 | ✅ | [Lodge DK Point Reset](modules/lodgedkpointreset.md) (`lodgedkpointreset`) | A Hunter's Lodge purchase that resets all of a player's spent dragon-kill points so they can be spent again on the next new day. The price rises with each use. |
| ❌ | 🔴 | ➖ | [Lodge Gems](modules/lodgegems.md) (`lodgegems`) | Lets players spend donator (lodge) points on gems in the Hunter's Lodge, at three configurable price tiers. |
| ❌ | 🔴 | ➖ | [Lodge Gold](modules/lodgegold.md) (`lodgegold`) | Lets players spend donator (lodge) points on gold in the Hunter's Lodge, at three configurable price tiers. |
| ❌ | 🟡 | ❌ | [Lodge Incentives](modules/lodge_incentives.md) (`lodge_incentives`) | Adds a public "Donation Incentives" page, linked from the login page, explaining donations and listing what donator (lodge) points can buy. **Not planned:** Explains donations and sets the points per dollar; the game takes no payment and the Lodge already explains contributor points. |
| ❌ | 🔴 | ❌ | [Lodge Tattoos](modules/lodgetattoos.md) (`lodgetattoos`) | Sells three extra tattoo designs in the Hunter's Lodge for donation points. Once bought, Petra the tattoo artist can ink them, and each finished tattoo gives a small permanent bonus. Note that the Purple Dragon gold bonus is miscalculated and is far larger than the setting says. **Not planned:** I'm not converting this one: it builds on the tattoos from Petra's parlour, and Petra is not planned either. |
| ❌ | 🔴 | ❌ | [Mount Naming](modules/mountname.md) (`mountname`) | A Hunter's Lodge donation-point perk that lets players give their mount a personal name, shown in the stats bar and in bios (e.g. **Not planned:** I chose not to convert this Lodge mount-naming perk. |
| ❌ | 🔴 | ➖ | [Name Armor or Weapon](modules/nameaw.md) (`nameaw`) | A Hunter's Lodge option ("Wolf Den") that lets players give their current weapon or armor a custom name for donation points. |
| ❌ | 🔴 | ❌ | [Name Color Change](modules/namecolorchange.md) (`namecolorchange`) | A Hunter's Lodge perk that lets donators recolor their character name (same letters, new color codes) once they reach a donation threshold, and again every additional block of points. **Not planned:** I decided against converting this recolouring perk. |
| ❌ | 🔴 | ❌ | [Name Colorization](modules/namecolor.md) (`namecolor`) | A Hunter's Lodge item that lets donators add colour codes (and optionally bold/italics) to their character name for donation points. **Not planned:** I chose not to convert the name colour perk. |
| ❌ | 🔴 | ❌ | [Named Mounts](modules/namedmount.md) (`namedmount`) | A Hunter's Lodge item that lets donators give their mount a personal name, shown as "Name the Mountname". **Not planned:** I left the personal mount name item out. |
| ❌ | ⚪ | ❌ | [Newday Button](modules/newdaybutton.md) (`newdaybutton`) | A Hunter's Lodge item bought with donation points that adds a "Get Newday" link in the village and the Shades, giving the player instant new days up to a limit. **Incompatible:** Lodge perk giving instant new days on demand; core allows one new day per game day. |
| ❌ | 🔴 | ➖ | [Ostrich Lodge Award](modules/ostrichlodge.md) (`ostrichlodge`) | Lets players spend donation points in the Hunter's Lodge on an Ostrich Egg mount from Garland's Stables. **Not started:** Would need a complete rewrite: it is an unfinished copy-paste whose link does nothing. |
| ❌ | 🔴 | ➖ | [Point Parlor](modules/pointparlor.md) (`pointparlor`) | A Lodge shop where players spend donation points on permanent stat boosts, gold, experience, favor, items for other modules, a level-20 weapon/armor, and extra new days. |
| ❌ | 🔴 | ➖ | [Points Transfer](modules/pointstransfer.md) (`pointstransfer`) | Lets players give some of their donator points to another player from the Hunter's Lodge, optionally anonymously and with a note. |
| ❌ | ⚪ | ❌ | [Revival Potion](modules/revivalpotion.md) (`revivalpotion`) | A Hunter's Lodge item bought with donation points: a dead player can drink it in the Shades to come back to life with a fresh new day. **Incompatible:** Resurrection gives only one new day per game day, and an extra one is the whole point of this Lodge item. |
| ❌ | ⚪ | ❌ | [Revive Serum](modules/revive.md) (`revive`) | Tournament add-on: a Lodge item that lets a dead player come back from the Shades with a new day, limited to five purchases per tournament. **Incompatible:** Resurrection allows only one new day per game day, and an extra one is the whole point of this Lodge item. |
| ❌ | ⚪ | ❌ | [Scroll Of Escape](modules/scrollofescape.md) (`scrollofescape`) | A Lodge item meant to cost donation points: during a fight the player reads the scroll to escape to the village, at the cost of a charm point. **Incompatible:** The escape scroll is a fight action; core fights never show module fight links. |
| ❌ | 🔴 | ❌ | [Smoke Bomb](modules/smokebomb.md) (`smokebomb`) | A Hunter's Lodge item: players spend donation points on smoke bombs, which let them escape Lonestrider's thieves forest event instead of paying or fighting. **Not planned:** The converted `smokescreen` already does the same. |
| ❌ | 🟡 | ✅ | [Smoke Screen](modules/smokescreen.md) (`smokescreen`) | A Hunter's Lodge item bought with donation points: smoke ampules that weaken an enemy for one fight or let the player escape Lonestrider's thieves (`thieves` module). |
| ❌ | 🟡 | ✅ | [Time Turner](modules/timeturner.md) (`timeturner`) | A Hunter's Lodge item bought with donation points that grants an extra new day. Overuse builds up "feebleness" that eventually cripples the player's combat stats for several days. |
| ❌ | 🔴 | ❌ | [Title Change](modules/titlechange.md) (`titlechange`) | A Hunter's Lodge reward that lets donors set a custom title (the prefix before their name). **Not planned:** I have no plans to convert this Hunter's Lodge title reward. |
| ❌ | 🔴 | ❌ | [User Rename](modules/namechange.md) (`namechange`) | A German-language Lodge option meant to let players change their character name (and login) for donation points. **Not planned:** I'm not converting the name change option. |
| ❌ | 🔴 | ➖ | [Wolf Den](modules/den.md) (`den`) | A referral and points shop linked from the village and the Hunter's Lodge: shows the player's referral link and referral rankings, a donation address, and lets players spend donation/referral points on charm, gold, gems and custom weapon/armor names. **Not started:** It would need a complete rewrite, because it has a negative-number points exploit and the core has its own referral page. |

## Made By Night

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Cookie Jar](modules/cookiejar.md) (`cookiejar`) | A village "steal a cookie" jar with 32 equally likely random results, from small boosts to death, a sex change or a free new day. |
| ❌ | 🟡 | ❌ | [Reward the Shadows](modules/rewardtheshadows.md) (`rewardtheshadows`) | A Shades link where a spirit offers dead players a random gift box: favor, extra torments, or (intended) a new weapon or armor name. **Not planned:** A thin gift box of favor, torments or an equipment rename. |

## Mail

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Bingo Book](modules/bingobook.md) (`bingobook`) | A personal "enemies list" (the Naruto Bingo Book) reached from the mail popup. Players add other characters with a private comment and can see at a glance whether they are online, alive and where they are. It skips forced navigation, which makes its SQL injection bugs directly exploitable. **Not planned:** An enemies list with SQL injection and cross-site scripting holes in its URLs. |
| ❌ | 🔴 | ❌ | [Bingo Book Addon](modules/bingobook_addon.md) (`bingobook_addon`) | Lets players bribe the bartender for information about other players' Bingo Books: who has them listed, what was written about them and when. **Not planned:** It needs `bingobook`, which is not planned. |
| ❌ | 🔴 | ❌ | [Delete read mails and mark as read](modules/readmail.md) (`readmail`) | Adds two buttons to the Ye Olde Mail inbox: one to mark the checked messages as read, and one to delete every message already read. Small convenience module, but the "mark as read" handler has an SQL injection hole. **Not planned:** I'm not converting these two mail buttons. |
| ❌ | 🟢 | ❌ | [FAQ for Friendlist](modules/friendlist_faq.md) (`friendlist_faq`) | Adds a short FAQ page about friend lists to the in-game FAQ. **Not planned:** Only documents the `friendlist` module, which is not planned. |
| ❌ | 🔴 | ❌ | [Friend List](modules/friendlist.md) (`friendlist`) | Adds a friend list and ignore list to the Ye Olde Mail popup. **Not planned:** Would need a full rewrite: it turns the navigation check off and puts URL and form values straight into SQL (see SECURITY.md), and uses inline script and style. |
| ❌ | 🔴 | ❌ | [Mail Archiver](modules/mailarchiver.md) (`mailarchiver`) | Adds an "Archive" link to the mail popup that lets a player download all of their in-game mail as a single mbox (mboxrd) text file readable by desktop mail clients. **Not planned:** I chose not to convert the mbox export. |
| ❌ | 🔴 | ➖ | [Mail as petition](modules/mailaspetition.md) (`mailaspetition`) | Lets staff turn a player's in-game mail into a support petition, for players who mail an admin instead of using the petition system. |
| ❌ | 🔴 | ❌ | [Mail Downloader 1.1.1nb](modules/mail_download.md) (`mail_download`) | Adds a "Grab checked as PDF" button to the mailbox (and the mail archive) that downloads the checked messages as a PDF file. **Not planned:** I decided not to convert the PDF download button. |
| ❌ | 🔴 | ➖ | [Mail Options](modules/mailoptions.md) (`mailoptions`) | Adds an "Options" page to the mail popup with one-click bulk actions: delete all, all system or all read messages, and mark all, system or player messages as read. |
| ❌ | 🔴 | ❌ | [Mailarchive](modules/mailarchive.md) (`mailarchive`) | Gives each player a personal mail archive with seven nameable categories. Archived messages are moved into a separate table, so they are safe from normal mail expiry. **Not planned:** I left the personal mail archive out. |
| ❌ | 🔴 | ❌ | [Maillimiter](modules/maillimiter.md) (`maillimiter`) | Caps the number of messages a player's mailbox can hold. Mail to a full inbox is refused, and the owner is warned when the inbox is nearly or completely full. **Not planned:** The core already has an inbox limit and mail expiry. |
| ❌ | 🔴 | ❌ | [Mailnotepad](modules/mailnotepad.md) (`mailnotepad`) | Adds a "Mail Notepad" tab to the mail popup with two free-text notepads the player can save. **Not planned:** Notepads that have nothing to do with mail. |
| ❌ | 🟢 | ❌ | [mailrejecters](modules/mailrejecters.md) (`mailrejecters`) | Shows an admin-written text on the character creation form, used on Shinobi Legends to warn about mail providers that reject the game's mails. **Not planned:** Its text was written for Shinobi Legends, one other server. |
| ❌ | 🟡 | ❌ | [Mailtimeoutcounter](modules/mailtimeoutcounter.md) (`mailtimeoutcounter`) | An unfinished experiment that shows a JavaScript countdown to the login timeout on the mail write page. As written, it only works for account id 7. **Not planned:** An unfinished JavaScript experiment that only works for account 7. |
| ❌ | 🔴 | ❌ | [Mass Mail](modules/massmail.md) (`massmail`) | Adds bulk-mail buttons to the mail popup: clan leaders/officers can mail all online clan members, and megausers can mail all online players or every account. **Not planned:** The game's own mail covers it, and its sending page has no permission check. |
| ❌ | 🔴 | ➖ | [Outbox](modules/outbox.md) (`outbox`) | Adds an "Outbox" tab to Ye Olde Poste Office so players can see mail they have sent and, optionally, unsend it. |
| ❌ | 🟡 | ✅ | [Staff YOM Blcok](modules/staffyomblock.md) (`staffyomblock`) | Stops ordinary players from sending in-game mail (Ye Olde Mail) to chosen staff accounts; they are told to use a petition instead. Staff can still mail them. |
| ❌ | 🟢 | ✅ | [Welcome Mail](modules/welcomemail.md) (`welcomemail`) | Sends every newly created character a system mail welcoming them to the game. The text is hard-coded for Shinobi Legends and must be edited before use elsewhere. |

## Map

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [World Map](modules/worldmap.md) (`worldmap`) | Replaces the `cities` module's direct travel with a grid world map: players leave a city gate and walk square by square across terrain (plains, forest, river, ocean, desert, swamp, mountains), spending travel points and risking monster fights, until they reach another city. |
| ❌ | 🔴 | ➖ | [World Map](modules/worldmapen.md) (`worldmapen`) | A later, extended fork of Aes's World Map (see `worldmap.md`) under the module name `worldmapen`. |

## Maps

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ❌ | [Cartographer](modules/cartographer.md) (`cartographer`) | An empty village shop that other map modules plug into. **Not planned:** No map module plugs into it, so it is not planned as a conversion. Replaced by [Cartographer](modules/mapmaker.md) (`mapmaker`), a new module that lets players find villages and roads, see them on a map and buy and sell maps. |
| ❌ | — | ✨ | [Cartographer](modules/mapmaker.md) (`mapmaker`) | A new module that takes its idea from the Cartographer above: players find the villages and roads of the game by going there, see them on a map drawn by the server, and buy and sell maps of places in a shop in every village. Needs the Villages module. |
| ❌ | 🔴 | ❌ | [template Map](modules/templatemap.md) (`templatemap`) | A template for writing map add-ons for the Cartographer module, not a finished module. **Not planned:** A coding template for `cartographer` add-ons, which are not planned. |

## Market

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Grand Exchange](modules/grand_exchange.md) (`grand_exchange`) | A player-to-player marketplace in the village where players post buy offers (gold/gems held in escrow) and sell offers (items removed from inventory and held) for items of the `inventory` module, and other players fill them. Well structured, with transactions and escrow, but it is written for a modernised core (`Lotgd\Http`, `Lotgd\MySQL\Database`, `Lotgd\Nav`, Doctrine) and will not load on stock 1.1.x. **Not planned:** Only matters with the Inventory system (`inventory`), which is not converted. |

## Marriage

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Chocolates for Marriage](modules/marriagechocolates.md) (`marriagechocolates`) | An example plug-in that adds "Buy someone some chocolates" as a flirt action in the Loveshack of the overhauled marriage module. **Not planned:** I decided against converting the chocolates plug-in. It only works with a marriage module, and none of those are planned. |
| ❌ | 🔴 | ❌ | [Marriage Flirt Items](modules/marriageitems.md) (`marriageitems`) | Adds up to ten admin-configurable flirt items or actions (gifts, serenades, punches, and so on) to the Loveshack of DaveS's "Marriage Expanded" module. **Not planned:** I chose not to convert the flirt items. They only plug into a marriage module, and the marriage modules are not planned. |
| ❌ | 🔴 | ❌ | [MarriageConvert](modules/marriageconvert.md) (`marriageconvert`) | A one-time admin tool for upgrading from CortalUX's marriage 3.0 to Oliver Brendel's overhauled marriage: it converts every player's old flirt points into the new storage format. **Not planned:** It is a one-off upgrade for existing marriage data, and a fresh game has none. |
| ❌ | 🔴 | ❌ | [marriage_faq FAQ addon](modules/marriage_faq.md) (`marriage_faq`) | A small add-on that moves the marriage FAQ out of Oliver Brendel's "overhauled" marriage module into its own module, linked from the petition FAQ page. **Not planned:** I'm not converting this FAQ add-on. It only plugs into a marriage module, and none of the marriage modules are planned. |

## Materials

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Material Store](modules/materialstore.md) (`materialstore`) | A village shop that sells building materials (wood, stone, metal) for gold, as an alternative to gathering them in the Lumberyard, Quarry or Metal Mine modules. |
| ❌ | 🔴 | ➖ | [Metal Mine](modules/metalmine.md) (`metalmine`) | A large forest-side mining mini-game. |
| ❌ | 🔴 | ➖ | [Metal Mine Race Death Chances](modules/metalmine_raceminedeath.md) (`metalmine_raceminedeath`) | A settings-only helper for the Metal Mine: it supplies the per-race chance of being caught in the mine's cave-in event, so race modules no longer need their own `minedeathchance` setting. |
| ❌ | 🔴 | ➖ | [The Lumber Yard](modules/lumberyard.md) (`lumberyard`) | A forest location where players spend turns chopping trees in three phases to earn "squares of wood", which they can sell to the foreman for gold or keep for other modules that use wood. |
| ❌ | 🔴 | ➖ | [The Quarry](modules/quarry.md) (`quarry`) | A village work site where players spend daily quarry turns (and forest fights) cutting blocks of stone, with random fights, gems, gold and the occasional Stone Giant siege. |

## Miscellaneous

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ❌ | [New Homepage](modules/homepage.md) (`homepage`) | An unfinished stub from Legend of the Blue Dragon meant to replace the login page with a custom home page and count visits, logins and sign-ups. Only the module info and hook registration exist. Do not enable it. **Not planned:** An unfinished stub that does nothing. |
| ❌ | 🔴 | ❌ | [Settings](modules/settings.md) (`settings`) | A replacement for the core Preferences page from Legend of the Blue Dragon, grouping account, display and game options plus every module's `user_` prefs into categories. It has a serious SQL injection and lets players write any module pref, so it should not be enabled as is. **Not planned:** The core preferences page already saves module preferences. |
| ❌ | 🔴 | ➖ | [Switch Accounts](modules/switch.md) (`switch`) | Lets a player link several of their characters and switch between them with one click instead of logging out and in. From Legend of the Blue Dragon. It skips the normal login checks, including bans, which matters on servers that limit multi-accounting. |
| ❌ | 🟢 | ❌ | [The Dark Tower](modules/thedarktower.md) (`thedarktower`) | A tiny Stephen King "Dark Tower" joke: it gives an existing account with login "The Dark Man" a new random alias of Randall Flagg (The Walkin' Dude, The Man in Black, Marten Broadcloak, etc.) on every new day. **Not planned:** A joke that renames one account with the login "The Dark Man"; it does nothing for other servers. |

## Moi

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ❌ | [Display charm in Bio](modules/biocharm.md) (`biocharm`) | Meant to show a player's charm in their bio, but it shows the viewer's own charm instead. **Not planned:** It shows the viewer's charm, not the player's, and `charmdisplay` shows charm in the stats panel. |

## Mounts

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [A Dragon Mount](modules/dragonmount.md) (`dragonmount`) | Adds a "Barely Tamed Dragon" mount to the stables. |
| ❌ | 🔴 | ➖ | [Aging Mounts](modules/dragonstable.md) (`dragonstable`) | Installs a set of dragon mounts in ten age stages (egg, hatchling, baby, young, juvenile, adolescent, adult, mature, immortal, celestial) and ages the player's dragon after each dragon kill, eventually retiring it. |
| ❌ | 🟢 | ✅ | [Mount DK and ID Display for Mount Editor](modules/mountdkdisplay.md) (`mountdkdisplay`) | Adds a mount's dragon-kill requirement and database ID to the list of mount features. |
| ❌ | 🔴 | ➖ | [Mount Prerequisites and Bestiary](modules/mountprereq.md) (`mountprereq`) | Adds per-mount purchase requirements (alignment, favor, charm, donation points, race, gender, plus optional favor/point costs) and a "Bestiary" book in the stables describing each mount's stats and requirements. |
| ❌ | 🟡 | ✅ | [Mount Rarity](modules/mountrarity.md) (`mountrarity`) | Gives each mount a daily percentage chance of being in stock at the stables. |
| ❌ | 🔴 | ➖ | [Mount Stable Spots](modules/mountstables.md) (`mountstables`) | Lets players keep several mounts by parking them in stable spots and swapping between them, with a daily swap limit. |
| ❌ | 🔴 | ➖ | [Mount Upgrade](modules/mountupgrade.md) (`mountupgrade`) | Lets a mount turn into another mount (or disappear) once the player has met configured requirements: dragon kills, levels, game days and forest fights while owning it. |

## Multi Specials

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ✅ | [Dread Pirate Roberts](modules/dpr.md) (`dpr`) | A short village/travel special: the Dread Pirate Roberts barrels through town, and a player who nods to him either receives a few gems or has to pay him gold. |

## Multichecker

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Multichecker](modules/multichecker.md) (`multichecker`) | An admin tool for finding multi-accounts and self-referrals by shared IP address or cookie ID, with one-click "derefer" and a whitelist. **Not planned:** No access check, so any player can read every account's IP and email. |

## Mutations

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Lycanthropy](modules/lycanthropy.md) (`lycanthropy`) | A pathogen for the `mutagens` system: during a full moon, players can be bitten by a great wolf in the forest and become werewolves, gaining permanent combat regeneration. The infection lasts until something clears the mutagens `pathogen` pref, and the buff replaces the player's racial buff. |
| ❌ | 🟡 | ➖ | [Mutatious Blood Pathogens](modules/mutagens.md) (`mutagens`) | A hub for "blood pathogen" modules such as lycanthropy: it runs a forest event that infects the player with one of the pathogens active today. It does nothing on its own; pathogen modules (e.g. `lycanthropy`) supply the diseases and their effects. |

## Names

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ❌ | [Namesextension](modules/namesextension.md) (`namesextension`) | A helper that stores each player's bare name (without title) in a module pref, plus a one-shot megauser conversion that fills the pref for all accounts. **Not planned:** A helper that stores bare names for other modules, and no module in this repo uses it. |

## Navigation

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ❌ | [Enhanced Keyboard Navigation](modules/enhancedkeyboardnav.md) (`enhancedkeyboardnav`) | Optional per-player JavaScript helpers: move between nav links with the arrow keys, and press Escape to leave a text box. Licensed CC BY-NC-SA 4.0. **Not planned:** The whole module is inline JavaScript key handling, which Resurrection refuses. |

## Newday

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ✅ | [Newbie Paycheck](modules/newbiepaycheck.md) (`newbiepaycheck`) | Gives low-DK players a daily gold "paycheck" at each new day that shrinks as their character ages, to help new players get started. |

## NPCs

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Marktfrau Petra](modules/marktfraupetra.md) (`marktfraupetra`) | A chatter NPC ("market woman Petra") based on Lonny Luberts's Violet NPC: a real account that appears online in one village and now and then posts a random line into the village commentary. **Not planned:** I left the market woman out. |
| ❌ | 🔴 | ❌ | [NPC Characters - Cedrick](modules/cedricknpc.md) (`cedricknpc`) | Creates a fake player account, "Barkeep Cedrick", that always appears online and occasionally posts random chat lines (many of them insults aimed at the current player) in the village. **Not planned:** I have no plans to convert Cedrick. |
| ❌ | 🔴 | ❌ | [NPC Characters - Dag](modules/dagnpc.md) (`dagnpc`) | Creates a real player account for "Dag Durnik" that always appears online in a chosen village and randomly posts lines in the village chat, many of them insults aimed at the player who triggered them by name. **Not planned:** I'm skipping the Dag NPC account. |
| ❌ | 🔴 | ❌ | [NPC Characters - Ramius](modules/ramiusnpc.md) (`ramiusnpc`) | Creates a real player account for Ramius that always appears online in the Shades and occasionally posts taunting lines in the Shades commentary. **Not planned:** I won't be converting this Ramius account. |
| ❌ | 🔴 | ❌ | [NPC Characters - Santa](modules/santanpc.md) (`santanpc`) | Creates a "Santa Clause" NPC account that always appears online in one village and randomly posts Christmas comments, gossip about players and news lines into the village chat. **Not planned:** Santa and his Christmas chatter are seasonal content, and I decided not to offer holiday or seasonal modules on Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [NPC Characters - Seth](modules/sethnpc.md) (`sethnpc`) | Creates a fake player account for Seth the Bard that appears online in a chosen village and occasionally posts random (German) lines into the village chat, including teasing remarks aimed at the player who triggered it. **Not planned:** Seth is a fake-player NPC with German chat lines, and I am leaving him in the archive. |
| ❌ | 🔴 | ❌ | [NPC Characters - Spike](modules/spikenpc.md) (`spikenpc`) | Creates a fake player account, "Vampire Spike" (from Buffy), that appears online in a chosen village and randomly posts Buffy-style quips and insults into the village chat, or into the news. **Not planned:** It is old code built on `mysql_*` functions that will not run on PHP 7 or later. |
| ❌ | 🔴 | ❌ | [NPC Characters - Violet](modules/violetnpc.md) (`violetnpc`) | Creates an NPC account, "Barmaid Violet", who appears online and occasionally says things in village chat: greetings, gossip about random players, references to other installed modules, and insults aimed at the player viewing the page. **Not planned:** I'm leaving this barmaid NPC unconverted. |

## Pets

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Extra Pets](modules/extrapets.md) (`extrapets`) | One-shot installer that adds 30 extra pets to Eth's Pet Shop and then uninstalls itself. **Not planned:** Only adds pets to the pet shop, which is not planned. |
| ❌ | 🔴 | ➖ | [Fairy Dragon](modules/fairydragon.md) (`fairydragon`) | A rare forest find: a tiny "fairy dragon" companion that the player names. |
| ❌ | 🔴 | ➖ | [Gargoyle](modules/gargoyle.md) (`gargoyle`) | A companion pet found in a forest event. |
| ❌ | 🔴 | ❌ | [Pet Shop](modules/petshop.md) (`petshop`) | A village pet shop: players buy one pet (common or exotic), name it, pay daily upkeep, and get flavour text around the game; some pets can attack in battle and some give charm. **Not planned:** Daily upkeep and gifting for little play. |
| ❌ | 🔴 | ❌ | [Wild Pets](modules/wildpets.md) (`wildpets`) | An add-on for Eth's pet shop: a forest event where the player meets a wild animal and may tame it as a free pet. **Not planned:** A taming event for the pet shop, which is not planned. |

## Pictures

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ❌ | [Add masterpics](modules/addmasterpics.md) (`addmasterpics`) | Shows a picture of the training master above the training page when the player challenges or fights them. The bundled pictures are Naruto characters from the Shinobi Legends server, one per level. **Not planned:** Only useful on Shinobi Legends (a Naruto-themed server): the training-master pictures it ships are Naruto characters. |
| ❌ | 🟢 | ❌ | [Add Monster Pics](modules/addmonsterpics.md) (`addmonsterpics`) | Shows a picture of each enemy above every battle round. It ships with about 860 Naruto-themed creature GIFs from Shinobi Legends, matched to creatures by name and level. **Not planned:** Only useful on Shinobi Legends (a Naruto-themed server): the creature pictures it ships are Naruto-themed and matched to that server's creatures. |
| ❌ | 🟡 | ❌ | [Add Mountpics](modules/addmountpics.md) (`addmountpics`) | Shows a picture of the mount being examined (or the player's own mount) in the stables. The bundled pictures are the Shinobi Legends summons and tailed beasts. **Not planned:** Only useful on Shinobi Legends (a Naruto-themed server): the mount pictures it ships are that server's Naruto summons and tailed beasts. |

## Poseidon Pool

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Poseidon Pool](modules/poseidonpool.md) (`poseidonpool`) | The hub of the Poseidon Pool pack: a foggy pool area in one chosen city with a commentary board, and the doorway to the Bait Shop and the Fishing Hole for players with 2 or more dragon kills. The file is `classic-lotgd/poseidonpool/pool.php` and it installs as `pool`, so it cannot sit beside Pool of Water. |
| ❌ | 🔴 | ➖ | [Bait Shop](modules/bait.md) (`bait`) | Kerra's Baitshop at the Poseidon Pool: players buy worms and minnows for fishing, and it grants daily fishing turns to players with dragon kills. |
| ❌ | 🔴 | ➖ | [Fishing Module](modules/fish.md) (`fish`) | The Fishing Hole at Poseidon Pool: players spend bait (worms or minnows) and fishing turns, both owned by the Bait Shop module, for random results ranging from gold and gems to permanent stat boosts, loss of all gold and gems, or death. |

## Potions

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Dart Potions](modules/dartpotion.md) (`dartpotion`) | Players buy dart vials in CortalUX's potion shop and "fire" them at other players for prank or helpful effects: talk in a giant or pixie voice, rainbow-coloured chat, Swedish-Chef text, farting in the village chat, extra turns, healing, buffs, resurrection and more. **Not planned:** I'm not converting the dart potions. |
| ❌ | 🔴 | ❌ | [Death Door Potions](modules/deathdoorpotion.md) (`deathdoorpotion`) | An expensive potion sold in CortalUX's potion shop that lets a dead player resurrect themselves immediately from the Shades. **Not planned:** I'm not bringing the death door potion over. |
| ❌ | 🔴 | ❌ | [Heal Potions](modules/healpotions.md) (`healpotions`) | Adds healing potions (from Lonny's `potions` module) to CortalUX's Magical Potion Shoppe. **Not planned:** I'm leaving this potion add-on out. |
| ❌ | 🔴 | ❌ | [Home Potions](modules/homepotions.md) (`homepotions`) | Adds a "Home Potion" to CortalUX's potion shop that teleports the player to a house they have a key to. **Not planned:** I chose to leave the Home Potion out. |
| ❌ | 🔴 | ❌ | [Marriage Potions](modules/marriagepotion.md) (`marriagepotion`) | Sells a potion in CortalUX's potion shop that teleports a married player to the village their (online) spouse is in. **Not planned:** I left the spouse-teleport potion out. |
| ❌ | 🔴 | ❌ | [Motion Potions](modules/movepotion.md) (`movepotion`) | Sells single-use "Motion Potions", each tied to a destination city; drinking one teleports the player there instantly from a village, skipping normal travel. **Not planned:** I'm not converting the Motion Potions. |
| ❌ | 🔴 | ❌ | [Notion Potions](modules/notionpotion.md) (`notionpotion`) | A potion sold in CortalUX's Potion Shop that lets a player spy on another player's stats (level, HP, gold, weapon, location, attack, defense, etc.), as an alternative to the Dark Horse Tavern. **Not planned:** I'm not bringing this spying potion over to Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [Recharge Potions](modules/rechargepotion.md) (`rechargepotion`) | Adds a "Recharge Potion" to CortalUX's Potion Shop. **Not planned:** I'm leaving the recharge potion out of Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [Reverse Potions](modules/reversepotion.md) (`reversepotion`) | Adds a "Reverse Potion" to CortalUX's potion shop. **Not planned:** The potion shop it plugs into is not planned either. |
| ❌ | 🔴 | ❌ | [The Potion Shop](modules/potionshop.md) (`potionshop`) | A shared village shop that lists potions supplied by CortalUX's potion modules (movepotion, homepotions, marriagepotion, dartpotion, deathdoorpotion, etc.). **Not planned:** I'm not converting the Potion Shop. |

## PQ

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Module Builder](modules/modulebuilder.md) (`modulebuilder`) | A superuser tool that generates PHP source for simple new modules (library books, races, cities, specialties, special events, questpack quests) from web forms. **Not planned:** An unfinished developer helper. |

## PQcomp

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Abandoned Castle Maze](modules/abandoncastle.md) (`abandoncastle`) | Meant to be a dangerous maze dungeon reached from the village or a forest event. **Not started:** Would need a complete rewrite: the maze is missing, so it is only a stub. |
| ❌ | 🟢 | ✅ | [Add Images](modules/addimages.md) (`addimages`) | Shows a centred picture at the top of common locations (village, inn, forest, gardens, etc.), with a separate "drunk" picture when the player is drunk. |
| ❌ | 🔴 | ➖ | [Amulets](modules/amulets.md) (`amulets`) | Twenty unique amulets, each held by at most one player at a time, handed out by a god in a forest or travel event. |
| ❌ | 🔴 | ➖ | [bannerman2](modules/bannerman2.md) (`bannerman2`) | Shows one randomly chosen block of raw HTML (an ad or banner code) at the bottom of every page, with a simple editor for the codes. |
| ❌ | 🔴 | ➖ | [Battle Arena](modules/battlearena.md) (`battlearena`) | A village arena where players pay gold and a turn to fight a ladder of ten fixed gladiators, earning "battle points", gold and a spot on a ranking list. |
| ❌ | 🔴 | ❌ | [Battle Potions](modules/battlepotions.md) (`battlepotions`) | A village shop that sells up to 20 admin-defined potions, paid for in alternate currencies, which players can drink during forest fights for one-round attack, defence or healing effects. **Not planned:** Needs Alternate Currencies (`altcurrency`), which is not converted. |
| ❌ | 🔴 | ➖ | [BlackJack](modules/blackjack.md) (`blackjack`) | A blackjack table for the PQcomp casino. |
| ❌ | 🟡 | ❌ | [Bladder](modules/bladder.md) (`bladder`) | A "needs" stat: the player's bladder fills up (mostly through other modules such as food and drink), and if it gets too full they wet themselves and lose charm. **Not planned:** A framework or shell module whose users are not converted, so it does nothing alone. |
| ❌ | 🟢 | ✅ | [Casino](modules/pqcasino.md) (`pqcasino`) | A village casino with a chat area and a simple "High Card" game against the dealer. |
| ❌ | 🔴 | ❌ | [Elvin gift Shop](modules/elvingiftshop.md) (`elvingiftshop`) | A village gift shop (elven-themed copy of Lonny Luberts' PQ gift shop) where players pay gold to send another player a named gift with an optional note. **Not planned:** An elven copy of the PQ gift shop; the converted `pqgiftshop3` 3.1.0 has its gifts as its "Elven Treasures" shelf. |
| ❌ | 🔴 | ➖ | [Emoticons](modules/emoticons.md) (`emoticons`) | Replaces `*keyword*` codes in commentary with small smiley images and shows a row of clickable smilies under the chat box, with a popup tool for adding, renaming and deleting emoticons. |
| ❌ | 🟡 | ✅ | [Garland's Stables](modules/garlandstable.md) (`garlandstable`) | A village stable that sells an ostrich egg mount. |
| ❌ | 🟢 | ❌ | [Home Navs](modules/homenavs.md) (`homenavs`) | Lets the admin add up to ten custom links (with headings) to the nav bar of the login/home page, for example to forums or a wiki. **Not planned:** It only adds up to ten custom links to the login page navigation. |
| ❌ | 🟡 | ➖ | [Huts](modules/huts.md) (`huts`) | Three villager huts (Abby, Blayze, Hopper by default) that players can search for loot when the owner is out, or chat with when the owner is home. |
| ❌ | 🔴 | ➖ | [Jobs](modules/jobs.md) (`jobs`) | A job system: players apply for work at five village workplaces (farm, mill, textile mill, brewery, foundry), staff approve applications, and employees trade forest turns for gold and job experience. |
| ❌ | 🔴 | ➖ | [Lonny's Castle](modules/lonnycastle.md) (`lonnycastle`) | A large explorable castle reached from one village. |
| ❌ | 🔴 | ➖ | [Medallion Contest](modules/medcontest.md) (`medcontest`) | A server-wide scavenger hunt: players pay 2 gems to join, then randomly "find" medallions while clicking around the game and turn them in for points. |
| ❌ | 🟡 | ✅ | [Morgue](modules/morgue.md) (`morgue`) | A German-language village morgue ("Leichenschauhaus") listing up to 50 currently dead players and how they died. |
| ❌ | 🔴 | ❌ | [Odor](modules/odor.md) (`odor`) | A hygiene system: players get smellier each day and from fights, lose charm while stinky, and must bathe at a village bath house or a forest river. **Not planned:** A daily hygiene system, left out with `usechow`. |
| ❌ | 🔴 | ➖ | [Portable Potions](modules/potions.md) (`potions`) | Lets players carry up to 5 healing potions, bought from the Healer or found as random events, and drink one from the character stats bar to heal fully. |
| ❌ | 🔴 | ❌ | [PQ Gift Shop](modules/pqgiftshop.md) (`pqgiftshop`) | A village gift shop where players buy one of twelve configurable gifts for another player. The recipient gets a system mail with an optional note. This is the Shinobi Legends copy of Lonny Luberts' PQ Gift Shop. **Not planned:** The same shop as the converted `pqgiftshop3`, whose 3.1.0 has this shop's gifts as its "Gifts for Your Sweetie" shelf. |
| ❌ | 🔴 | ❌ | [PQ Gift Shop 2](modules/pqgiftshop2.md) (`pqgiftshop2`) | A second, independently configured copy of Lonny Luberts' PQ Gift Shop: a village shop where a player buys one of twelve gifts for another player, who receives it as a system mail with an optional note. This copy ships with a "gifts for your enemies" theme (lump of coal, coffin, etc.). **Not planned:** The same shop as the converted `pqgiftshop3`, whose 3.1.0 has this shop's gifts as its "Gag Gifts for Your Enemies" shelf. |
| ❌ | 🟢 | ✅ | [PQ Gift Shop 3](modules/pqgiftshop3.md) (`pqgiftshop3`) | The third copy of Lonny Luberts' PQ Gift Shop from `pqgiftshop98.zip`: a village shop where players buy one of twelve gifts for another player, delivered as a system mail with an optional note. This copy is themed as gifts for "Fellow Warriors". It behaves exactly like [PQ Gift Shop 2](pqgiftshop2.md); only the module name, clerk and default gift list differ. |
| ❌ | ⚪ | ❌ | [Secondaryweapon](modules/secondweapon.md) (`secondweapon`) | Adds a ranged second weapon (bow, crossbow or sling) bought with gems. **Incompatible:** Firing the ranged weapon is a fight action; core fights accept no module actions. |
| ❌ | 🟢 | ✅ | [Secret Laboratory](modules/secretlab.md) (`secretlab`) | A forest special where the player mixes three of six coloured chemicals into a potion and drinks it. |
| ❌ | 🔴 | ➖ | [Stones](modules/stonesgame.md) (`stonesgame`) | A gem gambling game for Lonny's PQ Casino: an old woman draws three stones and pays out in gems depending on the combination. |
| ❌ | 🟢 | ❌ | [The Cell](modules/thecell.md) (`thecell`) | A moderation "jail": staff with access can lock a player into an interrogation room where the only thing they can do is talk with staff. **Not planned:** Its staff link goes to `superuser.php`, which moves into `staff/` in game 2.0.0 with no redirect from the old address, and I'm not keeping the module going. |
| ❌ | 🟢 | ✅ | [Top Donators](modules/topdonators.md) (`topdonators`) | Adds a "Top Donators" page to the Hall of Fame listing the ten players with the most donation points. |
| ❌ | 🟡 | ✅ | [Trading](modules/trading.md) (`trading`) | A trading post in every village where players buy and sell twelve trade goods at prices that re-roll per town, carrying up to 50 items in a pack. |
| ❌ | 🔴 | ❌ | [Uploadavatars](modules/uploadavatars.md) (`uploadavatars`) | Adds "Upload Avatar" links to the preferences page that open standalone upload scripts placed in a web folder. **Not planned:** Anyone can upload PHP. |
| ❌ | 🔴 | ❌ | [Use Chow](modules/usechow.md) (`usechow`) | Adds hunger and a small food pack. **Not planned:** A hunger and food pack, left out with the hygiene modules. |
| ❌ | 🟡 | ✅ | [Village News](modules/villagenews.md) (`villagenews`) | Shows the latest few news lines in the village description, and optionally on the login (home) page. |
| ❌ | 🔴 | ➖ | [Voodoo Priestess](modules/voodoopriestess.md) (`voodoopriestess`) | A village hut where players pay gold to put a curse or a blessing on another player. |
| ❌ | 🔴 | ➖ | [Who's Here](modules/whoshere.md) (`whoshere`) | Shows a "Who Else is here:" line listing other logged-in players who are on the same page (village, forest, inn, etc.) in the same city. |

## Profession

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ✅ | [GP Profession Module -- Mining](modules/gpmining.md) (`gpmining`) | A gathering-and-crafting profession: players mine ores in a quarry, smelt them into bars and smith bars into weapons and armour (attack/defence 1–15) that they can wear or sell to a shared shop. |
| ❌ | 🟡 | ✅ | [GP Profession Module -- Prof. 1](modules/gpprof1.md) (`gpprof1`) | A blank, fully admin-configured "gathering and production" profession: players gather raw materials, refine them, and craft weapons or armor (1–15 attack/defense) they can wear or sell. |
| ❌ | 🟡 | ❌ | [GP Profession Module -- Prof. 2](modules/gpprof2.md) (`gpprof2`) | A blank, fully admin-configured "gathering and production" profession: players gather raw materials, refine them, and craft weapons or armor (1–15 attack/defense) they can wear or sell. **Not planned:** Identical to `gpprof1` apart from its name (a second profession slot); only `gpprof1` will be converted. |
| ❌ | 🟡 | ❌ | [GP Profession Module -- Prof. 3](modules/gpprof3.md) (`gpprof3`) | A blank, fully admin-configured "gathering and production" profession: players gather raw materials, refine them, and craft weapons or armor (1–15 attack/defense) they can wear or sell. **Not planned:** Identical to `gpprof1` apart from its name (a third profession slot); only `gpprof1` will be converted. |
| ❌ | 🟡 | ❌ | [GP Profession Module -- Prof. 4](modules/gpprof4.md) (`gpprof4`) | A blank, fully admin-configured "gathering and production" profession: players gather raw materials, refine them, and craft weapons or armor (1–15 attack/defense) they can wear or sell. **Not planned:** Identical to `gpprof1` apart from its name (a fourth profession slot); only `gpprof1` will be converted. |
| ❌ | 🟡 | ❌ | [GP Profession Module -- Prof. 5](modules/gpprof5.md) (`gpprof5`) | A blank, fully admin-configured "gathering and production" profession: players gather raw materials, refine them, and craft weapons or armor (1–15 attack/defense) they can wear or sell. **Not planned:** Identical to `gpprof1` apart from its name (a fifth profession slot); only `gpprof1` will be converted. |
| ❌ | 🟡 | ✅ | [GP Profession Module -- Skinning](modules/gpskinning.md) (`gpskinning`) | A preset of the GP gathering and production profession: players skin hides at "The Slaughterhouse", tan them into leather and craft leather armor (1–15 defense) to wear or sell. |
| ❌ | 🟡 | ✅ | [GP Profession Module -- Woodcutting](modules/gpwoodcutting.md) (`gpwoodcutting`) | A preset of the GP gathering and production profession: players chop tree trunks at "The Lumberyard", saw them into logs and fletch bows (1–15 attack) to wear or sell. |

## PVP

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ✅ | [Admin PvP Immunity](modules/adminpvp.md) (`adminpvp`) | Makes listed admin accounts immune to PvP: they cannot be attacked and are shown sleeping among roses. |
| ❌ | 🔴 | ➖ | [Horcrux](modules/horcrux.md) (`horcrux`) | Evil players who win enough PvP fights gain horcruxes, each of which automatically brings them back to life once when they die. |
| ❌ | 🟡 | ✅ | [PvP Balancing based on DKs](modules/pvpbalance.md) (`pvpbalance`) | Restricts PvP targets by dragon kills, so veterans cannot attack much newer players (and optionally the reverse). |
| ❌ | 🔴 | ➖ | [PvP Block](modules/pvpblock.md) (`pvpblock`) | Restricts player-vs-player attacks by dragon-kill band and by clan, and punishes players who try to break the rules. |
| ❌ | 🟢 | ✅ | [PVP Immunity](modules/pvpimmunity.md) (`pvpimmunity`) | Lets players opt out of PvP entirely: they can't attack or be attacked, and lose any PvP-related benefit. |
| ❌ | 🟡 | ✅ | [PvP NoCheat](modules/pvpnocheat.md) (`pvpnocheat`) | Hides PvP targets that share the attacker's browser ID (uniqueid cookie) or last IP address, to stop players farming their own alternate characters. |
| ❌ | 🟢 | ✅ | [PvP Quotes](modules/pvpquotes.md) (`pvpquotes`) | Lets players set taunts that an attacker sees after losing a PvP fight to them. |
| ❌ | 🟡 | ❌ | [War](modules/villagewar.md) (`villagewar`) | A Shinobi Legends "village war" event between factions (Sand and Leaf against Mist) meant to mark same-faction PvP targets as allies and count cross-faction PvP kills. As shipped, only the scoreboard in the village is active and the counter never changes. **Not planned:** Only useful on Shinobi Legends (a Naruto-themed server): a war between that server's ninja villages, and only its scoreboard works. |

## Quality of Life

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ❌ | [New Day Indicator](modules/newDayIndicator.md) (`newDayIndicator`) | Adds a countdown to the next game day after the clock line in village descriptions. Small and harmless; works on stock 1.1.x as long as the village passes a `clock` entry to `villagetext`. **Not planned:** The game already shows the time to the next new day in the page footer. |

## Quest

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Aladdin's Lamp](modules/dagaladdin.md) (`dagaladdin`) | A quest offered by Dag Durnick in the inn (through the dagquests framework): search old ruins for an artifact guarded by a Djinn, for a gold and gem reward. |
| ❌ | 🔴 | ❌ | [Artifact Quest](modules/artsearch.md) (`artsearch`) | A once-per-dragon-kill quest given at Lightbringer's Shrine (lament module): explore the dungeons near the old cemetery, beat a flesh golem and claim a named artifact plus gold and gems. **Not planned:** Dead without the unconverted `lament` shrine. |
| ❌ | 🔴 | ➖ | [Artifact Quest](modules/dagartifact.md) (`dagartifact`) | A Dag Durnick quest in which a clan leader hires the player to recover a stolen relic from an enemy's keep: a chain of four fights, a boss, and a one-in-three door choice. |
| ❌ | 🔴 | ➖ | [Bandits Quest](modules/dagbandits.md) (`dagbandits`) | A Dag Durnick quest for mid-level players with some reputation: hunt down a team of five bandits (scout, archer, two swordsmen, captain) at their camp outside the capital, then return to Dag for gold and gems. |
| ❌ | 🔴 | ❌ | [Configurable Questing Module](modules/questing.md) (`questing`) | Example code from an unfinished module-writing tutorial ("Developing a LotGD Module", 2nd draft). It does not work: the file contains a syntax error and will break any page that loads it. Do not install it; keep it only as tutorial material. **Not planned:** It has a PHP parse error and is an unfinished example. |
| ❌ | 🟡 | ➖ | [Dags Quests](modules/dagquests.md) (`dagquests`) | Framework module for Dag Durnick's quest line. |
| ❌ | 🔴 | ➖ | [Dark Wizard's Tower](modules/dagdarkwizard.md) (`dagdarkwizard`) | A Dag Durnick quest: travel to a dark wizard's tower, kill four lesser wizards and then the Dark Wizard himself for a gold/gem bounty. |
| ❌ | 🔴 | ❌ | [Kirin Hunt](modules/dagkirin.md) (`dagkirin`) | A seasonal quest offered by Dag Durnick in the inn during the Lunar New Year: hunt a Kirin in the forest for gold, gems, experience and Dag quest reputation. Written for the ninja-themed Shinobi Legends game. **Not planned:** I'm not offering holiday quests on Resurrection Enhanced, so the Kirin Hunt stays out. |
| ❌ | 🔴 | ➖ | [Manticore Quest](modules/dagmanticore.md) (`dagmanticore`) | A Dag Durnick quest for high-level players: search the trails for a manticore that destroyed a wagon, kill it, and keep the loot found at the wreck. |
| ❌ | 🔴 | ➖ | [Minotaur Quest](modules/dagminotaur.md) (`dagminotaur`) | A Dag Durnick quest for mid-level players: search the caves for a minotaur, kill it, and bring its head back to Dag for gold and gems. |
| ❌ | 🔴 | ➖ | [Quest - Gemtears](modules/quest_gemtears.md) (`quest_gemtears`) | A multi-step quest for the questbasics system: help the elf Elessa recover stolen gems by finding clues in the forest and the dwarven village, then defeating a Gem Phantasm. **Not started:** Needs the quest system (`questbasics`), which is replaced by [Quest Hall](modules/questhall.md) (`questhall`) (a conversion would switch it to Quest Hall), and a rewrite to work with the bundled Villages module. Its rewards are too big. |
| ❌ | 🔴 | ➖ | [Quest - Little Girl](modules/quest_littlegirl.md) (`quest_littlegirl`) | Part of the quest pack: a small quest in which a crying girl has lost her toy, Petra the tattoo artist needs a forest flower for it, and the reward is gold, gems, experience and quest points. **Not started:** Part of the quest pack; needs `questbasics`, which is replaced by [Quest Hall](modules/questhall.md) (`questhall`) (a conversion would switch it to Quest Hall), and a rewrite to work with the bundled Villages module. |
| ❌ | 🔴 | ➖ | [Quest - Lost Son](modules/quest_lostson.md) (`quest_lostson`) | A questbasics quest, closely copied from Quest - Gemtears: find Angul's missing child via clues in the forest and the troll village, then defeat the "Cone Clown Marionette". **Not started:** Needs the quest system (`questbasics`), which is replaced by [Quest Hall](modules/questhall.md) (`questhall`); a conversion would switch it to Quest Hall. It is also a re-texted copy of `quest_gemtears` with the same rewards and bugs. |
| ❌ | 🔴 | ❌ | [Quest - Search for the Lost Bean](modules/quest_beanquest.md) (`quest_beanquest`) | A short beginner quest for the questbasics quest system: find a man's lost bean via Deimos the haberdasher. **Not planned:** Replaced by [The Lost Bean](modules/lostbean.md) (`lostbean`), a clean-room rewrite on Quest Hall. |
| ❌ | — | ✨ | [Quest - The Lost Bean](modules/lostbean.md) (`lostbean`) | A short beginner quest on Quest Hall: a bean farmer has lost the last bean of his seed. The player asks the peddler, finds the bean in a squirrel's hoard in the forest and returns it for experience, gold, a gem and quest points. A clean-room rewrite of `quest_beanquest`, in [enhanced/](../enhanced/lostbean/README.md). |
| ❌ | — | ✨ | [Quest - The Ronin's Oath](modules/roninoath.md) (`roninoath`) | A quest on Quest Hall that starts with a dead swordsman in the forest. The player buries him, searches for the bandit leader who took his sword, wins it back in a fight, and then lays it on the grave for experience, quest points and a day-long attack buff, or keeps it and sells it for gold. A clean-room rewrite of `fallensam` and `fallensam2`, in [enhanced/](../enhanced/roninoath/README.md). |
| ❌ | — | ✨ | [Quest - The Would-Be Knight](modules/wouldbeknight.md) (`wouldbeknight`) | A quest on Quest Hall about a gangly young man in mismatched armour who calls himself Sir Pellam of the Low Road. He ambushes the player in the forest and is knocked down. The player tracks him to his camp, beats him in a duel, and then teaches him properly for experience, quest points and a day-long defense buff, or takes his purse for gold. A clean-room rewrite of `wannabe1` and `wannabe2`, in [enhanced/](../enhanced/wouldbeknight/README.md). |
| ❌ | 🔴 | ❌ | [Quest Basic Installation](modules/questbasics.md) (`questbasics`) | The base of XChrisX's quest pack: it creates the quest tables, keeps each player's quest points and quest counts, adds a "Mysterious Hut" to every village and shows the current quest in a player's bio. The shared quest functions are in `lib/quests.php`. **Not planned:** Replaced by [Quest Hall](modules/questhall.md) (`questhall`), a clean-room rewrite. |
| ❌ | 🔴 | ➖ | [Quest Book](modules/questbook.md) (`questbook`) | Part of the quest pack: a "Questbook" page listing a player's current quest step by step and the quests they have finished, with a link from other players' bios. **Not started:** Part of the quest pack; needs `questbasics`, which is replaced by [Quest Hall](modules/questhall.md) (`questhall`) (a conversion would switch it to Quest Hall). |
| ❌ | — | ✨ | [Quest Hall](modules/questhall.md) (`questhall`) | A shared base for quest modules, and a hall in the village where players spend the quest points they earn on gold, gems, experience or an extra forest fight. Quests are taken from a quest board and played with step buttons in the hall; a player is on as many quests at a time as the hall's limit allows (1 by default); quest modules call a small set of functions to start, advance, complete or fail a quest and give its rewards. A clean-room rewrite of `questbasics`, in [enhanced/](../enhanced/questhall/README.md). |
| ❌ | 🔴 | ➖ | [Quester](modules/quester.md) (`quester`) | Cedrik the bartender hands out randomly generated multi-stage quests: find named items or kill named monsters in the forest of a given city, ending with a boss. |
| ❌ | 🔴 | ➖ | [roc Quest](modules/dagroc.md) (`dagroc`) | A short Dag Durnick quest for high-level players: lie in wait at a village near the forest and kill a giant Roc bird. |
| ❌ | 🔴 | ➖ | [Shad0w Quest](modules/dagshad0w.md) (`dagshad0w`) | A Dag Durnick quest to hunt a "Shad0w" monster in the village sewers. |

## Questhut

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Quest to Points Conversion](modules/qpconversion.md) (`qpconversion`) | Lets players convert Quest points (from the questbasics quest hut) into Hunter's Lodge donation points, and optionally the reverse. **Not started:** Needs the quest system (`questbasics`), which is replaced by [Quest Hall](modules/questhall.md) (`questhall`); a conversion would switch it to Quest Hall. |

## Race Specialities

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | ⚪ | ❌ | [Race/Specialty - Lion](modules/racespecialtylion.md) (`racespecialtylion`) | A re-skin of CortalUX's `racespecialtyreptile` template as a Lion race with its own city (Raor) and a "Lion Powers" specialty. **Incompatible:** Adds a new race and a new specialty; new day refuses both. |
| ❌ | ⚪ | ❌ | [Race/Specialty - Reptile](modules/racespecialtyreptile.md) (`racespecialtyreptile`) | A combined race and specialty: a Reptile race with its own city (Sslyther) and stable, plus a "Reptile Powers" specialty only Reptiles may take, split into magic, melee and ranged sub-schools. **Incompatible:** Adds a new race and a new specialty; new day refuses both. |

## Races

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | ⚪ | ❌ | [Race - Adony](modules/raceadony.md) (`raceadony`) | A vain human offshoot race that lives in the human city. **Incompatible:** The race it adds would stop a player's new day. |
| ❌ | ⚪ | ❌ | [Race - Amazon](modules/raceamaz.md) (`raceamaz`) | A female-only player race unlocked after a number of dragon kills. **Incompatible:** New day would fail for anyone who picked this race. |
| ❌ | ⚪ | ❌ | [Race - Angel](modules/raceangel.md) (`raceangel`) | A high-level "good" player race with a defense bonus and its own cloud village, Sidhielar. **Incompatible:** New day refuses the race it adds. |
| ❌ | ⚪ | ❌ | [Race - Archangel](modules/racearchangel_city.md) (`racearchangel_city`) | A high-level "good" race with its own village (Vicus Sanctum). **Incompatible:** Adds a new race with its own village; new day refuses that race. |
| ❌ | ⚪ | ❌ | [Race - Barbarian](modules/racebarb.md) (`racebarb`) | A male-only race unlocked after a few dragon kills. **Incompatible:** New day would fail for anyone who picked this race. |
| ❌ | ⚪ | ❌ | [Race - Birdy](modules/racebirdy.md) (`racebirdy`) | A bird-folk race with a large defense bonus and its own village, Cliff Side. **Incompatible:** New day refuses the race it adds. |
| ❌ | ⚪ | ❌ | [Race - Byrd](modules/racebyrd.md) (`racebyrd`) | A winged tree-dwelling race that lives in the Elf village. **Incompatible:** The race it adds would stop a player's new day. |
| ❌ | ⚪ | ❌ | [Race - Byrd (city)](modules/racebyrdc.md) (`racebyrdc`) | The Byrd race (pet Hawk minion, more attack, less defense) with its own treetop village, Neergreve, and a temple where players buy short attack buffs. **Incompatible:** Once a player picks the race it adds, new day stops working. |
| ❌ | ⚪ | ❌ | [Race - canadian](modules/racecanadian.md) (`racecanadian`) | A joke race (Canadians "jazzed on Timmy's") that copies the core Human race: extra forest fights each day, plus a village (Ottawa) with its own rebranded stable, "Petland". **Incompatible:** The race it adds would stop a player's new day. |
| ❌ | ⚪ | ❌ | [Race - Celestial](modules/racecelestial.md) (`racecelestial`) | A cloud-dwelling race with a small combat buff and its own village, Tyranith. **Incompatible:** New day would fail for anyone who picked this race. |
| ❌ | ⚪ | ❌ | [Race - Centaur](modules/racecentaur.md) (`racecentaur`) | A horse-folk race that lives in the Human village and gets extra travel between cities each day. **Incompatible:** The race it adds would stop a player's new day. |
| ❌ | 🟢 | ❌ | [Race - Custom Troll Weapons](modules/customweapons_troll.md) (`customweapons_troll`) | Gives Troll characters their own list of weapon names (sticks, clubs, flails, morningstars) and keeps them out of the normal weapon shop except in the Dwarf city. **Not planned:** Its Troll weapon names were written for one other server. |
| ❌ | ⚪ | ❌ | [Race - Cyclops](modules/racecyclops.md) (`racecyclops`) | A fully configurable "giant" race from a generic race-pack template: every stat bonus is a setting, and the race itself levels up as the player wins fights. **Incompatible:** A player who chose this race could not get a new day. |
| ❌ | ⚪ | ❌ | [Race - Dark Elf](modules/racedarkelf.md) (`racedarkelf`) | A Dark Elf race with a very small defense bonus and its own gloomy village, Kemsley. **Incompatible:** Picking this race would lock a player out of the new day. |
| ❌ | ⚪ | ❌ | [Race - Dark Felyne](modules/racedarkfelyne.md) (`racedarkfelyne`) | A dark variant of the core Felyne (cat) race with a defense bonus. **Incompatible:** New day would fail for anyone who picked this race. |
| ❌ | ⚪ | ❌ | [Race - Dark Pixie](modules/racedarkpixie.md) (`racedarkpixie`) | A small attack-bonus race that lives in the Draconis village. **Incompatible:** A player who chose this race could not get a new day. |
| ❌ | ⚪ | ❌ | [Race - Demon](modules/racedemon.md) (`racedemon`) | A high-level "evil" player race with an attack bonus and its own underworld village, Tartaros. **Incompatible:** Once a player picks the race it adds, new day stops working. |
| ❌ | ⚪ | ❌ | [Race - Demonic Angel](modules/racedemonangel.md) (`racedemonangel`) | A donator-only race bought in the Hunter's Lodge. **Incompatible:** The race it adds would stop a player's new day. |
| ❌ | ⚪ | ❌ | [Race - Deryni](modules/racederyni.md) (`racederyni`) | A Human-style race (one extra forest fight a day) with its own forest village, Cor Culdi, whose stables are rebranded as "Pandora's Ranch". **Incompatible:** A player who chose this race could not get a new day. |
| ❌ | ⚪ | ❌ | [Race - Donator only Dragon Rider](modules/racedragonr.md) (`racedragonr`) | A donator race bought in the Hunter's Lodge. **Incompatible:** New day would fail for anyone who picked this race. |
| ❌ | 🟡 | ➖ | [Race - Drachen](modules/racedrachen.md) (`racedrachen`) | A German-language playable race "Drachen" (dragons) with its own hidden village, Drachenberg. Drachen get a strong permanent attack and defence bonus that grows with level, but a 90% chance of dying in the mine. Although it came from the anpera 0.9.7 archive, it is a 1.x module. **Not started:** to be rewritten on Resurrection Enhanced's shared race helper ([#221](https://github.com/Dragonsys/lotgd-resurrection-enhanced/issues/221)); the earlier conversion was removed. |
| ❌ | ⚪ | ❌ | [Race - Draconis (city)](modules/racedraconis.md) (`racedraconis`) | A half-dragon race whose power grows the more evil the player's alignment is, with its own village, Cecrops. **Incompatible:** New day refuses the race it adds. |
| ❌ | ⚪ | ❌ | [Race - Draconus](modules/racedraconus.md) (`racedraconus`) | A late-game, female-only dragon-folk race living in the Human village, adapted from a Succubus race. **Incompatible:** Picking this race would lock a player out of the new day. |
| ❌ | ⚪ | ❌ | [Race - Dragon Rider](modules/racedrider.md) (`racedrider`) | The original, free version of the Dragon Rider race (living in the Elf village). **Incompatible:** The race it adds would stop a player's new day. |
| ❌ | ⚪ | ❌ | [Race - Dragoon](modules/racedragoon.md) (`racedragoon`) | A donator race bought in the Hunter's Lodge and usable after enough dragon kills. **Incompatible:** Picking this race would lock a player out of the new day. |
| ❌ | ⚪ | ❌ | [Race - Drakling](modules/racedrakling.md) (`racedrakling`) | A "dragon-blooded" race built on the same configurable race-pack template as `racecyclops`: every bonus is a setting and the race levels up through forest and PvP wins. **Incompatible:** A player who chose this race could not get a new day. |
| ❌ | ⚪ | ❌ | [Race - Drow](modules/racedrow.md) (`racedrow`) | A dark-elf race that lives in the Elf village and gets extra hitpoints each day based on its favor with Ramius. **Incompatible:** New day would fail for anyone who picked this race. |
| ❌ | 🟡 | ➖ | [Race - Dunkelelf](modules/racedunkelelf.md) (`racedunkelelf`) | Adds the playable race "Dunkelelf" (dark elf) with its own home village, Ositia by default. Dark elves get a small permanent attack and defence bonus that grows with level. Player-facing text is mostly German. **Not started:** to be rewritten on Resurrection Enhanced's shared race helper ([#221](https://github.com/Dragonsys/lotgd-resurrection-enhanced/issues/221)); the earlier conversion was removed. |
| ✅ | — | 📦 | [Race - Dwarf](modules/racedwarf.md) (`racedwarf`) | The core Dwarf player race. |
| ❌ | ⚪ | ❌ | [Race - Elemental](modules/raceelemental.md) (`raceelemental`) | A race with its own village, Elemenia, that gets one of four random elemental buffs each day (flame shield, healing, stone skin or wind blades). **Incompatible:** The race it adds would stop a player's new day. |
| ✅ | — | 📦 | [Race - Elf](modules/raceelf.md) (`raceelf`) | The core Elf player race. |
| ❌ | ⚪ | ❌ | [Race - Equine](modules/racehorse.md) (`racehorse`) | A horse-folk race whose only bonus is 20 extra travel points per day, plus its own grassland village (Breyar by default) with a re-themed stable. **Incompatible:** The race it adds would stop a player's new day. |
| ❌ | ⚪ | ❌ | [Race - Faerie](modules/racefaer.md) (`racefaer`) | A female-only race living in the Elf village, with a defense bonus that grows with the player's charm (capped). **Incompatible:** New day refuses the race it adds. |
| ❌ | ⚪ | ❌ | [Race - Felyne](modules/racecat.md) (`racecat`) | A cat-people player race that lives in the human city. **Incompatible:** Picking this race would lock a player out of the new day. |
| ❌ | ⚪ | ❌ | [Race - Ferengi](modules/raceferengi.md) (`raceferengi`) | A Star Trek joke race that is a near-copy of the core Human race: one extra forest fight a day and its own village, Ferenginar, with Bertold's Bestiary as the stable. **Incompatible:** A player who chose this race could not get a new day. |
| ❌ | ⚪ | ❌ | [Race - Fiend](modules/racefiend.md) (`racefiend`) | A fire-and-brimstone race with a small defense bonus and its own village, Pythirian. **Incompatible:** New day refuses the race it adds. |
| ❌ | ⚪ | ❌ | [Race - Formorian Monk](modules/raceformorianmonk.md) (`raceformorianmonk`) | A monk race living in the Troll village, built from the core Felyne code. **Incompatible:** A player who chose this race could not get a new day. |
| ❌ | ⚪ | ❌ | [Race - Gargoyle](modules/racegargoyle.md) (`racegargoyle`) | A slow, tough cave race living in the Dwarf village: roughly double defense and an extra PvP fight a day, but a quarter of the day's forest fights lost. **Incompatible:** A player who chose this race could not get a new day. |
| ❌ | ⚪ | ❌ | [Race - Geek](modules/racegeek.md) (`racegeek`) | A joke computer-geek race with a defense bonus and its own village, "Program Files". **Incompatible:** Picking this race would lock a player out of the new day. |
| ❌ | ⚪ | ❌ | [Race - Gefallener Engel (Fallen Angel)](modules/racefallenangel.md) (`racefallenangel`) | A German high-level donator race, "Fallen Angel", living in the Vampire village. **Incompatible:** New day would fail for anyone who picked this race. |
| ❌ | ⚪ | ❌ | [Race - Ghoul](modules/raceghoul.md) (`raceghoul`) | An undead race living in the Vampire village that gets extra hitpoints each day based on its favor with Ramius. **Incompatible:** Once a player picks the race it adds, new day stops working. |
| ❌ | ⚪ | ❌ | [Race - Giant](modules/racegiant.md) (`racegiant`) | A player race of Giants with extra hit points and attack that grows with level, plus their own village (Elbaf by default) when `cities` is active. **Incompatible:** The race it adds would stop a player's new day. |
| ❌ | ⚪ | ❌ | [Race - Gnome (city)](modules/racegnome.md) (`racegnome`) | A gem-obsessed Gnome race with its own village (Elysombra by default). **Incompatible:** The race it adds would stop a player's new day. |
| ❌ | ⚪ | ❌ | [Race - God](modules/racegod.md) (`racegod`) | A male-only, high-DK "God" race with a flat +30% attack buff. **Incompatible:** New day would fail for anyone who picked this race. |
| ❌ | ⚪ | ❌ | [Race - Goddess](modules/racegoddess.md) (`racegoddess`) | Intended as the female-only counterpart of `racegod` (+30% attack, high DK requirement). **Incompatible:** Picking this race would lock a player out of the new day. |
| ❌ | ⚪ | ❌ | [Race - Goth](modules/racegoth.md) (`racegoth`) | A Goth race (based on the Vampire race) whose attack bonus grows with the player's favor with Ramius, plus its own village, "Music City". **Incompatible:** New day would fail for anyone who picked this race. |
| ❌ | ⚪ | ❌ | [Race - Greedy Barbarian](modules/racegreedy_barbarian.md) (`racegreedy_barbarian`) | A Barbarian variant that earns extra forest experience and has its own sky city (Hrothgar by default) with a "Misty Cloud" ale bar. **Incompatible:** Picking this race would lock a player out of the new day. |
| ❌ | ⚪ | ❌ | [Race - Greedy Dwarf](modules/racegreedydwarf.md) (`racegreedydwarf`) | A Dwarf variant whose attack bonus is meant to grow with the gold on hand, and which earns extra creature gold. **Incompatible:** New day refuses the race it adds. |
| ❌ | ⚪ | ❌ | [Race - Green Dragon](modules/racedragon.md) (`racedragon`) | Lets players be a young Green Dragon after a few dragon kills: a fire-breath minion and a defense bonus, living in the Human village. **Incompatible:** Once a player picks the race it adds, new day stops working. |
| ❌ | ⚪ | ❌ | [Race - Half-Elf](modules/racehalfelf.md) (`racehalfelf`) | A Half-Elf race living in the Elf village: one extra forest fight per day and a defense buff, but less gold. **Incompatible:** Picking this race would lock a player out of the new day. |
| ❌ | ⚪ | ❌ | [Race - Halfling](modules/racehalf.md) (`racehalf`) | A simple Halfling race with +20% creature gold and its own western village, "Overthere". **Incompatible:** New day would fail for anyone who picked this race. |
| ❌ | ⚪ | ❌ | [Race - Halfling](modules/racehalfling.md) (`racehalfling`) | A sneaky Halfling race meant to live in the Gnome village: +30% creature gold, a defense buff, thief specialty, and fewer PvP fights. **Incompatible:** Once a player picks the race it adds, new day stops working. |
| ❌ | ⚪ | ❌ | [Race - Harpy](modules/raceharpy.md) (`raceharpy`) | A female-only, fully configurable "levelling" race from Thanatos's RacePack (siblings: `raceminotaur`, `raceorc`). **Incompatible:** New day would fail for anyone who picked this race. |
| ✅ | — | 📦 | [Race - Human](modules/racehuman.md) (`racehuman`) | The core Human player race. |
| ❌ | ⚪ | ❌ | [Race - Imp](modules/raceimp.md) (`raceimp`) | A male-only Imp race living in the Elf village, with an attack buff based on the player's charm. **Incompatible:** A player who chose this race could not get a new day. |
| ❌ | ⚪ | ❌ | [Race - Joker](modules/racejoker.md) (`racejoker`) | A chaotic "Improbable Island" race whose stats are re-rolled at random every day, with its own village (AceHigh) and four once-per-use combat powers. **Incompatible:** New day would fail for anyone who picked this race. |
| ❌ | ⚪ | ❌ | [Race - Kittymorph](modules/racekittymorph.md) (`racekittymorph`) | An "Improbable Island" cat-person race: more attack and charm, less defense, extra travel, bonus favor in the graveyard and a "Nude Fighting" combat power, with its own village (Kittania). **Incompatible:** The race it adds would stop a player's new day. |
| ❌ | ⚪ | ❌ | [Race - klingon](modules/raceklingon.md) (`raceklingon`) | A Star Trek-themed copy of the core Human race: one extra forest fight per day, plus a "space city" village (Quo'nos) with its own stable. **Incompatible:** The race it adds would stop a player's new day. |
| ❌ | ⚪ | ❌ | [Race - Kronos](modules/racekronos.md) (`racekronos`) | A defensive race (modelled on the core Troll/Dwarf pattern) from a war-ruined brimstone city, Athanasius. **Incompatible:** New day would fail for anyone who picked this race. |
| ❌ | ⚪ | ❌ | [Race - Lich](modules/racelich.md) (`racelich`) | An evil undead race that lives in the Vampire city. **Incompatible:** The race it adds would stop a player's new day. |
| ❌ | ⚪ | ❌ | [Race - Lizardman](modules/racelzrd.md) (`racelzrd`) | A Lizardman race with a flat attack bonus and its own desert city, Xargathus. **Incompatible:** The race it adds would stop a player's new day. |
| ❌ | ⚪ | ❌ | [Race - Lupine](modules/racelupe.md) (`racelupe`) | A wolf-folk race with a tribal encampment village (Thundarulf), a short daily ancestral-spirits combat buff, and an optional "spirit ride" that teleports the player home at the cost of all HP and turns. **Incompatible:** New day would fail for anyone who picked this race. |
| ❌ | ⚪ | ❌ | [Race - Lycan](modules/racelycan.md) (`racelycan`) | A half-vampire, half-werewolf race for veteran players (50 DKs by default) living in the Vampire village. **Incompatible:** Picking this race would lock a player out of the new day. |
| ❌ | ⚪ | ❌ | [Race - Mermaid](modules/racemermaid.md) (`racemermaid`) | An undersea Mermaid race (a reskin of the core Human race) with its own city, Atlantis, and a Sea Witch stable. **Incompatible:** Once a player picks the race it adds, new day stops working. |
| ❌ | ⚪ | ❌ | [Race - Midget](modules/racemidget.md) (`racemidget`) | A crude-humour "Improbable Island" race: strong attack and defense buffs and a once-a-day "Midget Rage", offset by fewer travels, lower charm and lost graveyard favor. **Incompatible:** A player who chose this race could not get a new day. |
| ❌ | ⚪ | ❌ | [Race - Minotaur](modules/raceminotaur.md) (`raceminotaur`) | A male-only, fully configurable "levelling" race from Thanatos's RacePack (same code as `raceharpy` and `raceorc`). **Incompatible:** Picking this race would lock a player out of the new day. |
| ❌ | ⚪ | ❌ | [Race - Monkie](modules/racemonkie.md) (`racemonkie`) | A joke re-text of `raceimp`: a male-only monkey race living in the Elf village, with an attack buff based on charm. **Incompatible:** A player who chose this race could not get a new day. |
| ❌ | ⚪ | ❌ | [Race - Mutant](modules/racemutant.md) (`racemutant`) | An "Improbable Island" mutant race: +20% attack and defense and a life-draining "Noodly Appendage" power, at the cost of charm and graveyard favor. **Incompatible:** New day would fail for anyone who picked this race. |
| ❌ | ⚪ | ❌ | [Race - Ninja](modules/raceninja.md) (`raceninja`) | A "Shadow Warrior" Ninja race with a level-scaling defense buff and its own valley village, "Shadow Realm". **Incompatible:** Picking this race would lock a player out of the new day. |
| ❌ | ⚪ | ❌ | [Race - Orc](modules/raceorc.md) (`raceorc`) | A configurable "levelling" Orc race from Thanatos's RacePack (same code as `raceharpy` and `raceminotaur`, without the gold bonus). **Incompatible:** A player who chose this race could not get a new day. |
| ❌ | ⚪ | ❌ | [Race - Ork](modules/raceork.md) (`raceork`) | A German-language Ork race that lives in the Troll village. **Incompatible:** New day refuses the race it adds. |
| ❌ | ⚪ | ❌ | [Race - Paladin](modules/racepaladin.md) (`racepaladin`) | An alignment-based Paladin race with its own village, LightHaven: the better the player's alignment, the more daily hit points and forest fights. **Incompatible:** New day would fail for anyone who picked this race. |
| ❌ | ⚪ | ❌ | [Race - Penguin based on Race - Storm Giant by Chris Vorndran](modules/racepenguin.md) (`racepenguin`) | A cute Penguin race living in the `icetown` village, plus a premium "Emperor Penguin" variant bought in the Hunter's Lodge for donation points. **Incompatible:** New day refuses the race it adds. |
| ❌ | ⚪ | ❌ | [Race - Pirate](modules/racepirate.md) (`racepirate`) | A Pirate race (a reskin of the core Troll race) with a level-scaling attack bonus and its own port village, Port Royal. **Incompatible:** The race it adds would stop a player's new day. |
| ❌ | ⚪ | ❌ | [Race - Raver](modules/raceraver.md) (`raceraver`) | A copy of `racelycan` re-themed as party-going Ravers living in the Goth village. **Incompatible:** New day refuses the race it adds. |
| ❌ | ⚪ | ❌ | [Race - Robot](modules/racerobot.md) (`racerobot`) | An "Improbable Island" Robot race: more attack, much less defense, per-round self-repair, switchable over/underclock modes and a daily OverDrive, but no access to the healer. **Incompatible:** The race it adds would stop a player's new day. |
| ❌ | ⚪ | ❌ | [Race - Samurai](modules/racesamu.md) (`racesamu`) | A Samurai race living in the Human village, with a defense buff, frequent gem finds that also raise attack permanently, and almost no mine deaths. **Incompatible:** New day refuses the race it adds. |
| ❌ | ⚪ | ❌ | [Race - Sandeman](modules/racesandeman.md) (`racesandeman`) | A nomadic warrior race living in the Human village (based on the core Felyne race): attack and defense bonuses, occasional gems, less gold. **Incompatible:** A player who chose this race could not get a new day. |
| ❌ | ⚪ | ❌ | [Race - Saurian](modules/racesaurian.md) (`racesaurian`) | A lizard-folk player race that lives in the troll city. **Incompatible:** New day would fail for anyone who picked this race. |
| ❌ | ⚪ | ❌ | [Race - Searinoa](modules/racesearinoa.md) (`racesearinoa`) | A water-wielding swamp race bought with donation points in the Hunter's Lodge. **Incompatible:** New day refuses the race it adds. |
| ❌ | ⚪ | ❌ | [Race - Selkie](modules/raceselkie.md) (`raceselkie`) | A rare water-fey race that only unlocks for experienced Elf or Human players skilled in Mystical Powers. **Incompatible:** Picking this race would lock a player out of the new day. |
| ❌ | ⚪ | ❌ | [Race - Slug](modules/raceslug.md) (`raceslug`) | A joke player race that lives in the human city. **Incompatible:** The race it adds would stop a player's new day. |
| ❌ | ⚪ | ❌ | [Race - Smurf](modules/race_smurf.md) (`race_smurf`) | A joke race for players with enough dragon kills. **Incompatible:** Once a player picks the race it adds, new day stops working. |
| ❌ | ⚪ | ❌ | [Race - Storm Giant](modules/racestorm.md) (`racestorm`) | A premium player race bought with donator points in the Hunter's Lodge. **Incompatible:** Picking this race would lock a player out of the new day. |
| ❌ | ⚪ | ❌ | [Race - Titan (city)](modules/racetitan.md) (`racetitan`) | A half-god player race with its own city, Promethopolis, whose daily bonuses depend on the player's alignment (from the `alignment` module). **Incompatible:** The race it adds would stop a player's new day. |
| ❌ | ⚪ | ❌ | [Race - Toki](modules/racebunny.md) (`racebunny`) | A rabbit-folk race ("Toki") with a defense bonus and its own hill village, Under Hill. **Incompatible:** New day would fail for anyone who picked this race. |
| ✅ | — | 📦 | [Race - Troll](modules/racetroll.md) (`racetroll`) | The core Troll player race. |
| ❌ | ⚪ | ❌ | [Race - Urgal](modules/raceurgal.md) (`raceurgal`) | A player race based on the Urgals of the Inheritance books, with its own fire-and-brimstone village (Orthiad). **Incompatible:** New day would fail for anyone who picked this race. |
| ❌ | ⚪ | ❌ | [Race - Vampire](modules/racevamp.md) (`racevamp`) | A Vampire race whose attack bonus grows with the player's favour with Ramius. **Incompatible:** Once a player picks the race it adds, new day stops working. |
| ❌ | ⚪ | ❌ | [Race - Vampire](modules/racevampire.md) (`racevampire`) | A fully configurable Vampire race with a race-level system: every `cre_req` wins raises the player's Vampire level, which increases the race bonuses. **Incompatible:** New day refuses the race it adds. |
| ❌ | ⚪ | ❌ | [Race - Viking](modules/racevik.md) (`racevik`) | A Viking race that is free inside a dragon-kill window (default 28–47 DKs) and can otherwise be bought in the Hunter's Lodge for a limited number of dragon kills. **Incompatible:** New day would fail for anyone who picked this race. |
| ❌ | ⚪ | ❌ | [Race - Vulcan](modules/racevulcan.md) (`racevulcan`) | A copy of the core Human race module renamed to "Vulcan", with its own village (default "Vulcan") and stable. **Incompatible:** A player who chose this race could not get a new day. |
| ❌ | ⚪ | ❌ | [Race - Water Elf](modules/racewaterelf.md) (`racewaterelf`) | An elf sub-race living in the elf city with a strong defence bonus and a small gem bonus, at the cost of less gold and slightly more damage taken. **Incompatible:** The race it adds would stop a player's new day. |
| ❌ | ⚪ | ❌ | [Race - Werewolf](modules/racewerewolf.md) (`racewerewolf`) | A temporary race: Humans who have been infected (by the `rabidwerewolf` forest event) may turn into Werewolves on a full-moon new day. **Incompatible:** Turns infected Humans into a Werewolf race; new day refuses that race. |
| ❌ | ⚪ | ❌ | [Race - Whitelighter](modules/racewhitelighter.md) (`racewhitelighter`) | A "guardian angel" race (from the TV show Charmed) living in the human city. **Incompatible:** Picking this race would lock a player out of the new day. |
| ❌ | ⚪ | ❌ | [Race - Zombie](modules/racezombie.md) (`racezombie`) | A comic Zombie race from Improbable Island, with its own village (New Pittsburgh). **Incompatible:** New day refuses the race it adds. |
| ❌ | ⚪ | ❌ | [Race Creator](modules/race_creator.md) (`race_creator`) | A database-driven replacement for individual race modules: staff create, edit, activate and delete races in the Grotto, including per-race newday buffs and optional raw PHP hook code. **Incompatible:** Creates new races from the Grotto; players of them cannot get a new day. |
| ❌ | ⚪ | ❌ | [Race Customise Text](modules/race_customisetext.md) (`race_customisetext`) | An add-on for race_creator that lets staff replace the village, stables, armour shop, weapon shop and mercenary camp text for each created race. **Incompatible:** It only works for `race_creator` races, which cannot be used. |
| ❌ | ⚪ | ❌ | [Race Mine Death Chance](modules/race_minedeathchance.md) (`race_minedeathchance`) | Adds a "Mine Death Chance" tab to the race_creator editor. **Incompatible:** It only works for `race_creator` races, which cannot be used. |
| ❌ | ⚪ | ❌ | [Race Prerequisites](modules/race_prerequisites.md) (`race_prerequisites`) | A race_creator add-on that limits which created races a player can pick, based on dragon kills, alignment, charm, gender or available donation points. **Incompatible:** It only works for `race_creator` races, which cannot be used. |
| ❌ | 🔴 | ❌ | [Race System](modules/racesystem.md) (`racesystem`) | Shinobi Legends' all-in-one race and city module. Six Naruto-style "races" (Leaf, Mist, Sand, Rock, Lightning, Sound), each with its own village, village texts, racial buff and travel links, are defined in one data file instead of separate race modules. It is meant to be the only race module on the server. **Not planned:** Only matters with Cities (`cities`), which is not planned because the Villages module replaces it. |
| ❌ | ⚪ | ❌ | [Race Weapon/Armour Names](modules/race_weaponarmour.md) (`race_weaponarmour`) | A race_creator add-on that renames the 15 weapon and 15 armour levels and can make them cheaper for each created race, but only in that race's home village. **Incompatible:** It only works for `race_creator` races, which cannot be used. |
| ❌ | ⚪ | ❌ | [Rasse - Echse](modules/racesaur.md) (`racesaur`) | An old (0.9.8-era) German-language lizard-folk race ("Echse", from LoGD ext GER) with its own underground cave city, Zachazzas, and a "Zoo" stable. **Incompatible:** New day refuses the race it adds. |
| ❌ | ⚪ | ❌ | [Rasse - Echse (Race - Lizard)](modules/raceechse.md) (`raceechse`) | A German lizard-folk race ("Echse") that lives in the Human village and sometimes regenerates after forest fights by shedding its skin. **Incompatible:** New day would fail for anyone who picked this race. |
| ❌ | ⚪ | ❌ | [Rasse - Vampir](modules/racevampir.md) (`racevampir`) | A German-language Vampire race from the "Fertigkeiten" (skills) package. **Incompatible:** Once a player picks the race it adds, new day stops working. |
| ❌ | ⚪ | ❌ | [Rasse - Vanthira](modules/racevanthira.md) (`racevanthira`) | A German-language race of "wanderers between worlds" from the Fertigkeiten package. **Incompatible:** The race it adds would stop a player's new day. |

## Racial Buff

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ✅ | [Bloodlust](modules/rbufftroll.md) (`rbufftroll`) | A racial bonus (intended for Trolls) that adds attack based on the player's number of PvP kills. |
| ❌ | 🟡 | ✅ | [Gold Fever](modules/rbuffdwarf.md) (`rbuffdwarf`) | A racial bonus (intended for Dwarves) that raises the player's maximum hit points according to the gold they carry. |

## Rassen

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | ⚪ | ❌ | [Rasse - Lilty](modules/racelilty.md) (`racelilty`) | A German-language race of lance-wielding Lilty (from Final Fantasy Crystal Chronicles) with their own capital, Altamira. **Incompatible:** A player who chose this race could not get a new day. |
| ❌ | ⚪ | ❌ | [Rasse - Morph](modules/racemorph.md) (`racemorph`) | A German-language race of hardy "Morphs" from a miserable slum town, Jahkt Sadal, with extra max HP and a short regeneration buff. **Incompatible:** The race it adds would stop a player's new day. |

## Rewards

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ❌ | [Donation points for DKs](modules/dkdonationreward.md) (`dkdonationreward`) | Gives players free donation points every N dragon kills, with an optional message on the dragon-kill screen. **Not planned:** I'm leaving this dragon kill donation reward out. |
| ❌ | 🟢 | ✅ | [Newbie gem gift](modules/newbiegemgift.md) (`newbiegemgift`) | Gives each new player a one-time gift of gems, with a thank-you message, after a set number of new days. |

## RP Modules

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ❌ | [RP last comment when/in](modules/rp_lastcomment.md) (`rp_lastcomment`) | Shows, at the bottom of every village page, who last posted in each village's chat and how long ago. Helps roleplayers find active villages. **Not planned:** Only matters with Cities (`cities`), which is not planned because the Villages module replaces it. |

## RPG

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Bio Popup System](modules/shortbio.md) (`shortbio`) | A compact pop-up version of the core character biography page, meant to be opened from links added by other modules or skins. It adds no links itself and has an SQL injection in its lookup. **Not planned:** It has an SQL injection and copies the core bio. |
| ❌ | 🔴 | ❌ | [Charm Drain](modules/cpdrain.md) (`cpdrain`) | A small staff tool for roleplay-heavy servers: adds a form to the village page where staff can type a player's login to take 1 charm from them and announce it in the village chat and news. **Not planned:** It is a gag that staff use in roleplay. |

## RPGSL

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ✅ | [Acid Dragon](modules/aciddragon.md) (`aciddragon`) | A forest event in which a dragon may spit acid at players who have more charm than their dragon kills allow, burning off part of the excess. |
| ❌ | 🟡 | ✅ | [Confirm Race and Specialty](modules/confirmrs.md) (`confirmrs`) | Gives players a limited "undo" after picking their race or specialty during a new day. |
| ❌ | 🟢 | ✅ | [Forest Labyrinth](modules/forest_labyrinth.md) (`forest_labyrinth`) | A forest event meant as a balancing tool: players whose max hitpoints exceed a limit based on dragon kills and level can get lost in a labyrinth and permanently lose some of the excess max HP. |
| ❌ | 🔴 | ➖ | [Multi Slots](modules/slots.md) (`slots`) | Seven gold slot machines (Dragon, Gem, Death, Fruit, Color, LOTGD, Number) for the PQ Casino, each with its own cost, progressive jackpot and mini-jackpot. |
| ❌ | 🟢 | ❌ | [Mushroom Strength](modules/mushstrength.md) (`mushstrength`) | The original mushroom forest event: a coin flip between +1 attack with a full heal and -1 attack. **Not planned:** A coin-flip forest event for plus or minus one attack, with little to it. |
| ❌ | ⚪ | ❌ | [Race - Arachnus](modules/racearachnus.md) (`racearachnus`) | A high-level spider-folk race with strong attack and defense bonuses and two extra PvP fights a day, paid for with half the player's charm and reduced forest gold. **Incompatible:** New day refuses the race it adds. |
| ❌ | ⚪ | ❌ | [Race - Archdemon](modules/racearchdemon_city.md) (`racearchdemon_city`) | A high-level "evil" race with its own village (Vicus Nefastus). **Incompatible:** Adds a new race with its own village; new day refuses that race. |
| ❌ | ⚪ | ❌ | [Race - Greedy Samurai](modules/racegreedy_samurai.md) (`racegreedy_samurai`) | A gold-and-gem-hungry variant of the Samurai race (`racesamu`): extra creature gold, a chance at gems in forest fights, and a defense buff that also makes enemies hit much harder. **Incompatible:** Picking this race would lock a player out of the new day. |
| ❌ | 🔴 | ➖ | [Super Dragon Slots](modules/superslots.md) (`superslots`) | A 3x3 slot machine for the PQ Casino with eight paylines, a progressive jackpot, a progressive mini-jackpot and gem prizes. |
| ❌ | ⚪ | ❌ | [Time Warp](modules/timewarp.md) (`timewarp`) | A forest event with a swirling time warp in a puddle; jumping in gives the player an extra new day, limited to a set number of uses per day. **Incompatible:** Resurrection allows one new day per game day; its extra new day works only by getting around that safeguard. |
| ❌ | 🔴 | ❌ | [Turn Tavern](modules/turntavern.md) (`turntavern`) | A village tavern that sells extra forest turns for gold, with a daily limit. **Not planned:** I'm not planning to convert this tavern. |
| ❌ | 🔴 | ❌ | [Usechow Bathroom Module](modules/usechow_bathroom.md) (`usechow_bathroom`) | Adds a paid bathroom to Draco's Diner (from usechow). **Not planned:** An add-on for `usechow`, which is not planned. |

## Rule Modules

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ❌ | [Site Rules](modules/siterules.md) (`siterules`) | A simple "The Law" page listing up to 10 rules and 15 notes typed into the module settings, linked from the village. **Not planned:** It only lists rules typed into its settings on one page. |
| ❌ | 🟢 | ❌ | [Staff Rules](modules/staffrules.md) (`staffrules`) | A page in the superuser grotto listing up to ten staff rules and ten notes, entered by the admin in the module settings. **Not planned:** It only lists staff rules typed into its settings on a grotto page. |

## Serialised Editor

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Serialised Editor](modules/serialisededitor.md) (`serialisededitor`) | A superuser tool for viewing and editing serialized arrays stored in other modules' player prefs, for modules that have no editor of their own. **Not started:** Would need a complete rewrite: its write-back is broken. |

## Shades

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Alternative Resurrection](modules/alternativeresurrect.md) (`alternativeresurrect`) | Replaces the death overlord's normal resurrection with one that does not grant a new day. **Not planned:** The converted `otherwayresurrect` already does the same. |
| ❌ | 🟢 | ❌ | [Another Place In The Shades](modules/shadestalk.md) (`shadestalk`) | Adds a second chat room, "The Mourning Cemetery", for dead players in the Shades. **Not planned:** A second chat room that splits the audience. |
| ❌ | 🟢 | ✅ | [GraveStones](modules/gravestones.md) (`gravestones`) | A flavour page in the Shades where dead players read a random joke epitaph. |
| ❌ | 🟢 | ❌ | [GraveStones - Haunted House](modules/gravestoneshh.md) (`gravestoneshh`) | A flavour page that shows a random humorous epitaph. Linked from the Shades and from the Haunted House gardens. **Not planned:** I decided not to offer holiday or seasonal modules on Resurrection Enhanced, and this one belongs to that group. |
| ❌ | 🔴 | ❌ | [Kill a Foe](modules/killfoe.md) (`killfoe`) | Adds a Ramius favor in the graveyard: for `favor` points (default 500) a dead player can have Ramius kill any other player. **Not planned:** It needs a core file edit and is easily abused. |
| ❌ | 🟡 | ✅ | [Other Way Resurrection](modules/otherwayresurrect.md) (`otherwayresurrect`) | Adds a cheaper alternative resurrection from Ramius in exchange for a weakened, smelly body: low hitpoints, lost turns and charm, a combat debuff, and (optionally) no forest or PvP for the rest of the day. |
| ❌ | 🔴 | ➖ | [PvP in Shades](modules/pvpshades.md) (`pvpshades`) | Lets dead players attack other dead, logged-out players in the Shades, fighting with soul points for favor. |
| ❌ | 🟡 | ❌ | [Restore Soul from Graveyard](modules/restoresoul.md) (`restoresoul`) | Adds a graveyard link that lets a dead player pay favor to Ramius to restore their soul points to full. **Not planned:** The Mausoleum already restores souls for favor. |

## Shadowblack

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | ⚪ | ❌ | [Forest Special Race](modules/racefs.md) (`racefs`) | A forest event ("a strange light") that can temporarily transform the player into a special race (default "Ice Lizard") for a number of days, with its own combat skill and aura buffs. **Incompatible:** Turns the player into a temporary race (Ice Lizard); new day refuses that race. |

## Signet Series

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Signet Maze 1: Aria Dungeon](modules/signetd1.md) (`signetd1`) | The first of the five Signet Series dungeons (based on the 1985 game Phantasie). |
| ❌ | 🔴 | ➖ | [Signet Maze 2: Aarde Temple](modules/signetd2.md) (`signetd2`) | The second Signet Series dungeon, a temple maze unlocked by buying the Earth map from signetsale after earning the Air Signet in signetd1. |
| ❌ | 🔴 | ➖ | [Signet Maze 3: Wasser's Castle](modules/signetd3.md) (`signetd3`) | The third Signet Series dungeon, a castle maze unlocked by buying the Water map after earning the Earth Signet. |
| ❌ | 🔴 | ➖ | [Signet Maze 4: Fiamma's Fortress](modules/signetd4.md) (`signetd4`) | The fourth Signet Series dungeon, a fortress maze unlocked by buying the Fire map after earning the Water Signet. |
| ❌ | 🔴 | ➖ | [Signet Maze 5: Dark Lair](modules/signetd5.md) (`signetd5`) | The final Signet Series dungeon. |
| ❌ | 🟡 | ➖ | [Signet Sale](modules/signetsale.md) (`signetsale`) | The hub of the Signet Series: a map vendor who sells, one at a time, the maps that unlock the five Signet dungeons (signetd1-d5). |

## Skills

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Mining Basics](modules/mining.md) (`mining`) | A RuneScape-style Mining skill for the Avanae server: players mine ores at a village mine for skill experience (levels 1–99), with a chance of gems, mine collapses, a members-only Mining Guild at level 60 and a buyable skillcape at 99. Ores go into the `inventory` module as items. It needs the `skills` module and is written for a modernised core (`Lotgd\…` classes), so it will not run on stock 1.1.x without porting. **Not planned:** It stores its ores as items in the Inventory system (`inventory`), and that system is not converted. |
| ❌ | 🔴 | ❌ | [Skill Core Module](modules/skills.md) (`skills`) | Core of the Avanae server's RuneScape-style skill system: 14 gathering/crafting skills, each trainable to level 99, stored in a `skills` table and shown in the character stats. It also adds "Artisan Square" and "Guild Halls" sections to the village. It is written for a newer namespaced core and will not run on stock 1.1.x. **Not planned:** Only matters with the Inventory system (`inventory`), which is not converted. |

## Social

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Discord Index Display](modules/discord_widget.md) (`discord_widget`) | Embeds the Shinobi Legends Discord server widget at the bottom of the login page. **Not planned:** The whole module is a single Discord widget line. |

## Specialties

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | ⚪ | ❌ | [Black Knight](modules/blackknight.md) (`blackknight`) | A specialty ("Black Knight", code `BK`) with four necromantic combat skills, plus a broken "Necromancer Hall" shop that cannot be reached. **Incompatible:** A player who picks its new specialty (`BK`) can no longer get a new day. |
| ❌ | ⚪ | ❌ | [Gunsmanship](modules/gunsmanship.md) (`gunsmanship`) | A gun-themed player specialty (code `GS`) with four combat skills. **Incompatible:** A player who picks its specialty (`GS`) can no longer get a new day. |
| ❌ | 🟢 | ❌ | [Mana Core](modules/mana.md) (`mana`) | A base "mana" resource for other skill/spell modules to use. **Not planned:** A shell module whose add-ons are not converted, so it does nothing alone. |
| ❌ | 🔴 | ❌ | [Skill Editor](modules/skilleditor.md) (`skilleditor`) | A superuser editor for the `skills` table used by the mana skill system: list, add, edit and delete skills (name, specialty type, level requirement, mana cost and the buff fields the skill applies). **Not planned:** An editor for the skills table of `mana`, which is itself a shell. |
| ❌ | ⚪ | ❌ | [Specialty - Alchemist](modules/specialtyalchemist.md) (`specialtyalchemist`) | An alchemy specialty (code `XX`) with four combat skills. **Incompatible:** The core accepts only DA/MP/TS from the bundled modules, so a new specialty (code XX) cannot be offered. |
| ❌ | ⚪ | ❌ | [Specialty - Arcane Runes](modules/specialtyarcanerunes.md) (`specialtyarcanerunes`) | A rune-magic specialty (code `AR`) with four combat skills. **Incompatible:** A new specialty with code AR, but the core takes only DA/MP/TS from the bundled modules. |
| ❌ | ⚪ | ❌ | [Specialty - Arcanist Skills](modules/specialtyarcanistskills.md) (`specialtyarcanistskills`) | A spellcaster specialty (code `AS`) with four combat skills, including dragon-form transformations, plus a book in Lonny's Castle library that raises the skill. **Incompatible:** Code PS is not one of the three bundled specialties (DA/MP/TS), the only ones the core accepts. |
| ❌ | ⚪ | ❌ | [Specialty - Archer](modules/specialtyarcher.md) (`specialtyarcher`) | A bow-themed specialty (code `AR`) with five combat skills costing 1–5 use points. **Incompatible:** The core accepts only the bundled DA/MP/TS specialties, so code AR is never offered. |
| ❌ | ⚪ | ❌ | [Specialty - Barbarian](modules/specialtybarbarian.md) (`specialtybarbarian`) | A D&D-style Barbarian specialty (code `BB`) with fairly modest combat buffs, offset by +1 max hit point every time the player beats a master. **Incompatible:** Specialty code BB would be a fourth choice, and the core allows only DA/MP/TS from the bundled modules. |
| ❌ | ⚪ | ❌ | [Specialty - Bard](modules/specialtybard.md) (`specialtybard`) | A charm-based Bard specialty (code `BA`) whose buff duration and daily uses grow with the player's charm. **Incompatible:** The core accepts only DA/MP/TS from the bundled modules, so a new specialty (code BA) cannot be offered. |
| ❌ | ⚪ | ❌ | [Specialty - Beast Calling](modules/specialtybeastcall.md) (`specialtybeastcall`) | A nature specialty (code `BC`) that summons animals in combat. **Incompatible:** A new specialty with code AR, but the core takes only DA/MP/TS from the bundled modules. |
| ❌ | ⚪ | ❌ | [Specialty - Black Knight](modules/specialtyblackknight.md) (`specialtyblackknight`) | An evil-knight specialty (code `BK`) restricted to players with low alignment and 25+ dragon kills. **Incompatible:** Code BK is not one of the three bundled specialties (DA/MP/TS), the only ones the core accepts. |
| ❌ | ⚪ | ❌ | [Specialty - Blood Magus](modules/specialtybloodmagus.md) (`specialtybloodmagus`) | A blood-magic specialty (code `BM`), loosely based on the D&D prestige class, whose stronger skills scale with the player's current hit points. **Incompatible:** The core accepts only the bundled DA/MP/TS specialties, so code BM is never offered. |
| ❌ | ⚪ | ❌ | [Specialty - CanadiaNinja](modules/specialtycanadianinja.md) (`specialtycanadianinja`) | A joke specialty (code `CN`) built around Tim Hortons coffee shop gags: timbit companions, stale coffee and an attack beaver. **Incompatible:** Specialty code CN would be a fourth choice, and the core allows only DA/MP/TS from the bundled modules. |
| ❌ | ⚪ | ❌ | [Specialty - Care of Magical Creatures](modules/specialtymagicalcreatures.md) (`specialtymagicalcreatures`) | A Harry Potter themed specialty (code `MC`) that summons magical creatures in combat. **Incompatible:** The core accepts only the bundled DA/MP/TS specialties, so code CM is never offered. |
| ❌ | ⚪ | ❌ | [Specialty - Castellan](modules/castellan.md) (`castellan`) | A high-level specialty ("Summon Mythical Creatures") available only after `mindk` dragon kills (default 100). **Incompatible:** The new day refuses any specialty except DA, MP or TS, so a player who picks its new "CA" specialty cannot get a new day. |
| ❌ | ⚪ | ❌ | [Specialty - Chaos Master](modules/specialty_chm.md) (`specialty_chm`) | A player specialty (chosen at new day) with four combat skills themed on soul/elemental power. **Incompatible:** Code 7 is not one of the three bundled specialties (DA/MP/TS), the only ones the core accepts. |
| ❌ | ⚪ | ❌ | [Specialty - Charms](modules/specialtycharms.md) (`specialtycharms`) | A Harry Potter themed specialty (code `CH`) with four charm spells. **Incompatible:** The core offers and runs only the three bundled specialty modules, and this would be a fourth. |
| ❌ | ⚪ | ❌ | [Specialty - Chicken Mage](modules/specialtychickenmage.md) (`specialtychickenmage`) | A joke specialty whose powers summon attacking chickens. **Incompatible:** The core accepts only DA/MP/TS from the bundled modules, so a new specialty (code CM) cannot be offered. |
| ❌ | ⚪ | ❌ | [Specialty - Chronomancy](modules/specialtychronomancer.md) (`specialtychronomancer`) | A time-magic specialty (code `CH`) based on Enderandrew's Druid module, with four combat skills and a Lonny's Castle library book. **Incompatible:** A new specialty with code CH, but the core takes only DA/MP/TS from the bundled modules. |
| ❌ | ⚪ | ❌ | [Specialty - Cleric](modules/specialtycleric.md) (`specialtycleric`) | A healing-focused D&D Cleric specialty (code `CL`). **Incompatible:** Code CL is not one of the three bundled specialties (DA/MP/TS), the only ones the core accepts. |
| ❌ | ⚪ | ❌ | [Specialty - Combat Tactics](modules/specialtycombattactics.md) (`specialtycombattactics`) | A modern-military specialty (code `CT`) built on the core Dark Arts template: backup troops, a knife ambush, disarm and a flashbang. **Incompatible:** The core accepts only the bundled DA/MP/TS specialties, so code CT is never offered. |
| ❌ | ⚪ | ❌ | [Specialty - Daemonic Powers](modules/specialtydaemon.md) (`specialtydaemon`) | A demonic specialty (code `DP`) that summons daemons and lowers the player's alignment when chosen and every day after. **Incompatible:** Specialty code DP would be a fourth choice, and the core allows only DA/MP/TS from the bundled modules. |
| ✅ | — | 📦 | [Specialty - Dark Arts](modules/specialtydarkarts.md) (`specialtydarkarts`) | One of the three core specialties (code `DA`): necromantic powers including a skeleton companion, a voodoo strike, a damage-halving curse and a total disable. |
| ❌ | ⚪ | ❌ | [Specialty - Diebeskünste (Thieving Skills, Fertigkeiten version)](modules/specialtythiefskillsfw.md) (`specialtythiefskillsfw`) | A German replacement for the core Thieving Skills specialty, part of the "Fertigkeiten" skill system. **Incompatible:** It is a replacement TS specialty, but the core binds TS to the bundled specialtythiefskills module and its fixed skills. |
| ❌ | ⚪ | ❌ | [Specialty - Draconic Magic](modules/specialtydraconicmagic.md) (`specialtydraconicmagic`) | A mana-based specialty (code `DM`) for Thanatos's Mana Core. **Incompatible:** A new specialty with code DM, but the core takes only DA/MP/TS from the bundled modules. |
| ❌ | ⚪ | ❌ | [Specialty - Dragoon Specialty](modules/specialtydragoon.md) (`specialtydragoon`) | A warrior specialty (code `dgr`) themed on fighting the Green Dragon, with mild heal/defence/attack buffs and one strong 10-round fury. **Incompatible:** Code dgr is not one of the three bundled specialties (DA/MP/TS), the only ones the core accepts. |
| ❌ | ⚪ | ❌ | [Specialty - Druide](modules/specialtydruid.md) (`specialtydruid`) | A German-language Druid specialty (code `DR`) from the "Fertigkeiten" (skills) system. **Incompatible:** The core accepts only the bundled DA/MP/TS specialties, so code DR is never offered. |
| ❌ | ⚪ | ❌ | [Specialty - Elementalist Skills](modules/specialtyelementalistskills.md) (`specialtyelementalistskills`) | An elemental-summoning specialty (code `EL`). **Incompatible:** Specialty code EL would be a fourth choice, and the core allows only DA/MP/TS from the bundled modules. |
| ❌ | ⚪ | ❌ | [Specialty - Fighter](modules/specialtyfighter.md) (`specialtyfighter`) | A D&D-style Fighter specialty (code `FI`) with straightforward attack/defence feats and a Lonny's Castle library book. **Incompatible:** The core accepts only DA/MP/TS from the bundled modules, so a new specialty (code FI) cannot be offered. |
| ❌ | ⚪ | ❌ | [Specialty - Forbidden Arts](modules/specialtyforbiddenarts.md) (`specialtyforbiddenarts`) | A mana-based specialty (code `FA`) for Thanatos's Mana Core. **Incompatible:** A new specialty with code FA, but the core takes only DA/MP/TS from the bundled modules. |
| ❌ | ⚪ | ❌ | [Specialty - Fruit Thrower](modules/specialtyfruit.md) (`specialtyfruit`) | A joke specialty (code `FT`) where the player throws apples, drops banana peels and eats fruit. **Incompatible:** Code FT is not one of the three bundled specialties (DA/MP/TS), the only ones the core accepts. |
| ❌ | ⚪ | ❌ | [Specialty - Geek](modules/specialtygeek.md) (`specialtygeek`) | A joke computer-geek specialty (code `GK`) made by re-texting Lexington's White Knight. **Incompatible:** The core accepts only the bundled DA/MP/TS specialties, so code GK is never offered. |
| ❌ | 🔴 | ❌ | [Specialty - Genjutsu](modules/specialtyGenjutsu.md) (`specialtyGenjutsu`) | A Naruto-renamed copy of the core Mystical Powers specialty. On Shinobi Legends it was retired: players can no longer pick it at the new day, but existing characters keep its skills. It uses the same specialty code (`MP`) as core Mystical Powers, so do not run both. **Not planned:** A renamed copy of the converted core Mystical Powers (`specialtymysticpower`) that uses the same specialty code `MP`, so the two clash. |
| ❌ | ⚪ | ❌ | [Specialty - Geomancy](modules/specialtygeomancy.md) (`specialtygeomancy`) | An earth-magic specialty (code `GE`) based on the core Mystical Powers module. **Incompatible:** Specialty code GE would be a fourth choice, and the core allows only DA/MP/TS from the bundled modules. |
| ❌ | ⚪ | ❌ | [Specialty - Gladiator](modules/specialtygladiator.md) (`specialtygladiator`) | An arena-fighter specialty (code `GL`) based on the core Mystical Powers module. **Incompatible:** The core accepts only DA/MP/TS from the bundled modules, so a new specialty (code GL) cannot be offered. |
| ❌ | ⚪ | ❌ | [Specialty - Goth Rocker](modules/specialtygothrocker.md) (`specialtygothrocker`) | A rock-music specialty (code `GR`) built from the Lunarian Powers template. **Incompatible:** A new specialty with code GR, but the core takes only DA/MP/TS from the bundled modules. |
| ❌ | ⚪ | ❌ | [Specialty - Green Dragon Magics](modules/specialtygreendragon.md) (`specialtygreendragon`) | A fire-breathing specialty (code `GD`) meant to accompany the Green Dragon race, based on the Chicken Mage specialty. **Incompatible:** Code GD is not one of the three bundled specialties (DA/MP/TS), the only ones the core accepts. |
| ❌ | ⚪ | ❌ | [Specialty - Grey Knight](modules/specialtygreyknight.md) (`specialtygreyknight`) | A neutral-knight specialty (code `GK`) restricted to players with middling alignment, part of a set with the White and Black Knights. **Incompatible:** The core accepts only the bundled DA/MP/TS specialties, so code GK is never offered. |
| ❌ | ⚪ | ❌ | [Specialty - Hand Techniques](modules/specialtyhand.md) (`specialtyhand`) | An assassin-style martial specialty (code `HT`) with enemy-weakening skills. **Incompatible:** Specialty code HT would be a fourth choice, and the core allows only DA/MP/TS from the bundled modules. |
| ❌ | ⚪ | ❌ | [Specialty - Jedi](modules/specialtyjedi.md) (`specialtyjedi`) | A Star Wars "light side of the Force" specialty (code `FJ`) whose skills scale with the player's level. **Incompatible:** The core accepts only DA/MP/TS from the bundled modules, so a new specialty (code FJ) cannot be offered. |
| ❌ | ⚪ | ❌ | [Specialty - Juggling Act](modules/specialtyjuggle.md) (`specialtyjuggle`) | A juggler specialty (code `JA`), based on Hand Techniques, whose skills spend the player's gold and, at the top level, throw away the player's weapon and armour for good. **Incompatible:** A new specialty with code JA, but the core takes only DA/MP/TS from the bundled modules. |
| ❌ | ⚪ | ❌ | [Specialty - Laziness](modules/specialty_laziness.md) (`specialty_laziness`) | A joke player specialty about doing nothing, with four combat skills (Wait, Con, Daydream, Make Excuses). **Incompatible:** The core accepts only the bundled DA/MP/TS specialties, so code lazy is never offered. |
| ❌ | ⚪ | ❌ | [Specialty - Lunarian Powers](modules/specialtylunarianpowers.md) (`specialtylunarianpowers`) | A moon-magic specialty (code `LP`) built with Lonny's Module Builder template. **Incompatible:** Code LP is not one of the three bundled specialties (DA/MP/TS), the only ones the core accepts. |
| ❌ | ⚪ | ❌ | [Specialty - Magician](modules/specialtymagician.md) (`specialtymagician`) | A stage-magician specialty (code `MA`) with rabbit-themed skills. **Incompatible:** Resurrection offers and runs only the three bundled specialty modules, and this would add a fourth. |
| ❌ | 🔴 | ❌ | [Specialty - Medical Ninjutsu](modules/specialtyMedNinjutsu.md) (`specialtyMedNinjutsu`) | A healing-focused specialty (code `MN`) in the classic one-module-per-specialty style. On Shinobi Legends it was retired: players can no longer pick it at the new day, but existing characters keep its skills. **Not planned:** Shinobi Legends has already retired this specialty, so I am not converting it. |
| ❌ | ⚪ | ❌ | [Specialty - Melee](modules/specialtymelee.md) (`specialtymelee`) | A simple fist-fighting specialty from the Avanae server with three direct-damage attacks. It uses the namespaced `Database` class, so it needs Avanae's newer core, and it has a bug that interferes with every other specialty. **Not planned:** The game's specialty list is fixed to its three bundled specialties (Dark Arts, Mystic Powers and Thieving Skills), so a Melee specialty could never be chosen. |
| ❌ | ⚪ | ❌ | [Specialty - Merchant Skills](modules/specialtymerchantskills.md) (`specialtymerchantskills`) | A wealthy-merchant specialty (code `ME`) whose skills are themed on money (flashing wealth, bribes, hired help). **Incompatible:** Specialty code ME would be a fourth choice, and the core allows only DA/MP/TS from the bundled modules. |
| ❌ | ⚪ | ❌ | [Specialty - Monk Skills](modules/specialtymonkskills.md) (`specialtymonkskills`) | An unarmed Monk specialty (code `MN`). **Incompatible:** The core accepts only DA/MP/TS from the bundled modules, so a new specialty (code MN) cannot be offered. |
| ❌ | ⚪ | ❌ | [Specialty - Mystical Powers](modules/specialtymysticalpowers.md) (`specialtymysticalpowers`) | A mana-based specialty (code `MP`) for Thanatos's Mana Core. **Incompatible:** A second Mystical Powers specialty cannot work next to the bundled one, because the core offers and runs only the three bundled specialty modules. |
| ✅ | — | 📦 | [Specialty - Mystical Powers](modules/specialtymysticpower.md) (`specialtymysticpower`) | One of the three core specialties (code `MP`): elemental magic with regeneration, area damage, life steal and a damage-reflecting aura. |
| ❌ | ⚪ | ❌ | [Specialty - Nekomancer](modules/specialtynekomancer.md) (`specialtynekomancer`) | A cat-summoning specialty (code `NM`) with five skills, a "Class Proficiency" level that grows over time, and extra perks for Felyne-race players. **Incompatible:** A new specialty with code NM, but the core takes only DA/MP/TS from the bundled modules. |
| ❌ | ⚪ | ❌ | [Specialty - Ninja](modules/specialtyninja.md) (`specialtyninja`) | A basic stealth/assassin specialty (code `NI`) with four combat skills, available to everyone with no restrictions. **Incompatible:** Code NI is not one of the three bundled specialties (DA/MP/TS), the only ones the core accepts. |
| ❌ | 🔴 | ❌ | [Specialty - Ninjutsu](modules/specialtyNinjutsu.md) (`specialtyNinjutsu`) | A Naruto-renamed copy of the core Dark Arts specialty. On Shinobi Legends it was retired: players can no longer pick it at the new day, but existing characters keep its skills. It uses the same specialty code (`DA`) as core Dark Arts, so do not run both. **Not planned:** A renamed copy of the converted core Dark Arts (`specialtydarkarts`) that uses the same specialty code `DA`, so the two clash. |
| ❌ | ⚪ | ❌ | [Specialty - Paladin](modules/specialtypaladin.md) (`specialtypaladin`) | A holy-warrior specialty (code `PL`, "Paladin Gifts") whose daily uses depend on good alignment. **Incompatible:** The core accepts only the bundled DA/MP/TS specialties, so code PL is never offered. |
| ❌ | ⚪ | ❌ | [Specialty - Profit Skills](modules/specialtyprofitskills.md) (`specialtyprofitskills`) | A gold-and-greed themed specialty (code `PS`) built as a reskin of the core Dark Arts module. **Incompatible:** Specialty code PS would be a fourth choice, and the core allows only DA/MP/TS from the bundled modules. |
| ❌ | ⚪ | ❌ | [Specialty - Psionic Skills](modules/specialtypsionicskills.md) (`specialtypsionicskills`) | A mind-power specialty (code `PS`) with four combat skills, optionally gated by dragon kills and donation points. **Incompatible:** The core accepts only DA/MP/TS from the bundled modules, so a new specialty (code PS) cannot be offered. |
| ❌ | ⚪ | ❌ | [Specialty - Psychic Powers](modules/specialtypsychic.md) (`specialtypsychic`) | A psychic specialty (code `PE`) with anticipation, damage, healing and a blast skill. **Incompatible:** A new specialty with code PE, but the core takes only DA/MP/TS from the bundled modules. |
| ❌ | ⚪ | ❌ | [Specialty - Quidditch Skills](modules/specialtyquidditch.md) (`specialtyquidditch`) | A Harry Potter themed specialty (code `QS`) for a Voldemort-flavoured server, adapted from a Tactics specialty. **Incompatible:** Code QS is not one of the three bundled specialties (DA/MP/TS), the only ones the core accepts. |
| ❌ | ⚪ | ❌ | [Specialty - Ranger](modules/specialtyranger.md) (`specialtyranger`) | A nature specialty (code `RS`, "Ranger Senses") with animal and plant skills. **Incompatible:** The core accepts only the bundled DA/MP/TS specialties, so code RS is never offered. |
| ❌ | ⚪ | ❌ | [Specialty - Rhetoric](modules/specialtyrhetoric.md) (`specialtyrhetoric`) | A comic "power of words" specialty (code `RH`, "Rhetoric Skills"). **Incompatible:** Specialty code RH would be a fourth choice, and the core allows only DA/MP/TS from the bundled modules. |
| ❌ | ⚪ | ❌ | [Specialty - Rogue](modules/specialtyrogue.md) (`specialtyrogue`) | A D&D-style Rogue specialty (code `RO`, "Rogue Feats") with four combat skills, unlocked by dragon kills. **Incompatible:** The core accepts only DA/MP/TS from the bundled modules, so a new specialty (code RO) cannot be offered. |
| ❌ | ⚪ | ❌ | [Specialty - Seductive Skills](modules/specialtyseductiveskills.md) (`specialtyseductiveskills`) | A charm/seduction specialty (code `SE`). **Incompatible:** A new specialty with code SE, but the core takes only DA/MP/TS from the bundled modules. |
| ❌ | ⚪ | ❌ | [Specialty - Sith](modules/specialtysith.md) (`specialtysith`) | A Star Wars "dark side of the Force" specialty (code `FS`) with four Force powers. **Incompatible:** Code FS is not one of the three bundled specialties (DA/MP/TS), the only ones the core accepts. |
| ❌ | ⚪ | ❌ | [Specialty - Stratomancer](modules/specialtystratomancer.md) (`specialtystratomancer`) | A weather-magic specialty (code `ST`, "Weather Control") with four combat skills, plus a button in the village (and Shades) that lets the player spend a use point to change the `weather` module's current weather. **Incompatible:** The core accepts only the bundled DA/MP/TS specialties, so code ST is never offered. |
| ❌ | ⚪ | ❌ | [Specialty - Summoner](modules/specialtysummoner.md) (`specialtysummoner`) | A summoning specialty (code `SU`) whose four skills call minions that scale with the player's level. **Incompatible:** Specialty code SU would be a fourth choice, and the core allows only DA/MP/TS from the bundled modules. |
| ❌ | ⚪ | ❌ | [Specialty - Swordsman](modules/specialtyswordsman.md) (`specialtyswordsman`) | A plain fighter specialty (code `SW`) with four melee skills, available to everyone. **Incompatible:** The core accepts only DA/MP/TS from the bundled modules, so a new specialty (code SW) cannot be offered. |
| ❌ | ⚪ | ❌ | [Specialty - Tactics](modules/specialtytacticsskills.md) (`specialtytacticsskills`) | A strategy specialty (code `TA`, "Tactics Skills") with four combat skills, unlocked by dragon kills. **Incompatible:** A new specialty with code TA, but the core takes only DA/MP/TS from the bundled modules. |
| ❌ | 🔴 | ❌ | [Specialty - Taijutsu](modules/specialtyTaijutsu.md) (`specialtyTaijutsu`) | An old-style (non-specialtysystem) Naruto-themed specialty, made by renaming the core Thieving Skills module. It is not selectable as written and it uses the same specialty code `TS` as Thieving Skills, so it clashes with that module; not recommended. **Not planned:** A renamed copy of the converted core Thieving Skills (`specialtythiefskills`) that uses the same specialty code `TS`, so the two clash. |
| ❌ | ⚪ | ❌ | [Specialty - Telekinesis](modules/specialtytelekinesis.md) (`specialtytelekinesis`) | A mind-over-matter specialty (code `TK`) built from the core Dark Arts module, available to everyone. **Incompatible:** The core accepts only DA/MP/TS, so a new specialty (code TK) has no way in. |
| ✅ | — | 📦 | [Specialty - Thieving Skills](modules/specialtythiefskills.md) (`specialtythiefskills`) | One of the three core specialties (code `TS`): rogue tricks that weaken the enemy or multiply the player's attack and defense. |
| ❌ | ⚪ | ❌ | [Specialty - Unholy Powers](modules/specialtydemon.md) (`specialtydemon`) | A dark-magic specialty (code `UP`) whose powers come from the death overlord (Ramius). **Incompatible:** The core accepts only DA/MP/TS from the bundled modules, so a new specialty (code UP) cannot be offered. |
| ❌ | ⚪ | ❌ | [Specialty - Vengeance](modules/specialtyvengeance.md) (`specialtyvengeance`) | A forest-magic revenge specialty (code `VN`) for a survivor of a dragon attack, with four skills. **Incompatible:** Code VN is not one of the three specialties (DA/MP/TS) that the core accepts. |
| ❌ | ⚪ | ❌ | [Specialty - Waffenmeister (Weapon Master)](modules/specialtywaffenmeister.md) (`specialtywaffenmeister`) | A German weapon-master specialty (code `WM`) from the "Fertigkeiten" package, meant to replace the core Thieving Skills as the basic fighter specialty (since the Fertigkeiten thief now needs Sneaking skill). **Incompatible:** The core accepts only DA/MP/TS, and this would add WM. |
| ❌ | ⚪ | ❌ | [Specialty - Waldläufer (Ranger, Fertigkeiten version)](modules/specialtywaldlaeufer.md) (`specialtywaldlaeufer`) | A German forest-ranger specialty (code `WA`) from the "Fertigkeiten" package. **Incompatible:** A new specialty (code WA) has no place in a core that accepts only DA/MP/TS. |
| ❌ | ⚪ | ❌ | [Specialty - Warrior Skills](modules/specialtywarriorskills.md) (`specialtywarriorskills`) | A joke "warrior" specialty (code `WS`) built from the core Dark Arts module. **Incompatible:** Code WS is not one of the three specialties (DA/MP/TS) the core accepts. |
| ❌ | ⚪ | ❌ | [Specialty - White Knight](modules/specialtywhiteknight.md) (`specialtywhiteknight`) | A holy-knight specialty (code `WK`) for good-aligned players, with healing and strong buff skills. **Incompatible:** Specialty code WK would be an extra one, and the core takes only DA/MP/TS. |
| ❌ | ⚪ | ❌ | [Specialty - Whitelighter Skills](modules/specialty_whitelighterskills.md) (`specialty_whitelighterskills`) | A specialty (code `WS`) themed on the Whitelighters from the TV show Charmed, with four combat skills. **Incompatible:** Specialty code WS would be a fourth choice, and the core allows only DA/MP/TS from the bundled modules. |

## Specialty System

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Specialty Core System](modules/specialtysystem.md) (`specialtysystem`) | Shinobi Legends' framework for "chakra" specialties. All characters on it have the core specialty code `SS`; the actual specialties are small add-on modules (`specialtysystem_*`) that register with it. A character can hold skill points in several add-ons and spends one shared chakra pool on all of them. It is a base module: it does nothing visible without add-ons, and parts of it depend on Shinobi Legends core changes. **Not planned:** It is the Shinobi Legends chakra framework, and parts of it depend on changes to that game's core. |
| ❌ | 🔴 | ❌ | [Specialty System - Air](modules/specialtysystem_air.md) (`specialtysystem_air`) | An add-on skill tree ("Fuuton Ninjutsu", air jutsu) for Oliver Brendel's Specialty System, from a Naruto-themed server. It registers seven air attacks that draw on the system's shared skill points (chakra). **Not planned:** It is an add-on for the Shinobi Legends specialty system, which is not planned. |
| ❌ | 🔴 | ❌ | [Specialty System - Basic Techniques](modules/specialtysystem_basic.md) (`specialtysystem_basic`) | An add-on for the Specialty Core System that gives every character the three basic academy jutsu. It cannot be chosen as a specialty; everyone gets 1 skill point in it. **Not planned:** It only gives every character the basic academy jutsu inside the Shinobi Legends specialty system, which is not planned. |
| ❌ | 🔴 | ❌ | [Specialty System - Earth](modules/specialtysystem_earth.md) (`specialtysystem_earth`) | A Doton (earth) ninjutsu add-on for the Specialty Core System, choosable from 3 dragon kills with strength and constitution of at least 12. Mixes area damage and strong defensive walls. **Not planned:** It needs `specialtysystem`, which is not planned, so it has nothing to attach to. |
| ❌ | 🔴 | ❌ | [Specialty System - Fire](modules/specialtysystem_fire.md) (`specialtysystem_fire`) | An add-on specialty ("Katon Ninjutsu", fire) for the Shinobi Legends specialty system. It adds a set of fire attack jutsu to the fight menu, paid for from the player's daily chakra pool. **Not planned:** This fire skill tree belongs to the Shinobi Legends specialty system, which stays unconverted. |
| ❌ | 🔴 | ❌ | [Specialty System - Genjutsu](modules/specialtysystem_genjutsu.md) (`specialtysystem_genjutsu`) | An add-on specialty ("Genjutsu", illusions) for the Shinobi Legends specialty system. Its fight skills weaken the enemy's attack and defence or make the player untouchable for a few rounds, paid from the daily chakra pool. **Not planned:** It is an add-on for `specialtysystem`, and that module is not planned. |
| ❌ | 🔴 | ❌ | [Specialty System - Hyouton Kekkei Genkai](modules/specialtysystem_kekkei_genkai_hyouton.md) (`specialtysystem_kekkei_genkai_hyouton`) | The ice-mirror bloodline (Haku's Makyō Hyōshō) for the Shinobi Legends specialty system. It is not a selectable specialty: its fight skills appear only for players who earned the Hyouton bloodline through the `circulum_hyouton` module. **Not planned:** The Hyouton bloodline comes from the `circulum_hyouton` module, and the Circulum Vitae rebirth system and its add-ons are left unconverted. |
| ❌ | 🔴 | ❌ | [Specialty System - Hyuuga Kekkei Genkai](modules/specialtysystem_kekkei_genkai_hyuuga.md) (`specialtysystem_kekkei_genkai_hyuuga`) | The Hyuuga bloodline (Byakugan and Gentle Fist) for the Shinobi Legends specialty system. It is a hidden, non-selectable specialty whose fight skills appear only for players who earned the Hyuuga bloodline through `circulum_hyuuga`. **Not planned:** Its bloodline comes from `circulum_hyuuga`, and I am leaving the Circulum Vitae rebirth system and all its add-ons unconverted. |
| ❌ | 🔴 | ❌ | [Specialty System - Ice](modules/specialtysystem_ice.md) (`specialtysystem_ice`) | An add-on specialty ("Hyouton Ninjutsu", ice) for the Shinobi Legends specialty system, adding ice attack jutsu to the fight menu paid from the daily chakra pool. **Not planned:** It requires `specialtysystem`, which is not planned. |
| ❌ | 🔴 | ❌ | [Specialty System - Kaguya Kekkei Genkai](modules/specialtysystem_kekkei_genkai_kaguya.md) (`specialtysystem_kekkei_genkai_kaguya`) | The Kaguya bloodline (Shikotsumyaku, bone manipulation) for the Shinobi Legends specialty system. Hidden and not selectable; its fight skills appear for players who earned the bloodline through `circulum_kaguya`, with extra combo skills for players who also have the Hyuuga or Uchiha bloodline. **Not planned:** Players only get this bloodline through `circulum_kaguya`, part of the Circulum Vitae rebirth system that stays unconverted. |
| ❌ | 🔴 | ❌ | [Specialty System - Lightning](modules/specialtysystem_lightning.md) (`specialtysystem_lightning`) | An add-on specialty ("Rai Ninjutsu", lightning) for the Shinobi Legends specialty system, adding lightning jutsu to the fight menu paid from the daily chakra pool. **Not planned:** It adds skills to `specialtysystem`, which is not planned. |
| ❌ | 🔴 | ❌ | [Specialty System - Maito Kekkei Genkai](modules/specialtysystem_kekkei_genkai_maito.md) (`specialtysystem_kekkei_genkai_maito`) | The "Hard Work" / Eight Gates (Hachimon Tonkō) bloodline for the Shinobi Legends specialty system. Hidden and not selectable; players who earned it through `circulum_maito` can open the gates one by one in combat for large attack/defence boosts paid with HP, and unlock powerful finishing moves. **Not planned:** The bloodline is earned through `circulum_maito`, and the Circulum Vitae rebirth system with all its add-ons is left unconverted. |
| ❌ | 🔴 | ❌ | [Specialty System - Medical](modules/specialtysystem_medical.md) (`specialtysystem_medical`) | An add-on specialty ("Medical Ninjutsu") for the Shinobi Legends specialty system. Its fight skills are mostly healing and enemy-weakening effects, paid from the daily chakra pool. **Not planned:** It is an add-on for `specialtysystem`, the Shinobi Legends framework that is not being converted. |
| ❌ | 🔴 | ❌ | [Specialty System - Mokuton](modules/specialtysystem_kekkei_genkai_mokuton.md) (`specialtysystem_kekkei_genkai_mokuton`) | The Senju wood-release bloodline (Mokuton) for the Shinobi Legends specialty system. Hidden and not selectable; its fight skills appear for players who earned the Senju bloodline through `circulum_senju`. **Not planned:** The Senju bloodline comes from `circulum_senju`, and the whole Circulum Vitae rebirth system is left unconverted. |
| ❌ | 🔴 | ❌ | [Specialty System - Rasengan](modules/specialtysystem_rasengan.md) (`specialtysystem_rasengan`) | A hidden add-on for the Shinobi Legends specialty system that gives the Rasengan attacks to players who learned them from `erosennin_rasengan` (training with Jiraiya). It cannot be picked as a specialty. **Not planned:** Players get these attacks from `erosennin_rasengan`, which is not planned, and the add-on sits on the unconverted specialty system as well. |
| ❌ | 🔴 | ❌ | [Specialty System - Rinnegan](modules/specialtysystem_kekkei_genkai_rinnegan.md) (`specialtysystem_kekkei_genkai_rinnegan`) | The Rinnegan bloodline (Pain's Six Paths) for the Shinobi Legends specialty system. Hidden and not selectable; players who earned it through `circulum_rinnegan` can summon path bodies as companions in combat and use each path's techniques. **Not planned:** It depends on `circulum_rinnegan`, and the Circulum Vitae rebirth system and its add-ons are left unconverted. |
| ❌ | 🔴 | ❌ | [Specialty System - Sage Mode](modules/specialtysystem_kekkei_genkai_sage.md) (`specialtysystem_kekkei_genkai_sage`) | The toad summoning and Sage Mode (Senjutsu) bloodline for the Shinobi Legends specialty system. Hidden and not selectable; players who earned it through `circulum_sage` can summon toad companions in combat, use toad combination jutsu, and enter Sage Mode. **Not planned:** Players earn this bloodline through `circulum_sage`, and the Circulum Vitae rebirth system is left unconverted. |
| ❌ | 🔴 | ❌ | [Specialty System - Sand](modules/specialtysystem_sand.md) (`specialtysystem_sand`) | An add-on specialty ("Suna Ninjutsu", sand) for the Shinobi Legends specialty system, mixing sand attacks and strong defensive buffs, paid from the daily chakra pool. **Not planned:** This sand skill tree needs `specialtysystem`, which is not planned. |
| ❌ | 🔴 | ❌ | [Specialty System - Taijutsu](modules/specialtysystem_taijutsu.md) (`specialtysystem_taijutsu`) | An add-on specialty ("Taijutsu", hand-to-hand combat) for the Shinobi Legends specialty system, with kicks, counters and a two-step combo, paid from the daily chakra pool. **Not planned:** It is a skill tree for the Shinobi Legends specialty system, which is not planned. |
| ❌ | 🔴 | ❌ | [Specialty System - toad](modules/specialtysystem_toad.md) (`specialtysystem_toad`) | An unfinished, developer-only prototype of toad summoning for the Shinobi Legends specialty system. Its fight navs are only shown to account id 7, and only one summon is implemented. Not useful on another server; the later `specialtysystem_kekkei_genkai_sage` module covers toad summoning. **Not planned:** It is an unfinished developer-only prototype for a system that is not planned. |
| ❌ | 🔴 | ❌ | [Specialty System - Uchiha](modules/specialtysystem_kekkei_genkai_uchiha.md) (`specialtysystem_kekkei_genkai_uchiha`) | The Uchiha bloodline (Sharingan, Mangekyō, Susanoo) for the Shinobi Legends specialty system. Hidden and not selectable; its fight skills appear for players who earned the bloodline through `circulum_uchiha`, with the Susanoo forms unlocked by the `susanoo` module's seal level. **Not planned:** Its bloodline comes from `circulum_uchiha`, which belongs to the Circulum Vitae rebirth system that I am leaving unconverted. |
| ❌ | 🔴 | ❌ | [Specialty System - Water](modules/specialtysystem_water.md) (`specialtysystem_water`) | An add-on specialty ("Suiton Ninjutsu", water) for the Shinobi Legends specialty system, adding water jutsu to the fight menu paid from the daily chakra pool. **Not planned:** It belongs to the Shinobi Legends specialty system, which stays unconverted. |
| ❌ | 🔴 | ❌ | [Specialty System - Wind](modules/specialtysystem_wind.md) (`specialtysystem_wind`) | An add-on specialty ("Fuuton Ninjutsu", wind) for the Shinobi Legends specialty system, adding wind attack jutsu to the fight menu paid from the daily chakra pool. **Not planned:** It requires `specialtysystem`, which is not being converted. |

## Spezialrassen

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | ⚪ | ❌ | [Race - gefallener Engel](modules/racegefallenerengel.md) (`racegefallenerengel`) | A German "fallen angel" race with its own village, Glorfindal (a copy of the Elf village text). **Incompatible:** Picking this race would lock a player out of the new day. |
| ❌ | ⚪ | ❌ | [Race - Schwertjaeger](modules/raceschwertjaeger.md) (`raceschwertjaeger`) | A German-language player race ("sword hunters") with its own village, Khorinis. **Incompatible:** A player who chose this race could not get a new day. |

## Stadttor

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Das Stadttor (The City Gate)](modules/stadttor.md) (`stadttor`) | A German module that puts a guarded city gate and city wall between the village and the outside world (forest, travel). **Not planned:** All of its text is German, and I am leaving the whole city gate pack in the archive. |
| ❌ | 🔴 | ❌ | [Der Henker im Wald](modules/derhenker.md) (`derhenker`) | A German forest special ("The Hangman in the Forest"): each game day a list of random players is drawn, and if a listed player meets the hangman in the forest they are hanged and die. **Not planned:** I'm not converting the hangman event. |
| ❌ | 🔴 | ❌ | [Der Richtplatz](modules/richtplatz.md) (`richtplatz`) | German-language add-on for the Stadttor (city gate) pack: an execution ground outside the gate with a chat area and two random-outcome searches, one of which can kill the player. **Not planned:** It is an add-on for the Stadttor pack, which is not planned either. |
| ❌ | 🔴 | ❌ | [Der Torshop](modules/torshop.md) (`torshop`) | A German-language potion shop at the town gate (`stadttor`) selling multi-day combat buffs and extra forest fights for gold. **Not planned:** It is an add-on for the Stadttor pack, which is not planned either. |
| ❌ | 🔴 | ❌ | [Die Henkerstube und der Galgen (The Executioner's Room and the Gallows)](modules/henkerstube.md) (`henkerstube`) | A German-language add-on for the execution square (`richtplatz`) at the city gate. **Not planned:** I'm leaving this one out. It is an add-on for the Stadttor pack, which is not planned either. |
| ❌ | 🔴 | ❌ | [Kopfgeldliste (Bounty List)](modules/kopfgeldliste.md) (`kopfgeldliste`) | German-language popup showing the players with the highest open bounties, linked from the character stats sidebar. **Not planned:** I left the bounty popup out. |
| ❌ | 🔴 | ❌ | [Stadtmauer-Geheimgang (City Wall Secret Passage)](modules/geheimgang.md) (`geheimgang`) | German-language add-on for the Stadttor (city gate) module: while sneaking along the city wall, the player may find a secret passage and walk it step by step, finding gold, gems, treasure chests, a wall ghost to fight, or a deadly rolling boulder. **Not planned:** I'm leaving this one out. It is an add-on for the Stadttor pack, which is not planned either. |

## Stat Display

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ❌ | [Age](modules/age.md) (`age`) | Shows the character's age in the stat bar. **Not planned:** A clean-room rewrite replaces it. Replaced by [Stat Panel](modules/statpanel.md) (`statpanel`), which merges it with the other stat display modules in one panel. |
| ❌ | 🟡 | ✅ | [Alignment Core](modules/alignment.md) (`alignment`) | Gives every player a numeric Good/Neutral/Evil alignment that other modules (and certain kills) raise or lower. |
| ❌ | 🟢 | ❌ | [Banked Gold Display](modules/bankedgold.md) (`bankedgold`) | Shows the player's bank balance in the character stats panel. **Not planned:** A clean-room rewrite replaces it. Replaced by [Stat Panel](modules/statpanel.md) (`statpanel`), which merges it with the other stat display modules in one panel. |
| ❌ | 🟢 | ❌ | [Charm Display](modules/showcharm.md) (`showcharm`) | Adds the player's charm value to the character stats bar. **Not planned:** A clean-room rewrite replaces it. Replaced by [Stat Panel](modules/statpanel.md) (`statpanel`), which merges it with the other stat display modules in one panel. |
| ❌ | 🟢 | ❌ | [Charm Display](modules/charmdisplay.md) (`charmdisplay`) | Lets players show their charm value, and an optional compliment based on it, in the character stats panel. **Not planned:** A clean-room rewrite replaces it. Replaced by [Stat Panel](modules/statpanel.md) (`statpanel`), which merges it with the other stat display modules in one panel. |
| ❌ | 🟡 | ➖ | [Collectibles HoF](modules/collecthof.md) (`collecthof`) | Adds a Hall of Fame page ranking players by how many collectibles they own. |
| ❌ | 🟢 | ❌ | [Displays Gold in Bank Stat](modules/goldbank.md) (`goldbank`) | Shows the player's bank balance in brackets next to their gold in the character stats. **Not planned:** A clean-room rewrite replaces it. Replaced by [Stat Panel](modules/statpanel.md) (`statpanel`), which merges it with the other stat display modules in one panel. |
| ❌ | 🟢 | ❌ | [DragonKill Display](modules/dragonkills.md) (`dragonkills`) | Lets players show their dragon-kill count in the character stats panel. **Not planned:** A clean-room rewrite replaces it. Replaced by [Stat Panel](modules/statpanel.md) (`statpanel`), which merges it with the other stat display modules in one panel. |
| ❌ | 🟢 | ❌ | [Drunk Display](modules/drunkdisp.md) (`drunkdisp`) | Shows the player's drunkenness from the core drinks module as a coloured "Sobriety" description in the character stats. **Not planned:** A clean-room rewrite replaces it. Replaced by [Stat Panel](modules/statpanel.md) (`statpanel`), which merges it with the other stat display modules in one panel. |
| ❌ | 🟢 | ❌ | [Drunkness Bar](modules/drnknsbar.md) (`drnknsbar`) | Shows the player's drunkenness level from the core drinks module as a word in the character stats. **Not planned:** A clean-room rewrite replaces it. Replaced by [Stat Panel](modules/statpanel.md) (`statpanel`), which merges it with the other stat display modules in one panel. |
| ❌ | 🔴 | ➖ | [Dwelling Stats Display](modules/dwellingstats.md) (`dwellingstats`) | Adds a "Dwellings" block to the character stats showing how many finished dwellings the player owns, the gold and gems in their coffers and their guards. |
| ❌ | 🟡 | ❌ | [Experience Bar](modules/expbar.md) (`expbar`) | Replaces the Experience line in the character stats panel with a small progress bar toward the next level, optionally alongside the number and the target. **Not planned:** The game's character panel already has hitpoint and experience bars. |
| ❌ | 🔴 | ❌ | [Fertigkeiten-Anzeige (Skill Display)](modules/statsfert.md) (`statsfert`) | Shows the seven "Fertigkeiten" skill values (archery, climbing, cooking, music, riding, sneaking, swimming) in the character stats sidebar, as numbers, coloured bars, or both. **Not planned:** It only displays skills from the German Fertigkeiten package, which is not planned either. |
| ❌ | 🔴 | ❌ | [Gems Inbank](modules/gembank.md) (`gembank`) | Tiny display add-on for Spider's bank module: shows the number of gems the player has stored in the bank next to their gems in the character stats. **Not planned:** I'm not converting this display add-on. |
| ❌ | 🟡 | ❌ | [Health Bar](modules/healthbar.md) (`healthbar`) | Replaces the Hitpoints line in the character stats panel with a coloured health bar and/or numbers. **Not planned:** The game's character panel already has hitpoint and experience bars. |
| ❌ | 🔴 | ❌ | [Kampfspezialisierung Stat-display](modules/fightspeccharstats.md) (`fightspeccharstats`) | Meant to show the player's fighting specialisation (from elis_fightspec) as "Kampfspezialität" in the "Vital Info" section of the character stats. **Not planned:** It does not work as written. |
| ❌ | 🟢 | ✅ | [National Flags](modules/nationflag.md) (`nationflag`) | Players pick their nationality in their preferences, and a flag image is shown on their bio page. |
| ❌ | 🟡 | ❌ | [New Day Bar](modules/newdaybar.md) (`newdaybar`) | Adds a "Next day" countdown to the Personal Info stat panel, as text, as a small progress bar, or both. **Not planned:** The game already shows the time to the next new day in the page footer. |
| ❌ | 🟢 | ❌ | [New Day Info in Stats](modules/newdaystats.md) (`newdaystats`) | Shows the real time remaining until the next game day in the stat panel. **Not planned:** The game already shows the time to the next new day in the page footer. |
| ❌ | 🟡 | ✅ | [PK Tracking](modules/pktrack.md) (`pktrack`) | Counts each player's PvP kills, shows the count in the stat bar and bio, and adds a "Player Kills" Hall of Fame ranking. |
| ❌ | 🟡 | ✅ | [Skill Bar](modules/skillbar.md) (`skillbar`) | Shows each specialty the player has uses left in as a "current / max" line with a small coloured bar in the character stats. |
| ❌ | 🟢 | ❌ | [Specialty Display](modules/specdisplay.md) (`specdisplay`) | Shows the player's specialty name in the character stats panel. **Not planned:** The game's character panel already shows level, race and specialty. |
| ❌ | 🟡 | ❌ | [Stat Display Control Panel](modules/displaycp.md) (`displaycp`) | Adds optional lines to the character stats panel (specialty, dragon kills, days since DK, charm, gold in bank, seen master, favor, donation points, drunkenness bar, PvPs). **Not planned:** A clean-room rewrite replaces it. Replaced by [Stat Panel](modules/statpanel.md) (`statpanel`), which merges it with the other stat display modules in one panel. |
| ❌ | — | ✨ | [Stat Panel](modules/statpanel.md) (`statpanel`) | A new module with twelve optional extra lines for the character stats: age, gold in the bank (on its own line or beside gold on hand), charm with an optional compliment, dragon kills, days since the last dragon kill, seen master, favor, donation points, player fights left, weapon damage and armor strength (each on its own line or beside the item's name) and drunkenness (as a word or a bar). The admin picks which lines exist and each player picks which ones to see. A clean-room rewrite of ten stat display modules, in [enhanced/](../enhanced/statpanel/README.md). |
| ❌ | 🔴 | ➖ | [Stat Tracker](modules/stattracker.md) (`stattracker`) | Records per-dragon-kill statistics for each player (fights, flawless rate, PvP results, base stats, days to kill) and shows them as a table from the player's bio. |

## Statistics

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Google Analytics](modules/google_analytics.md) (`google_analytics`) | Adds the old Google Analytics `ga.js` tracking code to every page. The tracking ID is hard-coded to Shinobi Legends' account, and `ga.js` is no longer supported by Google, so the module does nothing useful today. **Not planned:** It uses another site's ID and a retired script. |

## Stats

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [BattleArenaRankings in HOF](modules/hofbattlearena.md) (`hofbattlearena`) | Hall of Fame pages for the Shinobi Legends Battle Arena: current month, archived months and overall battle-point rankings, per city. |
| ❌ | 🟢 | ❌ | [Show Favours](modules/showfavors.md) (`showfavors`) | Tells the player how many favours they have with the death overlord when they visit the gypsy (the seer who lets you talk to the dead). **Not planned:** The game's character panel already shows a favor bar for dead players. |

## Stores

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ❌ | [The In-and-Out](modules/inout.md) (`inout`) | A general store for the "Earth Gone Wrong" inventory system. It is only a shell: the page shows the store name and lets item modules add their own buy navs through a hook. **Not planned:** It belongs to a rival item system and calls a library that is not included. |

## Streets

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Streets Plus](modules/streetsplus.md) (`streetsplus`) | A reworked Streets module: up to five named "city streets" reachable from the village and five "forest streets" reachable from the forest, each with an admin-written description, up to 10 configurable links and its own chat. |
| ❌ | 🔴 | ❌ | [The Arcadian District](modules/arcadiadist.md) (`arcadiadist`) | An add-on for the Streets Plus module that turns its fifth street into a private chat area for veteran players (many dragon kills) or players an admin lets in. **Not planned:** I'm not converting this Streets Plus add-on. |

## Städte (Cities)

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ➖ | [Village - Tokyo](modules/villagetokyo.md) (`villagetokyo`) | A German-language extra village for the cities module, called Tokyo by default, with its own village and stable texts. |

## Testing

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ❌ | [Testing Module](modules/testmodule.md) (`testmodule`) | The sample/template module shipped with LotGD for developers. **Not planned:** The developer sample module; it fires test events on almost every page and is not meant for a live game. |

## Testserver

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Copy to Testserver (Sync/Delete)](modules/copy_testserver.md) (`copy_testserver`) | Lets a player copy their live character into a test server's database (same MySQL host, different database), optionally with all prefs and inventory and with free boosts. Meant for Shinobi Legends' beta server; any player can use it, and it needs DB credentials stored in module settings. **Not planned:** It is a developer helper with no superuser check. |

## Theming

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | ⚪ | ❌ | [Race - Generic Human](modules/racegeneric.md) (`racegeneric`) | For servers without races: every character silently becomes "Human" with no bonuses, and the race selection step is skipped. **Incompatible:** Resurrection does not let a module set the race; with no race module active, the core already makes every character Human. |
| ❌ | 🔴 | ❌ | [Specialty - Generic](modules/specialtygeneric.md) (`specialtygeneric`) | Meant for servers that want no specialties: every character is silently given a "Standard" specialty with no fight skills. The code is incomplete and its install step changes existing specialties, so test it before use. **Not planned:** It is incomplete and reuses core specialty codes. |

## Titles

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ❌ | [Kagetitles](modules/kagetitles.md) (`kagetitles`) | Replaces dragon-kill titles from 50 DKs upward with race-specific Kage titles (Hokage, Kazekage, Mizukage, Tsuchikage, Raikage) and lets players switch their title to Japanese kanji at the Veterans' rock. Depends on Shinobi Legends race names and DK title names. **Not planned:** Only useful on Shinobi Legends (a Naruto-themed server): Kage titles and kanji built on that server's races and ninja ranks. |

## Tournament

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ❌ | [Hypnosis](modules/hypnotise.md) (`hypnotise`) | A forest event for tournament play: a brownie offers to hypnotise new players, boosting their experience. **Not planned:** It only gives new players experience during tournament play, and it needs `tourneylock`. |

## Training

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Training Grounds (Bleach)](modules/training_bleach.md) (`training_bleach`) | A Bleach-themed "Training Grounds" page off the training master's yard where players pay gold to raise attack or defense, switch their active specialty-system specialty, and suspend or restore their mount buff. Meant for Shinobi Legends' specialty system. **Not planned:** Naruto or Bleach content for a system that is not converted or not planned. |

## Translations

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ➖ | [Translation Wizard](modules/translationwizard.md) (`translationwizard`) | An admin tool for translating the game: a much richer replacement for the core `untranslated.php` that lets translators work through untranslated texts by namespace, clean up the tables, scan module source for translatable strings, and pull/push translation packs from a central translation server. |

## Travel

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Caravan Module](modules/caravan.md) (`caravan`) | Seasonal travel to the Ghost Town: for a window each year (by default from 24 October for 14 days, around Halloween). **Not planned:** The caravan only runs for a window each year, around Halloween, and I'm not offering seasonal modules on Resurrection Enhanced. |
| ❌ | 🔴 | ➖ | [Hitchhiking Module](modules/hitch.md) (`hitch`) | Lets a player who is stuck in an outlying village (no free travels and no forest fights left) hitch a wagon ride to the capital, in exchange for doing errands at the next new day. |
| ❌ | 🔴 | ➖ | [Hurl Player](modules/hurl.md) (`hurl`) | A last-resort travel option: a catapult that throws a stranded player to another village once a day when they have no travels and no forest fights left. |
| ❌ | 🔴 | ❌ | [Ice Caravan](modules/icecaravan.md) (`icecaravan`) | Seasonal ticketed transport to the Ice Town. **Not planned:** The caravan only runs for a holiday season, and I decided not to offer holiday or seasonal modules on Resurrection Enhanced. |
| ❌ | 🔴 | ➖ | [TravelAgent Module](modules/travelagent.md) (`travelagent`) | Lets players who have used up both their free travels and their forest fights pay gold for a coach ride to another village, with a small risk of being robbed, wounded or killed on the way. |

## Travel Specials

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ❌ | [The Akatsuki - Swift and Sharp](modules/akatsuki.md) (`akatsuki`) | A travel event that punishes Slayer Guild ("Akatsuki") members who left a large bank debt at their last dragon kill: city guards stop them at the gate and force a fight. Written for Shinobi Legends' cities. **Not planned:** Only useful on Shinobi Legends (a Naruto-themed server): a travel event for its Akatsuki guild and ninja villages. |
| ❌ | 🔴 | ➖ | [The Sphinx](modules/sphinx.md) (`sphinx`) | A travel event where a Sphinx blocks the road between cities and demands a fight. |
| ❌ | 🔴 | ➖ | [The Troll Booth](modules/trollbooth.md) (`trollbooth`) | A travel event: a troll's toll booth on the road between villages. |
| ❌ | 🔴 | ❌ | [Traveller's Grave](modules/grave.md) (`grave`) | A small travel event: the player can spend a forest fight praying at a roadside grave to gain favor with the death overlord (Ramius). **Not planned:** A small travel event that only gives favor for a forest fight. |
| ❌ | 🔴 | ➖ | [Troll Bridge](modules/trollbridge.md) (`trollbridge`) | A travel event on the road to or from the troll village: a hungry troll under a bridge that the player must talk past, trick, flee from, or fight. |

## Underworld

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ✅ | [Resurrection Balance Protection](modules/resbalance.md) (`resbalance`) | Adds penalties to the new day a player gets when resurrected by Ramius: lost forest fights and, optionally, no visit to the training master that day. |
| ❌ | 🔴 | ❌ | [valhalla](modules/valhalla.md) (`valhalla`) | An alternative afterlife for good-aligned players. **Not planned:** I'm leaving Valhalla's alternative afterlife out of the conversion. |

## User

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Social Links on Bio Page](modules/sociallinks.md) (`sociallinks`) | Lets players list usernames for about 110 social sites (Discord, Twitch, GitHub, Steam, etc.) and shows them as icon links on their biography page. The links are output without escaping, so it allows stored cross-site scripting. **Not planned:** It outputs player-typed usernames without escaping, which allows stored cross-site scripting. |
| ❌ | 🔴 | ➖ | [User Status - Appear Offline and more](modules/userstatus.md) (`userstatus`) | Lets players pick a status (Appear Offline, Visible, Busy, Afk) and a short status message. "Appear Offline" hides them from online lists. It relies on hooks and the Doctrine database layer of the NB-Core core and will not work on a DragonPrime 1.1.x core. |

## User Interface

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ❌ | [Extra Stats](modules/extrastats.md) (`extrastats`) | Adds three numbers to the character stats panel: weapon damage, armour strength and drunkenness. **Not planned:** A clean-room rewrite replaces it. Replaced by [Stat Panel](modules/statpanel.md) (`statpanel`), which merges it with the other stat display modules in one panel. |

## Valhalla

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Asgard, Valhalla City of Heroes](modules/hc.md) (`hc`) | A city reached from the Valhalla Ancient Hall for players with enough dragon kills. **Not planned:** I'm not planning to convert this city. |
| ❌ | 🔴 | ❌ | [Bifrost Bridge](modules/bifrost.md) (`bifrost`) | A way for dead players in the Valhalla afterlife to return to life: walk the Bifrost Bridge for 5 grave fights and get a random result, from instant resurrection to a fight with a monster. **Not planned:** Bifrost Bridge stays archived, with no conversion planned. |
| ❌ | 🔴 | ❌ | [Freya's Fjord](modules/ffjord.md) (`ffjord`) | A flavour-only location for the Valhalla afterlife: a "Freya's Fjord" link in the Ancient Hall leads to a page of nine idle activities with no game effect. **Not planned:** I'm not converting Freya's Fjord. |
| ❌ | 🔴 | ❌ | [Valhalla Gravestones](modules/graves.md) (`graves`) | A flavour page in the Valhalla Ancient Hall where players read a random joke epitaph. **Not planned:** I'm not bringing this one over. |

## Valhalla Specials

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ❌ | [Draug Encounter](modules/draugencounter.md) (`draugencounter`) | A once-per-day event in Valhalla's Ancient Hall: a draug asks the dead player for a gem in exchange for a random boon. **Not planned:** I'm leaving the draug encounter out. |
| ❌ | 🔴 | ❌ | [Odins' Blessing](modules/odinbless.md) (`odinbless`) | A Valhalla version of Ramius' Blessing: dead players spend a large amount of favor to have Odin bless their weapon or armor until their next dragon kill, with a small chance it is cursed instead. **Not planned:** I'm not converting the Valhalla blessing. |
| ❌ | 🔴 | ❌ | [Restore Soul from Ancient Halls](modules/refreshsoul.md) (`refreshsoul`) | The Valhalla equivalent of Ramius' "restore soul": in the Ancient Halls, dead players can pay favour to Odin to refill their soul points. **Not planned:** I have no plans to convert this Valhalla soul refill. |
| ❌ | 🔴 | ❌ | [Spring of Urda](modules/urda.md) (`urda`) | A random event in the Valhalla module's Ancient Hall (the afterlife for good-aligned players). **Not planned:** I'm not converting this Valhalla sprite event. |
| ❌ | 🔴 | ❌ | [Talk Odin](modules/talktoodin.md) (`talktoodin`) | A Valhalla version of Talk to Ramius: in the Ancient Halls the player chats with Odin and gains grave fights and favor. **Not planned:** I'm not converting this Valhalla chat with Odin. |
| ❌ | 🟡 | ✅ | [Yggdrasil - The Tree Of Life](modules/yggdrasil.md) (`yggdrasil`) | A gem sink: at the Tree of Life in a chosen village, players offer gems to Odin for favour (`deathpower`), up to a daily limit, optionally at the cost of forest fights or grave fights. |

## Village

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟢 | ❌ | [Add Gems module](modules/addgems.md) (`addgems`) | A one-off giveaway: every player gets 2 gems once, on their next new day. **Not planned:** A one-off giveaway written for one other server. |
| ❌ | 🔴 | ❌ | [Additional Tattoos](modules/additionaltattoos.md) (`additionaltattoos`) | Adds three extra designs to Petra's tattoo parlor that unlock based on player achievements. **Not planned:** It builds on the tattoos from Petra's parlour, and Petra is not planned either. |
| ❌ | 🔴 | ❌ | [Advance Village Statue](modules/astatue.md) (`astatue`) | An extended version of the core village statue: each village shows a statue of its latest dragon slayer, which takes several days to build. **Not planned:** The statue stays in the archive; I'm not converting it. |
| ❌ | ⚪ | ❌ | [Advanced Hunting Grounds](modules/ahg.md) (`ahg`) | An unfinished high-level hunting area meant to let veteran players level past 15. **Incompatible:** Levels players past 15 by replacing a core file; Resurrection's experience table and training stop at level 15. |
| ❌ | 🟡 | ✅ | [Aelia's Gem Shop](modules/aelia.md) (`aelia`) | A village shop that sells donation (lodge) points for gems, with a cap on points per dragon kill. |
| ❌ | 🔴 | ➖ | [Akatsuchi's Rock Stacking](modules/rockstack.md) (`rockstack`) | A small push-your-luck village game: pay gold to stack rocks, one at a time, and try to beat the server's record height. A remake of the snowman-building module with a Naruto (Iwagakure) theme. |
| ❌ | ⚪ | ❌ | [Allow Newday Purchasing](modules/newday.md) (`newday`) | A "Newday machine" in the village market that sells an immediate new day for gold. **Incompatible:** Sells an immediate extra new day; core allows one new day per game day. |
| ❌ | 🔴 | ❌ | [Aloysius' Market](modules/aloysius.md) (`aloysius`) | A village trader who takes forest fights in exchange for a chance at one extra PvP fight. **Not planned:** Aloysius' Market stays archived; I'm not converting it. |
| ❌ | 🔴 | ➖ | [Amleine's Music Shop](modules/musicshop.md) (`musicshop`) | A long-term village shop where players study one of 15 music disciplines per dragon kill. |
| ❌ | 🔴 | ➖ | [Angul's Alchemy](modules/alchemy.md) (`alchemy`) | A village shop where players pay gold and gems for a random elixir: combat buffs, charm, extra forest fights or experience. |
| ❌ | 🟡 | ✅ | [Apothecary/Clinic](modules/clinic.md) (`clinic`) | Players can catch poison ivy in the forest (a small permanent attack/defense penalty) and get it cured at a village apothecary, either directly for a fee or by collecting three herbal ingredients found while fighting in the forest. |
| ❌ | 🟡 | ✅ | [Aravis' Talismans](modules/abc.md) (`abc`) | A village shop that sells a one-use Talisman for favor. |
| ❌ | 🟡 | ✅ | [Arcadia Village](modules/arcadia.md) (`arcadia`) | A private "City of Gods" page for veteran players (default 31+ dragon kills) or players an admin lets in: a chat area plus up to ten admin-configured shortcut navs. |
| ❌ | 🟡 | ❌ | [Atlantis Fishnet](modules/fishnet.md) (`fishnet`) | A harmless village gag for a city named "Port Royal": a nautical display with a fishnet. **Not planned:** A copy of `stocks`, which is not planned either, that only shows in a village named "Port Royal". |
| ❌ | 🔴 | ❌ | [Aura's Gypsy Dance Hut](modules/gdance.md) (`gdance`) | A village shop where the player can learn one dance per day for a small buff, extra hitpoints or charm. **Not planned:** I'm skipping this dance shop. |
| ❌ | 🔴 | ❌ | [Bank w/Gem interest](modules/bankgems.md) (`bankgems`) | Adds gem deposits and withdrawals to the bank, daily gem interest, and a flat extra gold interest. **Not planned:** I'm not converting this bank add-on. |
| ❌ | 🔴 | ➖ | [Beggars Lane](modules/beggarslane.md) (`beggarslane`) | A village chat area where players can beg, and other players can give alms. |
| ❌ | 🔴 | ❌ | [Blacksmith](modules/blacksmith.md) (`blacksmith`) | Replaces the core weapon and armor shops with a blacksmith who gives each player one personally named weapon and armor that improve through kills and gems, in five tiers. **Not planned:** I'm leaving the blacksmith as an archived module. |
| ❌ | 🔴 | ❌ | [Blood Bank](modules/bloodbank.md) (`bloodbank`) | A vampire-themed copy of the core bank for a second village (written for Esoterra). **Not planned:** I have no plans to convert the Blood Bank. |
| ❌ | 🔴 | ❌ | [Blood Donations](modules/blooddonations.md) (`blooddonations`) | A village blood bank: non-vampires donate blood once a day for a defence buff; players of the Vampire race drink donated blood for an attack buff. **Not planned:** I'm not converting Blood Donations. |
| ❌ | 🔴 | ➖ | [Calle Trader](modules/calletrader.md) (`calletrader`) | Vernon's market stall: trades calle shells for gems (the currency used to reach the High City) and sells caravan tickets to the Ghost Town and Ice Town. |
| ❌ | 🔴 | ❌ | [Cemetery Spook Module](modules/cemetery.md) (`cemetery`) | A cross-world chat gimmick: living players in one village get an "Old Cemetery" where they can whisper to the dead, and dead players in the Shades can "haunt" that village. **Not planned:** I'm not offering holiday or seasonal modules on Resurrection Enhanced, and this ghost-town gimmick counts as one. |
| ❌ | 🔴 | ➖ | [Charmed One's Shop](modules/charmshop.md) (`charmshop`) | A village shop (themed on the TV show Charmed) that gives either extra forest fights or an attack buff, a limited number of times per day. |
| ❌ | 🟢 | ❌ | [Chat Combat](modules/chatcombat.md) (`chatcombat`) | Three role-play chat rooms for "typed" combat. **Not planned:** I'm not converting the Chat Combat rooms. |
| ❌ | 🟡 | ❌ | [Christmas Lottery](modules/xmas_lottery.md) (`xmas_lottery`) | An empty placeholder for a Christmas lottery. It adds an "XMAS!" village link to a page that only says "It's a lottery, yeah." with the player's name, and it can leave players stuck in an event state. Do not enable. **Not planned:** An empty placeholder ("It's a lottery, yeah.") that can leave players stuck in an event. |
| ❌ | 🔴 | ❌ | [Christmas Ornament Contest](modules/ornament.md) (`ornament`) | A Christmas reskin of the pumpkin-carving contest: players pay gold to make an ornament and may win gold prizes and a display spot in the village. **Not planned:** This is a seasonal module, and I'm keeping seasonal modules off Resurrection Enhanced. |
| ❌ | 🔴 | ➖ | [City Events](modules/cityevents.md) (`cityevents`) | Atmosphere module that occasionally posts a random "/game" line (a dragon flies overhead, an imp scuttles past...) into the village chat. |
| ❌ | 🟡 | ❌ | [City News](modules/citynews.md) (`citynews`) | Shows the most recent game news item(s) and the time until the next game day in the village description, and the new-day timer in the Shades. **Not planned:** The game already shows the time to the next new day in the page footer. |
| ❌ | 🔴 | ❌ | [Coffee Shop](modules/coffeeshop.md) (`coffeeshop`) | A village coffee shop (named "Starbucks" or "Tim Hortons") selling coffee and doughnuts that give extra forest turns and hit points, with a "Roll up the Rim" prize draw after buying coffee. **Not planned:** I'm not converting the coffee shop. |
| ❌ | 🔴 | ➖ | [Color World Store](modules/colorworld.md) (`colorworld`) | A village shop where veteran players can recolour their name and, later, their title, once per dragon kill by default, with a fee that grows with dragon kills. |
| ❌ | 🔴 | ❌ | [Community Brothel](modules/brothel.md) (`brothel`) | An adult-themed village shop where players pay gems for time with a staff member, with a random reward afterwards. **Not planned:** I'm not converting the brothel. |
| ❌ | 🟡 | ✅ | [Confections Shop](modules/robertconf.md) (`robertconf`) | A village candy shop: each confection costs a little gold and heals a few hitpoints, but eating too many gives a tummy ache that bans the player for a few days and costs hitpoints each morning. |
| ❌ | 🔴 | ➖ | [Configurable Statue Shoppe](modules/statueshop.md) (`statueshop`) | Players find up to three named statues in the forest, get a small new-day bonus while carrying them, and can trade them in at a village shop for experience, gems or max HP (each with a drawback). |
| ❌ | 🔴 | ➖ | [Cory's Caricatures](modules/caricature.md) (`caricature`) | A village shop that paints a caricature for gold. |
| ❌ | 🔴 | ❌ | [Costume Shop](modules/costumeshop.md) (`costumeshop`) | A seasonal shop ("Haunter's Lodge" for Halloween, or "Costume Shop" with Christmas text) where players rent a costume for a few game days. **Not planned:** I'm leaving the costume shop out, because I'm not offering holiday modules on Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [Costume Shop No. 2](modules/costumeshop2.md) (`costumeshop2`) | A copy of Booger's costume shop ("Haunter's Lodge" / Count Nesretep) that can be placed in another village. **Not planned:** It is a copy of `costumeshop` that only adds a second village placement. |
| ❌ | 🔴 | ❌ | [Costume Shop No. 3](modules/costumeshop3.md) (`costumeshop3`) | A copy of Booger's costume shop ("Haunter's Lodge" / Count Nesretep) that can be placed in another village. **Not planned:** This copy of `costumeshop` only adds a third village placement and is identical to `costumeshop2`. |
| ✅ | — | 📦 | [Daily Contracts](modules/contracts.md) (`contracts`) | A contract board in the village: each new day every player gets a few goals, such as winning forest fights or depositing gold, and collects gold and experience for each finished goal, plus a gem for finishing them all. A new module I wrote for Resurrection Enhanced, bundled from 1.8.0. |
| ❌ | 🔴 | ❌ | [Dark Slayer's Guild](modules/slayerguild.md) (`slayerguild`) | An evil-aligned village guild: members collect the souls of "graveyard" creatures they kill in the forest and trade them for specialty uses, gems, and permanent attack/defense/max HP. **Not planned:** I am leaving the Dark Slayer's Guild in the archive. |
| ❌ | 🔴 | ❌ | [Deimos' Haberdashery](modules/haberdasher.md) (`haberdasher`) | A pure-luxury gold sink: players buy and upgrade a hat whose "size" grows with the gold spent, and can compare hats on a public customer list. **Not planned:** Its hats have no effect. |
| ❌ | 🔴 | ❌ | [Derek's Stat Shop](modules/derek.md) (`derek`) | A village shop where players buy and sell permanent stat points (attack, defense, hit points, forest fights, charm) for gold, with daily limits and a shared stock. **Not planned:** I'm leaving Derek's Stat Shop out of Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [Dispeller](modules/dispeller.md) (`dispeller`) | A village shop where Retsac the Dispeller removes any active buff from the player (good or bad) for gold or a gem, and gives a rough verdict on how helpful or harmful each buff is. **Not planned:** I'm not converting Retsac's dispeller shop. |
| ❌ | 🔴 | ➖ | [Dr. Paprika MD](modules/drpap.md) (`drpap`) | A village shop where players can pay to switch their character's gender, a limited number of times. |
| ❌ | 🔴 | ❌ | [Dreidel](modules/dreidel.md) (`dreidel`) | A seasonal (Hanukkah) village stall where players buy sugared peanuts and play dreidel against three NPC children for small attack buffs. **Not planned:** A Hanukkah stall is a seasonal module, and I'm not offering those on Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [Dwarven Gem Shop](modules/dwarvengemshop.md) (`dwarvengemshop`) | A village gem exchange with a shared stock of gems. **Not planned:** I'm leaving the Dwarven Gem Shop out of the conversion. |
| ❌ | 🔴 | ➖ | [Dycedarg's Academy](modules/academy.md) (`academy`) | A village academy where players buy a Squire companion with gems. |
| ❌ | 🔴 | ❌ | [Easter Bank](modules/easterbank.md) (`easterbank`) | "Whitton's Egg Bank", a reskinned copy of the core bank (based on Shannon Brown's icebank) for the Easter Town village, where the core bank is blocked. **Not planned:** I'm not offering holiday or seasonal modules on Resurrection Enhanced, and this Easter bank is one. |
| ❌ | 🟢 | ❌ | [Easter Town](modules/eastertown.md) (`eastertown`) | Adds an extra village (default "Haystable", "the town of Easter"), based on Shannon Brown's icetown. **Not planned:** This Easter village falls under my decision not to offer holiday or seasonal modules on Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [Egg Hunt](modules/egghunt.md) (`egghunt`) | A one-time scavenger hunt: players sign up at a village booth, then find up to 11 coloured eggs hidden around the game and cash them in for a share of a gold and gem prize. **Not planned:** I decided against offering holiday and seasonal modules on Resurrection Enhanced, and this egg hunt is one of them. |
| ❌ | 🔴 | ❌ | [Ella's Dance Studio](modules/ella.md) (`ella`) | A village shop where players trade forest turns and permanent max hit points for charm by taking dance lessons, with a cooldown of several days between lessons. **Not planned:** I'm leaving the dance studio out of the conversion. |
| ❌ | 🔴 | ➖ | [Elvin Bank](modules/elvinbank.md) (`elvinbank`) | "Finwe's Bank", a reskinned copy of the core bank for one village (made for an elven city), replacing the core bank there. |
| ❌ | 🔴 | ❌ | [Exchange](modules/exchange.md) (`exchange`) | A "forge" where players pay gold and gems to rename their current weapon or armour to any text they type. **Not planned:** I have no plans to convert it. |
| ❌ | 🟡 | ❌ | [Exodus Specialty](modules/exodus.md) (`exodus`) | A village shop where a chained demon, Exodus, raises the player's specialty skill in exchange for gems and gold, a limited number of times per dragon kill. **Not planned:** It is one of three versions of the same shop that sells extra specialty uses, and I'm keeping none of them. |
| ❌ | 🔴 | ❌ | [Far East Marvels](modules/marvels.md) (`marvels`) | A village shop where an old merchant sells five items for gems, each giving a small random boost (attack, defence, turns, hitpoints or charm). **Not planned:** I'm not converting the merchant's shop. |
| ❌ | 🟢 | ❌ | [Fighting Zone (Shades) and Clanhall Shades](modules/fightingzone_shades.md) (`fightingzone_shades`) | The dead-player version of the Fighting Zone: role-play fight chat rooms in the Shades. It also lets dead clan members visit their clan hall. **Not planned:** I'm not converting this Shades version either. |
| ❌ | 🔴 | ❌ | [Fighting Zone Chatroom](modules/fightingzone.md) (`fightingzone`) | A set of role-play chat rooms where players describe their fights in text ("zone fighting"). One main zone plus themed arenas, with extra arenas unlocked by dragon kills. Naruto-themed descriptions. **Not planned:** I'm not planning to convert the fighting zone. |
| ❌ | 🔴 | ➖ | [Fruit Orchard](modules/orchard.md) (`orchard`) | A long-running seed quest: the orchard keeper Elendir tells the player where to find each of ten fruit seeds in turn; each planted seed grows into a tree that later lets the player eat fruit for extra hitpoints once a day. |
| ❌ | 🟡 | ✅ | [Funk & Wagnalls](modules/funkwagnalls.md) (`funkwagnalls`) | A village shop (a Johnny Carson "Carnac" joke) where high-level players pay gold and gems to seal gold in an enchanted mayonnaise jar, which they can only open after they drop below the minimum level again, i.e. |
| ❌ | 🟢 | ❌ | [Garden of Honor](modules/midgargarden.md) (`midgargarden`) | A small decorative village location with a commentary area for players to chat, plus a stone plaque honouring the village chief. **Not planned:** I'm leaving the garden out of the conversion. |
| ❌ | 🔴 | ❌ | [Garrison's Training Center](modules/garrisons.md) (`garrisons`) | A village gym where players can take one lesson a day each from two trainers for permanent attack, defence or max hitpoint gains, and get a daily massage for a random bonus. **Not planned:** I'm not planning to convert the gym. |
| ❌ | 🟢 | ❌ | [Ghost Town](modules/ghosttown.md) (`ghosttown`) | A Halloween-themed extra village ("Esoterra" by default) with its own village text and nav section names. **Not planned:** I decided not to offer Halloween modules like this village on Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [Ghost Town Villager's Hut](modules/ghosthut.md) (`ghosthut`) | A Halloween "trick or treat" hut in a village. **Not planned:** Halloween modules like this one are not something I'm offering on Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [Gladiator Arena's](modules/arena.md) (`arena`) | A "Battlegrounds" in the village where registered players challenge each other to turn-based, real-time duels that do not affect their real hitpoints or kill them. **Not planned:** I'm not planning a conversion of the Gladiator Arena. |
| ❌ | 🟡 | ❌ | [Goblin Hotel](modules/goblinhotel.md) (`goblinhotel`) | A Halloween-themed bar in a village selling two cheap novelty drinks that heal a little, add drunkenness and give a short attack buff. **Not planned:** I decided to leave Halloween modules out of Resurrection Enhanced, and this bar is one of them. |
| ❌ | 🔴 | ❌ | [Goody Shop](modules/goodyshop.md) (`goodyshop`) | A village bakery ("Gizmo's Goodies") with a shop cat. **Not planned:** I have no plans to convert the bakery. |
| ❌ | 🔴 | ➖ | [Great Library](modules/greatlibrary.md) (`greatlibrary`) | A village library where players write books, read other players' books and "check out" copies they can read from the stats panel. Licensed CC BY-NC-SA 2.0 UK. The write/revise forms are open to SQL injection. |
| ❌ | 🟡 | ❌ | [Grog House](modules/groghouse.md) (`groghouse`) | A pirate-themed tavern in one village that sells two drinks which heal a little, give a short attack buff and raise drunkenness (tracked by the core `drinks` module). **Not planned:** A pirate-text copy of `holidayhotel`, which has the same two-drink bar with every name as a setting. |
| ❌ | 🟡 | ❌ | [Halleys Corner (PvP->Travel)](modules/halleyscorner.md) (`halleyscorner`) | A small inn in the Konohagakure village where players trade PvP fights for extra travels, plus a chat room. Built for Shinobi Legends; only appears in a city named "Konohagakure". **Not planned:** Only useful on Shinobi Legends (a Naruto-themed server): an inn that only appears in its Konohagakure village. |
| ❌ | 🔴 | ❌ | [Hara's Bakery](modules/bakery.md) (`bakery`) | A village bakery selling one pastry per day with random, mostly positive effects, plus an expensive "special cake" with a file baked in that can be eaten for a strong buff or smuggled to a jailed player (jail module). **Not planned:** I won't be converting the bakery. |
| ❌ | 🔴 | ❌ | [Heidi Donate All](modules/heididonateall.md) (`heididonateall`) | Adds a "Donate all" option to Heidi's well (core `heidi` module): give away all gold on hand, in the bank, or both, for a longer "Unselfishness" defense buff. **Not planned:** I'm leaving this add-on out too. |
| ❌ | 🔴 | ➖ | [Hikaru's Literature](modules/hiklit.md) (`hiklit`) | A village shop where players read comics for small daily boosts (forest fights, experience, hitpoints) or, once per dragon kill each, books that give +1 attack, +1 defense or charm. |
| ❌ | 🔴 | ❌ | [Hoan's Mystery](modules/clues.md) (`clues`) | A recurring server-wide "Cluedo"-style mystery. **Not planned:** The mystery needs six other shops that are not converted. |
| ❌ | 🔴 | ➖ | [Hoj's Restaurant](modules/hojsrest.md) (`hojsrest`) | A village restaurant where players buy a table for the day and pay to invite other players, giving them a private chat area. |
| ❌ | 🔴 | ❌ | [Holiday Gift Shop](modules/giftshoppe.md) (`giftshoppe`) | A seasonal shop where players buy gifts for other players, which recipients open under the tree at the `stocking` module's fireplace on the holiday. **Not planned:** It is a seasonal shop, and I decided not to offer seasonal modules on Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [Holiday Hotel](modules/holidayhotel.md) (`holidayhotel`) | A generic, renameable version of the Goblin Hotel for any holiday town: a bar selling two novelty drinks that heal a little, add drunkenness and give a short attack buff. **Not planned:** I'm not offering holiday town modules on Resurrection Enhanced, and this hotel is one. |
| ❌ | 🔴 | ❌ | [Holiday Marquee](modules/marquee.md) (`marquee`) | A holiday-town food tent where players buy one meal a day for a small random buff or penalty. **Not planned:** The food tent belongs to a holiday town, and I'm not offering holiday or seasonal modules on Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [Holy Redeemer's Guild](modules/holyguild.md) (`holyguild`) | A joinable guild shop in one village. **Not planned:** I chose to leave the guild out. |
| ❌ | 🔴 | ➖ | [House Party](modules/party.md) (`party`) | Add-on for Kalazaar's Houses: house owners can build a Party Room, decorate it from a Party Supplies shop, hire a bartender, and invite friends to a chat room that lasts until the next new day. |
| ❌ | 🔴 | ➖ | [Houses](modules/houses.md) (`houses`) | A simple standalone house module (not related to the House System): players build a hut, farmhouse, townhouse or castle from wood and stone gathered with the lumberyard and quarry modules, then get a private gold/gem chest, a logout bedroom and an optional closet to swap a second weapon and armour. |
| ❌ | 🟢 | ❌ | [Ice Town](modules/icetown.md) (`icetown`) | A winter-holiday extra village ("Polareia Borealis" by default) with its own village text, renamed nav headings and a ski-slope PvP area. **Not planned:** I'm not offering holiday or seasonal modules on Resurrection Enhanced, and this winter-holiday village is one of them. |
| ❌ | 🔴 | ❌ | [Integra the Tailor](modules/integra.md) (`integra`) | A village shop where players pay gems to rename their current weapon or armour. **Not planned:** I chose not to bring the renaming shop over. |
| ❌ | 🔴 | ❌ | [Jeweler](modules/jeweler.md) (`jeweler`) | "Oliver's Jewelry", a village shop selling five pieces of jewelry for gems, with sell-back at a reduced price. **Not planned:** I chose not to convert the jewelry shop. |
| ❌ | 🔴 | ❌ | [Jeweler Addon - BioStats Display/Gift](modules/jewmod.md) (`jewmod`) | Add-on for the core Jeweler module that lets players send a piece of jewelry they own to another player as a gift. **Not planned:** I left the jewelry gift add-on out. |
| ❌ | 🔴 | ➖ | [Jewels By Kiara](modules/jewels.md) (`jewels`) | A village jewel shop: players buy jewels for gold and get a random bonus of hitpoints, forest turns or gems. |
| ❌ | 🔴 | ➖ | [Job Center](modules/jobcenter.md) (`jobcenter`) | A village job board run by "Harold": players take a job to kill a specific forest monster or find an item in the forest, then return for a gold reward. |
| ❌ | 🔴 | ❌ | [Kitchen of DOOM](modules/kitchen.md) (`kitchen`) | "Saucy's Kitchen", a once-a-day village eatery with mystery meals that give random small bonuses (turns, charm, HP, a gem) or penalties. **Not planned:** I've left Saucy's Kitchen out. |
| ❌ | 🔴 | ➖ | [Lightbringer's Lament](modules/lament.md) (`lament`) | A village shrine where players pay gold for a random aura: rarely a strong fighting buff, sometimes a small heal, sometimes a cowardice curse. |
| ❌ | 🔴 | ➖ | [Local Statues](modules/localstatues.md) (`localstatues`) | A flavour addition to the race villages: each core race town shows a local artisan making a likeness of the most recent dragon slayer of that race. Purely cosmetic. |
| ❌ | 🔴 | ➖ | [Long Beach](modules/longbeach.md) (`longbeach`) | A beach location reached from one village, with a chat area, a swimsuit sold in the general store, and once-a-day sunbathing and swimming for small charm, turn and healing effects (and a small chance to drown). |
| ❌ | 🔴 | ❌ | [Lost Reindeer](modules/reindeer.md) (`reindeer`) | A Christmas scavenger hunt: Santa in the village asks the player to find his nine reindeer, which turn up one per day at fixed places around the game. **Not planned:** I'm keeping Christmas and other seasonal modules off Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [Lucky Dip](modules/luckydip.md) (`luckydip`) | A cheap village stand where players pay a few gold for a random prize. **Not planned:** It has almost no content. |
| ❌ | 🔴 | ❌ | [Magical Arena](modules/magicarena.md) (`magicarena`) | An add-on to the Arena module that adds a second, potion-based player-vs-player arena. **Not planned:** I'm leaving the potion arena out. |
| ❌ | 🟡 | ❌ | [Market](modules/market.md) (`market`) | Adds "The Market", a village location for out-of-character chatter that also shows the latest Message of the Day (rendered as Markdown) and the latest news line above its chat. Simple, but the MoTD part needs the league/commonmark library, which stock 1.1.x does not ship. **Not planned:** I'm not converting The Market. |
| ❌ | 🟡 | ✅ | [Mayors House](modules/mayor.md) (`mayor`) | A simple village building where players can read admin notices, see the staff list and post problem reports in a commentary area. |
| ❌ | 🔴 | ❌ | [McMac's](modules/mcmacs.md) (`mcmacs`) | A joke fast-food restaurant for Gary Hartzell's sci-fi "Earth Gone Wrong" server where players buy meals for gold to restore stamina in the EGW `stamina` module. As shipped the file has a syntax error (missing brace) and will not load. **Not planned:** It is one more part of the rival item system, and it needs the library that is not included. |
| ❌ | 🔴 | ❌ | [Melagos the Smith](modules/melagos.md) (`melagos`) | A village smith who, once per dragon kill, reforges the player's weapon (+1 attack) and/or armor (+1 defense) for a gem fee. **Not planned:** I chose not to bring the smith over. |
| ❌ | 🟡 | ❌ | [Minzer's Skill Shop](modules/skillshop.md) (`skillshop`) | A village shop where the player pays gold to refresh the uses of their current specialty, normally once per day. **Not planned:** It is one of three versions of the same shop that sells extra specialty uses, and I'm keeping none of them. |
| ❌ | 🟡 | ✅ | [Mischief and Mayhem, Attorneys-at-Law](modules/mephisto.md) (`mephisto`) | A village law office where a devilish lawyer removes all bounties on the player's head for one gem. |
| ❌ | 🔴 | ➖ | [Money Box](modules/moneybox.md) (`moneybox`) | A village jackpot machine: players feed gold into a shared box, and whoever puts in the coin that pushes it past a hidden threshold wins 90% of the pot. |
| ❌ | 🔴 | ➖ | [Movie Theater](modules/movietheater.md) (`movietheater`) | A village movie theater with opening hours, a snack stand and three films that can each be watched once per day for a small reward. |
| ❌ | 🔴 | ➖ | [Muad's Smoothie Shoppe](modules/muad.md) (`muad`) | A village smoothie shop selling a combat buff that is addictive: regular drinkers grow more addicted, prices rise, and skipping a day brings a withdrawal debuff. |
| ❌ | 🔴 | ❌ | [Multiple Cities](modules/cities.md) (`cities`) | The core multi-village system. **Not planned:** Superseded by [Villages](modules/villages.md), the multi-village module being written from scratch to come bundled with Resurrection Enhanced. Converting this module as well would duplicate it. |
| ❌ | 🔴 | ➖ | [Mystie's Sweet Shoppe](modules/sweets.md) (`sweets`) | A village sweet shop where players buy random sweets for a random boon, chat in a back room, and prank other players with chocolate (cosmetic dumping or "Choco-Guns" that cost the victim a turn). |
| ❌ | 🔴 | ❌ | [Ninja Merchant Village Shop](modules/ninjamerchantstore.md) (`ninjamerchantstore`) | A village-shop copy of the Ninja Merchant, placed in Shinobi Legends' Sunagakure village. It always sells Loot items, plus one rotating "special offer" item per day in limited quantity. **Not planned:** Only matters with the Inventory system (`inventory`), which is not converted. |
| ❌ | 🔴 | ➖ | [Noswal's Zoo](modules/zoo.md) (`zoo`) | A village zoo, either a permanent shop in one city or a random village event, where players pay a small fee to visit one animal enclosure for a chance at a short combat buff, charm or an extra forest fight (or the opposite). |
| ❌ | 🔴 | ❌ | [Pawn Shop](modules/pawnshop.md) (`pawnshop`) | A village shop where players sell gems for a random amount of gold, a few per day. **Not planned:** I'm not converting the pawn shop. |
| ❌ | 🔴 | ❌ | [Petra the Tattoo Artist](modules/petra.md) (`petra`) | A village tattoo parlour where players spend gems on tattoos. **Not planned:** I'm not converting Petra's tattoo parlour. |
| ❌ | 🔴 | ➖ | [Plastic surgeon](modules/surgeon.md) (`surgeon`) | A village clinic ("Black Jack's Clinic") where players pay gems for an operation that raises or lowers charm, followed by a multi-day healing period with hitpoint loss. |
| ❌ | 🔴 | ➖ | [Prankatorium](modules/prankstore.md) (`prankstore`) | A village shop that sometimes appears and sells one prank per day against another player: a mass mail, a news line, a scrolling village banner, a silly weapon or title for a day, or fake "vital info". |
| ❌ | 🔴 | ❌ | [Pumpkin Carving Contest](modules/pumpkin.md) (`pumpkin`) | A Halloween village attraction: pay gold to carve a pumpkin and maybe win gold back. **Not planned:** Its `pumpkinloc` setting uses the `location` type, which Resurrection Enhanced's settings check does not accept, so it cannot be converted. The same contest in the Haunted House, `pumpkinhouse`, has the same problem. |
| ❌ | 🟡 | ❌ | [Quiz Game 1](modules/quizgame1.md) (`quizgame1`) | A "New Player Exam": seven riddles about core game locations, plus a final anagram riddle built from one letter of each answer. **Not planned:** I'm not converting this exam. |
| ❌ | 🔴 | ❌ | [Quiz Game 2: Gods and Goddesses](modules/quizgame2.md) (`quizgame2`) | A mythology quiz of up to 8 riddles about gods from various pantheons, for players with at least 10 dragon kills. **Not planned:** I have no plans to convert the mythology quiz. |
| ❌ | 🟡 | ❌ | [Quiz Loader](modules/quizload.md) (`quizload`) | A village "Quiz HQ" where players answer up to 8 multiple-choice riddles, one attempt per day, and win gold, gems and an optional title when all are solved. **Not planned:** I'm leaving Quiz HQ unconverted. |
| ❌ | 🔴 | ❌ | [Recent Players List](modules/recentplayers.md) (`recentplayers`) | A "Most Recent Players" page listing who has been online most recently, linked from the village, the login screen and the Warrior List. **Not planned:** It only lists who was online most recently; the Warrior List already has a Last On column. |
| ❌ | 🔴 | ❌ | [Roman Bath](modules/romanbath.md) (`romanbath`) | An exclusive chat room for the top dragon killers (and players an admin grants access to), linked from the gardens or the inn. **Not planned:** I am leaving the chat room for the top dragon killers in the archive. |
| ❌ | 🔴 | ➖ | [Rune Scavenging](modules/runes.md) (`runes`) | Players find rune stones in the forest and graveyard and trade them at a village shop for random rewards or, in combinations, permanent stat increases. |
| ❌ | 🔴 | ➖ | [Sabu the Snakecharmer](modules/sabusnake.md) (`sabusnake`) | A village shop where the player pays gems to a snakecharmer for a gamble: extra forest fights, extra PvP fights, or death by cobra. |
| ❌ | 🔴 | ❌ | [Sanctuary](modules/sanctuary.md) (`sanctuary`) | A village temple that heals for gold and gives a random blessing for gems. **Not planned:** The temple that heals for gold and blesses for gems stays in the archive. |
| ❌ | 🟡 | ❌ | [Scrying Pool](modules/scry.md) (`scry`) | Lets players pay the Gypsy Seer to view and talk in another village's chat. **Not planned:** Only matters with Cities (`cities`), which is not planned because the Villages module replaces it. |
| ❌ | 🔴 | ➖ | [Seaendithas Smithe](modules/seaendithassmithe.md) (`seaendithassmithe`) | Monsters drop metal nuggets that a village smith is supposed to turn into an improved weapon or armor. **Not started:** Would need a complete rewrite: its crafting does not work and it has a gold exploit. |
| ❌ | 🔴 | ➖ | [Secret Order of Masons](modules/masons.md) (`masons`) | An invitation-only secret society. |
| ❌ | 🔴 | ❌ | [Shaman Shawn's](modules/shawns.md) (`shawns`) | A replacement healer for the EarthGoneWrong setting: a chain of shaman tents that heals hit points for gold. It hides the core healer's hut and charges a flat price per hit point based on level. **Not planned:** The core healer already does this. |
| ❌ | 🟡 | ✅ | [Sichae's Apple Bobbing](modules/applebob.md) (`applebob`) | A small village market stand where players pay gold to bob for apples, with a chance of a small defence buff, a small defence penalty, or a minor heal. |
| ❌ | 🔴 | ❌ | [Sichae's Apple Shop](modules/sichshop.md) (`sichshop`) | A village shop selling magic apples for a small, level-based gold price. **Not planned:** Sichae's apple shop stays in the archive. |
| ❌ | 🔴 | ➖ | [Skinning and Tanning](modules/skintan.md) (`skintan`) | A hunting side-job: players buy a skinning knife at a tanner's tent, skin forest monsters after winning fights, level up their skinning skill and sell the hides for gold. |
| ❌ | 🔴 | ❌ | [Skronky Pot](modules/skronkypot.md) (`skronkypot`) | A crude-humour village gag (from Improbable Island): players cough phlegm into a bucket kept by two midgets for a little gold each time. **Not planned:** A crude gag. |
| ❌ | 🔴 | ❌ | [Snow Bank](modules/snowbank.md) (`snowbank`) | A holiday-themed copy of the core bank, run by one of Santa's elves, placed in one village. **Not planned:** It is a holiday-themed copy of the bank, and I decided not to offer holiday or seasonal modules on Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [Snowman Building Contest](modules/snowbuild.md) (`snowbuild`) | A winter village minigame: pay gold to build a snowman and possibly win prize money; the latest first-prize winner is named in the village description. **Not planned:** The snowman contest is a winter reskin of the pumpkin-carving one, and I decided not to offer seasonal modules on Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [Soup Kitchen](modules/soupkitchen.md) (`soupkitchen`) | A small flavour shop in the village ("senseless mod" per its own description): players can rob it once a day for a few gold at the cost of the same amount of charm, or donate gold to gain charm. **Not planned:** A self-described senseless shop. |
| ❌ | 🔴 | ❌ | [Statue Gallery](modules/statuegallery.md) (`statuegallery`) | A village gallery where players with enough dragon kills can spend gems to commission a statue of themselves (or a pet or object) with a custom name and inscription, shown in a public gallery. **Not planned:** It has a negative-number exploit that creates free gems, and otherwise it is a vanity gem sink. |
| ❌ | 🔴 | ❌ | [Street Pharmacist](modules/streetpham.md) (`streetpham`) | A village shop selling herbal buffs and flu cures (for The Flu module), plus a service to infect another player with the flu. **Not planned:** Requires `theflu`, which is not planned (`getflu`, its successor, is not planned either). |
| ❌ | 🟢 | ✅ | [Streets](modules/streets.md) (`streets`) | Reduces village clutter by moving configured village links onto four sub-pages ("streets"), each with its own chat. |
| ❌ | 🔴 | ❌ | [Sympathy Buy](modules/sympathy.md) (`sympathy`) | A joke shop in the Shinobi Legends village Konohagakure where a shopkeeper sells the player "sympathy" once a day for gold, with a small chance of a gem or a charm point. **Not planned:** A joke shop. |
| ❌ | 🔴 | ❌ | [Tactical Studio](modules/tactics.md) (`tactics`) | An opt-in statistics service: after signing up, a player's forest searches are counted by type (normal, slumming, thrillseeking, suicidal) and shown as percentages and ratios. **Not planned:** Opt-in stats of search types. |
| ❌ | 🟡 | ✅ | [TalentWagon](modules/talentwagon.md) (`talentwagon`) | A village job board where charming players perform as minstrel, actor, dancer or piper for gold; the job's charm requirement decides success or a humiliating failure. |
| ❌ | 🔴 | ❌ | [Tattoo DK Rewards](modules/tatdk.md) (`tatdk`) | Gives players bonus charm, gems and/or gold after a dragon kill, scaled by how many tattoos they have from the Petra module. **Not planned:** It builds on the tattoos from Petra's parlour, and Petra is not planned either. |
| ❌ | 🔴 | ❌ | [Temple of Suimar](modules/templesuimar.md) (`templesuimar`) | A village temple where a priestess sells a small blessing buff or, for a much higher price, removes curse buffs left by other modules and fully heals the player. **Not planned:** I'm leaving this village temple unconverted. |
| ❌ | 🔴 | ❌ | [Thanksgiving Feast Contest](modules/turkey.md) (`turkey`) | A seasonal village shop where players pay a small fee to cook a Thanksgiving feast and may win gold; the best result puts the player's name on a display in the village. **Not planned:** I'm not offering Thanksgiving or other holiday modules on Resurrection Enhanced. |
| ❌ | 🟡 | ❌ | [The Dark Alley](modules/darkalley.md) (`darkalley`) | Adds a "Dark Alley" location off the village with its own chat area and its own random-event slot (`darkalley`). **Not planned:** The alley's only converted user was Eva's House, which repeats the Gypsy Tent, and the other alley shops are small. `orchard`, the other alley module, becomes a Quest Hall quest (#334). |
| ❌ | 🟡 | ✅ | [The Falls of Truth](modules/falls_of_truth.md) (`falls_of_truth`) | A once-a-day village location where the player fights their "true self" and their alignment shifts by one point, good or evil at random. |
| ❌ | 🔴 | ❌ | [The Gauntlet](modules/gauntlet.md) (`gauntlet`) | A village building where players pay gold and take random losses in charm, turns and health in exchange for a small permanent maximum hitpoint increase. **Not planned:** I'm not converting this one. |
| ❌ | 🔴 | ❌ | [The Haunted Library](modules/hauntedlibrary.md) (`hauntedlibrary`) | A once-per-day village building where a ghostly librarian offers the player a random book with a small good or bad effect. **Not planned:** It belongs with the seasonal modules I decided not to offer on Resurrection Enhanced. |
| ❌ | 🟡 | ❌ | [The Ice Castle](modules/icecastle.md) (`icecastle`) | A winter attraction (shown as "The Ice Palace") in a village: the player wanders through coloured ice rooms and gets a random small reward or scare. **Not planned:** The Ice Palace is a winter attraction, and I decided not to offer holiday or seasonal modules on Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [The Kissing Booth](modules/kissingbooth.md) (`kissingbooth`) | A once-per-day booth (in a village or the gardens) where players pay a small level-based donation to kiss a named NPC for a random small bonus or mishap. **Not planned:** I'm not converting the kissing booth. |
| ❌ | 🔴 | ➖ | [The Lost Ruins](modules/lostruins.md) (`lostruins`) | A village location where players spend forest turns exploring ancient ruins, drawing one of 25 random events (gold, gems, buffs, fights, jokes, and a few player-versus-player pranks). |
| ❌ | 🔴 | ❌ | [The Marauder's Map](modules/maraudersmap.md) (`maraudersmap`) | A single, server-wide magic map (based on the Harry Potter one) that one player at a time can own. **Not planned:** Based on the Harry Potter map, with one owner at a time for the whole server. |
| ❌ | 🔴 | ❌ | [The Old Church](modules/oldchurch.md) (`oldchurch`) | A spooky village location run by a shady priest. **Not planned:** It is a seasonal module, and I'm not offering seasonal ones on Resurrection Enhanced. |
| ❌ | 🟡 | ❌ | [The Old House](modules/oldhouse.md) (`oldhouse`) | A haunted-house village location for a holiday/Halloween town. **Not planned:** Holiday modules like this haunted house are not something I'm offering on Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [The Starry Sky](modules/starrysky.md) (`starrysky`) | An unfinished village add-on (the readme marks it UNSTABLE): a "Starshrine" that lifts the player into a 20x20 starry sky grid with an alignment-based title while inside. **Not planned:** It is marked unstable and its run page is broken. |
| ❌ | 🟡 | ✅ | [The Strategy Hut](modules/strategyhut.md) (`strategyhut`) | A newbie help shop: for a few gold, Atrus gives a random gameplay tip. |
| ❌ | ⚪ | ❌ | [The Temporal Mistress](modules/temporal.md) (`temporal`) | A spirit in the village (and the Shades) who occasionally grants a stored "saved day" that a player can later spend on an immediate new day. **Incompatible:** Its saved days are spent on an extra new day, and the core allows only one new day per game day. |
| ❌ | 🟡 | ❌ | [The Tucker Prince](modules/tucker.md) (`tucker`) | A holiday-themed village version of the RSP gnome: play "candy cane, latke, rasgulla" (rock-paper-scissors) against a dwarf prince for a gem and a small attack buff. **Not planned:** Its holiday theme is the reason: I'm not offering holiday modules on Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [Throw Produce](modules/throwstuff.md) (`throwstuff`) | Adds a produce peddler next to the core Village Stocks: players pay gems to throw rotten vegetables at whoever is in the stocks, which costs the victim a point of charm. **Not planned:** A few lines added to `stocks`, which is not planned. |
| ❌ | 🔴 | ❌ | [Tim Hortons](modules/tims.md) (`tims`) | A village coffee-and-doughnut shop (after the Canadian chain) that sells forest turns and hit points for level-scaled gold, plus a "Roll up the Rim" chance at a combat buff after coffee. Rewards are hard-coded and generous, and the code has several bugs (free coffee, a dead menu item, a PHP 8 crash). **Not planned:** An older version of `coffeeshop`, the fixed copy of this shop with a choice of shop name. |
| ❌ | 🔴 | ❌ | [Toad Temple](modules/toadtemple.md) (`toadtemple`) | A Naruto-themed temple in one village where players can buy a strong combat buff with gold or gems, trade forest fights for an even stronger "Sage Mode" buff, chat, and get a random fortune. **Not planned:** I'm not planning to convert this Naruto-themed temple. |
| ❌ | 🔴 | ➖ | [Tournament](modules/tournament.md) (`tournament`) | A long-running points contest: players pay an entry fee, then take one random-score challenge per character level (1–15). |
| ❌ | 🔴 | ➖ | [Town Fountain](modules/townfountain.md) (`townfountain`) | A small fountain in one village where players can toss a coin for a wish, chat, or splash around once a day. |
| ❌ | 🔴 | ❌ | [Training](modules/training.md) (`training`) | A "Training School" where players rent a room for the day and trade forest fights for experience, meant to help with the early levels (up to about level 4). **Not planned:** I have no plans to convert the Training School. |
| ❌ | 🔴 | ➖ | [Treasure Field](modules/treasure_field.md) (`treasure_field`) | A village shop where two Naruto characters (Deidara and Gari) charge gold to dig in a patch of earth, with ten random outcomes from a gem or big gold win to explosions and debuffs. |
| ❌ | 🔴 | ❌ | [Tree Guard](modules/treeguard.md) (`treeguard`) | An add-on to the Orchard XL and Lumberyard modules that lets players protect their orchard fruit tree from being chopped down by lumberjacks, by building a fence and/or hiring a guard. **Not planned:** Needs the unconverted orchard and lumberyard. |
| ❌ | 🔴 | ❌ | [Trick or Treat](modules/trickortreat.md) (`trickortreat`) | A Halloween village feature: a hidden door sometimes appears in the village, and behind it a randomly chosen staff member (names set by the admin) plays trick or treat with the player, with big good or bad effects. **Not planned:** The same trick-or-treat door as `trickortreathh`, which runs it in the Haunted House, and I decided not to offer holiday modules on Resurrection Enhanced. |
| ❌ | 🔴 | ➖ | [Trollish Spa](modules/spa.md) (`spa`) | A spa in the troll village where players trade gold and forest fights for a 15-round attack or defense buff. |
| ❌ | 🔴 | ❌ | [User-Run Booth](modules/constand.md) (`constand`) | A village booth run by a chosen player (usually staff), who posts what the booth is "offering" while other players leave requests in its commentary. **Not planned:** It is a booth that the owner runs by hand. |
| ❌ | 🔴 | ❌ | [Velle's Flower Shop](modules/velleshop.md) (`velleshop`) | A village flower shop. **Not planned:** I have no plans to convert this flower shop. |
| ❌ | 🔴 | ❌ | [Vessa's Gem Shop](modules/vessa.md) (`vessa`) | A village gem exchange where players buy gems for gold and sell gems back, with daily limits, a level range and a shared stock of gems. **Not planned:** I'm not planning to convert this gem exchange. |
| ❌ | 🔴 | ➖ | [Village Events](modules/villageevents.md) (`villageevents`) | Posts random atmospheric lines (a dragon flying over, an imp scuttling past, a goat nibbling a player's clothes) into village chat, posted by an NPC account the module creates. |
| ❌ | 🟡 | ✅ | [Village module switcher](modules/vmodswitch.md) (`vmodswitch`) | Adds variety to the village by picking a few random village modules each server day and either hiding them (so they are "closed" that day) or showing only them. |
| ❌ | 🟡 | ❌ | [Village Statue](modules/statue.md) (`statue`) | Flavor module that honours the most recent dragon slayer with a statue in the capital and, optionally, a line on the login page. **Not planned:** It is a flavor module that only puts up a statue of the latest dragon slayer. |
| ❌ | 🟡 | ❌ | [Village Stocks](modules/stocks.md) (`stocks`) | A flavor item in the capital: a set of stocks that one player at a time can get stuck in by examining them, freeing whoever was there before. **Not planned:** A flavour item with no real effect. |
| ❌ | 🔴 | ❌ | [Villager's Hut](modules/villhut.md) (`villhut`) | A small seasonal village stop (trick-or-treat style): take bags of sweets from an unattended porch for a little healing, but greed is punished. **Not planned:** It is a seasonal trick-or-treat stop, and I'm not offering seasonal modules on Resurrection Enhanced. |
| ✅ | — | 📦 | [Villages](modules/villages.md) (`villages`) | The game's multi-village system: staff-made villages with their own texts and features, daily travel with road ambushes, and a home village. A clean-room rewrite of Multiple Cities and City Prefs, bundled with Resurrection Enhanced from 1.8.0 (installed but switched off on a fresh install). |
| ❌ | 🔴 | ❌ | [Vypera the Gainer](modules/vypera.md) (`vypera`) | A village shop where players trade forest turns for experience at a reduced rate, for players short on time. **Not planned:** I'm not converting this turns-for-experience shop. |
| ❌ | 🔴 | ❌ | [Well-wisher module](modules/heidi.md) (`heidi`) | "Heidi's Place", a village hut where players can trade PvP fights for forest fights, donate gold for a small buff, and (optionally) pay gems to re-choose their dragon point allocation. **Not planned:** I'm not planning to convert Heidi's Place. |
| ❌ | 🔴 | ➖ | [Wholly Mackerel Ice Fishing](modules/icefishing.md) (`icefishing`) | An ice-fishing shop in the Ice Town village. |
| ❌ | 🔴 | ❌ | [Wrongful Wraiths](modules/wraiths.md) (`wraiths`) | A risqué-humour village shop, "Wraiths House of Spanking": players pay gold once per day to spank (male characters) or be spanked by (female characters) one of five NPCs, for a small random bonus of forest fights, hitpoints or charm. **Not planned:** I have no plans to convert this village shop. |
| ❌ | 🔴 | ❌ | [Yueki's kleines Waffenlädchen (Yueki's little weapon shop)](modules/waffenvonyueki.md) (`waffenvonyueki`) | A German-language village shop run by the elf Yueki that sells five combat buffs for gold and gems. A precedence bug means buyers are charged only 1 gold, and the shop only appears with the `villagekioto` module installed. **Not planned:** A module it requires, `villagekioto`, can't be found anywhere, so the shop can never be reached. |
| ❌ | 🔴 | ➖ | [Zeratul's Hideout](modules/zeratul.md) (`zeratul`) | A StarCraft-themed forest duel plus village shop. |

## Village Gallows

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Gallows](modules/gallows.md) (`gallows`) | A village decoration that publicly lists "condemned" (banned or troublesome) players with a reason, maintained by staff through a small Grotto editor. **Not planned:** A public shame list for troublemakers. |

## Village Specials

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🟡 | ✅ | [Abigail the Street Hawker](modules/abigail.md) (`abigail`) | A random village/gardens encounter with an elf peddler who sells a gift for the player's partner. |
| ❌ | 🔴 | ❌ | [Akatsuki Souls](modules/akasoul.md) (`akasoul`) | A short village event that gives members of the Slayer Guild (themed as Akatsuki on Shinobi Legends) free souls. Other players just see a flavour message. **Not planned:** I'm leaving Akatsuki Souls in the archive rather than converting it. |
| ❌ | 🟡 | ✅ | [Ambumule](modules/ambumule.md) (`ambumule`) | A small flavour event: the village "ambulance" (a mule cart) runs into the player. |
| ❌ | 🟡 | ❌ | [Azrael the Spook](modules/azrael.md) (`azrael`) | A Halloween-style "trick or treat" village encounter with a child in a sheet. **Not planned:** It is a Halloween encounter, and I'm not offering holiday or seasonal modules on Resurrection Enhanced. |
| ❌ | 🟡 | ✅ | [City Events (Elves)](modules/cityevents2b.md) (`cityevents2b`) | The elven-city counterpart of City Events 1b: eight flavour events for one chosen village, with small HP, charm, gold, gem and turn effects. |
| ❌ | 🟡 | ✅ | [City Events 1b (Toki)](modules/cityevents1b.md) (`cityevents1b`) | A set of eight flavour events for one chosen village, written for a Toki (rabbit) race city. |
| ❌ | 🟢 | ❌ | [countrywar](modules/countrywar.md) (`countrywar`) | Flavour event that builds up rumours of a coming war between Fire Country and Rice Field Country (Shinobi Legends city names). No rewards or penalties. **Not planned:** It is only useful on Shinobi Legends, a Naruto-themed server, where it is a flavour event about a war between that server's countries, with no rewards. |
| ❌ | 🔴 | ➖ | [Drunk Stumble](modules/drunkstumble.md) (`drunkstumble`) | A village event where a drunk player stumbles around and may lose gold, gems, a forest fight or charm. |
| ❌ | 🟢 | ❌ | [Find Lodge Coupons](modules/findlodgecoupons.md) (`findlodgecoupons`) | A village event where someone hands out flyers that turn out to be coupons for Lodge (donation) points. **Not planned:** I'm passing on this one. |
| ❌ | 🟡 | ❌ | [Frosty the Snowman](modules/frosty.md) (`frosty`) | Seasonal (winter) village event: a crying girl asks the player to help rebuild her melted snowman. **Not planned:** A winter event like this one falls under my decision not to offer seasonal modules on Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [Gem's Eternal Mysteries](modules/mysterygems.md) (`mysterygems`) | A village gem shop (G.E.M.) where players buy cheap magic stones that give a random good, bad or terrible effect on hitpoints, gems, turns, experience, mount or favor. **Not planned:** I left the gem shop out. |
| ❌ | 🟡 | ❌ | [Hepzibah the Spook](modules/hepzibah.md) (`hepzibah`) | A Halloween village event: a creepy old woman hands the player a free pizza voucher for the Marquee. **Not planned:** I decided not to bring Halloween events like this one to Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [Hidden Nin](modules/hiddennin.md) (`hiddennin`) | A forest encounter for veteran players that sells a map to the hidden village of the `hokagevillage` module for 100 gems. Shinobi Legends content (Hokage, Kazekage, Orochimaru). **Not planned:** Naruto or Bleach content for a system that is not converted or not planned. |
| ❌ | 🔴 | ❌ | [Konohamaru](modules/konohamaru.md) (`konohamaru`) | A village event where Konohamaru's gang offers to prank a random player from your bingo book for gems. The victim suffers a random penalty at their next new day and both sides get a mail. Once he has been seen often enough, he starts throwing rocks at players in Konohagakure. **Not planned:** Naruto or Bleach content for a system that is not converted or not planned. |
| ❌ | 🟢 | ✅ | [Lady or Gentleman](modules/ladyorgent.md) (`ladyorgent`) | A village event in which a passing lady (for male players) or gentleman (for female players) drops an earring or hat ornament. |
| ❌ | 🟢 | ❌ | [Menos](modules/menos.md) (`menos`) | A flavour village event where a cultist praises "Menos Grande". A server-wide counter of sightings slowly darkens the description of the Wind Country village and drains hitpoints there. **Not planned:** It is a flavour event tied to Shinobi Legends (a Naruto-themed server) and its Wind Country village, so it is only useful there. |
| ❌ | 🔴 | ➖ | [Needy Beggar](modules/beggar.md) (`beggar`) | A village event with an old beggar who asks for a coin. |
| ❌ | 🟡 | ✅ | [Offering Special](modules/offering.md) (`offering`) | A village random event where a strange woman asks for a gold "offering" to the death overlord; paying it gives favor with the overlord. |
| ❌ | 🟡 | ✅ | [Peer Pressure](modules/peerpressure.md) (`peerpressure`) | Pushes players who sit at level 15 too long into fighting the Green Dragon: villagers carry them to the dragon's cave and give them a small combat buff. |
| ❌ | 🟡 | ❌ | [Random Bandit Attack](modules/randombandit.md) (`randombandit`) | A village event where a bandit attacks the player once a day. **Not planned:** This random bandit attack is thin and adds little. |
| ❌ | 🟢 | ✅ | [Sentry Duty](modules/sentryduty.md) (`sentryduty`) | A village event where the Mayor drafts the player for guard duty once per dragon kill, costing a few forest turns. |
| ❌ | 🔴 | ❌ | [Sorry](modules/sorry.md) (`sorry`) | A one-off village event the Shinobi Legends owner used to hand out compensation items after server outages. It gives specific inventory item IDs from that server, so it is not usable elsewhere without editing. **Not planned:** It hands out item IDs that only exist on Shinobi Legends, so it is no use on another server. |
| ❌ | 🟡 | ❌ | [Spooky Gold](modules/spookygold.md) (`spookygold`) | A village special where the player spots a dark alley with a gem or gold coin lying in it. **Not planned:** It is a seasonal special, and I decided not to offer holiday or seasonal modules on Resurrection Enhanced. |
| ❌ | 🟡 | ✅ | [Thalia's Cookie Stand](modules/cookie.md) (`cookie`) | A village event where Thalia offers a free cookie sample, with a small random good or bad result. |
| ❌ | 🔴 | ➖ | [The Avatars](modules/theavatars.md) (`theavatars`) | A random event that can strike almost anywhere: the player is pulled into a fog and meets one of three Avatars (good, balance, evil). |
| ❌ | 🔴 | ➖ | [The Barrel](modules/barrel.md) (`barrel`) | A village event: two men leave a barrel behind the bank. |
| ❌ | 🟢 | ✅ | [The Gem Trader](modules/gemtrader.md) (`gemtrader`) | A village event where a trader offers to buy one gem for a random amount of gold, intended as a gem sink on servers where players hoard gems. |
| ❌ | 🔴 | ❌ | [The Ghost of Valentine](modules/heartbreak.md) (`heartbreak`) | A Valentine-themed village event: a little girl sings about stolen hearts and the player can give her a gold piece, beat her up, or ignore her. Outcomes range from small buffs and poems to robbery, charm loss and sudden death. **Not planned:** I'm not offering Valentine or other seasonal modules on Resurrection Enhanced. |
| ❌ | 🟡 | ✅ | [The Little Old Lady](modules/littleoldlady.md) (`littleoldlady`) | A village event: a little old lady with groceries walks by and the player can help her, trip her or ignore her. |
| ❌ | 🔴 | ➖ | [The Vampire](modules/ethvampire.md) (`ethvampire`) | A random event in which a vampire bites the player once per dragon kill. |
| ❌ | 🟡 | ✅ | [Vending Machine](modules/vending.md) (`vending`) | A village event where the player finds a vending machine and can buy a soda for gold. |
| ❌ | 🟡 | ❌ | [Village Klutz](modules/klutz.md) (`klutz`) | A tiny village event: a clumsy lady bumps into the player, who helps her pick up her things and may be rewarded with a gem. **Not planned:** A one-screen event with one small effect and no real choice. |
| ❌ | 🟡 | ➖ | [Village Shell Giver](modules/calleman.md) (`calleman`) | A random village event: a strange man who hands out free caravan tickets, or calle shells to players wearing the crying lady's tiger tooth bracelet. |
| ❌ | 🟡 | ✅ | [Village Thief](modules/villagethief.md) (`villagethief`) | A once-per-day village event where the player is jostled by a stranger (children, a passer-by, a pretty stranger) and may find their money pouch lighter afterwards. |
| ❌ | 🔴 | ❌ | [Wise Man](modules/wiseman.md) (`wiseman`) | A village event from Kalazaar's arena package: an old hermit gives a random hint about the potion-brewing ingredients and recipes used by the arena/witch garden modules. **Not planned:** I have no plans to convert this hermit event. |

## Winter

| Resurrection | Port effort | Conversion | Module | Summary |
|:---:|:---:|:---:|---|---|
| ❌ | 🔴 | ❌ | [Casper RPS Game - Haunted House](modules/wc_casper.md) (`wc_casper`) | A rock-paper-scissors game against Casper the ghost in the Winter Castle cellar. Purely for fun: no stakes, but wins and draws are announced in the news. **Not planned:** It is part of the seasonal Winter Castle, and I'm not offering seasonal modules on Resurrection Enhanced. |
| ❌ | 🔴 | ❌ | [Trick or Treat for Winter Castle, based on Haunted House](modules/wc_trickortreat.md) (`wc_trickortreat`) | A winter re-skin of `trickortreathh`: in the Winter Castle the player knocks on a locked door and gets a random "Frosty Bite" (bad) or "Frosty Kiss" (good) from one of nine winter characters. Same harsh outcomes and no daily limit. **Not planned:** Holiday modules stay off Resurrection Enhanced, and this winter version is no exception. |
| ❌ | 🔴 | ❌ | [Winter Castle, copy of Haunted House](modules/wintercastle.md) (`wintercastle`) | A seasonal explorable location reached from the village gates during a date window (default all of December). It is mostly descriptive rooms with chat areas, plus links to the Winter Castle trick-or-treat door and Casper's rock-paper-scissors game. **Not planned:** The Winter Castle is a seasonal location, and I'm not offering seasonal modules on Resurrection Enhanced. |
