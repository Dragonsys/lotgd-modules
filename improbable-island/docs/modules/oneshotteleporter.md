# One Shot Teleporter

`improbable-island/modules/oneshotteleporter.php` · **Category:** Item support modules · **Version:** 2010-09-15 · **Author:** Dan Hall (CavemanJoe), improbableisland.com
**Requires:** None (meant to be reached from an IItems item)
**Source:** lotgd-archivist/Improbable-Island

## Summary
The landing page for Improbable Island's single-use teleporter item: it lets the player pick any valid town and moves them there. It has no hooks of its own and is apparently superseded by the same code in `iitems_catcher`.

## What it does
- With no `to` parameter it shows "The Void" and lists every valid location (the default village name plus anything other modules add through the `validlocation` hook), sorted by name. It also raises a `teleport` hook so other modules can add navs.
- Choosing a destination sets the player's `location` to it, clears `specialinc`, and offers a link back to `village.php`.
- The module adds no nav to reach itself; something else (an item use handler) must link to `runmodule.php?module=oneshotteleporter`. No item is consumed here.

## Settings
None.

## Player preferences
None.

## Hooks
None registered. Raises `validlocation` and `teleport`.

## Database & files
None.

## Notes
- `iitems_catcher.php` contains an almost identical teleporter page (`module=iitems_catcher&item=oneshotteleporter`) and is what the `oneshotteleporter` item actually redirects to there, so this file looks like an older stand-alone version.
- `counciloffices.php` hooks a `oneshotteleporter` hook that this module never raises.
- Location names go into the URL through `htmlentities()` rather than `urlencode()`; names with spaces or `&` may not survive the round trip.
- Uses only stock functions, so it would run on a stock server, but it needs some other module to offer the link.
