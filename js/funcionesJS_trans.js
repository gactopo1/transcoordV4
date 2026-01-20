var selContinente="";
var selPais="";
var selTipo="geodesicas";
var map;


// Llamar a la función cuando el DOM esté completamente cargado
document.addEventListener('DOMContentLoaded', function() {
    var elaO=document.getElementById("elaO");
    var elaD=document.getElementById("elaD");
    var nloO=document.getElementById("nloO");
    var nloD=document.getElementById("nloD");
    ponerlistenerlat(elaO);
    ponerlistenerlat(elaD);
    ponerlistenerlon(nloO);
    ponerlistenerlon(nloD);
});

function ponerlistenerlat(control){
    control.addEventListener('input',listenerlat);
    function listenerlat(){
        if(selTipo==="geodesicas"){
            if (control.placeholder==="99 99 99.99"){
                var inputValue = control.value;
                var formattedValue = inputValue.replace(/[^\d\s.-]/g, ''); // Eliminar caracteres que no sean dígitos

                var signo = inputValue.substring(0,1);
                var can=2;
                if (signo==="-"){
                    can=3;
                }
                if(inputValue.length === can){
                    // Validar que los primeros dos dígitos no superen 90
                    let degrees = parseInt(formattedValue.substring(can-2), 10);
                    degrees = Math.min(degrees, 90);
                    if(can===3){
                        formattedValue = "-" + degrees.toString().padStart(2, '0')+" ";

                    }else{
                        formattedValue = degrees.toString().padStart(2, '0')+" ";
                    }
                }

                if(inputValue.length===can+3){
                    // Validar que los segundos dos dígitos no superen 60
                    let minutes = parseInt(formattedValue.substring(can+1), 10);
                    minutes = Math.min(minutes, 60);
                    formattedValue = formattedValue.substring(0,formattedValue.length-2) + minutes.toString().padStart(2, '0') + " ";
                    //formattedValue = formattedValue.substring(0, can+1) + minutes.toString().padStart(2, '0') + formattedValue.substring(can+3);
                }

                if(inputValue.length > can+5 && inputValue.length < can+7){
                    // Validar que los últimos dos dígitos no superen 60
                    let seconds = parseInt(formattedValue.substring(can+3), 10);
                    seconds = Math.min(seconds, 60);
                    formattedValue = formattedValue.substring(0, can+4) + seconds.toString()+".";
                }

                // Aplicar formato
                formattedValue = formattedValue.replace(/^(-?\d{0,2})?(\d{2})(\d{2})(\d{2})?/, '$1 $2 $3.$4'); 

                control.value = formattedValue;
            }
        }
    }
}

function ponerlistenerlon(control){
    control.addEventListener('input',listenerlon);
    function listenerlon(){
        if(selTipo==="geodesicas"){
            if (control.placeholder==="999 99 99.99"){
                var inputValue = control.value;
                var formattedValue = inputValue.replace(/[^\d\s.-]/g, ''); // Eliminar caracteres que no sean dígitos

                var signo = inputValue.substring(0,1);
                var can=3;
                if (signo==="-"){
                    can=4;
                }
                if(inputValue.length === can){
                    // Validar que los primeros tres dígitos no superen 180
                    let degrees = parseInt(formattedValue.substring(can-3), 10);
                    degrees = Math.min(degrees, 180);
                    if(can===4){
                        formattedValue = "-" + degrees.toString().padStart(3, '0')+" ";

                    }else{
                        formattedValue = degrees.toString().padStart(3, '0')+" ";
                    }
                }

                if(inputValue.length===can+3){
                    // Validar que los segundos dos dígitos no superen 60
                    let minutes = parseInt(formattedValue.substring(can+1), 10);
                    minutes = Math.min(minutes, 60);
                    formattedValue = formattedValue.substring(0,formattedValue.length-2) + minutes.toString().padStart(2, '0') + " ";
                    //formattedValue = formattedValue.substring(0, can+1) + minutes.toString().padStart(2, '0') + formattedValue.substring(can+3);
                }

                if(inputValue.length > can+5 && inputValue.length < can+7){
                    // Validar que los últimos dos dígitos no superen 60
                    let seconds = parseInt(formattedValue.substring(can+3), 10);
                    seconds = Math.min(seconds, 60);
                    formattedValue = formattedValue.substring(0, can+4) + seconds.toString()+".";
                }

                // Aplicar formato
                formattedValue = formattedValue.replace(/^(-?\d{0,3})?(\d{3})(\d{2})(\d{2})?/, '$1 $2 $3.$4'); 

                control.value = formattedValue;
            }
        }
    }
}

function obtenerselcontinente(odcontinente,odpais,odcoord) {
    selPais="";
    selContinente = document.getElementById(odcontinente).value;
    if ((selContinente === "Global") || (selContinente === "UTM")) {
        document.getElementById(odpais).disabled=true;
        document.getElementById(odcoord).disabled=false;
        obtenertipocoord(odcoord);
    } else {
        document.getElementById(odpais).disabled=false;
        document.getElementById(odcoord).disabled=false;
        // Cargar la lista de paices
        obtenertipocoord(odcoord);
        cargarlistapaices(odpais);
    }  
}

function cargarlistapaices(odpais){
    var cad = "SELECT nombre FROM paices WHERE continente='" + selContinente + "'";
    $.ajax({
        url: './php/consultasql.php?seleccion=' + encodeURIComponent(cad),
        type: 'GET',
        dataType: 'json',
        success: function(response){
            var miSelect = document.getElementById(odpais);
            while (miSelect.options.length > 0) {
                miSelect.remove(0);
            }
            var nuevaOpcion = document.createElement("option");
            nuevaOpcion.value = "";
            nuevaOpcion.text = "Seleccione un Pais";
            nuevaOpcion.disabled = true;
            nuevaOpcion.selected = true;
            miSelect.appendChild(nuevaOpcion);
            $.each(response, function(index, value){
                var nuevaOpcion = document.createElement("option");
                nuevaOpcion.value = value["nombre"];
                nuevaOpcion.text = value["nombre"];
                miSelect.appendChild(nuevaOpcion);
            });
        },
        error: function(xhr, status, error){
            console.log('Error en la solicitud:', status, error);
            console.log('Respuesta del servidor:', xhr.responseText);
        }
    });
}

