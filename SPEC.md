# SM Cloud POS & Multi-Shop SaaS - System Specification (SPEC.md)

## 1. System Overview
**SM Cloud POS** is an enterprise-grade, multi-tenant SaaS and point-of-sale (POS) management ecosystem built on Laravel. The platform caters to single-shop retailers, multi-branch retail chains, wholesalers, service centers, and e-commerce merchants.

### Core Value Propositions
- **Multi-Tenant & Multi-Branch Architecture**: True multi-tenant subscription model with granular branch-level inventory, catalog isolation, and role-based permissions.
- **High-Speed Counter POS**: Sub-second barcode scanning, dual-unit conversion (e.g. kg/gm), product variation matrices, batch/serial tracking, cash drawer registers, and digital receipts.
- **Omnichannel E-Commerce & Courier Hub**: Integrated landing page funnels, automated courier booking (Pathao, Steadfast, RedX), automated COD reconciliation, and Meta Conversions API (CAPI).
- **Fraud Shield & Cart Recovery**: Return rate risk scoring, customer blacklist, IP/phone verification, and automated abandoned cart recovery via SMS/WhatsApp.
- **Enterprise Service & Warranty Hub**: Complete lifecycle tracking for equipment repair, warranty claims, supplier RMAs, and technician job sheets.
- **Integrated CRM & HRM**: Lead management, RFM customer segmentation, automated greeting & due collection triggers, employee attendance, and payroll generation.

---

## 2. Technology Stack & Dependencies

### Backend
- **Framework**: Laravel 10.x (PHP 8.1 - 8.3+)
- **Authentication & Scaffolding**: Laravel Jetstream, Laravel Sanctum
- **Background Jobs & Scheduling**: Laravel Queue Workers, Task Scheduler
- **Key Packages**:
  - `barryvdh/laravel-dompdf`: PDF generation for invoices, barcodes, and reports
  - `picqer/php-barcode-generator`: Real-time Code128 / EAN13 barcode generation
  - `phpoffice/phpspreadsheet`: Excel import/export for products, stock, and ledgers
  - `adnsms/adnsms`: Bulk SMS gateway integration for Bangladesh carriers
  - `spatie/laravel-backup`: Automated database and asset snapshots

### Frontend & UI
- **CSS Framework**: Tailwind CSS 3.x + Custom Theme Extensions (Material Design tokens)
- **Component Libraries**: Livewire 3.x, Alpine.js
- **Iconography**: Google Material Symbols Outlined, FontAwesome / LineAwesome
- **Charts & Data Visualization**: Chart.js, ApexCharts

---

## 3. Architecture & Multi-Tenancy

```mermaid
graph TD
    A[Public SaaS Landing & Pricing] --> B[SaaS Registration & Tenant Onboarding]
    B --> C[Tenant Database Isolation / Context]
    C --> D[Super Admin / Headquarters]
    D --> E[Branch 1: Main Outlet]
    D --> F[Branch 2: Warehouse / Hub]
    D --> G[Branch N: Franchise]
    E --> H[Counter POS Billing]
    E --> I[Branch Stock & Purchases]
    F --> J[Central Distribution & Transfers]
    G --> K[Counter POS & Service Center]
```

### Multi-Tenancy & Branch Scoping Rules
1. **Tenant Isolation**: Handled via `SaasTenant`, `IdentifyTenant` middleware, and tenant-scoped database sessions.
2. **Branch Product Assignment**: Products created or assigned to specific branches (`BranchProduct`, `BranchCategory`, `BranchBrand`, `BranchRack`). Invoices and purchase searches strictly query branch-accessible stock.
3. **Branch Switching**: Cashiers and managers can operate in their assigned branch session stored in the authenticated user's session context (`active_branch_id`).

---

## 4. Module Specifications

