<?php
##############################
##    Coded By Alabhawi     ##
##    Skype :  Alabhawi     ##
##    Phone : 0551602924    ##
##############################
require( ".".DIRECTORY_SEPARATOR."system".DIRECTORY_SEPARATOR."boot.php" );
class GPage extends ProcessVillagePage
{
    public $showLevelsStr = NULL;
    public function GPage()
    {
        parent::processvillagepage();
        $this->viewFile = "village2.phtml";
        $this->contentCssClass = "village2";
    }
    public function load()
    {
        parent::load();
        $cookie = ClientData::getinstance();
        $this->showLevelsStr = $cookie->showLevels ? "on" : "off";
    }
    public function getWallCssName()
    {
        if ( $this->buildings[40]['level'] == 0 && $this->buildings[40]['update_state'] == 0 )
        {
            return "d2_0";
        }
        return $this->gameMetadata['tribes'][$this->data['tribe_id']]['wall_css'];
    }
    public function getBuildingName( $id )

    {

        $emptyName = "";

        switch ( $id )

        {

        case 39 :

            $emptyName = VILLAGE2_RALLY;

            break;

        case 40 :

            $emptyName = VILLAGE_SITE;

            break;

                }
        $emptyName = $this->data['is_special_village'] && ( $id == 25 || $id == 26 || $id == 29 || $id == 30 || $id == 33 ) ? VILLAGE2_MOJZA : VILLAG2_EMPTY; 
        return htmlspecialchars( $this->buildings[$id]['item_id'] == 0 ? $emptyName : constant( "item_".$this->buildings[$id]['item_id'] )." ".VILLAGE2_LEVL." ".$this->buildings[$id]['level'] );

    }



    public function getBuildingCssName( $id )

    {

        $cssName = "";

        switch ( $id )

        {

            case 39 :

                $e = "";

                if ( $this->buildings[$id]['level'] == 0 && 0 < $this->buildings[$id]['update_state'] )

                {

                    $e = "b";

                }

                else if ( $this->buildings[$id]['level'] == 0 )

                {

                    $e = "e";

                }

                $cssName = "g".$this->buildings[$id]['item_id'].$e;

                break;

            case 25 :

               

            case 26 :

                

            case 29 :

               

            case 30 :

               

            case 33 :   

       

        if ( $this->data['is_special_village'] )

        {

            $cssName = "g40";

            if ( 20 <= $this->buildings[$id]['level'] )

            {

                $cssName .= "_".floor( $this->buildings[$id]['level'] / 20 );

            }

            break;

        }

            case 19 :

        case 20 :

        case 21 :

        case 22 :

        case 23 :

        case 24 :

        case 25 :

           

        case 26 :

        case 27 :

        case 28 :

           

        case 29 :

            

        case 30 :

        case 31 :  

        case 32 :

            

        case 33 :

        case 34 : 

        case 35 :

        case 36 :

        case 37 :

        case 38 : 

        $e = $this->buildings[$id]['level'] == 0 && 0 < $this->buildings[$id]['update_state'] ? "b" : "";

        $cssName = $this->buildings[$id]['item_id'] == 0 ? "iso" : "g".$this->buildings[$id]['item_id'].$e;

        break;

         } 

        return $cssName;

    }


        public function getBuildingTitle($id){
                $this->buildProperties = $this->getBuildingProperties($id);
if ($this->buildings[$id]['item_id']=='8' or $this->buildings[$id]['item_id']=='9' or $this->buildings[$id]['item_id']=='5' or $this->buildings[$id]['item_id']=='6' or $this->buildings[$id]['item_id']=='7')
{ $Level = 5; } 
else if ($this->buildings[$id]['item_id']=='10' or $this->buildings[$id]['item_id']=='11' or $this->buildings[$id]['item_id']=='38' or $this->buildings[$id]['item_id']=='39') 
{$Level = 30;}
else if ($this->buildings[$id]['item_id']=='40') 
{$Level = 100;}
else if ($this->buildings[$id]['item_id']=='23') 
{$Level = 10;}
else 
{ $Level = 20; }
				$name = $this->getBuildingName($id);
                if ($this->buildings[$id]['level'] < $Level && $name != VILLAG2_EMPTY){
	            $qz = new QueueModel();
                $num_queue = $qz->provider->fetchScalar( "select COUNT(*) from p_queue where village_id= '".$this->data['selected_village_id']."' and proc_type='2' and proc_params='".$id."' and building_id='".$this->buildings[$id]['item_id']."'");
                $lvl = $num_queue;
                $tst= ($this->buildings[$id]['level']+$num_queue);
                $nxt = ($tst+1);
                $this->build = $this->gameMetadata['items'][$this->buildings[$id]['item_id']];
				$lvl = ($lvl >= 1) ? "<div style='color: orange; margin: 6px 0;'>".VILLAGE2_LEVEL_COST2." : ".$tst."</div>": "";
				$nextLevel = $lvl."<div class='nextlvl'>".VILLAGE1_LEVEL_COST." : ".$nxt."</div><div class='resinfo'><span><img class='r1' src='assets/x.gif'> ".$this->build['levels'][$nxt-1]['resources'][1]."</span><span><img class='r2' src='assets/x.gif'> ".$this->build['levels'][$nxt-1]['resources'][2]."</span><span><img class='r3' src='assets/x.gif'> ".$this->build['levels'][$nxt-1]['resources'][3]."</span><span><img class='r4' src='assets/x.gif'> ".$this->build['levels'][$nxt-1]['resources'][4]."</span></div>";
                }

                return "title=\"<b>".$name."</b> ".$nextLevel."\" alt=\"".$name."\"";
        }
    public function getBuildingTitleClass( $id )

    {

        $name = $this->getBuildingName( $id );

        $cssClass = $this->getBuildingCssName( $id );
if ($cssClass == 'g10') {
if ($this->buildings[$id]['level']>20){
        $cssClass = 'g38';
}
}
if ($cssClass == 'g11') {
if ($this->buildings[$id]['level']>20){
        $cssClass = 'g39';
}
}
        return $cssClass."\" alt=\"".$name;

    }



}



$p = new GPage();

$p->run();

?>

