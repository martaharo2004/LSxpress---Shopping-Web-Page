<?php

namespace App\Controllers;

use CodeIgniter\Controller;

/**
 * Controller that manages the search view and its actions by showing the products the user is querying by the category
 * or searchbar selection. Also allows the user to access the cart view or add a product to their cart.
 */
class search_Controller extends Controller {

    /**
     * Method that processes the search and category queries introduced by the user and makes calls to the DummyJSON API
     * for products that match those queries. This method can process the query via POST or GET, builds endpoints,
     * fetches data and shows the view.
     *
     * @return void
     */
    public function index() {
        //Get the current session.
        $session = session();

        //The arrays to store the search results and query parameters are initialized.
        $searched_Data = [];
        $query_Parameters = [];

        //A cURL client instance is created using CodeIgniter service.
        $client         = \Config\Services::curlrequest();

        //The search query ann category are retrieved using GET or POST request.
        $queryOn_Search = $this->request->getGet('q') ?? $this->request->getPost('q');
        $category       = $this->request->getGet('category') ?? $this->request->getPost('category');

        //Default endpoint for all products.
        $API_endpoint       = 'https://dummyjson.com/products';



        //If the search query is not empty the API endpoint is updated to ask information based on the query.
        if (!empty($queryOn_Search)) {
            $API_endpoint = 'https://dummyjson.com/products/search';
            $query_Parameters['q'] = $queryOn_Search;

        //The API endpoint is updated if there is a category provided by the user.
        } elseif (!empty($category) && strtolower($category) !== 'all') {
            $API_endpoint = "https://dummyjson.com/products/category/$category";

        //If there are no queries or inputs from the user 20 generic products will be shown.
        } else {
            $query_Parameters['limit'] = 20;
        }

        //We make a GET request to the API with the parameters indicated by the user.
        try {
            $response = $client->request('GET', $API_endpoint, ['query' => $query_Parameters]);
            $API_Result = json_decode($response->getBody(), true);
            $searched_Data['products'] = $API_Result['products'] ?? [];


        //If an exception happens products array will be set to empty.
        } catch (\Exception $e) {
            $searched_Data['products'] = [];
            log_message('error', 'API Error occurred.');
        }

        //The data is stored in arrays to use it on the search view.
        $searched_Data['searchQuery'] = $queryOn_Search;
        $searched_Data['actual_Category'] = $category;

        //The search_View is loaded with the data from the API.
        echo view('search_View', $searched_Data);

    }


}