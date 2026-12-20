This package includes 2 unique modules that help make life easier for administrators and coders
that are using modules with the Allprefs system.

The Allprefs Editor by DaveS:

If you are using any of the following modules, this module will simplify user editing:

Bakery V5.2+
Cartographer Modularized V5.2+
Color World V5.2+
Deck of Many Things V5.2+
Doppleganger V5.2+
Jobs Plus V5.2+
Lost Ruins V5.2+
Lumberyard V5.2+
Marriage Expanded V5.2+
Metalmine V5.2+
Music Shop V5.2+
Ocean Quest V5.2+
Fruit Orchard XL V5.2+
Quarry V5.2+
Ruin World 1 V5.2+
Ruin World 2 V5.2+
Ruin World 3 V5.2+
Secret Order of Masons V5.2+
Tree Guard V5.2+
Trading Modified V5.2+

Superusers with Edit User access will be able to access the Allprefs Editor from the Grotto or
the Edit User Page. The modules will display the preferences broken down by description and
easy to edit.


/lib/allprefs.php by Danbi:

Place the folder "lib" into your modules folder. This file allows module writers who refer to an
allpref to use the standard get, set, increment, and clear functions. 

If you are referring to an allpref, do the following:

1.  Include the following in your module:
require_once("modules/lib/allprefs.php");

2.  Refer to the allpref replacing the standard "pref" with "allpref":
GET:
	$squares=get_module_pref("squares","lumberyard");
	becomes:
	$squares=get_module_allpref("squares","lumberyard");

SET:
	set_module_pref("squares",6,"lumberyard");
	becomes:
	set_module_allpref("squares",6,"lumberyard");

INCREMENT:
	increment_module_pref("squares",-1,"lumberyard");
	becomes:
	increment_module_allpref("squares",-1,"lumberyard");

CLEAR:
	clear_module_pref("squares","lumberyard");
	becomes:
	clear_module_allpref("squares","lumberyard");