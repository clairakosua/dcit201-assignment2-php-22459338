# DCIT 201 Assignment 2: OOP in PHP

- **Name:** Clair Akosua Denkyira Oduro
- **Student ID:** 22459338
- **Repository:** https://github.com/clairakosua/dcit201-assignment2-php-22459338

## How to run

Requires PHP 8.1 or later. From the repository folder:

```
cd q1-encapsulation
php index.php
cd ..
```
```
cd q2-inheritance
php index.php
cd ..
```
```
cd q3-polymorphism
php index.php
cd ..
```
```
cd q4-abstraction
php index.php
cd ..
```

## Question 1: Encapsulation

### Output

```
Record: 22459338 - Ama Mensah
Average with no scores: 0

Add DCIT 201, 85: bool(true)
Add DCIT 103, 72: bool(true)
Add MATH 121, 58.5: bool(true)
Add UGRC 110, 120 (above 100): bool(false)
Add UGRC 110, -5 (below 0): bool(false)
Add DCIT 201, 90 (duplicate): bool(false)
Add dcit201, 60 (bad format): bool(false)

Courses: 3
DCIT 201 score: 85
Average: 71.83
Grade for DCIT 201: A
Grade for DCIT 103: B
Grade for MATH 121: D+
Grade for UGRC 110: N/A

Caught: Name cannot be empty.
Caught: Student ID must be exactly 8 digits.
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

### In your README

`private` controls **who can access** a property: only code inside the class. `readonly` controls **how often it can be written**: it is set once and can never be changed. A property can be private but changeable (`$name`), or public but unchangeable (`$studentId`).

`$studentId` is public and readonly because other code may safely read it, but it must never change. `$scores` is private because outside code must not change it directly. Every score has to go through `addScore()`, which checks it. It cannot be readonly because new scores are added after the record is created.

## Question 2: Inheritance

### Output

```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 18.50 | Expires: 2026-12-01
Electric Kettle (EL-001) - GHS 150.00 | Warranty: 12 months
Tecno Spark (PH-001) - GHS 1,800.00 | Warranty: 12 months | Storage: 128GB

Checked on 2026-12-28
FD-001: not expired
FD-002: expired

After 10% discount:
Tecno Spark (PH-001) - GHS 1,620.00 | Warranty: 12 months | Storage: 128GB
New price: 1,620.00

Phone is a Product: bool(true)
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### In your README

`SmartPhone` can use `$this->name` because `$name` is `protected`, which child classes (and their children) can access. It cannot use `$this->sku` because `$sku` is `private` to `Product`. A child gets the SKU through the public method `getSku()`.

Trying to override `getSku()` in `FoodItem` gives:

```
PHP Fatal error:  Cannot override final method Product::getSku() in FoodItem.php on line 17
```

`getSku()` is declared `final`, so no subclass is allowed to replace it.

## Question 3: Polymorphism

### Output

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total fees: GHS 10.50

Caught: Phone number must be 10 digits starting with 0.
```

### In your README

`checkout()` only asks for a `PaymentMethod` and calls `getName()` and `getFee()`. When the program runs, PHP uses the methods of the actual object passed in, so each object gives its own name and fee while `checkout()` stays the same.

To support a gift voucher, I would add a new class, for example `GiftVoucher`, that implements `PaymentMethod` with its own `getName()` and `getFee()`. I would not need to change `checkout()`, the interface or the other payment classes.

## Question 4: Abstraction

### Output

```
ID,Name,Score
10000001,Ama Mensah,18
10000002,Kofi Boateng,15
10000003,Esi Owusu,19
Records: 3. Generated on 2026-12-28

Saved to output/lab-scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 18 |
| 10000002 | Kofi Boateng | 15 |
| 10000003 | Esi Owusu | 19 |

Records: 3. Generated on 2026-12-28

Saved to output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

### In your README

`export()` is `final` because the steps (header, rows, footer) must be the same for every exporter, so subclasses cannot change their order. `formatHeader()` and `formatRow()` are `abstract` because each format is different, so every subclass must write its own.

- **Interface (`Exportable`):** says what an exporter must be able to do, with no code. `saveReport()` depends only on this.
- **Abstract class (`ReportExporter`):** holds the shared code and fixed steps, and leaves the formatting to subclasses. It cannot be instantiated.
- **Trait (`Timestampable`):** a reusable piece of code (`stamp()`) that can be added to any class without inheritance.

## AI use

I used Claude, an AI tool. It pointed out errors in the PHP code I had written, provided steps that guided me through the process to ran it to produce the output above and helped me commit
