<?php
$q = isset($_GET['q']) ? $_GET['q'] : '';
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Vulnerable Search (No DB)</title></head>
<body>
<h1>Vulnerable Search Demo (No DB)</h1>
<form method="get">
  <input name="q" value="<?php echo htmlspecialchars($q); ?>">
  <button>Search</button>
</form>
<?php
if ($q) {
    echo "<p>Searching for: <strong>" . htmlspecialchars($q) . "</strong></p>";
    if (preg_match('/union\s+select/i', $q)) {
        echo "<p style='color:red'>Potential SQL Injection payload received</p>";
    } else {
        echo "<p>No payload detected by app (app is intentionally naive)</p>";
    }
}
?>
</body>
</html>
