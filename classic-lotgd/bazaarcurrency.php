<?php

function bazaarcurrency_getmoduleinfo(){
	$prefs = array(
		"Bazaar Witch Garden User Preferences,title",
	);
	//the following code is taken directly from the altcurrency module.
	if (is_module_active("altcurrency")) {	
		if (db_table_exists(db_prefix("altcurrency"))){
			$sql = "SELECT name FROM ".db_prefix("altcurrency");
			$result = db_query($sql);
			for ($i=0;$i<db_num_rows($result);$i++){
				$row = db_fetch_assoc($result);
				$currencyname = $row['name'];
				$prefs[$currencyname] = "How much ".$currencyname." does this player have up for sale?|0";
				$prefs[$currencyname."cost"] = "How much gold does it cost to purchase a(n) ".$currencyname."?|0";
			}
		}
	}
	$info = array(
		"name"=>"Bazaar Alternate Currencies",
		"version"=>"0.9.3",
		"author"=>"Derek",
		"category"=>"Bazaar",
		"download"=>"http://www.green-dragon.uni.cc/BazaarPack.zip",
		"requires"=>array(
			"bazaar"=>"0.9.3|By Derek",
			"altcurrency"=>"3.0|By Lonny Luberts",
		),
		"settings"=>array(
			"Bazaar Witch Garden Settings,title",
			"Please do not uninstall any other Bazaar module unless EVERYONE has sold all of their items for that module or they will be lost,note",
			"enabled"=>"Can players put currencies up for sale at the Bazaar? (players can still buy the ones remaining or they can be removed),bool|1",
		),
		//the prefs are used to store not only the cost of each item but the number currently in the shop.
		"prefs" => $prefs
	);
	return $info;
}

function bazaarcurrency_install(){
	//hook this module into the Bazaar module
	module_addhook("bazaar-shop");
	module_addhook("bazaar-create");
	return true;
}

function bazaarcurrency_uninstall(){
	return true;
}

function bazaarcurrency_dohook($hookname,$args){

	global $session;
	
	switch ($hookname) {
		case "bazaar-shop":
			//this is when a user is browsing an other player's shop
			//**the args are:**
			//$args['nav'], which is the nav that needs to be used. You do have to add this module's file name at the end, so it knows that the link is for this module.
			//$args['id'], which is the player whose shop this player is currently browsing. This isn't needed, but can be used to get info like the name of the 
			
			$exists = false;
			$list = array();
			if (is_module_active("altcurrency")) {
				if (db_table_exists(db_prefix("altcurrency"))){
					$sql = "SELECT name FROM ".db_prefix("altcurrency");
					$result = db_query($sql);
					for ($i=0;$i<db_num_rows($result);$i++){
						$row = db_fetch_assoc($result);
						$currencyname = $row['name'];
						$list[$currencyname] = get_module_pref($currencyname,"bazaarcurrency",$args['id']);
						if ($list[$currencyname] > 0) { $exists = true; }
					}
				}
			}
			
			//check to make sure the player running the shop has some ingredients in the shop for the player to purchase.
			if ($exists) {

				//add the nav to this specific shelf, making sure to add the "bazaarcurrency" onto the end because that is the name of this file.
				addnav("Currency Shelf",$args['nav']."bazaarcurrency");

				//and output text so the player knows what this shelf sells.
				output("One of the shelves of this stand seems to be stocked with many different types of currencies. The sign says, 'Currency Exchange at great prices!'`n`n");

			}
		break;

		case "bazaar-create":
			
			//this is when the player is creating his/her shop
			//**the args are:**
			//$args['addtext'] and $args['removetext'], which are the names of the groups for the navs. Use this instead of "Add an Item" and "Remove an Item".
			//$args['navadd'] and $args['navremove'], which are the navs that needs to be used for adding and removing items to this player's shop. You do have to add this module's file name at the end, so it knows that the link is for this module.
			
			$exists = false;
			$list = array();
			if (is_module_active("altcurrency")) {
				if (db_table_exists(db_prefix("altcurrency"))){
					$sql = "SELECT name FROM ".db_prefix("altcurrency");
					$result = db_query($sql);
					for ($i=0;$i<db_num_rows($result);$i++){
						$row = db_fetch_assoc($result);
						$currencyname = $row['name'];
						$list[$currencyname] = get_module_pref($currencyname);
						if ($list[$currencyname] > 0) { $exists = true; }
					}
				}
			}

			//check to make sure the user is allowed to add more
			if (get_module_setting("enabled") == 1) {
				//add the nav to this shelf's options, making sure to add the "bazaarcurrency" onto the end because that is the name of this file.
				addnav($args['addtext']);
				addnav("Currency Shelf",$args['navadd']."bazaarcurrency");
			}

			//first, check to make sure the player has items to remove

			if ($exists) {
				//and if so, add the link to remove them.
				addnav($args['removetext']);
				addnav("Currency Shelf",$args['navremove']."bazaarcurrency");
			}

			//also output how many ingredients the player has in the shop.
			output("You currently have ");
			foreach($list as $key => $value) {
				output($value." ".$key.", ");
			}
			output("up for sale.`n`n");
		break;

	}

	return $args;
}

