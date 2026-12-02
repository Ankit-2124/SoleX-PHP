<?php

include 'header.php';
include 'connect1.php';

/* =====================================================
   CHECK USER LOGIN
===================================================== */
if (!isset($_SESSION['userid'])) {
    header("Location: login2.php");
    exit();
}

$userid = (int) $_SESSION['userid'];

/* =====================================================
   GET CART
===================================================== */
$query = "
    SELECT
        c.cart_id,
        c.pid,
        c.quantity,
        p.pname,
        p.pprice,
        p.pic
    FROM tbl_cart c
    INNER JOIN tbl_product p
        ON c.pid = p.pid
    WHERE c.userid = $userid
    ORDER BY c.cart_id DESC
";

$result = mysqli_query($con, $query);
$total = 0;
?>

<style>
    /* =====================================================
       CART PAGE
    ===================================================== */
    .cart-page {
        background: #f8f7f5;
        min-height: 70vh;
        padding: 45px 15px 65px;
    }

    .cart-container {
        width: 100%;
        max-width: 1250px;
        margin: 0 auto;
    }

    /* =====================================================
       PAGE HEADER
    ===================================================== */
    .cart-heading {
        text-align: center;
        margin-bottom: 32px;
    }

    .cart-eyebrow {
        color: #198754;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .cart-heading h1 {
        font-size: 38px;
        font-weight: 800;
        color: #181818;
        letter-spacing: -.7px;
        margin: 0 0 8px;
    }

    .cart-heading p {
        color: #777;
        font-size: 14px;
        margin: 0;
    }

    /* =====================================================
       CART CARD
    ===================================================== */
    .cart-card {
        background: #fff;
        border: 1px solid #e9e9e9;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 10px 35px rgba(0, 0, 0, .07);
    }

    /* =====================================================
       CART ITEM
    ===================================================== */
    .cart-item {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 20px 24px;
        border-bottom: 1px solid #eeeeee;
        transition: background-color 0.2s ease;
    }

    .cart-item:last-child {
        border-bottom: 0;
    }

    /* =====================================================
       PRODUCT IMAGE
    ===================================================== */
    .cart-image-wrap {
        width: 90px;
        height: 90px;
        flex: 0 0 90px;
        overflow: hidden;
        border-radius: 14px;
        background: #f3f3f3;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cart-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    /* =====================================================
       PRODUCT INFO
    ===================================================== */
    .cart-product-info {
        flex: 1;
        min-width: 0;
    }

    .cart-product-name {
        font-size: 17px;
        font-weight: 800;
        color: #222;
        margin-bottom: 8px;
    }

    .cart-price-qty-row {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    .cart-product-price {
        color: #198754;
        font-size: 15px;
        font-weight: 800;
    }

    /* =====================================================
       QUANTITY CONTROLS (PLUS / MINUS)
    ===================================================== */
    .cart-qty-wrapper {
        display: inline-flex;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 3px 6px;
        gap: 6px;
        box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.03);
    }

    .cart-qty-wrapper .btn-qty {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #1f2937;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        line-height: 1;
        cursor: pointer;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        transition: all 0.2s ease;
        padding: 0;
    }

    .cart-qty-wrapper .btn-qty:hover:not(:disabled) {
        background: #198754;
        border-color: #198754;
        color: #ffffff;
        transform: scale(1.08);
    }

    .cart-qty-wrapper .btn-qty:disabled {
        opacity: 0.35;
        cursor: not-allowed;
        box-shadow: none;
        transform: none;
    }

    .cart-qty-wrapper .cart-qty-val {
        min-width: 26px;
        text-align: center;
        font-size: 14px;
        font-weight: 700;
        color: #181818;
        user-select: none;
    }

    /* =====================================================
       SUBTOTAL
    ===================================================== */
    .cart-subtotal {
        width: 145px;
        text-align: right;
    }

    .cart-subtotal-label {
        display: block;
        color: #999;
        font-size: 11px;
        margin-bottom: 3px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .cart-subtotal-price {
        color: #181818;
        font-size: 18px;
        font-weight: 900;
    }

    /* =====================================================
       REMOVE
    ===================================================== */
    .cart-remove {
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        text-decoration: none;
        background: #fff;
        color: #dc3545;
        border: 1px solid #f0d3d6;
        transition: .25s ease;
        cursor: pointer;
    }

    .cart-remove:hover {
        background: #dc3545;
        color: #fff;
        transform: translateY(-2px);
    }

    /* =====================================================
       CART SUMMARY
    ===================================================== */
    .cart-summary {
        padding: 24px;
        background: #fafafa;
        border-top: 1px solid #eeeeee;
    }

    .summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .summary-label {
        color: #777;
        font-size: 14px;
        font-weight: 600;
    }

    .summary-total {
        color: #198754;
        font-size: 27px;
        font-weight: 900;
    }

    /* =====================================================
       ACTION BUTTONS
    ===================================================== */
    .cart-actions {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-top: 20px;
    }

    .cart-actions .btn {
        border-radius: 12px !important;
        padding: 12px 22px !important;
        font-size: 13px !important;
        font-weight: 800 !important;
        transition: .25s ease;
    }

    .cart-actions .btn:hover {
        transform: translateY(-2px);
    }

    /* =====================================================
       EMPTY CART
    ===================================================== */
    .empty-cart {
        text-align: center;
        padding: 75px 20px;
    }

    .empty-cart-icon {
        width: 82px;
        height: 82px;
        margin: 0 auto 20px;
        border-radius: 50%;
        background: #f1f1f1;
        color: #777;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 33px;
    }

    .empty-cart h3 {
        font-weight: 800;
        color: #222;
    }

    .empty-cart p {
        color: #777;
        font-size: 14px;
    }

    /* =====================================================
       MOBILE RESPONSIVENESS
    ===================================================== */
    @media(max-width: 767px) {
        .cart-page {
            padding: 30px 10px 45px;
        }

        .cart-heading h1 {
            font-size: 28px;
        }

        .cart-item {
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
            padding: 16px;
        }

        .cart-image-wrap {
            width: 72px;
            height: 72px;
            flex-basis: 72px;
        }

        .cart-product-info {
            flex: 1 1 calc(100% - 95px);
        }

        .cart-product-name {
            font-size: 15px;
        }

        .cart-price-qty-row {
            gap: 10px;
        }

        .cart-product-price {
            font-size: 14px;
        }

        .cart-subtotal {
            width: auto;
            text-align: left;
            margin-left: auto;
        }

        .cart-subtotal-price {
            font-size: 16px;
        }

        .cart-remove {
            width: 36px;
            height: 36px;
            flex-basis: 36px;
        }

        .cart-actions {
            flex-direction: column;
        }

        .cart-actions .btn {
            width: 100%;
            text-align: center;
        }
    }
</style>

<!-- =====================================================
     CART PAGE
===================================================== -->
<div class="cart-page">

    <div class="cart-container">

        <!-- =====================================
             HEADING
        ====================================== -->
        <div class="cart-heading">
            <div class="cart-eyebrow">
                Your Selection
            </div>
            <h1>
                Your Shopping Cart
            </h1>
            <p>
                Review your selected products before placing your order.
            </p>
        </div>

        <?php if ($result && mysqli_num_rows($result) > 0) { ?>

            <!-- =================================
                 CART CARD
            ================================== -->
            <div class="cart-card">

                <?php while ($row = mysqli_fetch_assoc($result)) {
                    $subtotal = (float)$row['pprice'] * (int)$row['quantity'];
                    $total += $subtotal;

                    $image = trim($row['pic']);
                    if (!empty($image)) {
                        $imagePath = 'uploads/' . basename(str_replace("\\", "/", $image));
                    } else {
                        $imagePath = 'uploads/no-image.jpg';
                    }
                ?>

                    <!-- =================================
                         CART ITEM
                    ================================== -->
                    <div class="cart-item" id="cart-item-<?php echo $row['cart_id']; ?>">

                        <!-- IMAGE -->
                        <div class="cart-image-wrap">
                            <img
                                src="<?php echo htmlspecialchars($imagePath); ?>"
                                class="cart-image"
                                alt="<?php echo htmlspecialchars($row['pname']); ?>"
                                onerror="this.onerror=null;this.src='uploads/no-image.jpg';">
                        </div>

                        <!-- INFO & QUANTITY CONTROLS -->
                        <div class="cart-product-info">
                            <div class="cart-product-name">
                                <?php echo htmlspecialchars($row['pname']); ?>
                            </div>

                            <div class="cart-price-qty-row">
                                <span class="cart-product-price">
                                    ₹<?php echo number_format($row['pprice'], 2); ?>
                                </span>

                                <!-- WORKING QUANTITY CONTROLS -->
                                <div class="cart-qty-wrapper">
                                    <button
                                        type="button"
                                        class="btn-qty btn-minus"
                                        data-cart-id="<?php echo $row['cart_id']; ?>"
                                        aria-label="Decrease quantity"
                                        title="Decrease Quantity"
                                        <?php echo ($row['quantity'] <= 1) ? 'disabled' : ''; ?>
                                        onclick="updateCartQuantity(<?php echo $row['cart_id']; ?>, 'minus');">
                                        <i class="bi bi-dash"></i>
                                    </button>
                                    <span
                                        class="cart-qty-val"
                                        id="qty-val-<?php echo $row['cart_id']; ?>">
                                        <?php echo (int) $row['quantity']; ?>
                                    </span>
                                    <button
                                        type="button"
                                        class="btn-qty btn-plus"
                                        data-cart-id="<?php echo $row['cart_id']; ?>"
                                        aria-label="Increase quantity"
                                        title="Increase Quantity"
                                        onclick="updateCartQuantity(<?php echo $row['cart_id']; ?>, 'plus');">
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- SUBTOTAL -->
                        <div class="cart-subtotal">
                            <span class="cart-subtotal-label">
                                Subtotal
                            </span>
                            <span
                                class="cart-subtotal-price"
                                id="subtotal-val-<?php echo $row['cart_id']; ?>">
                                ₹<?php echo number_format($subtotal, 2); ?>
                            </span>
                        </div>

                        <!-- REMOVE -->
                        <a
                            href="remove_cart1.php?cart_id=<?php echo $row['cart_id']; ?>"
                            class="cart-remove"
                            title="Remove item"
                            onclick="removeCartItem(<?php echo $row['cart_id']; ?>, event);">
                            <i class="bi bi-trash3"></i>
                        </a>

                    </div>

                <?php } ?>

                <!-- =================================
                     SUMMARY
                ================================== -->
                <div class="cart-summary" id="cart-summary-section">
                    <div class="summary-row">
                        <div>
                            <div class="summary-label">
                                Grand Total
                            </div>
                            <small class="text-muted">
                                Taxes and delivery charges will be handled at checkout.
                            </small>
                        </div>
                        <div class="summary-total" id="grand-total-val">
                            ₹<?php echo number_format($total, 2); ?>
                        </div>
                    </div>

                    <!-- ACTIONS -->
                    <div class="cart-actions">
                        <a href="product1.php" class="btn btn-outline-dark">
                            <i class="bi bi-arrow-left me-2"></i>
                            Continue Shopping
                        </a>

                        <a href="confirm_order1.php" class="btn btn-dark">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            Confirm Order
                        </a>
                    </div>
                </div>

            </div>

        <?php } else { ?>

            <!-- =================================
                 EMPTY CART
            ================================== -->
            <div class="cart-card">
                <div class="empty-cart">
                    <div class="empty-cart-icon">
                        <i class="bi bi-cart-x"></i>
                    </div>
                    <h3>
                        Your cart is empty
                    </h3>
                    <p>
                        Browse our products and add something you love.
                    </p>
                    <a href="product1.php" class="btn btn-dark px-4 py-2 rounded-3">
                        <i class="bi bi-bag-shopping me-2"></i>
                        Start Shopping
                    </a>
                </div>
            </div>

        <?php } ?>

    </div>

</div>

<!-- =====================================================
     CART INTERACTIVE SCRIPTS
===================================================== -->
<script>
// Update Cart Quantity (Plus / Minus) via AJAX
async function updateCartQuantity(cartId, action) {
    const qtySpan = document.getElementById('qty-val-' + cartId);
    const minusBtn = document.querySelector(`.btn-minus[data-cart-id="${cartId}"]`);
    const plusBtn = document.querySelector(`.btn-plus[data-cart-id="${cartId}"]`);
    const subtotalEl = document.getElementById('subtotal-val-' + cartId);
    const grandTotalEl = document.getElementById('grand-total-val');

    if (!qtySpan) return;

    let currentQty = parseInt(qtySpan.textContent, 10) || 1;
    if (action === 'minus' && currentQty <= 1) {
        return; // Minimum quantity is 1
    }

    // Disable buttons temporarily to prevent rapid duplicate requests
    if (minusBtn) minusBtn.disabled = true;
    if (plusBtn) plusBtn.disabled = true;

    try {
        const formData = new FormData();
        formData.append('cart_id', cartId);
        formData.append('action', action);

        const response = await fetch('update_cart_quantity.php', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const data = await response.json();
        if (data.status === 'success') {
            // Update quantity display
            qtySpan.textContent = data.quantity;

            // Update minus button disabled state
            if (minusBtn) {
                minusBtn.disabled = (data.quantity <= 1);
            }
            if (plusBtn) {
                plusBtn.disabled = false;
            }

            // Update item subtotal
            if (subtotalEl) {
                subtotalEl.textContent = '₹' + data.subtotal_formatted;
            }

            // Update grand total
            if (grandTotalEl) {
                grandTotalEl.textContent = '₹' + data.grand_total_formatted;
            }

            // Update header cart count badge
            if (typeof updateHeaderCartCount === 'function') {
                updateHeaderCartCount(data.cart_count);
            }
        } else {
            if (typeof showToast === 'function') {
                showToast('error', data.message || 'Failed to update quantity');
            } else {
                alert(data.message || 'Failed to update quantity');
            }
            if (minusBtn) minusBtn.disabled = (currentQty <= 1);
            if (plusBtn) plusBtn.disabled = false;
        }
    } catch (err) {
        console.error('Error updating cart quantity:', err);
        if (typeof showToast === 'function') {
            showToast('error', 'Network error. Please try again.');
        } else {
            alert('Network error. Please try again.');
        }
        if (minusBtn) minusBtn.disabled = (currentQty <= 1);
        if (plusBtn) plusBtn.disabled = false;
    }
}

// Remove Cart Item via AJAX
async function removeCartItem(cartId, event) {
    if (event) event.preventDefault();
    if (!confirm('Are you sure you want to remove this item?')) {
        return;
    }

    const itemRow = document.getElementById('cart-item-' + cartId);
    if (!itemRow) return;

    try {
        const response = await fetch('remove_cart1.php?cart_id=' + cartId + '&ajax=1', {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        const data = await response.json();
        if (data.status === 'success') {
            // Animate removal
            itemRow.style.transition = 'all 0.3s ease';
            itemRow.style.opacity = '0';
            itemRow.style.transform = 'translateX(20px)';
            setTimeout(() => {
                itemRow.remove();

                // Update grand total
                const grandTotalEl = document.getElementById('grand-total-val');
                if (grandTotalEl) {
                    grandTotalEl.textContent = '₹' + data.grand_total_formatted;
                }

                // Update header badge
                if (typeof updateHeaderCartCount === 'function') {
                    updateHeaderCartCount(data.cart_count);
                }

                // Check if all items removed
                if (data.item_count === 0) {
                    const cartCard = document.querySelector('.cart-card');
                    if (cartCard) {
                        cartCard.innerHTML = `
                            <div class="empty-cart">
                                <div class="empty-cart-icon">
                                    <i class="bi bi-cart-x"></i>
                                </div>
                                <h3>Your cart is empty</h3>
                                <p>Browse our products and add something you love.</p>
                                <a href="product1.php" class="btn btn-dark px-4 py-2 rounded-3">
                                    <i class="bi bi-bag-shopping me-2"></i> Start Shopping
                                </a>
                            </div>
                        `;
                    }
                }

                if (typeof showToast === 'function') {
                    showToast('success', 'Item removed from cart.');
                }
            }, 300);
        } else {
            if (typeof showToast === 'function') {
                showToast('error', data.message || 'Could not remove item.');
            } else {
                alert(data.message || 'Could not remove item.');
            }
        }
    } catch (err) {
        console.error('Error removing item:', err);
        if (typeof showToast === 'function') {
            showToast('error', 'Network error. Could not remove item.');
        } else {
            alert('Network error. Could not remove item.');
        }
    }
}
</script>

<?php
include 'footer.php';
?>