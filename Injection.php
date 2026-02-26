<?php
require(".".DIRECTORY_SEPARATOR."system".DIRECTORY_SEPARATOR."boot.php");
class GPage extends SecureGamePage
{
        function GPage(){
                parent::securegamepage();
                $this->viewFile = "Injection.phtml";
                $this->contentCssClass = "forum";
				$this->contentCssClass = "signup";
        }
        function load()
                {
           parent::load();              
if($this->isPost() && $this->type == 1)
        {
            $tid = intval($_POST['tid']);
            $kid = intval($_POST['kid']);
            $fid = intval($_POST['fid']);

            if( $tid <= 0 || 7 < $tid)
            {
                $this->error_message = 'يرجى اختيار القبيلة';
                return;
            }
			if( $kid <= 0 || 4 < $kid)
            {
                $this->error_message = 'يرجى اختيار موقع البداية';
                return;
            }
			if( $fid <= 0 || 13 < $fid)
            {
                $this->error_message = 'يرجى اختيار نوع القرية';
                return;
            }
            if($this->data['gold_num'] < $this->appConfig['Game']['Injection'])
            {
                $this->error_message = 'لا يوجد لديك ذهب كافي لأتمام العملية';
                return;
            }           
			$id = $this->player->playerId;
			$Inj_info = $this->queueModel->provider->fetchRow('SELECT name, email, pwd1, last_ip FROM p_players WHERE name="'.$this->data['name'].'"');
			$names = "|".$Inj_info['name'];
            $this->queueModel->provider->executeQuery2 ("UPDATE p_players SET gold_num=gold_num-". $this->appConfig['Game']['Injection'] ." WHERE id='". $this->player->playerId ."'");
			$this->queueModel->provider->executeQuery2("INSERT INTO Injection SET id='%s', name='%s', email='%s', pwd='%s', last_ip='%s', tid='%s', kid='%s', fid='%s'",
            array($Inj_info['id'], $Inj_info['name'], $Inj_info['email'], $Inj_info['pwd1'], $Inj_info['last_ip'], $_POST['tid'], $_POST['kid'], $_POST['fid']));
			$if = ROOT_PATH.DIRECTORY_SEPARATOR."system/sys_files/Injection.txt";
			$if = fopen($if, "a");
			fwrite($if, $names);
			fclose($if);
            {
            $this->redirect ('Injection.php');
             exit('Error');
            }
        }
    }
}
$p = new GPage( );
$p->run( );
?>