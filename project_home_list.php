<?php 
include 'db_connect.php' ;
 $pages=19; ?>    
 <style> 
 
 .column,.col1,.col2  { 
   position: relative;
    /* height:50%;*/
     height:auto;
   }
 .width-6 {
   display: inline-block;
   position: center;
   width: 40%;
   float: left;
 }
  
 .width-7 {
   display: inline-block;
   position: relative;
   width: 50%;
   float: right;
 }
 .container-padding {
   padding: 1em 2%;
     margin-left:auto;
 }
 
 .container-madding { 
   padding: 1em 1%;
     margin-left:auto;
     margin-top:auto;
 }
 
 .grid_image {
   width:50%;
   height:50%;
   object-fit:cover;
   transition:0.5s ease-in;
   margin-top:60px;
     position: relative;
     top: -Xpx;
     z-index: 99;
 }
 
 
 @media screen and (max-width: 320px) {
   .column {
     width: 100%;
   }
   
     .width-6 {
     display: inline-block;
     position: relative;
     width: 80%;
     float: left;
     margin-left:40px;
     }
  
     .grid_image {
     width:30%;
     height:30%;
     object-fit:cover;
     transition:0.5s ease-in;
     }
 
     .container-madding { 
      padding: 1em 1%;
      margin-top:auto;
     }
 }
  @media screen and (max-width: 480px) {
   .column {
     width: 100%;
   }
   
     .width-6 {
     display: inline-block;
     position: relative;
     width: 80%;
     float: left;
     margin-left:60px;
     }
     .grid_image {
     width:50%;
     height:50%;
     object-fit:cover;
     transition:0.5s ease-in;
         }
 
     .container-madding { 
     padding: 1em 1%;
     margin-top:auto;
     }
 
 }
 
 
  @media screen and (max-width: 600px) {
   .column,.col1,.col2  {
     width: 100%;
     height: 80%;
   }
    
     .width-6 {
     display: inline-block;
     position: relative;
     width: 80%;
     float: left;
     margin-left:60px;
     }
     .grid_image {
     width:50%;
     height:50%;
     object-fit:cover;
     transition:0.5s ease-in;
     }
  
     .container-madding { 
      padding: 1em 1%;
     margin-top:auto;
     }
 }
 
  @media screen and (max-width: 768px) {
   .column,.col1,.col2  {
     width: 100%;
     height: 80%;
   }
     .width-6 {
     display: inline-block;
     position: relative;
     width: 80%;
     float: left;
     margin-left:30px;
     }
     .container-madding { 
      padding: 1em 1%;
     margin-top:auto;
     }
 }
 
 
 @media screen and (max-width: 1024px) {
   .column,.col1,.col2  {
     width: 100%;
     height: 80%;
   }
     .width-6 {
     display: inline-block;
     position: relative;
     width: 80%;
     float: left;
     margin-left:20px;
     }
     .container-madding { 
      padding: 1em 1%;
      margin-top:auto;
     }
 }
 
 
 @media screen and (max-width: 1300px) {
   .column,.col1,.col2  {
     width: 100%;
     height: 80%;
   }
     .width-6 {
     display: inline-block;
     position: relative;
     width: 80%;
     float: left;
     margin-left:10px;
     }
     .container-madding { 
      padding: 1em 1%;
     margin-top:auto;
     }
     
 }
 </style>
  
 <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
 <link rel="stylesheet" href="https://cdn.datatables.net/rowgroup/1.4.1/css/rowGroup.dataTables.min.css"> 
 <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
 
 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
 <style> 
 a {
    text-decoration: none;
    color:black;
 }
 
 .child-card {
       position: absolute;
       top: 50;
       right: 0;
       margin: 10px;
     }
     .img-fluid {
         max-width: 100%; 
         height: auto;
     }
 
  
     table.dataTable tr.dtrg-group.dtrg-level-0 td {
     font-weight: bold;
   font-size: 12px;
 }
 table.dataTable tr.dtrg-group td {
     background-color: #B0C4DE;
 }
 table.dataTable tr.dtrg-group.dtrg-level-1 td:first-child{
     padding-left: 2em;
     font-weight: normal;
   font-size: 12px;
 }
 table.dataTable tr.dtrg-group.dtrg-level-1 td{
     background-color: #F0FFFF;
     padding-top: 0.25em;
     padding-bottom: 0.25em;
 }
 table.dataTable tr.dtrg-group.dtrg-level-2 td:first-child {
     padding-left: 3em;
   font-size: 12px;
     font-weight: normal;
 }
 table.dataTable tr.dtrg-group.dtrg-level-2 td {
     background-color: #FFFFE0;
 }
 table.dataTable.compact tbody tr td.order_id {
     padding-left: 4em;
 }
 </style>  
   
  <style>  
 th:first-child + th + th,
 td:first-child + td + td {
   display:none;
 }
 
 tr.group,
 tr.group:hover {
     background-color: #ddd !important;
 } 
  
 
 .table .thead-dark th {
   color: #fff;
   background-color: #212529;
   border-color: #b2c2b3;
 }
 
 
 
 ol {
   list-style: none;
 }
 li:before {
   content: attr(data-number);
   float: left;
   width: 16px;
   display: inline-block;
 }
 .box {
   width: 320px;
   height: 50px;
   padding: 10px;
   border: 10px red;
   margin: 0;
 }
 
 .forMid { 
     padding: 6px 12px;
   background-color: #C3D7B7; 
 }
 
 .forTop { 
     padding: 6px 12px;
     background-color: #72B2A6; 
 }
 
 .forDown { 
     padding: 6px 12px;
     background-color: #72B2A6; 
 }
 
 .forBorder { 
     padding: 5px 10px;
     background-color: #F9F9F9; 
 }
 </style>
     <script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>
 
     <style> 
 #datetimepicker1{
  width:90px;
}
 #datetimepicker2{
  width:90px;
}
 #datetimepicker3{
  width:90px;
}
 #datetimepicker4{
  width:90px;
}
 #datetimepicker5{
  width:90px;
}
.shape .shape-fill {
  fill: #000000;
}

 </style>
 <style> 
 </style>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>