function obtenerselpais(odpais,odcoord){
    selPais = document.getElementById(odpais).value;
    // Cargar la lista de Sitemas de Coordenadas
    obtenertipocoord(odcoord);    
}

function obtenertipocoord(odcoord){
    var odtipo="";
    var elaO = document.getElementById("elaO");
    var nloO = document.getElementById("nloO");
    var zO = document.getElementById("zO");
    var hO = document.getElementById("hO");
    var elaD = document.getElementById("elaD");
    var nloD = document.getElementById("nloD");
    var zD = document.getElementById("zD");
    var hD = document.getElementById("hD");
    if(odcoord==="selcoordO"){
        odtipo="coordO";
        elaO.value="";
        nloO.value="";
        zO.value="";
        hO.value="";
        document.getElementById('lab_O_1_Av').innerHTML="";
        document.getElementById('lab_O_2_Av').innerHTML="";
        document.getElementById('lab_O_3_Av').innerHTML="";
        document.getElementById('h_elip_O_Av').innerHTML="";
    }else{
        odtipo="coordD";
        elaD.value="";
        nloD.value="";
        zD.value="";
        hD.value="";
        document.getElementById('lab_D_1_Av').innerHTML="";
        document.getElementById('lab_D_2_Av').innerHTML="";
        document.getElementById('lab_D_3_Av').innerHTML="";
        document.getElementById('h_elip_D_Av').innerHTML="";
    };
    document.getElementById('labelmensaje').innerHTML="";
    var tipos = document.getElementsByName(odtipo);
    for (var i = 0; i < tipos.length; i++) {
        if (tipos[i].checked) {
            selTipo = tipos[i].value;
        };
    };
    var cad="SELECT * FROM ";
    switch (selTipo) {
        case "geocentricas":
        cad = cad + "siscoorgeocentricas WHERE continente='"+selContinente+"'";
        if(odtipo==="coordO"){
            document.getElementById("boton_formatoO").style.display="none";
            document.getElementById("geocen_Z_O").style.display="block";
            document.getElementById("lab_O_1").textContent="X";
            document.getElementById("lab_O_2").textContent="Y";
            elaO.placeholder="99999999.9999";
            elaO.pattern="[0-9.-]";
            nloO.placeholder="99999999.9999";
            nloO.pattern="[0-9.-]";
        }else{
            document.getElementById("boton_formatoD").style.display="none";
            document.getElementById("geocen_Z_D").style.display="block";
            document.getElementById("lab_D_1").textContent="X";
            document.getElementById("lab_D_2").textContent="Y";
            elaD.placeholder="99999999.9999";
            elaD.pattern="[0-9.-]";
            nloD.placeholder="99999999.9999";
            nloD.pattern="[0-9.-]";
        };
        break;
    case "geodesicas":
        cad = cad + "siscoorgeodesicas WHERE continente='"+selContinente+"'";
        if(odtipo==="coordO"){
            document.getElementById("boton_formatoO").style.display="block";
            document.getElementById("geocen_Z_O").style.display="none";
            document.getElementById("lab_O_1").textContent="Latitud";
            document.getElementById("lab_O_2").textContent="Longitud";
            elaO.placeholder="99 99 99.99";
            elaO.pattern="[-0-9]{2}\s[0-9]{2}\s[0-9]{2}\.[0-9]{2}";
            nloO.placeholder="999 99 99.99";
            nloO.pattern="[-0-9]{3}\s[0-9]{2}\s[0-9]{2}\.[0-9]{2}";
        }else{
            document.getElementById("boton_formatoD").style.display="block";
            document.getElementById("geocen_Z_D").style.display="none";
            document.getElementById("lab_D_1").textContent="Latitud";
            document.getElementById("lab_D_2").textContent="Longitud";
            elaD.placeholder="99 99 99.99";
            elaD.pattern="[-0-9]{2}\s[0-9]{2}\s[0-9]{2}\.[0-9]{2}";
            nloD.placeholder="999 99 99.99";
            nloD.pattern="[-0-9]{3}\s[0-9]{2}\s[0-9]{2}\.[0-9]{2}";
        };
        break;
    case "proyectadas":
        cad = cad + "siscoorproyectadas WHERE continente='"+selContinente+"'";
        if(odtipo==="coordO"){
            document.getElementById("boton_formatoO").style.display="none";
            document.getElementById("geocen_Z_O").style.display="none";
            document.getElementById("lab_O_1").textContent="Este";
            document.getElementById("lab_O_2").textContent="Norte";
            elaO.placeholder="99999999.9999";
            elaO.pattern="[0-9.-]";
            nloO.placeholder="99999999.9999";
            nloO.pattern="[0-9.-]";
        }else{
            document.getElementById("boton_formatoD").style.display="none";
            document.getElementById("geocen_Z_D").style.display="none";
            document.getElementById("lab_D_1").textContent="Este";
            document.getElementById("lab_D_2").textContent="Norte";
            elaD.placeholder="99999999.9999";
            elaD.pattern="[0-9.-]";
            nloD.placeholder="99999999.9999";
            nloD.pattern="[0-9.-]";
        };
        break;
    };
    if(selPais !== ""){
        cad = cad + " AND pais='"+selPais+"'  ORDER BY nombre";
    }else{
        cad = cad + " ORDER BY nombre";
    };
    $.ajax({
        url: './php/consultasql.php?seleccion='+cad,
        type: 'GET',
        dataType:'json',
        success: function(response){
            var miSelect = document.getElementById(odcoord);
            while (miSelect.options.length > 0) {
                miSelect.remove(0);
            };
            var nuevaOpcion = document.createElement("option");
            nuevaOpcion.value="";
            nuevaOpcion.text="Seleccione un sistema de coordenadas";
            nuevaOpcion.disabled=true;
            nuevaOpcion.selected=true;
            miSelect.appendChild(nuevaOpcion);
            if (response.length > 1){
                $.each(response,function(index,value){
                    var nuevaOpcion = document.createElement("option");
                    nuevaOpcion.value=value["codigo"];
                    nuevaOpcion.text=value["nombre"];


                    nuevaOpcion.dataset.datum=value["datumhor"];
                    if(selTipo==="proyectadas"){
                        nuevaOpcion.dataset.geodesicas=value["geodesicas"];
                    }


                    miSelect.appendChild(nuevaOpcion);
                });
            }else{
                    var nuevaOpcion = document.createElement("option");
                    nuevaOpcion.value=response["codigo"];
                    nuevaOpcion.text=response["nombre"];


                    nuevaOpcion.dataset.datum=response["datumhor"];
                    if(selTipo==="proyectadas"){
                        nuevaOpcion.dataset.geodesicas=response["geodesicas"];
                    }


                    miSelect.appendChild(nuevaOpcion);
                
            }
        },
        error: function(xhr,status,error){
            console.log('Error en la solicitud',status,error);
        }
    },);

}    

