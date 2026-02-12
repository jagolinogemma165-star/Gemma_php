<?php
require_once "config.php";

$err = "";
$ok = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = $_POST["role"] ?? "encoder";

    if ($username === "" || $password === "") {
        $err = "Username and password are required.";
    } elseif (!in_array($role, ["admin", "encoder"], true)) {
        $err = "Invalid role selected.";
    } else {
        // check if username exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :u LIMIT 1");
        $stmt->execute([":u" => $username]);
        if ($stmt->fetch()) {
            $err = "Username already exists. Choose another.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password, role, date_access) VALUES (:u, :p, :r, NULL)");
            $stmt->execute([
                ":u" => $username,
                ":p" => $hash,
                ":r" => $role
            ]);
            $ok = "Registration successful! You can now log in.";
        }
    }
}
?>

<div class="box">
  <h2>Register</h2>

  <?php if ($err): ?>
    <div class="msg error"><?= htmlspecialchars($err) ?></div>
  <?php endif; ?>

  <?php if ($ok): ?>
    <div class="msg success"><?= htmlspecialchars($ok) ?></div>
  <?php endif; ?>

  <form method="post">
    <label>Username</label>
    <input type="text" name="username" maxlength="50" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <label>Role</label>
    <select name="role" required>
      <option value="encoder">encoder</option>
      <option value="admin">admin</option>
    </select>

    <button type="submit">Register</button>
  </form>

  <p>Already have an account? <a href="index.php">Go to Login</a></p>
</div>
