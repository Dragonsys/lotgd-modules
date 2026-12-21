# Security and data-damage summary

## Reporting a vulnerability

Found a security problem in a module in `converted/` or `enhanced/`? Report it privately: open this repository's
**Security** tab and choose **Report a vulnerability**. Please do not open a public issue or pull request for it until
it is fixed.

The archived originals in `classic-lotgd/` and `improbable-island/` are kept exactly as published and are never patched,
so their problems are not reported that way. They are listed below and on each module's page; see
[CONTRIBUTING.md](../CONTRIBUTING.md#rules-for-every-pull-request) for how to add a new one.

## Known problems in the archived modules

This page collects the most serious problems found while documenting the modules in this repo. Each module's own page (`docs/modules/<module>.md`) has the details under **Notes**. These are third-party modules written for PHP 5-era servers; none of them has been patched here. The Improbable Island modules in `improbable-island/` have their own list in [improbable-island/docs/SECURITY.md](../improbable-island/docs/SECURITY.md).

How findings were judged:

- LotGD core (`lib/forcednavigation.php`) only accepts a request whose full URI, query string included, matches a link the game just offered. So a player cannot jump to an un-offered `op=` or change a value in a link. Those cases are not listed as exploits.
- Form (POST) values are player-controlled, and so is everything in a module that sets `override_forced_nav` or `allowanonymous`, or a PHP file that runs on its own when requested directly.
- Core does not escape input. These modules relied on PHP's old `magic_quotes_gpc`, so unescaped SQL is injectable on any PHP 5.4 or later.

## 1. Files that are dangerous just by being on a web server

These run when someone requests them directly, with no login. Do not copy this repo's `classic-lotgd/` folder to a live server without removing them.

| File | Problem |
|---|---|
| `classic-lotgd/index.php` ("Mod Hack") | Runs for anyone who opens `/modules/`. Writes the `X-Forwarded-For` header into SQL unescaped (SQL injection). Uses `mysql_*`, so it crashes on PHP 7+. |
| `classic-lotgd/uploadavatars/uploadgif.php`, `uploadjpg.php` | Upload pages with no login check. They keep the client's file name and trust the client's MIME type, so anyone can upload a `.php` file and run it. |
| `classic-lotgd/witchhut.php`, `classic-lotgd/racesaur.php`, `classic-lotgd/racecentaur.php`, `classic-lotgd/dwarvengemshop.php` | Top-level `op=download` code prints the module's own source when requested directly (source disclosure only). |
| `classic-lotgd/bigbio.php`, `classic-lotgd/dwcityhouses.php` (1.x_modules archive) | Same kind of top-level download code (`showdownloadorsourcecode` / `op=download`): source disclosure when requested directly. |

## 2. Exploitable without logging in

| Module | Problem |
|---|---|
| marriage_faq | `op` goes into `require("modules/marriage_faq/$op.php")`: anyone can run any `.php` file on the server. |
| aboutdownload | `file` goes into `require_once("modules/$file.php")` for logged-out visitors (path inclusion); any module's source can be downloaded. |
| forum | Admin operations have no permission check: anyone can delete or prune every post. SQL injection and stored/reflected XSS. |
| emoticons | Anyone can upload files (including `../` paths), delete emoticons and add script to every chat line. |
| faqaddon | SQL injection through `faqid`/`questionid`; anyone can delete FAQ content. |
| forgottenmail | SQL injection through the posted email; reveals which emails have accounts. |
| creationaddon | SQL injection; anyone can edit the bad-names list. |
| credits | SQL injection and XSS through `author`. |
| advertising (original set) | SQL injection in banner lookups; banner upload can store a `.php` file in a web folder. |
| topwebgames (original set) | Vote callback skips the nav check and puts `acctid` into SQL unquoted: anyone can grant gems or inject SQL. |
| smfbridge | Registration login and email go unescaped into the SMF forum database; forum passwords stored in plain text. |
| bblock | Mails the admin on every reload of an anonymous page; may ban all logged-out visitors once any permanent ban exists. |
| forgottenpasswordblocker | `r` from the URL goes unescaped into `WHERE login='…'` on the account-creation page, which anyone can open (SQL injection). Posting `force=1` skips its "server full" login block. |
| donationreceipt | Sends its HTML thank-you mail on donation errors as well as successes, to the posted `payer_email`, with unescaped name fields in the body. |
| faq (lotbd-modules) | Allows anonymous access and skips the nav check, then runs `$op($subOp)` with both values from the URL: anyone can call any PHP function on the server, `system()` included (remote code execution). Do not install. |
| blog (lotgd_1.x) | Allows anonymous access, so logged-out visitors can delete any post (`op=del&id=N`) or overwrite any post with HTML (stored XSS); URL and form values go into SQL unescaped. |
| api (lotbd-modules) | Every function registered through its `api` hook (jQueryCommentary and ngchat here) can be called anonymously with any arguments; each has to do its own login checks. |
| superuserList (lotbd-modules) | Lists chosen staff members' email addresses on a page of the anonymous `faq` module. |

## 3. Any logged-in player can run code, inject SQL or reach staff powers

| Module | Problem |
|---|---|
| avatars | Any player can use the admin page (approve, delete, ban avatars) and upload a `.php` file as an avatar (remote code execution). |
| codestring_search | Any player can search core files, including `dbconnect.php` (database password); path traversal in the source viewer. |
| multichecker | Any player can read every account's IP address, cookie ID and email; SQL injection. |
| quotes | Any player can read every chat area (grotto, clan halls), inject SQL, and plant script shown on every page. |
| outbox | Any player can delete the whole mail table or read other players' mail (SQL injection). |
| friendlist, grotto_warriorsonline, inventorypopup, magicmirror, marriage, su_viewlastpage, callformod | Nav check turned off and URL values go into SQL: SQL injection by any player, plus module-specific abuse (break others' friendships, marry anyone, read other clans' rooms, read any player's last page, mail anyone). |
| clanwar, disaster, serverbalance, massmail, marriageconvert, mailaspetition, sitefaq, rsequip | Staff actions with no permission check: start/end clan wars, mail every account, run data conversions, file petitions as others, rewrite FAQs (stored XSS), delete or move anyone's items. |
| clanmoderate, clanvault, clanforge, dwellings, dwinns, dwitems, house, houseloungekeys, jewmod, jailinator, deputymoderator, bloodbank, pointstransfer, easterbank, elvinbank, dartpotion, deckofmanythings, dianfall, hojsrest, masons, lostruins, mysticalshop, petshop, playergames, prankstore, ruinworld2, springsoul, streetpham, sweets, newnews | Form fields go into SQL unescaped: SQL injection by the players who can reach the form. |
| doppleganger, letteropener, jobs, perws, statuegallery, bbcodes | Player-written text shown as raw HTML to staff or other players (stored XSS). |
| bingobook, mailarchive, commentary_download (1.x_modules archive) | Nav check turned off and URL or form values go into SQL: SQL injection by any player. bingobook can delete other players' entries and reflects `ac` into the page (XSS); mailarchive's category change has no owner check; commentary_download lets a player download any chat section, clan and staff rooms included, as a PDF. |
| mail_download, readmail | Posted message ids go into `messageid IN (…)` unescaped (SQL injection); mail_download also lets any player download anyone's mail. |
| greatlibrary, loveshack, pqgiftshop, maillimiter, assassins, bingobook_addon, invitationzones, hofbattlearena (1.x_modules archive) | Form fields go into SQL unescaped: SQL injection by the players who can reach the form. greatlibrary's quote handling leaves backslashes, so any book writer can break out of its INSERT. |
| tableinsertfromcsv | Its CSV "URL" is read with `file()`, so a local path such as `dbconnect.php` works, and the module prints what it read (database login). Needs Edit Users or its access pref, but the run page does not re-check access. |
| crimsonleaf | Picks a PvP target itself and jumps to `pvp.php?op=fight`, skipping core's target checks (online, protection, level range). |
| npcchat | With `/npc` on, any player can post under any name and make staff see another account as the author. |
| visalogin | The visa check only runs when its hidden field is posted, so leaving it out skips the check. |
| copy_testserver | No superuser check: any player can trigger writes to the test database. Its source had a commented-out MySQL root password, removed from this repo's copy. |
| alteredcharlist | Calls `system()` to append to `/var/log/naruto/Onlineplayers.log` every time the online list is built. |
| settings (lotbd-modules) | Saves posted fields into the serialized `prefs` and writes them with `SET prefs='$prefs'` unescaped: SQL injection on the player's own account row, so a player can set any column, `superuser` included. Posted keys containing `__user` or `__check` set any module's pref. |
| mail (lotbd-modules) | Skips the nav check and calls `"mail" . ucfirst(op)`, so any player can run other `mail*` functions (`op=_uninstall` deletes the Post Master account). Replying needs no conversation membership and puts the posted subject into SQL unescaped (SQL injection, stored XSS); `op=title` renames any conversation. |
| shortbio (dragonprime_lotgd.de) | Skips the nav check and puts a non-numeric `char` value into `WHERE login='$char'`: SQL injection by any player. |
| eq (smok) | Posted item, stone and price go into SQL unescaped; the upgrade never checks that the player owns the item or stone. |
| sociallinks | Profile names and the Mastodon/Website URLs go into links and form values unescaped: stored XSS on bio pages, `javascript:` links included. |
| switch (lotbd-modules) | Switching into a linked account skips the normal login, ban check included; the link form allows unlimited password guesses against other accounts. |
| mpdf_downloader (lotgd_avanae) | Exports posted mail ids without an owner check, and any chat section with any line count: any player can download other players' mail and staff rooms. |
| jQueryCommentary (lotbd-modules) | Takes the target section from POST, so a player can post into any section (grotto included) and edit system comments; its superuser checks let any flag pass. |
| juniormoderator | Posted `commentid` goes into SQL unescaped (SQL injection by junior moderators) and any comment can be deleted, not only the public areas shown. |
| store | Fetches its catalogue over plain HTTP from lotgd.net, runs `unserialize()` on it and prints the item HTML raw. |
| smallcaptcha_111 | The answer is not kept on the server; the check only compares two posted fields, so a bot can always pass. |
| Anglernpc (NB-Core snapshot) | Puts the viewing player's name and weapon into its comment SQL inside double quotes, unescaped: injectable wherever players can set a custom weapon name. |

Staff-only code execution: buffmanage, inventory and race_creator `eval()` values that staff with Edit Users can set; questbasics (`lib/quests.php`) `eval()`s a quest's `reward_code` setting when a quest ends (no module in the pack sets one); newday_sql runs PHP and SQL stored in module settings; translationwizard runs SQL files downloaded from a translation server, checking only that the first line says "Verified".

## 4. Economy exploits (unlimited gold, gems, points or stats)

Negative or fractional amounts typed into forms: bazaar, hiddenchest, den, darkden, moneyvault, qpconversion, SeaendithasSmithe, statuegallery, vessaclan, vessa, vypera, derek, dragoneggs, elis_fightspec, housebedroomvault, clantrees (original set).

Prices taken from hidden form fields: additionalrooms, basicitemshop, parkprizes, giftshoppe (original set).

Unchecked or broken sales and rewards: magicarena (sell items you don't own), jewmod (unlimited item copies), storage (duplicates items), petshop (sell pays twice), mysterygems (everything free), cirrhosis, revive and scrollofescape (free), ornament and turkey (pay 300–500x the fee), tell and mysticsea (multiply carried gold), trading (gem arbitrage), cookiejar, pitofdoom and wellenutorf (real donation points from free events), specialtypaladin (repeatable 100-point refund), samurai (free level), temporal (free resurrection), torshop (unlimited forest fights), townfinance (leader can drain the treasury), jailbreak (jailed players drain everyone's bank gold daily).

From the 1.x_modules archive: xmasshoppe (prices from hidden fields, zero or negative pays you; recipient and note also go into SQL unescaped), assassins (posted `acctid|gold|gems` trusted, so a bounty can cost nothing or pay out), kg_reset (saves any posted bloodline allocation without the confirm page's checks), training_bleach (saves any posted specialty), waffenvonyueki (charges 1 gold per weapon), treasure (keys never used up), trickortreathh and wc_trickortreat (no daily limit), snowball (daily limit never counts; unlimited system mail), clanmail (gold not re-checked), santaneji (large one-time gifts), specialtysystem_kekkei_genkai_rinnegan (summon gets 65x the player's HP).

From the other lotgd-archivist repos: eq (negative stone prices move gold between characters), item_bottle_water (skips the nav check and never checks for a bottle: unlimited stamina), grand_exchange (the buyer pays even when the item cannot be added), lodgetattoos (Purple Dragon gold bonus is +95% instead of +5%).

From NB-Core/modules: tims (a typo makes the Double Double free and turns off the gold check, so gold can go negative), lunarnewyear (100–2,500 free gold every new day during the festival), halloweenghosts (the event never marks itself as seen, so its buff can be farmed), alldp (accepts negative amounts, which take donation points from every player; megauser only).

Permanent stat gains from repeatable events: geheimgang, henkerstube, stadttor, burg/castle, rainbowquest, garrisons, forestcorpse.

## 5. Install, uninstall or new-day code that damages other players' data

| Module | Problem |
|---|---|
| ahg | Installer replaces core `lib/experience.php` with a file that is not in the download, breaking the game. |
| Many specialty modules (specialtycharms, specialtymagician, specialtydraconicmagic, specialtytelekinesis, specialtyvengeance, specialtyquidditch, blackknight, canadianinja, geek, greyknight and others) | Install converts every account with specialty `1` or `2` to their own code; uninstall clears another specialty's code (e.g. Mystical Powers, Dark Arts, Tactics), wiping those players. Several modules share the same specialty code. |
| raceformorianmonk | Uninstall strips the race from every Felyne player. |
| racerobot | Install wipes every player's specialty once. |
| racelycan, raceraver | Every player on the server loses alignment each new day. |
| raceselkie | Marks every Selkie as married to account 1 each new day. |
| lodgegems, lodgegold, race_prerequisites | Each purchase wipes the player's Lodge purchase record (`donationconfig`). |
| supriv | Resets the bladder and odor prefs for every player each new day. |
| delallcomments | Deletes all commentary in one click with no confirmation. |
| dagnpc, violetnpc, villageevents | Create real, loginable NPC accounts with high stats. |
| advertisingtracker | Archives password hashes, emails and IPs into its own table. |
| dppaypal | PayPal recipient and notify URL are hard-coded to the original developers. |
| specialtygeneric, specialtyMedNinjutsu, specialtyGenjutsu, specialtyNinjutsu, specialtyTaijutsu (1.x_modules archive) | Same specialty-code problems: they reuse core codes (`DA`, `MP`, `TS`), and install or uninstall rewrites or clears other specialties' players. specialtyTaijutsu's install would drop the `thievery` column. |
| zombie | The automatic cure at new day also takes 3000 gold and 3 gems, so infected players go negative. |
| npcchat | Uninstall deletes all NPC chat rows from commentary. |
| Anglernpc (NB-Core snapshot) | Creates a real account that always shows as online, deletes that account's mail, and posts insults naming real players in village chat. Until `howmuch` is set it posts on most village page views. |
| mass_commentary_post (NB-Core snapshot) | Posts one message into every commentary section ever used, with no confirmation (admin only). |
| coinPouch (lotbd-modules) | Cuts every player's carried gold down to the pouch size (100 by default) on every page view. |
| callneji, serverdisclaimer, google_analytics | Hard-coded to Shinobi Legends: callneji's staff mail goes to the original author's address by default, serverdisclaimer contains the original owner's postal address, google_analytics has its tracker ID. Change them before use. |

## 6. Modules that break the whole site on current PHP

These hook every page, so one active module stops the game on PHP 7 or 8: holiday_allcaps, holiday_thanksgiving and holiday_troll (`split()`/`eregi`), lotgdutil (`mysql_*` in an every-page hook; its helper files were never published), warplains (ends nearly every page early). From the 1.x_modules archive: invitationzones and mailarchive both declare `mailarchive_uninstall()`, so with both present any page that loads the two (the module manager, for one) stops with a fatal error; commentary_download loads `fpdf/fpdf.php` (not included) on every page with a comment box; sutitles does not parse (an unclosed brace); uninstalling the Kekkei Genkai specialtysystem add-ons is fatal (misnamed uninstall functions). From the other lotgd-archivist repos: TemplateModule, chatcolor, mcmacs and questing do not parse, and uninstalling specialtysystem_air can stop with "cannot redeclare `specialtysystem_uninstall`". Many more fail only in their own pages; each module page lists its PHP 7/8 problems (`mysql_*`, `split()`, `each()`, bare-word array keys, short `<?` tags, `TYPE=MyISAM`).

## Files left out of the import

`racecentaur`'s download contained an unrelated text file with an old DragonPrime FTP login. It was not added to this repo.

`copy_testserver` (1.x_modules archive) had a MySQL root password in a commented-out line. The value was replaced with `REMOVED`; the rest of the file is as published.
