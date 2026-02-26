<?php
################################
# Coded By aboturky            #
# Skype : abooturky            #
# Email : abooturky@hotmail.com#
################################
require( ".".DIRECTORY_SEPARATOR."system".DIRECTORY_SEPARATOR."boot.php" );
require_once(MODEL_PATH."plus.php");
require_once(MODEL_PATH."payhis.php");
class GPage extends SecureGamePage
{
    var $dataList = null;
    public $packageIndex = -1;
    public $plusTable = NULL;

    public function GPage()
    {
        parent::securegamepage();
        $this->viewFile = "plus.phtml";
        $this->contentCssClass = "plus";
        $this->plusTable = $this->gameMetadata['plusTable'];
        $i = 0;
        $c = sizeof( $this->plusTable );
        while ( $i < $c )
        {
            if ( 0 < $this->plusTable[$i]['time'] )
            {
                $this->plusTable[$i]['time'] = ceil( $this->plusTable[$i]['time'] / $this->gameMetadata['game_speed'] );
            }
            ++$i;
        }
    }

    public function load()
    {

        parent::load( );
        if ( $this->dataGame['blocked_time'] > time() )
        {
            $this->redirect ('village1');
            return null;
        }

        if (isset ($_GET['k']) OR $_GET['t'] == 5)
        {
            if ($this->player->spywin)
            {
                $this->redirect ('village1');
                return null;
            }
        }

        if (isset($_GET['a']))
        {
            if(($this->player->isAgent == 1 AND substr($this->player->actions, 3, 1) == 0))
            {
                $this->redirect ('plus?t=2');
                return null;
            }
        }


if (isset($_GET['backtroops']) && $this->data['gold_num'] >= 50)
{

    $tatarg = new QueueModel();
    $vid    = $this->data['selected_village_id'];
    $gq     = 50;
    $result = $this->queueModel->provider->fetchResultSet ("SELECT * FROM `p_queue` WHERE to_village_id = '".$vid."' AND proc_type='12'");
    $k = 1;
    while ($result->next())
    {
        
        $end    = strtotime($result->row['end_date']);
        $time   = time();
        $t      = $k * 2;
        $in_end = date('Y-m-d G:i:s', strtotime("+".$t." seconds"));
        $this->queueModel->provider->executeQuery( "UPDATE p_queue set end_date=NOW() WHERE id = '".$result->row['id']."'");
        $k++;
    }

    if($k != 1)
    {
        $tatarzx = new QueueModel();
        $d = date('Y/m/d H:i:s');
        $n = $this->data['name'];
        $tatarzx->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num - ".$gq." WHERE id='".$this->player->playerId."'");
    }

    $this->redirect ('village1');
}

        if ($_GET['a'] == 1997)
        {
            $gold = ceil($_GET['gold']);
            if ($gold > 0)
            {
                if ($this->data['gold_num'] >= $gold)
                {
                    $q = new queueModel();
                    $Id = $this->player->playerId;
                    $village = $this->data['selected_village_id'];
                    $res = ($this->appConfig['Game']['ResMaxLimit']*$gold);
                    $q->provider->executeQuery2 ("INSERT INTO  `p_queue` (
                    `id` ,
                    `player_id` ,
                    `village_id` ,
                    `to_player_id` ,
                    `to_village_id` ,
                    `proc_type` ,
                    `building_id` ,
                    `proc_params` ,
                    `threads` ,
                    `end_date` ,
                    `execution_time`
                    )
                    VALUES (
                    NULL ,  '1',  '1',  '$Id',  '$village',  '10', NULL ,  '1|$res $res $res $res',  '1', NOW( ) ,  '90'
                    );");
                    $q->provider->executeQuery2 ("UPDATE `p_players` SET `gold_num` = `gold_num` - $gold WHERE `p_players`.`id` =$Id");
                    $this->redirect ('plus?t=2');
                }
            }
        }
        if ($_GET['a'] == 8777 && isset($_GET['g']) && floatval($_GET['g']) > 0 && $this->data['gold_num'] >= 3)
        {
            $newTask      = new QueueTask (8777, $this->player->playerId, 86400);
            $newTask->tag = $this->appConfig['Game']['StorMaxLimit'] * floatval($_GET['g']);
            $this->queueModel->addTask ($newTask);
            $q = new queueModel();
            $q->provider->executeQuery2 ("UPDATE `p_players` SET `gold_num` = `gold_num` - ". floatval($_GET['g']) ." WHERE `p_players`.`id` =". $this->player->playerId);
            $this->redirect ('plus?t=2');
        }




        $this->selectedTabIndex = isset( $_GET['t'] ) && is_numeric( $_GET['t'] ) && 0 <= floatval( $_GET['t'] ) && floatval( $_GET['t'] ) <= 5 ? floatval( $_GET['t'] ) : 0;

        if ( $this->selectedTabIndex == 0 )
        {
            $this->packageIndex = isset( $_GET['id'] ) && is_numeric( $_GET['id'] ) && 0 < floatval( $_GET['id'] ) && floatval( $_GET['id'] ) <= sizeof( $GLOBALS['AppConfig']['plus']['packages'] ) ? floatval( $_GET['id'] ) - 1 : 0 - 1;
            #$this->packageIndex = isset( $_GET['id'] ) && is_numeric( $_GET['id'] ) && 0 < floatval( $_GET['id'] ) && floatval( $_GET['id'] ) <= sizeof( $GLOBALS['AppConfig']['plus']['packages_G'] ) ? floatval( $_GET['id'] ) - 1 : 0 - 1;
        }
        else if ($this->selectedTabIndex == 5 && isset($_GET['k']) && $_GET['k'] == $this->data['update_key'])
        {
            if($this->data['gold_num'] < 100)
            {
                $this->gift = 'لا تملك ذهب كافي لإتمام العملية';
                return;
            }

            $this->queueModel->provider->executeQuery("UPDATE p_players SET gold_num=gold_num-100 WHERE id=%s", array($this->player->playerId));
            $this->data['gold_num'] = $this->data['gold_num']-100;

            $gift = mt_rand (1,10);
            switch($gift)
            {
                case 1:
                    $goldCount = mt_rand(1, 200);
                    $this->queueModel->provider->executeQuery("UPDATE p_players SET gold_num=gold_num+%s WHERE id=%s", array($goldCount, $this->player->playerId));
                    $this->data['gold_num'] = $this->data['gold_num']+$goldCount;
                    $this->gift = 'هديتك هي : '.$goldCount.' من الذهب';
                break;
                case 2:
                    $taskType = constant ('QS_PLUS' . (1));
                    $newTask = new QueueTask($taskType, $this->player->playerId, $this->plusTable[0]['time'] * 172800 );
                    $newTask->villageId     = '';
                    $newTask->tag           = 0;
                    $this->queueModel->addTask ($newTask);
                    $this->gift = 'مبروك لقد وجدت 2 يوم بلاس في الصندوق السحري';
                break;
                case 3:
                    $armyCount = mt_rand(5,100000);
                    $army_type = array(
                    1=>array(1,2,3,4,5,6,7,8),
                    2=>array(11,12,13,14,15,16,17,18),
                    3=>array(21,22,23,24,25,26,27,28),
                    6=>array(51,52,53,54,55,56,57,58),
                    7=>array(100,101,102,103,104,105,106,107),
                    8=>array(110,111,112,113,114,115,116,117)
                    );
                    $num_troop  = $army_type[$this->data['tribe_id']][mt_rand(0,7)];
                    $this->queueModel->provider->executeQuery("INSERT INTO  p_queue SET player_id='%s', village_id='%s', to_player_id=NULL, to_village_id=NULL, proc_type='7', building_id='19', proc_params='%s', threads='%s', end_date=NOW(), execution_time='90'", array($this->player->playerId, $this->data['selected_village_id'], $num_troop, $armyCount));
                    $this->queueModel->provider->executeQuery("UPDATE p_villages SET crop_consumption = crop_consumption-%s WHERE id=%s", array(($this->gameMetadata['troops'][$num_troop]['crop_consumption']*$armyCount), $this->data['selected_village_id']));
                    $this->gift = 'هديتك هي : <img class="unit u'.$num_troop.'" src="assets/x.gif"> '.$armyCount.' جندي</span>';
                break;
                case 4:
                    $mward = rand(100, 2000000);
                    $this->queueModel->provider->executeQuery("INSERT INTO  p_queue SET to_player_id='%s', to_village_id='%s', proc_type='10', proc_params='1|%s %s %s %s', threads='1', end_date=NOW(), execution_time='90'", array($this->player->playerId, $this->data['selected_village_id'], $mward, $mward, $mward, $mward));
                    $this->gift = 'هديتك هي : '.$mward.' من كل مورد</span>';
                break;
                case 5:
                    $res = mt_rand(2,5);
                    $taskType = constant ('QS_PLUS' . $res);
                    $rsType = array(2=>'الأخشاب',3=>'الطين',4=>'الحديد',5=>'القمح');
                    $newTask = new QueueTask($taskType, $this->player->playerId, $this->plusTable[0]['time'] * 172800 );
                    $newTask->villageId     = $this->data['selected_village_id'];
                    $newTask->tag           = 0;
                    $this->queueModel->addTask ($newTask);
                    $this->gift = 'مبروك لقد وجدت عرض زايدة الانتاج +25% من '.$rsType[$res].' لمدة 2 يوم في الصندوق السحري';
                break;
                case 6:
                    $taskType = constant ("QS_PLUS". ( 9 + 1));
                    $newTask = new QueueTask ($taskType, $this->player->playerId, 86400);
                    $newTask->villageId = "";
                    $this->queueModel->addTask ($newTask);
                    $this->gift = 'هديتك هي : +10% قوة الدفاع';
                break;
                case 7:
                    $taskType = constant ("QS_PLUS". ( 8 + 1));
                    $newTask = new QueueTask ($taskType, $this->player->playerId, 86400);
                    $newTask->villageId = "";
                    $this->queueModel->addTask ($newTask);
                    $this->gift = 'هديتك هي : +10% قوة الهجوم لمدة يوم';
                break;
                case 8:
                    $taskType = constant ("QS_PLUS". ( 10 + 1));
                    $newTask = new QueueTask ($taskType, $this->player->playerId, 86400);
                    $newTask->villageId = "";
                    $this->queueModel->addTask ($newTask);
                    $this->gift = 'هديتك هي : +20% قوة المباني ضد المقاليع لمدة يوم';
                break;
                case 9:
                    $taskType = constant ("QS_PLUS". ( 11 + 1));
                    $newTask = new QueueTask ($taskType, $this->player->playerId, 86400);
                    $newTask->villageId = "";
                    $this->queueModel->addTask ($newTask);
                    $this->gift = 'هديتك هي : +10% سرعة القوات لمدة يوم';
                break;
                case 10:
                    $taskType = constant ("QS_PLUS". ( 13 + 1));
                    $newTask = new QueueTask ($taskType, $this->player->playerId, 86400);
                    $newTask->villageId = "";
                    $this->queueModel->addTask ($newTask);
                    $this->gift = 'هديتك هي : +20% زيادة حمولة القوات لمدة يوم';
                break;
            }
        }
        else if ( $this->selectedTabIndex == 3 )
        {
            $m = new Puls();
            $this->dataList = $m->InviteBy($this->player->playerId);
        }
        else if ( $this->selectedTabIndex == 4 )
        {
            if($this->isPost())
            {
                $this->gold   = isset($_POST['gold'])   && floatval($_POST['gold'])   > 0 ? floatval($_POST['gold'])   : 0;
                $this->silver = isset($_POST['silver']) && floatval($_POST['silver']) > 0 ? floatval($_POST['silver']) : 0;

                if($this->gold != 0)
                {
                    $silver = round($this->gold*100);

                    if($silver == 0)
                    {
                        $this->error_message = 'لا تملك عدد كافي من الذهب';
                        return;  
                    }
                    if($this->gold > $this->data['gold_num'])
                    {
                        $this->error_message = 'لا تملك عدد كافي من الذهب';
                        return;
                    }

                    $this->queueModel->provider->executeQuery2('UPDATE p_players SET gold_num=gold_num-'. $this->gold .', silver_num=silver_num+'. $silver .' WHERE id="'. $this->player->playerId .'"');
                    $this->error_message = 'تم تحويل الذهب الى فضة';
                    return;
                }
                else if($this->silver != 0)
                {
                    $gold = round($this->silver/2000);

                    if($gold == 0)
                    {
                        $this->error_message = 'لا تملك عدد كافي من الذهب';
                        return;  
                    }
                    if($this->silver > $this->data['silver_num'])
                    {
                        $this->error_message = 'لا تملك عدد كافي من الفضة';
                        return;
                    }

                    $this->queueModel->provider->executeQuery2('UPDATE p_players SET gold_num=gold_num+'. $gold .', silver_num=silver_num-'. $this->silver .' WHERE id="'. $this->player->playerId .'"');
                    $this->error_message = 'تم تحويل الفضة الى الذهب';
                    return;
                }

            }
        }
        else if ( $this->selectedTabIndex == 2 && isset( $_GET['a'], $_GET['k'] ) && $_GET['k'] == $this->data['update_key'] && $this->plusTable[floatval( $_GET['a'] )]['cost'] <= $this->data['gold_num'] && !$this->isGameTransientStopped() && !$this->isGameOver() )
        {
            switch ( floatval( $_GET['a'] ) )
            {
                case 0 :
                case 1 :
                case 2 :
                case 3 :
                case 4 :
                case 8 :
                case 9 :
                case 10 :
                case 11 :
                case 12 :
                case 13 :
                case 14 :

                    if($_GET['a'] == 12 && $this->appConfig['setting']['plus3'] == 0)
                    {
                        $this->redirect ('plus?t=2');
                    }
                    
					$taskType = constant ("QS_PLUS". (floatval ($_GET['a']) + 1));
					$newTask = new QueueTask ($taskType, $this->player->playerId, $this->plusTable[floatval ($_GET['a'])]['time'] * 86400);
					if (0 < floatval ($_GET['a']))
					{
					}
					if ($_GET['a'] == 0)
					{ $newTask->villageId = "";
					}else {
					$newTask->villageId = $this->data['selected_village_id'];
					}
                               $newTask->tag = $this->plusTable[floatval ($_GET['a'])]['cost'];
					$this->queueModel->addTask ($newTask);

				break;

                case 5 :
                case 7 :
                    $this->queueModel->finishTasks( $this->player->playerId, $this->plusTable[floatval( $_GET['a'] )]['cost'], floatval( $_GET['a'] ) == 7 );
                break;

                case 30:
                    $tatarzx = new QueueModel();
                    $test = $tatarzx->provider->fetchScalar("SELECT COUNT(*) FROM p_queue WHERE village_id='".$this->data['selected_village_id']."' AND proc_type='30'");
                    if (!$test && $this->data['gold_num'] >= 50)
                    {		
                    	$taskType = 30;
                    	$newTask  = new QueueTask ($taskType, $this->player->playerId, 86400000*2);
                    	$newTask->villageId = $this->data['selected_village_id'];
                        $newTask->tag = 0;
                        $tatarzx->provider->executeQuery2("UPDATE p_players SET gold_num =gold_num-50 WHERE id='".$this->player->playerId."'");


                    	$this->queueModel->addTask ($newTask);
                        $m = new Puls();
                        $m->plusres($this->data['selected_village_id'],1);
                        $this->redirect ('plus?t=2');
                    }
				break;
                
                case 31:
$tatarzx = new QueueModel();
$test = $tatarzx->provider->fetchScalar("SELECT COUNT(*) FROM p_queue WHERE village_id='".$this->data['selected_village_id']."' AND proc_type='31'");
if (!$test && $this->data['gold_num'] >= 50) {		

			$taskType = 31;
					$newTask = new QueueTask ($taskType, $this->player->playerId, 86400000*2);
					if (0 < floatval ($_GET['a']))
					{
					}
					$newTask->villageId = $this->data['selected_village_id'];
                               $newTask->tag = 0;
$tatarzx->provider->executeQuery2("UPDATE p_players SET gold_num =gold_num-50 WHERE id='".$this->player->playerId."'");


					$this->queueModel->addTask ($newTask);
$m = new Puls();
$m->plusres($this->data['selected_village_id'],2);
$this->redirect ('plus?t=2');
}
					break;

            case 32:
$tatarzx = new QueueModel();
$test = $tatarzx->provider->fetchScalar("SELECT COUNT(*) FROM p_queue WHERE village_id='".$this->data['selected_village_id']."' AND proc_type='32'");
if (!$test && $this->data['gold_num'] >= 50) {		

			$taskType = 32;
					$newTask = new QueueTask ($taskType, $this->player->playerId, 86400000*2);
					if (0 < floatval ($_GET['a']))
					{
					}
					$newTask->villageId = $this->data['selected_village_id'];
                               $newTask->tag = 0;
$tatarzx->provider->executeQuery2("UPDATE p_players SET gold_num =gold_num-50 WHERE id='".$this->player->playerId."'");


					$this->queueModel->addTask ($newTask);
$m = new Puls();
$m->plusres($this->data['selected_village_id'],3);
$this->redirect ('plus?t=2');
}
					break;
            case 33:
$tatarzx = new QueueModel();
$test = $tatarzx->provider->fetchScalar("SELECT COUNT(*) FROM p_queue WHERE village_id='".$this->data['selected_village_id']."' AND proc_type='33'");
if (!$test && $this->data['gold_num'] >= 50) {		

					$taskType = 33;
					$newTask = new QueueTask ($taskType, $this->player->playerId, 86400000*2);
					if (0 < floatval ($_GET['a']))
					{
					}
					$newTask->villageId = $this->data['selected_village_id'];
                               $newTask->tag = 0;
$tatarzx->provider->executeQuery2("UPDATE p_players SET gold_num =gold_num-50 WHERE id='".$this->player->playerId."'");


					$this->queueModel->addTask ($newTask);
$m = new Puls();
$m->plusres($this->data['selected_village_id'],4);

$this->redirect ('plus?t=2');
}
					break;

            }
        }
                                     if ($_GET['a'] == 7) {
$this->redirect ('village1');
return null;

}

        if(isset($_GET['is_phantom']) && $this->data['is_phantom'] == 1)
        {
            $this->queueModel->provider->executeQuery('UPDATE p_villages v SET v.update_key="bot" WHERE v.player_id=%s', array( $this->player->playerId ) );
        }
    }

