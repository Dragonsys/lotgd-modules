# Rainy Weather Addon

`classic-lotgd/rainyweather.php` · **Category:** General · **Version:** 1.0 · **Author:** Sephiroth
**Requires:** None
**Source:** rainyweather.zip from dragonprime-reborn.ca

## Summary
Adds a falling-rain JavaScript animation to every village page. The script is written for Netscape 4 / Internet Explorer 4 and contains JavaScript syntax errors, so it will not show anything in a modern browser.

## Resurrection compatibility
**Not planned for conversion.** It has syntax errors and uses an old Netscape script.

## What it does
- On every village page view, outputs a `<script>` block that is meant to draw 50 blue commas as raindrops and move them down the screen in a timer loop.
- It is shown regardless of actual weather (it does not check the core `weather` module).
- Install/uninstall only print a message.

## Settings
None.

## Player preferences
None.

## Hooks
- `village` — outputs the rain script.

## Database & files
None.

## Notes
- The `document.write(...)` lines contain unescaped double quotes inside double-quoted JavaScript strings (e.g. `"<layer name="dot"+ i +"" left="1" "`), which is a syntax error, so the script fails to run.
- Even if fixed, it only works through `document.layers` (Netscape 4) or `document.all` with `style.pixelTop` (old IE).
- Effectively dead code; safe to leave disabled.
