<?php
function rewardtheshadows_getmoduleinfo(){
	$info = array(
		"name"=>"Reward the Shadows",
		"version"=>"1.7",
		"author"=>"Night",
		"category"=>"Made By Night",
		"download"=>"",
		"settings"=> Array(
			"Reward the Shades Settings,title",
				"attempts"=>"How many times are they allowed to reap a reward?,int|1",
				"mingravefights"=>"Min gravefights to get?,int|2",
				"maxgravefights"=>"Max gravefights to get?,int|4",
				"minfavor"=>"Min favor to get?,int|10",
				"maxfavor"=>"Max favor to get?,int|50",
				"newweapon"=>"Name of the new Weapon?,text|Shadow Sword",
				"newarmor"=>"Mane of the new Armor?,text|Shadow Cape",
			),
		"prefs"=> Array(
			"Reward the Shades User Settings,title",
			"attempts"=>"How many times has the user attempted today?,int|0",
		),
	);
	return $info;
}

function rewardtheshadows_install(){
		module_addhook("footer-shades");
        module_addhook("newday");
 return true;
}

function rewardtheshadows_uninstall(){
	return true;
}

function rewardtheshadows_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "footer-shades":
			addnav("Things to do");
			addnav("Flourishing Spirits","runmodule.php?module=rewardtheshadows");
		break;
		case "newday":
			set_module_pref("attempts",0);
		break;
	}
return $args;    
}

function rewardtheshadows_run(){
	global $session;
	$op = httpget('op');
	page_header("The Flourishing Spirits");
	if ($op==""){
		output("`)You float to a near Mausoleum, seekings a dead adventure.");
		output("As you near the Mausoleum a small voice whispers out to you, `&\"`4Over here... Come over here...`&\"`). Hoping that this is the adventure you are looking for, you float over.");
		output("The voice calls out to you again, tellings you to hurry up. You start to rush over...`n`n As you get there you wonder where the voice is comming from; out of nowhere,");
		output(" a spirit-like hand lands on your ghostly shoulder. `&\"`4Would you care for a small gift...?`&\"`).`nYou sigh, thinking that this would be your big adventure. You nod though, thinking a gift is what you deserve.");
		output("The Spirit begins talking again,  `&\"`4Great! Over my adventures here in the Graveyard and the Shades, I have aquired many things that I have no use for. So I will give you a random box, and in that random box is a gift!`&\"`)");
		output("`n`nDo you take a Gift?");
		tlschema("nav");
		addnav("Yes, Gimmie","runmodule.php?module=rewardtheshadows&op=gimmie");
		addnav("No, Let me Go","shades.php");
		tlschema();
		}else if ($op=="gimmie"){
        if (get_module_pref("attempts") > get_module_setting("attempts")) {
			output("`)Before the Spirit gives you the gift it gives you a strange look.");
			output(" `&\"`4HEY! You have been here already! Begone!`&\"`)");
			output("You rush out of there before the Spirit gets mad...");      
			addnav("To the Shades","shades.php");              
        }else{
			increment_module_pref("attempts");
			switch(e_rand(1,5)){
				case 1:
					output("`)The Spirit looks shocked because you said `&'`!Yes, Gimmie.`&'`) with so much greed in your voice!");
					output("After a few moments the Spirit says, `&\"`4'Gimmie'!? Is that how you talk to a `bSPIRIT`b that is willing to `bGIVE`b you something!?");
					output("I would think not! Begone!\"`)`nFearing the Spirit you should flee to the Shades!");
					tlschema("nav");
					addnav("Flee!","shades.php");
					tlschema();
				break;
				case 2:	
					increment_module_pref("attempts");
					$min = get_module_setting("minfavor");
					$max = get_module_setting("maxfavor");
					$favor = e_rand($min, $max);
					output("The Spirit says, `&\"`4Great. Here is your Box, when you want your Gift, you may open it up and see what you have gotten.`&\"`)");
					output("The Spirit leaves you now to open up your Gift. You wonder to yourself, what could a Spirit collect down here?");
					output("You shrug it off and begin to open up the Gift, the Gift is in a Black Bag and the tissue paper in the bag is Black with White Skulls on it.");
					output("`)`n`nYou reach your hand in to the bag and pull your gift out.");
					output("The gift is a pair of red crystals, as you hold the crystals you feel as though you have more Favor with the Overlord of Death.");
					output("You gain `^%s`) Favor!", $favor);
					$session['user']['deathpower'] += $favor;
					debuglog("gained $favor favor at rewardtheshadows");
					tlschema("nav");
					addnav("The Shades","shades.php");
					tlschema();
				break;	
				case 3:	
					increment_module_pref("attempts");
					$min = get_module_setting("mingravefights");
					$max = get_module_setting("maxgravefights");
					$gravefights = e_rand($min, $max);
					output("The Spirit says, `&\"`4Great. Here is your Box, when you want your Gift, you may open it up and see what you have gotten.`&\"`)");
					output("The Spirit leaves you now to open up your Gift. You wonder to yourself, what could a Spirit collect down here?");
					output("You shrug it off and begin to open up the Gift, the Gift is in a Black Bag and the tissue paper in the bag is Black with White Skulls on it.");
					output("`)`n`nYou reach your hand in to the bag and pull your gift out.");
					output("The gift is a pair of red crystals, as you hold the crystals you feel as though you have more time to Torment the Creatures of the Underworld.");
					output("You gain `^%s`) Torments!", $gravefights);
					$session['user']['gravefights'] += $gravefights;
					debuglog("gained $gravefights gravefights at rewardtheshadows");
					tlschema("nav");
					addnav("The Shades","shades.php");
					tlschema();
				break;	
				case 4:	
					increment_module_pref("attempts");
					$wep = get_module_setting("newweapon");
					output("The Spirit says, `&\"`4Great. Here is your Box, when you want your Gift, you may open it up and see what you have gotten.`&\"`)");
					output("The Spirit leaves you now to open up your Gift. You wonder to yourself, what could a Spirit collect down here?");
					output("You shrug it off and begin to open up the Gift, the Gift is in a Black Bag and the tissue paper in the bag is Black with White Skulls on it.");
					output("`)`n`nYou reach your hand in to the bag and pull your gift out.");
					output("The gift is a %s`)! You swing it around to see if it feels right.");
					output("Your weapon is now a  `^%s`)!", $wep);
					$session['user']['weapon'] == $wep;
					debuglog("weapon is now $wep from rewardtheshadows");
					tlschema("nav");
					addnav("The Shades","shades.php");
					tlschema();
				break;	
				case 5:	
					increment_module_pref("attempts");
					$def = get_module_setting("newarmor");
					output("The Spirit says, `&\"`4Great. Here is your Box, when you want your Gift, you may open it up and see what you have gotten.`&\"`)");
					output("The Spirit leaves you now to open up your Gift. You wonder to yourself, what could a Spirit collect down here?");
					output("You shrug it off and begin to open up the Gift, the Gift is in a Black Bag and the tissue paper in the bag is Black with White Skulls on it.");
					output("`)`n`nYou reach your hand in to the bag and pull your gift out.");
					output("The gift is a %s`)! You put it on to see if it feels right.");
					output("Your armor is now a  `^%s`)!", $def);
					$session['user']['armor'] == $def;
					debuglog("armor is now $def from rewardtheshadows");
					tlschema("nav");
					addnav("The Shades","shades.php");
					tlschema();
				break;			
			}     
		}      
	}
page_footer();
}
?>