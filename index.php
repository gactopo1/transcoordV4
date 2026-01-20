<!DOCTYPE html>
<html lang="es">
<head>
    <?php 
        include "./inc/head.php";
        if (!isset($_GET['vista']) || $_GET['vista'] == "") {

                $_GET['vista'] = "trans_ind";
        }
        $vista = $_GET['vista'];
        switch ($vista) {
            case "trans_ind":
                echo '<link rel="stylesheet" href="./css/trans_ind.css">';
                echo '<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>';
                    break;
            case "abmscr":
                echo '<link rel="stylesheet" href="./css/abmscr.css">';
                break;
            case "ecuscr":
                echo '<link rel="stylesheet" href="./css/ecuscr.css">';
                break;
        }
        echo '<link rel="stylesheet" href="./css/menu.css">';
    ?>
</head>
<body>
     <?php
        if (is_file("./vistas/" . $_GET['vista'] . ".php")) {

                include "./vistas/" . $_GET['vista'] . ".php";

        } else {

                include "./vistas/nofile.php";
        }
    ?>
</body>
</html>

