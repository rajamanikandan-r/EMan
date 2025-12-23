<?
include_once('header.php');
?>
<a href = "addentry.php"><p align = "right">Back</p></a>

<?
$Query = "Select * from TransactionList where ";

if ( $Item_Name != "---------- ALL ----------" )
{
	$Query .= "ItemName = '$Item_Name' AND ";
}
else
{
	$Query .= "ItemName like '%' AND ";
}

if ( $Item_Month != "---------- ALL ----------" )
{
	$Query .= "ItemMonth = '$Item_Month' AND ";
}
else
{
	$Query .= "ItemMonth like '%' AND ";
}

if ( $Item_Day != "---------- ALL ----------" )
{
	$Query .= "ItemDay = '$Item_Day' AND ";
}
else
{
	$Query .= "ItemDay like '%' AND ";
}

if ( $Item_Year != "---------- ALL ----------" )
{
	$Query .= "ItemYear = '$Item_Year' AND ";
}
else
{
	$Query .= "ItemYear like '%' AND ";
}

if ( $Item_Type != "---------- ALL ----------" )
{
	$Query .= "ItemType = '$Item_Type'";
}
else
{
	$Query .= "ItemType like '%'";
}

$connection = mysql_connect("localhost","","");
mysql_select_db("EMan", $connection);
$result = mysql_query ($Query, $connection);
print "<table bgcolor = 'lightblue' border = '0' width = '100%'>";
print "<tr>";
print "<td><b>Transaction Report</b></td>";
print "</tr>";

$Count = 0;
$Value = 0;

while ( list($ItemName, $ItemValue, $ItemDay, $ItemMonth, $ItemYear, $ItemComments, $ItemType ) = mysql_fetch_row($result) ) :
	print "\n<tr bgcolor=#DDDDDD>";
	print "<td width = '25%'>$ItemName</td>";
	print "<td width = '10%'>$ItemType</td>";
	print "<td width = '10%'>$ItemDay/$ItemMonth/$ItemYear</td>";	
	print "<td width = '45%'>$ItemComments</td>";
	print "<td width = '10%' align = 'right' >$ItemValue</td>";
	print "</tr>";

	if ( $ItemType == "Income" )
	{
		$Value = $Value + $ItemValue;
	}
	else
	{
		$Value = $Value - $ItemValue;
	}

	$Count = $Count + 1;
endwhile;

if ( $Count == 0 )
{
	print "<tr bgcolor=#DDDDDD><td>Reports not available for the given criteria</td></tr>";
}
else
{
	print "<tr bgcolor=#DDDDDD><td></td><td></td><td></td><td></td>";
	if ( $Value > 0 )
	{
		print "<td bgcolor = 'lightgreen'  align = 'right' >$Value</td></tr>";
	}
	else
	{	$Value = 0 - $Value;
		print "<td bgcolor = '#FFCCCC'  align = 'right' >$Value</td></tr>";
	}
}

print "</table>";
 
?>