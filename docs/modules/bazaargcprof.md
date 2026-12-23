# Bazaar GC Prof

`classic-lotgd/bazaargcprof.php` · **Category:** Bazaar · **Version:** 0.9.3 · **Author:** Derek
**Requires:** bazaar 0.9.3
**Source:** BazaarPack0.zip from dragonprime-reborn.ca

## Summary
A Bazaar shelf for selling raw and refined materials from a "GC" profession module (default `gcherblore`). It is the same code as Bazaar GP Prof with a different default profession. Inherits the Bazaar's exploits.

## Resurrection compatibility
**Not planned for conversion.** A shelf for profession materials in `bazaar`, which is not planned, and it shares its code with `bazaargpprof`.

## What it does
- The profession module named in `gpmod` must provide settings `skillname`, `metalname`, `barname`, `metal1`–`metal10`, `bar1`–`bar10` and prefs `metal1number`… `bar10number`.
- **Seller**: "<skillname> Shelf" add/remove; the add form lists the profession's raw items (if `enabledores`) and refined items (if `enabledbars`). Items move from the profession's prefs into the stall at a gold price.
- **Buyer**: one "Buy <item> (<price> gold)" nav per stocked item; buys one unit at a time.

## Settings
| Setting | Description | Default |
|---|---|---|
| enabledores | Can players sell raw materials | 1 |
| enabledbars | Can players sell refined items | 1 |
| gpmod | File name of the profession module to use | gcherblore |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| metal1number … metal10number | Raw item N up for sale | 0 |
| metal1numbercost … | Gold price of raw item N | 0 |
| bar1number … bar10number | Refined item N up for sale | 0 |
| bar1numbercost … | Gold price of refined item N | 0 |

## Hooks
- `bazaar-shop`, `bazaar-create`: shelf display and add/remove links.

## Database & files
None.

## Notes
- See the Bazaar doc for the negative quantity/price exploits. The item key is taken from the POST field `args`, so any pref name of the profession module can be submitted.
- In the buy list the raw-materials header reads the setting from module `bazaargcprofbazaargcprof` (typo), so it is blank; the refined-items header is added on every loop pass.
- The remove form is labelled "Which item would you like to add?".
