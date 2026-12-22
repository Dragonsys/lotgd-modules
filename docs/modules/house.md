# House System

`classic-lotgd/house.php` · **Category:** House System · **Version:** 2.0 · **Author:** Kujaku - Chris Vorndran; updates by Kevin Hatfield/Arune & Lonny Luberts
**Requires:** None
**Source:** house.zip from dragonprime-reborn.ca

## Summary
A player housing system: players build a house in a village, extend it, store gold and gems in a chest, give keys to friends, chat inside and log out ("sleep") there. It is the base module for the "house pack" add-ons (bathroom, bedroom vault, kitchen, lounge/keys, rooms, cellar) and Home Potions.

## Resurrection compatibility
**Not planned for conversion.** Would need a full rewrite: form values go straight into SQL in three places, it uses PHP functions removed in PHP 7 (`mysql_*`, `ereg_replace`), and it creates MyISAM tables. The best ideas from it and its add-ons are kept for Dwellings ([#277](https://github.com/Dragonsys/lotgd-modules/issues/277)).

## What it does
- **Village nav** "<village> Estates" (gate nav section) opens the residential area of the current village.
- **Residential area:** a paged list (`housesperpage`) of every house in this village with name, owner, location and size ("In Construction" while unpaid). Once per day (pref `praise`) an owner visiting their own village's area gets a random appraisal event (if `appon`):
  1. An architect gives `goldrec` × size gold if the house is at max size − 1 or bigger, otherwise takes that much gold.
  2. Vandals TP the house: lose `tpturn` forest fights.
  3. Pigeons: lose `pidgeon` HP; can kill the player (news item).
  4. Mystery vial: gain `mystery` forest fights.
  5. Old Baba: gain `hpgain` HP.
- "Other Houses" navs list houses in this village the player has a key for.
- **Building:** requires `mindks` dragon kills and `doncost` donation points. The player names the house (in the current village), then pays `goldcosts` gold and `gemcosts` gems in any number of instalments via a form. When fully paid the house has size 1 and a news item is posted.
- **Inside a house:** welcome text, game clock and time to new day, chest contents, a commentary area (`House - <id>`) and a flatmate list.
  - **Sleep (Logout)** (if `sleepon`; owner only if `slmas`): logs the player out with location "Estate Housing"; on next login they wake up in the house.
  - Owner only: **Extend** (pay `goldcosts`×`multiplicator` gold and `gemcosts`×`multiplicator` gems per size step, up to `maxsize`; each step also adds a key), **Estate Description**, **Rename** (`renamecostsgold` gold + `renamecostsgems` gems), **Give Key** (search player, they get a system mail), **Withdraw Key**, **Purchase More Keys** (`goldkeycost` gold + `gemkeycost` gems, up to `maxkeys`).
  - **Chest** (owner and key holders): withdraw gold up to level × `goldperlevel` per transaction, `goldwith` times a day; deposit up to level × `dgoldperlevel`, chest capped at `treasuresize`. Gems likewise (`enablegems`, `maxgems`, `gemperlevel`, `dgemperlevel`, `gemwith`). The owner gets a system mail when someone else moves gold or gems.
- **Selling:** returns half the base cost plus the full extension costs; the chest contents, keys and house commentary are deleted.
- On dragon kill the chest(s) can be emptied (`resettreasure`, `resetgems`). New day resets withdrawal counters and `praise`.
- If donation points are required, the Lodge's points description mentions it.

## Settings
| Setting | Description | Default |
|---|---|---|
| sleepon | Sleeping in the estate is on | 1 |
| slmas | Sleeping only for the owner | 0 |
| goldcosts | Base gold cost of a house | 20000 |
| gemcosts | Base gem cost of a house | 30 |
| multiplicator | Multiplier for extension costs | 0.2 |
| mindks | Minimum dragon kills to build | 0 |
| renamecostsgold | Gold to rename | 1000 |
| renamecostsgems | Gems to rename | 1 |
| housesperpage | Houses per page in the residential list (5–50) | 10 |
| doncost | Donation points needed before houses are available | 0 |
| enabletreasure | Enable gold storage | 1 |
| treasuresize | Max gold in the chest | 35000 |
| resettreasure | Reset gold chest after DK | 0 |
| goldperlevel | Level multiplier for max gold withdrawal | 25 |
| dgoldperlevel | Level multiplier for max gold deposit | 25 |
| goldwith | Gold withdrawals per day | 5 |
| enablegems | Enable gem storage | 0 |
| maxgems | Max gems in the chest | 50 |
| resetgems | Reset gem chest after DK | 0 |
| gemperlevel | Level multiplier for max gem withdrawal | 1 |
| dgemperlevel | Level multiplier for max gem deposit | 1 |
| gemwith | Gem withdrawals per day | 5 |
| enablekeys | Keys enabled (shows flatmate list) | 1 |
| maxkeys | Maximum number of keys | 8 |
| goldkeycost | Gold per key | 5000 |
| gemkeycost | Gems per key | 5 |
| maxsize | Maximum house size | 10 |
| appon | Appraisal events on | 1 |
| pidgeon | Pigeon damage (1–25) | 5 |
| goldrec | Gold per house size the architect gives/takes | 100 |
| tpturn | Turns lost to TP cleanup (1–10) | 2 |
| mystery | Turns from the mystery vial (1–10) | 2 |
| hpgain | HP from Old Baba (1–25) | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| name | House name | empty |
| welcometitle | Welcome text / estate description | empty |
| village | Village of the house | empty |
| praise | Appraisal event had today | 0 |
| location_saver | Location before sleeping (view only) | – |
| treasure / gemtreasure | Old per-player chest fields (the code uses the object prefs below) | 0 |
| golddone / gemdone | Withdrawals made today | 0 |
| goldpaid / gemspaid | Paid so far toward building/extension | 0 |
| housesize | House size (0 = none or unfinished) | 0 |
| keyamnt | Keys bought | 0 |
| keysgiven | Keys given out | 0 |

Object prefs (`prefs-house`, object type `house`, id = owner acctid): `treasure` (gold in chest), `gemtreasure` (gems in chest).

## Hooks
- `village` – estates nav.
- `dragonkilltext` – optional chest reset.
- `newday` – resets withdrawal counters and appraisal flag.
- `pointsdesc` – Lodge description when `doncost` > 0.

Hooks it provides: `housenavs` (residential navs) and `houseroomshook` (after the page body), used by the house add-on modules.

## Database & files
- Creates table `housekeys` (ownerid, houseid, housename, location); dropped on uninstall. House id is the owner's account id.
- Reads `module_userprefs` directly to list houses, deletes `commentary` for the house on sale.
- Code in `modules/lib/house.php` (page logic, included by `house_run`) and `modules/lib/house_func.php` (appraisal, house, build and sell functions).

## Notes
- **SQL injection (POST):** Rename puts the posted `name` straight into `UPDATE housekeys SET housename='$name'`; Withdraw Key puts posted `acc` unquoted into `DELETE ... WHERE ownerid=$acc`; Give Key puts posted `to` into an INSERT/SELECT unescaped. All exploitable on PHP 5.4+.
- The daily withdrawal limit is checked only when the form is shown, not when it is submitted, so re-posting the withdraw form bypasses `goldwith`/`gemwith`. The gem form also checks core `transferredtoday` instead of `gemdone`.
- The key purchase "mid" page refers to settings `keyspersize` and `mxkop` that do not exist; the "done" step does not re-check gold/gems.
- Uses `mysql_num_rows`, `mysql_fetch_row/array` and `ereg_replace` (removed in PHP 7), and `CREATE TABLE ... TYPE=MYISAM` (fails on MySQL 5.5+).
- `page_header` is called several times per page; harmless but redundant.
- Flatmate SQL is built by string concatenation and breaks if a house has no key rows.
