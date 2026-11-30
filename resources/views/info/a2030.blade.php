@extends('layouts.administrador')

@section('encabezado')
    <!--Heading-->
    <h1 class="h3 font-weight-bold" style="color: #111111; font-size: 1.1rem; font-weight: 800 !important; margin-bottom: 2px; line-height: 1.2;">
    AGENDA 2030
</h1>
@endsection

@section('content')
    <style>
        .opcion {
            cursor: pointer;
            border-bottom: solid 5px white;
        }

        .opcion:hover {
            border-bottom: solid 5px gray;
        }
        .sombra {
            transition: all .3s ease;
    box-shadow: 0 6px 12px rgb(0, 0, 0);
    }

    .sombra:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgb(0, 0, 0);
    }
    .tabla-planes {
            width: 100%;
            table-layout:fixed;
            margin: 0 auto;
            border-collapse: separate;
            border-spacing: 30px;
        }
        .tabla-scroll-wrapper {
            width: 100%;
            overflow-x: auto; /* Activa el scroll horizontal solo cuando no cabe */
            overflow-y: visible;
            padding-bottom: 10px; /* Espacio para que la barra de scroll no tape la sombra inferior */
            -webkit-overflow-scrolling: touch;
        }

        .tabla-ods {
            width: max-content; /* Mantiene el ancho natural de las columnas sin aplastarlas */
            min-width: 100%;
            border-collapse: separate;
            border-spacing: 40px;
        }

        .tabla-ods td {
            padding: 0;
            border: none;
            background: transparent;
            white-space: nowrap;
        }

        .estrategico {
            width: 150px; /* Tamaño cómodo para que no se vean apretados */
            height: 150px;
            object-fit: contain;
            display: block;
            box-shadow: 0 5px 12px rgba(0, 0, 0, 0.16);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .estrategico:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.22);
        }
    </style>
    <div class="col-lg-12 mb-4">
        <div class="bg-white w-100 border-0 shadow-none">
            <div class="card shadow mb-3 border-0" style="border-radius: 26px; overflow: hidden;">
                <div class="sombra-imagen card-header border-o py-3 px-4" style="background-color: #681b2e; border-radius: 25px;">
                    <h6 class="m-0 font-weight-bold text-light">OBJETIVO DE DESARROLLO SOSTENIBLE</h6>
                </div>
            </div>
            <div class="bg-white w-100 border-0 shadow-none">
                <div class="p-2 p-md-3">
                    <div class="tabla-scroll-wrapper">
                        <p style="width: 98%; text-align: justify; color: #000000; font-size: 1.1rem; font-weight: 500 !important; margin-bottom: 2px; line-height: 1.4;">                            Los Objetivos de desarrollo sostenible son el plan maestro para conseguir un futuro sostenible para
                            todos. Se interrelacionan entre sí e incorporan los desafíos globales a los que nos enfrentamos día
                            a día, como la pobreza, la desigualdad, el clima, la degradación ambiental, la prosperidad, la paz y
                            la justicia. Para no dejar a nadie atrás, es importante que logremos cumplir con cada uno de estos
                            objetivos para 2030. Si quieres saber más sobre algún tema o objetivo en especial, pincha sobre el
                            objetivo que te interese.
                        </p>
                        <table class="tabla-ods tabla-planes" style="color: #6f6f6f; text-align: center; font-size: 1.3em;">
                            <tr>
                                <td>
                                    <img class="opcion sombra" src="{{ asset('resources/images/ODS/ODS_01.png') }}" onclick="showInfo(1)"
                                        data-toggle="modal" data-target="#modalInfo" />
                                </td>
                                <td>
                                    <img class="opcion sombra" src="{{ asset('resources/images/ODS/ODS_02.png') }}"
                                        onclick="showInfo(2)" data-toggle="modal" data-target="#modalInfo" />
                                </td>
                                <td>
                                    <img class="opcion sombra" src="{{ asset('resources/images/ODS/ODS_03.png') }}"
                                        onclick="showInfo(3)" data-toggle="modal" data-target="#modalInfo" />
                                </td>
                                <td>
                                    <img class="opcion sombra" src="{{ asset('resources/images/ODS/ODS_04.png') }}"
                                        onclick="showInfo(4)" data-toggle="modal" data-target="#modalInfo" />
                                </td>
                                <td>
                                    <img class="opcion sombra" src="{{ asset('resources/images/ODS/ODS_05.png') }}"
                                        onclick="showInfo(5)" data-toggle="modal" data-target="#modalInfo" />
                                </td>
                                
                            </tr>
                            <tr>
                                <td>
                                    <img class="opcion sombra" src="{{ asset('resources/images/ODS/ODS_06.png') }}"
                                        onclick="showInfo(6)" data-toggle="modal" data-target="#modalInfo" />
                                </td>
                                <td>
                                    <img class="opcion sombra" src="{{ asset('resources/images/ODS/ODS_07.png') }}"
                                        onclick="showInfo(7)" data-toggle="modal" data-target="#modalInfo" />
                                </td>
                                <td>
                                    <img class="opcion sombra" src="{{ asset('resources/images/ODS/ODS_08.png') }}"
                                        onclick="showInfo(8)" data-toggle="modal" data-target="#modalInfo" />
                                </td>
                                <td>
                                    <img class="opcion sombra" src="{{ asset('resources/images/ODS/ODS_09.png') }}"
                                        onclick="showInfo(9)" data-toggle="modal" data-target="#modalInfo" />
                                </td>
                                <td>
                                    <img class="opcion sombra" src="{{ asset('resources/images/ODS/ODS_10.png') }}"
                                        onclick="showInfo(10)" data-toggle="modal" data-target="#modalInfo" />
                                </td>
                                
                            </tr>
                            <tr>
                                <td>
                                    <img class="opcion sombra" src="{{ asset('resources/images/ODS/ODS_11.png') }}"
                                        onclick="showInfo(11)" data-toggle="modal" data-target="#modalInfo" />
                                </td>
                                <td>
                                    <img class="opcion sombra" src="{{ asset('resources/images/ODS/ODS_12.png') }}"
                                        onclick="showInfo(12)" data-toggle="modal" data-target="#modalInfo" />
                                </td>
                                <td>
                                    <img class="opcion sombra" src="{{ asset('resources/images/ODS/ODS_13.png') }}"
                                        onclick="showInfo(13)" data-toggle="modal" data-target="#modalInfo" />
                                </td>
                                <td>
                                    <img class="opcion sombra" src="{{ asset('resources/images/ODS/ODS_14.png') }}"
                                        onclick="showInfo(14)" data-toggle="modal" data-target="#modalInfo" />
                                </td>
                                <td>
                                    <img class="opcion sombra" src="{{ asset('resources/images/ODS/ODS_15.png') }}"
                                        onclick="showInfo(15)" data-toggle="modal" data-target="#modalInfo" />
                                </td>
                            <tr>
                                <td>
                                    <img class="opcion sombra" src="{{ asset('resources/images/ODS/ODS_16.png') }}"
                                        onclick="showInfo(16)" data-toggle="modal" data-target="#modalInfo" />
                                </td>
                                <td>
                                    <img class="opcion sombra"src="{{ asset('resources/images/ODS/ODS_17.png') }}"
                                        onclick="showInfo(17)" data-toggle="modal" data-target="#modalInfo" />
                                </td>
                            </tr>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal_info" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #681b2e; color:white">
                    <h5 class="modal-title">Información del Objetivo de Desarrollo Sostenible</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:white">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding:25px;" id="modal-body-ods">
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
        function showInfo(ods) {
            $.ajax({
                type: 'GET',
                url: '{{route("info.infoods")}}',
                data: {ods_id:ods},
                //dataType: 'json',
                beforeSend: function() {
                    block(true);
                }
            }).done(function(response) {
                block(false);
                $("#modal-body-ods").html(response);
               
            }).fail(function(data) {
                block(false);
            })
            $("#modal_info").modal("show");
        }
    </script>
@endsection
