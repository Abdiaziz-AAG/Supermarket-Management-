# Nasiye Shop — POS (Bootstrap 5 + PHP + MySQL)

## Setup (Local)
1. Create DB & tables:
   - Open phpMyAdmin or MySQL client and run `db.sql`.
2. Put this folder (nasiye_pos) inside your local server root (e.g., `htdocs` for XAMPP).
3. Start Apache & MySQL.
4. Open `http://localhost/nasiye_pos/`
5. Login: **admin / admin123** (change it in DB).

## Pages
- `dashboard.php` — summary cards + 7-day sales chart
- `products.php` — product CRUD + search/filter
- `pos.php` — new sale (scan/type product), receipt preview, **thermal 80mm print**
- `sales.php` — sales list + filter + print past receipts
- `settings.php` — shop info, currency, tax

## Printing
- POS receipt uses **@media print** to force 80mm paper.
- For A4 invoice you can duplicate `print_receipt.php` template and adjust `@page size:A4`.

## Notes
- USB barcode scanners work like keyboard input on the POS page.
- Camera barcode scanning can be added with QuaggaJS/ZXing; add their JS and bind to the scan input.
