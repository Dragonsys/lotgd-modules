# City Images

`classic-lotgd/cityimages.php` · **Category:** Cities · **Version:** 20070207 · **Author:** Sixf00t4
**Requires:** cityprefs 20051113
**Source:** Cities__cityimages0.zip from dragonprime-reborn.ca

## Summary
Shows a picture at the top of each village's description, configured per city. Players can turn the images off.

## What it does
- In the village description, if the player's current city has an image URL set and the player's `user_show` preference is on, a centred `<img>` is shown with any extra attributes from `cityimgtags` (e.g. width/height/alt).
- Images and tags are set per city in the cityprefs editor.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_show | Show images of villages if available | 1 |

City preferences (`prefs-city`):

| Preference | Description | Default |
|---|---|---|
| cityimg | URL/path of the image for this city | (empty) |
| cityimgtags | Extra HTML attributes for the image tag | (empty) |

## Hooks
- `village-desc`: outputs the image.

## Database & files
Module objprefs; uses `modules/cityprefs/lib.php`. No images are bundled.

## Notes
- The file ends with `php?>` instead of `?>`, which leaves a bare `php` constant statement: a warning on PHP 7 and a fatal "Undefined constant" error on PHP 8 when the module is loaded.
- The image URL and tags are written into the page raw; they are admin-set values.
- Has an empty `run()` function.
