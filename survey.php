<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width,minimum-scale=1">
		<title>Survey Form</title>
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.1/css/all.css">
		<link rel="stylesheet" href="dist/dist/css/style_survey.css">
	</head>
	<body>
		<form class="survey-form" method="post" action="">		
		<h1><i class="far fa-list-alt"></i>Survey Form</h1>
 

            <div class="step-content current" data-step="1">
                <div class="fields">
                    <p>How would you rate your experience with us?</p>
                    <div class="rating">
                        <input type="radio" name="recommend" id="radio10" value="Very Unlikely">
                        <label for="radio10">1</label>
                        <input type="radio" name="recommend" id="radio11" value="Unlikely">
                        <label for="radio11">2</label>
                        <input type="radio" name="recommend" id="radio12" value="Neutral">
                        <label for="radio12">3</label>
                        <input type="radio" name="recommend" id="radio13" value="Likely">
                        <label for="radio13">4</label>
                        <input type="radio" name="recommend" id="radio14" value="Very Likely">
                        <label for="radio14">5</label>
                    </div>
                    <div class="rating-footer">
                        <span>Very Unlikely</span>
                        <span>Very Likely</span>
                    </div>
                   				
                </div>
                <div class="buttons">
                    <a href="survey_two.php" class="btn" data-set-step="2">Next</a>
                </div>
            </div>
		</form>
	</body>
</html>