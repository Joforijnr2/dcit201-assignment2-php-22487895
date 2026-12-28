# DCIT 201 Assignment 2 - PHP

**Name:** Ofori John Mensah  
**Student ID:** 22487895  
**Public repository:** https://github.com/Joforijnr2/dcit201-assignment2-php-22487895

Requires PHP 8.1 or later. Run each question from the repository root:

```text
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Question 1: Encapsulation

### Output

```text
Student: Kelvin Asare (22487895)
Add DCIT 201 (86.5): accepted
Add DCIT 202 (78): accepted
Add DCIT 203 (91): accepted
Add DCIT 204 (101): rejected
Add DCIT 205 (-1): rejected
Add duplicate DCIT 201: rejected
Add malformed course code: rejected
DCIT 201 score: 86.5
Courses: 3
Average: 85.17
DCIT 201 grade: A
DCIT 202 grade: B+
DCIT 999 grade: N/A
Empty name rejected: Name cannot be empty.
Private scores cannot be accessed from outside.
Readonly student ID cannot be changed.
Invalid student ID rejected: Student ID must contain exactly 8 digits.
Empty record average: 0.00
```

### In your README

`private` prevents outside code and subclasses from reading or changing a property directly. `readonly` allows a property to be initialized once, then prevents reassignment. The public readonly student ID can be read by callers but cannot be changed after construction. Scores are private so all additions go through validation in `addScore()`.

## Question 2: Inheritance

### Output

```text
Golden Yams (FD-014) - GHS 55.00 | Expires: 2025-09-01
Ruby Cocoa Biscuits (FD-027) - GHS 18.50 | Expires: 2027-06-30
Studio Headphones (EL-027) - GHS 599.99 | Warranty: 24 months
Orion X5 (EL-044) - GHS 2199.00 | Warranty: 24 months | Storage: 256 GB
Golden Yams expired: yes
Ruby Cocoa Biscuits expired: no
Phone after 10% discount: Orion X5 (EL-044) - GHS 1979.10 | Warranty: 24 months | Storage: 256 GB
Phone SKU via accessor: EL-044
Phone price via accessor: GHS 1,979.10
SmartPhone is a Product: yes
SmartPhone parent class: ElectronicItem
```

### In your README

`$name` is protected in `Product`, so `SmartPhone` inherits it through `ElectronicItem` and may use it in its methods. `$sku` is private in `Product`, so only methods declared by `Product` can access it; subclasses can read the SKU via the public `getSku()` method.

The question lists `getSummary()` as final but also requires each subclass to override it and append its own details. Those requirements conflict in PHP, so `getSummary()` is overridable to support the required summaries; `getSku()` and `getPrice()` remain final.

Attempting this override in `FoodItem`:

```php
public function getSku(): string
{
    return 'replacement';
}
```

produces the PHP fatal error:

```text
Fatal error: Cannot override final method Product::getSku()
```

`getSku()` is final to prevent subclasses from replacing the SKU accessor. The test program keeps the invalid override out of the runnable file so the other inheritance tests can execute.

## Question 3: Polymorphism

### Output

```text
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 6842 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank transfer (Northstar Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid mobile money number rejected: Phone number must be 10 digits and start with 0.
```

### In your README

`checkout()` calls the `PaymentMethod` interface methods without checking the object's class. Each payment object supplies its own name and fee, so the same checkout code produces the appropriate result through polymorphism.

To support a gift voucher, add a `GiftVoucher` class that implements `PaymentMethod` and defines its name and fee. The existing `checkout()` function and payment classes do not need to change.

## Question 4: Abstraction

### Output

```text
CSV report:
"Student","Course","Score"
"Kelvin Asare","DCIT 201","86.5"
"Henry Owusu","DCIT 202","72"
"Nana Boateng","DCIT 203","93"
3 records
Generated on 2026-12-28
Markdown report:
# DCIT 201 Student Scores
| Student | Course | Score |
| --- | --- | --- |
| Kelvin Asare | DCIT 201 | 86.5 |
| Henry Owusu | DCIT 202 | 72 |
| Nana Boateng | DCIT 203 | 93 |
3 records
Generated on 2026-12-28
Saved CSV: output/student-scores.csv
Saved Markdown: output/student-scores.md
Abstract ReportExporter cannot be instantiated: Cannot instantiate abstract class ReportExporter
```

### In your README

`export()` is final because the sequence of formatting the header, every row, and the footer should remain consistent for all exporters. `formatHeader()` and `formatRow()` are abstract because each concrete exporter must supply its own representation.

The `Exportable` interface specifies the public export and extension methods that callers can rely on. `ReportExporter` is the abstract base class that implements the shared export workflow and holds report data. `Timestampable` is a trait that supplies reusable timestamp formatting.

## AI tool use

I used Google Gemini to help plan, structure, and review the assignment code and README. I reviewed the suggestions and am responsible for understanding and explaining the submitted work.