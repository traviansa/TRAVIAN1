<?php

require( ".".DIRECTORY_SEPARATOR."system".DIRECTORY_SEPARATOR."boot.php" );
require_once( LIB_PATH . "bot.php" );
require_once(MODEL_PATH . 'village4.php'); 
class GPage extends ProcessVillagePage
{
	public function GPage( )
	{
		parent::processvillagepage( );
		$this->viewFile 	= "drag_troops.phtml";
		$this->contentCssClass = "a2b";
	}

	public function load( )
	{
		parent::load( );

		#if(!$this->data['active_plus_account'])
		#{
			#exit;
        #}
        if ( $this->dataGame['blocked_time'] > time() )
        {
            $this->redirect ('village1');
            return null;
        }

        $this->readyToDrag  = false;
		$this->TroopsArray  = new Village4Model();
		$this->Villages 	= array();
		$this->VillagesName = array();
		$v_arr 				= explode( "\n", $this->data['villages_data'] );
        foreach ( $v_arr as $v_str )
        {
			list ($vid, $x, $y, $vname) = explode (' ', $v_str, 4);
			$this->Villages[$vid]['id'] = $vid;
			$this->Villages[$vid]['x']  = $x;
			$this->Villages[$vid]['y']  = $y;
			$this->VillagesName [$vid]  = $vname;
        }


        foreach ($this->Villages as $vid => $v)
        {
        	$troops_count = 0;
        	foreach($this->TroopsArray->getVillageTroops($v['id']) as $tid => $tnum)
        		$troops_count += $tnum;

        }


		if($this->isPost())
		{
			$village_id        = floatval($_POST['village_id']);
			$troops            = isset($_POST['troops']) ? $_POST['troops'] : array();

			if($this->data['villages_count'] <= 1)
			{
				$this->error_message = 'يجب ان يكون لديك اكثر من قرية حتى تستطيع سحب القوات';
				return;
			}
			if(!isset($this->Villages[$village_id]))
			{
				$this->error_message = 'يرجى المحاولة مره اخرى';
				return;
			}

			if(count($troops) == 0)
			{
				$this->error_message = 'يرجى تحديد القوات لسحبها';
				return;
			}

			$troops_total = 0;
			foreach ($this->Villages as $vid => $v)
        	{
        		if($village_id == $v['id'])
        			continue;

        		foreach($this->TroopsArray->getVillageTroops($v['id']) as $tid => $tnum)
        		{
        			$tnum 		   = isset($troops[$tid]) ? $tnum : 0;
        			$troops_total += $tnum; 
        		}
        	}

        	
        	if($troops_total == 0)
			{
				$this->error_message = 'مجموع عدد القوات صفر !, يرجى اختيار النوع بشكل صحيح';
				return;
			}

			//$this->readyToDrag = true;
			
			if ( isset ( $_POST['attack'] ) )
			{
				
				$add_troops = array();
				
				foreach( $this->Villages as $id => $value )
				{
					
					if ( $id == $this->data['selected_village_id'] )
					{
						
					}
					else
					{
						$allres = $value['resources'];
						while( $allres = explode(",",$allres) )
						{
						
							$p_villages = $this->queueModel->provider->fetchRow('SELECT troops_num FROM p_villages WHERE id="'. $id .'"');
							
							$troopsArray            = $this->getTroopsArray($p_villages['troops_num']);
							
							if (isset($troopsArray[0 - 1]))
							{
								foreach( $troopsArray[0 - 1] as $troopid => $troopvalue )
								{
									
									foreach( $troops as $ttid => $ttvalue )
									{
										if ( $troopid == $ttid and $ttvalue == 1 )
										{
											$addtroops[$ttid] = $troopvalue;
										}
									}
									
								}
								
							}

		
						}
						$this->addtroopstovil($this->data['selected_village_id'],$addtroops);
						$this->gotozerotroops($id,$troops);
						}
					
				}
				
			$this->redirect("drag_troops?ok");
						
			}

		}
	}
	
	function addtroopstovil ( $id , $troops )
	{
		
		$p_villages = $this->queueModel->provider->fetchRow('SELECT troops_num FROM p_villages WHERE id="'. $id .'"');
		
		$troopsArray            = $this->getTroopsArray($p_villages['troops_num']);
		
		//print_r($troopsArray[0 - 1]);
							
							if (isset($troopsArray[0 - 1]))
							{
								foreach( $troopsArray[0 - 1] as $troopid => $troopvalue )
								{
									
									foreach( $troops as $ttid => $ttvalue )
									{
										if ( $troopid == $ttid )
										{
											$troopsArray[0 - 1][$ttid] += $ttvalue;
										}
									}
									
								}
								
							}
							
		$mtroopsstr = $this->getTroopsString($troopsArray);
		
		//echo $troopsstr;
		
		$m = new QueueModel();
			   
		$m->provider->executeQuery2( "UPDATE `p_villages` SET `troops_num` = '".$mtroopsstr."' , `troops_num_check` = '".$mtroopsstr."' WHERE `id` = '". $id ."'" );
				
	
	}
	
	function gotozerotroops ( $id , $troops )
	{
		//echo "<Br><Br>".$id."<Br>";
		$p_villages = $this->queueModel->provider->fetchRow('SELECT troops_num FROM p_villages WHERE id="'. $id .'"');
		
		$troopsArray            = $this->getTroopsArray($p_villages['troops_num']);
		
		//print_r($troopsArray[0 - 1]);
							
							if (isset($troopsArray[0 - 1]))
							{
								foreach( $troopsArray[0 - 1] as $troopid => $troopvalue )
								{
									
									foreach( $troops as $ttid => $ttvalue )
									{
										if ( $troopid == $ttid and $ttvalue == 1 )
										{
											$troopsArray[0 - 1][$ttid] = 0;
										}
									}
									
								}
								
							}
							
		$troopsstr = $this->getTroopsString($troopsArray);
		
		//echo $troopsstr;
		
		$m = new QueueModel();
			   
		$m->provider->executeQuery2( "UPDATE `p_villages` SET `troops_num` = '".$troopsstr."' , `troops_num_check` = '".$troopsstr."' WHERE `id` = '". $id ."'" );
			
		
	}
	
	function getTroopsString($troopsArray)
        {
        $result = "";
        foreach ($troopsArray as $vid => $troopsNumArray)
            {
            if ($result != "")
                {
                $result .= "|";
                }
            $innerResult = "";
            foreach ($troopsNumArray as $tid => $num)
                {
                if ($innerResult != "")
                    {
                    $innerResult .= ",";
                    }
                if ($tid == 0 - 1)
                    {
                    $innerResult .= $num . " " . $tid;
                    }
                else
                    {
                    $innerResult .= $tid . " " . $num;
                    }
                }
            $result .= $vid . ":" . $innerResult;
            }
        return $result;
        }
	
	function getTroopsArray($troops_num)
        {
        $troopsArray = array();
        $t_arr       = explode("|", $troops_num);
        foreach ($t_arr as $t_str)
            {
            $t2_arr            = explode(":", $t_str);
            $vid               = $t2_arr[0];
            $troopsArray[$vid] = array();
            $t2_arr            = explode(",", $t2_arr[1]);
            foreach ($t2_arr as $t2_str)
                {
                $t = explode(" ", $t2_str);
                if ($t[1] == 0 - 1)
                    {
                    $troopsArray[$vid][$t[1]] = $t[0];
                    }
                else
                    {
                    $troopsArray[$vid][$t[0]] = $t[1];
                    }
                }
            }
        return $troopsArray;
        }

}
$p = new GPage( );
$p->run( );
?>