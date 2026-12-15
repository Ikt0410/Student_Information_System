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
<h3 style="font-size:20px;padding-top: 5px; padding-bottom: 5px;text-align:left"><a href="#down">Go down this page</a></h2>

<section class="footer">

<H1>  <U> DIPLOMA TYPE </U></H1>
</section>

<div class="alignment" >
<ul>

<li><a href="roboticModules.php">Diploma in Applied robotics</a></li>
<a href="roboticModules.php"><img src="images\robotics.jpeg"></a>

<li><a href="oopModules.php">Diploma in Object-Oriented Programming</a></li>
<a href="oopModules.php"><img src="images\oop.jpeg"></a>

<div id="down"></div>

<li><a href="webdevModules.php">Diploma in Web development</a></li>
<a href="webdevModules.php"><img src="images\web.jpeg"></a>

<li><a href="softwareModules.php">Diploma in Software engineering</a></li>
<a href="softwareModules.php"><img src="images\software.jpeg"></a>

   </ul>
</div>
</body>

</html>