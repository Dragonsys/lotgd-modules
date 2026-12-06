<?php
//Thanks to SexyCook for the texts, which are way better than my original ones ;)

function dragonmount_getmoduleinfo(){
	$info = array(
		"name"=>"A Dragon Mount",
		"author"=>"Maeher",
		"version"=>"0.4",
		"category"=>"Mounts",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1227",
		"prefs"=>array(
			"flewaway" => "Has the player's current dragon flown away?, bool|0"
	),
		"settings"=>array(
			"fallinlove" => "Probability of the dragon falling in love with the Green Dragon in %, range,0,100,1|15",
			"dragonid" => "ID of the dragon in the mount-table,viewonly"
		)
	);
	return $info;
}

function dragonmount_install(){
	if(!is_module_installed("dragonmount")){
		//module is not installed, so let's check if the mount already exists
		$sql="SELECT mountid FROM " . db_prefix("mounts") . " WHERE mountname='`2B`@arely `2T`@amed `2D`@ragon'";
		$result = db_query($sql);
		if(!db_num_rows($result)){
			//mount doesn't exist yet
			$name = "`2B`@arely `2T`@amed `2D`@ragon";
			$desc = addslashes("This wild beast is barely tamed. The dragon hatched from an egg cared by humans, yet it has a  strong will and will only obey as long as it respects its master. As you think about it, you realize that it would make a perfect mate for the Green Dragon, the mighty creature you are going to hunt down.");
			$category = "Dragons";
			$buff = array(
			"name" => "`2B`@arely `2T`@amed `2D`@ragon",
			"rounds" => -1,
			"minioncount" => "1",
			"minbadguydamage" => 0,
			"maxbadguydamage" => "ceil(((log(<dragonkills>+1)+1)*<level>)/2)",
			"effectmsg" => "`@The mighty dragon by your side spews hot flames at {badguy}`@ and burns him for `^{damage}`@ damage.`0",
			"effectnodmgmsg" => "`@The mighty dragon by your side spews hot flames but `\$MISSES`@ {badguy}`@ and sets fire to a few nearby trees.`0",
			"effectfailmsg" => "`@You wonder why your dragon doesn't attack {badguy}`@, but there is nothing you can do about it right now.`0",
			"badguyatkmod" => 0.9,
			"schema" => "module-dragonmount"
			);
			$buff = addslashes(serialize($buff));
			$costgems = 120;
			$costgold = 30000;
			$active = 1;
			$forestfights = 9;
			$newday = addslashes("At the break of dawn you see your dragon still sleeping just a few meters away from the campfire. Some noise in the forest wakes it up, it stretches its neck up high and yawns. The sun caresses the dragon's scales, creating a colorful glister from head to tail. Standing up, the dragon streches its legs and flexes its powerful muscles. With a thump, it unfurls its sparkling wings, raining morning dew all around it. Although it still seems a bit tired, you are sure it is ready to protect you against any danger the day might hold.");
			$recharge = addslashes("You had just decided that you don't have the time to rest, when your dragon suddently turns its head. Smelling something it might enjoy for supper, the dragon quickly flies off with a joyful cry. You know your dragon well enough not to try to call it back. You'll just have to wait for it to return.`0");
			$partrecharge = addslashes("You sit down and let your dragon lay its head on your lap for a while. After a couple of moments you hear it purr during its short cat nap.`0");
			$dkcost = 20;
			$sql = "INSERT INTO " . db_prefix("mounts") . "  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge,mountdkcost) VALUES ('$name','$desc','$category','$buff',$costgems,$costgold,$active,$forestfights,'$newday','$recharge','$partrecharge', $dkcost)";
			db_query($sql);
			if(db_affected_rows()){
				output("`@Installed Dragon Mount!`n");
				$sql="SELECT mountid FROM " . db_prefix("mounts") . " WHERE mountname='`2B`@arely `2T`@amed `2D`@ragon'";
				$result = db_query($sql);
				$row = db_fetch_assoc($result);
				set_module_setting("dragonid",$row['mountid']);
			}else{
				output("`\$Failed to install Dragon Mount!`n");
			}
		}else{
			$row = db_fetch_assoc($result);
			set_module_setting("dragonid",$row['mountid']);
		}
	}
	module_addhook("buffdragon");//Hook when entering the cave... guess we have to make a redirect here in case of LOVE :)
	module_addhook("footer-stables");//Check some requirements for showing the nav
	module_addhook("boughtmount");//NEVER try to sell a dragon!
	module_addhook("soldmount");//NEVER try to sell a dragon!
	module_addeventhook("forest","return ((get_module_pref(\"flewaway\",\"dragonmount\") || \$session['user']['hashorse']==get_module_setting(\"dragonid\",\"dragonmount\"))?100:0);");//eventhook to let dragon fly away
	return true;
}

