<?php

require '.' . DIRECTORY_SEPARATOR . 'system' . DIRECTORY_SEPARATOR . 'boot.php';
class GPage extends VillagePage
{
var $pro = null;
var $gift = null;
var $asks= null;
var $name_t = null;
var $disc = null;
var $ok = null;
function GPage ()
{
$this->customLogoutAction = TRUE;
parent::villagepage ();
if ($this->player == NULL)
{
exit (0);
}
$this->layoutViewFile = NULL;
$this->viewFile = 'tasks_pro.phtml';
$this->checkForGlobalMessage = FALSE;
}
function load ()
{
parent::load (); 
if( $this->appConfig['Game']['stop_task_pro'] != 0)
	{
		exit;
	}
function getOnlyMyTroops ($tr)
{
$all = 0;
$troops = array ();
$t_arr = explode ('|', $tr);
foreach ($t_arr as $t_str)
{
$t2_arr = explode (':', $t_str);
if ($t2_arr[0] == 0 - 1)
{
$t2_arr = explode (',', $t2_arr[1]);
foreach ($t2_arr as $t2_str)
{
$t = explode (' ', $t2_str);
if (isset ($troops[$t[0]]))
{
$troops += $t[0] = $t[1];
$all += $t[1];
continue;
}
else
{
$troops[$t[0]] = $t[1];
$all += $t[1];
continue;
}
}
continue;
}
}
return $all;
}
$this->pro = trim ($this->data['tasks_pro']);
$this->asks = array (
"",
"احتلال او بناء قمحيه",
"التطور",
"وضع عاصمة",
"الواحات",
"المخازن",
"المباني المهمه",
"تحسين القوات",
"التوسع",
"بناء البطل",
"قائمه بلاس",
"تدريب الجيوش",
"تدريب بطلك",
"تدريب الجيوش - 2",
"تدريب بطلك - 2",
"تدريب الجيوش - 3",
"التحف",
"نهب",
"المواطنين",
"الهجوم",
"البناء",
"النهب - 2",
"تدريب جيوش - 4",
"تدريب بطلك - 3",
"تدريب جيوش - 5"
);

$this->disc = array (
"",
"قم ببناء قريه قمحيه من نوع 9, 15, او 18 حقل",
"قم بتطوير حقول هذه القمحيه الى المستوى 20 ",
"قم بتحويل هذه القمحيه الى عاصمه",
"قم بتطوير قصر الابطال الى المستوى 20 ثم قم بأحتلال 6 واحات للتقوية الانتاج في العاصمه",
"هذه المهمه لتكبير مخازن القمحيه قم ببناء مخزنين و8 مخازن قمح لليتم الاحتفاظ بأكبر قدر من الموارد",
"قم ببناء أي من الثكنه او السوق او ساحة البطوله, اكثر المباني التي ستحتاجها في الحروب والنهب",
"قم ببحث وتحسين جميع قواتك في فرن صهر الحديد والاكادمية الحربيه",
"قم بنسخ او احتلال او بناء 12 قريه",
"قم ببناء بطل و قم بغيير اسمه",
#"قم ببناء بطل وغير اسمه وقم بتغير صورتك الشخصيه",
"قم بتفعيل قوة الهجوم والدفاع وزيادة حمولة القوات من البلاس",
"قم بتدريب 10 مليار جندي",
"قم بتدريب بطلك ليصل الى المستوى 1000",
"قم بتدريب 50 مليار جندي",
"قم بتدريب بطلك ليصل الى المستوى 50000",
"قم بتدريب 100 مليار جندي",
"قم باحتلال تحفه",
"قم بنهب 10 مليون مورد",
"قم بتوصيل عدد سكانك الى 15000 ساكن",
"قم بقتل 5 ملايين جندي على الاقل",
"قم ببناء ابراج الدفاع او السور",
"قم بنهب 100 مليون مورد",
"قم بتدريب 200 مليار جندي",
"قم بتدريب بطلك ليصل الى المستوى 500000",
"قم بتدريب 300 مليار جندي"
);
$this->gift = array (0, 50, 100,1500,2000,2500,3000,3500,4000,4500,5000,5500,6000,6500,7000,7500,8000,8500,9000,8000,7000,6000,5000,4000,3000,2000,1000);
$this->ok = "لم تتم المهمه بعد !";
if (1 == 1) { 
/***************************************/
$troops = getOnlyMyTroops ($this->data['troops_num']);
if ($this->pro == 1) {
$is_cop = 0;
$is_cop += $this->queueModel->provider->fetchScalar("SELECT COUNT(*) FROM p_villages where player_id = '".$this->player->playerId."' AND field_maps_id=1");
$is_cop += $this->queueModel->provider->fetchScalar("SELECT COUNT(*) FROM p_villages where player_id = '".$this->player->playerId."' AND field_maps_id=13");
$is_cop += $this->queueModel->provider->fetchScalar("SELECT COUNT(*) FROM p_villages where player_id = '".$this->player->playerId."' AND field_maps_id=6");
if ($is_cop >= 1) {
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
if ($this->pro == 2) {
$is = 1;
foreach ($this->buildings as $build)
{
if ((((($build['item_id'] == 1 AND $build['level'] < 20) OR ($build['item_id'] == 2 AND $build['level'] < 20)) OR ($build['item_id'] == 3 AND $build['level'] < 20)) OR ($build['item_id'] == 4 AND $build['level'] < 20)))
{
$is = 0;
}
}
if ($is == 1) {
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
if ($this->pro == 3) {
$is_2 = $this->queueModel->provider->fetchScalar("SELECT COUNT(*) FROM p_villages where player_id = '".$this->player->playerId."' AND is_capital=1 AND field_maps_id=13 OR field_maps_id=6 OR field_maps_id=1");
if ($is_2 >= 1) {
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
if ($this->pro == 4) {
if ($this->data['is_capital'] == 1) {
$num_os = sizeof( explode( ',', trim($this->data['village_oases_id']) ) );
}else {
$num_os = 0;
}
if ($num_os >= 6) {
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
if ($this->pro == 5) {
$b10 = 0;
$b11 = 0;
foreach ($this->buildings as $build)
{
if ($build['item_id'] == 10){
$b10 += 1;
}
if ($build['item_id'] == 11){
$b11 += 1;
}
}
if ($b10 >= 2 AND $b11 >= 8) {
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
if ($this->pro == 6) {
$is = 1;
foreach ($this->buildings as $build)
{
if(((($build['item_id'] == 17 AND $build['level'] < 1) OR ($build['item_id'] == 19 AND $build['level'] < 1)) OR ($build['item_id'] == 14 AND $build['level'] < 1)))
{
$is = 0;
}
}
if ($is == 1) {
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
if ($this->pro == 7) {
$is = 1;
if ($is == 1) {
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
if ($this->pro == 8) {
$is_vil = $this->queueModel->provider->fetchScalar("SELECT COUNT(*) FROM p_villages where player_id = '".$this->player->playerId."' AND is_oasis=0");
if ($is_vil >= 12) {
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
if ($this->pro == 9) {
if ($this->data['hero_name'] != "" AND $this->data['hero_name'] != $this->data['name'] AND $this->data['hero_in_village_id'] != "") {
#if ($this->data['used1'] != "" AND $this->data['hero_name'] != "" AND $this->data['hero_name'] != $this->data['name'] AND $this->data['hero_in_village_id'] != "") {	
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
if ($this->pro == 10) {
$is_q = 0;
$is_q += $this->queueModel->provider->fetchScalar("SELECT COUNT(*) FROM p_queue WHERE player_id='".$this->player->playerId."' AND proc_type='50'");
$is_q += $this->queueModel->provider->fetchScalar("SELECT COUNT(*) FROM p_queue WHERE player_id='".$this->player->playerId."' AND proc_type='51'");
$is_q += $this->queueModel->provider->fetchScalar("SELECT COUNT(*) FROM p_queue WHERE player_id='".$this->player->playerId."' AND proc_type='55'");
if ($is_q >= 3) {
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
if ($this->pro == 11) {
if (10000000000 <= $troops){
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
if ($this->pro == 12) {
if (1000 <= $this->data['hero_level']){
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
if ($this->pro == 13) {
if (50000000000 <= $troops){
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
if ($this->pro == 14) {
if (50000 <= $this->data['hero_level']){
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
if ($this->pro == 15) {
if (100000000000 <= $troops){
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
if ($this->pro == 16) {
if ($this->data['is_artefacts'] == 1){	
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
if ($this->pro == 17) {
if ($this->data['week_thief_points'] >= 10000000){
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
if ($this->pro == 18) {
if ($this->data['total_people_count'] >= 15000){
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
if ($this->pro == 19) {
if ($this->data['week_attack_points'] >= 5000000){
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
if ($this->pro == 20) {
$is = 1;
foreach ($this->buildings as $build)
{
if($build['item_id'] == 43 AND $build['level'] < 1)
{
$is = 0;
}
}
if ($is == 1) {
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
if ($this->pro == 21) {
if ($this->data['week_thief_points'] >= 100000000){
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
if ($this->pro == 22) {
if (200000000000 <= $troops){
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
if ($this->pro == 23) {
if (1 == 1){
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
if ($this->pro == 24) {
if (500000 <= $this->data['hero_level']){
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
if ($this->pro == 25) {
if (300000000000 <= $troops){
$this->queueModel->provider->executeQuery( "UPDATE p_players SET gold_num=gold_num+".$this->gift[$this->pro]." WHERE id=".$this->player->playerId);
$this->queueModel->provider->executeQuery( "UPDATE p_players SET tasks_pro=tasks_pro+1 WHERE id=".$this->player->playerId);
$this->ok = "مبروك لقد اتممت هذه المهمه بنجاح <a href='tasks_pro'>الخطوة التاليه</a>";
}
}
/***************************************/
}

}
}
$p = new GPage ();
$p->run ();
?>