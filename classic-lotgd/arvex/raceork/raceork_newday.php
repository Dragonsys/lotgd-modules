<?php
if ($session['user']['race']==$race){
			raceork_checkcity();
			apply_buff("racialbenefit",array(
				"name"=>"`2Ork Brutalität`0",
            			"atkmod"=>"(<attack>?(1+((1+floor(<level>/5))/<attack>)):0)",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-raceork",
				)
			);
			if (is_module_active('alignment') && $al <= $align) {
				$session['user']['playerfights']+=2;
				output("`n`2Du bist so brutal und böse, das dich deinesgleichen anbeten.`n");
				output("Dies gibt dir Kraft für zusätzliche PvP Kämpfe`n");
			}elseif (is_module_active('alignment')){
				$session['user']['playerfights']--;
				output("`n`2Deinesgleichen verachtet dich, Schwächling!`n");
			}
		}
?>