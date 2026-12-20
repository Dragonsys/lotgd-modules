# Das kleine Wesen im Wald (The Little Creature in the Forest)

`classic-lotgd/kleineswesen.php` · **Category:** Forest Specials · **Version:** 1.55 · **Author:** Oliver Wellinghoff
**Requires:** None
**Source:** kleineswesen098.zip from dragonprime-reborn.ca

## Summary
A German-language forest event: the player finds a fingernail-sized creature that looks like a known character, the last player (or NPC) who was shrunk. They can chase it, stomp on it or leave it alone. A player can be shrunk and then rescued or stomped by someone else, which affects their turns next day.

## What it does
- Forest event, weight 100. If the player is the one currently shrunk (setting `verkleinert` equals their login), they get a short "was it a dream?" message and nothing else.
- Choices:
  - **Take it along** (chase): 40% – the player is shrunk instead: +1 charm, +6% experience (if 4 or fewer turns left) or +4%, -4 turns, a news line, and their login becomes `verkleinert`. 40% – they catch and free it: +2–3 gems, +2% experience, -1 turn, +5 alignment. If the creature was a real player, that player gets 3–5 extra turns next day and a mail. 10% – a bag with 600–4900 gold, -1–2 turns. 10% – +1–2 permanent max HP, -1–3 turns.
  - **Stomp it** (-10 alignment): 10% – it escapes, +1 turn. 60% – it is squashed, -1 turn, news line; if it was a real player, they lose 3–5 turns next day and get a nightmare mail. 30% – it throws the player against a tree: HP set to 1, -1 turn.
  - **Leave it alone**: 50% nothing, 30% -1 turn, 20% -2 turns.
- After a rescue or stomp, a random NPC name (Violet, Seth, Cedrik, etc.) becomes the new shrunk creature.
- New day: applies pending turn loss (`zertreten`) or bonus (`gerettet`) with a message.

## Settings
| Setting | Description | Default |
|---|---|---|
| verkleinert | Who is currently shrunk (login or NPC name) | Violet |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| zertreten | Fewer forest fights due to being stomped | 0 |
| gerettet | More forest fights due to being rescued | 0 |

## Hooks
- Event hook `forest` – fixed chance 100.
- `newday` – applies turn penalty or bonus.
- `validatesettings` – registered but not handled.

## Database & files
Looks up `accounts` (hard-coded table name `accounts`, no `db_prefix`) to find the shrunk player's acctid.

## Notes
- All text is German.
- The NPC check that skips the player lookup omits "Cedrik", so when Cedrik is the creature the module looks up a player with login like 'Cedrik' and may give that real player a bonus/penalty and a mail.
- Turn costs are not checked, so turns can go negative.
- Loading the module with `?op=download` in the URL echoes its own source (from a relative path that normally fails). This is harmless but unusual.
- Uses `$session[user]` (bare constant) in one line, which is a fatal error on PHP 8. Works with the `alignment` module if active.
