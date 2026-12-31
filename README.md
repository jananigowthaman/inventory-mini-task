<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<h1 align="center">Retail POS and Inventory Mini-Task</h1>

<p align="center">
    A Laravel-based retail POS application with multi-counter billing,
    centralized inventory management, and role-based access control.
</p>

<p align="center">
    <strong>Developed by Janani Gowthaman</strong>
</p>

<hr>

<h2>1. Project Overview</h2>

<p>
    The Retail POS and Inventory Mini-Task is a Laravel-based application
    developed to manage retail counter operations, including product
    management, customer management, POS billing, order processing,
    invoice generation, and inventory monitoring.
</p>

<p>
    The application supports multiple POS counters that share a centralized
    product inventory. Whenever an order is successfully placed through
    one counter, the available stock is automatically updated and reflected
    across all other counters.
</p>

<h2>2. Key Features</h2>

<h3>Authentication and Role-Based Access</h3>
<ul>
    <li>Secure user login and authentication with password visibility toggle.</li>
    <li>Three predefined roles: Super Admin, Manager, and Biller.</li>
    <li>Super Admin has complete application access, including Users &amp; Roles management and billing counter assignment per biller.</li>
    <li>Manager has access to Dashboard, Sales Overview, POS Billing, Orders, Products CRUD, Inventory, and Customers CRUD.</li>
    <li>Biller operates in a dedicated <strong>POS-only mode</strong> without a sidebar and with strict route isolation to billing and invoice printing.</li>
</ul>

<h3>Dashboard &amp; Sales Overview</h3>
<ul>
    <li>Total products, customers, and orders.</li>
    <li>Sales summary and available inventory units.</li>
    <li>Low-stock product alerts and recent order activity.</li>
    <li>Sales Overview breakdown by individual Biller and Direct REST API orders.</li>
</ul>

<h3>Customer Management</h3>
<ul>
    <li>Create, view, and update customer records.</li>
    <li>Create customers directly from the POS billing screen.</li>
    <li>Automatically save POS-created customers in Customer Management.</li>
    <li>View individual customer order counts and total sales generated.</li>
    <li>Retrieve customer order history using email addresses.</li>
</ul>

<h3>Product Management</h3>
<ul>
    <li>Add, view, edit, and delete products.</li>
    <li>Upload custom product images, with a single default <code>"No Image"</code> placeholder (<code>public/images/product-placeholder.svg</code>) used when no image is uploaded.</li>
    <li>Manage product name, SKU, price, tax percentage, and available stock quantities.</li>
</ul>

<h3>POS and Billing</h3>
<ul>
    <li>4-column responsive POS product grid (4 products per row on desktop/tablet, 2 per row on mobile) with live search.</li>
    <li>Support multiple POS billing counters; when a counter is assigned to a biller by the Super Admin, only that counter is auto-selected and locked on login.</li>
    <li>Select an existing customer or create a new customer inline.</li>
    <li>Add multiple products, adjust quantities, and remove cart items with real-time stock validation.</li>
    <li>Automatically calculate subtotal, tax, order-level discount, grand total, cash received, and change to return.</li>
    <li>Support payment methods (<code>cash</code>, <code>upi</code>, <code>card</code>, <code>other</code>) as well as partial and pending payments.</li>
    <li>After placing an order, redirect directly to the printable <strong>Invoice</strong> view with a <strong>Next Order</strong> button to start the next bill immediately.</li>
</ul>

<h3>Shared Inventory Management</h3>
<ul>
    <li>Centralized inventory shared across all POS counters.</li>
    <li>Automatic stock deduction after successful order creation.</li>
    <li>Updated stock reflected across all billing counters.</li>
    <li>Stock availability validation before order completion.</li>
    <li>Database transactions and row-level locking (<code>lockForUpdate()</code>) for concurrent stock updates.</li>
    <li>Prevention of orders when sufficient stock is unavailable.</li>
</ul>

<h3>Order Management and Invoices</h3>
<ul>
    <li>View orders placed through the application (Super Admin &amp; Manager).</li>
    <li>View customer, biller, and billing counter details, and record remaining payments on partial/pending orders.</li>
    <li>Generate and print tax invoices with a <strong>Next Order</strong> action back to POS.</li>
</ul>

<h3>Customer Order History</h3>
<ul>
    <li>Retrieve customer orders using registered email addresses.</li>
    <li>View previous purchases and transaction details.</li>
</ul>

<h3>Inventory and Low-Stock Management</h3>
<ul>
    <li>Monitor available product quantities.</li>
    <li>Identify products below the configured low-stock threshold.</li>
    <li>Default low-stock threshold: 10 units (configurable via <code>INVENTORY_LOW_STOCK_THRESHOLD</code>).</li>
