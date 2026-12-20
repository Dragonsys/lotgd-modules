# Text Transformation

`classic-lotgd/text_talk.php` · **Category:** General · **Version:** 1.2 · **Author:** CortalUX
**Requires:** None
**Source:** text_talk.zip from dragonprime-reborn.ca

## Summary
A player preference that rewrites the player's chat lines in a mock "elvish" (thee/thy, "Greetings") or "trollish" (dialect spellings, grunts) style. Other modules can add more speech styles through hooks.

## What it does
- Each player chooses in Preferences: Don't change it / Elflike / Trollike.
- When the player posts commentary, the text is passed through a list of string replacements and regular expressions for the chosen style, and the verb becomes e.g. "elvishly says" / "trollishly says".
- Trollish adds random grunts ("unh!", "ug.", "ig,") with a 1 in 5 chance per pattern per post.
- Install per readme (`modules/text_talk/readme.txt`): copy the files and activate; nothing else.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_type | How your commentary appears: 0 unchanged, 1 Elflike, 2 Trollike | 0 |

## Hooks
- `commentary` – rewrites `commentline` and `commenttalk`.

Hooks provided for add-on styles: `texttalk-cline` (verb), `texttalk-str` (string replacements), `texttalk-preg` (regex replacements). `texttalk-prefs` is referenced but its call is commented out. See `text_talk_demo`.

## Database & files
None. Readme in `modules/text_talk/readme.txt`.

## Notes
- The elvish regex patterns (`'(elfs|Elfs) '` etc.) have no proper delimiters; PHP treats the parentheses as delimiters and the trailing space as an unknown modifier, so `preg_replace` fails and returns NULL, which blanks the comment for Elflike players.
- `getmoduleinfo()` calls `count($x)` on an undefined variable (the hook call is commented out): a TypeError on PHP 8, which breaks loading the module info.
- Plain `str_replace` also hits parts of words (e.g. "hi" inside "this", "you" inside "your" before the "your" rule runs), producing odd output.