function cerrarventana(ventana) {
  document.getElementById(ventana).style.display = "none";
  if (map !== undefined && map !== null){
  map.remove();}
}

// Función para hacer una ventana arrastrable
function hacerArrastrable(ventana) {
  var pos1 = 0, pos2 = 0, pos3 = 0, pos4 = 0;
  // Cuando se presiona el título de la ventana, se activa la función
  var ventmov = document.getElementById("campos_ventana");
  ventmov.onmousedown = dragMouseDown;

  function dragMouseDown(e) {
    e = e || window.event;
    e.preventDefault();
    // Obtener la posición inicial del mouse
    pos3 = e.clientX;
    pos4 = e.clientY;
    // Cuando se mueve el mouse, se activa la función
    document.onmousemove = elementDrag;
    // Cuando se suelta el mouse, se desactiva la función
    document.onmouseup = closeDragElement;
  }

  function elementDrag(e) {
    e = e || window.event;
    e.preventDefault();
    // Calcular la nueva posición del elemento
    pos1 = pos3 - e.clientX;
    pos2 = pos4 - e.clientY;
    pos3 = e.clientX;
    pos4 = e.clientY;
    // Establecer la nueva posición del elemento
    ventana.style.top = (ventana.offsetTop - pos2) + "px";
    ventana.style.left = (ventana.offsetLeft - pos1) + "px";
  }

  function closeDragElement() {
    // Cuando se suelta el mouse, desactivar la función
    document.onmouseup = null;
    document.onmousemove = null;
  }
}

function abrirventana(ventana) {
  var vent = document.getElementById(ventana);
  vent.style.display="block";
  hacerArrastrable(vent);
}

function generarventana(respuesta,ventana){
    abrirventana('ventana');
    var titulo=document.getElementById("titulo_detalle");
    var lat1;
    var lon1;
    var lat2;
    var lon2;
    var promises = []; 
    $.each(respuesta,function(index,value){
        var cad="";
        var lin="";
        // Crear un nuevo elemento div para cada campo
        if(value !== null){
            switch (index){
                case "nombre":
                    titulo.innerHTML=value;
                    break;
                case "ulat1":
                    lat1=value;
                    break;
                case "ulon1":
                    lon1=value;
                    break;
                case "ulat2":
                    lat2=value;
                    break;
                case "ulon2":
                    lon2=value;
                    break;
                case "nombre_datumhor":
                    lin="Datum: "+value;
                    break;
                case "nombre_uso":
                    lin="Uso: "+value;
                    break;
                case "nombre_elipsoide":   
                    lin="Elipsoide: "+value;
                    break;
                case "continente":
                    lin="Continente: "+value;
                    break;
                case "pais":
                    lin="Pais: "+value;
                    break;
                case "lo0":
                    if(value!==0){lin="Origen de Longitud: "+value;}
                    break;
                case "proyeccion":
                    lin="Proyeccion: "+value;
                    break;
                case "la0":
                    if(value!==0){lin="Origen de Latitud: "+value;}
                    break;
                case "la1":
                    if(value!==0){lin="Paralelo estandar 1: "+value;}
                    break;
                case "la2":
                    if(value!==0){lin="Paralelo estandar 2: "+value;}
                    break;
                case "fe":
                    if(value!==0){lin="Falso este: "+value;}
                    break;
                case "fn":
                    if(value!==0){lin="Falso norte: "+value;}
                    break;
                case "facesc":
                    if(value!==0){lin="Factor de escala: "+value;}
                    break;
                case "az":
                    if(value!==0){lin="Azimut: "+value;}
                    break;
                case "radio":
                    if(value!==0){lin="Radio esfera: "+value;}
                    break;
            }
            var campoDiv = document.createElement("div");
            // Configurar el contenido del div con el nombre del campo y su valor
            campoDiv.textContent = lin;
            // Agregar el nuevo elemento al contenedor de la ventana
            ventana.appendChild(campoDiv);
        };
    });
    let tip = [];
    tip[0]=(lat1<0) ? " S" : " N";
    tip[1]=(lon1<0) ? " W" : " E";
    tip[2]=(lat2<0) ? " S" : " N";
    tip[3]=(lon2<0) ? " W" : " E";
    lin="Area de uso: ("+Math.abs(lat1)+tip[0] + " , " + Math.abs(lon1)+tip[1] + ") to (" + Math.abs(lat2)+tip[2] + " , " + Math.abs(lon2)+tip[3]+ ")";
    var campoDiv = document.createElement("div");
    campoDiv.textContent = lin;
    ventana.appendChild(campoDiv);
    
     Promise.all(promises).then(function () {
        var mapDiv = document.getElementById('map');

        // Verificar si el div del mapa contiene un mapa cargado
        if (mapDiv && mapDiv._leaflet_id) {
            mapDiv.remove();
        }

        map = L.map('map').setView([medio(lat1,lat2),medio(lon1,lon2)], 3);
        const tile = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Normalizar las longitudes
        if (lon1 > 180) lon1 -= 360;
        if (lon2 > 180) lon2 -= 360;
        if (lon1 < -180) lon1 += 360;
        if (lon2 < -180) lon2 += 360;
            
        // Comprobar si cruza la línea de 180°
        if (Math.abs(lon1 - lon2) > 180) {
            // Dividir en dos rectángulos
            const rect1 = [[lat1, lon1], [lat2, 180]];
            const rect2 = [[lat1, -180], [lat2, lon2]];
            L.rectangle(rect1, {color: "blue", weight: 1}).addTo(map);
            L.rectangle(rect2, {color: "blue", weight: 1}).addTo(map);
        } else {
            // Dibujar un solo rectángulo
            const bounds = [[lat1, lon1], [lat2, lon2]];
            L.rectangle(bounds, {color: "blue", weight: 1}).addTo(map);
        }
        // Ajustar la vista del mapa
         map.fitBounds([[Math.min(lat1, lat2), Math.min(lon1, lon2)], [Math.max(lat1, lat2), Math.max(lon1, lon2)]]);

        const popup = L.popup();
        map.on('click', function(e){
            popup
            .setLatLng(e.latlng)
            .setContent(e.latlng.toString())
            .openOn(map);
        });
     });
}

