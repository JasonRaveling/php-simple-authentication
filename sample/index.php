<?php
/**
 * This is an example page where authentication is required. Php_Simple_Authentication is used at
 * the top of the page. It checks that the user is authenticated. Then you can do whatever else
 * you would like based on whether or not the user is authenticated.
 */

require_once '../config-sample.php';
require_once '../php-simple-authentication.php';

$simple_auth = new Php_Simple_Authentication( $config );

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple HTML Page</title>
</head>
<body>
    <header>
        <h1>PHP Simple Authentication</h1>
    </header>
    <main>
    	<?php

    	// Check if the user is NOT authenticated.
    	if ( empty( $simple_auth->authenticated ) ) {

    		?>
	        <p>You are not authenticated. Try accessing this page with <code>?password=kind-of-good-password</code></p>
	        <?php

	    } else {

	    	?>
	        <p>🎉🎊🎈 You successfully authenticated. Good job!</p>
			<?php

		}
	    ?>
    </main>
</body>
</html>
