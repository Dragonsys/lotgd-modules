<?php
global $session;
$op = httpget('op');
$op2 = httpget('op2');
$op3 = httpget('op3');
require_once("lib/sanitize.php");
$storename=get_module_setting("storename");
$header = color_sanitize($storename);
page_header("%s",$header);
$dks=$session['user']['dragonkills'];

$owner=get_module_setting("owner");

output("`c`b`5%s`b`c`n",$storename);
villagenav();

if ($op=="enter"){
	output("`5You find yourself in a supply store full of useful materials for building.");
	addnav("Materials");
	$able=0;
	if (is_module_active("lumberyard") && $dks>=get_module_setting("wooddk")){
		output("You see a stock of `&Lumber`5 that seems to have come from the lumberyard.");
		addnav("Discuss Wood","runmodule.php?module=materialstore&op=discuss&op2=Wood&op3=Lumberyard");
		$able=1;
	}
	if (is_module_active("quarry") && $dks>=get_module_setting("stonedk")){
		output("In a corner of the store you see some nicely carved `&Stone`5 from the quarry.");
		addnav("Discuss Stone","runmodule.php?module=materialstore&op=discuss&op2=Stone&op3=Quarry");
		$able=1;
	}
	if (is_module_active("metalmine") && $dks>=get_module_setting("metaldk")){
		output("Next to a scale are stockpiles of `)Iron Ore`5, `QCopper`5, and `&Mithril`5.");
		addnav("Discuss Metal","runmodule.php?module=materialstore&op=discuss&op2=Metal&op3=Mine");
		$able=1;
	}
	output("After looking around for a while you come up to the desk to ask %s`5 how business is going.`n`n`@",$owner);
	if ($able==0) output("'Listen whipper snapper.  You don't have enough dragon kills under your belt to shop here.  Now go away before I call the authorities,' `5says %s`5.",$owner);
	else output("'Bah.  Don't sweet talk me whipper snapper.  If you're here to buy something then buy it,' `5says %s with a gruff tone.",$owner);
}
if ($op=="discuss"){
	addnav("Return to Counter","runmodule.php?module=materialstore&op=enter");
	$lower=strtolower($op2);
	$max=get_module_setting($lower."buy")-get_module_pref($lower."buy");
	if ($op2=="Wood"){
		$module="lumberyard";
		$material=translate_inline("Wood");
		$location=translate_inline("Lumberyard");
		$type=translate_inline("squares");
		$price=get_module_setting($lower."price")*get_module_setting("squarepay",$module);
	}elseif ($op2=="Stone"){
		$material=translate_inline("Stones");
		$location=translate_inline("Quarry");
		$module="quarry";
		$type=translate_inline("blocks");
		$price=get_module_setting($lower."price")*get_module_setting("blockpay",$module);
	}else{
		$material=translate_inline("Metal");
		$location=translate_inline("Metalmine");
		$module="metalmine";
		$price=get_module_setting($lower."price")*get_module_setting("kilo",$module);
	}
	output("`5You ask about `&%s`5 from the`& %s`5.`n`n",$material,$location);
	if ($session['user']['level']<get_module_setting($lower."min")){
		output("`@%s`5 looks you over and tells you `@'I'm sorry, but you'll need to be a higher level before you can purchase `&%s`5 here.'",$owner,$material);
	}elseif ($session['user']['level']>get_module_setting($lower."max")){
		output("`@%s`5 sizes you up and then tells you `@'I'm sorry, but you've got other things to do than shop here. You should be getting ready to kill the dragon. Your level is too high.'",$owner);
	}elseif ($max<=0){
		output("`5The shopkeeper mentions that you've already purchased your maximum amount of `&%s`5 this dragon kill.",$material);
	}else{
		$available=0;
		output("%s `5looks at you and gives you the rundown:`n`n",$owner);
		addnav("Purchase");
		if ($op2=="Wood" || $op2=="Stone"){
			$avail=get_module_setting($lower."avail");
			if ($avail>0)$available=1;
			else $avail=translate_inline("Zero");
			output("`@%s Available for Purchase: `^%s`n",$material,$avail);
		}else{
			$avail1=get_module_setting("metalavail1");
			$avail2=get_module_setting("metalavail2");
			$avail3=get_module_setting("metalavail3");
			if ($avail1>0){
				$checked1="checked";
				$available++;
			}else $avail1=translate_inline("Zero");
			if ($avail2>0){
				if ($checked1!=="checked") $checked2="checked";
				else $checked2="";
				$available++;
			}else $avail2=translate_inline("Zero");
			if ($avail3>0){
				if ($checked1!=="checked" && $checked2!=="checked") $checked3="checked";
				else $checked3="";
				$available++;
			}else $avail3=translate_inline("Zero");
			output("`@100g of `)Iron Ore`@ Available for Purchase: `^%s`n",$avail1);
			output("`@100g of `QCopper`@ Available for Purchase: `^%s`n",$avail2);
			output("`@100g of `&Mithril`@ Available for Purchase: `^%s`n",$avail3);
		}
		if ($available>0){
			output("`n`@Maximum Amount of %s you may Purchase per DK: `^%s",$material,get_module_setting($lower."buy"));
			output("`n`@Units of %s Purchased so far this DK: `^%s",$material,get_module_pref($lower."buy"));
			rawoutput("<form action='runmodule.php?module=materialstore&op=purchase&op2=$op2' method='POST'>",true);
			if ($op2=="Wood" || $op2=="Stone"){
				output("`@Price: `^%s gold each`n`n",$price);
			}else{
				output("`@Price: `^%s gold each 100 grams`n`n",$price);
				//output("<p>",true);
				$metal1=translate_inline("`)Iron Ore");
				$metal2=translate_inline("`QCopper");
				$metal3=translate_inline("`&Mithril");				
				if ($avail1>0) output_notl("<input type='radio' name='metal' value='1' $checked1>$metal1",true);
				if ($avail2>0) output_notl("<input type='radio' name='metal' value='2' $checked2>$metal2",true);
				if ($avail3>0) output_notl("<input type='radio' name='metal' value='3' $checked3>$metal3",true);
				//output("</p>",true);
			}
			$purchase=translate_inline("Purchase");
			output_notl("`n`n");
			rawoutput("<input name='buy' id='buy'><input type='submit' class='button' value='$purchase'></form>",true);
			addnav("","runmodule.php?module=materialstore&op=purchase&op2=$op2");
		}else output("`5`nThe shopkeeper notices that the store is out of that particular material. `@'You'll have to pick something else,'`5 he says.");
	}
	addnav("Materials");
	if (is_module_active("lumberyard") && $op2!="Wood" && $dks>=get_module_setting("wooddk")){
		addnav("Discuss Wood","runmodule.php?module=materialstore&op=discuss&op2=Wood&op3=Lumberyard");
	}
	if (is_module_active("quarry") && $op2!="Stone" && $dks>=get_module_setting("stonedk")){
		addnav("Discuss Stone","runmodule.php?module=materialstore&op=discuss&op2=Stone&op3=Quarry");
	}
	if (is_module_active("metalmine") && $op2!="Metal" && $dks>=get_module_setting("metaldk")){
		addnav("Discuss Metal","runmodule.php?module=materialstore&op=discuss&op2=Metal&op3=Mine");
	}
}
if ($op=="purchase"){
	$value = httppost('metal');
	$buy = httppost('buy');
	$lower=strtolower($op2);
	addnav("Return to Counter","runmodule.php?module=materialstore&op=enter");
	addnav("Materials");
	if (is_module_active("lumberyard") && $dks>=get_module_setting("wooddk")){
		addnav("Discuss Wood","runmodule.php?module=materialstore&op=discuss&op2=Wood&op3=Lumberyard");
	}
	if (is_module_active("quarry") && $dks>=get_module_setting("stonedk")){
		addnav("Discuss Stone","runmodule.php?module=materialstore&op=discuss&op2=Stone&op3=Quarry");
	}
	if (is_module_active("metalmine") && $dks>=get_module_setting("metaldk")){
		addnav("Discuss Metal","runmodule.php?module=materialstore&op=discuss&op2=Metal&op3=Mine");
	}
	$spec="";
	$units="";
	if ($op2=="Wood"){
		$module="lumberyard";
		$material=translate_inline("Wood");
		$location=translate_inline("Lumberyard");
		$type=translate_inline("squares");
		$price=get_module_setting($lower."price")*get_module_setting("squarepay",$module);
	}elseif ($op2=="Stone"){
		$material=translate_inline("Stones");
		$location=translate_inline("Quarry");
		$module="quarry";
		$type=translate_inline("blocks");
		$price=get_module_setting($lower."price")*get_module_setting("blockpay",$module);
	}else{
		$module="metalmine";
		$material=translate_inline("Metal");
		$location=translate_inline("Metalmine");
		$type=translate_inline("units of 100 grams `5of");
		if ($value==1) $spec=translate_inline(" `)Iron Ore");
		elseif ($value==2) $spec=translate_inline("`QCopper");
		else $spec=translate_inline(" `&Mithril");
		$price=get_module_setting($lower."price")*get_module_setting("kilo",$module);
		$units=translate_inline("grams");
	}
	$maxavail = get_module_setting($lower."avail".$value);
	$purchased = get_module_setting($lower."buy")-get_module_pref($lower."buy");
	if ($buy < 0) $buy = 0;
	if ($buy >= $maxavail) $buy = $maxavail;
	if ($buy >= $purchased) $buy = $purchased;
	if ($buy==0) output("%s`5 looks at you and gives you a rye grin, `@'Yeah, it's funny asking to buy nothing.  I'm laughing on the inside. Now quit wasting my time.'",$owner);
	else{
		output("You tell %s`5 that you would like to purchase `^%s %s %s`5 at `^%s gold`5 each; a total of `^%s gold`5.",$owner,$buy,$type,$spec,$price,$price*$buy);
		if ($session['user']['gold']<$price*$buy) output("`n`nYou count out your gold and realize you're a little short. %s looks over and says `@'Sorry, I don't take credit.'",$owner);
		else{
			$session['user']['gold']-=$price*$buy;
			increment_module_pref($lower."buy",$buy);
			increment_module_setting($lower."avail".$value,-$buy);
			$allprefs=unserialize(get_module_pref('allprefs',$module));
			if ($lower=="wood"){
				$allprefs['squares']+=$buy;
				$total=$allprefs['squares'];
			}elseif ($lower=="stone"){
				$allprefs['blocks']+=$buy;
				$total=$allprefs['blocks'];
			}else{
				$allprefs['metal'.$value]+=$buy*100;
				$total=$allprefs['metal'.$value];
			}
			set_module_pref('allprefs',serialize($allprefs),$module);
			output("You hand over the gold and collect your purchase.");
			output("`n`nYou've purchased `^%s %s %s`5 and now have a total of `^%s %s%s`5.",$buy,$type,$spec,$total,$units,$spec);
		}
	}
}

page_footer();

?>