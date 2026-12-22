# Statue Gallery

`classic-lotgd/statuegallery.php` · **Category:** Village · **Version:** 1.2 · **Author:** Eth
**Requires:** None (optional `quarry` by DaveS)
**Source:** statuegallery.zip from dragonprime-reborn.ca

## Summary
A village gallery where players with enough dragon kills can spend gems to commission a statue of themselves (or a pet or object) with a custom name and inscription, shown in a public gallery. A pure vanity gem sink, with a lobby chat. Has a negative-number exploit that creates free gems.

## Resurrection compatibility
**Not planned for conversion.** It has a negative-number exploit that creates free gems, and otherwise it is a vanity gem sink.

## What it does
- **Village:** a link named `shopname` in the market section of `statuegalleryloc`.
- **Lobby:** chat (commentary section `statuegallery`), "View Collection", and for players with at least `dklimit` DKs, the **Artisans Studio** run by Cragg the dwarf.
- **Commissioning** (one statue per player):
  - Choose a material and size from the `statues` table (only materials whose DK requirement the player meets). Price in gems = material value x 1 / `medium` / `large` / `xlarge` multiplier.
  - With `quarry` active and `usestone` on: use quarried stone blocks instead (`stonesmall`..`stonexlarge` blocks plus `laborcharge` gems).
  - Then enter a name and inscription (colour codes allowed). Payment is taken on the inscription step.
- **Upgrades** (for statue owners): change the name (`namecost` gems) or inscription (`desccost` gems), or "Fit with Jewels"/"Detail with Gold" – add any amount of gold and gems to the statue's stored value. Material and size changes exist in code but their links are commented out.
- **Retire statue:** removes the statue and refunds the gems that were added as decoration (`valuegems`), not the purchase price.
- **Gallery:** paged list of all statues with owner name; click a statue to see its type, size, name and inscription. Staff with the `candelete` pref get a Delete link, which clears the statue and mails the owner.
- **Material editor** (grotto, Editors, needs Edit Mounts permission): add, edit and delete materials.

## Settings
| Setting | Description | Default |
|---|---|---|
| shopname | Name of gallery | Ye Olde Statue Gallery |
| dklimit | DKs needed to build a statue | 5 |
| statuegalleryloc | Where the gallery appears | village name setting |
| namecost | Gems for a name change | 3 |
| desccost | Gems for an inscription change | 5 |
| medium | Multiplier for medium statue | 1.5 |
| large | Multiplier for large statue | 2.5 |
| xlarge | Multiplier for extra large statue | 3.5 |
| usestone | Allow the use of quarried stone (quarry module) | 0 |
| laborcharge | Labor charge in gems for quarried stone | 50 |
| stonesmall / stonemed / stonelarge / stonexlarge | Stone blocks per size | 30 / 45 / 60 / 75 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| havestatue | Owns a statue | 0 |
| statuewhat | Statue of what (Player/Pet/Other) | none |
| statuename | Name of statue | (empty) |
| statuedesc | Statue inscription | (empty) |
| statuetype | Material id (9999 = quarried stone) | 0 |
| statuesize | Size 0–3 | 0 |
| valuegold | Gold added to the statue | 0 |
| valuegems | Gems added to the statue | 0 |
| candelete | Can this admin delete statues | 0 |

## Hooks
- `village` – gallery link.
- `superuser` – material editor link.
- `moderate` – registers the lobby chat for moderation.
- `changesetting` – follows a renamed capital.
- Provides hook `statuegallery-editor`.

## Database & files
- Creates table `statues` (id, name, valuegems, dk) seeded with 11 materials (Wood, Granite, Basalt, Bronze, Iron, Marble, Jade, Ivory, Quartz, Mashed Potatoes, Licorice Sticks). Dropped on uninstall.
- Reads/writes the `quarry` module's `blocks` pref.
- `modules/statuegallery/readme.txt` – short description and install note.

## Notes
- **Free gems:** "Fit with Jewels / Detail with Gold" takes the amounts from POST fields with no lower bound. Entering a negative number of gems (or gold) passes the `>=` check and *adds* that many to the player.
- **Stored XSS:** in the gallery list the player-chosen statue name is output with HTML allowed (`output(..., true)`), so a name containing HTML/script runs for every visitor of the list.
- The CREATE TABLE uses `TYPE = InnoDB`, which MySQL 5.5+ rejects; on a modern server the install silently fails to create the table.
- The editor's save puts POSTed name/values straight into SQL (admin-only input).
- Payment for a commission is taken when the inscription form is shown (and `havestatue` set), so leaving at that point still charges.
- `retire` refunds only decoration gems; the purchase price is lost.
- `require_once("common.php")` at the top of the module file is unusual.
