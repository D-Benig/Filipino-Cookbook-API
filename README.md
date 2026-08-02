# Filipino-Cookbook-API

## 1. API Title

Filipino Cookbook API

---

## 2. API Description

The Filipino Cookbook API is a RESTful web service developed using PHP, Slim Framework, and MySQL. It provides information about traditional Filipino dishes, including their categories, origins, ingredients, and cooking instructions. The API is secured using Bearer Token Authentication and returns data in JSON format. It is intended for students, developers, and anyone who wants to access Filipino cookbook information through a RESTful API.

### Purpose of the API

- To provide access to Filipino cookbook information.
- To allow developers and applications to retrieve, search, and manage Filipino cookbook data through standardized API endpoints.

### Type of Information Provided

- Filipino foods
- Food categories
- Food origins
- Ingredients
- Cooking instructions

### Intended Users

- Students
- Developers
- API testers
- Web application developers

### Main Functions

- Retrieve all Filipino foods
- Retrieve a specific food
- Search foods by name
- Retrieve ingredients of a specific food
- Retrieve all categories
- Retrieve all ingredients
- Add new food records through POST request

---

## 3. Features

- Retrieve all Filipino foods
- Retrieve detailed information of a specific food
- Search food by name
- Retrieve ingredients of a selected food
- Retrieve all food categories
- Retrieve all ingredients
- Add a new Filipino food
- Bearer Token Authentication
- Return JSON responses
- Handle HTTP status codes appropriately

---

## 4. Technologies Used

- PHP
- Slim Framework
- MySQL
- Composer
- JSON
- XAMPP/Apache
- Thunder Client or Postman
- Git
- GitHub

---

## 5. Installation Instructions

### Step 1: Clone the Repository

Open Git Bash, Command Prompt, or Terminal.

```bash
git clone https://github.com/YOUR_USERNAME/filipino-cookbook-api.git
```

Replace `YOUR_USERNAME` with your GitHub username.

### Step 2: Open the Project Folder

```bash
cd filipino-cookbook-api
```

### Step 3: Install Dependencies

Install the required PHP packages using Composer.

```bash
composer install
```

### Step 4: Move the Project to the XAMPP htdocs Folder

Copy the project folder to:

```text
C:\xampp\htdocs\filipino-cookbook-api
```

### Step 5: Start Apache and MySQL

Open the XAMPP Control Panel and start:

- Apache
- MySQL

### Step 6: Create the Database

Open phpMyAdmin.

```text
http://localhost/phpmyadmin
```

Create a database named:

```text
filipino_cookbook_api
```

### Step 7: Import the SQL File

1. Select the `filipino_cookbook_api` database.
2. Click **Import**.
3. Choose the SQL file included in the repository.
4. Click **Go**.

### Step 8: Configure the Database Connection

Open `index.php` and verify the following database configuration:

```php
$host = "localhost";
$db = "filipino_cookbook_api";
$user = "root";
$pass = "";
```

Modify these values if your MySQL configuration is different.

### Step 9: Run the API

Open your browser or API testing tool and access:

```text
http://localhost/filipino-cookbook-api/public
```

### Step 10: Authenticate API Requests

Include the following headers in every protected request:

```text
Authorization: Bearer dmmmsu-cookbook-token-2026
Accept: application/json
```

### Step 11: Test the Endpoints

Use Thunder Client or Postman.

Example:

```http
GET http://localhost/filipino-cookbook-api/public/api/foods
```

### Step 12: Verify the Installation

Confirm that:

- The API runs successfully.
- The database is connected.
- Authentication works properly.
- Endpoints return valid JSON responses.
- The expected HTTP status codes are returned.

---

## 6. Database Setup

### Database Name

The API uses the following MySQL database:

```text
filipino_cookbook_api
```

### SQL File

Import the SQL file included in this repository:

```text
filipino_cookbook_api.sql
```

### Tables

- foods
- categories
- origins
- ingredients
- food_ingredients

### Database Relationships

- `categories → foods`
- `origins → foods`
- `foods ↔ ingredients` through `food_ingredients`

The `foods` table is the central table of the database. Each food belongs to one category and one origin. Since a food can contain multiple ingredients and an ingredient can be used in multiple foods, the `food_ingredients` table serves as the junction table that establishes the many-to-many relationship between the `foods` and `ingredients` tables.

---

## 7. Base URL

```text
http://localhost/filipino-cookbook-api/public
```
If your local folder named different, use the equivalent URL for that folder.

---

## 8. Authentication Instruction

This API uses Bearer Token Authentication.

### Authentication Method 

- Header-based authentication using the `Authorization` header.
- Token format: `Bearer YOUR_ACCESS_TOKEN`


### Required header:

```text
Authorization: Bearer dmmmsu-cookbook-token-2026
Accept: application/json
```

### Expected Behavior

If authentication fails, the API returns:

```json
{
  "status": "error",
  "message": "Unauthorized"
}
```

Status Code:

```text
401 Unauthorized
```

# 9. Endpoint Documentation

## Endpoint: GET /

**Description:**  
Displays the welcome message of the API.

**Authentication:**  
Not required

**Example Request**

```http
GET http://localhost/filipino-cookbook-api/public/
```

**Example Response**

```json
{
    "message": "Welcome to the Secured Filipino Cookbook API",
    "note": "Unauthorized access. Valid API token is required."
}
```

---

## Endpoint: GET /api/foods

**Description:**  
Returns all Filipino foods together with their category, origin, cooking instructions, and ingredients.

**Required Headers**

```http
Authorization: Bearer dmmmsu-cookbook-token-2026
Accept: application/json
```

**Example Request**

```http
GET http://localhost/filipino-cookbook-api/public/api/foods
```

**Example Successful Response**

```json
[
    {
        "food_id": 1,
        "food_name": "Adobo",
        "category_name": "Main Dish",
        "origin_name": "Philippines",
        "instructions": "Cook the chicken with soy sauce and vinegar.",
        "ingredients": [
            "Chicken",
            "Soy Sauce",
            "Garlic"
        ]
    }
]
```

**Example Error Response**

```json
{
    "status": "error",
    "message": "Unauthorized"
}
```

---

## Endpoint: GET /api/foods/{id}

**Description:**  
Returns detailed information about a specific Filipino food.

**Required Headers**

```http
Authorization: Bearer dmmmsu-cookbook-token-2026
Accept: application/json
```

**Example Request**

```http
GET http://localhost/filipino-cookbook-api/public/api/foods/1
```

**Example Successful Response**

```json
{
    "food_id": 1,
    "food_name": "Adobo",
    "category_name": "Main Dish",
    "origin_name": "Philippines",
    "instructions": "Cook the chicken with soy sauce and vinegar.",
    "ingredients": [
        "Chicken",
        "Soy Sauce",
        "Garlic"
    ]
}
```

**Example Error Response**

```json
{
    "status": "error",
    "message": "Food not found"
}
```

---

## Endpoint: GET /api/foods/{id}/ingredients

**Description:**  
Returns the ingredients of a specific Filipino food.

**Required Headers**

```http
Authorization: Bearer dmmmsu-cookbook-token-2026
Accept: application/json
```

**Example Request**

```http
GET http://localhost/filipino-cookbook-api/public/api/foods/1/ingredients
```

**Example Successful Response**

```json
{
    "food_id": 1,
    "food_name": "Adobo",
    "ingredients": [
        {
            "ingredient_id": 1,
            "ingredient_name": "Chicken"
        },
        {
            "ingredient_id": 2,
            "ingredient_name": "Soy Sauce"
        }
    ]
}
```

---

## Endpoint: GET /api/foods/search/{name}

**Description:**  
Searches Filipino foods by name.

**Required Headers**

```http
Authorization: Bearer dmmmsu-cookbook-token-2026
Accept: application/json
```

**Example Request**

```http
GET http://localhost/filipino-cookbook-api/public/api/foods/search/adobo
```

**Example Successful Response**

```json
[
    {
        "food_id": 1,
        "food_name": "Adobo"
    }
]
```

---
## 9. Endpoint Documentation

### GET /

**Description:**  
Displays the welcome message of the API.

**Authentication:**  
Not Required

**Example Request**

```http
GET http://localhost/filipino-cookbook-api/public/
```

**Example Successful Response**

```json
{
    "message": "Welcome to the Secured Filipino Cookbook API",
    "note": "Unauthorized access. Valid API token is required."
}
```

---

### GET /api/foods

**Description:**  
Returns all Filipino foods together with their category, origin, cooking instructions, and ingredients.

**Required Headers**

```http
Authorization: Bearer dmmmsu-cookbook-token-2026
Accept: application/json
```

**Example Request**

```http
GET http://localhost/filipino-cookbook-api/public/api/foods
```

**Example Successful Response**

```json
[
    {
        "food_id": 1,
        "food_name": "Adobo",
        "category_name": "Main Dish",
        "origin_name": "Philippines",
        "instructions": "Cook the chicken with soy sauce and vinegar.",
        "ingredients": [
            "Chicken",
            "Soy Sauce",
            "Garlic"
        ]
    }
]
```

**Example Error Response**

```json
{
    "status": "error",
    "message": "Unauthorized"
}
```

---

### GET /api/foods/{id}

**Description:**  
Returns the details of a specific Filipino food.

**Required Headers**

