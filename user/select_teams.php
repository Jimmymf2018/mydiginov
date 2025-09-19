 <?php 
include 'db_connect.php' ;
$teams = strip_tags($_POST['teams']);

$tampil="SELECT * FROM team_list a 
left join teams_sheet b on a.teams_id=b.teams_id 
left join employee c on a.leader_id=c.employee_id 
WHERE a.teams_id='$teams' GROUP BY a.teams_id";
$exec= mysqli_query($conn,$tampil);   
  
    while($r=mysqli_fetch_array($exec)){ 
         ?> 
          <input value="<?php echo $r['employee_name'] ?>"  size="50" style="min-width:2em;" class="form-control"  readonly> 
                                               
  <?php   }  
?>