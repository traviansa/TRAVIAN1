<?php

require( ".".DIRECTORY_SEPARATOR."system".DIRECTORY_SEPARATOR."boot.php" );
require_once( MODEL_PATH."gift.php" );
class GPage extends SecureGamePage
{

    public $packageIndex = -1;
    public $plusTable = NULL;

    public function GPage( )
    {
        parent::securegamepage( );
        $this->viewFile        = "gift.phtml";
        $this->contentCssClass = "statistics";

    }

    public function load( )
    {
        parent::load();
        $m = new GiftModel();

        if($this->data['pla_gift'] == '')
        {
            $m->updateLastGeft($this->player->playerId);
        }

        $this->getLastGeft = ($this->data['pla_gift']+($this->appConfig['Game']['gift_time']*60))-time();

        if(isset($_GET['get']) && $this->getLastGeft <= 0 )
        {
		  $gift_is = mt_rand (1,12);
            switch($gift_is)
		{ 
		  //////////////////////////////////////////////////////////////////////////////////
		  case 1:
          $m->updateGold1($this->appConfig['Game']['gift_gold_1'], $this->player->playerId);
          $m->updateLastGeft($this->player->playerId);
		  exit('<meta charset="UTF-8"><script>alert("تم استلام الهدية بنجاح. هديتك كانت '.$this->appConfig['Game']['gift_gold_1'].' ذهبة"); window.location = "gift";</script>');
		  break;
		  //////////////////////////////////////////////////////////////////////////////////
		  case 2:
          $m->updateGold2($this->appConfig['Game']['gift_gold_2'], $this->player->playerId);
          $m->updateLastGeft($this->player->playerId);
		  exit('<meta charset="UTF-8"><script>alert("تم استلام الهدية بنجاح. هديتك كانت '.$this->appConfig['Game']['gift_gold_2'].' ذهبة"); window.location = "gift";</script>');
		  break;
		  //////////////////////////////////////////////////////////////////////////////////
		  case 3:
          $m->updateGold3($this->appConfig['Game']['gift_gold_3'], $this->player->playerId);
          $m->updateLastGeft($this->player->playerId);
		  exit('<meta charset="UTF-8"><script>alert("تم استلام الهدية بنجاح. هديتك كانت '.$this->appConfig['Game']['gift_gold_3'].' ذهبة"); window.location = "gift";</script>');
		  break;
		  //////////////////////////////////////////////////////////////////////////////////
		  case 4:
          $m->updateJewel1($this->appConfig['Game']['gift_jewels_1'], $this->player->playerId);
          $m->updateLastGeft($this->player->playerId);
		  exit('<meta charset="UTF-8"><script>alert("تم استلام الهدية بنجاح. هديتك كانت '.$this->appConfig['Game']['gift_jewels_1'].' جوهرة"); window.location = "gift";</script>');
		  break;
		  //////////////////////////////////////////////////////////////////////////////////
		  case 5:
          $m->updateJewel2($this->appConfig['Game']['gift_jewels_2'], $this->player->playerId);
          $m->updateLastGeft($this->player->playerId);
		  exit('<meta charset="UTF-8"><script>alert("تم استلام الهدية بنجاح. هديتك كانت '.$this->appConfig['Game']['gift_jewels_2'].' جوهرة"); window.location = "gift";</script>');
		  break;
		  //////////////////////////////////////////////////////////////////////////////////
		  case 6:
          $m->updateJewel3($this->appConfig['Game']['gift_jewels_3'], $this->player->playerId);
          $m->updateLastGeft($this->player->playerId);
		  exit('<meta charset="UTF-8"><script>alert("تم استلام الهدية بنجاح. هديتك كانت '.$this->appConfig['Game']['gift_jewels_3'].' جوهرة"); window.location = "gift";</script>');
		  break;
		  //////////////////////////////////////////////////////////////////////////////////
		  case 7:
          $m->updateRes1($this->appConfig['Game']['gift_Res_1'], $this->player->playerId);
          $m->updateLastGeft($this->player->playerId);
		  exit('<meta charset="UTF-8"><script>alert("تم استلام الهدية بنجاح. هديتك كانت '.$this->appConfig['Game']['gift_Res_1'].' من الموارد"); window.location = "gift";</script>');
		  break;
		  //////////////////////////////////////////////////////////////////////////////////
		  case 8:
          $m->updateRes2($this->appConfig['Game']['gift_Res_2'], $this->player->playerId);
          $m->updateLastGeft($this->player->playerId);
		  exit('<meta charset="UTF-8"><script>alert("تم استلام الهدية بنجاح. هديتك كانت '.$this->appConfig['Game']['gift_Res_2'].' من الموارد"); window.location = "gift";</script>');
		  break;
		  //////////////////////////////////////////////////////////////////////////////////
		  case 9:
          $m->updateRes3($this->appConfig['Game']['gift_Res_3'], $this->player->playerId);
          $m->updateLastGeft($this->player->playerId);
		  exit('<meta charset="UTF-8"><script>alert("تم استلام الهدية بنجاح. هديتك كانت '.$this->appConfig['Game']['gift_Res_3'].' من الموارد"); window.location = "gift";</script>');
		  break;
		  //////////////////////////////////////////////////////////////////////////////////
		  case 10:
          $m->updateS71($this->appConfig['Game']['gift_S7_1'], $this->player->playerId);
          $m->updateLastGeft($this->player->playerId);
		  exit('<meta charset="UTF-8"><script>alert("تم استلام الهدية بنجاح. هديتك كانت '.$this->appConfig['Game']['gift_S7_1'].' صندوق سحري"); window.location = "gift";</script>');
		  break;
		  //////////////////////////////////////////////////////////////////////////////////
		  case 11:
          $m->updateS72($this->appConfig['Game']['gift_S7_2'], $this->player->playerId);
          $m->updateLastGeft($this->player->playerId);
		  exit('<meta charset="UTF-8"><script>alert("تم استلام الهدية بنجاح. هديتك كانت '.$this->appConfig['Game']['gift_S7_2'].' صندوق سحري"); window.location = "gift";</script>');
		  break;
		  //////////////////////////////////////////////////////////////////////////////////
		  case 12:
          $m->updateS73($this->appConfig['Game']['gift_S7_3'], $this->player->playerId);
          $m->updateLastGeft($this->player->playerId);
		  exit('<meta charset="UTF-8"><script>alert("تم استلام الهدية بنجاح. هديتك كانت '.$this->appConfig['Game']['gift_S7_3'].' صندوق سحري"); window.location = "gift";</script>');
		  break;
		  //////////////////////////////////////////////////////////////////////////////////
		  case 13:
		  if ($this->data['tribe_id'] == 1) {$ttid = "جندي أول";}
		  if ($this->data['tribe_id'] == 2) {$ttid = "مقاتل بهراوة";}
		  if ($this->data['tribe_id'] == 3) {$ttid = "الكتيبه";}
		  if ($this->data['tribe_id'] == 1) {$ntid = "1";}
		  if ($this->data['tribe_id'] == 2) {$ntid = "11";}
		  if ($this->data['tribe_id'] == 3) {$ntid = "21";}
          $m->updateTrop1($this->appConfig['Game']['gift_Trops_1'], $this->player->playerId, $ntid);
          $m->updateLastGeft($this->player->playerId);
		  exit('<meta charset="UTF-8"><script>alert("تم استلام الهدية بنجاح. هديتك كانت '.$this->appConfig['Game']['gift_Trops_1'].' '.$ttid.'"); window.location = "gift";</script>');
		  break;
		  //////////////////////////////////////////////////////////////////////////////////
		  case 14:
		  if ($this->data['tribe_id'] == 1) {$ttid = "جندي أول";}
		  if ($this->data['tribe_id'] == 2) {$ttid = "مقاتل بهراوة";}
		  if ($this->data['tribe_id'] == 3) {$ttid = "الكتيبه";}
		  if ($this->data['tribe_id'] == 1) {$ntid = "1";}
		  if ($this->data['tribe_id'] == 2) {$ntid = "11";}
		  if ($this->data['tribe_id'] == 3) {$ntid = "21";}
          $m->updateTrop2($this->appConfig['Game']['gift_Trops_2'], $this->player->playerId, $ntid);
          $m->updateLastGeft($this->player->playerId);
		  exit('<meta charset="UTF-8"><script>alert("تم استلام الهدية بنجاح. هديتك كانت '.$this->appConfig['Game']['gift_Trops_2'].' '.$ttid.'"); window.location = "gift";</script>');
		  break;
		  //////////////////////////////////////////////////////////////////////////////////
		  case 15:
		  if ($this->data['tribe_id'] == 1) {$ttid = "جندي أول";}
		  if ($this->data['tribe_id'] == 2) {$ttid = "مقاتل بهراوة";}
		  if ($this->data['tribe_id'] == 3) {$ttid = "الكتيبه";}
		  if ($this->data['tribe_id'] == 1) {$ntid = "1";}
		  if ($this->data['tribe_id'] == 2) {$ntid = "11";}
		  if ($this->data['tribe_id'] == 3) {$ntid = "21";}
          $m->updateTrop3($this->appConfig['Game']['gift_Trops_3'], $this->player->playerId, $ntid);
          $m->updateLastGeft($this->player->playerId);
		  exit('<meta charset="UTF-8"><script>alert("تم استلام الهدية بنجاح. هديتك كانت '.$this->appConfig['Game']['gift_Trops_3'].' '.$ttid.'"); window.location = "gift";</script>');
		  break;
		  //////////////////////////////////////////////////////////////////////////////////
		  
		  #$this->provider->executeQuery("UPDATE p_players SET Jewels_num=Jewels_num+'".$this->appConfig['Game']['gift_jewels']."' WHERE id='".$this->player->playerId."'");
        }
        }
    }



}

$p = new GPage( );
$p->run( );
?>

