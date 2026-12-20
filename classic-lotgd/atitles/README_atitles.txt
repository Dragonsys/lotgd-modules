This module provides alternative, alignment and race based titles,
weapons and armor.

There are separate editors in the Grotto for titles, weapons and armor.

In order for the first (0 DK) title to be active, you need to modify
the core file create.php as follows:

replace

	$title = get_dk_title(0, $sex);

on line 169, with

	$t['dragonkills'] = 0;
	$t['sex'] = $sex;
	$t['title'] = get_dk_title(0, $sex);
	$t = modulehook("change-dk-title", $t);
	$title = $t['title'];

If you have specific race/alignment weapon or armor, matching your level,
it will replace the respective weapon/armor in the shops.
