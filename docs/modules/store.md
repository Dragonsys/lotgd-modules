# LoGD Store

`classic-lotgd/store.php` · **Category:** General · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None
**Source:** lotgd-archivist/lotgd_1.x (1.0.6+classic+jt+ext/modules)

## Summary
lotgd.net's old merchandise page: a "LoGD Merchandise" link that shows a table of CafePress T-shirts, mugs and similar items. The hardcoded items are lotgd.net's own old CafePress links, so it has little use on another server.

## Resurrection compatibility
**Not planned for conversion.** It has old lotgd.net merchandise links.

## What it does
- Adds "$?LoGD Merchandise" to the login page (Other), the Shades footer (Other) and the village (other nav section).
- The page shows items by category (Staff Favorites, Apparel, Baby Wear, Housewares, Hats, Bags, Misc) as image links with prices.
- If `storeserver` is set (default `http://lotgd.net`), the list is fetched from `<storeserver>/runmodule.php?module=store&op=list`, unserialized and cached for 60 seconds; this requires the core data cache to be on, otherwise the page says so. If the setting is empty, the hardcoded list in the module is used.
- `op=list` prints the module's own list serialized, for other servers to fetch.
- Return links: village (alive), Shades (dead) or login page (logged out).

## Settings
| Setting | Description | Default |
|---|---|---|
| storeserver | Server that holds the store data | http://lotgd.net |

## Player preferences
None.

## Hooks
- `index` – nav on the login page.
- `footer-shades` – nav in the Shades.
- `village` – nav in the village.

## Database & files
No tables. External URLs: the `storeserver` list URL, `storetn.cafepress.com` images and `cafeshops.com` links.

## Notes
- Marked `PRIVATE_CODE` in the header; it was lotgd.net-specific.
- `allowanonymous` is set so logged-out visitors can view the page.
- **Security:** with the default setting it calls `unserialize()` on data fetched over plain HTTP from `lotgd.net`; whoever controls that host (or the network path) controls the unserialized data. The item HTML from that data is output raw. Clear the `storeserver` setting if the module is used at all.
- Uses `each()`, which was removed in PHP 8; the page fatals there.
- When the list is empty it dumps `serialize($store)` to the page.
