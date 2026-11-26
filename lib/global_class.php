<?php
// Базовий (абстрактний) клас для всіх класів-таблиць БД (Рисунки 4 і 23 методички)
require_once "config_class.php";      // здійснюємо підключення класу config_class.php
require_once "checkvalid_class.php";  // здійснюємо підключення класу checkvalid_class.php
require_once "database_class.php";    // здійснюємо підключення класу для роботи з базою даних

abstract class GlobalClass { // створено абстрактний клас з іменем GlobalClass та наступними змінними
	private $db;          // для $db і $table_name зробимо недоступними іншим класам для наслідування,
	private $table_name;  // а $config та $valid навпаки - доступними
	protected $config;
	protected $valid;

	// створюємо конструктор, що буде доступний усім спадкоємцям класу GlobalClass
	protected function __construct($table_name, $db) { // передаємо на вхід ім'я таблиці та об'єкт класу database_class.php - $db
		$this->db = $db;
		$this->table_name = $table_name;
		$this->config = new Config();
		$this->valid = new CheckValid();
	}

	// функція додавання нового запису до таблиці БД
	protected function add($new_values) {
		return $this->db->insert($this->table_name, $new_values);
	}

	// функція для оновлення даних таблиці по ідентифікатору id
	protected function edit($id, $upd_fields) {
		return $this->db->updateOnID($this->table_name, $id, $upd_fields);
	}

	// функція для видалення запису по id
	public function delete($id) {
		return $this->db->deleteOnID($this->table_name, $id);
	}

	// функція для видалення усіх записів таблиці БД
	public function deleteAll() {
		return $this->db->deleteAll($this->table_name);
	}

	// створюємо функцію, що здійснює вибірку поля по його унікальному ідентифікатору
	protected function getField($field_out, $field_in, $value_in) {
		return $this->db->getField($this->table_name, $field_out, $field_in, $value_in);
	}

	// створюємо функцію, що здійснює вибірку поля по ідентифікатору запису
	protected function getFieldOnID($id, $field) {
		return $this->db->getFieldOnID($this->table_name, $id, $field);
	}

	// створюємо функцію, що здійснює встановлення значення поля по ідентифікатору в таблиці
	protected function setFieldOnID($id, $field, $value) {
		return $this->db->setFieldOnID($this->table_name, $id, $field, $value);
	}

	// створюємо функцію, що здійснює формування цілого запису таблиці по id
	public function get($id) {
		return $this->db->getElementOnID($this->table_name, $id);
	}

	// створюємо функцію, що виводить всі записи із таблиці (з сортуванням по полю за зростанням/спаданням)
	public function getAll($order = "", $up = true) {
		return $this->db->getAll($this->table_name, $order, $up);
	}

	// створюємо функцію, що отримує всі записи по відповідному полю із заданим значенням
	protected function getAllOnField($field, $value, $order = "", $up = true) {
		return $this->db->getAllOnField($this->table_name, $field, $value, $order, $up);
	}

	// створюємо функцію, що виводить задану кількість випадкових елементів
	public function getRandomElement($count) {
		return $this->db->getRandomElements($this->table_name, $count);
	}

	// створюємо функцію, що виводить ID останнього вставленого запису
	public function getLastID() {
		return $this->db->getLastID($this->table_name);
	}

	// створюємо функцію, що здійснює повернення кількості елементів таблиці
	public function getCount() {
		return $this->db->getCount($this->table_name);
	}

	// створюємо функцію, що здійснює перевірку існування поля по значенню
	protected function isExists($field, $value) {
		return $this->db->isExists($this->table_name, $field, $value);
	}

	// створюємо функцію пошуку в таблиці по заданих полях (Рисунок 23 методички)
	protected function search($words, $fields) {
		return $this->db->search($this->table_name, $words, $fields);
	}
}
?>
