<?php
function removeBom($dir) {
    $ite = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach($ite as $file) {
        if(pathinfo($file->getPathname(), PATHINFO_EXTENSION) == 'php') {
            $c = file_get_contents($file->getPathname());
            if(strpos($c, pack('CCC',0xef,0xbb,0xbf)) === 0) {
                file_put_contents($file->getPathname(), substr($c, 3));
            }
        }
    }
}
removeBom('app');
removeBom('tests');
