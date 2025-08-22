<?php 
/*In PHP, filters are used to validate and sanitize data, especially input data from forms, URLs, or external sources. 
They help ensure that the data is safe and in the expected format before it's processed or stored.

🔹 Types of PHP Filters
1. Sanitization Filters
These filters remove unwanted characters from the input. They don’t validate the data but clean it up.

Examples:

FILTER_SANITIZE_STRING – Removes tags and encodes special characters.
FILTER_SANITIZE_EMAIL – Removes all illegal characters from an email address.
FILTER_SANITIZE_URL – Removes all illegal characters from a URL.
FILTER_SANITIZE_NUMBER_INT – Removes all characters except digits and signs.
2. Validation Filters
These filters check if the data is valid according to a specific format.

Examples:

FILTER_VALIDATE_INT – Validates if the value is an integer.
FILTER_VALIDATE_BOOLEAN – Validates a boolean value.
FILTER_VALIDATE_FLOAT – Validates a float number.
FILTER_VALIDATE_EMAIL – Validates an email address.
FILTER_VALIDATE_URL – Validates a URL.
🔹 Common Functions
filter_var()
Used to apply a filter to a single variable.


filter_input()
Used to get and filter input from external sources like GET, POST, COOKIE, etc.


🔹 Why Use Filters?
Prevent security vulnerabilities like XSS and SQL injection.
Ensure data integrity.
Simplify input validation logic.
Would you like a cheat sheet or code examples for common use cases with PHP filters? */

$email = "<h1>abhikr708@gmail.com</h1>";
// filter_var() function is used in both sanitization and validation
// sanitization
$new_mail = filter_var($email, FILTER_SANITIZE_STRING);

// validation
if(!filter_var($new_mail, FILTER_VALIDATE_EMAIL)==FALSE){
    echo "$new_mail is a valid mail";
}else{
    echo "$new_mail is not a valid mail";
}