<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/rowgroup/1.4.1/css/rowGroup.dataTables.min.css" />

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>
<!--
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="#"><?php echo $company_name; ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?php echo $company_sub_name; ?></li>
  </ol>
</nav>  -->
<?php 
                   $logid= $_SESSION['login_jabatan'];
                    if($logid==206){
                      $sql2 =  "SELECT * FROM project_list  ";
                      $result2 = mysqli_query($conn, $sql2);
                      $jumlah2 = mysqli_num_rows($result2);  
                      $data2 =  mysqli_fetch_assoc($result2);
                     /* $status = $data2['status_project']; 
                      $approve2 = $data2['approve2'];*/
                      $project2 = $data2['project_id'];
                       
                            if($jumlah2 > 0 && $approve2==0){ 
                              $sql3 =  "SELECT * FROM project_list WHERE approve2=0 and project_id='$project2'";
                              $result3 = mysqli_query($conn, $sql3);
                              $jumlah3 = mysqli_num_rows($result3);  
                              $data3 =  mysqli_fetch_assoc($result3);
                              $project_name = $data2['project_name']; 
                            echo "<script type='text/javascript'>
                                  $(document).ready(function() {
                                  Swal.fire({
                                  title: '환영',
                                  text: 'Good Day', 
                                  imageUrl: 'assets/img/logo_step.png',
                                  text: 'Please, Approve Project $project_name $jumlah2',
                                  imageWidth: 400,
                                  imageHeight: 100,
                                  imageAlt: 'ILC',
                                  animation: false
                                    }).then(function() { 
                                      window.location.href = './index_team.php?page=project_new_register&project=$project2&pages=8';
                                      })}); 
                                </script>";	
                        }else{
                            echo "<script type='text/javascript'>location.href = './index_team.php?page=project_home';</script>";
                        }
                      }else if($logid==207){
                        $sql2 =  "SELECT * FROM project_list  WHERE approve1=0  ";
                        $result2 = mysqli_query($conn, $sql2);
                        $jumlah2 = mysqli_num_rows($result2);  
                        $data2 =  mysqli_fetch_assoc($result2);
                        if($jumlah2>0){
                        $status = $data2['status_project']; 
                        $approve1 = $data2['approve1'];
                        $project1 = $data2['project_id'];
                              if($approve1==0 ){ 
                                $sql3 =  "SELECT * FROM project_list WHERE approve1=0 and project_id='$project1'";
                                $result3 = mysqli_query($conn, $sql3);
                                $jumlah3 = mysqli_num_rows($result3);  
                                $data3 =  mysqli_fetch_assoc($result3);
                                $project_name = $data2['project_name']; 
                              echo " <script type='text/javascript'>
                                        $(document).ready(function() {
                                        Swal.fire({
                                        title: '환영',
                                        text: 'Good Day', 
                                        imageUrl: 'assets/img/logo_step.png',
                                        text: 'Please, Approve Project $project_name',
                                        imageWidth: 400,
                                        imageHeight: 100,
                                        imageAlt: 'ILC',
                                        animation: false
                                          }).then(function() { 
                                            window.location.href = './index_team.php?page=project_new_register&project=$project1&pages=8';
                                            })}); 
                                      </script>";	
                          }else{
                         
                         echo "<script type='text/javascript'>location.href = './index_team.php?page=project_home';</script>";
                         // header('Location:project_home.php');
                          }
                        }
                        else
                        {  
                          echo "<script type='text/javascript'>location.href = './index_team.php?page=project_home';</script>";
                        }
                        } else {}?> 
        <section> 
          
