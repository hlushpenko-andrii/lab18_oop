<?php
// Клас обробки користувацьких повідомлень (Рисунок 16 методички)
require_once "globalmessage_class.php";

class Message extends GlobalMessage {
	private $data;

	public function __construct() {
		parent::__construct("messages"); // файл lib/text/messages.ini
	}
}
?>
