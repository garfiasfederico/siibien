<style>
    th{
        background-color: #{{$color}};
        padding:5px;
        color:white;
    }
    td{
        padding:5px;
    }

</style>
<center>
    <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 16px;">
        <img
            src="{{ asset('images/ODS/' . $imagenOds) }}"
            alt="{{ $odsdesc }}"
            style="width: 80px; height: 80px; object-fit: contain; flex-shrink: 0;"
        />
        <h2 style="color: #{{ $color }}; margin: 0;">{{ $odsdesc }}</h2>
    </div>
    <table style="width: 80%" border="1">
        <tr>
            <th>Clave:</th>
            <td>{{ $ods->clave }}</td>
        </tr>
        <tr>
            <th>Descripcion:</th>
            <td>{{ $ods->descripcion }}</td>
        </tr>
        <tr>
            <th>Metas</th>
            <td>
                <table style="width: 100%">
                    <thead>
                        <tr style="text-align: center">
                            <th>Clave</th>
                            <th>Descripcion</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($metas as $meta)
                            <tr>
                                <td>
                                    {{ $meta->clave }}
                                </td>
                                <td>
                                    {{ $meta->descripcion }}
                                </td>
                            </tr>
                    </tbody>
                    @endforeach
                </table>
            </td>
        </tr>
    </table>
</center>
