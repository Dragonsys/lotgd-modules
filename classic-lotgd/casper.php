<?php
/* Casper RSP  20April2005
   Author: Robert of Maddrio dot com
   Converted from an 097 mod for use in Graveyard
*/

function casper_getmoduleinfo(){
	$info = array(
	"name"=>"Casper RPS",
	"version"=>"1.0",
	"author"=>"`2Robert",
	"category"=>"Graveyard",
	"download"=>"http://dragonprime.net/users/robert/casper098.zip",
	);
	return $info;
}

function casper_install(){
    module_addhook("shades");
    return true;
}
function casper_uninstall(){
	return true;
}

function casper_dohook($hookname,$args){
	switch($hookname){
    case "shades":
      addnav("Places");
      addnav("Spirit Game","runmodule.php?module=casper");
      break;  
    }
return $args;
}

function casper_run(){
    global $session;
    $op = httpget('op');
    $from = "runmodule.php?module=casper&";
$who="`7Casper";
$money = 0;
$cost = 0;
$a="`6Rock";
$b="`&Paper";
$c="`2Scissors";
$d="You throw";
$e="has thrown";
$lmsg="Better luck next time";
$wmsg="Is'nt that nice";
page_header("Rock, Paper, Scissors");
output("`c<font size='+1'>`3You and a Spirit play a game</font>`c`n",true);
addnav("select");
addnav("(R) Rock",$from."op=1");
addnav("(P) Paper",$from."op=2");
addnav("(S) Scissors",$from."op=3");
addnav("other"); 
addnav("(G) Game Rules",$from."op=rule");
addnav("exit game");
addnav("(X) Exit Game","shades.php");
    if ($op==""){
    output("`n`n You challenge $who `&to a few rounds of a friendly game of $a`3, $b`3, $c`3."); 
    output("`n You know, $who is `ialways`i glad to play a friendly game with you.");
}
if ($op=="1"){ switch(e_rand(1,3)){
		case 1:	output("`n`n`3 $d $a`3- $who $e $a`3 - it's a draw!");break;
		case 2:	output("`n`n`3 $d $a`3- $who $e $b`n $b `3covers $a`3, `\$ You Lose`3! ");
		if ($money == 1){
			output("`n You pass $cost gold coins to $who");
			$session['user']['gold']-=$cost;
		}else{ output("`n $lmsg ");} 
		break;
		case 3:	output("`n`n`3 $d $a`3- $who $e $c`n $a `3dulls $c`3, `^ You Win`3! ");
		if ($money == 1){
			output("`n $who passes $cost gold coins to you "); $session['user']['gold']+=$cost;
		}else{ output("`n $wmsg "); }break;
	}
}
if ($op=="2"){
	switch(e_rand(1,3)){
		case 1:	output("`n`n`3 $d $b`3- $who $e $a `n $b `3covers $a`3, `^ You Win`3! ");
		if ($money == 1){
			output("`n $who passes $cost gold coins to you "); $session['user']['gold']+=$cost;
		}else{ output("`n $wmsg "); }
		break;
		case 2:	output("`n`n`3 $d $b`3- $who $e $b `3 - it's a draw! ");break;
		case 3:	output("`n`n`3 $d $b`3- $who $e $c `n $c `3cuts $b, `\$ You Lose`3 ");
		if ($money == 1){
			output("`n You pass $cost gold coins to $who");
			$session['user']['gold']-=$cost;
		}else{ output("`n $lmsg ");}
		break;
	}
}
if ($op=="3"){
	switch(e_rand(1,3)){
		case 1:	output("`n`n`3 $d $c`3- $who $e $a`n $a `3dulls $c`3, `\$ You Lose`3! ");
		if ($money == 1){
			output("`n You pass $cost gold coins to $who");
			$session['user']['gold']-=$cost;
		}else{ output("`n $lmsg ");}
		break;
		case 2:	output("`n`n`3 $d $c`3- $who $e $b`n $c `3cuts $b`3, `^ You Win`3! ");
		if ($money == 1){
			output("`n $who passes $cost gold coins to you "); $session['user']['gold']+=$cost;
		}else{ output("`n $wmsg "); }
		break;
		case 3:	output("`n`n`3 $d $c`3- $who $e $c`3 - it's a draw! ");break;
	}
}
if ($op=="rule"){
	output("`n`n$a`3, $b`3, $c `3is a very common and easy game to play.`n`n");
	output("You select 1 of the 3 choices: $a`3, $b `3or $c`3.`n");
	output("Your opponent will select either: $a`3, $b `3or $c`3.`n`n");
	output("`^Who is the winner?`n");
	output("`3If both are the same; it's a draw, no one wins`n");
	output("$a `3wins over $c `3because $a `3dulls $c`n");
	output("$b `3wins over $a `3because $b `3can cover $a`n");
	output("$c `3wins over $b `3because $c `3can cut $b`n");
}
page_footer();
}
?>