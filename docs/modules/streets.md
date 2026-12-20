# Streets

`classic-lotgd/streets.php` · **Category:** Village · **Version:** 1.0 · **Author:** Radioactivebloke
**Requires:** None
**Source:** streets.zip from dragonprime-reborn.ca

## Summary
Reduces village clutter by moving configured village links onto four sub-pages ("streets"), each with its own chat. The admin types the link text and URL for each street slot in the module settings.

## What it does
- In every village, adds a "Main Street" nav section (up to 10 admin-defined links, opened through a redirect) and an "Avella Streets" section with Blades Boulevard, Market Street, Tavern Street and Info Alley.
- Each street page lists its up-to-10 admin-defined links, a shared commentary area (section `streets`), and "Return to the Village".
- On the village page the module tries to `blocknav()` the URLs configured for the four streets so they appear only on the street pages.
- Superuser grotto: "Street Configuration" link to the module settings (requires SU_EDIT_CONFIG).

## Settings
For each street, 10 text/link pairs (all default empty):

| Setting | Description | Default |
|---|---|---|
| msa1–msa10 / msl1–msl10 | Main Street nav text / link | (empty) |
| bba1–bba10 / bbl1–bbl10 | Blades Boulevard nav text / link | (empty) |
| ma1–ma10 / ml1–ml10 | Market Street nav text / link | (empty) |
| ta1–ta10 / tl1–tl10 | Tavern Street nav text / link | (empty) |
| ia1–ia10 / il1–il10 | Info Alley nav text / link | (empty) |

## Player preferences
None.

## Hooks
- `header-village` – blocks street links and adds the street navs.
- `superuser` – configuration link.

## Database & files
No tables. Commentary section `streets`.

## Notes
- The blocking loop uses `switch($i)` with `case ($i<=10):`, which always matches the first case; only Blades Boulevard links are blocked, so Market, Tavern and Info links still show in the village as well.
- All four streets share one chat section.
- Main Street links pass the target in an unencoded `url=` query parameter; targets containing `&` are cut off. The redirect URL is only an admin-configured value offered as a nav.
- Street names ("Avella Streets") are hardcoded. The module file does `require_once("common.php")` at the top, which is unusual but harmless.
