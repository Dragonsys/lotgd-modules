# Equipment Shop - GP Professions Bridge

`improbable-island/modules/es_bridge_gp.php` · **Category:** General · **Version:** 1.0.1 · **Author:** White Knight
**Requires:** mysticalshop 3.810 (Eth's Equipment Shop)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A compatibility shim between Eth's Equipment Shop and the GP Professions pack store: when a player buys or wears a weapon or armour from the GP store, it removes the Equipment Shop item they had so the two systems do not stack. A community module, not Island-specific.

## What it does
- After every module page (`footer-runmodule`) it looks at `action` and `item` in the URL. If the action is `buyarmor`/`weararmor` (or `buyweapon`/`wearweapon`), the player's armour (weapon) changed this request and now equals `item`, and the player owns an Equipment Shop item in that slot, then:
  - the Equipment Shop item is destroyed (`mysticalshop_destroyitem`), its buffs reset and stripped (`mysticalshop_resetbuffs`, `mysticalshop_buffs_stripbuff`);
  - the new defence/attack value set by the GP store is restored;
  - a debuglog entry is written.

## Settings
None.

## Player preferences
None.

## Hooks
- `footer-runmodule`: detects GP store purchases and removes the conflicting Equipment Shop item.

## Database & files
Includes `modules/mysticalshop/lib.php` and `modules/mysticalshop_buffs/stripbuff.php` (neither is in this repo).

## Notes
- The hook runs for every module page, not just the GP store, so any module using the same `action`/`item` parameter names could trigger it.
- `es_bridge_gp_install()` does not return true; install and uninstall print `debug()` lines.
- Needs mysticalshop, mysticalshop_buffs and the GP Professions store; nothing Improbable Island-specific.
