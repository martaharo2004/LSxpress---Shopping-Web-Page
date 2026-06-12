<!--Extending from 'base' layout file. For avoid repeating common elements trough pages-->
<?= $this->extend('base') ?>

<!--CSS file that is applied to this view exclusively-->
<?= $this->section('css') ?>
<link rel="stylesheet" href="/CSS/search_styles.css">
<link rel="stylesheet" href="/CSS/empty_styles.css">
<?= $this->endSection() ?>

<!--Main content of the page that is exclusive for this view-->
<?= $this->section('content') ?>

<!--Container with the searching fields of the page-->
<div class="searching-container">
    <!--Search bar to introduce the elements to ask for-->
    <form method="GET" class="search-form" action="<?= site_url('/search') ?>">
        <input type="search" name="q" class="search-bar" placeholder="Search for products..." aria-label="Search" value="<?= esc($QueryOn_Search ?? '') ?>"
        <input type="hidden" name="category" value="all">
    </form>

    <!--Dropdown to search some specific product categories-->
    <div class="dropdown">
        <!--Button that extends or not the list of categories-->
        <button class="dropbtn" onclick="toggleDropdown()">Categories <span class="arrow">▼</span></button>
        <div class="dropdown-content" id="myDropdown">
            <div class="dropdown-header">Categories</div>
            <a href="<?= site_url('/search?category=all') ?>" class="<?= (isset($actual_Category) && strtolower($actual_Category) === 'all') || !$actual_Category ? 'active' : '' ?>">All</a>
            <a href="<?= site_url('/search?category=home-decoration') ?>" class="<?= (isset($actual_Category) && strtolower($actual_Category) === 'home-decoration') ? 'active' : '' ?>">Home-decoration</a>
            <a href="<?= site_url('/search?category=groceries') ?>" class="<?= (isset($actual_Category) && strtolower($actual_Category) === 'groceries') ? 'active' : '' ?>">Groceries</a>
            <a href="<?= site_url('/search?category=laptops') ?>" class="<?= (isset($actual_Category) && strtolower($actual_Category) === 'laptops') ? 'active' : '' ?>">Laptops</a>
            <a href="<?= site_url('/search?category=smartphones') ?>" class="<?= (isset($actual_Category) && strtolower($actual_Category) === 'smartphones') ? 'active' : '' ?>">Smartphones</a>
            <a href="<?= site_url('/search?category=sports-accessories') ?>" class="<?= (isset($actual_Category) && strtolower($actual_Category) === 'sports-accessories') ? 'active' : '' ?>">Sports-accessories</a>
        </div>
    </div>

    <!--Button that redirects to the cart page-->
    <button onclick="window.location.href='<?= site_url('/cart') ?>'" class="cart-button" aria-label="Shopping Cart">
        <img src="<?= base_url("Assets/cart-shopping-solid2.png") ?>" alt="Cart Icon" class="cart-icon" />
    </button>
</div>

<!--List that will show all the products queried by the user, changing with different searches-->
<div class="product-list" style="margin-top: 10em;">

    <!--If there are products found on the search a list of them will be shown-->
    <?php if (!empty($products)) : ?>

        <!--For each product a new card will be created to show its information-->
        <?php foreach ($products as $product) : ?>

            <!--Container with all the information that references a certain instance of product-->
            <div class="product-card">

                <!--The product's image is shown, separated from text for better visibility-->
                <?php if (!empty($product['thumbnail'])): ?>
                    <img src="<?= esc($product['thumbnail']) ?>" alt="<?= esc($product['title']) ?>" class="product-image">
                <?php endif; ?>

                <!--Container with all the text information of the product-->
                <div class="product-content">

                    <!--Product's name is shown to the user-->
                    <div class="product-name"><?= esc($product['title']) ?></div>

                    <!--Product's brand and category are shown to the user-->
                    <div class="product-meta">
                        Brand: <?= isset($product['brand']) ? esc($product['brand']) : 'N/A' ?> |
                        Category: <?= isset($product['category']) ? esc($product['category']) : 'N/A' ?>
                    </div>

                    <!--The product's description is shown-->
                    <div class="product-description">
                        <?= esc($product['description']) ?>
                    </div>

                    <!--The product's price is shown-->
                    <div class="product-price">$<?= esc($product['price']) ?></div>
                </div>

                <!--Button that allows the user to add the product on the same card be added to the cart-->
                <form action="<?= site_url('/cart/add') ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= esc($product['id']) ?>">
                    <button type="submit" class="add-to-cart">Add to Cart</button>
                </form>

            </div>
        <?php endforeach; ?>

    <!--If there are no products found on the search the following content will be rendered-->
    <?php else: ?>
        <div class="empty-container">
            <div class="empty-image-container">
                <img src='Assets/eto_tatsu_kakizome.png') alt="Image-not-found"
            </div>
        </div>
        <div class="empty-phrase">
            <p>No products found.</p>
        </div>
    <?php endif; ?>
</div>

<!--Inline JavaScript to toggle the dropdown with categories-->
<script>
    /**
     * Method that toggles the dropdown menu. If the button is clicked the menú is shown or not.
     */
    function toggleDropdown() {
        //The button is identified by its id.
        const dropdown = document.getElementById("myDropdown");
        //"show" id toggled, controlling the visibility.
        dropdown.classList.toggle("show");
    }

    //The dropdown is closed if the user clicks outside.
    window.onclick = function(event) {
        //If the clicked element is not the dropdown it will be closed.
        if (!event.target.matches('.dropbtn')) {
            const dropdowns = document.getElementsByClassName("dropdown-content");
            //"show" is removed from all the elements of the dropdown.
            for (let i = 0; i < dropdowns.length; i++) {
                if (dropdowns[i].classList.contains('show')) {
                    dropdowns[i].classList.remove('show');
                }
            }
        }
    }
</script>

<!--Code to set flash messages depending on the actions done by the user they will pop with various information-->
<script>
    window.onload = function() {
        //Flash message that appears in case some action is wrong.
        <?php if (session()->getFlashdata('error')): ?>
        alert("<?= session()->getFlashdata('error') ?>");
        <?php endif; ?>

        //Flash message that appears in case some action was a success.
        <?php if (session()->getFlashdata('success')): ?>
        alert("<?= session()->getFlashdata('success') ?>");
        <?php endif; ?>
    };
</script>

<?= $this->endSection() ?>
