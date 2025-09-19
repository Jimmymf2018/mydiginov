<?php
/*ini_set('memory_limit', '-1');
error_reporting(E_ALL);
error_reporting(1);
set_time_limit(300);*/
  
include 'db_connect.php'; 


$connect = new PDO("mysql:host=localhost;dbname=buninjo_innovation", "root", ""); 

if(isset($_POST["action"]))
{
	$average_rating = 0;
	$total_review = 0;
	$five_star_review = 0;
	$four_star_review = 0;
	$three_star_review = 0;
	$two_star_review = 0;
	$one_star_review = 0;
	$total_user_rating = 0;
	$review_content = array();

	$average_rating2 = 0;
	$total_review2 = 0;
	$five_star_review2 = 0;
	$four_star_review2 = 0;
	$three_star_review2 = 0;
	$two_star_review2 = 0;
	$one_star_review2 = 0;
	$total_user_rating2 = 0;

	$query = "SELECT * FROM review_table a 
                LEFT JOIN employee b on a.username=b.employee_id  AND a.company_id=b.employee_company  
                LEFT JOIN company c ON b.employee_company=c.company_id  
                LEFT JOIN users d ON d.employee_id=b.employee_id  
				GROUP BY  d.employee_id ORDER BY a.datetime DESC;";

	$result = $connect->query($query, PDO::FETCH_ASSOC);

	foreach($result as $row)
	{
		$review_content[] = array(
			'user_name'		=>	$row["username"],
			'company_id'	=>	$row["company_id"],
			'avatar'    	=>	$row["avatar"],
			'company_sub_name'	=>	$row["company_sub_name"],
			'user_review'	=>	$row["user_review"],
			'user_review2'	=>	$row["user_review2"],
			'rating'		=>	$row["user_rating"],
			'rating2'		=>	$row["user_rating2"],
			'datetime'		=>	$row["datetime"] //date('l jS, F Y h:i:s A', $row["datetime"])
		);

		if($row["user_rating"] == '5')
		{
			$five_star_review++;
		}

		if($row["user_rating"] == '4')
		{
			$four_star_review++;
		}

		if($row["user_rating"] == '3')
		{
			$three_star_review++;
		}

		if($row["user_rating"] == '2')
		{
			$two_star_review++;
		}

		if($row["user_rating"] == '1')
		{
			$one_star_review++;
		}

		$total_review++;

		$total_user_rating = $total_user_rating + $row["user_rating"];

		if($row["user_rating2"] == '5')
		{
			$five_star_review2++;
		}

		if($row["user_rating2"] == '4')
		{
			$four_star_review2++;
		}

		if($row["user_rating2"] == '3')
		{
			$three_star_review2++;
		}

		if($row["user_rating2"] == '2')
		{
			$two_star_review++;
		}

		if($row["user_rating2"] == '1')
		{
			$one_star_review2++;
		}
		$total_review2++;

		$total_user_rating2 = $total_user_rating2 + $row["user_rating2"];

	}

	$average_rating = ($total_user_rating+$total_user_rating2) / ($total_review2+$total_review2);

	$output = array(
		/*
		'average_rating'	=>	number_format($average_rating, 1),
		'total_review'		=>	$total_review,
		'five_star_review'	=>	$five_star_review,
		'four_star_review'	=>	$four_star_review,
		'three_star_review'	=>	$three_star_review,
		'two_star_review'	=>	$two_star_review,
		'one_star_review'	=>	$one_star_review,
		'review_data'		=>	$review_content
		*/

		'average_rating'	=>	number_format($average_rating, 1),
		'total_review'		=>	$total_review+$total_review2,
		'five_star_review'	=>	$five_star_review+$five_star_review2,
		'four_star_review'	=>	$four_star_review+$four_star_review2,
		'three_star_review'	=>	$three_star_review+$three_star_review2,
		'two_star_review'	=>	$two_star_review+$two_star_review2,
		'one_star_review'	=>	$one_star_review+$one_star_review2,
		'review_data'		=>	$review_content 
	);

	echo json_encode($output);

}

?>