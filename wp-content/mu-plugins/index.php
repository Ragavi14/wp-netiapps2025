<?php
/**
 * Plugin Name: Netiapps Post Types
 * Description: Custom post types by Netiapps.
 * Version: 1.0
 * Author: Ragavi
 *
 */

require WPMU_PLUGIN_DIR."/netiapps-post-types/navigation-post-type.php";
require WPMU_PLUGIN_DIR."/netiapps-post-types/homePage-post-type.php";
require WPMU_PLUGIN_DIR."/netiapps-post-types/servicePage-post-type.php";
require WPMU_PLUGIN_DIR."/netiapps-post-types/careerPage-post-type.php";
require WPMU_PLUGIN_DIR."/netiapps-post-types/contact-post-type.php";
require WPMU_PLUGIN_DIR."/netiapps-post-types/services-post-type.php";
require WPMU_PLUGIN_DIR."/netiapps-post-types/careers-post-type.php";




header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PATCH, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Origin, Content-Type, X-Auth-Token');