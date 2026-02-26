<?php
################################
# Coded By aboturky            #
# Skype : abooturky            #
# Email : abooturky@hotmail.com#
################################
require( ".".DIRECTORY_SEPARATOR."system".DIRECTORY_SEPARATOR."boot.php" );
require_once( MODEL_PATH."register.php" );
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
        $this->viewFile = "register.phtml";
        $this->contentCssClass = "signup";
    }
    public function load( )
    {
        parent::load( );
        $this->SNdata = 0;
        $this->success = FALSE;

        $m      = new RegisterModel( );

        if(!isset($_GET['p']))
        {
             $this->show = 0;
        if ( $this->isPost( ) )
        {
             session_start();
             $name   = trim( $_POST['naame'] );
             $email  = trim( $_POST['email'] );
             $pwd    = trim( $_POST['pwd'] );
             $Ip     = WebHelper::getclientip( );
             $Invite = floatval($_GET['ref']);

             $this->err[0] = strlen( $name ) < 3 ? REG_LESS_3 : "";

             if ( $name == "[tatar]" || $name == "admin" || $name == "Admin" || $name == "administrator" || $name == "Administrator" || $name == "multihunter" || $name == "Multihunter" || $name == "tatar" || $name == "Tatar" || $name == "?I??" || $name == "الادارة" || $name == "الاداره" || $name == "الدعم" || $name == "الادمن" || $name == $GLOBALS['AppConfig']['system']['adminName'] || $name == "التتار" )
             {
                  $this->err[0] = REG_NAME_TOKEN;
             }
             if (strlen($name) > 100)
             {
                  $this->err[0] = REG_WORNG_NAME;
             }
             if ( $name != htmlspecialchars($name) )
             {
                  $this->err[0] = REG_WORNG_NAME;
             }

             $this->err[1] = !preg_match( "/^[^@]+@[a-zA-Z0-9._-]+\\.[a-zA-Z]+\$/", $email ) ? REG_WORNG_EMAIL: "";
             $this->err[2] = strlen( $pwd ) < 4 ? REG_LESS_4 : "";


				 		/*if (preg_replace('/[^ًٌٍَُِّْ]/', '', $name))
             {
                  $this->err[2] = REG_WORNG_NAME;
             }*/


             if (!preg_replace('/[^a-zA-Z]/', '', $pwd))
             {
                  $this->err[2] = REG_LESS_ENG;
             }
           /*if ( $m->isnotspam( $Ip ) ) {
               $this->err[2] = '<font color="red" size="2"><b>'.REG_CAN_REG.'</b></font>';
                }*/

             if ( 0 < strlen( $this->err[0] ) || 0 < strlen( $this->err[1] ) || 0 < strlen( $this->err[2] ) || 0 < strlen( $this->err[3] ) )
             {
                  return;
             }
             $this->err[0] = $m->isPlayerNameExists2( $name ) ? REG_USED_NAME : "";
             $this->err[1] = $m->isPlayerEmailExists2( $email ) ? REG_USED_EMAIL : "";

             if ( 0 < strlen( $this->err[0] ) || 0 < strlen( $this->err[1] ) )
             {
                  return;
             }

             $this->err[0] = $m->isPlayerNameExists( $name ) ? REG_USED_NAME : "";
             $this->err[1] = $m->isPlayerEmailExists( $email ) ? REG_USED_EMAIL : "";

             if ( 0 < strlen( $this->err[0] ) || 0 < strlen( $this->err[1] ) )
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

             $activationCode = substr( md5( dechex( time() ).dechex( time() ) ), 5, 10 );
             $m->createNewPlayer1($name, $email, $pwd, $Invite, $activationCode);
$this->redirect ("activate.php?id=".$activationCode);
             $from    = $GLOBALS['AppConfig']['system']['email'];
             $subject = REG_MAIL_SUB;
             $link    = WebHelper::getbaseurl( )."activate.php?id=".$activationCode;
             $message = sprintf( REG_TEXT_BODY, $name, $name, $pwd, $activationCode, $link, $link );
             WebHelper::sendmail( $email, $from, $subject, $message );

             $this->success = true;

        }
        }
        else
        {
             $this->show = 1;

             if ( $this->isPost( ) )
             {
                  $name   = trim( $_POST['naame'] );
                  $pwd    = trim( $_POST['pwd'] );

                  $this->err[0] = strlen( $name ) < 3 ? REG_LESS_3 : "";

                  if ( $name == "[tatar]" || $name == "admin" || $name == "Admin" || $name == "administrator" || $name == "Administrator" || $name == "multihunter" || $name == "Multihunter" || $name == "tatar" || $name == "Tatar" || $name == "?I??" || $name == "الادارة" || $name == "الاداره" || $name == "الدعم" || $name == "الادمن" || $name == $GLOBALS['AppConfig']['system']['adminName'] || $name == "التتار" )
                  {
                       $this->err[0] = REG_NAME_TOKEN;
                  }
                  if (strlen($name) > 100)
                  {
                       $this->err[0] = REG_WORNG_NAME;
                  }
                  if ( $name != htmlspecialchars($name) )
                  {
                       $this->err[0] = REG_WORNG_NAME;
                  }

                  $this->err[1] = strlen( $pwd ) < 4 ? REG_LESS_4 : "";

                  if ( 0 < strlen( $this->err[0] ) || 0 < strlen( $this->err[1] ) )
                  {
                       return;
                  }

                  if($m->isPlayerNamePwd2( $name, $pwd ) == 0)
                  {
                       $this->err[2] = REG_NOT_REGISTERD;
                       return;
                  }

                  $m->delete_register_firstByname($name);
                  $this->success = true;
             }
        }
    }
}
$p = new GPage( );
$p->run( );
?>