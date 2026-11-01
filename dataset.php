<?php
include_once 'auth_control.php';
include_once 'sql_conn.php';
require_once 'error_debug.php';
require_once 'log.php';
$pagesize= 25;
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> Einträge</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function deleteEntry(entryId)
        {
            var id = document.getElementById("ID_"+entryId).textContent.trim();
            var user_id=<?php echo $_SESSION['user_id']; ?>;

            if (confirm("Soll der Eintrag wirklich gelöscht werden?"))
            {
                //Send data to server
                fetch('sql.php',
                    {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded'
                        },
                        body: `route=delet_entry&user_id=${user_id}&id=${id}`
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success)
                        {
                            window.location.reload();
                        }
                        else
                        {
                            alert("Eintrag konnte nicht gelöscht werden. Bitte versuchen Sie es später erneut.");
                            window.location.reload();
                        }
                    })
            }
        }
        function editEntry(entryId)
        {

            try {
                var time = document.getElementById("TIME_"+ entryId).textContent;
                var date = document.getElementById("DATE_"+ entryId).textContent;

                conts = date.split(".");
                date = conts[2] + "-" + conts[1] + "-" + conts[0];


                var notiz = document.getElementById("NOTIZ_"+ entryId).textContent;
                var ext_notiz = document.getElementById("EXT_NOTE_"+ entryId).textContent;


                console.log(entryId, time, date,notiz,ext_notiz);

                document.getElementById("TIME_" + entryId).innerHTML = "<input type='time'  value='" + time + "'>";
                document.getElementById("DATE_" + entryId).innerHTML = "<input type='date'  value='" + date + "'>";
                document.getElementById("NOTIZ_" + entryId).innerHTML = "<input type='text' value='" + notiz + "'>";
                document.getElementById("EXT_NOTE_" + entryId).innerHTML = "<textarea>" + ext_notiz + "</textarea>";

                document.getElementById("edit_button_" + entryId).setAttribute("onclick", "updateEntry(" + entryId + ")");
                document.getElementById("edit_button_" + entryId).setAttribute("class", "btn btn-success");
                document.getElementById("edit_button_" + entryId).innerHTML = "<i class='fas fa-save'></i>";
                document.getElementById("delete_button_" + entryId).style.display = "none";
            }
            catch (error)
            {
                console.error("Error updating entry:", error);
                alert("Fehler: " + error.message);
            }
        }
        function updateEntry(entryId)
        {
            try {
                var id = document.getElementById("ID_" + entryId).textContent.trim();
                var date = document.getElementById("DATE_" + entryId).getElementsByTagName("input")[0].value;
                var time = document.getElementById("TIME_" + entryId).getElementsByTagName("input")[0].value;
                var notiz = document.getElementById("NOTIZ_" + entryId).getElementsByTagName("input")[0].value;
                var ext_notiz = document.getElementById("EXT_NOTE_" + entryId).getElementsByTagName("textarea")[0].value;
                var user_id=<?php echo $_SESSION['user_id']; ?>;



                //Validate input
                if (id === "" || date === "" || time === "" || notiz === "" )
                {
                    alert('Ungültige Eingaben. Bitte überprüfen Sie alle Felder.');
                    return;
                } else
                {
                    //Send data to server
                    fetch('sql.php',
                        {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded'
                            },
                            body: `route=update_entry&user_id=${user_id}&id=${id}&datum=${date}&zeit=${time}&notiz=${notiz}&ext_notiz=${ext_notiz}`
                        })

                        .then(response => response.json())
                        .then(data => {
                                if (data.success)
                                {
                                    alert(data.message);

                                    const datum_raw = data.new_set.datum.split('-');
                                    const datum_readable = `${datum_raw[2]}.${datum_raw[1]}.${datum_raw[0]}`;

                                    document.getElementById("DATE_" + entryId).innerText =datum_readable;
                                    document.getElementById("TIME_" + entryId).innerText = data.new_set.zeit;
                                    document.getElementById("NOTIZ_" + entryId).innerHTML = data.new_set.notiz;
                                    document.getElementById("EXT_NOTE_" + entryId).innerHTML = data.new_set.ext_notiz;

                                    document.getElementById("edit_button_" + entryId).setAttribute("onclick", "editEntry(" + entryId + ")");
                                    document.getElementById("edit_button_" + entryId).setAttribute("class", "btn btn-warning");
                                    document.getElementById("edit_button_" + entryId).innerHTML = "<i class='fas fa-edit'></i>";
                                    document.getElementById("delete_button_" + entryId).style.display = "";
                                }
                                else
                                {
                                    alert("Fehler beim Speichern : " + data.message);
                                    //Page reload
                                    window.location.reload();
                                }
                            }
                        )
                        .catch(error => console.error('Fehler beim Senden der Daten:', error));
                }
            }
            catch
                (error)
                {
                    console.error('Fehler beim Aktualisieren der Eintrag:', error);
                    alert('Fehler beim Aktualisieren der Eintrag. Bitte versuchen Sie es später erneut.');
                }
            }

    </script>
    <style>
       body
       {
           background-color: #f8f9fa;
       }

    </style>
