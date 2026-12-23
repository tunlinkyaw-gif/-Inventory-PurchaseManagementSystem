# Inventory & Purchase Management System — Private Client Interview Reference

**HiT Myanmar — 1-Year Software Developer Career Camp**  
**Individual Software Development Project — Phase I: Laravel Blade**

| Item | Details |
| --- | --- |
| Project ID | PRJ-007 |
| Client | Golden Supply Trading |
| Instructor role | Business owner |
| Duration | 4 weeks |
| Visibility | Instructor only |

> **CONFIDENTIAL — INSTRUCTORS ONLY.** Do not share this file with students or commit it to `hit-camp-projects`. These are proposed fictional client decisions for the simulation, not a student specification. Confirm and record them in the interview and approve the student's SRS before implementation. Do not require undisclosed rules in UAT or grading.

## 1. Interview setup

Allow 20–30 minutes. Ask the student to summarize the problem and lead the conversation. Answer in the client's voice; avoid prescribing tables, routes, algorithms or UI designs. If a topic is missed, ask neutral follow-up questions. Clarify remaining mandatory rules before SRS approval. Treat later additions as scope changes.

The shared constraints are Laravel 12, Blade, Tailwind CSS, JavaScript where necessary, MySQL, four weeks and fictional demo data. Enforce validation and authorization server-side. Optional features require approval and must not delay the core scope. Since this is a replacement assignment, agree a realistic remaining schedule with the student rather than automatically restarting the cohort's timeline.

## 2. Client background and daily operations

We distribute office supplies and stationery from one Yangon warehouse. We carry around 300 products, work with around 15 suppliers and have five employees. The owner manages master records and reviews operations. Staff record purchases, receive goods and issue stock for distribution; customer sales are handled outside this system.

**Typical workflow**

1. Owner registers product categories, products and suppliers, and records opening quantities where necessary.
2. Staff prepare a purchase order with one supplier and one or more products, including quantities and unit purchase costs.
3. When all goods arrive, staff check them against the order and record receipt. Stock increases only on receipt.
4. Staff record stock issues for distribution; the owner records adjustments when physical counts differ from system quantities.
5. Owner reviews stock balances, low-stock items, stock movement history and received purchase totals.

## 3. Users and permissions

| User | Allowed activities | Restrictions |
| --- | --- | --- |
| Owner / manager | Manage staff accounts, products, categories, suppliers; manage purchases, receive orders, issue stock, make stock adjustments and view all reports | Cannot silently change posted history |
| Staff | View product/supplier records and stock balances; create/edit/cancel own draft purchases, receive own drafts, record stock issues and view movement/purchase history | Cannot manage users or master records, adjust stock, or edit posted history; cannot change other staff's drafts |
| Guest | Sign in only | No business records accessible |

No public registration. Owner creates staff accounts. Use fictional demo accounts and records.

## 4. Expected core requirements (Must have)

| Reference | Expected outcome |
| --- | --- |
| FR-01 | Authentication and owner/staff permissions. |
| FR-02 | Manage product categories, products, suppliers and per-product low-stock thresholds; search/filter records. |
| FR-03 | Create, edit and cancel draft purchases containing multiple products, one supplier, quantities and unit purchase costs; show calculated totals. |
| FR-04 | Receive a complete draft purchase exactly once, increasing stock consistently for every line and retaining original quantities and costs. |
| FR-05 | Record stock issues and owner-only opening stock/count adjustments; prevent negative balances and retain movement history. |
| FR-06 | Show current stock, low-stock items, movement history and received purchase reports with appropriate filters. |

IDs are instructor reference labels; students may use their own IDs and structure.

## 5. Business rules