function verabreviatura(codigos) {
    // Utilizando Promesas en lugar de jQuery.ajax
    return Promise.all(codigos.map(codigo => {
        return new Promise(function(resolve, reject) {
            var cad = "SELECT abreviatura FROM unidades WHERE codigo='" + codigo + "'";
            var xhr = new XMLHttpRequest();
            xhr.open('GET', './php/consultasql.php?seleccion=' + cad);
            xhr.onload = function() {
                if (xhr.status === 200) {
                    var response = JSON.parse(xhr.responseText);
                    resolve(response['abreviatura']);
                } else {
                    reject(Error(xhr.statusText));
                }
            };
            xhr.onerror = function() {
                reject(Error("Error de red"));
            };
            xhr.send();
        });
    })).catch(function(error) {
        console.log('Error en la solicitud: ', error);
    });
}

function ponerabreviatura(odcoord) {
    var codigo = document.getElementById(odcoord).value;
    document.getElementById('labelmensaje').innerHTML="";
    var odtipo = "";
    var selTipo = "";
    var codigos = [];

    if (odcoord === "selcoordO") {
        odtipo = "coordO";
    } else {
        odtipo = "coordD";
    }

    var tipos = document.getElementsByName(odtipo);
    for (var i = 0; i < tipos.length; i++) {
        if (tipos[i].checked) {
            selTipo = tipos[i].value;
        }
    }

    var cad = "SELECT ";

    switch (selTipo) {
        case "geocentricas":
            cad += "elipsoides.linuni, primeridiano.anguni FROM siscoorgeocentricas " +
                "JOIN datumhor ON siscoorgeocentricas.datumhor=datumhor.codigo " +
                "JOIN elipsoides ON datumhor.elipsoide=elipsoides.codigo " +
                "JOIN primeridiano ON datumhor.priMeridiano = primeridiano.codigo " +
                "WHERE siscoorgeocentricas.codigo = '" + codigo + "'";
            break;
        case "geodesicas":
            cad += "elipsoides.linuni, primeridiano.anguni FROM siscoorgeodesicas " +
                "JOIN datumhor ON siscoorgeodesicas.datumhor=datumhor.codigo " +
                "JOIN elipsoides ON datumhor.elipsoide=elipsoides.codigo " +
                "JOIN primeridiano ON datumhor.priMeridiano = primeridiano.codigo " +
                "WHERE siscoorgeodesicas.codigo = '" + codigo + "'";
            break;
        case "proyectadas":
            cad += "linuni, anguni FROM siscoorproyectadas " +
                "WHERE siscoorproyectadas.codigo = '" + codigo + "'";
            break;
    }

    // Utilizando Promesas en lugar de jQuery.ajax
    return new Promise(function(resolve, reject) {
        var xhr = new XMLHttpRequest();
        xhr.open('GET', './php/consultasql.php?seleccion=' + cad);
        xhr.onload = function() {
            if (xhr.status === 200) {
                var response = JSON.parse(xhr.responseText);
                codigos = [response['linuni'], response['anguni']];
                resolve(codigos);
            } else {
                reject(Error(xhr.statusText));
            }
        };
        xhr.onerror = function() {
            reject(Error("Error de red"));
        };
        xhr.send();
    }).then(function(codigos) {
        return verabreviatura(codigos);
    }).then(function(abrevs) {
        var linuniAbrev = abrevs[0];
        var anguniAbrev = abrevs[1];

        if (odtipo === 'coordO') {
            var etiqueta1 = document.getElementById("lab_O_1_Av");
            var etiqueta2 = document.getElementById("lab_O_2_Av");
            var etiqueta3 = document.getElementById("lab_O_3_Av");
            var etiqueta4 = document.getElementById("h_elip_O_Av");
        } else {
            var etiqueta1 = document.getElementById("lab_D_1_Av");
            var etiqueta2 = document.getElementById("lab_D_2_Av");
            var etiqueta3 = document.getElementById("lab_D_3_Av");
            var etiqueta4 = document.getElementById("h_elip_D_Av");
        }

        if (selTipo === 'geodesicas') {
            etiqueta1.textContent = anguniAbrev;
            etiqueta2.textContent = anguniAbrev;
        } else {
            etiqueta1.textContent = linuniAbrev;
            etiqueta2.textContent = linuniAbrev;
        }

        etiqueta3.textContent = linuniAbrev;
        etiqueta4.textContent = linuniAbrev;
    }).catch(function(error) {
        console.log('Error en la solicitud: ', error);
    });
}


