<h1>Форма реєстрації</h1>
%message%
<div id="reg">
        <form name="reg" action="%address%functions.php" method="post">
        <table>
                <tr>
                        <td>Логін:</td>
                        <td>
                                <input type="text" name="login" value="%login%" />
                        </td>
                </tr>

                <tr>
                        <td>Пароль:</td>
                        <td>
                                <input type="password" name="password" />
                        </td>
                </tr>

                <tr>
                        <td>Код перевірки:</td>
                        <td>
                                <img src="%address%captcha.php" alt="Код перевірки" />
                                <input type="text" name="regcaptcha" />
                        </td>
                </tr>

                <tr>
                        <td colspan="2" align="right">
                                <input type="submit" name="reg" value="Зареєструватись" />
                        </td>
                </tr>
        </table>
        </form>
</div>
