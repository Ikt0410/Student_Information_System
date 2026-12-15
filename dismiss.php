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
        $reply="Pending";


                mysqli_query($conn,"DELETE FROM module_coordinator WHERE mod_code='$module'");

    }
    ?>

<section class="footer">

<H2>Dismiss assigned coordinators</H2>
</section>

<form action="" method="post">
<table style="width:50%;border:1px solid;margin:0 auto">



 


<tr><td>Module Code</td>
<td>


<input type="checkbox"  value="12B" name="code">Computer architecture<br>
<input type="checkbox"  value="16B" name="code">Business information systems<br>
<input type="checkbox"  value="24B" name="code">Fundamentals in programming<br>
<input type="checkbox"  value="11B" name="code">OOP concepts<br>
<input type="checkbox"  value="22B" name="code">Application of OOP concepts with JAVA<br>
<input type="checkbox"  value="13A" name="code">Design & application of ATV<br>
<input type="checkbox"  value="24A" name="code">Overview of Cozmo & Dash Dot robotics platform<br>
<input type="checkbox"  value="35A" name="code">Kinematics, dynamics & control of robotic systems<br>
<input type="checkbox"  value="9C" name="code">Web designing HTML & CSS<br>
<input type="checkbox"  value="20C" name="code">Using graphics & animation<br>
<input type="checkbox"  value="32C" name="code">Adobe for web development<br>

</td></tr>

 

<tr><td colspan="2">
<input type="submit" name="submit" value="SUBMIT" ></td></tr>


</table>
</form>
</html>
