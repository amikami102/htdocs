<?php
function sort_2way(array $array, bool $order) {
    sort($array, $order);
    if ($order) {
        echo '昇順にソートします';
        sort($array);}
    else {
        echo '降順にソートします';
        rsort($array);}
    foreach ($array as $value) {
            echo "<br>";
            echo $value;}}
$nums = [15, 4, 18, 23, 10 ];
sort_2way($nums, TRUE);
sort_2way($nums, FALSE);
?>