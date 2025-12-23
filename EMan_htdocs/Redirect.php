<?php
$connection = mysql_connect("localhost","","");
mysql_select_db("EMan", $connection);

if ( $Item_Name == "" )
{
	header('Location: AddEntry.php?Message=Added Succesfully !!!');
}

$result = mysql_query ("SELECT * FROM ItemList where ItemName = '$Item_Name'", $connection);

if ( $result != NULL )
{
	$count = mysql_numrows($result);
	if ( $count == 0 )
	{
		$insertQuery = "INSERT INTO ItemList VALUES ('$Item_Name','$Item_Type')";
		mysql_query ($insertQuery,$connection);
		header('Location: AddEntry.php?AddEntry_Add_Items_Message=Added Succesfully !!!');
	}
	else
	{
		header('Location: AddEntry.php?AddEntry_Add_Items_Message=The requested Item already exists !!!');
	}
}
else
{
	header('Location: AddEntry.php?AddEntry_Add_Items_Message=Error in connecting to database. Please try again later.');
}

?>