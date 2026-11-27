<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'Admin Login | Indu Printers') ?></title>
  <base href="<?= htmlspecialchars(BASE_URL) ?>/">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
    }

    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
      background:
        radial-gradient(circle at 20% 20%, rgba(0, 207, 255, 0.14), transparent 45%),
        radial-gradient(circle at 80% 80%, rgba(255, 0, 170, 0.14), transparent 45%),
        #0F172A;
      color: #F8FAFC;
    }

    .login-card {
      width: 100%;
      max-width: 430px;
      background: #111C33;
      border-radius: 24px;
      padding: 40px 36px;
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 25px 60px rgba(0, 0, 0, 0.45);
      position: relative;
      overflow: hidden;
    }

    .login-card::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 4px;
      background: linear-gradient(90deg, #00CFFF, #FF00AA, #FFD500);
    }

    .login-logo {
      height: 68px;
      width: auto;
      display: block;
      margin: 0 auto 14px;
      object-fit: contain;
    }

    .login-subtitle {
      text-align: center;
      font-size: 0.86rem;
      color: #94A3B8;
      margin-bottom: 28px;
    }

    .login-field {
      margin-bottom: 18px;
    }

    .login-field label {
      display: block;
      font-size: 0.84rem;
      font-weight: 600;
      color: #CBD5E1;
      margin-bottom: 8px;
    }

    .input-wrap {
      position: relative;
    }

    .login-input {
      width: 100%;
      padding: 13px 16px;
      background: rgba(15, 23, 42, 0.9);
      border: 1.5px solid rgba(255, 255, 255, 0.14);
      border-radius: 12px;
      color: #FFFFFF;
      font-size: 0.94rem;
      outline: none;
      transition: all 0.2s;
    }

    .login-input:focus {
      border-color: #00CFFF;
      box-shadow: 0 0 0 3px rgba(0, 207, 255, 0.16);
    }

    .toggle-pwd {
      position: absolute;
      right: 14px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: #94A3B8;
      cursor: pointer;
      font-size: 0.95rem;
    }

    .login-btn {
      width: 100%;
      padding: 14px;
      margin-top: 6px;
      border: none;
      border-radius: 12px;
      font-size: 0.98rem;
      font-weight: 700;
      color: #0F172A;
      background: linear-gradient(90deg, #00CFFF, #FFD500);
      cursor: pointer;
      transition: transform 0.2s, box-shadow 0.2s;
      box-shadow: 0 10px 25px rgba(0, 207, 255, 0.25);
    }

    .login-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 14px 30px rgba(0, 207, 255, 0.35);
    }

    .login-alert {
      background: rgba(239, 68, 68, 0.14);
      border: 1px solid rgba(239, 68, 68, 0.5);
      color: #FCA5A5;
      padding: 11px 14px;
      border-radius: 10px;
      font-size: 0.85rem;
      margin-bottom: 20px;
    }

    .back-link {
      display: block;
      text-align: center;
      margin-top: 22px;
      color: #94A3B8;
      text-decoration: none;
      font-size: 0.84rem;
      transition: color 0.2s;
    }

    .back-link:hover {
      color: #00CFFF;
    }
  </style>
</head>
<body>
  <div class="login-card">
    <img src="assets/logo.png" alt="Indu Printers Logo" class="login-logo">
    <p class="login-subtitle">Sign in to manage customer print enquiries &amp; orders</p>

    <?php if (!empty($error)): ?>
      <div class="login-alert">
        <i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="index.php?url=admin/login">
      <div class="login-field">
        <label for="username">Username or Email</label>
        <input
          type="text"
          id="username"
          name="username"
          class="login-input"
          placeholder="Enter username or email"
          required
          autofocus
        >
      </div>

      <div class="login-field">
        <label for="password">Password</label>
        <div class="input-wrap">
          <input
            type="password"
            id="password"
            name="password"
            class="login-input"
            placeholder="Enter password"
            required
          >
          <button type="button" class="toggle-pwd" onclick="togglePassword()" aria-label="Show Password">
            <i class="fa-regular fa-eye" id="pwdEye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="login-btn">
        Sign In to Dashboard <i class="fa-solid fa-arrow-right"></i>
      </button>
    </form>

    <a href="index.php?url=home" class="back-link">
      <i class="fa-solid fa-arrow-left"></i> Back to Indu Printers Website
    </a>
  </div>

  <script>
    function togglePassword() {
      const input = document.getElementById('password');
      const eye = document.getElementById('pwdEye');
      if (input.type === 'password') {
        input.type = 'text';
        eye.classList.replace('fa-eye', 'fa-eye-slash');
      } else {
        input.type = 'password';
        eye.classList.replace('fa-eye-slash', 'fa-eye');
      }
    }
  </script>
</body>
</html>
