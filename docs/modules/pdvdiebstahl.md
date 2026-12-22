# PdV - Diebstahl

`classic-lotgd/pdvdiebstahl.php` · **Category:** Der Platz der Voelker · **Version:** 1.0 · **Author:** Oliver Wellinghoff
**Requires:** wettkampf (Platz der Voelker), mod_rp (Moderate Roleplay); uses lib/fert.php
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
German pickpocket system for the Platz der Voelker: a player "goes on a theft tour" and the next eligible player who walks onto the square is either robbed or catches the thief, who is fined from the bank. Includes a criminals' ranking and a donation-point immunity. Text is German only; the code is full of PHP 8-fatal bare array keys.

## Resurrection compatibility
**Not planned for conversion.** I won't be converting the pickpocket system.

## What it does
- **Nav** "Taschendiebstahl" on the Platz der Voelker. Once per day (and with more than 1 turn left) the player can start a theft tour, costing 1 turn. This removes their own theft immunity.
- The thief's sneaking skill (`schleichen`) is rolled with modifiers: +15 during a festival or -15 otherwise, -0..15 random, minus 3 x their crime count (max -50). The result is stored; only one thief can be active - a new thief replaces the previous one, who gets a "gave up" mail.
- **Victim**: the next player who opens the Platz der Voelker with gold on hand, not immune, not the thief, and not already targeted today. Their counter-roll is `probe(50)`.
  - Thief's value lower: caught. The thief is fined `strafe` gold (default 100; 16x once their crime count is above 15) directly from the bank (can go negative), gets mail and news; the victim gets a mail.
  - Otherwise: the victim loses round(difference x 1.0-2.0 x victim level) gold, at most 2000 (15 if equal), which is added to the thief's gold; both get mails. The thief's crime count rises.
- While a thief is active and visits the square himself, there is a 3-in-30 chance per visit of a system comment hinting who the thief is (up to 3 times).
- **Crime count** (`erwischt`) decays: each new day a 1-in-4 chance to drop by 1-3 (to a minimum of 1; from 1 to 0).
- **Criminals list** in the Hall of Fame ("Verbrecherliste"), 50 per page, with German rank titles by crime count.
- **Lodge**: immunity against pickpockets for `immun_kosten` donation points (default 300; 0 disables).

## Settings
| Setting | Description | Default |
|---|---|---|
| strafe | Base fine | 100 |
| dieb | Current thief's name | (empty) |
| diebid | Current thief's acctid | (empty) |
| probe | Current thief's roll result | (empty) |
| immun_kosten | Donation points for immunity (0 = off) | 300 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| erwischt | Crime count | 0 |
| geklaut | Stole today | 0 |
| bestohlen | Was targeted today | 0 |
| meldung | Times acted suspiciously (view only) | 0 |
| diebstahlsimmun | Bought immunity (view only) | 0 |

## Hooks
- `pdvnavsonstiges`: theft nav.
- `pdvanfang`: resolves the theft against the visiting player; suspicious-behaviour comments.
- `newday`: resets daily flags, decays crime count.
- `pointsdesc`, `lodge`: immunity purchase.
- `footer-hof`: criminals list.

## Database & files
No tables. Code in `modules/pdvdiebstahl/`. Needs `lib/fert.php` (shipped in `modules/fertigkeiten/lib/`). Thief gold and fines are applied with direct `UPDATE accounts` statements (no table prefix).

## Notes
- **PHP 8:** `$_GET[op1]`, `$session[user][...]`, `$probe[wert]`, `$g1[gold]` and `system_commentary(wettkampf, ...)` use bare words and are fatal on PHP 8 (warnings on PHP 7).
- Stolen gold and fines are written straight into the thief's `accounts` row; if the thief is online, their session save overwrites the change, so the gain or fine is lost.
- The fine multiplier uses an undefined `$erwischtwert` for crime counts 2-15, so the fine stays at the base amount until the count passes 15 (then 16x), not the "up to x15" the setting text promises.
- The run function includes `pdvdiebstahl_<op1>.php` from the URL (safe only because of forced navigation).
