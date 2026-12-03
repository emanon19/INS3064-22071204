<?php
$result = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $num1 = $_POST["num1"] ?? "";
    $num2 = $_POST["num2"] ?? "";
    $operation = $_POST["operation"] ?? "";

    // Validate inputs
    if ($num1 === "" || $num2 === "") {
        $error = "Please enter both numbers.";
    } elseif (!is_numeric($num1) || !is_numeric($num2)) {
        $error = "Please enter valid numbers.";
    } elseif (!in_array($operation, ["add", "subtract", "multiply", "divide"])) {
        $error = "Please select a valid operation.";
    } elseif ($operation === "divide" && (float)$num2 == 0) {
        $error = "Cannot divide by zero.";
    } else {
        $num1 = (float)$num1;
        $num2 = (float)$num2;

        switch ($operation) {
            case "add":
                $result = $num1 + $num2;
                break;

            case "subtract":
                $result = $num1 - $num2;
                break;

            case "multiply":
                $result = $num1 * $num2;
                break;

            case "divide":
                $result = $num1 / $num2;
                break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Simple Calculator</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 40px;
        }

        .calculator {
            max-width: 400px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input,
        select,
        button {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            font-size: 16px;
        }

        input,
        select {
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            margin-top: 20px;
            border: none;
            border-radius: 5px;
            background: #007bff;
            color: white;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }

        .result {
            margin-top: 20px;
            padding: 15px;
            background: #d4edda;
            color: #155724;
            border-radius: 5px;
            text-align: center;
            font-size: 18px;
        }

        .error {
            margin-top: 20px;
            padding: 15px;
            background: #f8d7da;
            color: #721c24;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="calculator">

    <h1>Simple Calculator</h1>

    <form method="POST">

        <label for="num1">Number 1</label>
        <input
            type="number"
            step="any"
            id="num1"
            name="num1"
            value="<?= htmlspecialchars($_POST["num1"] ?? "") ?>"
        >

        <label for="operation">Operation</label>
        <select id="operation" name="operation">
            <option value="">-- Select Operation --</option>

            <option value="add"
                <?= (($_POST["operation"] ?? "") === "add") ? "selected" : "" ?>>
                Addition (+)
            </option>

            <option value="subtract"
                <?= (($_POST["operation"] ?? "") === "subtract") ? "selected" : "" ?>>
                Subtraction (-)
            </option>

            <option value="multiply"
                <?= (($_POST["operation"] ?? "") === "multiply") ? "selected" : "" ?>>
                Multiplication (×)
            </option>

            <option value="divide"
                <?= (($_POST["operation"] ?? "") === "divide") ? "selected" : "" ?>>
                Division (÷)
            </option>
        </select>

        <label for="num2">Number 2</label>
        <input
            type="number"
            step="any"
            id="num2"
            name="num2"
            value="<?= htmlspecialchars($_POST["num2"] ?? "") ?>"
        >

        <button type="submit">Calculate</button>

    </form>

    <?php if ($error): ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($result !== ""): ?>
        <div class="result">
            Result: <strong><?= htmlspecialchars($result) ?></strong>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
```