function detallesistemas(odcoord){
    var codigo = document.getElementById(odcoord).value;
    var odtipo="";
    var boton="";
    if(odcoord==="selcoordO"){
        odtipo="coordO";
        boton="boton_sis_o";
    }else{
        odtipo="coordD";
        boton="boton_sis_d";
    }
    var tipos = document.getElementsByName(odtipo);
    for (var i = 0; i < tipos.length; i++) {
        if (tipos[i].checked) {
            selTipo = tipos[i].value;
        };
    }
    var cad = "SELECT ";
    switch (selTipo){
        case "geocentricas":
            cad+="siscoorgeocentricas.*,datumhor.nombre AS nombre_datumhor,elipsoides.nombre As nombre_elipsoide, uso.nombre AS nombre_uso,uso.lat1 AS ulat1,uso.lon1 AS ulon1,uso.lat2 AS ulat2,uso.lon2 AS ulon2 FROM siscoorgeocentricas "+
            "JOIN datumhor ON siscoorgeocentricas.datumhor=datumhor.codigo "+
            "JOIN elipsoides ON datumhor.elipsoide=elipsoides.codigo "+
            "JOIN uso ON siscoorgeocentricas.uso = uso.codigo WHERE siscoorgeocentricas.codigo = '"+codigo+"'";
            break;
        case "geodesicas":
            cad+="siscoorgeodesicas.*,datumhor.nombre AS nombre_datumhor,elipsoides.nombre As nombre_elipsoide, uso.nombre AS nombre_uso,uso.lat1 AS ulat1,uso.lon1 AS ulon1,uso.lat2 AS ulat2,uso.lon2 AS ulon2 FROM siscoorgeodesicas "+
            "JOIN datumhor ON siscoorgeodesicas.datumhor=datumhor.codigo "+
            "JOIN elipsoides ON datumhor.elipsoide=elipsoides.codigo "+
            "JOIN uso ON siscoorgeodesicas.uso = uso.codigo WHERE siscoorgeodesicas.codigo = '"+codigo+"'";
            break;
        case "proyectadas":
            cad+="siscoorproyectadas.*,datumhor.nombre AS nombre_datumhor,elipsoides.nombre As nombre_elipsoide,"+
            " uso.nombre AS nombre_uso,uso.lat1 AS ulat1,uso.lon1 AS ulon1,uso.lat2 AS ulat2,uso.lon2 AS ulon2 FROM siscoorproyectadas "+
            "JOIN datumhor ON siscoorproyectadas.datumhor=datumhor.codigo "+
            "JOIN elipsoides ON datumhor.elipsoide=elipsoides.codigo "+
            "JOIN uso ON siscoorproyectadas.uso = uso.codigo WHERE siscoorproyectadas.codigo = '"+codigo+"'";
            break;
    }
    $.ajax({
        url: './php/consultasql.php?seleccion='+cad,
        type: 'GET',
        dataType:'json',
        success: function(response){
            var ventana = document.getElementById("campos_ventana");
            ventana.innerHTML = ""; //limpiar ventana
            var map = document.getElementById('map');
            if (map !== undefined && map !== null){
            map.innerHTML="";} //limpiar mapa
            generarventana(response,ventana);
        },
        error: function(xhr,status,error){
            console.log('Error en la solicitud: ',status,error);
        }
    });
}

function formato(control){
    var boton = document.getElementById(control);
    if(control==="boton_formatoO"){
        var elaO = document.getElementById('elaO');
        var nloO = document.getElementById('nloO');
        if (boton.value === "DD MM SS" ){
            if(elaO.value !== ""){elaO.value=GraGraMinSeg(false,elaO.value);}
                
            if(nloO.value !== ""){nloO.value=GraGraMinSeg(false,nloO.value);}
            
            boton.value="DEC";
            elaO.placeholder="99.99999999";
            elaO.pattern="[-0-9]{2}\.[0-9]{8}";
            nloO.placeholder="999.99999999";
            nloO.pattern="[-0-9]{3}\.[0-9]{8}";
        }else{

            if(elaO.value !== ""){elaO.value=GraGraMinSeg(true,elaO.value);}
            if(nloO.value !== ""){nloO.value=GraGraMinSeg(true,nloO.value);}
            
            boton.value="DD MM SS";
            elaO.placeholder="99 99 99.99";
            elaO.pattern="[-0-9]{2}\s[0-9]{2}\s[0-9]{2}\.[0-9]{2}";
            nloO.placeholder="999 99 99.99";
            nloO.pattern="[-0-9]{3}\s[0-9]{2}\s[0-9]{2}\.[0-9]{2}";
        }
    }else{
        var elaD = document.getElementById('elaD');
        var nloD = document.getElementById('nloD');
        if (boton.value === "DD MM SS" ){
            
            if(elaD.value !== ""){elaD.value=GraGraMinSeg(false,elaD.value);}
            if(nloD.value !== ""){nloD.value=GraGraMinSeg(false,nloD.value);}

            boton.value="DEC";
            elaD.placeholder="99.99999999";
            elaD.pattern="[-0-9]{2}\.[0-9]{8}";
            nloD.placeholder="999.99999999";
            nloD.pattern="[-0-9]{3}\.[0-9]{8}";
        }else{

            if(elaD.value !== ""){elaD.value=GraGraMinSeg(true,elaD.value);}
            if(nloD.value !== ""){nloD.value=GraGraMinSeg(true,nloD.value);}
            
            boton.value="DD MM SS";
            elaD.placeholder="99 99 99.99";
            elaD.pattern="[-0-9]{2}\s[0-9]{2}\s[0-9]{2}\.[0-9]{2}";
            nloD.placeholder="999 99 99.99";
            nloD.pattern="[-0-9]{3}\s[0-9]{2}\s[0-9]{2}\.[0-9]{2}";
        }
    }
}

