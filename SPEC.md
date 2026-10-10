# SM Cloud POS & Multi-Shop SaaS - System Specification (SPEC.md)

## 1. System Overview
**SM Cloud POS** is an enterprise-grade, multi-tenant SaaS and Point-of-Sale (POS) management ecosystem built on Laravel. The platform caters to single-shop retailers, multi-branch retail chains, wholesalers, service centers, and e-commerce merchants.

### Core Architectural Principles
- **Zero-Discrepancy Guarantee**: Every inventory movement, price calculation, payment transaction, and customer/supplier ledger follows strict double-entry mathematics and atomic database locks.
- **Multi-Tenant & Multi-Branch Scoping**: Absolute data isolation across tenants and strict branch-level stock, purchase, and POS catalog access control.
- **Sub-Second POS Checkout**: Optimized for high-throughput barcode scanning, dual-unit conversions (kg/gm, liter/ml), variation matrixes, serial tracking, and instant thermal/digital receipting.
- **Bulletproof Financial & Audit Integrity**: Complete prevention of negative mismatch, rounding errors, ghost stock, double-spending, cashier drawer leaks, and unauthorized ledger manipulation.

---

## 2. Technology Stack & Environment

### Backend Framework & Core Packages
- **Framework**: Laravel 10.x (PHP 8.1 - 8.3+)
- **Authentication & Multi-Guard**: Laravel Jetstream, Laravel Sanctum
- **Background Jobs & Scheduling**: Laravel Queue Workers (Redis/Database), Task Scheduler
- **Critical Dependencies**:
  - `barryvdh/laravel-dompdf`: Pixel-perfect thermal (58mm/80mm) and A4 invoice rendering
  - `picqer/php-barcode-generator`: Real-time Code128, EAN13, and QR generation
  - `phpoffice/phpspreadsheet`: Excel import/export with schema validation
  - `adnsms/adnsms`: SMS gateway integration for Bangladesh telecommunication carriers
  - `spatie/laravel-backup`: Automated database, transaction log, and media backups

### Frontend Architecture
- **CSS Engine**: Tailwind CSS 3.x with custom Material Design & Slate color tokens
- **Interactive UI**: Livewire 3.x, Alpine.js, Vanilla JS for hardware/POS scanner hooks
- **Visual Assets & Icons**: Official vector SVGs (bKash, VISA, MasterCard, Amex, Nagad, Upay), Google Material Symbols
- **Charting**: Chart.js, ApexCharts for real-time sales and financial analytics

---

## 3. Architecture & Multi-Tenancy Hierarchy

```mermaid
graph TD
    A[SaaS Super Admin Platform] --> B[Tenant SaaS Subscription & Plan]
    B --> C[Tenant Isolation Context: IdentifyTenant Middleware]
    C --> D[Headquarters / Central Administration]
    D --> E[Branch 1: Flagship Retail Outlet]
    D --> F[Branch 2: Central Distribution Warehouse]
    D --> G[Branch N: Franchise / Sub-outlet]
    E --> H[Counter POS Billing & Cash Drawer]
    E --> I[Branch Inventory & Purchase Requisitions]
    F --> J[Central Inventory & Inter-Branch Transfers]
    G --> K[Counter POS & Local Service Center]
```

### Multi-Tenancy & Branch Isolation Rules
1. **Tenant Isolation**: Handled via `SaasTenant` records, tenant subdomains/paths, and `IdentifyTenant` middleware. Cross-tenant data leakage is strictly blocked at the Eloquent global scope and controller layer.
2. **Branch Inventory Scoping**:
   - Products, categories, brands, and racks are explicitly mapped via pivot records (`BranchProduct`, `BranchCategory`, `BranchBrand`, `BranchRack`).
   - Invoices, POS searches, and purchase forms strictly query `active_branch_id`. A cashier in Branch A cannot search, view, or sell stock assigned solely to Branch B.
3. **Branch Context Security**: Cashier session context is stored in `session('active_branch_id')` and validated on every write request against `UserBranch` access permissions.

---

## 4. Zero-Discrepancy Inventory & Stock Integrity Engine

### 4.1 The Master Inventory Mathematical Formula
Stock is never stored as an unverified arbitrary number; it is calculated and validated against the immutable lifecycle equation:

