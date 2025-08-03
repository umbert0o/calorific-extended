<?php
if(isset($_GET['newSavedIngrSubmitted']) && $_GET['newSavedIngrSubmitted'] == "1") {
    $ingrName = mysqli_real_escape_string($link, trim($_GET["addSavedIngrName"]));

    $ingrName = trim($ingrName);
    if(str_ends_with($ingrName, ",")) {
        $ingrName = substr($ingrName, 0, -1);
    }

    $ingrKcalPer100 = mysqli_real_escape_string($link, trim($_GET["addSavedIngrTotalKcal"]));
    $ingrCarbohydratesPer100 = mysqli_real_escape_string($link, trim($_GET["addSavedIngrTotalCarb"]));
    $ingrProteinsPer100 = mysqli_real_escape_string($link, trim($_GET["addSavedIngrTotalProtein"]));
    $ingrFatsPer100 = mysqli_real_escape_string($link, trim($_GET["addSavedIngrTotalFat"]));

    mysqli_query($link, "INSERT INTO ingredients (`name`,`kcalPer100`, `carbohydratesPer100`, `proteinsPer100`, `fatsPer100`) VALUES ('$ingrName','$ingrKcalPer100', '$ingrCarbohydratesPer100', '$ingrProteinsPer100', '$ingrFatsPer100')");
    mysqli_close($link);

    header("Location: ./?t=ingredients&saved=1");
}
