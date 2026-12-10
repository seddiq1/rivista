<!doctype html>
<?php
    require("../include/common.php");
?>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin - rivista E-R</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@100..900&family=Geist:wght@100..900&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    </head>
    <body>
        <div class="container mt-3 mb-3">
            <h1><p class="text-center">Seddiq e Praise</p></h1>
            <!-- INIZIO della NAVBAR -->
            <?php scriviNavBarAdmin(); ?>
            <!-- FINE NAVBAR -->
            
            <!-- INIZIO BOTTONI GESTIONE TABELLA -->
            <div class="container text-end mb-2">
                <a class="btn btn-outline-primary" href="sala.php?scelta=listaSala" role="button">Lista Rivista</a>
                <a class="btn btn-outline-primary disabled" href="#" role="button">Nuova Rivista</a>
            </div>
            <!-- FINE BOTTONI GESTIONE TABELLA -->
            
            <!-- INIZIO PAGINA DINAMICA -->
             <div class="alert alert-primary"><h1>Rivista/h1></div>
            <?php
                if(isset($_REQUEST['sceltarivista'])) $sr = $_REQUEST['sceltarivista']; else $sr = null;
                switch($sr){
                    case "listaRivista":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "SELECT r.id, r.titolo, r.argomento, a.nome as nomeArticolo, a.argomento AS argomentoArticolo
                                FROM sala AS s, citta AS c
                                WHERE s.idCitta=c.id";
                        $rs = $db->query($sql);

                        if($rs->num_rows > 0){
                            echo('<table class="table table-striped">
                                <caption>riviste presenti: '.$rs->num_rows.'</caption>
                                <thead>
                                    <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">titolo</th>
                                    <th scope="col">argomento</th>
                                    <th scope="col">casaEdetrice</th>
                                    <th scope="col">NumPagine</th>
                                    <th scope="col">online</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                // https://www.google.com/maps/search/?api=1&query=7-Eleven%2C37%20Swanston%20St%2C%20Melbourne%20Australia
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <th scope="row">'.$record['id'].'</th>
                                        <td>'.$record['titolo'].'</td>
                                        <td>'.$record['argomento'].'</td>
                                        <td>'.$record['casaEditrice'].'</td>
                                        <td>'.$record['NumPagine'].'</td>
                                        <td>'.$record['online'].'</td>
                                        <td><a href="https://www.google.com/maps/search/?api=1&query='.
                                            str_replace(" ", "%20", $record['titolo']).'%20'.
                                            str_replace(" ", "%20", $record['argomento']).'%20'.
                                            str_replace(" ", "%20", $record['casaEditrice']).'%20'.
                                            str_replace(" ", "%20", $record['NumPagine']).'%20'.
                                            str_replace(" ", "%20", $record['online']).'" target="new">
                                                <i class="bi bi-pin-map-fill"></i>
                                            </a>
                                        </td>
                                    </tr>');
                                }
                                echo('</tbody>
                            </table>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Nessuna città presente!</h4></div>');  
                        }
                        break;
                    }
                    default:{
                        echo('<div class="alert alert-warning" role="alert"><h4>Attenzione scelta non definita!</h4></div>');
                        break;
                    }
                }
                $db->close();
            ?>
            <!-- FINE PAGINA DINAMICA -->
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>