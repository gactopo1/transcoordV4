function buscartabla(cad){
    var respuesta="";
    return new Promise(function(resolve, reject) {
        var xhr = new XMLHttpRequest();
        xhr.open('GET', './php/consultasql.php?seleccion=' + cad);
        xhr.onload = function() {
            if (xhr.status === 200) {
                respuesta = JSON.parse(xhr.responseText);
                resolve(respuesta);
            } else {
                reject(Error(xhr.statusText));
            }
        };
        xhr.onerror = function() {
            reject(Error("Error de red"));
        };
        xhr.send();
    }).catch(function(error) {
        console.log('Error en la solicitud: ', error);
    });
}

// Obtener lista de elementos <li>
var itemsListaABM = document.querySelectorAll('#listaabm .itemlistaabm');

// Asignar evento onclick a cada elemento <li>
itemsListaABM.forEach(function(item) {
    item.addEventListener('click', function() {
        // Obtener el texto del elemento <li> seleccionado
        var textoSeleccionado = item.textContent.trim().toLowerCase().replace(/\s+/g, '-');

        // Ocultar todos los formularios
        var formularios = document.querySelectorAll('[id^="formulario-"]');
        formularios.forEach(function(formulario) {
            formulario.style.display = 'none';
        });

        // Mostrar el formulario correspondiente al elemento <li> seleccionado
        //Cargar los selectores correspondientes al formulario seleccionado
        switch (textoSeleccionado){
            case 'meridianos': {
                llenarmer('');
                cad = "SELECT nombre,codigo FROM primeridiano ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('buscarMer',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM unidades WHERE tipo='ang' ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('seluniMer',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                break;
            }
            case 'elipsoides':{
                llenareli('');        
                cad = "SELECT nombre,codigo FROM elipsoides ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('buscarEli',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM unidades WHERE tipo='lin' ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('seluniEli',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                break;
            }
            case 'datum-horizontal':{
                llenardath('');
                cad = "SELECT nombre,codigo FROM datumhor ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('buscarDatH',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM elipsoides ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('seleliDatH',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM primeridiano ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('selmerDatH',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                break;
            }
            case 'datum-vertical':{
                llenardatv('');
                cad = "SELECT nombre,codigo FROM datumver ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('buscarDatV',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                break;
            }
            case 'paices':{
                document.getElementById('nomPais').value=''; 
                cad = "SELECT nombre FROM continentes ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('buscarContinente',respuesta,false);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,continente as codigo FROM paices ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('buscarPais',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                break;
            }
            case 'areas-de-uso':{
                llenaruso('');
                cad = "SELECT nombre,codigo FROM uso ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('buscarUso',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                break;
            }
            case 'unidades':{
                llenaruni('');
                cad = "SELECT nombre,codigo FROM unidades ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('buscarUni',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                break;    
            }
            case 'sistemas-de-coordenadas-geodesicas':{
                llenargeo('');
                cad = "SELECT nombre FROM continentes ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('filtroGeoContinente',respuesta,false);
                    cargarselector('selconGeo',respuesta,false);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,continente as codigo FROM paices ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('filtroGeoPais',respuesta,true);
                    cargarselector('selpaisGeo',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM siscoorgeodesicas ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('buscarGeo',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM datumhor ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('seldatGeo',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM uso ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('selusoGeo',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                break;    
            }
            case 'sistemas-de-coordenadas-geocentricas':{
                llenargeocen('');
                cad = "SELECT nombre FROM continentes ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('filtroGeocenContinente',respuesta,false);
                    cargarselector('selconGeocen',respuesta,false);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,continente as codigo FROM paices ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('filtroGeocenPais',respuesta,true);
                    cargarselector('selpaisGeocen',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM siscoorgeocentricas ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('buscarGeocen',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM datumhor ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('seldatGeocen',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM uso ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('selusoGeocen',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                break;    
            }
            case 'sistemas-de-coordenadas-proyectadas':{
                llenarpro('');
                cad = "SELECT nombre FROM continentes ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('filtroProContinente',respuesta,false);
                    cargarselector('selconPro',respuesta,false);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,continente as codigo FROM paices ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('filtroProPais',respuesta,true);
                    cargarselector('selpaisPro',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM siscoorproyectadas ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('buscarPro',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM datumhor ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('seldatPro',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM uso ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('selusoPro',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM siscoorgeodesicas ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('selgeoPro',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT proyeccion as nombre FROM proyecciones ORDER BY proyeccion";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('selproPro',respuesta,false);
                }).catch(function(error) {
                    console.log(error);
                });
                break;    
            }
            case 'sistemas-de-coordenadas-verticales':{
                llenarver('');
                cad = "SELECT nombre,codigo FROM siscoorverticales ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('buscarVer',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM datumVer ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('seldatVer',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM uso ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('selusoVer',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
            }
            case 'transformaciones-de-datum':{
                llenartrandat('');
                cad = "SELECT nombre,codigo FROM trandatum ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('buscarTranDat',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM siscoorgeodesicas ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('selsisoriTranDat',respuesta,true);
                    cargarselector('selsisdesTranDat',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM uso ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('selusoTranDat',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT transformacion as nombre FROM transformaciones ORDER BY transformacion";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('seltraTranDat',respuesta,false);
                }).catch(function(error) {
                    console.log(error);
                });
                break;
            }
            case 'transformaciones-concatenadas':{
                llenartrancon('');
                cad = "SELECT nombre,codigo FROM tranconcatenada ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('buscarTranCon',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM siscoorgeodesicas ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('selsisoriTranCon',respuesta,true);
                    cargarselector('selsisdesTranCon',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM uso ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('selusoTranCon',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM trandatum ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('seltran1Con',respuesta,true);
                    cargarselector('seltran2Con',respuesta,true);
                    cargarselector('seltran3Con',respuesta,true);
                    cargarselector('seltran4Con',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
            }
            case 'transformaciones-parametricas':{
                llenartranpar('');
                cad = "SELECT nombre,codigo FROM tranparametrica ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('buscarTranPar',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM siscoorgeodesicas ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('selsisoriTranPar',respuesta,true);
                    cargarselector('selsisdesTranPar',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM uso ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('selusoTranPar',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT transformacion as nombre FROM transfparametricas ORDER BY transformacion";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('seltraTranPar',respuesta,false);
                }).catch(function(error) {
                    console.log(error);
                });
                break;
            }
            case 'transformaciones-verticales':{
                llenartranver('');
                cad = "SELECT nombre,codigo FROM tranvertical ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('buscarTranVer',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM siscoorverticales ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('selsisoriTranVer',respuesta,true);
                    cargarselector('selsisdesTranVer',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT nombre,codigo FROM uso ORDER BY nombre";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('selusoTranVer',respuesta,true);
                }).catch(function(error) {
                    console.log(error);
                });
                cad = "SELECT transformacion as nombre FROM transfverticales ORDER BY transformacion";
                buscartabla(cad).then(function(respuesta) {
                    cargarselector('seltraTranVer',respuesta,false);
                }).catch(function(error) {
                    console.log(error);
                });
                break;
            }
        }
        $base = null;
        var formularioMostrar = document.getElementById('formulario-' + textoSeleccionado);
        if (formularioMostrar) {
            formularioMostrar.style.display = 'block';
        }
    });
});

function guardar(tabla){
    
}

function cancelar(tabla){
    
}

function borrar(tabla){
    
}

function llenarformulario(select){
    var selector=document.getElementById(select);    
    var indice = selector.selectedIndex;
    var cad="";
    var codigo=selector.options[indice].value;
    switch (select){
        case 'buscarMer':{
            cad="SELECT * FROM primeridiano WHERE codigo='"+codigo+"' ORDER BY nombre";
            buscartabla(cad).then(function(respuesta){llenarmer(respuesta);});
        }
            break;
        case 'buscarEli':{
            cad="SELECT * FROM elipsoides WHERE codigo='"+codigo+"' ORDER BY nombre";
            buscartabla(cad).then(function(respuesta){llenareli(respuesta);});
        }
            break;
        case 'buscarDatH':{
            cad="SELECT * FROM datumhor WHERE codigo='"+codigo+"' ORDER BY nombre";
            buscartabla(cad).then(function(respuesta){llenardath(respuesta);});
        }
            break;
        case 'buscarDatV':{
            cad="SELECT * FROM datumver WHERE codigo='"+codigo+"' ORDER BY nombre";
            buscartabla(cad).then(function(respuesta){llenardatv(respuesta);});
        }
            break;
        case 'buscarUso':{
            cad="SELECT * FROM uso WHERE codigo='"+codigo+"' ORDER BY nombre";
            buscartabla(cad).then(function(respuesta){llenaruso(respuesta);});
        }
            break;
        case 'buscarUni':{
            cad="SELECT * FROM unidades WHERE codigo='"+codigo+"' ORDER BY nombre";
            buscartabla(cad).then(function(respuesta){llenaruni(respuesta);});
        }
            break;
        case 'buscarGeo':{
            cad="SELECT * FROM siscoorgeodesicas WHERE codigo='"+codigo+"' ORDER BY nombre";
            buscartabla(cad).then(function(respuesta){llenargeo(respuesta);});
        }
            break;
        case 'buscarGeocen':{
            cad="SELECT * FROM siscoorgeocentricas WHERE codigo='"+codigo+"' ORDER BY nombre";
            buscartabla(cad).then(function(respuesta){llenargeocen(respuesta);});
        }
            break;
        case 'buscarPro':{
            cad="SELECT * FROM siscoorproyectadas WHERE codigo='"+codigo+"' ORDER BY nombre";
            buscartabla(cad).then(function(respuesta){llenarpro(respuesta);});
        }
            break;
        case 'buscarVer':{
            cad="SELECT * FROM siscoorverticales WHERE codigo='"+codigo+"' ORDER BY nombre";
            buscartabla(cad).then(function(respuesta){llenarver(respuesta);});
        }
            break;
        case 'buscarTranDat':{
            cad="SELECT * FROM trandatum WHERE codigo='"+codigo+"' ORDER BY nombre";
            buscartabla(cad).then(function(respuesta){llenartrandat(respuesta);});
        }
            break;
        case 'buscarTranCon':{
            cad="SELECT * FROM tranconcatenada WHERE codigo='"+codigo+"' ORDER BY nombre";
            buscartabla(cad).then(function(respuesta){llenartrancon(respuesta);});
        }
            break;
        case 'buscarTranPar':{
            cad="SELECT * FROM tranparametrica WHERE codigo='"+codigo+"' ORDER BY nombre";
            buscartabla(cad).then(function(respuesta){llenartranpar(respuesta);});
        }
            break;
        case 'buscarTranVer':{
            cad="SELECT * FROM tranvertical WHERE codigo='"+codigo+"' ORDER BY nombre";
            buscartabla(cad).then(function(respuesta){llenartranver(respuesta);});
        }
            break;
    }
}

function seleccionporcodigo(selector,codigo){
    var lista = document.getElementById(selector).options;
    lista[0].selected=true
    for (var i = 0; i < lista.length; i++) {
        if (lista[i].value === codigo) {
            lista[0].selected=false
            lista[i].selected = true;
            break;
        }
    }
}

function seleccionpornombre(selector,nombre){
    var lista = document.getElementById(selector).options;
    lista[0].selected=true;
    for (var i = 0; i < lista.length; i++) {
        if (lista[i].text === nombre) {
            lista[0].selected=false;    
            lista[i].selected = true;
            break;
        }
    }
}

function cargarbuscarcon(continente,pais,geo){
    cargarpais(pais,continente);    
    var selector = document.getElementById(continente);
    var nomcontinente = selector.options[selector.selectedIndex].text;
    switch(geo){
        case 'buscarGeo':{
                cad = "SELECT nombre,codigo FROM siscoorgeodesicas WHERE continente='"+nomcontinente+"' ORDER BY nombre";
                break;
            }
        case 'buscarGeocen':{
                cad = "SELECT nombre,codigo FROM siscoorgeocentricas WHERE continente='"+nomcontinente+"' ORDER BY nombre";
                break;
            }
        case 'buscarPro':{
                cad = "SELECT nombre,codigo FROM siscoorproyectadas WHERE continente='"+nomcontinente+"' ORDER BY nombre";
                break;
            }
    }
    buscartabla(cad).then(function(respuesta) {
        cargarselector(geo,respuesta,true);
    }).catch(function(error) {
        console.log(error);
    });
}

function cargarbuscarpais(continente,pais,geo){
    var selectorCon = document.getElementById(continente);
    var nomcontinente = selectorCon.options[selectorCon.selectedIndex].text;
    var selectorPais = document.getElementById(pais);
    var nompais = selectorPais.options[selectorPais.selectedIndex].text;
    nomcontinente=selectorPais.options[selectorPais.selectedIndex].value;
    seleccionpornombre(continente,nomcontinente);
    switch(geo){
        case 'buscarGeo':{
            cad = "SELECT nombre,codigo FROM siscoorgeodesicas WHERE continente='"+nomcontinente+"' AND pais='"+nompais+"' ORDER BY nombre";
            break;
        }
        case 'buscarGeocen':{
            cad = "SELECT nombre,codigo FROM siscoorgeocentricas WHERE continente='"+nomcontinente+"' AND pais='"+nompais+"' ORDER BY nombre";
            break;
        }
        case 'buscarPro':{
            cad = "SELECT nombre,codigo FROM siscoorproyectadas WHERE continente='"+nomcontinente+"' AND pais='"+nompais+"' ORDER BY nombre";
            break;
        }
    }
    buscartabla(cad).then(function(respuesta) {
        cargarselector(geo,respuesta,true);
    }).catch(function(error) {
        console.log(error);
    });
}

function cargarpais(pais,continente){
    var selector = document.getElementById(continente);
    var nomcontinente = selector.options[selector.selectedIndex].text;
    cad = "SELECT nombre,continente as codigo FROM paices WHERE continente='"+nomcontinente+"' ORDER BY nombre";
    buscartabla(cad).then(function(respuesta) {
        cargarselector(pais,respuesta,true);
    }).catch(function(error) {
        console.log(error);
    });
}

function cargarcontinente(continente,pais){
    var selector = document.getElementById(pais);
    var nomcontinente = selector.options[selector.selectedIndex].value;
    seleccionpornombre(continente,nomcontinente);
}

function llenarmer(respuesta){
    document.getElementById('codMer').value=(respuesta==='' ? '' : respuesta['codigo']);
    document.getElementById('nomMer').value=(respuesta==='' ? '' : respuesta['nombre']);
    document.getElementById('lonMer').value=(respuesta==='' ? '' : respuesta['longitud']);
    document.getElementById('uniMer').value=(respuesta==='' ? '' : respuesta['anguni']);
    if(respuesta!==''){seleccionporcodigo('seluniMer',respuesta['anguni']);}
}

function llenareli(respuesta){
    document.getElementById('codEli').value=(respuesta==='' ? '' : respuesta['codigo']);
    document.getElementById('nomEli').value=(respuesta==='' ? '' : respuesta['nombre']);
    document.getElementById('desEli').value=(respuesta==='' ? '' : respuesta['descripcion']);
    document.getElementById('mayEli').value=(respuesta==='' ? '' : respuesta['semimayor']);
    document.getElementById('menEli').value=(respuesta==='' ? '' : respuesta['semimenor']);
    document.getElementById('aplEli').value=(respuesta==='' ? '' : respuesta['invflattening']);
    document.getElementById('uniEli').value=(respuesta==='' ? '' : respuesta['linuni']);
    if (respuesta!==''){seleccionporcodigo('seluniEli',respuesta['linuni']);}
}

function llenardath(respuesta){
    document.getElementById('codDatH').value=(respuesta==='' ? '' : respuesta['codigo']);
    document.getElementById('nomDatH').value=(respuesta==='' ? '' : respuesta['nombre']);
    document.getElementById('eliDatH').value=(respuesta==='' ? '' : respuesta['elipsoide']);
    document.getElementById('merDatH').value=(respuesta==='' ? '' : respuesta['priMeridiano']);
    if(respuesta!==''){seleccionporcodigo('seleliDatH',respuesta['elipsoide']);}
    if(respuesta!==''){seleccionporcodigo('selmerDatH',respuesta['priMeridiano']);}
}

function llenardatv(respuesta){
    document.getElementById('codDatV').value=(respuesta==='' ? '' : respuesta['codigo']);
    document.getElementById('nomDatV').value=(respuesta==='' ? '' : respuesta['nombre']);
    document.getElementById('desDatV').value=(respuesta==='' ? '' : respuesta['descripcion']);
}

function llenaruso(respuesta){
    document.getElementById('codUso').value=(respuesta==='' ? '' : respuesta['codigo']);
    document.getElementById('nomUso').value=(respuesta==='' ? '' : respuesta['nombre']);
    document.getElementById('lat1Uso').value=(respuesta==='' ? '' : respuesta['lat1']);
    document.getElementById('lon1Uso').value=(respuesta==='' ? '' : respuesta['lon1']);
    document.getElementById('lat2Uso').value=(respuesta==='' ? '' : respuesta['lat2']);
    document.getElementById('lon2Uso').value=(respuesta==='' ? '' : respuesta['lon2']);
}

function llenaruni(respuesta){
    document.getElementById('codUni').value=(respuesta==='' ? '' : respuesta['codigo']);
    document.getElementById('nomUni').value=(respuesta==='' ? '' : respuesta['nombre']);
    document.getElementById('desUni').value=(respuesta==='' ? '' : respuesta['descripcion']);
    document.getElementById('abrUni').value=(respuesta==='' ? '' : respuesta['abreviatura']);
    document.getElementById('facUni').value=(respuesta==='' ? '' : respuesta['units']);
    if (respuesta!==''){
        tipos=document.getElementsByName('tipUni');
        switch(respuesta['tipo']){
            case 'lin':{
                tipos[0].checked=true;
                break;
            }
            case 'ang':{
                tipos[1].checked=true;
                break;
            }    
            case 'esc':{
                tipos[2].checked=true;
                break;
            }
        }
    }
}

function llenargeo(respuesta){
    document.getElementById('codGeo').value=(respuesta==='' ? '' : respuesta['codigo']);
    document.getElementById('nomGeo').value=(respuesta==='' ? '' : respuesta['nombre']);
    document.getElementById('datGeo').value=(respuesta==='' ? '' : respuesta['datumhor']);
    document.getElementById('usoGeo').value=(respuesta==='' ? '' : respuesta['uso']);
    if(respuesta !== ''){
        seleccionporcodigo('selusoGeo',respuesta['uso']);
        seleccionporcodigo('seldatGeo',respuesta['datumhor']);
        seleccionpornombre('selconGeo',respuesta['continente']);
        seleccionpornombre('selpaisGeo',respuesta['pais']);
    }
}

function llenargeocen(respuesta){
    document.getElementById('codGeocen').value=(respuesta==='' ? '' : respuesta['codigo']);
    document.getElementById('nomGeocen').value=(respuesta==='' ? '' : respuesta['nombre']);
    document.getElementById('datGeocen').value=(respuesta==='' ? '' : respuesta['datumhor']);
    document.getElementById('usoGeocen').value=(respuesta==='' ? '' : respuesta['uso']);
    if(respuesta !== ''){
        seleccionporcodigo('selusoGeocen',respuesta['uso']);
        seleccionporcodigo('seldatGeocen',respuesta['datumhor']);
        seleccionpornombre('selconGeocen',respuesta['continente']);
        seleccionpornombre('selpaisGeocen',respuesta['pais']);
    }
}

function llenarpro(respuesta){
    document.getElementById('codPro').value=(respuesta==='' ? '' : respuesta['codigo']);
    document.getElementById('nomPro').value=(respuesta==='' ? '' : respuesta['nombre']);
    document.getElementById('datPro').value=(respuesta==='' ? '' : respuesta['datumhor']);
    document.getElementById('geoPro').value=(respuesta==='' ? '' : respuesta['geodesicas']);
    document.getElementById('usoPro').value=(respuesta==='' ? '' : respuesta['uso']);
    var div = document.getElementById('parametrosPro');
    div.innerHTML = '';
    if(respuesta !== ''){
        seleccionpornombre('selproPro',respuesta['proyeccion']);
        seleccionporcodigo('selgeoPro',respuesta['geodesicas']);
        seleccionporcodigo('seldatPro',respuesta['datumhor']);
        seleccionporcodigo('selusoPro',respuesta['uso']);
        seleccionpornombre('selconPro',respuesta['continente']);
        seleccionpornombre('selpaisPro',respuesta['pais']);
        cad="SELECT parametros FROM proyecciones WHERE proyeccion='"+respuesta['proyeccion']+"'";
        buscartabla(cad).then(function(resp) {
            if(resp['parametros']!=='sin'){
                cargarparametros(div,resp['parametros'],respuesta);
            }
        }).catch(function(error) {
            console.log(error);
        });
        div.style.display = 'block';
    }else{
        div.style.display = 'none';
    }
}

function ponercodigo(select,control){
    var selector=document.getElementById(select);
    var indice = selector.selectedIndex;
    var controlinput=document.getElementById(control);
    controlinput.value=selector.options[indice].value;
}

function formatoboton(control){
    var boton = document.getElementById(control);
    var angulo = document.getElementById(control.substring(2));
    if (boton.value === "DD MM SS" ){
        boton.value="DEC";
        if(angulo.value !== ""){angulo.value=GraGraMinSeg(false,angulo.value);}
        angulo.placeholder="99.99999999";
        angulo.pattern="[-0-9]{2}\.[0-9]{8}";
    }else{
        boton.value="DD MM SS";
        if(angulo.value !== ""){angulo.value=GraGraMinSeg(true,angulo.value);}
        angulo.placeholder="999 99 99.9999";
        angulo.pattern="[-0-9]{3}\s[0-9]{2}\s[0-9]{2}\.[0-9]{4}";
    }
}

function cargarselector(control,lista,sicod){
    var selector = document.getElementById(control);
    for (var i = selector.options.length - 1; i > 0; i--) {
        selector.remove(i);
    }    
    lista.forEach(function(lista){
        var option = document.createElement('option');
        if(sicod){
            option.value = lista['codigo'];
        }
        option.text = lista['nombre'];
        selector.add(option);        
    });
    selector.options[0].selected=true;
}

function nombreparametro(param){
    var nom='';
    switch(param){
        case 'facesc': nom='Factor de escala';break;
        case 'lo0': nom='Longitud Origen';break;
        case 'la0': nom='Latitud Origen';break;
        case 'la1': nom='Paralelo standar 1';break;
        case 'la2': nom='Paralelo standar 2';break;
        case 'lo1': nom='Meridiano standar 1';break;
        case 'lo2': nom='Meridiano standar 2';break;
        case 'az': nom='Azimuth';break;
        case 'azskew': nom='Azimuth Skew';break;
        case 'angrot': nom='Angulo rotacion';break;
        case 'fn': nom='Falso Norte';break;
        case 'fe': nom='Falso Este';break;
        case 'elevacion': nom='Elevacion';break;
        case 'radio': nom='Radio esfera';break;
        case 'anguni': nom='Unidad Angular';break;
        case 'linuni': nom='Unidad Lineal';break;
        case 'escuni': nom='Unidad de escala';break;
        default: nom=param;
    }
    return nom;
}

function ponerparametros(nomdiv,selector){
    var sel=document.getElementById(selector);
    var div=document.getElementById(nomdiv);
    div.innerHTML='';
    var proy = sel.options[sel.selectedIndex].text;
    cad="SELECT parametros FROM proyecciones WHERE proyeccion='"+proy+"'";
    buscartabla(cad).then(function(resp) {
        if(resp['parametros']!=='sin'){
            cargarparametros(div,resp['parametros'],'');
        }
    }).catch(function(error) {
        console.log(error);
    });
    div.style.display='Block';
}

function cargarparametros(div,parametros,respuesta){
    var param=parametros.trim().split('-');
    var cad='';
    for (var i = 0; i < param.length; i++) {
        cad=param[i];
        if (cad !== ''){
            if (cad[0]==='{'){
                valorparam = (respuesta ? respuesta['parametros'].split(','):0);
                cad = cad.replace(/{/g, '');
                cad = cad.replace(/}/g, '');
                lista=cad.split(';');
                for (var o=0; o<lista.length;o++){
                    cargardiv(div,(valorparam ? valorparam[o] : 0),lista[o]);
                }
            }else{
                cargardiv(div,(respuesta ? respuesta[cad] : 0),cad);
            }
        }

    }
}

function cargardiv(div,valor,parametro){
    var nom=nombreparametro(parametro);
    var divLabelInput = document.createElement("div");
    divLabelInput.classList.add("labelinput"); 
    var labelNombre = document.createElement("label");
    labelNombre.classList.add("ancho120");
    labelNombre.textContent = nom;
    var inputNombre = document.createElement("input");
    inputNombre.classList.add("input");
    inputNombre.id = parametro;
    inputNombre.type = "text";
    inputNombre.value=valor;
    divLabelInput.appendChild(labelNombre);
    divLabelInput.appendChild(inputNombre);
    div.appendChild(divLabelInput);            
}