function dragonmount_uninstall(){
	if(get_module_setting("dragonid")!=""){
		$sql = "DELETE FROM " . db_prefix("mounts") . " WHERE mountid = " . get_module_setting("dragonid");
		db_query($sql);
	}
	return true;
}

function dragonmount_dohook($hookname, $args){
	global $session;
	switch($hookname){
		case "buffdragon":
			if($session['user']['hashorse']==get_module_setting("dragonid") && e_rand(0,99) < get_module_setting("fallinlove")){
				//dragon falls in love
				redirect("runmodule.php?module=dragonmount&op=love");
			}
			break;
		case "footer-stables": //can't use the more proper hook stables-nav as var hashorse may change after that hook is executed
			if(get_module_pref("flewaway") || $session['user']['hashorse']==get_module_setting("dragonid")){
				blocknav("stables.php?op=examine&id=" . get_module_setting("dragonid"));
			}
			break;
		case "boughtmount":
			$sql = "SELECT hashorse FROM " . db_prefix("accounts") . " WHERE acctid = ". $session['user']['acctid'] . " AND hashorse = " . get_module_setting("dragonid");
			$result = db_query($sql);
			if(db_num_rows($result) > 0){
				redirect("runmodule.php?module=dragonmount&op=stable");
			}
			break;
		case "soldmount":
			$sql = "SELECT hashorse FROM " . db_prefix("accounts") . " WHERE acctid = ". $session['user']['acctid'] . " AND hashorse = " . get_module_setting("dragonid");
			$result = db_query($sql);
			if(db_num_rows($result) > 0){
				redirect("runmodule.php?module=dragonmount&op=stable");
			}
			break;
	}
	return $args;
}

