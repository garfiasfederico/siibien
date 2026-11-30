@extends('layouts.administrador')

@section('encabezado')
    <!--Heading-->
    <h1 class="h4 font-weigth-bold" style="color: #111111; font-size: 1.1rem; font-weigth: 800 !important; margin-bottom: 2px;
     line-height: 1;">LISTADO DE PLANES ESTRATEGÍCOS SECTORIALES Y ESPECIALES 2022-2028</h1>
@endsection

@section('content')
    <style>

        #sectorimg img{
            width: 100px;
            background-color: #681b2e

        }
        .sector {
            cursor: pointer;
            border-bottom: solid 5px white !important;
            padding: 30px;
        }

        .eje:hover {
            /*box-shadow: 10px 10px 10px #681b2e!important;*/
            border-bottom: solid 5px gray !important;
        }

        .trans:hover {
            color: gray
        }

        .selected {
            background-color: #dfc3ca!important;
            color: black;
        }
        .capital{
            color: #681b2e;
            font-weight: bold
        }

        .estrategico{
            width: 180px;
        }

        .estrategico:hover{
            background-color: rgb(243, 243, 243);

        }
        /* Quita la '}' suelta que tenías al inicio */
.tabla-planes {
    width: 100%;
    max-width: 100px;
    margin: 20px auto;
    border-collapse: separate;
    border-spacing: 35px;
    color: #6f6f6f;
    text-align: center;
    font-size: 1.3em;
}

.tabla-planes-especiales {
    width: 100%;
    max-width: 150px;
    margin: 24px auto;
    border-collapse: separate;
    border-spacing: 18px;
    border-top: 2px solid #000000;
    color: #6f6f6f;
    text-align: center;
    font-size: 1.3em;
}

