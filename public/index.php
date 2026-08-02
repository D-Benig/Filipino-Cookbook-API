<?php

require __DIR__ . '/../vendor/autoload.php';

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;

$app = AppFactory::create();
$app->setBasePath('/filipino-cookbook-api/public');

$app->add(function ($request, $handler) {
    echo "Request Path: " . $request->getUri()->getPath();
    return $handler->handle($request);
});

$app = AppFactory::create();

$app->setBasePath('/filipino-cookbook-api/public');

$app->addRoutingMiddleware();
$app->addBodyParsingMiddleware();
$app->addErrorMiddleware(true, true, true);

$host = "localhost";
$db = "filipino_cookbook_api";
$user = "root";
$pass = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8",
        $user,
        $pass
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die($e->getMessage());
}

header("Content-Type: application/json");

$authMiddleware = function ($request, $handler) {
    $authHeader = $request->getHeaderLine('Authorization');

    if ($authHeader !== "Bearer dmmmsu-cookbook-token-2026") {
        $response = new \Slim\Psr7\Response();
        $response->getBody()->write(json_encode([
            "status" => "error",
            "message" => "Unauthorized"
        ]));
        return $response->withStatus(401);
    }

    return $handler->handle($request);
};

$app->get('/', function (Request $request, Response $response) {
    $data = [
        "message" => "Welcome to the Secured Filipino Cookbook API",
        "note" => "Unauthorized access. Valid API token is required."
    ];

    $response->getBody()->write(json_encode($data));
    return $response;
});

