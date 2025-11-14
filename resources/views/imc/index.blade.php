<x-layout>
    @vite(['resources/css/styleimc.css', 'resources/js/app.js'])
    <h2 class= "titulo"> Calculadora de IMC</h2>
 
    <form method="post">
        <label>Nome:</label><br>
        <input type="text" name="nome" required><br><br>
        <form method='post' action="{{route('imc.store')}}">
            @csrf
 
        <label>Peso (kg):</label><br>
        <input type="number" name="peso" step="0.1" required><br><br>
 
        <label>Altura (m):</label><br>
        <input type="number" name="altura" step="0.01" required><br><br>
 
        <input type="submit" name="calcular" value="Calcular IMC">
    </form>

    <label id="result">RESULTADO:</label><br>
    <label id="result"><p>IMC: {{$resultado['imc']}}</label><br>
    <label id="result">Faixa: {{$resultado['faixa']}}</label><br>

</x-layout>
