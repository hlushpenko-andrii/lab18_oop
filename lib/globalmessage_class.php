<?php
// Клас обробки системних повідомлень (Рисунок 15 методички)
require_once "config_class.php";

abstract class GlobalMessage {
	private $data;

	public function __construct($file) {
		$config = new Config();
		$this->data = parse_ini_file($config->dir_text . $file . ".ini");
	}

	// отримати заголовок повідомлення (%name%_TITLE з .ini-файла)
	public function getTitle($name) {
		return $this->data[$name . "_TITLE"];
	}

	// отримати текст повідомлення (%name%_TEXT з .ini-файла)
	public function getText($name) {
		return $this->data[$name . "_TEXT"];
	}
}
?>
