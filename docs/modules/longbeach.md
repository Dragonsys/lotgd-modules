# Long Beach

`classic-lotgd/longbeach.php` · **Category:** Village · **Version:** 1.1 · **Author:** Billie Kennedy
**Requires:** None declared (uses backpack and generalstore)
**Source:** longbeach.zip from dragonprime-reborn.ca

## Summary
A beach location reached from one village, with a chat area, a swimsuit sold in the general store, and once-a-day sunbathing and swimming for small charm, turn and healing effects (and a small chance to drown).

## What it does
- **Access:** in the village set by `beachloc`, a "Small Sandy Path" nav appears in the market section. The beach has a commentary area (section "Beach").
- **Swimsuit:** the general store offers a swimsuit for `swimsuitcost` gold (default 1000). The player must own a backpack (backpack module `hasbackpack` pref). "Sell" removes the swimsuit but pays nothing.
- **Changing rooms:** with a swimsuit the player can change into it. Their weapon and armour names, damage/defence and values, and attack/defence are saved in prefs; weapon damage and armour defence are set to 0, attack/defence reduced accordingly, and the weapon/armour names replaced by charm-based beachwear (six tiers at charm <30, <60, <90, <120, <150, 150+, different for male and female). Changing back restores the saved values.
- **Sunbathe** (once per day, needs the suit on): `tanchance`% (default 10) chance of an effect: 10% of those -1 charm, 20% nothing, 70% +1 charm.
- **Swim** (once per day, suit on): `swimchance`% (default 10) chance of a good result: 10% full heal, 20% +1 forest turn, 70% nothing. Otherwise 2 in 5 rough-surf results, each of which kills the player with `drownchance`% (default 5) and a news line, or else costs 1 turn (or 1 charm with no turns left).
- Daily flags reset on new day; saved gear prefs are cleared on dragon kill.
- Fires `beachtop`, `beach` and `sunbathe` hooks for other modules.

## Settings
| Setting | Description | Default |
|---|---|---|
| beachname | Name for the beach | Long Beach |
| beachloc | Village where the beach appears | game's village name |
| beachclosed | Is the beach private? | 0 |
| ticketcost | Ticket cost | 100 |
| swimsuitcost | Swimsuit cost in gold | 1000 |
| tanchance | Percent chance sunbathing has an effect | 10 |
| swimchance | Percent chance of a good swim result | 10 |
| drownchance | Percent chance a rough-surf result kills | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasticket | Has a ticket | 0 |
| hasswimsuit | Owns a swimsuit | 0 |
| wearsuit | Is wearing the swimsuit | 0 |
| armordesc / armorvalue / armorcost | Saved armour name, defence, value | – / 0 / 0 |
| weapondesc / weaponvalue / weaponcost | Saved weapon name, damage, value | – / 0 / 0 |
| pattack / pdefense | Saved attack and defence | 0 |
| sunbathed | Sunbathed today | 0 |
| swam | Swam today | 0 |

## Hooks
- `changesetting` – follows a village rename for `beachloc`.
- `village` – adds the path nav in the beach village.
- `newday` – resets `sunbathed` and `swam`.
- `moderate` – registers the "Beach" commentary section.
- `generalstore` – adds buy/sell swimsuit navs.
- `backpack` – lists the swimsuit when it is not being worn.
- `dragonkill` – clears saved gear prefs and `wearsuit`.
- `pointsdesc`, `lodge`, `village-desc` – registered but not handled.

## Database & files
Commentary section "Beach". No tables of its own.

## Notes
- Unused: `beachname`, `beachclosed`, `ticketcost`, `hasticket`; the `allowcharm` setting referenced in the sell code does not exist.
- Selling the swimsuit gives no gold. Selling it while wearing it leaves `wearsuit` on with no way to change back (the changing room requires owning the suit), so the player is stuck with 0 weapon damage and armour defence until a dragon kill.
- Changing back restores the saved attack/defence, so any attack/defence gained (e.g. level-ups) while in the swimsuit is lost; gear bought while in the suit is overwritten by the saved gear.
- Drowning sets `alive` false but leaves hit points unchanged and still shows the village nav.
- The buy-failure text says "backpack" instead of "swimsuit". The backpack dependency is not declared in `requires`.
