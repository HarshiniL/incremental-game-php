<?php
/*
 * Author: Harshini Lakshman
 * Date: April 1st 2026
 * Description: This is the PHP file for connecting to my datebase.
 */

try {
    $dbh = new PDO("mysql:host=localhost;dbname=lakshmah_db", "lakshmah_local", "yWKEBH_S");
} catch (Exception $e) {
    die("ERROR: Couldn't connect. {$e->getMessage()}");
}
?>