$$\text{Available Branch Stock} = \text{Purchases} + \text{Transfers IN} + \text{Sales Returns} + \text{Stock Adjustments (+)} - \left( \text{Sales Invoiced} + \text{Transfers OUT} + \text{Purchase Returns} + \text{Damages} + \text{Stock Adjustments (-)} + \text{Used Buyback Outflows} \right)$$

```
+----------------------------------------------------------------------------------------------------+
|                                    INVENTORY LIFECYCLE AUDIT                                       |
+------------------------------------+----------------------------------+----------------------------+
| TRANSACTION TYPE                   | INVENTORY IMPACT                 | LEDGER RECORD              |
+------------------------------------+----------------------------------+----------------------------+
| Purchase Received                  | (+) INCREMENT Branch Stock       | PurchaseItem               |
| Inter-Branch Transfer (Dispatched) | (-) DECREMENT Source Branch      | TransferItem (In-Transit)  |
| Inter-Branch Transfer (Received)   | (+) INCREMENT Destination Branch | TransferItem (Received)    |
| POS / Online Sale Invoiced         | (-) DECREMENT Branch Stock       | InvoiceItem                |
| Customer Sale Return (Accepted)    | (+) INCREMENT Branch Stock       | ReturnItem                 |
| Supplier Purchase Return (RMA)     | (-) DECREMENT Branch Stock       | ReturnPurchaseItem         |
| Damage / Expiry Logged             | (-) DECREMENT Branch Stock       | DamageItem                 |
| Stock Audit (+ / - Discrepancy)    | (±) ADJUST Branch Stock          | AdjustStockItem            |
+------------------------------------+----------------------------------+----------------------------+
```

### 4.2 Concurrency & Race Condition Prevention
- **Pessimistic Locking (`lockForUpdate()`)**: During checkout or transfer creation, the database record for the target `BranchProduct` is locked within a `DB::transaction` block:
  ```php
  DB::transaction(function () use ($branchId, $items) {
      foreach ($items as $item) {
          $branchProduct = BranchProduct::where('branch_id', $branchId)
              ->where('product_id', $item['product_id'])
              ->lockForUpdate()
              ->firstOrFail();

          if ($branchProduct->stock_quantity < $item['quantity']) {
              throw new \Exception("Stock mismatch: Insufficient stock for product '{$item['name']}'");
          }
          $branchProduct->decrement('stock_quantity', $item['quantity']);
      }
  });
  ```
- **Negative Stock Gatekeeper**: System strictly prevents negative inventory balances. Any attempt to decrement stock below `0.00` results in an atomic rollback and HTTP 422 validation response.

### 4.3 Dual-Unit Fractional Precision Engine
- **Base Unit Normalization**: All stock calculations are normalized into the **Base Primary Unit** with 4 decimal places (`DECIMAL(14, 4)`).
- **Secondary Unit Calculation**:
  $$\text{Normalized Total Qty} = \text{Primary Input (KG)} + \left( \frac{\text{Secondary Input (GM)}}{\text{Unit Multiplier (e.g. 1000)}} \right)$$
- **Validation Rules**:
  - `primary_qty >= 0` and `secondary_qty >= 0`.
  - `secondary_qty` cannot exceed the conversion multiplier (e.g. GM cannot be $\ge 1000$ if $1\text{ KG} = 1000\text{ GM}$; it must rollover into $1\text{ KG}$).
  - Price per fractional unit is calculated without cumulative rounding losses:
    $$\text{Line Price} = \left( \text{Primary Qty} \times \text{Unit Price} \right) + \left( \frac{\text{Secondary Qty}}{\text{Unit Multiplier}} \times \text{Unit Price} \right)$$

### 4.4 Product Variations & Serial/IMEI Tracking Integrity
- **Variation Matrix Integrity**:
  - If a product has variations (`has_variation = 1`), sales and stock transactions MUST specify `variation_id`. Parent products without variation cannot be added to cart directly.
  - Each variation maintains distinct barcode, SKU, purchase price, selling price, and stock quantity.
