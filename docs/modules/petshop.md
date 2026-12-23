# Pet Shop

`classic-lotgd/petshop.php` · **Category:** Pets · **Version:** 3.81 · **Author:** Eth
**Requires:** None
**Source:** petshop Folder.zip from dragonprime-reborn.ca

## Summary
A village pet shop: players buy one pet (common or exotic), name it, pay daily upkeep, and get flavour text around the game; some pets can attack in battle and some give charm. Pets can be gifted to other players. It has a SQL injection in the gift search, a double payout on selling, and an install statement that fails on current MySQL.

## Resurrection compatibility
**Not planned for conversion.** A pet shop with daily upkeep, gifts and pets in battle is a lot to keep running for the little play it adds, so I'm not carrying it forward.

## What it does
- **Village nav** (market section) in `petshoploc`.
- **Shop**: list Common or Exotic pets the player qualifies for (by `petdk` dragon kills) with gold/gem prices and descriptions; view details; buy (choose gender and name); rename; sell back for half price.
- **Gifts** (if `givegift`): buy a pet for another player who has no pet and meets its DK requirement; the recipient gets a mail and can accept (name it) or reject it at the shop.
- **Upkeep** at each new day: `upkeepgold` from gold on hand, else from the bank. The first time the player cannot pay, the pet is "neglected"; the second time it runs away (news).
- **Charm**: the pet's `petcharm` is added once when bought or accepted.
- **Battle**: pets with `petattack` either attack automatically in forest/dragon fights (a minion buff dealing `mindamage`-`maxdamage`; one pet turn is used each time the core `battle` hook fires) or appear as a "Command Pet to Attack" specialty (manual, one use per command). `petturns` refills from the pet definition each new day.
- **Flavour**: random lines in the village, forest, gardens, inn and battle; pet info and mood in the character stats; pet in bio.
- **Inn**: one of the random lines gives +1 charm with 1-in-4 chance.
- **Dragon kill**: if `dklose`, 1-in-3 chance the pet leaves.
- **Grotto** "Pet Editor" (`SU_EDIT_MOUNTS`): add, edit, view and delete pets, including custom new-day/village/garden/battle messages and attack stats. Category 2 "Special" pets are never listed in the shop.

## Settings
| Setting | Description | Default |
|---|---|---|
| petshopname | Shop name | Ye Olde Pet Shoppe |
| petshoploc | Shop location | capital |
| givegift | Allow buying pets as gifts | 1 |
| dklose | Chance to lose the pet after a DK | 0 |
| battlelose | Chance the pet dies after a lost battle | 0 |
| petdiechance | 1-in-x chance for the pet to die in battle | 15 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| haspet | Has a pet | 0 |
| petid | Pet type id | 0 |
| petname | Pet type | Unknown |
| petgender | Pet gender | Male |
| customname | Pet's name | Unnamed |
| petage | Unused | 0 |
| neglect | Missed upkeep once | 0 |
| petattack / attacktype / mindamage / maxdamage / petturns | Battle stats copied from the pet | 0 |
| giftedpet / giftid | Has an unclaimed gift / its pet id | 0 / 0 |

## Hooks
`biostat`, `village`, `village-desc`, `charstats`, `superuser`, `dragonkill`, `battle`, `battle-victory`, `battle-defeat`, `fightnav-specialties`, `apply-specialties`, `newday` (upkeep, turns), `changesetting`, `forest`, `gardens`, `inn-desc`. `training-victory` and `training-defeat` are registered but not handled. The module also fires its own `petshop` hook on the shop and editor pages.

## Database & files
Creates table `pets` (petid, petname, petbreed, prices, upkeep, petdk, petcharm, description and message texts, attack fields); on upgrade adds the attack columns. Dropped on uninstall. Readme: `modules/petshop/petshop Folder/readme.txt`.

## Notes
- **Security - SQL injection:** the gift search puts POST `whom` unescaped into `... LIKE '%$_POST[whom]%'`. (The condition `name OR login LIKE` is also wrong and matches oddly.)
- **Selling pays twice:** `finalsale` adds the sell price to gold and gems twice, so a pet sells for its full purchase price. Since the charm bonus is not removed on sale, players can buy and sell a charm pet repeatedly for free charm.
- **Inn charm:** the inn description runs on every inn page view, so with a pet a player can refresh for +1 charm (about 1 in 12 views).
- **Install:** `CREATE TABLE ... TYPE = InnoDB` is rejected by MySQL 5.5+ (needs `ENGINE=`), so on a fresh install the table is not created. The upgrade path uses `mysql_query()`, removed in PHP 7.
- `battle-defeat` reads `petdiechance` as a pref and an undefined `$battlelose`, so pets never die in battle regardless of the settings.
- The editor's `$breed = array(0=>Common, ...)` uses bare words (fatal on PHP 8). `if ($op="editor")` is an assignment, so the editor block runs after every shop page (harmless because it re-reads `op`).
- Editor and buy/gift-confirm steps do not check rights, the DK requirement or money again on the final page and depend on the core's navigation checks.
- The file does `require_once("common.php")` at load.
