<?php

addnav("Browse the books", "runmodule.php?module=greatlibrary&op=browse");
if(get_module_setting("adminonly") == 0)
{
	$strText = translate_inline("Open to all would-be scribes");
	addnav("Write your own book", "runmodule.php?module=greatlibrary&op=write");
}
else
{
	$strText = translate_inline("For $strLibraryName staff only");
}
if(get_module_setting("usehooks") == 1)
{
	modulehook("greatmodule_enter");
}
villagenav();

output("As you enter the %s`0 you cannot help but noticed the opulence and", $strLibraryName);
output("general sense of decorum that eminates as an aura from the surrounding");
output("architecture.`n`n");
output("There are many shelves, some of which you note are empty. Aside from this you");
output("notice a room positioned off to one side divided from the main hall by a heavy oaken door.");
output("Upon the door it reads '`%%s`0'.", $strText);

?>