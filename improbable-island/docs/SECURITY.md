# Improbable Island modules: security and data-damage summary

The most serious problems found while documenting the modules in `improbable-island/`. Each module's page (`docs/modules/<module>.md`) has the details under **Notes**. The code is as published; nothing has been patched. Findings were judged the same way as in the main [SECURITY.md](../../docs/SECURITY.md): links are protected by core's forced navigation, but form (POST) values are player-controlled, and so is everything in a module that sets `override_forced_nav` or `allowanonymous`.

## Exploitable without logging in

| Module | Problem |
|---|---|
| extbio | Allows anonymous access; the `char` URL value goes unescaped into `WHERE login='$char'` (SQL injection by anyone). Also uses `each()`, removed in PHP 8. |
| forumbadge | Allows anonymous access; `acctid` from the URL goes unquoted into SQL (SQL injection by anyone). The badge also shows the account's login name. |
| serverload, serverloadperpage | Allow anonymous access with no check: anyone can see server load and player activity and force a stats update. serverloadperpage stores request URLs and prints them raw (stored XSS). Both use functions removed in PHP 7. |

## Any logged-in player can inject SQL, run staff actions or plant script

| Module | Problem |
|---|---|
| staminasystem | Skips the nav check and its admin pages check no superuser flag: any player can rewrite or reset anyone's Stamina action levels and XP, or delete actions (the URL `key` also goes unescaped into a `DELETE`). Includes `run/case_$op.php` with `op` from the URL. |
| staminatest | Skips the nav check with no superuser check: any player can run a free Stamina new day at will, or install and uninstall actions for everyone. |
| scrapbots | The posted retreat percentage goes unquoted into `UPDATE scrapbots SET retreathp = $pct`: a player can rewrite any column or row, including taking other players' bots. |
| bioextension | The player's homepage URL goes into a link unescaped (the only check is that it starts with `http:`): stored XSS on bio pages. |
| commentaryicons_physdesc | Calls `getimagesize()` on the player's avatar URL on every post (the server fetches any address the player sets) and prints the URL unescaped. |
| mechanicalturk | Player-written monster descriptions are shown raw to the admin reviewing them (stored XSS). |
| hunterslodge_avatar | The upload only checks the file name ending; if `getimagesize()` fails the size counts as 0x0 and passes, so any file of 100 KB or less named `.png`/`.jpg` is saved under `images/avatars/`. |
| hunterslodge_customcolours, hunterslodge_customtitle | The posted name is echoed into a form value unescaped (self XSS); the title length limit is only enforced in the browser. |
| mountaccessories (backup copy) | Its admin editor stores buff fields that core evaluates as expressions, and its pages check no superuser flag, so any grotto user can in effect inject code. |
| creatureadmin, cityprefs (II version), iitems item editor | Staff pages that put form fields into SQL unescaped and do not re-check access themselves. |

## Economy exploits

iitems_giftstation (gifting copies the item and the sender keeps it: unlimited items), iitems_worldmapdrop (a stale drop link adds the item to the map again: item creation), iitems_mountaccessories (accessories are given without charging, and changing mounts refunds 60% of the gem cost: gem farming), iitems_hunterslodge (the referral check always passes, so each alt account earns its referrer a Supporter Point a day), wcgpoints (any number of accounts can link the same World Community Grid account and each collects the full points; with wcgpoints_supporterpoints also Supporter Points), counciloffices (parcel delivery pays once a day without going anywhere), implantlaser (uncapped laser power, with the battery cost charged only after the fight), improbablehousing_teleportbeacon (fractional gem donations give a free beacon; teleporting skips the door lock), insultschool (gold can go negative), iitems_eboy_intelligent (selling pays without confirming the item was found), ratemonster (one-time 1000 donator points for rating 100 monsters), iitems_dwelling_reconstructor (an admin item worth 100 gems and practically unlimited stamina).

## Code that damages data

| Module | Problem |
|---|---|
| badnavlog | Uninstall drops the `cityprefs` table instead of its own table, wiping all city data. |
| class_wizard | Ending a fight with spells on charges the player power × 1001 energy, which can use up the lifetime reserve in one fight. |
| medals | Awarding a medal to another player overwrites their medals with the current player's. |
| specialcomments | Each purchase overwrites the player's donation log (`donationconfig`) with a number. |
| scrapbots | Once one bot is destroyed in the new-day fights, every later bot in the list is deleted too. |
| countdown | When active, logs out every account except account 1 on every page. |
| commentaryicons_paranoia | A prank module: replaces every displayed comment with a threat to the reader. |
| improbablestuffgifting | Gifting a Small Medkit destroys it; Kitten Cards are delivered again with every later gift. |

## Modules that stop on current PHP

scrapbots and improbablehousing (`run/build.php`) have a `break` outside a loop, a compile error on PHP 7+. racegobot (nested ternary), turretdefense and worldmapchat (bare-word constants; worldmapchat on every world map page), improbablestuff (`$session[user]`), hunterslodge_permanentaccount (`join()` arguments reversed), iitems_buffs and extbio (`each()`), rail_surprise (bare constant) stop on PHP 8. counciloffices, vendingmachine, mechanicalturk, serverload and serverloadperpage use `mysql_*` or `split()`, removed in PHP 7. iitems_invshop and labs call functions that do not exist anywhere.
