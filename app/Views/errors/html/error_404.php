<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page introuvable - MathKids</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Fredoka One', cursive;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }
        .error-container { text-align: center; }
        .error-code { font-size: 8rem; line-height: 1; opacity: 0.9; }
        .error-message { font-size: 1.5rem; margin-bottom: 2rem; }
        .btn-home {
            background: #F5A623;
            border: none;
            color: #fff;
            padding: 12px 30px;
            border-radius: 25px;
            font-family: 'Fredoka One', cursive;
            font-size: 1.1rem;
            text-decoration: none;
            display: inline-block;
        }
        .btn-home:hover { background: #e09510; color: #fff; transform: scale(1.05); }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-code">404</div>
        <div class="error-message">Oups ! Cette page n'existe pas.</div>
        <p class="mb-4">On dirait que tu t'es perdu... Pas de panique !</p>
        <?php if (ENVIRONMENT !== 'production') : ?>
            <p class="mb-4" style="font-family: sans-serif; font-size: 0.9rem; opacity: 0.8;">
                <?= nl2br(esc($message)) ?>
            </p>
        <?php endif; ?>
        <a href="/" class="btn-home">Retour a l'accueil</a>
    </div>
</body>
</html>
