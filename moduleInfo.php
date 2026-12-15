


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


</body>

<section class="footer">

<H1></H1>
</section>
<?php
    
    
    include "connect.php";
    
    $sql1 = "SELECT 
                module.code AS module_code, 
                module.credit_value, 
                module.title, 
                module_coordinator.id AS coord_id, 
                module_coordinator.name, 
                diploma.id,
                diploma.desription,
                department.name


            FROM 
                module
            INNER JOIN 
                module_coordinator ON module_coordinator.mod_code = module.code
            INNER JOIN 
                diploma ON diploma.id = module.dip_id
            INNER JOIN 
                department ON department.num = diploma.dep_num";
    
    $result1 = mysqli_query($conn, $sql1);
    
    if (!$result1) {
        die("Query failed: " . mysqli_error($conn));
    }
    
    echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Module Information</title>
        <link rel='stylesheet' type='text/css' href='styles.css'>
    </head>
    <body>
    <section class='footer'>
<H1>Module Information </H1>
</section>
<table style='width: 100% ; border: 1px solid ; padding-left:10px ; padding-right:10px'>  
            <tr>
                <th>Module Code</th>
                <th>Credit Value</th>
                <th>Module Name</th>
                <th>Coordinator ID</th>
                <th>Coordinator Name</th>
                <th>Diploma ID</th>
                <th>Diploma Name</th>
                <th>Department Name</th>
            </tr>";
    
    if (mysqli_num_rows($result1) > 0) {
        while ($row = mysqli_fetch_assoc($result1)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row["module_code"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["credit_value"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["title"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["coord_id"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["desription"]) . "</td>";

            echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No results found</td></tr>";
    }
    
    echo "</table>
    </body>
    </html>";
    
    
    $sql2 = "SELECT 
    student.id AS stud_id, 
    student.first_name, 
    student.last_name, 
    exam.id, 
    exam.past_performance,
    exam.results
FROM 
    student
INNER JOIN 
    exam ON exam.stud_id = stud_id";


$result2 = mysqli_query($conn, $sql2);

if (!$result2) {
die("Query failed: " . mysqli_error($conn));
}

echo "<!DOCTYPE html>
<html lang='en'>
<head>
<meta charset='UTF-8'>
<meta name='viewport' content='width=device-width, initial-scale=1.0'>
<title>Module Information</title>
<link rel='stylesheet' type='text/css' href='styles.css'>
</head>
<body>
<section class='footer'>
<H1>Student Information </H1>
</section>
<table style='width: 100% ; border: 1px solid ; padding-left:10px ; padding-right:10px'>  

<tr>
    <th>Student ID</th>
    <th>First Name</th>
    <th>Last Name</th>
    <th>Exam ID</th>
    <th>Past Performance</th>
    <th>Results</th>
</tr>";

if (mysqli_num_rows($result2) > 0) {
while ($row = mysqli_fetch_assoc($result2)) {
echo "<tr>";
echo "<td>" . htmlspecialchars($row["stud_id"]) . "</td>";

echo "<td>" . htmlspecialchars($row["first_name"]) . "</td>";
echo "<td>" . htmlspecialchars($row["last_name"]) . "</td>";
echo "<td>" . htmlspecialchars($row["id"]) . "</td>";

echo "<td>" . htmlspecialchars($row["past_performance"]) . "</td>";

echo "<td>" . htmlspecialchars($row["results"]) . "</td>";
echo "</tr>";
}
} else {
echo "<tr><td colspan='6'>No results found</td></tr>";
}

echo "</table>
</body>
</html>";
    

                
                

    ?>




</html>
