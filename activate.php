<?php
##############################
##    Coded By Alabhawi     ##
##    Skype :  Alabhawi     ##
##    Phone : 0551602924    ##
##############################
require( ".".DIRECTORY_SEPARATOR."system".DIRECTORY_SEPARATOR."boot.php" );
require_once( MODEL_PATH."register.php" );
require_once( MODEL_PATH."index.php" );
class GPage extends GamePage
{
    public $err = array
    (
        0 => "",
        1 => "",
        2 => "",
        3 => ""
    );
    public $success = NULL;
    public $SNdata = NULL;
    public $UserID = 0;

    public function GPage( )
    {
        parent::gamepage( );
        $this->viewFile        = "activate.phtml";
        $this->contentCssClass = "signup";
    }
    public function load( )
    {
        parent::load( );

        $m               = new RegisterModel();
        $id              = trim($_GET['id']);

             $get_register_first = $m->get_register_first($id);

             if($get_register_first == NULL)
             {
                  $this->redirect ('login.php');
             }
             if ( $this->isPost( ) )
             {
                  $this->err[0]  = !isset($_POST['tid']) || $_POST['tid'] != 1 && $_POST['tid'] != 2 && $_POST['tid'] != 3 /*&& $_POST['tid'] != 6 */&& $_POST['tid'] != 7 /*&& $_POST['tid'] != 8 && $_POST['tid'] != 9 */ ? ACT_SELECT_TRIBE: "";
                  $this->err[0] .= !isset( $_POST['kid'] ) || !is_numeric( $_POST['kid'] ) || $_POST['kid'] < 0 || 4 < $_POST['kid'] ? "<li>".ACT_COOSE_START."</li>" : "";
$this->err[0] .= !isset( $_POST['fid'] ) || !is_numeric( $_POST['fid'] ) || $_POST['fid'] <= 0 || 12 < $_POST['fid'] ? "<li>اختر نوع القريه</li>" : "";

                  if ( 0 < strlen( $this->err[0] ) )
                  {
                       return;
                  }
                  $this->datastats = $m->GetGsummaryData();
                  $start_time = (time()-$this->datastats['server_start_time']);
                  $regover = ($GLOBALS['AppConfig']['Game']['RegisterOver']*24*60*60);
                  if ($start_time > $regover)
                  {
                       exit;
                  }
                  $villageName = ACT_VILLAGE." ".$get_register_first['name'];
                  $Ip = WebHelper::getclientip( );
                  $result = $m->createNewPlayer( $get_register_first['name'], $get_register_first['email'], $get_register_first['pwd'], $_POST['tid'], $_POST['kid'], $villageName, $this->setupMetadata['map_size'], PLAYERTYPE_NORMAL, 1, $this->SNdata, $Ip, $get_register_first['invite'] ,  $_POST['fid'] );
                  $subject = ACT_HELLO1. $get_register_first['name'].ACT_HELLO2;
                  $time = date('Y-m-d G:i:s', strtotime("+1 seconds"));
                  $player = $m->provider->fetchRow("SELECT players_count FROM g_summary");
                  $alliances = $m->alliances();
                  $this->datastats = $m->GetGsummaryData();
                  $start_time = (time()-$this->datastats['server_start_time']);
                  $a = date('Y/m/d H:i:s');
                  $p = $GLOBALS['AppConfig']['Game']['protection'];
                  list($date, $day) = explode(' ', $a);
$message = ACT_HELLO1. $get_register_first['name'].ACT_REG_MSG;
   $adminname = $GLOBALS['AppConfig']['system']['adminName'];                
require_once( MODEL_PATH."msg.php" );
                  $mm = new MessageModel( );
                  $playerId = $m->provider->fetchScalar( "SELECT LAST_INSERT_ID() FROM p_players" );
                  $messageId = $mm->sendMessage( 1, $adminname, $playerId, $get_register_first['name'], $subject, $message );
                  $quizArray[] = $messageId;
                  if ( $result['hasErrors'] )
                  {
                       $m->delete_register_first($id);
                       exit('Error');
                  }
                  $m->delete_register_first($id);

                  $mq = new IndexModel();
                  $result = $mq->getLoginResult($get_register_first['name'], $get_register_first['pwd'], WebHelper::getclientip());
                  if(($result == NULL) or ($result['hasError'] != NULL) or (!$result['data']['is_active']))
                  {
                       $this->redirect ('login.php');
                       exit('Error');
                  }

                  $this->player = new Player();
                  $this->player->playerId = $result['playerId'];
                  $this->player->isAgent = $result['data']['is_agent'];
                  $this->player->actions = $result['data']['actions'];
                  $this->player->gameStatus = $result['gameStatus'];
                  $this->player->save();
                  $this->redirect ('village1.php');

             
        }


    }
}
$p = new GPage( );
$p->run( );
?>