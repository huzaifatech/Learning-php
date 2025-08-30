<?php
/*
$message = 1.9;
$messages = 3.1;
$hi =$messages + $message;
echo "value=\n {$hi}n";
 */
// $my_family=[["huz"=>["name"=>"Huzaifa","age"=> 16]],
// ["huz"=>["name"=>"Saad", "age"=> 26]],
//             ["name"=>"Papa", "age"=> 62],
//             ["name"=>"Mama", "age"=> 55]];
//var_dump($my_family[3]["age"]);

// foreach ($my_family as $index => $family_member){
//     echo "\t \n ".$index.' ------ ';
//     print_r($family_member["huz"]);
// }
$my= 1;
// 
// if ($my==9) {
//    echo "Var is empty";
// }else {
//     echo "Var is not empty and its value is $my";
// }

// $month=1;
// while ($month <= 12) {
//     echo $month;
//     $month=$month+1;
// }
$i=0;
while ( $i!=100) { 
	$i++;
   echo "$i \n";
}
// $i = 22;
// switch ($i) {
//     case 20:
//         echo 'bi';
     
//     case 100:
//         echo 'sad';
    
//         default:
//          echo 'lol';
// }

// //=============================================

// $my= 3;
// $my_family=[["name"=>"Huzaifa","age"=> 16],
// 						["name"=>"Saad", "age"=> 26],
// 						["name"=>"Papa", "age"=> 62],
// 						["name"=>"Mama", "age"=> 55]];
// 
?>

<!DOCTYPE html>
<html>
	<head>
		<title>MY HTML Website</title>
		<meta charset="UTF-8">
	</head>
	<!-- <body>
		<table>
		<tr>
		<?php foreach($my_family as $members):?>
	
		<td>
				<h1><?= $members["name"]?></h1>
		</td>
	
		<td>
				<p><?= $members["age"]?></p>
		</td>
		
		<?php endforeach; ?>
		</tr>
		</table>
	</body> -->
</html>
