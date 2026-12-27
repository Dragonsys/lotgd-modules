# Inn Backdoor

`classic-lotgd/backdoor.php` · **Category:** Inn · **Version:** 1.2 · **Author:** Robert
**Requires:** None
**Source:** backdoor_v1x.zip from dragonprime-reborn.ca

## Summary
A flavour link in the inn: open the back door and see one of fifteen small random scenes, a few of which give or take a trifle.

## Resurrection compatibility
**Not planned for conversion.** A clean-room rewrite, [Taproom Tales](taproomtales.md) (`taproomtales`), replaces it, together with [Additional Inn Chat topics](innchat.md): a new inn module for Resurrection Enhanced, in [enhanced/taproomtales/](../../enhanced/taproomtales/README.md).

## What it does
- **Inn**: "Open the Backdoor" under "Things to do". It can be used any number of times.
- Each visit rolls 1–15:
  - 7, 8: stepped in / hit by poo, -1 charm (not below 0).
  - 10, 11, 12: find 1 gold.
  - 15: a rat bites you, -1 forest turn if you have one.
  - the rest: text only (cat and dog, smells, weather, kegs, the named couple kissing, garbage, the barkeep or a character on a keg, a mouse).

## Settings
| Setting | Description | Default |
|---|---|---|
| male | Name of male seen kissing | Seth |
| female | Name of female seen kissing | Violet |
| barkeep | Name of the bartender in the inn | Cedrik |

## Player preferences
None.

## Hooks
- `inn`: the backdoor nav.

## Database & files
None.

## Notes
- Cases 11 and 12 fall through into the gold-coin case, so their own texts (barkeep yelling, male on a keg) never appear and gold is found 3 times in 15.
- No daily limit: players can click repeatedly for 1 gold at a time (minor).
