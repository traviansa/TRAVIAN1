<title>قسم التشفير</title>
<?php
error_reporting( 0 );
if(isset($_POST['pots'])) {
	$like = md5($_POST['pots']);
}
if ($like == true ){
	?>
	<body bgcolor="black">
  <center><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
<p><b><font color="red">Value : </font><strong><font color="green"><?php echo $like; ?></b></font></strong></p>
</body>
 </center>
 <?php
 } else {
 ?>
 <body bgcolor="black">
 <center><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
<form action="" method="post">
    <label for="pots"><b><font color="red">name or password:</b></font></label>
    <input name="pots" id="pots" type="text" />
    <input type="submit" value="Create" />
</form>
</center>
</body>
 <?php } ?>