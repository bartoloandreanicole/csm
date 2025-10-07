<?php
session_start();

echo "<h2>Session Debug Information</h2>";
echo "<h3>Current Session Variables:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<h3>Session Status:</h3>";
echo "Session ID: " . session_id() . "<br>";
echo "Session Status: " . session_status() . "<br>";

if (isset($_SESSION['user_id'])) {
    echo "<p style='color: green;'>✅ user_id session variable is set: " . $_SESSION['user_id'] . "</p>";
} else {
    echo "<p style='color: red;'>❌ user_id session variable is NOT set</p>";
}

if (isset($_SESSION['logged_in'])) {
    echo "<p style='color: green;'>✅ logged_in session variable is set: " . ($_SESSION['logged_in'] ? 'true' : 'false') . "</p>";
} else {
    echo "<p style='color: red;'>❌ logged_in session variable is NOT set</p>";
}

echo "<br><a href='../admin_dashboard.php'>Go to Dashboard</a><br>";
echo "<a href='logout.php'>Logout</a>";
?>
