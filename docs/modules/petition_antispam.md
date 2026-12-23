# Petition Antispam

`classic-lotgd/petition_antispam.php` · **Category:** Administrative · **Version:** 0.0.1 · **Author:** MarcTheSlayer
**Requires:** None
**Source:** petition_antispam_v0.0.1.zip from dragonprime-reborn.ca

## Summary
Reduces spam petitions from people who are not logged in by requiring them to copy a random code, and can reject petitions containing listed spam words.

## Resurrection compatibility
**Not planned for conversion.** It asks logged-out petitioners to copy a random code and checks petitions against a spam word list. I removed the converted copy and am not carrying this one forward.

## What it does
- **Petition form**: shows a random code (`length` characters, default 20) and an input box; the code is remembered in the session.
- **On submit**, the petition is cancelled with a reason if:
  - the same code was already used for a previous petition (back-button resubmits),
  - the typed code does not match,
  - the text contains any word/phrase from `spamwords` (comma-separated), or
  - the text contains any line from the file named in `spamfile`.
- By default only anonymous (not logged in) petitioners are checked; `playerspam` extends it to players.

## Settings
| Setting | Description | Default |
|---|---|---|
| length | Length of the code | 20 |
| playerspam | Players must also enter the code | 0 |
| spamfile | Path to a spam-words file (one per line) | (empty) |
| spamwords | Comma-separated spam words/phrases | (empty) |

## Player preferences
None (stores the code in `$session['user']['prefs']`).

## Hooks
- `petitionform`: prints the code and input.
- `addpetition`: validates code and spam words, sets `cancelpetition`.

## Database & files
No tables. Optional spam-words file on disk.

## Notes
- Word matching is case-sensitive (`strstr`) and entries are not trimmed, so "viagra, casino" checks for " casino" with a leading space.
- An empty entry (e.g. a blank line or trailing newline in the spam file, or ",," in the list) matches every petition on PHP 8, where `strstr` with an empty needle returns the whole text; on older PHP it is a warning. Keep the lists free of empty entries.