//this function is called when a player buys something on this specific shelf. The $id variable is the ID of the player whose shop you're perusing, and the $args variable is normally used to tell what item has been bought, based on which link is clicked in the _shop function.
function bazaarcurrency_buy($id,$args) {
	global $session;

	$argss = explode(';', $args, 2);
	
	if ($session['user']['gold'] < (get_module_pref($argss[1]."cost","bazaarcurrency",$id)*$argss[0])) {
		output("You do not have enough gold to exchange for that currency!");
	} else {
		output("You successfully purchase the item.");
		//since the player has bought an item, take it out of the shop, and add it to his/her inventory.
		set_module_pref($argss[1],get_module_pref($argss[1],"bazaarcurrency",$id)-$argss[0],"bazaarcurrency",$id);
		set_module_pref($argss[1],get_module_pref($argss[1],"altcurrency")+$argss[0],"altcurrency");

		//and remove the gold cost from the player, and give it to the seller.
		$session['user']['gold'] -= (get_module_pref($argss[1]."cost","bazaarcurrency",$id)*$argss[0]);
		set_module_pref("revenue",get_module_pref("revenue","bazaar",$id)+(get_module_pref($argss[1]."cost","bazaarcurrency",$id)*$argss[0]),"bazaar",$id);
	}

}

//this function is called when a player is perusing this module specifically, which we call a "shelf". The $id variable is the ID of the player whose shop you're perusing, and the $nav variable holds the base nav for which to link, save the item that they're buying.
function bazaarcurrency_shop($id,$nav) {
	global $session;

	//add the nav for buying an ingredient. For a more complicated module, you would add different navs for each item to buy, placing the name of the item on the end of the $nav variable. Since there is only one item, I use it for the quantity.
	//Also note the 'get_module_pref("itemcost","bazaarcurrency",$id)' This is getting the cost of the item to place into the nav. Please note that you need the "bazaarcurrency" AND the $id, or it will not function correctly.

	if (is_module_active("altcurrency")) {
		if (db_table_exists(db_prefix("altcurrency"))){
			$sql = "SELECT name FROM ".db_prefix("altcurrency");
			$result = db_query($sql);
			for ($i=0;$i<db_num_rows($result);$i++){
				$row = db_fetch_assoc($result);
				$currencyname = $row['name'];
				$list[$currencyname] = get_module_pref($currencyname,"bazaarcurrency",$id);
				$cost[$currencyname] = get_module_pref($currencyname."cost","bazaarcurrency",$id);
			}
		}
	}
	
	foreach($list as $key => $value) {
		if ($value >= 1) {
			addnav($key);
			addnav("Buy ".$key." (".$cost[$key]." gold)",$nav."1;".$key);
		} if ($value >= 10) {
			addnav("Buy 10 ".$key." (".($cost[$key]*10)." gold)",$nav."10;".$key);
		} if ($value >= 100) {
			addnav("Buy 100 ".$key." (".($cost[$key]*100)." gold)",$nav."100;".$key);
		}
	}

	//and output some text describing the shelf
	output("You look at the shelf of the stall named 'Currencies'. There are many different types of money that are probably used more often in another place.`n`n");
}

