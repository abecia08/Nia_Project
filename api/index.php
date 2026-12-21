<?php

$viewCompiledPath = '/tmp/views';

if (!is_dir($viewCompiledPath)) {
    mkdir($viewCompiledPath, 0777, true);
}

putenv("VIEW_COMPILED_PATH={$viewCompiledPath}");
$_ENV['VIEW_COMPILED_PATH'] = $viewCompiledPath;
$_SERVER['VIEW_COMPILED_PATH'] = $viewCompiledPath;

require dirname(__DIR__).'/public/index.php';
