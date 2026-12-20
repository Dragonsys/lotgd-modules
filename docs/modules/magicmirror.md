# Magic Mirror

`classic-lotgd/magicmirror.php` · **Category:** General · **Version:** 2.0 · **Author:** CortalUX
**Requires:** None
**Source:** magicmirror.zip from dragonprime-reborn.ca

## Summary
A small AJAX "chat room" that opens in a popup window from the character stats panel. Players buy a mirror at the Gypsy Seer's tent (or everyone gets one), and clans can optionally buy a private clan mirror. Messages are not kept; it is a live, polling chat with no history.

## Resurrection compatibility
**Not planned for conversion.** The core chat areas already cover it.

## What it does
- **Buying a mirror:** if `MirrorBuy` is on, the Gypsy Seer's tent shows "Ask about Funny Mirror" to players who don't own one. Buying costs `GoldCost` gold (default 1800). If `MirrorBuy` is off, every player has a mirror. Superusers with comment-editing rights also have one when `suHave` is on.
- **Using it:** mirror owners get a "Search your Mirror..." link under "Extra Info" in their character stats. It opens a popup with a text box. Typed lines are sent by JavaScript to `op=comms`, and the window polls `op=buffer` every `seconds` seconds (default 1) for new lines. Lines starting with `:`, `::` or `/me` are shown as emotes. After 150 polls with no keystroke the window pauses with a "Click Here" to reconnect.
- **Message lifetime:** each post deletes all rows older than `seconds`+1 seconds, so a line only exists for about two seconds. Players only see what is said while their window is open.
- **Mirror note:** a global "note" is shown at the bottom of the popup. If `payNote` is on, mirror owners in the Gypsy tent meet "CortalUX, Master of Potions" and can change it for `price` gold (default 1500). The change is announced in the news.
- **Clan mirror:** if `clanMirror` is on, a clan leader sees "Buy a Clan Mirror System" in the clan hall for `clanGoldCost` gold (default 89200). After that, leaders (and officers if allowed) get "Clan Mirror System Settings" to set the clan mirror's name and note and to toggle officer access. Clan members then get a second "Scan your Mirror" link in their stats that opens a chat room shared only by that clan (`place=clan-<id>`).
- Install: copy the files and install/activate as usual (readme at `modules/magicmirror/README.TXT`). No core edits.

## Settings
| Setting | Description | Default |
|---|---|---|
| GoldCost | Gold cost of a Magic Mirror | 1800 |
| MirrorBuy | Mirrors must be purchased (no = everyone has one) | 1 |
| suHave | Superusers with comment-edit rights have mirrors by default | 0 |
| seconds | Seconds between each refresh (1–10) | 1 |
| currentNote | The current mirror note | Note? |
| payNote | Players can pay to change the note | 1 |
| price | Cost to change the note (0 = free) | 1500 |
| limit | Max note changes per new day (0 = unlimited) | 0 |
| clanMirror | Clans can buy their own mirror system | 0 |
| clanGoldCost | Gold the clan leader pays for a clan system | 89200 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasMirror | Player owns a Magic Mirror | 0 |
| changed | Note changes since last new day | 0 |

**prefs-clans**

| Preference | Description | Default |
|---|---|---|
| haveSystem | Clan has bought a mirror system | 0 |
| officersUse | Officers may set the clan mirror name/note | 1 |
| beenNamed | Name of the clan mirror | The Clan Mirror |
| note | Clan mirror note | Nothing of importance... |

## Hooks
- `newday` – resets `changed` to 0.
- `footer-clan` – clan hall links to buy the clan system (leader) or open clan mirror settings (leader / officers).
- `footer-popup` – injects the chat JavaScript into the mirror popup window.
- `footer-gypsy` – mirror purchase link and the "change the mirror note" offer.
- `charstats` – adds the mirror and clan-mirror popup links to the stats panel.

## Database & files
- Creates table `magicmirror` (`id`, `place`, `data`, `time`); dropped on uninstall.
- Helper files in `modules/magicmirror/`: `_dohook`, `_run`, `_install`, `_uninstall`, `_mcheck` (who has a mirror), `_page` (popup page), `_script` (JavaScript), `_statshow` (stat links). `README.TXT` is install material.

## Notes
- **Forced navigation is off** (`override_forced_nav` and `allowanonymous` are both true), so every `op` can be requested directly with any query string. Consequences seen in the code:
  - **SQL injection:** `op=buffer` puts `httpget('lasttime')` unquoted and unescaped into `... AND time>$time`. Any logged-in player can exploit this.
  - **Reflected XSS:** `op=mirror` copies `httpget('place')` unescaped into the JavaScript URL strings in `magicmirror_script()`, so a crafted link can run script in the victim's session.
  - Anyone can post to or read any room, including another clan's `clan-<id>` room, and nothing checks that the player owns a mirror.
  - `op=notechange&ty=2` sets the global note with no payment or ownership check, and it also works for a visitor who is not logged in.
  - `op=csettings` has no rank check, so any clan member can rename the clan mirror or toggle officer access. `op=clanbuy` doesn't check that the buyer is a clan leader.
- The note price is never charged: `get_module_setting($price)` reads an undefined variable, so the price is always 0. The `limit` setting is never enforced because `changed` is never incremented.
- The news line for a new note has only one `%s` placeholder, so the note text itself is not shown.
- After buying a clan system, the "Set up your Mirror System Settings" link goes to `op=settings`, which doesn't exist (should be `csettings`).
- `magicmirror_dohook()` loads its hook file with `require_once`, so only the first hook that fires in a request does anything. For example, on the Gypsy page `footer-gypsy` runs first and the `charstats` mirror link is missing.
- The install SQL uses `TYPE=MyISAM`, which MySQL 5.5+ rejects (needs `ENGINE=`), so the table is not created on modern servers.
- The JavaScript uses old ActiveX/XMLHttpRequest code and the `Page-Enter` meta tag (IE only). It still works in modern browsers through the XMLHttpRequest fallback.
