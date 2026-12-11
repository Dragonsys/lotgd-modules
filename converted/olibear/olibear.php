<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function olibear_getmoduleinfo()
{
 $info = array(
	"name"=>"Oli the Dancing Bear",
	"author"=>"`2Oliver Brendel`0<br>Converted by Eric Baugh",
	"version"=>"2.0.1",
	"category"=>"Forest Specials",
	"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/olibear/olibear.zip",
	"settings"=>array(
	"Oli the Dancing Bear - Settings,title",
	"loss"=>"Experience lost to the bear's licking (percent),range,1,20,1|3",
	"gold"=>"Base gold per level,range,10,100,5|20",
	"olibearname"=>"Name of the bear (colour codes allowed),text|Oli",
	"leck"=>"Experience licked away so far,viewonly",
	"Note: the bear should be male... otherwise the texts may need adjusting with the translation tool,note",
  ),
  );
 return $info;
}
function olibear_install()
{
 module_addeventhook("forest", "return 100;");
 if (is_module_active("olibear")) output_notl("`c`bModule olibear updated`b`c`n`n");
 return true;
}
function olibear_uninstall()
{
 return true;
}
function olibear_dohook($hookname,$args)
{
return $args;
}
function olibear_runevent($type,$link)
{
 global $session;
 $olibear=(string)get_module_setting('olibearname');
 $link = "forest.php?";
 $session['user']['specialinc'] = "module:olibear";
 $op = httpget('op');
 // The crowd multiplier: 3 for a large crowd, else 1 (the only values the event's links carry).
 $value=(int)httpget('mode');
 if ($value !== 3) $value = 1;
 switch ($op)
 {
	case "":
		output("`@ From far away you come upon a small circus town... yes, incredible that there's such a thing out here.");
		output(" You step closer and make out a wildly bustling, scolding figure, and on the tent nearby it says: `^%s, the Dancing Bear`@.",$olibear);
		output("`nAs you move closer, you notice the scent of light oils... it's a small woman, scolding wildly in the direction hidden by the tent.");
		output_notl("`n`n");
		output("What will you do? ");
		output_notl("`n`n");
		addnav("Step closer",$link."op=comeclose");
		addnav("Walk away grinning",$link."op=walk");
	break;
	case "comeclose":
		output("`@You walk closer. `nAfter a few steps you see that the little madame is scolding and protesting at a cage.");
		output("`n`nA `%huge`@ bear sits there on his behind and seems to be picking his nose. The chain around his neck and the shackles on his feet clearly mark him as a `^dancing bear`@.");
		output("`nThe madame says: \"`q%s`q! You lazybones! Come on! `bRIGHT NOW`b *jump, hop, dance* `bYOU`b!!!`@\"...",$olibear);
		output(" But %s`@ doesn't seem very keen. He picks his nose and glances over at you a little.",$olibear);
		output_notl("`n");
		output("`nNow the madame notices you too... and after a rather nasty look her face lights up, round as a ball.");
		output(" \"`qAaahh... fresh me....erm... urgently needed help!... My dear %s`q here isn't in the mood right now... could you liven him up a bit? It'll be worth your while!`@\" she says.",$olibear);
		output("`n`nAre you up for it (it costs you time you could spend fighting in the forest)?");
		addnav("Yep, I'm in.",$link."op=japp");
		addnav("Walk away grinning",$link."op=walk");
		break;
	case "japp":
		if ($session['user']['turns']<1) {
			output("`@Well, you're worn out for today... give it a rest and head back to the village.");
			output("`n`nYou can tease %s`@ some more when you're fresh again.",$olibear);
			$session['user']['specialinc'] = "";
			villagenav();
			break;
		}
		output("`@Good... then off you go, show `^%s`@ what you're made of!",$olibear);
		output("`n`n");
		if (e_rand(1,2)==1) {
			output("A large crowd gathers on the spot!");
			$value=3;
		} else {
			output("Sadly, hardly anyone is watching you.");
			$value=1;
		}
		olibear_nav($olibear,$value);
		break;
	case "pieksen":
	$session['user']['turns']=max(0, $session['user']['turns']-1);
	output("`@You fetch the stick and poke %s`@ a little...",$olibear);
	output_notl("`n`n");
	$randomchance=e_rand(0,5);
	switch ($randomchance) {
		case 0:
			output("But sadly you're out of luck, and %s`@ doesn't budge an inch.",$olibear);
			output("`nThe people are disappointed.");
			output_notl("`n");
			$damage=(int)e_rand(1,$session['user']['hitpoints']/13);
			if ($session['user']['hitpoints']-$damage>0) {
				output("A can hits you on the head and you take %s damage!",$damage);
				$session['user']['hitpoints']-=$damage;
				}
			olibear_nav($olibear,$value);
			break;
		case 1:
			output("`kOh no! %s`k is angry, roaring and raging in the cage!`n",$olibear);
			output("You get the fright of your life and fall over backwards!");
			output_notl("`n`n");
			output("The fear is still in your bones while the people roar with laughter.");
			output("`n`nSo you've lost any desire to play with the bear today.");
			olibear_addgold($value);
			addnews("%s`p `\$nearly wet their pants`p at %s`p the dancing bear in the forest!!!",$session['user']['name'],$olibear);
			apply_buff('olibearspam',
				array(
				"name"=>"`)$olibear's Roar",
				"rounds"=>30,
				"wearoff"=>"You can breathe normally again.",
				"atkmod"=>0.8,
				"defmod"=>0.8,
				"roundmsg"=>"$olibear's roar is ringing in your ears!",
				"schema"=>"module-olibear",
				));
			$session['user']['specialinc'] = "";
			villagenav();
			break;
		case 2:
			output("`@After a while you take pity and go on your way. The people feel sorry for you and give you a little money for the road.");
			olibear_addgold($value);
			output_notl("`n`n");
			$loss=(int)e_rand(0,$session['user']['turns']/2);
			if ($session['user']['turns']>0) {
				output("You lose time for %s forest fights!",$loss);
				$session['user']['turns']=max(0, $session['user']['turns']-$loss);
				}
			olibear_nav($olibear,$value);
			break;
		case 3:
			output("`k%s`k squeals happily and is having a whale of a time. He seems used to it.`n",$olibear);
			output("The people clap happily!");
			output("`n`nOnly you feel a bit exposed as an animal tormentor!");
			olibear_addgold($value);
			$loss=e_rand(1,3);
			output("You lose %s charm points!",$loss);
			$session['user']['charm']=max(0, $session['user']['charm']-$loss);
			olibear_nav($olibear,$value);
			break;
		case 4:
			output("`@%s`@ squeaks and howls...`n`n",$olibear);
			output("`pWhoa, somebody dropped their purse.... ^^ well, it needs a better owner.");
			output_notl("`n`n");
			olibear_addgold($value);
			olibear_nav($olibear,$value);
			break;
		case 5:
			output("`^You're enjoying yourself so much that you carry on tormenting him with a beaming smile..");
			output_notl("`n`n");
			output("`^You feel `%charming`^!");
			$session['user']['charm']+=e_rand(1,3);
			olibear_nav($olibear,$value);
			break;
		}
		break;
	case "tanzen":
		$session['user']['turns']=max(0, $session['user']['turns']-1);
		output("`@Of course you make the most of the moment in front of the audience.");
		output("`n`nYou grab the shooting irons lying nearby and make %s`@ dance a little!",$olibear);
		output_notl("`n`n");
		output("It has the desired effect...");
		$randomchance=e_rand(0,2);
		switch ($randomchance)
		{
		case 0:
			output("`n`n`@Oh, that hit home, %s`@ hurries and runs and sweats.",$olibear);
			output_notl("`n`n");
			output("It hit home so well that you grin `%charmingly`@ and gleefully.");
			$session['user']['charm']++;
			olibear_addgold($value);
			olibear_nav($olibear,$value);
			break;
		case 1:
			output("`k`n`nOops, that went wrong, he broke loose, the door swung open and %s`k is pouncing on you.`@",$olibear);
			output_notl("`n`n");
			output("Luckily %s`k is a sweet bear...",$olibear);
			output("After several hours of smooching and licking he releases you from his \"care\".`n");
			output_notl("`n`n");
			$loss=(int)get_module_setting('loss');
			output("%s percent of your experience has been licked away!",$loss);
			$loss=(int)round($session['user']['experience']*$loss/100);
			$session['user']['experience']=max(0, $session['user']['experience']-$loss);
			set_module_setting('leck',(float)get_module_setting('leck')+$loss);
			olibear_nav($olibear,$value);
			break;
		case 2:
			output("`@Hmm.... %s`@ seems to be in a good mood and dances like a champ!",$olibear);
			output_notl("`n`n");
			output("In a good mood, the people give you extra gold!");
			olibear_addgold($value*2);
			apply_buff('olibearsstrafe',
			array(
			"name"=>"`^Elation",
			"rounds"=>30,
			"wearoff"=>"The great feeling is gone, $olibear forgotten.",
			"atkmod"=>1.2,
			"defmod"=>1.2,
			"roundmsg"=>"You feel great!",
			"schema"=>"module-olibear",
			));
			olibear_nav($olibear,$value);
			break;
		}
		break;
	case "walk":
		output("`@That's enough for today... You go on your way.");
		output_notl("`n`n");
		switch (e_rand(0,2)) {
			case 0:
				output("Once the tent is out of reach, you take a deep breath and are so relieved that you feel the energy for another forest fight");
				$session['user']['turns']++;
				break;
			case 1:
				output("Once the tent is out of reach, you find some gold!");
				$session['user']['gold']+=e_rand(1,100);
				break;
			}
		$session['user']['specialinc'] = "";
		break;
	}


}

function olibear_addgold ($value) {
	global $session;
	$level=(int)$session['user']['level'];
	$gold=(int)get_module_setting('gold','olibear');
	$playergold=(int)floor($value*(e_rand(2,$gold))*$level);
	$session['user']['gold']+=$playergold;
	output("`nYou earn `^%s gold pieces`0!`n",$playergold);
}

function olibear_nav($olibear,$value) {
	global $session;
	$link="forest.php?";
	if 	($session['user']['turns']>0) {
		addnav(array("Poke %s`@",$olibear),$link."op=pieksen&mode=$value");
		addnav(array("Make %s`@ dance",$olibear),$link."op=tanzen&mode=$value");
		//addnav(array("Make %s`@ run",$olibear),$link."op=rennen&mode=$value");
	}
	addnav("Walk away grinning",$link."op=walk");
}

function olibear_run(){
}
