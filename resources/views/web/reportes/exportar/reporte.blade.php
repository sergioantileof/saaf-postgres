<table>
    <thead>
    <tr>
        @foreach($campos as $campo)
            <th>{{ucwords($campo)}}</th>
        @endforeach
    </tr>
    </thead>
    <tbody>
    @foreach($datos as $dato)
        <tr>
            @foreach($campos as $campo)
            <td>{{ $dato->$campo }}</td>
            @endforeach
        </tr>
    @endforeach
    </tbody>
</table>