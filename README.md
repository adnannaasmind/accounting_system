# Laravel Accounting System

A complete multi-tenant accounting system built with Laravel 12, implementing best practices for performance, data integrity, and multi-tenancy.

## Features

### 1. **Optimized Dashboard for Large Datasets (10,000+ Orders)**

The dashboard is optimized to handle large datasets efficiently:

- **Eager Loading**: Uses `with()` to prevent N+1 query problems
- **Pagination**: Loads only 50 orders per page instead of all records
- **Caching**: Statistics are cached for 5 minutes
- **Indexed Queries**: Uses indexed columns (`company_id`, `order_date`) for faster queries
- **Selective Columns**: Only selects necessary columns instead of `SELECT *`

**Implementation**: `app/Http/Controllers/DashboardController.php`

### 2. **Database Transactions for Account Transfers**

Account transfers ensure both debit and credit entries succeed or fail together:

- Uses Laravel's `DB::beginTransaction()`, `DB::commit()`, and `DB::rollBack()`
- Locks accounts with `lockForUpdate()` to prevent concurrent modifications
- Validates account balances and active status before transfer
- Creates both ledger entries atomically
- Updates account balances correctly based on account type

**Implementation**: `app/Services/AccountTransferService.php`

### 3. **Ledger Entry Protection (Soft Deletes Only)**

Ledger entries cannot be permanently deleted - only reversed:

- **Observer Pattern**: `LedgerEntryObserver` prevents hard deletion
- **Soft Deletes**: Uses Laravel's SoftDeletes trait
- **Reversal Mechanism**: Creates opposite entries instead of deletion
- **Audit Trail**: Maintains complete history of all entries

**Implementation**: 
- `app/Observers/LedgerEntryObserver.php`
- `app/Services/LedgerEntryService.php`
- `app/Models/LedgerEntry.php`

### 4. **Multi-Tenant SaaS Architecture**

Complete isolation of data per company:

- **Company Model**: Each company has isolated data
- **Company-User Relationship**: Users can belong to multiple companies
- **Global Scoping**: Middleware sets company context for queries
- **Indexed Queries**: All tables have `company_id` with indexes

**Implementation**: 
- `app/Models/Company.php`
- `app/Http/Middleware/SetCompanyContext.php`
- All models use `company_id` foreign key

## Installation

1. **Clone or install Laravel project**:
   ```bash
   composer install
   ```

2. **Setup environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Configure database** (SQLite is configured by default):
   ```env
   DB_CONNECTION=sqlite
   DB_DATABASE=database/database.sqlite
   ```

4. **Run migrations**:
   ```bash
   php artisan migrate
   ```

5. **Seed database**:
   ```bash
   php artisan db:seed
   ```

   This creates:
   - Test user (email: `test@example.com`, password: `password`)
   - 2 Companies
   - 8 Accounts per company
   - 20 Customers per company
   - 100 Orders per company (with items)

6. **Start development server**:
   ```bash
   php artisan serve
   ```

7. **Login**: Visit `http://localhost:8000` and login with:
   - Email: `test@example.com`
   - Password: `password`

## Database Schema

### Core Tables

- **companies**: Multi-tenant companies
- **company_user**: Pivot table for user-company relationships
- **accounts**: Chart of accounts (asset, liability, equity, revenue, expense)
- **customers**: Customer records per company
- **orders**: Order records with customer relationships
- **order_items**: Items within each order
- **ledger_entries**: All accounting entries (with soft deletes)
- **account_transfers**: Transfer records linking debit/credit entries

## Key Components

### Models

All models are in `app/Models/`:
- `Company.php` - Multi-tenant company
- `Account.php` - Chart of accounts
- `Customer.php` - Customer records
- `Order.php` - Orders with relationships
- `OrderItem.php` - Order line items
- `LedgerEntry.php` - Accounting entries (soft deletes enabled)
- `AccountTransfer.php` - Transfer transactions

### Services

- `AccountTransferService.php` - Handles money transfers with transactions
- `LedgerEntryService.php` - Handles ledger entry reversals

### Controllers

- `DashboardController.php` - Optimized dashboard with pagination and caching
- `AccountTransferController.php` - Account transfer management
- `LedgerEntryController.php` - Ledger entry management (read-only, reversal only)

### Middleware

- `SetCompanyContext.php` - Sets current company from session

## Usage Examples

### Create Account Transfer

```php
use App\Services\AccountTransferService;

$transferService = new AccountTransferService();

$transfer = $transferService->transfer(
    companyId: 1,
    fromAccountId: 1,
    toAccountId: 2,
    amount: 1000.00,
    description: 'Payment for services',
    userId: 1
);
```

### Reverse Ledger Entry

```php
use App\Services\LedgerEntryService;

$ledgerService = new LedgerEntryService();
$entry = LedgerEntry::find(1);

$reversal = $ledgerService->reverseEntry($entry, userId: 1);
```

## Testing with Large Datasets

To test with 10,000 orders:

1. Update `OrderSeeder.php`:
   ```php
   $orderCount = 10000; // Change from 100 to 10000
   ```

2. Run seeder:
   ```bash
   php artisan db:seed --class=OrderSeeder
   ```

3. Dashboard will automatically paginate and cache results.

## Routes

- `GET /` - Dashboard (optimized orders list)
- `GET /transfers` - List account transfers
- `GET /transfers/create` - Create new transfer
- `POST /transfers` - Store transfer (with transaction)
- `GET /ledger` - List ledger entries
- `POST /ledger/{id}/reverse` - Reverse a ledger entry

## Security & Data Integrity

1. **Soft Deletes**: Ledger entries use soft deletes - never permanently deleted
2. **Transaction Safety**: All transfers use database transactions
3. **Observer Protection**: Observer prevents hard deletion of ledger entries
4. **Multi-Tenant Isolation**: All queries scoped by company_id
5. **Input Validation**: All forms validate input data

## Performance Optimizations

1. **Eager Loading**: `with()` prevents N+1 queries
2. **Pagination**: Limits data loaded per page
3. **Caching**: Statistics cached for 5 minutes
4. **Database Indexes**: All foreign keys and commonly queried columns indexed
5. **Selective Columns**: Only necessary columns selected

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
