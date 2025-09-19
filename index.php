<?php
$insert=false;
if(isset($_POST['name'])){
    $server = "localhost";
    $username = "root";
    $password = "";

    $con = mysqli_connect($server, $username, $password);

    if(!$con){
        die("connection failed to". mysqli_connect_error());
    }
   $name=$_POST['name'];
   $gender=$_POST['gender'];
   $age=$_POST['age'];
   $email=$_POST['email'];
   $phone=$_POST['phone'];
   $desc=$_POST['desc'];

   $sql = "INSERT INTO `mittrip`.`trip` ( `name`, `gender`, `age`, `phone`, `email`, `others`, `datetime`) VALUES ('$name', '$gender', '$age', '$phone', '$email', '$desc', current_timestamp());";
   

   if ($con-> query($sql)== true){
    $insert=true;
   }
   else{
    echo"error: $sql<br> $con->error";
   }
   $con->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Travel Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <img  class="bg" src="mit.jpeg" alt="mit">
    <div class="container">
        <h1> Welcome to Mit ADT University Trip Form </h1>
        <P>Enter your details and submit the form to confirm your participation in the trip</P>
        <?php
        if ($insert==true)
            {
                echo "<p class='sb'>thank you for visiting our website! </p>";   
            }
        ?>
        <form action="index.php" method="post">
            <input type="text" name="name" id="name" placeholder="enter your name ">
            <input type="text" name="age" id="age" placeholder="enter your age ">
            <input type="text" name="gender" id="gender" placeholder="enter your gender ">
            <input type="email" name="email" id="email" placeholder="enter your email ">
            <input type="phone" name="phone" id="phone" placeholder="enter your phoneNumber ">
            <textarea name="desc" id="desc" cols="30" rows="10" placeholder="enter any other information here"></textarea>
            <button class="btn">submit</button>
        </form>
    </div> 
    <script src="index.js"></script>
   
</body>
</html>