| Reference | Client decision |
| --- | --- |
| BR-01 | One warehouse; each product has a unique SKU, name, category, one fixed stock unit (e.g. piece or box) and a nonnegative whole-number low-stock threshold. No unit conversion. Products start at zero; the owner records any opening quantity as an identified movement. |
| BR-02 | Each purchase has a unique reference, one active supplier, order date, one or more active products, quantities and unit costs. A product appears only once per purchase. Quantities are positive whole units; unit costs are positive whole MMK. Line total = quantity × unit cost; purchase total = sum of line totals. No tax, discount or shipping charges in v1. |
| BR-03 | Purchase states are Draft, Received and Cancelled. Drafts may be edited or cancelled, but neither action changes stock. Receiving a draft means all ordered goods arrived in full; record receipt date and responsible user. Received and cancelled purchases cannot be edited or deleted. No partial receipts or reopening. |
| BR-04 | Receiving affects every line together or none; a repeated receipt or double submission must not increase stock twice. Keep historical purchase unit costs even if future prices differ. Draft and cancelled orders are excluded from received-purchase totals. |
| BR-05 | Stock issues record one product, positive quantity, reason/reference, date and responsible user. Reject issues exceeding available stock. No customer sales record, invoice or selling price is required. |
| BR-06 | Only the owner may record opening stock or count adjustments. Adjustments may increase or decrease stock, must have a reason and cannot make stock negative. A count adjustment brings the balance to the counted quantity. Do not allow direct edits to balances. |
| BR-07 | Every posted stock movement records product, direction, quantity, movement type, date, responsible user and source/reference or reason. Current stock equals all recorded increases minus decreases. Posted movements are immutable. Corrections to physical stock are made using documented adjustments; financial corrections to posted purchases are handled outside v1. |
| BR-08 | A product is low stock when current quantity is at or below its own threshold, including zero. Archive referenced master records rather than deleting history; prevent new transactions using inactive items/suppliers. Do not archive products with positive stock or products/suppliers on open drafts until resolved. |
| BR-09 | Use today's date for stock posting and purchase receipt; order date may be today or earlier. No backdated stock movements in v1. Received purchase reports filter by receipt date, not order date, and show totals by supplier or selected date range. |
| BR-10 | Validate permissions, quantities, prices and stock availability on the server, including concurrent actions. Invalid operations must not leave partial records or inconsistent stock. |

## 6. Interview question and answer bank

Use these answers when asked; accept equivalent questions. Do not read the entire bank at the start.

| Possible student question | Suggested client answer |
| --- | --- |
| How many warehouses and units do you use? | One warehouse. Each product has one fixed unit; we do not convert boxes to pieces. |
| What do you need to know about a product? | Its SKU, name, category, unit, quantity available and low-stock threshold. |
| Can a purchase contain many products? | Yes. One supplier and several different products per order. |
| Does ordering products increase stock? | No. Only when the goods are physically received. |
| What if only part of an order arrives? | For this first release we receive only complete orders. Handle incomplete deliveries outside the system until all items arrive. |
| Can we edit or cancel an order? | Yes, while it is a draft. Once received or cancelled, preserve the record. |
| How do we calculate purchase totals? | Multiply each quantity by its unit cost, then add all line totals. Use MMK; no tax or discount calculations. |
| How do goods leave the warehouse? | Staff record a stock issue with product, quantity and reason or reference. We do not need sales invoices. |
| Can staff issue more than available? | No. Stock must never go negative. |
| What if physical stock differs from the system? | The owner records a count adjustment with an explanation. Keep the old history. |
| What if a received order has an incorrect price? | Keep it as recorded in v1 and handle the financial correction manually outside the system. Verify before receipt. |
| When should we show low stock? | When available quantity is at or below the threshold set for that product. |
| What information do you want in reports? | Current stock, low-stock products, movement history and received purchases by supplier/date, including total purchase amount. |
| Who is allowed to adjust stock? | Only the owner. Staff can receive goods and record stock issues. |

**Neutral follow-up prompts if important topics are missed**

- What is the difference between ordering and receiving goods?
- How would you prevent stock quantities from becoming inaccurate?
- What happens when a staff member submits the same operation twice?
- How should we handle historical purchase prices and corrected stock counts?
- How can we identify who performed an inventory operation?

## 7. Exceptions and edge cases