function dragonmount_run(){
	global $session;
	switch(httpget("op")){
		case "love":
			//dragon falls in love with the Green Dragon and attacks player
			page_header("Love");
			output("`@Your pet dragon flies gracefully through a ceiling opening into the Green Dragon's lair.");
			output("`@You follow it quietly but almost bump into its back when it suddently stops.");
			output("`@Looking over the unfurled wings, you can spot the Green Dragon fast asleep.`n");
			output("`@You give your dragon a nudge and sign it to continue to move quietly, but it hardly notices you.");
			output("`@Without blinking, your dragon's eyes keep on absorbing the image of the Green Dragon's mighty chest rising and falling, the small puffs of smoke rising from the sleeping dragon's nostrils and the colorful plays of light on the its scales.`n");
			output("`@You are a bit puzzled, but you are here to kill an evil beast, so you draw your %s and prepare yourself to attack.`n`n", $session['user']['weapon']);
			output("`@The drawing of your weapon suddenly ends your creature's trance.");
			output("`4The smaller dragon's head snaps in your direction, its eyes full of rage as it looks at your weapon.");
			output("`4Your creature jumps in front of you, blocking the path to the Green Dragon.");
			output("`4You stare at it surprised at this strange reaction.");
			output("`4Understanding slowly dawns on you, while your dragon puffs smoke and hisses at you: It fell in love with the giant green beast you came here to kill.");
			output("`4You start to retreat carefuly, but get pushed by your dragon unwillingly against a wall.");
			output("`4There is no way back now, you will have to fight your own mount to get through to the Green Dragon.");
			strip_buff("mount");
			$session['user']['hashorse']=0;
			$badguy = dragonmount_badguy("`4C`\$laws, `4F`\$ire and `4L`\$ove");
			$session['user']['badguy'] = createstring($badguy);
			httpset("ret","love", true);
			break;
		case "stable":
			//the dragon feels betrayed when the player tries to sell it
			page_header("Betrayal");
			output("`@You pull the dragon's reins towards the stable boy, but halfway through a strong pull by the dragon almost makes you fall on your back.");
			output("`@The huge creature hisses angrily and shakes its head, riping the reins from your graps and thus freeing itself.");
			output("`@You look up right into the dragon's large dark eyes, which are filled with `4dismay and anger`@.");
			output("`@Muscles twitch in the mighty beast's snout.");
			output("`@You finally realize how intelligent the proud creature actually is.");
			output("`@It did not follow you as an owned pet, but accompanied you out of friendship and respect.");
			output("`@It would never do something it wouldn't want to, careless of how much you would force it to.`n");
			output("`@And now you are trying to get rid of it for a couple of coins.");
			output("`@After fighting by your side for so long, after keeping you alive and caring for you, you stab the dragon's feelings with the poisoned dagger of `4BETRAYAL`@!");
			output("`@In the dragons deep dark eyes you see `4sadness`@ change to `4anger`@.");
			output("`@Looking at the petrified stable boy the anger changes to `4hate`@.");
			output("`@The dragon looks once again at you and a cold shiver runs through your back as you sense an `4unstoppable rage`@.`n`n");
			output("`@It is too late for an apology now, the dragon attacks!`n");
			$badguy = dragonmount_badguy("`4C`\$laws, `4F`\$ire and `4B`\$etrayed `4L`\$oyalty");
			$session['user']['badguy'] = createstring($badguy);
			httpset("ret","stable", true);
			break;
		case "fight":
			page_header("Fight");
			break;
	}
	require("battle.php");
	if($victory){
		//You just defeated the dragon
		output("`eWith one last hit of your %s, the scarred, bleeding dragon finally falls to the ground.", $session['user']['weapon']);
		output("`eThe once beautiful colored scales slowly tarnish, the rumbling sound of the dragon's breathing turns into a desperate wheeze and no smoke rises anymore from the dragon's snout.`n");
		output("`eYou approach your mortally wounded mount and kneel on a pool of thick red blood.");
		output("`eAs you hold its head up it looks at you with eyes that show no regrets.");
		output("`eYou caress the dragon's snout as it gives its last breath and you realize how much you liked it as a friend.`n");
		$ret = httpget("ret");
		if($ret == "love"){
			//player will have to face the green one after killing his mount
			output("`eWith tears crawling down your face, you close your friend's dead eyes as a token of your esteem.`n");
			output("`eCrouching beside the corpse, you hear something from deep down in the cave and realize that you must have attracted the `@Green Dragon`e's attention.");
			addnav("Face up the Green Dragon", "dragon.php");
		}elseif($ret == "stable"){
			//player just killed his dragon in the stable
			output("`eYou can't understand anymore why you would want to get rid of such a faithful and caring companion.`n");
			output("`eWhen a water drop falls on the dead dragon's snout you notice that you are crying. Not holding back, your salty tears wash over the pain and sorrow on your face");
			//player exchanged dragon for another mount
			if($session['user']['hashorse'] > 0){
				require_once("lib/mountname.php");
				list($name, $lcname) = getmountname();
				output(" and you hardly notice %s`e nudging your arm.", $name);
			}else{
				//player sold the dragon
				output_notl(".");
			}
			addnav("Return to the Stables", "stables.php");
		}
	}elseif($defeat){
		//player is dead
		$ret = httpget("ret");
		if($ret == "love"){
			//player was killed by the dragon in the Green Dragon's cave
			output("`E`n`nAs your consciousness fades and your spirit slowly drifts to the shades, you catch a last glimpse of both dragons fondly looking at each other.");
			output("`EAnother warrior will have to destroy the eggs that these two dragons will father.");
			addnav("To the Shades", "shades.php");
		}elseif($ret == "stable"){
			//player was defeated by the dragon in the stable
			$session['user']['alive'] = true;
			$session['user']['hitpoints'] = 2;
			output("`e`n`nWith one last slash of its talons, the dragon sends you flying backwards to the ground.");
			output("`eYour weapons fall just barely out of reach, but with the dragon above of you, there's no time to try to grab them.`n");
			output("`e`n`nNearly dead and without your weapons - `4defenseless!`e - you close your eyes and brace yourself for the killing blow.`n");
			output("`eIn your last thought you hope for a quick stab to the neck, instead of a slow and painful incineration.`n");
			output("`eStanding before you, its hot breath burning your face, the dragon fails to finish you.");
			output("`eYou slowly open your eyes and find in its expression no more anger or rage, just sadness.");
			output("`eRemembering the good times you both had, the intelligent and proud creature decides to spare your life.`n");
			output("`eThe strong willed dragon, which forgave you for the many mistakes you made while it accompanied you during your adventures, proves his open heartedness one last time and forgives once more.");
			output("`eThe beast, which you just tried to get rid of like an used toy or dirty piece of garnment, shows you more humanity than you can ever hope to have.`n`n");
			output("`eIt slowly backs away from you and turns around.");
			output("`eThe dragon opens its large wings, showing you the bloody gashes you inflicted upon them.");
			output("`eWith one last sad glance over its shoulder, it throws itself into the air and flies away with a bitter cry.`n");
			output("`eYou watch it rise into the sky, getting smaller and smaller, until it disappeares over the distant hills.");
			addnav("Return to the Stables", "stables.php");
		}
	}else{
		//fight continues
		require_once("lib/fightnav.php");
		fightnav(true,false,"runmodule.php?module=dragonmount&ret=".httpget("ret"));
	}
	page_footer();
}

