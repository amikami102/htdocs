<?php
$scores = array(80, 60, 55, 40, 100, 25, 80, 95, 30, 60);
$total = array_sum($scores);
$average = $total/count($scores);
echo "合計{$total}点、平均{$average}点";
?>