//this function runs when the player adds an item to his shop on this shelf. The $args holds the item's name, the $gold holds the gold, and the $num holds the number of items.
function bazaarcurrency_add($args,$gold,$num) {
	global $session;
	set_module_pref($args,get_module_pref($args,"bazaarcurrency")+$num,"bazaarcurrency");
	set_module_pref($args,get_module_pref($args,"altcurrency")-$num,"altcurrency");
	set_module_pref($args."cost",$gold,"bazaarcurrency");
}

//this function is used to show whatever method of selecting the item to add. Since this module only has one item, there is nothing needed here. If you have multiple items you need the user to select from, add a radio or selection box here, and name it 'args'
function bazaarcurrency_addform() {
	global $session;
	output("Which ingredient would you like to add?`n`n");

	//add a form named "args", for the player to choose which ingredient to add
	//also, I am storing them in a temporary variable, then replacing the first occurrence of ">" with "checked>" to make sure that the first one there is always checked.
	$out = "";
	if (is_module_active("altcurrency")) {
		if (db_table_exists(db_prefix("altcurrency"))){
			$sql = "SELECT name FROM ".db_prefix("altcurrency");
			$result = db_query($sql);
			for ($i=0;$i<db_num_rows($result);$i++){
				$row = db_fetch_assoc($result);
				$currencyname = $row['name'];
				$out .= "<input type='radio' name='args' value='".$currencyname."'> ".$currencyname."<br>\n";
			}
		}
	}
	
	rawoutput(preg_replace ("/>/","checked>",$out,1));
}

//this function runs when the player removes an item from his shop on this shelf. The $args holds the item to remove. 
function bazaarcurrency_remove($args,$num) {
	global $session;
	set_module_pref($args,get_module_pref($args,"bazaarcurrency")-$num,"bazaarcurrency");
	set_module_pref($args,get_module_pref($args,"altcurrency")+$num,"altcurrency");
}

//this function is used to show whatever method of selecting the item to remove. Since this module only has one item, there is nothing needed here. If you have multiple items you need the user to select from, add a radio or selection box here, and name it 'args'. You may also only want to put options for items that the player already has in the shop.
function bazaarcurrency_removeform() {
	global $session;
	output("Which ingredient would you like to add?`n`n");

	//add a form named "args", for the player to choose which ingredient to remove
	//also check to make sure the player has them in the shop before removing them.
	//also, I am storing them in a temporary variable, then replacing the first occurrence of ">" with "checked>" to make sure that the first one there is always checked.
	$out = "";
	if (is_module_active("altcurrency")) {
		if (db_table_exists(db_prefix("altcurrency"))){
			$sql = "SELECT name FROM ".db_prefix("altcurrency");
			$result = db_query($sql);
			for ($i=0;$i<db_num_rows($result);$i++){
				$row = db_fetch_assoc($result);
				$currencyname = $row['name'];
				if (get_module_pref($currencyname,"bazaarcurrency") >= 1) {
					$out .= "<input type='radio' name='args' value='".$currencyname."'> ".$currencyname."<br>\n";
				}
			}
		}
	}

	rawoutput(preg_replace ("/>/","checked>",$out,1));

}


//this function is used to make sure the player is not adding more items then he/she has on his/her person. $q is the number the player is trying to take out.
function bazaarcurrency_checkadd($q,$args) {
	global $session;
	if ($q > get_module_pref($args,"altcurrency")) {
		return false;
	}
	return true;
}

//this function is used to make sure the player is not removing more items then he/she has in the shop. $q is the number the player is trying to take out.
function bazaarcurrency_checkremove($q,$args) {
	global $session;
	if ($q > get_module_pref($args,"bazaarcurrency")) {
		return false;
	}
	return true;
}
?>