<?

$connection = mysql_connect("localhost","","");
mysql_select_db("HOTT", $connection);
$result = mysql_query ("SELECT Answer_Text FROM answer_bank", $connection);

print "<select size='1' name='Item_Name'>";

while (list($name) = mysql_fetch_row($result)) :
	print "<option>$name</option>";
endwhile;

print "</select>";

print "\n$var";

?>