</ul>

<h3>Queued Order Confirmation</h3>
<ul>
    <li>Dispatch a background job (<code>SendOrderConfirmationEmail</code>) after successful order creation.</li>
    <li>Dispatch the job after the database transaction commits.</li>
    <li>Simulate order-confirmation email processing through Laravel logging (<code>storage/logs/laravel.log</code>).</li>
    <li>No external SMTP configuration is required for this assignment.</li>
</ul>

<hr>

<h2>3. Technology Stack</h2>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>Technology</th>
            <th>Purpose</th>
        </tr>
    </thead>
    <tbody>
        <tr><td>PHP 8.2+</td><td>Backend programming</td></tr>
        <tr><td>Laravel 12</td><td>Application framework</td></tr>
        <tr><td>MySQL / SQLite</td><td>Relational database</td></tr>
        <tr><td>HTML5 &amp; CSS3</td><td>Frontend structure &amp; deep brown theme styling</td></tr>
        <tr><td>JavaScript</td><td>Client-side POS cart &amp; billing interactions</td></tr>
        <tr><td>Bootstrap 5.3.3 &amp; Plus Jakarta Sans (400)</td><td>Responsive user interface &amp; uniform typography</td></tr>
        <tr><td>Laravel Blade</td><td>Server-rendered views</td></tr>
        <tr><td>Eloquent ORM</td><td>Database operations</td></tr>
        <tr><td>REST APIs</td><td>Application endpoints</td></tr>
        <tr><td>Laravel Migrations &amp; Seeders</td><td>Database schema &amp; sample data management</td></tr>
        <tr><td>Laravel Queues</td><td>Background job processing</td></tr>
        <tr><td>PHPUnit 11</td><td>Automated unit &amp; feature testing</td></tr>
        <tr><td>Composer &amp; npm/Vite</td><td>PHP &amp; frontend dependency management</td></tr>
    </tbody>
</table>

<hr>

<h2>4. System Requirements</h2>

<ul>
    <li>PHP <code>^8.2</code> compatible with Laravel 12.</li>
    <li>Composer.</li>
    <li>MySQL or SQLite.</li>
    <li>Node.js and npm (optional, for compiling Vite assets).</li>
    <li>Git.</li>
    <li>XAMPP, Laragon, Laravel Herd, or another compatible local environment.</li>
</ul>

<hr>

<h2>5. Installation and Setup</h2>

<h3>Step 1: Clone the Repository</h3>

<pre><code>git clone &lt;YOUR_GITHUB_REPOSITORY_URL&gt;
cd &lt;PROJECT_DIRECTORY&gt;</code></pre>

<h3>Step 2: Install PHP Dependencies</h3>

<pre><code>composer install</code></pre>

<h3>Step 3: Create the Environment File</h3>

<p>For Linux or macOS:</p>
<pre><code>cp .env.example .env</code></pre>

<p>For Windows:</p>
<pre><code>copy .env.example .env</code></pre>

<h3>Step 4: Generate Application Key</h3>

<pre><code>php artisan key:generate</code></pre>

<h3>Step 5: Create the Database</h3>

<p>Create a new MySQL database using phpMyAdmin or MySQL (or use SQLite):</p>

<pre><code>CREATE DATABASE retail_pos;</code></pre>

<h3>Step 6: Configure Database Connection</h3>

<p>Update the database details in the <code>.env</code> file:</p>

<pre><code>APP_NAME="Retail POS Mini Task"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=retail_pos
DB_USERNAME=root
DB_PASSWORD=

INVENTORY_LOW_STOCK_THRESHOLD=10
QUEUE_CONNECTION=database
MAIL_MAILER=log</code></pre>

<p>Update the username and password according to your local MySQL configuration.</p>

<h3>Step 7: Run Database Migrations</h3>

<pre><code>php artisan migrate</code></pre>

<p>This creates all database tables required by the application.</p>

<h3>Step 8: Seed Sample Data</h3>

<pre><code>php artisan db:seed</code></pre>

<p>The seeders populate the application with initial sample data, including:</p>

<ul>
    <li>Sample products (defaulting to the single <code>No Image</code> placeholder until custom images are uploaded).</li>
    <li>Sample customers.</li>
    <li>Billing counters (<code>CTR-001</code> to <code>CTR-004</code>).</li>
    <li>Seeded Super Admin, Manager, and counter-assigned Biller accounts.</li>
</ul>

<p><strong>To recreate the database and seed it from scratch:</strong></p>

<pre><code>php artisan migrate:fresh --seed</code></pre>

<p>
    <strong>Note:</strong> This command deletes existing database tables
    and data before recreating them. Use it only in a fresh development environment.
