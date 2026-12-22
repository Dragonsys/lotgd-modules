# Cemetery Spook Module

`classic-lotgd/cemetery.php` · **Category:** Village · **Version:** 1.0 · **Author:** JT Traub & S Brown
**Requires:** cities 1.0

## Summary
A cross-world chat gimmick: living players in one village get an "Old Cemetery" where they can whisper to the dead, and dead players in the Shades can "haunt" that village. Intended for the Ghost Town.

## Resurrection compatibility
**Not planned for conversion.** I'm not offering holiday or seasonal modules on Resurrection Enhanced, and this ghost-town gimmick counts as one.

## What it does
- **Village:** in the village set by `cemeteryloc` (default the capital; normally set to the Ghost Town), a gate nav "The Old Cemetery" opens a page whose commentary uses the `shade` section, i.e. the same chat the dead see in the Shades. Living players' lines appear as "whispers".
- **Shades:** every dead player gets "Haunt <village>" under Places. It opens a page describing the ghost town with the commentary section `village-ghosttown` (the Ghost Town's village chat); lines appear as "eerily moans". "Return to the Shades" goes back.

## Settings
| Setting | Description | Default |
|---|---|---|
| cemeteryloc | Village where the cemetery appears | game's village name (capital) |

## Player preferences
None.

## Hooks
- `changesetting` – follows the capital if the village is renamed.
- `footer-shades` – adds the Haunt link.
- `village` – adds the cemetery link in the configured village.
- `commentary` – registered but not handled (no code for it).

## Database & files
None; uses core commentary.

## Notes
- The haunt page always posts into `village-ghosttown` regardless of `cemeteryloc`, so it only makes sense with the Ghost Town as the location.
- The village name and commentary area come from URL parameters; the village name is not URL-encoded when building the link.
- The haunt page text always describes a "deserted ghost town".
