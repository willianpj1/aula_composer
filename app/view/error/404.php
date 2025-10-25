<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Erro 404 - Starship fora de órbita</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@600&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: radial-gradient(circle at bottom, #02010a 0%, #000000 90%);
      color: #ffffff;
      font-family: 'Orbitron', sans-serif;
      height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      overflow: hidden;
    }

    .stars {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image: radial-gradient(white 1px, transparent 1px);
      background-size: 3px 3px;
      animation: twinkle 4s infinite alternate;
      z-index: -1;
      opacity: 0.6;
    }

    @keyframes twinkle {
      from { opacity: 0.7; }
      to { opacity: 0.3; }
    }

    .error {
      font-size: 10rem;
      text-shadow: 0 0 20px #00e0ff, 0 0 60px #00e0ff;
      color: #00e0ff;
      transition: transform 0.3s ease, text-shadow 0.3s ease;
      cursor: pointer;
    }

    /* Efeito ao passar o mouse */
    .error:hover {
      transform: scale(1.1) rotate(-3deg);
      text-shadow: 0 0 30px #00e0ff, 0 0 80px #00e0ff, 0 0 120px #00ffff;
      animation: shake 0.3s ease-in-out infinite alternate;
    }

    @keyframes shake {
      0% { transform: scale(1.1) rotate(-3deg) translateY(0px); }
      50% { transform: scale(1.1) rotate(3deg) translateY(-4px); }
      100% { transform: scale(1.1) rotate(-3deg) translateY(0px); }
    }

    .message {
      font-size: 1.5rem;
      margin-top: 10px;
      color: #aaa;
      text-align: center;
      max-width: 600px;
    }

    .link {
      margin-top: 30px;
    }

    a {
      color: #00e0ff;
      text-decoration: none;
      border: 2px solid #00e0ff;
      padding: 12px 30px;
      border-radius: 8px;
      transition: 0.3s;
      font-size: 1.1rem;
    }

    a:hover {
      background: #00e0ff;
      color: #000;
      box-shadow: 0 0 20px #00e0ff;
    }

    .starship {
      position: absolute;
      bottom: 8%;
      width: 120px;
      transition: transform 1s ease;
    }

    /* A nave decola quando passa o mouse no 404 */
    .error:hover + .starship {
      transform: translateY(-300px) rotate(10deg);
    }

    .error:hover + .starship::after {
      content: '';
      position: absolute;
      bottom: -20px;
      left: 50%;
      width: 8px;
      height: 60px;
      background: linear-gradient(to bottom, rgba(0, 224, 255, 0.8), transparent);
      transform: translateX(-50%);
      border-radius: 4px;
      filter: blur(2px);
    }
  </style>
</head>
<body>
  <div class="stars"></div>

  <div class="error">404</div>

  <img class="starship" 
       src="https://raw.githubusercontent.com/encharm/Font-Awesome-SVG-PNG/master/black/png/256/rocket.png" 
       alt="Starship">

  <div class="message">
    Ops! O 11º voo da Starship perdeu o rumo e entrou em outra dimensão.<br>
    A página que você procura não foi encontrada.
  </div>

  <div class="link">
    <a href="/">Voltar à Base</a>
  </div>
</body>
</html>
