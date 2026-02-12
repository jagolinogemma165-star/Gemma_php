<?php
require_once "config.php";

$err = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {
        $err = "Username and password are required.";
    } else {
        $stmt = $pdo->prepare("SELECT id, username, password, role FROM users WHERE username = :u LIMIT 1");
        $stmt->execute([":u" => $username]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user["password"])) {
            $err = "Invalid username or password.";
        } else {
            // update date_access to today
            $stmt = $pdo->prepare("UPDATE users SET date_access = CURDATE() WHERE id = :id");
            $stmt->execute([":id" => $user["id"]]);

            // store session (don’t store password)
            $_SESSION["user"] = [
                "id" => $user["id"],
                "username" => $user["username"],
                "role" => $user["role"]
            ];

            header("Location: dashboard.php");
            exit;
        }
    }
}
?>

<div class="box">
  <h2>Login</h2>

  <?php if ($err): ?>
    <div class="msg error"><?= htmlspecialchars($err) ?></div>
  <?php endif; ?>

  <form method="post">
    <label>Username</label>
    <input type="text" name="username" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit">Login</button>
  </form>

  <p>No account yet? <a href="register.php">Register here</a></p>
</div>