</p>

<h3>Step 9: Create Storage Link</h3>

<pre><code>php artisan storage:link</code></pre>

<p>This enables public access to uploaded product images when using Laravel's public storage disk.</p>

<h3>Step 10: Install Frontend Dependencies (Optional)</h3>

<pre><code>npm install
npm run build</code></pre>

<h3>Step 11: Start the Application &amp; Queue Worker</h3>

<pre><code>php artisan serve</code></pre>

<p>In a separate terminal, start the queue worker for order-confirmation jobs:</p>

<pre><code>php artisan queue:work</code></pre>

<p>Open the application in your browser:</p>

<pre><code>http://127.0.0.1:8000</code></pre>

<hr>

<h2>6. Login and User Roles</h2>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>Role</th>
            <th>Name</th>
            <th>Email</th>
            <th>Password</th>
            <th>Assigned Counter</th>
            <th>Access</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Super Admin</td>
            <td>Super Admin</td>
            <td><code>superadmin@store.com</code></td>
            <td><code>password</code></td>
            <td>—</td>
            <td>Complete application access including Users &amp; Roles and counter assignment.</td>
        </tr>
        <tr>
            <td>Manager</td>
            <td>Store Manager</td>
            <td><code>manager@store.com</code></td>
            <td><code>password</code></td>
            <td>—</td>
            <td>Dashboard, Sales Overview, POS Billing, Orders, Products, Inventory, and Customers.</td>
        </tr>
        <tr>
            <td>Biller</td>
            <td>Ravi Biller</td>
            <td><code>biller1@store.com</code></td>
            <td><code>password</code></td>
            <td>Counter 1 (<code>CTR-001</code>)</td>
            <td>POS-only view without sidebar; auto-locked to Counter 1 + Invoice &amp; Next Order.</td>
        </tr>
        <tr>
            <td>Biller</td>
            <td>Kavya Biller</td>
            <td><code>biller2@store.com</code></td>
            <td><code>password</code></td>
            <td>Counter 2 (<code>CTR-002</code>)</td>
            <td>POS-only view without sidebar; auto-locked to Counter 2 + Invoice &amp; Next Order.</td>
        </tr>
    </tbody>
</table>

<hr>

<h2>7. Application Workflow</h2>

<ol>
    <li>Users log in using their assigned credentials.</li>
    <li>Super Admin and Manager see the full dashboard and permitted modules; Billers are redirected directly to the POS Billing screen without a sidebar.</li>
    <li>The Super Admin manages users, roles, assigned billing counters, products, and customers.</li>
    <li>On POS, the biller's assigned counter is auto-selected and locked (or selected manually by Admin/Manager), and a customer is chosen or created inline.</li>
    <li>The biller adds products from the 4-column POS grid, adjusts quantities/discounts/payment, and submits the order.</li>
    <li>The backend validates stock availability atomically inside a database transaction with row-level locking.</li>
    <li>Inventory is deducted across all counters and the queued order-confirmation job is dispatched after commit.</li>
    <li>The user is redirected to the printable <strong>Invoice</strong> view with a <strong>Next Order</strong> button to start the next bill immediately.</li>
</ol>

<hr>

<h2>8. Shared Inventory and Concurrency Handling</h2>

<p>
    All POS counters use the same centralized product inventory.
    Stock updates are handled by the backend using database transactions and pessimistic locking (<code>lockForUpdate()</code>).
</p>

<h3>Example Workflow</h3>

<ol>
    <li>A product has an initial stock of 20 units.</li>
    <li>POS Counter 1 places an order for 3 units.</li>
    <li>The available stock becomes 17 units.</li>
    <li>POS Counter 2 accesses the same product and sees 17 units.</li>
    <li>POS Counter 2 places another order for 2 units.</li>
    <li>The available stock becomes 15 units.</li>
</ol>

<hr>

<h2>9. Backend APIs</h2>

<p>Registered API endpoints in <code>routes/api.php</code>:</p>

<h3>9.1 Create Order</h3>
<p><strong>Endpoint:</strong> <code>POST /api/orders</code></p>
<pre><code>{
    "customer": {
        "name": "John Doe",
        "email": "john@example.com"
    },
    "billing_counter_id": 1,
    "items": [
        {
            "product_id": 1,
            "quantity": 2
        }
    ]
}</code></pre>

<h3>9.2 Customer Order History</h3>
<p><strong>Endpoint:</strong> <code>GET /api/customers/orders?email=john@example.com</code></p>

<h3>9.3 Low-Stock Products</h3>
<p><strong>Endpoint:</strong> <code>GET /api/products/low-stock?threshold=10</code></p>

