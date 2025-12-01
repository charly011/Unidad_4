<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        <!--CDN para graficar
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->

        <!-- Styles -->
        <style>
           body{
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #f4f4f4;
           }
           .mostrargrafico{
            display: grid;
            grid-template-columns: repeat(2, 300px);
            grid-gap: 25px;
           }
           canvas{
            width: 300px;
            height: 300px;
            background: white;
            border-radius: 10px;
            padding: 5px;
            box-shadow: 0 0 8px rgba(0, 0, 0, 2);
           }

        </style>

    </head>
    <body>

        <div class="mostrargrafico">
            <canvas id="grafico"></canvas>
            <canvas id="grafico1"></canvas>
            <canvas id="grafico2"></canvas>
            <canvas id="grafico3"></canvas>
        </div>

        <script src="{{asset('js/chart.min.js')}}"></script>


        <script>
            let datos = @json($datos ?? []);
            let etiquetas = datos.map((_, i) => "Valor " + (i + 1));
            // grafico 1
            new Chart(document.getElementById('grafico'),{
                type: 'bar',
                data: {
                    labels: etiquetas,
                    datasets: [{
                        label: 'Temperatura (°C)',
                        data: datos,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive:false
                }
            });
             // grafico 2
           new Chart(document.getElementById('grafico1'), {
                type: 'pie',
                data: {
                   // labels: etiquetas,
                 datasets:[{
                    label: 'pastel',
                    data :datos
                        }]
                },
                options: {
                   responsive:false
                }
            });
             // grafico 1
          new Chart( document.getElementById('grafico2'),{
                type: 'doughnut',
                data: {
                    //labels: etiquetas,
                        datasets:[{
                            label:'Dona',
                            data:datos
                    }]
                },
                options: {
                    responsive:false
                }
            });
             // grafico 1
           new Chart( document.getElementById('grafico3'), {
                type: 'line',
                data: {
                    labels: etiquetas,
                    datasets: [{
                        label: 'Humedad',
                        data: datos,
                        borderWidth:2
                    }]
                },
                options: {
                    responsive:false
                }
            });

            async function actualizarDatos() {
                try {
                    const response = await fetch('/api/sensores', { cache: "no-store" });
                    const nuevosDatos = await response.json();

                    chartTemp.data.labels = nuevosDatos.map((_, i) => "Valor " + (i + 1));
                    chartTemp.data.datasets[0].data = nuevosDatos;

                    chartTemp.update();
                } catch (error) {
                    console.error("ERROR FETCH:", error);
                }
            }

            setInterval(actualizarDatos, 1000);
            
            </script>




    </body>
</html>

