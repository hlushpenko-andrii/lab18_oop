<?php
// Клас моделі реєстрації та входу користувача на сайт (Рисунки 15 методички)
require_once "config_class.php";
require_once "user_class.php";
require_once "database_class.php";

class Manage {

	private $config;
	private $user;
	protected $data;
	protected $db;

	public function __construct($db) {
		if (session_status() == PHP_SESSION_NONE) session_start();
		$this->config = new Config();
		$this->user = new User($db);
		$this->data = $this->secureData(array_merge($_POST, $_GET));
		$this->db = $db;
	}

	// функція, яка здійснює перевірку даних на коректність введення та їх екранування
	private function secureData($data) {
		foreach ($data as $key => $value) {
			if (is_array($value)) $data[$key] = $this->secureData($value);
			else $data[$key] = htmlspecialchars($value);
		}
		return $data;
	}

	// функція переадресації на іншу сторінку
	public function redirect($link) {
		header("Location: $link");
		exit;
	}

	// модель реєстрації користувача на сайті (Рисунок 15, рядки 34-49)
	public function regUser() {
		
		$link_reg = $this->config->address."?view=reg";
		$captcha = $this->data["regcaptcha"];
		if ($_SESSION["rand"] != $captcha && $_SESSION["rand"] != "") {
			return $this->returnMessage("ERROR_CAPTCHA", $link_reg);
		}
		$login = $this->data["login"];
		if ($this->user->isExistsUser($login)) return $this->returnMessage("EXISTS_LOGIN", $link_reg);
		$password = $this->hashPassword($this->data["password"]);
		if ($password == "") return $this->unknownError($link_reg);
		$verification_code = md5($this->config->secret);
		$result = $this->user->addUser($login, $password, time());
		if ($result) return $this->returnPageMessage("SUCCESS_REG", $this->config->address."?view=message");
		else return $this->unknownError($link_reg);
	}

	// модель входу користувача на сайт (Рисунок 15, рядки 51-70)
	public function login() {
		$login = $this->data["login"];
		$password = $this->hashPassword($this->data["password"]);
		$verification_code = $this->db->getField("users", "verification_code", "login", $login);
		$r = (isset($_SERVER["HTTP_REFERER"])) ? $_SERVER["HTTP_REFERER"] : $this->config->address;
		if (($this->user->checkUser($login, $password)) && ($verification_code != "")) {
			$_SESSION["login"] = $login;
			$_SESSION["password"] = $password;
			return $r;
		}
		$_SESSION["error_auth"] = 1;
		return $r;
	}

	// вихід користувача з сайту (Рисунок 15, рядки 71-76)
	public function logout() {
		unset($_SESSION["login"]);
		unset($_SESSION["password"]);
		return (isset($_SERVER["HTTP_REFERER"])) ? $_SERVER["HTTP_REFERER"] : $this->config->address;
	}

	// хешування пароля із секретним словом конфігурації
	private function hashPassword($password) {
		return md5($password.$this->config->secret);
	}

	private function unknownError($r) {
		return $this->returnMessage("UNKNOWN_ERROR", $r);
	}

	private function returnMessage($message, $r) {
		$_SESSION["message"] = $message;
		return $r;
	}

	private function returnPageMessage($message, $r) {
		$_SESSION["page_message"] = $message;
		return $r;
	}
}
?>
