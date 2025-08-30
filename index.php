<?php
require 'db_conn.php';
$sql = "SELECT *
        FROM family";

$results = mysqli_query($conn, $sql);
if ($results === false) {
	echo mysqli_error($conn);
} else {
	$members = mysqli_fetch_all($results, MYSQLI_ASSOC);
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
			<?php if ($members === null):?>
				<p> No Articles Found</p>
			<?php else: ?>
			<?php foreach ($members as $member ):?> 
				<tr>
					<td>
						<h1><?= $member['id'];?></h1>
					</td>
					<td>
						<h1><a href="member.php?id=<?= $member['id']; ?>"><?= $member["Name"];?></a></h1>
						<p><?= $member["date_of_birth"];?></p>
						<p><?= $member["net_worth"];?></p>
					</td>
				</tr>
			<?php endforeach; ?>
			<?php endif; ?>

		</table>
	</body>
</html>
