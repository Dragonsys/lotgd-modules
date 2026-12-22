# Marriage

`classic-lotgd/marriage.php` · **Category:** General · **Version:** 3.2 · **Author:** CortalUX, with additions by Alva
**Requires:** None (optional: `oldchurch`, `drinks`)
**Source:** marriage.zip from dragonprime-reborn.ca

## Summary
The original CortalUX marriage system: players propose, marry, divorce and (optionally) flirt in a "Loveshack" before they may propose. Married couples get daily buffs and are listed in the gardens. It works, but it disables LotGD's forced-navigation protection and has several serious, easy-to-abuse holes (see Notes); do not run it on a public server without fixing them.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert the marriage system.

## What it does
- **Chapel** (village nav, in every village or only `chapelloc`; replaced by a "Marriage Wing" link inside the Old Church when `oc` is on). Options:
  - **Propose** (only when flirting is off) – the player must first buy a ring for `cost` gold (default 1500; 0 = free). They search for an unmarried player by name and send a proposal by system mail.
  - **View Proposals** – marry or reject anyone who proposed. Marrying sets both accounts' `marriedto`, posts news and gives a 100-round "Marriage" buff (defense x1.83). Rejecting mails the suitor, may cost them 1 charm (`flirtCharis`), posts news, and (with `counsel`) entitles the suitor to counselling. The rejecter may sell the ring back for `cost` gold or keep it.
  - **Get a Divorce!** – clears both partners' `marriedto`; with `dmoney` all gold on hand goes to the ex. Gives a 100-round "Divorce Guilt" buff (defense x0.83).
  - **Talk to Others** – a commentary area (`marriage`).
- **Loveshack** (village nav when `flirttype` is on, in all villages or only `loveloc`): bartender `bname` runs a bar with its own commentary (`loveshack`) and drinks from the `drinks` module.
  - Flirt actions are limited to `maxDayFlirt` per day: buy a drink (`prdrink` gold, +`podrink` points), roses (`prroses` gold, +`poroses`), kiss (+`pokiss`, only from the flirt list), slap (−`poslap`) and ignore (wipes flirts). Each sends a system mail to the target.
  - "Talk to the bartender" shows flirt points received and sent, and once someone has `flirtmuch` points with you a Propose link appears.
  - Flirting with anyone other than your spouse mails the spouse and counts as unfaithful (`flirtsfaith`); with `flirtCharis` it also costs 1 charm. With `flirtAutoDiv`, reaching `flirtAutoDivT` unfaithful acts forces a divorce on the next village visit.
- **Newly Weds** (gardens nav): a paged list of married players (online ones by default) with spouse names.
- **Social Counselling** (village nav after a rejection with `counsel` on): a short story ending with one random reward: 1 gem, `counsGold` x level gold, `counsExp`% more experience, `counsFor` forest fights, or a level.
- **New day**: married players get a 60-round defense x1.03 buff named after the spouse. If the spouse's account is gone or locked, `marriedto` is reset and an 80-round "Sorrow" buff (defense x1.10) is given. Flirt lists are pruned and `flirtsToday` reset.
- A FAQ popup is linked from the petition FAQ table of contents; the spouse is shown in bios and in character stats (per-player prefs).

## Settings
| Setting | Description | Default |
|---|---|---|
| dmoney | Give all money on hand to divorcee | 1 |
| sg | Allow same-gender marriage and flirting | 1 |
| oc | Hook into `oldchurch` (only if installed) | 0 |
| cost | Cost of wedding ring (0 = rings free) | 1500 |
| cansell | User can sell the ring if rejected | 1 |
| loveDrinksAdd | Status of Loveshack drinks (hidden) | 0 |
| flirttype | Must a user flirt before marriage | 0 |
| flirtCharis | Can users lose charm | 0 |
| flirtAutoDiv | Being unfaithful auto-divorces | 0 |
| flirtAutoDivT | Unfaithful acts before auto-divorce | 2 |
| flirtmuch | Flirt points needed before proposing | 30 |
| lall | Show the Loveshack in all villages | 1 |
| loveloc | Loveshack village if not in all | default village |
| bname | Bartender name | Jatti |
| gbtend | Bartender gender (0 male, 1 female) | 0 |
| maxDayFlirt | Maximum flirts per day | 10 |
| podrink | Flirt points for a drink | 2 |
| prdrink | Cost of a drink | 25 |
| poroses | Flirt points for roses | 10 |
| prroses | Cost of roses | 40 |
| poslap | Flirt points lost for a slap | 5 |
| pokiss | Flirt points for a kiss | 12 |
| chancefail | Chance a flirt fails | 10 |
| name | Name of chapel | Bluerock |
| all | Show chapel in all villages | 1 |
| chapelloc | Chapel village if not in all | default village |
| vname | Vicar name | Tanat |
| gvica | Vicar gender (0 male, 1 female) | 1 |
| counsel | Rejected users can get counselling | 1 |
| counsGems | Counselling gems (0 = never) | 1 |
| counsGold | Counselling gold, times level | 200 |
| counsExp | Counselling experience, percent of current | 10 |
| counsFor | Counselling forest fights | 2 |
| counsLvl | Counselling can grant a level | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| inShack | User is in the Loveshack (view only) | 0 |
| buyring | User has bought a ring | 0 |
| counsel | User can get counselling | 0 |
| user_bio | Show spouse in bio | 1 |
| user_stats | Show spouse under character stats | 1 |
| flirtsfaith | Times unfaithful | 0 |
| proposals | Comma-separated acctids who proposed | (empty) |
| flirtsrec | Flirts received, `acctid|points,` list | (empty) |
| flirtssen | Flirts sent, comma-separated acctids | (empty) |
| flirtsToday | Flirts today | 0 |

