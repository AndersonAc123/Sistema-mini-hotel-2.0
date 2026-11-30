<?php // Essa parte monta o cabeçalho comum das telas: título, Tailwind local, tema de cores e fontes ?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($tituloPagina ?? 'Hostel') ?> · Hostel</title>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect x='1' y='4' width='30' height='24' rx='6' fill='%231d3f8f'/%3E%3Crect x='4' y='7' width='24' height='18' rx='4' fill='none' stroke='white' stroke-width='1.6'/%3E%3Ctext x='16' y='21.5' font-family='Arial' font-weight='700' font-size='13' fill='white' text-anchor='middle'%3EH%3C/text%3E%3C/svg%3E">
<script src="tailwind.js"></script>
<script>
    // Paleta da placa esmaltada: a escala "violet" antiga passa a ser o azul-cobalto
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    violet: {
                        50: '#eef3fc', 100: '#dbe5f8', 200: '#b9cbf0', 300: '#8aa8e3', 400: '#5a80d1',
                        500: '#3561bd', 600: '#23489f', 700: '#1d3f8f', 800: '#193570', 900: '#142a57', 950: '#0d1b38'
                    },
                    cobalto: '#1d3f8f',
                    gelo: '#eef0f4'
                },
                fontFamily: {
                    sans: ['Barlow', 'system-ui', 'sans-serif'],
                    placa: ['"Barlow Condensed"', 'Barlow', 'sans-serif']
                }
            }
        }
    };
</script>
<link rel="stylesheet" href="estilo.css?v=3">
