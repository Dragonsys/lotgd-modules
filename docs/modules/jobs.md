# Jobs

`classic-lotgd/jobs.php` · **Category:** PQcomp · **Version:** 20050530b · **Author:** Lonny Luberts, contributions by Hex, tweak by DaveS
**Requires:** None
**Source:** jobs.zip from dragonprime-reborn.ca

## Summary
A job system: players apply for work at five village workplaces (farm, mill, textile mill, brewery, foundry), staff approve applications, and employees trade forest turns for gold and job experience. The shifts they work stock an "Industrial Market" that sells food buffs, ale and high-end weapons and armor.

## What it does
- **Village navs** (market section, each in its own configurable village): Farm, Mill, Textile Mill, Brewery, Foundry, Job Services, Industrial Market.
- **Applying**: at a workplace or at Job Services, the player fills in a short form (employed? wanted for crimes? reason). This sets `jobapp` and sends a system mail to every user whose `email` pref is on. Job Services shows the jobs the player qualifies for by job experience: farm (any), mill >249, textile >750, brewery >1500, foundry >2500. Management jobs (6–10, one per workplace) need >4500, >7500, >10000, >15000, >20000.
- **Approval**: users with the `super` pref get "Process Job Applications (n)" in the Grotto. They can approve (the player gets a mail, a news line and the job) or deny with a reason mail. Approving a management job is refused if someone already holds it.
- **Working**: once per game day (`jobworked`), an employee enters 1–5 shifts (one forest turn each). Pay = first-shift pay, with each further shift worth `<x>incpay`% more than the previous one (farm 50 gold rising 30% per shift by default, up to foundry 230 gold rising 14%). Managers get +70 gold per shift and extra job experience. Job experience grows by a random amount per shift, more at higher workplaces. Drunk players (drinks module `drunkeness` > 65) are sent home with -3 experience; over 32 they may "slack off" (-1 job exp). Each shift also adds to the workplace's shift pool. Optional integration: `odor` and `usechow` (hunger).
- **Firing**: missing work too long (farm 10 days, mill 7 days) fires the player and changes job experience (see Notes).
- **Industrial Market**: when the market is visited, the shift pools are converted into stock: farm 10 shifts per milk/eggs/pork/beef/chicken, mill 15 per bread, textile 20/25 per cloth/leather, brewery 30 per ale, foundry 60–70 per weapon or armor. Goods:
  - Milk 50 gold (Calcium Boost buff, def ×1.25, 10 rounds), eggs/pork/beef/chicken/bread with similar buffs.
  - Cloth/leather for `clothprice`/`leatherprice` gems, stored in the `trading` module's inventory.
  - Ale 300 gold (drinks module drunkenness +33, HP or turn bonus, Buzz buff).
  - Foundry gear for 14000–18000 gold: armor of defense 16/17/18 and weapons of attack 16/17/18, replacing the current item.
- Daily: `jobworked` resets on new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| clothprice | Selling price for cloth (gems) | 3 |
| leatherprice | Selling price for leather (gems) | 4 |
| farmloc, millloc, textileloc, breweryloc, foundryloc, jobserviceloc, marketloc | Village each place appears in | game's village name |
| farm, mill, textile, brewery, foundry | Unused shifts at each workplace | 0 |
| farmpay1 / millpay1 / textpay1 / brewpay1 / founpay1 | Pay for the first shift | 50 / 80 / 120 / 170 / 230 |
| farmincpay / millincpay / textincpay / brewincpay / founincpay | Percent pay increase per extra shift | 30 / 26 / 22 / 18 / 14 |
| milk, egg, pork, beef, chicken, bread, cloth, leather, ale | Market stock | 0 |
| breastplate, longsword, chainmail, duallongsword, fullarmor, duallongsworddaggers | Market stock | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| super | Admin/Moderator job application processing | 0 |
| email | Send mail on new applications | 0 |
| reason | Application text | (empty) |
| lastworked | Date last worked | (none) |
| job | Job (1–5 workplaces, 6–10 management) | 0 |
| jobexp | Job experience | 0 |
| jobapp | Pending job application (job number) | 0 |
| jobworked | Worked today | 0 |

## Hooks
- `village` – the seven navs.
- `newday` – resets `jobworked`.
- `superuser` – application processing nav for `super` users.

## Database & files
No tables; all data in module prefs/settings. Code split into `modules/lib/jobsfarm.php`, `jobsmill.php`, `jobstextile.php`, `jobsbrewery.php`, `jobsfoundry.php`, `jobsjobservice.php`, `jobsmarket.php` and `jobssuper.php` (included by `place=`). Uses prefs of the `drinks`, `trading`, `odor`, `usechow` and `bladder` modules if present.

## Notes
- **Security:** the application "reason" (free text from a POST field) is printed on the staff processing page with HTML enabled (`output(..., true)`), so a player can inject HTML/script that runs for the admin (stored XSS).
- Shift count comes straight from `$_POST['shifts']`. Values 1–5 are checked, but a fraction such as 2.5 passes and gives no pay while still taking turns.
- Firing checks in the textile mill, brewery and foundry test `job == 2` (the mill) instead of their own job. Their own workers are never fired, and a mill worker who visits them is fired with job experience *set* to 500/1000/1800. The mill sets it to 200 and the farm subtracts 15.
- The management "already filled" check at Job Services counts every module pref anywhere whose value is 6 (`WHERE value = 6`), so it almost always says filled.
- The "Top Employee" buff after working never triggers: the query selects only `value` but then reads `$row['userid']`.
- Market: stock key `eggs` is used but the declared setting is `egg`. Bread is listed at 100 gold but charges 75. Cloth/leather navs check for 3/4 gems regardless of the price settings. The long sword sets `weaponvalue` 17 instead of 14000. Buying gear does not check `weapondmg`/`armordef` level restrictions.
- Uses raw `$_POST` instead of `httppost`. Uninstall prints "Installing Jobs Module".
