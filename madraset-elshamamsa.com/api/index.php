<?php
// index.php
header("Content-Type: application/json");

$request_method = $_SERVER["REQUEST_METHOD"];
$request_uri_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$request_uri = explode("/", trim($request_uri_path, "/"));
$endpoint = $request_uri[2] ?? '';

switch ($endpoint) {
    case 'users':
        require 'endpoints/user.php';
        break;
    case 'announcements':
        require 'endpoints/announcement.php';
        break;
    case 'new-articles':
        require 'endpoints/new-articles.php';
        break;
    case 'latest-pages':
        require 'endpoints/latest-pages.php';
        break;
    case 'search-titles':
        require 'endpoints/search-titles.php';
        break;
    case 'post-of-the-day':
        require 'endpoints/post-of-the-day.php';
        break;
    case 'forgot-password':
        require 'auth/forgot-password.php';
        break;
    case 'reset-password':
        require 'auth/reset-password.php';
        break;
    case 'stats':
        require 'endpoints/stats.php';
        break;
    case 'ta2amol-dynamic':
        require 'endpoints/ta2amol-dynamic.php';
        break;
    case 'elearning':
        $elearning_endpoint = $request_uri[3] ?? '';
        require 'endpoints/elearning/router.php';
        break;
    case 'content':
        $content_endpoint = $request_uri[3] ?? '';
        require __DIR__ . '/endpoints/content/router.php';
        break;
    // Add other cases for different endpoints
    default:
        echo json_encode(["url" => $endpoint, "message" => "Invalid endpoint"]);
        break;
}