.cuadro-sombra,
.cuadro-sombra-especial {
    width: 150px;
    min-width: 130px;
    height: 150px;
    padding: 12px;
    background-color: #f7f7f7;
    border-radius: 16px;
    box-shadow: 4px 6px 12px rgba(0, 0, 0, 0.14);
    text-align: center;
    vertical-align: middle;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.cuadro-sombra img.estrategico,
.cuadro-sombra-especial img.estrategico {
    max-width: 100%;
    max-height: 120px;
    width: auto;
    height: auto;
    object-fit: contain;
    display: block;
    margin: 0 auto;
}

.cuadro-sombra:hover {
    transform: translateY(-4px);
    box-shadow: 6px 10px 18px rgba(0, 0, 0, 0.2);
}

.cuadro-sombra-especial:hover {
    transform: translateY(-4px);
    box-shadow: 3px 5px 9px rgba(0, 0, 0, 0.2);
}
    </style>
    <div class="col-lg-12">
       
        <div class="bg-white w-100 border-0 shadow-none">
             <div class="card shadow mb-3 border-0" style="border-radius: 25px; overflow: hidden;">
            <div class="sombra-imagen card-header border-0 py-3 px-4" style="background-color: #681b2e; border-radius: 25px;">
                <h6 class="m-0 font-weight-bold text-light">PLANES ESTRATEGÍCOS SECTORIALES Y ESPECIALES 2022-2028</h6>
            </div>
        </div>
            <div class="card-body">
                <center>
                    <div style="width: 100%">
                        <h3 style="margin-top: 10px; color: #6f6f6f;">PLANES ESTRATEGÍCOS SECTORIALES</h3>
                        <table class="tabla-planes">
                        <!--
                            <tr><td colspan="5" style="font-size:2.5em;padding:15px;color:gray">
                                <span class="capital">P</span>lanes <span class="capital">E</span>stratégicos <span class="capital">S</span>ectoriales
                                <hr/>
                            </td></tr>
                        -->
                            <tr>
                                <td class="sector cuadro-sombra" onclick="showObjetivos(1)" id="s1" descripcion="S1 Estado de Bienestar" style="cursor: pointer;">
                                    <img class="estrategico"  src="{{ asset('images/main/areas/indicador/Estadodebienestar.svg') }}"  />
                                </td>
                                <td class="sector cuadro-sombra" onclick="showObjetivos(2)" id="s2" descripcion="S2 Educación" style="cursor: pointer;">
                                    <img class="estrategico" src="{{ asset('images/main/areas/indicador/Educacion.svg') }}" />
                                </td>
                                <td class="sector cuadro-sombra" onclick="showObjetivos(3)" id="s3" descripcion="S3 Salud" style="cursor: pointer;">
                                    <img class="estrategico" src="{{ asset('images/main/areas/indicador/Salud.svg') }}" />
                                </td>
                                <td class="sector cuadro-sombra" onclick="showObjetivos(4)" id="s4" descripcion="S4 Gobierno Honesto, Cercano y Transparente" style="cursor: pointer;">
                                    <img class="estrategico" src="{{ asset('images/main/areas/indicador/Gobiernohonesto.svg') }}" />
                                </td>
                                <td class="sector cuadro-sombra" onclick="showObjetivos(5)" id="s5" descripcion="S5 Seguridad y Justicia" style="cursor: pointer;">
                                    <img class="estrategico" src="{{ asset('images/main/areas/indicador/Seguridadyjusticia.svg') }}" />
                                </td>
                            </tr>
                            <tr>
                                <td class="sector cuadro-sombra" onclick="showObjetivos(6)" id="s6" descripcion="S6 Crecimiento y Desarrollo Económico" style="cursor: pointer;">
                                    <img class="estrategico" src="{{ asset('images/main/areas/indicador/Crecimientoydesarrolloeconomico.svg') }}" />
                                </td>
                                <td class="sector cuadro-sombra" onclick="showObjetivos(7)" id="s7" descripcion="S7 Turismo" style="cursor: pointer;">
                                    <img class="estrategico" src="{{ asset('images/main/areas/indicador/Turismo.svg') }}" />
                                </td>
                                <td class="sector cuadro-sombra" onclick="showObjetivos(8)" id="s8" descripcion="S8 Fomento Agroalimentario y Desarrollo Rural" style="cursor: pointer;">
                                    <img class="estrategico" src="{{ asset('images/main/areas/indicador/Fomentoagroalimentario.svg') }}" />
                                </td>
                                <td class="sector cuadro-sombra" onclick="showObjetivos(9)" id="s9" descripcion="S9 Infraestructuras y Sevicios Públicos" style="cursor: pointer;">
                                    <img class="estrategico" src="{{ asset('images/main/areas/indicador/Infraestructura.svg') }}" />
                                </td>
                                <td class="sector cuadro-sombra" onclick="showObjetivos(10)" id="s10" descripcion="S10 Movilidad" style="cursor: pointer;">
                                    <img class="estrategico" src="{{ asset('images/main/areas/indicador/Movilidad.svg') }}" />
                                </td>
                            </tr>
                        </table>
                        <table class="tabla-planes-especiales">
                            <tr>
                                <!--
                                <td colspan="4" style="font-size:2.5em;padding:15px;color:gray;text-align:center;">
                                    <span class="capital">P</span>lanes <span class="capital">E</span>speciales
                                    <hr/>
                                </td>
                                -->
                                <td colspan="4" style="font-size:1.3em;padding: 10px;color:gray;text-align:center;">
                                    PLANES ESPECIALES
                                </td>
                            </tr>
                            <tr>
                                <td class="sector cuadro-sombra-especial" onclick="showObjetivos(11)" id="s11" descripcion="E1 Igualdad de Gènero" style="cursor: pointer;">
                                    <img class="estrategico" src="{{ asset('images/main/areas/especiales/Igualdaddegenero.svg') }}" />
                                </td>
                                <td class="sector cuadro-sombra-especial" onclick="showObjetivos(12)" id="s12" descripcion="E2 Desarrollo Sostenible y Cambio Climático" style="cursor: pointer;">
                                    <img class="estrategico" src="{{ asset('images/main/areas/especiales/Desarrollosostenible.svg') }}" />
                                </td>
                                <td class="sector cuadro-sombra-especial" onclick="showObjetivos(13)" id="s13" descripcion="E3 Interculturalidad, Pueblos y Comunidades Indígenas y Afromexicanas" style="cursor: pointer;">
                                    <img class="estrategico" src="{{ asset('images/main/areas/especiales/Interculturalidad.svg') }}" />
                                </td>
                                <td class="sector cuadro-sombra-especial" onclick="showObjetivos(14)" id="s14" descripcion="E4 Protecciòn Integral de Niñas, Niños y Adolescentes" style="cursor: pointer;">
                                    <img class="estrategico" src="{{ asset('images/main/areas/especiales/niños.svg') }}" />
                                </td>
                            </tr>
                        </table>
                </center>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal_objetivos" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #681b2e; color:white">
                    <h5 class="modal-title"><span id="sectorimg"></span> Objetivos del Plan Estratégico: <span id="sectoresdescripcion"></span></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:white">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding:25px;" id="modal-body-temas">
                    <div class="row">
                        <div class="col-xl-12 col-lg-7">
                            <nav>
                                <div class="nav nav-tabs nav-fill justify-content-center" id="nav-tab" role="tablist">
                                    <a class="nav-item nav-link active" id="nav-objetivos-tab" data-toggle="tab"
                                        href="#nav-objetivos" role="tab" aria-controls="nav-objetivos"
                                        aria-selected="false">Objetivos<span id="objetivosseleccionados"></span></a>
                                    <a class="nav-item nav-link" id="nav-estrategias-tab" data-toggle="tab"
                                        href="#nav-estrategias" role="tab" aria-controls="nav-estrategias"
                                        aria-selected="false">Estrategias<span id="estrategiasseleccionados"></span></a>
                                    <a class="nav-item nav-link" id="nav-productos-tab" data-toggle="tab"
                                        href="#nav-productos" role="tab" aria-controls="nav-productos"
                                        aria-selected="false">Productos<span id="productosselecionados"></span></a>
                                </div>
                            </nav>
                            <hr />
                            <div class="tab-content" id="nav-tabContent">
                                <div class="tab-pane fade show active" id="nav-objetivos" role="tabpanel"
                                    aria-labelledby="nav-objetivos-tab">
                                    <center>
                                        <table class="table" style="width: 80%">
                                            <thead>
                                                <tr>
                                                    <th>Clave del Objetivo</th>
                                                    <th>Descrpcion</th>
                                                    <th>Estrategias</th>
                                                </tr>
                                            </thead>
                                            <tbody id="objetivosrows">

                                            </tbody>
                                        </table>
                                    </center>
                                </div>
                                <div class="tab-pane fade" id="nav-estrategias" role="tabpanel"
                                    aria-labelledby="nav-estrategias-tab">
                                    <center>
                                        <table class="table" style="width: 80%">
                                            <thead>
                                                <tr>
                                                    <th>Clave de la Estrategia</th>
                                                    <th>Descripción</th>
                                                    <th>Productos</th>
                                                </tr>
                                            </thead>
                                            <tbody id="estrategiasrows">

                                            </tbody>
                                        </table>
                                    </center>
                                </div>
                                <div class="tab-pane fade" id="nav-productos" role="tabpanel"
                                    aria-labelledby="nav-productos-tab">
                                    <center>
                                        <table class="table" style="width: 80%">
                                            <thead>
                                                <tr>
                                                    <th>Clave del Producto</th>
                                                    <th>Descrpcion</th>
                                                </tr>
                                            </thead>
                                            <tbody id="productosrows">

                                            </tbody>
                                        </table>
                                    </center>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        var color = "";

        function showObjetivos(sector) {
            $.ajax({
                type: 'GET',
                url: '{{ route('getobjetivossector') }}',
                data: {
                    idSector: sector
                },
                dataType: 'json',
                beforeSend: function() {
                    block(true);
                }
            }).done(function(response) {
                block(false);
                cuerpo = "";
                if (response.success == "ok") {
                    ban = false;
                    for (x = 0; x < response.objetivos.length; x++) {
                        cuerpo += "<tr style='background-color:" + (ban ? '#F3F3F3' : 'white') + "' id='objetivo"+response.objetivos[x].idObjetivo+"' class='objetivo'>" +
                            "<td>" +
                            response.objetivos[x].claveObjetivo + "</td>" +
                            "<td>" +
                            response.objetivos[x].objetivo + "</td>" +
                            "<td style='text-align:center'>" +
                            "<button onclick='showEstrategias(" + response.objetivos[x].idObjetivo +
                            ")' class='btn btn-primary'><i class='fas fa-info'></i></button>"
                        "</td>" +
                        "</tr>";
                        ban = !ban;
                    }
                    $("#objetivosrows").html(cuerpo);
                    $("#nav-objetivos-tab").click();
                    cuerpo="";
                    $("#estrategiasrows").html(cuerpo);
                    $("#productosrows").html(cuerpo);
                }

            }).fail(function(data) {
                block(false);
            })
            $("#sectoresdescripcion").html($("#s" + sector).attr("descripcion"));
            $("#sectorimg").html($("#s" + sector).html());
            $("#modal_objetivos").modal("show");
        }



        function showEstrategias(idObjetivo) {
            $.ajax({
                type: 'GET',
                url: '{{ route('getestrategiassector') }}',
                data: {
                    idObjetivoSector: idObjetivo
                },
                dataType: 'json',
                beforeSend: function() {
                    block(true);
                }
            }).done(function(response) {
                $(".objetivo").removeClass('selected');
                $("#objetivo"+idObjetivo).addClass('selected');
                block(false);
                cuerpo = "";
                if (response.success == "ok") {
                    ban = false;
                    for (x = 0; x < response.estrategias.length; x++) {
                        cuerpo += "<tr style='background-color:" + (ban ? '#F3F3F3' : 'white') + "' id='estrategia"+response.estrategias[x].idEstrategia+"' class='estrategia'>" +
                            "<td>" +
                            response.estrategias[x].claveEstrategia + "</td>" +
                            "<td>" +
                            response.estrategias[x].estrategia + "</td>" +
                            "<td style='text-align:center'>" +
                            "<button onclick='showProductos(" + response.estrategias[x].idEstrategia +
                            ")' class='btn btn-primary'><i class='fas fa-info'></i></button>"
                        "</td>" +
                        "</tr>";
                        ban = !ban;
                    }
                    $("#estrategiasrows").html(cuerpo);
                    $("#productosrows").html("");
                    $("#nav-estrategias-tab").click();
                }
            }).fail(function(data) {
                block(false);
            })
        }

        function showProductos(idEstrategia) {
            $.ajax({
                type: 'GET',
                url: '{{ route('getproductossector') }}',
                data: {
                    idEstrategiaSector: idEstrategia
                },
                dataType: 'json',
                beforeSend: function() {
                    block(true);
                }
            }).done(function(response) {
                $(".estrategia").removeClass('selected');
                $("#estrategia"+idEstrategia).addClass('selected');
                block(false);
                cuerpo = "";
                if (response.success == "ok") {
                    ban = false;
                    for (x = 0; x < response.productos.length; x++) {
                        cuerpo += "<tr style='background-color:" + (ban ? '#F3F3F3' : 'white') + "'>" +
                            "<td>" +
                            response.productos[x].claveProducto + "</td>" +
                            "<td>" +
                            response.productos[x].producto + "</td>" +
                        "</tr>";
                        ban = !ban;
                    }
                    $("#productosrows").html(cuerpo);
                    $("#nav-productos-tab").click();
                }
            }).fail(function(data) {
                block(false);
            })
        }
    </script>
@endsection