function dragonmount_runevent($type){
	global $session;
	$session['user']['specialinc'] = "module:dragonmount";
	$battle = false;
	switch(httpget("op")){
		case "":
			if(get_module_pref("flewaway")){
				set_module_pref("flewaway",0);
				//The dragon that flew away returns
				output("`@Suddely you hear something in the air.");
				output("`@You turn to the sound and see your dragon, which once flew away, landing nearby.`n");
				output("`@A bit older and with healed wounds, the dragon looks even more majestic than before.");
				if($session['user']['hashorse']>0){
					//player has bought a new mount
					output("`@Sniffing loudly, the creature slowly approaches you.");
					output("`@It seems to be happy to see you again.`n`n");
					//dragon kills player's new mount
					require_once("lib/mountname.php");
					list($name, $lcname) = getmountname();
					output("`4Then - it beholds %s`4, stops and looks at you hurt, dismayed and then furious.`n", $name);
					output("`4The beast jumps forward, hits its claws into %s`4's back and beheads it with one powerful bite.`n`n", $name);
					$session['user']['hashorse']=0;
					strip_buff("mount");
					if(e_rand(0,1)){
						output("`eAs the dragon looks once again at you, you can see its anger fade.");
						output("`eIts eyes become two sad deep black seas.");
						output("`eIt seems as hurt as it can ever be.");
						output("`eIt cherishes you, but you betrayed it by replacing it with such a lowly beast.`n");
						output("`eWith one last sad glance over its shoulder, it throws itself into the air and flies away once more.");
						output("`eYou are sure it will never return.");
						output("`eYou feel saddened for having lost your current mount, but feel worse for not beeing able to keep the loyal matured dragon.");
						//dragon flies away very sad
						$session['user']['specialinc'] = "";
						require_once("lib/forest.php");
						forest(true);
					}else{
						output("`4Dripping `\$blood`4 from its snout, the dragon looks once more at you lost in its rage.");
						output("`4Giving you no chance to ready yourself, it throws itself at you with every intention of killing you.`n`n");
						//dragon attacks player angrily
						$badguy = dragonmount_badguy("`4C`\$laws, `4F`\$ire and `4A`\$nger");
						$session['user']['badguy'] = createstring($badguy);
						$battle=true;
					}
				}else{
					output("`@The dragon approaches you enough to let you touch it.");
					output("`@You lovingly pat its neck, as you once did when it was your loyal mount.`n");
					output("`rThe dragon throws itself at you and makes you fall to the ground.");
					output("`rIt lays its head on your lap and purs.");
					output("`rIt's finally back home.");
					//Dragon returns
					$id = get_module_setting("dragonid");
					$session['user']['hashorse']=$id;
					global $playermount;
					$playermount = getmount($id);
					apply_buff("mount",unserialize($playermount['mountbuff']));
					$session['user']['specialinc'] = "";
				}
			}elseif($session['user']['hashorse']==get_module_setting("dragonid")){
				//event: dragon just flies away
				output("`@Arriving at a large canyon, your dragon suddently stops and starts sniffing, just as if it had scented something for supper.`n");
				output("`@Spreading its large wings, it flaps them so hard you're blown right off your feet.n");
				output("`@The dragon soars into the sky, diving back into the ground somewhere on the other side of the canyon.");
				output("`@You wait for some time, but after a couple of hours decide to look for a way around the canyon.");
				output("`@It may take a while to find your dragon, or for that untrustworthy brute to find its way back to you.");
				strip_buff("mount");
				$session['user']['hashorse']=0;
				set_module_pref("flewaway",1);
				$session['user']['specialinc'] = "";
			}else{
				//no idea how player got here, race condition or something
				$session['user']['specialinc'] = "";
				redirect("forest.php?op=search&type=".httpget("type"));
			}
			break;
		case "fight":
			$battle = true;
			break;
	}
	if($battle){
		require("battle.php");
		if($victory){
			//player killed the dragon when attacked after the dragon returns
			output("`e`n`nYou approach the mortally wounded dragon and kneel on a pool of thick red blood.");
			output("`eAs you hold its head up, it looks at you with sad eyes.");
			output("`eYou caress the dragons snout as it gives its last breath and realize how much you actually liked it.");
			output("You start crying, shedding tears for having had to kill such a loyal friend and stroke the dead dragon's head, asking for forgiveness for your betrayal.");
			$session['user']['specialinc'] = "";
		}elseif($defeat){
			//player was killed by the dragon when it returned
			output("`n`n`4As your consciousness fades away and your spirit slowly drifts to the shades, you catch a last glimpse of the creature that was once your `efriend`4.`n");
			output("`4While it remained loyal to you, you broke its trust by getting some lowly beast to replace it.`n`n");
			output("`tIt will surely regret having killed you in a few hours time, but it was too enraged about your betrayal to control itself.");
			$session['user']['specialinc'] = "";
			addnav("To the Shades", "shades.php");
		}else{
			//fight continues
			require_once("lib/fightnav.php");
			fightnav(true,false);
		}
	}
}

function dragonmount_badguy($weapon="`4C`\$laws and `4F`\$ire"){
	global $session;
	$badguy = array(
	"creaturename"=>translate_inline("`2B`@arely `2T`@amed `2D`@ragon"),
	"creaturelevel"=>$session['user']['level']+2,
	"creatureweapon"=>translate_inline($weapon),
	"creatureattack"=>e_rand(ceil($session['user']['level']/3*2))+$session['user']['attack'],
	"creaturedefense"=>e_rand(ceil($session['user']['level']/3*2))+$session['user']['defense'],
	"creaturehealth"=>e_rand($session['user']['level']*25)+$session['user']['maxhitpoints'],
	"creaturegold"=>0,
	"diddamage"=>0,
	"type"=>"mount");
	return $badguy;
}
?>