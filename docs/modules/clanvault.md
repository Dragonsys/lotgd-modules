# Clan Vault for gems and gold

`classic-lotgd/clanvault.php` · **Category:** Clan · **Version:** 1.99 · **Author:** Damien and CortalUX; with modifications by Lonnyl and RPGSL
**Requires:** None
**Source:** Clans__clanvault.zip from dragonprime-reborn.ca

## Summary
A shared clan treasury for gold and gems. Members donate, officers and leaders hand out "stipends", leaders can withdraw within daily limits, and the vault is taxed when a member kills the dragon. The bundled readme itself warns the module is buggy; the request feature does not work in this copy (see Notes).

## What it does
- **Clan hall**: "Clan Vault" for members (not applicants) who joined at least `vaulttime` hours ago (default 24).
- **Capacity**: `maxgoldinvault` gold and `maxgemsinvault` gems, optionally raised per member (`vaultpermembergold`/`vaultpermembergems`) once the clan's lowest recorded member count reaches `minmembersgold`/`minmembersgems`. "Smart Vault" (`smartid`/`smartip`) tries to exclude alts by unique id / IP when counting members.
- **Everyone (after `donatetime` hours)**: Donate gold or gems (0 = all on hand); leaders get a mail if they have notifications on.
- **Officers and leaders** (after the relevant waiting times):
  - Deposit (same as donate, without the mail).
  - Withdraw (only if `allowwithdraw` is on and the player is at least `leaderwithdrawlevel`): up to `goldperlevel` x level gold and `gemsperlevel` x level gems per day, and at most `leaderlimitgold`/`leaderlimitgems` per day.
  - Stipend: give gold or gems from the vault to another member, up to `stipendgoldlevel` x the receiver's level gold or `stipendgemlevel` x level gems; each officer has `maxstipends` per day and each member can receive `maxreceive` per day. Gold can go to the bank (`goldtransfer`). The receiver and other officers get mails.
  - Toggle mail notifications.
- **Requests**: members are meant to be able to request gold/gems (up to the stipend limits, `maxrequests` per day, 10 queue slots per clan) and officers to accept or deny them. In this copy that file has a syntax error, so it does not work.
- **Dragon kill tax** (`dktax`): when a member kills the dragon, the vault loses 1/members of its gold and gems (or `oneplayertax`% if the clan has one member). Leaders are mailed; with `taxannouncement` a line is posted in the clan hall.
- **New day**: stipend/request counters and withdrawal totals reset either on the server's run-once new day or per player, depending on `stipendrunonce`, `resetlimitrunonce`, `resetreceiverunonce`.
- On update it migrates old objprefs stored under objtype `clan` to `clans`.

## Settings
| Setting | Description | Default |
|---|---|---|
| allowgoldinvault | The Vault can store gold | 1 |
| allowgemsinvault | The Vault can store gems | 1 |
| maxgoldinvault | Max gold in the vault | 20000 |
| maxgemsinvault | Max gems in the vault | 100 |
| vaulttime | Hours as member before vault is accessible | 24 |
| vaultbonusgold | Enable vault size increase for gold | 1 |
| minmembersgold | Minimum members for gold size increase | 10 |
| vaultpermembergold | Extra gold capacity per member | 500 |
| vaultbonusgems | Enable vault size increase for gems | 1 |
| minmembersgems | Minimum members for gem size increase | 10 |
| vaultpermembergems | Extra gem capacity per member | 1 |
| smartid | Smart Vault: check matching IDs | 1 |
| smartip | Smart Vault: check similar IPs | 1 |
| maxstipends | Max stipends per player per day (0 disables) | 5 |
| maxrequests | Max requests per player per day | 5 |
| resetreceiverunonce | Reset stipends received only on server new days | 1 |
| maxreceive | Max stipends a character may receive per day | 5 |
| requesttime | Hours as member before requests | 24 |
| goldtransfer | Gold stipends/requests go to the bank | 0 |
| stipendtime | Hours as member before giving stipends | 24 |
| stipendtimemember | Hours as member before receiving stipends | 24 |
| stipendgoldlevel | Max gold per stipend/request per receiver level | 500 |
| stipendgemlevel | Max gems per stipend/request per receiver level (0.5–10) | 0.5 |
| stipendrunonce | Reset sent stipends/requests only on server new days | 1 |
| allowwithdraw | Allow leaders to withdraw funds | 0 |
| withdrawtime | Hours as member before withdrawals | 24 |
| leaderwithdrawlevel | Level required to withdraw (1–15) | 10 |
| goldperlevel | Gold per level that can be withdrawn | 2000 |
| gemsperlevel | Gems per level that can be withdrawn | 3 |
| resetlimitrunonce | Reset withdrawal totals on server new days | 1 |
| leaderlimitgold | Max gold withdrawn per day | 30000 |
| leaderlimitgems | Max gems withdrawn per day | 45 |
| deposittime | Hours as member before deposits | 24 |
| donatetime | Hours as member before donations | 24 |
| dktax | Tax clan if player kills the dragon | 1 |
| oneplayertax | Dragon kill tax % if only one member | 90 |
| taxannouncement | Tax announcement in the clan hall | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasrequested | Has player requested gold/gems | 0 |
| stipends | How many stipends left | 5 |
| requests | How many requests left | 5 |
| showNot | Show notification mails | 1 |
| withdrawgoldtoday | Gold withdrawn today | 0 |
| withdrawgemstoday | Gems withdrawn today | 0 |
| stipendreceive | Stipends received | 0 |

Clan objprefs: `vaultgold`, `vaultgems`, `request1`–`request10` (queue slots, "empty" when free), `memberlow` (lowest member count seen, 99999).

## Hooks
- `footer-clan`: "Clan Vault" nav.
- `newday-runonce`: server-wide counter resets via SQL on `module_userprefs`.
- `newday`: per-player counter resets.
- `dragonkill`: vault tax.

## Database & files
No tables; clan objprefs and module prefs, plus direct `UPDATE accounts` for stipends. Code is split into `modules/clanvault/clanvault_*.php`; `clanvault_damnbloat.php` is a shared preamble that computes capacity and loads vault totals. Readme in `modules/clanvault/readme.txt`; a duplicate copy of the files is in `modules/clanvault/clanvault/`.

## Notes
- **Security:** the stipend action takes the receiver `id` and `amount` from POST (hidden field and text box) and puts both unquoted into `UPDATE accounts SET gold=gold+$amount WHERE acctid=$id`. An officer can send vault funds to any account (including their own, or one outside the clan), and both fields are SQL injection points (a string like `1,...` passes the loose numeric checks on PHP 7).
- `clanvault_run_request.php` does not parse (stray `break;`/`case "displayrequests":` at file level; `php -l` reports a syntax error), so Request and Display Requests crash. `op=displayrequests` is also not routed in `clanvault_run.php`.
- Withdrawing with amount 0 ("all") does not add to `withdrawgoldtoday`, bypassing the daily gold limit (still capped by level). The gem limit check compares against `withdrawgoldtoday`.
- The "Cancel all of your Requests" nav never appears (`$temp` is never filled in `clanvault_run_enter.php`).
- Deposit/withdraw amounts are not cast to integers; fractions are accepted.
- The withdraw and stipend pages do not check rank again; they trust that the nav is only shown to officers.