function cargararchivo(){
    var mensaje = document.getElementById('labelmensaje');
    mensaje.textContent = "";
    document.getElementById('barra_botones').style.display = 'none';
    document.getElementById('archivoexcel').style.display = 'block';
    var oFileIn;

    // Código JQuery
    $(function() {
        oFileIn = document.getElementById('my_file_input');
        if (oFileIn.addEventListener) {
            oFileIn.addEventListener('change', filePicked, false);
        }
    });

    // Método que hace el proceso de importar archivo a html
    function filePicked(oEvent) {
        // Obtener el archivo del input
        var oFile = oEvent.target.files[0];
        var extension = oFile.name.split('.').pop().toLowerCase();
        // Crear un Archivo de Lectura HTML5
        document.getElementById('archivoexcel').value = oFile.name;
        var reader = new FileReader();
        
        if (extension === "csv") {
            reader.onload = function(event) {
                var csv = event.target.result;
                var data = csv.split('\n').map(function(row) {
                    return row.split(',');
                });
                var table = document.getElementById('tabla_origen');
                data.forEach(function(row) {
                    var fila = document.createElement('tr');
                    row.forEach(function(cell) {
                        var col = document.createElement('td');
                        col.innerText = parseFloat(cell).toString();
                        fila.append(col);
                    });
                    table.append(fila);
                });
            };
            reader.readAsText(oFile);
        } else if (extension === "xls" || extension === "xlsx") {
            reader.onload = function(e) {
                var data = e.target.result;
                var workbook = XLSX.read(data, { type: 'binary' });

                workbook.SheetNames.forEach(function(sheetName) {
                    var data = XLSX.utils.sheet_to_json(workbook.Sheets[sheetName], { header: 1 });
                    $.each(data, function(indexR, valueR) {
                        var sRow = "<tr>";
                        $.each(data[indexR], function(indexC, valueC) {
                            if (valueC !== "") {
                                sRow += "<td>" + valueC + "</td>";
                            }
                        });
                        sRow += "</tr>";
                        $("#tabla_origen").append(sRow);
                    });
                });
            };
            reader.readAsBinaryString(oFile);
        } else if (extension === "gpx") {
            reader.onload = function(event) {
                var xmlString = event.target.result;
                var parser = new DOMParser();
                var xmlDoc = parser.parseFromString(xmlString, "text/xml");
                var geojson = toGeoJSON.gpx(xmlDoc);

                var table = document.getElementById('tabla_origen');
                geojson.features.forEach(function(feature) {
                    var fila = document.createElement('tr');
                    var col = document.createElement('td');
                    col.innerText = JSON.stringify(feature.geometry.coordinates);
                    fila.append(col);
                    table.append(fila);
                });
            };
            reader.readAsText(oFile);            
        } else if (extension === "kml") {
            reader.onload = function(event) {
                var xmlString = event.target.result;
                var parser = new DOMParser();
                var xmlDoc = parser.parseFromString(xmlString, "text/xml");
                var geojson = toGeoJSON.kml(xmlDoc);
                var table = document.getElementById('tabla_origen');
                geojson.features.forEach(function(feature) {
                    feature.geometry.coordinates.forEach(function(coord) {
                        var fila = document.createElement('tr');
                        var lat = document.createElement('td');
                        var lon = document.createElement('td');
                        lat.innerText = coord[1]; // latitud
                        lon.innerText = coord[0]; // longitud
                        fila.append(lat);
                        fila.append(lon);
                        table.append(fila);
                    });
                });
            };
            reader.readAsText(oFile);
        } else if (extension === "kmz") {
            reader.onload = function(event) {
                JSZip.loadAsync(event.target.result).then(function(zip) {
                    zip.forEach(function(relativePath, zipEntry) {
                        if (zipEntry.name.endsWith('.kml')) {
                            zipEntry.async('string').then(function(text) {
                                var parser = new DOMParser();
                                var xmlDoc = parser.parseFromString(text, "text/xml");
                                var geojson = toGeoJSON.kml(xmlDoc);

                                var table = document.getElementById('tabla_origen');
                                geojson.features.forEach(function(feature) {
                                    feature.geometry.coordinates.forEach(function(coord) {
                                        var fila = document.createElement('tr');
                                        var lat = document.createElement('td');
                                        var lon = document.createElement('td');
                                        lat.innerText = coord[1]; // latitud
                                        lon.innerText = coord[0]; // longitud
                                        fila.append(lat);
                                        fila.append(lon);
                                        table.append(fila);
                                    });
                                });
                            });
                        }
                    });
                });
            };
            reader.readAsArrayBuffer(oFile);
        } else if (extension === "dxf") {
            reader.onload = function(event) {
                var data = event.target.result;
                var parser = new DxfParser();
                try {
                    var dxf = parser.parseSync(data);
                    var table = document.getElementById('tabla_origen');
                    dxf.entities.forEach(function(entity) {
                        var fila;
                        var lat, lon;
                        if (entity.type === 'POINT') {
                            fila = document.createElement('tr');
                            lat = document.createElement('td');
                            lon = document.createElement('td');
                            lat.innerText = entity.position.x; // latitud
                            lon.innerText = entity.position.y; // longitud
                            fila.append(lat);
                            fila.append(lon);
                            table.append(fila);
                        } else if (entity.type === 'LINE') {
                            // Añadir el punto de inicio
                            fila = document.createElement('tr');
                            lat = document.createElement('td');
                            lon = document.createElement('td');
                            lat.innerText = entity.vertices[0].x; // latitud
                            lon.innerText = entity.vertices[0].y; // longitud
                            fila.append(lat);
                            fila.append(lon);
                            table.append(fila);

                            // Añadir el punto de fin
                            fila = document.createElement('tr');
                            lat = document.createElement('td');
                            lon = document.createElement('td');
                            lat.innerText = entity.vertices[1].x; // latitud
                            lon.innerText = entity.vertices[1].y; // longitud
                            fila.append(lat);
                            fila.append(lon);
                            table.append(fila);
                        } else if (entity.type === 'LWPOLYLINE' || entity.type === 'POLYLINE') {
                            entity.vertices.forEach(function(vertex) {
                                fila = document.createElement('tr');
                                lat = document.createElement('td');
                                lon = document.createElement('td');
                                lat.innerText = vertex.x; // latitud
                                lon.innerText = vertex.y; // longitud
                                fila.append(lat);
                                fila.append(lon);
                                table.append(fila);
                            });
                        }
                    });
                } catch (err) {
                    mensaje.textContent = "Error al procesar el archivo DXF.";
                }
            };
            reader.readAsText(oFile);        
        } else {
            mensaje.textContent = "Formato de archivo no soportado.";
        }
        
        //document.getElementById('my_file_input').value="";
        document.getElementById("boton_cal_archivo").style.display = "inline-block";
        reader=null;
    }
}

function cerrararchivo(){
    var tablaorigen = document.getElementById('tabla_origen');
    var tabladestino = document.getElementById('tabla_destino');
    var mensaje = document.getElementById('labelmensaje');
    document.getElementById('my_file_input').value="";
    tablaorigen.innerHTML="";
    tabladestino.innerHTML="";
    mensaje.textContent="";
    document.getElementById('archivoexcel').style.display='none';
    document.getElementById('barra_botones').style.display='flex';
    document.getElementById('boton_descargar_archivo').style.display = 'none';
}

function obtenerTransformacion(siscoorO, siscoorD) {
    return new Promise((resolve, reject) => {
        const dathttp = new XMLHttpRequest();
        dathttp.onreadystatechange = function() {
            if (this.readyState === 4 && this.status === 200) {
                const resp = JSON.parse(this.responseText);
                resolve(resp);
            }
        };
        dathttp.open("POST", "../php/vertransformacion.php", true);
        dathttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        dathttp.send("sisO=" + siscoorO + "&sisD=" + siscoorD);
    });
}

function esperarSeleccionCombo() {
    return new Promise(resolve => {
        const combo = document.getElementById("seltrans");
        combo.addEventListener("change", function() {
            resolve(combo.options[combo.selectedIndex]);
        });
    });
}

