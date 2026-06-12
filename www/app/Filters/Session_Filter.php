<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

/**
 * Custom filter that implements the FilterInterface. It ensures that only authenticated users can access the designated
 * parts of the website.
 */
class Session_Filter implements FilterInterface {

/**
 * Method executed before a controller action.
 *
 * Checks if the user is signed up by checking if there is an email value. If not, the user returns to sign in with a
 * custom flash message depending on the action triggered.
 *
 * @param RequestInterface $request
 * @param $arguments
 * @return \CodeIgniter\HTTP\RedirectResponse|RequestInterface|ResponseInterface|string|void|null
 */
public function before(RequestInterface $request, $arguments = null) {

    //The current session is retrieved.
    $new_session = session();

    //If the user is not signed it a custom flash message will be triggered and redirected to sign_in_View.
    if (!$new_session->has('email')) {
        $my_flash_message = (isset($arguments[0]) && !empty($arguments[0])) ? $arguments[0] : 'Please, sign in to access full content of the website';
        $new_session->setFlashData('error', $my_flash_message);
        return redirect()->to('/sign-in');
    }
}

/**
 * Method that is executed after the controller action. It is needed for the FilterInterface. For this specific filter
 * there are no changes made.
 *
 * @param RequestInterface $request
 * @param ResponseInterface $response
 * @param $arguments
 * @return void
 */
public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) { }

}