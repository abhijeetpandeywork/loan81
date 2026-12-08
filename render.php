<?php
require_once __DIR__ . '/api/page_renderer.php';
$page = $_GET['page'] ?? 'index';
render_loan81_page($page);
