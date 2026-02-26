<?php
require( ".".DIRECTORY_SEPARATOR."system".DIRECTORY_SEPARATOR."boot.php" );
class GPage extends ProcessVillagePage
{
public $showLevelsStr = NULL;
public function GPage( )
{
parent::processvillagepage( );
$this->viewFile = "village5.phtml";
$this->contentCssClass = "village2";
}
public function load( )
{
parent::load( );
$cookie = ClientData::getinstance( );
$this->showLevelsStr = $cookie->showLevels ? "on" : "off";
}
public function getWallCssName( )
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
$emptyName = buildin_place_railpoint;
break;
case 40 :
$emptyName = buildin_place_wall;
break;
default:
$emptyName = $this->data['is_special_village'] && ( $id == 25 || $id == 26 || $id == 29 || $id == 30 || $id == 33 ) ? buildin_place_topbuild : buildin_place_empty;
break;
}
return htmlspecialchars( $this->buildings[$id]['item_id'] == 0 ? $emptyName : constant( "item_".$this->buildings[$id]['item_id'] )." ".level_lang." ".$this->buildings[$id]['level'] );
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
case 47:
case 48 :
case 51:
case 52:
case 55:
case 41:
case 42:
case 43:
case 44:
case 45:
case 46:
case 47 :
case 48:
case 49 :
case 50 :
case 51 :
case 52:
case 53:
case 54 :
case 55 :
case 56:
case 57 :
case 58 :
case 59 :
case 60 :
case 40 :
$e = $this->buildings[$id]['level'] == 0 && 0 < $this->buildings[$id]['update_state'] ? "b" : "";
$cssName = $this->buildings[$id]['item_id'] == 0 ? "iso" : "g".$this->buildings[$id]['item_id'].$e;
}
return $cssName;
}
public function get_id( $id )
{
return $id;
}

public function getBuildingTitle( $id )
{
$name = $this->getBuildingName( $id );
return "title=\"".$name."\" alt=\"".$name."\"";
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
$p = new GPage( );
$p->run( );
?>