# Funk & Wagnalls

`classic-lotgd/funkwagnalls.php` · **Category:** Village · **Version:** 1.0 · **Author:** Deedee & Mentaloid
**Requires:** None
**Source:** SEDD_FunkWagnalls.zip from dragonprime-reborn.ca

## Summary
A village shop (a Johnny Carson "Carnac" joke) where high-level players pay gold and gems to seal gold in an enchanted mayonnaise jar, which they can only open after they drop below the minimum level again, i.e. after a dragon kill. In effect a one-shot way to carry gold through a dragon kill.

## What it does
- Adds **Funk & Wagnalls** to the village market nav.
- **No jar**: the player needs `costgold + maxgold` gold (default 6000), `costgems` gems (default 15) and at least level `minlevel` (default 15). If they qualify they can **Enchant Jar**: they pay `costgold + maxgold` gold and `costgems` gems, and the jar stores `maxgold` gold (default 3000).
- **Has a jar, level still at or above `minlevel`**: Carnac tells them to come back later; the jar cannot be opened.
- **Has a jar, level below `minlevel`**: **Open Jar** gives the stored gold and clears the jar.
- Only one jar at a time. Always offers a return to the village.

## Settings
| Setting | Description | Default |
|---|---|---|
| minlevel | Minimum level to buy | 15 |
| maxgold | Maximum gold stored | 3000 |
| costgold | Cost in gold (on top of the stored gold) | 3000 |
| costgems | Cost in gems | 15 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| jarexists | Does this person own a jar | 0 |
| jarvalue | Value of jar | 3000 |

## Hooks
- `village`: adds the shop link to the market nav.

## Database & files
None.

## Notes
- The module file itself does `require_once("common.php")` at the top, which is unusual for a module (harmless because common.php is already loaded).
- The enchant step doesn't check gold, gems or level again; it trusts that players only arrive through the entry page.
- The jar value is set from `maxgold` at purchase time, so changing the setting later does not change existing jars.
