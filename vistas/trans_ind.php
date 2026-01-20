<?php
    require_once "./php/funcionesPHP.php";
    include "./inc/menu.php";
?>

<section class="contenedor">
    <section class="origen">
        <p class="subtitulo">Sistema Origen</p>
        <label>Tipo de coordenadas</label>
        <label for="geod-o"><input id="geod-o" onchange="obtenertipocoord('selcoordO')" type="radio" name="coordO" value="geodesicas" checked> Goedesicas</label>
        <label for="geoc-o"><input id="geoc-o" onchange="obtenertipocoord('selcoordO')" type="radio" name="coordO" value="geocentricas">Geocentricas</label>
        <label for="proy-o"><input id="proy-o" onchange="obtenertipocoord('selcoordO')" type="radio" name="coordO" value="proyectadas">Proyectadas</label>
        <div class="separador"></div>
        <label for="selcontinenteO" class="ancho200">Continente</label>
        <select id="selcontinenteO" onchange="obtenerselcontinente('selcontinenteO','selpaisO','selcoordO')" class="ancho300">
            <option disabled selected>Seleccione un continente</option>
             <?php
            $base = conexion();
            $base = $base->query('SELECT * FROM continentes');
            if ($base->rowCount() > 0) {
                    $base = $base->fetchAll();
                    foreach ($base as $fila) {
                            echo '<option value="' . $fila['nombre'] . '" >' . $fila['nombre'] . '</option>';
                    }
            }
            $base = null;
            ?>
        </select>
        <div class="separador"></div>
        <label for="selpaisO" class="ancho200">Pais</label>
        <select id="selpaisO" onchange="obtenerselpais('selpaisO','selcoordO')" class="ancho300" disabled>
            <option disabled selected>Seleccione un pais</option>
        </select>
        <div class="separador"></div>
        <div class="selec_boton">
            <label for="selcoordO" class="ancho200">Sistema de coordenadas</label>
            <select id="selcoordO" onchange="ponerabreviatura('selcoordO')" class="ancho300" disabled>
                <option disabled selected>Seleccione un sistema de coordenadas</option>
            </select>
            <input type="button" value="Detalle" id="boton_sis_o" class="boton-redondo" onclick="detallesistemas('selcoordO')">
            <label id="datumO"></label>
        </div>
        <div class="linea-divisoria"></div>
        <form class="dataform">
            <div class="titulodatos">
                <label class="labelcentro">Datos de Entrada</label>
                <input type="button" value="DD MM SS" id="boton_formatoO" class="boton-redondo" onclick="formato('boton_formatoO')">
            </div>

            <div class="labelinput">
                <label for="elaO" id="lab_O_1" class="ancho200">Latitud</label>
                <input class="imput" id="elaO" name="Latitud" type="text" placeholder="99 99 99.99" pattern="[-0-9]{2}\s[0-9]{2}\s[0-9]{2}\.[0-9]{2}">
                <label id="lab_O_1_Av" class="av"></label>
            </div>

            <div class="labelinput">
                <label for="nloO" id="lab_O_2" class="ancho200">Longitud</label>
                <input class="imput" id="nloO" name="Longitud" type="text" placeholder="999 99 99.99" pattern="[-0-9]{3}\s[0-9]{2}\s[0-9]{2}\.[0-9]{2}">
                <label id="lab_O_2_Av" class="av"></label>
            </div>     
            
            <div id="geocen_Z_O" class="labelinput">
                <label for="zO" id="lab_O_3" class="ancho200">Z </label>
                <input class="imput" id="zO" name="Z" type="text" placeholder="99999999.9999" pattern="[-0-9.]">
                <label id="lab_O_3_Av" class="av"></label>
            </div>

            <div id="h_elip_O" class="labelinput">
                <label for="hO" id="h_elip_O" class="ancho200">Alt.elip. </label>
                <input class="imput" id="hO" name="altO" type="text" placeholder="9999.9999" pattern="[-0-9.]">
                <label id="h_elip_O_Av" class="av"></label>
            </div>
            
            <div id="fecha_O" class="labelinput"> 
                <label for="fO" id="lab_F_O" class="ancho200">Fecha </label>
                <input class="imput" id="fO" name="fechao" type="date">
            </div>
        </form>
    </section>

    <section class="destino">
        <p class="subtitulo">Sistema Destino</p>
        <label>Tipo de coordenadas</label>
        <label for="geod-d"><input  id="geod-d" onchange="obtenertipocoord('selcoordD')" type="radio" name="coordD" value="geodesicas" checked> Goedesicas</label>
        <label for="geoc-d"><input  id="geoc-d" onchange="obtenertipocoord('selcoordD')" type="radio" name="coordD" value="geocentricas">Geocentricas</label>
        <label for="proy-d"><input  id="proy-d" onchange="obtenertipocoord('selcoordD')" type="radio" name="coordD" value="proyectadas">Proyectadas</label>
        <div class="separador"></div>
        <label for="selcontinenteD" class="ancho200">Continente</label>
        <select id="selcontinenteD" onchange="obtenerselcontinente('selcontinenteD','selpaisD','selcoordD')" class="ancho300">
            <option disabled selected>Seleccione un continente</option>

            <?php
                $base = conexion();
                $base = $base->query('SELECT * FROM continentes');
                if ($base->rowCount() > 0) {
                        $base = $base->fetchAll();
                        foreach ($base as $fila) {
                                echo '<option value="' . $fila['nombre'] . '" >' . $fila['nombre'] . '</option>';
                        }
                }
                $base = null;
            ?>

        </select>
        <div class="separador"></div>
        <label for="selpaisD" class="ancho200">Pais</label>
        <select id="selpaisD" onchange="obtenerselpais('selpaisD','selcoordD')" class="ancho300" disabled>
            <option disabled selected>Seleccione un pais</option>
            <!--carfar la lista desde la base de datos acorde al continente seleccionado, si es global lista vacia-->
        </select>
        <div class="separador"></div>
        <div class="selec_boton">
            <label for="selcoordD" class="ancho200">Sistema de coordenadas</label>
            <select id="selcoordD" onchange="ponerabreviatura('selcoordD')" class="ancho300" disabled>
                <option disabled selected>Seleccione un sistema de coordenadas</option>
                <!--cargar la lista desde la base de datos acorde al continente  seleccionado, si es global lista vacia-->
            </select>
            <input type="button" value="Detalle" id="boton_sis_d" class="boton-redondo" onclick="detallesistemas('selcoordD')">
            <!--<label id="datumD"></label>-->
        </div>
        <div class="linea-divisoria"></div>
        <form class="dataform">
            <div class="titulodatos">
                <label class="labelcentro">Datos de Salida</label>
                <input type="button" value="DD MM SS" id="boton_formatoD" class="boton-redondo" onclick="formato('boton_formatoD')">
            </div>
            <div class="labelinput">
                <label for="elaD" id="lab_D_1" class="ancho200">Latitud</label>
                <input class="imput" id="elaD" name="Latitud" type="text" placeholder="99 99 99.99" pattern="[-0-9]{2}\s[0-9]{2}\s[0-9]{2}\.[0-9]{2}">
                <label id="lab_D_1_Av" class="av"></label>
            </div>

            <div class="labelinput">
                <label for="nloD" id="lab_D_2" class="ancho200">Longitud</label>
                <input class="imput" id="nloD" name="Longitud" type="text" placeholder="999 99 99.99" pattern="[-0-9]{3}\s[0-9]{2}\s[0-9]{2}\.[0-9]{2}">
                <label id="lab_D_2_Av" class="av"></label>
            </div>  
            <div id="geocen_Z_D" class="labelinput">
                <label for="zD" id="lab_D_3" class="ancho200">Z</label>
                <input class="imput" id="zD" name="Z" type="text" placeholder="99999999.9999" pattern="[-0-9.]">
                <label id="lab_D_3_Av" class="av"></label>
            </div>

            <div id="h_elip_D" class="labelinput">
                <label for="hD" id="h_elip_D" class="ancho200">Alt.elip. </label>
                <input class="imput" id="hD" name="altD" type="text" placeholder="9999.9999" pattern="[-0-9.]">
                <label id="h_elip_D_Av" class="av"></label>
            </div>

            <div id="fecha_D" class="labelinput"> 
                <label for="fD" id="lab_F_D" class="ancho200">Fecha </label>
                <input class="imput" id="fD" name="fechad" type="date">
            </div>
        </form>
    </section>
