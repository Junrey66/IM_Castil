<?php

include 'db/dbconnect.php';

$aid = $_SESSION['aid'];

$sql = "SELECT * FROM post WHERE aid=$aid";

$result = $con->query(sql);
while ($row = msqli_fetch_assoc($result)) {
    echo "<div class='post'>";
    echo $_SESSION['firstname'] ." ";
    echo "<div class='post-text'>";
    echo $row['content'];
    echo $row["content"];
    echo "</div>";
   echo "</div>";
} 
$con->close();