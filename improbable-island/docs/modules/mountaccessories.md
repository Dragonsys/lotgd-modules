# Mount Accessories - Core

`improbable-island/modules/backup/mountaccessories.php` · **Category:** Mount Accessories · **Version:** 20090113 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
An older (backup) copy of Improbable Island's mount accessories system: admins define add-ons for specific mounts (with gold/gem prices, extra turns and a combat buff), and players buy them in the stables. Accessories are lost when the mount is sold or replaced. It uses only stock core hooks and would mostly run on a stock server, but this copy sits in `modules/backup/` and its include path expects `modules/mountaccessories/lib.php`, so the files must be moved before it can load. Improbable Island later replaced it with iitems_mountaccessories.

## What it does
**Players**:
- **Stables** (`stables-nav`): with a mount, **Browse Mount Accessories** lists accessories defined for the current mount (not hidden, not already owned) with display name, gold and gem cost and description.
- **Buy** checks and deducts gold and gems, copies the accessory definition into the player's pref and applies its buff immediately.
- **New day**: every owned accessory's buff is re-applied, its `turns` added to the player's turns, and its `newdaymsg` shown.
- **Buying or selling a mount** strips all accessories and their buffs (Merick keeps them) and offers the browse link for the new mount.
- **Character stats**: an "Equipment Info > Mount Accessories" line lists owned accessories.

**Admins** (superuser grotto **Edit Mount Accessories**):
- A text editor per accessory using `key=>value;;key=>value` lines, plus create and delete pages. The page lists mount ids and the supported keys: `mountid`, `displayname`, `description`, `goldcost`, `gemcost`, `hidefromstables`, `newdaymsg`, `turns`, and buff fields `buffname`, `buffrounds`, `buffwearoffmsg`, `buffeffectmsg`, `buffnodmgmsg`, `buffeffectfailmsg`, `buffatkmod`, `buffdefmod`, `buffinvulnerable`, `buffregen`, `buffminioncount`, `buffmin/maxbadguydamage`, `buffmin/maxgoodguydamage`, `bufflifetap`, `buffdamageshield`, `buffbadguydmgmod`, `buffbadguyatkmod`, `buffbadguydefmod`.

## Settings
| Setting | Description | Default |
|---|---|---|
| accessories | Serialized array of all accessory definitions (view only; edited through the editor) | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| accessories | Player's current mount accessories (full copies of the definitions) | array() |

## Hooks
- `stables-nav` – Browse link.
- `boughtmount`, `soldmount` – strip accessories.
- `newday` – re-apply accessories and add turns.
- `charstats` – accessory list.
- `superuser` – editor link.

Raises `mountaccessories_apply_accessory` (with the accessory array) and `mountaccessories_strip_accessories` (with the accessory key) for add-on modules such as mountaccessoriesstamina.

## Database & files
No tables. Helper `backup/mountaccessories/lib.php` (list, give, take money, apply, strip functions).

## Notes
- This is a backup copy: `require_once "modules/mountaccessories/lib.php"` does not match its location in `modules/backup/`. The current Improbable Island equivalent is iitems_mountaccessories.
- The admin ops do not check superuser flags; they depend on the grotto link, which any superuser sees. Buff fields such as `buffregen` and damage values are evaluated as expressions by the core buff code, so anyone with grotto access can effectively inject code through them.
- `strip_accessories()` uses an undefined `$userid`; it works only because it falls back to the current player.
- The editor's Save `<input>` tags are missing their closing `>`, and editing an accessory whose key contains a space turns it into an underscore in the form field (the save converts underscores back to spaces, so keys with real underscores are changed).
- Accessory buffs are applied without a translation schema and with empty fields for anything not set.
