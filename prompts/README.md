# Prompt Log

This folder maintains an exact, chronological record of every prompt used during the development of the **Store Order & Inventory Mini-System**.

## Logging Rules

- Every prompt is saved word-for-word without summarizing, shortening, or rewriting.
- Files are numbered chronologically using a three-digit prefix (`001-`, `002-`, `003-`, ...).
- Only prompts actually provided during development are logged.

## Logged Prompts

### Master Prompt (Core Requirements)

| # | File | Description |
|---|------|-------------|
| 001 | [`001-master-prompt.md`](./001-master-prompt.md) | Complete Master Prompt for end-to-end Store Order & Inventory Mini-System |

### Additional Prompts (Features Beyond Master Prompt)

| # | File | Description |
|---|------|-------------|
| 002 | [`002-auth-roles-images-pos.md`](./002-auth-roles-images-pos.md) | Product images, neat POS UI, authentication, RBAC (Super Admin, Manager, Biller), full CRUD, and Sales Overview by biller |
| 003 | [`003-order-confirmation-email-question.md`](./003-order-confirmation-email-question.md) | Confirmation of simulated order confirmation email via database queue & log without SMTP |
| 004 | [`004-login-branding-discount-payments.md`](./004-login-branding-discount-payments.md) | Clean "Retail Store" login page with password eye toggle, discount, cash/change, partial and pending payments in POS |
| 005 | [`005-login-credentials-readme.md`](./005-login-credentials-readme.md) | Verify seeded login credentials, list with passwords, and document in README.md |
| 006 | [`006-default-no-image.md`](./006-default-no-image.md) | Single default `"No Image"` placeholder when a product has no image |
| 007 | [`007-document-additional-features.md`](./007-document-additional-features.md) | Document all additional features beyond the Master Prompt in README.md and prompts/README.md |
| 008 | [`008-remove-pos-preset-buttons.md`](./008-remove-pos-preset-buttons.md) | Remove Exact / 50% / Pending quick preset buttons from POS billing cart |
| 009 | [`009-deep-brown-ui-theme.md`](./009-deep-brown-ui-theme.md) | Deep brown primary theme, Plus Jakarta Sans 400 weight, 5–10px border radius, gradient buttons, and responsive UI |
| 010 | [`010-biller-pos-only-and-counter-assignment.md`](./010-biller-pos-only-and-counter-assignment.md) | Biller-only POS mode without sidebar, strict POS route isolation, and Super Admin counter assignment per biller |
| 011 | [`011-readme-and-full-verification.md`](./011-readme-and-full-verification.md) | Complete README with installation steps, project overview, and full end-to-end verification |
| 012 | [`012-default-image-invoice-next-order-4col-pos.md`](./012-default-image-invoice-next-order-4col-pos.md) | Remove seeded SVG product images in favor of single default placeholder, redirect billing to invoice with Next Order button, and 4 products per row in POS |
| 013 | [`013-resolve-readme-conflict-and-update.md`](./013-resolve-readme-conflict-and-update.md) | Resolve README.md merge conflict and update with existing structure plus all additionally implemented features |
