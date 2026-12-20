<?php
	$newsitem = httpget('newsitem');
	$news1 = $_POST['news1'];
	$news1 = stripslashes($news1);
	$newsitem = stripslashes($newsitem);
	page_header("Daily News Items");
	if ($op == ""){
		output("`c`b`#Add Daily News Items to the World`0`b`c`n`n");
		output("`n`n`#Type in the item that you want to include.`n");
		output("<form action='runmodule.php?module=adminutils&mode=addnews&op=step1' method='POST'>",true);
		output("<p><input type=\"text\" name=\"news1\" size=\"100\"></p>",true);
		output("<p><input type=\"submit\" value=\"Submit\" name=\"B1\"><input type=\"reset\" value=\"Reset\" name=\"B2\"></p>",true);
		output("</form>",true);
		addnav("","runmodule.php?module=adminutils&mode=addnews&op=step1");
		output("`n`n`n`&To use color codes begin with a &#0096; mark (found right above the tab key) followed by 1, 2, 3, 4, 5, 6, 7, !, @, #, $, %, ^, &, ), q or Q.`n`n  Each corresponds with a color to look like this: `b`n`1&#0096;1  `2&#0096;2  `3&#0096;3  `4&#0096;4  `5&#0096;5  `6&#0096;6  `7&#0096;7  `!&#0096;!  `@&#0096;@  `#&#0096;#  `\$&#0096;\$  `%&#0096;%  `^&#0096;^  `&&#0096;&   `)&#0096;)  `q&#0096;q  `Q&#0096;Q`b`n", true);
		output("`n`&Warning: Ampersand(&) and pound(#) appear to be causing some problems right now.");
	}
	if ($op == "step1" ){
		output("`c`b`#Preview Daily News Item Before Release`0`b`c`n`n");
		output("Confirm this is the item that you wish to add.`n");
		output("News: %s",$news1);
		output("`n`n`nThis is the final place to catch spelling or grammar errors. Confirm to add to the news.`n");
		$news1=addslashes($news1);
		addnav("Daily News");
		addnav("Confirm News Item","runmodule.php?module=adminutils&mode=addnews&op=step2&newsitem=".$news1);
		addnav("Go Back","runmodule.php?module=adminutils&mode=addnews");
	}	
	if ($op == "step2" ){
		output("`c`b`#Submitting Daily News Item`0`b`c`n`n");
		output("`7Adding News: %s",$newsitem);
		addnews("%s",$newsitem);
		addnav("Daily News");
		addnav("Add Another News Item","runmodule.php?module=adminutils&mode=addnews");
		addnav("View News","news.php");
	}
	villagenav();
	addnav("Back to the Grotto","superuser.php");
?>
