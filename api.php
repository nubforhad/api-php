<?php 



header('connect-type: application/json');

$request = $_SERVER['REQUEST_METHOD'];

switch($request){
    case 'GET':
        getmethod();
    break;
    case 'PUT':
        $data = json_decode(file_get_contents('php://input'),true);
       putmethod($data);
    break;
    case 'POST':
       $data = json_decode(file_get_contents('php://input'),true);
       postmethod($data);
    break;
    case 'DELETE':
        $data = json_decode(file_get_contents('php://input'),true);
       deletemethod($data);
    break;

    default:
    echo "data not found";

    break;
}

function getmethod(){
include "database.php";
$sql = "SELECT * FROM `testapi`";
$result = mysqli_query($connect, $sql);

if(mysqli_num_rows($result) > 0){
    $rows = array();
    while($r = mysqli_fetch_assoc($result)) {

             $rows['result'] [] = $r;        
        }
        echo json_encode($rows);
}
else {
    echo '{"result ": " no data foundd"}';
}

}


function postmethod($data){
    include "database.php";
    $name =$data['name'];
    $email =$data['email'];

    $sql = "INSERT INTO testapi(name,email,created_at) VALUES('$name', '$email', NOW())";
    if(mysqli_query($connect, $sql)) {
        echo '{"result":"Data inserted"}';
    } else{
        echo '{"result":"not inserted"}';
    }
}
function putmethod($data){
    include "database.php";

    $id = $data['id'];
    $name =$data['name'];
    $email =$data['email'];

    $sql = "UPDATE testapi SET name='$name', email='$email', created_at='NOW()' where id='$id' ";
    if(mysqli_query($connect, $sql)) {
        echo '{"result":"Data Updated"}';
    } else{
        echo '{"result":"not updated"}';
    }


}
function deletemethod($data){
    include "database.php";

    $id = $data['id']; 

    $sql = "DELETE FROM testapi where id='$id' ";
    if(mysqli_query($connect, $sql)) {
        echo '{"result":"Data Deleted"}';
    } else{
        echo '{"result":"not Deleted"}';
    }


}

?>