BONSRA VANESSA OHENEWAA - 22464441
Link: https://github.com/ohenewaa-v/dcit201-assignment2-php-22464441

Question1-Encapsulation
How to run:
Type cd q1-encapsulation
php index.php into the terminal
Output:
```
<h2>Student Record Test</h2>
Invalid ID rejected: Student ID must be exactly 8 digits.<br>
Name (trimmed): Ama Mensah<br>
<h3>Valid scores</h3>
DCIT 201 (78.5): true<br>
DCIT 203 (85): true<br>
DCIT 205 (62): true<br>
MATH 101 (47): true<br>
<h3>Rejected scores</h3>
Score above 100 (DCIT 207, 105): false<br>
Duplicate course (DCIT 201): false<br>
Bad format (dcit201): false<br>
Bad format (DCIT201): false<br>
<h3>Summary</h3>
Course count: 4<br>
Average: 68.13<br>
<h3>Grades</h3>
DCIT 201: B+<br>
DCIT 203: A<br>
DCIT 205: C<br>
MATH 101: E<br>
PHYS 101: N/A<br>
<h3>Encapsulation checks</h3>
Empty name rejected: Name cannot be empty.<br>
Cannot read $scores: Cannot access private property StudentRecord::$scores<br>
Cannot write $scores: Cannot access private property StudentRecord::$scores<br>
Cannot change $studentId: Cannot modify readonly property StudentRecord::$studentId<br>
Student ID still: 12345678<br>
```
Difference between private and readonly
**private** controls whoever can access a property. A private property can be read or written only from inside the class that declares it, and the code outside gets an error whiles **readonly** controls whether a property can change. A readonly property can be initialised once, from inside the class's scope, and can never be modified afterwards, even by the class's own methods.

Why $studentId is public and readonly
A studentID is public because reading it harms nothing, and this avoids a pointless getter. It is readonly because it assures that once the record is created the ID cannot be altered by outside code or by the class itself.

Why $scores is private
$scores is private because it forces every change through 'addScore()',  which validates input, so the data is always valid.

Question2-Inheritance
How to run:
Type cd q2-inheritance
php index.php into the terminal
Output:
```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-12-01
Electric Kettle (EL-001) - GHS 180.00, warranty 12 months
Galaxy A15 (PH-001) - GHS 2000.00, warranty 24 months, 128GB storage
FD-001 expired: no
FD-002 expired: yes
After 10% off: Galaxy A15 (PH-001) - GHS 1800.00, warranty 24 months, 128GB storage
New price: 1,800.00
SmartPhone instanceof Product: yes
Chain: SmartPhone -> ElectronicItem -> Product
Cases that should fail:
Discount of 150%: Discount must be between 0 and 100.
Negative discount: Discount must be between 0 and 100.
Bad expiry date: Invalid date: 2026-02-30 (use Y-m-d).
Bad today date: Invalid date: 29/12/2026 (use Y-m-d).
Reading private sku: Cannot access private property Product::$sku
```
Why SmartPhone can use $this->name but not $this->sku:
This is because $name is protected and can be used in the Product class and $sku is private, therefore can only be used directly inside the Product class.

Error:
Cannot override final method Product::getSku()
Explanation:
I got this error because getSku() is declared final in the Product class so it cannot be overridden and FoodItem is a subclass, so when I wrote another getSku() inside, php stopped with a fatal error.

Question3-Polymorphism
How to run:
Type cd q3-polymorphism
php index.php into the terminal
Output:
```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Rejected: Invalid phone number: 12345
```
How checkout() gives a different result for each object:
checkout() accpets any object that follows the Payment Method interface. It calls getName() and getFee() and the results depends on the object passed in. To support a gift voucher, I would create a new GiftVoucher class that implements PaymentMethod,then use it in index.php. I would not change checkout(), the inteface or the other payment classes.

Question4-Abstraction
How to run:
Type cd q4-abstraction
php index.php into the terminal
Output:
```
Name,ID,Score
Ama Mensah,1001,85
Kofi Owusu,1002,72
Esi Boateng,1003,91
Records: 3. Generated on 2026-12-29

Saved to: C:\Users\HP\OneDrive\Desktop\dcit201-assignment2-php-22464441\q4-abstraction/output/lab-scores.csv

# Lab Scores

| Name | ID | Score |
| --- | --- | --- |
| Ama Mensah | 1001 | 85 |
| Kofi Owusu | 1002 | 72 |
| Esi Boateng | 1003 | 91 |

Records: 3. Generated on 2026-12-29

Saved to: C:\Users\HP\OneDrive\Desktop\dcit201-assignment2-php-22464441\q4-abstraction/output/lab-scores.md

Rejected: Cannot instantiate abstract class ReportExporter
```
Why export() is final while formatHeader() and formatRow() are abstract:
export() is final because every report must follow the same steps which is header, rows and footer, while formatHeader() and formatRow() are abstract because Csv and Markdown look different, so each subclass must write its own version. The interface Exportable lists what an exporter must be able to do. The abstract class ReportExporter holds the shared code and an object cannot be created from it directly. Finally, the trait Timestampable is a reusable method that I added to the class to create the date stamp.

AI Statement: I used AI (Claude) to help explain the code and correct errors.