</section>
<div id="barramensaje" class="barra_botones">
    <select id="seltrans" style='margin-left: 20px;'></select>
    <label id="labelmensaje"></label>
</div>
<div id="barra_botones" class="barra_botones">
    <input type="button" value="Calcular Origen -> Destino" id="boton_cal_dir" class="boton-redondo" onclick="calcular('OD',false)">
    <input type="button" value="Calcular Destino -> Origen" id="boton_cal_inv" class="boton-redondo" onclick="calcular('DO',false)" style="margin-left: 10px;">
    <input type="button" value="Cargar Archivo" id="boton_archivo" class="boton-redondo" onclick="cargararchivo()" style="margin-left: 10px;">
</div>
<div id="ventana">
    <div id="div_boton_cerrar" style="display: flex; justify-content: space-between; align-items: center;">
        <Label class="subtitulo" id="titulo_detalle" ></Label>
        <input type="button" id="boton_cerrar_ventana" class="boton-redondo" value="Cerrar" onclick="cerrarventana('ventana')">
    </div>
    <div id="cuerpo_ventana" style="width: 800px; display: flex; margin-top: 10px;">
        <div id="campos_ventana" style="flex: 1;  cursor: move;" ></div>
        <div id="map" style="height: 400px; flex: 1; cursor: default;" ></div>
    </div>
</div>
<div id="archivoexcel">
    <div id="barra_archivo">
        <input type="file" id="my_file_input" accept=".xls,.xlsx,.xlsm,.csv, .gpx, .kml, .kmz, .dxf">
        <input type="button" value="Volver" id="boton_volver_archivo" class="boton-redondo" onclick="cerrararchivo()">
        <input type="button" value="Calcular Origen -> Destino" id="boton_cal_archivo" class="boton-redondo" onclick="calcular('OD',true)">
        <input style="display: none; margin-left: 20px" type="button" value="Descargar Archivo" id="boton_descargar_archivo" class="boton-redondo" onclick="descargararchivo()">
    </div>
    <div class="linea-divisoria"></div>
    <div id="contenedor">
        <div class="origen">
            <table id='tabla_origen'>
            </table>
        </div>
        <div class="destino">
            <table id='tabla_destino'>
            </table>
        </div>
    </div>
</div>
<script src="./js/funcionesJS_trans.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.16.9/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/togeojson/0.16.0/togeojson.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.7.1/jszip.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/dxf-parser@1.1.2/dist/dxf-parser.min.js"></script>
<script
  src="https://code.jquery.com/jquery-3.7.1.min.js"
  integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
  crossorigin="anonymous">
</script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
     crossorigin=""></script>