### 4.1 Product Catalog & Dual-Unit Inventory Engine
- **Item Categorization**: Category, Subcategory, Brand, Racks/Shelves.
- **Product Variations**: Matrix generator supporting Colors, Sizes, Weights, Flavors, and Custom Attributes with distinct SKU, barcode, purchase price, and selling price.
- **Dual-Unit Fractional Engine**:
  - Primary & secondary units with custom conversion multipliers (e.g., 1 KG = 1000 GM, 1 Box = 24 PCS).
  - Dual-unit quantity inputs on Purchase, POS checkout, and Stock reports.
- **Serial & IMEI Tracking**: Individual serial number logging for electronic devices and mobile phones from purchase to customer warranty claim.
- **Stock Audit & Adjustments**: Physical vs. system count reconciliation with automated variance ledgering (`StockAudit`, `AdjustStock`).

### 4.2 Counter POS (Point of Sale)
- **Layout**: High-speed touch + keyboard friendly layout with quick categories, search autocomplete, hold/park cart tickets, and barcode scanner auto-focus.
- **Payment Tenders**: Split payments across Cash, bKash, Nagad, Upay, Visa/Mastercard, Bank Transfer, and Customer Credit.
- **Cashier Shifts & Cash Drawer**: Shift opening float, shift closing cash count, variance tracking, and handover reports (`CashierShift`).
- **Discounts & Promotions**:
  - Customer discount groups (VIP, Wholesaler, Regular).
  - Retail promotions (BOGO, percentage off, fixed discounts, min-spend tiers).
  - Promo coupons with usage caps and validity periods (`RetailCoupon`, `RetailPromotion`).
- **Receipts**: 80mm/58mm thermal receipts, A4 tax invoices, and QR-code digital receipts (`DigitalReceiptController`).

### 4.3 Purchasing, Supplier Ledger & Requisitions
- **Purchase Requisitions**: Branch staff submit requisitions with target branch approval workflows (`PurchaseRequisition`).
- **Purchase Orders**: Multi-item vendor purchases with transport costs, VAT, supplier discounts, and cash/bank payment allocations.
- **Supplier Claims & RMA**: Product returns to suppliers with replacement and credit adjustment logs (`SupplierClaim`, `ReturnPurchase`).

### 4.4 E-Commerce, Landing Pages & Courier Logistics
- **Landing Page Funnel Builder**: Dynamic single-product checkout landing pages with custom headlines, review carousels, and 1-click checkout form (`LandingPage`).
- **Courier API Integrations**:
  - Direct integration with **Steadfast**, **Pathao**, and **RedX**.
  - One-click parcel booking, label printing, live tracking webhooks, and automated delivery status sync (`CourierBooking`, `CourierWebhookLog`).
- **COD Reconciliation Hub**: Automatic calculation of delivered amounts, courier commissions, COD fee deductions, and bank payout matching (`CourierCodReconciliation`).
- **Meta Conversions API (CAPI)**: Server-side event dispatching for `PageView`, `ViewContent`, `InitiateCheckout`, and `Purchase` (`MetaCapiEvent`).

### 4.5 Fraud Shield & Call Center CRM
- **Fraud Shield**: Real-time delivery success rate calculation across Bangladeshi delivery networks. Flagging high-return numbers and suspicious multi-orders (`CustomerBlacklist`, `FraudRule`, `FraudCheckLog`).
- **Call Center Hub**: Order confirmation workflow, call status tagging (Confirmed, Cancelled, Fake, Unreachable), and customer follow-up scheduler (`OrderCallLog`, `OrderFollowUp`).
- **Abandoned Cart Recovery**: Real-time logging of dropped checkout forms with automated SMS/WhatsApp cart recovery links (`AbandonedCart`, `CartRecoveryLog`).

### 4.6 Service Center & Warranty Management
- **Service Job Cards**: Customer equipment reception, issue diagnostic logging, estimated costs, and customer approval (`ServiceReceive`).
- **Parts Requisition & Labor Billing**: Direct deduction of repair components from inventory and generation of comprehensive repair invoices (`ServiceInvoice`).
- **Warranty Claims & RMA**: Serial-based warranty validation, supplier RMA routing, replacement tracking, and customer handover delivery (`WarrantyClaim`, `WarrantyDelivery`).

