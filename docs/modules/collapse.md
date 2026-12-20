# Collapsible Content Sections

`classic-lotgd/collapse.php` · **Category:** General · **Version:** 1.1 · **Author:** Eric Stevens
**Requires:** None

## Summary
Lets players fold away blocks of page text and nav sections with a small [-]/[+] handle, remembering their choice. Other modules and the core mark collapsible regions; this module draws the handles. Admins can disable it site-wide for navs and/or text.

## What it does
- When enabled by the admin and by the player, a `[-]` handle appears at collapsible regions (text blocks marked with `collapse{` / `}collapse`, nav sections marked with `collapse-nav{` / `}collapse-nav`). Clicking it hides the region (`[+]` to show again); the state is saved per region name via a background request, so it stays collapsed on later pages. Hovering a handle on a collapsed region shows a text preview.
- Only active for logged-in players.
- If the admin turns off `navs` or `text`, the matching player preference is hidden from the preferences page.
- Templates can request a "classic" style via the `template-collapse` hook.

## Settings
| Setting | Description | Default |
|---|---|---|
| navs | Allow collapse handles on navs | 0 |
| text | Allow collapse handles on text blocks | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| check_navs | Show collapse handles on navs | 0 |
| check_text | Show collapse handles on text blocks | 0 |

The module also stores one pref per collapsed region (named after the region) to remember its state.

## Hooks
- `collapse{` / `}collapse` – open/close a collapsible text block.
- `collapse-nav{` / `}collapse-nav` – open/close a collapsible nav section.
- `template-collapse` – sets classic/default style from the template.
- `checkuserpref` – hides the player prefs when the admin setting is off.

## Database & files
None. Uses `lib/e_dom.php` (`fetchDOMasync`) for the background save.

## Notes
- Both settings default to off, so nothing happens until the admin enables them and players opt in.
- The module sets `override_forced_nav`, so its run endpoint accepts any URL. It saves a pref under whatever `area` name it is given, so any logged-in player can create arbitrary pref rows for this module (harmless clutter; values are only 1 or cleared).
- `checkuserpref` calls `debug($args)` on every call.
