# Library API
## Розробив: Студент групи ІПЗ-3.03 Погоня Андрій Ігорович

## Опис:

Це бекенд API для онлайн-бібліотеки, реалізований на **PHP (Lumen 10)** та **PostgreSQL**.  
API дозволяє:
- Реєстрацію та логін користувачів;
- Управління книгами (доступно для адміністраторів);
- Додавання книг у вибране та видалення з вибраного;
- Експорт списку книг у CSV (для адміністраторів);
- Використання ролей: `admin` та `client`.

## Технології:

- PHP 8.2
- Lumen 10
- PostgreSQL 15
- JWT авторизація (tymon/jwt-auth)
- Docker + Docker Compose
- PlantUML (для ERD та Class Diagram)

## Встановлення:

1. Клонувати репозиторій:
```bash
git clone <repository-url> library-api
cd library-api
```

2. Створити `.env` файл на основі `.env.example`:
```bash
cp .env.example .env
```
Змінити параметри БД:
```
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=library
DB_USERNAME=library_user
DB_PASSWORD=secret
```

3. Створити JWT секрет:
```bash
php artisan jwt:secret
```

4. Запустити Docker контейнери:
```bash
docker compose up -d
```

5. Запустити міграції та заповнити тестові дані:
```bash
docker exec -it library_app bash
php artisan migrate
php artisan db:seed
```

## API Маршрути:

### Auth
- `POST /api/register` — реєстрація
- `POST /api/login` — логін
- `GET /api/me` — інформація про поточного користувача (потрібен JWT)

### Books
- `GET /api/books` — список всіх книг
- `GET /api/books/{id}` — деталі книги
- `POST /api/books` — додати книгу (треба роль `admin`)
- `DELETE /api/books/{id}` — видалити книгу (треба роль `admin`)
- `GET /api/books/export/csv` — експорт книг у CSV (треба роль `admin`)

### Favorites
- `POST /api/favorites/{book_id}` — додати у вибране
- `DELETE /api/favorites/{book_id}` — видалити з вибраного
- `GET /api/favorites` — список своїх вибраних книг

## Ролі
- `admin` — адміністратор, може додавати/видаляти книги та експортувати CSV
- `client` — звичайний користувач, може додавати книги у вибране

Змінити роль користувача можна через консольну команду:
```bash
php artisan user:change-role user@example.com admin
```

## Структура бази даних:

- `users` — користувачі
- `books` — книги
- `authors` — автори
- `genres` — жанри
- `book_authors` — зв’язок книги та авторів (many-to-many)
- `book_genres` — зв’язок книги та жанрів (many-to-many)
- `favorites` — зв’язок користувача та вибраних книг

## UML:

Файли UML знаходяться в `uml/`:
- `erd.puml` — Entity Relationship Diagram
- `class.puml` — Class Diagram
- `sequence.puml` — Sequence Diagram (опційно)

## Тестові дані:

- 3 користувача: один`admin` та два`client`
- 3 книги з різними авторами та жанрами
- Вибране для клієнтів заповнене тестово

## Відповіді на тестове завдання:

## 1. Що виведеться на екран?

```php
class ClassA {}

$a = new ClassA();
$b = new ClassA();

var_dump($a === $b);
```

### Варіанти відповідей
- bool(false)
- bool(true)
- Виникне помилка

**Правильна відповідь:**  
`bool(false)`

**Пояснення:**  
Це два різні об'єкти, тому навіть якщо вони одного класу — оператор `===` поверне `false`.

---

# 2. Що виведеться на екран?

```php
var_dump([
"a" => 1,
"b" => 2,
"c" => [1,2,3]
] === [
"a" => 1,
"b" => 2,
"c" => [1,2,3]
]);
```

### Варіанти відповідей

- bool(false)
- bool(true)
- Виникне помилка

**Правильна відповідь:**  
`bool(true)`

**Пояснення:**  
Масиви ідентичні: однакові ключі, значення і порядок.

---

# 3. Що виведеться на екран?

```php
class ClassA {

public int $var1;

public function __construct(int $var1)
{
$this->var1 = $var1;
}

}

$a = new ClassA(5);
$b = $a;

$b->var1 = 10;

echo $a->var1;
```

### Варіанти відповідей

- 5
- 10
- Виникне помилка

**Правильна відповідь:**  
`10`

**Пояснення:**  
Об'єкти в PHP передаються як посилання.  
Зміна через `$b` змінює той самий об'єкт `$a`.

---

# 4. Що виведеться на екран?

```php
class ClassA {

public int $var1;

public function __construct(int $var1)
{
$this->var1 = $var1;
}

}

$a = new ClassA(5);
$b = $a;

$a->var1 = 10;
$a = null;

echo $b->var1;
```

### Варіанти відповідей

- 5
- 10
- Виникне помилка

**Правильна відповідь:**  
`10`

**Пояснення:**  
Змінна `$b` все ще містить посилання на об'єкт.

---

# 5. Що виведеться на екран?

```php
class ClassA {

public int $var1;

public function __construct(int $var1)
{
$this->var1 = $var1;
}

}

$a = new ClassA(5);
$b = &$a;

$b->var1 = 10;

$a = null;

echo $b->var1;
```

