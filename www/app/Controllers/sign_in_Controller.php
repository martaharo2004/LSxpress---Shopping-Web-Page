<?php

namespace App\Controllers;

use App\Models\user_Model;

/**
 * Controller that manages the sign-in actions. It renders the view, checks the information introduced by the user if it
 * contains any errors or is not a created user. The page renders the pertinent errors or initializes the session
 * depending on the information entered by the user. Also manages the logout operation.
 */
class sign_in_Controller extends BaseController {

    /**
     * Method that displays the sign-in page.
     *
     * Method that loads the form helper to facilitate operations and renders the sign_in_View to the user.
     *
     * @return string
     */
    public function sign_in() {
        helper(['form']);
        return view('sign_in_View');
    }

    /**
     * Method that processes the sign-in form submission.
     *
     * This method manages the sign-in process. If there is any error on the data introduced by the user the method will
     * activate an error and return it to the view. Also compares the data introduced with the one on the database to
     * check if the user is correct and to initialize a session if the information on the form is correct.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function process_sign_in() {
        helper(['form', 'url']);
        $userModel = new user_Model();

        //We define some validation rules for the elements present in sign-in form.
        $rules = [
            'email'       => 'required|valid_email|regex_match[/^[a-zA-Z0-9._]+@/]|check_email_domain|check_user',
            'password'    => 'required|min_length[8]|check_password_requirements|check_password[email]',
        ];

        //We define some custom error messages for the elements present in sign-in form.
        $errors = [
            'email' => [
                'required'    => 'The Email field is required.',
                'valid_email' => 'The email address is not valid.',
                'regex_match' => 'The email address is not valid.',
                'check_email_domain' => 'Only emails from the domain @students.salle.url.edu, @ext.salle.url.edu or @salle.url.edu are accepted.',
                'check_user' => 'User with this email address does not exist.',
            ],
            'password' => [
                'required'   => 'The Password field is required.',
                'min_length' => 'The password must contain at least 8 characters.',
                'check_password_requirements' => 'The password must contain both upper and lower case letters and numbers.',
                'check_password' => 'Your email and/or password are incorrect.',
            ]
        ];

        //If there aren't errors the session for the user is initialized and redirected to homepage.
        if ($this->validate($rules, $errors)) {
            //Retrieve the email and search it on the database, compare if the password is the one associated on the database.
            $user = $userModel->where('email', $this->request->getPost('email'))->first();
            $this->setUserSession($user);
            return redirect()->to('/');

        //If there are errors the form is reloaded with them.
        } else {
            return view('sign_in_View', [
                'validation' => $this->validator,
                'email' => $this->request->getPost('email'),
                'password' => $this->request->getPost('password')
            ]);
        }
    }

    /**
     * Method to authenticate the user's session.
     *
     * This method will be called to initialize the session for the user if the data introduced in sign-in form is
     * correct. Storing details of the user like id and email and indication that it is logged in.
     *
     * @param $user
     * @return void
     */
    private function setUserSession($user) {
        //Data of the user that will be stored in session.
        $data = [
            'id' => $user['id'],
            'email' => $user['email'],
            'isLoggedIn' => true
        ];

        //The session is set with the user's session.
        session()->set($data);
    }

    /**
     * Method that logs out the user from the webpage.
     *
     * The method terminates the session activated, destroying all data stored on it and redirected to sign-in.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function logout() {
        //The session is destroyed.
        session()->destroy();

        //The user is redirected to sign-in page.
        return redirect()->to(site_url('/sign-in'));
    }

}


