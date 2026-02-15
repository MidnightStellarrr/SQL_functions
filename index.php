<?php
require_once 'config.php';

// Define all SQL functions to demonstrate
$string_functions = [
    [
        'name' => 'ASCII',
        'description' => 'Returns the ASCII value for the specific character',
        'sql' => "SELECT ASCII('A') as ascii_value, ASCII(first_name) as ascii_first_char, first_name FROM employees LIMIT 1",
        'link' => 'string_function/ascii.php',
        'output' => 'A=65, J=74, M=77'
    ],
    [
        'name' => 'CHAR_LENGTH',
        'description' => 'Returns the length of a string (in characters)',
        'sql' => "SELECT first_name, CHAR_LENGTH(first_name) as name_length FROM employees LIMIT 5",
        'link' => 'string_function/char_length.php',
        'output' => 'John=4, Sarah=5, Michael=7, Emily=5, Robert=6'
    ],
    [
        'name' => 'CHARACTER_LENGTH',
        'description' => 'Returns the length of a string (in characters) - same as CHAR_LENGTH',
        'sql' => "SELECT last_name, CHARACTER_LENGTH(last_name) as name_length FROM employees LIMIT 5",
        'link' => 'string_function/character_length.php',
        'output' => 'Smith=5, Johnson=7, Brown=5, Davis=5, Wilson=6'
    ],
    [
        'name' => 'CONCAT',
        'description' => 'Adds two or more expressions together',
        'sql' => "SELECT CONCAT(first_name, ' ', last_name) as full_name FROM employees LIMIT 5",
        'link' => 'string_function/concat.php',
        'output' => 'John Smith, Sarah Johnson, Michael Brown, Emily Davis, Robert Wilson'
    ],
    [
        'name' => 'CONCAT_WS',
        'description' => 'Adds two or more expressions together with a separator',
        'sql' => "SELECT CONCAT_WS(' - ', first_name, last_name, department) as employee_info FROM employees LIMIT 5",
        'link' => 'string_function/concat_ws.php',
        'output' => 'John - Smith - Sales, Sarah - Johnson - Marketing, Michael - Brown - IT, Emily - Davis - HR, Robert - Wilson - Sales'
    ],
    [
        'name' => 'FIELD',
        'description' => 'Returns the index position of a value in a list of values',
        'sql' => "SELECT department, FIELD(department, 'IT', 'Sales', 'Marketing', 'HR') as dept_position FROM employees GROUP BY department",
        'link' => 'string_function/field.php',
        'output' => 'IT=1, Sales=2, Marketing=3, HR=4'
    ],
    [
        'name' => 'FIND_IN_SET',
        'description' => 'Returns the position of a string within a list of strings',
        'sql' => "SELECT 'Sales' as search_value, FIND_IN_SET('Sales', 'IT,Sales,Marketing,HR') as position",
        'link' => 'string_function/find_in_set.php',
        'output' => 'Sales is at position 2'
    ],
    [
        'name' => 'FORMAT',
        'description' => 'Formats a number to a format like "#,###,###.##", rounded to a specified number of decimal places',
        'sql' => "SELECT salary, FORMAT(salary, 2) as formatted_salary FROM employees LIMIT 5",
        'link' => 'string_function/format.php',
        'output' => '55000.00 → 55,000.00, 62000.00 → 62,000.00'
    ],
    [
        'name' => 'INSERT',
        'description' => 'Inserts a string within a string at the specified position and for a certain number of characters',
        'sql' => "SELECT email, INSERT(email, 5, 0, '.') as modified_email FROM employees LIMIT 1",
        'link' => 'string_function/insert.php',
        'output' => 'john.smith@company.com → john..smith@company.com'
    ],
    [
        'name' => 'INSTR',
        'description' => 'Returns the position of the first occurrence of a string in another string',
        'sql' => "SELECT email, INSTR(email, '@') as at_position FROM employees LIMIT 5",
        'link' => 'string_function/instr.php',
        'output' => '@ symbol position: john.smith@company.com → 11, sarah.j@company.com → 8'
    ],
    [
        'name' => 'LCASE',
        'description' => 'Converts a string to lower-case',
        'sql' => "SELECT department, LCASE(department) as lower_department FROM employees LIMIT 5",
        'link' => 'string_function/lcase.php',
        'output' => 'Sales → sales, Marketing → marketing, IT → it, HR → hr'
    ],
    [
        'name' => 'LEFT',
        'description' => 'Extracts a number of characters from a string (starting from left)',
        'sql' => "SELECT first_name, LEFT(first_name, 3) as first_3_chars FROM employees LIMIT 5",
        'link' => 'string_function/left.php',
        'output' => 'John → Joh, Sarah → Sar, Michael → Mic'
    ],
    [
        'name' => 'LENGTH',
        'description' => 'Returns the length of a string (in bytes)',
        'sql' => "SELECT first_name, LENGTH(first_name) as bytes_length FROM employees LIMIT 5",
        'link' => 'string_function/length.php',
        'output' => 'John=4 bytes, Sarah=5 bytes, Michael=7 bytes'
    ],
    [
        'name' => 'LOCATE',
        'description' => 'Returns the position of the first occurrence of a substring in a string',
        'sql' => "SELECT 'company.com' as search_string, LOCATE('.com', email) as com_position FROM employees LIMIT 1",
        'link' => 'string_function/locate.php',
        'output' => '.com found at position: 16'
    ],
    [
        'name' => 'LOWER',
        'description' => 'Converts a string to lower-case (same as LCASE)',
        'sql' => "SELECT first_name, LOWER(first_name) as lower_name FROM employees LIMIT 5",
        'link' => 'string_function/lower.php',
        'output' => 'JOHN → john, SARAH → sarah'
    ],
    [
        'name' => 'LPAD',
        'description' => 'Left-pads a string with another string, to a certain length',
        'sql' => "SELECT id, LPAD(id, 3, '0') as padded_id FROM employees LIMIT 5",
        'link' => 'string_function/lpad.php',
        'output' => '1 → 001, 2 → 002, 3 → 003, 4 → 004, 5 → 005'
    ],
    [
        'name' => 'LTRIM',
        'description' => 'Removes leading spaces from a string',
        'sql' => "SELECT '   John' as with_spaces, LTRIM('   John') as trimmed",
        'link' => 'string_function/ltrim.php',
        'output' => "'   John' → 'John'"
    ],
    [
        'name' => 'MID',
        'description' => 'Extracts a substring from a string (starting at any position)',
        'sql' => "SELECT email, MID(email, 6, 5) as username_part FROM employees LIMIT 1",
        'link' => 'string_function/mid.php',
        'output' => 'john.smith@company.com → .smit'
    ],
    [
        'name' => 'POSITION',
        'description' => 'Returns the position of the first occurrence of a substring in a string',
        'sql' => "SELECT email, POSITION('@' IN email) as at_position FROM employees LIMIT 5",
        'link' => 'string_function/position.php',
        'output' => '@ position: 11, 8, 11, 9, 10'
    ],
    [
        'name' => 'REPEAT',
        'description' => 'Repeats a string as many times as specified',
        'sql' => "SELECT first_name, REPEAT(first_name, 2) as repeated_name FROM employees LIMIT 3",
        'link' => 'string_function/repeat.php',
        'output' => 'John → JohnJohn, Sarah → SarahSarah'
    ],
    [
        'name' => 'REPLACE',
        'description' => 'Replaces all occurrences of a substring within a string, with a new substring',
        'sql' => "SELECT email, REPLACE(email, '@company.com', '@company.org') as new_email FROM employees LIMIT 1",
        'link' => 'string_function/replace.php',
        'output' => 'john.smith@company.com → john.smith@company.org'
    ],
    [
        'name' => 'REVERSE',
        'description' => 'Reverses a string and returns the result',
        'sql' => "SELECT first_name, REVERSE(first_name) as reversed_name FROM employees LIMIT 5",
        'link' => 'string_function/reverse.php',
        'output' => 'John → nhoJ, Sarah → haraS'
    ],
    [
        'name' => 'RIGHT',
        'description' => 'Extracts a number of characters from a string (starting from right)',
        'sql' => "SELECT phone, RIGHT(phone, 4) as last_4_digits FROM employees LIMIT 5",
        'link' => 'string_function/right.php',
        'output' => '555-0101 → 0101, 555-0102 → 0102'
    ],
    [
        'name' => 'RPAD',
        'description' => 'Right-pads a string with another string, to a certain length',
        'sql' => "SELECT first_name, RPAD(first_name, 10, '*') as padded_name FROM employees LIMIT 5",
        'link' => 'string_function/rpad.php',
        'output' => 'John → John******'
    ],
    [
        'name' => 'RTRIM',
        'description' => 'Removes trailing spaces from a string',
        'sql' => "SELECT 'John   ' as with_spaces, RTRIM('John   ') as trimmed",
        'link' => 'string_function/rtrim.php',
        'output' => "'John   ' → 'John'"
    ],
    [
        'name' => 'SPACE',
        'description' => 'Returns a string of the specified number of space characters',
        'sql' => "SELECT CONCAT('John', SPACE(5), 'Smith') as spaced_name",
        'link' => 'string_function/space.php',
        'output' => 'John     Smith (5 spaces between)'
    ],
    [
        'name' => 'STRCMP',
        'description' => 'Compares two strings',
        'sql' => "SELECT STRCMP('John', 'John') as equal, STRCMP('John', 'Jane') as different",
        'link' => 'string_function/strcmp.php',
        'output' => 'Equal strings = 0, Different strings = 1'
    ],
    [
        'name' => 'SUBSTR',
        'description' => 'Extracts a substring from a string (starting at any position)',
        'sql' => "SELECT first_name, SUBSTR(first_name, 2, 3) as substring FROM employees LIMIT 5",
        'link' => 'string_function/substr.php',
        'output' => 'John → ohn, Sarah → ara'
    ],
    [
        'name' => 'SUBSTRING',
        'description' => 'Extracts a substring from a string (starting at any position) - same as SUBSTR',
        'sql' => "SELECT email, SUBSTRING(email, 1, 4) as first_4_chars FROM employees LIMIT 1",
        'link' => 'string_function/substring.php',
        'output' => 'john.smith@company.com → john'
    ],
    [
        'name' => 'SUBSTRING_INDEX',
        'description' => 'Returns a substring of a string before a specified number of delimiter occurs',
        'sql' => "SELECT email, SUBSTRING_INDEX(email, '.', 2) as before_second_dot FROM employees LIMIT 1",
        'link' => 'string_function/substring_index.php',
        'output' => 'john.smith@company.com → john.smith@company'
    ],
    [
        'name' => 'TRIM',
        'description' => 'Removes leading and trailing spaces from a string',
        'sql' => "SELECT '  John Smith  ' as with_spaces, TRIM('  John Smith  ') as trimmed",
        'link' => 'string_function/trim.php',
        'output' => "'  John Smith  ' → 'John Smith'"
    ],
    [
        'name' => 'UCASE',
        'description' => 'Converts a string to upper-case',
        'sql' => "SELECT department, UCASE(department) as upper_department FROM employees LIMIT 5",
        'link' => 'string_function/ucase.php',
        'output' => 'Sales → SALES, Marketing → MARKETING'
    ],
    [
        'name' => 'UPPER',
        'description' => 'Converts a string to upper-case (same as UCASE)',
        'sql' => "SELECT first_name, UPPER(first_name) as upper_name FROM employees LIMIT 5",
        'link' => 'string_function/upper.php',
        'output' => 'John → JOHN, Sarah → SARAH'
    ]
];

