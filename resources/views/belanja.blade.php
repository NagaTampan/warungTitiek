<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>Daftar Belanja - Warung Pintar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #fdfdfe;
            color: #0f172a;
            margin: 0;
            -webkit-tap-highlight-color: transparent;
        }
        .font-display {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
    @livewireStyles
</head>
<body class="antialiased pb-32">
    
    <livewire:belanja-manager />

    @livewireScripts
</body>
</html>