```http
Authorization: Bearer dmmmsu-cookbook-token-2026
Accept: application/json
```

**Example Request**

```http
GET http://localhost/filipino-cookbook-api/public/api/foods/1
```

**Example Successful Response**

```json
{
    "food_id": 1,
    "food_name": "Adobo",
    "category_name": "Main Dish",
    "origin_name": "Philippines",
    "instructions": "Cook the chicken with soy sauce and vinegar.",
    "ingredients": [
        "Chicken",
        "Soy Sauce",
        "Garlic"
    ]
}
```

**Example Error Response**

```json
{
    "status": "error",
    "message": "Food not found"
}
```

---

### GET /api/foods/{id}/ingredients

**Description:**  
Returns all ingredients of a specific Filipino food.

**Required Headers**

```http
Authorization: Bearer dmmmsu-cookbook-token-2026
Accept: application/json
```

**Example Request**

```http
GET http://localhost/filipino-cookbook-api/public/api/foods/1/ingredients
```

**Example Successful Response**

```json
{
    "food_id": 1,
    "food_name": "Adobo",
    "ingredients": [
        {
            "ingredient_id": 1,
            "ingredient_name": "Chicken"
        },
        {
            "ingredient_id": 2,
            "ingredient_name": "Soy Sauce"
        }
    ]
}
```

**Example Error Response**

```json
{
    "status": "error",
    "message": "Food not found"
}
```

---

### GET /api/foods/search/{name}

**Description:**  
Searches for Filipino foods by name.

**Required Headers**

```http
Authorization: Bearer dmmmsu-cookbook-token-2026
Accept: application/json
```

**Example Request**

```http
GET http://localhost/filipino-cookbook-api/public/api/foods/search/adobo
```

**Example Successful Response**

```json
[
    {
        "food_id": 1,
        "food_name": "Adobo"
    }
]
```

---

### GET /api/categories

**Description:**  
Returns all food categories.

**Required Headers**

```http
Authorization: Bearer dmmmsu-cookbook-token-2026
Accept: application/json
```

**Example Request**

```http
GET http://localhost/filipino-cookbook-api/public/api/categories
```

**Example Successful Response**

```json
[
    {
        "category_id": 1,
        "category_name": "Main Dish"
    }
]
```

---

### GET /api/ingredients

**Description:**  
Returns all ingredients stored in the database.

**Required Headers**

```http
Authorization: Bearer dmmmsu-cookbook-token-2026
Accept: application/json
```

**Example Request**

```http
GET http://localhost/filipino-cookbook-api/public/api/ingredients
```

**Example Successful Response**

```json
[
    {
        "ingredient_id": 1,
        "ingredient_name": "Chicken"
    }
]
```

---

### POST /api/foods

**Description:**  
Adds a new Filipino food and its ingredients to the database.

**Required Headers**

```http
Authorization: Bearer dmmmsu-cookbook-token-2026
Content-Type: application/json
Accept: application/json
```

**Example Request**

```http
POST http://localhost/filipino-cookbook-api/public/api/foods
```

**Example Request Body**

```json
{
    "food_name": "Sinigang",
    "category_id": 1,
    "origin_id": 1,
    "instructions": "Cook the pork with vegetables and tamarind.",
    "ingredient_ids": [1, 2, 3]
}
```

**Example Successful Response**

```json
{
    "status": "success",
    "message": "Food added successfully."
}
```

**Example Error Response (Missing Fields)**

```json
{
    "status": "error",
    "message": "Missing required fields"
}
```

**Example Error Response (Unauthorized)**

```json
{
    "status": "error",
    "message": "Unauthorized"
}
```
---

# 10. HTTP Status Codes

| Status Code | Meaning |
|--------------|---------|
| 200 | Request completed successfully |
| 201 | Resource created successfully |
| 400 | Invalid request or missing required fields |
| 403 | Access is not allowed |
| 401 | Missing or invalid authentication token |
| 404 | Requested resource was not found |
| 500 | Internal server error |

---

## 11. Testing Evidence

Capture Screenshots showing:

### Public Welcom Route
![](public.png)

### Retrieve all foods
![](foods.png)

### Retrieve categories
![](categories.png)

### Retrieve food by ID
![](by_ID.png)

### Search food by namme
![](search.png)

### Retrieve ingredients
![](all_Ingredients.png)

### Retrieve ingredients of specific food
![](specific_food_Ingredient.png)

### Adds new food record in the database
![](add_new_food.png)
---

# 12. Developer Information

**Developer:** Denise P. Benig

**Course and Section:** Bachelor of Science in Information Technology 4B

**GitHub Username:** D-Benig

**Repository Link:** [(https://github.com/D-Benig/Filipino-Cookbook-API.git)]

**Date Completed:** July 2026

