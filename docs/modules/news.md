# news

`classic-lotgd/news.php` · **Category:** Der kleine Angler · **Version:** 1.0 · **Author:** Simon A. Scherr
**Requires:** None
**Source:** NB-Core/modules, _old_dragonprime_snapshot (Der kleine Angler.rar)

## Summary
Part of the German "Der kleine Angler" set: on random village page views it adds a made-up news item about Der kleine Angler to the daily news, often naming (and insulting) the player who triggered it.

## Resurrection compatibility
**Not planned for conversion.** It only adds made-up Angler news, in German.

## What it does
- On every village page view, with chance 20 in `howmuch` (1500–3000), one of the news lines is added via `addnews()`: the Angler hits, kicks, mocks or steals the weapon of the viewing player, is "seen in <city>", destroys the inn door, is "Terrorist of the year", and so on.
- No player interaction.

## Settings
| Setting | Description | Default |
|---|---|---|
| howmuch | How much does Der kleine Angler say? (1500 A Lot, 2000 Quite a Bit, 2500 Less, 3000 Seldom) | none |
| name | Name used in the news lines | `@Der kleine `@Angler |

Hidden setting `lastupdate` is refreshed every 5 minutes but nothing uses it.

## Player preferences
None.

## Hooks
- `village`: rolls for and posts a news item.

## Database & files
- Writes to `news` through core `addnews()`.
- `modules/Angler/newslib.php`: `news_update()` and `news_news()` with the list of lines.

## Notes
- The line list has no entries 11 and 17, but the roll is 1–58; on those rolls `addnews` is called via `call_user_func_array` with null, a TypeError on PHP 8 (warning on older PHP).
- `howmuch` has no default; until it is set the chance check effectively always passes and news is posted on most village views.
- Not tied to the NPC's location; it runs in every village. The module name "news" is generic and may be confused with core news features.
