# Market

`market.php` · **Category:** Village · **Version:** 2.0.1 · **Author:** Tifa Zabat

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds "The Market" (the link's name is a setting, default "Market") to the village's Market Street section: a place for
out-of-character chatter. Above its chat the page can show the latest Message of the Day and the latest news line (and a
poll heading with nothing under it; the original never built polls). Each part has an on/off setting. The chat is
the `market` section, 25 lines.

## Installing on Resurrection
1. Copy `market.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `market` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'market'` to `resurrection_bundled_modules()` and
   `'market' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| show_motd | Show the latest MoTD | bool | 1 |
| show_poll | Show the latest poll (only a heading, as in the original) | bool | 1 |
| show_news | Show the latest news | bool | 1 |
| show_chat | Show the chat window | bool | 1 |
| show_nav | Show the Market in the navigation menu (not used by the original) | bool | 1 |
| nav_name | Name of the Market in the navigation menu | text | Market |

| Preference | Description | Type | Default |
|---|---|---|---|
| market | Has the player visited the Market (never set by the original) | bool | 0 |

## Changes from the original
- Version raised from 2022.11.08 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/market/market.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` and the `use League\CommonMark\...` lines.
- **The Message of the Day is shown plain.** The original turned the MoTD into HTML with the Composer library
  league/commonmark, which Resurrection does not ship (the page would be a fatal error). It now shows the title, the body
  as typed (the game's colour codes work; Markdown marks such as `**` and `#` show as written) and "Posted by <author> on
  <date>". Everything is escaped by the game's own output.
- Only a real message (`motdtype` 0) is taken as the latest MoTD; polls live in the same table with a JSON body and
  would otherwise show as garbage. With no MoTD yet the page says so (the original read an undefined array key); a
  deleted author shows as "Green Dragon Staff", as the game's MoTD page does.
- The news line reads its stored arguments with the game's own reader (`NewsArguments::read()`, as `news.php` does)
  instead of `unserialize()`, uses the line's own translation schema, and does nothing when there is no news (the
  original read an undefined array key). The query no longer uses `or die(db_error(LINK))`.
- The global helper functions with generic names (`motd()`, `chatroom()`, `news_display()`, `poll_display()`) are now
  `market_motd()`, `market_chatroom()`, `market_news_display()` and `market_poll_display()`, so they cannot clash with
  another module or the game.
- The page no longer sets `specialinc` to `module:market`. The original never cleared it, so the next page that handles
  events showed an empty "Something Special!" (the doc's Notes). `market_runevent()` is kept, doing nothing, in case a
  player still carries the old mark.
- The Market's name is never empty (falls back to "Market"), is not pasted into the text as a format string, and the
  settings are read as whole numbers. The `village` hook reads its `marketnav` arguments with defaults.
- The chat intro is built with `sprintf_translate()`.

## Limits on Resurrection
- No Markdown: the MoTD is text with the game's colour codes only. The original's links opening in a new tab, tables,
  footnotes and so on are not available.
- The poll part still shows only its heading ("The latest poll:") when `show_poll` is on, as in the original.
- `show_nav` and the `market` preference are declared but unused, as in the original.

## Original
The unconverted module and its documentation: [`modules/market.php`](../../modules/market.php),
[`docs/modules/market.md`](../../docs/modules/market.md).
