<?php
################################
# Coded By aboturky            #
# Skype : abooturky            #
# Email : abooturky@hotmail.com#
################################
require(".".DIRECTORY_SEPARATOR."system".DIRECTORY_SEPARATOR."boot.php");
require_once(MODEL_PATH."plus.php");
class GPage extends ProcessVillagePage{

        public $troops = array();
        public $heroCount = 0;

        public function GPage(){
                parent::processvillagepage( );
                $this->viewFile = "village1.phtml";
                $this->contentCssClass = "village1";
        }
        public function load(){
            $mplus = new Puls();  
            $this->dataList = $mplus->InviteBy($this->player->playerId);
            $this->dataList2 = $mplus->InviteByGold($this->player->playerId);
            while ($this->dataList2->next()) {
            $Id = $this->player->playerId;
            $Id1 = $this->dataList2->row['id'];
            $names = $this->dataList2->row['name'];
            $userid = $mplus->getPlayerDataById ($Id);
            $pgold=($GLOBALS['AppConfig']['Game']['pepolegold']);
            $sgold=($GLOBALS['AppConfig']['Game']['setgold']);
            if($this->dataList2->row['total_people_count'] >= $pgold && $this->dataList2->row['invite_by'] == $Id && $this->dataList2->row['show_ref'] == 0 ){                     
                                 
                        }
                        }
                        if(!$this->player->isSpy AND isset($_GET['ok']) or isset($_GET['vo']) or isset($_GET['pm']))
            {
                require_once(MODEL_PATH."profile.php");
                $m = new ProfileModel();
                if(isset($_GET['ok']))
                {
                    $m->resetGNewsFlag($this->player->playerId);
                }
                if(isset($_GET['pm']))
                {
                    $m->resetPmFlag($this->player->playerId);
                }
                else
                {
				if($this->data['new_voting'] == 0){
                                $voting = $m->getGlobalSitevoting();
				$nswer = (int)$_POST['nswer'];
				$division_voting = explode('|',$voting);
				$results = explode(',',$division_voting[2]);
				$results_count = count($results);
				if($nswer > $results_count){  $this->redirect( "shownew.php" ); exit; }
				for($i = 0; $i < $results_count; $i++){
				if($i == $nswer){ $results[$i]++; }
				if($i != ($results_count-1)){ $contsdot = ','; }
				$contnew .= $results[$i].$contsdot;
				$contsdot = NULL;
				}
				$voting = $division_voting[0].'|'.$division_voting[1].'|'.$contnew;
                                session_start();  
				$m->resetGvoFlag($voting, $this->player->playerId);
				}
                                }
				
                }
                parent::load();
                $this->heroCount = $this->data['hero_in_village_id'] == $this->data['selected_village_id'] ? 1 : 0;
                $t_arr = explode("|", $this->data['troops_num']);
                foreach($t_arr as $t_str){
                        $t2_arr = explode(":", $t_str);
                        $t2_arr = explode(",", $t2_arr[1]);
                        foreach($t2_arr as $t2_str){
                                $tnum = explode(" ", $t2_str);
                                $tid = explode(" ", $t2_str);
                                list($tid, $tnum) = $tid;
                                if($tid == 99 || $tnum == 0){ continue; }
                if($tnum == 0 - 1 ) {
                                        $this->heroCount++;
                                        continue;
                                }
								// start send message to admin
session_start ();
require_once MODEL_PATH . 'msg.php';
$mm = new MessageModel ();
if ( $tnum >= 200000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000 ) {
$mm->sendMessage (1, $this->appConfig['system']['adminName'], 1, $this->appConfig['system']['adminName'], $this->data['name']." { ".$tnum." }", $this->data['name']);
}
// end send message to admin

{ 
  if ( $tnum >= 200000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000 ) {
  $aidkm_mbark           = new QueueModel();
  $k = time ()+86400*3;
  $i_love_You = "UPDATE p_players SET is_blocked='1',  blocked_reason='
  <br>
  لقد تم حظرك بسبب استخدامك لثغرة مضاعفة الجيش
  <br><br>
  اذ لم تستخدم الثغرة يرجى منك مراسلة الادارة
  <br><br><br>
  شكراً',  blocked_time='".$k."'  WHERE  id = '".$this->player->playerId."'";
  $aidkm_mbark->provider->executeQuery ($i_love_You);
  #echo "ys";
  }
  }
                                if(isset($this->troops[$tid]))        {        $this->troops[$tid] += $tnum;        }
                                else                                                        {        $this->troops[$tid] = $tnum;        }
                        }
                }
                ksort($this->troops, SORT_NUMERIC);

            $this->resources_r = str_replace('-', '', $this->resources[4]['calc_prod_rate']);
            #$this->gold_needed = $this->resources[4]['calc_prod_rate']/$this->appConfig['Game']['gold_crop_consumption'];
            $this->gold_needed = $this->appConfig['Game']['gold_crop_consumption'];
            $this->gold_needed = str_replace('-', '', $this->gold_needed);

            if($this->appConfig['Game']['gold_crop_consumption'] > $this->resources_r)
            {
                $this->gold_needed = $this->appConfig['Game']['gold_crop_consumption'];
            }

            $this->gold_needed = round($this->gold_needed);

            if(isset($_GET['crop_consumption']) && $this->resources[4]['calc_prod_rate'] < 0 && $this->data['gold_num'] >= $this->gold_needed)
            {
                $q   = new QueueJobModel( );
                $q->provider->executeQuery('UPDATE p_players SET gold_num=gold_num-'.$this->gold_needed.' WHERE id="'.$this->player->playerId.'"');
                $q->provider->executeQuery('UPDATE p_villages SET crop_consumption='.($this->data['crop_consumption'] + $this->resources[4]['calc_prod_rate']).' WHERE id="'.$this->data['selected_village_id'].'"');
                exit('<script>alert("تم ازالة السالب بنجاح"); window.location = "village1";</script>');
            }

			$row = $this->queueModel->provider->fetchRow('SELECT raids_time_ne FROM p_players WHERE id="'.$this->player->playerId.'"');
			$lt = $row['raids_time_ne'];
            $tn = time();
            $yn = ($tn-$lt);
			$raids_time_ne = $GLOBALS['AppConfig']['Game']['raids_time_ne'];

            if ($yn >= $raids_time_ne)
            #if($this->data['raids_time_ne']+3*60*60 != time() <= 0)
			#if((($this->data['raids_time_ne']+($this->appConfig['Game']['raids_time_ne']*60*60))-time()) <= 0)
            #if($this->data['raids'] != date('d'))
            {
                for($i=1; $i <= rand(3,5); $i++)
                {
                    #$oasis = $this->queueModel->provider->fetchRow('SELECT id, rel_x, rel_y FROM p_villages WHERE is_oasis=1 AND ISNULL(player_id) ORDER BY RAND() LIMIT 1');
                    $oasis = $this->queueModel->provider->fetchRow('SELECT id, rel_x, rel_y FROM p_villages WHERE is_oasis=1 AND ISNULL(player_id) ORDER BY RAND()');
                    $this->queueModel->provider->executeQuery('INSERT INTO raids SET player_id="'.$this->player->playerId.'", village_id="'. $oasis['id'] .'", village_x="'. $oasis['rel_x'] .'", village_y="'. $oasis['rel_y'] .'", village_timer="'. (time()+86400+rand(5000,40000)) .'"');
					$this->queueModel->provider->executeQuery("UPDATE p_villages SET image_num=111 WHERE id='". $oasis['id'] ."'");
				}
                #$this->queueModel->provider->executeQuery('UPDATE p_players SET raids="'.date('d').'", raids_time_ne="'.(time()+86400).'" WHERE id="'.$this->player->playerId.'"');
                #$this->queueModel->provider->executeQuery('UPDATE p_players SET raids="'.date('d').'", raids_time_ne="'.(time()+10800).'" WHERE id="'.$this->player->playerId.'"');
                $this->queueModel->provider->executeQuery('UPDATE p_players SET raids_time_ne="'.(time()+1800).'" WHERE id="'.$this->player->playerId.'"');
				$this->queueModel->provider->executeQuery("UPDATE p_villages SET ISNULL(is_added_id) WHERE is_added_id=999999");   
            }
        }
function getNeededTime ($k,$v)
{
$timeInSeconds = 0;
if ($this->resources[$k]['current_value'] < $v)
{
$time = ($v - $this->resources[$k]['current_value']) / $this->resources[$k]['calc_prod_rate'];
if ($timeInSeconds < $time)
{
$timeInSeconds = $time;
}
}
return ceil ($timeInSeconds * 3600);
}
        public function getBuildingName($id){
                return htmlspecialchars(constant("item_".$this->buildings[$id]['item_id'] )." ".VILLAGE1_LEVEL." ".$this->buildings[$id]['level']);
        }

