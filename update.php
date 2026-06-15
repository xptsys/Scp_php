<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Secure Terminal - Manage SCP Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
  </head>
  <body class="container py-4">
    <?php
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        
        include "connection.php";
        
        $row = [];
        
        // 1. FETCH DATA FOR UPDATING (GET REQUEST)
        if(isset($_GET['update']))
        {
            $id = $_GET['update'];
            $recordID = $connection->prepare("SELECT * FROM scp WHERE id = ?");
            
            if($recordID) {
                $recordID->bind_param("i", $id);
                $recordID->execute();
                $temp = $recordID->get_result();
                $row = $temp->fetch_assoc();
                echo "<div class='alert alert-warning text-center mt-3'>[SYSTEM] Record decrypted and ready for modification.</div>";
            } else {
                echo "<div class='alert alert-danger text-center mt-3'>[ERROR] Access denied. Error preparing record.</div>";
            }
        }
        
        // 2. HANDLE UPDATE (POST REQUEST)
        if(isset($_POST['update']))
        {
            $update = $connection->prepare("UPDATE scp SET subject=?, class=?, description=?, containment=?, image=? WHERE id=?");
            $update->bind_param("sssssi", $_POST['subject'], $_POST['class'], $_POST['description'], $_POST['containment'], $_POST['image'], $_POST['id']);
            
            if($update->execute()) {
                echo "<div class='alert alert-success text-center mt-3'>[SYSTEM] Database override successful. Record updated.</div>";
            } else {
                echo "<div class='alert alert-danger text-center mt-3'>[ERROR] Override failed: {$update->error}</div>";
            }
        }
        
        // 3. HANDLE NEW INSERTION (POST REQUEST)
        if(isset($_POST['submit']))
        {
            $insert = $connection->prepare("INSERT INTO scp (subject, class, description, containment, image) VALUES (?, ?, ?, ?, ?)");
            $insert->bind_param("sssss", $_POST['subject'], $_POST['class'], $_POST['description'], $_POST['containment'], $_POST['image']);
            
            if($insert->execute()) {
                echo "<div class='alert alert-success text-center mt-3'>[SYSTEM] New anomaly logged into foundation database.</div>";
            } else {
                echo "<div class='alert alert-danger text-center mt-3'>[ERROR] Database entry failed: {$insert->error}</div>";
            }
        }
    ?>

    <header class="mb-4 border-bottom border-secondary pb-3 text-center mt-3">
        <h2 class="text-danger fw-bold">DATABASE UPLINK</h2>
        <h5 class="text-secondary">Level 4 Clearance Required</h5>
    </header>

    <div class="mb-4 text-center">
        <a href="index.php" class="btn btn-outline-light px-4" style="border-radius: 4px; font-family: 'Courier New', Courier, monospace;">RETURN TO SECURE TERMINAL</a>
    </div>
     
    <main class="scp-record-card p-4 p-md-5 mx-auto mb-5" style="max-width: 800px; border-top-width: 5px; border-top-color: #ef4444; border-left: 1px solid #333;">
        
        <h3 class="mb-4 text-center border-bottom border-secondary pb-3" style="color: #fff;">
            <?php echo isset($_GET['update']) ? "UPDATE EXISTING ANOMALY RECORD" : "INPUT NEW ANOMALY RECORD"; ?>
        </h3>
        
        <form method="post" action="" class="form-group">
            <input type="hidden" name="id" value="<?php echo $row['id'] ?? ''; ?>">
            
            <label class="form-label scp-field-label mt-0">Subject / Item #:</label>
            <input type="text" name="subject" value="<?php echo $row['subject'] ?? ''; ?>" placeholder="e.g., SCP-173" required class="form-control mb-4 p-2 text-dark">
            
            <label class="form-label scp-field-label">Object Class:</label>
            <input type="text" name="class" value="<?php echo $row['class'] ?? ''; ?>" placeholder="e.g., Euclid, Keter, Safe" required class="form-control mb-4 p-2 text-dark">
            
            <label class="form-label scp-field-label">Special Containment Procedures:</label>
            <textarea name="containment" class="form-control mb-4 p-2 text-dark" rows="5" placeholder="Input highly classified containment procedures here..."><?php echo $row['containment'] ?? ''; ?></textarea>
            
            <label class="form-label scp-field-label">Description:</label>
            <textarea name="description" class="form-control mb-4 p-2 text-dark" rows="6" placeholder="Input anomaly visual and behavioral description here..."><?php echo $row['description'] ?? ''; ?></textarea>
            
            <label class="form-label scp-field-label">Image URL (Optional):</label>
<input type="text" name="image" value="<?php echo $row['image'] ?? ''; ?>" placeholder="Leave blank if no visual data exists..." class="form-control mb-5 p-2 text-dark">

            <div class="text-center pt-3 border-top border-secondary">
                <?php if(isset($_GET['update'])): ?>
                    <input type="submit" name="update" value="AUTHORIZE OVERRIDE" class="btn btn-warning btn-lg px-5 w-100">
                <?php else: ?>
                    <input type="submit" name="submit" value="COMMIT TO SECURE DATABASE" class="btn btn-danger btn-lg px-5 w-100">
                <?php endif; ?>
            </div>
        </form>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>