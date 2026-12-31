
<!DOCTYPE html>
<html lang="ja">

<head>
<meta charset="UTF-8">
<title>社員情報入力フォーム</title>
</head>

<body>
<h1>入力内容をご確認ください</h1>
<p>問題がなければ「確定」、修正する場合は「キャンセル」をクリックしてください。</p>
<table border="1">
<tr>
<th>項目</th>
<th>入力内容</th>
</tr>
<tr>
<td>社員名</td>
<td><?php echo $_POST['employee_name']; ?></td>
</tr>
<tr>
<td>年齢</td>
<td><?php echo $_POST['employee_age']; ?></td>
</tr>
<tr>
<td>所属部署</td>
<td><?php echo $_POST['department']; ?></td>
</tr>
</table>
<button id="confirm-btn" onclick="location.href='complete.php';">確定</button>
<button id="cancel-btn" onclick="history.back();">キャンセル</button>
</body>

</html>