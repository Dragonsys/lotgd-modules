# Common Ground: Time-dependant Flavour Text

`improbable-island/modules/commontimetext.php` · **Category:** Time and Weather · **Version:** 2010-03-31 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Replaces the description of Common Ground (Improbable Island's gardens) with text that changes with the game time of day.

## What it does
- When the gardens description is built, picks one of four texts by game time:
  - 9pm–4am: night (candle-lit Witchblooms), brightness "darkest".
  - 4am–12pm: morning.
  - 12pm–7pm: afternoon.
  - 7pm–9pm: dusk, brightness "darker".
- Always appends a paragraph explaining that Common Ground connects to every Outpost and that violence does not work there.
- Sets weather globals for II's weather code: outdoors, shady, not rainy, and `override_weather`.

## Settings
None.

## Player preferences
None.

## Hooks
- `gardentext` – replaces the gardens text.

## Database & files
None.

## Notes
- Needs a gardens page that calls a `gardentext` hook with a `text` argument; that is Improbable Island's change to `gardens.php`. The time lookup uses the core `gametimedetails()`. With that hook added, it would run on a stock server, though the text is Improbable Island specific.
- The globals `$outdoors`, `$shady`, `$brightness`, `$rainy`, `$override_weather` are only meaningful to II's weather/time code.
- Boundary seconds (exactly 4am, 12pm, 7pm and 9pm, give or take one second) match no branch, so only the closing paragraph is shown for that instant.
