MASTER PROMPT: STORE ORDER & INVENTORY MINI-SYSTEM as new in a selected project folder completly fresh project end to end
Act as a senior Laravel full-stack developer, database architect, API developer, UI/UX designer, and software tester.
I need you to develop a complete, professional, fully functional Store Order & Inventory Mini-System using Laravel.
This is a technical interview assignment. The application must demonstrate strong backend development, database design, REST API development, inventory management, concurrency handling, queued jobs, frontend integration, and testing.
Do not build just a UI prototype. Every major feature must work with the actual backend and MySQL database.
Follow all the requirements below without skipping anything.
1. TECHNOLOGY STACK
Use the following technologies:
Backend

Laravel
Laravel Eloquent ORM
Laravel REST APIs
Laravel Validation
Laravel Database Transactions
Laravel Queue and Jobs
Database
MySQL
MySQL InnoDB
Frontend
HTML5
CSS3
JavaScript
Bootstrap 5
Bootstrap Icons
Laravel Blade
Development and Testing
Composer
npm and Vite where required
PHPUnit or Pest, depending on the installed Laravel version
Laravel Factories and Seeders
Git and GitHub
Use compatible versions based on the installed environment. Do not unnecessarily upgrade the existing Laravel or PHP setup.
Use Laravel Blade and Bootstrap for the frontend. Do not introduce React, Vue, or a separate frontend application.
2. PROJECT CONCEPT
Build a retail store order and inventory management system.
The store has multiple billing counters. All counters use the same product catalogue and shared inventory.
For example:
Initial Rice stock: 20 units.
Counter 1 sells 5 units.
Counter 2 sells 8 units.
Counter 3 sells 4 units.
Remaining stock: 3 units.
Every successful order must update the shared stock.
If another counter attempts to purchase more units than the available stock, the order must be rejected.
The application must support:
Product management.
Customer management.
Multiple billing counters.
Customer order creation.
Multiple products in one order.
Automatic subtotal calculation.
Automatic tax calculation.
Grand total calculation.
Shared inventory management.
Customer order history.
Low-stock identification.
Queued order confirmation.
Automated testing.
3. DATABASE DESIGN
Create normalized database tables using Laravel migrations.
Products table
Fields:
id
name
code (unique)
price (decimal)
tax_percentage (decimal)
stock_quantity (unsigned integer)
timestamps
Requirements:
Unique product code.
Valid price and tax percentage.
Stock cannot be negative.
Customers table
Fields:
id
name
email (unique)
timestamps
Requirements:
Unique email.
Validate email format.
Normalize email consistently.
Reuse existing customers instead of creating duplicates.
Billing Counters table
Fields:
id
name
counter_code (unique)
location (nullable)
is_active (boolean)
timestamps
Requirements:
Support multiple counters.
Each counter must have a unique code.
Inactive counters cannot create orders.
Orders table
Fields:
id
order_number (unique)
customer_id (foreign key)
billing_counter_id (foreign key)
subtotal (decimal)
tax_amount (decimal)
grand_total (decimal)
status
timestamps
Requirements:
Each order belongs to one customer.
Each order belongs to one billing counter.
Each order can contain multiple order items.
Generate unique order numbers.
Save calculated totals.
Order Items table
Fields:
id
order_id (foreign key)
product_id (foreign key)
product_name (snapshot)
product_code (snapshot)
quantity
unit_price (snapshot)
tax_percentage (snapshot)
subtotal
tax_amount
total
timestamps
Requirements:
Each order item belongs to an order and product.
Save product details and pricing as snapshots.
Historical order details must remain unchanged when product details are updated.
Use appropriate foreign key deletion behaviour to preserve historical order information.
Eloquent relationships
Implement:
Customer has many Orders.
BillingCounter has many Orders.
Order belongs to Customer.
Order belongs to BillingCounter.
Order has many OrderItems.
OrderItem belongs to Order.
OrderItem belongs to Product.
Product has many OrderItems.
Use appropriate indexes, constraints, and decimal precision.
Use decimal-safe monetary calculations, not floating-point arithmetic. Apply a consistent two-decimal rounding strategy to line-level tax and order totals.
4. FACTORIES AND SEEDERS
Create factories and seeders for products, customers, and billing counters.
Seed at least:
8 products
Rice
Sugar
Cooking Oil
Wheat Flour
Soap
Milk
Biscuits
Tea Powder
Provide unique product codes, different prices, tax percentages, and stock quantities.
Include some low-stock products for demonstration.
10 customers
Create realistic sample customers with unique email addresses.
3 billing counters
Create three active counters with unique counter codes. Include an inactive counter if useful for testing.
Seeders must be repeatable without generating duplicate records.
5. APPLICATION ARCHITECTURE
Use clean Laravel architecture.
Implement:
Models
Migrations
Factories
Seeders
Controllers
Form Requests
API Resources where appropriate
Service classes
Jobs
Routes
Tests
Create separate service classes such as:
OrderService
InventoryService
Keep business logic out of controllers wherever practical.
Use meaningful class names, reusable methods, proper validation, and maintainable code.
6. MANDATORY REST APIs
Implement the following APIs.
API 1: Create Order
Method: POST
Endpoint:
/api/orders
Example request:
{
"customer": {
"name": "John Doe",
"email": "[john@example.com](mailto:john@example.com)"
},
"billing_counter_id": 1,
"items": [
{
"product_id": 1,
"quantity": 2
},
{
"product_id": 2,
"quantity": 3
}
]
}
Requirements:
Validate customer name and email.
Validate the billing counter.
Ensure the billing counter is active.
Validate that at least one item is provided.
Validate product IDs.
Validate positive integer quantities.
Check stock availability.
Retrieve product prices and tax percentages from the database.
Never trust financial values submitted by the frontend.
Create or reuse the customer using normalized email.
Calculate subtotal, tax, and grand total on the backend.
Create the order.
Create order items with product snapshots.
Deduct stock.
Dispatch the confirmation job after transaction commit.
Return the created order with related customer, counter, and items.
Example calculation
Rice:
Quantity: 2
Unit price: ₹60
Tax: 5%
Subtotal: ₹120
Tax: ₹6
Total: ₹126
Sugar:
Quantity: 3
Unit price: ₹45
Tax: 5%
Subtotal: ₹135
Tax: ₹6.75
Total: ₹141.75
Order:
Subtotal: ₹255
Tax: ₹12.75
Grand total: ₹267.75
These are examples only. All values must be calculated dynamically from the database.
Critical inventory synchronization
Multiple billing counters may create orders simultaneously.
Prevent overselling through:
MySQL InnoDB.
Database transactions.
lockForUpdate().
Stock revalidation inside the transaction.
Consistent product row locking order.
Order processing must:
Start a database transaction.
Normalize and consolidate duplicate product IDs.
Lock relevant product rows in a consistent order.
Recheck stock after acquiring locks.
Reject the entire order if any product has insufficient stock.
Calculate totals from database values.
Create or reuse the customer.
Create the order.
Create order items.
Deduct stock.
Commit the transaction.
Dispatch the queued job after commit.
If anything fails, roll back the complete transaction.
No partial order records or partial stock deductions must remain.
Do not allow two billing counters to oversell the same available inventory.
API 2: Customer Order History
Method: GET
Endpoint:
/api/customers/orders?email=john@example.com
Requirements:
Accept email as a query parameter.
Validate the email.
Find the customer using normalized email.
Return the customer's order history.
Include order number, date, billing counter, products, quantities, unit prices, tax, subtotal, and grand total.
Return a meaningful response if the customer does not exist.
Use eager loading.
API 3: Low-Stock Products
Method: GET
Endpoint:
/api/products/low-stock
Requirements:
Return products whose stock is below a configurable threshold.
Default threshold: 10.
Store the threshold in config/inventory.php.
Allow a valid query parameter override if implemented.
Return product name, product code, available stock, and threshold.
Return an empty array if no products qualify.
7. QUEUED JOB
Create:
SendOrderConfirmationJob
Requirements:
Dispatch after successful order creation.
Dispatch only after the database transaction commits.
Pass the order ID to the job.
Retrieve order and customer information.
Simulate an order-confirmation email.
Do not require real SMTP credentials.
Use Laravel logging or a log/fake mailer.
Log order number, customer name, email, and grand total.
Configure reasonable retries and failure handling.
Use the database queue driver where appropriate.
Document the command:
php artisan queue:work
The order functionality must work without an external email account.
8. FRONTEND APPLICATION
Create a complete and responsive retail management dashboard using Blade, Bootstrap 5, JavaScript, and Bootstrap Icons.
All pages must be connected to the real backend and database.
A. Dashboard
Display:
Total Products.
Total Customers.
Total Orders.
Total Inventory Units.
Low-Stock Products.
Total Sales.
Include recent orders.
Use actual database values. Never display fabricated statistics.
B. Product Management
Implement:
Product listing.
Add product.
Edit product.
View product details.
Search products.
Product code.
Unit price.
Tax percentage.
Available stock.
Low-stock indicators.
C. Customer Management
Implement:
Customer listing.
Add customer.
Edit customer.
Search customers.
View customer details.
Customer order history.
Prevent duplicate email addresses.
D. Billing / Create Order
Create a professional billing screen.
Implement:
Billing counter selection.
Customer selection.
New customer creation when necessary.
Product search by name or product code.
Current stock display.
Add multiple products to cart.
Update quantities.
Remove products.
Unit price display.
Tax percentage display.
Line subtotal.
Line tax.
Order subtotal.
Total tax.
Grand total.
Stock validation.
Clear insufficient-stock messages.
Submit order to Laravel backend.
Success message with generated order number.
Meaningful validation error messages.
The frontend can display estimated calculations, but the backend must always perform and verify the final calculations.
After successful order creation, update the displayed inventory and order information.
E. Order Management
Implement:
Order listing.
Search by order number.
Filter by customer.
Filter by billing counter.
Order date.
Customer details.
Billing counter.
Subtotal.
Tax.
Grand total.
Individual order details.
Historical product pricing.
F. Invoice
Create a professional invoice-style order details page.
Display:
Store name.
Order number.
Order date.
Customer details.
Billing counter.
Product name.
Quantity.
Unit price.
Tax percentage.
Subtotal.
Tax amount.
Grand total.
Include a working print button and print-friendly layout.
G. Inventory / Low Stock
Implement:
Current inventory listing.
Available stock.
Low-stock status.
Configurable threshold.
Highlight low-stock products.
Proper empty state.
9. DESIGN REQUIREMENTS
The application must have a professional, modern, clean retail management dashboard design.
Suggested theme:
Navy: #172B4D
Blue: #2563EB
Background: #F6F8FB
White cards.
Success: #16A34A
Warning: #D97706
Danger: #DC2626
Use:
Poppins or another professional font.
Bootstrap 5.
Bootstrap Icons.
Consistent spacing.
Clear typography.
Rounded cards.
Subtle borders.
Professional tables.
Responsive layouts.
Sidebar navigation.
Top navigation.
Clean forms.
Loading states.
Success and error alerts.
Empty states.
Navigation:
Dashboard
Products
Customers
New Order / Billing
Orders
Inventory
Prioritize billing screen usability.
Avoid excessive gradients, glitter, unnecessary animations, cluttered layouts, oversized elements, and decorative elements that do not add value.
Maintain a consistent design throughout the application.
10. VALIDATION AND ERROR HANDLING
Handle:
Missing customer name.
Invalid email.
Existing customer email.
Missing billing counter.
Inactive billing counter.
Empty items array.
Invalid product ID.
Zero quantity.
Negative quantity.
Insufficient stock.
Multiple products with one insufficient-stock item.
Invalid low-stock threshold.
Unknown customer.
Unexpected database errors.
Use proper HTTP status codes and consistent JSON responses.
For unsuccessful orders, verify:
No partial order.
No partial order items.
No partial stock deduction.
Never expose database credentials or stack traces in normal application responses.
11. TESTING
Create proper Feature and Unit Tests using PHPUnit or Pest.
Test the following.
Order creation
Existing customer order.
New customer order.
Multiple product order.
Correct subtotal.
Correct tax.
Correct grand total.
Correct stock deduction.
Product snapshots.
Confirmation job dispatch.
Edge cases
Insufficient stock.
Stock unchanged after failed order.
No partial records after failure.
Invalid product.
Zero or negative quantity.
Empty order items.
Inactive billing counter.
Other APIs
Customer order history.
Unknown customer response.
Low-stock product response.
Empty low-stock result.
Run the tests and fix failures.
Use MySQL/InnoDB to verify actual row-level locking behaviour. Document that SQLite does not reproduce MySQL row-level locking behaviour in the same way.
Do not claim tests passed unless they have actually been executed.
12. PROJECT STRUCTURE
Maintain Laravel's standard project structure.
Organize the application into:
app/Models
app/Http/Controllers
app/Http/Requests
app/Http/Resources
app/Services
app/Jobs
database/migrations
database/factories
database/seeders
resources/views
resources/css
resources/js
routes/web.php
routes/api.php
tests/Feature
tests/Unit
config/inventory.php
Also create:
README.md
.env.example
prompts/
Avoid unnecessary folders and duplicate Laravel conventions.
13. MANDATORY PROMPT LOG
This is a compulsory assignment requirement.
Create a folder named:
prompts
Inside it, create:
README.md
001-master-prompt.md
Save this entire master prompt word-for-word into:
prompts/001-master-prompt.md
Do not summarize, shorten, or rewrite it.
Log every subsequent prompt
Whenever I provide another prompt for:
Backend development.
Frontend development.
Bug fixing.
UI improvements.
API corrections.
Testing.
Refactoring.
Any other project modification.
Save that exact prompt word-for-word in the prompts folder.
Maintain chronological numbering:
001-master-prompt.md
002-backend-implementation.md
003-frontend-implementation.md
004-testing-and-validation.md
005-bug-fixes.md
These are examples of filenames. Create files only for prompts actually used.
Rules:
Preserve exact wording.
Maintain chronological order.
Never fabricate prompts.
Never omit prompts.
Never replace the original prompt with a summary.
Keep the prompt log updated throughout development.
Explain the prompt logging structure in prompts/README.md.
14. README DOCUMENTATION
Create a complete root-level README.md containing:
Project overview.
Project objectives.
Technology stack.
System requirements.
Installation instructions.
Environment configuration.
Database setup.
Migration instructions.
Seeder instructions.
How to run the Laravel application.
How to run the queue worker.
API documentation.
Sample request and response.
Database relationships.
Inventory synchronization explanation.
Tax and total calculation explanation.
Testing instructions.
Assumptions and limitations.
Prompt log location.
Include .env.example with placeholder configuration only.
Never commit actual credentials or the .env file.
15. DEVELOPMENT RULES
Before development:
Inspect the existing project directory.
Check PHP and Composer versions.
Check Laravel version.
Check database availability.
Understand the existing project before modifying files.
During development:
Do not overwrite working files unnecessarily.
Do not create a second Laravel project if one already exists.
Use MySQL for the intended application.
Do not use hardcoded data as the actual database.
Do not hardcode financial calculations.
Do not trust frontend pricing or stock values.
Implement server-side validation.
Use transactions and row locking.
Dispatch jobs after commit.
Keep code modular.
Avoid unnecessary complexity.
Do not leave non-functional buttons.
Do not use fake dashboard statistics.
Do not expose credentials.
Document assumptions.
Test important features.
Fix actual errors instead of hiding them.
16. DEVELOPMENT PHASES
Complete the application in the following order.
Phase 1: Environment and Database
Inspect project.
Configure MySQL.
Create migrations.
Create models and relationships.
Create factories and seeders.
Run migrations and seeders.
Verify database.
Phase 2: Backend
Implement services.
Implement validation.
Implement order creation.
Implement tax calculations.
Implement transactional inventory updates.
Implement row locking.
Implement all three APIs.
Phase 3: Queue
Create confirmation job.
Configure queue.
Dispatch after commit.
Verify log output.
Phase 4: Frontend
Dashboard.
Products.
Customers.
Billing.
Orders.
Invoice.
Inventory.
Connect all pages to the actual backend.
Phase 5: Testing
Run all tests.
Test API endpoints.
Test successful orders.
Test insufficient stock.
Test inventory synchronization.
Test queue.
Test frontend functionality.
Fix errors.
Phase 6: Documentation and Submission Preparation
Complete README.
Verify environment example.
Verify prompt log.
Check project structure.
Check Git status.
Ensure no credentials are included.
Prepare the private GitHub repository.
17. GITHUB REQUIREMENTS
The completed Laravel codebase must be ready for a private GitHub repository.
Include:
Complete source code.
Database migrations.
Models.
Controllers.
Services.
Jobs.
APIs.
Frontend.
Tests.
Seeders.
README.
Prompt log.
Do not push the repository or share it with anyone unless I explicitly authorize you.
Do not make the repository public.
18. FINAL ACCEPTANCE CHECKLIST
Before declaring the project complete, verify:
Database
All five tables created.
Relationships working.
Foreign keys and constraints working.
Factories and seeders working.
Backend
All three APIs working.
Backend financial calculations correct.
Customer reuse working.
Order number unique.
Product snapshots stored.
Validation working.
Inventory
Stock deduction working.
Insufficient stock rejected.
No partial transactions.
Row locking implemented.
Shared inventory across counters working.
Queue
Job created.
Dispatch after commit.
Queue worker processes job.
Confirmation details logged.
Frontend
Dashboard working.
Product management working.
Customer management working.
Billing screen working.
Multiple products supported.
Order history working.
Invoice working.
Low-stock screen working.
Responsive layout.
All important buttons functional.
Testing and Documentation
Tests executed.
Failures fixed.
README completed.
.env.example included.
Prompt log complete.
No secrets committed.
Private GitHub repository ready.
19. FINAL EXECUTION INSTRUCTION
Start by inspecting the existing Laravel environment and project directory.
Then implement the complete application through all six development phases.
Do not stop after creating the database, API, or basic dashboard.
Ensure that all mandatory features are implemented and integrated.
Prioritize:
Correct database structure.
Reliable order creation.
Accurate financial calculations.
Shared inventory synchronization.
Prevention of overselling.
Proper queued job implementation.
Complete frontend integration.
Meaningful automated testing.
Accurate documentation and prompt logging.
At the end, provide a completion report with:
Implemented features.
Database tables and relationships.
API endpoints.
Inventory synchronization implementation.
Queue implementation.
Tests actually executed and their results.
Completed frontend screens.
Setup and execution commands.
Prompt log location.
Remaining issues or limitations.
Do not claim anything is completed or tested unless it has actually been implemented and verified.
Begin with Phase 1. Continue through every phase and do not skip any mandatory assignment requirement.