$numeric_functions = [
    [
        'name' => 'ABS',
        'description' => 'Returns the absolute value of a number',
        'sql' => "SELECT price, price - 100 as negative_value, ABS(price - 100) as absolute_value FROM products LIMIT 5",
        'link' => 'numeric_functions/abs.php',
        'output' => '29.99 - 100 = -70.01, ABS = 70.01'
    ],
    [
        'name' => 'ACOS',
        'description' => 'Returns the arc cosine of a number',
        'sql' => "SELECT rating, ACOS(rating/5) as arc_cosine FROM products LIMIT 5",
        'link' => 'numeric_functions/acos.php',
        'output' => 'Arc cosine of rating/5 values'
    ],
    [
        'name' => 'ASIN',
        'description' => 'Returns the arc sine of a number',
        'sql' => "SELECT rating, ASIN(rating/5) as arc_sine FROM products LIMIT 5",
        'link' => 'numeric_functions/asin.php',
        'output' => 'Arc sine of rating/5 values'
    ],
    [
        'name' => 'ATAN',
        'description' => 'Returns the arc tangent of one or two numbers',
        'sql' => "SELECT price, weight, ATAN(price/weight) as arc_tangent FROM products LIMIT 5",
        'link' => 'numeric_functions/atan.php',
        'output' => 'Arc tangent of price/weight'
    ],
    [
        'name' => 'ATAN2',
        'description' => 'Returns the arc tangent of two numbers',
        'sql' => "SELECT price, weight, ATAN2(price, weight) as arc_tangent2 FROM products LIMIT 5",
        'link' => 'numeric_functions/atan2.php',
        'output' => 'Arc tangent of price and weight'
    ],
    [
        'name' => 'AVG',
        'description' => 'Returns the average value of an expression',
        'sql' => "SELECT AVG(salary) as average_salary, AVG(bonus) as average_bonus FROM employees",
        'link' => 'numeric_functions/avg.php',
        'output' => 'Average salary: ~61,700, Average bonus: ~4,880'
    ],
    [
        'name' => 'CEIL',
        'description' => 'Returns the smallest integer value that is >= to a number',
        'sql' => "SELECT price, CEIL(price) as ceiling_price FROM products LIMIT 5",
        'link' => 'numeric_functions/ceil.php',
        'output' => '29.99 → 30, 199.99 → 200, 39.99 → 40'
    ],
    [
        'name' => 'CEILING',
        'description' => 'Returns the smallest integer value that is >= to a number (same as CEIL)',
        'sql' => "SELECT price, CEILING(price) as ceiling_price FROM products LIMIT 5",
        'link' => 'numeric_functions/ceiling.php',
        'output' => '29.99 → 30, 199.99 → 200, 39.99 → 40'
    ],
    [
        'name' => 'COS',
        'description' => 'Returns the cosine of a number',
        'sql' => "SELECT rating, COS(rating) as cosine_value FROM products LIMIT 5",
        'link' => 'numeric_functions/cos.php',
        'output' => 'Cosine of rating values'
    ],
    [
        'name' => 'COT',
        'description' => 'Returns the cotangent of a number',
        'sql' => "SELECT rating, COT(rating) as cotangent_value FROM products LIMIT 5",
        'link' => 'numeric_functions/cot.php',
        'output' => 'Cotangent of rating values'
    ],
    [
        'name' => 'COUNT',
        'description' => 'Returns the number of records returned by a select query',
        'sql' => "SELECT COUNT(*) as total_employees, COUNT(DISTINCT department) as total_departments FROM employees",
        'link' => 'numeric_functions/count.php',
        'output' => 'Total employees: 10, Total departments: 4'
    ],
    [
        'name' => 'DEGREES',
        'description' => 'Converts a value in radians to degrees',
        'sql' => "SELECT PI() as radians, DEGREES(PI()) as degrees FROM dual",
        'link' => 'numeric_functions/degrees.php',
        'output' => 'π radians = 180 degrees'
    ],
    [
        'name' => 'DIV',
        'description' => 'Used for integer division',
        'sql' => "SELECT stock_quantity, 10 as divisor, stock_quantity DIV 10 as integer_division FROM products LIMIT 5",
        'link' => 'numeric_functions/div.php',
        'output' => '50 DIV 10 = 5, 200 DIV 10 = 20'
    ],
    [
        'name' => 'EXP',
        'description' => 'Returns e raised to the power of a specified number',
        'sql' => "SELECT rating, EXP(rating/10) as exp_value FROM products LIMIT 5",
        'link' => 'numeric_functions/exp.php',
        'output' => 'e^(rating/10) values'
    ],
    [
        'name' => 'FLOOR',
        'description' => 'Returns the largest integer value that is <= to a number',
        'sql' => "SELECT price, FLOOR(price) as floor_price FROM products LIMIT 5",
        'link' => 'numeric_functions/floor.php',
        'output' => '29.99 → 29, 199.99 → 199, 39.99 → 39'
    ],
    [
        'name' => 'GREATEST',
        'description' => 'Returns the greatest value of the list of arguments',
        'sql' => "SELECT GREATEST(price, discount_rate, rating) as greatest_value FROM products LIMIT 5",
        'link' => 'numeric_functions/greatest.php',
        'output' => 'Compares price, discount_rate, rating and returns highest'
    ],
    [
        'name' => 'LEAST',
        'description' => 'Returns the smallest value of the list of arguments',
        'sql' => "SELECT LEAST(price, discount_rate, rating) as least_value FROM products LIMIT 5",
        'link' => 'numeric_functions/least.php',
        'output' => 'Compares price, discount_rate, rating and returns lowest'
    ],
    [
        'name' => 'LN',
        'description' => 'Returns the natural logarithm of a number',
        'sql' => "SELECT price, LN(price) as natural_log FROM products WHERE price > 0 LIMIT 5",
        'link' => 'numeric_functions/ln.php',
        'output' => 'Natural log of price values'
    ],
    [
        'name' => 'LOG',
        'description' => 'Returns the natural logarithm of a number, or the logarithm to a specified base',
        'sql' => "SELECT price, LOG(price) as log_e, LOG(10, price) as log_10 FROM products WHERE price > 0 LIMIT 5",
        'link' => 'numeric_functions/log.php',
        'output' => 'Log base e and log base 10 of price'
    ],
    [
        'name' => 'LOG10',
        'description' => 'Returns the natural logarithm of a number to base 10',
        'sql' => "SELECT price, LOG10(price) as log_base_10 FROM products WHERE price > 0 LIMIT 5",
        'link' => 'numeric_functions/log10.php',
        'output' => 'Log base 10 of price values'
    ],
    [
        'name' => 'LOG2',
        'description' => 'Returns the natural logarithm of a number to base 2',
        'sql' => "SELECT price, LOG2(price) as log_base_2 FROM products WHERE price > 0 LIMIT 5",
        'link' => 'numeric_functions/log2.php',
        'output' => 'Log base 2 of price values'
    ],
    [
        'name' => 'MAX',
        'description' => 'Returns the maximum value in a set of values',
        'sql' => "SELECT MAX(salary) as max_salary, MAX(bonus) as max_bonus FROM employees",
        'link' => 'numeric_functions/max.php',
        'output' => 'Max salary: 80000, Max bonus: 7000'
    ],
    [
        'name' => 'MIN',
        'description' => 'Returns the minimum value in a set of values',
        'sql' => "SELECT MIN(salary) as min_salary, MIN(bonus) as min_bonus FROM employees",
        'link' => 'numeric_functions/min.php',
        'output' => 'Min salary: 48000, Min bonus: 3500'
    ],
    [
        'name' => 'MOD',
        'description' => 'Returns the remainder of a number divided by another number',
        'sql' => "SELECT stock_quantity, MOD(stock_quantity, 3) as remainder FROM products LIMIT 5",
        'link' => 'numeric_functions/mod.php',
        'output' => '50 MOD 3 = 2, 200 MOD 3 = 2'
    ],
    [
        'name' => 'PI',
        'description' => 'Returns the value of PI',
        'sql' => "SELECT PI() as pi_value",
        'link' => 'numeric_functions/pi.php',
        'output' => '3.141593'
    ],
    [
        'name' => 'POW',
        'description' => 'Returns the value of a number raised to the power of another number',
        'sql' => "SELECT price, POW(price, 2) as price_squared FROM products LIMIT 5",
        'link' => 'numeric_functions/pow.php',
        'output' => '29.99² = 899.4001, 199.99² = 39996.0001'
    ],
    [
        'name' => 'POWER',
        'description' => 'Returns the value of a number raised to the power of another number (same as POW)',
        'sql' => "SELECT price, POWER(price, 2) as price_squared FROM products LIMIT 5",
        'link' => 'numeric_functions/power.php',
        'output' => '29.99² = 899.4001, 199.99² = 39996.0001'
    ],
    [
        'name' => 'RADIANS',
        'description' => 'Converts a degree value into radians',
        'sql' => "SELECT 180 as degrees, RADIANS(180) as radians FROM dual",
        'link' => 'numeric_functions/radians.php',
        'output' => '180 degrees = π radians ≈ 3.141593'
    ],
    [
        'name' => 'RAND',
        'description' => 'Returns a random number',
        'sql' => "SELECT RAND() as random_number, RAND(10) as fixed_random FROM dual",
        'link' => 'numeric_functions/rand.php',
        'output' => 'Random number between 0 and 1'
    ],
    [
        'name' => 'ROUND',
        'description' => 'Rounds a number to a specified number of decimal places',
        'sql' => "SELECT price, ROUND(price) as rounded, ROUND(price, 1) as rounded_1dp FROM products LIMIT 5",
        'link' => 'numeric_functions/round.php',
        'output' => '29.99 → 30, 29.99 → 30.0'
    ],
    [
        'name' => 'SIGN',
        'description' => 'Returns the sign of a number',
        'sql' => "SELECT price - 100 as difference, SIGN(price - 100) as sign_value FROM products LIMIT 5",
        'link' => 'numeric_functions/sign.php',
        'output' => 'Positive = 1, Negative = -1, Zero = 0'
    ],
    [
        'name' => 'SIN',
        'description' => 'Returns the sine of a number',
        'sql' => "SELECT rating, SIN(rating) as sine_value FROM products LIMIT 5",
        'link' => 'numeric_functions/sin.php',
        'output' => 'Sine of rating values'
    ],
    [
        'name' => 'SQRT',
        'description' => 'Returns the square root of a number',
        'sql' => "SELECT price, SQRT(price) as square_root FROM products WHERE price > 0 LIMIT 5",
        'link' => 'numeric_functions/sqrt.php',
        'output' => '√29.99 ≈ 5.476, √199.99 ≈ 14.142'
    ],
    [
        'name' => 'SUM',
        'description' => 'Calculates the sum of a set of values',
        'sql' => "SELECT SUM(salary) as total_salary, SUM(bonus) as total_bonus FROM employees",
        'link' => 'numeric_functions/sum.php',
        'output' => 'Total salary: 617,000, Total bonus: 48,800'
    ],
    [
        'name' => 'TAN',
        'description' => 'Returns the tangent of a number',
        'sql' => "SELECT rating, TAN(rating) as tangent_value FROM products LIMIT 5",
        'link' => 'numeric_functions/tan.php',
        'output' => 'Tangent of rating values'
    ],
    [
        'name' => 'TRUNCATE',
        'description' => 'Truncates a number to the specified number of decimal places',
        'sql' => "SELECT price, TRUNCATE(price, 0) as truncated, TRUNCATE(price, 1) as truncated_1dp FROM products LIMIT 5",
        'link' => 'numeric_functions/truncate.php',
        'output' => '29.99 → 29, 29.99 → 29.9'
    ]
];
$date_functions = [
    [
        'name' => 'ADDDATE',
        'description' => 'Adds a time/date interval to a date and then returns the date',
        'sql' => "SELECT hire_date, ADDDATE(hire_date, 10) as plus_10_days, ADDDATE(hire_date, INTERVAL 2 MONTH) as plus_2_months FROM employees LIMIT 5",
        'link' => 'date_functions/adddate.php',
        'output' => '2020-03-15 + 10 days = 2020-03-25, +2 months = 2020-05-15'
    ],
    [
        'name' => 'ADDTIME',
        'description' => 'Adds a time interval to a time/datetime and then returns the time/datetime',
        'sql' => "SELECT order_date, ADDTIME(order_date, '02:30:00') as plus_2_30 FROM orders LIMIT 5",
        'link' => 'date_functions/addtime.php',
        'output' => '2024-01-15 10:30:00 + 2:30 = 2024-01-15 13:00:00'
    ],
    [
        'name' => 'CURDATE',
        'description' => 'Returns the current date',
        'sql' => "SELECT CURDATE() as current_date",
        'link' => 'date_functions/curdate.php',
        'output' => 'Current date (e.g., 2024-01-15)'
    ],
    [
        'name' => 'CURRENT_DATE',
        'description' => 'Returns the current date (same as CURDATE)',
        'sql' => "SELECT CURRENT_DATE as current_date",
        'link' => 'date_functions/current_date.php',
        'output' => 'Current date (e.g., 2024-01-15)'
    ],
    [
        'name' => 'CURRENT_TIME',
        'description' => 'Returns the current time',
        'sql' => "SELECT CURRENT_TIME as current_time",
        'link' => 'date_functions/current_time.php',
        'output' => 'Current time (e.g., 14:30:45)'
    ],
    [
        'name' => 'CURRENT_TIMESTAMP',
        'description' => 'Returns the current date and time',
        'sql' => "SELECT CURRENT_TIMESTAMP as current_datetime",
        'link' => 'date_functions/current_timestamp.php',
        'output' => 'Current date and time (e.g., 2024-01-15 14:30:45)'
    ],
    [
        'name' => 'CURTIME',
        'description' => 'Returns the current time',
        'sql' => "SELECT CURTIME() as current_time",
        'link' => 'date_functions/curtime.php',
        'output' => 'Current time (e.g., 14:30:45)'
    ],
    [
        'name' => 'DATE',
        'description' => 'Extracts the date part from a datetime expression',
        'sql' => "SELECT order_date, DATE(order_date) as date_only FROM orders LIMIT 5",
        'link' => 'date_functions/date.php',
        'output' => '2024-01-15 10:30:00 → 2024-01-15'
    ],
    [
        'name' => 'DATEDIFF',
        'description' => 'Returns the number of days between two date values',
        'sql' => "SELECT order_date, shipped_date, DATEDIFF(shipped_date, order_date) as days_to_ship FROM orders WHERE shipped_date IS NOT NULL LIMIT 5",
        'link' => 'date_functions/datediff.php',
        'output' => 'Days between order and shipping: 1-2 days'
    ],
    [
        'name' => 'DATE_ADD',
        'description' => 'Adds a time/date interval to a date and then returns the date',
        'sql' => "SELECT hire_date, DATE_ADD(hire_date, INTERVAL 1 YEAR) as plus_1_year FROM employees LIMIT 5",
        'link' => 'date_functions/date_add.php',
        'output' => '2020-03-15 + 1 year = 2021-03-15'
    ],
    [
        'name' => 'DATE_FORMAT',
        'description' => 'Formats a date',
        'sql' => "SELECT hire_date, DATE_FORMAT(hire_date, '%M %d, %Y') as formatted_date FROM employees LIMIT 5",
        'link' => 'date_functions/date_format.php',
        'output' => '2020-03-15 → March 15, 2020'
    ],
    [
        'name' => 'DATE_SUB',
        'description' => 'Subtracts a time/date interval from a date and then returns the date',
        'sql' => "SELECT hire_date, DATE_SUB(hire_date, INTERVAL 1 YEAR) as minus_1_year FROM employees LIMIT 5",
        'link' => 'date_functions/date_sub.php',
        'output' => '2020-03-15 - 1 year = 2019-03-15'
    ],
    [
        'name' => 'DAY',
        'description' => 'Returns the day of the month for a given date',
        'sql' => "SELECT hire_date, DAY(hire_date) as day_of_month FROM employees LIMIT 5",
        'link' => 'date_functions/day.php',
        'output' => '2020-03-15 → day 15'
    ],
    [
        'name' => 'DAYNAME',
        'description' => 'Returns the weekday name for a given date',
        'sql' => "SELECT hire_date, DAYNAME(hire_date) as day_name FROM employees LIMIT 5",
        'link' => 'date_functions/dayname.php',
        'output' => '2020-03-15 → Sunday'
    ],
    [
        'name' => 'DAYOFMONTH',
        'description' => 'Returns the day of the month for a given date',
        'sql' => "SELECT hire_date, DAYOFMONTH(hire_date) as day_of_month FROM employees LIMIT 5",
        'link' => 'date_functions/dayofmonth.php',
        'output' => '2020-03-15 → 15'
    ],
    [
        'name' => 'DAYOFWEEK',
        'description' => 'Returns the weekday index for a given date',
        'sql' => "SELECT hire_date, DAYOFWEEK(hire_date) as day_of_week FROM employees LIMIT 5",
        'link' => 'date_functions/dayofweek.php',
        'output' => 'Sunday=1, Monday=2, etc. 2020-03-15 → 1'
    ],
    [
        'name' => 'DAYOFYEAR',
        'description' => 'Returns the day of the year for a given date',
        'sql' => "SELECT hire_date, DAYOFYEAR(hire_date) as day_of_year FROM employees LIMIT 5",
        'link' => 'date_functions/dayofyear.php',
        'output' => '2020-03-15 → day 75'
    ],
    [
        'name' => 'EXTRACT',
        'description' => 'Extracts a part from a given date',
        'sql' => "SELECT hire_date, EXTRACT(YEAR FROM hire_date) as year, EXTRACT(MONTH FROM hire_date) as month FROM employees LIMIT 5",
        'link' => 'date_functions/extract.php',
        'output' => '2020-03-15 → year=2020, month=3'
    ],
    [
        'name' => 'FROM_DAYS',
        'description' => 'Returns a date from a numeric datevalue',
        'sql' => "SELECT 738000 as days, FROM_DAYS(738000) as date_value",
        'link' => 'date_functions/from_days.php',
        'output' => '738000 days from year 0 → 2020-03-15'
    ],
    [
        'name' => 'HOUR',
        'description' => 'Returns the hour part for a given date',
        'sql' => "SELECT order_date, HOUR(order_date) as hour_part FROM orders LIMIT 5",
        'link' => 'date_functions/hour.php',
        'output' => '2024-01-15 10:30:00 → hour 10'
    ],
    [
        'name' => 'LAST_DAY',
        'description' => 'Extracts the last day of the month for a given date',
        'sql' => "SELECT hire_date, LAST_DAY(hire_date) as last_day_of_month FROM employees LIMIT 5",
        'link' => 'date_functions/last_day.php',
        'output' => '2020-03-15 → 2020-03-31'
    ],
    [
        'name' => 'LOCALTIME',
        'description' => 'Returns the current date and time',
        'sql' => "SELECT LOCALTIME() as local_time",
        'link' => 'date_functions/localtime.php',
        'output' => 'Current date and time (e.g., 2024-01-15 14:30:45)'
    ],
    [
        'name' => 'LOCALTIMESTAMP',
        'description' => 'Returns the current date and time',
        'sql' => "SELECT LOCALTIMESTAMP() as local_timestamp",
        'link' => 'date_functions/localtimestamp.php',
        'output' => 'Current date and time (e.g., 2024-01-15 14:30:45)'
    ],
    [
        'name' => 'MAKEDATE',
        'description' => 'Creates and returns a date based on a year and a number of days value',
        'sql' => "SELECT MAKEDATE(2024, 75) as made_date",
        'link' => 'date_functions/makedate.php',
        'output' => 'Year 2024, day 75 → 2024-03-15'
    ],
    [
        'name' => 'MAKETIME',
        'description' => 'Creates and returns a time based on an hour, minute, and second value',
        'sql' => "SELECT MAKETIME(14, 30, 45) as made_time",
        'link' => 'date_functions/maketime.php',
        'output' => '14:30:45'
    ],
    [
        'name' => 'MICROSECOND',
        'description' => 'Returns the microsecond part of a time/datetime',
        'sql' => "SELECT order_date, MICROSECOND(order_date) as microseconds FROM orders LIMIT 5",
        'link' => 'date_functions/microsecond.php',
        'output' => 'Microseconds part (usually 0)'
    ],
    [
        'name' => 'MINUTE',
        'description' => 'Returns the minute part of a time/datetime',
        'sql' => "SELECT order_date, MINUTE(order_date) as minute_part FROM orders LIMIT 5",
        'link' => 'date_functions/minute.php',
        'output' => '2024-01-15 10:30:00 → minute 30'
    ],
    [
        'name' => 'MONTH',
        'description' => 'Returns the month part for a given date',
        'sql' => "SELECT hire_date, MONTH(hire_date) as month_part FROM employees LIMIT 5",
        'link' => 'date_functions/month.php',
        'output' => '2020-03-15 → month 3'
    ],
    [
        'name' => 'MONTHNAME',
        'description' => 'Returns the name of the month for a given date',
        'sql' => "SELECT hire_date, MONTHNAME(hire_date) as month_name FROM employees LIMIT 5",
        'link' => 'date_functions/monthname.php',
        'output' => '2020-03-15 → March'
    ],
    [
        'name' => 'NOW',
        'description' => 'Returns the current date and time',
        'sql' => "SELECT NOW() as current_datetime",
        'link' => 'date_functions/now.php',
        'output' => 'Current date and time (e.g., 2024-01-15 14:30:45)'
    ],
    [
        'name' => 'PERIOD_ADD',
        'description' => 'Adds a specified number of months to a period',
        'sql' => "SELECT PERIOD_ADD(202403, 6) as period_plus_6",
        'link' => 'date_functions/period_add.php',
        'output' => '202403 + 6 months = 202409'
    ],
    [
        'name' => 'PERIOD_DIFF',
        'description' => 'Returns the difference between two periods',
        'sql' => "SELECT PERIOD_DIFF(202409, 202403) as months_difference",
        'link' => 'date_functions/period_diff.php',
        'output' => 'Difference between 202409 and 202403 = 6 months'
    ],
    [
        'name' => 'QUARTER',
        'description' => 'Returns the quarter of the year for a given date value',
        'sql' => "SELECT hire_date, QUARTER(hire_date) as quarter FROM employees LIMIT 5",
        'link' => 'date_functions/quarter.php',
        'output' => '2020-03-15 → quarter 1'
    ],
    [
        'name' => 'SECOND',
        'description' => 'Returns the seconds part of a time/datetime',
        'sql' => "SELECT order_date, SECOND(order_date) as seconds_part FROM orders LIMIT 5",
        'link' => 'date_functions/second.php',
        'output' => '2024-01-15 10:30:45 → second 45'
    ],
    [
        'name' => 'SEC_TO_TIME',
        'description' => 'Returns a time value based on the specified seconds',
        'sql' => "SELECT 3665 as seconds, SEC_TO_TIME(3665) as time_value",
        'link' => 'date_functions/sec_to_time.php',
        'output' => '3665 seconds = 01:01:05'
    ],
    [
        'name' => 'STR_TO_DATE',
        'description' => 'Returns a date based on a string and a format',
        'sql' => "SELECT STR_TO_DATE('March 15, 2020', '%M %d, %Y') as parsed_date",
        'link' => 'date_functions/str_to_date.php',
        'output' => 'March 15, 2020 → 2020-03-15'
    ],
    [
        'name' => 'SUBDATE',
        'description' => 'Subtracts a time/date interval from a date and then returns the date',
        'sql' => "SELECT hire_date, SUBDATE(hire_date, 10) as minus_10_days FROM employees LIMIT 5",
        'link' => 'date_functions/subdate.php',
        'output' => '2020-03-15 - 10 days = 2020-03-05'
    ],
    [
        'name' => 'SUBTIME',
        'description' => 'Subtracts a time interval from a datetime and then returns the time/datetime',
        'sql' => "SELECT order_date, SUBTIME(order_date, '02:30:00') as minus_2_30 FROM orders LIMIT 5",
        'link' => 'date_functions/subtime.php',
        'output' => '2024-01-15 10:30:00 - 2:30 = 2024-01-15 08:00:00'
    ],
    [
        'name' => 'SYSDATE',
        'description' => 'Returns the current date and time',
        'sql' => "SELECT SYSDATE() as system_datetime",
        'link' => 'date_functions/sysdate.php',
        'output' => 'Current date and time (e.g., 2024-01-15 14:30:45)'
    ],
    [
        'name' => 'TIME',
        'description' => 'Extracts the time part from a given time/datetime',
        'sql' => "SELECT order_date, TIME(order_date) as time_only FROM orders LIMIT 5",
        'link' => 'date_functions/time.php',
        'output' => '2024-01-15 10:30:00 → 10:30:00'
    ],
    [
        'name' => 'TIME_FORMAT',
        'description' => 'Formats a time by a specified format',
        'sql' => "SELECT order_date, TIME_FORMAT(order_date, '%h:%i %p') as formatted_time FROM orders LIMIT 5",
        'link' => 'date_functions/time_format.php',
        'output' => '10:30:00 → 10:30 AM'
    ],
    [
        'name' => 'TIME_TO_SEC',
        'description' => 'Converts a time value into seconds',
        'sql' => "SELECT order_date, TIME_TO_SEC(order_date) as seconds_since_midnight FROM orders LIMIT 5",
        'link' => 'date_functions/time_to_sec.php',
        'output' => '10:30:00 = 37800 seconds'
    ],
    [
        'name' => 'TIMEDIFF',
        'description' => 'Returns the difference between two time/datetime expressions',
        'sql' => "SELECT order_date, shipped_date, TIMEDIFF(shipped_date, order_date) as time_difference FROM orders WHERE shipped_date IS NOT NULL LIMIT 5",
        'link' => 'date_functions/timediff.php',
        'output' => 'Difference in time format'
    ],
    [
        'name' => 'TIMESTAMP',
        'description' => 'Returns a datetime value based on a date or datetime value',
        'sql' => "SELECT hire_date, TIMESTAMP(hire_date) as timestamp_value FROM employees LIMIT 5",
        'link' => 'date_functions/timestamp.php',
        'output' => '2020-03-15 → 2020-03-15 00:00:00'
    ],
    [
        'name' => 'TO_DAYS',
        'description' => 'Returns the number of days between a date and date "0000-00-00"',
        'sql' => "SELECT hire_date, TO_DAYS(hire_date) as days_since_year_0 FROM employees LIMIT 5",
        'link' => 'date_functions/to_days.php',
        'output' => '2020-03-15 → 738000 days'
    ],
    [
        'name' => 'WEEK',
        'description' => 'Returns the week number for a given date',
        'sql' => "SELECT hire_date, WEEK(hire_date) as week_number FROM employees LIMIT 5",
        'link' => 'date_functions/week.php',
        'output' => '2020-03-15 → week 11'
    ],
    [
        'name' => 'WEEKDAY',
        'description' => 'Returns the weekday number for a given date',
        'sql' => "SELECT hire_date, WEEKDAY(hire_date) as weekday_index FROM employees LIMIT 5",
        'link' => 'date_functions/weekday.php',
        'output' => 'Monday=0, Sunday=6. 2020-03-15 (Sunday) → 6'
    ],
    [
        'name' => 'WEEKOFYEAR',
        'description' => 'Returns the week number for a given date',
        'sql' => "SELECT hire_date, WEEKOFYEAR(hire_date) as week_of_year FROM employees LIMIT 5",
        'link' => 'date_functions/weekofyear.php',
        'output' => '2020-03-15 → week 11'
    ],
    [
        'name' => 'YEAR',
        'description' => 'Returns the year part for a given date',
        'sql' => "SELECT hire_date, YEAR(hire_date) as year_part FROM employees LIMIT 5",
        'link' => 'date_functions/year.php',
        'output' => '2020-03-15 → year 2020'
    ],
    [
        'name' => 'YEARWEEK',
        'description' => 'Returns the year and week number for a given date',
        'sql' => "SELECT hire_date, YEARWEEK(hire_date) as year_week FROM employees LIMIT 5",
        'link' => 'date_functions/yearweek.php',
        'output' => '2020-03-15 → 202011'
    ]
];

