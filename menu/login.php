<?php if (!cek_login_status()): ?>
<h1>Login Admin</h1>
<hr>

<form action="?page=cek_login" method="POST">
    <table>
        <tbody>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="user"></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="password" name="pass"></td>
            </tr>
            <tr>
                <td></td>
                <td><button>Login</button></td>
            </tr>
        </tbody>
    </table>
</form>
<?php else: ?>
<?php 
    header('Location: dashboard.php?page=logout');   
?>
<?php endif; ?>