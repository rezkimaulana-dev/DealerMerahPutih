<?php if (!cek_login_status()): ?>
<h1>Login Admin</h1>
<hr>

<form action="">
    <table>
        <tbody>
            <tr>
                <td>Nama</td>
                <td><input type="text"></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="password"></td>
            </tr>
            <tr>
                <td></td>
                <td><button>Login</button></td>
            </tr>
        </tbody>
    </table>
</form>
<?php else: ?>
<button>Logout</button>
<?php endif; ?>