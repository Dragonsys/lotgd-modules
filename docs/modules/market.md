# Market

`classic-lotgd/market.php` · **Category:** Village · **Version:** 2022.11.08 · **Author:** Tifa Zabat
**Requires:** league/commonmark (Composer) for the MoTD display
**Source:** lotgd-archivist/logd_market

## Summary
Adds "The Market", a village location for out-of-character chatter that also shows the latest Message of the Day (rendered as Markdown) and the latest news line above its chat. Simple, but the MoTD part needs the league/commonmark library, which stock 1.1.x does not ship.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- Adds a nav (name from `nav_name`, default "Market") in the village market section.
- The Market page shows, depending on settings:
  - **MoTD:** title, body converted from LotGD colour codes and Markdown to HTML (raw HTML disallowed, links open in a new tab), author and date.
  - **Poll:** placeholder only; `poll_display()` is empty.
  - **News:** the single newest news line, translated with its arguments.
  - **Chat:** commentary section `market`, 25 lines.
- Return to the village.

## Settings
| Setting | Description | Default |
|---|---|---|
| show_motd | Show the latest MoTD? | Yes |
| show_poll | Show the latest poll? (does nothing) | Yes |
| show_news | Show the latest news? | Yes |
| show_chat | Show the chat window? | Yes |
| show_nav | Show the Market in the navigation menu? (not used) | Yes |
| nav_name | Name of the Market in the navigation menu | Market |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| market | Has the user visited the Market? (never set) | 0 |

## Hooks
- `village` – Market nav.

## Database & files
Reads `motd`, `accounts`, `news`; commentary section `market`. Uses `League\CommonMark` classes, which must be installed with Composer and autoloaded.

## Notes
- Defines global functions with generic names (`motd()`, `chatroom()`, `news_display()`, `poll_display()`), which can clash with other modules or core code.
- Sets `specialinc` to `module:market` and never clears it; the next page that handles special events shows an empty "Something Special!" (`market_runevent()` does nothing) before clearing it.
- MoTD HTML is converted with `iconv` to the server charset (default ISO-8859-1), so non-Latin characters may be transliterated.
- `show_nav`, the `market` pref and the `show_area` pref read in `market_run()` are unused.
