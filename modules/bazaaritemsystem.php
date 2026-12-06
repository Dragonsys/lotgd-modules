<?php

function bazaaritemsystem_getmoduleinfo(){
	$info = array(
		"name"=>"Bazaar Item System",
		"version"=>"0.9.3",
		"author"=>"Derek",
		"category"=>"Bazaar",
		"download"=>"http://www.green-dragon.uni.cc/BazaarPack.zip",
		"requires"=>array(
			"bazaar"=>"0.9.3|By Derek",
			"inventory"=>"2.0|By Christian Rutsch",
		),
		"settings"=>array(
			"Bazaar Item System Settings,title",
			"Please do not uninstall any other Bazaar module unless EVERYONE has sold all of their items for that module or they will be lost,note",
			"enabled"=>"Can players put items from the Item System up for sale at the Bazaar? (players can still buy the ones remaining or they can be removed),bool|1",
		),
		//the prefs are used to store not only the cost of each item but the number currently in the shop.
		"prefs"=>array(
			"Bazaar Item System User Preferences,title",
			"Note: Please edit with caution. Consider using the Allprefs Editor instead.,note",
			"allitems"=>"Items up for sale,textarea|a:0:{}",
			"allprices"=>"Prices of the items up for sale,textarea|a:0:{}",
		),
	);
	return $info;
}

function bazaaritemsystem_install(){
	//hook this module into the Bazaar module
	module_addhook("bazaar-shop");
	module_addhook("bazaar-create");
	return true;
}

function bazaaritemsystem_uninstall(){
	return true;
}

function bazaaritemsystem_dohook($hookname,$args){

	global $session;
	switch ($hookname) {
		case "bazaar-shop":
			//this is when a user is browsing an other player's shop
			//**the args are:**
			//$args['nav'], which is the nav that needs to be used. You do have to add this module's file name at the end, so it knows that the link is for this module.
			//$args['id'], which is the player whose shop this player is currently browsing. This isn't needed, but can be used to get info like the name of the 

			//open the settings
			$allitems = unserialize(get_module_pref('allitems','bazaaritemsystem',$args['id']));
			//check to make sure the player running the shop has some ingredients in the shop for the player to purchase.
			if (count($allitems) > 0) {

				//add the nav to this specific shelf, making sure to add the "bazaaritemsystem" onto the end because that is the name of this file.
				addnav("General Shelf",$args['nav']."bazaaritemsystem");

				//and output text so the player knows what this shelf sells.
				output("One of the shelves of this stand seems to be stocked with many different types and sorts of items, which don't seem to have much in common. The sign says, 'General items of any kind!'`n`n");

			}
		break;

		case "bazaar-create":
			//this is when the player is creating his/her shop
			//**the args are:**
			//$args['addtext'] and $args['removetext'], which are the names of the groups for the navs. Use this instead of "Add an Item" and "Remove an Item".
			//$args['navadd'] and $args['navremove'], which are the navs that needs to be used for adding and removing items to this player's shop. You do have to add this module's file name at the end, so it knows that the link is for this module.

			//check to make sure the user is allowed to add more
			if (get_module_setting("enabled") == 1) {
				//add the nav to this shelf's options, making sure to add the "bazaaritemsystem" onto the end because that is the name of this file.
				addnav($args['addtext']);
				addnav("General Shelf",$args['navadd']."bazaaritemsystem");
			}

			//open the settings
			$allitems = unserialize(get_module_pref('allitems','bazaaritemsystem'));
			//first, check to make sure the player has items to remove
			if (count($allitems) > 0) {
				//and if so, add the link to remove them.
				addnav($args['removetext']);
				addnav("General Shelf",$args['navremove']."bazaaritemsystem");
			}

			//also output how many ingredients the player has in the shop.
			output("You currently have ");
			foreach($allitems as $key => $value) {
				output($value." ".$key.", ");
			}
			output("up for sale.`n`n");
		break;

	}

	return $args;
}

//this function is called when a player buys something on this specific shelf. The $id variable is the ID of the player whose shop you're perusing, and the $args variable is normally used to tell what item has been bought, based on which link is clicked in the _shop function.
function bazaaritemsystem_buy($id,$args) {
	global $session;
	require_once("lib/itemhandler.php");
	
	//open the prefs
	$allitems = unserialize(get_module_pref('allitems','bazaaritemsystem',$id));
	$allprices = unserialize(get_module_pref('allprices','bazaaritemsystem',$id));

	if ($session['user']['gold'] < $allprices[$args]) {
		output("You do not have enough money to purchase that item!");
	} else {	
		//since the player has bought an item, take it out of the shop, and add it to his/her inventory.
		$allitems[$args]--;
		add_item($args, 1);
	
		//and remove the gold cost from the player, and give it to the seller.
		$session['user']['gold'] -= $allprices[$args];
		set_module_pref("revenue",get_module_pref("revenue","bazaar",$id)+$allprices[$args],"bazaar",$id);
	
		if ($allitems[$args] < 1) { unset($allitems[$args]); unset($allprices[$args]); }
	
		output("`n`nYou walk up to the stall to do business. You get right to it, saying you would like a %s. You give up %s gold, and you are handed your new %s. You give thanks for the new item, and you go on your way.",$args,$allprices[$args],$args);
	
		//and save the prefs
		set_module_pref('allitems',serialize($allitems),'bazaaritemsystem',$id);
		set_module_pref('allprices',serialize($allprices),'bazaaritemsystem',$id);
	}
}

