<x-layout>
    <div class="thanks-box">
    <h1>Vielen Dank für Ihre Anmeldung!</h1>

    <p><strong>Name:</strong> {{ session('name') }}</p>
    <p><strong>E-Mail:</strong>{{ session('email') }}</p>
    <p><strong>Kurs:</strong> {{ session('kurs') }}</p>
    <p><strong>Teilnahmeart:</strong> {{ session('teilnahmeart') }}</p>
    </div>
</x-layout>
