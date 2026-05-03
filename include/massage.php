<?php if (isset($_GET['msg'])) { ?>
    <div class="msg success">
        <?= htmlspecialchars($_GET['msg']) ?>
    </div>
<?php } ?>

<?php if (isset($_GET['error'])) { ?>
    <div class="msg error">
        <?= htmlspecialchars($_GET['error']) ?>
    </div>
<?php } ?>

<!DOCTYPE html>
<html lang="en">
<head>
    
    <title>Document</title>
    <style>
        .msg {
    padding:10px;
    margin:10px 0;
    border-radius:8px;
    text-align:center;
}

.success {
    background:#d1fae5;
    color:#065f46;
}

.error {
    background:#fee2e2;
    color:#991b1b;
}
    </style>
</head>
<body>
    
</body>
</html>