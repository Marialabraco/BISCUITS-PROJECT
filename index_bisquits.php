<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Κέντρο Ελέγχου Παραγωγής Μπισκότων</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0;
            padding: 50px; 
            background-color: #f4ece1; 
            color: #4a3b32; 
        }
        .dashboard-box { 
            max-width: 650px; 
            background: white; 
            padding: 40px; 
            border: none; 
            border-radius: 12px; 
            box-shadow: 0 8px 16px rgba(0,0,0,0.08); 
            margin: auto;
            text-align: center;
        }
        h1 { 
            color: #6f4e37; 
            font-size: 26px;
            margin-bottom: 5px;
        }
        .subtitle { 
            color: #8b6b56; 
            font-style: italic; 
            font-size: 16px;
            margin-bottom: 30px; 
        }
        p {
            font-size: 15px;
            line-height: 1.6;
            color: #5a4a42;
        }
        .menu-container { 
            margin-top: 30px; 
            display: flex;
            justify-content: space-between;
            gap: 15px;
        }
        .menu-link { 
            flex: 1;
            padding: 18px 10px; 
            background-color: #8b6b56; 
            color: white; 
            text-decoration: none; 
            font-weight: bold;
            font-size: 15px;
            border-radius: 8px; 
            transition: all 0.2s;
            box-shadow: 0 4px 6px rgba(139, 107, 86, 0.2);
        }
        .menu-link:hover { 
            background-color: #5a4435; 
            transform: translateY(-2px); 
            box-shadow: 0 6px 12px rgba(90, 68, 53, 0.3);
        }
        hr { 
            border: 0; 
            height: 1px; 
            background: #e6dcce; 
            margin: 30px 0; 
        }
        footer {
            font-size: 12px;
            color: #a09084;
        }
    </style>
</head>
<body>

    <div class="dashboard-box">
        <h1> Ψηφιακό Σύστημα Βιομηχανίας</h1>
        <div class="subtitle">Γραμμή Παραγωγής Μπισκότων</div>
        <hr>
        <p>Καλωσήρθατε στην κεντρική διεπαφή ελέγχου. Παρακαλώ επιλέξτε την ενέργεια που επιθυμείτε να πραγματοποιήσετε:</p>
        
        <div class="menu-container">
            <a href="insert_form.html" class="menu-link">Νέα Καταγραφή Βάρδιας</a>
            
            <a href="view_data.html" class="menu-link"> Προβολή Ιστορικού</a>
        </div>
        <hr>
        <footer>BisQuit Factory • Ελληνική Βιομηχανία</footer>
    </div>

</body>
</html>