<?php

require( ".".DIRECTORY_SEPARATOR."system".DIRECTORY_SEPARATOR."boot.php" );
class GPage extends DefaultPage
{
    public function GPage( )
    {
        parent::DefaultPage( );
        $this->viewFile = "rule.phtml";
	    $this->layoutViewFile = "layout".DIRECTORY_SEPARATOR."form.phtml";
        $this->contentCssClass  = "login";
        $this->contentCssClass2 = "rule";
    }
    public function load( )
    {
        
    }
    public function preRender( )
    {
        
    }
}
$p = new GPage( );
$p->run( );
?>