async function calcular(od,multiple){
    //Tipo de coordenada
    var tipocoorO="";
    var tipocoorD="";
    const fechaO = document.getElementById("fO").value;
    const fechaD = document.getElementById("fD").value;
    var mensaje = document.getElementById('labelmensaje');
    var tablad = document.getElementById('tabla_destino');
    tablad.innerHTML="";
    mensaje.textContent="";
    var transObj = {
        transtip:"",
        transcod:"",
        inverso:false,
        transcod2:"",
        inverso2:false
    };
    var dato = {
        ela:0.0,
        nlo:0.0,
        z:0.0,
        h:0.0
    };
    var datos = [];
    
    var tipos = document.getElementsByName('coordO');
    for (var i = 0; i < tipos.length; i++) {
        if (tipos[i].checked) {
            if(od==='OD'){tipocoorO = tipos[i].value;}else{tipocoorD = tipos[i].value;}
        };
    }
    var tipos = document.getElementsByName('coordD');
    for (var i = 0; i < tipos.length; i++) {
        if (tipos[i].checked) {
            if(od==='OD'){tipocoorD = tipos[i].value;}else{tipocoorO = tipos[i].value;}
        };
    }
    //Sistema de coordenada
    var siscoorO=document.getElementById("selcoordO");
    var siscoorD=document.getElementById("selcoordD");
    var indO=siscoorO.selectedIndex;
    var indD=siscoorD.selectedIndex;
    var seloptionO = siscoorO.options[indO];
    var seloptionD = siscoorD.options[indD];
    
    if(od==="OD"){
        if(tipocoorO==="proyectadas"){
            var sisgO = seloptionO.dataset.geodesicas;
        }else{
            var sisgO = seloptionO.value;
        }
        var sisO = seloptionO.value;
        if(tipocoorD==="proyectadas"){
            var sisgD = seloptionD.dataset.geodesicas;
        }else{
            var sisgD = seloptionD.value;
        }
        var sisD = seloptionD.value;
        var datumO=seloptionO.dataset.datum;
        var datumD=seloptionD.dataset.datum;
        var ela=document.getElementById("elaO").value;
        var nlo=document.getElementById("nloO").value;
        var z=document.getElementById("zO").value;
        var h=document.getElementById("hO").value;
    }else{
        if(tipocoorD==="proyectadas"){
            var sisgO = seloptionD.dataset.geodesicas;
        }else{
            var sisgO = seloptionD.value;
        }
        var sisO = seloptionD.value;
        if(tipocoorO==="proyectadas"){
            var sisgD = seloptionO.dataset.geodesicas;
        }else{
            var sisgD = seloptionO.value;
        }
        var sisD = seloptionO.value;
        var datumO = seloptionD.dataset.datum;
        var datumD = seloptionO.dataset.datum;
        var ela=document.getElementById("elaD").value;
        var nlo=document.getElementById("nloD").value;
        var z=document.getElementById("zD").value;
        var h=document.getElementById("hD").value;
    }
    if(datumO !== datumD){
        //const respuesta = await obtenerTransformacion(sisgO, sisgD);
        const respuesta = await obtenerTransformacion(datumO, datumD);
        if (respuesta.length > 0) {
            texto=document.getElementById('labelmensaje');
            combo=document.getElementById('seltrans');
            combo.options.length=0;
            fila=document.createElement("option");
            fila.value="";
            fila.text="Seleccione una transformacion";
            fila.disabled=true;
            fila.selected=true;
            combo.appendChild(fila);        
            respuesta.forEach(function(item) {
                fila=document.createElement("option");
                transObj.transtip=item.tipo;
                transObj.transcod=item.codigo;
                transObj.inverso=item.inverso;
                if (item.tipo==='wgs'){
                    fila.value=item.codigo;
                    fila.text=item.nombre+" "+item.uso+" ["+item.exactitud+"] -> "+item.nombre2+" "+item.uso2+" ["+item.exactitud2+"]";
                    fila.dataset.tipo="wgs";
                    fila.dataset.inverso=item.inverso;
                    fila.dataset.codigo2=item.codigo2;
                    fila.dataset.inverso2=item.inverso2;
                    transObj.transcod2=item.codigo2;
                    transObj.inverso2=item.inverso2;
                }else{
                    fila.value=item.codigo;
                    fila.text=item.nombre+" "+item.uso+" ["+item.exactitud+"]";
                    fila.dataset.tipo=item.tipo;
                    fila.dataset.inverso=item.inverso;
                }
                combo.appendChild(fila);
            }); 
            if(combo.options.length>2){
                combo.style.display="inline-block";
                await esperarSeleccionCombo().then(opcionSeleccionada => {
                    transObj.transtip = opcionSeleccionada.dataset.tipo;
                    transObj.transcod = opcionSeleccionada.value;
                    transObj.inverso = opcionSeleccionada.dataset.inverso;
                    transObj.transcod2=opcionSeleccionada.dataset.codigo2;
                    transObj.inverso2=opcionSeleccionada.dataset.inverso2;
                    combo.options.length=0;
                    combo.style.display="none";
                    texto.textContent = opcionSeleccionada.text;
                });
            }else{
                texto.textContent = combo.options[1].text;
            }
        }
    }
    if(multiple){
        //Recorrer tabla #tabla_origen y cargar en datos
        tabla=document.getElementById('tabla_origen');
        //numcells = tabla.rows[0].cells.length;
        var fila = tabla.rows[0];
        numcells = fila.cells.length;
        for (var i = 0; i < tabla.rows.length; i++) {
            fila = tabla.rows[i];
            let dato = {ela:0.0, nlo:0.0, z:0.0, h:0.0};
            dato['ela'] = cadenanumero(fila.cells[0].textContent);
            dato['nlo'] = cadenanumero(fila.cells[1].textContent);
            //revisar e incluir la altura
            if (numcells>2){
                if(numcells===3 && tipocoorO==='geocentricas'){
                    dato['z'] = cadenanumero(fila.cells[2].textContent);
                }else{
                    dato['h'] = cadenanumero(fila.cells[2].textContent);
                }
                if (numcells===4 && tipocoorO==='geocentricas'){
                    dato['z'] = cadenanumero(fila.cells[2].textContent);
                    dato['h'] = cadenanumero(fila.cells[3].textContent);
                }
            }
            datos.push(dato);
        }        
    }else{
        dato['ela']=cadenanumero(ela);
        dato['nlo']= cadenanumero(nlo);
        dato['z'] = cadenanumero(z);
        dato['h'] = cadenanumero(h);
        datos.push(dato);
    }
    var datosJSON = datos.map(function(objeto) {
        return JSON.stringify(objeto);
    });
    var datosFinalJSON = '['+datosJSON.join(',')+']';
    
    var xhttp = new XMLHttpRequest();
    // Definir la función de respuesta
    xhttp.onreadystatechange = function() {
        if (this.readyState === 4 && this.status === 200) {
            //mostrar las coordenadas de destino
            //si multiple cargar en la tabla, si no carlar en los inputs destino
            if(this.responseText !== ""){
                const resp = JSON.parse(this.responseText);
                if(resp.length>1){
                    tabla=document.getElementById('tabla_destino');
                    resp.forEach(function(item){
                        var fila = document.createElement('tr');
                        var celela = document.createElement('td');
                        var celnlo = document.createElement('td');
                        celela.textContent = item['ela'];
                        fila.appendChild(celela);
                        celnlo.textContent=item['nlo'];
                        fila.appendChild(celnlo);
                        if(item['z'] !== 0){
                            var celz = document.createElement('td');
                            celz.textContent = item['z'];
                            fila.appendChild(celz);
                        }
                        if(item['h'] !== 0){
                            var celh = document.createElement('td');
                            celh.textContent = item['h'];
                            fila.appendChild(celh);
                        }
                        tabla.appendChild(fila);
                    });
                    document.getElementById('boton_descargar_archivo').style.display = 'inline-block';
                }else{
                    item=resp[0];
                    if(od==='OD'){
                        var inela=document.getElementById('elaD');
                        var innlo=document.getElementById('nloD');
                        var inz=document.getElementById('zD');
                        var inh=document.getElementById('hD');
                    }else{
                        var inela=document.getElementById('elaO');
                        var innlo=document.getElementById('nloO');
                        var inz=document.getElementById('zO');
                        var inh=document.getElementById('hO');
                    }
                    if(tipocoorD==="geodesicas"){
                        var fa=null;
                        if(od==='OD'){
                            fa = document.getElementById('boton_formatoD');
                        }else{
                            fa = document.getElementById('boton_formatoO');
                        }
                        if (fa.value==="DD MM SS"){
                            inela.value=GraGraMinSeg(true,item['ela']);
                            innlo.value=GraGraMinSeg(true,item['nlo']);
                        }else{
                            inela.value=item['ela'];
                            innlo.value=item['nlo'];
                        }
                        inh.value=item['h'];
                    }else{
                        inela.value=item['ela'];
                        innlo.value=item['nlo'];
                        if(resp['z'] !== ""){
                            inz.value=item['z'];
                        }
                        inh.value=item['h'];
                    }
                }
            }else{
                alert("Inversa no definida");
            }
        }
    };
    xhttp.open("POST", "../php/calcular.php", true);
     // Establecer el encabezado de la solicitud
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhttp.send("OD="+ od + "&tipoO=" + tipocoorO + "&sisO=" + sisO + "&tipoD=" + tipocoorD + "&sisD=" + sisD + "&datos=" + datosFinalJSON + "&transtip=" + transObj.transtip + "&transcod=" + transObj.transcod + "&transinv=" + transObj.inverso + "&transcod2=" + transObj.transcod2 + "&transinv2=" + transObj.inverso2 + "&transfechaO=" + fechaO + "&transfechaD=" + fechaD);
}

