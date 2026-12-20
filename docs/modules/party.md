# House Party

`classic-lotgd/party.php` · **Category:** Village · **Version:** 1.0 · **Author:** Kalazaar
**Requires:** houses 1.0 (also uses quarry, lumberyard and drinks prefs without declaring them)
**Source:** houses.zip from dragonprime-reborn.ca

## Summary
Add-on for Kalazaar's Houses: house owners can build a Party Room, decorate it from a Party Supplies shop, hire a bartender, and invite friends to a chat room that lasts until the next new day. The free cocktail bar is an unlimited healing source and the bartender can be paid for twice.

## What it does
- **Building** (from the house estate/office, owners with houses `own` > 2): needs 350 quarry blocks, 200 lumberyard squares and 50 turns, either at once or in 5 sections of 70 blocks / 40 squares / 10 turns.
- **Party Room** (nav in the house): start a party (lasts until the owner's next new day), read the guide, manage invites. While a party runs the room shows the purchased decorations, the punch (if a bartender is hired) and a commentary area `Party<acctid>`.
- **Invites**: owners search players by name and give or take back invites (up to 15 listed). Invited players see the party under "View Parties" in the estate.
- **Party Supplies shop** (village nav for room owners): up to 3 decorations per party from the `partysupplies` table (defaults: Balloons 50, Streamers 100, Party Poppers 150, Party Hats 200 gold, Masks 1 gem); hire a bar and bartender for `barc` gold + `barcg` gems (default 10,000,000 gold and 50 gems).
- **Bar** (during a party with a bartender): eleven named cocktails, all identical: free, +10 drunkenness (drinks module), hitpoints x1.07, 10-round +6% attack buff. Refused only when drunkenness is already above the drinks module's maximum.
- When a party starts with a bartender, a random punch (Diamond, Bombay or Kahlua) is set.
- New day: ends an active party and clears supplies, punch and bartender.
- Superusers with the `canedit` pref get a "Party Supplies Editor" in the Grotto. The commentary sections are listed for moderators.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Party shop name | Party Supplies |
| owner | Shop owner's name | Tahlia (colored) |
| barc | Gold to hire the bar | 10000000 |
| barcg | Gems to hire the bar | 50 |

(`name` and `owner` are declared with type `int` although they are text.)

## Player preferences
| Preference | Description | Default |
|---|---|---|
| canedit | Access to the Party Supplies editor | 0 |
| room | Has a party room | 0 |
| build / builds | Building in progress / sections done | 0 / 0 |
| supplies1-3 | Purchased decorations | 0 |
| hireb | Hired a bar and bartender | 0 |
| active | Party in progress | 0 |
| houseid | Party room id | 0 |
| current | House the player is in | 0 |
| punch | Punch type (stored as text) | 0 |

Undeclared pref `housein` is also used.

## Hooks
- `houses`: "Party Room" nav inside the owner's house.
- `estate`: build nav and "View Parties".
- `village`: shop nav for room owners.
- `superuser`: editor nav.
- `newday`: ends parties.
- `moderate`: adds `Party<id>` sections to the moderation list.

## Database & files
Creates tables `partykeys` (invites) and `partysupplies` (with five defaults); both dropped on uninstall.

## Notes
- **Hiring the bartender** shows "you already have a bartender" but still charges again if the player has the gold/gems (no `else`).
- **Bar healing:** each drink multiplies current hitpoints by 1.07 at no cost, and the drunkenness check only happens on the bar menu, so drinks can be chained.
- The village shop nav is shown in every village: the `if` for the house location only covers the next line.
- `each()` in install is removed in PHP 8.
- `givek2` queries the unprefixed `accounts` table; `givek`/`givek2` build URLs with undefined `$keyid` / `$houseid`.
- Visiting a friend's room does not check that the visitor holds an invite; it relies on the links offered.
- The shop's debuglog uses undefined `$gem`; `set_module_pref("current",$current)` uses an undefined variable.
