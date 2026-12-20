# Text Talk - Test

`classic-lotgd/text_talk_demo.php` · **Category:** General · **Version:** 1.0 · **Author:** CortalUX
**Requires:** text_talk 1.1 (CortalUX)
**Source:** text_talk.zip from dragonprime-reborn.ca

## Summary
An example module showing how to add a speech style to Text Transformation (`text_talk`). Not meant for live games.

## Resurrection compatibility
**Not planned for conversion.** An example for developers.

## What it does
- Registers a "Demo" style: verb "testspeaks", a no-op string replacement (Test to Test) and a no-op regex entry, plus a preference label "Like a Test Character".
- Because `text_talk` numbers added styles from 3 upward and its `texttalk-prefs` call is commented out, the style never appears as a choice in player preferences.

## Settings
None.

## Player preferences
None.

## Hooks
- `texttalk-cline`, `texttalk-str`, `texttalk-preg`, `texttalk-prefs` – supply the demo style's data to text_talk.

## Database & files
None.

## Notes
- The regex entry `'Testing'` has no delimiters and would raise a preg warning if the style were ever used.
