<?php
require_once 'sql_conn.php';
require_once 'auth_control.php';
require_once 'error_debug.php';
require_once 'log.php';

if(isset($_POST['route']))
{

    switch ($_POST['route'])
    {
        case 'new_entry':

            //todo check if user is logged in

            $id = uniqid();
            $note = $_POST['note_text'];
            $datum = $_POST['datum'];
            $zeit = $_POST['zeit'];
            $ext_note = $_POST['ext_note'];
            $user_id = $_POST['user_id'];

            try {
                    $pdo = connect_pdo();


                        $sql = "INSERT INTO " . TB_DATA . " 
                                    (ID, DATE, TIME, NOTE, EXT_NOTE) 
                                    VALUES 
                                    (:id, :datum, :zeit, :note, :ext_note)";
                        $stmt = $pdo->prepare($sql);

                        $stmt->bindParam(':id', $id);
                        $stmt->bindParam(':datum', $datum);
                        $stmt->bindParam(':zeit', $zeit);
                        $stmt->bindParam(':note', $note);
                        $stmt->bindParam(':ext_note', $ext_note);

                        $stmt->execute();

                        if($stmt->rowCount() > 0)
                        {
                            header('Content-Type: application/json');
                            echo json_encode([
                                'success' => true,
                                'message' => 'Eintrag gespeichert als '. $id

                            ]);
                            write_log('Neuen Eintrag gespeichert', 'INFO');
                        }
                        else
                        {
                            header('Content-Type: application/json');
                            echo json_encode([
                                'success' => false,
                                'message' => 'Eintrag konnte nicht gespeichert werden'
                            ]);
                        }

            }
            catch (Exception $e)
            {
                echo json_encode([
                    'success' => false,
                    'message' => $e->getMessage()
                ]);
            }

            break;

            break;
        case "update_entry":
            //Output all POSTS

            $requiredFields = ['id', 'datum', 'zeit', 'notiz', 'ext_notiz', 'user_id'];

            foreach ($requiredFields as $field) {
                if (!isset($_POST[$field])) {
                    header('Content-Type: application/json');
                    echo json_encode([
                        'success' => false,
                        'message' => "Fehlendes Feld: $field"
                    ]);
                    exit;
                }
            }
            //TODO check if user is logged in
            try {
                $id = $_POST['id'];
                $datum = $_POST['datum'];
                $zeit = $_POST['zeit'];
                $notiz = $_POST['notiz'];
                $ext_notiz = $_POST['ext_notiz'];
                $userId = $_POST['user_id'];

                // ID,DATUM,ZEIT,NOTIZ,EXT_NOTIZ)
                $pdo_con = connect_pdo();

                $stmt = $pdo_con->prepare("UPDATE ".TB_DATA." SET DATE = :datum,TIME = :zeit,NOTE = :note,EXT_NOTE = :ext_notiz WHERE ID =:id");
                $stmt->bindParam(':id', $id);
                $stmt->bindParam(':note', $notiz);
                $stmt->bindParam(':datum', $datum);
                $stmt->bindParam(':zeit', $zeit);
                $stmt->bindParam(':ext_notiz', $ext_notiz);
                $stmt->execute();

                if(!$stmt)
                {
                    header('Content-Type: application/json');

                    echo json_encode([
                        'success' => false,
                        'message' => 'Eintrag konnte nicht gespeichert werden. PDO Error: ' .$stmt->errorInfo()[2]
                    ]);
                    exit;
                }

                //if success
                if ($stmt->rowCount() > 0)
                {
                    header('Content-Type: application/json');

                    echo json_encode([
                        'success' => true,
                        'message' => 'Eintrag gespeichert',
                        'new_set' => [
                            'notiz' => $notiz,
                            'datum' => $datum,
                            'zeit' => $zeit,
                            'ext_notiz' => $ext_notiz,
                        ]
                    ]);
                    write_log(' Eintrag '.$id.' geändert', 'INFO');

                    return;
                }
                else
                {
                    header('Content-Type: application/json');

                    echo json_encode([
                        'success' => false,
                        'message' => 'Änderung konnte nicht gespeichert werden: Keine Daten wurden verändert'
                    ]);

                    return;
                }


            }
            catch (Exception $e)
            {
                header('Content-Type: application/json');

                echo json_encode([
                    'success' => false,
                    'message' => "A".$e
                ]);

            }



            break;

        case "delet_entry":

            $requiredFields = ['id', 'user_id'];

            foreach ($requiredFields as $field) {
                if (!isset($_POST[$field])) {
                    header('Content-Type: application/json');
                    echo json_encode([
                        'success' => false,
                        'message' => "Fehlendes Feld:". $field
                    ]);
                    exit;
                }
            }

            $id = $_POST['id'];
            $user_id = $_POST['user_id'];

            $pdo_con= connect_pdo();

            $sql = "DELETE FROM ". TB_DATA. " WHERE ID = :id";
            $stmt = $pdo_con->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            if(!$stmt)
            {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'message' => "Eintrag mit ID $id konnte nicht gelöscht werden. Error: ".$stmt->errorInfo()[2]
                ]);
                exit;
            }
            if($stmt->rowCount() > 0)
            {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'message' => " 1 Eintrag mit ID $id konnte  gelöscht werden"
                ]);
                write_log(' Eintrag '.$id.' gelöscht', 'INFO');
                exit;
            }
            else
            {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'message' => "Eintrag mit ID $id konnte nicht gelöscht werden. Error: Kein Eintrag gefunden"
                ]);
                exit;
            }
        case "update_label":


           //body: `route=update_label&user_id=${user_id}&label_id=${id}&label_text=${label_text}&label_name=${label_name}`

            $requiredFields = ['label_id', 'label_text', 'label_name'];

            foreach ($requiredFields as $field)
            {
                if (!isset($_POST[$field])) {
                    header('Content-Type: application/json');
                    echo json_encode([
                        'success' => false,
                        'message' => "Fehlendes Feld: $field"
                    ]);
                    exit;
                }
            }
            //TODO check if user is logged in

           //TODO exisiert bereits ein Label mit dem gleichen Namen?

            try {

                $id = $_POST['label_id'];
                $label_name = $_POST['label_name'];
                $label_text = $_POST['label_text'];

                $pdo_con = connect_pdo();
                // Testest einträge auf gleiche Namen ausserhalb der id
                $similar_stmt = $pdo_con->prepare("SELECT * FROM ".TB_LABELS. " WHERE LABEL_NAME = :label_name AND ID != :id");
                $similar_stmt->bindParam(':label_name', $label_name);
                $similar_stmt->bindParam(':id', $id);
                $similar_stmt->execute();

                if($similar_stmt->rowCount() > 0)
                {
                    header('Content-Type: application/json');
                    echo json_encode([
                        'success' => false,
                        'message' => 'Eintrag konnte nicht gespeichert werden. Label mit dem gleichen Namen existiert bereits.'
                    ]);
                    exit;
                }
                else
                {

                    $stmt = $pdo_con->prepare("UPDATE ".TB_LABELS. " SET LABEL_NAME = :label_name, LABEL_TEXT = :label_text WHERE ID = :id");
                    $stmt->bindParam(':id', $id);
                    $stmt->bindParam(':label_name', $label_name);
                    $stmt->bindParam(':label_text', $label_text);

                    $stmt->execute();

                    if(!$stmt)
                    {
                        header('Content-Type: application/json');

                        echo json_encode([
                            'success' => false,
                            'message' => 'Eintrag konnte nicht gespeichert werden. PDO Error: ' .$stmt->errorInfo()[2]
                        ]);
                        exit;
                    }

                    //if success
                    if ($stmt->rowCount() > 0)
                    {
                        header('Content-Type: application/json');

                        echo json_encode([
                            'success' => true,
                            'message' => 'Eintrag gespeichert',
                            'new_set' => [
                                'label_name' => $label_name,
                                'label_text' => $label_text]
                        ]);
                        write_log(' Eintrag '.$id.' geändert', 'INFO');

                        return;
                    }
                    else
                    {
                        header('Content-Type: application/json');

                        echo json_encode([
                            'success' => true, // True weil Buttons sonst nicht wieder erscheinen
                            'message' => 'Speichern nicht notwenig. Keine Daten wurden verändert'
                        ]);

                        return;
                    }

                }




            }
            catch (Exception $e)
            {
                header('Content-Type: application/json');

                echo json_encode([
                    'success' => false,
                    'message' => "A".$e
                ]);

            }

            break;
        case "delet_label":

            $requiredFields = ['id', 'user_id'];

            foreach ($requiredFields as $field) {
                if (!isset($_POST[$field])) {
                    header('Content-Type: application/json');
                    echo json_encode([
                        'success' => false,
                        'message' => "Fehlendes Feld:". $field
                    ]);
                    exit;
                }
            }

            $id = $_POST['id'];
            $user_id = $_POST['user_id'];

            $pdo_con= connect_pdo();

            $sql = "DELETE FROM ". TB_LABELS. " WHERE ID = :id";
            $stmt = $pdo_con->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            if(!$stmt)
            {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'message' => "Eintrag mit ID $id konnte nicht gelöscht werden. Error: ".$stmt->errorInfo()[2]
                ]);
                exit;
            }
            if($stmt->rowCount() > 0)
            {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'message' => " Eintrag mit ID $id konnte  gelöscht werden"
                ]);
                exit;
            }
            else
            {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'message' => "Eintrag mit ID $id konnte nicht gelöscht werden. Error: Kein Eintrag gefunden"
                ]);
                exit;
            }

            break;
        case "add_label":

            $requiredFields = ['label_name', 'label_text','user_id'];

            foreach ($requiredFields as $field) {
                if (!isset($_POST[$field])) {
                    header('Content-Type: application/json');
                    echo json_encode([
                        'success' => false,
                        'message' => "Fehlendes Feld:". $field
                    ]);
                    exit;
                }
            }
            $user_id = $_POST['user_id'];
            $label_name = $_POST['label_name'];
            $label_text = $_POST['label_text'];
            $id = uniqid();

            try
            {
                $pdo_con = connect_pdo();

                $sililartest_sql  = "SELECT * FROM " . TB_LABELS . " WHERE LABEL_NAME = :label_name";
                $sililartest_sql= $pdo_con->prepare($sililartest_sql);
                $sililartest_sql->bindParam(':label_name', $label_name);
                $sililartest_sql->execute();

                if($sililartest_sql->rowCount() == 0)
                {
                    $sql = "INSERT INTO " . TB_LABELS . " (ID, LABEL_NAME, LABEL_TEXT) VALUES (:id, :label_name, :label_text)";
                    $stmt = $pdo_con->prepare($sql);
                    $stmt->bindParam(':id', $id);
                    $stmt->bindParam(':label_name', $label_name);
                    $stmt->bindParam(':label_text', $label_text);
                    $stmt->execute();

                    if($stmt->rowCount() > 0)
                    {
                        header('Content-Type: application/json');
                        echo json_encode([
                            'success' => true,
                            'message' => "Label erfolgreich hinzugefügt"
                        ]);
                        exit;
                    }

                }
                else
                {
                    header('Content-Type: application/json');
                    echo json_encode([
                        'success' => false,
                        'message' => "Label existiert bereits"
                    ]);
                    exit;
                }

            }
            catch (PDOException $e)
            {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'message' => "Fehler beim Hinzufügen des Labels: " . $e->getMessage()
                ]);
                exit;
            }


            break;

        default:
            header("login.php");
            echo("B");
            break;
    }

}