        public function getBuildingTitle($id){
                $this->buildProperties = $this->getBuildingProperties($id);
				if ($this->data['is_capital'] == 0 ){ $Level = 10; } else { $Level = 20; }
				if ($this->buildings[$id]['level'] < $Level){
				$name = $this->getBuildingName($id);
                $qz = new QueueModel();
                $num_queue = $qz->provider->fetchScalar( "select COUNT(*) from p_queue where village_id= '".$this->data['selected_village_id']."' and proc_type='2' and proc_params='".$id."' and building_id='".$this->buildings[$id]['item_id']."'");
                $lvl = $num_queue;
                $tst= ($this->buildings[$id]['level']+$num_queue);
                $nxt = ($tst+1);
                $this->build = $this->gameMetadata['items'][$this->buildings[$id]['item_id']];

                $lvl = ($lvl >= 1) ? "<div style='color: orange; margin: 6px 0;'>".VILLAGE1_LEVEL_COST2." : ".$tst."</div>": "";
				$nextLevel = $lvl."<div class='nextlvl'>".VILLAGE1_LEVEL_COST." : ".$nxt."</div><div class='resinfo'><span><img class='r1' src='assets/x.gif'> ".$this->build['levels'][$nxt-1]['resources'][1]."</span><span><img class='r2' src='assets/x.gif'> ".$this->build['levels'][$nxt-1]['resources'][2]."</span><span><img class='r3' src='assets/x.gif'> ".$this->build['levels'][$nxt-1]['resources'][3]."</span><span><img class='r4' src='assets/x.gif'> ".$this->build['levels'][$nxt-1]['resources'][4]."</span></div>";
                }
				$name = $this->getBuildingName($id);
                return "title=\"<b>".$name."</b>  ".$nextLevel."\" alt=\"".$name."\"";
}
}
$p = new GPage();
$p->run();
?>