### 4.7 CRM & Omnichannel Marketing
- **Lead & Deal Pipelines**: Kanban stages for sales opportunities with target amounts and probability (`CrmLead`, `CrmDeal`).
- **Customer Segmentation**: Automatic categorization based on RFM (Recency, Frequency, Monetary) and Customer Lifetime Value (CLV).
- **Automated Messaging**: Dynamic templates for order confirmation, delivery dispatch, birthday greetings, and due recovery reminders via SMS and WhatsApp API.

### 4.8 Accounts, Banking & Financial Reporting
- **Chart of Accounts**: Bank Accounts, Mobile Wallets (bKash/Nagad Merchant), Cash Drawers.
- **Double-Entry Transactions**: Real-time ledger entries for Sales, Cost of Goods Sold (COGS), Expenses, Supplier Payments, and Owner Equity (`Transaction`, `BankTransaction`).
- **Financial Statements**: Real-time Balance Sheet, Profit & Loss Statement, Cash Flow Statement, and Daily Sales Registers.

---

## 5. Database Schema & Key Entities

```
+-----------------------------------------------------------------------------------+
|                                 CORE ENTITIES                                     |
+----------------------+--------------------+-------------------+-------------------+
| SaasTenant           | Branch             | User / Role       | Customer          |
| Product              | ProductVariation   | Unit              | SerialNumber      |
| Invoice              | InvoiceItem        | Purchase          | PurchaseItem      |
| CourierBooking       | CourierReconcile   | LandingPage       | FraudCheckLog     |
| ServiceReceive       | ServiceInvoice     | WarrantyClaim     | CashierShift      |
| BankAccount          | BankTransaction    | Expense           | Employee / Salary |
+----------------------+--------------------+-------------------+-------------------+
```

### Entity Relationships
- `SaasTenant` 1 ── * `Branch`
- `Branch` 1 ── * `User`
- `Branch` * ── * `Product` (via `BranchProduct`)
- `Invoice` 1 ── * `InvoiceItem`
- `Invoice` 1 ── 1 `CourierBooking`
- `Product` 1 ── * `ProductVariation`
- `Product` 1 ── * `SerialNumber`
- `Customer` 1 ── * `Invoice`
- `Customer` 1 ── * `CrmTicket`

---

## 6. Security, Permissions & Compliance

- **Role-Based Access Control (RBAC)**: Custom roles with modular permissions (`Permission` middleware checking `view`, `create`, `edit`, `delete` across every feature module).
- **Audit Logging**: Comprehensive activity logger (`ActivityLogController`, `InvoiceEditLog`) capturing user actions, IP addresses, edited values, and timestamps.
- **Data Protection**: CSRF validation on all postbacks, parameterized Eloquent ORM queries, rate-limited login endpoints, and sanitized inputs.

---

## 7. Deployment & Environment Setup

### Prerequisites
- PHP >= 8.1 (Extensions: `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `gd`, `json`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `zip`)
- MySQL >= 8.0 or MariaDB >= 10.4
- Composer >= 2.x
- Node.js >= 18.x & NPM

### Setup Commands
```bash
# 1. Install PHP dependencies
composer install --optimize-autoloader --no-dev

# 2. Environment configuration
cp .env.example .env
php artisan key:generate

# 3. Database migrations & seeders
php artisan migrate --seed

# 4. Storage symlink & cache optimization
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 5. Build frontend assets
npm install
npm run build
```

---

## 8. Version History & Changelog
- **v2.5.0** (October 2026): Added dual-unit fractional calculation in POS/Purchase, modernized official payment method vector branding, synchronized stock reports with branch isolation, and updated courier COD reconciliation logic.
- **v2.0.0**: Integrated multi-tenant SaaS billing, automated fraud shield scoring, and Meta Conversions API (CAPI).
- **v1.0.0**: Initial release of multi-branch retail POS, inventory, and accounting system.