    public function preRender()
    {
        parent::prerender();
        if ( 0 < $this->selectedTabIndex )
        {
            $this->villagesLinkPostfix .= "&t=".$this->selectedTabIndex;
        }
    }

    public function getRemainingPlusTime( $action )
    {
        $time = 0;
        $tasks = $this->queueModel->tasksInQueue;
        if ( isset( $tasks[constant( "QS_PLUS".( $action + 1 ) )] ) )
        {
            $time = $tasks[constant( "QS_PLUS".( $action + 1 ) )][0]['remainingSeconds'];
        }
        return 0 < $time ? PLUS_REMAIN." <span id=\"timer1\">".WebHelper::secondstostring( $time )."</span> ".HOUR : "";
    }







    public function getRemainingPlusTime2( $action )
    {
        $time = 0;
        $tasks = $this->queueModel->tasksInQueue;
        if ( isset( $tasks[$action] ) )
        {
            $time = $tasks[$action][0]['remainingSeconds'];
        }
        return 0 < $time ? PLUS_REMAIN." <span id=\"timer1\">".WebHelper::secondstostring( $time )."</span> ".HOUR : "";
    }

    public function getPlusAction2( $action )
    {
        if ($action == 29 && $this->data['gold_num'] < 5)
        {
            return "<span class=\"none\">".PLUS_LOW_GOLD."</span>";
        }
        else if ( $this->data['gold_num'] < 5 )
        {
            return "<span class=\"none\">".PLUS_LOW_GOLD."</span>";
        }

        if ( $action == 27 || $action == 28 || $action == 29  )
        {
            $tatarzx = new QueueModel();
            $test = $tatarzx->provider->fetchScalar("SELECT COUNT(*) FROM p_queue WHERE player_id='".$this->player->playerId."' AND proc_type='".$action."'");

            if ($test)
            {
                return "<span class=\"none\">".PLUS_ON."</span>";
            }
            else
            {
                return "<a href=\"plus?t=2&a=".$action."&k=".$this->data['update_key']."\">".PLUS_ON2."</a>";
            }
        }
    }