$advanced_functions = [
    [
        'name' => 'BIN',
        'description' => 'Returns a binary representation of a number',
        'sql' => "SELECT id, BIN(id) as binary_value FROM employees LIMIT 5",
        'link' => 'advanced_functions/bin.php',
        'output' => '1 → 1, 2 → 10, 3 → 11, 4 → 100, 5 → 101'
    ],
    [
        'name' => 'BINARY',
        'description' => 'Converts a value to a binary string (case-sensitive comparison)',
        'sql' => "SELECT 'john' = 'JOHN' as normal_compare, BINARY 'john' = 'JOHN' as binary_compare",
        'link' => 'advanced_functions/binary.php',
        'output' => 'Normal compare = 1 (true), Binary compare = 0 (false)'
    ],
    [
        'name' => 'CASE',
        'description' => 'Goes through conditions and return a value when the first condition is met',
        'sql' => "SELECT first_name, salary, CASE WHEN salary < 50000 THEN 'Low' WHEN salary BETWEEN 50000 AND 70000 THEN 'Medium' ELSE 'High' END as salary_level FROM employees LIMIT 5",
        'link' => 'advanced_functions/case.php',
        'output' => 'John (55000) → Medium, Sarah (62000) → Medium, Michael (75000) → High'
    ],
    [
        'name' => 'CAST',
        'description' => 'Converts a value (of any type) into a specified datatype',
        'sql' => "SELECT price, CAST(price AS CHAR) as price_string, CAST(hire_date AS CHAR) as date_string FROM products LIMIT 1",
        'link' => 'advanced_functions/cast.php',
        'output' => '1299.99 → "1299.99", 2023-01-15 → "2023-01-15"'
    ],
    [
        'name' => 'COALESCE',
        'description' => 'Returns the first non-null value in a list',
        'sql' => "SELECT bonus, commission_rate, COALESCE(bonus, commission_rate, 0) as first_non_null FROM employees LIMIT 5",
        'link' => 'advanced_functions/coalesce.php',
        'output' => 'Returns bonus if not null, otherwise commission_rate, otherwise 0'
    ],
    [
        'name' => 'CONNECTION_ID',
        'description' => 'Returns the unique connection ID for the current connection',
        'sql' => "SELECT CONNECTION_ID() as connection_id",
        'link' => 'advanced_functions/connection_id.php',
        'output' => 'Current connection ID (e.g., 12345)'
    ],
    [
        'name' => 'CONV',
        'description' => 'Converts a number from one numeric base system to another',
        'sql' => "SELECT CONV(15, 10, 2) as dec_to_bin, CONV(1111, 2, 10) as bin_to_dec, CONV('FF', 16, 10) as hex_to_dec",
        'link' => 'advanced_functions/conv.php',
        'output' => '15 decimal → 1111 binary, 1111 binary → 15 decimal, FF hex → 255 decimal'
    ],
    [
        'name' => 'CONVERT',
        'description' => 'Converts a value into the specified datatype or character set',
        'sql' => "SELECT CONVERT('100' USING utf8) as string_value, CONVERT('2024-01-15', DATE) as date_value",
        'link' => 'advanced_functions/convert.php',
        'output' => 'String conversion and date conversion'
    ],
    [
        'name' => 'CURRENT_USER',
        'description' => 'Returns the user name and host name for the MySQL account',
        'sql' => "SELECT CURRENT_USER() as current_user",
        'link' => 'advanced_functions/current_user.php',
        'output' => 'Current user (e.g., root@localhost)'
    ],
    [
        'name' => 'DATABASE',
        'description' => 'Returns the name of the current database',
        'sql' => "SELECT DATABASE() as current_database",
        'link' => 'advanced_functions/database.php',
        'output' => 'sql_functions_demo'
    ],
    [
        'name' => 'IF',
        'description' => 'Returns a value if a condition is TRUE, or another value if a condition is FALSE',
        'sql' => "SELECT first_name, salary, IF(salary > 60000, 'High Salary', 'Regular Salary') as salary_category FROM employees LIMIT 5",
        'link' => 'advanced_functions/if.php',
        'output' => 'John (55000) → Regular Salary, Michael (75000) → High Salary'
    ],
    [
        'name' => 'IFNULL',
        'description' => 'Return a specified value if the expression is NULL, otherwise return the expression',
        'sql' => "SELECT shipped_date, IFNULL(shipped_date, 'Not Shipped Yet') as shipping_status FROM orders LIMIT 5",
        'link' => 'advanced_functions/ifnull.php',
        'output' => 'NULL values become "Not Shipped Yet"'
    ],
    [
        'name' => 'ISNULL',
        'description' => 'Returns 1 or 0 depending on whether an expression is NULL',
        'sql' => "SELECT shipped_date, ISNULL(shipped_date) as is_null FROM orders LIMIT 5",
        'link' => 'advanced_functions/isnull.php',
        'output' => 'Returns 1 for NULL, 0 for non-NULL'
    ],
    [
        'name' => 'LAST_INSERT_ID',
        'description' => 'Returns the AUTO_INCREMENT id of the last row that has been inserted',
        'sql' => "SELECT LAST_INSERT_ID() as last_id",
        'link' => 'advanced_functions/last_insert_id.php',
        'output' => 'ID of last inserted row'
    ],
    [
        'name' => 'NULLIF',
        'description' => 'Compares two expressions and returns NULL if they are equal',
        'sql' => "SELECT first_name, last_name, NULLIF(first_name, last_name) as null_if_equal FROM employees LIMIT 5",
        'link' => 'advanced_functions/nullif.php',
        'output' => 'Returns NULL if first_name equals last_name, otherwise returns first_name'
    ],
    [
        'name' => 'SESSION_USER',
        'description' => 'Returns the current MySQL user name and host name',
        'sql' => "SELECT SESSION_USER() as session_user",
        'link' => 'advanced_functions/session_user.php',
        'output' => 'Current session user (e.g., root@localhost)'
    ],
    [
        'name' => 'SYSTEM_USER',
        'description' => 'Returns the current MySQL user name and host name',
        'sql' => "SELECT SYSTEM_USER() as system_user",
        'link' => 'advanced_functions/system_user.php',
        'output' => 'Current system user (e.g., root@localhost)'
    ],
    [
        'name' => 'USER',
        'description' => 'Returns the current MySQL user name and host name',
        'sql' => "SELECT USER() as user",
        'link' => 'advanced_functions/user.php',
        'output' => 'Current user (e.g., root@localhost)'
    ],
    [
        'name' => 'VERSION',
        'description' => 'Returns the current version of the MySQL database',
        'sql' => "SELECT VERSION() as mysql_version",
        'link' => 'advanced_functions/version.php',
        'output' => 'MySQL version (e.g., 8.0.33)'
    ]
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MySQL String Functions Demonstration</title>
</head>
<body>
    <h1>MySQL String Functions Demonstration</h1>
    <p>Database: sql_functions_demo | Total String Functions: <?php echo count($string_functions); ?> | Total Numeric Functions: <?php echo count($numeric_functions); ?></p>
    
    <h2>String Functions</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>SQL Function</th>
                <th>Description</th>
                <th>Example Code</th>
                <th>Example Output</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($string_functions as $func): ?>
            <tr>
                <td><strong><?php echo $func['name']; ?></strong></td>
                <td><?php echo $func['description']; ?></td>
                <td><code><?php echo htmlspecialchars($func['sql']); ?></code><br>
                    <a href="<?php echo $func['link']; ?>">View Full Output →</a>
                </td>
                <td><?php echo $func['output']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <h2>Numeric Functions</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>SQL Function</th>
                <th>Description</th>
                <th>Example Code</th>
                <th>Example Output</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($numeric_functions as $func): ?>
            <tr>
                <td><strong><?php echo $func['name']; ?></strong></td>
                <td><?php echo $func['description']; ?></td>
                <td><code><?php echo htmlspecialchars($func['sql']); ?></code><br>
                    <a href="<?php echo $func['link']; ?>">View Full Output →</a>
                </td>
                <td><?php echo $func['output']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Date Functions</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>SQL Function</th>
                <th>Description</th>
                <th>Example Code</th>
                <th>Example Output</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($date_functions as $func): ?>
            <tr>
                <td><strong><?php echo $func['name']; ?></strong></td>
                <td><?php echo $func['description']; ?></td>
                <td><code><?php echo htmlspecialchars($func['sql']); ?></code><br>
                    <a href="<?php echo $func['link']; ?>">View Full Output →</a>
                </td>
                <td><?php echo $func['output']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Advanced Functions</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>SQL Function</th>
                <th>Description</th>
                <th>Example Code</th>
                <th>Example Output</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($advanced_functions as $func): ?>
            <tr>
                <td><strong><?php echo $func['name']; ?></strong></td>
                <td><?php echo $func['description']; ?></td>
                <td><code><?php echo htmlspecialchars($func['sql']); ?></code><br>
                    <a href="<?php echo $func['link']; ?>">View Full Output →</a>
                </td>
                <td><?php echo $func['output']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <p><small>Click on "View Full Output" to see the complete query results.</small></p>
</body>
</html>