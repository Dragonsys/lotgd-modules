# Custom Equipment

`classic-lotgd/customeq.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** Booger
**Requires:** None

## Summary
Hunter's Lodge purchase that lets players spend donator points to give their weapon and armour custom names. The admin chooses whether the names last forever, until the next dragon kill, or until the next equipment purchase.

## Resurrection compatibility
**Not planned for conversion.** I have no plans to convert the custom equipment names.

## What it does
- **Lodge:** "Custom Weapon (X points)" and "Custom Armor (X points)". The first rename costs `weaponcost`/`armorcost` (default 100 each). If names are kept forever (`keep` = Never) and `extraweapon`/`extraarmor` are above 0, later renames cost those amounts instead.
- **Buying:** the player types a name (colour codes and any +N/-N are stripped), previews it, and confirms; the points are spent and the name applied, keeping any existing +1/-1 suffix.
- **Keeping the name (`keep`):**
  - 0 Never lose – the name is re-applied when buying new weapons/armour and after dragon kills;
  - 1 After killing the dragon – kept through upgrades, cleared at the DK;
  - 2 After upgrading – cleared when buying new gear.
  The per-player `keepeq` pref overrides this so the player always keeps the name.
- **Charstats:** if `showlvl` is on, the weapon damage and armour defence values are shown in brackets after the names in Equipment Info.
- Works with `costumeshop`: while a costume is rented, the custom name is stored as the "real" name and shown once the costume is returned.

## Settings
| Setting | Description | Default |
|---|---|---|
| keep | When the player loses the name: 0 Never, 1 After a DK, 2 After upgrading | (blank = 0, Never) |
| showlvl | Show equipment level in Equipment Info | 1 |
| weaponcost | Points for the first custom weapon | 100 |
| armorcost | Points for the first custom armour | 100 |
| extraweapon | Points for later weapon renames (only when kept forever) | 0 |
| extraarmor | Points for later armour renames (only when kept forever) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| weaponname | Player's custom weapon name | (blank) |
| armorname | Player's custom armour name | (blank) |
| keepeq | Player keeps equipment names over upgrades and DKs regardless of settings | 0 |

## Hooks
- `lodge` – purchase links.
- `pointsdesc` – describes the purchase in the lodge points list.
- `footer-weapons`, `footer-armor` – re-apply or clear the name after buying gear.
- `dragonkilltext` – re-apply or clear names at a DK.
- `charstats` – adds damage/defence numbers.

## Database & files
None.

## Notes
- The confirm step reads the name from the URL and does not check available points again (it counts on the earlier check and the navigation restrictions). There is no length limit on names.
- In the points description, the armour line checks `extraweapon` instead of `extraarmor`.
- The armour purchase debug log entry records the weapon cost.
- `keep` has no declared default.