<hr>

<h2>10. Additional Features Implemented (Beyond Master Prompt)</h2>

<ul>
    <li><strong>Authentication &amp; Role-Based Access Control (RBAC):</strong> Super Admin, Manager, and Biller roles enforced via <code>RoleMiddleware</code>, plus User CRUD and account activation controls.</li>
    <li><strong>Biller-Only POS Mode (No Sidebar &amp; Strict Route Isolation):</strong> Billers log straight into <code>/billing</code> without the navigation sidebar and are blocked from backoffice/admin routes.</li>
    <li><strong>Super Admin Counter Assignment per Biller:</strong> Super Admin can assign a <code>billing_counter_id</code> to each biller in Users &amp; Roles; the assigned counter is auto-selected and locked on POS and enforced server-side.</li>
    <li><strong>Invoice-First Billing Flow with Next Order:</strong> Placing an order in POS redirects directly to the printable tax invoice with a <strong>Next Order</strong> button.</li>
    <li><strong>4-Column Visual POS &amp; Default Placeholder:</strong> 4 products per row on desktop POS, with a single default <code>"No Image"</code> placeholder when no product image is uploaded.</li>
    <li><strong>Discounts, Cash/Change &amp; Partial/Pending Payments:</strong> Order-level discounts, multiple payment methods, automatic change calculation, and balance payment recording.</li>
    <li><strong>Sales Overview by Biller:</strong> Revenue breakdown per biller and Direct REST API orders.</li>
    <li><strong>Deep Brown UI Theme &amp; Responsive Design:</strong> Plus Jakarta Sans font strictly at <code>400</code> weight, deep brown primary palette (<code>#4A2C1D</code> / <code>#321C11</code>), <code>5px–10px</code> border radii, gradient buttons, and mobile-friendly layouts.</li>
</ul>

<hr>

<h2>11. Testing</h2>

<p>Run the full application test suite using:</p>

<pre><code>php artisan test</code></pre>

<p>All <strong>31 tests (210 assertions)</strong> cover:</p>

<ul>
    <li>Order creation, tax rounding, atomic stock deduction, and insufficient-stock rollback.</li>
    <li>Customer order history API and low-stock products API.</li>
    <li>Authentication, RBAC, Biller POS-only isolation, and Super Admin counter assignment enforcement.</li>
    <li>Discounts, cash/change calculation, partial/pending payments, and invoice redirection.</li>
    <li>Queued order-confirmation job dispatch.</li>
</ul>

<hr>

<h2>12. Important Project Directories</h2>

<pre><code>project-root/
│
├── app/
│   ├── Exceptions/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   ├── Requests/
│   │   └── Resources/
│   ├── Jobs/
│   ├── Models/
│   └── Services/
│
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── prompts/
│   ├── README.md
│   └── 001..013-*.md
├── public/
│   └── images/product-placeholder.svg
├── resources/
│   ├── views/
│   ├── css/
│   └── js/
├── routes/
│   ├── web.php
│   └── api.php
├── storage/
├── tests/
│   ├── Feature/
│   └── Unit/
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md</code></pre>

<hr>

<h2>13. Environment and Security Notes</h2>

<ul>
    <li>Do not commit the <code>.env</code> file to GitHub.</li>
    <li>Use <code>.env.example</code> to document required environment variables.</li>
    <li>Do not expose database credentials or application secrets.</li>
    <li>Keep uploaded files and application logs in their appropriate storage locations.</li>
</ul>

<hr>

<h2>14. Troubleshooting</h2>

<ul>
    <li><strong>Composer issues:</strong> <code>composer install &amp;&amp; composer dump-autoload</code></li>
    <li><strong>Missing app key:</strong> <code>php artisan key:generate</code></li>
    <li><strong>Database/migration reset (dev only):</strong> <code>php artisan migrate:fresh --seed</code></li>
    <li><strong>Uploaded product images not displaying:</strong> <code>php artisan storage:link</code></li>
    <li><strong>Queue jobs not processing:</strong> <code>php artisan queue:work</code></li>
    <li><strong>Clear application caches:</strong> <code>php artisan optimize:clear</code></li>
</ul>

<hr>

<h2>15. Conclusion</h2>

<p>
    The Retail POS and Inventory Mini-System demonstrates a production-style Laravel
    retail application with multiple POS counters sharing a centralized inventory,
    role-based access control, counter-locked biller POS mode, invoice-first billing
    with Next Order flow, queued background processing, and a cohesive deep brown UI.
</p>

<hr>

<p align="center">
    <strong>Developed by Janani Gowthaman</strong><br>
    Retail POS and Inventory Mini-Task
</p>

</body>
</html>
