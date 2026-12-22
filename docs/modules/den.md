# Wolf Den

`classic-lotgd/den.php` · **Category:** Lodge · **Version:** 1.1 · **Author:** Lord Wolfen (J F LEIGH)
**Requires:** None
**Source:** den.zip from dragonprime-reborn.ca

## Summary
A referral and points shop linked from the village and the Hunter's Lodge: shows the player's referral link and referral rankings, a donation address, and lets players spend donation/referral points on charm, gold, gems and custom weapon/armor names. It has a serious points exploit and other problems; not recommended without fixes.

## Resurrection compatibility
**Not started.** It would need a complete rewrite, because it has a negative-number points exploit and the core has its own referral page.

## What it does
- "Wolf Den" link in every village (Blades Boulevard section) and in the Hunter's Lodge.
- **Main page:** game time, the referral award rules (from the core `refereraward`/`referminlevel` settings), the player's referral URL, their point total, and the admin's donation text, legal name and postal address from the settings.
- **Check My Referrals:** accounts the player referred, their level, and whether the award was paid.
- **See Ref Rank:** every referrer with their count and the names of all accounts they referred.
- **Spend points** (taken from the account's `donation` value):
  - Charm: `charmcost` points each (default 20), any number via a form.
  - Gold: `goldcost` points per 500 gold (default 25), any amount via a form.
  - Gems: `gemcost` points each (default 25), any number via a form.
  - Rename weapon or armor: `armcost` points (default 25), then type any name.
  - "10 inn stays" for `inncost2` points is advertised but not linked (see Notes).
  - Other Lodge offers are listed by re-running the `lodge` hook.

## Settings
| Setting | Description | Default |
|---|---|---|
| units | Points per monetary unit (text shown to players) | 5 points per Dollar |
| gemcost | Points per gem | 25 |
| goldcost | Points per 500 gold | 25 |
| armcost | Points to name weapon or armor | 25 |
| charmcost | Points per charm | 20 |
| inncost2 | Points for 10 inn stays | 100 |
| text | Donation message | (blank) |
| money | Admin legal name | (blank) |
| street | Mailing address | (blank) |
| local | City, ST ZIP | (blank) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| pointstoday | Points spent today (unused) | 0 |

## Hooks
- `village` – Wolf Den link.
- `lodge` – Wolf Den link in the Hunter's Lodge.
- `pointsdesc` – registered but not handled.

## Database & files
Reads `accounts` (referrals; the ranking query uses the unprefixed table name `accounts`). Modifies the player's `donation`, `charm`, `gold`, `gems`, `weapon`, `armor`.

## Notes
- **Exploit (serious):** the charm, gold and gem forms accept negative numbers. Entering e.g. `-100000` gold passes the "enough points" check, subtracts a negative cost (adding points) and makes gold negative; those points can then buy gems. Any player can generate unlimited points, gems and charm.
- Spending subtracts from `donation` (the lifetime points total) instead of adding to `donationspent` as the core Lodge does, which corrupts the points accounting and anything based on total donations.
- Weapon/armor renames take the raw POSTed text with no length limit or filtering (colour codes, HTML, quotes); other modules that print or query these names unescaped can break or be abused. Points for renaming are taken before the form is submitted, so "nevermind" still costs points.
- The inn-stays op modifies a copy of `donationconfig` and never saves it, so it would take points and give nothing; it is not linked anyway.
- `$session[user][donation]` and `${row['acctid']}` syntax: the first is a fatal error on PHP 8, the second deprecated in PHP 8.2.
- The referral ranking publicly lists every referred account's name.
- If the donation settings are filled in, the admin's legal name and postal address are shown to every player.
