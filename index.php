<?php

use GS\Lib\Bootstrap\Core;

const PACKAGE_DIR = __DIR__;
const STORAGE_DIR = PACKAGE_DIR . DIRECTORY_SEPARATOR . 'storage';
const LOCAL_WSDL_DIR = STORAGE_DIR . DIRECTORY_SEPARATOR . 'temp' . DIRECTORY_SEPARATOR . 'wsdl.xml';

require __DIR__ . '/vendor/autoload.php';

Core::init();