<?php
include "db.php";
header("Content-type:text/csv");
header("Content-Disposition:attachment ; filename:k2.csv");
$output=fopen("php//:output","w");
fputcsv($output,array("ID","NAME","EMAIL","PASSWORD","MOBILE_NO","DOB","FOOD PREFERENCES","CITY","ADDRESS"));
$result=$conn->query("select * from user");
while($row->$result()->fetch_assoc()){
    fputcsv($output,$row);
    
}
?>