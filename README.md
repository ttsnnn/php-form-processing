# PHP Form Processing

A PHP laboratory project focused on processing HTML forms, working with arrays and strings, and validating user input using regular expressions.

## Technologies

- PHP
- HTML5
- CSS3

## Features

### Main Page
- Basic PHP code integration into an HTML document.

### User Registration Form
- Collecting user information: name, email, password, phone number, and role.
- Processing submitted form data using `$_POST`.
- Demonstrating PHP array functions.
- Demonstrating string manipulation functions.
- Validating input using regular expressions.

### Book Addition Form
- Collecting book information: title, price, publication date, description, and publisher.
- Processing submitted form data.
- Demonstrating PHP array and string functions.
- Validating email and price formats using regular expressions.

## PHP Functions Demonstrated

**Array functions:**
`array_key_exists()`, `array_keys()`, `count()`, `array_values()`, `asort()`, `array_change_key_case()`, `array_flip()`, `array_pop()`, `array_rand()`, `array_reverse()`.

**String functions:**
`trim()`, `mb_strtoupper()`, `mb_strtolower()`, `str_word_count()`, `str_pad()`, `strip_tags()`, `mb_convert_case()`, `str_repeat()`, `str_shuffle()`, `mb_strlen()`.

**Other functions:**
`preg_match()`, `print_r()`, `implode()`.

## Project Structure

```text
php-form-processing/
├── index.php
├── registration.php
├── book-add.php
├── styles.css
└── README.md
```

## Running the Project

1. Install XAMPP or another local PHP development environment.
2. Place the project folder inside the web server's document root (e.g. `htdocs` in XAMPP).
3. Start Apache.
4. Open the following URLs in your browser:

   - `http://localhost/php-form-processing/index.php`
   - `http://localhost/php-form-processing/registration.php`
   - `http://localhost/php-form-processing/book-add.php`

## Academic Context

Developed as part of university laboratory work to practice PHP fundamentals, form handling, built-in functions, and regular expression validation.
