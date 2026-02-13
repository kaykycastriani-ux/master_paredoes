<?php
session_start();
session_destroy();
header("Location: ../login.php");
?>

<form action="logout.php" method="post" style="display:inline;">
    <button type="submit" style="
        padding: 10px 20px;
        background-color: #f44336;
        color: white;
        font-weight: bold;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s;
    " 
    onmouseover="this.style.backgroundColor='#d32f2f';" 
    onmouseout="this.style.backgroundColor='#f44336';">
        Logout
    </button>
</form>
