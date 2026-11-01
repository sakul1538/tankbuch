<?php

require_once 'error_debug.php';
require_once 'auth_control.php';
require_once 'sql_conn.php';
require_once 'log.php';
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autocomplete</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<script>
    //Labels hinufügen/äNDERN UND LÖSCHEN
    function editLabel(labelId)
    {
        var labelName = document.getElementById('LABEL_NAME_' + labelId).textContent;
        var  labeltext= document.getElementById('LABEL_TEXT_' + labelId).textContent;
        var labelID =document.getElementById('LABEL_ID_' + labelId).textContent;

        document.getElementById('LABEL_NAME_' + labelId).innerHTML = "<input type='text' value='" + labelName + "'>";
        document.getElementById('LABEL_TEXT_' + labelId).innerHTML ="<input type='text' value='" + labeltext + "'>";

        console.log("Edit label with ID:", labelId);
    }

    function deleteLabel(labelId) {
        // Implement your delete label logic here
        console.log("Delete label with ID:", labelId);
    }


    // lÖSCHEN -> REKURSIV AUF BESTEHENDE EINTRÄGE
    const user_id = <?php echo $_SESSION['user_id']; ?>;


    //Send data to server
    fetch('sql.php',
        {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `route=label_list&user_id=${user_id}`
        })

       .then(response => response.json())
        .then(data => {
                if (data.success)
                {
                    // data output

                    // Got ot entrys

                }
                else
                {
                    console.error("Fehler beim Speichern:", data.message);
                    alert("Fehler beim Speichern: " + data.message);
                }
            }
        )
        .catch(error => console.error('Fehler beim Senden der Daten:', error));
</script>

<div class="m-4">
    <h1 class="h2 mb-1">Labels</h1>
    <p class="text-body-secondary mb-0">Übersicht der Labels</p>
</div>
<main id="label_list" class="container-fluid py-4 py-md-5">

    <nav class="container-xxl py-4" aria-label="Hauptnavigation">
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a href="home.php" class="btn btn-secondary d-inline-flex align-items-center gap-2">
                <img src="icons/home_512dp_E3E3E3_FILL0_wght400_GRAD0_opsz48.svg" width="24" height="24" alt="">


            </a>
            <a href="dataset.php?action=show_entries&amp;page=1" class="btn btn-primary d-inline-flex align-items-center gap-2" aria-current="page">
                <img src="icons/database_512dp_E3E3E3_FILL0_wght400_GRAD0_opsz48.svg" width="24" height="24" alt="">

            </a>
            <a href="new_entry_dialog.php" class="btn btn-secondary d-inline-flex align-items-center gap-2">
                <img src="icons/add_512dp_E3E3E3_FILL0_wght400_GRAD0_opsz48.svg" width="24" height="24" alt="">

            </a>
            <button type="button" class="btn btn-secondary d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#searchModal">
                <img src="icons/search_512dp_E3E3E3_FILL0_wght400_GRAD0_opsz48.svg" width="24" height="24" alt="">

            </button>
            <a href="export.php" class="btn btn-secondary d-inline-flex align-items-center gap-2">
                <img src="icons/download_512dp_E3E3E3_FILL0_wght400_GRAD0_opsz48.svg" width="24" height="24" alt="">

            </a>
        </div>
    </nav>

    <div class="col-md-12">
        <div class="table-responsive">
            <table id="label_list_table" class="table table-striped table-hover"  >
                <thead class="table-light">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Text</th>
                        <th scope="col"></th>
                    </tr>
                </thead>

            <?php

            $pdo= connect_pdo();
            $line=0;
            $sql = "SELECT * FROM labels";
            $stmt = $pdo->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC))
            {
                $id=$line;
                echo "<tr>";
                echo "<td id='LABEL_ID_" . $id . "'>" . $row['ID'] . "</td>";
                echo "<td id='LABEL_NAME_" . $id . "'>" . $row['LABEL_NAME'] . "</td>";
                echo "<td id='LABEL_TEXT_" . $id. "'>" . $row['LABEL_TEXT'] . "</td>";

                echo "<td><button id='edit_button_" .$id . "' class='btn btn-warning m-2' onclick='editLabel(" .$id. ")'><i class='fas fa-edit'></i></button>";
                echo "<button id='delete_button_" . $id . "' class='btn btn-danger m-2' onclick='deleteLabel(" . $id . ")'><i class='fas fa-trash'></i></button></td>";
                echo "</tr>";
                $line++;
            }

            ?>
            </table>
        </div>
    </div>
</main>



<!-- Neue Labels hinzufügen -->
</body>
</html>

