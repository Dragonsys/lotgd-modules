<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
global $session;
require_once("lib/villagenav.php");
require_once("lib/content_editor.php");
$op = (string)httpget('op');
$do = (string)httpget('do');
$bet = (int)httpget('bet');
$texts = array();
require_once("lib/commentary.php");
addcommentary();

// The bets the table offers (a bet of 0 hides that option). 1.1.2 relied on forced navigation to keep the bet to
// one of these; the POST below checks it against the list.
$bets = array();
for ($i = 1; $i <= 4; $i++) {
    $amount = (int)get_module_setting('bet'.$i);
    if ($amount > 0) $bets[] = $amount;
}
$playurl = "runmodule.php?module=pqcasino&op=highcard&do=play";
$context = (string)$session['user']['acctid'].":highcard";

$result = null;
if ($op == "highcard" && $do == "play" && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    // Refusals go back to the bet page, whose GET only shows the bets.
    if (!in_array($bet, $bets, true)) {
        resurrection_refuse_page(400, 'That bet is not offered. Nothing was changed.', 'Casino',
            'That bet is not offered. Nothing was changed.', array('Return to the High Card Table', $playurl));
    }
    resurrection_consume_action('pqcasino', $context);
    try {
        $result = resurrection_player_mutation(function () use ($bet) {
            global $session;
            if ($bet > (int)$session['user']['gold']) throw new DomainException('Not enough gold.');
            $yourcard = e_rand(2,14);
            $yoursuit = e_rand(0,3);
            $mycard = e_rand(2,14);
            $mysuit = e_rand(0,3);
            if ($yourcard==$mycard and $yoursuit==$mysuit){
                if ($mysuit == 3) $yoursuit = 0;
                if ($mysuit == 2) $yoursuit = 1;
                if ($mysuit == 1) $yoursuit = 2;
                if ($mysuit == 0) $yoursuit = 3;
            }
            if($yourcard == $mycard) $outcome = 0;
            if($yourcard > $mycard) $outcome = 1;
            if($yourcard < $mycard) $outcome = -1;
            if ($outcome == 1) $session['user']['gold'] += $bet;
            if ($outcome == -1) $session['user']['gold'] = max(0, (int)$session['user']['gold'] - $bet);
            return array('yourcard'=>$yourcard, 'yoursuit'=>$yoursuit, 'mycard'=>$mycard, 'mysuit'=>$mysuit, 'result'=>$outcome);
        });
    } catch (DomainException $error) {
        resurrection_refuse_page(409, 'You do not have enough money to bet. Nothing was changed.', 'Casino',
            '`@You do not have enough money to bet.  Try Betting less', array('Return to the High Card Table', $playurl));
    }
}

page_header("Casino");
output("`c`b`&Casino`0`b`c");
// 1.1.2 printed a scrolling <marquee> with inline style and font colours; the policy refuses those.
output("`c`#Welcome to the Casino `\$Have Fun!`0`c`n");
if ($op==""){
    output("`7You stroll into the casino.. it's a busy place.  You look for a place to loose your gold.`n`n");
    viewcommentary("casino", "Converse here", 10, "converse");
    addnav("High Card Table", "runmodule.php?module=pqcasino&op=highcard");
    modulehook("pqcasino",$texts);
    villagenav();
}
if ($op=="highcard"){
    if($do=="play" && $result === null){
        foreach ($bets as $amount) {
            rawoutput(resurrection_content_form($playurl."&bet=".$amount, 'pqcasino', $context, resurrection_presentation('inline-form'))
                . "<button class='button'>" . htmlspecialchars(sprintf_translate("Bet %s", $amount), ENT_QUOTES, 'UTF-8') . "</button></form> ");
        }
        //lets get an inputable bet here....
    }
    if($do == "play" && $result !== null){
    addnav("Play Again", $playurl);
    $yourcard = $result['yourcard'];
    $yoursuit = $result['yoursuit'];
    $mycard = $result['mycard'];
    $mysuit = $result['mysuit'];
    $suitName = array("diamonds", "hearts", "spades", "clubs");
    $specialCard = array("jack", "queen", "king", "ace");
    if($yourcard > 10) $yourcard = $specialCard[$yourcard - 11];
    if($mycard > 10) $mycard = $specialCard[$mycard - 11];
    output("`2You bet: `#%s`2", $bet);
    output("`n`nMy Card is: ");
    $mycard.="of";
    $mycard.=$suitName[$mysuit];
    rawoutput("<br><img src=\"./images/".htmlspecialchars($mycard.".gif", ENT_QUOTES, 'UTF-8')."\" alt=\"".htmlspecialchars($mycard, ENT_QUOTES, 'UTF-8')."\"><br>\n");
    output("`n`nYour Card is: ");
    $yourcard.="of";
    $yourcard.=$suitName[$yoursuit];
    rawoutput("<br><img src=\"./images/".htmlspecialchars($yourcard.".gif", ENT_QUOTES, 'UTF-8')."\" alt=\"".htmlspecialchars($yourcard, ENT_QUOTES, 'UTF-8')."\"><br>\n");
     switch($result['result']){
     case 1:
        output("`n`n`^You win!!!");
        break;
     case 0:
        output("`n`n`^Push.  Keep your money");
        break;
     case -1:
        output("`n`n`^I win, I'm taking your money");
        break;
    }
    }
    if($do==""){
    output("`4You stroll over to a dirty wooden table.  You can see ale spilled all over the table and there's broken glass all over the floor.`n`n");
    output("`%There is one bit of good news, the woman standing in front of you is holding a deck of cards and a stack of gold that could be yours `n`n");
    addnav("Play", $playurl);
    addnav("or");
    }
    addnav("Play Something Else","runmodule.php?module=pqcasino");
    villagenav();
}
//I cannot make you keep this line here but would appreciate it left in.
rawoutput("<div><a href=\"http://www.pqcomp.com\" target=\"_blank\" rel=\"noopener\">Casino by Lonny @ http://www.pqcomp.com</a></div><br>");
page_footer();
