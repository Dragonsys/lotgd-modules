<?php 

function news_update(){
	set_module_setting('lastupdate',date("Y-m-d H:i:s",strtotime("+ 300 seconds")));
	}

function news_news(){
			global $session; 
			$userweapon =  $session['user']['weapon'];
			$user= $session['user']['name'];
			$angler = get_module_setting('name');
		    $loc = $session['user']['location'];
			
	
			
			
		$post = array(
			1  => array(" %s hit %s.", $angler,$user),
			2  => array(" %s hates %s.", $angler,$user),
			3  => array(" %s dislikes %s.", $angler,$user),
			4  =>array(" %s is an unfriendly person.", $angler),
			5  =>array(" %s tried to rob the bank.", $angler),
			6  =>array(" Everybody is in fear of %s.", $angler),
			7  =>array(" %s hit %s.", $angler,$user),
			8  =>array(" %s hit %s.", $angler,$user),
			9  =>array(" %s put a bananaskin on the gound",$angler),
			10 =>array(" %s puts on every door a sign with the following content. %s is wated for a crime. Death or alive - for catching you'll get 5000.", $angler,$user),
			12 =>array(" %s destroyed the door of the inn.", $angler),
			13 =>array(" %s destroyed a bench.", $angler), 
			14 =>array(" %s ate fish.", $angler),
			15	=>array(" %s read the latest news.", $angler),
			16 =>array(" %s shot on birds.", $angler),
			18 =>array(" %s climbed on the roof of the bank.",$angler),
			19 =>array(" %s thinks %s may `@look like an idiot and talk like an idiot but don't let that fool you. %s really is an idiot.", $angler,$user,$user),
			20	=>array(" %s kicked %s .", $angler,$user),
			21 =>array(" %s slamed an Ale.", $angler),
			22 =>array(" %s fell asleep.", $angler),
			23 =>array(" %s slaped %s .", $angler,$user),
			24 =>array(" %s took out his weapon Kleiner Taschendrache and made a fire. Two trees were burned donwn.", $angler),
			25	=>array(" %s put a %s is supid sign on %s neck.", $angler,$user,$user),
			26 =>array(" %s laughed about %s.", $angler,$user),
			27 =>array(" %s threw stones at %s. You hear %s screaming. Aua Aua.", $angler,$user, $user),
			28 =>array(" %s took %s s %s and shoved it up his nose. .", $angler,$user, $userweapon),	
			29 =>array(" %s stole %s's weapon %s. You hear %s saying. Give it back or you will be a death Angler.", $angler,$user, $userweapon, $user),
			30	=>array(" %s thinks  %s Is stupid.", $angler,$user),
			31 =>array(" %s gave %s `&a wedgie.",$angler,$user),
			32 =>array(" %s put a kick-me sign on %s's `&back.", $angler,$user),
			33 =>array(" %s has fallen and can't get up.", $angler),
			34 =>array(" %s has fallen and can't get up.", $user),
			35	=>array(" %s wished everybody a bad day.", $angler),	
			36 =>array(" %s poked %s .", $angler,$user),
			37 =>array(" %s menaced %s .", $angler,$user),
			38 =>array(" %s is one of the most hated beeings in this rehion.", $angler,$user),
			39 =>array(" Some people heard, that %s tries to attack %s .", $angler,$user),
			40	=>array(" Some people heard, that %s tries to atack some of the inhabitants.", $angler),
			41 =>array(" %s was heard saying, that he want to destroy everything in this region.", $angler),
			42 =>array(" %s said `@ %s ist a stupid idiot.", $angler,$user),
			43 =>array(" %s is wanted for a crime.", $angler),
			44 =>array(" %s is wanted for many crimes.", $angler),
			45	=>array(" %s plans a duel between himself and %s .", $angler,$user),	
			46 =>array(" %s making terror in you city soon.", $angler),
			47 =>array(" %s pais 50000 Gold to the person whose killing him three times per hour.", $angler),
			48 =>array(" %s broke into a house.", $angler),
			49 =>array(" %s is bad guy of the year.", $angler),
			50	=>array(" %s wasn't able to chatch %s.", $user,$angler),
			51 =>array(" %s was seen in %s.", $angler, $loc),
			52 =>array(" The whole city of %s is in fear of %s.", $loc, $angler),
			53 =>array(" %s was elected to Terrorist of the year.", $angler),
			54 =>array(" %s was seen. Everybody is in fear",$angler),
			55 =>array(" %s catch some fisch.", $angler),
			56 =>array(" %s making fear in your city, too.", $angler),
			57 =>array(" %s. He's evil. He's a devil. He's like a bad dream. But the worst thing is `@ You can't stop him.", $angler),
			58 =>array(" %s was seen in %s. Everybody in this city is in fear.", $angler, $loc),
								);
		
			{
				$rand = e_rand(1,58);
				$news = $post[$rand];
require_once("lib/addnews.php");
call_user_func_array("addnews", $news);
			}
}
?>
