@extends('layout.site')

@section('content')
    <section class="panel">
        <h2>Calcular tonelagem</h2>

        <form method="POST" action="/calc_tonelagem" class="form-stack">
            @csrf
            <label>
                Peso bruto (toneladas)
                <input type="number" name="pesoBruto" step="0.01" min="0" value="{{ old('pesoBruto', '') }}" required>
            </label>

            <label>
                Tara (toneladas) — peso do caminhão vazio
                <input type="number" name="tara" step="0.01" min="0" value="{{ old('tara', '') }}" required>
            </label>

            <label>
                Valor por tonelada
                <input type="number" name="valorTonelada" step="0.01" min="0" value="{{ old('valorTonelada', '') }}" required>
            </label>

            <button type="submit">Calcular</button>
        </form>

        @if ($errors->any())
            <div class="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </section>
@endsection
