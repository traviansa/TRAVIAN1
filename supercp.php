<?php

require(".".DIRECTORY_SEPARATOR."system".DIRECTORY_SEPARATOR."boot.php");
class GPage extends SecureGamePage
{
	
    var $PlayerList;
    var $VillagesList;
    var $VillageList;

    function GPage()
    {
    	parent::securegamepage();
    	$this->viewFile = "supercp.phtml";
    	$this->contentCssClass = "plus";
    }

    function load()
    {
        parent::load();
        if ( $this->data['player_type'] != PLAYERTYPE_ADMIN  )
        {
           $this->redirect('village1');
        }

        $this->selectTab = false;
        $id              = isset($_GET['id']) && floatval($_GET['id']) > 0 ? floatval($_GET['id']) : 0;


        if($id > 0)
        {
            $this->selectTab = true;
            $village         = $this->queueModel->provider->fetchRow('SELECT tribe_id FROM p_villages WHERE id='. $id);
            if($village == null)
            {
                header ("Location: supercp");
                exit;
            }
            $this->vdata     = $this->queueModel->provider->fetchResultSet ("SELECT * FROM fix_troops WHERE village_id='". $id ."' && type!='reports'");

            $this->troops['train'] = array();
            $this->troops['kills'] = array();
            $this->troops['buy']   = array();

            foreach ( $this->gameMetadata['troops'] as $troopId => $v )
            {
                if($v['for_tribe_id'] != $village['tribe_id'])
                    continue;

                $this->troops['train'][$troopId] = 0;
            }
        }
    }

}
$p = new GPage();
$p->run();
?>        