| Scenario | Expected behavior |
| --- | --- |
| Draft contains zero quantity, duplicate product, invalid cost or no lines | Reject; no stock effect. |
| Draft is edited or cancelled | Stock remains unchanged. |
| Receipt request is repeated | Do not post another stock increase. |
| One line fails during receipt | No line is posted; purchase remains draft. |
| Staff issue more than available, including concurrent requests | Reject any operation that would make stock negative. |
| Count matches current stock | No stock movement needed; show that no adjustment is required. |
| Staff attempts owner-only adjustment via direct URL | Deny without changing inventory. |
| Product threshold equals current stock | Show as low stock. |
| Owner attempts to delete historical supplier/product | Preserve history; archive only when allowed. |
| Purchase prices change on a later order | Original received purchase totals remain unchanged. |

## 8. Feature priorities and boundaries

**Must have:** Section 4 and applicable rules in Section 5.

**Optional, only after approval:** CSV export, printable purchase order, simple dashboard charts, supplier contact notes. Do not require these for initial acceptance.

**Out of scope for Phase I:** POS, customer sales or invoicing, payments/payables, accounting and inventory valuation methods, purchase returns, partial deliveries, purchase approval workflow, multiple warehouses/transfers, barcode scanning, serial numbers, product variants, expiry dates, unit conversions, integrations and Vue/Inertia.

## 9. Acceptance testing reference

Use only tests aligned with the approved SRS. These examples do not replace the student's own test cases. Use fictional records. Unless stated otherwise, start each scenario with fresh data.

| ID | Scenario / action | Expected result | Related core requirement |
| --- | --- | --- | --- |
| UAT-01 | Staff attempts owner-only adjustment via direct URL | Access denied; stock unchanged. | FR-01, FR-05 |
| UAT-02 | Create draft for 20 notebooks × 2,000 MMK and 10 pens × 500 MMK; opening quantities zero | Total 45,000 MMK; both stocks remain zero. | FR-03 |
| UAT-03 | Receive the draft in UAT-02 | Notebooks 20; pens 10; movement history contains both increases; received total 45,000 MMK. | FR-04, FR-06 |
| UAT-04 | Repeat receipt of UAT-03 | Quantities remain 20 and 10; no duplicate movement. | FR-04 |
| UAT-05 | Starting stock 20 notebooks, issue 7, then attempt issue 14 | Stock 13 after first issue; second rejected; stock remains 13. | FR-05 |
| UAT-06 | Owner counts 11 notebooks while recorded stock is 13 | Adjustment −2; stock 11; reason and actor recorded. | FR-05 |
| UAT-07 | Set threshold 10; stock falls from 11 to 10 | Product becomes low stock. | FR-02, FR-06 |
| UAT-08 | Receive a later order for notebooks at 2,500 MMK each | Earlier received purchase cost stays 2,000 MMK per notebook. | FR-04, FR-06 |
| UAT-09 | Cancel a draft, then filter purchase reports by receipt date and supplier | No stock increase; cancelled and unreceived drafts excluded from received totals. | FR-03, FR-06 |
| UAT-10 | Simulate failure while posting a multi-item receipt in a developer test | Neither item stock changes; order remains draft. | FR-04 |

**Suggested demo data**

- One owner, two staff accounts, two suppliers and three categories.
- Notebooks, pens and folders with unique SKUs and different thresholds.
- A multi-item draft, a received purchase, a cancelled draft, an issue and a count adjustment.

## 10. Optional maintenance exercise

The owner requests a downloadable low-stock report containing SKU, product name, current quantity and threshold.

Introduce only after core acceptance or if the schedule permits. Ask the student to document the request, assess impact, obtain approval, implement and retest. Do not grade it as an original requirement. If CSV export has already been approved, choose a different small request.

## 11. Interview close and SRS approval

- [ ] Student explained the problem, users and scope.
- [ ] Purchase and stock movement workflows, roles, business rules, exceptions and reports clarified.
- [ ] Open questions and decisions recorded with dates.
- [ ] Student summarized the agreed scope; instructor corrected misunderstandings.
- [ ] SRS reviewed against agreed decisions, not undisclosed material.
- [ ] Approval or requested revisions recorded before detailed system design.
- [ ] Revised project schedule and milestones agreed if needed.

**Interview record:** Student: __________ | Date: __________ | Instructor: __________

**Open questions / decisions / agreed scope changes:**

- __________

**SRS status:** Pending / Revision required / Approved
