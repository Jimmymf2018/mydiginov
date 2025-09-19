<?php
 
// DB table to use
$table = 'team_list';
 
// Table's primary key
$primaryKey = 'id';
 

// Array kolom basisdata akan dikirim kembali ke DataTables.
// The `db` parameter represents the column name in the database, while the `dt`
// 'db' mewakili parameter kolom database
// 'dt' adalah parameter yang akan ditampilkan di database pada index.php

$columns = array(
    array(  'db' => 'id', 'dt' => 'no' ),
    array(  'db' => 'teams_id', 'dt' => 'teams_id' ),
    array(  'db' => 'teams_name',  'dt' => 'teams_name' ),
    array(  'db' => 'slogan_teams',   'dt' => 'slogan_teams' ),
    array(  'db' => 'facilitator_id',   'dt' => 'facilitator_id' ),
    array(  'db' => 'secretary_id',   'dt' => 'secretary_id' ),
    array(  'db' => 'teams_member',   'dt' => 'teams_member' ),
    array(  'db' => 'id',
            'dt' => 'aksi',

            // kalo kalian mau bikin tombol edit pake 'formatter' => function($d, $row) {return ....}
            // kalian bisa custom dengan menggunakan class bootstrap untuk mempercantik tampilan
            'formatter' => function($d, $row) {
                return '<a href="edit?id='.$d.'">EDIT</a>';
            }
         ),
);
 
//melakukan koneksi ke database
$sql_details = array(
    'user' => 'root',
    'pass' => '',
    'db'   => 'buninjo_innovation',
    'host' => 'localhost'
);

//code di bawah tidak perlu diedit

require( 'ssp.class.php' );
 
echo json_encode(
    SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns )
);