<?php
// Run with php tests/nas-import-acl-test.php. No database or web server required.

$root = dirname(__DIR__);

function read_page_source($root, $relativePath) {
    $path = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
    $source = file_get_contents($path);
    if ($source === false) {
        throw new RuntimeException("Unable to read $relativePath");
    }
    return $source;
}

function page_permission_override($source, $relativePath) {
    $pattern = '/\\$operator_perm_file\\s*=\\s*([\'\"])([^\'\"]+)\\1\\s*;/';
    if (preg_match($pattern, $source, $matches) !== 1) {
        throw new RuntimeException("Unable to find operator permission override in $relativePath");
    }
    return $matches[2];
}

$importPage = 'app/operators/mng-rad-nas-import.php';
$exportPage = 'app/operators/mng-rad-nas-export.php';

$importPermission = page_permission_override(read_page_source($root, $importPage), $importPage);
$exportPermission = page_permission_override(read_page_source($root, $exportPage), $exportPage);

if ($importPermission !== 'mng_rad_nas_new') {
    throw new RuntimeException('NAS import must require NAS creation permission');
}

if ($exportPermission !== 'mng_rad_nas_list') {
    throw new RuntimeException('NAS export must remain available with NAS list permission');
}

echo "NAS import/export ACL bindings verified\n";
