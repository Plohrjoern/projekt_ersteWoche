<x-layout>
    <table>
        <tr>
            <th>Titel</th>
            <th>Beschreibung</th>
        </tr>
    @foreach ($kurse as $kurs)
        <tr>
    <td>{{ $kurs->kurs }}</td>
    <td>{{ $kurs->bezeichnung }}</td>
    </tr>

    @endforeach

    </table>
</x-layout>
