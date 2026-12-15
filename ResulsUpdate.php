<!DOCTYPE html>
<html>
<?php

include "connect.php";
if (isset($_POST["update"])) {
    $results=$_POST["results"];
    $student_id =$_POST["stud_id"];
    $exam_id = $_POST["id"];
$sql = mysqli_query($conn, " UPDATE exam SET results = '$results' WHERE stud_id = '$student_id' AND id = '$exam_id'") or die('query failed');
}
?>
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
<div class="form-container">

<form action="" method="post">
    <table>
 <tr><td>Student ID</td>
 <td><input type=txt name=stud_id></td>
 </tr>
 <tr><td>Exam ID</td><td><input type=txt name=id></td></tr>
 <tr><td>Results</td><td><input type=txt name=results></td></tr>
 </td>
</tr>
<tr><td colspan="2">
<input type="submit" name="update" value="Update" ></td></tr>

</table>

</form>
</div>



</body>

</html>
