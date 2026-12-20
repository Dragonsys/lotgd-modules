# Unique Forests

`classic-lotgd/uniqueforests.php` · **Category:** Cities · **Version:** 20070427 · **Author:** Sixf00t4, based on code by XChrisX
**Requires:** cityprefs 20051110
**Source:** uniqueforests.zip from dragonprime-reborn.ca

## Summary
Lets each city have its own renamed forest with a custom description, for example a desert. Configured per city through cityprefs.

## What it does
- In a city where `use` is on, the village gate nav for the forest is replaced by a nav named after the city's forest `name`, pointing to `forest.php?location=uniqueforests`.
- In that forest the normal forest description is replaced by the city's `desc` text, and the page title uses the forest name.
- Nav links to `runmodule.php` and `healer.php` are blocked in that forest (so module-added forest links and the healer do not show).
- All forest special events are turned off in that city (their chance is set to 0).

## Settings
None.

## Player preferences
None. Per-city settings (`prefs-city`, edited through cityprefs):

| Preference | Description | Default |
|---|---|---|
| use | Use a unique forest here? | 0 |
| name | What is this forest called? | The Desert |
| desc | Forest description | A long desert description ("The sea of lost dreams") |

## Hooks
- `village` (priority 20): swaps the forest nav.
- `header-forest`: suppresses the default text, blocks runmodule and healer links.
- `footer-forest`: sets the page title.
- `forest-desc`: prints the custom description.
- `collect-events`: sets every forest event's chance to 0 in unique-forest cities.

## Database & files
None. Uses `modules/cityprefs/lib.php`.

## Notes
- In `forest-desc`, `page_header(color_sanitize($name))` uses `$name` before it is set; the correct title is applied later in `footer-forest`.
- The `name` pref is declared without a field type (`"What is this forest called?|The Desert"`).
- Disabling all forest events and all runmodule links is a large side effect; modules such as forest shops will not show in those forests.
