<?php

function formatPrix($centimes){
    $mad = $centimes / 100;
    return $mad;
}
echo formatPrix(8000) . " MAD";