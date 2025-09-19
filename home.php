<?php include('db_connect.php') ?>
<?php
$pages =1;  
$twhere ="";
if($_SESSION['login_jabatan'] != 206)
  $twhere = "  ";
?>
<!-- Info boxes -->
  <div class="col-12">
      <div class="card">
        <div class="card-body">
          Welcome  <b><?php echo $_SESSION['login_username'] ?>!</b>
          
        </div>
      </div>
  </div>
  
  <hr>
  
  <?php    
  if($_SESSION['login_jabatan'] == 2){
    include("new_team.php");
  } 
  else if($_SESSION['login_jabatan'] == 3){
    include("new_project.php");
  } 
  else
  {
  ?>
  <?php                                                                                                                                                                                                                                   
    $where = ""; 
    if($_SESSION['login_jabatan'] == 206 && $_SESSION['login_jabatan'] == 2){
      $where = " where company_id = '{$_SESSION['login_company_id']}' GROUP BY project_id ";
    }elseif($_SESSION['login_jabatan'] == 3){
      $where = " where concat('[',REPLACE(user_id,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' GROUP BY project_id";
    }
     $where2 = "";
    if($_SESSION['login_jabatan'] == 1 && $_SESSION['login_jabatan'] == 2){
      $where2 = " where p.company_id = '{$_SESSION['login_company_id']}'  GROUP BY t.project_id";
    }elseif($_SESSION['login_jabatan'] == 3){
      $where2 = " where concat('[',REPLACE(p.user_id,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' GROUP BY project_id ";
    } 
    ?>
          
      <div class="col-md-12">
          <div class="row">
        <!--  <div class="col-2 col-sm-2 col-md-2">
            <div class="small-box bg-primary shadow-sm border">
              <div class="inner">
                <h3><?php echo $conn->query("SELECT * FROM project_list $where")->num_rows; ?></h3>

                <p>Total Projects</p>
              </div>
              <div class="icon">
                <i class="fa fa-layer-group"></i>
              </div>
            </div>
          </div> -->
          <div class="col-4 col-sm-4 col-md-4"> 
            <div class="info-box">
              <span class="info-box-icon bg-info"><i class="far fa-bookmark"></i></span>
                  <div class="info-box-content">
                    <span class="info-box-text">Project</span>
                    <span class="info-box-number">
                    <h3><?php echo $conn->query("SELECT count(id) as tot FROM project_list  $where")->num_rows; ?></h3>
                </span> 
                <?php $qry = $conn->query("SELECT count(p.id) as tot
                                             FROM   project_list p  $where"); //$where order by name asc
                        while($row= $qry->fetch_assoc()):
                        $prog= $row['tot']; 
                        $prog = $prog > 0 ?  number_format($prog,2) : $prog; ?>
                    <div class="progress">  
                      <div class="progress-bar bg-info" role="progressbar" aria-valuenow="57" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $prog ?>%"></div>
                    </div>  
                      <span class="progress-description"> 
                      <?php echo $prog ?>% Increase in 30 Days
                      </span>
                  </div>
                   <?php endwhile; ?>
             </div>
          </div> 

          <div class="col-4 col-sm-4 col-md-4"> 
            <div class="info-box">
              <span class="info-box-icon bg-success"><i class="far fa-bookmark"></i></span>
                  <div class="info-box-content">
                    <span class="info-box-text">Team </span>
                    <span class="info-box-number">
                    <h3><?php echo $conn->query("SELECT t.id as pid 
                                             FROM team_list t inner join project_list p on p.teams_id = t.teams_id $where")->num_rows; ?></h3>
                     </span> 
                     <?php $qry = $conn->query("SELECT count(t.id) as tot
                                             FROM team_list t inner join project_list p on p.teams_id = t.teams_id $where"); //$where order by name asc
                        while($row= $qry->fetch_assoc()):
                        $prog= $row['tot']; 
                        $prog = $prog > 0 ?  number_format($prog,2) : $prog; ?>
                      <div class="progress">  
                        <div class="progress-bar bg-info" role="progressbar" aria-valuenow="57" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $prog ?>%"></div>
                      </div>  
                      <span class="progress-description"> 
                      <?php echo $prog ?> In Project
                      </span>
                  </div>
                        <?php endwhile; ?>
             </div>
          </div>
      </div>  


      
        <div class="col-md-12">
        <div class="card card-outline card-success">
          <div class="card-header">
            <b>Project Progress</b>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table m-0 table-hover">
                <colgroup>
                  <col width="5%">
                  <col width="30%">
                  <col width="35%">
                  <col width="15%">
                  <col width="15%">
                </colgroup>
                <thead>
                  <th>#</th>
                  <th>Project</th>
                  <th>Progress</th>
                  <th>Status</th>
                  <th></th>
                </thead>
                <tbody>
                <?php
                $i = 1;
                $stat = array("Pending","Started","On-Progress","On-Hold","Over Due","Done");
                $where = "";
                
                if($_SESSION['login_jabatan'] == 206){
                  $where = " where user_id = '{$_SESSION['login_id']}' ";
                }elseif($_SESSION['login_jabatan'] == 2){
                  $where = " where company_id = '{$_SESSION['login_company_id']}' ";
                }elseif($_SESSION['login_jabatan'] == 3){
                  $where = " where concat('[',REPLACE(user_id,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' ";
                }
                $qry = $conn->query("SELECT * FROM project_list $where order by project_id asc"); //$where order by name asc
                while($row= $qry->fetch_assoc()):
                  $prog= 0;
                $tprog = $conn->query("SELECT * FROM task_list where project_id = {$row['id']}")->num_rows;
                $cprog = $conn->query("SELECT * FROM task_list where project_id = {$row['id']} and status = 2")->num_rows;
                $prog = $tprog > 0 ? ($cprog/$tprog) * 100 : 0;
                $prog = $prog > 0 ?  number_format($prog,2) : $prog;
                $prod = $conn->query("SELECT * FROM user_productivity where project_id = {$row['id']}")->num_rows;
                if($row['approve1'] == 0 && strtotime(date('Y-m-d')) >= strtotime($row['date_created'])):
                if($prod  > 0   || $cprog > 0)
                  $row['approve1'] = 2;
                else
                  $row['approve1'] = 1;
                elseif($row['approve1'] == 0 && strtotime(date('Y-m-d')) > strtotime($row['date_created'])):
                $row['approve1'] = 4;
                endif;
                  ?>
                  <tr>
                      <td>
                         <?php echo $i++ ?>
                      </td>
                      <td>
                          <a>
                              <?php echo ucwords($row['project_id']) ?>
                          </a>
                          <br>
                          <small>
                              Due: <?php echo date("Y-m-d",strtotime($row['date_created'])) ?>
                          </small>
                      </td>
                      <td class="project_progress">
                          <div class="progress progress-sm">
                              <div class="progress-bar bg-green" role="progressbar" aria-valuenow="57" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $prog ?>%">
                              </div>
                          </div>
                          <small>
                              <?php echo $prog ?>% Complete
                          </small>
                      </td>
                      <td class="project-state">
                          <?php
                            if($stat[$row['approve1']] =='Pending'){
                              echo "<span class='badge badge-secondary'>{$stat[$row['approve1']]}</span>";
                            }elseif($stat[$row['approve1']] =='Started'){
                              echo "<span class='badge badge-primary'>{$stat[$row['approve1']]}</span>";
                            }elseif($stat[$row['approve1']] =='On-Progress'){
                              echo "<span class='badge badge-info'>{$stat[$row['approve1']]}</span>";
                            }elseif($stat[$row['approve1']] =='On-Hold'){
                              echo "<span class='badge badge-warning'>{$stat[$row['approve1']]}</span>";
                            }elseif($stat[$row['approve1']] =='Over Due'){
                              echo "<span class='badge badge-danger'>{$stat[$row['approve1']]}</span>";
                            }elseif($stat[$row['approve1']] =='Done'){
                              echo "<span class='badge badge-success'>{$stat[$row['approve1']]}</span>";
                            }
                          ?>
                      </td>
                      <td>
                <?php if($_SESSION['login_jabatan'] == 2):?>
                        <a class="btn btn-outline-primary btn-sm" href="./index_mng.php?page=view_project_staff&id=<?php echo $row['id'] ?>&company_id=<?php echo $_SESSION['login_company_id']?>">
                              <i class="fas fa-folder">
                              </i>
                              View
                        </a>
                        <?php else : ?>
                          <a class="btn btn-outline-primary btn-sm" href="./index_mng.php?page=view_project&teams=<?php echo $row['user_teams']  ?>&id=<?php echo $row['id'] ?>">
                              <i class="fas fa-folder">
                              </i>
                              View
                        </a>
                          <?php endif; ?>
                      </td>
                  </tr>
                <?php endwhile;}?>
                </tbody>  
              </table>
            </div>
          </div>
        </div>
        </div>
        </div>
      </div>