function descargararchivo(){
    // Obtener la tabla HTML
    var table = document.getElementById('tabla_destino');

    // Crear una nueva hoja de trabajo
    var ws = XLSX.utils.table_to_sheet(table);

    // Crear un libro de Excel y agregar la hoja de trabajo
    var wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Sheet1');

    // Guardar el libro de Excel como un archivo
    XLSX.writeFile(wb, 'datos.xlsx');
}

function medio(num1, num2) {
    // Calcular el número medio
    var numeroMedio = (num1 + num2) / 2;
    return numeroMedio;
}

function GraGraMinSeg(tipo,valor){
    if(tipo){
        //GG -> GG MM SS
        var sign = valor < 0 ? '-' : '';
        valor=Math.abs(valor);
        var degrees = Math.trunc(valor);
        var dif = valor-degrees;
        if (1-dif < 0.000001){
            degrees+=1;
            minutes=0;
            seconds=0;
        }else{
            var minutes_float = dif * 60;
            var minutes = Math.trunc(minutes_float);
            var difm = minutes_float-minutes;
            if(1-difm < 0.0000001){
                minutes+=1;
                seconds=0;
            }else{
                var seconds = difm * 60;
            }
        }
        //degrees=degrees*sign;
        var ggmmss = sign + degrees.toString().padStart(2, '0') + " " + minutes.toString().padStart(2, '0') + " " + seconds.toFixed(6);
        return ggmmss;
    }else{
        //GG MM SS -> GG
        var decimal=0.0;
        if(valor!==""){
            if(valor.slice(0, 1)==='-'){sign = -1;}else{sign=1;}
            var parts = valor.trimEnd().split(' ');
            if(parts.length===3){
                var degrees = parseInt(parts[0], 10);
                var minutes = parseInt(parts[1], 10);
                var seconds = parseFloat(parts[2]);
            }else if(parts.length===2){
                var degrees = parseInt(parts[0], 10);
                var minutes = parseInt(parts[1], 10);
                var seconds=0.0;
            }else{
                var degrees = parseInt(parts[0], 10);
                var minutes=0.0;    
                var seconds=0.0;
            }
            degrees = Math.abs(degrees);
            minutes = Math.abs(minutes);
            seconds = Math.abs(seconds);
            var decimal = sign * (degrees + (minutes / 60) + (seconds / 3600));
        }
        return decimal;        
    }
}

function cadenanumero(cad) {
    var num=0.0;
    if(cad!==""){
        var Acad = cad.trimEnd().split(" ");
        if (Acad.length === 3) {
            var gg = parseInt(Acad[0]);
            var sign = gg < 0 ? -1 : 1;
            gg = Math.abs(gg);
            mm = parseInt(Acad[1]);
            ss = parseFloat(Acad[2]);
            num = sign * (gg + mm / 60 + ss / 3600);
        } else if (Acad.length === 2) {
            var gg = parseInt(Acad[0]);
            var sign = gg < 0 ? -1 : 1;
            gg = Math.abs(gg);
            mm = parseInt(Acad[1]);
            ss = 0.0;
            num = sign * (gg + mm / 60);
        } else {
            num = parseFloat(Acad[0]);
        }
    }
    return num;
}