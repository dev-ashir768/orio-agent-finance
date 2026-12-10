<?php
/**
 * Orio Finance PHP Initialization File
 *
 * This file initializes the Orio Finance PHP environment
 */

// Define constants
define('ORIO_VERSION', '1.0.0');
define('ORIO_ROOT', __DIR__);

// Include necessary files
require_once ORIO_ROOT . '/vendor/autoload.php';

// Set up error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Initialize any required services
// Add your initialization code here

echo "Orio Finance PHP environment initialized successfully.\n";
?>