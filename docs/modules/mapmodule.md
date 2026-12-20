# Map

`classic-lotgd/mapmodule.php` · **Category:** General · **Version:** 1.0 · **Author:** Matthew Crouse
**Requires:** None
**Source:** mapmodule.zip from dragonprime-reborn.ca

## Summary
Shows an admin-supplied map image of the game world on its own page, linked from the village and the login page.

## What it does
- Adds a nav (text from `linktext`, default "View the Land") in the village (under the village's "other" nav section) and on the index/login page.
- The page has the title from `pagetitle` and displays `<img src=mapimage>`. Logged-in players get "Return to the Village", others "Login Page".
- Install step: upload your own map image and set its path/URL in `mapimage`. Until then the setting holds a placeholder sentence, which produces a broken image.

## Settings
| Setting | Description | Default |
|---|---|---|
| pagetitle | Page title | Layout of the Land |
| linktext | Link text | View the Land |
| mapimage | Path to map image | (placeholder text asking the admin to set it) |

## Player preferences
None.

## Hooks
- `village`: map link.
- `index`: map link on the login page.

## Database & files
None. No image is bundled.

## Notes
- The file does `define("ALLOW_ANONYMOUS",true)` at load time, but getmoduleinfo has no `allowanonymous` entry, which is what runmodule.php checks. Logged-out visitors following the index link are therefore likely sent to the login page instead of seeing the map. Loading the file elsewhere also triggers a "constant already defined" notice.
- The image src is not quoted, so a path containing spaces breaks.
