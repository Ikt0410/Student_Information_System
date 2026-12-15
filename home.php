<!DOCTYPE html>
    <html>
    <head>
<link rel="stylesheet" type="text/css" href="styles.css">

<h1 style="color:blue;text-align:center;  padding-top: 25px; padding-bottom: 25px;"><u>ABC COMPUTER DIPLOMA INSTITUTE</u></h1>

<div id="top"></div>

<div class="nav-links">
<ul>
                    <li><a href="diplomaDetails.php">Assign Coordinators</a></li>
                    <li><a href="lecCoordinator.php">Assign Coordinators for lecturers</a></li>
			    	<li><a href="studentDetails.php">Student Details</a></li>
                    <li><a href="ResulsUpdate.php">Student Results</a></li>
                    <li><a href="dismiss.php">Dismiss Coordinators</a></li>
                    <li><a href="moduleInfo.php">Info</a></li>
                    <li><a href="index.php">Log out</a></li>



				    
                </ul>
                </div>

                <h3 style="font-size:20px;padding-top: 25px; padding-bottom: 25px;text-align:left"><a href="#down">Go down this page</a></h2>

<div class="icon">
    <img src="images\backgorund.jpeg">

    </div>




</head>

<body>

<div id="down"></div>

<h2><a href="#top">Assign Coordinators</a></h2>
<p>Directs to a page containing available diplomas. Links(text/image) directs to a page with available modules under each 
    diploma.There can assign coordinators to the respective module.(UPDATE & INSERT)
</p>

<h2><a href="#top">Student details</a></h2>
<p>Directs to a page containing a form to enter student details.(INSERT)
</p>

<h2><a href="#top">Student results</a></h2>
<p>Directs to a page containing a form to enter student results.Result related to the specific exam id can be entered (UPDATE)
</p>

<h2><a href="#top">Dismiss Coordinators</a></h2>
<p>Here there is a form to dismiss assigned coordinators.By clicking on the specific module record about it's assigned 
    coordinator gets deleted(DELETE)  
</p>

<h2><a href="#top">Info</a></h2>
<p>Contains a tabular representaion of data about modules and students. In module data , module assigned with coordinators
    so far are represented together with other relevant information. As for the student details table stored
    information regarding students , their results and also the related past performances are shown(SELECT)  
</p>
    <?php
    
    
    include "connect.php";
    ?>
  

   


</body>

</html>
