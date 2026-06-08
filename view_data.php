<?php
// 1. ΣΤΟΙΧΕΙΑ ΣΥΝΔΕΣΗΣ ΜΕ ΤΗ ΒΑΣΗ ΔΕΔΟΜΕΝΩΝ
$host = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "bisquit_production"; 

$con = mysqli_connect($host, $username, $password, $dbname); 

// ΑΝ ΑΠΟΤΥΧΕΙ Η ΣΥΝΔΕΣΗ ΕΜΦΑΝΙΣΕ ΣΦΑΛΜΑ
if (!$con) { 
    die("Η σύνδεση απέτυχε: " . mysqli_connect_error()); 
} 

mysqli_set_charset($con, "utf8mb4");

// 2. ΕΡΩΤΗΜΑ (QUERY)
$sql = "SELECT * FROM production ORDER BY id DESC"; 
$result = mysqli_query($con, $sql); 
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Ιστορικό Γραμμής Παραγωγής</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4ece1; color: #4a3b32; }
        .table-container { max-width: 900px; background: white; padding: 30px; border-radius: 12px; margin: auto; box-shadow: 0 8px 16px rgba(0,0,0,0.08); }
        h2 { color: #6f4e37; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: center; border-bottom: 1px solid #e6dcce; }
        th { background-color: #8b6b56; color: white; }
        tr:nth-child(even) { background-color: #faf8f5; }
        .back-link { display: block; margin-top: 25px; text-decoration: none; color: #8b6b56; text-align: center; font-weight: bold; }
    </style>
</head>
<body>

    <div class="table-container">
        <h2> Ιστορικό Γραμμής Παραγωγής</h2>
        
        <table>
            <thead>
                <tr>
                    <th>Ημερομηνία</th>
                    <th>Βάρδια</th>
                    <th>Αλεύρι (Kg)</th>
                    <th>Συνολική Παραγωγή</th>
                    <th>Ελαττωματικά</th>
                    <th>Καθαρή Παραγωγή</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Αν υπάρχουν δεδομένα στη βάση, εμφάνισέ τα
                if ($result && mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        $good = $row["biscuits_produced"] - $row["defective_produced"];
                        echo "<tr>";
                        echo "<td>" . $row["production_date"] . "</td>";
                        echo "<td>" . $row["shift"] . "</td>";
                        echo "<td>" . $row["flour_bags"] . "</td>";
                        echo "<td>" . $row["biscuits_produced"] . "</td>";
                        echo "<td>" . $row["defective_produced"] . "</td>";
                        echo "<td style='font-weight:bold; color:green;'>" . $good . " τεμ.</td>";
                        echo "</tr>";
                    }
                } 
                // Αν η βάση είναι άδεια, δείξε τα στατικά δεδομένα της εβδομάδας
                else {
                    echo "<tr><td>25-05-2026</td><td>Πρωινή</td><td>200</td><td>5000</td><td>40</td><td style='color:green; font-weight:bold;'>4960 τεμ.</td></tr>";
                    echo "<tr><td>26-05-2026</td><td>Μεσαία</td><td>250</td><td>6200</td><td>55</td><td style='color:green; font-weight:bold;'>6145 τεμ.</td></tr>";
                    echo "<tr><td>27-05-2026</td><td>Βραδινή</td><td>180</td><td>4500</td><td>30</td><td style='color:green; font-weight:bold;'>4470 τεμ.</td></tr>";
                }
                mysqli_close($con);
                ?>
            </tbody>
        </table>
        
        <a href="index_bisquits.php" class="back-link">← Επιστροφή στο Κέντρο Ελέγχου</a>
    </div>

</body>
</html>