- **Serial / IMEI Validation**:
  - Unique constraint on `serial_numbers.serial_no` within a tenant.
  - When scanning serials in POS:
    1. Must exist in database.
    2. Must have `status = 'in_stock'` and `branch_id = current_branch_id`.
    3. Duplicate scan of the same serial in the same cart is strictly blocked.
    4. Upon invoice completion, serial status transitions atomically to `'sold'` with `invoice_id` link.

---

## 5. Counter POS & Financial Calculation Specification

```mermaid
flowchart TD
    A[Scan Product Barcode / Search] --> B[Lock Branch Product & Validate Stock]
    B --> C[Calculate Line Total: Price x Qty - Line Discount]
    C --> D[Aggregate Subtotal = Sum of Line Totals]
    D --> E[Apply Discount: Promo / Coupon / Group]
    E --> F[Calculate VAT/Tax + Shipping Cost]
    F --> G[Compute Grand Total = Subtotal - Discount + Tax + Shipping]
    G --> H[Input Payment Tenders: Cash / bKash / Card]
    H --> I{Paid Amount >= Grand Total?}
    I -- Yes --> J[Change Return = Paid - Grand Total, Due = 0]
    I -- No --> K[Due Amount = Grand Total - Paid, Customer Required]
    J --> L[Atomic DB Commit: Invoices, Items, Stock, Ledger, Shift, Cash Drawer]
    K --> L
```

### 5.1 Immutable Financial Formulas
Every invoice calculation strictly obeys the following formulas, evaluated to 2 decimal places using `round($amount, 2)`:

1. **Line Total Calculation**:
   $$\text{Line Gross} = \text{Unit Price} \times \text{Quantity}$$
   $$\text{Line Total} = \text{Line Gross} - \text{Line Discount Amount}$$

2. **Invoice Subtotal**:
   $$\text{Subtotal} = \sum_{i=1}^{n} \text{Line Total}_i$$

3. **Invoice Discount**:
   $$\text{Fixed Discount}: \quad \text{Discount} = \min(\text{Input Discount}, \text{Subtotal})$$
   $$\text{Percentage Discount}: \quad \text{Discount} = \text{round}\left(\text{Subtotal} \times \frac{\text{Percentage}}{100}, 2\right)$$
   $$\text{Constraint}: \quad \text{Invoice Discount} \le \text{Subtotal} \quad (\text{Subtotal cannot become negative})$$

4. **Tax / VAT Calculation**:
   $$\text{Tax Exclusive}: \quad \text{Tax Amount} = \text{round}\left( (\text{Subtotal} - \text{Discount}) \times \frac{\text{Tax Rate}}{100}, 2 \right)$$
   $$\text{Tax Inclusive}: \quad \text{Tax Amount} = \text{round}\left( (\text{Subtotal} - \text{Discount}) - \frac{\text{Subtotal} - \text{Discount}}{1 + (\text{Tax Rate} / 100)}, 2 \right)$$

5. **Grand Total**:
   $$\text{Grand Total} = \text{Subtotal} - \text{Invoice Discount} + \text{Tax Amount} + \text{Shipping / Delivery Cost}$$

6. **Paid, Due & Change Return**:
   $$\text{Paid Amount} = \sum \text{Tender Amounts (Cash + Mobile Wallet + Bank + Credit)}$$
   $$\text{Due Amount} = \max(0, \text{Grand Total} - \text{Paid Amount})$$
   $$\text{Change Return} = \max(0, \text{Paid Amount} - \text{Grand Total}) \quad (\text{Applicable only for Cash tenders})$$

### 5.2 Multi-Tender Payment Reconciliation
- **Payment Method Validation**:
  - `Cash`: Directly increments cash drawer balance and shift cash register.
  - `bKash / Nagad / Upay / Card / Bank`: Requires valid `bank_account_id` and optional `transaction_reference`. Directly credits `bank_accounts.current_balance`.
- **Atomic Balance Update**: An invoice cannot be saved unless `SUM(actual_payments.amount) == invoice.paid_amount`.

### 5.3 Customer Ledger & Credit Limits
- **Anonymous Customer Restriction**: If `due_amount > 0`, walk-in/anonymous customer ID `1` is blocked. A registered customer with valid mobile number must be selected.
- **Credit Limit Verification**: If `customer.credit_limit > 0`, then:
  $$\text{New Outstanding Due} = \text{Current Due} + \text{Invoice Due} \le \text{Customer Credit Limit}$$
  Any invoice exceeding the limit is rejected unless overridden by an authorized manager role.