</section>
  
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <script src="dist/dist/select2-master/jquery-2.1.4.min.js"></script>
<script src="dist/dist/select2-master/dist/js/select2.min.js"></script> 
 
<script src="dist/dist/js/datatable/jquery.dataTables.min.js"></script> 
<script src="dist/dist/js/datatable/dataTables.rowGroup.min.js"></script>  
<script src="dist/dist/js/datatable/dataTables.responsive.min.js"></script>    
 	
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css">  
 
<script>
    $(document).ready(function() {
    $('.teams_member').select2();
});
</script>
<script>
  /* new DataTable('#example', {
    var table = $('#example').DataTable({
        data: data,
        columns: [
            {data: 0, title:'webmaster'},
            {data: 1, title: 'offer_name'},
            {data: 2, title: 'arcdate'},
            {data: 3, title: 'User / Offer / Date / Order', class: 'order_id'},
            {data: 4, title: 'User / Offer / Date / Order', class: 'order_id'},
        ],      
        order: [[0, 'asc'], [1, 'asc'], [2, 'asc']],
        columnDefs: [ {
            targets: [ 0, 1, 2],
            visible: false
        } ],    
        stripeClasses: [],
        paging: false,
        searching: false,
        rowGroup: {
            dataSrc: ['webmaster', 'offer_name', 'arcdate'],
            startRender: function(rows, group, level) {
                var all;

                if (level === 0) {
                    top = group;
                    all = group;
                } else if (level === 1) {
                    parent = top + group; 
                    all = parent; 
                    // if parent collapsed, nothing to do
                    if (!!collapsedGroups[top]) {
                        return;
                    }                   
                } else {
                    // if parent collapsed, nothing to do
                    if (!!collapsedGroups[parent]) {
                        return;
                    } 
                    all = top + parent + group;
                }

                var collapsed = !!collapsedGroups[all];

                rows.nodes().each(function(r) {
                    r.style.display = collapsed ? 'none' : '';
                });

                return $('<tr/>')
                    .append('<td>' + group + ' (' + rows.count() + ')</td>')
                    .attr('data-name', all)
                    .toggleClass('collapsed', collapsed);
            }
        }
    });

    $('#table_orders tbody').on('click', 'tr.dtrg-start', function() {
        var name = $(this).data('name');
        collapsedGroups[name] = !collapsedGroups[name];
        table.draw(false);
    });
});*/
</script>
<script>/*
$('#example').dataTable({
  responsive: true,
  bAutoWidth: false, 
  aoColumns : [
    { sWidth: '8%' },
    { sWidth: '15%' },
    { sWidth: '8%' },
    { sWidth: '10%' },
    { sWidth: '50%' },  
    { sWidth: '10%' }
  ]
});*/
</script>
<script> 

var now = new Date();

var day = ("0" + now.getDate()).slice(-2);
var month = ("0" + (now.getMonth() + 1)).slice(-2);

var today = now.getFullYear()+"-"+(month)+"-"+(day) ;

$('#datetimepicker1').val(today);
$('#datetimepicker2').val(today);
$('#datetimepicker3').val(today);
$('#datetimepicker4').val(today);
$('#datetimepicker5').val(today); 
</script>
<script type="text/javascript">
/*new DataTable('#example', {
    responsive: true
});*/
    </script>
<script>
  function openmodal1(input) { 
     $('#myModal1').modal('show'); 
   }
    </script>
<script>
  function openmodal2(input) { 
     $('#myModal2').modal('show'); 
   }
</script> 
<script>
  function openmodal3(input) { 
     $('#myModal3').modal('show'); 
   }
</script> 
<script>
  function openmodal4(input) {   
     $('#myModal4').modal('show'); 
   }
</script> 
<script>
  function openmodal5(input) { 
     $('#myModal5').modal('show'); 
   }
</script> 
<script>
// Get the modal
var modal = document.getElementsByClassName('modal');

// Get the button that opens the modal
var btn = document.getElementsByClassName("myBtn");


// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close");

// When the user clicks the button, open the modal 
btn[0].onclick = function() {
    modal[0].style.display = "block";
}

btn[1].onclick = function() {
    modal[1].style.display = "block";
}
// When the user clicks on <span> (x), close the modal
span[0].onclick = function() {
    modal[0].style.display = "none";
}

span[1].onclick = function() {
    modal[1].style.display = "none";
}
// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
    if (event.target == modal[0]) {
         modal[0].style.display = "none";
     }
    if (event.target == modal[1]) {
         modal[1].style.display = "none";
     }  
}
</script> 