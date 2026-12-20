# Helping Options for Core Edits

`classic-lotgd/gameoptions.php` · **Category:** General · **Version:** 1.0 · **Author:** Rohen von Falkenbruch
**Requires:** None
**Source:** lotgd-archivist/dragonprime_lotgd.de (2022-08-02/modules)

## Summary
A storage module for the German dragonprime_lotgd.de server's core edits: it only defines player preferences those edits read and restores a saved chat input. On a stock 1.1.x core it does nothing useful.

## Resurrection compatibility
**Not planned for conversion.** It stores preferences that another server's core edits read.

## What it does
- Adds preferences (German labels) for a mail display layout and the colour picker style, which the original server's modified core read.
- On the `modifypreviewfield` hook (a core edit, not in stock 1.1.x) it fills a chat/preview input field with a value saved in `lastpostvalues` and then clears it, so text survives a page reload.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_layout | Mail ("pigeon") display: by sender / by date received / as before | 0 |
| user_showcolors | Colour picker: drop-down / colour list / none | 0 |
| lastwritingchar | Last account used to write | |
| autorepair_ctitle | Automatic title repair | |
| autorepair_name | Automatic name repair | |
| lastpostvalues | Last cached chat values (serialized) | |

## Hooks
- `modifypreviewfield`: restores the cached field value (core-edit hook).

## Database & files
None.

## Notes
- `lastpostvalues` is passed to `unserialize()`; it is only written by server code, not directly by players.
- The name/title repair code is commented out; `lastwritingchar`, `autorepair_ctitle` and `autorepair_name` are unused here.
- `gameoptions_run()` is empty.
