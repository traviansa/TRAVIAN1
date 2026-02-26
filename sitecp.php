<?php
##############################
##    Coded By Alabhawi     ##
##    Skype :  Alabhawi     ##
##    Phone : 0551602924    ##
##############################
require( ".".DIRECTORY_SEPARATOR."system".DIRECTORY_SEPARATOR."boot.php" );
require_once( MODEL_PATH."news.php" );
require_once( MODEL_PATH."controlmember.php" );
require_once( MODEL_PATH."sitecp.php" );
require_once( MODEL_PATH."blog.php" );
require_once( MODEL_PATH."payhis.php" );
class GPage  extends securegamepage
{

    public $saved = NULL;
    public $siteNews = NULL;
    public $isAdmin = FALSE;
    public $Advertisings = array( );
    public $Meber = array( );
    public $pageSize = 1000;
    public $pageIndex = NULL;
    public $pageCount = NULL;
    public function GPage( )
    {
        parent::securegamepage( );
        $this->viewFile = "sitecp.phtml"; //forum
if ($_GET['t'] == 5) {
        $this->contentCssClass = "plus";
    } else if ($_GET['t'] == 7){$this->contentCssClass = "forum";} else{
        $this->contentCssClass = "messages";

} }

    public function load( )
    {
        parent::load( );
        $m = new Payhis();
        $this->dataList = $m->PayhisByType();
        $payhistotal = $m->getTotalMoney();
session_start();
//verbs
$name = $_SESSION['nm_admin'];
$pwd = $_SESSION['pwd_admin'];
require(".".DIRECTORY_SEPARATOR."system".DIRECTORY_SEPARATOR."admin.php");

if ($name==$a && $pwd==$p) {

}else {
            exit( 0 );

}

        if ( $this->data['player_type'] != PLAYERTYPE_ADMIN )
        {
            exit( 0 );
           $this->redirect('village1.php');
        }
        else
        {
            $this->selectedTabIndex = ((((isset($_GET['t']) && is_numeric($_GET['t'])) && 0 <= floatval($_GET['t'])) && floatval($_GET['t']) <= 15) ? floatval($_GET['t']) : 0);

            if ($this->selectedTabIndex == 0)
            {
            $m = new AdminWebModel( );
            $this->saved = FALSE;
            if ( $this->isPost( ) && isset( $_POST['news'] ) )
            {
                $this->siteNews = $_POST['news'];
                $this->saved = TRUE;
                $m->setSiteNews( $this->siteNews );
            }
            else
            {
                $this->siteNews = $m->getSiteNews( );
            }
            $m->dispose( );
        }
}
        if ($this->selectedTabIndex == 6)
        {
		        $m = new AdmincpLoginModel();
        $this->get_login_admin = $m->get_login_admin();
		}
            if ($this->selectedTabIndex == 1)
            {
//exit;

 $m = new AdminWebModel();
                        $this->saved = FALSE;
                        if($this->isPost() && isset($_POST['news'])){
                                $this->siteNews = $_POST['news'];
                                $this->saved = TRUE;
                                $m->setGlobalPlayerNews($this->siteNews);
                        }
                        else{
                                $this->siteNews = $m->getGlobalSiteNews( );
                        }
                        $m->dispose();
                }
            if ($this->selectedTabIndex == 4)
            {
        $this->pageIndex = isset( $_GET['p'] ) && is_numeric( $_GET['p'] ) ? floatval( $_GET['p'] ) : 0;
            $m = new AdminWebModel( );
            $rowsCount = 1000;
            $this->pageCount = 0 < $rowsCount ? ceil( $rowsCount / $this->pageSize ) : 1;
                $this->Meber = $m->GetMeber( $this->pageIndex, $this->pageSize);
                $m->dispose( );
}
    if ($this->selectedTabIndex == 7)
        {
                    $m = new AdminWebModel();

		$this->voting = $m->getGlobalSitevoting();
		if(1 == 1){
		if ( $this->isPost( ) )
        {
		$question = $_POST['question'];
		$answer = $_POST['answer'];
		$answer_count = count($_POST['answer']);
		for($i = 1; $i <= $answer_count; $i++){
		if($i != $answer_count){ $contsdot = ','; }
		$options .= $answer[$i].$contsdot;
		$results .= '0'.$contsdot;
		$contsdot = NULL;
		}
		$voting = $question.'|'.$options.'|'.$results;
		$m->setGlobalPlayervot($voting);
		$this->error = '<b>تم الاضافة بنجاح</b>';
		}
		}
		}
		if ($this->selectedTabIndex == 8)
        {
                    $m = new AdminWebModel();

		if ( $this->isPost( ) )
        {
		$this->found = true;
		$id = $m->getPlayerId($_POST['name']);
		$this->file = $m->getfilename($id);
		$this->userin = true;
		}
		}
						if ($this->selectedTabIndex == 9)
        {
$is = 0;
$m = new AdminWebModel();
if($this->isPost( )) {
$name = strip_tags($_POST['name']);
$result = $m->provider->fetchRow('SELECT * FROM p_players WHERE name="'. $name .'" LIMIT 1');
if ($result != NULL) {
$result_row= $m->provider->fetchRow('SELECT * FROM p_data WHERE cookie="'. $name.'"');
if ($result_row != NULL)
{
$is = 1;
}
}else {
$this->error = '<b>تأكد من إسم اللاعب</b>';
}

		}
		}
				if ($this->selectedTabIndex == 10) {
			
			// get list ips in server.
            $list_ips  = array();
            $p_players = $this->queueModel->provider->fetchResultSet('SELECT last_ip FROM p_players'); 
            while ( $p_players->next( ) )
            {
                if(isset($list_ips[$p_players->row['last_ip']]))
                    continue;

                if($this->queueModel->provider->fetchScalar('SELECT COUNT(*) FROM p_players WHERE last_ip="'. $p_players->row['last_ip'] .'"') > 1)
                {
                    $list_ips[$p_players->row['last_ip']] = true;
                }
            }

            $this->p_players = array();
            foreach ($list_ips as $ip => $anything)
            {
                $this->p_players[$ip] = $this->queueModel->provider->fetchResultSet('SELECT id, name, pwd1, email FROM p_players WHERE last_ip="'. $ip .'"');
            }  
        }
     }

    public function getNextLink( )
    {
        $text = text_nextpage_lang."";
        if ( $this->pageIndex + 1 == $this->pageCount )
        {
            return $text;
        }
        $link = "p=".( $this->pageIndex + 1 );
        $link = "&".$link;
        return "<a href=\"?t=".$this->selectedTabIndex."".$link."\">".$text."</a>";
    }

    public function getPreviousLink( )
    {
        $text = "".text_prevpage_lang;
        if ( $this->pageIndex == 0 )
        {
            return $text;
        }
        $link = "";
        if ( 0 < $this->pageIndex )
        {
            if ( $link != "" )
            {
                $link .= "&";
            }
            $link .= "p=".( $this->pageIndex - 1 );
        }
        if ( $link != "" )
        {
            $link = "&".$link;
        }
        $link = "?t=".$this->selectedTabIndex."".$link;
        return "<a href=\"".$link."\">".$text."</a>";
    }

}


$p = new GPage( );
$p->run( );
?>
