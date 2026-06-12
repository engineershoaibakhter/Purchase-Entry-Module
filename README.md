# Purchase Entry Module - Complete Project Guide

## Project Overview

This is a **Laravel 11 + Livewire + Alpine.js** Purchase Entry Module with role-based access control, dynamic form validation, and legacy data migration capabilities.

### Key Features
- ✅ **Dynamic Purchase Form** with Livewire real-time validation
- ✅ **Role-Based Access Control** (Admin & User roles)
- ✅ **Legacy Data Migration** with duplicate prevention
- ✅ **Responsive UI** with professional styling
- ✅ **Database Relationships** (Items → Brands → Purchases → PurchaseItems)
- ✅ **Transaction-based operations** for data integrity

---

## Prerequisites & Installation

### System Requirements
- **PHP**: 8.2+
- **MySQL**: 5.7+
- **Node.js**: 18+
- **Composer**: Latest version

### Step 1: Clone & Setup

```bash
cd e:\1052023\practice\herd\purchase-module
composer install
npm install
npm run build
```

### Step 2: Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=purchase_db
DB_USERNAME=root
DB_PASSWORD=  # Leave empty if no password
```

### Step 3: Start MySQL Server (IMPORTANT!)

**On Windows:**
```powershell
# If MySQL is installed as a service
net start MySQL80

# OR using MySQL Command Line Client
mysqld --console
```

**Verify MySQL is running:**
```bash
mysql -u root
```

### Step 4: Run Database Migrations

```bash
php artisan migrate --seed
```

This will:
- Create all required tables (items, brands, purchases, purchase_items)
- Add `role` column to users table
- Seed with test data:
  - **Admin User**: admin@example.com / password
  - **Regular User**: test@example.com / password
  - 5 Sample Items: Sugar, Salt, Rice, Flour, Oil
  - 5 Sample Brands: ABC, CBA, Premium, Budget, Elite

### Step 5: Start Development Server

```bash
# In one terminal
php artisan serve

# In another terminal (optional, for CSS/JS compilation)
npm run dev
```

**Access the application:** http://127.0.0.1:8000

---

## Database Schema

### Tables Structure

```
┌─────────────────────┐
│      users          │
├─────────────────────┤
│ id (PK)            │
│ name               │
│ email              │
│ password           │
│ role (admin/user)  │ ← NEW COLUMN
│ timestamps         │
└─────────────────────┘

┌─────────────────┐
│     items       │
├─────────────────┤
│ id (PK)        │
│ name (unique)  │
│ timestamps     │
└─────────────────┘

┌─────────────────┐
│     brands      │
├─────────────────┤
│ id (PK)        │
│ name (unique)  │
│ timestamps     │
└─────────────────┘

┌──────────────────────┐
│    purchases         │
├──────────────────────┤
│ id (PK)             │
│ total (decimal)     │
│ timestamps          │
└──────────────────────┘
         ↓
    (1 to many)
         ↓
┌────────────────────────────┐
│   purchase_items           │
├────────────────────────────┤
│ id (PK)                   │
│ purchase_id (FK)          │
│ item_id (FK)              │
│ brand_id (FK)             │
│ qty (int)                 │
│ price (decimal)           │
│ timestamps                │
└────────────────────────────┘
```

---

## File Structure & Explanation

### Directory Overview

```
purchase-module/
├── app/
│   ├── Models/
│   │   ├── User.php              # User model with role support
│   │   ├── Purchase.php          # Purchase model with items relationship
│   │   ├── PurchaseItem.php      # PurchaseItem model with relationships
│   │   ├── Item.php              # Item model
│   │   └── Brand.php             # Brand model
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── PurchaseController.php           # CRUD operations
│   │   │   └── LegacyMigrationController.php    # Data migration logic
│   │   └── Middleware/
│   │       └── CheckRole.php      # Role-based access control
│   ├── Livewire/
│   │   └── PurchaseForm.php       # Dynamic form with validation
│   └── Providers/
│       └── AppServiceProvider.php # Gate definitions for auth
├── database/
│   ├── migrations/
│   │   ├── 2026_06_11_154324_purchase_db.php        # Main tables
│   │   └── 2026_06_11_154400_add_role_to_users.php # User role column
│   └── seeders/
│       └── DatabaseSeeder.php     # Test data seeding
├── resources/
│   └── views/
│       ├── purchases/
│       │   ├── index.blade.php    # List all purchases (responsive table)
│       │   ├── create.blade.php   # Create purchase form
│       │   └── edit.blade.php     # Edit purchase form
│       └── livewire/
│           └── purchase-form.blade.php  # Dynamic form component
└── routes/
    └── web.php                    # Route definitions with auth & role checks
