<?php

namespace App\Controllers;

use App\Models\user_Model;

/**
 * Controlled that manages the sign-up operations. The user must introduce a valid email and password and other elements
 * registered. The view checks if the information is valid. If so a new user will be registered on the database and if
 * not the pertinent errors will be shown.
 */
class sign_up_Controller extends BaseController {
    /**
     * Method that displays the sign-up page.
     *
     * Method that loads the form helper to facilitate operations and renders the sign_up_View to the user.
     *
     * @return string
     */
    public function sign_up() {
        helper(['form']);
        return view('sign_up_View');
    }

    /**
     * Method that processes the sign-in form submission.
     *
     * This method manages the sign-up process. It sets up custom validation rules and error messages for the fields
     * that appear on the form. If the validation fails the page is reloaded with the pertinent errors. If the
     * validation is correct the password will be hashed, the email sanitized, the timestamps prepared, the data will be
     * saved on the database and the sign-in page will be loaded.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function process_sign_up() {
        helper(['form', 'url']);
        $userModel = new user_Model();

        //We define some validation rules for the elements present in sign-in form.
        $rules = [
            'email'                => 'required|valid_email|regex_match[/^[a-zA-Z0-9._]+@/]|check_email_domain|is_unique[users.email]',
            'password'             => 'required|min_length[8]|check_password_requirements',
            'password_Repeated'    => 'required|matches[password]',
            'money'                => 'check_money_limits|check_money_number',
        ];

        //We define some custom error messages for the elements present in sign-in form.
        $errors = [
            'email' => [
                'required'    => 'The Email field is required.',
                'valid_email' => 'The email address is not valid.',
                'regex_match' => 'The email address is not valid.',
                'check_email_domain' => 'Only emails from the domain @students.salle.url.edu, @ext.salle.url.edu or @salle.url.edu are accepted.',
                'is_unique' => 'The email address is already registered.',
            ],
            'password' => [
                'required'   => 'The Password field is required.',
                'min_length' => 'The password must contain at least 8 characters.',
                'check_password_requirements' => 'The password must contain both upper and lower case letters and numbers.',
            ],
            'password_Repeated' => [
                'required'   => 'The Password Repeated field is required.',
                'matches' => 'Passwords do not match.',
            ],
            'money' => [
                'check_money_limits' => 'Sorry, the amount of money is either below or above the limits.',
                'check_money_number' => 'Sorry, the money field must be a number.',
            ]
        ];

        //If there aren't validation errors the data is treated and saved on the database.
        if ($this->validate($rules, $errors)) {
            $hashedPassword = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);

            //Data of the user, money is set to 0 if there is no introduced value. User cannot enter cents. the minimum quantity is 1€.
            $userData = [
                'email' => filter_var($this->request->getPost('email'), FILTER_SANITIZE_EMAIL),
                'password' => $hashedPassword,
                'money' => (int)$this->request->getPost('money'),
                'createdAt' => date('Y-m-d H:i:s'),
                'updatedAt' => date('Y-m-d H:i:s')
            ];

            $userModel->save($userData);

            return redirect()->to('/sign-in')->with('success', 'Registration successful!');

        //If there are errors the form will be reloaded with pertinent errors.
        } else {
            return view('sign_up_View');
        }
    }
}


