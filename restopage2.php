    <?php
    require 'config.php';

    require 'insert.php';
    require 'update.php';
    require 'delete.php';

    require 'select.php';

    $tab = $_GET['tab'] ?? 'customers';
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <title>Restaurant Management</title>
        
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"/>
        <link href="style.css" rel="stylesheet"/>
    </head>
    <body>

    <!-- TOP BAR -->
    <div class="top-bar">
        <h1>Restaurant Management</h1>
    </div>

    <!-- TABS -->
    <ul class="nav nav-tabs" id="mainTabs">
        <li class="nav-item">
            <a class="nav-link <?= $tab == 'customers' ? 'active' : '' ?>" href="restopage2.php?tab=customers">Customers</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $tab == 'menuitems' ? 'active' : '' ?>" href="restopage2.php?tab=menuitems">Menu Items</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $tab == 'orders' ? 'active' : '' ?>" href="restopage2.php?tab=orders">Orders</a>
        </li>
    </ul>

    <div class="main">

        <?php if ($tab == 'customers'): ?>
        <!-- ══════════════════════════════════════
            CUSTOMERS
        ══════════════════════════════════════ -->
        <div class="row g-4">

            <!-- Form Card -->
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <?= $editCustomer ? 'Update Customer' : 'Add Customer' ?>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="restopage2.php?tab=customers">
                            <?php if (!empty($editCustomer)): ?>
                                <input type="hidden" name="customer_ID" value="<?= $editCustomer['customer_ID'] ?>">
                            <?php endif; ?>

                            <div class="mb-3">
                                <label class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="first_name"
                                    value="<?= !empty($editCustomer) ? htmlspecialchars($editCustomer['first_name']) : '' ?>"
                                    required/>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="last_name"
                                    value="<?= !empty($editCustomer) ? htmlspecialchars($editCustomer['last_name']) : '' ?>"
                                    required/>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" class="form-control" name="phone_number"
                                    value="<?= !empty($editCustomer) ? htmlspecialchars($editCustomer['phone_number']) : '' ?>"/>
                            </div>

                            <div class="d-flex gap-2 mt-4">
                                <?php if (!empty($editCustomer)): ?>
                                    <button type="submit" name="update_customer" class="btn btn-gold px-4">Update Customer</button>
                                    <a href="restopage.php?tab=customers" class="btn btn-outline-gold">Cancel</a>
                                <?php else: ?>
                                    <button type="submit" name="add_customer" class="btn btn-gold px-4">Add Customer</button>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">Customers List</div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Phone Number</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($customers as $customer): ?>
                                <tr>
                                    <td><?= htmlspecialchars($customer['customer_ID']) ?></td>
                                    <td><?= htmlspecialchars($customer['first_name']) ?></td>
                                    <td><?= htmlspecialchars($customer['last_name']) ?></td>
                                    <td><?= htmlspecialchars($customer['phone_number']) ?></td>
                                    <td>
                                        <a href="restopage2.php?tab=customers&edit_customer=<?= $customer['customer_ID'] ?>" class="btn btn-edit me-1">Edit</a>
                                        <a href="restopage2.php?delete_customer=<?= $customer['customer_ID'] ?>" class="btn btn-del"
                                            onclick="return confirm('Are you sure?');">Delete</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <?php elseif ($tab == 'menuitems'): ?>
        <!-- ══════════════════════════════════════
            MENU ITEMS
        ══════════════════════════════════════ -->
        <div class="row g-4">

            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <?= $editMenuItem ? 'Update Menu Item' : 'Add Menu Item' ?>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="restopage2.php?tab=menuitems">
                            <?php if (!empty($editMenuItem)): ?>
                                <input type="hidden" name="item_ID" value="<?= $editMenuItem['item_ID'] ?>">
                            <?php endif; ?>

                            <div class="mb-3">
                                <label class="form-label">Dish Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="dish_name"
                                    value="<?= !empty($editMenuItem) ? htmlspecialchars($editMenuItem['dish_name']) : '' ?>"
                                    required/>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Price <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control" name="price"
                                    value="<?= !empty($editMenuItem) ? htmlspecialchars($editMenuItem['price']) : '' ?>"
                                    required/>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <input type="text" class="form-control" name="category"
                                    value="<?= !empty($editMenuItem) ? htmlspecialchars($editMenuItem['category']) : '' ?>"/>
                            </div>

                            <div class="d-flex gap-2 mt-4">
                                <?php if (!empty($editMenuItem)): ?>
                                    <button type="submit" name="update_menuitem" class="btn btn-gold px-4">Update Menu Item</button>
                                    <a href="restopage.php?tab=menuitems" class="btn btn-outline-gold">Cancel</a>
                                <?php else: ?>
                                    <button type="submit" name="add_menuitem" class="btn btn-gold px-4">Add Menu Item</button>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">Menu Items List</div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Dish Name</th>
                                    <th>Price</th>
                                    <th>Category</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($menuitems as $item): ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['item_ID']) ?></td>
                                    <td><?= htmlspecialchars($item['dish_name']) ?></td>
                                    <td><?= htmlspecialchars($item['price']) ?></td>
                                    <td>
                                        <?php if (!empty($item['category'])): ?>
                                            <span class="badge-cat"><?= htmlspecialchars($item['category']) ?></span>
                                        <?php else: ?>
                                            —
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="restopage2.php?tab=menuitems&edit_menuitem=<?= $item['item_ID'] ?>" class="btn btn-edit me-1">Edit</a>
                                        <a href="restopage2.php?delete_menuitem=<?= $item['item_ID'] ?>" class="btn btn-del"
                                            onclick="return confirm('Are you sure?');">Delete</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <?php elseif ($tab == 'orders'): ?>
        <!-- ══════════════════════════════════════
            ORDERS
        ══════════════════════════════════════ -->
        <div class="row g-4">

            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <?= $editOrder ? 'Update Order' : 'Add Order' ?>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="restopage2.php?tab=orders">
                            <?php if (!empty($editOrder)): ?>
                                <input type="hidden" name="order_ID" value="<?= $editOrder['order_ID'] ?>">
                            <?php endif; ?>

                            <div class="mb-3">
                                <label class="form-label">Customer <span class="text-danger">*</span></label>
                                <select class="form-select" name="customer_ID" required>
                                    <option value="">Select a Customer</option>
                                    <?php foreach ($customers as $c): ?>
                                        <option value="<?= htmlspecialchars($c['customer_ID']) ?>"
                                            <?= (!empty($editOrder) && $editOrder['customer_ID'] == $c['customer_ID']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($c['first_name'] . ' ' . $c['last_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Menu Item <span class="text-danger">*</span></label>
                                <select class="form-select" name="item_ID" required>
                                    <option value="">Select a Dish</option>
                                    <?php foreach ($menuitems as $m): ?>
                                        <option value="<?= htmlspecialchars($m['item_ID']) ?>"
                                            <?= (!empty($editOrder) && $editOrder['item_ID'] == $m['item_ID']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($m['dish_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Order Date <span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control" name="order_date"
                                    value="<?= !empty($editOrder) ? htmlspecialchars(date('Y-m-d\TH:i', strtotime($editOrder['order_date']))) : '' ?>"
                                    required/>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Quantity <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="quantity" min="1"
                                    value="<?= !empty($editOrder) ? htmlspecialchars($editOrder['quantity']) : '' ?>"
                                    required/>
                            </div>

                            <div class="d-flex gap-2 mt-4">
                                <?php if (!empty($editOrder)): ?>
                                    <button type="submit" name="update_order" class="btn btn-gold px-4">Update Order</button>
                                    <a href="restopage.php?tab=orders" class="btn btn-outline-gold">Cancel</a>
                                <?php else: ?>
                                    <button type="submit" name="add_order" class="btn btn-gold px-4">Add Order</button>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">Orders List</div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Customer Name</th>
                                    <th>Dish Name</th>
                                    <th>Date</th>
                                    <th>Quantity</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td><?= htmlspecialchars($order['order_ID']) ?></td>
                                    <td><?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></td>
                                    <td><?= htmlspecialchars($order['dish_name']) ?></td>
                                    <td style="font-size:.82rem; color:var(--muted);"><?= htmlspecialchars($order['order_date']) ?></td>
                                    <td><?= htmlspecialchars($order['quantity']) ?></td>
                                    <td>
                                        <a href="restopage2.php?tab=orders&edit_order=<?= $order['order_ID'] ?>" class="btn btn-edit me-1">Edit</a>
                                        <a href="restopage2.php?delete_order=<?= $order['order_ID'] ?>" class="btn btn-del"
                                            onclick="return confirm('Are you sure?');">Delete</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
        <?php endif; ?>

    </div><!-- /main -->

    <script>
        // Automatically capture current date and time when form is submitted
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form');

            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const orderDateField = form.querySelector('#add_order_date');

                    if (orderDateField) {
                        const now = new Date();

                        const year    = now.getFullYear();
                        const month   = String(now.getMonth() + 1).padStart(2, '0');
                        const day     = String(now.getDate()).padStart(2, '0');
                        const hours   = String(now.getHours()).padStart(2, '0');
                        const minutes = String(now.getMinutes()).padStart(2, '0');
                        const seconds = String(now.getSeconds()).padStart(2, '0');

                        const dateTimeString = `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;

                        orderDateField.value = dateTimeString;
                    }
                });
            });
        });
    </script>
    </body>
    </html>