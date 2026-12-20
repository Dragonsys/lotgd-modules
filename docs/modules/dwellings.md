# Dwellings Core

`classic-lotgd/dwellings.php` · **Category:** Dwellings · **Version:** 20071026 · **Author:** Sixf00t4, Christian Rutsch, Chris Vorndran, Talisman, Oliver Brendel
**Requires:** cityprefs 20051110
**Source:** Dwellings__dwellings0.zip from dragonprime-reborn.ca

## Summary
The framework for player housing. Players buy, build, name and manage dwellings outside each village, share them with key holders, store gold and gems in coffers, and can log out inside to sleep there. The actual dwelling types (shacks, castles, inns, etc.) come from separate type modules such as `dwshacks` and `dwcastles`.

## Resurrection compatibility
**Needs changes to the game core.** It requires `cityprefs`, which needs the Cities module, and Resurrection does not include Cities. It stays Not Started until the game supports it, and so do the modules that need it.

## What it does
- **Village nav** (gate section, text from `villagenav`, default "Local Dwellings") leads to the hamlet for the current village. It lists the player's own dwellings and those they hold keys to, offers the Hamlet Registry and "Dwellings for Sale", and lets each installed type module add an "Establish a …" link (via the `dwellings` hook) if the city's limits allow.
- **Buying** (status 2 "Financing"): the player pays the type's gold/gem cost (plus any extra costs from add-on modules such as `dwcostwood`) in one or several instalments through a form. When fully paid the dwelling moves to construction (status 3).
- **Building**: the player spends forest fights (the type's `turncost`) over one or more visits. When done the dwelling becomes "Occupied" (status 1) and its coffers are reset to 0.
- **Inside a dwelling**: name and private description, a commentary area (section `dwellings-<id>`, talk line configurable), sleepers list, "Go to Sleep (Log Out)" if the type allows owner/other sleeping (limited to the type's `maxsleep`), coffers, key return for guests, and Dwelling Management for the owner. Other modules add items via `dwellings-inside`.
- **Coffers**: shared gold/gem storage with per-day deposit/withdraw counts (`maxcofferdeps`/`maxcofferwiths`), per-transaction limits from the type (gold limit × player level), per-dwelling maximums and global maximums per owner. Every transaction is logged as a comment in section `coffers-<id>`.
- **Management** (owner): key management (give keys by name search, take keys back, up to the type's `maxkeys`), kick out sleepers (they are mailed and moved back to their village), rename the dwelling and change descriptions/talk line for the configured gold/gem costs, and sell the dwelling back to the system for `valueper`% (default 95) of its value (plus coffers if `addcof`) once the player is at least level `levelsell` (default 10).
- **Demolish**: unfinished dwellings can be demolished for `demoper`% (default 45) of what was paid.
- **Dwellings for Sale**: abandoned (4) and sold (5) dwellings in the current village can be bought for `abnperc`% (default 105) of their value (plus coffers if `addcof`).
- **Registry**: a sortable, paged list of all dwellings, also linked from the Hall of Fame.
- **Deleted characters**: depending on `delete`, their dwellings are deleted, abandoned, given to the last key holder, or given to the spouse, with `delete2` as fallback.

## Settings
| Setting | Description | Default |
|---|---|---|
| listnum | Results per page on the list | 50 |
| namegemcost | Gems to change the name | 2 |
| namegoldcost | Gold to change the name | 250 |
| descgemcost | Gems to change the inside description | 0 |
| descgoldcost | Gold to change the inside description | 0 |
| windgemcost | Gems to change the public description | 0 |
| windgoldcost | Gold to change the public description | 0 |
| talkl | Allow users to change the talk line | Yes |
| villagenav | Village menu entry text | Local Dwellings |
| logoutlocation | Location text for people inside a dwelling | Inside dwelling |
| ownergloballimit | Dwellings a user may own globally (0 = unlimited) | 1 |
| commwhat | Comments when a dwelling is sold: Moderate or Delete | Moderate |
| delete | When the owner is deleted: delete / abandon / give to first key owner / give to spouse | Delete |
| delete2 | Fallback if the above is not possible: delete / abandon | Delete |
| enablecof | Enable coffers | Yes |
| maxcofferwiths | Max coffer withdrawals per user per day | 3 |
| maxcofferdeps | Max coffer deposits per user per day | 3 |
| maxcoffergold | Max global gold in an owner's dwellings (0 = no limit) | 100000 |
| maxcoffergems | Max global gems in an owner's dwellings (0 = no limit) | 50 |
| abnperc | Percent of value the system resells dwellings for | 105 |
| valueper | Percent of total cost the system buys dwellings back for | 95 |
| demoper | Percent refunded on demolition | 45 |
| addcof | Add coffers to the sell price | Yes |
| dumpcof | Empty coffers when a dwelling is sold | No |
| zerocof | Empty coffers when a dwelling is abandoned | No |
| lvlbuy | Allow buying previously owned dwellings without the DK requirement | No |
| levelsell | Level needed to sell/demolish | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| location_saver | City the person was last in (view only) | – |
| dwelling_saver | Dwelling ID the player last slept in | 0 |
| cofferwiths | Coffer withdrawals today | 0 |
| cofferdeps | Coffer deposits today | 0 |

Object prefs for dwellings (`prefs-dwellings`): `buildturns` (turns spent building, 0), `dwidtalkline` (talk line, "says"). City prefs (`prefs-city`): `allcitylimit` (total dwellings allowed in the city, 0 = unlimited), `ownercitylimit` (per user in the city, 1).

## Hooks
- `village` – hamlet nav; clears `dwelling_saver`.
- `newday` – resets coffer counters.
- `footer-hof` – "Dwellings Registry" link.
- `delete_character` – applies the `delete`/`delete2` policy and wipes the player's keys.
- `changesetting` – follows village renames and `logoutlocation` changes.
- `player-login` – clears the sleepers cache of the dwelling the player wakes up in.

The module also provides many hooks for add-ons: `dwellings`, `dwellings-inside`, `dwellings-manage`, `dwellings-management`, `dwellings-list-type`, `dwellings-list-interact`, `dwellings-status`, `dwellings-owned`, `dwellings-buy-valuecheck`, `dwellings-buy-setup`, `dwellings-pay-costs`, `dwellings-pay-input`, `dwellings-build-*`, `dwellings-forsale-*`, `dwellings-addsleepers`, `dwellings-maxkeys`, `dwellings-coffers`, `dwellings-sold`.

## Database & files
- Creates tables `dwellings`, `dwellingkeys` and `dwellingtypes`; uninstall drops them and deletes the module's objprefs, userprefs and `dwellings-%`/`coffers-%` comments.
- Writes to `moderatedcomments` when a dwelling is sold with `commwhat` = Moderate.
- Code split into `modules/dwellings/install.php`, `lib.php`, `func.php` (`get_typeid()`), `dohook/` and `run/case_<op>.php`. Sort arrow images are used directly from `modules/dwellings/images/`. The archive's nested `modules/dwellings/dwellings/` and `modules/dwellings/dwellingseditor/` folders are leftover copies and are not loaded.

## Notes
- **Security:** renaming (`run/case_manage-names.php`) writes the POSTed `newname` into SQL unescaped (`SET $change = '$newname'`), so a dwelling owner can inject SQL on PHP 5.4+. The talk line is stored without length checks; names and descriptions only have client-side `maxlength`.
- `run/case_forsale.php`, `run/case_logout.php` and `run/case_manage-names.php` start with the short open tag `<?`; on servers with `short_open_tag` off those pages print their source instead of running.
- In `dohook/delete_character.php` the "give to first key holder" query is missing a closing quote after the dwelling id, so with `delete` = 2 deleting a character dies with an SQL error.
- The run files are stored with old Mac (CR-only) line endings.
- Many SQL statements use `httpget('dwid')` unquoted and the player's location string unescaped; these rely on forced navigation and admin-set village names.
- Buying checks `get_module_objpref("dwelling", …)` (singular) for build turns, which is always 0, so every newly paid dwelling goes to construction.
- Name, ownership and sale actions rely on the nav flow rather than re-checking that the player owns the dwelling.
