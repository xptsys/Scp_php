<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SCP Secure Terminal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
  </head>
  <body class="container py-4">
    <?php 
        include "connection.php"; 
        $result = $connection->query("SELECT * FROM scp");
    ?>
    
    <header class="mb-4 border-bottom border-secondary pb-3 text-center mt-3">
        <h2 class="text-danger fw-bold">DATABASE UPLINK</h2>
        <h5 class="text-secondary">Level 4 Clearance Required</h5>
    </header>

    <div class="mb-4">
        <ul class="nav nav-pills">
            <li class="nav-item"><a class="nav-link fw-bold" href="index.php">HOME</a></li>
            <?php foreach($result as $link): ?>
            <li class="nav-item">
                <a class="nav-link" href="index.php?link=<?php echo urlencode($link['subject']); ?>">
                    [<?php echo htmlspecialchars($link['subject']); ?>]
                </a>
            </li>
            <?php endforeach; ?>
            <li class="nav-item"><a class="nav-link text-danger border-danger" href="create.php">+ ADD ANOMALY</a></li>
        </ul>
    </div>
    
    <main>
        <?php 
            // HANDLE DELETE
            if(isset($_GET['delete']))
            {
                $deleteID = $_GET['delete']; 
                $delete = $connection->prepare("DELETE FROM scp WHERE id=?");
                $delete->bind_param("i", $deleteID);
                
                if($delete->execute())
                {
                    echo "<div class='alert alert-warning text-center'>[SYSTEM] Anomaly record expunged from database.</div>"; 
                }
                else
                {
                    echo "<div class='alert alert-danger text-center'>[ERROR] Data expungement failed: {$delete->error}</div>"; 
                }
            }

            // HANDLE VIEW RECORD
            if(isset($_GET['link']))
            {
                $subject = $_GET['link'];
                $stmt = $connection->prepare("SELECT * FROM scp WHERE subject = ?");
                $stmt->bind_param("s", $subject);
                
                if($stmt->execute())
                {
                    $res = $stmt->get_result();
                    $array = $res->fetch_assoc();
                    
                    if($array) {
                        $update = "update.php?update=" . $array['id'];
                        $delete = "index.php?delete=" . $array['id'];
                        
                        // Check if image exists. If not, show terminal text instead of a broken image.
                        $imageHtml = !empty($array['image']) 
                            ? "<img class='img-fluid w-100' src='{$array['image']}' alt='{$array['subject']}' style='border: 1px solid #444; padding: 5px; background: rgba(0,0,0,0.5);'>"
                            : "<div class='p-4 text-secondary' style='border: 1px dashed #444; background: rgba(0,0,0,0.3); font-family: monospace;'>[NO VISUAL DATA AVAILABLE FOR THIS ANOMALY]</div>";
                        
                        echo "
                            <div class='scp-record-card p-4 p-md-5 mb-4 mx-auto' style='max-width: 900px; border-top-width: 5px; border-top-color: #ef4444;'>
                                <div class='d-flex justify-content-between align-items-center mb-4 border-bottom border-secondary pb-3'>
                                    <h2 class='mb-0 fw-bold' style='color: #fff;'>{$array['subject']}</h2>
                                    <span class='badge bg-danger fs-6 p-2 px-3 rounded-1'>Class: {$array['class']}</span>
                                </div>
                                
                                <div class='row'>
                                    <div class='col-md-8'>
                                        <div class='scp-field-label'>SPECIAL CONTAINMENT PROCEDURES</div>
                                        <p class='lh-lg'>{$array['containment']}</p>
                                        
                                        <div class='scp-field-label'>DESCRIPTION</div>
                                        <p class='lh-lg'>{$array['description']}</p>
                                    </div>
                                    <div class='col-md-4 text-center mt-4 mt-md-0'>
                                        <div class='scp-field-label mt-0'>SUBJECT IMAGE</div>
                                        {$imageHtml}
                                    </div>
                                </div>

                                <div class='mt-5 pt-4 border-top border-secondary text-center'>
                                    <a href='{$update}' class='btn btn-warning px-4 py-2 me-2'>EDIT FILE</a>
                                    <a href='{$delete}' class='btn btn-danger px-4 py-2' onclick='return confirm(\"WARNING: Are you sure you want to permanently delete this SCP file?\")'>EXPUNGE FILE</a>
                                </div>
                            </div>
                        ";
                    } else {
                        echo "<p class='alert alert-danger text-center'>[ERROR] No record found in secure database.</p>";
                    }
                }
            }
            else
            {
                // The Home Page View
                echo "
                    <div class='warning-banner'>
                        WARNING: THE FOUNDATION DATABASE IS CLASSIFIED. UNAUTHORIZED PERSONNEL WILL BE TRACKED, LOCATED, 
                        AND DETAINED.<br><br>
                        The SCP Foundation is a clandestine organization dedicated to containing dangerous and 
                        incomprehensible horrors, keeping them safely from the light of day — or so goes their mission statement.<br>
                        Do you wish to peer beyond the Veil?
                    </div>

                    <div class='intro-text'>
                        <p>Mankind in its present state has been around for a quarter of a million years, yet only a small fraction of that has been of any significance. So, what did we do for nearly 250,000 years? We huddled in caves and around small fires, fearful of the things that we didn't understand. It was more than explaining why the sun came up, it was the mystery of enormous birds with heads of men and rocks that came to life. So we called them \"gods\" and \"demons\", begged them to spare us, and prayed for salvation.</p>
                        
                        <p>In time, their numbers dwindled and ours rose. The world began to make more sense when there were fewer things to fear, yet the unexplained can never truly go away, as if the universe demands the absurd and impossible.</p>
                        
                        <p>Mankind must not go back to hiding in fear. No one else will protect us, and we must stand up for ourselves. While the rest of mankind dwells in the light, we must stand in the darkness to fight it, contain it, and shield it from the eyes of the public, so that others may live in a sane and normal world.</p>
                        
                        <p class='text-center fw-bold mt-4 pt-3 border-top border-secondary' style='color: #fff;'>We secure. We contain. We protect. — The Administrator</p>
                    </div>
                ";
            }
        ?>
    </main>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>