//this function is called when a player is perusing this module specifically, which we call a "shelf". The $id variable is the ID of the player whose shop you're perusing, and the $nav variable holds the base nav for which to link, save the item that they're buying.
function bazaaritemsystem_shop($id,$nav) {
	global $session;
	require_once("lib/itemhandler.php");

	//add the nav for buying an ingredient. For a more complicated module, you would add different navs for each item to buy, placing the name of the item on the end of the $nav variable. Since there is only one item, I use it for the quantity.
	//Please note that you need the "bazaaritemsystem" AND the $id, or it will not function correctly.

	//open the prefs
	$allprices = unserialize(get_module_pref('allprices','bazaaritemsystem',$id));

	//and add the navs
	foreach($allprices as $key => $value) {
		addnav("Buy ".$key." (".$value." gold)",$nav.$key);
	}

	//and output some text describing the shelf
	output("You look at the center shelf of the stall. There are many different types of items obviously gathered from different regions across the land.`n`n");
}

//this function runs when the player adds an item to his shop on this shelf. The $args holds the item's name, the $gold holds the gold, and the $num holds the number of items.
function bazaaritemsystem_add($args,$gold,$num) {
	global $session;
	require_once("lib/itemhandler.php");
	
	//open the prefs
	$allitems = unserialize(get_module_pref('allitems','bazaaritemsystem'));
	$allprices = unserialize(get_module_pref('allprices','bazaaritemsystem'));
	
	//set the values
	$allitems[$args]+=$num;
	remove_item($args, $num);
	$allprices[$args] = intval($gold);

	output("`n`nYou successfully add %s %s to your stall, with a sign saying %s gold.",$num,$args,$gold);
	
	//and save the prefs
	set_module_pref('allitems',serialize($allitems),'bazaaritemsystem');
	set_module_pref('allprices',serialize($allprices),'bazaaritemsystem');
}

//this function is used to show whatever method of selecting the item to add. Since this module only has one item, there is nothing needed here. If you have multiple items you need the user to select from, add a radio or selection box here, and name it 'args'
function bazaaritemsystem_addform() {
	global $session;
	require_once("lib/itemhandler.php");
	output("Which ingredient would you like to add?`n`n");

	//add a form named "args", for the player to choose which ingredient to add
	output("Name of the itemt to add: ");
	rawoutput("<input type='text' name='args' value='Enter item name here.'>");

}

//this function runs when the player removes an item from his shop on this shelf. The $args holds the item to remove. 
function bazaaritemsystem_remove($args,$num) {
	global $session;
	require_once("lib/itemhandler.php");
	
	//open the prefs
	$allitems = unserialize(get_module_pref('allitems','bazaaritemsystem'));
	$allprices = unserialize(get_module_pref('allprices','bazaaritemsystem'));
	
	//set the values
	$allitems[$args]-=$num;
	if ($allitems[$args] < 1) { unset($allitems[$args]); unset($allprices[$args]); }
	add_item($args, $num);

	output("`n`nYou successfully remove %s %s.",$num,$args);
	
	//and save the prefs
	set_module_pref('allitems',serialize($allitems),'bazaaritemsystem');
	set_module_pref('allprices',serialize($allprices),'bazaaritemsystem');
}

//this function is used to show whatever method of selecting the item to remove. Since this module only has one item, there is nothing needed here. If you have multiple items you need the user to select from, add a radio or selection box here, and name it 'args'. You may also only want to put options for items that the player already has in the shop.
function bazaaritemsystem_removeform() {
	global $session;
	require_once("lib/itemhandler.php");
	output("Which ingredient would you like to add?`n`n");

	//add a form named "args", for the player to choose which ingredient to remove
	//also check to make sure the player has them in the shop before removing them.
	//also, I am storing them in a temporary variable, then replacing the first occurrence of ">" with "checked>" to make sure that the first one there is always checked.
	$out = "";
	
	//open the prefs
	$allitems = unserialize(get_module_pref('allitems','bazaaritemsystem'));
	
	foreach($allitems as $key => $value) {
		$out .= "<input type='radio' name='args' value='".$key."'> ".$key."<br>\n";
	}
	
	rawoutput(preg_replace ("/>/","checked>",$out,1));

}


//this function is used to make sure the player is not adding more items then he/she has on his/her person. $q is the number the player is trying to take out.
function bazaaritemsystem_checkadd($q,$args) {
	global $session;
	require_once("lib/itemhandler.php");
	if ($q > check_qty($args)) {
		return false;
	}
	return true;
}

//this function is used to make sure the player is not removing more items then he/she has in the shop. $q is the number the player is trying to take out.
function bazaaritemsystem_checkremove($q,$args) {
	global $session;
	require_once("lib/itemhandler.php");
	
	$allitems = unserialize(get_module_pref('allitems','bazaaritemsystem'));
	if ($q > $allitems[$args]) {
		return false;
	}
	return true;
}
?>