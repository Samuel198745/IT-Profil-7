<?php
// Routing based on page parameter
$page = $_GET["page"] ?? "home";

// Allowed pages
global $allowed_pages;
$allowed_pages = ["home", "interests", "skills"];

switch ($page) {
    case "home":
        require __DIR__ . "/pages/home.php";
        break;
    case "interests":
        require __DIR__ . "/pages/interests.php";
        break;
    case "skills":
        require __DIR__ . "/pages/skills.php";
        break;
    default:
        require __DIR__ . "/pages/not_found.php";
        break;
}
