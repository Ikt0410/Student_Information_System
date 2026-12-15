<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" type="text/css" href="styles.css">
<div class="nav-links">
     
     <ul>
     <li><a href="home.php">Home Page</a></li> 

         <li><a href="diplomaDetails.php">Assign Coordinators</a></li>
         <li><a href="lecCoordinator.php">Assign Coordinators for lecturers</a></li>

			    	<li><a href="studentDetails.php">Student Details</a></li>
                    <li><a href="ResulsUpdate.php">Student Results</a></li>
                    <li><a href="dismiss.php">Dismiss Coordinators</a></li>
                    <li><a href="moduleInfo.php">Info</a></li>

        
        </ul>
    </div>
</head>
<body>
<section class="footer">
<H1>Student Details </H1>
</section>
<form action="" method="post">
<table style="width:50%;border:1px solid;margin:0 auto">
 <tr><td>Student ID</td>
 <td><input type=txt name=id></td>
 </tr>
 <tr><td>First Name</td><td><input type=txt name=first_name></td></tr>
 <tr><td>Last Name</td><td><input type=txt name=last_name></td></tr>
 <tr><td>Address line</td><td><input type=txt name=address_Line></td></tr>
 <tr><td>Diploma ID</td><td><input type=txt name=dipid></td></tr>
 <tr><td>Lecturer ID</td><td><input type=txt name=lecid></td></tr>

 <tr><td>Diploma</td>
 <td>
 <select name=desription>
 <option selected>001A - Diploma in Applied robotics</option>
 <option>001B - Diploma in Object-Oriented Programming</option>
 <option>001C - Diploma in Web development</option>
 <option>002B - Diploma in Software engineering </option>
</select>

 </td>
</tr>
<tr><td colspan="2">
<input type="submit" name="submit" value="SUBMIT" ></td></tr>


</table>
</form>
</body>


<?php
    
    
    include "connect.php";

    if (isset($_POST["submit"])) {
        $ID=$_POST["id"];
        $First_Name=$_POST["first_name"];
        $Last_Name=$_POST["last_name"];
        $AddressLine=$_POST["address_Line"];
        $Diploma=$_POST["desription"];
        $DiplomaID=$_POST["dipid"];
        $LecturerID=$_POST["lecid"];


        $reply="Pending";

        $sql = mysqli_query($conn,"INSERT INTO student (id,first_name,last_name,lec_id,dip_id)
        VALUES
        ('$ID','$First_Name','$Last_Name','$DiplomaID','$LecturerID')") or die('query failed');

        $sql = mysqli_query($conn,"INSERT INTO student_address(stud_id ,address_Line)
        VALUES
        ('$ID','$AddressLine')") or die('query failed');



    }

    ?>

</html>

