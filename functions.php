<?php

function getHouses($count) {
    $houses = [];

    for ($i = 1; $i <= $count; $i++) {
        $houses[] = "House " . $i;
    }

    return $houses;
}