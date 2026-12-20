Module Name:  lumberyard.php
Category:  Forest
Worktitle:  The Lumber Yard
Author:  DaveS  with help from Chris Vorndran
Date: August 1, 2005
Additional Modules for full function:  orchard.php, bakery.php
Module should function without their installation

WARNING: IF YOU ARE UPGRADING FROM PRE 5.0+ VERSIONS YOU NEED TO READ THE SPECIAL NOTES ABOUT CONVERSION!!!

IF YOU REQUIRE WOOD FOR DWELLINGS, PLEASE USE THE NEW DWCOSTWOOD INCLUDED

Credits:
Thanks to Sixf00t4 for the module concept and test server use.
Thanks to Chris with help on the orchard.php interaction programming.

Description:
Fight Bears! Lumber Jacks! Get Poison Ivy! Meet Garden Gnomes!
This is a somewhat involved module that allows players to chop wood.
The module works as a standalone with the wood sold at a setting price.
However, additional modules may be linked for other uses of the wood.

Every so often the Lumber Yard is clear cut.  This requires additional work by
the player to replant the Lumber Yard.

The Orchard hook causes the player to "accidentally" chop down a tree from
a random player's orchard.  (The orchard owner must be at least on the 3rd
tree.)

Version History
v3.31 Settings for rewards added
v3.5 	Orchard XL settings and integration added
v3.51 Char Stats added
v3.52 translated Bear-fight
v3.53 Corrected display bug when completing 2 phases in 1 turn
v3.6  Intregrated translation fixes and orchard fix
v5.0	Efficiency upgrade
v5.01 Fix little bugs. KILL THE BUGS!!!
v5.02 Woah... major debugging.
v5.06 Danbi HoF fix
v5.07 Little bug fixes, translation fixes
v5.08 Significant Allprefs error fixed
v5.2 	Allprefs Editor ability added

Allprefs Editor:
If you would like to make it easier to edit the allprefs, please use the Allprefs Editor.
http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1190

ABOUT CONVERSION:

If you were using the Old lumberyard module (Any version before 5.0), please read on:

Why do you need the conversion?
There are 2 VERY important reasons why you want to use the converter:
1. I have revised the preferences to minimize the number used.  This will decrease the burden to your database. If you do not
use the converter, you will not gain the benefit from this minimization because you have to uninstall the old lumberyard module
to remove those preferences from your database.

2. Using the converter will preserve your settings and preferences from the previous version.


PLEASE walk through this carefully because if you don't, it WILL NOT WORK. If you are confused by these directions, please 
address your concerns on dragonprime before you take these steps.

1. Place the converter in your modules folder
2. Install and Activate the Converter
3. Go and view ANY user's preferences for the Converter.  If you do not do this step, the converter will not copy the data from
the old preferences into the Converter.
4. Uninstall the old lumberyard module.  After you've uninstalled it, remove the files from your module folder.
5. Put the new lumberyard files from this upgrade into your modules folder.
6. Install and Activate the new lumberyard module
7. In the grotto, go to -Converters- and choose "Convert lumberyard".
8. Uninstall the lumberyard converter.  Please be sure to uninstall the lumberyard converter after you have finished since the module
has no further use and will just use up resources.
9. Review the settings to make sure the module is set to your liking.
