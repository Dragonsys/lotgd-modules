# Moderate Roleplay

`classic-lotgd/mod_rp.php` · **Category:** General · **Version:** 1.1 · **Author:** Michael Jandke
**Requires:** None (needs a core edit to `lib/commentary.php`)
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
Tools for roleplay moderators: they can post "system" narration lines into any commentary area under a blank NPC account, and add a custom description text to each village. Requires a core file edit and creates an extra account.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert the roleplay tools.

## What it does
- **Install** creates an NPC account with login `blank_char`, empty name, race "TheVoice", and superuser flags `2097408`. On first install the admin is asked for its password in a form on the module install page; the account id is stored in setting `id`. Uninstall deletes that account.
- **System comments**: for players with the `mod` pref, every commentary area shows an extra "Moderate:" input box with a live colour preview. Its text is posted as an emote (`:`) by the blank NPC, so it appears as unattributed narration. The module provides a global function `system_commentary($section, $comment)` that other modules can call too.
- **Required core edit** (from the header comment): at the end of `addcommentary()` in `lib/commentary.php`, after `injectcommentary(...)`, add
  `$syscomment = trim(httppost('insertsystemcommentary')); if ($syscomment) system_commentary($section, $syscomment);`
- **Village descriptions**: players with `mod` see an "Edit Description" link in the village description; the text they save (one module setting per village name) is shown in that village's description for everyone.

## Settings
| Setting | Description | Default |
|---|---|---|
| id | NPC blank_char account id | (set by install) |

Additional settings named after each village hold that village's custom description.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| mod | May this user moderate RP and add descriptions to the cities? | 0 |

## Hooks
- `insertcomment` – adds the moderator input box under commentary.
- `village-desc` – edit link for moderators, shows the stored description.
- `everyhit` – defines the `system_commentary()` function on every page.

## Database & files
Inserts (install) and deletes (uninstall) a row in `accounts`. Writes comments through core `injectrawcomment()`. Code is split into `modules/mod_rp/` (install, uninstall, hooks dispatcher, one file per hook, run page).

## Notes
- **Security:** the suggested core edit does not check the `mod` pref, so any player can add an `insertsystemcommentary` field to an ordinary comment POST and have text posted as the anonymous system NPC. Add a `get_module_pref("mod","mod_rp")` check if you apply the edit.
- The NPC's superuser value `2097408` is a raw bitmask; check which flags it grants on your version before installing.
- The stored village description is written into the edit textarea without escaping (moderator-only input).
- PHP compatibility: `mysql_query()` in install/uninstall (removed in PHP 7); `each()` in the section dropdown (removed in PHP 8).
- The section dropdown only appears for the odd test `$section=="' or '1'='1"`, so in practice the hidden current section is always used.
- The download archive name ("fertigkeiten", German for skills) does not match the module.
