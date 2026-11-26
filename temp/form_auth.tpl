<h3>Вхід на сайт</h3>
%message_auth%
<form name="auth" action="%address%functions.php" method="post">
        <table>
                <tr>
                        <td>Логін</td>
                        <td>
                                <input type="text" name="login" />
                        </td>
                </tr>

                <tr>
                        <td>Пароль</td>
                        <td>
                                <input type="password" name="password" />
                        </td>
                </tr>

                <tr>
                        <td colspan="2" align="right">
                                <input type="submit" name="auth" value="Ввійти" />
                        </td>
                </tr>

                <tr>
                        <td colspan="2" align="right">
                                <a href="%address%?view=reg">Зареєструватись</a>
                        </td>
                </tr>
        </table>
</form>
