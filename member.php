<?php
require 'db_conn.php';

 if (isset($_GET['id']) && is_numeric($_GET['id'] )){
$sql = "SELECT *
        FROM family
        WHERE id=" . $_GET['id'];
$results = mysqli_query($conn, $sql);
if ($results === false) {
    echo mysqli_error($conn);
} else {
    $member = mysqli_fetch_assoc($results);
}

 }else{
	$member = null;
 }
?>

<!DOCTYPE html>
<html>
    <head>
        <title>MY HTML Website</title>
        <meta charset="UTF-8">
    </head>
    <body>
        <table>
            <?php if ($member === null): ?>
                <p> No Articles Found</p>
            <?php else: ?>

            <tr>
                <td>
                    <h1><?= $member['id']; ?></h1>
                </td>
                <td>
                    <h1><?= $member["Name"]; ?></h1>
                    <p><?= $member["date_of_birth"]; ?></p>
                    <p><?= $member["net_worth"]; ?></p>
                </td>
            </tr>
        

            <?php endif; ?>

        </table>
    </body>
</html>
