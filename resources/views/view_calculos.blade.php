@extends('layout.site')

@section('content')
    <section class="panel">
        <h2>Resultado do cálculo</h2>

        <div class="result-row">
            <span>Peso líquido:</span>
            <strong>{{ number_format($pesoLiquido, 2, ',', '.') }} toneladas</strong>
        </div>

        <div class="result-row">
            <span>Total líquido:</span>
            <strong>R$ {{ number_format($totalLiquido, 2, ',', '.') }}</strong>
        </div>

        <a href="/tonelagem" class="button-secondary">Voltar</a>
    </section>
@endsection
