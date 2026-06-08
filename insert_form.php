<?php 
// 1. ΛΗΨΗ ΤΙΜΩΝ ΑΠΟ ΤΗ ΦΟΡΜΑ HTML
if(isset($_POST['submit'])) 
{ 
    $production_date   = $_POST['production_date']; 
    $shift             = $_POST['shift']; 
    $flour_bags        = $_POST['flour_bags']; 
    $biscuits_produced = $_POST['biscuits_produced']; 
    $defective_produced = $_POST['defective_produced']; 

    // 2. ΣΤΟΙΧΕΙΑ ΣΥΝΔΕΣΗΣ ΜΕ ΤΗ ΒΑΣΗ ΔΕΔΟΜΕΝΩΝ
    $host = "localhost"; 
    $username = "root"; 
    $password = ""; 
    $dbname = "bisquit_production"; 

    // ΔΗΜΙΟΥΡΓΙΑ ΣΥΝΔΕΣΗΣ
    $con = mysqli_connect($host, $username, $password, $dbname); 

    // ΕΛΕΓΧΟΣ ΣΥΝΔΕΣΗΣ
    if (!$con) 
    { 
        die("Η σύνδεση απέτυχε! " . mysqli_connect_error()); 
    } 

    // ΚΩΔΙΚΟΠΟΙΗΣΗ ΧΑΡΑΚΤΗΡΩΝ
    mysqli_set_charset($con, "utf8mb4");

    // 3. ΔΗΜΙΟΥΡΓΙΑ SQL QUERY 
    $sql = "INSERT INTO production (id, production_date, shift, flour_bags, biscuits_produced, defective_produced) 
            VALUES ('0', '$production_date', '$shift', '$flour_bags', '$biscuits_produced', '$defective_produced')"; 

    // ΕΚΤΕΛΕΣΗ
    $rs = mysqli_query($con, $sql); 
    if($rs) 
    { 
        echo "<p style='color: green; font-weight: bold; text-align: center; background-color: #f4f4f4; padding: 10px; border: 1px solid green;'>Η καταγραφή της βάρδιας αποθηκεύτηκε επιτυχώς!</p>"; 
    } 
    else 
    {
        echo "<p style='color: red; text-align: center;'>Σφάλμα κατά την εισαγωγή: " . mysqli_error($con) . "</p>";
    }

    // ΚΛΕΙΣΙΜΟ ΣΥΝΔΕΣΗΣ
    mysqli_close($con); 
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Καταγραφή Γραμμής Παραγωγής</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0;
            padding: 50px; 
            background-color: #f4ece1; 
            color: #4a3b32;  }
        .form-box { max-width: 500px; background: #fdfdf8; padding: 20px; border: 1px solid #d7c5c5; border-radius: 5px; margin: auto; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; }
        .btn-submit { background-color: #1f9623; color: white; border: none; padding: 11px; margin-top: 12px; cursor: pointer; width: 48%; }
        .btn-reset { background-color: #c61a0d; color: white; border: none; padding: 11px; margin-top: 12px; cursor: pointer; width: 48%; float: right; }
        a { display: block; margin-top: 15px; text-decoration: none; color: #0054a8; text-align: center; }
    </style>
</head>
<body>

    <div class="form-box">
        <h2>Ψηφιακή Καταγραφή Βάρδιας</h2>
        
        <form name="biscuitForm" method="POST" action="insert_form.php">
            
            <label>Ημερομηνία Παραγωγής:</label>
            <input type="date" name="production_date" required>

            <label>Βάρδια Εργασίας:</label>
            <select name="shift" required>
                <option value="Πρωινή">Πρωινή (06:00 - 14:00)</option>
                <option value="Μεσαία">Μεσαία (14:00 - 22:00)</option>
                <option value="Βραδινή">Βραδινή (22:00 - 06:00)</option>
            </select>

            <label>Ανάλωση Αλευριού (Κιλά):</label>
            <input type="number" name="flour_bags" placeholder="π.χ. 200" required>

            <label>Συνολικά Μπισκότα (Τεμάχια):</label>
            <input type="number" name="biscuits_produced" placeholder="π.χ. 5000" required>

            <label>Ελαττωματικά Μπισκότα (Τεμάχια):</label>
            <input type="number" name="defective_produced" placeholder="π.χ. 45" required>

            <input type="submit" name="submit" value="Υποβολή" class="btn-submit"/> 
            <input type="reset" name="reset" value="Καθαρισμός" class="btn-reset"/> 
        </form>
        
        <br>
        <a href="index_bisquits.php">← Επιστροφή στην Αρχική Σελίδα</a>
    </div>

</body>
</html>