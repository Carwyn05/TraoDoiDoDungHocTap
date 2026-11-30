<?php
session_start();

require_once '../app/config/config.php';
require_once '../app/core/helpers.php';
require_once '../app/core/Database.php';
require_once '../app/core/Logger.php';
require_once '../app/core/Controller.php';
require_once '../app/core/Model.php';
require_once '../app/core/App.php';

$app = new App();