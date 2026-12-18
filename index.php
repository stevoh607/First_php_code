<!DOCTYPE html>
<html>

<head>
    <title>Student Grading</title>
</head>

<body>

    <h2>Student Grading System</h2>

    <form method="POST" action="">
        <label>Enter your name</label>
        <input type="text" name="name" required><br>


        <label>Enter your marks:</label>
        <input type="number" name="marks" required>



        <button type="submit">Calculate Grade</button>
    </form>

    <?php

    if (isset($_POST['marks'])) {


        $name = $_POST['name'];
        $marks = $_POST['marks'];

        if ($marks >= 70 && $marks <= 100) {
            echo "Grade A";
        } elseif ($marks >= 60) {
            echo "Grade B";
        } elseif ($marks >= 50) {
            echo "Grade C";
        } elseif ($marks >= 40) {
            echo "Grade D";
        } elseif ($marks >= 0) {
            echo "Grade E";
        } else {
            echo "Invalid marks";
        }
    }

    ?>

</body>

</html>