```

### Key Files Explanation

| File | Purpose |
|------|---------|
| `PurchaseController.php` | Handles CRUD operations with role authorization |
| `PurchaseForm.php` | Livewire component for form with real-time validation |
| `LegacyMigrationController.php` | Migrates legacy data into normalized structure |
| `purchase_db.php` | Migration creating all tables |
| `add_role_to_users.php` | Adds role column for role-based access |

---

## Usage Guide

### 1. Login as Admin

```
Email: admin@example.com
Password: password
```

### 2. Create a Purchase

1. Click **➕ New Purchase**
2. Select Item, Brand, Qty, Price
3. Click **+ Add Row** to add multiple items
4. Total calculates automatically
5. Click **➕ Create Purchase**

### 3. Edit a Purchase

1. Click **✎ Edit** button on table
2. Modify quantities or prices
3. Click **✎ Update Purchase**

### 4. Delete a Purchase

1. Click **✕ Delete** button
2. Confirm deletion

### 5. Run Legacy Data Migration

1. Click **⚡ Run Legacy Migration**
2. Legacy data is imported and normalized
3. No duplicates created (idempotent)

### 6. Login as Regular User

```
Email: test@example.com
Password: password
```

As a regular user:
- ✅ Can view all purchases
- ❌ Cannot create, edit, or delete
- ❌ Cannot run migrations

---

## Access Control Rules

### Admin Role
- **Route Access**: All purchase routes (create, store, edit, update, destroy)
- **Migration**: Can run legacy data migration
- **UI**: Sees "New Purchase" button and edit/delete options

### User Role
- **Route Access**: Only `purchases.index` (view all)
- **UI**: Sees "View Only" label, no edit/delete buttons

**Implementation:**
- Gate in `AppServiceProvider.php`: `admin-only`
- Middleware in `routes/web.php`: `role:admin`
- Blade directives: `@can('admin-only')`

---

## Legacy Data Migration

### How It Works

```php
$legacyPurchases = [
    ['item_name' => 'Sugar', 'brand_name' => 'ABC', 'qty' => 10, 'price' => 100],
    ['item_name' => 'Salt', 'brand_name' => 'CBA', 'qty' => 8, 'price' => 200],
];
```

**Process:**
1. Find or create item by name (prevents duplicates)
2. Find or create brand by name (prevents duplicates)
3. Check if purchase_item already exists (idempotent)
4. Create purchase record with calculated total
5. Link purchase_item to purchase
6. All operations in transaction for data consistency

**Result:** No duplicate data, safe to run multiple times

---

## Form Validation

### Real-time Validation

- **Item**: Required, must exist in database
- **Brand**: Required, must exist in database
- **Quantity**: Required, minimum 1
- **Price**: Required, non-negative decimal

### Duplicate Prevention

- Prevents duplicate item+brand combinations in single purchase
- Validation message: "Duplicate item+brand combination not allowed"

### Total Calculation

- Automatically calculates: Qty × Price
- Updates in real-time as user modifies values
- Displayed prominently at bottom of form

---

## Role-Based Routes

```
GET    /purchases                  → View all (authenticated users)
GET    /purchases/create           → Create form (admin only)
POST   /purchases                  → Store purchase (admin only)
GET    /purchases/{id}/edit        → Edit form (admin only)
PUT    /purchases/{id}             → Update purchase (admin only)
DELETE /purchases/{id}             → Delete purchase (admin only)
POST   /legacy-migrate             → Run migration (admin only)
```

---

## Troubleshooting

### Error: "SQLSTATE[HY000] [2002] No connection could be made"

**Cause:** MySQL server is not running

**Solution:**
```powershell
# Start MySQL service
net start MySQL80

# OR start mysqld directly
"C:\Program Files\MySQL\MySQL Server 8.0\bin\mysqld" --console
```

### Error: "No migrations found"

**Solution:**
```bash
php artisan migrate --refresh
php artisan migrate --seed
```

### Error: "Duplicate entry for key 'name'"

**Cause:** Item or Brand name already exists

**Solution:**
- Items and Brands have unique names
- Use existing items/brands or change the name

### Form not submitting

**Check:**
1. All required fields filled
2. Quantity >= 1
3. Price >= 0
4. No duplicate item+brand combinations

---

## Assumptions & Design Decisions

1. **Single Item per Row**: Each purchase row = one item + one brand combination
2. **Quantity as Integer**: No partial quantities
3. **Price as Decimal**: Stores up to 2 decimal places
4. **Total Auto-calculated**: Not user-entered (prevents discrepancies)
5. **Role-based Not Granular**: Only Admin vs User (not resource-specific)
6. **Session-based Auth**: Laravel default authentication
7. **Transactions for Integrity**: All DB operations wrapped in transactions

---

## Testing Checklist

- [ ] Admin can create purchase with multiple items
- [ ] Admin can edit existing purchase
- [ ] Admin can delete purchase with confirmation
- [ ] Admin can run legacy migration
- [ ] Regular user can view purchases
- [ ] Regular user cannot access create/edit/delete
- [ ] Form validates required fields
- [ ] Duplicate item+brand prevented
- [ ] Total calculates correctly
- [ ] Legacy data migrates without duplicates

---

## Additional Resources

- **Laravel Docs**: https://laravel.com/docs
- **Livewire Docs**: https://livewire.laravel.com
- **Alpine.js Docs**: https://alpinejs.dev

---

## Support

For issues or questions, please refer to the included documentation files or check the specific error in the error trace.
