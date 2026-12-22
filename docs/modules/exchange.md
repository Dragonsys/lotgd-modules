# Exchange

`classic-lotgd/exchange.php` · **Category:** Village · **Version:** 1.0 · **Author:** ShadowRaven
**Requires:** None
**Source:** Exchange.zip from dragonprime-reborn.ca

## Summary
A "forge" where players pay gold and gems to rename their current weapon or armour to any text they type. Stats are unchanged. As shipped the shop link never appears.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- Shop "The Forge" (setting `shopname`) for players with at least `mindk` dragon kills.
- **Exchange Weapon**: costs `wgold` gold and `wgems` gems (default 10,000 gold and 10 gems); type a new name and the weapon is renamed.
- **Exchange Armor**: same with `agold`/`agems`.
- No name validation or length limit; colour codes are allowed.

## Settings
| Setting | Description | Default |
|---|---|---|
| shopname | Name of the shop | The Forge |
| mindk | Minimum dragon kills for the shop to show | 0 |
| agems | Gems to rename armour | 10 |
| agold | Gold to rename armour | 10000 |
| wgems | Gems to rename weapon | 10 |
| wgold | Gold to rename weapon | 10000 |

## Player preferences
None.

## Hooks
- `village` – registered, but `dohook` only handles a hook named `arcadia`, so no link is ever added. Change the case to `village` (or register `arcadia` if your server has that hook) to make the shop reachable.

## Database & files
None.

## Notes
- The file starts with the short open tag `<?` (fails to load with `short_open_tag` off) and `require`s `common.php` at the top.
- If the player has exactly the required gold and gems, neither branch of the affordability check matches (`<` then `>`), leaving a page with no navigation.
- The new name is stored as typed; a weapon/armour purchase later replaces it.
