<!--Extending from 'base' layout file. For avoid repeating common elements trough pages-->
<?= $this->extend('base') ?>

<!--CSS file that is applied to this view exclusively-->
<?= $this->section('css') ?>
    <link rel="stylesheet" href="/CSS/cart_styles.css">
    <link rel="stylesheet" href="/CSS/empty_styles.css">
<?= $this->endSection() ?>

<!--Main content of the page that is exclusive for this view-->
<?= $this->section('content') ?>

<!--Container that shows the user's money and allows to add more money-->
<div class="money-container">

    <!--Container with the users money-->
    <div class="user-money">
        <p>Your current balance: $<?= esc($money) ?></p>
    </div>

    <!--Container to add money-->
    <div class="adding-money">
        <form action="<?= base_url('/cart/addFunds') ?>" method="post">
            <?= csrf_field() ?>
            <label for="amount">Add Funds:</label>
            <input type="number" name="amount" id="amount" step="1" required>
            <button type="submit">Add Money</button>
        </form>
    </div>
</div>

<!--Container where all the product of the user's cart will be shown-->
<div class="cart-container">
    <?php if (isset($cart_items) && !empty($cart_items)): ?>
        <!--Card for each cart item-->
        <?php foreach ($cart_items as $cart_item): ?>
            <div class="cart-item">
                <div class="item-image">
                    <img src="<?= esc($cart_item['image']) ?>" alt="<?= esc($cart_item['name']) ?>">
                </div>

                <!--Product details of a product inside the cart-->
                <div class="item-details">
                    <h3><?= esc($cart_item['name']) ?></h3>
                    <p>Price: $<?= esc($cart_item['price']) ?></p>
                    <p>Quantity: <?= esc($cart_item['quantity']) ?></p>
                    <p>Subtotal: $<?= esc($cart_item['price'] * $cart_item['quantity']) ?></p>
                </div>

                <!--Button to take a certain product from the cart-->
                <div class="item-action">
                    <form action="<?= site_url('cart/takeItem') ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="product_id" value="<?= esc($cart_item['product_id']) ?>">
                        <button type="submit">Take Item</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>

    <!--Empty container displayed if there are no products on the cart-->
    <?php else: ?>
        <div class="empty-container">
            <div class="empty-image-container">
                <?php if (isset($empty_cart_image)): ?>
                    <img src="<?= esc($empty_cart_image) ?>" alt="Empty Cart">
                <?php endif; ?>
            </div>
            <div class="empty-phrase">
                <p>Your cart is currently empty.</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<!--Container that will store information about the total money to pay and button to pay-->
<div class="payment-container">
    <form action="<?= site_url('/cart/checkout') ?>" method="post">
        <?= csrf_field() ?>
        <div class="payment-container">
            <div class="payment-quantity">
                <p>Total to pay: $<?= esc($total) ?></p>
            </div>

            <div class="payment-button">
                <button type="submit">Buy the products</button>
            </div>
        </div>
    </form>

</div>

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