---

## 6. Cashier Shift & Cash Drawer Reconciliation

```
+------------------------------------------------------------------------------------+
|                             CASHIER SHIFT RECONCILIATION                           |
+------------------------------------------------------------------------------------+
|  (+) Shift Opening Cash Float                                                      |
|  (+) Cash Sales Invoiced during Shift                                              |
|  (+) Customer Cash Due Collections during Shift                                    |
|  (-) Cash Sales Returns Refunded during Shift                                      |
|  (-) Cash Expenses disbursed during Shift                                          |
|  --------------------------------------------------------------------------------  |
|  (=) SYSTEM EXPECTED CLOSING CASH                                                  |
|  --------------------------------------------------------------------------------  |
|  ( - ) Physically Counted Cash entered by Cashier                                  |
|  --------------------------------------------------------------------------------  |
|  (=) SHIFT VARIANCE (Shortage / Overage) -> Permanently logged with Manager Pin   |
+------------------------------------------------------------------------------------+
```

### Shift Rules & Security
1. **Single Open Shift Policy**: A cashier cannot open multiple overlapping shifts simultaneously.
2. **Shift Enforced POS**: A cashier cannot create sales or accept cash payments without an active `open` shift.
3. **Blind Cash Drop**: Cashier inputs physical cash count without seeing system expected cash first to eliminate dishonest adjustments.
4. **Shift Handover Audit**: The system records `opening_cash`, `closing_cash`, `expected_cash`, `variance`, `closing_note`, and timestamps.

---

## 7. Purchasing, Requisitions & Supplier Accounts

### 7.1 Purchase Requisition Workflow
1. **Draft Requisition**: Branch manager submits requisition items with estimated needed quantities.
2. **Headquarters Approval**: Warehouse/HQ admin reviews requisition, checks stock availability across other branches, and approves/rejects with audit remarks.
3. **Conversion to Purchase Order / Transfer**: Approved requisition automatically spawns an official Purchase Order or Inter-Branch Transfer.

### 7.2 Supplier Purchasing & Accounting Validation
- **Costing Verification**:
  $$\text{Purchase Total} = \sum (\text{Item Unit Cost} \times \text{Qty}) - \text{Supplier Discount} + \text{Transport Cost} + \text{Purchase Tax}$$
- **Atomic Supplier Ledgering**:
  - `supplier.current_balance` is credited by `Purchase Total - Purchase Paid Amount`.
  - Immediate `SupplierLedger` debit/credit row inserted in the same transaction.

---

## 8. Inter-Branch Stock Transfers & In-Transit Tracking

```mermaid
sequenceDiagram
    autonumber
    actor Source as Source Branch Manager
    participant Sys as Inventory Engine
    actor Target as Destination Branch Manager

    Source->>Sys: Create Stock Transfer (Select Branch & Items)
    Sys->>Sys: Check & Lock Source Stock (lockForUpdate)
    Sys->>Sys: Deduct Stock from Source Branch (status = 'in_transit')
    Sys-->>Target: Transfer Notification & Pending Receive Alert
    Target->>Sys: Physically inspect & confirm received items
    alt All Items Accepted
        Sys->>Sys: Increment Stock at Destination Branch (status = 'completed')
    else Items Damaged / Partial Mismatch
        Sys->>Sys: Credit accepted items to Destination, log damaged items to Damage ledger
    end
```

### Transfer Integrity Guarantees
- **No Phantom Stock**: Transferred stock is immediately deducted from the sending branch so it cannot be double-sold while on the road.
- **Destination Verification**: Destination branch only gains stock after explicit verification and status update to `completed`.
- **Cancelled Transfers**: If a transfer is cancelled before receipt, stock is atomically refunded to the source branch.

---

## 9. E-Commerce, Courier Hub & COD Financial Reconciliation

### 9.1 Courier Integration Matrix (Steadfast, Pathao, RedX)
- **One-Click Dispatch**: Auto-generates parcel tracking code, recipient details, item breakdown, and Cash-on-Delivery (COD) amount.
- **Webhook Ingestion**: Real-time status synchronization (`in_transit`, `delivered`, `partial_delivered`, `cancelled`, `returned`) via secure HMAC/token verified webhooks.