### Варіанти відповідей

- 5
- 10
- Виникне помилка

**Правильна відповідь:**  
**Виникне помилка**

**Пояснення:**  
`$b` є посиланням на змінну `$a`.  
Коли `$a = null`, `$b` теж стає `null`.

---

# 6. Що виведеться на екран?

```php
$numbers = [1,2,3,4,5];

foreach ($numbers as $number) {
$number **= 2;
}

echo $numbers[4];
```

### Варіанти відповідей

- 5
- 10
- 25
- Виникне помилка

**Правильна відповідь:**  
`5`

**Пояснення:**  
Перебір не по посиланню.  
Масив не змінюється.

---

# 7. Що виведеться на екран?

```php
$numbers = [1,2,3,4,5];

foreach ($numbers as &$number) {
$number **= 2;
}

$number = 10;

echo $numbers[4];
```

### Варіанти відповідей

- 5
- 10
- 25
- Виникне помилка

**Правильна відповідь:**  
`10`

**Пояснення:**  
Перебір по посиланню.  
Після циклу `$number` все ще посилається на останній елемент масиву.

---

# 8. Що виведеться на екран?

```php
interface Movable {
public function move(): void;
}

interface Breathable {
public function breath(): void;
}

class Animal implements Movable, Breathable {

public function move(): void
{
echo self::class . ' move';
}

}

class Dog extends Animal {

public function move(): void
{
echo self::class . ' move';
}

}

(new Dog())->move();
echo "\n";

(new Animal())->move();
```

### Варіанти відповідей

```
Dog move
Animal move
```

```
Dog move
Dog move
```

```
Animal move
Animal move
```

- Виникне помилка

**Правильна відповідь**

```
Dog move
Animal move
```

---

# 9. Результат виконання

```php
interface Movable {
public function move(): void;
}

interface Breathable {
public function breath(): void;
}

interface Dog extends Movable, Breathable {
public function bark(): void;
}
```

### Варіанти відповідей

- Виконається успішно
- Виникне помилка

**Правильна відповідь:**  
Виконається успішно.

---

# 10. Що виведеться на екран?

```php
interface Movable {
public function move(): void;
}

interface Breathable {
public function breath(): void;
}

class Animal implements Movable, Breathable {

public function move(): void
{
echo static::class . ' move';
}

public function breath(): void
{
echo static::class . ' breath';
}

}

class Dog extends Animal {}

$dog = new Dog();

$dog->move();
echo "\n";

$animal = new Animal();

$animal->move();
```

**Правильна відповідь**

```
Dog move
Animal move
```

---

# 11. Що виведеться на екран?

```php
interface Movable {
public function move(): void;
}

interface Breathable {
public function breath(): void;
}

class Animal implements Movable, Breathable {

public function move(): void
{
echo self::class . ' move';
}

public function breath(): void
{
echo self::class . ' breath';
}

}

class Dog extends Animal {}

$dog = new Dog();
$dog->breath();

echo "\n";

$animal = new Animal();
$animal->breath();
```

**Правильна відповідь**

```
Animal breath
Animal breath
```

---

# Composer

## 12. Що робить команда composer install?

**Правильна відповідь**

Встановлює залежності згідно `composer.lock`,  
якщо його немає — використовує `composer.json` та створює `composer.lock`.

---

# 13. Що робить команда composer update?

**Правильна відповідь**

Оновлює залежності згідно `composer.json`  
та оновлює файл `composer.lock`.

---

# 14. Яка команда встановить новий пакет?

**Правильна відповідь**

```bash
composer require <ім'я пакета>
```

---

# 15. Який сегмент версії відповідає за багфікси?

Формат версії:

```
MAJOR.MINOR.PATCH
```

PATCH — виправлення без зміни API.

**Правильна відповідь**

```
1.2.X
```

---

# SQL

## 16. Отримати всі коментарі для статті (id = 101)

```sql
SELECT
    a.id AS article_id,
    a.title AS article_title,
    a.body AS article_body,
    c.id AS comment_id,
    c.title AS comment_title,
    c.body AS comment_body,
    c.parent_id AS comment_parent_id
FROM articles a
JOIN comments c ON c.article_id = a.id
WHERE a.id = 101;
```

---

# 17. Отримати користувача та його ролі (id = 256)

```sql
SELECT
    u.id AS user_id,
    u.email,
    u.first_name,
    u.last_name,
    u.photo_link,
    r.title AS role_title
FROM users u
JOIN user_roles ur ON ur.user_id = u.id
JOIN roles r ON r.id = ur.role_id
WHERE u.id = 256;
```

---

# 18. Додати роль користувачу

```sql
INSERT INTO user_roles (user_id, role_id)
VALUES (225, 8);
```

---

# 19. Оновити photo_link користувача

```sql
UPDATE users
SET photo_link = 'new_photo_link'
WHERE id = 67;
```

---

# 20. Видалити користувача (id = 78)

Якщо налаштований `ON DELETE CASCADE`:

```sql
DELETE FROM users
WHERE id = 78;
```

Якщо каскаду немає:

```sql
DELETE FROM user_roles WHERE user_id = 78;
DELETE FROM comments WHERE user_id = 78;
DELETE FROM users WHERE id = 78;
```
