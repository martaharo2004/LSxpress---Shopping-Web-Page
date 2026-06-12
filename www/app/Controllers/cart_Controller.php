<?php

namespace App\Controllers;

use CodeIgniter\Controller;

use App\Models\user_Model;
use App\Models\product_Model;
use App\Models\cart_Item_Model;

/**
 * Controller that manages the user's shopping cart and the view related to carts. Some of these operations are adding
 * products to the cart, removing products, paying and empty the cart or adding money to the user's account.
 */
class cart_Controller extends Controller {

    /**
     * Function that allows to retrieve the user from the current session. By the email uses the User_Model to find the
     * record of the corresponding user in the DB.
     *
     * @param $session
     * @return array|object|null
     */
    private function getUserSession($session) {
        $email = $session->get('email');
        $userModel = new user_Model();
        return $userModel->where('email', $email)->first();
    }

    /**
     * Method that fetches the data of a specific product from the API. It makes an HTTP GET request using a provided
     * product ID. The method also decodes the JSON response and returns it or an error indication.
     *
     * @param $productId
     * @return false|mixed
     */
    private function fetchFromAPI($productId) {
        //The cURL request is created and also the API endpoint URL.
        $client = \Config\Services::curlrequest();
        $endpoint = 'https://dummyjson.com/products/' . $productId;

        //We sent the API a request by using GET.
        try {
            $response = $client->request('GET', $endpoint);
            $apiData = json_decode($response->getBody(), true);
            return $apiData;
        //False is returned if something happened.
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * The method prepared a product instance from the data taken from the API. If the product did not exist on the DB
     * is added and its ID retrieved. If the product did exist its ID is retrieved. It's important to remark than the ID
     * retrieved is the one of the product on the DB
     *
     * @param $apiData
     * @return mixed
     * @throws \ReflectionException
     */
    private function get_create_ProductDB($apiData) {
        //Array where the data of the product will be saved from the API.
        $productData = [
            'name'        => $apiData['title'] ?? 'N/A',
            'description' => $apiData['description'] ?? 'N/A',
            'brand'       => $apiData['brand'] ?? 'N/A',
            'category'    => $apiData['category'] ?? 'N/A',
            'image'       => $apiData['thumbnail'] ?? 'N/A',
            'price'       => $apiData['price']  ?? '0.0',
        ];
        $product_Model = new product_Model();

        //We check if the product we retrieved from the API existed previously on the database.
        $existingProduct = $product_Model->where('name', $apiData['title'])->first();

        //If the product existed previously, we retrieve its ID from the database.
        if ($existingProduct) {
             return $existingProduct['id'];

            //If the product did not exist previously it is added to the database and their ID there is retrieved
        } else {
            $product_Model->save($productData);
            return $product_Model->insertID();
        }
    }

    /**
     * The shopping cart of the user is updated. The method checks if the user had the product on their cart. If so it
     * is incremented by one, otherwise it is added with default quantity of one.
     *
     * @param $userId
     * @param $productID_Db
     * @return void
     * @throws \ReflectionException
     */
    private function updateCartData($currentUserId, $productID_Db) {
        //The cart model is loaded, and we check if the product the user wants to add is already registered there.
        $cartItemModel = new cart_Item_Model();
        $existing_CartItem = $cartItemModel->where(['user_id' => $currentUserId, 'product_id' => $productID_Db])->first();

        //If a relation existed previously between the user and the product the quantity on the cart instance will be incremented by 1.
        if ($existing_CartItem) {
            $existing_CartItem['quantity'] += 1;
            $cartItemModel->save($existing_CartItem);

            //If there was not a relation between a product and user a new cart instance on the database with default quantity 1.
        } else {
            $new_CartItem = [
                'user_id'    => $currentUserId,
                'product_id' => $productID_Db,
                'quantity'   => 1,
            ];
            $cartItemModel->save($new_CartItem);
        }
    }

    /**
     * Method that deletes a product from the cart of a certain user. In case the product is not in other users cart it
     * is removed from the DB.
     *
     * @param $cartItemModel
     * @param $productIdDelete
     * @param $currentUserId
     * @return void
     */
    private function deleteOperation($cartItemModel, $productIdDelete, $currentUserId) {
        //We check if other users have the product on their cart.
        $otherCartItem = $cartItemModel
            ->where('product_id', $productIdDelete)
            ->where('user_id !=', $currentUserId)
            ->first();

        //If no other user has the product on their cart it is removed from the DB.
        if (!$otherCartItem) {
            $productModel = new product_Model();
            $productModel->delete($productIdDelete);
        }

        //Remove a certain item from the cart.
        $cartItemModel->where(['user_id' => $currentUserId, 'product_id' => $productIdDelete])->delete();
    }

    /**
     * Method that gets the items that has the current user logged on their cart.
     *
     * @param $currentUserId
     * @return array
     */
    private function getCurrentUserItems($currentUserId) {
        $db = \Config\Database::connect();
        $builderQuery = $db->table('cart_items');
        $builderQuery->select('cart_items.*, products.price');
        $builderQuery->join('products', 'products.id = cart_items.product_id');
        $builderQuery->where('cart_items.user_id', $currentUserId);
        $cartItemsQuery = $builderQuery->get();
        return $cartItemsQuery->getResultArray();
    }

    /**
     * Method that calculates the total price of the cart based on the products the user has there.
     *
     * @param $userCartItems
     * @return float|int
     */
    private function calculateTotal($userCartItems) {
        $total = 0;
        foreach ($userCartItems as $userItem) {
            $total += $userItem['price'] * $userItem['quantity'];
        }
        return $total;
    }

    /**
     * Function that reduces the funds that the user has on the database based on the cart total.
     *
     * @param $currentUserId
     * @param $currentUserFunds
     * @param $totalCost
     * @return void
     * @throws \ReflectionException
     */
    private function deductFunds($currentUserId, $currentUserFunds, $totalCost) {
        $newMoney = $currentUserFunds - $totalCost;
        $userModel = new User_Model();
        $userModel->update($currentUserId, ['money' => $newMoney]);
    }

    private function deleteCheckout($userId, $productId) {
        $cartItemModel = new cart_Item_Model();
        //We check if other users have the product on their cart.
        $otherCartItem = $cartItemModel
            ->where('product_id', $productId)
            ->where('user_id !=', $userId)
            ->first();

        //The product is removed completely if no one has it on their cart.
        if (!$otherCartItem) {
            $productModel = new product_Model();
            $productModel->delete($productId);
        }
    }
    /**
     * Method that displays the cart view with the items the user has on their cart. The method retrieves the
     * information of the current user including the money they have.
     *
     * It queries for the products that the user has on their cart joining cart_items and products to retrieve each
     * product's data and finally calculates the total price of the cart.
     *
     * If the cart is empty a message and image will be rendered to show the fact.
     *
     * Finally, the data will be rendered on the cart view.
     * @return void
     */
    public function index() {
        //the current session is retrieved and cart created.
        $session = session();
        $cartData = [];

        //The records of the user will be made using their email.
        $user = $this->getUserSession($session);

        //The default money will be set to 0.
        $cartData['money'] = $user['money'] ?? 0;
        $userId = $user['id'];

        //Query on the database to retrieve the products that the user has on their cart.
        $db = \Config\Database::connect();
        $queryProducts = $db->table('cart_items');
        $queryProducts->select('cart_items.*, products.name, products.price, products.image');
        $queryProducts->join('products', 'products.id = cart_items.product_id');
        $queryProducts->where('cart_items.user_id', $userId);
        $query = $queryProducts->get();
        $userCartItems = $query->getResultArray();

        //If the user has products on their cart these will be shown to them.
        if (!empty($userCartItems)) {
            $cartData['cart_items'] = $userCartItems;

            //Total default is 0, if there are products is the sum of each price multiplied by its product quantity.
            $total = 0;
            foreach ($userCartItems as $cartItem) {
                $total += $cartItem['price'] * $cartItem['quantity'];
            }
            $cartData['total'] = $total;

        //When the user's cart is empty an image and text will appear to indicate it.
        } else {
            $cartData['empty_cart_image'] = base_url('Assets/eto_tatsu_fukubukuro.png');
            $cartData['cart_items'] = [];
            $cartData['total'] = 0;
        }

        //The cart view is rendered with the according information.
        echo view('cart_View', $cartData);
    }


    /**
     * Function that allows the user to add funds to their account. The new added funds must be between 0 and 2000 like
     * in sign up form. Also, this amount must be numeric. The amount will be updated on the database and the view will
     * be rendered at the end with the new amount. Also, there will be flash messages in case there is an error or
     * success while adding money.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @throws \ReflectionException
     */
    public function addFunds() {

        //The session is started.
        $session = session();

        //The user model is loaded and the user email will be used to modify its data.
        $email = $session->get('email');
        $userModel = new user_Model();
        $user = $userModel->where('email', $email)->first();

        //The amount of money to add is retrieved.
        $amount_Money = $this->request->getPost('amount');

        //The amount introduced by the user is checked, if it is a numeric value and above 0 and less than 2000.
        if (!is_numeric($amount_Money) || $amount_Money <= 0 || $amount_Money > 2000) {
            $session->setFlashdata('error', 'Invalid amount of money. Please, try again with a valid value.');
            return redirect()->back();
        }

        //The new quantity of money is calculated adding the new funds.
        $new_Money = $user['money'] + $amount_Money;

        //The user's money is updated into the database.
        $userModel->update($user['id'], ['money' => $new_Money]);

        //A message is added showing the success and redirected to the cart.
        $session->setFlashdata('success', 'Funds added successfully! New quantity: $' . $new_Money);
        return redirect()->to('/cart');
    }

    /**
     * Function that allows the user to add a product to the cart. It is related with search view. However, its
     * functionality is related to the cart so its on this controller. It retrieves a product's ID from the search view
     * and searches it on the API for securing its information. If the product existed previously on the DB it is only
     * added to the cart but if not it is also added to the DB. Taking the product ID to relate it with the user and
     * check the quantity.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @throws \ReflectionException
     */
    public function addToCart() {
        //Session is started.
        $session = session();

        //The user's email is retrieved to use it with the database.
        $user = $this->getUserSession($session);

        //If the user is not found it will be redirected to sign in page.
        if (!$user) {
            $session->setFlashdata('error', 'User not found. Please log in again.');
            return redirect()->to(site_url('/sign-in'));
        }
        $userId = $user['id'];

        //The ID from the product the user wants to add is retrieved from search page.
        $productId = $this->request->getPost('product_id');
        if (!$productId) {
            $session->setFlashdata('error', 'No product specified.');
            return redirect()->back();
        }

        //The product information will be retrieved from the API for more security with the data.
        $apiData = $this->fetchFromAPI($productId);
        //If there was an error retrieving a product from the API a flash message will be triggered.
        if (!$apiData) {
            $session->setFlashdata('error', 'There was a problem retrieving the product details.');
            return redirect()->back();
        }

        //A new product will be crated or its ID from the DB will be taken.
        $productID_Db = $this->get_create_ProductDB($apiData);
        //If there was some error retrieving the ID of the product on the database a flash message will be triggered.
        if (!$productID_Db) {
            $session->setFlashdata('error', 'Some error happened while trying to add the product.');
            return redirect()->back();
        }

        //The product is added to the cart or incremented their quantity.
        $this->updateCartData($userId, $productID_Db);

        //Success message if the product was added successfully and redirection to search page.
        $session->setFlashdata('success', 'Product added to cart.');
        return redirect()->back();
    }

    /**
     * Method that controls the user checkout of the cart. In case the product is on another user's cart it is removed
     * from the current user's cart and if not it is removed completely from the DB. The method also checks if the user
     * has sufficient money into their account
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function checkout() {

        $session = session();

        //The user is retrieved from current session.
        $email = $session->get('email');
        $userModel = new User_Model();
        $user = $userModel->where('email', $email)->first();
        if (!$user) {
            $session->setFlashdata('error', 'User not found.');
            return redirect()->to('/sign-in');
        }

        $userId = $user['id'];

        //The current user's cart is get. In case it is empty it cannot be emptied so an error is triggered.
        $cartItems = $this->getCurrentUserItems($userId);
        if (empty($cartItems)) {
            $session->setFlashdata('error', 'Your cart is empty.');
            return redirect()->back();
        }

        //The total cost of the cart is calculated.
        $total = $this->calculateTotal($cartItems);

        //We check if the user has enough money.
        if ($user['money'] < $total) {
            $session->setFlashdata('error', 'Insufficient funds.');
            return redirect()->back();
        }

        // Deduct the total cost from the user's account.
        $this->deductFunds($userId, $user['money'], $total);

        $cartItemModel = new cart_Item_Model();
        //We will delete each product from the users cart.
        foreach ($cartItems as $item) {
            $this->deleteCheckout($userId, $item['product_id']);
        }

        // Finally, empty the user's cart from the database
        $cartItemModel->where('user_id', $userId)->delete();

        //A success message shows that the user's cart is empty.
        $session->setFlashdata('success', 'Purchase completed successfully.');
        return redirect()->to('/cart');
    }

    /**
     * Method that removes a certain product from the cart. It checks if is only on that cart to remove it completely
     * from the DB. If the product is on more carts only the instance of the user signed in will be removed.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function takeItem() {

        $session = session();

        //The current user is retrieved using a method.
        $user = $this->getUserSession($session);
        if (!$user) {
            $session->setFlashdata('error', 'User not found.');
            return redirect()->to('/sign-in');
        }
        $userId = $user['id'];

        //The product's ID is retrieved from POST.
        $productIdDelete = $this->request->getPost('product_id');
        if (!$productIdDelete) {
            $session->setFlashdata('error', 'No product specified.');
            return redirect()->to('/cart');
        }

        $cartItemModel = new cart_Item_Model();
        //We check if the product is really on the user's cart.
        $cartItem = $cartItemModel->where(['user_id' => $userId, 'product_id' => $productIdDelete])->first();
        if (!$cartItem) {
            $session->setFlashdata('error', 'Item not found in your cart.');
            return redirect()->to('/cart');
        }

        $this->deleteOperation($cartItemModel, $productIdDelete, $userId);

        //A flash message will be triggered informing that the produc was taken successfully.
        $session->setFlashdata('success', 'Item taken successfully.');
        return redirect()->to('/cart');
    }

}