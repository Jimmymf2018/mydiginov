<?php 

include 'db_connect.php';

if(isset($_POST['project_id']))
{  
    $project = strip_tags($_POST['project_id']); 
    ?> 
         <div class="table-responsive-md">  
                <label style="color:#0071BC" >Projects Target & Result</label>                                     
                <div>         
                <div class="row">  
                    <div class="col-md-12"> 
                            <table id="table-fill" class="table table-striped table-bordered" width="100%">
                            <thead   style="background-color:#0071BC">     
                                <tr> 
                                <th>       
                                <div   style="text-align:center;font-weight: bold;color:#FFFFFF;width:400px;"  disabled>Project Y's </div>
                                </th>
                                <th> 
                            <div   style="text-align:center;font-weight: bold;color:#FFFFFF;width:150px;"  disabled>Unit</div>
                                </th>
                                <th>
                                <div   style="text-align:center;font-weight: bold;color:#FFFFFF;width:100px;" disabled>Baseline</div>
                                </th>
                                <th>
                                <div   style="text-align:center;font-weight: bold;color:#FFFFFF;width:100px;"   disabled>Target</div>
                                </th>
                                <th> 
                            <div   style="text-align:center;font-weight: bold;color:#FFFFFF;width:100px;"   disabled>Result</div>
                            </th>
                                <th> 
                            <div   style="text-align:center;font-weight: bold;color:#FFFFFF;width:100px;" disabled>Achievement Ratio </div>
                                </th>
                                </tr>
                            </thead>                                                   
                                <tbody>   
            <tr>   
                            <?php
                                $result =   $conn->query("SELECT *,b.project_id as proid FROM project_final a 
                                                        LEFT JOIN project_list b ON a.project_id=b.project_id    
                                                        LEFT JOIN project_check c ON a.project_id=c.project_id   
                                                        LEFT JOIN project_final d ON a.project_id=d.project_id   
                                                        LEFT JOIN company e ON e.company_id=b.company_id  
                                                        WHERE  a.project_id='$project'   
                                                        ORDER BY a.id ASC");
                                while($row  =   $result->fetch_assoc()){ 
                                    $project_id=  $row['proid'];
                                    $project_y=  $row['project_y'];
                                    $project_unit=  $row['project_unit'];
                                    $project_baseline=  $row['project_baseline'];
                                    $project_target=  $row['project_target'];
                                    $project_result=  $row['project_result'];
                                    $project_achievement =  $row['project_achievement'];
                                ?> 
                                   <input type="text"  hidden name="project_id" id="project_id" class="form-control" readonly value="<?php echo isset($project_id) ? $project_id : '' ?>">
                                  <input type="text" hidden name="project_y"  id="project_y" class="form-control" readonly value="<?php echo isset($pro) ? $pro : '' ?>">
                                   
                            <td>     
                            <div><input type="text"  class="w3-select"  style="width:400px;" value="<?php echo $project_y;?>"></input></div>
                            </td>  
                            <td>  
                            <div><input type="text"  class="w3-select"  style="width:150px;"  name="project_unit" id="project_unit" value="<?php echo $project_unit;?>" readonly></input></div>
                            </td>  
                            <td>  
                            <div><input type="text"  class="w3-select"  style="width:100px;"name="project_baseline" id="project_baseline" value="<?php echo $project_baseline;?>" readonly></input></div>
                            </td>  
                            <td>  
                            <div><input type="text"  class="w3-select"  style="width:100px;"  name="project_target" id="project_target" value="<?php echo $project_target;?>" readonly></input></div>
                            </td>  
                            <td>  
                            <div><input type="text"  class="w3-select"   style="width:100px;" name="project_result" id="project_result" value="<?php echo $project_result;?>" readonly></input></div>
                            </td>  
                            <td>  
                            <div><input type="text"  class="w3-select"  style="width:100px;"  name="project_achievement" id="project_achievement" value="<?php echo $project_achievement;?>" readonly></input></div>
                            </td> 
                            </tr>         
                        <?php } ?>                                     
                        </tbody>                                         
                    </table>    
                </div>    
                    </div>                                             
                </div>  
            </div>   
<?php 
} 
 
?>