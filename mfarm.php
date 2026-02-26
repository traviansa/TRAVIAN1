<?php
################################
# Coded By aboturky            #
# Skype : abooturky            #
# Email : abooturky@hotmail.com#
################################
require( ".".DIRECTORY_SEPARATOR."system".DIRECTORY_SEPARATOR."boot.php" );
require_once( MODEL_PATH."queue.php" );
require_once( MODEL_PATH."mfarm.php" );
class GPage extends SecureGamePage
{

    public $packageIndex = -1;
    public $plusTable = NULL;

    public function GPage( )
    {
        parent::securegamepage( );
        $this->viewFile        = "mfarm.phtml";
        $this->contentCssClass = "statistics";

    }

    public function load( )
    {
        parent::load();
        $m = new MfarmModel();

        if($this->data['pla_mfarm'] == '')
        {
          $m->updateLastMfarm($this->player->playerId);
        }
		
        $this->getLastMfarm = ($this->data['pla_mfarm']+($this->appConfig['Game']['mfarm_time']*60))-time();

		if (isset ($_GET["updatefarm"]) and $this->data['gold_num'] >= $this->appConfig['Game']['updatefarm'] AND $this->data['gold_num'] <= $this->data['gold_num'] && $this->getLastMfarm <= 0)
        {
		  $m->updateMfarmGold($this->appConfig['Game']['updatefarm'], $this->player->playerId);
          $m->updateLastMfarm($this->player->playerId);
          #exit('<meta charset="UTF-8"><script data-cfasync="false">alert("تم تحديث الانتاج لجميع الموارد"); window.location = "mfarm.php";</script>');       
		}
    }



}

$p = new GPage( );
$p->run( );
?>