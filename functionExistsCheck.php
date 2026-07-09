<?php
// Function existence check

function welcomeStudent() {
    echo "Welcome Student!";
}

if (function_exists("welcomeStudent")) {
    welcomeStudent();
} else {
    echo "Function does not exist.";
}
?>