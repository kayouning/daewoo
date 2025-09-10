<?php
  include ("./header.php");
?>

<!-- <link rel="stylesheet" href="../css/import.css"> -->
<link rel="stylesheet" href="../css/login.css">
<!-- Login Section -->
<div id="L_visual"></div>
<section id="login">
  <div class="inner">

    <div class="login_box">
      <h2 class="login_title">로그인</h2>
        <p class="login_subtitle">로그인하시면 더 많은 맞춤 정보서비스를 이용하실 수 있습니다.</p>
      <form id="login_form" method="POST" action="process_login.php">
       
        <label class="user_login" for="username"></label>
        <input type="text" id="username" name="username" placeholder="아이디" required><br>

        <label class="pw_login" for="password"></label>
        <input type="password" id="password" name="password" placeholder="비밀번호" required>

        <button class="login_button" type="submit">로그인</button>
        <button class="join_button" type="submit"><a href="join.php">회원가입</a></button>
      </form>
    </div><!-- login_box -->


    <ul class="find">
      <li><a href="javascript:;" id="findIdBtn">아이디 찾기</a></li>
      <li><a href="javascript:;" id="findPwBtn">비밀번호 찾기</a></li>
      <!-- <li><a href="join.php">회원가입</a></li> -->
    </ul>
  </div><!-- L_box -->
  </div><!-- inner -->
</section><!-- login -->

<!-- Modal for Find ID -->
<div id="findIdModal" class="modal">
  <div class="modal-content">
    <span class="close">&times;</span>
    <h2>아이디 찾기</h2>
    <p>회원님의 정보를 입력해주세요.</p>
    <form id="find_id_form" method="POST" action="process_find_id.php">
      <label for="user_email">이메일:</label>
      <input type="email" id="user_email" name="user_email" placeholder="이메일" required><br>
      <button type="submit" class="find_button">아이디 찾기</button>
    </form>
    <div id="findIdResult"></div>
  </div>
</div>

<!-- Modal for Find Password -->
<div id="findPwModal" class="modal">
  <div class="modal-content">
    <span class="close">&times;</span>
    <h2>비밀번호 찾기</h2>
    <p>회원님의 아이디를 입력해주세요.</p>
    <form id="find_pw_form" method="POST" action="process_find_pw.php">
      <label for="user_id">아이디:</label>
      <input type="text" id="user_id" name="user_id" placeholder="아이디" required><br>
      <button type="submit" class="find_button">비밀번호 찾기</button>
    </form>
    <div id="findPwResult"></div>
  </div>
</div>


<!-- JavaScript for Modal -->
<script>
  document.addEventListener("DOMContentLoaded", function() {
    var findIdModal = document.getElementById("findIdModal");
    var findIdBtn = document.getElementById("findIdBtn");
    var findIdSpan = document.getElementsByClassName("close")[0];

    var findPwModal = document.getElementById("findPwModal");
    var findPwBtn = document.getElementById("findPwBtn");
    var findPwSpan = document.getElementsByClassName("close")[1];

    findIdBtn.onclick = function() {
      findIdModal.style.display = "block";
    }

    findIdSpan.onclick = function() {
      findIdModal.style.display = "none";
    }

    findPwBtn.onclick = function() {
      findPwModal.style.display = "block";
    }

    findPwSpan.onclick = function() {
      findPwModal.style.display = "none";
    }

    window.onclick = function(event) {
      if (event.target == findIdModal) {
        findIdModal.style.display = "none";
      }
      if (event.target == findPwModal) {
        findPwModal.style.display = "none";
      }
    }

    document.getElementById("find_id_form").onsubmit = function(event) {
      event.preventDefault();
      var formData = new FormData(this);
      fetch("process_find_id.php", {
          method: "POST",
          body: formData
        })
        .then(response => response.text())
        .then(data => {
          document.getElementById("findIdResult").innerHTML = data;
        });
    }

    document.getElementById("find_pw_form").onsubmit = function(event) {
      event.preventDefault();
      var formData = new FormData(this);
      fetch("process_find_pw.php", {
          method: "POST",
          body: formData
        })
        .then(response => response.text())
        .then(data => {
          document.getElementById("findPwResult").innerHTML = data;
        });
    }
  });
</script>

<?php
  include ("./footer.php");
?>
