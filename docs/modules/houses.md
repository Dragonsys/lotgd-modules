# Houses

`classic-lotgd/houses.php` · **Category:** Village · **Version:** 1.0 · **Author:** Kalazaar
**Requires:** None declared (uses lumberyard and quarry prefs)
**Source:** houses.zip from dragonprime-reborn.ca

## Summary
A simple standalone house module (not related to the House System): players build a hut, farmhouse, townhouse or castle from wood and stone gathered with the lumberyard and quarry modules, then get a private gold/gem chest, a logout bedroom and an optional closet to swap a second weapon and armour.

## What it does
- **Village:** "Real Estate" nav, and "My House" for owners.
- **Real Estate office:** lists house types and costs. Wood (lumberyard `squares`) and stone (quarry `blocks`) cost: hut `hw`/`hs`, farmhouse ×3, townhouse ×5, castle ×15; dragon kill minimums `hdk`, ×3, ×5, ×15. Owners can buy a closet (`cg` gold + `cge` gems) or demolish their house (no refund, closet contents lost).
- **House:** deposit/withdraw any amount of gold or gems to a private chest (0 or empty = all), bedroom with "Go to sleep" (logs out; next login returns to the house and sets location to the capital), and the closet.
- **Closet:** stores one weapon and one armour; "Switch" swaps the equipped item with the stored one, adjusting attack/defense.
- Bios show what kind of house the player owns.

## Settings
| Setting | Description | Default |
|---|---|---|
| houseloc | Where the houses appear | game's village name |
| hw | Base wood to buy a house | 5 |
| hs | Base stone to buy a house | 2 |
| hdk | Base dragon kill limit | 5 |
| cg | Gold cost for a closet | 1000 |
| cge | Gem cost for a closet | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| own | House type (0 none, 1 hut, 2 farmhouse, 3 townhouse, 4 castle) | 0 |
| houseid | House visiting id (unused) | – |
| gold / gems | Gold and gems in the chest | 0 |
| closet | Has a closet | 0 |
| closweap, closweapdam, closweapval | Weapon in the closet | Fists |
| closarm, closarmdef, closarmval | Armour in the closet | t-shirt |
| weaponcloset..., armorcloset... | Temporary swap values | – |

## Hooks
- `biostat` – "proud owner of a ..." line.
- `village` – Real Estate / My House navs.
- `changesetting` – follows a village rename.

Hooks it provides: `estate` (office page), `houses` (house page).

## Database & files
No tables. Reads/writes the `lumberyard` (`squares`) and `quarry` (`blocks`) prefs.

## Notes
- Missing braces in the village hook: the `if` on `houseloc` only guards `tlschema`, so "Real Estate" and "My House" appear in every village.
- The biostat hook puts `httpget('char')` into `WHERE login='$char'` unescaped. bio.php URLs are usually not restricted by forced navigation, so treat this as an SQL injection point.
- Building a farmhouse subtracts wood cost (`hw`×3) from stone instead of `hs`×3.
- "Try again" links point to `module=house` (a different module).
- "Switch Both" writes the undefined constant `randomtext` (fatal error on PHP 8). The file uses the `<?` short open tag.
- The chest is an unlimited, interest-free private bank with no daily limits.
