<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>
<link rel="shortcut icon" href="assets/img/logo.ico">
<?php
/*ini_set('memory_limit', '-1');
error_reporting(E_ALL);
error_reporting(1);
set_time_limit(300);*/
  
include 'db_connect.php'; 


$connect = new PDO("mysql:host=localhost;dbname=buninjo_innovation", "root", "");
if(isset($_POST["rating_data"]))
{ 
		$username       	=	$_POST["user_name"];
		$company_id		    =	$_POST["company_id"];
		$user_rating		=	$_POST["rating_data"];
		$user_rating2		=	$_POST["rating_data2"];
		$user_review		=	$_POST["user_review"];
		$user_review2		=	$_POST["user_review2"];
		$datetime			=	date('Y-m-d'); 

	$query ="INSERT INTO review_table(username,company_id,user_rating,user_rating2,user_review,user_review2,datetime) 
	VALUES ('$username','$company_id','$user_rating','$user_rating2','$user_review','$user_review2','$datetime')";
     $pro = mysqli_query($conn, $query); 

     if($pro){ 
  //  if($statement){   
	// echo "Your Review & Rating Successfully Submitted"; 
    
      echo "<script type='text/javascript'>
            $(document).ready(function() {
            Swal.fire({
            title: '또 뵙겠습니다', 
            imageUrl: 'assets/img/logo_step.png',
            text: 'Your Review & Rating Successfully Submitted'..Have a nice to meet you.. Thanks',
            imageWidth: 250,
            imageHeight: 70,
            imageAlt: 'ILC',
            animation: false
            }).then(function() { 
                window.location.href = './index_team.php?pages=dashboard';
                })}); 
            </script>";	 /**/
    } 
    else
    { 
        echo "<script type='text/javascript'>
        $(document).ready(function() {
        swal({ 
            title: 'Review Denied',
            allowOutsideClick: false,
            imageUrl: '../assets/img/logo_login.png',
            text: 'You cant Review',
            type: 'error' 
          }).then(function() { 
            window.location.href = './index_team.php?pages=dashboard';
            })}); 
        </script>";
    } 
} 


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

	
	$total_review2 = 0;
	$five_star_review2 = 0;
	$four_star_review2 = 0;
	$three_star_review2 = 0;
	$two_star_review2 = 0;
	$one_star_review2 = 0;
	$total_user_rating2= 0;
	$review_content2 = array();

	$query = "SELECT * FROM review_table ORDER BY  id DESC";

	$result = $connect->query($query, PDO::FETCH_ASSOC);

	foreach($result as $row)
	{
		$review_content[] = array(
			'user_name'		=>	$row["username"],
			'company_id'	=>	$row["company_id"],
			'user_review'	=>	$row["user_review"],
			'user_review2'	=>	$row["user_review2"],
			'rating'		=>	$row["user_rating"],
			'rating2'		=>	$row["user_rating2"],
			'datetime'		=>	date('l jS, F Y h:i:s A', $row["datetime"])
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
			$two_star_review2++;
		}

		if($row["user_rating2"] == '1')
		{
			$one_star_review2++;
		}

		$total_review2++;

		$total_user_rating2 = $total_user_rating2 + $row["user_rating2"];


	}

	$average_rating = $total_user_rating / $total_review;
	$average_rating2 = $total_user_rating2 / $total_review2;

	$output = array(
		'average_rating'	=>	number_format($average_rating, 1),
		'total_review'		=>	$total_review/$total_review2,
		'five_star_review'	=>	$five_star_review/$five_star_review2,
		'four_star_review'	=>	$four_star_review/$four_star_review2,
		'three_star_review'	=>	$three_star_review/$three_star_review2,
		'two_star_review'	=>	$two_star_review/$two_star_review2,
		'one_star_review'	=>	$one_star_review/$one_star_review2,
		'review_data'		=>	$review_content 
/*
		'average_rating'	=>	number_format($average_rating2, 1),
		'total_review'		=>	$total_review2,
		'five_star_review'	=>	$five_star_review2,
		'four_star_review'	=>	$four_star_review2,
		'three_star_review'	=>	$three_star_review2,
		'two_star_review'	=>	$two_star_review2,
		'one_star_review'	=>	$one_star_review2,
		'review_data'		=>	$review_content2*/
	);

	echo json_encode($output);

}

?>