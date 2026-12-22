# Clan Christmas Trees

`classic-lotgd/clantrees.php` · **Category:** Clan · **Version:** 0.1 · **Author:** Sneakabout
**Requires:** None

## Summary
A seasonal clan event: clans buy a Christmas tree for their hall and members decorate it with turns, gold and gems. Once a tree is decorated enough, members get a daily defence buff; optionally the best tree is announced in the village.

## Resurrection compatibility
**Not planned for conversion.** Christmas trees are seasonal, and I'm not offering seasonal modules on Resurrection Enhanced.

## What it does
- Everything is off until the admin turns on `treebuy`.
- **Village:** a line says the salesman (`salesman`, default "Sativ") is selling trees outside the Clan Halls; if `competitive` is on and a best tree exists, the best clan is named.
- **Clan hall (members above applicant, own hall):** a "Christmas Options" nav section.
  - Without a tree: "Buy a Tree" (any member, though the text addresses the leader). Small tree 5,000 gold + 5 gems (base 10 points), Pretty tree 10,000 + 10 (20 points), Grand tree 25,000 + 25 (50 points). The buyer pays.
  - With a tree: "Work on Tree" (spend forest turns), "Buy Tinsel" (spend gold), "Buy Baubles" (spend gems). Contributions accumulate per clan.
- **Tree points** = base + gems + floor(turns / 10) + floor(sqrt(gold / 1000)). The clan with the most points becomes the best tree.
- **Buff:** when the tree has at least `treebonus` points (default 100), the first clan hall visit each day gives "Christmas Spirit": defence x1.15 for `treereward` rounds (default 15), doubled for the best tree.

## Settings
| Setting | Description | Default |
|---|---|---|
| treebuy | Can clans buy a tree (master switch) | 0 |
| treereward | Rounds of the buff | 15 |
| besttree | Clan id with the best tree (view only) | (blank) |
| competitive | Announce/encourage the best tree | 0 |
| treebonus | Tree points needed for the buff | 100 |
| salesman | Name of the salesman | Sativ |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| gotbuff | Has the player received the tree buff today | 0 |

**prefs-clans:**
| Preference | Description | Default |
|---|---|---|
| havetree | Clan has a tree | 0 |
| treepoints | Points in the tree | 0 |
| basetree | Starting tree size: 0 None, 10 Small, 20 Medium, 50 Grand | 0 |
| time | Turns members have spent | 0 |
| gold | Gold spent on tinsel | 0 |
| gems | Gems spent on baubles | 0 |

## Hooks
- `village` – salesman/best-tree text.
- `header-clan` – tree navs, status text and the daily buff.
- `newday` – resets `gotbuff`.

## Database & files
None.

## Notes
- **Exploit:** the amount on the tinsel/bauble/turns forms (a POST field the player types) is not checked for being negative. Entering a negative number passes the "do you have enough" check and then adds gold, gems or turns to the player.
- The gold and gem forms are plain integers with no upper bound beyond what the player holds; the turns form is a 0–current-turns slider.
- `op=tree` does not check the player's gold and gems, or whether the clan already has a tree, again; it trusts the links that are shown.
- Nothing resets trees after the season; the admin must clear the clan prefs or turn `treebuy` off.
- Empty `clantrees_runevent()` is dead code.