### 9.2 COD Payout Reconciliation Formula
When the courier remits bank payout batches, the reconciliation engine validates each parcel:

$$\text{Net Merchant Payout} = \text{Invoiced COD Amount} - \text{Courier Delivery Charge} - \text{COD Handling Fee (e.g. 1\%)} - \text{Return Surcharge (if applicable)}$$

- **Discrepancy Alarm**: If `Courier Remitted Amount != Net Merchant Payout`, the invoice is flagged as `COD Mismatch` in the reconciliation hub.
- **Automatic Bank Balance Update**: Verified batch disbursements automatically credit the specified merchant bank account.

---

## 10. Fraud Shield & Call Center Quality Control

### 10.1 Fraud Risk Scoring Engine
The system analyzes incoming customer phone numbers against delivery network metrics:

$$\text{Delivery Success Rate} = \left( \frac{\text{Total Delivered Orders}}{\text{Total Shipped Orders}} \right) \times 100\%$$

```
+-----------------------------------------------------------------------------------+
|                             FRAUD SHIELD RISK TIERS                               |
+---------------------+-------------------+-----------------------------------------+
| METRIC              | RISK LEVEL        | SYSTEM ENFORCEMENT                      |
+---------------------+-------------------+-----------------------------------------+
| Success Rate >= 85% | Low Risk (Safe)   | Auto-confirm & 1-click booking enabled |
| Success Rate 50-84% | Medium Risk       | Requires Call Center Voice Confirmation |
| Success Rate < 50%  | High Risk         | Requires Advance Delivery Fee Payment   |
| On Blacklist Table  | Critical (Fraud)  | Checkout Blocked / Fake Order Tagged    |
+---------------------+-------------------+-----------------------------------------+
```

### 10.2 Call Center & Order Follow-up Queue
- **Status Locking**: Orders can only transition through validated states:
  $$\text{Pending} \longrightarrow \text{Confirmed} \longrightarrow \text{Invoiced} \longrightarrow \text{Dispatched} \longrightarrow \text{Delivered} / \text{Returned}$$
- **Duplicate Order Shield**: Identical phone number submissions within 15 minutes are merged into a single ticket to prevent accidental multi-shipments.

---

## 11. Service Center, Repair Job Sheets & Warranty Hub

### 11.1 Repair Job Sheet Lifecycle
1. **Equipment Intake**: Record customer device, model, physical condition, serial number, reported issue, and initial estimate (`ServiceReceive`).
2. **Diagnostic & Parts Requisition**: Technician logs needed replacement parts; parts are automatically deducted from inventory as `repair_allocated`.
3. **Job Completion & Billing**: Labor charges + parts costs combined into formal `ServiceInvoice`.
4. **Delivery Handover**: Customer tests equipment, pays outstanding balance, and signs digital delivery note.

### 11.2 Warranty & RMA Validation
- **Serial Validation**: System verifies invoice purchase date, warranty duration in months, and validity status.
- **Supplier RMA Route**: Defective items dispatched to supplier with tracking code (`SupplierClaim`). System tracks replacement serials or credit notes seamlessly.

---

## 12. CRM, Loyalty Points & Marketing Automations

### 12.1 RFM & Customer Lifetime Value (CLV)
- **Recency (R)**: Days since last purchase.
- **Frequency (F)**: Total completed invoice count.
- **Monetary (M)**: Total lifetime revenue generated.
- **Segmentation Tiers**: `Champions`, `Loyal Customers`, `At Risk`, `Lost Customers`.

### 12.2 Loyalty Point System
$$\text{Earned Points} = \text{floor}\left( \frac{\text{Eligible Invoice Amount}}{\text{Spend per Point (e.g. 100)}} \right)$$
$$\text{Redemption Value} = \text{Redeemed Points} \times \text{Point Value Ratio (e.g. 1 BDT)}$$
- **Integrity Rule**: Points cannot be redeemed if customer has unpaid overdue invoices.

---

## 13. HRM, Shift Attendance & Payroll

