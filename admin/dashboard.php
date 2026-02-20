<?php
$page_title = "Dashboard";
// Includes session check, HTML head, sidebar, and top bar
require_once 'templates/header.php'; 
?>

<div class="welcome-message">
    <p>This is the central management area for the Emergency Reporting System. Use the menu on the left to navigate through the system's administrative functions.</p>
    <p>From here you can:</p>
    <ul>
        <li>Manage emergency departments</li>
        <li>Manage department users</li>
        <li>Oversee emergency categories</li>
        <li>Monitor incoming reports</li>
        <li>Analyze system data</li>
    </ul>
</div>

<?php
// Closes the HTML document
require_once 'templates/footer.php'; 
?>