<?php
// Клас роботи з користувачами бази даних (Рисунок 10 методички)
require_once "global_class.php"; // здійснюємо підключення класу global_class.php

class User extends GlobalClass { // даний клас успадковує створений нами клас GlobalClass

	public function __construct($db) { // створюємо конструктор, що буде "витягувати" з бази даних дані таблиці users
		parent::__construct("users", $db);
	}

	// функція додавання нового користувача
	public function addUser($login, $password, $regdate) {
		if (!$this->checkValid($login, $password, $regdate)) return false;
		return $this->add(array("login" => $login, "password" => $password, "regdate" => $regdate));
	}

	// функція для редагування даних користувача БД
	public function editUser($id, $login, $password, $regdate) {
		if (!$this->checkValid($login, $password, $regdate)) return false;
		return $this->edit($id, array("login" => $login, "password" => $password, "regdate" => $regdate));
	}

	// функція, що перевіряє, чи існує ідентичний логін
	public function isExistsUser($login) {
		return $this->isExists("login", $login);
	}

	// функція отримання усіх даних про користувача по логіну
	public function getUserOnLogin($login) {
		$id = $this->getField("id", "login", $login);
		return $this->get($id);
	}

	// функція перевірки пари логін-пароль (використовується при вході на сайт)
	public function checkUser($login, $password) {
		if (!$this->isExistsUser($login)) return false;
		$user = $this->getUserOnLogin($login);
		if (!$user) return false;
		return ($user["password"] == $password);
	}

	// функція, що здійснює перевірку валідності логіна, пароля та дати реєстрації
	private function checkValid($login, $password, $regdate) {
		if (!$this->valid->validLogin($login)) return false;
		if (!$this->valid->validHash($password)) return false;
		if (!$this->valid->validTimeStamp($regdate)) return false;
		return true;
	}
}
?>