**prefs-drinks** (per drink, from the `drinks` module):
| Preference | Description | Default |
|---|---|---|
| drinkLove | Drink is served in the Loveshack | 1 |
| loveOnly | Drink is Loveshack only (enum 1=No, 0=Yes) | 1 |

## Hooks
- `drinks-text` – rebrands the drinks bar text as the Loveshack while the player is inside.
- `drinks-check` – limits which drinks are available inside and outside the Loveshack.
- `moderate` – adds the chapel and Loveshack commentary sections to the moderation list.
- `newday` – spouse buff or sorrow buff, flirt list cleanup, daily reset.
- `changesetting` – follows village renames for `chapelloc`; refuses `oc` if `oldchurch` is not active.
- `footer-runmodule` – adds "Marriage Wing" to the Old Church entrance when `oc` is on.
- `village` – chapel, Loveshack and counselling navs; runs the auto-divorce check.
- `footer-gardens` – "Newly Weds" link.
- `delete_character` – mails and frees the deleted player's spouse.
- `charstats` – "Married to" line.
- `faq-toc` – link to the marriage FAQ.
- `biostat` – "Spouse:" line in bios.

## Database & files
- No tables of its own; writes `accounts.marriedto`, `gold`, `charm`, and adds rows to the `drinks` table ("Love Brew", "Heart Mist") when `drinks` is installed.
- `modules/lib/marriage_func.php` – almost all page code (Loveshack, chapel, counselling, newlyweds list, FAQ, drinks install).
- `modules/marriage/readme.txt` – original readme (copy files, install, activate). `modules/marriage/marriage_func.php` and `modules/marriage/lib/marriage_func.php` are from other marriage versions and are not used by this file (the first is used by `marriage_faq`).

## Notes
- **`override_forced_nav` is on**, so every `runmodule.php?module=marriage&...` URL is accepted and all query-string values are player-controlled. The code never re-checks state, which allows:
  - `ty=sellr&i=s` – sell a ring back for `cost` gold (1500) as often as you like: unlimited gold.
  - `ty=marry&ac=<any acctid>` – marry anyone with no proposal, even someone already married (their `marriedto` is overwritten).
  - `op=counselling&ty=materi` – repeat the counselling reward endlessly, including free levels.
  - `ty=ringbuy&stage=1` – take a ring without a gold check (gold goes negative); `ty=divorce` at any time.
  - `ac` goes unescaped into quoted SQL (`... WHERE acctid='$ac'`) in marry, reject, sellr: SQL injection.
- The propose and flirt search forms put POST field `n` unescaped into `LIKE '%$n%'`: SQL injection.
- `biostat` puts `httpget('char')` unescaped into SQL (bio.php is nav-checked, so this relies on core rather than escaping).
- The flirt fail chance reads setting `fail`, but the setting is named `chancefail`, so flirts never fail.
- `install()`/`uninstall()` test `$SCRIPT_NAME` without `global`, so the Loveshack drinks are never added or removed automatically.
- Auto-divorce redirects to `op=$blah` in single quotes (literal), and mails the spouse twice instead of the player once.
- `delete_character` cleans flirt lists using the current (admin) session's prefs, not the deleted player's. Reject resets pref `ringbuy` (typo for `buyring`).
- Proposals can get duplicate entries (`$i .= get_module_pref(...)` appends the list to itself). Newly Weds search tests `$op=="search"` instead of `$ty`, so searching produces an SQL error (empty LIMIT offset).
- Not compatible with `marriagechocolates` / `marriageitems` (they need the "overhauled"/"expanded" marriage versions with a `marriage-items` hook).
