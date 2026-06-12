<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class NoCache_Filter implements FilterInterface {

    public function before(RequestInterface $request, $arguments = NULL) { }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = NULL) {
        header("Cache-Control: no-cache, no-store, must-revalidate"); //HTTP 1.1.
        header("Pragma: no-cache"); //HTTP 1.0.
        header("Expires: 0"); //Proxy
    }



}