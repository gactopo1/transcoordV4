<?php
require_once "./php/funcionesPHP.php";
include "./inc/menu.php";
?>

<div class="contenedor">
    <div id="menuabm">
        <nav id="navabm">
            <ul id="listaabm">
                <li class="itemlistaabm">Meridianos</li>
                <li class="itemlistaabm">Elipsoides</li>
                <li class="itemlistaabm">Datum Horizontal</li>
                <li class="itemlistaabm">Datum Vertical</li>
                <li class="itemlistaabm">Paices</li>
                <li class="itemlistaabm">Areas de uso</li>
                <li class="itemlistaabm">Unidades</li>
                <li class="itemlistaabm">Sistemas de coordenadas Geodesicas</li>
                <li class="itemlistaabm">Sistemas de coordenadas Geocentricas</li>
                <li class="itemlistaabm">Sistemas de coordenadas Proyectadas</li>
                <li class="itemlistaabm">Sistemas de coordenadas Verticales</li>
                <li class="itemlistaabm">Transformaciones de Datum</li>
                <li class="itemlistaabm">Transformaciones Concatenadas</li>
                <li class="itemlistaabm">Transformaciones Parametricas</li>
                <li class="itemlistaabm">Transformaciones Verticales</li>
            </ul>
        </nav>  
    </div>
    <div id="cuerpoabm">
        <div id="formulario-meridianos" class="formulario">
            <p class="subtitulo">Meridianos</p>
            <div class="linea-divisoria"></div>
            <div class="labelinput">
                <label class="ancho100">Codigo</label>
                <input class="imput" id="codMer" name="codMer" type="text" onkeydown="moverfoco(event,'nomMer')">
                <label style="margin-left: 22px; display: inline-block;">Buscar</label>
                <select id="buscarMer" onchange="llenarformulario('buscarMer')" class="ancho400" >
                    <option disabled selected>Seleccione un Meridiano</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho100">Nombre</label>
                <input class="imput" id="nomMer" name="nomMer" type="text" size="88" onkeydown="moverfoco(event,'lonMer')">
            </div>
            <div class="labelinput">
                <label class="ancho100">Longitud</label>
                <input class="imput" id="lonMer" name="lonMer" type="text" onkeydown="moverfoco(event,'uniMer')">
            </div>
            <div class="labelinput">
                <label class="ancho100">Unidad</label>
                <input class="imput" id="uniMer" name="uniMer" type="text" onkeydown="moverfoco(event,'guardarMer')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="seluniMer" onchange="ponercodigo('seluniMer','uniMer')" class="ancho300" >
                    <option disabled selected>Seleccione una unidad angular</option>
                </select>
            </div>
            <div class="linea-divisoria"></div>
            <div class="barra_botones">
                <input type="button" value="Guardar" id="guardarMer" class="boton-redondo" onclick="guardar('Meridianos')">
                <input type="button" value="Cancelar" id="cancelarMer" class="boton-redondo" onclick="cancelar('Meridianos')" style="margin-left: 10px;">
                <input type="button" value="Borrar" id="borrarMer" class="boton-redondo" onclick="borrar('Meridianos')" style="margin-left: 10px;">
            </div>
        </div>
        
        <div id="formulario-elipsoides" class="formulario">
            <p class="subtitulo">Elipsoides</p>
            <div class="linea-divisoria"></div>
            <div class="labelinput">
                <label class="ancho100">Codigo</label>
                <input class="imput" id="codEli" name="codEli" type="text" onkeydown="moverfoco(event,'nomEli')">
                <label style="margin-left: 22px; display: inline-block;">Buscar</label>
                <select id="buscarEli" onchange="llenarformulario('buscarEli')" class="ancho400" >
                    <option disabled selected>Seleccione un Elipsoide</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho100">Nombre</label>
                <input class="imput" id="nomEli" name="nomEli" type="text" size="88" onkeydown="moverfoco(event,'desEli')">
            </div>
            <div class="labelinput">
                <label class="ancho100">Descripción</label>
                <input class="imput" id="desEli" name="desEli" type="text" size="88" onkeydown="moverfoco(event,'mayEli')">
            </div>
            <div class="labelinput">
                <label class="ancho100">Semieje Mayor</label>
                <input class="imput" id="mayEli" name="mayEli" type="text" onkeydown="moverfoco(event,'menEli')">
            </div>
            <div class="labelinput">
                <label class="ancho100">Semieje Menor</label>
                <input class="imput" id="menEli" name="menEli" type="text" onkeydown="moverfoco(event,'aplEli')">
            </div>
            <div class="labelinput">
                <label class="ancho100">1/Aplanamiento</label>
                <input class="imput" id="aplEli" name="aplEli" type="text" onkeydown="moverfoco(event,'uniEli')">
            </div>
            <div class="labelinput">
                <label class="ancho100">Unidad</label>
                <input class="imput" id="uniEli" name="uniEli" type="text" onkeydown="moverfoco(event,'guardarEli')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="seluniEli" onchange="ponercodigo('seluniEli','uniEli')" class="ancho300" >
                    <option disabled selected>Seleccione una unidad lineal</option>
                </select>
            </div>
            <div class="linea-divisoria"></div>
            <div class="barra_botones">
                <input type="button" value="Guardar" id="guardarEli" class="boton-redondo" onclick="guardar('Elipsoides')">
                <input type="button" value="Cancelar" id="cancelarEli" class="boton-redondo" onclick="cancelar('Elipsoides')" style="margin-left: 10px;">
                <input type="button" value="Borrar" id="borrarEli" class="boton-redondo" onclick="borrar('Elipsoides')" style="margin-left: 10px;">
            </div>
        </div>
        <div id="formulario-datum-horizontal" class="formulario">
            <p class="subtitulo">Datum Horizontal</p>
            <div class="linea-divisoria"></div>
            <div class="labelinput">
                <label class="ancho100">Codigo</label>
                <input class="imput" id="codDatH" name="codDatH" type="text" onkeydown="moverfoco(event,'nomDatH')">
                <label style="margin-left: 22px; display: inline-block;">Buscar</label>
                <select id="buscarDatH" onchange="llenarformulario('buscarDatH')" class="ancho400" >
                    <option disabled selected>Seleccione un Datum Horizontal</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho100">Nombre</label>
                <input class="imput" id="nomDatH" name="nomDatH" type="text" size="88" onkeydown="moverfoco(event,'eliDatH')">
            </div>
            <div class="labelinput">
                <label class="ancho100">Elipsoide</label>
                <input class="imput" id="eliDatH" name="eliDatH" type="text" onkeydown="moverfoco(event,'merDatH')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="seleliDatH" onchange="ponercodigo('seleliDatH','eliDatH')" class="ancho300" >
                    <option disabled selected>Seleccione un Elipsoide</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho100">Meridiano</label>
                <input class="imput" id="merDatH" name="merDatH" type="text" onkeydown="moverfoco(event,'guardarDatH')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="selmerDatH" onchange="ponercodigo('selmerDatH','merDatH')" class="ancho300" >
                    <option disabled selected>Seleccione un Meridiano</option>
                </select>
            </div>
            <div class="linea-divisoria"></div>
            <div class="barra_botones">
                <input type="button" value="Guardar" id="guardarDatH" class="boton-redondo" onclick="guardar('DatumHor')">
                <input type="button" value="Cancelar" id="cancelarDatH" class="boton-redondo" onclick="cancelar('DatumHor')" style="margin-left: 10px;">
                <input type="button" value="Borrar" id="borrarDatH" class="boton-redondo" onclick="borrar('DatumHor')" style="margin-left: 10px;">
            </div>
        </div>
        <div id="formulario-datum-vertical" class="formulario">
            <p class="subtitulo">Datum Vertical</p>
            <div class="linea-divisoria"></div>
            <div class="labelinput">
                <label class="ancho100">Codigo</label>
                <input class="imput" id="codDatV" name="codDatV" type="text" onkeydown="moverfoco(event,'nomDatV')">
                <label style="margin-left: 22px; display: inline-block;">Buscar</label>
                <select id="buscarDatV" onchange="llenarformulario('buscarDatV')" class="ancho400" >
                    <option disabled selected>Seleccione un Datum Vertical</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho100">Nombre</label>
                <input class="imput" id="nomDatV" name="nomDatV" type="text" size="88" onkeydown="moverfoco(event,'desDatV')">
            </div>
            <div class="labelinput">
                <label class="ancho100">Descripción</label>
                <input class="imput" id="desDatV" name="desDatV" type="text" size="88" onkeydown="moverfoco(event,'guardarDatV')">
            </div>
            <div class="linea-divisoria"></div>
            <div class="barra_botones">
                <input type="button" value="Guardar" id="guardarDatV" class="boton-redondo" onclick="guardar('DatumVer')">
                <input type="button" value="Cancelar" id="cancelarDatV" class="boton-redondo" onclick="cancelar('DatumVer')" style="margin-left: 10px;">
                <input type="button" value="Borrar" id="borrarDatV" class="boton-redondo" onclick="borrar('DatumVer')" style="margin-left: 10px;">
            </div>
        </div>
        <div id="formulario-paices" class="formulario">
            <p class="subtitulo">Paices</p>
            <div class="linea-divisoria"></div>
            <div class="labelinput">
                <label class="ancho100">Continente</label>
                <select id="buscarContinente" onchange="cargarpais('buscarPais','buscarContinente')" class="ancho400" >
                    <option disabled selected>Seleccione un Continente</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho100">Nombre</label>
                <input class="imput" id="nomPais" name="nomPais" type="text" onkeydown="moverfoco(event,'guardarPais')">
                <label style="margin-left: 22px; display: inline-block;">Buscar</label>
                <select id="buscarPais" onchange="ponercodigo('buscarPais','nomPais')" class="ancho400" >
                    <option disabled selected>Seleccione un Pais</option>
                </select>
            </div>
            <div class="linea-divisoria"></div>
            <div class="barra_botones">
                <input type="button" value="Guardar" id="guardarPais" class="boton-redondo" onclick="guardar('Pais')">
                <input type="button" value="Cancelar" id="cancelarPais" class="boton-redondo" onclick="cancelar('Pais')" style="margin-left: 10px;">
                <input type="button" value="Borrar" id="borrarPais" class="boton-redondo" onclick="borrar('Pais')" style="margin-left: 10px;">
            </div>
        </div>
        <div id="formulario-areas-de-uso" class="formulario">
            <p class="subtitulo">Areas de uso</p>
            <div class="linea-divisoria"></div>
            <div class="labelinput">
                <label class="ancho100">Codigo</label>
                <input class="imput" id="codUso" name="codUso" type="text" onkeydown="moverfoco(event,'nomUso')">
                <label style="margin-left: 22px; display: inline-block;">Buscar</label>
                <select id="buscarUso" onchange="llenarformulario('buscarUso')" class="ancho400" >
                    <option disabled selected>Seleccione un Area de Uso</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho100">Nombre</label>
                <input class="imput" id="nomUso" name="nomUso" type="text" size="88" onkeydown="moverfoco(event,'lat1Uso')">
            </div>
            <div class="labelinput">
                <label class="ancho100">Latitud (NO)</label>
                <input class="imput" id="lat1Uso" name="lat1Uso" type="text" onkeydown="moverfoco(event,'lon1Uso')">
            </div>
            <div class="labelinput">
                <label class="ancho100">Longitud (NO)</label>
                <input class="imput" id="lon1Uso" name="lon1Uso" type="text" onkeydown="moverfoco(event,'lat2Uso')">
            </div>
            <div class="labelinput">
                <label class="ancho100">Latitud (SE)</label>
                <input class="imput" id="lat2Uso" name="lat2Uso" type="text" onkeydown="moverfoco(event,'lon2Uso')">
            </div>
            <div class="labelinput">
                <label class="ancho100">Longitud (SE)</label>
                <input class="imput" id="lon2Uso" name="lon2Uso" type="text" onkeydown="moverfoco(event,'guardarUso')">
            </div>
            <div class="linea-divisoria"></div>
            <div class="barra_botones">
                <input type="button" value="Guardar" id="guardarUso" class="boton-redondo" onclick="guardar('Uso')">
                <input type="button" value="Cancelar" id="cancelarUso" class="boton-redondo" onclick="cancelar('Uso')" style="margin-left: 10px;">
                <input type="button" value="Borrar" id="borrarUso" class="boton-redondo" onclick="borrar('Uso')" style="margin-left: 10px;">
            </div>
        </div>
        <div id="formulario-unidades" class="formulario">
            <p class="subtitulo">Unidades</p>
            <div class="linea-divisoria"></div>
            <div class="labelinput">
                <label class="ancho100">Codigo</label>
                <input class="imput" id="codUni" name="codUni" type="text" onkeydown="moverfoco(event,'nomUni')">
                <label style="margin-left: 22px; display: inline-block;">Buscar</label>
                <select id="buscarUni" onchange="llenarformulario('buscarUni')" class="ancho400" >
                    <option disabled selected>Seleccione una Unidad</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho100">Nombre</label>
                <input class="imput" id="nomUni" name="nomUni" type="text" size="88" onkeydown="moverfoco(event,'desUni')">
            </div>
            <div class="labelinput">
                <label class="ancho100">Descripción</label>
                <input class="imput" id="desUni" name="desUni" type="text" size="88" onkeydown="moverfoco(event,'abrUni')">
            </div>
            <div class="labelinput">
                <label class="ancho100">Abreviatura</label>
                <input class="imput" id="abrUni" name="abrUni" type="text" size="10" onkeydown="moverfoco(event,'facUni')">
            </div>
            <div class="labelinput">
                <label class="ancho100">Factor</label>
                <input class="imput" id="facUni" name="facUni" type="text"  onkeydown="moverfoco(event,'tipUni')">
            </div>
            <label class="ancho100">Tipo</label>
            <label class="alto25"><input onchange="moverfoco(event,'guardarUni')" type="radio" name="tipUni" value="Lineal" checked> Lineal</label>
            <label class="alto25"><input onchange="moverfoco(event,'guardarUni')" type="radio" name="tipUni" value="Angular">Angular</label>
            <label class="alto25"><input onchange="moverfoco(event,'guardarUni')" type="radio" name="tipUni" value="Escala">Escala</label>
            <div class="linea-divisoria"></div>
            <div class="barra_botones">
                <input type="button" value="Guardar" id="guardarUni" class="boton-redondo" onclick="guardar('Uni')">
                <input type="button" value="Cancelar" id="cancelarUni" class="boton-redondo" onclick="cancelar('Uni')" style="margin-left: 10px;">
                <input type="button" value="Borrar" id="borrarUni" class="boton-redondo" onclick="borrar('Uni')" style="margin-left: 10px;">
            </div>
        </div>
        <div id="formulario-sistemas-de-coordenadas-geodesicas" class="formulario">
            <p class="subtitulo">Sistemas de coordenadas Geodesicas</p>
            <div class="linea-divisoria"></div>
            <div class="labelinput">
                <label  style="display: inline-block;">Filtros de busqueda</label>
                <select id="filtroGeoContinente" onchange="cargarbuscarcon('filtroGeoContinente','filtroGeoPais','buscarGeo')" class="ancho200" style="margin-left: 20px;" >
                    <option disabled selected>Seleccione un Continente</option>
                </select>
                <select id="filtroGeoPais" onchange="cargarbuscarpais('filtroGeoContinente','filtroGeoPais','buscarGeo')" class="ancho400" style="margin-left: 10px;" >
                    <option disabled selected>Seleccione un Pais</option>
                </select>
            </div> 
            <div class="linea-divisoria"></div>
            <div class="labelinput">
                <label class="ancho100">Codigo</label>
                <input class="imput" id="codGeo" name="codGeo" type="text" onkeydown="moverfoco(event,'nomGeo')">
                <label style="margin-left: 22px; display: inline-block;">Buscar</label>
                <select id="buscarGeo" onchange="llenarformulario('buscarGeo')" class="ancho400" >
                    <option disabled selected>Seleccione un Sistema de Coordenadas Geodesicas</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho100">Nombre</label>
                <input class="imput" id="nomGeo" name="nomGeo" type="text" size="88" onkeydown="moverfoco(event,'datGeo')">
            </div>
            <div class="labelinput">
                <label class="ancho100">Datum</label>
                <input class="imput" id="datGeo" name="datGeo" type="text" onkeydown="moverfoco(event,'usoGeo')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="seldatGeo" onchange="ponercodigo('seldatGeo','datGeo')" class="ancho400" >
                    <option disabled selected>Seleccione un Datum Horizontal</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho100">Continente</label>
                <select id="selconGeo" onchange="cargarpais('selpaisGeo','selconGeo')" class="ancho200" >
                    <option disabled selected>Seleccione un Continente</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho100" style="margin-top: 5px;">Pais</label>
                <select id="selpaisGeo" onchange="cargarcontinente('selconGeo','selpaisGeo')" class="ancho400" >
                    <option disabled selected>Seleccione un Pais</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho100">Area de uso</label>
                <input class="imput" id="usoGeo" name="usoGeo" type="text" onkeydown="moverfoco(event,'conGeo')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="selusoGeo" onchange="ponercodigo('selusoGeo','usoGeo')" class="ancho400" >
                    <option disabled selected>Seleccione un Area de uso</option>
                </select>
            </div>
            <div class="linea-divisoria"></div>
            <div class="barra_botones">
                <input type="button" value="Guardar" id="guardarGeo" class="boton-redondo" onclick="guardar('Geodesicas')">
                <input type="button" value="Cancelar" id="cancelarGeo" class="boton-redondo" onclick="cancelar('Geodesicas')" style="margin-left: 10px;">
                <input type="button" value="Borrar" id="borrarGeo" class="boton-redondo" onclick="borrar('Geodesicas')" style="margin-left: 10px;">
            </div>
        </div>
        <div id="formulario-sistemas-de-coordenadas-geocentricas" class="formulario">
            <p class="subtitulo">Sistemas de coordenadas Geocentricas</p>
            <div class="linea-divisoria"></div>
            <div class="labelinput">
                <label  style="display: inline-block;">Filtros de busqueda</label>
                <select id="filtroGeocenContinente" onchange="cargarbuscarcon('filtroGeocenContinente','filtroGeocenPais','buscarGeocen')" class="ancho200" style="margin-left: 20px;" >
                    <option disabled selected>Seleccione un Continente</option>
                </select>
                <select id="filtroGeocenPais" onchange="cargarbuscarpais('filtroGeocenContinente','filtroGeocenPais','buscarGeocen')" class="ancho400" style="margin-left: 10px;" >
                    <option disabled selected>Seleccione un Pais</option>
                </select>
            </div> 
            <div class="linea-divisoria"></div>
            <div class="labelinput">
                <label class="ancho100">Codigo</label>
                <input class="imput" id="codGeocen" name="codGeocen" type="text" onkeydown="moverfoco(event,'nomGeocen')">
                <label style="margin-left: 22px; display: inline-block;">Buscar</label>
                <select id="buscarGeocen" onchange="llenarformulario('buscarGeocen')" class="ancho400" >
                    <option disabled selected>Seleccione un Sistema de Coordenadas Geocentricas</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho100">Nombre</label>
                <input class="imput" id="nomGeocen" name="nomGeocen" type="text" size="88" onkeydown="moverfoco(event,'datGeocen')">
            </div>
            <div class="labelinput">
                <label class="ancho100">Datum</label>
                <input class="imput" id="datGeocen" name="datGeocen" type="text" onkeydown="moverfoco(event,'usoGeocen')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="seldatGeocen" onchange="ponercodigo('seldatGeocen','datGeocen')" class="ancho400" >
                    <option disabled selected>Seleccione un Datum Horizontal</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho100">Continente</label>
                <select id="selconGeocen" onchange="cargarpais('selpaisGeocen','selconGeocen')" class="ancho200" >
                    <option disabled selected>Seleccione un Continente</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho100" style="margin-top: 5px;">Pais</label>
                <select id="selpaisGeocen" onchange="cargarcontinente('selconGeocen','selpaisGeocen')" class="ancho400" >
                    <option disabled selected>Seleccione un Pais</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho100">Area de uso</label>
                <input class="imput" id="usoGeocen" name="usoGeocen" type="text" onkeydown="moverfoco(event,'guardarGeocen')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="selusoGeocen" onchange="ponercodigo('selusoGeocen','usoGeocen')" class="ancho400" >
                    <option disabled selected>Seleccione un Area de uso</option>
                </select>
            </div>
            <div class="linea-divisoria"></div>
            <div class="barra_botones">
                <input type="button" value="Guardar" id="guardarGeocen" class="boton-redondo" onclick="guardar('Geocentricas')">
                <input type="button" value="Cancelar" id="cancelarGeocen" class="boton-redondo" onclick="cancelar('Geocentricas')" style="margin-left: 10px;">
                <input type="button" value="Borrar" id="borrarGeocen" class="boton-redondo" onclick="borrar('Geocentricas')" style="margin-left: 10px;">
            </div>
        </div>
        <div id="formulario-sistemas-de-coordenadas-proyectadas" class="formulario">
            <p class="subtitulo">Sistemas de coordenadas Proyectadas</p>
            <div class="linea-divisoria"></div>
            <div class="labelinput">
                <label  style="display: inline-block;">Filtros de busqueda</label>
                <select id="filtroProContinente" onchange="cargarbuscarcon('filtroProContinente','filtroProPais','buscarPro')" class="ancho200" style="margin-left: 20px;" >
                    <option disabled selected>Seleccione un Continente</option>
                </select>
                <select id="filtroProPais" onchange="cargarbuscarpais('filtroProContinente','filtroProPais','buscarPro')" class="ancho400" style="margin-left: 10px;" >
                    <option disabled selected>Seleccione un Pais</option>
                </select>
            </div> 
            <div class="linea-divisoria"></div>
            <div class="labelinput">
                <label class="ancho100">Codigo</label>
                <input class="imput" id="codPro" name="codPro" type="text" onkeydown="moverfoco(event,'nomPro')">
                <label style="margin-left: 22px; display: inline-block;">Buscar</label>
                <select id="buscarPro" onchange="llenarformulario('buscarPro')" class="ancho400" >
                    <option disabled selected>Seleccione un Sistema de Coordenadas Proyectadas</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho100" >Nombre</label>
                <input class="imput" id="nomPro" name="nomPro" type="text" size="88" onkeydown="moverfoco(event,'proPro')">
            </div>
            <div class="labelinput">
                <label class="ancho100">Geodesicas</label>
                <input class="imput" id="geoPro" name="geoPro" type="text" onkeydown="moverfoco(event,'datPro')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="selgeoPro" onchange="ponercodigo('selgeoPro','geoPro')" class="ancho400" >
                    <option disabled selected>Seleccione un sistema de Coordenadas Geodesicas</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho100">Datum</label>
                <input class="imput" id="datPro" name="datPro" type="text" onkeydown="moverfoco(event,'usoPro')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="seldatPro" onchange="ponercodigo('seldatPro','datPro')" class="ancho400" >
                    <option disabled selected>Seleccione un Datum Horizontal</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho100">Continente</label>
                <select id="selconPro" onchange="cargarpais('selpaisPro','selconPro')" class="ancho200" >
                    <option disabled selected>Seleccione un Continente</option>
                </select>
                <label style="margin-left: 22px; display: inline-block;">Pais</label>
                <select id="selpaisPro" onchange="cargarcontinente('selconPro','selpaisPro')" class="ancho400" >
                    <option disabled selected>Seleccione un pais</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho100">Area de uso</label>
                <input class="imput" id="usoPro" name="usoPro" type="text" onkeydown="moverfoco(event,'selconPro')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="selusoPro" onchange="ponercodigo('selusoPro','usoPro')" class="ancho400" >
                    <option disabled selected>Seleccione un Area de uso</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho100">Proyeccion</label>
                <select id="selproPro" onchange="ponerparametros('parametrosPro','selproPro')" class="ancho400" >
                    <option disabled selected>Seleccione una Proyeccion</option>
                </select>
            </div>
            <div class="linea-divisoria"></div>
            <div id="parametrosPro" style="display: none;">
            </div> 
            <div class="linea-divisoria"></div>
            <div class="barra_botones">
                <input type="button" value="Guardar" id="guardarGeocen" class="boton-redondo" onclick="guardar('Geocentricas')">
                <input type="button" value="Cancelar" id="cancelarGeocen" class="boton-redondo" onclick="cancelar('Geocentricas')" style="margin-left: 10px;">
                <input type="button" value="Borrar" id="borrarGeocen" class="boton-redondo" onclick="borrar('Geocentricas')" style="margin-left: 10px;">
            </div>
        </div>
        <div id="formulario-sistemas-de-coordenadas-verticales" class="formulario">
            <p class="subtitulo">Sistemas de coordenadas Verticales</p>
            <div class="linea-divisoria"></div>
            <div class="labelinput">
                <label class="ancho100">Codigo</label>
                <input class="imput" id="codVer" name="codVer" type="text" onkeydown="moverfoco(event,'nomVer')">
                <label style="margin-left: 22px; display: inline-block;">Buscar</label>
                <select id="buscarVer" onchange="llenarformulario('buscarVer')" class="ancho400" >
                    <option disabled selected>Seleccione un Sistema de Coordenadas Verticales</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho100">Nombre</label>
                <input class="imput" id="nomVer" name="nomVer" type="text" size="88" onkeydown="moverfoco(event,'desVer')">
            </div>
            <div class="labelinput">
                <label class="ancho100">Descripción</label>
                <input class="imput" id="desVer" name="desVer" type="text" size="88" onkeydown="moverfoco(event,'datVer')">
            </div>
            <div class="labelinput">
                <label class="ancho100">Datum</label>
                <input class="imput" id="datVer" name="datVer" type="text" onkeydown="moverfoco(event,'usoVer')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="seldatVer" onchange="ponercodigo('seldatVer','datVer')" class="ancho400" >
                    <option disabled selected>Seleccione un Datum Vertical</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho100">Area de uso</label>
                <input class="imput" id="usoVer" name="usoVer" type="text" onkeydown="moverfoco(event,'guardarVer')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="selusoVer" onchange="ponercodigo('selusoVer','usoVer')" class="ancho400" >
                    <option disabled selected>Seleccione un Area de uso</option>
                </select>
            </div>
            <div class="linea-divisoria"></div>
            <div class="barra_botones">
                <input type="button" value="Guardar" id="guardarVer" class="boton-redondo" onclick="guardar('Verticales')">
                <input type="button" value="Cancelar" id="cancelarVer" class="boton-redondo" onclick="cancelar('Verticales')" style="margin-left: 10px;">
                <input type="button" value="Borrar" id="borrarVer" class="boton-redondo" onclick="borrar('Verticales')" style="margin-left: 10px;">
            </div>
        </div>
        <div id="formulario-transformaciones-de-datum" class="formulario">
            <p class="subtitulo">Transformaciones de Datum</p>
            <div class="linea-divisoria"></div>
            <div class="labelinput">
                <label class="ancho120">Codigo</label>
                <input class="imput" id="codTranDat" name="codTranDat" type="text" onkeydown="moverfoco(event,'nomTranDat')">
                <label style="margin-left: 22px; display: inline-block;">Buscar</label>
                <select id="buscarTranDat" onchange="llenarformulario('buscarTranDat')" class="ancho400" >
                    <option disabled selected>Seleccione una Transformacion de Datum</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho120">Nombre</label>
                <input class="imput" id="nomTranDat" name="nomTranDat" type="text" size="88" onkeydown="moverfoco(event,'desTranDat')">
            </div>
            <div class="labelinput">
                <label class="ancho120">Descripción</label>
                <input class="imput" id="desTranDat" name="desTranDat" type="text" size="88" onkeydown="moverfoco(event,'is2dTranDat')">
            </div>
            <div class="labelinput">
                <label class="ancho120" >Es 2D</label>
                <input style="display: inline-block;" class="imput" id="is2dTranDat" name="is2dTranDat" type="text" size="1" placeholder="9" pattern="[-0-9]" onkeydown="moverfoco(event,'revTranDat')">
                <label style="display: inline-block; margin-left: 10px;" >Reversible</label>
                <input style="display: inline-block; margin-left: 5px;" class="imput" id="revTranDat" name="ravTranDat" type="text" size="1" placeholder="9" pattern="[-0-9]" onkeydown="moverfoco(event,'exaTranDat')">
                <label style="display: inline-block; margin-left: 20px;" >Exactitud</label>
                <input style="display: inline-block;margin-left: 15px" class="imput" id="exaTranDat" name="exaTranDat" type="text" size="6" placeholder="99.999" pattern="[-0-9]" onkeydown="moverfoco(event,'sisoriTranDat')">
            </div>
            <div class="labelinput">
                <label class="ancho120">Sistema Origen</label>
                <input class="imput" id="sisoriTranDat" name="sisoriTranDat" type="text" onkeydown="moverfoco(event,'sisdesTranDat')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="selsisoriTranDat" onchange="ponercodigo('selsisoriTranDat','sisoriTranDat')" class="ancho400" >
                    <option disabled selected>Seleccione un Sistema de Coordenadas Geodesicas</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho120">Sistema Destino</label>
                <input class="imput" id="sisdesTranDat" name="sisdesTranDat" type="text" onkeydown="moverfoco(event,'usoTranDat')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="selsisdesTranDat" onchange="ponercodigo('selsisdesTranDat','sisdesTranDat')" class="ancho400" >
                    <option disabled selected>Seleccione un Sistema de Coordenadas Geodesicas</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho120">Area de Uso</label>
                <input class="imput" id="usoTranDat" name="usoTranDat" type="text" onkeydown="moverfoco(event,'traTranDat')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="selusoTranDat" onchange="ponercodigo('selusoTranDat','usoTranDat')" class="ancho400" >
                    <option disabled selected>Seleccione un Area de uso</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho120">Transformación</label>
                <input class="imput" id="traTranDat" name="traTranDat" type="text" onkeydown="">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="seltraTranDat" onchange="" class="ancho400" >
                    <option disabled selected>Seleccione un Metodo de Transformación</option>
                </select>
            </div>
            <div id="parametrosTraDat">
                <div class="linea-divisoria"></div>
            </div> 
        </div>
        <div id="formulario-transformaciones-concatenadas" class="formulario">
            <p class="subtitulo">Transformaciones Concatenadas</p>
            <div class="linea-divisoria"></div>
            <div class="labelinput">
                <label class="ancho120">Codigo</label>
                <input class="imput" id="codTranCon" name="codTranCon" type="text" onkeydown="moverfoco(event,'nomTranCon')">
                <label style="margin-left: 22px; display: inline-block;">Buscar</label>
                <select id="buscarTranCon" onchange="llenarformulario('buscarTranCon')" class="ancho400" >
                    <option disabled selected>Seleccione una Transformacion de Datum</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho120">Nombre</label>
                <input class="imput" id="nomTranCon" name="nomTranCon" type="text" size="88" onkeydown="moverfoco(event,'desTranCon')">
            </div>
            <div class="labelinput">
                <label class="ancho120">Descripción</label>
                <input class="imput" id="desTranCon" name="desTranCon" type="text" size="88" onkeydown="moverfoco(event,'exaTranCon')">
            </div>
            <div class="labelinput">
                <label class="ancho120" >Exactitud</label>
                <input class="imput" id="exaTranCon" name="exaTranCon" type="text" size="6" placeholder="99.999" pattern="[-0-9]" onkeydown="moverfoco(event,'sisoriTranCon')">
            </div>
            <div class="labelinput">
                <label class="ancho120">Sistema Origen</label>
                <input class="imput" id="sisoriTranCon" name="sisoriTranCon" type="text" onkeydown="moverfoco(event,'sisdesTranCon')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="selsisoriTranCon" onchange="ponercodigo('selsisoriTranCon','sisoriTranCon')" class="ancho400" >
                    <option disabled selected>Seleccione un Sistema de Coordenadas Geodesicas</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho120">Sistema Destino</label>
                <input class="imput" id="sisdesTranCon" name="sisdesTranCon" type="text" onkeydown="moverfoco(event,'usoTranCon')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="selsisdesTranCon" onchange="ponercodigo('selsisdesTranCon','sisdesTranCon')" class="ancho400" >
                    <option disabled selected>Seleccione un Sistema de Coordenadas Geodesicas</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho120">Area de Uso</label>
                <input class="imput" id="usoTranCon" name="usoTranCon" type="text" onkeydown="moverfoco(event,'tran1Con')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="selusoTranCon" onchange="ponercodigo('selusoTranCon','usoTranCon')" class="ancho400" >
                    <option disabled selected>Seleccione un Area de uso</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho120">Tranformacion 1</label>
                <input class="imput" id="tran1Con" name="tran1Con" type="text" onkeydown="moverfoco(event,'tran2Con')">
                <label style="margin-left: 22px; display: inline-block;">Buscar</label>
                <select id="seltran1Con" onchange="ponercodigo('seltran1Con','tran1Con')" class="ancho400" >
                    <option disabled selected>Seleccione una Transformacion de Datum</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho120">Tranformacion 2</label>
                <input class="imput" id="tran2Con" name="tran2Con" type="text" onkeydown="moverfoco(event,'tran3Con')">
                <label style="margin-left: 22px; display: inline-block;">Buscar</label>
                <select id="seltran2Con" onchange="ponercodigo('seltran2Con','tran2Con')" class="ancho400" >
                    <option disabled selected>Seleccione una Transformacion de Datum</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho120">Tranformacion 3</label>
                <input class="imput" id="tran3Con" name="tran3Con" type="text" onkeydown="moverfoco(event,'tran4Con')">
                <label style="margin-left: 22px; display: inline-block;">Buscar</label>
                <select id="seltran3Con" onchange="ponercodigo('seltran3Con','tran3Con')" class="ancho400" >
                    <option disabled selected>Seleccione una Transformacion de Datum</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho120">Tranformacion 4</label>
                <input class="imput" id="tran4Con" name="tran4Con" type="text" onkeydown="moverfoco(event,'guardarTranCon')">
                <label style="margin-left: 22px; display: inline-block;">Buscar</label>
                <select id="seltran4Con" onchange="ponercodigo('seltran4Con','tran4Con')" class="ancho400" >
                    <option disabled selected>Seleccione una Transformacion de Datum</option>
                </select>
            </div>
            <div class="linea-divisoria"></div>
            <div class="barra_botones">
                <input type="button" value="Guardar" id="guardarTranCon" class="boton-redondo" onclick="guardar('TranCon')">
                <input type="button" value="Cancelar" id="cancelarTranCon" class="boton-redondo" onclick="cancelar('TranCon')" style="margin-left: 10px;">
                <input type="button" value="Borrar" id="borrarTranCon" class="boton-redondo" onclick="borrar('TranCon')" style="margin-left: 10px;">
            </div>
        </div>
        <div id="formulario-transformaciones-parametricas" class="formulario">
            <p class="subtitulo">Transformaciones Parametricas</p>
            <div class="linea-divisoria"></div>
            <div class="labelinput">
                <label class="ancho120">Codigo</label>
                <input class="imput" id="codTranPar" name="codTranPar" type="text" onkeydown="moverfoco(event,'nomTranPar')">
                <label style="margin-left: 22px; display: inline-block;">Buscar</label>
                <select id="buscarTranPar" onchange="llenarformulario('buscarTranPar')" class="ancho400" >
                    <option disabled selected>Seleccione una Transformacion Parametrica</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho120">Nombre</label>
                <input class="imput" id="nomTranPar" name="nomTranPar" type="text" size="88" onkeydown="moverfoco(event,'desTranPar')">
            </div>
            <div class="labelinput">
                <label class="ancho120">Descripción</label>
                <input class="imput" id="desTranPar" name="desTranPar" type="text" size="88" onkeydown="moverfoco(event,'is2dTranPar')">
            </div>
            <div class="labelinput">
                <label class="ancho120" >Es 2D</label>
                <input style="display: inline-block;" class="imput" id="is2dTranPar" name="is2dTranPar" type="text" size="1" placeholder="9" pattern="[-0-9]" onkeydown="moverfoco(event,'revTranPar')">
                <label style="display: inline-block; margin-left: 10px;" >Reversible</label>
                <input style="display: inline-block; margin-left: 5px;" class="imput" id="revTranPar" name="ravTranPar" type="text" size="1" placeholder="9" pattern="[-0-9]" onkeydown="moverfoco(event,'exaTranPar')">
                <label style="display: inline-block; margin-left: 20px;" >Exactitud</label>
                <input style="display: inline-block;margin-left: 15px" class="imput" id="exaTranPar" name="exaTranPar" type="text" size="6" placeholder="99.999" pattern="[-0-9]" onkeydown="moverfoco(event,'sisoriTranPar')">
            </div>
            <div class="labelinput">
                <label class="ancho120">Sistema Origen</label>
                <input class="imput" id="sisoriTranPar" name="sisoriTranPar" type="text" onkeydown="moverfoco(event,'sisdesTranPar')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="selsisoriTranPar" onchange="ponercodigo('selsisoriTranPar','sisoriTranPar')" class="ancho400" >
                    <option disabled selected>Seleccione un Sistema de Coordenadas Geodesicas</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho120">Sistema Destino</label>
                <input class="imput" id="sisdesTranPar" name="sisdesTranPar" type="text" onkeydown="moverfoco(event,'usoTranPar')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="selsisdesTranPar" onchange="ponercodigo('selsisdesTranPar','sisdesTranPar')" class="ancho400" >
                    <option disabled selected>Seleccione un Sistema de Coordenadas Geodesicas</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho120">Area de Uso</label>
                <input class="imput" id="usoTranPar" name="usoTranPar" type="text" onkeydown="moverfoco(event,'traTranPar')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="selusoTranPar" onchange="ponercodigo('selusoTranPar','usoTranPar')" class="ancho400" >
                    <option disabled selected>Seleccione un Area de uso</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho120">Transformación</label>
                <input class="imput" id="traTranPar" name="traTranPar" type="text" onkeydown="">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="seltraTranPar" onchange="" class="ancho400" >
                    <option disabled selected>Seleccione un Metodo de Transformación Parametrica</option>
                </select>
            </div>
            <div id="parametrosTraPar">
                <div class="linea-divisoria"></div>
            </div> 
        </div>
        <div id="formulario-transformaciones-verticales" class="formulario">
            <p class="subtitulo">Transformaciones Verticales</p>
            <div class="linea-divisoria"></div>
            <div class="labelinput">
                <label class="ancho120">Codigo</label>
                <input class="imput" id="codTranVer" name="codTranVer" type="text" onkeydown="moverfoco(event,'nomTranVer')">
                <label style="margin-left: 22px; display: inline-block;">Buscar</label>
                <select id="buscarTranVer" onchange="llenarformulario('buscarTranVer')" class="ancho400" >
                    <option disabled selected>Seleccione una Transformacion Vertical</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho120">Nombre</label>
                <input class="imput" id="nomTranVer" name="nomTranVer" type="text" size="88" onkeydown="moverfoco(event,'desTranVer')">
            </div>
            <div class="labelinput">
                <label class="ancho120">Descripción</label>
                <input class="imput" id="desTranVer" name="desTranVer" type="text" size="88" onkeydown="moverfoco(event,'is2dTranVer')">
            </div>
            <div class="labelinput">
                <label class="ancho120" >Es 2D</label>
                <input style="display: inline-block;" class="imput" id="is2dTranVer" name="is2dTranVer" type="text" size="1" placeholder="9" pattern="[-0-9]" onkeydown="moverfoco(event,'revTranVer')">
                <label style="display: inline-block; margin-left: 10px;" >Reversible</label>
                <input style="display: inline-block; margin-left: 5px;" class="imput" id="revTranVer" name="ravTranVer" type="text" size="1" placeholder="9" pattern="[-0-9]" onkeydown="moverfoco(event,'exaTranVer')">
                <label style="display: inline-block; margin-left: 20px;" >Exactitud</label>
                <input style="display: inline-block;margin-left: 15px" class="imput" id="exaTranVer" name="exaTranVer" type="text" size="6" placeholder="99.999" pattern="[-0-9]" onkeydown="moverfoco(event,'sisoriTranVer')">
            </div>
            <div class="labelinput">
                <label class="ancho120">Sistema Origen</label>
                <input class="imput" id="sisoriTranVer" name="sisoriTranVer" type="text" onkeydown="moverfoco(event,'sisdesTranVer')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="selsisoriTranVer" onchange="ponercodigo('selsisoriTranVer','sisoriTranVer')" class="ancho400" >
                    <option disabled selected>Seleccione un Sistema de Coordenadas Verticales</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho120">Sistema Destino</label>
                <input class="imput" id="sisdesTranVer" name="sisdesTranVer" type="text" onkeydown="moverfoco(event,'usoTranVer')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="selsisdesTranVer" onchange="ponercodigo('selsisdesTranVer','sisdesTranVer')" class="ancho400" >
                    <option disabled selected>Seleccione un Sistema de Coordenadas Geodesicas</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho120">Area de Uso</label>
                <input class="imput" id="usoTranVer" name="usoTranVer" type="text" onkeydown="moverfoco(event,'traTranVer')">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="selusoTranVer" onchange="ponercodigo('selusoTranVer','usoTranVer')" class="ancho400" >
                    <option disabled selected>Seleccione un Area de uso</option>
                </select>
            </div>
            <div class="labelinput">
                <label class="ancho120">Transformación</label>
                <input class="imput" id="traTranVer" name="traTranVer" type="text" onkeydown="">
                <label style="margin-left: 22px; display: inline-block;">Seleccionar</label>
                <select id="seltraTranVer" onchange="" class="ancho400" >
                    <option disabled selected>Seleccione un Metodo de Transformación Vertical</option>
                </select>
            </div>
            <div id="parametrosTraPar">
                <div class="linea-divisoria"></div>
            </div> 
        </div>
    </div>
</div>
<script src="./js/funcionesJS_abm.js"></script>