<?php

namespace App\Controllers;

use CodeIgniter\Controller;

/**
 * Controller that manages the homepage view. It is responsible for rendering the homepage view. It checks if the user
 * is signed in verifying session data, the controller sets a welcome message, UI elements and image based on if the
 * user is signed in.
 */
class homepage_Controller extends Controller {

    /**
     * Method that retrieves session data to determine if the user issigned in.
     * The view will be rendered depending on the status of the user:
     * - Signed-in: Personalized message, specific UI buttons and image.
     * - Not Signed-in: Generic message, alternative UI buttons and image.
     *
     * @return void
     */
    public function index() {

        //The data of the session is retrieved.
        $session = session();

        //An array that will store the variables of the view.
        $homepage_data = [];

        //If the user is signed in the following content will be rendered on the view, it is personalized.
        if ($session->has('email')) {
            $email                   = $session->get('email');
            $username                = strstr($email, '@', true);
            $homepage_data['welcome_message'] = "Welcome {$username}! Let's start shopping.";
            $homepage_data['home_Buttons']    = 'user_signedIn';
            $homepage_data['image_dragon']    = base_url('Assets/eto_tatsu_kamifubuki.png');

        //If the user is not signed in the following content will be rendered on the view.
        } else {
            $homepage_data['welcome_message'] = "Welcome to LSxpress! Please consider logging in or registering to get the best experience.";
            $homepage_data['home_Buttons']    = 'user_notSignedIn';
            $homepage_data['image_dragon']    = base_url('Assets/eto_tatsu_banzai.png');
        }

        //The homepage view is loaded, extends from base.
        echo view('home_View', $homepage_data);
    }


}
