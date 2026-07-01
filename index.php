<?php
// index.php tanpa Leaderboard & Statistik
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Real-Time Quiz Arena</title>

<style>
*{box-sizing:border-box}

body{
  margin:0;
  min-height:100vh;
  font-family:Arial,sans-serif;
  background:
    radial-gradient(circle at top left,rgba(34,211,238,.22),transparent 35%),
    radial-gradient(circle at bottom right,rgba(37,99,235,.25),transparent 35%),
    #0f172a;
  color:#f8fafc;
  display:flex;
  justify-content:center;
  align-items:center;
  padding:25px
}

.container{
  width:760px;
  background:rgba(30,41,59,.9);
  border:1px solid rgba(148,163,184,.25);
  padding:34px;
  border-radius:22px;
  box-shadow:
    0 25px 60px rgba(0,0,0,.45),
    0 0 35px rgba(34,211,238,.12);
  backdrop-filter:blur(10px)
}

.header{
  text-align:center;
  margin-bottom:25px
}

.badge{
  display:inline-block;
  padding:7px 14px;
  border-radius:999px;
  background:rgba(34,211,238,.12);
  color:#22d3ee;
  border:1px solid rgba(34,211,238,.35);
  font-size:12px;
  font-weight:bold;
  letter-spacing:1px;
  margin-bottom:16px
}

h1{
  margin:0;
  font-size:34px;
  line-height:1.1
}

h1 span{
  color:#22d3ee
}

.subtitle{
  color:#cbd5e1;
  margin:15px 0 0;
  line-height:1.6;
  font-size:14px
}

.login-grid{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:18px
}

.form-box{
  background:rgba(15,23,42,.72);
  border:1px solid rgba(148,163,184,.18);
  padding:20px;
  border-radius:16px
}

.form-box h2{
  margin-top:0;
  color:#22d3ee;
  text-align:center
}

.form-box p{
  color:#cbd5e1;
  font-size:13px;
  text-align:center;
  line-height:1.5
}

input{
  width:100%;
  padding:14px;
  margin-bottom:12px;
  border:1px solid rgba(148,163,184,.3);
  border-radius:12px;
  font-size:15px;
  background:#0f172a;
  color:#f8fafc;
  outline:none
}

input::placeholder{
  color:#94a3b8
}

input:focus{
  border-color:#22d3ee;
  box-shadow:0 0 0 3px rgba(34,211,238,.12)
}

button{
  width:100%;
  padding:14px;
  border:none;
  border-radius:12px;
  color:white;
  font-size:16px;
  font-weight:bold;
  cursor:pointer
}

.host-btn{
  background:linear-gradient(135deg,#16a34a,#22c55e)
}

.player-btn{
  background:linear-gradient(135deg,#2563eb,#22d3ee)
}

.footer{
  margin-top:18px;
  font-size:12px;
  color:#94a3b8;
  text-align:center
}

@media(max-width:760px){
  .container{
    width:100%
  }

  .login-grid{
    grid-template-columns:1fr
  }

  h1{
    font-size:28px
  }
}
</style>
</head>

<body>

<div class="container">

  <div class="header">
    <div class="badge">WEBSOCKET MULTIPLAYER QUIZ</div>

    <h1>
      Real-Time <span>Quiz Arena</span>
    </h1>

    <p class="subtitle">
      Masuk sebagai ketua/host untuk mengatur permainan,
      atau masuk sebagai pemain untuk mengikuti kuis.
    </p>
  </div>

  <div class="login-grid">

    <div class="form-box">
      <h2>Login Host/Admin</h2>

      <form
        id="hostForm"
        action="room.php"
        method="GET"
        autocomplete="off"
        onsubmit="return checkHostPassword(event)"
      >
        <input
          type="hidden"
          name="role"
          value="host"
        >

        <input
          type="text"
          id="hostName"
          name="player_name"
          placeholder="Nama host"
          value=""
          autocomplete="off"
          autocapitalize="off"
          spellcheck="false"
          required
        >

        <input
          type="password"
          id="adminPassword"
          name="admin_password"
          placeholder="Password admin"
          value=""
          autocomplete="new-password"
          required
        >

        <button
          class="host-btn"
          type="submit"
        >
          Masuk
        </button>
      </form>
    </div>

    <div class="form-box">
      <h2>Masuk Pemain</h2>

      <form
        id="playerForm"
        action="room.php"
        method="GET"
        autocomplete="off"
      >
        <input
          type="hidden"
          name="role"
          value="player"
        >

        <input
          type="text"
          id="playerName"
          name="player_name"
          placeholder="Masukkan nama pemain"
          value=""
          autocomplete="off"
          autocapitalize="off"
          spellcheck="false"
          required
        >

        <button
          class="player-btn"
          type="submit"
        >
          Masuk
        </button>
      </form>
    </div>

  </div>

</div>

<script>
function checkHostPassword(event) {
  const form = event.currentTarget;
  const password = form.admin_password.value;

  if (password !== "pocongsalto") {
    event.preventDefault();
    alert("Password host salah!");

    form.admin_password.value = "";
    form.admin_password.focus();

    return false;
  }

  return true;
}

function clearLoginFields() {
  const hostName = document.getElementById("hostName");
  const adminPassword = document.getElementById("adminPassword");
  const playerName = document.getElementById("playerName");

  if (hostName) {
    hostName.value = "";
  }

  if (adminPassword) {
    adminPassword.value = "";
  }

  if (playerName) {
    playerName.value = "";
  }
}

document.addEventListener("DOMContentLoaded", function () {
  clearLoginFields();

  setTimeout(clearLoginFields, 100);
  setTimeout(clearLoginFields, 300);
});

window.addEventListener("pageshow", function () {
  clearLoginFields();

  setTimeout(clearLoginFields, 100);
});
</script>

</body>
</html>