 
<?php include 'db_connect.php' ?>
 <?php  
if(isset($_POST['project_id']))
{  
    $project = strip_tags($_POST['project_id']); 
    ?> 
    <table id="example" class="table table-striped table-hover dt-responsive display nowrap"  width="100%" cellspacing="0">
                                    <thead  class="w3-teal" > 
                                        <tr> 
                                            <th style="background-color:#0071BC">  
                                            <div  style="text-align:center;font-weight:bold;" value="" disabled>Project Y's </div>
                                            </th>
                                            <th style="background-color:#0071BC">   
                                            <div class="symbol"  style="text-align:center;font-weight: bold;" value="" disabled>1</div>
                                            </th> 
                                            <th style="background-color:#0071BC">   
                                                <div  class="symbol" style="text-align:center;font-weight: bold;" value="" disabled>2</div>
                                            </th> 
                                            <th style="background-color:#0071BC">   
                                            <div  class="symbol"  style="text-align:center;font-weight: bold;" value="" disabled>3</div>
                                            </th> 
                                            <th style="background-color:#0071BC">   
                                                <div  class="symbol" style="text-align:center;font-weight: bold;" value="" disabled>4</div>
                                            </th> 
                                            <th style="background-color:#0071BC">   
                                            <div  class="symbol"  style="text-align:center;font-weight: bold;" value="" disabled>5</div>
                                            </th> 
                                            <th style="background-color:#0071BC">   
                                                <div  class="symbol" style="text-align:center;font-weight: bold;" value="" disabled>6</div>
                                            </th> 
                                            <th style="background-color:#0071BC">   
                                            <div  class="symbol"  style="text-align:center;font-weight: bold;" value="" disabled>7</div>
                                            </th> 
                                            <th style="background-color:#0071BC">   
                                                <div  class="symbol" style="text-align:center;font-weight: bold;" value="" disabled>8</div>
                                            </th> 
                                            <th style="background-color:#0071BC">   
                                            <div class="symbol"  style="text-align:center;font-weight: bold;" value="" disabled>9</div>
                                            </th> 
                                            <th style="background-color:#0071BC">   
                                                <div class="symbol" style="text-align:center;font-weight: bold;" value="" disabled>10</div>
                                            </th> 
                                            <th style="background-color:#0071BC">   
                                            <div  class="symbol"  style="text-align:center;font-weight: bold;" value="" disabled>11</div>
                                            </th> 
                                            <th style="background-color:#0071BC">   
                                                <div class="symbol"  style="text-align:center;font-weight: bold;" value="" disabled>12</div>
                                            </th> 
                                        </tr>
                                    </thead> 
                                    <tbody id="improve">    
                                        
                                    <?php   
                                               $proj = mysqli_query($conn,"SELECT *,a.project_id as pro,a.project_y as prq  FROM project_final a 
                                                                     LEFT JOIN project_do c ON a.project_id=c.project_id 
                                                                     LEFT JOIN y_monitoring d ON a.project_id=d.project_id 
                                                                     WHERE a.project_id='$project' GROUP BY a.project_id");
                                            while($pow = mysqli_fetch_assoc($proj)){ 
                                             $project_id=$pow['pro'];
                                             $pro=$pow['prq'];
                                             $month1_project=date('d',strtotime($pow['month1_project']));
                                             $month2_project=date('d',strtotime($pow['month2_project']));
                                             $month3_project=date('d',strtotime($pow['month3_project']));
                                             $month4_project=date('d',strtotime($pow['month4_project']));
                                             $month5_project=date('d',strtotime($pow['month5_project']));
                                             $month6_project=date('d',strtotime($pow['month6_project']));
                                             $month7_project=date('d',strtotime($pow['month7_project']));
                                             $month8_project=date('d',strtotime($pow['month8_project']));
                                             $month9_project=date('d',strtotime($pow['month9_project']));
                                             $month10_project=date('d',strtotime($pow['month10_project']));
                                             $month11_project=date('d',strtotime($pow['month11_project']));
                                             $month12_project=date('d',strtotime($pow['month12_project'])); 
                                             $day=date('Y',strtotime($pow['month1_project']));
                                                // echo $day;
                                            ?>
                                             <input type="text"  name="project_id" id="project_id" class="form-control" readonly value="<?php echo isset($project_id) ? $project_id : '' ?>">
                                               <input type="text"  name="project_y"  id="project_y" class="form-control" readonly value="<?php echo isset($pro) ? $pro : '' ?>">
                                   
                                            <tr>   
                                                    <td bgcolor="white"> 
                                                     <?php echo $pro;?> 
                                                    </td> 
                                                    <td bgcolor="white"> 
                                                    <?php echo $pow['m1'];?> 
                                                    </td> 
                                                    <td bgcolor="white"> 
                                                    <?php echo $pow['m2'];?> 
                                                    </td> 
                                                    <td bgcolor="white"> 
                                                    <?php echo $pow['m3'];?> 
                                                    </td> 
                                                    <td bgcolor="white"> 
                                                     <?php echo $pow['m4'];?> 
                                                    </td> 
                                                    <td bgcolor="white"> 
                                                     <?php echo $pow['m5'];?> 
                                                    </td> 
                                                    <td bgcolor="white"> 
                                                    <?php echo $pow['m6'];?> 
                                                    </td> 
                                                    <td bgcolor="white"> 
                                                    <?php echo $pow['m7'];?> 
                                                    </td> 
                                                    <td bgcolor="white"> 
                                                     <?php echo $pow['m8'];?>   
                                                    </td> 
                                                    <td bgcolor="white"> 
                                                     <?php echo $pow['m9'];?>   
                                                    </td>  
                                                    <td bgcolor="white"> 
                                                     <?php echo $pow['m10'];?>  
                                                    </td> 
                                                    <td bgcolor="white"> 
                                                     <?php echo $pow['m11'];?> 
                                                    </td> 
                                                    <td bgcolor="white"> 
                                                     <?php echo $pow['m12'];?>   
                                                    </td> 
                                        
                                            <?php
                                              
                                                $dataPoints = array(
                                                    array("y" => $pow['m1'], "label" => "1"),
                                                    array("y" => $pow['m2'], "label" => "2"),
                                                    array("y" => $pow['m3'], "label" => "3"),
                                                    array("y" => $pow['m4'], "label" => "4"),
                                                    array("y" => $pow['m5'], "label" => "5"),
                                                    array("y" => $pow['m6'], "label" => "6"),
                                                    array("y" => $pow['m7'], "label" => "7"),
                                                    array("y" => $pow['m8'], "label" => "8"),
                                                    array("y" => $pow['m9'], "label" => "9"),
                                                    array("y" => $pow['m10'], "label" => "10"),
                                                    array("y" => $pow['m11'], "label" => "11"),
                                                    array("y" => $pow['m12'], "label" => "12")
                                                        ); 
                                            ?>
                                        </tr>   <?php  }  ?>
                                        </tbody>  
                                    
                                </table>
                                <?php  }  ?>                       

                                <script>
window.onload = function () {
 
var chart = new CanvasJS.Chart("chartContainer", {
	  animationEnabled: true,
    maintainAspectRatio: false,
	theme: "light2", // "light1", "light2", "dark1", "dark2"
	title: {
		text: "Y's Monitoring"
	},
	axisY: {
		title: "Project Qualified"
	},
	data: [{
		type: "line",
		dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>
	}]
});
chart.render();
 
}
</script> 