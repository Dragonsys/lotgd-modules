# Hokage City

`classic-lotgd/hokagevillage.php` · **Category:** Cities · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** cities 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
An extra city for the multi-city (`cities`) system, reached by "dangerous travel". In Shinobi Legends it is the Uzushiogakure ("Secret Home of the Whirlpools") island village; several shops and modules are blocked there.

## What it does
- **Travel:** from every other city adds "Go to <city> (5 points)" under "More Dangerous Travel", using travel points plus forest turns. Superusers with Edit Users get a free travel link.
- **Village text:** custom description, clock, calendar line, nav section names ("Village Gates", "Nearby Forest", "Market Square", "Drunkard's Lane", "Village Council") and commentary section `hokagevillage`.
- **Blocked in this city:** weapons shop, PvP, bank, forest (unless `showforest` is on), and the modules `questbasics`, `house`, `klutz`, `abigail`, `crazyaudrey`, `zoo`, `battlearena`, `beggarslane`.
- **Village navs:** adds "Visit the Hospital" (`healer.php`) under the gates and fires the `eliteforest` hook so the `eliteforest` module can add its link.
- Players in the city when it is renamed or the module is uninstalled are moved to the new name / capital.
- Scrying, moderation and valid-location lists include the city.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the village | `` `vHi`!dd`ven `lStone `%Village `` |
| showforest | Is the forest available from here? | 0 |
| travelfrom | Where you can travel from (unused) | default village |
| travelto | Where you can travel to (unused) | default village |
| mindk | DKs needed for access (unused) | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasmap | Has this user a map to this village? (set by `hiddennin`, not checked) | 0 |

## Hooks
- `villagetext` – city description, nav names, blocked navs/modules.
- `village` – hospital link and `eliteforest` hook.
- `travel` – travel links (cost 5).
- `validlocation`, `moderate`, `scrylocation` – register the city.
- `changesetting` – moves players when the city is renamed.
- `mountfeatures` – registered but not handled.

## Database & files
Updates `accounts.location` on rename and uninstall.

## Notes
- The DK requirement, map requirement and travelfrom/travelto routing are all commented out, so the settings `mindk`, `travelfrom`, `travelto` and the `hasmap` pref do nothing.
- The rename query puts the old and new names into SQL without escaping (admin-entered values; a name with a quote breaks it).
- The description text is hard-coded for Uzushiogakure regardless of the `villagename` setting.
