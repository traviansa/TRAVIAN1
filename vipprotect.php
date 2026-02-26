<?php

require( ".".DIRECTORY_SEPARATOR."system".DIRECTORY_SEPARATOR."boot.php" );
class GPage extends SecureGamePage
{

    public $packageIndex = -1;
    public $plusTable = NULL;

    public function GPage( )
    {
        parent::securegamepage( );
        $this->viewFile = "vipprotect.phtml";
        $this->contentCssClass = "plus";

    }

    public function load( )
    {
        parent::load( );

    }



}

$p = new GPage( );
$p->run( );
?>

