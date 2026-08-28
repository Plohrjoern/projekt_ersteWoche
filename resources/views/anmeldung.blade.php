<x-layout>

    <form method="POST" action="/anmeldung">
        @csrf

        @if($errors->any())
            <strong>Folgende Fehler sind aufgetreten:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{$error}}</li>

                @endforeach
            </ul>
        @endif


        <label>Name</label>
        <input type="text" name="name" id="name" value="{{ old('name') }}">


        <label>E-Mail</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}">


        <label>Kurs</label>
        <select name="kurs">
            <option value="">Bitte wählen Sie einen Kurs aus</option>
            @foreach($kurse as $kurs)
                <option value="{{ $kurs->kurs }}" {{ old('kurs') == $kurs->kurs ? 'selected' : '' }}>
                {{ $kurs->kurs }}
            </option>
            @endforeach
        </select>


        <p>Wie möchten Sie teilnehmen?</p>
        <input type="radio" name="teilnahmeart" id="ort" value="vor_ort" {{ old('teilnahmeart') == 'vor_ort' ? 'checked' : '' }}>
        <label for="ort">Vor Ort</label>

        <input type="radio" name="teilnahmeart" id="online" value="online" {{ old('teilnahmeart') == 'online' ? 'checked' : '' }}>
        <label for="online">Online</label>


        <p>Ich habe die Datenschutzerklärung gelesen und stimme ihr zu.</p>
        <input type="checkbox" id="datenschutz" name="datenschutz" value="1" {{ old('datenschutz') ? 'checked' : '' }}>
        <label for="datenschutz">Zustimmung</label>



        <button type="submit">Absenden</button>

    </form>

</x-layout>
