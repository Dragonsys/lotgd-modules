# Bazaar GP Prof

`classic-lotgd/bazaargpprof.php` · **Category:** Bazaar · **Version:** 0.9.3 · **Author:** Derek
**Requires:** bazaar 0.9.3
**Source:** BazaarPack0.zip from dragonprime-reborn.ca

## Summary
A Bazaar shelf for selling ores and bars from a "GP" profession module (default `gpmining`). Same code as Bazaar GC Prof, with its own prefs. Inherits the Bazaar's exploits.

## Resurrection compatibility
**Not planned for conversion.** A shelf for ores and bars in `bazaar`, which is not planned, with the same code as `bazaargcprof`.

## What it does
- The profession module named in `gpmod` must provide settings `skillname`, `metalname`, `barname`, `metal1`–`metal10`, `bar1`–`bar10` and prefs `metal1number`… `bar10number`.
- **Seller**: "<skillname> Shelf" add/remove; ores listed if `enabledores`, bars if `enabledbars`. Items move from the profession prefs into the stall at a gold price.
- **Buyer**: one buy nav per stocked item, one unit per purchase.

## Settings
| Setting | Description | Default |
|---|---|---|
| enabledores | Can players sell raw materials | 1 |
| enabledbars | Can players sell refined items | 1 |
| gpmod | File name of the profession module to use | gpmining |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| metal1number … metal10number | Ore N up for sale | 0 |
| metal1numbercost … | Gold price of ore N | 0 |
| bar1number … bar10number | Bar N up for sale | 0 |
| bar1numbercost … | Gold price of bar N | 0 |

## Hooks
- `bazaar-shop`, `bazaar-create`: shelf display and add/remove links.

## Database & files
None.

## Notes
- See the Bazaar doc for the negative quantity/price exploits. The item key comes from the POST field `args`, so any pref name of the profession module can be submitted.
- The bars nav header is added on every loop pass; the remove form is labelled "add".
