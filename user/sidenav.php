  <div class="sidenav"> 
                          <?php if($_SESSION['login_inov_jabatan']=='201' || $_SESSION['login_inov_jabatan']=='306' || $_SESSION['login_inov_jabatan']=='206' || $_SESSION['login_inov_jabatan']=='208' && $_SESSION['login_inov_jabatan']<>'209'){ ?>
                    <button class="dropdown-btn"> <span class="d-flex"><a  id="navbarDropdown" class="nav-link dropdown-toggle d-flex" style="text-decoration:none"> <span class="ms-1 d-none d-sm-inline"> <svg xmlns="#" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16"> 
                                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/> 
                                    </svg>&nbsp; Project Execution</a></span>    
                    </button>    
                      <?php if($_SESSION['login_inov_jabatan']<>'204' ){ ?>                 
                    <div class="dropdown-container"> 
                        <button class="dropdown-btn"> <span class="d-flex"> <a  id="navbarDropdown" class="nav-link dropdown-toggle d-flex" style="text-decoration:none"> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-justify" viewBox="0 0 16 16"> 
                                        <path fill-rule="evenodd" d="M2 12.5a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5m0-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5m0-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5m0-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5"/> 
                                    </svg>&nbsp;Project Submission</a></span>
                        </button>                         
                        <div class="dropdown-container"> <a href="./index_team.php?page=project_plan_sub&id=<?php echo$_SESSION['login_inov_id']; ?>&pages=35" class="d-flex" style="text-decoration:none"> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2-square" viewBox="0 0 16 16"> 
                                    <path d="M3 14.5A1.5 1.5 0 0 1 1.5 13V3A1.5 1.5 0 0 1 3 1.5h8a.5.5 0 0 1 0 1H3a.5.5 0 0 0-.5.5v10a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5V8a.5.5 0 0 1 1 0v5a1.5 1.5 0 0 1-1.5 1.5z"/> 
                                    <path d="m8.354 10.354 7-7a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0"/> 
                                </svg>&nbsp;
                                <span class="d-flex"> Plan Submission </span> </a> <a href="./index_team.php?page=project_do_sub&id=<?php echo$_SESSION['login_inov_id']; ?>&pages=35" class="d-flex" style="text-decoration:none"> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2-square" viewBox="0 0 16 16"> 
                                    <path d="M3 14.5A1.5 1.5 0 0 1 1.5 13V3A1.5 1.5 0 0 1 3 1.5h8a.5.5 0 0 1 0 1H3a.5.5 0 0 0-.5.5v10a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5V8a.5.5 0 0 1 1 0v5a1.5 1.5 0 0 1-1.5 1.5z"/> 
                                    <path d="m8.354 10.354 7-7a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0"/> 
                                </svg>&nbsp;
                                <span class="d-flex"> Do Submission </span> </a> <a href="./index_team.php?page=project_checkaction_sub&pages=35" class="d-flex" style="text-decoration:none"> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2-square" viewBox="0 0 16 16"> 
                                    <path d="M3 14.5A1.5 1.5 0 0 1 1.5 13V3A1.5 1.5 0 0 1 3 1.5h8a.5.5 0 0 1 0 1H3a.5.5 0 0 0-.5.5v10a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5V8a.5.5 0 0 1 1 0v5a1.5 1.5 0 0 1-1.5 1.5z"/> 
                                    <path d="m8.354 10.354 7-7a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0"/> 
                                </svg>&nbsp;
                                <span class="d-flex"> Check Action Submission </span> </a> <a href="./index_team.php?page=project_final_sub&pages=35" class="d-flex" style="text-decoration:none"> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2-square" viewBox="0 0 16 16"> 
                                    <path d="M3 14.5A1.5 1.5 0 0 1 1.5 13V3A1.5 1.5 0 0 1 3 1.5h8a.5.5 0 0 1 0 1H3a.5.5 0 0 0-.5.5v10a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5V8a.5.5 0 0 1 1 0v5a1.5 1.5 0 0 1-1.5 1.5z"/> 
                                    <path d="m8.354 10.354 7-7a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0"/> 
                                </svg>&nbsp;
                                <span class="d-flex"> Final Report Submission </span> </a> <a href="./index_team.php?page=y_monitoring&pages=35" class="d-flex" style="text-decoration:none"> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2-square" viewBox="0 0 16 16"> 
                                    <path d="M3 14.5A1.5 1.5 0 0 1 1.5 13V3A1.5 1.5 0 0 1 3 1.5h8a.5.5 0 0 1 0 1H3a.5.5 0 0 0-.5.5v10a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5V8a.5.5 0 0 1 1 0v5a1.5 1.5 0 0 1-1.5 1.5z"/> 
                                    <path d="m8.354 10.354 7-7a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0"/> 
                                </svg>&nbsp;<span class="d-flex"> Y-Monitoring </span> </a> 
                        </div>                         
                    </div>     
                    <?php } ?>     
                    <?php } ?>     
                     <button class="dropdown-btn"> <a  id="navbarDropdown" class="nav-link dropdown-toggle d-flex" style="text-decoration:none"> <span class="ms-1 d-none d-sm-inline"> <svg xmlns="#" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16"> 
                                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/> 
                                </svg></span>&nbsp;<span class="d-flex"> Project Status </span> </a>
                        
                    </button>                     
                    <div class="dropdown-container"> <a  href="./index_team.php?page=project_progress_list&id=<?php echo$_SESSION['login_inov_id']; ?>&pages=35" class="d-flex justify-content-center" style="text-decoration:none"> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2-square" viewBox="0 0 16 16"> 
                                <path d="M3 14.5A1.5 1.5 0 0 1 1.5 13V3A1.5 1.5 0 0 1 3 1.5h8a.5.5 0 0 1 0 1H3a.5.5 0 0 0-.5.5v10a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5V8a.5.5 0 0 1 1 0v5a1.5 1.5 0 0 1-1.5 1.5z"/> 
                                <path d="m8.354 10.354 7-7a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0"/> 
                            </svg>&nbsp;<span class="d-flex"> Project Progress List </span> </a> 
                    </div>                     
                    <button class="dropdown-btn"> <a  id="navbarDropdown" class="nav-link dropdown-toggle d-flex" style="text-decoration:none"> <span class="ms-1 d-none d-sm-inline"> <svg xmlns="#" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16"> 
                                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/> 
                                </svg></span>&nbsp;<span class="d-flex"> Finish Project</span> </a>
                        
                    </button>                     
                    <div class="dropdown-container"> <a  href="./index_team.php?page=project_finish_list&id=<?php echo$_SESSION['login_inov_id']; ?>&pages=35" class="d-flex justify-content-center" style="text-decoration:none"> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2-square" viewBox="0 0 16 16"> 
                                <path d="M3 14.5A1.5 1.5 0 0 1 1.5 13V3A1.5 1.5 0 0 1 3 1.5h8a.5.5 0 0 1 0 1H3a.5.5 0 0 0-.5.5v10a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5V8a.5.5 0 0 1 1 0v5a1.5 1.5 0 0 1-1.5 1.5z"/> 
                                <path d="m8.354 10.354 7-7a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0"/> 
                            </svg>&nbsp;<span class="d-flex"> Finish Project List </span> </a> 
                    </div>                     
                    <button class="dropdown-btn"> <a   id="navbarDropdown" class="nav-link dropdown-toggle d-flex" style="text-decoration:none"> <span class="ms-1 d-none d-sm-inline"> <svg xmlns="#" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16"> 
                                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/> 
                                </svg></span>&nbsp;<span class="d-flex"> Follow Up Management</span> </a>
                        
                    </button>                     
                    <div class="dropdown-container"> <a  href="./index_team.php?page=y_chart_target&id=<?php echo$_SESSION['login_inov_id']; ?>&pages=35" class="d-flex justify-content-center"   style="text-decoration:none"> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2-square" viewBox="0 0 16 16"> 
                                <path d="M3 14.5A1.5 1.5 0 0 1 1.5 13V3A1.5 1.5 0 0 1 3 1.5h8a.5.5 0 0 1 0 1H3a.5.5 0 0 0-.5.5v10a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5V8a.5.5 0 0 1 1 0v5a1.5 1.5 0 0 1-1.5 1.5z"/> 
                                <path d="m8.354 10.354 7-7a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0"/> 
                            </svg>&nbsp;<span class="d-flex"> Y-Monitoring </span> </a> 
                    </div>                     
                  <!--   <button class="dropdown-btn"> <a  id="navbarDropdown" class="nav-link dropdown-toggle d-flex" style="text-decoration:none"> <span class="ms-1 d-none d-sm-inline"> <svg xmlns="#" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16"> 
                                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/> 
                                </svg></span>&nbsp;<span class="d-flex"> Drop Status</span> </a>
                       <i class="fa fa-caret-down"></i>
                    </button>                     
                    <div class="dropdown-container"> <a   href="./index_team.php?page=project_drop&id=<?php echo$_SESSION['login_inov_id']; ?>&pages=35"  class="d-flex" style="text-decoration:none"> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2-square" viewBox="0 0 16 16"> 
                                <path d="M3 14.5A1.5 1.5 0 0 1 1.5 13V3A1.5 1.5 0 0 1 3 1.5h8a.5.5 0 0 1 0 1H3a.5.5 0 0 0-.5.5v10a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5V8a.5.5 0 0 1 1 0v5a1.5 1.5 0 0 1-1.5 1.5z"/> 
                                <path d="m8.354 10.354 7-7a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0"/> 
                            </svg>&nbsp;<span class="d-flex"> Project Drop List</span> </a> 
                    </div>                      -->
                </div>