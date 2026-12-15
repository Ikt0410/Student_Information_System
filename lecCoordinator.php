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
        
    
        $lecturerId=$_POST["id"];
        $coordinatorID=$_POST["coodinator_id"];

        $reply="Pending";

        mysqli_query($conn, " UPDATE lecturer SET coodinator_id  = '$coordinatorID' WHERE id = '$lecturerId'") or die('query failed');

      
        



    }
    ?>
<section class="footer">

<H1>Diploma in Object-Oriented Programming</H1>

</section>
<form action="" method="post">
<table style="width:50%;border:1px solid;margin:0 auto">

 <tr><td>Lecturer ID</td><td><input type=txt name=id></td></tr>
 <tr><td>Assigned coordinator ID / ID</td><td><input type=txt name=coodinator_id></td></tr>

<tr><td colspan="2">
<input type="submit" name="submit" value="SUBMIT" ></td></tr>
</table>
</form>


</html>