    public function getPlusAction22( $action )
    {
        if ( $action == 30 || $action == 31 || $action == 32 || $action == 33)
        {
            $tatarzx = new QueueModel();
            $test = $tatarzx->provider->fetchScalar("SELECT COUNT(*) FROM p_queue WHERE village_id='".$this->data['selected_village_id']."' AND proc_type='".$action."'");
            
            if ($this->data['gold_num'] < 50 && !$test)
            {
                return "<span class=\"none\">".PLUS_LOW_GOLD."</span>";
            }
            if ($test)
            {
                return "<span class=\"none\">".PLUS_ON."</span>";

            }
            else
            {
                return "<a href=\"plus?t=2&a=".$action."&k=".$this->data['update_key']."\">".PLUS_ON2."</a>";
            }
        }
    }






    public function getPlusAction( $action, $s )
    {
        if ( $this->data['gold_num'] < $this->plusTable[$action]['cost'] )
        {
            return "<span class=\"none\">".PLUS_LOW_GOLD."</span>";
        }
        if ( $action == 5 || $action == 7 ||$action == 27 || $action == 28  )
        {
            return "<a href=\"plus?t=2&a=".$action."&k=".$this->data['update_key']."\">".PLUS_ON2."</a>";
        }
        if ( $action == 6 )
        {
            return $this->hasMarketplace() ? "<a href=\"build?bid=17&t=3\">".PLUS_TO_MAR."</a>" : "<span class=\"none\">".PLUS_TO_MAR2."</span>";
        }
        $tasks = $this->queueModel->tasksInQueue;
        return isset( $tasks[constant( "QS_PLUS".( $action + 1 ) )] ) ? "<a href=\"plus?t=2&a=".$action."&k=".$this->data['update_key']."&s=". $s ."\">".PLUS_EXTAND."</a>" : "<a href=\"plus?t=2&a=".$action."&k=".$this->data['update_key']."&s=". $s ."\">".PLUS_EN."</a>";
    }

    public function hasMarketplace()
    {
        $b_arr = explode( ",", $this->data['buildings'] );
        foreach ( $b_arr as $b_str )
        {
            $b2 = explode( " ", $b_str );
            if ( !( $b2[0] == 17 ) )
            {
                continue;
            }
            return TRUE;
        }
        return FALSE;
    }

}

$p = new GPage();
$p->run();
?>