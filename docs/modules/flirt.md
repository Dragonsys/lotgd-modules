# Flirt with Others

`classic-lotgd/flirt.php` · **Category:** Inn · **Version:** 1.02 · **Author:** James M Burke, updated by Arune - Kevin Hatfield
**Requires:** None
**Source:** flirt.zip from dragonprime-reborn.ca

## Summary
Player-to-player flirting at the Inn: send one flirt a day to an unmarried player of the opposite sex, who can accept or ignore it for an experience gain or loss. A proposal that is accepted marries the two players. Also adds a village "Conjugality List" of married players and a divorce option that costs half of everything.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one. It only plugs into a marriage module, and the marriage modules are not planned either.

## What it does
- **Inn > Flirt with Others** (once per day, `hasflirted`):
  - Lists all unlocked players of the opposite sex, 50 per page. Players who are married or already have a pending incoming flirt are shown without a link.
  - Pick a player, then one of five flirts: Flatter (1), Ask for a Kiss (2), Buy Dinner (3), Invite to Room (4), Ask to marry (5). The target gets a system mail.
  - The recipient sees the flirt next time they open the page (with a remark if the sender's charm is <= 5 or >= 20) and can **accept** or **ignore**; the sender gets a mail.
  - When the sender next visits: accepted = gain level x 5 x type experience (e.g. level x 25 for a proposal) and a news line; ignored = lose the same amount of experience and a "snubbed" news line. An accepted proposal sets `marriedto` on both accounts.
  - While waiting, the sender can withdraw the flirt ("stood up" mail to the target).
- **Married players** (to a player or to Seth/Violet) cannot flirt; they are called a cheater and offered **Divorce**: the spouse's `marriedto` is cleared and the player loses half of their gold, bank gold and gems, with a news line.
- **Village > Conjugality List** (in the info nav section): lists every married player and their spouse.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasflirted | Has flirted today | 0 |
| flirtfromname | Incoming flirt from (account id) | 0 |
| flirtfromtype | Incoming flirt type | 0 |
| flirttoname | Outgoing flirt to (account id) | 0 |
| flirttotype | Outgoing flirt type | 0 |
| flirttoresult | Outgoing flirt result (-1 waiting, 0 ignored, 1 accepted) | 0 |

## Hooks
- `newday`: resets `hasflirted`.
- `inn`: "Flirt with Others" nav.
- `village`: "Conjugality List" nav.

## Database & files
No tables. Reads and updates `accounts.marriedto`.

## Notes
- The marriage update uses the literal table name `accounts` instead of `db_prefix("accounts")`, so it fails on installs with a table prefix (and `die()`s the page).
- When a proposal's acceptance is processed, it does not check whether the target married someone else in the meantime; it overwrites their `marriedto`.
- Experience rewards can be farmed with a second account of the opposite sex (one flirt per day per account); experience can also go negative from snubs.
- Divorce multiplies gold and gems by 0.5, which can leave fractional values.
- The "Never Mind." nav points to `runmodules.php` (typo), a broken link.
- `$row[name]` uses a bare constant (fatal on PHP 8) on the flirt-choice page.
- Target ids (`with`) come from the query string and are used unquoted in SQL; forced navigation limits this to offered links.
- The `default` value of `flirttoresult` is 0, so a brand-new player who has never flirted is not affected (the result branch needs `flirttoname` != 0).
