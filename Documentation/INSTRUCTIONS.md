# Project Usage Instructions

This folder contains a collection of HTML, CSS, JavaScript, and PHP projects.

## Prerequisite: XAMPP for PHP

To run the PHP programs (`PHP_Form_Handling/`), you **must** use a local server like **XAMPP**, **WAMP**, or **MAMP**. HTML files can simply be opened in a browser, but PHP requires a server to process the code.

### 1. Install XAMPP
- Download and install XAMPP from [apachefriends.org](https://www.apachefriends.org/index.html).
- Open **XAMPP Control Panel** and start **Apache** module.

### 2. Setup Project Folder
- Locate your XAMPP installation folder (usually `C:\xampp`).
- Go to the `htdocs` folder inside it (`C:\xampp\htdocs`).
- Copy the entire `html sem 2` folder into `htdocs`.
    - Your path should look like: `C:\xampp\htdocs\html sem 2\`

## Running the Programs

Once your folder is in `htdocs` and Apache is running:

### PHP Form Handling
Open your web browser and type the following URLs:

- **Palindrome Checker**:  
  [http://localhost/html sem 2/PHP_Form_Handling/palindrome.php](http://localhost/html sem 2/PHP_Form_Handling/palindrome.php)

- **Prime Number Checker**:  
  [http://localhost/html sem 2/PHP_Form_Handling/prime.php](http://localhost/html sem 2/PHP_Form_Handling/prime.php)

- **Factorial Calculator**:  
  [http://localhost/html sem 2/PHP_Form_Handling/factorial.php](http://localhost/html sem 2/PHP_Form_Handling/factorial.php)

### HTML/JS Projects
These can be run by double-clicking the `.html` files directly, OR via localhost if moved to `htdocs`:

- **ATM Project**: [http://localhost/html sem 2/ATM_Project/ATM.html](http://localhost/html sem 2/ATM_Project/ATM.html)
- **Digital Clock**: [http://localhost/html sem 2/Clock_Project/digiclock.html](http://localhost/html sem 2/Clock_Project/digiclock.html)
- **Quiz**: [http://localhost/html sem 2/Quiz_Project/page1.html](http://localhost/html sem 2/Quiz_Project/page1.html)
- **Registration**: [http://localhost/html sem 2/Registration_Project/register.html](http://localhost/html sem 2/Registration_Project/register.html)
    - *Note: The registration form submits to `submit.php`. If you want that to work, you MUST use localhost.*

## Troubleshooting
- **"PHP code is showing as text"**: You are opening the file directly (e.g., `file:///C:/...`). You must check the URL starts with `http://localhost/...`.
- **"404 Not Found"**: Check if the folder name in the URL (`html sem 2`) matches exactly with the folder name you pasted in `htdocs`. Spaces matter!
