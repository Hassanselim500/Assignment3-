<?php
//Question 1
$age = 20;

if ($age >= 18) {
    echo "Login approved successfully.";
} else {
    echo "Access denied. Age must be 18 or older.";
}


//Question 2
function calculateOperations($num1, $num2) {
    echo "Multiplication: " . ($num1 * $num2) . "<br>";
    echo "Difference: " . ($num1 - $num2) . "<br>";
    if ($num2 != 0) {
        echo "Division: " . ($num1 / $num2) . "<br>";
    } else {
        echo "Division by zero is not allowed.<br>";
    }
}

calculateOperations(10, 5);



//Question 3
function sumArray($numbers) {
    $sum = 0;
    foreach ($numbers as $number) {
        $sum += $number;
    }
    return $sum;
}

echo "Total sum: " . sumArray([5, 10, 15]);



//Question4
$films = array("Fast", "Predestination", "Persuit", "Prestige");[cite: 1]
$keyword = "avatar";[cite: 1]
$found = false;

foreach ($films as $film) {
    if (strtolower($film) === strtolower($keyword)) {
        $found = true;
        break; // Exit loop once the film is found
    }
}

echo $found ? "yes" : "no";[cite: 1]


//Question 5

function RouteBubble($arr) {[cite: 1]
    $count = count($arr);
    for ($i = 0; $i < $count; $i++) {
        for ($j = 0; $j < $count - $i - 1; $j++) {
            if ($arr[$j] > $arr[$j + 1]) {
                // Swap elements
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
            }
        }
    }
    return $arr;
}

print_r(RouteBubble([5, 4, 9, 3, 1, 7, 5, 8, 6]));




//Question 6
$tests = array(5, 4, 9, 3, 1, 7, 5, 8, 6);[cite: 1]
$max = $tests[0];

foreach ($tests as $num) {
    if ($num > $max) {
        $max = $num;
    }
}

echo "Maximum number: " . $max; // Output: 9

//Question 7

$films = array("avatar", "Prestige", "avatar", "Prestige");[cite: 1]
$keyword = "avatar";[cite: 1]
$count = 0;

foreach ($films as $film) {
    if ($film === $keyword) {
        $count++;
    }
}

echo "Number of occurrences: " . $count; // Output: 2



//Question 8

function RouteRandomPass($length) {[cite: 1]
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $index = rand(0, strlen($characters) - 1);
        $randomString .= $characters[$index];
    }
    return $randomString;
}

echo RouteRandomPass(8);



//Question 9
//For Loop

$tests = array(1, "tariq", 1.5, true, 7, 's', false);[cite: 1]

for ($i = 0; $i < count($tests); $i++) {
    if (!is_bool($tests[$i])) {[cite: 1]
        echo $tests[$i] . " ";
    }
}


//While loop
$tests = array(1, "tariq", 1.5, true, 7, 's', false);[cite: 1]
$i = 0;

while ($i < count($tests)) {
    if (!is_bool($tests[$i])) {[cite: 1]
        echo $tests[$i] . " ";
    }
    $i++;
}



//Question 10

$tests = array(6, 4, 9, 3, 12, 8, 7);[cite: 1]
sort($tests);

foreach ($tests as $val) {
    echo $val . " "; // Output: 3 4 6 7 8 9 12[cite: 1]
}


//Question11
$arr1 = array('a', 'b', 'c', 'd');[cite: 1]
$arr2 = array('c', 'd', 'e', 'f');[cite: 1]

$intersection = array_intersect($arr1, $arr2);
echo implode('-', $intersection); // Output: c-d[cite: 1]


//Question12

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    // Validation: Check if input is numeric[cite: 1]
    if (!is_numeric($price) || !is_numeric($quantity)) {[cite: 1]
        echo "<p style='color:red;'>Error: Please enter valid numeric values only.</p>";[cite: 1]
    } 
    // Validation: Check for negative numbers or zero[cite: 1]
    elseif ($price <= 0 || $quantity <= 0) {[cite: 1]
        echo "<p style='color:red;'>Error: Negative numbers or zero are not allowed.</p>";[cite: 1]
    } 
    else {
        $totalPrice = $price * $quantity;
        
        // Calculate discount rate[cite: 1]
        if ($totalPrice < 1000) {[cite: 1]
            $discountRate = 0.10; // 10%[cite: 1]
        } else {
            $discountRate = 0.15; // 15%[cite: 1]
        }

        $discountAmount = $totalPrice * $discountRate;
        $priceAfterDiscount = $totalPrice - $discountAmount;

        echo "<h3>Calculation Result:</h3>";
        echo "Total price before discount: $" . $totalPrice . "<br>";[cite: 1]
        echo "Discount amount (" . ($discountRate * 100) . "%): $" . $discountAmount . "<br>";[cite: 1]
        echo "Final price after discount: $" . $priceAfterDiscount . "<br>";[cite: 1]
    }
}
?>

?>