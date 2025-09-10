<?php
require_once('../inc/dbConn.php');
require_once('../inc/common.php');

// Retrieve POST parameters
$seq = StringUtil::nullToValue("seq", "");
$title = StringUtil::nullToValue("title", "");
$contents = StringUtil::nullToValue("contents", "");

// Update the post content in the database
$sql = "UPDATE board SET title = ?, contents = ? WHERE seq = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ssi', $title, $contents, $seq);

if ($stmt->execute()) {
    echo "<script>alert('Post updated successfully.'); location.href='board_list.php';</script>";
} else {
    echo "<script>alert('Failed to update post.'); history.back();</script>";
}

$stmt->close();
$conn->close();
?>