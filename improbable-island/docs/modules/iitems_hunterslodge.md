# IItems - Hunter's Lodge replacement

`improbable-island/modules/iitems_hunterslodge.php` · **Category:** Lodge IItems · **Version:** 2010-08-11 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (needs Improbable Island's core item system, `iitems`)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Replaces the stock Hunter's Lodge with an item shop where players spend donation ("Supporter") points on Lodge items, plus a referral page and a superuser sales report. Tied to II's core item functions and partly mid-conversion.

## What it does
- **Village**: hides the stock `lodge.php` link and adds "The Hunter's Lodge" to the fight section.
- **Start page**: gives the player a `lodgebag` IItem on first visit, shows points left (`donation − donationspent`) and total, and lists every item flagged `lodge` with image, description, weight, "Giftable" (if `tradable`), price (`lodge_cost`) and stock if `lodge_limited`. Per item:
  - `lodge_singlebuy` items already bought (any row in `purchaselog`) are shown as already obtained;
  - if the player's total points reach `lodge_freebie_threshold`, the item is free ("Get it!");
  - otherwise a buy link if they can afford it, or "More Details" with the shortfall.
  - Fires the `hunterslodge` hook at the end.
- **Buy / confirm**: shows `lodge_longdesc`, asks for confirmation, then gives the item with `give_item()`, adds the cost to `donationspent`, decrements `lodge_stock` for limited items and logs the purchase in `purchaselog`.
- **Explain page**: how Supporter Points work (100 per US dollar via PayPal, referrals), gifting, and a link to `http://www.improbableisland.com/runmodule.php?module=giftpoints&acctid=<id>` for friends to buy points.
- **Referrals page**: the player's referral URL (`home.php?r=<login>`) and list of referred accounts.
- **Referral reward**: on each new day of a referred player, the referrer gets +1 donation point (see Notes).
- **Superuser purchase log** (grotto link for `SU_EDIT_USERS`): per item units sold, total income and income per day since first sale, sortable by each column.

## Settings
None.

## Player preferences
None.

## Hooks
- `village` – replaces the Lodge link.
- `newday` – referral point for the referrer.
- `superuser` – purchase log link.
- `items-returnlinks` – return link for II's inventory page.

## Database & files
- Creates table `purchaselog` (`id`, `acctid`, `purchased`, `amount`, `data`, `giftwrap`, `timestamp`).
- Uses `accounts.donation`, `donationspent`, `referer`.
- II core item functions `get_item_settings`, `get_item_setting`, `give_item`, `increment_item_setting` (not in this repo); old `iitems_has_item`/`iitems_give_item` for the bag. Images from `images/items/`.

## Notes
- **Referral farming**: the new-day check compares the referrer's IP and ID with `$session['lastip']` and `$session['uniqueid']`, which are not set (the values live in `$session['user']`). The check always passes, so any referred account, including the referrer's own alt, earns the referrer 1 Supporter Point per game day.
- The item list is fetched with `iitems_get_item_details("lodge")` (one item named "lodge") instead of the commented-out `get_items_with_settings("lodge")`, so the shop list is broken in this copy.
- The buy confirmation does not check points, stock or single-buy status again, so it depends on the page only offering valid links.
- The superuser page does not check `SU_EDIT_USERS` itself; only the grotto link does. Sort comparators return booleans (deprecated with `usort` in PHP 8) and are declared inside the `switch`.
- `$wrap` is undefined when logging; the `giftwrap` column is always empty.
- The explain text hard-codes improbableisland.com URLs and PayPal details; edit them for another server.
