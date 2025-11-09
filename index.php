<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exploring WordPress Customization</title>
</head>
<body>

    <h1>Exploring WordPress Customization</h1>

    <p>Austyn Lee</p>
    <p><?php echo date("F j, Y"); ?></p>

    <?php
        // Define variables
        $theme = "Twenty Twenty-Four";   // String
        $plugins = 12;                   // Integer
        $is_customized = true;           // Boolean

        // User-defined function
        function summarizeCustomization($themeName, $pluginCount) {
            return "The theme '$themeName' uses about $pluginCount plugins for customization.";
        }

        // Display function output
        echo "<h2>" . summarizeCustomization($theme, $plugins) . "</h2>";

        // Compare JavaScript and PHP
        echo "<p>While JavaScript runs in the browser to make pages interactive, PHP runs on the server to generate dynamic page content before it reaches the user.</p>";
    ?>

</body>
</html>