$app->get('/api/foods', function (Request $request, Response $response) use ($pdo) {

    $stmt = $pdo->query("
        SELECT f.food_id, f.food_name, c.category_name, o.origin_name, f.instructions
        FROM foods f
        JOIN categories c ON f.category_id = c.category_id
        JOIN origins o ON f.origin_id = o.origin_id
    ");

    $foods = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($foods as &$food) {
        $stmt2 = $pdo->prepare("
            SELECT i.ingredient_name
            FROM food_ingredients fi
            JOIN ingredients i ON fi.ingredient_id = i.ingredient_id
            WHERE fi.food_id = ?
        ");
        $stmt2->execute([$food['food_id']]);
        $food['ingredients'] = $stmt2->fetchAll(PDO::FETCH_COLUMN);
    }

    $response->getBody()->write(json_encode($foods));
    return $response;

})->add($authMiddleware);

$app->get('/api/foods/{id}', function (Request $request, Response $response, $args) use ($pdo) {

    $stmt = $pdo->prepare("
        SELECT f.food_id, f.food_name, c.category_name, o.origin_name, f.instructions
        FROM foods f
        JOIN categories c ON f.category_id = c.category_id
        JOIN origins o ON f.origin_id = o.origin_id
        WHERE f.food_id = ?
    ");
    $stmt->execute([$args['id']]);
    $food = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$food) {
        $response->getBody()->write(json_encode([
            "status" => "error",
            "message" => "Food not found"
        ]));
        return $response->withStatus(404);
    }

    $stmt2 = $pdo->prepare("
        SELECT i.ingredient_name
        FROM food_ingredients fi
        JOIN ingredients i ON fi.ingredient_id = i.ingredient_id
        WHERE fi.food_id = ?
    ");
    $stmt2->execute([$args['id']]);
    $food['ingredients'] = $stmt2->fetchAll(PDO::FETCH_COLUMN);

    $response->getBody()->write(json_encode($food));
    return $response;

})->add($authMiddleware);

// NEW ENDPOINT: Get the ingredients of a specific food
$app->get('/api/foods/{id}/ingredients', function (Request $request, Response $response, $args) use ($pdo) {
    
    // Optional: Check if the food exists first
    $stmtCheck = $pdo->prepare("SELECT food_id, food_name FROM foods WHERE food_id = ?");
    $stmtCheck->execute([$args['id']]);
    $food = $stmtCheck->fetch(PDO::FETCH_ASSOC);

    if (!$food) {
        $response->getBody()->write(json_encode([
            "status" => "error",
            "message" => "Food not found"
        ]));
        return $response->withStatus(404);
    }

    $stmt = $pdo->prepare("
        SELECT i.ingredient_id, i.ingredient_name
        FROM food_ingredients fi
        JOIN ingredients i ON fi.ingredient_id = i.ingredient_id
        WHERE fi.food_id = ?
    ");
    $stmt->execute([$args['id']]);
    $ingredients = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $response->getBody()->write(json_encode([
        "food_id" => $food['food_id'],
        "food_name" => $food['food_name'],
        "ingredients" => $ingredients
    ]));
    
    return $response;

})->add($authMiddleware);

$app->get('/api/foods/search/{name}', function (Request $request, Response $response, $args) use ($pdo) {

    $stmt = $pdo->prepare("
        SELECT
            f.food_id,
            f.food_name,
            c.category_name,
            f.instructions
        FROM foods f
        JOIN categories c
            ON f.category_id = c.category_id
        WHERE f.food_name LIKE ?
    ");

    $stmt->execute(["%" . $args['name'] . "%"]);
    $foods = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Check if no matching food is found
    if (empty($foods)) {
        $response->getBody()->write(json_encode([
            "status" => "error",
            "message" => "Food not found"
        ]));
        return $response->withStatus(404);
    }

    // Get ingredients for each food
    foreach ($foods as &$food) {
        $stmt2 = $pdo->prepare("
            SELECT i.ingredient_name
            FROM food_ingredients fi
            JOIN ingredients i
                ON fi.ingredient_id = i.ingredient_id
            WHERE fi.food_id = ?
        ");

        $stmt2->execute([$food['food_id']]);
        $food['ingredients'] = $stmt2->fetchAll(PDO::FETCH_COLUMN);
    }

    $response->getBody()->write(json_encode($foods));
    return $response->withHeader('Content-Type', 'application/json');

})->add($authMiddleware);

$app->get('/api/categories', function (Request $request, Response $response) use ($pdo) {

    $stmt = $pdo->query("SELECT * FROM categories");
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $response->getBody()->write(json_encode($data));
    return $response;

})->add($authMiddleware);

$app->get('/api/ingredients', function (Request $request, Response $response) use ($pdo) {

    $stmt = $pdo->query("SELECT * FROM ingredients");
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $response->getBody()->write(json_encode($data));
    return $response;

})->add($authMiddleware);

$app->post('/api/foods', function (Request $request, Response $response) use ($pdo) {

    $data = $request->getParsedBody();

    if (
        empty($data['food_name']) ||
        empty($data['category_id']) ||
        empty($data['origin_id']) ||
        empty($data['instructions']) ||
        empty($data['ingredient_ids'])
    ) {
        $response->getBody()->write(json_encode([
            "status" => "error",
            "message" => "Missing required fields"
        ]));
        return $response->withStatus(400);
    }

    $pdo->beginTransaction();

    try {
        $stmt = $pdo->prepare("
            INSERT INTO foods (food_name, category_id, origin_id, instructions)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([
            $data['food_name'],
            $data['category_id'],
            $data['origin_id'],
            $data['instructions']
        ]);

        $food_id = $pdo->lastInsertId();

        foreach ($data['ingredient_ids'] as $ingredient_id) {
            $stmt2 = $pdo->prepare("
                INSERT INTO food_ingredients (food_id, ingredient_id)
                VALUES (?, ?)
            ");
            $stmt2->execute([$food_id, $ingredient_id]);
        }

        $pdo->commit();

        $response->getBody()->write(json_encode([
            "status" => "success",
            "message" => "Food added successfully."
        ]));

        return $response->withHeader('Content-Type', 'application/json')
                        ->withStatus(201);

    } catch (Exception $e) {
        $pdo->rollBack();

        $response->getBody()->write(json_encode([
            "status" => "error",
            "message" => "Failed to add food"
        ]));

        return $response->withStatus(500);
    }

})->add($authMiddleware);

$app->run();