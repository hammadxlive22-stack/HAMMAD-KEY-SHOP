<?php
$file = 'shortlink_db.txt';
if(isset($_POST['save'])) {
    $new_link = $_POST['link'];
    file_put_contents($file, $new_link);
    $status = "✅ Shortlink Updated Successfully!";
}
$current_link = file_exists($file) ? file_get_contents($file) : 'https://just2earn.com/default';
?>
<body style="background:#000;color:#0f0;font-family:monospace;text-align:center;padding-top:50px;">
    <div style="border:1px solid #0f0;display:inline-block;padding:30px;background:#050505;">
        <h2>🛡️ HAMMAD ADMIN PANEL</h2>
        <?php if(isset($status)) echo "<p style='color:yellow'>$status</p>"; ?>
        <form method="post">
            <p>Enter New Shortlink:</p>
            <input type="text" name="link" value="<?php echo $current_link; ?>" style="width:300px;padding:10px;background:#111;color:#0f0;border:1px solid #0f0;">
            <br><br>
            <button name="save" style="padding:10px 40px;background:#0f0;color:#000;font-weight:bold;cursor:pointer;border:none;">SAVE CHANGES</button>
        </form>
    </div>
</body>