- **Daily Attendance**: Biometric device / manual time logs calculating `check_in`, `check_out`, `late_minutes`, and `overtime_hours`.
- **Payroll Formula**:
  $$\text{Net Payable Salary} = \text{Basic Salary} + \text{Allowances} + \text{Overtime Pay} - \left( \text{Late Deductions} + \text{Unpaid Leaves} + \text{Salary Advances} + \text{Tax} \right)$$
- **Salary Disbursement**: Direct debit from company bank account with corresponding ledger entries.

---

## 14. Accounts, Banking & Financial Statements

### Double-Entry General Ledger Rules
Every financial transaction posts strictly balancing Debit and Credit entries:

```
+-----------------------------------------------------------------------------------+
|                        TRANSACTION LEDGER POSTING RULES                           |
+--------------------------------+------------------------+-------------------------+
| EVENT                          | DEBIT ACCOUNT          | CREDIT ACCOUNT          |
+--------------------------------+------------------------+-------------------------+
| Cash Sale Invoiced             | Cash / Bank Asset      | Sales Revenue           |
| Due Sale Invoiced              | Accounts Receivable    | Sales Revenue           |
| Cost of Goods Sold (COGS)      | COGS Expense           | Inventory Asset         |
| Customer Due Collection        | Cash / Bank Asset      | Accounts Receivable     |
| Purchase Received (Credit)     | Inventory Asset        | Accounts Payable        |
| Supplier Payment Made          | Accounts Payable       | Cash / Bank Asset       |
| Operating Expense Paid         | Expense Account        | Cash / Bank Asset       |
+--------------------------------+------------------------+-------------------------+
```

### Real-Time Financial Reports
- **Balance Sheet**: $\text{Assets} = \text{Liabilities} + \text{Equity}$ verified at any given timestamp.
- **Profit & Loss Statement**: $\text{Gross Profit} = \text{Sales Revenue} - \text{COGS}$; $\text{Net Profit} = \text{Gross Profit} - \text{Total Operating Expenses}$.
- **Cash Flow Statement**: Real-time breakdown of Operating, Investing, and Financing cash flows.

---

## 15. Security, Input Validation & Anti-Tampering Rules

### 15.1 Frontend Validation Checklist
- Real-time stock ceiling check on quantity input fields (`qty <= available_stock`).
- Dynamic math recalculation on every keystroke with immediate total updates.
- Double-click debounce on all submit buttons (`wire:loading.attr="disabled"`, `x-bind:disabled="isSubmitting"`).

### 15.2 Backend Validation & Request Sanity
- **Laravel FormRequest Rules**:
  ```php
  [
      'items' => 'required|array|min:1',
      'items.*.product_id' => 'required|exists:products,id',
      'items.*.quantity' => 'required|numeric|gt:0',
      'items.*.unit_price' => 'required|numeric|gte:0',
      'discount_amount' => 'nullable|numeric|gte:0',
      'paid_amount' => 'required|numeric|gte:0',
      'payments' => 'required|array|min:1',
      'payments.*.method' => 'required|in:cash,bkash,nagad,upay,card,bank,customer_due',
      'payments.*.amount' => 'required|numeric|gt:0',
  ]
  ```
- **Idempotency Protection**: Invoices accept a unique client-generated `idempotency_key` or `form_uuid`. Duplicate requests with the same key within 60 seconds are safely ignored.

### 15.3 Immutable Audit Logging
- **Activity Logs**: Captured in `ActivityLog` table storing `user_id`, `branch_id`, `event_type` (`create`, `update`, `delete`, `price_change`, `stock_adjust`), `ip_address`, `user_agent`, `old_values`, and `new_values`.
- **Invoice Edit Log**: If an invoice is edited or refunded, the previous version is snapshot into `InvoiceEditLog` before modifications are committed.

---

## 16. Deployment, Backup & System Recovery

### Automated Backup Schedule
- **Database Snapshots**: Twice daily automated compressed SQL dump (`spatie/laravel-backup`).
- **Media Assets**: Daily incremental backup of receipt logos, product images, and invoice attachments.
- **Disaster Recovery**: Automated verification of database integrity and point-in-time restore testing.

---

## 17. Specification Verification & Sign-off

This document defines the binding operational, architectural, and mathematical standards for the **SM Cloud POS & Multi-Shop SaaS** ecosystem. All existing and future code modules MUST adhere to the precision calculations, validation rules, concurrency locks, and audit principles outlined herein.
