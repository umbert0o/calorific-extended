<?php
if(isset($_GET['settingsSubmitted']) && $_GET['settingsSubmitted'] == "1") {
    if(isset($_GET['calorieGoalNum'])) {
        $calorieGoalNum = mysqli_real_escape_string($link, trim($_GET["calorieGoalNum"]));
        mysqli_query($link, "REPLACE INTO settings VALUES ('calorieGoal','$calorieGoalNum')");
    }

    if(isset($_GET['carbohydrateGoalNum'])) {
        $carbohydrateGoalNum = mysqli_real_escape_string($link, trim($_GET["carbohydrateGoalNum"]));
        mysqli_query($link, "REPLACE INTO settings VALUES ('carbohydrateGoal','$carbohydrateGoalNum')");
    }

    if(isset($_GET['proteinGoalNum'])) {
        $proteinGoalNum = mysqli_real_escape_string($link, trim($_GET["proteinGoalNum"]));
        mysqli_query($link, "REPLACE INTO settings VALUES ('proteinGoal','$proteinGoalNum')");
    }

    if(isset($_GET['fatGoalNum'])) {
        $fatGoalNum = mysqli_real_escape_string($link, trim($_GET["fatGoalNum"]));
        mysqli_query($link, "REPLACE INTO settings VALUES ('fatGoal','$fatGoalNum')");
    }

    if(isset($_GET['hourOffsetNum'])) {
        $hourOffsetNum = mysqli_real_escape_string($link, trim($_GET["hourOffsetNum"]));
        mysqli_query($link, "REPLACE INTO settings VALUES ('hourOffset','$hourOffsetNum')");
    }

    $filterBoxState = 0;
    
    if(isset($_GET['filterBoxState']) && trim($_GET["filterBoxState"]) == "on") {
        $filterBoxState = 1;
    }

    mysqli_query($link, "REPLACE INTO settings VALUES ('filterBoxState','$filterBoxState')");

    mysqli_close($link);
    header("Location: ./?t=settings&saved=1");
}
