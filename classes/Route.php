<?php
class Route {

    // Initialize an empty array of valid routes
    public static $validRoutes = array();

    // Function to set the routes
    public static function set($route, $function) {

        // Set the valid routes array to the $route variable
        self::$validRoutes[] = $route;

        // If the url the user is on is part of the routing,
        // run the function related to that route
        if ($_GET['url'] == $route) {
            $function->__invoke();
        }

        // // Run the code in the $function variable
        // $function->__invoke();
    }
}
?>