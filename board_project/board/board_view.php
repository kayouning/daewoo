<?php
require_once('../inc/dbConn.php');
require_once('../inc/common.php');

// Retrieve parameters from the URL
$page = (int)(StringUtil::nullToValue("p", "1"));
$searchKey = StringUtil::nullToValue("searchKey", "");
$searchTxt = StringUtil::nullToValue("searchTxt", "");
$seq = StringUtil::nullToValue("seq", "");

// Increment the hit count
$sql = "UPDATE board SET hit = hit + 1 WHERE seq = $seq";
$result = mysqli_query($conn, $sql);

// Retrieve the post details from the database
$sql = "SELECT * FROM board WHERE seq = $seq";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($result);

// Extract post details
$title = $row["title"];
$userid = $row["userid"];
$regdate = $row["regdate"];
$hit = $row["hit"];
$contents = $row["contents"];

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<form name="myform" id="myform" method="post" action="edit_post.php">
    <!-- Hidden input fields to pass parameters -->
    <input type="hidden" name="p" id="p" value="<?= $page ?>">
    <input type="hidden" name="searchTxt" id="searchTxt" value="<?= $searchTxt ?>">
    <input type="hidden" name="searchKey" id="searchKey" value="<?= $searchKey ?>">
    <input type="hidden" name="seq" id="seq" value="<?= $seq ?>">

    <!-- Navigation section -->
    <?php include_once('../inc/nav.php') ?>

    <!-- Display post details -->
    <div class="container" style="margin-top:80px">
        <h2>Edit Post</h2>
        <table class="table table-hover" style="margin-top:30px;">
            <tbody>
                <tr class="table-secondary">
                    <th>제목</th>
                    <td colspan="5"><input type="text" name="title" id="title" value="<?= $title ?>" style="width:100%;"></td>
                </tr>
                <tr>
                    <th>작성자</th>
                    <td><?= $userid ?></td>
                    <th>작성일</th>
                    <td><?= $regdate ?></td>
                    <th>조회수</th>
                    <td><?= $hit ?></td>
                </tr>
                <tr>
                    <th colspan="6" class="table-secondary">내용</th>
                </tr>
                <tr>
                    <td colspan="6"><textarea name="contents" id="contents" rows="10" style="width:100%;"><?= $contents ?></textarea></td>
                </tr>
            </tbody>
        </table>

        <!-- Buttons for edit, delete, and return to list -->
        <div class="container mt-3" style="text-align:right;">
            <button type="submit" class="btn btn-secondary" id="btnModify">수정</button>
            <button type="button" class="btn btn-secondary" id="btnDelete" onclick="confirmDelete()">삭제</button>
            <button type="button" class="btn btn-secondary" id="btnList" onclick="returnToList()">목록</button>
        </div>
    </div>
</form>

<!-- JavaScript functions for confirmation dialogs and navigation -->
<script>
    function confirmDelete() {
        if (confirm("삭제하시겠습니까?")) {
            $("#mode").val("delete");
            $("#myform").prop("action", "board_proc.php");
            $("#myform").submit();
        }
    }

    function returnToList() {
        $("#myform").prop("action", "board_list.php");
        $("#myform").submit();
    }
</script>
</body>
</html>