<?
include('connection.php');

if($_SERVER["REQUEST_METHOD"]== "POST"){
    $login_email=$_POST('login_email');
    $login_password=$_POST('login_password');

    $sql="SELECT * FROM userlog WHERE email= '".$login_email."' AND password= '".$login_password."'";

    $result=mysqli_query($connection,$sql);

    $row=mysqli_fetch_array($result);

    if($row["usertype"]=="user"){
        header("Location:logistics_home.php");
    }
    else if($row["usertype"]=="admin"){
        header("Location:admin.php");
    }
    else{
        echo "Email and password do not match";
    }


}
?>