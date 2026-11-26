<?php
// Клас перевірки валідності даних (Рисунки 11 і 12 методички)
require_once "config_class.php";

class CheckValid {
	private $config;

	public function __construct() {
		$this->config = new Config();
	}

	// Перевірка коректності ідентифікатора id
	public function validID($id) {
		if (!$this->isIntNumber($id)) return false; // Викликаємо функцію, що здійснює перевірку, чи є число цілим
		if ($id <= 0) return false;
		return true;
	}

	// Перевірка логіна користувача
	public function validLogin($login) {
		if ($this->isContainQuotes($login)) return false;                       // логін не повинен містити лапок
		if (!preg_match("/^[_a-zA-Z0-9-]*$/", $login)) return false;            // лише літери, цифри, "_" і "-"
		return $this->validString($login, $this->config->min_login, $this->config->max_login); // довжина від min_login до max_login
	}

	// Перевірка хеша пароля (32 символи MD5)
	public function validHash($hash) {
		if (!$this->validString($hash, 32, 32)) return false;
		if (!$this->isOnlyLettersAndDigits($hash)) return false;
		return true;
	}

	// Перевірка мітки часу (Timestamp реєстрації)
	public function validTimeStamp($time) {
		return $this->isNoNegativeInteger($time);
	}

	// Функція перевірки, чи є число цілим
	private function isIntNumber($number) {
		if (!is_int($number) && !is_string($number)) return false; // якщо число не є цілим і не є стрічкою, повертаємо false
		if (!preg_match("/^-?(([1-9][0-9]*)|0)$/", $number)) return false; // регулярний вираз перевіряє число на цілість
		return true;
	}

	// Функція перевірки, чи є число невід'ємним
	private function isNoNegativeInteger($number) {
		if (!$this->isIntNumber($number)) return false;
		if ($number < 0) return false;
		return true;
	}

	// Функція перевірки, що стрічка містить лише букви і цифри
	private function isOnlyLettersAndDigits($string) {
		if (!is_int($string) && (!is_string($string))) return false;
		if (!preg_match("/^[a-zA-Z0-9]*$/", $string)) return false;
		return true;
	}

	// Функція перевірки на валідність звичайної стрічки (мінімальна та максимальна довжина)
	private function validString($string, $min_length, $max_length) {
		if (!is_string($string)) return false;
		if (strlen($string) < $min_length) return false;
		if (strlen($string) > $max_length) return false;
		return true;
	}

	// Функція перевірки на наявність у стрічці лапок
	private function isContainQuotes($string) {
		$array = array("\"", "'", "`", "&quot;", "&apos;");
		foreach ($array as $key => $value) {
			if (strstr($string, $value) !== false) return true;
		}
		return false;
	}
}
?>
