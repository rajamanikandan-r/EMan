<?

$connection = mysql_connect("localhost","","");
mysql_select_db("EMan", $connection);
$result = mysql_query ("SELECT ItemType FROM ItemList where ItemName = '$Item_Name'", $connection);

list($Item_Type) = mysql_fetch_row($result);
list($Month, $Day, $Year) = sscanf($Item_Date, "%d/%d/%d");

$insertQuery = "INSERT INTO TransactionList VALUES ('$Item_Name','$Item_Value','$Day','$Month','$Year','$Item_Comments','$Item_Type')";
$result = mysql_query ($insertQuery,$connection);

if ( $result != NULL )
{
	header("Location: AddEntry.php?AddEntry_Update_Items_Message=Transaction Saved");
}
else
{
	header("Location: AddEntry.php?AddEntry_Update_Items_Message=Error connecting to database, Try again later");
}

?>