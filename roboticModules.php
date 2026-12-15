<!DOCTYPE html>
<html>
<?php
    
    
    include "connect.php";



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


</body>


<?php
    
    include "connect.php";

    if (isset($_POST["submit"])) {
        
    
        $module=$_POST["code"];
        $coordinatorID=$_POST["coordinator_id"];
        $coordinatorName=$_POST["coordinator_name"];


        $reply="Pending";

        mysqli_query($conn, " UPDATE module SET coordinator_id = '$coordinatorID' WHERE code = '$module'") or die('query failed');
        mysqli_query($conn, " UPDATE lecturer SET mod_code = '$module'  WHERE id = '$coordinatorID' AND name='$coordinatorName'") or die('query failed');
        
        

        mysqli_query($conn,"INSERT INTO module_coordinator (id,name,mod_code)
        VALUES
        ('$coordinatorID','$coordinatorName','$module')") or die('query failed');
    }
    ?>
<section class="footer">

<H1>Diploma in Applied robotics</H1>
</section>

<form action="" method="post">
<table style="width:50%;border:1px solid;margin:0 auto">


 


<tr><td>Module Code</td>
<td>

<input type="checkbox"  value="13A" name="code">Design & application of ATV(13A)<br>

<input type="checkbox"  value="24A" name="code">Overview of Cozmo & Dash Dot robotics platform(24A)<br>

<input type="checkbox"  value="35A" name="code">Kinematics, dynamics & control of robotic systems(35A)<br>



</td></tr>
 <tr><td>Assigning coordinator ID</td><td><input type=txt name=coordinator_id></td></tr>
 <tr><td>Assigning coordinator Name </td><td><input type=txt name=coordinator_name></td></tr>

 

<tr><td colspan="2">
<input type="submit" name="submit" value="SUBMIT" ></td></tr>


</table>
</form>
</html>
