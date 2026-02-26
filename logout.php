<?php
##############################
##    Coded By Alabhawi     ##
##    Skype :  Alabhawi     ##
##    Phone : 0551602924    ##
##############################
require( ".".DIRECTORY_SEPARATOR."system".DIRECTORY_SEPARATOR."boot.php" );
class GPage extends securegamepage
{
    public function GPage( )
    {
        parent::securegamepage( );
        $this->viewFile = "logout.phtml";
	$this->layoutViewFile = "layout".DIRECTORY_SEPARATOR."form.phtml";
        $this->contentCssClass = "logout";
    }
    public function load( )
    {
        if ( $this->player->isSpy )
        {
            $gameStatus = $this->player->gameStatus;
            $uid = $this->player->prevPlayerId;
            $this->player = new Player( );
            $this->player->playerId = $uid;
            $this->player->isAgent = FALSE;
            $this->player->gameStatus = $gameStatus;
            $this->player->save( );
            $this->redirect( "village1.php" );
        }
        else
        {
            $this->player->logout( );
            unset($_SESSION);
            $this->player = NULL;
        }
    }
    public function preRender( )
    {
    }
}
$p = new GPage( );
$p->run( );
?>