</head>
<body>
<div class="m-4">
    <h1 class="h2">Einträge</h1>
    <p class="text-body-secondary mb-0">Erfasste Daten</p>
</div>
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







</div>

<!-- Modal -->
<div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form method="get" action="dataset.php?action=search">
                <input type="hidden" name="action" value="show_entries">
                <input type="hidden" name="page" value="1">

                <div class="modal-header">
                    <h5 class="modal-title" id="searchModalLabel">Suche</h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Schließen"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-12">
                            <label for="search" class="form-label">Suchbegriff</label>
                            <input type="text"
                                   class="form-control"
                                   id="search"
                                   name="search"
                                   placeholder="Suchen"
                            list="search_list">
                        </div>

                        <div class="col-md-6">
                            <label for="date_from" class="form-label">Datum von</label>
                            <input type="date" class="form-control" id="date_from" name="date_from">
                        </div>

                        <div class="col-md-6">
                            <label for="date_to" class="form-label">Datum bis</label>
                            <input type="date" class="form-control" id="date_to" name="date_to">
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Schließen
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Suchen
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<div class="container-fluid">

<?php
    $entryCount = 0;
    $pdo_con = connect_pdo();

    $sql_count = "SELECT COUNT(*) as count FROM " . TB_DATA;
    $stmt_count = $pdo_con->prepare($sql_count);
    $stmt_count->execute();
    $row_count = $stmt_count->fetch(PDO::FETCH_ASSOC);
    $entryCount = $row_count['count'];
