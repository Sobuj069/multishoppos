# SM Cloud POS & Multi-Shop SaaS - System Specification (SPEC.md)

## 1. System Overview
**SM Cloud POS** is an enterprise-grade, multi-tenant SaaS and Point-of-Sale (POS) management ecosystem built on Laravel.

## 2. Technology Stack & Environment
- **Framework**: Laravel 10.x
- **Database**: MySQL/MariaDB with strict transaction isolation

## 3. Architecture & Multi-Tenancy Hierarchy
(Diagram omitted for brevity)

## 4. Zero-Discrepancy Inventory & Stock Integrity Engine
### 4.1 The Master Inventory Mathematical Formula
Stock is calculated against the immutable lifecycle equation:
Available Branch Stock = Purchases + Transfers IN + Sales Returns - Sales - Transfers OUT - Purchase Returns

### 4.2 Delivery Workflow
- **Step 1**: Order verification.
- **Step 2**: Inventory allocation.
- **Step 3**: Payment processing.
- **Step 4**: Delivery Handover: Customer tests equipment, pays outstanding balance, and signs digital delivery note.