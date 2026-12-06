<?php
function uno_run_private(){
	global $session;
	$number=httpget("number");
	$namegame=getgamename($number);
	$op=httpget('op');
	$data=getdata($number);
	if(!is_array($data['pile'])) $data['pile'] = array();
	page_header("UNO - The fun card game");
	villagenav();
	addnav("Navigation");
	addnav("Main Game Hall","runmodule.php?module=playergames");
	switch($op){
		case "view":
			output("This is the top card: [ %s `0]",$data['top']);
			if(!is_array($data['deck'])) uno_make_deck($data['deck'],$data);
			if(!isset($data['top']) && isset($data['deck'])){
				$rand=array_rand($data['deck']);
				$data['top']=$data['deck'][$rand];
				unset($data['deck'][$rand]);
			}
			if(isset($data['winner'])){
				$sql = "SELECT name FROM ".db_prefix('accounts')." WHERE acctid={$data['winner']} LIMIT 1";
				$result = db_query($sql);
				$row = db_fetch_assoc($result);
				output("`nGame won by %s",$row['name']);
			}else{
				uno_player_data($data);
			}
		break;
		case "end":
			endgame($number);
			output("Game has ended");
		break;
		case "resume":
			if(!is_array($data['deck'])) uno_make_deck($data['deck']);
			if(!isset($data['top']) && isset($data['deck'])){
				$rand=array_rand($data['deck']);
				$data['top']=$data['deck'][$rand];
				unset($data['deck'][$rand]);
			}
			if(!is_array($data[$session['user']['acctid']])) $data[$session['user']['acctid']]=uno_deal_cards($data,$session['user']['acctid']);
			addnav("Draw","runmodule.php?module=uno&op=draw&number=$number");
			addnav("End UNO","runmodule.php?module=uno&op=end&number=$number");
			output("This is the top card: [ %s `0]`n`n",$data['top']);
			if(isset($data['draw2']) || isset($data['draw4'])){
				output("The last card played was either a WD4 or a DT. You must play either a DT or WD4 on top or draw.`n");
			}
			output("Your cards:`n");
			uno_showcards(uno_getcards($number,$session['user']['acctid'],$data));
			$nextplayer = (int)nextplayer($number);
			uno_player_data($data,$nextplayer);
		break;
		case "play":
			require_once("modules/uno/run_play.php");
			$data = uno_run_play($number,$data);
		break;
		case "wild":
			$card = rawurldecode(httpget("card"));
			$colour = rawurldecode(httpget("colour"));
			$place = array_keys($data[$session['user']['acctid']],$card);
			if(httpget("wd4") == "yes"){
				if(get_module_setting("allowbuild") == 0){
					$data = uno_draw(false,$number,$data,4);
					uno_nextturn($number);
				}elseif(isset($data['draw4'])) $data['draw4']++;
				else $data['draw4'] = 1;
			}
			$card = "`".$colour[1]."*";
			$data['top'] = $card;
			output("You have played [ %s `0]",$card);
			$data['pile'][] = $data[$session['user']['acctid']][$place[0]];
			unset($data[$session['user']['acctid']][$place[0]]);
			if(uno_game_won($data,$session['user']['acctid']) === false) nextturn($number);
			else{
				output("You have won the game!!!");
				$data['winner'] = $session['user']['acctid'];
				setdata($number,$data);
				endgame($number);
				page_footer();
				die();
			}
			$nextplayer = (int)nextplayer($number);
			uno_player_data($data,$nextplayer);
		break;
		case "draw":
			uno_check_deck($data);
			global $uno_data;
			if(isset($data['draw2']) || isset($data['draw4'])){
				$j = (int)($data['draw2']*2+$data['draw4']*4);
				for($i=0;$i<$j;$i++){
					debug("Run $i of $j");
					$uno_data = $data;
					$card = uno_draw($session['user']['acctid'],$number,$data,true);
					$data = $uno_data;
					$data[$session['user']['acctid']][] = $card;
				}
				$play = true;
				output("You drew %d cards.",$j);
				unset($data['draw2'],$data['draw4']);
				nextturn($number);
			}else{
				$uno_data = $data;
				$card = uno_draw($session['user']['acctid'],$number,$data,true,1);
				$data = $uno_data;
				output("You drew [ %s `0]`n",$card);
				$play = false;
				blocknav("",true);
				unblocknav("runmodule.php?module=uno",true);
			}
			if(uno_canplay($card,$data)===true && !$play) addnav(array("Play [ %s `0]",$card),"runmodule.php?module=uno&op=play&number=$number&card=".rawurlencode($card));
			if(!isset($card) && !$play) addnav("Pass","runmodule.php?module=uno&op=pass&number=$number");
			elseif(!$play) addnav("Pass","runmodule.php?module=uno&op=pass&number=$number&card=".rawurlencode($card));
			$nextplayer = (int)nextplayer($number);
			uno_player_data($data,$nextplayer);
		break;
		case "pass":
			$card = httpget("card");
			if($card) $data[$session['user']['acctid']][] = $card;
			output("You passed");
			$nextplayer = (int)nextplayer($number);
			uno_player_data($data,$nextplayer);
			nextturn($number);
		break;
		default:
			uno_make_deck($data['deck'],$data);
			uno_deal_cards($data,$session['user']['acctid']);
			if(!isset($data['top']) && isset($data['deck'])){
				$rand=array_rand($data['deck']);
				$data['top']=$data['deck'][$rand];
				unset($data['deck'][$rand]);
			}
			addnav("Draw","runmodule.php?module=uno&op=draw&number=$number");
			addnav("End UNO","runmodule.php?module=uno&op=end&number=$number");
			output("This is the top card: [ %s `0]`n`n",$data['top']);
			output("Your cards:`n");
			uno_showcards(uno_getcards($number,$session['user']['acctid'],$data));
			$nextplayer = (int)nextplayer($number);
			uno_player_data($data,$nextplayer);
		break;
	}
	setdata($number,$data);
	page_footer();
}
?>
