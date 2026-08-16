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

            $requiredFields = ['id', 'ort', 'datum', 'zeit', 'kmStand', 'menge', 'preis', 'user_id'];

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
                $ort = $_POST['ort'];
                $datum = $_POST['datum'];
                $zeit = $_POST['zeit'];
                $kmStand = $_POST['kmStand'];
                $liter = $_POST['menge'];
                $preis = $_POST['preis'];
                $userId = $_POST['user_id'];


                // ID,DATUM,ZEIT,ORT,LITER,PREIS,KM_STAND)
                $pdo_con = connect_pdo();

                $stmt = $pdo_con->prepare("UPDATE ".TB_DATA." SET ORT=:ort,DATUM = :datum,ZEIT = :zeit,KM_STAND = :kmStand,LITER = :liter,PREIS = :preis WHERE ID =:id");
                $stmt->bindParam(':id', $id);
                $stmt->bindParam(':ort', $ort);
                $stmt->bindParam(':datum', $datum);
                $stmt->bindParam(':zeit', $zeit);
                $stmt->bindParam(':kmStand', $kmStand);
                $stmt->bindParam(':liter', $liter);
                $stmt->bindParam(':preis', $preis);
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
                            'ort' => $ort,
                            'datum' => $datum,
                            'zeit' => $zeit,
                            'kmStand' => $kmStand,
                            'liter' => $liter,
                            'preis' => $preis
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
                        'message' => 'Eintrag konnte nicht gespeichert werden'
                    ]);

                    return;
                }


            }
            catch (Exception $e)
            {
                header('Content-Type: application/json');

                echo json_encode([
                    'success' => false,
                    'message' => $e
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

        default:
            header("login.php");
            echo("B");
            break;
    }

}







