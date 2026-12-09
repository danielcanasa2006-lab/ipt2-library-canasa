# IPT 2 Week 2 Take-Home Lab: Library Catalog in JSON

**Name:** Daniel P. Canasa  
**Section:** BSIT-3A

## Files included
- `fixed.json` – corrected JSON from Part 1
- `books.json` – library catalog with 8 books
- `catalog.php` – displays the books in an HTML table
- `books-api.php` – returns JSON and supports filters
- `books-db.php` – reads the MySQL table and returns JSON
- `books.sql` – creates the table and inserts 8 sample books

## Part 1: JSON errors

| Line | Error | Fix |
|---|---|---|
| 3 | Key uses single quotes | Use double quotes around `location` |
| 9 | `True` is not a JSON value | Change it to `true` |
| 10 | Number has a leading zero | Change `03` to `3` |
| 11 | Extra comma after the last array item | Remove the comma after `"Classic"` |
| 12 | Extra comma after the book object | Remove the comma after the closing `}` |
| 14 | Key `isbn` is not in double quotes | Change it to `"isbn"` |
| 16 | JSON does not allow comments | Remove `// sequel of Noli` |
| 18 | Missing comma after the copies value | Add a comma after `2` |

## How to run
1. Copy this folder into your XAMPP `htdocs` folder.
2. Start **Apache** and **MySQL** in XAMPP.
3. Open phpMyAdmin and import `books.sql`. The SQL file creates the `ipt2` database and the `books` table.
4. Open `http://localhost/ipt2-library-lastname/catalog.php` to view the table.
5. Open `http://localhost/ipt2-library-lastname/books-api.php` to see all books in JSON.
6. Try these API filters:
   - `http://localhost/ipt2-library-lastname/books-api.php?genre=Poetry`
   - `http://localhost/ipt2-library-lastname/books-api.php?available=true`
   - `http://localhost/ipt2-library-lastname/books-api.php?available=false`
   - `http://localhost/ipt2-library-lastname/books-api.php?genre=Classic&available=true`
7. Open `http://localhost/ipt2-library-lastname/books-db.php` to see the MySQL books as JSON.

## Reflection questions

**1. Why does `books-api.php` send a `Content-Type: application/json` header, but `catalog.php` does not?**  
The API sends JSON data, so it tells the browser or program that the response is JSON. The catalog displays an HTML page, so it uses the normal HTML content type.

**2. In Part 5, why did you have to convert `"1"` to `true` and `"Poetry,Classic"` to an array before sending the JSON?**  
MySQL returns these values as strings. Converting them makes the JSON use the correct data types required by the activity.

**3. What would happen to another program reading your API if you forgot `array_values()` after filtering?**  
The filtered array could have numbered keys with gaps. JSON might then be returned as an object instead of a normal array, which could confuse the program reading it.

## Screenshots to add before submission
Add your own screenshots in this README:
- [ ] Valid `fixed.json` in JSONLint
- [ ] Valid `books.json` in JSONLint
- [ ] Working `catalog.php` page
- [ ] `catalog.php` showing the invalid JSON error (temporarily remove a comma in `books.json`, refresh, then restore the comma)
- [ ] Four API filter requests in Postman, showing status code and Content-Type
- [ ] Working `books-db.php` request in Postman
- [ ] `books-db.php` 500 response after stopping MySQL

## Before submitting
- Replace the name and section above.
- Rename the folder to `ipt2-library-YOURLASTNAME` and update the URL examples if you change the folder name.
- Take and insert the required screenshots. They must come from your own XAMPP and Postman tests.
- Push the folder to your GitHub repository and submit the repository link in your LMS.

**Note:** The code and sample data are prepared, but screenshots, actual local testing, GitHub upload, and LMS submission still need to be done by you.
