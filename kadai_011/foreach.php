<?php
$produce = ['名前' => '玉ねぎ', '値段' => 200, '産地' => '北海道'];
foreach ($produce as $key => $value) {
    echo "{$key}：{$value}";
    echo '<br>';
}
?>