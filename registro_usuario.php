<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Librería Primavera — Crear Cuenta</title>
  <link rel="stylesheet" href="registro_usuario.css" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=DM+Sans:wght@300;400&display=swap" rel="stylesheet" />
</head>
<body>

  <div class="wrap">

    <div class="left">
      <div class="petals">
        <div class="petal" style="width:140px;height:140px;background:#f9a8c0;top:-30px;right:20px;transform:rotate(20deg);"></div>
        <div class="petal" style="width:90px;height:90px;background:#a8d5a2;top:70px;right:5px;transform:rotate(60deg);"></div>
        <div class="petal" style="width:65px;height:65px;background:#f9c8d4;bottom:90px;right:55px;transform:rotate(-30deg);"></div>
        <div class="petal" style="width:110px;height:110px;background:#c5e8c0;bottom:10px;right:-10px;transform:rotate(45deg);"></div>
        <div class="petal" style="width:45px;height:45px;background:#f9a8c0;top:200px;right:90px;transform:rotate(10deg);"></div>
      </div>

      <div class="logo">
        <svg width="40" height="40" viewBox="0 0 36 36" fill="none">
          <circle cx="18" cy="18" r="5" fill="#d4607a" opacity="0.9"/>
          <ellipse cx="18" cy="9" rx="4" ry="7" fill="#f9a8c0" opacity="0.8" transform="rotate(0 18 18)"/>
          <ellipse cx="18" cy="9" rx="4" ry="7" fill="#f9c8d4" opacity="0.7" transform="rotate(60 18 18)"/>
          <ellipse cx="18" cy="9" rx="4" ry="7" fill="#f9a8c0" opacity="0.8" transform="rotate(120 18 18)"/>
          <ellipse cx="18" cy="9" rx="4" ry="7" fill="#f9c8d4" opacity="0.7" transform="rotate(180 18 18)"/>
          <ellipse cx="18" cy="9" rx="4" ry="7" fill="#f9a8c0" opacity="0.8" transform="rotate(240 18 18)"/>
          <ellipse cx="18" cy="9" rx="4" ry="7" fill="#f9c8d4" opacity="0.7" transform="rotate(300 18 18)"/>
        </svg>
        <div class="logo-text">Librería<br>Primavera</div>
      </div>

      <h1 class="heading">Hola,<br><em>bienvenido</em></h1>
      <p class="sub">Descubre libros que florecen en cada página.</p>

      <div class="quote">
        <p>"Los libros son espejos: solo ves en ellos lo que ya llevas dentro."</p>
        <span>— Carlos Ruiz Zafón</span>
      </div>
    </div>

    <div class="right">
      <p class="form-title">Crear cuenta</p>
      <p class="form-sub">Únete a nuestra comunidad de lectores</p>

      <form action="registro.php" method="POST">

        <div class="fg">
          <label class="fl" for="nombre">Nombre completo</label>
          <input class="fi" id="nombre" type="text" name="nombre" placeholder="Tu nombre" required />
        </div>

        <div class="fg">
          <label class="fl" for="email">Correo electrónico</label>
          <input class="fi" id="email" type="email" name="email" placeholder="tu@correo.com" required />
        </div>

        <div class="fg">
          <label class="fl" for="password">Contraseña</label>
          <input class="fi" id="password" type="password" name="password" placeholder="••••••••" required />
        </div>

        <div class="fg">
          <label class="fl" for="confirmar_password">Confirmar contraseña</label>
          <input class="fi" id="confirmar_password" type="password" name="confirmar_password" placeholder="••••••••" required />
        </div>

        <div class="terms">
          <input type="checkbox" id="terminos" name="terminos" required />
          <label for="terminos">Acepto los <a href="#">Términos y Condiciones</a> y la <a href="#">Política de Privacidad</a></label>
        </div>

        <button class="btn-reg" type="submit">Crear cuenta</button>

      </form>

      <div class="div">
        <div class="div-line"></div>
        <span class="div-txt">o</span>
        <div class="div-line"></div>
      </div>

      <button class="btn-login" type="button" onclick="location.href='login.php'">Ya tengo una cuenta</button>
    </div>

  </div>

</body>
</html>