?>

    <div class="row">
        <div class="row">
            <div class="col-md-12 text-center"><small>
                <?php
                try {
                    echo $entryCount. " Einträge";
                }catch (Exception $e)
                {

                    echo "0 Einträge";
                    write_log($e,"ERROR");
                }

                ?></small>
            </div>
        </div>

        <div class="col-md-12">
            <ul class="pagination justify-content-center">
                <li class="page-item"><a class="page-link" href="dataset.php?action=show_entries&page=1">Start</a></li>
                <li class="page-item"><a class="page-link" href="dataset.php?action=show_entries&page=<?php  echo $_GET['page'] == 1 ?  $_GET['page']: $_GET['page'] - 1; ?>">Zurück</a></li>
                <li class="page-item"><a class="page-link" href="dataset.php?action=show_entries&page=2"><?php echo $_GET['page'] ."/".ceil($entryCount/$pagesize); ?></a></li>
                <li class="page-item"><a class="page-link" href="dataset.php?action=show_entries&page=<?php echo $_GET['page'] == ceil($entryCount/$pagesize) ? ceil($entryCount/$pagesize) : $_GET['page'] + 1; ?>">Vorwärts</a></li>
                <li class="page-item"><a class="page-link" href="dataset.php?action=show_entries&page=<?php echo ceil($entryCount/$pagesize)  ?>">Ende</a></li>
            </ul>
        </div>

        <div class="col-md-12">
        <table class="table table-striped table-hover "  >
            <thead>
                <tr>
                    <th data-sort="date_time">Datum/Uhrzeit</th>
                    <th data-sort="date">Eintrag</th>
                    <th data-sort="ext_notiz">Notiz</th>
                    <th data-sort=""></th>
                    <th> </th>
                </tr>
            </thead>
            <?php

            //Wurde per KI von mysql nach PDO migriert 15.05.2026
            $pdo_con = connect_pdo();

            write_log("Dataset page loaded from user ","INFO");
            if(isset($_GET['page'])) {
                $page = $_GET['page'];
            } else {
                $page = 1;
            }

            $limit = $page*$pagesize;

            $search="";

            if(isset($_GET['search']) AND $_GET['search']!="")
            {
                $search .= "WHERE NOTE LIKE '%".$_GET['search']."%' OR EXT_NOTE LIKE '%".$_GET['search']."%' ";
            }

            if((isset($_GET['date_from']) AND $_GET['date_from'] != "") AND (isset($_GET['date_to']) AND $_GET['date_to'] != "")) {
                if (!$search == "") {
                    $search .= " AND DATE BETWEEN '" . $_GET['date_from'] . "' AND '" . $_GET['date_to'] . "'";
                } else {
                    $search .= "WHERE DATE BETWEEN '" . $_GET['date_from'] . "' AND '" . $_GET['date_to'] . "'";
                }
            }

            $offset = ($page-1)*$pagesize;
            
            $sql = "SELECT *  FROM " . TB_DATA . " $search  ORDER BY DATE DESC LIMIT $limit OFFSET $offset";

            $stmt = $pdo_con->prepare($sql);
            $stmt->execute();
            $line = 0;


            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) 
            {
                $id = $line;

                $date = explode("-", $row['DATE']); // 2026-05-03 Format
                $date_conterted = $date[2] . "." . $date[1] . "." . $date[0];

                echo "<tr>";
                echo("<td>");


                echo "<p id='ID_" . $id . "' ><span style='color:gray'>" . $row['ID'] . " </span></p>";
                echo "<p id='DATE_" . $id . "'><b>" . $date_conterted. "</b></p>";
                echo "<p id='TIME_" . $id . "'>" . $row['TIME'] . "</p>";
                echo("</td>");

                echo "<td id='NOTIZ_" . $id . "'><p style='inline-size:auto '>" . $row['NOTE'] . "</p></td>";
                echo "<td id='EXT_NOTE_" . $id . "'>" . $row['EXT_NOTE'] . "</td>";

                echo "<td><button type='button' class='btn btn-danger' onclick='deleteEntry(" . $id . ")' id='delete_button_" . $id . "'>";
                echo "<i class='fas fa-trash'></i></button></td>";

                echo "<td><button type='button' class='btn btn-warning' onclick='editEntry(" . $id . ")' id='edit_button_" . $id . "'>";
                echo "<i class='fas fa-edit'></i></button></td>";

                echo "</tr>";

                $line++;
            }

            $pdo_con = null;
            ?>

        </table>
    </div>


</div>


    <div class="modal fade" id="summaryModal" tabindex="-1" aria-labelledby="sumary_modallabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title" id="sumary_modallabel">Zusammenfassung</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Schließen"></button>
                    </div>

                        <div class="modal-body">
                            <div class="card shadow-sm" >
                                <div class="card-body">

                                <?php



                               ?>
                                </div>
                            </div>
                        </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Schließen
                        </button>

                    </div>
            </div>
        </div>
    </div>
<datalist id="search_list">
    <?php
    $pdo = connect_pdo();

    $sql = "SELECT DISTINCT NOTE FROM ".TB_DATA;

    $stmt = $pdo->query($sql);

    if($stmt->rowCount() >0)
    {
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo '<option value="' . htmlspecialchars($row['NOTE']) . '">';
        }
    }
    else
    {
        echo '<option value ="">';
    }
    ?>
</datalist>




</body>
</html>
