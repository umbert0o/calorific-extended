<?php
if(isset($_GET['newMealSubmitted']) && $_GET['newMealSubmitted'] == "1") {
    $mealDescription = mysqli_real_escape_string($link, trim($_GET["addMealDescription"]));

    $mealDescription = trim($mealDescription);
    if(str_ends_with($mealDescription, ",")) {
        $mealDescription = substr($mealDescription, 0, -1);
    }

    $mealTotalProteins = mysqli_real_escape_string($link, trim($_GET["addMealTotalProteins"]));
    $mealTotalCarbohydrates = mysqli_real_escape_string($link, trim($_GET["addMealTotalCarbohydrates"]));
    $mealTotalFats = mysqli_real_escape_string($link, trim($_GET["addMealTotalFats"]));
    $mealTotalKcal = mysqli_real_escape_string($link, trim($_GET["addMealTotalKcal"]));

    $query = "";
    if(isset($_GET['logWhen']) && $_GET['logWhen'] == "custom") {
        $customDate = mysqli_real_escape_string($link, trim($_GET["logCustomDate"]));
        $customTime = mysqli_real_escape_string($link, trim($_GET["logCustomTime"]));

        $query = "INSERT INTO history (`description`, `proteins`, `carbohydrates`, `fats`, `kcal`, `time`)
            VALUES ('$mealDescription', '$mealTotalProteins', '$mealTotalCarbohydrates', '$mealTotalFats', '$mealTotalKcal', '$customDate $customTime')";
    } else {
        $query = "INSERT INTO history (`description`, `proteins`, `carbohydrates`, `fats`, `kcal`, `time`)
            VALUES ('$mealDescription', '$mealTotalProteins', '$mealTotalCarbohydrates', '$mealTotalFats', '$mealTotalKcal', DATE_ADD(NOW(), INTERVAL $hourOffset HOUR))";
    }

    mysqli_query($link, $query);
    mysqli_close($link);

    header("Location: ./?t=log&saved=1");
}
