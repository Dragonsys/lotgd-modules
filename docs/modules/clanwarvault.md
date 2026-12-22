# Clan War Vault

`classic-lotgd/clanwarvault.php` · **Category:** Clan · **Version:** 1.0 · **Author:** ShadowRaven
**Requires:** clanpyramid 1.1+
**Source:** Clans__clanpyramid.zip from dragonprime-reborn.ca

## Summary
A clan gold pool for the Clan Pyramid game: members donate gold, and the leader (or officers, if allowed) spend it on clan attack and defense points, which Clan Pyramid uses for wall-breaking and wall strength.

## What it does
- **Clan hall** (members and up): "Clan War Vault" and "Clan Top Donators".
- **Vault**: shows the clan's attack, defense and vault gold; the player can donate any amount of gold on hand. Donations are tracked per player.
- **Top Donators**: top 10 donors in the player's clan.
- **War Room** (from the Clan Options "High Fountain"; leaders, and officers if allowed): leaders can toggle officer purchasing; anyone in the room can buy attack points for `catt` gold each or defense points for `cdef` gold each, and there is a strategy chat (`clanwarvault-warroom-<clanid>`).
- A player's donation total is reset when they enter a clan hall while clanless or an applicant.
- Clan Pyramid uses `att` for the attack buff and wall damage, and `def` to set wall hit points (250 x def, minimum 25,000) after a capture.

## Settings
| Setting | Description | Default |
|---|---|---|
| catt | How much gold needed per attack point? | 500000000 |
| cdef | How much gold needed per defense point? | 500000000 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| don | How much has this user donated? | 0 |

Clan objprefs (`prefs-clans`): `allowed` (officers may purchase, 0), `att` (100), `def` (100), `gatt` (gold spent on attack), `gdef` (gold spent on defense), `total` (vault gold).

## Hooks
- `footer-clan`: vault and donators navs.
- `clan-enter`: resets `don` for clanless/applicant players.
- `clanoptions-fountain`: "War Room" nav (needs the Clan Options module).

## Database & files
No tables; clan objprefs and prefs. Run code in `modules/clanwarvault/clanwarvault_run.php` (identical copy in `modules/clanpyramid/clanwarvault/`). Prints a credit link to shadowlegacy.com.

## Notes
- The default prices of 500,000,000 gold per point make purchases practically impossible; lower them.
- `cdef` is declared with type `ont` instead of `int`.
- POST amounts are run through `abs((int)...)`, so negative donations or purchases are not possible.
- The War Room can only be reached through Clan Options; it does not check rank again on purchase.
